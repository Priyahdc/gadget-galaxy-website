function showForm(formId) {
  document.getElementById("login-form").classList.remove("active");
  document.getElementById("register-form").classList.remove("active");
  document.getElementById(formId).classList.add("active");
}
function showForm(id) {
  document.querySelectorAll('.form-box').forEach(box => {
    box.classList.remove('active');
  });
  document.getElementById(id).classList.add('active');
}