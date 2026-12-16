const visitForm = document.getElementById("visitForm");

if (visitForm) {
    visitForm.addEventListener("submit", function (event) {
        const name = document.getElementById("full_name").value.trim();
        const phone = document.getElementById("phone").value.trim();
        const service = document.getElementById("service").value;

        if (name.length < 2) {
            event.preventDefault();
            alert("Please enter the member's full name.");
            return;
        }

        if (phone.length < 9) {
            event.preventDefault();
            alert("Please enter a valid phone number.");
            return;
        }

        if (service === "") {
            event.preventDefault();
            alert("Please select a service.");
        }
    });
}
