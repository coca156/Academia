<?php
require_once __DIR__.'/../system/config.php';
require_once __DIR__.'/../system/db.php';
$teacher = $pdo->query("SELECT id FROM users WHERE email='maestro@demo.test'")->fetchColumn();
$student = $pdo->query("SELECT id FROM users WHERE email='estudiante@demo.test'")->fetchColumn();
if(!$teacher||!$student){ die('Crea usuarios primero'); }
$pdo->exec("INSERT INTO courses (nombre,descripcion,enlace,estado,created_by) VALUES ('Matemática Básica','Aritmética y álgebra','https://meet.example.com/matematica',1,$teacher)");
$pdo->exec("INSERT INTO courses (nombre,descripcion,enlace,estado,created_by) VALUES ('Introducción a Redes','OSI, TCP/IP','https://meet.example.com/redes',1,$teacher)");
$mate = $pdo->query("SELECT id FROM courses WHERE nombre='Matemática Básica'")->fetchColumn();
$redes= $pdo->query("SELECT id FROM courses WHERE nombre='Introducción a Redes'")->fetchColumn();
$st=$pdo->prepare("INSERT IGNORE INTO course_user (course_id,user_id,role,estado) VALUES (?,?,?,1)");
$st->execute([$mate,$teacher,'teacher']); $st->execute([$redes,$teacher,'teacher']);
$st->execute([$mate,$student,'student']); $st->execute([$redes,$student,'student']);
echo "Cursos y matrículas creados.<br><a href='".url_to('teacher/tasks')."'>Ir a Tareas</a>";