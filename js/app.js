document.addEventListener("DOMContentLoaded", function () {
    const formulario = document.querySelector("form");
    const campo = document.querySelector('input[name="pokemon"]');

    if (formulario && campo) {
        formulario.addEventListener("submit", function (evento) {
            if (campo.value.trim() === "") {
                evento.preventDefault();
                alert("Por favor, escribe el nombre o ID de un Pokémon.");
                campo.focus();
            }
        });
    }
});
