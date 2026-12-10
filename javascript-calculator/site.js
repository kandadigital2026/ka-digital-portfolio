'use strict';
const form = document.getElementById('calculator');
const result = document.getElementById('result');
form.addEventListener('submit', event => {
  event.preventDefault();
  const quantity = form.elements.quantity.value;
  const price = form.elements.unit_cents.value;
  if (!/^[0-9]{1,8}$/.test(quantity) || !/^[0-9]{1,8}$/.test(price)) {
    result.textContent = 'Enter whole numbers from 0 to 99999999.';
    return;
  }
  const cents = BigInt(quantity) * BigInt(price);
  result.textContent = cents.toString() + ' cents';
});
