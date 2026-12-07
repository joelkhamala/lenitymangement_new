/**
 * Lenity Management — contact forms.
 *
 * Submits forms marked [data-contact-form] to their own `action`
 * (/contact-submit, handled by contact-submit.php) in the background so
 * visitors stay on the page. Without JavaScript the form posts normally and
 * the server redirects back with a status message.
 */
(function () {
  'use strict';

  var EMAIL_PATTERN = /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/;
  var TIMEOUT_MS = 20000;
  var FALLBACK_EMAIL = 'laura@lenitymanagement.com';
  var MESSAGES = {
    invalid: 'Please complete the required fields with a valid email address.',
    sent: 'Thank you — your message has been sent. We will be in touch shortly.',
    error: 'Sorry, your message could not be sent right now. Please try again or email us at'
  };
  var STYLES = {
    error: 'bg-error text-on-error',
    success: 'bg-success text-on-success'
  };
  var STATE_CLASSES = /(^|\s)(hidden|bg-error|text-on-error|bg-success|text-on-success)(?=\s|$)/g;

  function showFeedback(el, type, message, withEmailLink) {
    el.textContent = message;
    if (withEmailLink) {
      el.appendChild(document.createTextNode(' '));
      var link = document.createElement('a');
      link.href = 'mailto:' + FALLBACK_EMAIL;
      link.textContent = FALLBACK_EMAIL;
      link.className = 'underline underline-offset-4';
      el.appendChild(link);
      el.appendChild(document.createTextNode('.'));
    }
    el.className = el.dataset.baseClass + ' ' + STYLES[type];
    el.setAttribute('role', type === 'error' ? 'alert' : 'status');
  }

  function validate(form) {
    var invalid = [];
    var fields = form.querySelectorAll('input, textarea, select');
    Array.prototype.forEach.call(fields, function (field) {
      if (field.type === 'hidden' || field.name === 'botcheck') return;
      var value = (field.value || '').trim();
      var bad = (field.required && !value) ||
        (field.type === 'email' && value && !EMAIL_PATTERN.test(value)) ||
        (field.maxLength > 0 && value.length > field.maxLength);
      if (bad) {
        field.setAttribute('aria-invalid', 'true');
        invalid.push(field);
      } else {
        field.removeAttribute('aria-invalid');
      }
    });
    return invalid;
  }

  function setBusy(form, busy) {
    var button = form.querySelector('[type="submit"]');
    form.toggleAttribute('aria-busy', busy);
    if (!button) return;
    var label = button.querySelector('span') || button;
    if (busy) {
      button.dataset.label = label.textContent;
      label.textContent = 'Sending…';
    } else {
      label.textContent = button.dataset.label || label.textContent;
    }
    button.disabled = busy;
    button.classList.toggle('opacity-70', busy);
    button.classList.toggle('cursor-wait', busy);
  }

  function init(form) {
    var feedback = form.querySelector('[data-form-feedback]');
    if (!feedback || !window.fetch || !window.FormData) return; // plain POST fallback
    feedback.dataset.baseClass = feedback.className.replace(STATE_CLASSES, ' ').replace(/\s+/g, ' ').trim();

    form.setAttribute('novalidate', '');

    form.addEventListener('submit', function (event) {
      event.preventDefault();
      if (form.hasAttribute('aria-busy')) return;

      var invalid = validate(form);
      if (invalid.length) {
        showFeedback(feedback, 'error', MESSAGES.invalid);
        invalid[0].focus();
        return;
      }

      var controller = window.AbortController ? new AbortController() : null;
      var timer = controller ? setTimeout(function () { controller.abort(); }, TIMEOUT_MS) : null;
      setBusy(form, true);

      fetch(form.action, {
        method: 'POST',
        headers: { Accept: 'application/json' },
        body: new FormData(form),
        credentials: 'same-origin',
        signal: controller ? controller.signal : undefined
      })
        .then(function (response) {
          return response.json().catch(function () { return {}; }).then(function (body) {
            return { ok: response.ok && body.success === true, status: body.status, message: body.message };
          });
        })
        .then(function (result) {
          if (result.ok) {
            form.reset();
            showFeedback(feedback, 'success', MESSAGES.sent);
          } else if ((result.status === 'invalid' || result.status === 'limited') && result.message) {
            showFeedback(feedback, 'error', result.message);
          } else {
            throw new Error(result.message || 'Unexpected response');
          }
        })
        .catch(function (error) {
          if (window.console) console.error('Contact form error:', error);
          showFeedback(feedback, 'error', MESSAGES.error, true);
        })
        .then(function () {
          if (timer) clearTimeout(timer);
          setBusy(form, false);
          feedback.focus();
        });
    });
  }

  Array.prototype.forEach.call(document.querySelectorAll('form[data-contact-form]'), init);
})();
