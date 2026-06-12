document.addEventListener('DOMContentLoaded', () => {
  document.querySelectorAll('.section').forEach(sec => sec.style.display = 'none');
  document.getElementById('inbox').style.display = 'block';

  document.querySelectorAll('.action-icon').forEach(icon => {
    icon.addEventListener('click', function () {
      const id = this.getAttribute('data-id');
      const action = this.getAttribute('data-action');

      fetch('../includes/message_action.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: `id=${id}&action=${action}`
      })
      .then(res => res.text())
      .then(response => {
        if (response === 'success') {
          location.reload(); // o actualizar solo el bloque, si deseas
        } else {
          alert('Error: ' + response);
        }
      })
      .catch(err => alert('Request failed'));
    });
  });
});
