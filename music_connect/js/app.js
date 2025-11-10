// Basic JS helpers for UI interactions
document.addEventListener('DOMContentLoaded', function(){
  // example: toggle for demo elements
  document.querySelectorAll('.toggle-btn').forEach(btn=>{
    btn.addEventListener('click', ()=> btn.classList.toggle('active'));
  });
});
