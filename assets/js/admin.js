document.addEventListener('DOMContentLoaded', function () {
    metaBoxPaymentTypeFunction();
    villaSendPaymentLinkAjax();
});



// =======================================
// Mata Box Payment Type Check Function
// =======================================
const metaBoxPaymentTypeFunction = () => {
    const paymentTypes = document.querySelectorAll(
        'input[name="payment_type"]'
    );

    const amountInput = document.getElementById(
        'custom_amount'
    );

    if (!amountInput) {
        return;
    }

    const totalAmount = parseFloat(
        amountInput.dataset.total
    ) || 0;

    paymentTypes.forEach(input => {

        input.addEventListener('change', function () {

            // check full payment
            if (this.value === 'full') {

                amountInput.value = totalAmount;

                amountInput.setAttribute(
                    'readonly',
                    true
                );
            }

            // Partial Payment
            if (this.value === 'partial') {

                amountInput.removeAttribute(
                    'readonly'
                );

                amountInput.focus();
            }

        });

    });
}


// =======================================
// AJAX Sent Payment Link
// =======================================
const villaSendPaymentLinkAjax = () => {
    const btn = document.getElementById('villa-send-payment-link-btn');
    if (!btn) return;

    btn.addEventListener('click', function (e) {
        e.preventDefault();

        const formContainer = document.getElementById('villa-payment-link-form');
        const responseContainer = document.getElementById('villa-payment-response');
        
        const bookingId = formContainer.querySelector('input[name="booking_id"]').value;
        const nonce = formContainer.querySelector('input[name="villa_payment_nonce"]').value;
        const paymentType = formContainer.querySelector('input[name="payment_type"]:checked').value;
        const customAmount = formContainer.querySelector('input[name="custom_amount"]').value;

        // Loading state
        btn.disabled = true;
        btn.innerText = 'Sending...';
        responseContainer.innerHTML = '';

        jQuery.ajax({
            url: villa_admin_obj.ajax_url,
            type: 'POST',
            data: {
                action: 'villa_send_payment_link',
                villa_payment_nonce: nonce,
                booking_id: bookingId,
                payment_type: paymentType,
                booking_amount: customAmount
            },
            success: function (response) {
                if (response.success) {
                    responseContainer.innerHTML = `<div style="color:green; margin-top:10px;">${response.data}</div>`;
                    setTimeout(() => {
                        location.reload();
                    }, 2000);
                } else {
                    responseContainer.innerHTML = `<div style="color:red; margin-top:10px;">${response.data}</div>`;
                    btn.disabled = false;
                    btn.innerText = 'Send Payment Link';
                }
            },
            error: function () {
                responseContainer.innerHTML = `<div style="color:red; margin-top:10px;">Request failed. Try again.</div>`;
                btn.disabled = false;
                btn.innerText = 'Send Payment Link';
            }
        });
    });
}
