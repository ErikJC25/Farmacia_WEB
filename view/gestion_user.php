<?php
include("../config/c_conexion.php");

session_start();
// Verificar que la sesión esté activa y tengamos el ID
if (!isset($_SESSION['id_usuario'])) {
    die("Acceso no autorizado");
}
$current_admin_id = $_SESSION['id_usuario'];

if (!$conexion) {
    die("Error de conexión: " . mysqli_connect_error());
}

$mostrar = $_GET['mostrar'] ?? 'ambos';

// Consultar usuarios
$usuarios = [];
if ($mostrar === 'usuarios' || $mostrar === 'ambos') {
    $resUsuarios = $conexion->query("SELECT * FROM usuarios");
    $usuarios = $resUsuarios ? $resUsuarios->fetch_all(MYSQLI_ASSOC) : [];
}

// Consultar clientes
$clientes = [];
if ($mostrar === 'clientes' || $mostrar === 'ambos') {
    $resClientes = $conexion->query("SELECT * FROM clientes");
    $clientes = $resClientes ? $resClientes->fetch_all(MYSQLI_ASSOC) : [];
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Gestión de Usuarios y Clientes</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;700&display=swap" rel="stylesheet">
   <link rel="stylesheet" href="../public/css/stylesGestionUser.css">
    
  <style>
    /* Estilos omitidos para brevedad, los puedes copiar del original */
  </style>
</head>
<body>
<div class="d-flex justify-content-end p-3">
  <a href="vAdmin.html" class="btn btn-outline-danger salir-btn"> Salir</a>
</div>

<div class="container dashboard">
  <div class="filter-buttons mb-3">
    <a href="?mostrar=usuarios" class="btn btn-outline-primary <?= $mostrar === 'usuarios' ? 'active' : '' ?>">👤 Usuarios</a>
    <a href="?mostrar=clientes" class="btn btn-outline-success <?= $mostrar === 'clientes' ? 'active' : '' ?>">👥 Clientes</a>
    <a href="?mostrar=ambos" class="btn btn-outline-dark <?= $mostrar === 'ambos' ? 'active' : '' ?>">📋 Ambos</a>
  </div>
  <!-- Mostrar mensajes de error o éxito -->
  <?php if (isset($_GET['error'])): ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
      <?= htmlspecialchars($_GET['error']) ?>
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
  <?php endif; ?>
  
  <?php if (isset($_GET['msg'])): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
      <?= htmlspecialchars($_GET['msg']) ?>
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
  <?php endif; ?>
  <?php if ($mostrar === 'usuarios' || $mostrar === 'ambos'): ?>
  <div class="card mb-4">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="icon-title">🧑‍⚕️</i> Lista de Usuarios</span>
        <button class="btn btn-sm btn-outline-success" data-bs-toggle="modal" data-bs-target="#modalAgregarUsuario">➕ Agregar Usuario</button>
    </div>
    <div class="card-body p-4">
      <?php if (!empty($usuarios)): ?>
      <div class="table-responsive">
        <table class="table table-hover table-bordered">
          <thead>
            <tr>
              <th>ID</th>
              <th>Usuario</th>
              <th>Rol</th>
              <th>Nombre Completo</th>
              <th>Email</th>
              <th>Acciones</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($usuarios as $u): ?>
            <tr>
              <td><?= $u['id_usuario'] ?></td>
              <td><?= htmlspecialchars($u['nombre_usuario']) ?></td>
              <td><?= htmlspecialchars($u['rol']) ?></td>
              <td><?= htmlspecialchars($u['nombre_completo']) ?></td>
              <td><?= htmlspecialchars($u['email']) ?></td>
              <td>
                <button class="btn btn-sm btn-outline-primary editarUsuarioBtn"
                  data-bs-toggle="modal"
                  data-bs-target="#modalEditarUsuario"
                  data-id="<?= $u['id_usuario'] ?>"
                  data-nombre_usuario="<?= htmlspecialchars($u['nombre_usuario']) ?>"
                  data-rol="<?= htmlspecialchars($u['rol']) ?>"
                  data-nombre_completo="<?= htmlspecialchars($u['nombre_completo']) ?>"
                  data-email="<?= htmlspecialchars($u['email']) ?>">
                  ✏️
              </button>

                
                <button class="btn btn-sm btn-outline-danger" onclick="eliminarUsuario(<?= $u['id_usuario'] ?>)">🗑️</button>
              </td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
      <?php else: ?>
        <p class="text-muted text-center">No hay usuarios registrados.</p>
      <?php endif; ?>
    </div>
  </div>
  <?php endif; ?>

  <?php if ($mostrar === 'clientes' || $mostrar === 'ambos'): ?>
  <div class="card">
    <div class="card-header"><i class="icon-title">🧾</i> Lista de Clientes</div>
    <div class="card-body p-4">
      <?php if (!empty($clientes)): ?>
      <div class="table-responsive">
        <table class="table table-hover table-bordered">
          <thead>
            <tr>
              <th>ID</th>
              <th>Nombre</th>
              <th>Email</th>
              <th>Teléfono</th>
              <th>Dirección</th>
              <th>Ciudad</th>
              <th>Provincia</th>
              <th>Código Postal</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($clientes as $c): ?>
            <tr>
              <td><?= $c['id_cliente'] ?></td>
              <td><?= htmlspecialchars($c['nombre_completo']) ?></td>
              <td><?= htmlspecialchars($c['email']) ?></td>
              <td><?= htmlspecialchars($c['telefono']) ?></td>
              <td><?= htmlspecialchars($c['direccion']) ?></td>
              <td><?= htmlspecialchars($c['ciudad']) ?></td>
              <td><?= htmlspecialchars($c['provincia']) ?></td>
              <td><?= htmlspecialchars($c['codigo_postal']) ?></td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
      <?php else: ?>
        <p class="text-muted text-center">No hay clientes registrados.</p>
      <?php endif; ?>
    </div>
  </div>
  <?php endif; ?>
</div>

<!-- Modal editar usuario -->
<div class="modal fade" id="modalEditarUsuario" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <form id="formEditarUsuario" class="modal-content">
      <div class="modal-header bg-success text-white">
        <h5 class="modal-title">Editar Usuario</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <input type="hidden" name="id" id="edit_id_usuario">
        <div class="mb-3">
          <label>Nombre de Usuario</label>
          <input type="text" class="form-control" name="nombre_usuario" id="edit_nombre_usuario" required>
          <div class="invalid-feedback" id="username-error"></div>
        </div>
        <div class="mb-3">
          <label class="form-label">Rol</label>
          <select class="form-control" name="rol" id="edit_rol" required>
            <option value="Administrador">Administrador</option>
            <option value="Personal de Ventas">Personal de Ventas</option>
          </select>
          <small id="rol-help-text" class="form-text text-muted"></small>
        </div>
        <div class="mb-3">
          <label>Nombre Completo</label>
          <input type="text" class="form-control" name="nombre_completo" id="edit_nombre_completo_usuario" required>
        </div>
        <div class="mb-3">
          <label>Email</label>
          <input type="email" class="form-control" name="email" id="edit_email" required>
          <div class="invalid-feedback" id="email-error"></div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="submit" class="btn btn-success">Guardar Cambios</button>
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
      </div>
    </form>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Variables para controlar el usuario actual
    let currentUserId = null;
    let originalEmail = null;
    let originalUsername = null;
    
    // Rellenar modal editar usuario
   document.querySelectorAll('.editarUsuarioBtn').forEach(button => {
    button.addEventListener('click', function() {
        const userId = this.getAttribute('data-id');
        const isCurrentAdmin = (userId == <?php echo $current_admin_id; ?>);
        
        // Llenar datos del formulario
        document.getElementById('edit_id_usuario').value = userId;
        document.getElementById('edit_nombre_usuario').value = this.getAttribute('data-nombre_usuario');
        document.getElementById('edit_nombre_completo_usuario').value = this.getAttribute('data-nombre_completo');
        document.getElementById('edit_email').value = this.getAttribute('data-email');
        
        // Guardar valores originales para comparación
        currentUserId = userId;
        originalEmail = this.getAttribute('data-email');
        originalUsername = this.getAttribute('data-nombre_usuario');
        
        // Manejar el campo de rol
        const rolSelect = document.getElementById('edit_rol');
        rolSelect.value = this.getAttribute('data-rol');
        
        if (isCurrentAdmin) {
            rolSelect.disabled = true;
            rolSelect.style.backgroundColor = '#f8f9fa';
            rolSelect.style.cursor = 'not-allowed';
            document.getElementById('rol-help-text').textContent = "No puedes cambiar tu propio rol";
            
            // Agregar campo oculto con el valor del rol
            if (!document.getElementById('hidden_rol')) {
                const hiddenInput = document.createElement('input');
                hiddenInput.type = 'hidden';
                hiddenInput.name = 'rol';
                hiddenInput.id = 'hidden_rol';
                hiddenInput.value = rolSelect.value;
                document.getElementById('formEditarUsuario').appendChild(hiddenInput);
            } else {
                document.getElementById('hidden_rol').value = rolSelect.value;
            }
        } else {
            rolSelect.disabled = false;
            rolSelect.style.backgroundColor = '';
            rolSelect.style.cursor = '';
            document.getElementById('rol-help-text').textContent = "";
            
            // Eliminar campo oculto si existe
            const hiddenInput = document.getElementById('hidden_rol');
            if (hiddenInput) {
                hiddenInput.remove();
            }
        }
    });
});

    // Validación en tiempo real del nombre de usuario
    document.getElementById('edit_nombre_usuario').addEventListener('blur', function() {
        const newUsername = this.value.trim();
        const errorElement = document.getElementById('username-error');
        
        if (newUsername === originalUsername) {
            // Si el username no ha cambiado, no validamos
            this.classList.remove('is-invalid');
            errorElement.textContent = '';
            return;
        }
        
        if (!newUsername) {
            this.classList.add('is-invalid');
            errorElement.textContent = 'El nombre de usuario es obligatorio';
            return;
        }
        
        // Validar longitud mínima
        if (newUsername.length < 4) {
            this.classList.add('is-invalid');
            errorElement.textContent = 'El nombre de usuario debe tener al menos 4 caracteres';
            return;
        }
        
        // Validar caracteres permitidos
        if (!/^[a-zA-Z0-9_]+$/.test(newUsername)) {
            this.classList.add('is-invalid');
            errorElement.textContent = 'Solo se permiten letras, números y guiones bajos';
            return;
        }
        
        // Verificar si el username ya existe
        fetch(`../model/checkUsername.php?id=${currentUserId}&username=${encodeURIComponent(newUsername)}`)
            .then(response => response.json())
            .then(data => {
                if (data.existe) {
                    this.classList.add('is-invalid');
                    errorElement.textContent = 'El nombre de usuario ya está en uso';
                } else {
                    this.classList.remove('is-invalid');
                    errorElement.textContent = '';
                }
            });
    });

   // Validación en tiempo real del email en edición
document.getElementById('edit_email').addEventListener('blur', async function() {
    const newEmail = this.value.trim();
    const errorElement = document.getElementById('email-error');
    const userId = document.getElementById('edit_id_usuario').value;
    
    if (!userId) return; // No hay usuario seleccionado
    
    if (newEmail === originalEmail) {
        // Si el email no ha cambiado, no validamos
        this.classList.remove('is-invalid');
        errorElement.textContent = '';
        return;
    }
    
    if (!newEmail) {
        this.classList.add('is-invalid');
        errorElement.textContent = 'El email es obligatorio';
        return;
    }
    
    // Validar formato de email
    if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(newEmail)) {
        this.classList.add('is-invalid');
        errorElement.textContent = 'Formato de email inválido (ej: usuario@dominio.com)';
        return;
    }
    
    try {
        const response = await fetch(`../model/checkEmail.php?id=${userId}&email=${encodeURIComponent(newEmail)}`);
        if (!response.ok) throw new Error('Error en la respuesta del servidor');
        
        const data = await response.json();
        
        if (data.existe) {
            this.classList.add('is-invalid');
            errorElement.textContent = 'El email ya está en uso por otro usuario o cliente';
        } else {
            this.classList.remove('is-invalid');
            errorElement.textContent = '';
        }
    } catch (error) {
        console.error('Error al validar email:', error);
        this.classList.add('is-invalid');
        errorElement.textContent = 'Error al verificar disponibilidad';
    }
});

    // Envío del formulario de edición
