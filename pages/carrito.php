<?php
session_start();
require_once "../config/conexion.php";

if(!isset($_SESSION["carrito"])){
    $_SESSION["carrito"] = [];
}

$accion = $_GET["accion"] ?? "";
$id = $_GET["id"] ?? "";

if($accion == "agregar" && $id != ""){

    $cantidad = intval($_GET["cantidad"] ?? 1);
    $color = $_GET["color"] ?? "Sin color";
    $talla = $_GET["talla"] ?? "Sin talla";

    if($cantidad < 1){
        $cantidad = 1;
    }

    $key = $id . "_" . $color . "_" . $talla;

    if(isset($_SESSION["carrito"][$key])){
        $_SESSION["carrito"][$key]["cantidad"] += $cantidad;
    }else{
        $_SESSION["carrito"][$key] = [
            "id" => $id,
            "cantidad" => $cantidad,
            "color" => $color,
            "talla" => $talla
        ];
    }

    header("Location: carrito.php");
    exit;
}

if($accion == "eliminar" && $id != ""){
    unset($_SESSION["carrito"][$id]);
    header("Location: carrito.php");
    exit;
}

if($accion == "vaciar"){
    $_SESSION["carrito"] = [];
    header("Location: carrito.php");
    exit;
}

include("../includes/header.php");
include("../includes/navbar.php");
?>

<section class="page-header">
    <h1>Carrito de compras</h1>
    <p>Revisa los productos agregados.</p>
</section>

<section class="section">

<?php if(empty($_SESSION["carrito"])): ?>

<div class="center">
    <h2>Tu carrito está vacío</h2>
    <p>Agrega productos desde el catálogo.</p>
    <br>
    <a class="btn" href="productos.php">Ver productos</a>
</div>

<?php else: ?>

<div class="carrito-box">

<?php
$total = 0;

foreach($_SESSION["carrito"] as $key => $item):

    $idProducto = $item["id"];
    $cantidad = $item["cantidad"];
    $color = $item["color"];
    $talla = $item["talla"] ?? "Sin talla";

    $stmt = $pdo->prepare("SELECT * FROM productos WHERE id = :id");
    $stmt->execute([":id" => $idProducto]);
    $producto = $stmt->fetch(PDO::FETCH_ASSOC);

    if(!$producto){
        continue;
    }

    $subtotal = $producto["precio"] * $cantidad;
    $total += $subtotal;
?>

<div class="carrito-item">

    <img src="../<?= $producto["imagen"] ?>" alt="<?= $producto["nombre"] ?>">

    <div>
        <h3><?= $producto["nombre"] ?></h3>
        <p>Cantidad: <?= $cantidad ?></p>
        <p>Color: <?= $color ?></p>
        <p>Talla: <?= $talla ?></p>
        <p>Precio: $<?= number_format($producto["precio"]) ?> MXN</p>
        <p>Subtotal: $<?= number_format($subtotal) ?> MXN</p>
    </div>

    <a class="btn-eliminar" href="carrito.php?accion=eliminar&id=<?= urlencode($key) ?>">
        Eliminar
    </a>

</div>

<?php endforeach; ?>

<div class="carrito-total">
    <h2>Total: $<?= number_format($total) ?> MXN</h2>

    <div class="carrito-acciones">
        <a class="btn" href="productos.php">Seguir comprando</a>
        <a class="btn-eliminar" href="carrito.php?accion=vaciar">Vaciar carrito</a>
        <a class="btn" href="#">Finalizar compra</a>
    </div>
</div>

</div>

<?php endif; ?>

</section>

<?php include("../includes/footer.php"); ?>