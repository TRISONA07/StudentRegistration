$(document).ready(function() {

    $("#regForm").submit(function(e) {

        let name = $("#name").val().trim();
        let email = $("#email").val().trim();
        let phone = $("#phone").val().trim();

        // Check name
        if (name.length < 3) {
            alert("Name must contain at least 3 characters.");
            e.preventDefault();
            return;
        }

        // Check email
        let emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

        if (!emailPattern.test(email)) {
            alert("Please enter a valid email address.");
            e.preventDefault();
            return;
        }

        // Check phone number
        let phonePattern = /^[0-9]{10}$/;

        if (!phonePattern.test(phone)) {
            alert("Please enter a valid 10-digit phone number.");
            e.preventDefault();
            return;
        }

        alert("Registration submitted successfully!");

    });

});