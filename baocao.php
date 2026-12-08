<div class="page-title">
 <div>
  <h1>Báo cáo thống kê</h1>
  <div class="sub">Tổng hợp các chỉ số định lượng phục vụ báo cáo đồ án môn Lập trình Web.</div>
 </div>
 <button class="btn" onclick="window.print()">In báo cáo</button>
</div>

<div class="card">
 <h3>Báo cáo tổng hợp kết quả học tập</h3>
 <div class="report-row"><span>Tổng số bản ghi trong CSDL</span><b><?= (int)$stats['total_records'] ?></b></div>
 <div class="report-row"><span>Điểm trung bình giai đoạn 1 (G1)</span><b><?= number_format((float)$stats['avg_g1'], 2) ?> / 20</b></div>
 <div class="report-row"><span>Điểm trung bình giai đoạn 2 (G2)</span><b><?= number_format((float)$stats['avg_g2'], 2) ?> / 20</b></div>
 <div class="report-row"><span>Điểm trung bình cuối kỳ (G3)</span><b><?= number_format((float)$stats['avg_g3'], 2) ?> / 20</b></div>
 <div class="report-row"><span>Số bản ghi đạt quy ước (G3 &ge; 10)</span><b><?= (int)$stats['pass_count'] ?></b></div>
 <div class="report-row"><span>Số bản ghi chưa đạt (G3 &lt; 10)</span><b><?= (int)$stats['fail_count'] ?></b></div>
 <p class="sub" style="margin-top:18px">Ngày xuất báo cáo: <?= date('d/m/Y H:i') ?>. Nguồn dữ liệu: Student Performance (UCI Machine Learning Repository).</p>
</div>
