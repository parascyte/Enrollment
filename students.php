<?php
require 'db.php';
$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = trim($_POST['student_id']); $name = trim($_POST['full_name']); $prog = trim($_POST['program']);
    if ($id === '' || $name === '' || $prog === '') {
        $msg = "<p class='err'>All fields are required.</p>";
    } else {
        $chk = $pdo->prepare("SELECT 1 FROM students WHERE student_id=?");
        $chk->execute([$id]);
        if ($chk->fetch()) {
            $msg = "<p class='err'>Student ID already exists.</p>";
        } else {
            $pdo->prepare("INSERT INTO students VALUES (?,?,?)")->execute([$id, $name, $prog]);
            $msg = "<p class='ok'>Student registered.</p>";
        }
    }
}
$students = $pdo->query("SELECT * FROM students ORDER BY full_name")->fetchAll();
header_html('Register Students'); echo $msg; ?>
<form method="post" class="card form-card">
  <div class="form-grid">
    <div class="field"><label for="student_id">Student ID</label><input id="student_id" name="student_id" placeholder="e.g. 2024-0001" required></div>
    <div class="field"><label for="full_name">Full Name</label><input id="full_name" name="full_name" placeholder="Enter full name" required></div>
    <div class="field"><label for="program">Program</label><input id="program" name="program" placeholder="e.g. BS Information Technology" required></div>
  </div>
  <div class="form-actions"><button type="submit">Register Student</button></div>
</form>
<section class="card table-card">
  <div class="table-heading"><h3>Registered Students</h3><span class="count-badge"><?= count($students) ?> records</span></div>
  <div class="scroll"><table><thead><tr><th>Student ID</th><th>Full Name</th><th>Program</th></tr></thead><tbody>
<?php foreach ($students as $s): ?>
<tr><td><strong><?= e($s['student_id']) ?></strong></td><td><?= e($s['full_name']) ?></td><td><?= e($s['program']) ?></td></tr>
<?php endforeach; if (!$students): ?><tr><td colspan="3" class="empty">No student records yet.</td></tr><?php endif; ?></tbody></table></div>
</section>
<?php footer_html();
