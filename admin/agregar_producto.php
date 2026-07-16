<?php
require_once "verificar_admin.php";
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

.admin-form-left p{
    font-size:17px;
    font-weight:600;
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
    cursor:pointer;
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

.admin-btn:hover{
    background:#fff;
}

.admin-btn-secondary{
    padding:15px 30px;
    border-radius:30px;
    background:#333;
    color:#fff;
    font-weight:800;
}

.admin-btn-secondary:hover{
    background:#555;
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

    .admin-form-left{
        text-align:center;
    }
}
</style>

<section class="admin-form-section">
    <div class="admin-form-card">

        <div class="admin-form-left">
            <h1>Agregar producto</h1>
            <p>
                Registra nuevos productos deportivos en el catálogo de Sport Edge.
                Los productos aparecerán automáticamente en la tienda principal.
            </p>
        </div>

        <div class="admin-form-right">
            <h2>Nuevo producto</h2>
            <p class="admin-subtitle">Completa la información del producto.</p>

            <form action="guardar_producto.php" method="POST" enctype="multipart/form-data">

                <div class="form-grid">

                    <div class="input-group">
                        <label>Nombre del producto</label>
                        <input type="text" name="nombre" placeholder="Ej. Playera DryFit" required>
                    </div>

                    <div class="input-group">
                        <label>Precio</label>
                        <input type="number" name="precio" placeholder="Ej. 499" required>
                    </div>

                    <div class="input-group">
                        <label>Categoría</label>
                        <input type="text" name="categoria" placeholder="Ej. Playeras" required>
                    </div>
                    <div class="input-group">
    <label>Colores disponibles</label>
    <input 
        type="text" 
        name="colores" 
        placeholder="Ej. Negro, Blanco, Rojo, Azul"
        required
    >
            </div>
            <div class="input-group">
                <label>Tallas disponibles</label>
                <input 
                    type="text" 
                    name="tallas" 
                    placeholder="Ej. CH, M, G, XL"
                    required
                >
            </div>

                    <div class="input-group">
                        <label>Etiqueta</label>
                        <select name="etiqueta">
                            <option value="">Sin etiqueta</option>
                            <option value="Nuevo">Nuevo</option>
                            <option value="Oferta">Oferta</option>
                        </select>
                    </div>

                    <div class="input-group">
                        <label>Stock</label>
                        <input type="number" name="stock" placeholder="Ej. 20" required>
                    </div>

                    <div class="input-group">
                        <label>Imagen</label>
                        <input type="file" name="imagen" accept="image/*" required>
                    </div>

                    <div class="input-group full">
                        <label>Descripción</label>
                        <textarea name="descripcion" placeholder="Describe las características del producto..." required></textarea>
                    </div>

                </div>

                <div class="admin-form-actions">
                    <button type="submit" class="admin-btn">Guardar producto</button>
                    <a href="productos.php" class="admin-btn-secondary">Ver productos</a>
                </div>

            </form>
        </div>

    </div>
</section>

<?php include("../includes/footer.php"); ?>