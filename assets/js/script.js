// Quantity stepper on product page
document.addEventListener('DOMContentLoaded', function () {
  const minus = document.getElementById('qtyMinus');
  const plus = document.getElementById('qtyPlus');
  const qtyInput = document.getElementById('qtyInput');

  if (minus && plus && qtyInput) {
    minus.addEventListener('click', function () {
      let val = parseInt(qtyInput.value) || 1;
      if (val > 1) qtyInput.value = val - 1;
    });
    plus.addEventListener('click', function () {
      let val = parseInt(qtyInput.value) || 1;
      qtyInput.value = val + 1;
    });
  }

  // Simple client-side loading state for the AI design form
  const aiForm = document.getElementById('aiDesignForm');
  if (aiForm) {
    aiForm.addEventListener('submit', function () {
      const btn = document.getElementById('aiSubmitBtn');
      if (btn) {
        btn.disabled = true;
        btn.innerHTML = 'Generating idea... please wait';
      }
    });
  }
});
