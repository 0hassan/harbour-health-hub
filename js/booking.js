/**
 * Harbour Health Hub — Booking Page JS
 * Handles AJAX slot fetching and booking form submission.
 */

(function () {
  'use strict';

  // ── Element references ────────────────────────────────────
  const serviceSelect   = document.getElementById('service-select');
  const dateInput       = document.getElementById('booking-date');
  const checkSlotsBtn   = document.getElementById('check-slots-btn');
  const slotSection     = document.getElementById('slot-section');
  const slotLoading     = document.getElementById('slot-loading');
  const slotNone        = document.getElementById('slot-none');
  const slotList        = document.getElementById('slot-list');
  const bookingFormPanel = document.getElementById('booking-form-panel');
  const bookingForm     = document.getElementById('booking-form');
  const submitBtn       = document.getElementById('submit-btn');
  const bookingSuccess  = document.getElementById('booking-success');
  const bookingError    = document.getElementById('booking-error');
  const selectedSlotId  = document.getElementById('selected-slot-id');
  const summaryPanel    = document.getElementById('booking-summary');
  const summaryService  = document.getElementById('summary-service');
  const summaryDate     = document.getElementById('summary-date');
  const summaryTime     = document.getElementById('summary-time');

  if (!serviceSelect) return; // Not on booking page

  // Set min date to today
  const today = new Date().toISOString().split('T')[0];
  if (dateInput) dateInput.min = today;

  // ── Helpers ───────────────────────────────────────────────
  function showAlert(el, msg) {
    el.textContent = msg;
    el.classList.add('visible');
    el.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
  }
  function hideAlerts() {
    bookingSuccess && bookingSuccess.classList.remove('visible');
    bookingError   && bookingError.classList.remove('visible');
  }
  function fieldError(fieldId, errId, msg) {
    const field = document.getElementById(fieldId);
    const err   = document.getElementById(errId);
    if (field) field.classList.add('error');
    if (err) { err.textContent = msg; err.classList.add('visible'); }
  }
  function clearErrors() {
    bookingForm.querySelectorAll('.form-control').forEach(el => el.classList.remove('error'));
    bookingForm.querySelectorAll('.form-error').forEach(el => el.classList.remove('visible'));
  }
  function formatDate(isoDate) {
    const d = new Date(isoDate + 'T00:00:00');
    return d.toLocaleDateString('en-AU', { weekday: 'long', day: 'numeric', month: 'long', year: 'numeric' });
  }

  // ── Debounce helper ──────────────────────────────────────
  function debounce(fn, ms) {
    let timer;
    return function (...args) {
      clearTimeout(timer);
      timer = setTimeout(() => fn.apply(this, args), ms);
    };
  }

  // ── Check slots ───────────────────────────────────────────
  const checkSlots = debounce(async function () {
    const service = serviceSelect.value;
    const date    = dateInput.value;

    if (!service) {
      serviceSelect.focus();
      serviceSelect.classList.add('error');
      return;
    }
    if (!date) {
      dateInput.focus();
      dateInput.classList.add('error');
      return;
    }
    serviceSelect.classList.remove('error');
    dateInput.classList.remove('error');

    // Show slot section
    slotSection.style.display = 'block';
    slotLoading.style.display = 'block';
    slotNone.style.display    = 'none';
    slotList.innerHTML        = '';
    bookingFormPanel.style.display = 'none';
    selectedSlotId.value = '';

    checkSlotsBtn.disabled = true;
    checkSlotsBtn.textContent = 'Checking…';

    try {
      const params = new URLSearchParams({ date, service });
      const res    = await fetch(`api/slots.php?${params}`);
      const data   = await res.json();

      slotLoading.style.display = 'none';

      if (data.error) {
        slotNone.textContent = data.error;
        slotNone.style.display = 'block';
        return;
      }

      if (!data.slots || data.slots.length === 0) {
        slotNone.style.display = 'block';
        return;
      }

      // Render slot buttons
      data.slots.forEach(function (slot) {
        const btn = document.createElement('button');
        btn.type = 'button';
        btn.className = 'slot-btn';
        btn.setAttribute('role', 'listitem');
        btn.setAttribute('aria-label', `${slot.slot_time_display} — ${slot.available} space${slot.available !== 1 ? 's' : ''} available`);
        btn.innerHTML = `<strong>${slot.slot_time_display}</strong><br><small>${slot.available} space${slot.available !== 1 ? 's' : ''}</small>`;
        btn.dataset.slotId     = slot.id;
        btn.dataset.slotTime   = slot.slot_time_display;
        btn.dataset.available  = slot.available;

        btn.addEventListener('click', function () {
          // Deselect all
          slotList.querySelectorAll('.slot-btn').forEach(b => {
            b.classList.remove('active');
            b.setAttribute('aria-pressed', 'false');
          });
          // Select this
          btn.classList.add('active');
          btn.setAttribute('aria-pressed', 'true');
          selectedSlotId.value = slot.id;

          // Show booking form + summary
          bookingFormPanel.style.display = 'block';
          summaryService.textContent = service;
          summaryDate.textContent    = formatDate(date);
          summaryTime.textContent    = slot.slot_time_display;
          summaryPanel.style.display = 'block';
          bookingFormPanel.scrollIntoView({ behavior: 'smooth', block: 'start' });
        });

        slotList.appendChild(btn);
      });

    } catch (err) {
      slotLoading.style.display = 'none';
      slotNone.textContent = 'Could not load slots. Please check your connection and try again.';
      slotNone.setAttribute('role', 'alert');
      slotNone.style.display = 'block';
    } finally {
      checkSlotsBtn.disabled = false;
      checkSlotsBtn.textContent = 'Check Availability';
    }
  }, 300);

  checkSlotsBtn.addEventListener('click', checkSlots);

  // ── Booking form submit ───────────────────────────────────
  bookingForm.addEventListener('submit', async function (e) {
    e.preventDefault();
    hideAlerts();
    clearErrors();

    // Validate
    const slotId    = selectedSlotId.value;
    const firstName = document.getElementById('first-name').value.trim();
    const lastName  = document.getElementById('last-name').value.trim();
    const email     = document.getElementById('email').value.trim();
    const phone     = document.getElementById('phone').value.trim();
    let valid = true;

    if (!slotId) {
      showAlert(bookingError, 'Please select a time slot above.');
      return;
    }
    if (!firstName)  { fieldError('first-name', 'fn-error',    'Please enter your first name.');          valid = false; }
    if (!lastName)   { fieldError('last-name',  'ln-error',    'Please enter your last name.');           valid = false; }
    if (!email || !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
      fieldError('email', 'email-error', 'Please enter a valid email address.'); valid = false;
    }
    if (!phone)      { fieldError('phone',      'phone-error', 'Please enter your phone number.');        valid = false; }
    if (!valid) return;

    submitBtn.disabled    = true;
    submitBtn.textContent = 'Confirming…';

    try {
      const res = await fetch('api/book.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({
          slot_id:    slotId,
          first_name: firstName,
          last_name:  lastName,
          email,
          phone,
          membership: document.getElementById('membership').value,
          notes:      document.getElementById('notes').value.trim(),
        }),
      });
      const data = await res.json();

      if (data.success) {
        showAlert(bookingSuccess, `✓ ${data.message}`);
        bookingForm.reset();
        summaryPanel.style.display = 'none';
        // Update slot button to reflect the booking (decrement remaining spots)
        slotList.querySelectorAll('.slot-btn').forEach(b => {
          if (b.dataset.slotId === slotId) {
            const remaining = Math.max(0, parseInt(b.dataset.available || '0', 10) - 1);
            b.dataset.available = remaining;
            b.classList.remove('active');
            b.setAttribute('aria-pressed', 'false');
            if (remaining === 0) {
              b.disabled = true;
              b.textContent = 'Fully Booked';
              b.setAttribute('aria-label', `${b.dataset.slotTime} — fully booked`);
            } else {
              const spaces = `${remaining} space${remaining === 1 ? '' : 's'}`;
              b.querySelector('small').textContent = spaces;
              b.setAttribute('aria-label', `${b.dataset.slotTime} — ${spaces} available`);
            }
          }
        });
        selectedSlotId.value = '';
      } else {
        showAlert(bookingError, data.error || 'Booking failed. Please try again.');
      }
    } catch {
      showAlert(bookingError, 'Network error. Please check your connection and try again.');
    } finally {
      submitBtn.disabled    = false;
      submitBtn.textContent = 'Confirm Booking';
    }
  });

})();
