document.addEventListener("DOMContentLoaded", () => {
    document.querySelectorAll(".shop__btn").forEach(btn => {
        btn.addEventListener("click", () => alert("Ajouté au panier (simulation) !"));
    });
});
