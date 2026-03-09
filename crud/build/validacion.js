document.addEventListener("DOMContentLoaded", function () {

    const formulario = document.querySelector("form");

    formulario.addEventListener("submit", function (e) {

        const nombre = document.getElementById("nombre").value.trim();
        const apellido = document.getElementById("apellido").value.trim();
        const email = document.getElementById("email").value.trim();
        const telefono = document.getElementById("telefono").value.trim();
        const ciudad = document.getElementById("ciudad").value.trim();

        if(nombre === "" || apellido === "" || email === "" || telefono === "" || ciudad === ""){
            alert("Todos los campos son obligatorios");
            e.preventDefault();
            return;
        }

        const regexNombre = /^[A-Za-zÁÉÍÓÚáéíóúñÑ\s]+$/;

        if(!regexNombre.test(nombre)){
            alert("El nombre solo puede contener letras");
            e.preventDefault();
            return;
        }

        if(!regexNombre.test(apellido)){
            alert("El apellido solo puede contener letras");
            e.preventDefault();
            return;
        }

        const regexTelefono = /^[0-9]{10}$/;

        if(!regexTelefono.test(telefono)){
            alert("El teléfono debe tener 10 números");
            e.preventDefault();
            return;
        }

        const regexEmail = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

        if(!regexEmail.test(email)){
            alert("Correo electrónico inválido");
            e.preventDefault();
            return;
        }

    });

});