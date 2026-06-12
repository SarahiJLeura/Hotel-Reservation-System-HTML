const countries = [
  "Afghanistan", "Albania", "Algeria", "Andorra", "Angola", "Argentina", "Armenia", "Australia",
  "Austria", "Azerbaijan", "Bahamas", "Bahrain", "Bangladesh", "Barbados", "Belarus", "Belgium",
  "Belize", "Benin", "Bhutan", "Bolivia", "Bosnia and Herzegovina", "Botswana", "Brazil",
  "Brunei", "Bulgaria", "Burkina Faso", "Burundi", "Cambodia", "Cameroon", "Canada", "Chad",
  "Chile", "China", "Colombia", "Comoros", "Costa Rica", "Croatia", "Cuba", "Cyprus",
  "Czech Republic", "Denmark", "Dominican Republic", "Ecuador", "Egypt", "El Salvador",
  "Estonia", "Ethiopia", "Fiji", "Finland", "France", "Gabon", "Gambia", "Georgia", "Germany",
  "Ghana", "Greece", "Guatemala", "Honduras", "Hungary", "Iceland", "India", "Indonesia",
  "Iran", "Iraq", "Ireland", "Israel", "Italy", "Jamaica", "Japan", "Jordan", "Kazakhstan",
  "Kenya", "Kuwait", "Kyrgyzstan", "Laos", "Latvia", "Lebanon", "Lesotho", "Liberia",
  "Lithuania", "Luxembourg", "Madagascar", "Malawi", "Malaysia", "Maldives", "Mali", "Malta",
  "Mauritania", "Mauritius", "Mexico", "Moldova", "Monaco", "Mongolia", "Montenegro",
  "Morocco", "Mozambique", "Myanmar", "Namibia", "Nepal", "Netherlands", "New Zealand",
  "Nicaragua", "Niger", "Nigeria", "North Korea", "North Macedonia", "Norway", "Oman",
  "Pakistan", "Panama", "Paraguay", "Peru", "Philippines", "Poland", "Portugal", "Qatar",
  "Romania", "Russia", "Rwanda", "Saudi Arabia", "Senegal", "Serbia", "Singapore", "Slovakia",
  "Slovenia", "Somalia", "South Africa", "South Korea", "Spain", "Sri Lanka", "Sudan",
  "Suriname", "Sweden", "Switzerland", "Syria", "Taiwan", "Tajikistan", "Tanzania", "Thailand",
  "Togo", "Trinidad and Tobago", "Tunisia", "Turkey", "Turkmenistan", "Uganda", "Ukraine",
  "United Arab Emirates", "United Kingdom", "United States", "Uruguay", "Uzbekistan",
  "Vatican City", "Venezuela", "Vietnam", "Yemen", "Zambia", "Zimbabwe"
];

window.addEventListener("DOMContentLoaded", () => {
  const select = document.getElementById("country");

  countries.forEach(country => {
    const option = document.createElement("option");
    option.value = country.toLowerCase().replace(/\s+/g, '-');
    option.textContent = country;
    select.appendChild(option);
  });
});

document.addEventListener("DOMContentLoaded", () => {
  const content1 = document.getElementById("content1");
  const content2 = document.getElementById("content2");
  const content3 = document.getElementById("content3");
  const form = document.getElementById("container-blank2");

  // Validar Content 1 antes de avanzar
  document.getElementById("next-btn").addEventListener("click", (e) => {
    e.preventDefault();

    // Validar los campos de content1
    const name = form.querySelector("#name");
    const email = form.querySelector("#email");
    const birthdate = form.querySelector("#birthdate");
    const country = form.querySelector("#country");

    if (!name.value.trim() || !email.value.trim() || !birthdate.value || !country.value) {
      alert("Please complete all fields before continuing.");
      return;
    }

    if (!validateEmail(email.value)) {
      alert("Please enter a valid email address.");
      return;
    }

    // Si pasa validación, mostrar siguiente paso
    content1.style.display = "none";
    content2.style.display = "block";
  });

  // Botón HOME
  document.getElementById("home-btn").addEventListener("click", (e) => {
    e.preventDefault();
    window.location.href = "../index.php";
  });

  // Botón BACK
  document.getElementById("back-btn").addEventListener("click", (e) => {
    e.preventDefault();
    content2.style.display = "none";
    content1.style.display = "block";
  });

  // Validar Content 2 y enviar
  document.getElementById("submit-btn").addEventListener("click", () => {
    const phone = form.querySelector("#phone");
    const password = form.querySelector("#password");
    const confirmPassword = form.querySelector("#confirm-password");

    if (!phone.value.trim() || !password.value || !confirmPassword.value) {
      alert("Please complete all fields.");
      return;
    }

    if (!/^\d{10}$/.test(phone.value)) {
      alert("Phone number must be exactly 10 digits.");
      return;
    }

    if (password.length < 8) {
      alert("Password must be at least 8 characters.");
      return;
    }

    if (password.value !== confirmPassword.value) {
      alert("Passwords do not match.");
      return;
    }

    // Enviar datos
    const formData = new FormData(form);

    fetch("../includes/register.php", {
      method: "POST",
      body: formData
    })
      .then(response => response.text())
      .then(result => {
        if (result === "success") {
          content2.style.display = "none";
          content3.style.display = "block";
        } else {
          alert("Error: " + result);
        }
      })
      .catch(error => {
        console.error("Fetch error:", error);
        alert("An error occurred. Please try again.");
      });
  });

  document.getElementById("verify-btn").addEventListener("click", (e) => {
    e.preventDefault();
    window.location.href = "login.php";
  });

  document.getElementById("exit-btn").addEventListener("click", (e) => {
    e.preventDefault();
    window.location.href = "../index.php";
  });

  function validateEmail(email) {
    const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return re.test(email.toLowerCase());
  }
});