document.getElementById('formEditarUsuario').addEventListener('submit', async function(e) {
    e.preventDefault();
    
    // Verificar si hay errores de validación
    const invalidFields = this.querySelectorAll('.is-invalid');
    if (invalidFields.length > 0) {
        alert('Por favor corrige los errores antes de enviar el formulario');
        return;
    }
    
    const form = this;
    const submitBtn = form.querySelector('button[type="submit"]');
    const originalBtnContent = submitBtn.innerHTML;
    
    submitBtn.disabled = true;
    submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Guardando...';
    
    try {
        const formData = new FormData(form);
        
        const response = await fetch('../model/EditarUser.php', {
            method: 'POST',
            body: formData
        });
        
        const data = await response.json();
        
        if (!response.ok) {
            // Manejar errores específicos
            if (data.field) {
                const fieldElement = document.getElementById(`edit_${data.field}`);
                if (fieldElement) {
                    fieldElement.classList.add('is-invalid');
                    const errorElement = document.getElementById(`${data.field}-error`);
                    if (errorElement) errorElement.textContent = data.message;
                    fieldElement.focus();
                }
            }
            
            // Mostrar alerta de error
            const toastElement = document.getElementById('liveToast');
            const toastMessage = document.getElementById('toastMessage');
            
            if (toastElement && toastMessage) {
                toastElement.classList.remove('bg-success');
                toastElement.classList.add('bg-danger');
                toastMessage.textContent = data.message || 'Error al actualizar usuario';
                const toast = new bootstrap.Toast(toastElement);
                toast.show();
            }
            
            throw new Error(data.message || 'Error en el servidor');
        }
        
        if (data.success) {
            // Mostrar notificación de éxito
            const toastElement = document.getElementById('liveToast');
            const toastMessage = document.getElementById('toastMessage');
            
            if (toastElement && toastMessage) {
                toastElement.classList.remove('bg-danger');
                toastElement.classList.add('bg-success');
                toastMessage.textContent = data.message || 'Usuario actualizado con éxito';
                const toast = new bootstrap.Toast(toastElement);
                toast.show();
            }
            
            // Cerrar modal y recargar
            bootstrap.Modal.getInstance(document.getElementById('modalEditarUsuario')).hide();
            setTimeout(() => window.location.reload(), 1500);
        }
    } catch (error) {
        console.error('Error:', error);
    } finally {
        submitBtn.disabled = false;
        submitBtn.innerHTML = originalBtnContent;
    }
});
});
</script>


