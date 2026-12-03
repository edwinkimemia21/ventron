<?php
// POST /api/quote — mirrors app/api/quotes/route.ts (JSON or multipart)
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/helpers.php';
header('Content-Type: application/json');
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); echo json_encode(['error'=>'Method not allowed']); exit; }
if (!ratelimit('quote', 8, 3600)) { http_response_code(429); echo json_encode(['error'=>'Too many requests']); exit; }

$ct = $_SERVER['CONTENT_TYPE'] ?? '';
$isJson = str_contains($ct, 'application/json');
$in = $isJson ? (json_decode(file_get_contents('php://input'), true) ?: []) : $_POST;
if (!empty($in['website'])) { echo json_encode(['ok'=>true,'id'=>'honeypot']); exit; }

$name = trim($in['name'] ?? ''); $email = trim($in['email'] ?? ''); $phone = trim($in['phone'] ?? '');
$service = trim($in['service'] ?? ''); $description = trim($in['description'] ?? '');
if (strlen($name) < 2 || strlen($name) > 100) { http_response_code(400); echo json_encode(['error'=>'Name 2-100 chars']); exit; }
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) { http_response_code(400); echo json_encode(['error'=>'Valid email required']); exit; }
if (strlen($phone) < 5 || strlen($phone) > 30) { http_response_code(400); echo json_encode(['error'=>'Phone 5-30 chars']); exit; }
if (strlen($service) < 2) { http_response_code(400); echo json_encode(['error'=>'Service required']); exit; }
if (strlen($description) < 20 || strlen($description) > 8000) { http_response_code(400); echo json_encode(['error'=>'Description 20-8000 chars']); exit; }

try {
  $id = uid('c');
  $st = db()->prepare('INSERT INTO quote_requests (id,name,company,email,phone,location,industry,service,description,timeline,budget,notes,status) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?)');
  $st->execute([$id, substr($name,0,100), substr(trim($in['company']??''),0,150) ?: null, $email, substr($phone,0,30), substr(trim($in['location']??''),0,150) ?: null, substr(trim($in['industry']??''),0,100) ?: null, substr($service,0,150), $description, substr(trim($in['timeline']??''),0,100) ?: null, substr(trim($in['budget']??''),0,100) ?: null, substr(trim($in['notes']??''),0,5000) ?: null, 'NEW']);

  // Handle direct file uploads (multipart from quote.php form)
  $saved = [];
  if (!empty($_FILES['files'])) {
    if (!is_dir(UPLOAD_DIR)) @mkdir(UPLOAD_DIR, 0755, true);
    $files = [];
    if (is_array($_FILES['files']['name'])) { foreach ($_FILES['files']['name'] as $i => $n) $files[] = ['name'=>$n,'tmp_name'=>$_FILES['files']['tmp_name'][$i],'size'=>$_FILES['files']['size'][$i],'type'=>$_FILES['files']['type'][$i],'error'=>$_FILES['files']['error'][$i]]; }
    else $files[] = $_FILES['files'];
    $files = array_slice($files, 0, 8);
    foreach ($files as $f) {
      if (($f['error'] ?? 4) !== 0) continue;
      $ext = strtolower(pathinfo($f['name'], PATHINFO_EXTENSION));
      if (!in_array($ext, ALLOWED_EXT) || $f['size'] > MAX_UPLOAD_MB*1024*1024) continue;
      $safe = preg_replace('/[^a-zA-Z0-9._-]/','_', basename($f['name']));
      $dest = UPLOAD_DIR . '/' . date('Ym') . '_' . $id . '_' . $safe;
      if (!is_dir(dirname($dest))) @mkdir(dirname($dest), 0755, true);
      if (move_uploaded_file($f['tmp_name'], $dest)) {
        $aid = uid('c');
        $url = '/uploads/' . basename($dest);
        db()->prepare('INSERT INTO quote_attachments (id,quote_request_id,file_name,file_url,mime_type,size) VALUES (?,?,?,?,?,?)')->execute([$aid,$id,$safe,$url,$f['type'] ?? 'application/octet-stream',(int)$f['size']]);
        $saved[] = $safe;
      }
    }
  }
  send_notification(ADMIN_EMAIL, "New quote request: $name ($service)", "Name: $name\nEmail: $email\nPhone: $phone\nService: $service\n\n$description");
  echo json_encode(['ok'=>true,'id'=>$id,'files'=>$saved]);
} catch (Throwable $e) { http_response_code(500); echo json_encode(['error'=>'Database unavailable']); }
