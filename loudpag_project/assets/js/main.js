// main.js - interações mínimas
document.addEventListener('click', function(e){
  if(e.target.matches('.btn') && e.target.getAttribute('href') === '#') e.preventDefault();
}, false);
