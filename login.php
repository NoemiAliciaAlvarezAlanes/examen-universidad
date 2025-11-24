<?php
session_start();
include("conexion.php");

if(isset($_POST['login'])){
    $usuario = $_POST['usuario'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM usuarios WHERE usuario='$usuario' AND password='$password'";
    $resultado = $conexion->query($sql);

    if($resultado->num_rows > 0){
        $_SESSION['usuario'] = $usuario;
        header("Location: notas.html"); // 🔹 REDIRECCIÓN CAMBIADA
        exit();
    } else {
        $error = "Usuario o contraseña incorrectos";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login - LIVE UNIVERSIDAD</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/responsive.css">
    <link rel="icon" href="images/fevicon.png" type="image/gif" />
    <style>
        body { 
            background: url('images/banner_bg.jpg') no-repeat center center fixed;
            background-size: cover;
            font-family: 'Arial', sans-serif;
        }
        .login_box {
            background: rgba(255, 255, 255, 0.95);
            padding: 40px;
            max-width: 400px;
            margin: 80px auto;
            border-radius: 10px;
            box-shadow: 0 0 20px rgba(0,0,0,0.3);
            border-top: 5px solid #28a745; /* verde */
        }
        .login_box h2 {
            text-align: center;
            margin-bottom: 30px;
            color: #28a745;
        }
        .login_box input {
            margin-bottom: 20px;
            height: 45px;
            border-radius: 5px;
            border: 1px solid #28a745;
        }
        .login_box input:focus {
            border-color: #218838;
            box-shadow: 0 0 5px #28a745;
        }
        .login_box button {
            width: 100%;
            background-color: #28a745;
            border: none;
            color: white;
            height: 45px;
            font-size: 16px;
            border-radius: 5px;
            transition: 0.3s;
        }
        .login_box button:hover {
            background-color: #218838;
        }
        .error { 
            color: red; 
            text-align: center;
            margin-bottom: 15px;
        }
        .logo_login {
            display: block;
            margin: 0 auto 20px;
        }
        .btn_volver {
            width: 100%;
            background-color: #6c757d;
            border: none;
            color: white;
            height: 40px;
            font-size: 14px;
            border-radius: 5px;
            margin-top: 10px;
            text-decoration: none;
            display: inline-block;
            text-align: center;
            line-height: 40px;
            transition: 0.3s;
        }
        .btn_volver:hover {
            background-color: #5a6268;
        }
    </style>
</head>
<body>

<div class="login_box">
    <img src="images/logo.png" alt="LIVE UNIVERSIDAD" class="logo_login" width="150">
    <h2>Iniciar Sesión</h2>
    <form method="post" action="">
        <input type="text" name="usuario" class="form-control" placeholder="Usuario" required>
        <input type="password" name="password" class="form-control" placeholder="Contraseña" required>
        <?php if(isset($error)) echo "<p class='error'>$error</p>"; ?>
        <button type="submit" name="login">Ingresar</button>
    </form>
    <a href="index1.html" class="btn_volver">Volver a Inicio</a>
    <p style="text-align:center; margin-top:15px;">¿No tienes cuenta? <a href="#">Regístrate</a></p>
</div>

<script src="js/jquery.min.js"></script>
<script src="js/bootstrap.bundle.min.js"></script>
</body>
</html>
