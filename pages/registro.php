<?php
session_start();
require_once "../config/conexion.php";

$error = "";

if($_SERVER["REQUEST_METHOD"] == "POST"){
    $nombre = trim($_POST["nombre"]);
    $email = trim($_POST["email"]);
    $password = trim($_POST["password"]);

    if($nombre == "" || $email == "" || $password == ""){
        $error = "Todos los campos son obligatorios.";
    }elseif(strpos($password, " ") !== false){
        $error = "La contraseña no debe contener espacios.";
    }else{
        $stmt = $pdo->prepare("INSERT INTO usuarios(nombre,email,password,rol) VALUES(:nombre,:email,:password,'cliente')");
        $stmt->execute([
            ":nombre" => $nombre,
            ":email" => $email,
            ":password" => $password
        ]);

        header("Location: login.php?registro=ok");
        exit;
    }
}

include("../includes/header.php");
include("../includes/navbar.php");
?>

<style>
.auth-section{
    min-height:100vh;
    padding:140px 7% 80px;
    background:#0b0b0b;
    display:flex;
    justify-content:center;
    align-items:center;
}

.auth-card{
    width:100%;
    max-width:1000px;
    background:#151515;
    border-radius:30px;
    overflow:hidden;
    display:grid;
    grid-template-columns:1fr 1fr;
    box-shadow:0 0 40px rgba(57,255,20,.25);
}

.auth-left{
    background:#39FF14;
    color:#000;
    padding:60px;
    display:flex;
    flex-direction:column;
    justify-content:center;
}

.auth-left h1{
    font-size:45px;
    margin-bottom:20px;
}

.auth-right{
    padding:55px;
}

.auth-right h2{
    color:#39FF14;
    font-size:36px;
    margin-bottom:10px;
}

.auth-subtitle{
    color:#bbb;
    margin-bottom:30px;
}

.input-group{
    margin-bottom:20px;
}

.input-group label{
    display:block;
    margin-bottom:8px;
    font-weight:bold;
}

.input-group input{
    width:100%;
    padding:16px;
    border:none;
    border-radius:15px;
    background:#222;
    color:white;
    outline:none;
}

.auth-btn{
    width:100%;
    padding:16px;
    border:none;
    border-radius:15px;
    background:#39FF14;
    color:black;
    font-weight:800;
    cursor:pointer;
}

.texto-form{
    margin-top:20px;
    text-align:center;
}

.texto-form a{
    color:#39FF14;
    font-weight:bold;
}

@media(max-width:800px){
    .auth-card{
        grid-template-columns:1fr;
    }
}
</style>

<section class="auth-section">
    <div class="auth-card">

        <div class="auth-left">
            <h1>Únete a Sport Edge</h1>
            <p>Crea tu cuenta para comprar ropa deportiva y acceder a tu perfil.</p>
        </div>

        <div class="auth-right">
            <h2>Crear cuenta</h2>
            <p class="auth-subtitle">Regístrate con tus datos personales.</p>

            <form method="POST">

                <?php if($error != ""): ?>
                    <p class="alerta-error"><?= $error ?></p>
                <?php endif; ?>

                <div class="input-group">
                    <label>Nombre completo</label>
                    <input type="text" name="nombre" placeholder="Tu nombre completo" required>
                </div>

                <div class="input-group">
                    <label>Correo electrónico</label>
                    <input type="email" name="email" placeholder="ejemplo@correo.com" required>
                </div>

                <div class="input-group">
                    <label>Contraseña</label>
                    <input 
                        type="password" 
                        name="password" 
                        placeholder="Crea una contraseña sin espacios" 
                        required
                        onkeydown="return event.key !== ' ';"
                    >
                </div>

                <button type="submit" class="auth-btn">Crear cuenta</button>

                <p class="texto-form">
                    ¿Ya tienes cuenta? <a href="login.php">Iniciar sesión</a>
                </p>

            </form>
        </div>

    </div>
</section>

<?php include("../includes/footer.php"); ?>