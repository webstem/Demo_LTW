<div class="page-title">
 <div>
  <h1>Phân tích kết quả</h1>
  <div class="sub">Thống kê mô tả điểm trung bình theo kỳ và so sánh giữa các môn học.</div>
 </div>
</div>

<div class="grid stats">
 <div class="card"><div class="stat-label">Trung bình kỳ 1 (G1)</div><div class="stat-value"><?= number_format((float)$stats['avg_g1'], 2) ?></div><div class="stat-foot">Thang điểm 20</div></div>
 <div class="card"><div class="stat-label">Trung bình kỳ 2 (G2)</div><div class="stat-value"><?= number_format((float)$stats['avg_g2'], 2) ?></div><div class="stat-foot">Thang điểm 20</div></div>
 <div class="card"><div class="stat-label">Trung bình cuối kỳ (G3)</div><div class="stat-value"><?= number_format((float)$stats['avg_g3'], 2) ?></div><div class="stat-foot">Thang điểm 20</div></div>
 <div class="card"><div class="stat-label">Tổng số bản ghi</div><div class="stat-value"><?= (int)$stats['total_records'] ?></div><div class="stat-foot">Dữ liệu MySQL</div></div>
</div>

<div class="grid two">
 <div class="card">
  <h3>Biểu đồ so sánh điểm trung bình các kỳ</h3>
  <div class="chart">
   <?php
   $terms = [
       ['label' => 'Giai đoạn 1', 'val' => (float)$stats['avg_g1']],
       ['label' => 'Giai đoạn 2', 'val' => (float)$stats['avg_g2']],
       ['label' => 'Cuối kỳ',     'val' => (float)$stats['avg_g3']],
   ];
   foreach ($terms as $t):
       $h = min(100, max(0, $t['val'] / 20 * 100));
   ?>
   <div class="bar-group">
    <div class="bar-pair"><div class="bar" style="height:<?= $h ?>%"></div></div>
    <div class="bar-label"><?= htmlspecialchars($t['label']) ?></div>
    <b style="font-size:11px"><?= number_format($t['val'], 2) ?></b>
   </div>
   <?php endforeach; ?>
  </div>
 </div>

 <div class="card">
  <h3>Điểm cuối kỳ (G3) trung bình theo môn học</h3>
  <?php foreach ($subjectStats as $s): ?>
   <div class="report-row">
    <span><?= htmlspecialchars($s['subject_name']) ?> (<?= (int)$s['record_count'] ?> bản ghi)</span>
    <b><?= number_format((float)$s['avg_g3'], 2) ?> / 20</b>
   </div>
  <?php endforeach; ?>
  <p class="sub" style="margin-top:14px">Dữ liệu được tổng hợp trực tiếp từ hai bảng <code>subjects</code> và <code>grades</code>.</p>
 </div>
</div>