<!-- Modal Agregar Usuario -->
<!-- Modal Agregar Usuario -->
<div class="modal fade" id="modalAgregarUsuario" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <form action="../model/registroUser.php" method="post" id="formAgregarUsuario" class="modal-content border-0 shadow rounded-4">
      <!-- Encabezado -->
      <div class="modal-header bg-gradient bg-primary text-white rounded-top-4 py-3 px-4">
        <h5 class="modal-title fw-semibold">
          <i class="bi bi-person-plus-fill me-2"></i> Registrar Nuevo Usuario
        </h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Cerrar"></button>
      </div>

      <!-- Cuerpo del formulario -->
      <div class="modal-body px-4 py-3 bg-light rounded-bottom">
        <!-- Alert para mensajes generales -->
        <div id="alert-message" class="alert alert-danger d-none"></div>
        
        <!-- Nombre completo -->
        <div class="mb-3">
          <label class="form-label fw-semibold">Nombre Completo <span class="text-danger">*</span></label>
          <input type="text" class="form-control rounded-3 shadow-sm" name="nombre_completo" id="nombre_completo" placeholder="Ej: Juan Pérez" required>
          <div class="invalid-feedback" id="nombre_completo-error">Por favor ingresa tu nombre completo</div>
        </div>

        <!-- Nombre de usuario -->
        <div class="mb-3">
          <label class="form-label fw-semibold">Nombre de Usuario <span class="text-danger">*</span></label>
          <input type="text" class="form-control rounded-3 shadow-sm" name="nombre_usuario" id="nombre_usuario" placeholder="Ej: jperez" required>
          <div class="invalid-feedback" id="nombre_usuario-error"></div>
          <small class="form-text text-muted">Mínimo 4 caracteres, solo letras, números y guiones bajos (_)</small>
        </div>

        <!-- Correo electrónico -->
        <div class="mb-3">
          <label class="form-label fw-semibold">Email <span class="text-danger">*</span></label>
          <input type="email" class="form-control rounded-3 shadow-sm" name="email" id="email" placeholder="usuario@ejemplo.com" required>
          <div class="invalid-feedback" id="email-error"></div>
          <small class="form-text text-muted">Ejemplo válido: usuario@dominio.com</small>
        </div>

        <!-- Rol del usuario -->
        <div class="mb-3">
          <label class="form-label fw-semibold">Rol <span class="text-danger">*</span></label>
          <select name="rol" class="form-select rounded-3 shadow-sm" id="rol" required>
            <option value="" disabled selected>-- Selecciona un rol --</option>
            <option value="Administrador">Administrador</option>
            <option value="Personal de Ventas">Personal de Ventas</option>
          </select>
          <div class="invalid-feedback" id="rol-error">Por favor selecciona un rol</div>
        </div>

        <!-- Contraseña -->
        <div class="mb-3">
          <label class="form-label fw-semibold">Contraseña <span class="text-danger">*</span></label>
          <input type="password" class="form-control rounded-3 shadow-sm" name="clave" id="clave" placeholder="********" required>
          <div class="invalid-feedback" id="clave-error"></div>
          <small class="form-text text-muted">Mínimo 8 caracteres, debe incluir letras y números</small>
        </div>

        <!-- Confirmar contraseña -->
        <div class="mb-3">
          <label class="form-label fw-semibold">Confirmar Contraseña <span class="text-danger">*</span></label>
          <input type="password" class="form-control rounded-3 shadow-sm" name="confirmar_clave" id="confirmar_clave" placeholder="********" required>
          <div class="invalid-feedback" id="confirmar_clave-error"></div>
        </div>
      </div>

      <!-- Botones -->
      <div class="modal-footer px-4 py-3 bg-white border-0 d-grid gap-2">
        <button type="submit" class="btn btn-success fw-bold rounded-3 py-2">
          <i class="bi bi-person-check-fill me-1"></i> Registrar Usuario
        </button>
        <button type="button" class="btn btn-outline-secondary rounded-3 py-2" data-bs-dismiss="modal">
          <i class="bi bi-x-circle me-1"></i> Cancelar
        </button>
      </div>
    </form>
  </div>
