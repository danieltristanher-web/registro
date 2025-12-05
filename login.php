<?php
session_start();
require_once 'config.php';

$mensaje = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    $conn = conectarDB();

    $stmt = $conn->prepare("SELECT id, nombre, password FROM usuarios WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $resultado = $stmt->get_result();

    if ($resultado->num_rows === 1) {
        $usuario = $resultado->fetch_assoc();

        // CONTRASEÑA SIN ENCRIPTAR
        if ($password === $usuario['password']) {

            // Crear sesión
            $_SESSION['usuario_id'] = $usuario['id'];
            $_SESSION['usuario_nombre'] = $usuario['nombre'];

            // REDIRECCIÓN A TU INDEX
            header("Location: index.php");
            exit;

        } else {
            $mensaje = "Contraseña incorrecta.";
        }
    } else {
        $mensaje = "El correo no existe.";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Iniciar Sesión</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>

<div class="container" style="max-width:500px;margin-top:80px;">
    <div class="card">

        <div class="card-header">
            <i class="fas fa-sign-in-alt"></i>
            <h2>Iniciar Sesión</h2>
        </div>

        <div class="card-body">

            <?php if ($mensaje): ?>
                <div class="mensaje error">
                    <?php echo $mensaje; ?>
                </div>
            <?php endif; ?>

            <form method="POST">

                <div class="form-group">
                    <label><i class="fas fa-envelope"></i> Email</label>
                    <input type="email" name="email" required>
                </div>

                <div class="form-group">
                    <label><i class="fas fa-lock"></i> Contraseña</label>
                    <input type="password" name="password" required>
                </div>

                <button type="submit" class="btn-primary">
                    Entrar
                </button>

            </form>
        </div>

    </div>
</div>

</body>
</html>
