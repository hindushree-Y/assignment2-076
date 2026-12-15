$(document).ready(function () {
    // Allow only numbers in the phone number field.
    $("#phone").on("input", function () {
        this.value = this.value.replace(/[^0-9]/g, "").slice(0, 10);
    });

    // Basic client-side validation before PHP processes the form.
    $("#registrationForm").on("submit", function (event) {
        const phone = $("#phone").val().trim();

        if (phone.length !== 10) {
            event.preventDefault();
            alert("Please enter a valid 10-digit phone number.");
            $("#phone").focus();
            return;
        }

        // jQuery feedback when the form is ready to submit.
        $(".primary-btn").text("Submitting...");
    });
});
