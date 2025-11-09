/* Aiden Hilfiker 10/05/25 */
"use strict";

// <p>This function validates that the email has at minimum 8 characters in it<p>

function validateEmailField(emailField) {
    if (!emailField) return;
    const val = emailField.value || '';
    const errorClass = "email-error";

    if (val.length < 8) {
        emailField.setCustomValidity('Email must be at least 8 characters long.');
        emailField.classList.add(errorClass);
    } else {
        emailField.setCustomValidity('');
        emailField.classList.remove(errorClass);
    }
}


//<p>This function gets the form, gets all elements with the class form-errors, finds the element with missing-count to display the missing count of elements, validates that the emailField is correct, once all fields are correct checkValidity returns true, collects the amount of invalid fields and displays it, else it removes the required class and is ready to be submitted.<p>

function validate_form(inForm) {
    let warnArr = document.getElementsByClassName("form-errors");
    let ndx;
    const missingEl = document.getElementById('missing-count');

    const emailField = inForm.querySelector('input[type="email"]');
    validateEmailField(emailField);

    if (inForm.checkValidity() === false) {
        let elementsArr = inForm.querySelectorAll(':invalid');
        let errCount = elementsArr.length;

        for (ndx = 0; ndx < elementsArr.length; ndx++) {
            if (warnArr[ndx]) {
                warnArr[ndx].innerHTML = "You are missing data in " + errCount + " fields in this form";
                warnArr[ndx].classList.add("required");
            }
        }

        if (missingEl) missingEl.textContent = String(errCount);
        return false; 
    } else {
        for (ndx = 0; ndx < warnArr.length; ndx++) {
            warnArr[ndx].innerHTML = "";
            warnArr[ndx].classList.remove("required");
        }
        if (missingEl) missingEl.textContent = '0';
        return true; 
    }
}

// <p>This function simply listens for the form, checks if any of the requirements are missing.<p>

function checkMissing(form) {
    const missingEl = document.getElementById('missing-count');
    const requiredFields = Array.from(form.querySelectorAll('[required]'));
    let missing = 0;
    requiredFields.forEach(field => {
        if (field.type === 'checkbox' || field.type === 'radio') {
            if (!field.checked) missing++;
        } else {
            if (!field.value || field.value.toString().trim() === '') missing++;
        }
    });
    if (missingEl) missingEl.textContent = String(missing);
    return missing;
}

// <p> This runs email validation and the missing checks together <p>

function checkAll(form) {
    const emailField = form.querySelector('input[type="email"]');
    validateEmailField(emailField);
    const missing = checkMissing(form);
    const valid = form.checkValidity() && missing === 0;
    return valid;
}

//<p>This button also checks to see if the submit event triggers, checking if the form is valid and if not displays a error message telling you the form could not be submitted</p>

document.addEventListener('DOMContentLoaded', function () {
    const forms = document.getElementsByTagName('form');
    for (let i = 0; i < forms.length; i++) {
        const f = forms[i];
        validate_form(f);
        f.addEventListener('input', function () { validate_form(f); });
        f.addEventListener('change', function () { validate_form(f); });
        f.addEventListener('submit', function (ev) { validate_form(f); if (!f.checkValidity()) ev.preventDefault(); });
        const submitBtn = f.querySelector('#submit-btn');
        if (submitBtn) {
            submitBtn.addEventListener('click', function (ev) {
                const ok = checkAll(f);
                validate_form(f); 
                if (ok) {
                    f.submit();
                } else {
                    alert('Form submission blocked: some fields are missing or invalid.');
                    const firstInvalid = f.querySelector(':invalid');
                    if (firstInvalid) firstInvalid.focus();
                }
            });
        }
    }
});