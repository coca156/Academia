<?php
require_once __DIR__.'/../system/config.php';
require_once __DIR__.'/../system/db.php';

function set_pass(PDO $pdo, string $email, string $plain){
  $hash = password_hash($plain, PASSWORD_ARGON2ID);
  $st = $pdo->prepare("UPDATE users SET pass_hash=? WHERE email=?");
  $st->execute([$hash, $email]);
  echo "Updated: {$email} -> {$plain}<br>";
}

set_pass($pdo, 'admin@demo.test', 'Admin123*');
set_pass($pdo, 'maestro@demo.test', 'Maestro123*');
set_pass($pdo, 'estudiante@demo.test', 'Estudiante123*');

echo "<hr><a href='".url_to('auth/login')."'>Ir al login</a>";
