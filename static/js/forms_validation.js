// var forms = document.querySelectorAll('.needs-validation');
// forms.forEach(function (form) {
//     let callbackName = form.dataset.submitCallback;
//     let callback = window[callbackName]; // look up function globally

//     form.addEventListener('submit', function (event) {
//         event.preventDefault();
//         event.stopPropagation();

//         // Check validity first
//         if (!form.checkValidity()) {
//             form.classList.add('was-validated'); // show feedback
//             return; // stop execution, do not run callback
//         }

//         // Valid form  add feedback class (optional)
//         form.classList.add('was-validated');

//         // --- Run form-specific callback ---
//         if (typeof callback === 'function') {
//             callback(form);
//         }
//     }, false);
// });

document.addEventListener('submit', function (event) {
    const form = event.target;

    if (!form.classList.contains('needs-validation')) return;

    event.preventDefault();
    event.stopPropagation();

    let callbackName = form.dataset.submitCallback;
    let callback = window[callbackName];

    form.querySelectorAll('.form-control, .form-select').forEach(el => {
        el.classList.remove('is-invalid', 'is-valid');
    });

    if (!form.checkValidity()) {
        form.classList.add('was-validated');

        form.querySelectorAll(':invalid').forEach(el => {
            el.classList.add('is-invalid');
            // TODO: Replace with however you locate the feedback element.
            const feedbackEl = el.parentNode.querySelector('.invalid-feedback');

            if (feedbackEl) {
                feedbackEl.textContent = el.validationMessage;
            }
        });

        return;
    }

    // valid state
    form.querySelectorAll(':valid').forEach(el => {
        el.classList.add('is-valid');
    });
    form.classList.add('was-validated');

    if (typeof callback === 'function') {
        callback(form);
    }
});