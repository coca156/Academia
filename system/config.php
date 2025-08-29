<?php
// Config básico (sin strict_types para evitar conflictos)
date_default_timezone_set('America/Guatemala');

// BASE_URI para subcarpeta
$__base = rtrim(dirname($_SERVER['SCRIPT_NAME'] ?? ''), '/');
if ($__base === '/') { $__base = ''; }
define('BASE_URI', $__base);

define('APP_NAME', 'Academia LMS');
define('APP_SHORT', 'LMS');

// Sesión segura
session_name('lmsdrop_sess');
session_start([
  'cookie_httponly' => true,
  'cookie_secure'   => isset($_SERVER['HTTPS']),
  'cookie_samesite' => 'Lax',
]);

// CSRF
define('CSRF_KEY', 'replace-this-key');
function csrf_token(): string { if (empty($_SESSION['_csrf'])) $_SESSION['_csrf']=bin2hex(random_bytes(32)); return hash_hmac('sha256', $_SESSION['_csrf'], CSRF_KEY); }
function csrf_field(): string { return '<input type="hidden" name="_csrf" value="'.htmlspecialchars(csrf_token(),ENT_QUOTES,'UTF-8').'">'; }
function csrf_check($t): bool { if(!$t||empty($_SESSION['_csrf'])) return false; return hash_equals(hash_hmac('sha256',$_SESSION['_csrf'],CSRF_KEY), $t); }