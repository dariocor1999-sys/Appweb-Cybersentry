document.getElementById('registroForm').addEventListener('submit', function(e) {
    e.preventDefault();
    //showError();
    resetErrors();
    
    //resetValidation();

    const nombre = document.getElementById('nombre');
    const email = document.getElementById('email');
    const usuario = document.getElementById('usuario');
    const contrasena = document.getElementById('contrasena');
    const confirmacion = document.getElementById('confirmar_contrasena');
    let isValid = true;



    // Validación 1: Nombre no vacío
    if (nombre.value.trim().length < 3) {
        nombre.classList.add('is-invalid');
        document.getElementById('errorNombre').textContent = 'El nombre debe tener al menos 3 caracteres';
        isValid = false;
    }

    // Validación 2: Email válido
    if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email.value)) {
        email.classList.add('is-invalid');
        document.getElementById('errorEmail').textContent = 'Ingrese un email válido';
        isValid = false;
    }

    // Validación 3: Usuario alfanumérico
    if (!/^[a-zA-Z0-9]+$/.test(usuario.value)) {
        usuario.classList.add('is-invalid');
        document.getElementById('errorUsuario').textContent = 'Solo se permiten letras y números';
        isValid = false;
    }

    // Validación 4: Contraseña segura
    if (contrasena.value.length < 12) {
        contrasena.classList.add('is-invalid');
        document.getElementById('errorContrasena').textContent = 'La contraseña debe tener al menos 12 caracteres';
        isValid = false;
    }

    // Validación 5: Coincidencia de contraseñas
    if (contrasena.value !== confirmacion.value) {
        confirmacion.classList.add('is-invalid');
        document.getElementById('errorConfirmacion').textContent = 'Las contraseñas no coinciden';
        isValid = false;
    }

    if(isValid) {
        this.submit();
    }
});

function showError(elementId, message) {
    document.getElementById(elementId).textContent = message;
}

function resetErrors() {
    const errors = document.querySelectorAll('.error');
    errors.forEach(error => error.textContent = '');
}


