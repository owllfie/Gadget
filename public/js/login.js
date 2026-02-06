document.getElementById('login').addEventListener('click', function (event) {
  event.preventDefault();
  document.getElementById('modal').style.display = 'block';
});

const modal = document.getElementById("modal");
const closeBtn = document.getElementById("closeModal");

closeBtn.onclick = function () {
  modal.style.display = "none";
}

window.onclick = function (event) {
  if (event.target == modal) {
    modal.style.display = "none";
  }
}