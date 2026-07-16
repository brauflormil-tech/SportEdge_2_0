<?php
if(session_status() === PHP_SESSION_NONE){
    session_start();
}
?>

<nav class="navbar">
    <a class="logo" href="<?= BASE_URL ?>">SPORT EDGE</a>

    <ul class="nav-links">
        <li><a href="<?= BASE_URL ?>">Inicio</a></li>
        <li><a href="<?= BASE_URL ?>pages/productos.php">Productos</a></li>
        
        <?php if(isset($_SESSION["login"]) && $_SESSION["login"] == true): ?>

            <li>
                <a class="usuario-menu" href="<?= BASE_URL ?>pages/perfil.php">
                    <span class="usuario-icono">👤</span>
                    <span><?= $_SESSION["nombre_usuario"] ?></span>
                </a>
            </li>

            <?php if(isset($_SESSION["rol"]) && $_SESSION["rol"] == "admin"): ?>
                <li><a href="<?= BASE_URL ?>admin/productos.php">Agregar Productos</a></li>
            <?php endif; ?>

            <li><a href="<?= BASE_URL ?>pages/logout.php">Cerrar sesión</a></li>

        <?php else: ?>

            <li><a href="<?= BASE_URL ?>pages/login.php">Login</a></li>
            

        <?php endif; ?>
<?php
$totalCarrito = 0;

if(isset($_SESSION["carrito"])){
    foreach($_SESSION["carrito"] as $item){
        if(is_array($item)){
            $totalCarrito += $item["cantidad"];
        }else{
            $totalCarrito += $item;
        }
    }
}
?>

<li>
    
    <a href="<?= BASE_URL ?>pages/carrito.php"
   style="
        position:relative;
        display:flex;
        align-items:center;
        justify-content:center;
        font-size:30px;
        color:white;
        text-decoration:none;
   ">
<i class="fa-solid fa-cart-shopping"></i>

    <?php if($totalCarrito > 0): ?>

        <span
            style="
                position:absolute;
                top:-10px;
                right:-12px;

                width:24px;
                height:24px;

                background:#ff2d2d;
                color:white;

                border-radius:50%;

                display:flex;
                align-items:center;
                justify-content:center;

                font-size:12px;
                font-weight:800;

                border:2px solid #111;

                box-shadow:0 0 8px rgba(255,0,0,.45);
            "
        >
            <?= $totalCarrito ?>
        </span>

    <?php endif; ?>

</a>
</li>

    </ul>
</nav>