
$(document).ready(function () {

    // Smooth page entrance
    $(".content").hide().fadeIn(900);

    // Animate form sections
    $(".form-section").each(function (index) {
        $(this).css({
            opacity: 0,
            position: "relative",
            top: "15px"
        });

        $(this).delay(index * 180).animate({
            opacity: 1,
            top: 0
        }, 500);
    });

    // Highlight focused input
    $(".field input, .field select, .field textarea").on("focus", function () {
        $(this).closest(".field").find("label").css("color", "#e27d49");
    });

    $(".field input, .field select, .field textarea").on("blur", function () {
        $(this).closest(".field").find("label").css("color", "#29374b");
    });

    // Phone number validation
    $("input[name='phone']").on("input", function () {
        this.value = this.value.replace(/[^0-9]/g, "").slice(0, 10);
    });

    // Prevent invalid form submission
    $("#registrationForm").on("submit", function (e) {
        let phone = $("input[name='phone']").val();

        if (!/^[0-9]{10}$/.test(phone)) {
            e.preventDefault();
            alert("Please enter a valid 10-digit mobile number.");
            $("input[name='phone']").focus();
            return;
        }

        $(".primary-btn").text("Submitting...");
    });

});
