</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
  // Toggle mostrar/ocultar contraseña
  document.addEventListener('click', function(e){
    const btn = e.target.closest('[data-toggle="password"]');
    if(!btn) return;
    const input = document.getElementById(btn.getAttribute('data-target'));
    if(!input) return;
    if(input.type === 'password'){ input.type = 'text'; btn.innerHTML = '<i class="fa-regular fa-eye-slash"></i>'; }
    else { input.type = 'password'; btn.innerHTML = '<i class="fa-regular fa-eye"></i>'; }
  });
</script>
</body></html>
