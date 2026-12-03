<?php
// POST /api/quote-upload.php — second-step attachments (mirrors quotes/[id]/attachments)
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/helpers.php';
header('Content-Type: application/json');
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); echo json_encode(['error'=>'Method not allowed']); exit; }
$qid = trim($_POST['quote_id'] ?? $_POST['quoteId'] ?? '');
if (!$qid) { http_response_code(400); echo json_encode(['error'=>'quote_id required']); exit; }
try {
  $st = db()->prepare('SELECT id FROM quote_requests WHERE id=? LIMIT 1'); $st->execute([$qid]);
  if (!$st->fetch()) { http_response_code(404); echo json_encode(['error'=>'Quote not found']); exit; }
} catch (Throwable $e) { http_response_code(500); echo json_encode(['error'=>'DB error']); exit; }
if (empty($_FILES['files'])) { http_response_code(400); echo json_encode(['error'=>'No files']); exit; }
if (!is_dir(UPLOAD_DIR)) @mkdir(UPLOAD_DIR, 0755, true);
$list = is_array($_FILES['files']['name'] ?? null) ? array_map(fn($i) => ['name'=>$_FILES['files']['name'][$i],'tmp_name'=>$_FILES['files']['tmp_name'][$i],'size'=>$_FILES['files']['size'][$i],'type'=>$_FILES['files']['type'][$i],'error'=>$_FILES['files']['error'][$i]], array_keys($_FILES['files']['name'])) : [$_FILES['files']];
$list = array_slice($list, 0, 8); $saved = [];
foreach ($list as $f) {
  if (($f['error'] ?? 1) !== 0) continue;
  $ext = strtolower(pathinfo($f['name'], PATHINFO_EXTENSION));
  if (!in_array($ext, ALLOWED_EXT)) { http_response_code(400); echo json_encode(['error'=>"\"{$f['name']}\": only PDF, DOCX, XLSX, DWG, DXF or images up to 10MB"]); exit; }
  if ($f['size'] > MAX_UPLOAD_MB*1024*1024) { http_response_code(400); echo json_encode(['error'=>"\"{$f['name']}\" exceeds 10MB"]); exit; }
  $safe = preg_replace('/[^a-zA-Z0-9._-]/','_', basename($f['name']));
  $dest = UPLOAD_DIR . '/' . date('Ym') . '_' . $qid . '_' . $safe;
  if (move_uploaded_file($f['tmp_name'], $dest)) {
    db()->prepare('INSERT INTO quote_attachments (id,quote_request_id,file_name,file_url,mime_type,size) VALUES (?,?,?,?,?,?)')->execute([uid('c'),$qid,$safe,'/uploads/'.basename($dest),$f['type'] ?? 'application/octet-stream',(int)$f['size']]);
    $saved[] = $safe;
  }
}
echo json_encode(['ok'=>true,'files'=>$saved]);
