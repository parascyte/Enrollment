<?php
require 'db.php';
$rows = $pdo->query("SELECT st.student_id, st.full_name, st.program, su.subject_code, su.subject_title, su.units, e.enrolled_at
  FROM enrollments e
  JOIN students st ON st.student_id = e.student_id
  JOIN subjects su ON su.subject_code = e.subject_code
  ORDER BY st.full_name, su.subject_code")->fetchAll();
$total = $pdo->query("SELECT COUNT(DISTINCT student_id) FROM enrollments")->fetchColumn();
$subjectTotal = $pdo->query("SELECT COUNT(DISTINCT subject_code) FROM enrollments")->fetchColumn();
$recordTotal = $pdo->query("SELECT COUNT(*) FROM enrollments")->fetchColumn();
header_html('Enrollment Report'); ?>
<div class="stats">
  <div class="stat"><span class="stat-label">Students Enrolled</span><b><?= (int)$total ?></b></div>
  <div class="stat"><span class="stat-label">Subjects Used</span><b><?= (int)$subjectTotal ?></b></div>
  <div class="stat"><span class="stat-label">Enrollment Records</span><b><?= (int)$recordTotal ?></b></div>
</div>
<section class="card table-card">
<div class="table-heading"><h3>Enrollment Details</h3><span class="count-badge"><?= count($rows) ?> records</span></div>
<div class="scroll"><table>
<thead><tr><th>Student ID</th><th>Name</th><th>Program</th><th>Subject</th><th>Units</th><th>Date</th></tr></thead><tbody>
<?php foreach ($rows as $r): ?>
<tr><td><strong><?= e($r['student_id']) ?></strong></td><td><?= e($r['full_name']) ?></td><td><?= e($r['program']) ?></td>
<td><?= e($r['subject_code'] . ' - ' . $r['subject_title']) ?></td><td><?= e($r['units']) ?></td><td><?= e($r['enrolled_at']) ?></td></tr>
<?php endforeach; if (!$rows): ?><tr><td colspan="6" class="empty">No enrollment records yet.</td></tr><?php endif; ?></tbody></table></div>
</section>
<?php footer_html();
