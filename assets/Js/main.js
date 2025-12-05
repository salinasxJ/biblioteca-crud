// main.js - UI helpers
document.addEventListener('DOMContentLoaded', function() {
  // Confirmaciones data-confirm
  document.querySelectorAll('[data-confirm]').forEach(function(el){
    el.addEventListener('click', function(e){
      if (!confirm(el.getAttribute('data-confirm'))) e.preventDefault();
    });
  });

  // small UI: auto-dismiss alerts after 4s
  setTimeout(()=>{ document.querySelectorAll('.alert').forEach(a=>a.classList.remove('show')); }, 4000);
});
