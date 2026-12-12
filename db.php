<?php
// Database connection + shared layout
$pdo = new PDO('mysql:host=localhost;dbname=enrollment_db;charset=utf8mb4', 'root', '', [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
]);

function e($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }

function header_html($title) {
    $page = basename($_SERVER['SCRIPT_NAME']);
    $links = [
        'students.php' => ['Students', 'people'],
        'subjects.php' => ['Subjects', 'book'],
        'enrollment.php' => ['Enrollment', 'check'],
        'report.php' => ['Reports', 'chart']
    ];
    $descriptions = [
        'Register Students' => 'Create and manage student records.',
        'Add Available Subjects' => 'Maintain the subjects offered for enrollment.',
        'Subject Enrollment' => 'Assign students to available subjects.',
        'Enrollment Report' => 'Review enrollment records and student activity.'
    ];
    echo "<!DOCTYPE html><html lang='en'><head><meta charset='utf-8'>
<meta name='viewport' content='width=device-width, initial-scale=1'>
<title>" . e($title) . " | Enrollment System</title>
<style>
:root{--primary:#7a1c1c;--primary-dark:#541414;--accent:#d8a20b;--bg:#f5f6f8;--card:#fff;--text:#1f2937;--muted:#667085;--line:#e6e8ec;--success:#067647;--danger:#b42318}
*{box-sizing:border-box}
body{margin:0;background:var(--bg);color:var(--text);font-family:Inter,'Segoe UI',system-ui,-apple-system,sans-serif;line-height:1.5}
.topbar{height:72px;background:var(--primary);color:#fff;box-shadow:0 2px 10px rgba(35,20,20,.12)}
.topbar .in{height:100%;max-width:1180px;margin:0 auto;padding:0 24px;display:flex;align-items:center;justify-content:space-between;gap:24px}
.brand{display:flex;align-items:center;gap:12px;font-size:17px;font-weight:750;letter-spacing:-.2px;white-space:nowrap}
.brand-mark{width:38px;height:38px;border:1px solid rgba(255,255,255,.24);border-radius:9px;display:grid;place-items:center;background:rgba(255,255,255,.08);font-size:18px}
.brand span{color:#f4c95d}
nav{display:flex;height:100%;align-items:center;gap:4px}
nav a{height:40px;display:flex;align-items:center;gap:7px;color:rgba(255,255,255,.82);text-decoration:none;padding:0 13px;border-radius:8px;font-size:13px;font-weight:650;transition:.15s ease}
nav a:hover{background:rgba(255,255,255,.1);color:#fff}
nav a.active{background:#fff;color:var(--primary);box-shadow:0 2px 8px rgba(0,0,0,.12)}
.nav-dot{width:6px;height:6px;border-radius:50%;background:currentColor;opacity:.65}
main{max-width:1180px;margin:0 auto;padding:34px 24px 48px}
.page-heading{display:flex;align-items:end;justify-content:space-between;margin-bottom:22px}
.page-heading h1{margin:0;font-size:28px;line-height:1.2;letter-spacing:-.7px;color:#292d33}
.page-heading p{margin:7px 0 0;color:var(--muted);font-size:14px}
.card{background:var(--card);border:1px solid var(--line);border-radius:12px;box-shadow:0 1px 2px rgba(16,24,40,.04)}
.form-card{padding:20px;margin-bottom:24px}
.form-grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:16px}
.form-grid .field{min-width:0}
.enrollment-grid{display:grid;grid-template-columns:1fr 1fr;gap:16px}
.full-field{grid-column:1/-1}
label{display:block;font-size:12px;font-weight:700;color:#344054;margin:0 0 7px}
input,select{width:100%;height:43px;padding:9px 12px;border:1px solid #d0d5dd;border-radius:8px;font-size:14px;background:#fff;color:var(--text);transition:.15s}
input::placeholder{color:#98a2b3}
input:focus,select:focus{outline:none;border-color:#9c4141;box-shadow:0 0 0 3px rgba(122,28,28,.11)}
input[readonly]{background:#f8f9fa;color:#667085}
.form-actions{display:flex;justify-content:flex-end;margin-top:16px}
button{min-width:150px;height:43px;padding:0 18px;border:0;border-radius:8px;background:var(--primary);color:#fff;font-size:14px;font-weight:700;cursor:pointer;box-shadow:0 1px 2px rgba(16,24,40,.08);transition:.15s}
button:hover{background:var(--primary-dark);transform:translateY(-1px)}
.table-card{overflow:hidden}
.table-heading{padding:16px 20px;border-bottom:1px solid var(--line);display:flex;align-items:center;justify-content:space-between}
.table-heading h3{margin:0;font-size:15px;color:#344054}
.count-badge{background:#f2f4f7;border:1px solid #e4e7ec;border-radius:999px;padding:3px 9px;font-size:12px;font-weight:700;color:#475467}
.scroll{overflow-x:auto}
table{width:100%;border-collapse:collapse;font-size:13px}
th{background:#f9fafb;color:#667085;text-transform:uppercase;font-size:11px;letter-spacing:.55px;text-align:left;padding:11px 16px;border-bottom:1px solid var(--line);white-space:nowrap}
td{padding:13px 16px;border-bottom:1px solid var(--line);color:#344054}
tr:last-child td{border-bottom:0}
tbody tr:hover td{background:#fcfafa}
.ok,.err{border-radius:9px;padding:12px 14px;margin:0 0 16px;font-size:13px;font-weight:650}
.ok{background:#ecfdf3;color:var(--success);border:1px solid #abefc6}
.err{background:#fef3f2;color:var(--danger);border:1px solid #fecdca}
.stats{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:16px;margin-bottom:20px}
.stat{background:var(--card);border:1px solid var(--line);border-radius:12px;padding:18px 20px;box-shadow:0 1px 2px rgba(16,24,40,.04)}
.stat-label{color:var(--muted);font-size:12px;font-weight:700;text-transform:uppercase;letter-spacing:.45px}
.stat b{display:block;margin-top:5px;font-size:27px;line-height:1;color:var(--primary);letter-spacing:-.5px}
.empty{text-align:center!important;color:var(--muted)!important;padding:36px!important}
footer{text-align:center;color:#98a2b3;font-size:12px;padding:18px 24px 28px}
@media(max-width:780px){
.topbar{height:auto}.topbar .in{padding:12px 16px;align-items:flex-start}.brand{height:40px}.brand-name{display:none}nav{max-width:calc(100vw - 78px);overflow-x:auto}nav a{padding:0 9px}.nav-dot{display:none}
main{padding:24px 16px 36px}.page-heading h1{font-size:24px}.form-grid,.stats{grid-template-columns:1fr}.enrollment-grid{grid-template-columns:1fr}.full-field{grid-column:auto}.form-card{padding:16px}.form-actions button{width:100%}
}
</style></head><body>
<div class='topbar'><div class='in'>
<div class='brand'><div class='brand-mark'>SE</div><div class='brand-name'>Subject <span>Enrollment</span></div></div><nav>";
    foreach ($links as $f => $navInfo) {
        echo "<a href='$f'" . ($f === $page ? " class='active'" : "") . "><span class='nav-dot'></span>" . e($navInfo[0]) . "</a>";
    }
    echo "</nav></div></div><main><div class='page-heading'><div><h1>" . e($title) . "</h1><p>" . e($descriptions[$title] ?? '') . "</p></div></div>";
}
function footer_html() { echo "</main><footer>Subject Enrollment System &middot; Academic Information Portal</footer></body></html>"; }
