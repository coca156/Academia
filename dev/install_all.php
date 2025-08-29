<?php
require_once __DIR__.'/../system/config.php';
require_once __DIR__.'/../system/db.php';
$schema = file_get_contents(__DIR__.'/../sql/schema.sql');
$seed   = file_get_contents(__DIR__.'/../sql/seed.sql');
try{
  $pdo->beginTransaction();
  $pdo->exec($schema);
  $pdo->exec($seed);
  $pdo->commit();
  echo "DB instalada (schema + seed).<br>";
  echo "<a href='".url_to('auth/login')."'>Ir al login</a>";
}catch(Throwable $e){
  if($pdo->inTransaction()) $pdo->rollBack();
  http_response_code(500); echo "Error: ".$e->getMessage();
}