<?php
// POST /api/contact — mirrors app/api/inquiries/route.ts
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/helpers.php';
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); echo json_encode(['error'=>'Method not allowed']); exit; }
if (!ratelimit('inquiry', 10, 3600)) { http_response_code(429); echo json_encode(['error'=>'Too many requests. Try again later.']); exit; }

$in = json_decode(file_get_contents('php://input'), true) ?: $_POST;
$name = trim($in['name'] ?? ''); $email = trim($in['email'] ?? ''); $message = trim($in['message'] ?? '');
if (!empty($in['website'])) { echo json_encode(['ok'=>true]); exit; } // honeypot
if (strlen($name) < 2 || strlen($name) > 100) { http_response_code(400); echo json_encode(['error'=>'Name must be 2-100 chars']); exit; }
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) { http_response_code(400); echo json_encode(['error'=>'Valid email required']); exit; }
if (strlen($message) < 10 || strlen($message) > 5000) { http_response_code(400); echo json_encode(['error'=>'Message must be 10-5000 chars']); exit; }

try {
  $id = uid('c');
  $st = db()->prepare('INSERT INTO inquiries (id,name,company,email,phone,service,industry,project_location,message,status) VALUES (?,?,?,?,?,?,?,?,?,?)');
  $st->execute([$id, substr($name,0,100), substr(trim($in['company']??''),0,150) ?: null, $email, substr(trim($in['phone']??''),0,30) ?: null, substr(trim($in['service']??''),0,100) ?: null, substr(trim($in['industry']??''),0,100) ?: null, substr(trim($in['projectLocation']??$in['project_location']??''),0,150) ?: null, $message, 'NEW']);
  send_notification(ADMIN_EMAIL, "New enquiry: $name", "Name: $name\nEmail: $email\nService: " . ($in['service']??'') . "\n\n$message");
  echo json_encode(['ok'=>true,'id'=>$id]);
} catch (Throwable $e) { http_response_code(500); echo json_encode(['error'=>'Database unavailable. Email us at ' . SITE_EMAIL]); }
