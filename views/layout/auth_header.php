<?php /* Auth minimal layout (no sidebar) */ ?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= APP_NAME ?> — Iniciar sesión</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
  <style>
    :root{
      --brand:#0d6efd;
      --brand-600:#0b5ed7;
      --muted:#6c757d;
      --ring: 0 8px 40px rgba(13,110,253,.18);
    }
    html,body{height:100%;}
    body{background:#fff;}
    .auth-shell{display:grid;grid-template-columns: 1fr 1fr; min-height:100vh;}
    .auth-left{
      color:#fff; background: radial-gradient(1200px 1200px at -10% -10%, rgba(255,255,255,.08) 0, transparent 50%),
                 linear-gradient(135deg, #0f5ae7 0%, #0a49cc 55%, #083fb9 100%);
      padding: clamp(24px, 5vw, 48px);
      display:flex; flex-direction:column; justify-content:space-between;
    }
    .auth-brand{display:flex; align-items:center; gap:.6rem; font-weight:700;}
    .auth-stats{margin-top:clamp(24px, 6vh, 56px);}
    .stat{font-size:clamp(28px, 6vw, 52px); font-weight:800; line-height:1.1;}
    .stat-line{height:1px; background:rgba(255,255,255,.35); margin:14px 0 22px;}
    .rating{opacity:.9; display:flex; gap:16px; align-items:center; font-size:14px;}
    .auth-right{display:flex; align-items:center; justify-content:center; padding: clamp(24px, 4vw, 48px);}
    .auth-card{width: min(420px, 92vw);}
    .auth-title{font-weight:800;}
    .form-control, .form-select{border-radius:12px;}
    .btn-brand{background:var(--brand); border-color:var(--brand); box-shadow: var(--ring);}
    .btn-brand:hover{background:var(--brand-600); border-color:var(--brand-600);}
    .btn-google{background:#fff; border:1px solid #e6e6e6;}
    .lang{position:absolute; top:20px; right:24px;}
    @media (max-width: 992px){
      .auth-shell{grid-template-columns: 1fr;}
      .auth-left{display:none;}
    }
  </style>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" integrity="sha512-Xx" crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>
<body>
<div class="auth-shell">