</div>

<!-- Toast de Notificación (Agregar esto al final del body) -->
<div class="position-fixed bottom-0 end-0 p-3" style="z-index: 11">
  <div id="liveToast" class="toast align-items-center text-white bg-success border-0" role="alert" aria-live="assertive" aria-atomic="true">
    <div class="d-flex">
      <div class="toast-body" id="toastMessage">
        <!-- Mensaje se insertará aquí -->
      </div>
      <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
    </div>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('formAgregarUsuario');
    const modal = new bootstrap.Modal(document.getElementById('modalAgregarUsuario'));
    
    // Validación en tiempo real del nombre completo
    document.getElementById('nombre_completo').addEventListener('blur', function() {
        const nombre = this.value.trim();
        const errorElement = document.getElementById('nombre_completo-error');
        
        if (!nombre) {
            this.classList.add('is-invalid');
            errorElement.textContent = 'El nombre completo es obligatorio';
            return;
        }
        
        if (nombre.split(' ').length < 2) {
            this.classList.add('is-invalid');
            errorElement.textContent = 'Ingresa al menos nombre y apellido';
            return;
        }
        
        this.classList.remove('is-invalid');
        errorElement.textContent = '';
    });

    // Validación en tiempo real del nombre de usuario
    document.getElementById('nombre_usuario').addEventListener('blur', async function() {
        const username = this.value.trim();
        const errorElement = document.getElementById('nombre_usuario-error');
        
        if (!username) {
            this.classList.add('is-invalid');
            errorElement.textContent = 'El nombre de usuario es obligatorio';
            return;
        }
        
        if (username.length < 4) {
            this.classList.add('is-invalid');
            errorElement.textContent = 'Debe tener al menos 4 caracteres';
            return;
        }
        
        if (!/^[a-zA-Z0-9_]+$/.test(username)) {
            this.classList.add('is-invalid');
            errorElement.textContent = 'Solo letras, números y guiones(_)';
            return;
        }
        
        try {
            const response = await fetch(`../model/checkUsername.php?username=${encodeURIComponent(username)}`);
            if (!response.ok) throw new Error('Error en la respuesta del servidor');
            
            const data = await response.json();
            
            if (data.existe) {
                this.classList.add('is-invalid');
                errorElement.textContent = 'Este nombre de usuario ya está registrado';
            } else {
                this.classList.remove('is-invalid');
                errorElement.textContent = '';
            }
        } catch (error) {
            console.error('Error al validar usuario:', error);
            this.classList.add('is-invalid');
            errorElement.textContent = 'Error al verificar disponibilidad';
        }
    });

    // Validación en tiempo real del email
    document.getElementById('email').addEventListener('blur', async function() {
        const email = this.value.trim();
        const errorElement = document.getElementById('email-error');
        
        if (!email) {
            this.classList.add('is-invalid');
            errorElement.textContent = 'El email es obligatorio';
            return;
        }
        
        if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
            this.classList.add('is-invalid');
            errorElement.textContent = 'Formato de email inválido (ej: usuario@dominio.com)';
            return;
        }
        
        try {
            const response = await fetch(`../model/checkEmail.php?email=${encodeURIComponent(email)}`);
            if (!response.ok) throw new Error('Error en la respuesta del servidor');
            
            const data = await response.json();
            
            if (data.existe) {
                this.classList.add('is-invalid');
                errorElement.textContent = 'Este email ya está registrado';
            } else {
                this.classList.remove('is-invalid');
                errorElement.textContent = '';
            }
        } catch (error) {
            console.error('Error al validar email:', error);
            this.classList.add('is-invalid');
            errorElement.textContent = 'Error al verificar disponibilidad';
        }
    });

    // Validación en tiempo real de contraseña
    document.getElementById('clave').addEventListener('input', function() {
        const password = this.value;
        const errorElement = document.getElementById('clave-error');
        
        if (!password) {
            this.classList.add('is-invalid');
            errorElement.textContent = 'La contraseña es obligatoria';
            return;
        }
        
        if (password.length < 8) {
            this.classList.add('is-invalid');
            errorElement.textContent = 'Debe tener al menos 8 caracteres';
            return;
        }
        
        if (!/[A-Za-z]/.test(password) || !/[0-9]/.test(password)) {
            this.classList.add('is-invalid');
            errorElement.textContent = 'Debe contener letras y números';
            return;
        }
        
        this.classList.remove('is-invalid');
        errorElement.textContent = '';
    });

    // Validación en tiempo real de confirmación de contraseña
    document.getElementById('confirmar_clave').addEventListener('input', function() {
        const password = document.getElementById('clave').value;
        const confirmPassword = this.value;
        const errorElement = document.getElementById('confirmar_clave-error');
        
        if (!confirmPassword) {
            this.classList.add('is-invalid');
            errorElement.textContent = 'Confirma tu contraseña';
            return;
        }
        
        if (password !== confirmPassword) {
            this.classList.add('is-invalid');
            errorElement.textContent = 'Las contraseñas no coinciden';
        } else {
            this.classList.remove('is-invalid');
            errorElement.textContent = '';
        }
    });

    // Validación de rol
    document.getElementById('rol').addEventListener('change', function() {
        if (!this.value) {
            this.classList.add('is-invalid');
            document.getElementById('rol-error').textContent = 'Selecciona un rol';
        } else {
            this.classList.remove('is-invalid');
            document.getElementById('rol-error').textContent = '';
        }
    });

    // Envío del formulario
    form.addEventListener('submit', async function(e) {
        e.preventDefault();
        
        // Disparar eventos blur para forzar validación de todos los campos
        const fieldsToValidate = ['nombre_completo', 'nombre_usuario', 'email', 'clave', 'confirmar_clave', 'rol'];
        fieldsToValidate.forEach(field => {
            document.getElementById(field).dispatchEvent(new Event('blur'));
        });
        
        // Verificar si hay errores
        const invalidFields = form.querySelectorAll('.is-invalid');
        if (invalidFields.length > 0) {
            document.getElementById('alert-message').classList.remove('d-none');
            document.getElementById('alert-message').textContent = 'Por favor, corrige los errores marcados';
            invalidFields[0].focus();
            return;
        }
        
        // Mostrar loading en el botón
        const submitBtn = form.querySelector('button[type="submit"]');
        const originalBtnContent = submitBtn.innerHTML;
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Registrando...';
        
        try {
            const formData = new FormData(form);
            
            const response = await fetch('../model/registroUser.php', {
                method: 'POST',
                body: formData
            });
            
            const data = await response.json();
            
            if (!response.ok) {
                if (data.field) {
                    const fieldElement = document.getElementById(data.field);
                    if (fieldElement) {
                        fieldElement.classList.add('is-invalid');
                        const errorElement = document.getElementById(`${data.field}-error`);
                        if (errorElement) errorElement.textContent = data.message;
                        fieldElement.focus();
                    }
                }
                
                document.getElementById('alert-message').classList.remove('d-none');
                document.getElementById('alert-message').textContent = data.message || 'Error al registrar el usuario';
                throw new Error(data.message || 'Error en el servidor');
            }
            
            if (data.success) {
                // Mostrar notificación de éxito si existe el toast
                const toastElement = document.getElementById('liveToast');
                const toastMessage = document.getElementById('toastMessage');
                
                if (toastElement && toastMessage) {
                    const toast = new bootstrap.Toast(toastElement);
                    toastMessage.textContent = data.message || 'Usuario registrado con éxito';
                    toast.show();
                }
                
                // Cerrar el modal después de 1 segundo
                setTimeout(() => {
                    modal.hide();
                    
                    // Resetear el formulario
                    form.reset();
                    form.querySelectorAll('.is-invalid').forEach(el => el.classList.remove('is-invalid'));
                    form.querySelectorAll('.invalid-feedback').forEach(el => el.textContent = '');
                    document.getElementById('alert-message').classList.add('d-none');
                    
                    // Recargar la página después de cerrar el modal
                    setTimeout(() => window.location.reload(), 500);
                }, 1000);
            }
        } catch (error) {
            console.error('Error:', error);
            document.getElementById('alert-message').classList.remove('d-none');
            document.getElementById('alert-message').textContent = error.message || 'Error en la conexión con el servidor';
        } finally {
            submitBtn.disabled = false;
            submitBtn.innerHTML = originalBtnContent;
        }
    });
    
    // Limpiar el formulario al cerrar el modal
    document.getElementById('modalAgregarUsuario').addEventListener('hidden.bs.modal', function() {
        form.reset();
        form.querySelectorAll('.is-invalid').forEach(el => el.classList.remove('is-invalid'));
        form.querySelectorAll('.invalid-feedback').forEach(el => el.textContent = '');
        document.getElementById('alert-message').classList.add('d-none');
    });
});
</script>

