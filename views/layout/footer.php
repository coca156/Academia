</div><!--/.app-content-->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.addEventListener('keydown', (e)=>{
  if((e.ctrlKey||e.metaKey) && e.key.toLowerCase()==='k'){
    e.preventDefault();
    const modal = new bootstrap.Modal(document.getElementById('cmdPalette'));
    modal.show();
  }
});
</script>
</body></html>