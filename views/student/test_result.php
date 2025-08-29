<?php $porc = ($result['puntaje_total']>0) ? round($result['puntaje_obtenido']*100/$result['puntaje_total'],2) : 0; ?>
<h3 class="mb-3">Resultado de prueba</h3>
<ul class="list-group mb-3">
  <li class="list-group-item"><strong>Prueba:</strong> <?= h($result['titulo'] ?? '') ?></li>
  <li class="list-group-item"><strong>Total:</strong> <?= (float)$result['puntaje_total'] ?></li>
  <li class="list-group-item"><strong>Obtenido:</strong> <?= (float)$result['puntaje_obtenido'] ?></li>
  <li class="list-group-item"><strong>Porcentaje:</strong> <?= $porc ?>%</li>
</ul>
<a class="btn btn-primary" href="<?= url_to('student/tests') ?>">Volver a pruebas</a>
