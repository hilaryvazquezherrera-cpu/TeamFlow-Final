function mostrarPassword(id, boton) {
    const input = document.getElementById(id);

    if (input.type === 'password') {
        input.type = 'text';
        boton.textContent = 'Ocultar';
    } else {
        input.type = 'password';
        boton.textContent = 'Mostrar';
    }
}

function configurarValidacionUsuario(idFormulario, passwordObligatoria) {
    const formulario = document.getElementById(idFormulario);

    if (!formulario) {
        return;
    }

    const password = formulario.querySelector('#password');
    const confirmacion = formulario.querySelector('#password_confirmation');
    const telefono = formulario.querySelector('#telefono');

    function validarPassword() {
        if (!password || !confirmacion) {
            return;
        }

        const hayPassword = password.value.length > 0 || confirmacion.value.length > 0;

        if ((passwordObligatoria || hayPassword) && password.value !== confirmacion.value) {
            confirmacion.setCustomValidity('Las contraseñas no coinciden.');
        } else {
            confirmacion.setCustomValidity('');
        }
    }

    if (password && confirmacion) {
        password.addEventListener('input', validarPassword);
        confirmacion.addEventListener('input', validarPassword);
    }

    if (telefono) {
        telefono.addEventListener('input', function () {
            this.value = this.value.replace(/[^0-9]/g, '');
        });
    }

    formulario.addEventListener('submit', function (event) {
        validarPassword();

        if (!formulario.checkValidity()) {
            event.preventDefault();
            formulario.reportValidity();
        }
    });
}

function configurarValidacionFechas(idFormulario) {
    const formulario = document.getElementById(idFormulario);

    if (!formulario) {
        return;
    }

    const fechaInicio = formulario.querySelector('#fecha_inicio');
    const fechaLimite = formulario.querySelector('#fecha_limite');

    if (!fechaInicio || !fechaLimite) {
        return;
    }

    function validarFechas() {
        if (fechaInicio.value) {
            fechaLimite.min = fechaInicio.value;
        } else {
            fechaLimite.removeAttribute('min');
        }

        if (fechaInicio.value && fechaLimite.value && fechaLimite.value < fechaInicio.value) {
            fechaLimite.setCustomValidity('La fecha límite no puede ser anterior a la fecha de inicio.');
        } else {
            fechaLimite.setCustomValidity('');
        }
    }

    fechaInicio.addEventListener('change', validarFechas);
    fechaLimite.addEventListener('change', validarFechas);
    validarFechas();

    formulario.addEventListener('submit', function (event) {
        validarFechas();

        if (!formulario.checkValidity()) {
            event.preventDefault();
            formulario.reportValidity();
        }
    });
}

document.addEventListener('DOMContentLoaded', function () {
    configurarValidacionUsuario('registroForm', true);
    configurarValidacionUsuario('usuarioEditarForm', false);
    configurarValidacionFechas('proyectoForm');
});