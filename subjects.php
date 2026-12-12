<?php
require 'db.php';

// Auto-generate the next subject code: SUBJ-001, SUBJ-002, ...
function next_subject_code(PDO $pdo) {
    $max = $pdo->query("SELECT MAX(CAST(SUBSTRING(subject_code, 6) AS UNSIGNED))
                        FROM subjects WHERE subject_code LIKE 'SUBJ-%'")->fetchColumn();
    return sprintf('SUBJ-%03d', ((int)$max) + 1);
}

$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['subject_title']); $units = (int)$_POST['units'];
    if ($title === '' || $units < 1) {
        $msg = "<div class='err'>Fill in all fields (units must be 1 or more).</div>";
    } else {
        // Retry once in case two users save at the same moment
        for ($try = 0; $try < 2; $try++) {
            $code = next_subject_code($pdo);
            try {
                $pdo->prepare("INSERT INTO subjects VALUES (?,?,?)")->execute([$code, $title, $units]);
                $msg = "<div class='ok'>Subject added with code <b>" . e($code) . "</b>.</div>";
                break;
            } catch (PDOException $ex) {
                if ($ex->getCode() !== '23000' || $try === 1) {
                    $msg = "<div class='err'>Could not save the subject. Please try again.</div>";
                }
            }
        }
    }
}
$subjects = $pdo->query("SELECT * FROM subjects ORDER BY subject_code")->fetchAll();
header_html('Add Available Subjects'); echo $msg; ?>
<form method="post" class="card form-card">
  <div class="form-grid">
    <div class="field"><label for="subject_code">Subject Code</label><input id="subject_code" value="<?= e(next_subject_code($pdo)) ?>" readonly></div>
    <div class="field"><label for="subject_title">Subject Title</label><input id="subject_title" name="subject_title" placeholder="e.g. Web Development with PHP" required></div>
    <div class="field"><label for="units">Units</label><input id="units" name="units" type="number" min="1" placeholder="e.g. 3" required></div>
  </div>
  <div class="form-actions"><button type="submit">Add Subject</button></div>
</form>
<section class="card table-card">
  <div class="table-heading"><h3>Available Subjects</h3><span class="count-badge"><?= count($subjects) ?> records</span></div>
  <div class="scroll"><table><thead><tr><th>Code</th><th>Title</th><th>Units</th></tr></thead><tbody>
<?php foreach ($subjects as $s): ?>
<tr><td><strong><?= e($s['subject_code']) ?></strong></td><td><?= e($s['subject_title']) ?></td><td><?= e($s['units']) ?></td></tr>
<?php endforeach; if (!$subjects): ?><tr><td colspan="3" class="empty">No subject records yet.</td></tr><?php endif; ?></tbody></table></div>
</section>
<?php footer_html();
