<?php
require_once "config/conexion.php";

$stmt = $pdo->query("SELECT * FROM productos ORDER BY id DESC LIMIT 6");
$productos = $stmt->fetchAll(PDO::FETCH_ASSOC);

include("includes/header.php");
include("includes/navbar.php");
?>

<section class="hero">
    <div class="hero-info">
        <span>Nueva colección 2026</span>
        <h1>ENTRENA FUERTE, VISTE MEJOR</h1>
        <p>Descubre ropa deportiva con diseño moderno, comodidad y rendimiento.</p>
        <a href="pages/productos.php" class="btn">Ver catálogo</a>
    </div>
</section>

<section class="section">
    <h2>Productos destacados</h2>
    <p class="subtitle">Los últimos productos agregados</p>

    <div class="productos-grid">
        <?php foreach($productos as $producto): ?>
            <article class="producto-card">
                <?php if(!empty($producto["etiqueta"])): ?>
                    <span class="badge"><?= $producto["etiqueta"] ?></span>
                <?php endif; ?>

                <div class="producto-img">
                    <img src="<?= $producto["imagen"] ?>" alt="<?= $producto["nombre"] ?>">
                </div>

                <div class="producto-info">
                    <small><?= $producto["categoria"] ?></small>
                    <h3><?= $producto["nombre"] ?></h3>
                    <p class="precio">$<?= number_format($producto["precio"]) ?> MXN</p>
                    <a class="btn-card" href="pages/producto.php?id=<?= $producto["id"] ?>">Ver producto</a>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
</section>

<section class="beneficios">
    <div>
        <h3>🚚 Envíos gratis</h3>
        <p>En compras mayores a $999 MXN.</p>
    </div>

    <div>
        <h3>💳 Pago seguro</h3>
        <p>Compra de forma rápida y protegida.</p>
    </div>

    <div>
        <h3>⭐ Calidad premium</h3>
        <p>Prendas cómodas y resistentes.</p>
    </div>
</section>

<?php include("includes/footer.php"); ?>