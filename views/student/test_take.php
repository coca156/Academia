<h3 class="mb-3">Prueba: <?= h($test['titulo']) ?></h3>
<div class="progress mb-3" style="height:8px;">
  <div id="progressBar" class="progress-bar" role="progressbar" style="width:0%"></div>
</div>

<form method="post" action="<?= url_to('student/test_submit') ?>">
  <input type="hidden" name="test_id" value="<?= (int)$test['id'] ?>">
  <input type="hidden" name="result_id" value="<?= (int)$result_id ?>">

  <?php foreach(($questions ?? []) as $q): $opts = $optionsByQ[$q['id']] ?? []; ?>
    <div class="card p-3 mb-2">
      <div class="fw-semibold mb-2">
        <?= h($q['enunciado']) ?> <span class="text-muted">(<?= h($q['puntos']) ?> pts)</span>
      </div>
      <?php foreach($opts as $o): ?>
        <?php if (($q['tipo'] ?? 'mcq') === 'mcqm'): ?>
          <div class="form-check">
            <input class="form-check-input" type="checkbox"
                   name="ans[<?= (int)$q['id'] ?>][]" id="q<?= (int)$q['id'] ?>o<?= (int)$o['id'] ?>" value="<?= (int)$o['id'] ?>">
            <label class="form-check-label" for="q<?= (int)$q['id'] ?>o<?= (int)$o['id'] ?>"><?= h($o['texto']) ?></label>
          </div>
        <?php else: ?>
          <div class="form-check">
            <input class="form-check-input" type="radio"
                   name="ans[<?= (int)$q['id'] ?>]" id="q<?= (int)$q['id'] ?>o<?= (int)$o['id'] ?>" value="<?= (int)$o['id'] ?>">
            <label class="form-check-label" for="q<?= (int)$q['id'] ?>o<?= (int)$o['id'] ?>"><?= h($o['texto']) ?></label>
          </div>
        <?php endif; ?>
      <?php endforeach; ?>
    </div>
  <?php endforeach; ?>

  <div class="mt-3">
    <button class="btn btn-success">Enviar</button>
  </div>
</form>

<script>
(function(){
  function updateProgress(){
    var blocks = document.querySelectorAll('.card.p-3');
    var total = blocks.length, answered = 0;
    blocks.forEach(function(b){
      var any = false;
      b.querySelectorAll('input[type="radio"],input[type="checkbox"]').forEach(function(i){ if(i.checked) any = true; });
      if (any) answered++;
    });
    var pct = total ? Math.round(answered*100/total) : 0;
    var bar = document.getElementById('progressBar');
    if (bar){ bar.style.width = pct+'%'; bar.setAttribute('aria-valuenow', pct); }
  }
  document.addEventListener('change', function(e){
    if(e.target.matches('input[type="radio"],input[type="checkbox"]')) updateProgress();
  });
  updateProgress();
})();
</script>
