document.addEventListener('DOMContentLoaded', () => {
  const checkIn = document.querySelector('[name="check_in"]');
  const checkOut = document.querySelector('[name="check_out"]');
  if (checkIn && checkOut) {
    checkIn.addEventListener('change', () => {
      checkOut.min = checkIn.value;
      if (checkOut.value && checkOut.value <= checkIn.value) checkOut.value = '';
    });
  }
  document.querySelectorAll('[data-confirm]').forEach(el => {
    el.addEventListener('click', event => {
      if (!confirm(el.dataset.confirm)) event.preventDefault();
    });
  });
});
