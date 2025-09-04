document.getElementById('loginForm').addEventListener('submit', function(e) {
    e.preventDefault();
    const usuario = document.getElementById('usuario').value.trim();
    const contraseña = document.getElementById('contraseña').value;
    let isValid = true;

    // Validación 1: Campos vacíos
    if (!usuario) {
        document.getElementById('errorUsuario').textContent = 'El usuario es obligatorio';
        isValid = false;
    } else {
        document.getElementById('errorUsuario').textContent = '';
    }

    // Validación 2: Longitud de contraseña (mínimo 12 caracteres)
    if (contraseña.length < 12) {
        document.getElementById('errorContraseña').textContent = 'La contraseña debe tener al menos 12 caracteres';
        isValid = false;
    } else {
        document.getElementById('errorContraseña').textContent = '';
    }

    // Validación 3: Caracteres alfanuméricos en usuario
    if (!/^[a-zA-Z0-9]+$/.test(usuario)) {
        document.getElementById('errorUsuario').textContent = 'Solo se permiten letras y números';
        isValid = false;
    }

    // Si todo es válido, simular envío al backend
    if (isValid) {
        console.log('Datos válidos. Enviando al backend...', { usuario, contraseña });
        alert('Login exitoso (simulado). Ver consola para detalles.');
        
        // Simular registro de log (para la Semana 6)
        const logEntry = {
            timestamp: new Date().toISOString(),
            event: "LOGIN_EXITOSO",
            usuario,
            ip: "192.168.1.1" // Simulado
        };
        console.log('Log generado:', logEntry);
    }
});