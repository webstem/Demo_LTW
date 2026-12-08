<?php
$total = (int)$stats['total_records'];
$pass  = (int)$stats['pass_count'];
$fail  = (int)$stats['fail_count'];
$passPct = $total > 0 ? round($pass / $total * 100, 1) : 0;
?>
<div class="page-title">
 <div>
  <h1>Trang tổng quan</h1>
  <div class="sub">Tổng quan tình hình kết quả học tập được truy xuất từ cơ sở dữ liệu MySQL.</div>
 </div>
</div>

<div class="grid stats">
 <div class="card">
  <div class="stat-label">Tổng số bản ghi</div>
  <div class="stat-value"><?= $total ?></div>
  <div class="stat-foot">Dữ liệu lưu trong MySQL</div>
 </div>
 <div class="card">
  <div class="stat-label">Điểm cuối kỳ trung bình</div>
  <div class="stat-value"><?= number_format((float)$stats['avg_g3'], 1) ?>/20</div>
  <div class="stat-foot">Trên thang điểm 20</div>
 </div>
 <div class="card">
  <div class="stat-label">Đạt từ 10 điểm</div>
  <div class="stat-value"><?= $pass ?></div>
  <div class="stat-foot">Bản ghi có điểm cuối kỳ &ge; 10</div>
 </div>
 <div class="card">
  <div class="stat-label">Chưa đạt</div>
  <div class="stat-value"><?= $fail ?></div>
  <div class="stat-foot">Bản ghi có điểm cuối kỳ &lt; 10</div>
 </div>
</div>

<div class="grid two">
 <div class="card">
  <h3>Điểm trung bình theo kỳ</h3>
  <div class="chart">
   <?php
   $terms = [
       ['label' => 'Kỳ 1 (G1)', 'val' => (float)$stats['avg_g1']],
       ['label' => 'Kỳ 2 (G2)', 'val' => (float)$stats['avg_g2']],
       ['label' => 'Cuối kỳ (G3)', 'val' => (float)$stats['avg_g3']],
   ];
   foreach ($terms as $t):
       $h = min(100, max(0, $t['val'] / 20 * 100));
   ?>
   <div class="bar-group">
    <div class="bar-pair"><div class="bar" style="height:<?= $h ?>%"></div></div>
    <div class="bar-label"><?= htmlspecialchars($t['label']) ?></div>
    <b style="font-size:11px"><?= number_format($t['val'], 1) ?></b>
   </div>
   <?php endforeach; ?>
  </div>
  <div class="legend"><span><i class="dot" style="background:#78a5d4"></i>Điểm trung bình (thang 0–20)</span></div>
 </div>

 <div class="card">
  <h3>Phân loại kết quả cuối kỳ</h3>
  <div class="donut-wrap">
   <div class="donut" data-total="<?= $total ?>" style="background:conic-gradient(#70b89b 0 <?= $passPct ?>%,#e9b76b <?= $passPct ?>% 100%)"></div>
   <div class="legend-list">
    <div><i class="dot" style="background:#70b89b"></i>Đạt (&ge; 10): <b><?= $pass ?></b> (<?= $passPct ?>%)</div>
    <div><i class="dot" style="background:#e9b76b"></i>Chưa đạt (&lt; 10): <b><?= $fail ?></b> (<?= $total > 0 ? round(100 - $passPct, 1) : 0 ?>%)</div>
   </div>
  </div>
 </div>
</div>

<div class="card" style="margin-top:16px">
 <h3>Bản ghi mới nhất</h3>
 <div class="table-wrap">
  <table>
   <thead>
    <tr>
     <th>Mã bản ghi</th><th>Giới tính</th><th>Tuổi</th><th>Trường</th><th>Môn học</th><th>Điểm kỳ 1</th><th>Điểm kỳ 2</th><th>Điểm cuối kỳ</th><th>Trạng thái</th>
    </tr>
   </thead>
   <tbody>
    <?php if (empty($records)): ?>
     <tr><td colspan="9" class="empty">Chưa có dữ liệu trong cơ sở dữ liệu</td></tr>
    <?php else: foreach ($records as $r): ?>
     <tr>
      <td><b><?= htmlspecialchars($r['record_code']) ?></b></td>
      <td><?= $r['sex'] === 'F' ? 'Nữ' : 'Nam' ?></td>
      <td><?= (int)$r['age'] ?></td>
      <td><?= htmlspecialchars($r['school']) ?></td>
      <td><?= htmlspecialchars($r['subject_name']) ?></td>
      <td><?= number_format((float)$r['G1'], 1) ?></td>
      <td><?= number_format((float)$r['G2'], 1) ?></td>
      <td><b><?= number_format((float)$r['G3'], 1) ?></b></td>
      <td>
       <?php if ((float)$r['G3'] >= 10): ?>
        <span class="pill good">Đạt</span>
       <?php else: ?>
        <span class="pill warn">Chưa đạt</span>
       <?php endif; ?>
      </td>
     </tr>
    <?php endforeach; endif; ?>
   </tbody>
  </table>
 </div>
</div>
