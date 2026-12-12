<?php
require 'db.php';
$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $sid = $_POST['student_id'] ?? ''; $code = $_POST['subject_code'] ?? '';
    if ($sid === '' || $code === '') {
        $msg = "<p class='err'>Select a student and a subject.</p>";
    } else {
        // Prevent duplicate enrollments
        $chk = $pdo->prepare("SELECT 1 FROM enrollments WHERE student_id=? AND subject_code=?");
        $chk->execute([$sid, $code]);
        if ($chk->fetch()) {
            $msg = "<p class='err'>This student is already enrolled in that subject.</p>";
        } else {
            $pdo->prepare("INSERT INTO enrollments (student_id, subject_code) VALUES (?,?)")->execute([$sid, $code]);
            $msg = "<p class='ok'>Enrollment saved.</p>";
        }
    }
}
$students = $pdo->query("SELECT * FROM students ORDER BY full_name")->fetchAll();
$subjects = $pdo->query("SELECT * FROM subjects ORDER BY subject_code")->fetchAll();
header_html('Subject Enrollment'); echo $msg; ?>
<form method="post" class="card form-card">
  <div class="enrollment-grid">
    <div class="field"><label for="student_id">Select Student</label>
      <select id="student_id" name="student_id" required><option value="">Choose a student</option>
      <?php foreach ($students as $s): ?>
        <option value="<?= e($s['student_id']) ?>"><?= e($s['student_id'] . ' - ' . $s['full_name']) ?></option>
      <?php endforeach; ?></select>
    </div>
    <div class="field"><label for="subject_code">Select Subject</label>
      <select id="subject_code" name="subject_code" required><option value="">Choose a subject</option>
      <?php foreach ($subjects as $s): ?>
        <option value="<?= e($s['subject_code']) ?>"><?= e($s['subject_code'] . ' - ' . $s['subject_title']) ?></option>
      <?php endforeach; ?></select>
    </div>
  </div>
  <div class="form-actions"><button type="submit">Save Enrollment</button></div>
</form>
<?php footer_html();
