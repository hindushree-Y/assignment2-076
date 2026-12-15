$(document).ready(function () {
    // Restrict date of birth picker to applicants 18 years or older.
    const now = new Date();
    const cutoff = new Date(now.getFullYear() - 18, now.getMonth(), now.getDate());
    const maxDob = [
        cutoff.getFullYear(),
        String(cutoff.getMonth() + 1).padStart(2, "0"),
        String(cutoff.getDate()).padStart(2, "0")
    ].join("-");
    $("#dob").attr("max", maxDob);

    // Allow only numbers in the phone number field.
    $("#phone").on("input", function () {
        this.value = this.value.replace(/[^0-9]/g, "").slice(0, 10);
    });

    // Basic client-side validation before PHP processes the form.
    $("#registrationForm").on("submit", function (event) {
        const phone = $("#phone").val().trim();
        const dobVal = $("#dob").val().trim();

        if (phone.length !== 10) {
            event.preventDefault();
            alert("Please enter a valid 10-digit phone number.");
            $("#phone").focus();
            return;
        }

        if (!dobVal || dobVal > maxDob) {
            event.preventDefault();
            alert("You must be at least 18 years old to register.");
            $("#dob").focus();
            return;
        }

        // jQuery feedback when the form is ready to submit.
        $(".primary-btn").text("Submitting...");
    });
});
