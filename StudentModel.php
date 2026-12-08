<?php
class StudentModel {
    private PDO $conn;

    public function __construct(PDO $db) {
        $this->conn = $db;
    }

    // Lấy thống kê tổng quan
    public function getOverviewStats(): array {
        $sql = "SELECT 
                    COUNT(r.record_id) AS total_records,
                    COALESCE(AVG(g.G1), 0) AS avg_g1,
                    COALESCE(AVG(g.G2), 0) AS avg_g2,
                    COALESCE(AVG(g.G3), 0) AS avg_g3,
                    SUM(CASE WHEN g.G3 >= 10 THEN 1 ELSE 0 END) AS pass_count,
                    SUM(CASE WHEN g.G3 < 10 THEN 1 ELSE 0 END) AS fail_count
                FROM student_records r
                INNER JOIN grades g ON r.record_id = g.record_id";
        return $this->conn->query($sql)->fetch();
    }

    // Thống kê điểm trung bình theo từng môn học
    public function getStatsBySubject(): array {
        $sql = "SELECT 
                    s.subject_id,
                    s.subject_code,
                    s.subject_name,
                    COUNT(r.record_id) AS record_count,
                    COALESCE(AVG(g.G1), 0) AS avg_g1,
                    COALESCE(AVG(g.G2), 0) AS avg_g2,
                    COALESCE(AVG(g.G3), 0) AS avg_g3
                FROM subjects s
                LEFT JOIN student_records r ON s.subject_id = r.subject_id
                LEFT JOIN grades g ON r.record_id = g.record_id
                GROUP BY s.subject_id, s.subject_code, s.subject_name
                ORDER BY s.subject_id ASC";
        return $this->conn->query($sql)->fetchAll();
    }

    // Lấy danh sách bản ghi kèm điểm (hỗ trợ tìm kiếm, lọc, sắp xếp)
    public function getRecords(array $filters = []): array {
        $sql = "SELECT 
                    r.record_id,
                    r.record_code,
                    r.full_name,
                    r.school,
                    r.sex,
                    r.age,
                    r.absences,
                    s.subject_id,
                    s.subject_name,
                    g.G1,
                    g.G2,
                    g.G3
                FROM student_records r
                INNER JOIN subjects s ON r.subject_id = s.subject_id
                INNER JOIN grades g ON r.record_id = g.record_id
                WHERE r.is_active=1";
        $params = [];

        if (!empty($filters['q'])) {
            $sql .= " AND r.record_code LIKE :q";
            $params[':q'] = '%' . trim($filters['q']) . '%';
        }
        if (!empty($filters['sex'])) {
            $sql .= " AND r.sex = :sex";
            $params[':sex'] = $filters['sex'];
        }
        if (!empty($filters['school'])) {
            $sql .= " AND r.school = :school";
            $params[':school'] = $filters['school'];
        }
        if (!empty($filters['subject_id'])) {
            $sql .= " AND r.subject_id = :subject_id";
            $params[':subject_id'] = (int)$filters['subject_id'];
        }

        $sort = $filters['sort'] ?? '';
        if ($sort === 'desc') {
            $sql .= " ORDER BY g.G3 DESC, r.record_id ASC";
        } elseif ($sort === 'asc') {
            $sql .= " ORDER BY g.G3 ASC, r.record_id ASC";
        } elseif ($sort === 'latest') {
            $sql .= " ORDER BY r.record_id DESC LIMIT 5";
        } else {
            $sql .= " ORDER BY r.record_id ASC";
        }

        $stmt = $this->conn->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function findStudentByCode(string $code): ?array {
        $stmt = $this->conn->prepare("SELECT r.*, COALESCE(NULLIF(r.full_name,''), r.record_code) AS full_name, s.subject_name, g.G1, g.G2, g.G3 FROM student_records r LEFT JOIN subjects s ON r.subject_id=s.subject_id LEFT JOIN grades g ON r.record_id=g.record_id WHERE r.record_code=:code AND r.is_active=1 ORDER BY r.record_id LIMIT 1");
        $stmt->execute([':code'=>$code]);
        $row=$stmt->fetch(); return $row ?: null;
    }
    public function getStudentRecords(string $code): array {
        $stmt=$this->conn->prepare("SELECT r.*, COALESCE(NULLIF(r.full_name,''),r.record_code) AS full_name, s.subject_name, g.G1,g.G2,g.G3 FROM student_records r JOIN subjects s ON s.subject_id=r.subject_id JOIN grades g ON g.record_id=r.record_id WHERE r.record_code=:code AND r.is_active=1 ORDER BY s.subject_name");
        $stmt->execute([':code'=>$code]); return $stmt->fetchAll();
    }
    public function saveComplaint(string $code,string $type,string $title,string $body): void {
        $stmt=$this->conn->prepare("INSERT INTO complaints(record_code, complaint_type, title, body, status, created_at) VALUES(:code,:type,:title,:body,'Chờ xử lý',NOW())");
        $stmt->execute([':code'=>$code,':type'=>$type,':title'=>$title,':body'=>$body]);
    }
    public function getStudentComplaints(string $code): array {
        $stmt=$this->conn->prepare("SELECT * FROM complaints WHERE record_code=:code ORDER BY created_at DESC"); $stmt->execute([':code'=>$code]); return $stmt->fetchAll();
    }
    public function getAllComplaints(): array { return $this->conn->query("SELECT c.*, COALESCE(NULLIF(r.full_name,''),r.record_code) AS full_name FROM complaints c LEFT JOIN student_records r ON r.record_code=c.record_code ORDER BY c.created_at DESC")->fetchAll(); }
    public function updateComplaint(int $id,string $status,string $reply): void { $stmt=$this->conn->prepare("UPDATE complaints SET status=:status, admin_reply=:reply, updated_at=NOW() WHERE complaint_id=:id"); $stmt->execute([':status'=>$status,':reply'=>$reply,':id'=>$id]); }
    public function updateStudent(int $id,array $data): void { $stmt=$this->conn->prepare("UPDATE student_records SET full_name=:name,record_code=:code,school=:school,sex=:sex,age=:age,absences=:absences WHERE record_id=:id"); $stmt->execute([':name'=>$data['full_name'],':code'=>$data['record_code'],':school'=>$data['school'],':sex'=>$data['sex'],':age'=>$data['age'],':absences'=>$data['absences'],':id'=>$id]); }
    public function deactivateStudent(int $id): void { $stmt=$this->conn->prepare("UPDATE student_records SET is_active=0 WHERE record_id=:id"); $stmt->execute([':id'=>$id]); }
    public function getStudentById(int $id): ?array { $stmt=$this->conn->prepare("SELECT * FROM student_records WHERE record_id=:id");$stmt->execute([':id'=>$id]);$r=$stmt->fetch();return $r?:null; }

    // Lấy danh sách môn học
    public function getAllSubjects(): array {
        return $this->conn->query("SELECT * FROM subjects ORDER BY subject_id ASC")->fetchAll();
    }
}
