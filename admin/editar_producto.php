<?php
require_once "verificar_admin.php";
require_once "../config/conexion.php";

$id = $_GET["id"] ?? 0;

$stmt = $pdo->prepare("SELECT * FROM productos WHERE id = :id");
$stmt->execute([":id" => $id]);
$producto = $stmt->fetch(PDO::FETCH_ASSOC);

if(!$producto){
    echo "Producto no encontrado";
    exit;
}

include("../includes/header.php");
include("../includes/navbar.php");
?>

<style>
.admin-form-section{
    min-height:100vh;
    padding:140px 7% 80px;
    background:#101010;
    display:flex;
    justify-content:center;
    align-items:center;
}

.admin-form-card{
    width:100%;
    max-width:1100px;
    background:#151515;
    border-radius:30px;
    overflow:hidden;
    display:grid;
    grid-template-columns:1fr 1.3fr;
    box-shadow:0 0 40px rgba(57,255,20,.20);
    border:1px solid rgba(57,255,20,.25);
}

.admin-form-left{
    background:#39FF14;
    color:#000;
    padding:60px;
    display:flex;
    flex-direction:column;
    justify-content:center;
}

.admin-form-left h1{
    font-size:44px;
    margin-bottom:20px;
}

.admin-form-right{
    padding:50px;
}

.admin-form-right h2{
    color:#39FF14;
    font-size:34px;
    margin-bottom:8px;
}

.admin-subtitle{
    color:#bbb;
    margin-bottom:30px;
}

.form-grid{
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:20px;
}

.input-group{
    margin-bottom:20px;
}

.input-group.full{
    grid-column:1 / 3;
}

.input-group label{
    display:block;
    margin-bottom:8px;
    font-weight:bold;
    color:#ddd;
}

.input-group input,
.input-group select,
.input-group textarea{
    width:100%;
    padding:15px;
    border:none;
    border-radius:15px;
    background:#222;
    color:white;
    outline:none;
    font-family:'Poppins',sans-serif;
}

.input-group textarea{
    min-height:120px;
    resize:none;
}

.input-group input[type="file"]{
    background:#fff;
    color:#000;
}

.preview-img{
    width:100%;
    max-height:220px;
    object-fit:contain;
    background:#fff;
    border-radius:20px;
    padding:15px;
    margin-bottom:20px;
}

.admin-form-actions{
    display:flex;
    gap:15px;
    margin-top:25px;
    flex-wrap:wrap;
}

.admin-btn{
    padding:15px 30px;
    border:none;
    border-radius:30px;
    background:#39FF14;
    color:#000;
    font-weight:800;
    cursor:pointer;
}

.admin-btn-secondary{
    padding:15px 30px;
    border-radius:30px;
    background:#333;
    color:#fff;
    font-weight:800;
}

@media(max-width:900px){
    .admin-form-card{
        grid-template-columns:1fr;
    }

    .form-grid{
        grid-template-columns:1fr;
    }

    .input-group.full{
        grid-column:1;
    }
}
</style>

<section class="admin-form-section">
    <div class="admin-form-card">

        <div class="admin-form-left">
            <h1>Editar producto</h1>
            <p>Modifica la información del producto seleccionado.</p>
        </div>

        <div class="admin-form-right">
            <h2>Actualizar producto</h2>
            <p class="admin-subtitle">Edita los datos y guarda los cambios.</p>

            <img src="../<?= $producto["imagen"] ?>" class="preview-img">

            <form action="actualizar_producto.php" method="POST" enctype="multipart/form-data">

                <input type="hidden" name="id" value="<?= $producto["id"] ?>">
                <input type="hidden" name="imagen_actual" value="<?= $producto["imagen"] ?>">

                <div class="form-grid">

                    <div class="input-group">
                        <label>Nombre del producto</label>
                        <input type="text" name="nombre" value="<?= $producto["nombre"] ?>" required>
                    </div>

                    <div class="input-group">
                        <label>Precio</label>
                        <input type="number" name="precio" value="<?= $producto["precio"] ?>" required>
                    </div>

                    <div class="input-group">
                        <label>Categoría</label>
                        <input type="text" name="categoria" value="<?= $producto["categoria"] ?>" required>
                    </div>

                    <div class="input-group">
                        <label>Etiqueta</label>
                        <select name="etiqueta">
                            <option value="">Sin etiqueta</option>
                            <option value="Nuevo" <?= $producto["etiqueta"] == "Nuevo" ? "selected" : "" ?>>Nuevo</option>
                            <option value="Oferta" <?= $producto["etiqueta"] == "Oferta" ? "selected" : "" ?>>Oferta</option>
                        </select>
                    </div>

                    <div class="input-group">
                        <label>Stock</label>
                        <input type="number" name="stock" value="<?= $producto["stock"] ?>" required>
                    </div>

                    <div class="input-group">
                        <label>Colores disponibles</label>
                        <input type="text" name="colores" value="<?= $producto["colores"] ?>" placeholder="Ej. Negro, Blanco, Azul" required>
                    </div>

                    <div class="input-group">
                    <div class="input-group">
                    <label>Tallas disponibles</label>
                    <input 
                        type="text" 
                        name="tallas" 
                        value="<?= $producto["tallas"] ?>" 
                        placeholder="Ej. CH, M, G, XL"
                        required
                    >
                </div>

    <label>Cambiar imagen</label>

    <input
        type="file"
        name="imagen"
        accept="image/*"

        style="
            width:100%;
            padding:14px;
            background:#222;
            color:white;
            border:none;
            border-radius:15px;
            font-size:15px;
            font-family:'Poppins',sans-serif;
            cursor:pointer;
        "
    >

</div>

                    <div class="input-group full">
                        <label>Descripción</label>
                        <textarea name="descripcion" required><?= $producto["descripcion"] ?></textarea>
                    </div>

                </div>

                <div class="admin-form-actions">
                    <button type="submit" class="admin-btn">Actualizar producto</button>
                    <a href="productos.php" class="admin-btn-secondary">Volver</a>
                </div>

            </form>
        </div>

    </div>
</section>

<?php include("../includes/footer.php"); ?>