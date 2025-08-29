<?php
require_once __DIR__.'/../system/config.php';
require_once __DIR__.'/../system/db.php';
function add($pdo,$n,$e,$p,$r){ $st=$pdo->prepare("SELECT id FROM users WHERE email=?"); $st->execute([$e]); if($st->fetch()){ echo "Ya existe: $e<br>"; return; } $h=password_hash($p,PASSWORD_ARGON2ID); $ins=$pdo->prepare("INSERT INTO users(nombre,email,pass_hash,rol,estado) VALUES(?,?,?,?,1)"); $ins->execute([$n,$e,$h,$r]); echo "Creado: $e / $p / rol=$r<br>"; }
add($pdo,'Admin Demo','admin@demo.test','Admin123*','admin');
add($pdo,'Maestro Demo','maestro@demo.test','Maestro123*','teacher');
add($pdo,'Estudiante Demo','estudiante@demo.test','Estudiante123*','student');
echo "<hr><a href='".url_to('auth/login')."'>Ir al login</a>";