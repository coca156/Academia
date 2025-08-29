<?php
function base_url(string $path=''): string { return (defined('BASE_URI')? BASE_URI:'').$path; }
function url_to(string $route): string { $b = defined('BASE_URI')? BASE_URI:''; return $b.'/index.php?route='.ltrim($route,'/'); }
function h($s){ return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }

function current_user(){ return $_SESSION['user'] ?? null; }
function current_role(){ return $_SESSION['user']['rol'] ?? null; }
function require_login(){ if(!current_user()){ header('Location: '.url_to('auth/login')); exit; } }
function require_role(array $roles){ require_login(); if(!in_array(current_role(), $roles, true)){ http_response_code(403); die('Acceso denegado'); } }

function flash_set(string $key, string $msg){ $_SESSION['_flash'][$key] = $msg; }
function flash_get(string $key){ if(isset($_SESSION['_flash'][$key])){ $m=$_SESSION['_flash'][$key]; unset($_SESSION['_flash'][$key]); return $m; } return null; }