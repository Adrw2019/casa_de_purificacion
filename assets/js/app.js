(function () {
  if (window.__APPOINTMENT__) {
    var id = window.__APPOINTMENT__.id;
    var token = window.__APPOINTMENT__.token;
    var statusLabel = document.getElementById('status-label');
    var accessArea = document.getElementById('access-area');
    var whatsappLink = document.getElementById('whatsapp-link');

    function checkStatus() {
      fetch('./api/estado?id=' + encodeURIComponent(id) + '&token=' + encodeURIComponent(token))
        .then(function (res) { return res.json(); })
        .then(function (data) {
          if (!data || !data.ok) return;
          if (statusLabel) statusLabel.textContent = data.status_label;
          if (data.access && accessArea && whatsappLink) {
            accessArea.classList.remove('hidden');
            whatsappLink.href = data.whatsapp_url;
          }
        })
        .catch(function () {});
    }

    setInterval(checkStatus, 5000);
    checkStatus();
  }

  var serviceSelect = document.getElementById('service-select');
  var priceValue = document.getElementById('price-value');
  var amountInput = document.getElementById('amount-input');

  if (serviceSelect && priceValue && amountInput) {
    var updatePrice = function () {
      var opt = serviceSelect.options[serviceSelect.selectedIndex];
      var price = opt.getAttribute('data-price') || '0';
      var formatted = new Intl.NumberFormat('es-CO').format(parseInt(price, 10));
      priceValue.textContent = '$' + formatted;
      amountInput.value = price;
    };

    serviceSelect.addEventListener('change', updatePrice);
    updatePrice();
  }

  var serviciosLink = document.getElementById('nav-servicios');
  var inicioLink = document.getElementById('nav-inicio');
  var serviciosSection = document.getElementById('servicios');

  function showServicios() {
    if (!serviciosSection) return;
    serviciosSection.classList.remove('hidden');
    // Wait a frame so the browser can paint after removing display:none
    requestAnimationFrame(function () {
      serviciosSection.scrollIntoView({ behavior: 'smooth', block: 'start' });
    });
  }

  function hideServicios() {
    if (!serviciosSection) return;
    serviciosSection.classList.add('hidden');
    window.scrollTo({ top: 0, behavior: 'smooth' });
  }

  if (serviciosLink && serviciosSection) {
    serviciosLink.addEventListener('click', function (event) {
      event.preventDefault();
      showServicios();
      if (history && history.replaceState) {
        history.replaceState(null, '', '#servicios');
      }
    });
  }

  if (inicioLink && serviciosSection) {
    inicioLink.addEventListener('click', function (event) {
      event.preventDefault();
      hideServicios();
      if (history && history.replaceState) {
        history.replaceState(null, '', '#inicio');
      }
    });
  }

  if (window.location.hash === '#servicios') {
    showServicios();
  } else if (window.location.hash === '#inicio') {
    hideServicios();
  }

  var epaycoConfig = window.__EPAYCO__ || null;
  var epaycoButtons = document.querySelectorAll('.epayco-pay');
  var serviceNameInput = document.getElementById('service-name');
  var servicePhoneInput = document.getElementById('service-phone');
  var servicePaymentWrap = document.getElementById('service-payment');

  function revealPaymentForm() {
    if (!servicePaymentWrap) return false;
    if (servicePaymentWrap.classList.contains('hidden')) {
      servicePaymentWrap.classList.remove('hidden');
      servicePaymentWrap.scrollIntoView({ behavior: 'smooth', block: 'start' });
      if (serviceNameInput) serviceNameInput.focus();
      return true;
    }
    return false;
  }

  if (epaycoButtons && epaycoButtons.length) {
    var handler = null;
    if (epaycoConfig && epaycoConfig.publicKey && window.ePayco && window.ePayco.checkout) {
      handler = window.ePayco.checkout.configure({
        key: epaycoConfig.publicKey,
        test: !!epaycoConfig.testMode
      });
    }

    epaycoButtons.forEach(function (btn) {
      var originalText = btn.textContent;
      btn.addEventListener('click', function () {
        if (revealPaymentForm()) return;
        var nameValue = serviceNameInput ? serviceNameInput.value.trim() : '';
        var phoneValue = servicePhoneInput ? servicePhoneInput.value.trim() : '';
        var amount = btn.getAttribute('data-amount') || '0';
        var service = btn.getAttribute('data-service') || 'Servicio';

        if (!nameValue || !phoneValue) {
          alert('Completa tu nombre y WhatsApp para continuar.');
          if (serviceNameInput && !nameValue) serviceNameInput.focus();
          if (servicePhoneInput && nameValue && !phoneValue) servicePhoneInput.focus();
          return;
        }

        if (!handler || !epaycoConfig || !epaycoConfig.publicKey || !epaycoConfig.createUrl) {
          alert('No se pudo iniciar el pago. Falta configurar ePayco.');
          return;
        }

        btn.disabled = true;
        btn.textContent = 'Procesando...';

        var formData = new FormData();
        formData.append('patient_name', nameValue);
        formData.append('patient_phone', phoneValue);
        formData.append('amount', amount);

        fetch(epaycoConfig.createUrl, {
          method: 'POST',
          body: formData
        })
          .then(function (res) { return res.json(); })
          .then(function (data) {
            if (!data || !data.ok) {
              throw new Error((data && data.error) || 'Error');
            }
            handler.open({
              name: 'Casa de Purificacion',
              description: service,
              invoice: data.payment_ref,
              currency: 'cop',
              amount: data.amount,
              tax: '0',
              tax_base: data.amount,
              country: 'co',
              lang: 'es',
              external: 'false',
              response: epaycoConfig.responseUrl || '',
              confirmation: epaycoConfig.confirmationUrl || '',
              extra1: data.appointment_id,
              extra2: phoneValue
            });
          })
          .catch(function () {
            alert('No se pudo iniciar el pago. Intenta de nuevo.');
          })
          .finally(function () {
            btn.disabled = false;
            btn.textContent = originalText;
          });
      });
    });
  }
})();
