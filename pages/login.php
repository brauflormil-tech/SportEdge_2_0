<?php
session_start();
require_once "../config/conexion.php";

$error = "";
$mensaje = "";

if(isset($_GET["registro"]) && $_GET["registro"] == "ok"){
    $mensaje = "Cuenta creada correctamente. Ahora inicia sesión.";
}

if($_SERVER["REQUEST_METHOD"] == "POST"){
    $email = trim($_POST["email"]);
    $password = trim($_POST["password"]);

    if(strpos($password, " ") !== false){
        $error = "La contraseña no debe contener espacios.";
    }else{
        $stmt = $pdo->prepare("SELECT * FROM usuarios WHERE email = :email AND password = :password");
        $stmt->execute([
            ":email" => $email,
            ":password" => $password
        ]);

        $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

        if($usuario){
            $_SESSION["login"] = true;
            $_SESSION["usuario_id"] = $usuario["id"];
            $_SESSION["nombre_usuario"] = $usuario["nombre"];
            $_SESSION["rol"] = $usuario["rol"];

            if($usuario["rol"] == "admin"){
                header("Location: ../admin/productos.php");
                exit;
            }else{
                header("Location: ../index.php");
                exit;
            }
        }else{
            $error = "Correo o contraseña incorrectos.";
        }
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
            <h1>Bienvenido de nuevo</h1>
            <p>Inicia sesión para continuar comprando en Sport Edge.</p>
        </div>

        <div class="auth-right">
            <h2>Iniciar sesión</h2>
            <p class="auth-subtitle">Accede con tu correo y contraseña.</p>

            <form method="POST">
                <?php if($mensaje != ""): ?>
                    <p class="alerta-ok"><?= $mensaje ?></p>
                <?php endif; ?>

                <?php if($error != ""): ?>
                    <p class="alerta-error"><?= $error ?></p>
                <?php endif; ?>

                <div class="input-group">
                    <label>Correo electrónico</label>
                    <input type="email" name="email" placeholder="ejemplo@correo.com" required>
                </div>

                <div class="input-group">
                    <label>Contraseña</label>
                    <input 
                        type="password" 
                        name="password" 
                        placeholder="Ingresa tu contraseña" 
                        required
                        onkeydown="return event.key !== ' ';"
                    >
                </div>

                <button type="submit" class="auth-btn">Entrar</button>

                <p class="texto-form">
                    ¿No tienes cuenta? <a href="registro.php">Crear cuenta</a>
                </p>
            </form>
        </div>

    </div>
</section>

<?php include("../includes/footer.php"); ?>