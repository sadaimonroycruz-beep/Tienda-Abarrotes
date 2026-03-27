// Validar registro
function validarRegistro() {
    let email = document.getElementById('email').value.trim();
    let password = document.getElementById('password').value;

    // Validar correo
    const emailRegex = /^[^\s]+@[^\s]+\.[^\s]+$/;
    if (!emailRegex.test(email)) {
    alert("Por favor ingresa un correo con formato válido.");
    return false; // Cancelar envío
    }
}

// Validar contraseña
const passwordRegex = /^(?=.{6,})[a-zA-Z0-9]{8,}$/;
if (!passwordRegex.test(password)) {
    alert("La contraseña debe tener mínimo 6 caracteres, una mayúscula, una minúscula y un número."); 
    return false; // Cancelar envío
}

// Enviar datos
return true;