<div class="page-title">
 <div>
  <h1>Kết quả học tập</h1>
  <div class="sub">Theo dõi điểm số G1, G2, G3 theo từng môn học và sắp xếp kết quả.</div>
 </div>
</div>

<div class="card">
 <form class="toolbar" method="GET" action="index.php">
  <input type="hidden" name="page" value="ketqua">
  <input name="q" placeholder="Tìm theo mã bản ghi..." value="<?= htmlspecialchars($filters['q']) ?>">
  <select name="subject_id">
   <option value="">Tất cả môn học</option>
   <?php foreach ($subjects as $sub): ?>
    <option value="<?= (int)$sub['subject_id'] ?>" <?= (string)$filters['subject_id'] === (string)$sub['subject_id'] ? 'selected' : '' ?>>
     <?= htmlspecialchars($sub['subject_name']) ?>
    </option>
   <?php endforeach; ?>
  </select>
  <select name="sort">
   <option value="">Thứ tự mặc định</option>
   <option value="desc" <?= $filters['sort'] === 'desc' ? 'selected' : '' ?>>Điểm cuối kỳ cao đến thấp</option>
   <option value="asc" <?= $filters['sort'] === 'asc' ? 'selected' : '' ?>>Điểm cuối kỳ thấp đến cao</option>
  </select>
  <button type="submit" class="btn">Áp dụng</button>
  <a href="index.php?page=ketqua" class="btn secondary">Đặt lại</a>
 </form>

 <div class="table-wrap">
  <table>
   <thead>
    <tr>
     <th>Mã bản ghi</th><th>Môn học</th><th>Trường</th><th>Giới tính</th><th>Điểm G1</th><th>Điểm G2</th><th>Điểm G3</th><th>Nghỉ học</th><th>Đánh giá</th>
    </tr>
   </thead>
   <tbody>
    <?php if (empty($records)): ?>
     <tr><td colspan="9" class="empty">Không tìm thấy dữ liệu điểm</td></tr>
    <?php else: foreach ($records as $r): ?>
     <tr>
      <td><b><?= htmlspecialchars($r['record_code']) ?></b></td>
      <td><?= htmlspecialchars($r['subject_name']) ?></td>
      <td><?= htmlspecialchars($r['school']) ?></td>
      <td><?= $r['sex'] === 'F' ? 'Nữ' : 'Nam' ?></td>
      <td><?= number_format((float)$r['G1'], 1) ?></td>
      <td><?= number_format((float)$r['G2'], 1) ?></td>
      <td><b><?= number_format((float)$r['G3'], 1) ?></b></td>
      <td><?= (int)$r['absences'] ?> buổi</td>
      <td>
       <?php if ((float)$r['G3'] >= 10): ?>
        <span class="pill good">Đạt (&ge;10)</span>
       <?php else: ?>
        <span class="pill warn">Chưa đạt (&lt;10)</span>
       <?php endif; ?>
      </td>
     </tr>
    <?php endforeach; endif; ?>
   </tbody>
  </table>
 </div>
 <p class="sub" style="margin-top:12px">Điểm G1, G2 và G3 được thể hiện theo thang điểm 0–20.</p>
</div>