<!-- Bootstrap Icons -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
  // Rellenar modal editar usuario
  document.querySelectorAll('.editarUsuarioBtn').forEach(button => {
    button.addEventListener('click', () => {
      document.getElementById('edit_id_usuario').value = button.dataset.id;
      document.getElementById('edit_nombre_usuario').value = button.dataset.nombre_usuario;
      document.getElementById('edit_rol').value = button.dataset.rol;
      document.getElementById('edit_nombre_completo_usuario').value = button.dataset.nombre_completo;
      document.getElementById('edit_email').value = button.dataset.email;
    });
  });

  // Funciones para editar y eliminar usuario
  function editarUsuario(id) {
    alert("Editar usuario con ID: " + id);
    // Puedes agregar aquí lógica para abrir el modal o redireccionar
  }

  function eliminarUsuario(id) {
    if (confirm("¿Estás seguro que quieres eliminar el usuario con ID " + id + "?")) {
      window.location.href = `../model/EliminarUsr.php?tipo=usuario&id=${id}`;
    }
  }

  
</script>

<script>
// Limpiar la URL inmediatamente pero mantener el mensaje visible
document.addEventListener('DOMContentLoaded', function() {
    if (window.location.search.includes('error=') || window.location.search.includes('msg=')) {
        // Crear nueva URL sin los parámetros de mensaje
        const cleanUrl = new URL(window.location.href);
        cleanUrl.searchParams.delete('error');
        cleanUrl.searchParams.delete('msg');
        
        // Reemplazar en el historial sin recargar
        window.history.replaceState({}, document.title, cleanUrl.toString());
        
        // Opcional: Cerrar automáticamente después de 5 segundos
        setTimeout(() => {
            document.querySelectorAll('.alert').forEach(alert => {
                const bsAlert = new bootstrap.Alert(alert);
                bsAlert.close();
            });
        }, 5000);
    }
});
</script>
</body>
</html>