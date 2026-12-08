<div class="page-title">
 <div>
  <h1>Quản lý bản ghi học tập</h1>
  <div class="sub">Tra cứu và lọc danh sách bản ghi học tập từ cơ sở dữ liệu MySQL.</div>
 </div>
</div>

<div class="card">
 <form class="toolbar" method="GET" action="index.php">
  <input type="hidden" name="page" value="hocsinh">
  <input name="q" placeholder="Tìm theo mã bản ghi (VD: HS001)..." value="<?= htmlspecialchars($filters['q']) ?>">
  <select name="sex">
   <option value="">Tất cả giới tính</option>
   <option value="M" <?= $filters['sex'] === 'M' ? 'selected' : '' ?>>Nam</option>
   <option value="F" <?= $filters['sex'] === 'F' ? 'selected' : '' ?>>Nữ</option>
  </select>
  <select name="school">
   <option value="">Tất cả trường</option>
   <option value="GP" <?= $filters['school'] === 'GP' ? 'selected' : '' ?>>GP</option>
   <option value="MS" <?= $filters['school'] === 'MS' ? 'selected' : '' ?>>MS</option>
  </select>
  <button type="submit" class="btn">Lọc dữ liệu</button>
  <a href="index.php?page=hocsinh" class="btn secondary">Đặt lại</a>
 </form>

 <div class="table-wrap">
  <table>
   <thead>
    <tr>
     <th>Thao tác</th><th>Mã học sinh</th><th>Giới tính</th><th>Tuổi</th><th>Trường</th><th>Môn học</th><th>Số buổi nghỉ</th><th>Điểm kỳ 1</th><th>Điểm kỳ 2</th><th>Điểm cuối kỳ</th>
    </tr>
   </thead>
   <tbody>
    <?php if (empty($records)): ?>
     <tr><td colspan="10" class="empty">Không tìm thấy bản ghi phù hợp</td></tr>
    <?php else: foreach ($records as $r): ?>
     <tr>
      <td><details><summary class="edit-link">Sửa / Xóa</summary><form method="post" action="index.php" class="mini-edit"><input type="hidden" name="action" value="update_student"><input type="hidden" name="record_id" value="<?= (int)$r['record_id'] ?>"><label>Họ tên</label><input name="full_name" value="<?= htmlspecialchars($r['full_name']??'') ?>" required><label>Mã học sinh</label><input name="record_code" value="<?= htmlspecialchars($r['record_code']) ?>" required><label>Trường</label><input name="school" value="<?= htmlspecialchars($r['school']) ?>" required><label>Giới tính (M/F)</label><input name="sex" value="<?= htmlspecialchars($r['sex']) ?>" maxlength="1" required><label>Tuổi</label><input type="number" name="age" value="<?= (int)$r['age'] ?>" required><label>Số buổi nghỉ</label><input type="number" name="absences" value="<?= (int)$r['absences'] ?>" required><button class="btn">Lưu thay đổi</button></form><form method="post" action="index.php" onsubmit="return confirm('Ngừng kích hoạt học sinh này? Dữ liệu học tập sẽ được giữ lại.');"><input type="hidden" name="action" value="delete_student"><input type="hidden" name="record_id" value="<?= (int)$r['record_id'] ?>"><button class="btn danger">Ngừng hoạt động</button></form></details></td><td><b><?= htmlspecialchars($r['record_code']) ?></b><br><small><?= htmlspecialchars($r['full_name']??'') ?></small></td>
      <td><?= $r['sex'] === 'F' ? 'Nữ' : 'Nam' ?></td>
      <td><?= (int)$r['age'] ?></td>
      <td><?= htmlspecialchars($r['school']) ?></td>
      <td><?= htmlspecialchars($r['subject_name']) ?></td>
      <td><?= (int)$r['absences'] ?></td>
      <td><?= number_format((float)$r['G1'], 1) ?></td>
      <td><?= number_format((float)$r['G2'], 1) ?></td>
      <td><b><?= number_format((float)$r['G3'], 1) ?></b></td>
     </tr>
    <?php endforeach; endif; ?>
   </tbody>
  </table>
 </div>
</div>
