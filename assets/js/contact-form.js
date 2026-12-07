/**
 * Lenity Management — contact form delivery.
 *
 * Sends enquiries through Web3Forms (https://web3forms.com) to the inbox the
 * form's `access_key` is registered to, so visitors stay on the page. Without
 * JavaScript the form still posts normally to the same service. Replies go
 * straight to the visitor because Web3Forms uses the `email` field as the
 * Reply-To address.
 */
(function () {
  'use strict';

  var EMAIL_PATTERN = /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/;
  var TIMEOUT_MS = 15000;
  var FALLBACK_EMAIL = 'laura@lenitymanagement.com';
  var ENDPOINT = 'https://api.web3forms.com/submit';

  var FEEDBACK_STYLES = {
    error: 'bg-error text-on-error',
    success: 'bg-success text-on-success'
  };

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
    el.className = el.dataset.baseClass + ' ' + FEEDBACK_STYLES[type];
    el.setAttribute('role', type === 'error' ? 'alert' : 'status');
  }

  function validate(form) {
    var invalid = [];
    var fields = form.querySelectorAll('input, textarea, select');
    Array.prototype.forEach.call(fields, function (field) {
      if (field.type === 'hidden' || field.name === 'botcheck') return;
      var value = (field.value || '').trim();
      var bad = (field.required && !value) ||
        (field.type === 'email' && value && !EMAIL_PATTERN.test(value));
      if (bad) {
        field.setAttribute('aria-invalid', 'true');
        invalid.push(field);
      } else {
        field.removeAttribute('aria-invalid');
      }
    });
    return invalid;
  }

  function collect(form) {
    var data = {};
    Array.prototype.forEach.call(form.elements, function (field) {
      if (!field.name || field.disabled || field.type === 'submit') return;
      if (field.type === 'checkbox') {
        data[field.name] = field.checked;
      } else {
        data[field.name] = (field.value || '').trim();
      }
    });
    return data;
  }

  function setBusy(form, busy) {
    var button = form.querySelector('[type="submit"]');
    if (!button) return;
    var label = button.querySelector('span') || button;
    if (busy) {
      button.dataset.label = label.textContent;
      label.textContent = 'Sending…';
      button.disabled = true;
      button.setAttribute('aria-busy', 'true');
      button.classList.add('opacity-70', 'cursor-wait');
    } else {
      label.textContent = button.dataset.label || label.textContent;
      button.disabled = false;
      button.removeAttribute('aria-busy');
      button.classList.remove('opacity-70', 'cursor-wait');
    }
  }

  function init(form) {
    var feedback = form.querySelector('[data-form-feedback]');
    if (!feedback || !window.fetch) return; // fall back to a normal POST
    feedback.dataset.baseClass = feedback.className.replace(/(^|\s)hidden(?=\s|$)/g, ' ').trim();

    form.setAttribute('novalidate', '');

    form.addEventListener('submit', function (event) {
      event.preventDefault();
      if (form.getAttribute('aria-busy') === 'true') return;

      var invalid = validate(form);
      if (invalid.length) {
        showFeedback(feedback, 'error', 'Please complete the required fields with a valid email address.');
        invalid[0].focus();
        return;
      }

      var data = collect(form);
      // Bots tick the hidden checkbox; pretend success and drop the submission.
      if (data.botcheck) {
        form.reset();
        showFeedback(feedback, 'success', 'Thank you — your message has been sent.');
        return;
      }
      delete data.botcheck;

      if (!data.access_key) {
        if (window.console) console.error('Contact form error: Web3Forms access_key is not set.');
        showFeedback(feedback, 'error',
          'Sorry, online enquiries are not available right now. Please email us at', true);
        return;
      }

      // Put the visitor's own subject line in the email subject when given.
      if (data.topic) data.subject = data.subject + ': ' + data.topic;

      var controller = window.AbortController ? new AbortController() : null;
      var timer = controller ? setTimeout(function () { controller.abort(); }, TIMEOUT_MS) : null;

      form.setAttribute('aria-busy', 'true');
      setBusy(form, true);

      fetch(ENDPOINT, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', Accept: 'application/json' },
        body: JSON.stringify(data),
        signal: controller ? controller.signal : undefined
      })
        .then(function (response) {
          return response.json().catch(function () { return {}; }).then(function (body) {
            if (!response.ok || body.success !== true) {
              throw new Error(body.message || 'HTTP ' + response.status);
            }
          });
        })
        .then(function () {
          form.reset();
          showFeedback(feedback, 'success',
            'Thank you — your message has been sent. We will be in touch shortly.');
        })
        .catch(function (error) {
          if (window.console) console.error('Contact form error:', error);
          showFeedback(feedback, 'error',
            'Sorry, your message could not be sent right now. Please try again or email us at', true);
        })
        .then(function () {
          if (timer) clearTimeout(timer);
          form.removeAttribute('aria-busy');
          setBusy(form, false);
          feedback.focus({ preventScroll: false });
        });
    });
  }

  Array.prototype.forEach.call(document.querySelectorAll('form[data-contact-form]'), init);
})();
