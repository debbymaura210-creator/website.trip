<?php
// Copy this file to your hosting and fill in real database credentials.
$host = 'localhost';
$db   = 'mountain_explorer';
$user = 'db_user';
$pass = 'db_password';
$dsn = "mysql:host=$host;dbname=$db;charset=utf8mb4";
$options = [PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC, PDO::ATTR_EMULATE_PREPARES=>false];
try { $pdo = new PDO($dsn,$user,$pass,$options); } catch (Throwable $e) { http_response_code(500); exit('Database connection failed.'); }
if (session_status() !== PHP_SESSION_ACTIVE) { session_start(); }
const ADMIN_SESSION = 'mei_admin';
function e($v){ return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
function rupiah($n){ return 'Rp '.number_format((float)$n,0,',','.'); }
function admin_required(){ if (empty($_SESSION[ADMIN_SESSION])) { header('Location: /admin/login.php'); exit; } }
function csrf(){ if(empty($_SESSION['csrf'])) $_SESSION['csrf']=bin2hex(random_bytes(32)); return $_SESSION['csrf']; }
function check_csrf($token){ return hash_equals($_SESSION['csrf'] ?? '', $token ?? ''); }
?>
