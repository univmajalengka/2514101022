document.addEventListener('DOMContentLoaded', () => {
  const menuToggle = document.querySelector('[data-menu-toggle]');
  const menu = document.querySelector('[data-menu]');
  if (menuToggle && menu) menuToggle.addEventListener('click', () => menu.classList.toggle('open'));

  const buttons = document.querySelectorAll('[data-filter]');
  const items = document.querySelectorAll('.destination-item');
  const search = document.querySelector('[data-search]');
  let category = 'semua';
  const render = () => {
    const keyword = (search?.value || '').toLowerCase().trim();
    items.forEach((item) => {
      const matchesCategory = category === 'semua' || item.dataset.category === category;
      const matchesSearch = !keyword || (item.dataset.name || '').includes(keyword);
      item.classList.toggle('hidden', !(matchesCategory && matchesSearch));
    });
  };
  buttons.forEach((button) => button.addEventListener('click', () => {
    category = button.dataset.filter;
    buttons.forEach((item) => item.classList.toggle('active', item === button));
    render();
  }));
  search?.addEventListener('input', render);

  const bookingForm = document.querySelector('[data-booking-form]');
  if (bookingForm) {
    const quantity = bookingForm.querySelector('[data-quantity]');
    const total = bookingForm.querySelector('[data-total]');
    const price = Number(bookingForm.dataset.price || 0);
    const updateTotal = () => {
      total.textContent = new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', maximumFractionDigits: 0 }).format(price * Number(quantity.value || 0));
    };
    quantity.addEventListener('input', updateTotal);
    updateTotal();
  }

  const qrElement = document.getElementById('booking-qr');
  if (qrElement && typeof QRCode !== 'undefined') {
    new QRCode(qrElement, { text: qrElement.dataset.qr, width: 220, height: 220, colorDark: '#1f4a33', colorLight: '#ffffff' });
  }
});
