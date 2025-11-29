document.addEventListener("DOMContentLoaded", () => {
    document.querySelectorAll(".forum__post").forEach(p => {
        p.addEventListener("click", () => alert("Ouverture du post (simulation)"));
    });
});
