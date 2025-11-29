document.addEventListener("DOMContentLoaded", function () {
    const form = document.getElementById("contactForm");
    if (!form) return;

    const errorBox = document.getElementById("formError");

    form.addEventListener("submit", function (e) {
        let nom = form.nom.value.trim();
        let prenom = form.prenom.value.trim();
        let email = form.email.value.trim();
        let message = form.message.value.trim();

        if (!nom || !prenom || !email || !message) {
            e.preventDefault();
            errorBox.textContent = "Veuillez remplir tous les champs.";
            return;
        }

        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!emailRegex.test(email)) {
            e.preventDefault();
            errorBox.textContent = "L'email n'est pas valide.";
            return;
        }

        errorBox.textContent = "";
    });
});
