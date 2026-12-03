<?php
// POST /api/newsletter.php + /api/apply.php + /api/upload.php (admin image upload)
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/helpers.php';
header('Content-Type: application/json');
$path = basename($_SERVER['SCRIPT_NAME']);
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); echo json_encode(['error'=>'Method not allowed']); exit; }
try {
if ($path === 'newsletter.php') {
  $in = json_decode(file_get_contents('php://input'), true) ?: $_POST;
  $email = trim($in['email'] ?? '');
  if (!filter_var($email, FILTER_VALIDATE_EMAIL)) { http_response_code(400); echo json_encode(['error'=>'Valid email required']); exit; }
  db()->prepare('INSERT IGNORE INTO newsletter_subscribers (id,email) VALUES (?,?)')->execute([uid('c'), strtolower($email)]);
  echo json_encode(['ok'=>true]);
} elseif ($path === 'apply.php') {
  if (!ratelimit('apply', 8, 3600)) { http_response_code(429); echo json_encode(['error'=>'Too many requests']); exit; }
  $job_id = trim($_POST['job_id'] ?? '');
  $name = trim($_POST['name'] ?? ''); $email = trim($_POST['email'] ?? '');
  if (strlen($name) < 2) { http_response_code(400); echo json_encode(['error'=>'Name required']); exit; }
  if (!filter_var($email, FILTER_VALIDATE_EMAIL)) { http_response_code(400); echo json_encode(['error'=>'Valid email required']); exit; }
  $cvUrl = null;
  if (!empty($_FILES['cv']) && $_FILES['cv']['error'] === 0) {
    $ext = strtolower(pathinfo($_FILES['cv']['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, ['pdf','docx'])) { http_response_code(400); echo json_encode(['error'=>'CV must be PDF or DOCX']); exit; }
    if (!is_dir(UPLOAD_DIR)) @mkdir(UPLOAD_DIR, 0755, true);
    $safe = preg_replace('/[^a-zA-Z0-9._-]/','_', basename($_FILES['cv']['name']));
    $dest = UPLOAD_DIR . '/cv_' . date('Ym') . '_' . $safe;
    if (move_uploaded_file($_FILES['cv']['tmp_name'], $dest)) $cvUrl = '/uploads/' . basename($dest);
  }
  db()->prepare('INSERT INTO job_applications (id,job_id,name,email,phone,cv_url,cover_letter,linked_in) VALUES (?,?,?,?,?,?,?,?)')->execute([uid('c'),$job_id,substr($name,0,100),$email,substr(trim($_POST['phone']??''),0,30) ?: null,$cvUrl,substr(trim($_POST['coverLetter']??$_POST['cover_letter']??''),0,5000) ?: null,substr(trim($_POST['linkedIn']??''),0,500) ?: null]);
  send_notification(ADMIN_EMAIL, "Job application: $name", "Job: $job_id\nName: $name\nEmail: $email");
  echo json_encode(['ok'=>true]);
}
} catch (Throwable $e) { http_response_code(500); echo json_encode(['error'=>'Database unavailable']); }
