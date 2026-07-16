<?php
session_start();
require_once "../config/conexion.php";

$id = $_GET["id"] ?? 0;

$stmt = $pdo->prepare("SELECT * FROM productos WHERE id = :id");
$stmt->execute([":id" => $id]);
$producto = $stmt->fetch(PDO::FETCH_ASSOC);

include("../includes/header.php");
include("../includes/navbar.php");

if(!$producto){
    echo "<section class='page-header'><h1>Producto no encontrado</h1></section>";
    include("../includes/footer.php");
    exit;
}

$colores = [];

if(!empty($producto["colores"])){
    $colores = explode(",", $producto["colores"]);
}
$tallas = [];

if(!empty($producto["tallas"])){
    $tallas = explode(",", $producto["tallas"]);
}
?>

<section class="detalle">
    <div class="detalle-img">
        <img src="../<?= $producto["imagen"] ?>" alt="<?= $producto["nombre"] ?>">
    </div>

    <div class="detalle-info">
        <?php if(!empty($producto["etiqueta"])): ?>
            <span class="badge-static"><?= $producto["etiqueta"] ?></span>
        <?php endif; ?>

        <h1><?= $producto["nombre"] ?></h1>
        <p class="categoria"><?= $producto["categoria"] ?></p>
        <p class="precio grande">$<?= number_format($producto["precio"]) ?> MXN</p>
        <p><?= $producto["descripcion"] ?></p>
        <p><strong>Stock:</strong> <?= $producto["stock"] ?> piezas</p>

      <form action="carrito.php" method="GET" class="producto-form">

    <input type="hidden" name="accion" value="agregar">
    <input type="hidden" name="id" value="<?= $producto["id"] ?>">

    <div class="producto-opciones">

        <div class="producto-campo">
            <div style="display:grid; grid-template-columns:1fr 1fr; gap:20px; margin:25px 0; max-width:430px;">

    <div>
        <label style="display:block; color:#39FF14; font-weight:800; margin-bottom:8px;">
            Cantidad
        </label>

        <input
            type="number"
            name="cantidad"
            value="1"
            min="1"
            max="<?= $producto["stock"] ?>"
            required
            style="width:100%; padding:14px 16px; border:none; border-radius:15px; background:#222; color:white; font-size:16px;"
        >
    </div>

    <?php if(!empty($colores)): ?>
        <div>
            <label style="display:block; color:#39FF14; font-weight:800; margin-bottom:8px;">
                Color
            </label>

            <select 
                name="color" 
                required
                style="width:100%; padding:14px 16px; border:none; border-radius:15px; background:#222; color:white; font-size:16px;"
            >
                <?php foreach($colores as $color): ?>
                    <option value="<?= trim($color) ?>">
                        <?= trim($color) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
    <?php endif; ?>
    <?php if(!empty($tallas)): ?>
    <div>
        <label style="display:block; color:#39FF14; font-weight:800; margin-bottom:8px;">
            Talla
        </label>

        <select 
            name="talla" 
            required
            style="width:100%; padding:14px 16px; border:none; border-radius:15px; background:#222; color:white; font-size:16px;"
        >
            <?php foreach($tallas as $talla): ?>
                <option value="<?= trim($talla) ?>">
                    <?= trim($talla) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>
<?php endif; ?>

</div>

    </div>

    <button type="submit" class="btn">Agregar al carrito</button>

</form>
    </div>
</section>

<?php include("../includes/footer.php"); ?>