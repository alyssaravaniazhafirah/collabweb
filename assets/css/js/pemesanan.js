(function () {
    var modal = document.getElementById('orderModal');
    var service = document.getElementById('serviceSelect');
    var quantity = document.getElementById('orderQuantity');
    var deliveryDisplay = document.getElementById('deliveryFeeDisplay');
    var deliveryType = document.getElementById('deliveryType');
    var deliveryAddressField = document.getElementById('deliveryAddressField');
    var deliveryAddress = document.getElementById('deliveryAddress');
    var discountDisplay = document.getElementById('orderDiscountDisplay');
    var total = document.getElementById('orderTotalPreview');
    var paymentTiming = document.getElementById('paymentTiming');
    var paymentMethodField = document.getElementById('paymentMethodField');
    var paymentMethod = document.getElementById('orderPaymentMethod');
    var paymentLaterNote = document.getElementById('paymentLaterNote');
    var moneyFormat = new Intl.NumberFormat('id-ID');

    if (modal) {
        function showOrder() {
            modal.showModal();
        }
        document.querySelectorAll('[data-open-order]').forEach(function (link) {
            link.addEventListener('click', function (event) {
                event.preventDefault();
                showOrder();
            });
        });
        var closeButton = document.getElementById('closeOrder');
        var cancelButton = document.getElementById('cancelOrder');
        if (closeButton) closeButton.addEventListener('click', function () { modal.close(); });
        if (cancelButton) cancelButton.addEventListener('click', function () { modal.close(); });

        function updatePaymentFields() {
            var payNow = !paymentTiming || paymentTiming.value === 'Sekarang';
            if (paymentMethodField) paymentMethodField.hidden = !payNow;
            if (paymentLaterNote) paymentLaterNote.hidden = payNow;
            if (paymentMethod) paymentMethod.required = payNow;
        }

        function updateDeliveryAddress() {
            var needsAddress = deliveryType && deliveryType.value === 'Antar & Jemput';
            if (deliveryAddressField) deliveryAddressField.hidden = !needsAddress;
            if (deliveryAddress) deliveryAddress.disabled = !needsAddress;
        }

        if (deliveryType) {
            deliveryType.addEventListener('change', updateDeliveryAddress);
            updateDeliveryAddress();
        }
        if (paymentTiming) {
            paymentTiming.addEventListener('change', updatePaymentFields);
            updatePaymentFields();
        }

        if (service && quantity && deliveryDisplay && deliveryType && discountDisplay && total) {
            function updateTotal() {
                var option = service.options[service.selectedIndex];
                var amount = parseFloat(quantity.value) || 0;
                if (option.dataset.unit === 'Item') amount = Math.floor(amount);
                var subtotal = amount * parseFloat(option.dataset.price || 0);
                var fees = parseFloat(option.dataset.extra || 0);
                var deliveryValue = deliveryType.value === 'Antar & Jemput' ? 10000 : 0;
                var discountRate = option.dataset.unit === 'Kg'
                    ? (amount >= 10 ? 0.15 : (amount >= 5 ? 0.10 : 0))
                    : 0;
                var discountValue = Math.round(subtotal * discountRate);
                var totalValue = Math.max(0, subtotal + fees + deliveryValue - discountValue);
                deliveryDisplay.value = 'Rp ' + moneyFormat.format(deliveryValue);
                discountDisplay.value = 'Rp ' + moneyFormat.format(discountValue) +
                    (discountRate ? ' (' + Math.round(discountRate * 100) + '%)' : ' (tanpa diskon)');
                total.textContent = 'Rp ' + moneyFormat.format(Math.round(totalValue));
                document.getElementById('quantityLabel').textContent =
                    option.dataset.unit === 'Kg' ? 'Berat cucian (Kg)' : 'Jumlah item';
            }
            [service, quantity, deliveryType].forEach(function (input) {
                input.addEventListener('input', updateTotal);
                input.addEventListener('change', updateTotal);
            });
            updateTotal();
        }
        if (window.location.hash === '#buat-pesanan' || window.location.hash === '#pelanggan-baru') {
            showOrder();
        }
    }

    var publicService = document.getElementById('publicService');
    var publicQuantity = document.querySelector('[name="jumlah"]');
    var publicDelivery = document.querySelector('[name="jenis_antar_jemput"]');
    var publicAddressField = document.getElementById('publicDeliveryAddressField');
    var publicAddress = document.getElementById('publicDeliveryAddress');
    if (!publicService || !publicQuantity || !publicDelivery) return;

    function updatePublicTotal() {
        var option = publicService.options[publicService.selectedIndex];
        var price = parseFloat(option.dataset.price || 0);
        var extra = parseFloat(option.dataset.extra || 0);
        var qty = parseFloat(publicQuantity.value || 0);
        var subtotal = price * qty;
        var discount = option.dataset.unit === 'Kg'
            ? (qty >= 10 ? subtotal * .15 : (qty >= 5 ? subtotal * .10 : 0))
            : 0;
        var deliveryFee = publicDelivery.value === 'Antar & Jemput' ? 10000 : 0;
        var totalValue = subtotal + extra - discount + deliveryFee;
        document.getElementById('publicServicePrice').textContent =
            'Rp ' + moneyFormat.format(Math.round(subtotal + extra));
        document.getElementById('publicDiscount').textContent =
            '- Rp ' + moneyFormat.format(Math.round(discount));
        document.getElementById('publicDelivery').textContent =
            'Rp ' + moneyFormat.format(deliveryFee);
        document.getElementById('publicTotal').textContent =
            'Rp ' + moneyFormat.format(Math.round(totalValue));
    }

    function updatePublicAddress() {
        var needsAddress = publicDelivery.value === 'Antar & Jemput';
        publicAddressField.hidden = !needsAddress;
        publicAddress.disabled = !needsAddress;
    }

    publicService.addEventListener('change', updatePublicTotal);
    publicQuantity.addEventListener('input', updatePublicTotal);
    publicDelivery.addEventListener('change', function () {
        updatePublicTotal();
        updatePublicAddress();
    });
    updatePublicAddress();
    updatePublicTotal();
})();
