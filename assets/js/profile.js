document.getElementById("submit-btn").addEventListener("click", function () {
    const form = document.getElementById("form-profile");
    const formData = new FormData(form);

    if (!form.checkValidity()) {
        form.reportValidity();
        return;
    }

    fetch("../includes/edit_profile.php", {
        method: "POST",
        body: formData
    })
    .then(res => res.text()) // This is enough; `.json()` is not needed if you're expecting plain text.
    .then(result => {
        if (result === "success") {
            alert("The new changes were saved!");
        } else {
            alert("Error: " + result);
        }
    })
    .catch(error => {
        console.error("Fetch error:", error);
        alert("An error occurred. Please try again.");
    });

});