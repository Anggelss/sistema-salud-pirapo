document.addEventListener("DOMContentLoaded", function() {

    const form = document.getElementById("formLogin");

    if (form) {

        form.addEventListener("submit", function(e) {

            const cedula = document.getElementById("cedula").value.trim();
            const password = document.getElementById("password").value;

            // Verificar cédula
            if (cedula === "") {
                e.preventDefault();
                alert("Ingrese su número de cédula.");
                return;
            }

            // Verificar contraseña
            if (password !== "CentroSalud2025") {
                e.preventDefault();
                alert("La contraseña ingresada es incorrecta.");
                return;
            }

            // Si todo está correcto, permite enviar el formulario
        });

    }

});