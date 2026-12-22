 
function validarFormulario() {
  var senha = document.getElementById('signupPassword').value;
  var confirmarSenha = document.getElementById('signupConfirmPassword').value;
  var erro = false;

  if (senha !== confirmarSenha) {
      document.getElementById('confirmarSenhaErro').textContent = 'As senhas não são iguais.';
      erro = true;
  } else {
      document.getElementById('confirmarSenhaErro').textContent = '';
  }

  return !erro;
}