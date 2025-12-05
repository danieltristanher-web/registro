<?php
// =====================================================
// ARCHIVO: index.php
// Página principal con formulario y lista de usuarios
// =====================================================

// Incluir archivo de configuración
require_once 'config.php';

// Variables para mensajes
$mensaje = '';
$tipo_mensaje = '';

// Procesar el formulario cuando se envía
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['registrar'])) {
    // Obtener y limpiar datos del formulario
    $nombre = trim($_POST['nombre']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $telefono = trim($_POST['telefono']);
    
    // Validaciones del lado del servidor
    if (empty($nombre) || empty($email) || empty($password)) {
        $mensaje = 'Por favor completa todos los campos obligatorios';
        $tipo_mensaje = 'error';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $mensaje = 'Por favor ingresa un email válido';
        $tipo_mensaje = 'error';
    } elseif (strlen($password) < 6) {
        $mensaje = 'La contraseña debe tener al menos 6 caracteres';
        $tipo_mensaje = 'error';
    } else {
        // Conectar a la base de datos
        $conn = conectarDB();
        
        // Verificar si el email ya existe
        $stmt = $conn->prepare("SELECT id FROM usuarios WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $resultado = $stmt->get_result();
        
        if ($resultado->num_rows > 0) {
            $mensaje = 'Este email ya está registrado';
            $tipo_mensaje = 'error';
        } else {
            // Encriptar la contraseña
            $password_hash = password_hash($password, PASSWORD_DEFAULT);
            
            // Insertar nuevo usuario
            $stmt = $conn->prepare("INSERT INTO usuarios (nombre, email, password, telefono) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("ssss", $nombre, $email, $password_hash, $telefono);
            
            if ($stmt->execute()) {
                $mensaje = '¡Usuario registrado exitosamente!';
                $tipo_mensaje = 'success';
            } else {
                $mensaje = 'Error al registrar usuario';
                $tipo_mensaje = 'error';
            }
        }
        
        $stmt->close();
        $conn->close();
    }
}

// Obtener todos los usuarios de la base de datos
$conn = conectarDB();
$usuarios = $conn->query("SELECT id, nombre, email, telefono, fecha_registro FROM usuarios ORDER BY fecha_registro DESC");
$total_usuarios = $usuarios->num_rows;
$conn->close();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema de Registro de Usuarios</title>
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <!-- Fondo animado -->
    <div class="background-animation"></div>
    
    <div class="container">
        <!-- Encabezado -->
        <header class="header">
            <div class="header-content">
                <i class="fas fa-database icon-main"></i>
                <h1>Sistema de Registro</h1>
                <p>Gestión de usuarios con MySQL</p>
            </div>
            <div class="connection-status">
                <span class="status-dot"></span>
                <span>Base de datos conectada</span>
            </div>
        </header>

        <!-- Mostrar mensaje de éxito o error -->
        <?php if ($mensaje): ?>
        <div class="mensaje <?php echo $tipo_mensaje; ?>">
            <i class="fas <?php echo $tipo_mensaje === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle'; ?>"></i>
            <span><?php echo htmlspecialchars($mensaje); ?></span>
        </div>
        <?php endif; ?>

        <div class="grid">
            <!-- Formulario de Registro -->
            <div class="card">
                <div class="card-header">
                    <i class="fas fa-user-plus"></i>
                    <h2>Nuevo Usuario</h2>
                </div>
                <div class="card-body">
                    <div class="formulario">
                        <div class="form-group">
                            <label for="nombre">
                                <i class="fas fa-user"></i>
                                Nombre Completo *
                            </label>
                            <input type="text" id="nombre" name="nombre" required placeholder="Ej: Juan Pérez" tabindex="1">
                        </div>

                        <div class="form-group">
                            <label for="email">
                                <i class="fas fa-envelope"></i>
                                Email *
                            </label>
                            <input type="email" id="email" name="email" required placeholder="ejemplo@correo.com" tabindex="2">
                        </div>

                        <div class="form-group">
                            <label for="password">
                                <i class="fas fa-lock"></i>
                                Contraseña *
                            </label>
                            <input type="password" id="password" name="password" required placeholder="Mínimo 6 caracteres" tabindex="3">
                        </div>

                        <div class="form-group">
                            <label for="telefono">
                                <i class="fas fa-phone"></i>
                                Teléfono
                            </label>
                            <input type="tel" id="telefono" name="telefono" placeholder="555-123-4567" tabindex="4">
                        </div>

                        <button type="button" onclick="enviarFormulario()" class="btn-primary" tabindex="5">
                            <i class="fas fa-user-plus"></i>
                            Registrar Usuario
                        </button>
                    </div>
                </div>
            </div>

            <!-- Lista de Usuarios -->
            <div class="card">
                <div class="card-header">
                    <i class="fas fa-users"></i>
                    <h2>Usuarios Registrados (<?php echo $total_usuarios; ?>)</h2>
                </div>
                <div class="card-body">
                    <div class="usuarios-lista">
                        <?php if ($total_usuarios === 0): ?>
                        <div class="empty-state">
                            <i class="fas fa-database"></i>
                            <p>No hay usuarios registrados</p>
                        </div>
                        <?php else: ?>
                        <?php while ($usuario = $usuarios->fetch_assoc()): ?>
                        <div class="usuario-item">
                            <div class="usuario-avatar">
                                <i class="fas fa-user-circle"></i>
                            </div>
                            <div class="usuario-info">
                                <h3><?php echo htmlspecialchars($usuario['nombre']); ?></h3>
                                <p><i class="fas fa-envelope"></i> <?php echo htmlspecialchars($usuario['email']); ?></p>
                                <?php if ($usuario['telefono']): ?>
                                <p><i class="fas fa-phone"></i> <?php echo htmlspecialchars($usuario['telefono']); ?></p>
                                <?php endif; ?>
                                <p class="fecha"><i class="fas fa-clock"></i> <?php echo date('d/m/Y H:i', strtotime($usuario['fecha_registro'])); ?></p>
                            </div>
                        </div>
                        <?php endwhile; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Estadísticas -->
        <div class="stats">
            <div class="stat-card">
                <i class="fas fa-users"></i>
                <div class="stat-info">
                    <h3><?php echo $total_usuarios; ?></h3>
                    <p>Total Usuarios</p>
                </div>
            </div>
            <div class="stat-card">
                <i class="fas fa-check-circle"></i>
                <div class="stat-info">
                    <h3>Activa</h3>
                    <p>Conexión BD</p>
                </div>
            </div>
            <div class="stat-card">
                <i class="fas fa-database"></i>
                <div class="stat-info">
                    <h3>MySQL</h3>
                    <p>Base de Datos</p>
                </div>
            </div>
        </div>
    </div>

    <script src="script.js"></script>
    <script>
        // Función para enviar el formulario
        function enviarFormulario() {
            const nombre = document.getElementById('nombre').value.trim();
            const email = document.getElementById('email').value.trim();
            const password = document.getElementById('password').value;
            const telefono = document.getElementById('telefono').value.trim();

            // Validación básica
            if (!nombre || !email || !password) {
                alert('Por favor completa todos los campos obligatorios');
                return;
            }

            if (password.length < 6) {
                alert('La contraseña debe tener al menos 6 caracteres');
                return;
            }

            // Crear formulario y enviarlo
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = '';

            const campos = {
                nombre: nombre,
                email: email,
                password: password,
                telefono: telefono,
                registrar: '1'
            };

            for (let key in campos) {
                const input = document.createElement('input');
                input.type = 'hidden';
                input.name = key;
                input.value = campos[key];
                form.appendChild(input);
            }

            document.body.appendChild(form);
            form.submit();
        }
    </script>
</body>
</html>