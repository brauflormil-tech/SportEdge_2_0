<?php
session_start();

if(!isset($_SESSION["login"])){
    header("Location: login.php");
    exit;
}

require_once "../config/conexion.php";

$id = $_SESSION["usuario_id"];

$stmt = $pdo->prepare("SELECT * FROM usuarios WHERE id = :id");
$stmt->execute([":id" => $id]);
$usuario = $stmt->fetch(PDO::FETCH_ASSOC);

include("../includes/header.php");
include("../includes/navbar.php");
?>

<style>
.perfil-section{
    min-height:100vh;
    padding:140px 7% 80px;
    background:#101010;
}

.perfil-card{
    max-width:900px;
    margin:auto;
    background:#151515;
    border-radius:30px;
    padding:45px;
    box-shadow:0 0 40px rgba(57,255,20,.18);
}

.perfil-header{
    display:flex;
    align-items:center;
    gap:25px;
    margin-bottom:35px;
}

.perfil-avatar{
    width:95px;
    height:95px;
    border-radius:50%;
    background:#39FF14;
    color:#000;
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:42px;
    font-weight:800;
}

.perfil-header h1{
    color:#39FF14;
    font-size:36px;
}

.perfil-info{
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:25px;
}

.perfil-box{
    background:#222;
    border-radius:20px;
    padding:25px;
}

.perfil-box small{
    color:#aaa;
}

.perfil-box p{
    margin-top:8px;
    font-size:18px;
    font-weight:700;
}

.perfil-actions{
    margin-top:35px;
    display:flex;
    gap:15px;
    flex-wrap:wrap;
}

@media(max-width:700px){
    .perfil-header{
        flex-direction:column;
        text-align:center;
    }

    .perfil-info{
        grid-template-columns:1fr;
    }
}
</style>

<section class="perfil-section">
    <div class="perfil-card">

        <div class="perfil-header">
            <div class="perfil-avatar">
                <?= strtoupper(substr($usuario["nombre"], 0, 1)) ?>
            </div>

            <div>
                <h1>Mi cuenta</h1>
                <p>Bienvenido, <?= $usuario["nombre"] ?></p>
            </div>
        </div>

        <div class="perfil-info">
            <div class="perfil-box">
                <small>Nombre</small>
                <p><?= $usuario["nombre"] ?></p>
            </div>

            <div class="perfil-box">
                <small>Correo electrónico</small>
                <p><?= $usuario["email"] ?></p>
            </div>

            <div class="perfil-box">
                <small>Tipo de cuenta</small>
                <p><?= ucfirst($usuario["rol"]) ?></p>
            </div>

            <div class="perfil-box">
                <small>Fecha de registro</small>
                <p><?= $usuario["fecha_registro"] ?></p>
            </div>
        </div>

        <div class="perfil-actions">
            
            <a href="logout.php" class="btn-eliminar">Cerrar sesión</a>
        </div>

    </div>
</section>

<?php include("../includes/footer.php"); ?>