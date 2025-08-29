
<h3 class="mb-3">Materiales</h3>
<div class="table-responsive">
  <table class="table align-middle">
    <thead><tr><th>#</th><th>Archivo</th><th>Curso</th><th>Publicado</th><th>Descargar</th></tr></thead>
    <tbody>
    <?php foreach (($rows ?? []) as $i => $r): ?>
      <tr>
        <td><?= $i+1 ?></td>
        <td><?= h($r['titulo'] ?? $r['archivo'] ?? 'Material') ?></td>
        <td><?= h($r['curso']) ?></td>
        <td><?= h($r['created_at'] ?? '') ?></td>
        <td>
          <?php if (!empty($r['archivo'])): ?>
            <a class="btn btn-sm btn-outline-primary" target="_blank" href="<?= h('/storage/materials/'.$r['archivo']) ?>">Descargar</a>
          <?php else: ?>—<?php endif; ?>
        </td>
      </tr>
    <?php endforeach; if (empty($rows)): ?>
      <tr><td colspan="5" class="text-center text-muted">Sin materiales disponibles.</td></tr>
    <?php endif; ?>
    </tbody>
  </table>
</div>
