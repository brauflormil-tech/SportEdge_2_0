<?php
require_once "../config/conexion.php";

$q = $_GET["q"] ?? "";
$categoria = $_GET["categoria"] ?? "";

$sql = "SELECT * FROM productos WHERE 1=1";
$params = [];

if($q != ""){
    $sql .= " AND (nombre LIKE :q OR categoria LIKE :q)";
    $params[":q"] = "%$q%";
}

if($categoria != ""){
    $sql .= " AND categoria = :categoria";
    $params[":categoria"] = $categoria;
}

$sql .= " ORDER BY id DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$productos = $stmt->fetchAll(PDO::FETCH_ASSOC);

$stmtCat = $pdo->query("SELECT DISTINCT categoria FROM productos ORDER BY categoria ASC");
$categorias = $stmtCat->fetchAll(PDO::FETCH_COLUMN);

include("../includes/header.php");
include("../includes/navbar.php");
?>

<section class="page-header">
    <h1>Catálogo</h1>
    <p>Busca tus productos deportivos favoritos.</p>
</section>

<section class="section">

<form class="filtros" method="GET">
    

    <select name="categoria">
        <option value="">Todas las categorías</option>

        <?php foreach($categorias as $cat): ?>
            <option value="<?= $cat ?>" <?= $categoria == $cat ? "selected" : "" ?>>
                <?= $cat ?>
            </option>
        <?php endforeach; ?>
    </select>

    <button type="submit">Buscar</button>
</form>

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

            <a class="btn-card" href="producto.php?id=<?= $producto["id"] ?>">
                Ver producto
            </a>
        </div>

    </article>

<?php endforeach; ?>

</div>

</section>

<?php include("../includes/footer.php"); ?>