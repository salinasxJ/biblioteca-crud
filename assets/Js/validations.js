// validations.js - validaciones front (simple)
document.addEventListener('DOMContentLoaded', function(){
  // ISBN blur -> valida via AJAX
  const isbn = document.querySelector('input[name="isbn"]');
  if (isbn) {
    isbn.addEventListener('blur', function(){
      const v = isbn.value.trim();
      if (!v) return;
      fetch(`${window.location.origin}${'<?= BASE_URL ?>'}/ajax/validarisbn.php?isbn=${encodeURIComponent(v)}`)
        .then(r=>r.json()).then(data=>{
          if (!data.valid) {
            alert('ISBN inválido (formato). Revisa.');
            isbn.focus();
          }
        }).catch(()=>{ /* silencioso */ });
    });
  }

  // formulario con class .validate required simple
  document.querySelectorAll('form.validate').forEach(function(form){
    form.addEventListener('submit', function(e){
      let ok = true;
      form.querySelectorAll('[required]').forEach(function(inp){
        if (!inp.value.trim()) {
          ok = false; inp.classList.add('is-invalid');
        } else inp.classList.remove('is-invalid');
      });
      if (!ok) { e.preventDefault(); alert('Por favor completa los campos requeridos.'); }
    });
  });
});
