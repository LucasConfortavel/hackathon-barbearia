function AbrirModal(id=0) {

  modal = document.getElementsByClassName("modal")[id];
  modal.classList.add("active");
}

// Close delete service modal
function FecharModal(id=0) {
  modal = document.getElementsByClassName("modal")[id];
  modal.classList.remove("active")
  let url = window.location.protocol + "//" + window.location.host + window.location.pathname;
  window.location.href = url;
}

document.getElementById('telefone').addEventListener('input', function(e) {
    let value = e.target.value.replace(/\D/g, '');
    if (value.length > 11) value = value.slice(0, 11);
    
    if (value.length > 6) {
        value = value.replace(/^(\d{2})(\d{5})(\d{0,4}).*/, '($1) $2-$3');
    } else if (value.length > 2) {
        value = value.replace(/^(\d{2})(\d{0,5})/, '($1) $2');
    } else if (value.length > 0) {
        value = value.replace(/^(\d*)/, '($1');
    }
    
    e.target.value = value;
});
