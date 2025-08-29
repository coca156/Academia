<?php
function ensure_dir(string $dir): void { if (!is_dir($dir)) { @mkdir($dir, 0775, true); } }
function sanitize_filename(string $name): string { $name = preg_replace('/[^A-Za-z0-9._-]+/', '_', $name); return trim($name,'_'); }

function safe_upload(array $file, string $targetDir, array $allowedExt, int $maxBytes = 20971520): string {
  if (($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) { throw new RuntimeException('No file'); }
  if ($file['error'] !== UPLOAD_ERR_OK) { throw new RuntimeException('Upload error: '.$file['error']); }
  if (($file['size'] ?? 0) > $maxBytes) { throw new RuntimeException('Archivo demasiado grande'); }

  $orig = $file['name'] ?? 'file';
  $ext = strtolower(pathinfo($orig, PATHINFO_EXTENSION));
  if (!in_array($ext, $allowedExt, true)) { throw new RuntimeException('Extensión no permitida'); }

  $finfo = new finfo(FILEINFO_MIME_TYPE);
  $mime = $finfo->file($file['tmp_name']);
  // Permite variaciones MIME; validación básica por extensión

  ensure_dir($targetDir);
  $final = sanitize_filename(pathinfo($orig, PATHINFO_FILENAME)).'_'.bin2hex(random_bytes(6)).'.'.$ext;
  $dest = rtrim($targetDir,'/').'/'.$final;
  if (!move_uploaded_file($file['tmp_name'], $dest)) { throw new RuntimeException('No se pudo mover el archivo'); }
  return $final;
}