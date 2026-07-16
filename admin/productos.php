<?php

require_once "../config/conexion.php";
include("../includes/header.php");
include("../includes/navbar.php");

$stmt = $pdo->query("SELECT * FROM productos ORDER BY id DESC");
$productos = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<section class="page-header">
    <h1>Administrar Productos</h1>
    
</section>

<section class="section">

<div class="center">
    <a class="btn" href="agregar_producto.php">Agregar producto</a>
</div>

<br><br>

<div class="productos-grid">

<?php foreach($productos as $producto): ?>

<article class="producto-card">

    <?php if(!empty($producto["etiqueta"])): ?>
        <span class="badge"><?= $producto["etiqueta"] ?></span>
    <?php endif; ?>

    <div class="producto-img">
        <img src="../<?= $producto["imagen"] ?>" alt="<?= $producto["nombre"] ?>">
    </div>

    <div class="producto-info">
        <small><?= $producto["categoria"] ?></small>
        <h3><?= $producto["nombre"] ?></h3>
        <p class="precio">$<?= number_format($producto["precio"]) ?> MXN</p>
        <p>Stock: <?= $producto["stock"] ?></p>

        <br>

        <a class="btn-card" href="editar_producto.php?id=<?= $producto["id"] ?>">Editar</a>

        <br><br>

       <a
    href="#"
    onclick="document.getElementById('modal<?= $producto['id'] ?>').style.display='flex'; return false;"
    style="
        background:#ff3131;
        color:white;
        padding:12px 22px;
        border-radius:30px;
        font-weight:800;
        text-decoration:none;
    "
>
    Eliminar
</a>

<div
    id="modal<?= $producto['id'] ?>"
    style="
        display:none;
        position:fixed;
        top:0;
        left:0;
        width:100%;
        height:100%;
        background:rgba(0,0,0,.75);
        justify-content:center;
        align-items:center;
        z-index:9999;
    "
>

    <div
        style="
            width:420px;
            background:#151515;
            border-radius:25px;
            padding:35px;
            text-align:center;
            box-shadow:0 0 35px rgba(57,255,20,.30);
        "
    >

        <h2 style="color:#39FF14;margin-bottom:15px;">
            Eliminar producto
        </h2>

        <p style="color:#ddd;margin-bottom:30px;">
            ¿Seguro que deseas eliminar este producto?
        </p>

        <div style="display:flex;justify-content:center;gap:15px;">

            <a
                href="eliminar_producto.php?id=<?= $producto['id'] ?>"
                style="
                    background:#ff3131;
                    color:white;
                    padding:12px 25px;
                    border-radius:30px;
                    text-decoration:none;
                    font-weight:800;
                "
            >
                Sí, eliminar
            </a>

            <button
                onclick="document.getElementById('modal<?= $producto['id'] ?>').style.display='none'"
                style="
                    background:#333;
                    color:white;
                    padding:12px 25px;
                    border:none;
                    border-radius:30px;
                    cursor:pointer;
                    font-weight:800;
                "
            >
                Cancelar
            </button>

        </div>

    </div>

</div>
    </div>

</article>

<?php endforeach; ?>

</div>

</section>

<?php include("../includes/footer.php"); ?>