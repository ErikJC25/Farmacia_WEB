document.addEventListener('DOMContentLoaded', function() {
    // --- Elementos del DOM (Globales para ambos conjuntos de lógica) ---
    const loginModal = document.getElementById('loginModal');
    const registerModal = document.getElementById('registerModal');
    const openLoginBtn = document.getElementById('openLoginModal');
    const openRegisterBtn = document.getElementById('openRegisterModal');
    const closeLoginBtn = document.getElementById('closeLoginModal');
    const closeRegisterBtn = document.getElementById('closeRegisterModal');
    const switchToRegister = document.getElementById('switchToRegister');
    const switchToLogin = document.getElementById('switchToLogin');
    const loginForm = document.getElementById('loginForm');
    const usuarioInput = document.getElementById('usuario_o_email');
    const passwordInput = document.getElementById('password');

    // Elementos específicos del formulario de registro
    const showMoreBtn = document.getElementById('showMoreFields');
    const backBtn = document.getElementById('backToBasic');
    const basicFields = document.getElementById('basicFields');
    const additionalFields = document.getElementById('additionalFields');
    const registerForm = document.getElementById('registerForm');
    const emailInput = document.getElementById('email');
    const contrasenaInput = document.getElementById('contrasena'); // Renombrado para evitar conflicto
    const confirmPasswordInput = document.getElementById('confirmPassword');
    const nombreInput = document.getElementById('nombre_completo');
    const telefonoInput = document.getElementById('telefono');
    const direccionInput = document.getElementById('direccion');
    const provinciaInput = document.getElementById('provincia');
    const ciudadInput = document.getElementById('ciudad');
    const codigoPostalInput = document.getElementById('codigo_postal');
    const termsCheckbox = document.getElementById('terms');

    // Variables de estado
    let emailExists = false;
    let isCheckingEmail = false;

    // --- Funciones para manejar la visibilidad de los modales ---
    function openModal(modal) {
        // Cierra todos los modales antes de abrir el deseado
        if (loginModal) loginModal.style.display = 'none';
        if (registerModal) registerModal.style.display = 'none';
        
        if (modal) {
            modal.style.display = 'flex'; // Usar 'flex' para centrar
            // Asegurarse de que al abrir el registro, solo se muestren los campos básicos
            if (modal.id === 'registerModal' && basicFields && additionalFields) {
                basicFields.style.display = 'block';
                additionalFields.style.display = 'none';
            }
        }
    }

    function closeModal(modal) {
        if (modal) {
            modal.style.display = 'none';
        }
        clearErrors(); // Limpiar errores al cerrar cualquier modal
    }

    // --- Funciones de manejo de errores y validación para ambos formularios ---

    // Crear elementos de error para cada campo
    function createErrorElements() {
        const fields = ['usuario_o_email', 'password', 'nombre_completo', 'email', 'contrasena', 
                        'confirmPassword', 'telefono', 'direccion', 'provincia', 'ciudad', 
                        'codigo_postal', 'terms']; // Agrega todos los campos que puedan tener errores
        fields.forEach(fieldId => {
            const input = document.getElementById(fieldId);
            if (input && !input.parentNode.querySelector(`.error-message[data-for="${fieldId}"]`)) { // Evita duplicados
                const errorElement = document.createElement('span'); // Usar span para errores inline
                errorElement.className = 'error-message';
                errorElement.style.color = 'red';
                errorElement.style.fontSize = '0.8rem';
                errorElement.style.marginTop = '5px';
                errorElement.style.display = 'none'; // Oculto por defecto
                errorElement.setAttribute('data-for', fieldId); // Asocia el error al campo
                input.parentNode.insertBefore(errorElement, input.nextSibling);
            }
        });
    }

    // Mostrar error en un campo específico
    function showFieldError(fieldId, message) {
        const errorElement = document.querySelector(`.error-message[data-for="${fieldId}"]`);
        const input = document.getElementById(fieldId);
        if (errorElement) {
            errorElement.textContent = message;
            errorElement.style.display = 'block';
        }
        if (input) {
            input.classList.add('input-error'); // Añadir clase para resaltar el borde
        }
    }

    // Ocultar error de un campo específico
    function hideFieldError(fieldId) {
        const errorElement = document.querySelector(`.error-message[data-for="${fieldId}"]`);
        const input = document.getElementById(fieldId);
        if (errorElement) {
            errorElement.textContent = '';
            errorElement.style.display = 'none';
        }
        if (input) {
            input.classList.remove('input-error'); // Quitar clase de error
        }
    }

    // Limpiar todos los errores
    function clearErrors() {
        document.querySelectorAll('.error-message').forEach(el => {
            el.textContent = '';
            el.style.display = 'none';
        });
        document.querySelectorAll('.input-error').forEach(el => {
            el.classList.remove('input-error');
        });
        if (window.location.search.includes('error')) {
            history.replaceState(null, null, window.location.pathname);
        }
    }

    // Validar campos en tiempo real para login
    function setupLoginFieldValidation() {
        if (usuarioInput) {
            usuarioInput.addEventListener('input', function() {
                if (this.value.trim() === '') {
                    showFieldError('usuario_o_email', 'El usuario o email es requerido');
                } else {
                    hideFieldError('usuario_o_email');
                }
            });
        }

        if (passwordInput) {
            passwordInput.addEventListener('input', function() {
                if (this.value.trim() === '') {
                    showFieldError('password', 'La contraseña es requerida');
                } else {
                    hideFieldError('password');
                }
            });
        }
    }

    // Obtener parámetros de la URL y manejar error inicial (solo para login)
    function handleInitialError() {
        const urlParams = new URLSearchParams(window.location.search);
        const error = urlParams.get('error');
        const user = urlParams.get('user');

        if (error) {
            // Asegurarse de que los elementos de error existan antes de usarlos
            createErrorElements(); 
            
            // Determinar a qué campo pertenece el error
            if (error.toLowerCase().includes('contraseña') || error.toLowerCase().includes('password')) {
                showFieldError('password', error);
            } else {
                showFieldError('usuario_o_email', error);
            }
            
            if (user) {
                if (usuarioInput) usuarioInput.value = decodeURIComponent(user);
            }
            
            openModal(loginModal); // Abre solo el modal de login si hay error de login
        }
    }

    // --- Lógica del formulario de registro multi-paso y validación ---

    // Validar email único
    async function checkEmailExists(email) {
        if (isCheckingEmail) return;
        
        if (!email) {
            emailExists = false;
            return;
        }

        if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
            showFieldError('email', 'Formato de correo inválido');
            return;
        }

        isCheckingEmail = true;
        
        try {
            const response = await fetch('model/checkEmail.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: `email=${encodeURIComponent(email)}`
            });
            
            const data = await response.json();
            emailExists = data.exists;
            
            if (emailExists) {
                showFieldError('email', 'Este correo ya está registrado');
            } else {
                hideFieldError('email');
            }
        } catch (error) {
            console.error('Error al verificar email:', error);
            // Considera mostrar un error genérico al usuario si la API falla
        } finally {
            isCheckingEmail = false;
        }
    }

    // Validar contraseña
    function validatePasswordRegister() {
        const password = contrasenaInput.value;
        const confirmPassword = confirmPasswordInput.value;
        let isValid = true;
        
        if (password.length < 8) {
            showFieldError('contrasena', 'La contraseña debe tener al menos 8 caracteres');
            isValid = false;
        } else {
            hideFieldError('contrasena');
        }
        
        if (password !== confirmPassword) {
            showFieldError('confirmPassword', 'Las contraseñas no coinciden');
            isValid = false;
        } else {
            hideFieldError('confirmPassword');
        }
        
        return isValid;
    }

    // Validar campos básicos del registro
    function validateBasicFields() {
        let isValid = true;
        
        if (!nombreInput.value.trim()) {
            showFieldError('nombre_completo', 'Nombre completo es requerido');
            isValid = false;
        } else {
            hideFieldError('nombre_completo');
        }
        
        if (!emailInput.value.trim()) {
            showFieldError('email', 'Correo electrónico es requerido');
            isValid = false;
        } else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(emailInput.value)) {
            showFieldError('email', 'Formato de correo inválido');
            isValid = false;
        } else if (emailExists) { // Si ya se verificó y existe
            showFieldError('email', 'Este correo ya está registrado');
            isValid = false;
        } else {
            hideFieldError('email');
        }
        
        // Asegúrate de que ambas validaciones de contraseña estén conectadas
        if (!contrasenaInput.value.trim()) {
            showFieldError('contrasena', 'Contraseña es requerida');
            isValid = false;
        }
        if (!confirmPasswordInput.value.trim()) {
            showFieldError('confirmPassword', 'Confirmar contraseña es requerido');
            isValid = false;
        }
        if (!validatePasswordRegister()) { // Llama a la función que compara y valida longitud
            isValid = false;
        }
        
        return isValid;
    }

    // Validar campos adicionales del registro
    function validateAdditionalFields() {
        let isValid = true;
        
        if (!telefonoInput.value.trim()) {
            showFieldError('telefono', 'Teléfono es requerido');
            isValid = false;
        } else if (!/^[0-9]{10,15}$/.test(telefonoInput.value)) {
            showFieldError('telefono', 'Teléfono debe contener solo números (10-15 dígitos)');
            isValid = false;
        } else {
            hideFieldError('telefono');
        }
        
        if (!direccionInput.value.trim()) {
            showFieldError('direccion', 'Dirección es requerida');
            isValid = false;
        } else {
            hideFieldError('direccion');
        }
        
        if (!provinciaInput.value) {
            showFieldError('provincia', 'Provincia es requerida');
            isValid = false;
        } else {
            hideFieldError('provincia');
        }
        
        if (!ciudadInput.value.trim()) {
            showFieldError('ciudad', 'Ciudad es requerida');
            isValid = false;
        } else {
            hideFieldError('ciudad');
        }
        
        if (!codigoPostalInput.value.trim()) {
            showFieldError('codigo_postal', 'Código postal es requerido');
            isValid = false;
        } else {
            hideFieldError('codigo_postal');
        }
        
        if (!termsCheckbox.checked) {
            showFieldError('terms', 'Debes aceptar los términos y condiciones');
            isValid = false;
        } else {
            hideFieldError('terms');
        }
        
        return isValid;
    }

    // --- Inicialización y Event Listeners ---

    // Asegura que los elementos de error se creen al cargar
    createErrorElements();
    setupLoginFieldValidation(); // Configura la validación en tiempo real para login

    // Maneja el error inicial de URL si existe (abrirá el modal de login)
    handleInitialError();

    // Event listeners para los botones de la cabecera (abrir modales)
    if (openLoginBtn) {
        openLoginBtn.addEventListener('click', function(e) {
            e.preventDefault();
            openModal(loginModal);
        });
    }

    if (openRegisterBtn) {
        openRegisterBtn.addEventListener('click', function(e) {
            e.preventDefault();
            openModal(registerModal);
        });
    }

    // Event listeners para cerrar modales (botón X y clic fuera)
    if (closeLoginBtn) {
        closeLoginBtn.addEventListener('click', function() {
            closeModal(loginModal);
        });
    }

    if (closeRegisterBtn) {
        closeRegisterBtn.addEventListener('click', function() {
            closeModal(registerModal);
        });
    }

    // Cerrar modales al hacer clic fuera del contenido del modal
    if (loginModal) {
        loginModal.addEventListener('click', function(e) {
            if (e.target === loginModal) {
                closeModal(loginModal);
            }
        });
    }

    if (registerModal) {
        registerModal.addEventListener('click', function(e) {
            if (e.target === registerModal) {
                closeModal(registerModal);
            }
        });
    }

    // Lógica para alternar entre Login y Registro dentro de los modales
    if (switchToRegister) {
        switchToRegister.addEventListener('click', function(e) {
            e.preventDefault();
            openModal(registerModal);
        });
    }

    if (switchToLogin) {
        switchToLogin.addEventListener('click', function(e) {
            e.preventDefault();
            openModal(loginModal);
        });
    }

    // Event listeners para el formulario de registro de varios pasos
    if (emailInput) {
        emailInput.addEventListener('blur', () => {
            checkEmailExists(emailInput.value.trim());
        });

        emailInput.addEventListener('input', () => {
            emailExists = false;
            hideFieldError('email');
        });
    }

    // Usamos contrasenaInput para el campo de contraseña en el registro
    if (contrasenaInput && confirmPasswordInput) {
        [contrasenaInput, confirmPasswordInput].forEach(input => {
            input.addEventListener('input', () => {
                if (contrasenaInput.value || confirmPasswordInput.value) { // Valida si al menos uno tiene valor
                    validatePasswordRegister();
                } else {
                    hideFieldError('contrasena');
                    hideFieldError('confirmPassword');
                }
            });
        });
    }
    
    // Event listener para el botón "Continuar" del registro
    if (showMoreBtn) {
        showMoreBtn.addEventListener('click', function(e) {
            e.preventDefault();
            
            // Re-validar email justo antes de pasar a la siguiente sección
            // para asegurarse de que el estado `emailExists` esté actualizado
            checkEmailExists(emailInput.value.trim()).then(() => {
                // Solo procedemos si el email no existe (o si la validación es instantánea y no asíncrona)
                // Es mejor llamar a validateBasicFields() de nuevo aquí para que recoja el estado actualizado
                if (validateBasicFields()) {
                    if (basicFields) basicFields.style.display = 'none';
                    if (additionalFields) additionalFields.style.display = 'block';
                }
            });
        });
    }

    // Event listener para el botón "Atrás" del registro
    if (backBtn) {
        backBtn.addEventListener('click', function(e) {
            e.preventDefault();
            if (additionalFields) additionalFields.style.display = 'none';
            if (basicFields) basicFields.style.display = 'block';
            clearErrors(); // Limpiar errores al regresar a la primera parte
        });
    }

    // Event listener para el envío final del formulario de registro
    if (registerForm) {
        registerForm.addEventListener('submit', function(e) {
            let basicValid = validateBasicFields();
            let additionalValid = validateAdditionalFields();

            if (!basicValid || !additionalValid) {
                e.preventDefault(); // Detener el envío del formulario
                
                // Mostrar la sección con errores
                if (!basicValid) {
                    if (additionalFields) additionalFields.style.display = 'none';
                    if (basicFields) basicFields.style.display = 'block';
                } else {
                    // Si los básicos son válidos, pero los adicionales no, mostrar los adicionales
                    if (basicFields) basicFields.style.display = 'none';
                    if (additionalFields) additionalFields.style.display = 'block';
                    
                    // Desplazarse al primer error en la segunda parte
                    const firstError = additionalFields.querySelector('.error-message[style*="block"]'); // Buscar solo errores visibles
                    if (firstError) {
                        firstError.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    }
                }
            }
        });
    }
});