<?php
// Admin image upload — returns JSON {url}. Used for featured images.
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/../includes/auth.php';
header('Content-Type: application/json');
require_login();
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || empty($_FILES['file'])) { http_response_code(400); echo json_encode(['error'=>'No file']); exit; }
$f = $_FILES['file'];
$ext = strtolower(pathinfo($f['name'], PATHINFO_EXTENSION));
if (!in_array($ext, ['png','jpg','jpeg','webp'])) { http_response_code(400); echo json_encode(['error'=>'Only PNG/JPG/WEBP']); exit; }
if ($f['size'] > MAX_UPLOAD_MB*1024*1024) { http_response_code(400); echo json_encode(['error'=>'Max 10MB']); exit; }
if (!is_dir(UPLOAD_DIR)) @mkdir(UPLOAD_DIR, 0755, true);
$safe = preg_replace('/[^a-zA-Z0-9._-]/','_', basename($f['name']));
$dest = UPLOAD_DIR . '/' . date('Ym') . '_img_' . $safe;
if (!move_uploaded_file($f['tmp_name'], $dest)) { http_response_code(500); echo json_encode(['error'=>'Upload failed']); exit; }
echo json_encode(['ok'=>true,'url'=>'/uploads/'.basename($dest)]);
