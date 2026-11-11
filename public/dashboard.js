const botonOcultar = document.getElementById("ocultarMenu");

const sidebar = document.getElementById("sidebar");


// El botón puede no existir en todas las vistas; se evita un error de JavaScript.
if (botonOcultar && sidebar) {

    botonOcultar.addEventListener("click", function () {

        sidebar.classList.toggle("oculto");

    });

}
