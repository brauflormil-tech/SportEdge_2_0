<?php

require_once "../config/conexion.php";

$id = $_POST["id"];
$nombre = $_POST["nombre"];
$precio = $_POST["precio"];
$categoria = $_POST["categoria"];
$etiqueta = $_POST["etiqueta"];
$stock = $_POST["stock"];
$descripcion = $_POST["descripcion"];
$imagenActual = $_POST["imagen_actual"];
$colores = $_POST["colores"];
$tallas = $_POST["tallas"];
$imagenRuta = $imagenActual;

if(isset($_FILES["imagen"]) && $_FILES["imagen"]["error"] === 0){

    $carpeta = "../assets/img/uploads/";

    if(!is_dir($carpeta)){
        mkdir($carpeta, 0777, true);
    }

    $extension = pathinfo($_FILES["imagen"]["name"], PATHINFO_EXTENSION);
    $imagenNombre = "producto_" . time() . "." . $extension;

    move_uploaded_file($_FILES["imagen"]["tmp_name"], $carpeta . $imagenNombre);

    $imagenRuta = "assets/img/uploads/" . $imagenNombre;
}

$sql = "UPDATE productos SET
nombre = :nombre,
precio = :precio,
categoria = :categoria,
etiqueta = :etiqueta,
stock = :stock,
descripcion = :descripcion,
colores = :colores,
tallas = :tallas,
imagen = :imagen

WHERE id = :id";

$stmt = $pdo->prepare($sql);

$stmt->execute([
    ":nombre" => $nombre,
    ":precio" => $precio,
    ":categoria" => $categoria,
    ":etiqueta" => $etiqueta,
    ":stock" => $stock,
    ":descripcion" => $descripcion,
    ":colores" => $colores,
    ":imagen" => $imagenRuta,
    ":tallas" => $tallas,
    ":id" => $id
]);

header("Location: productos.php");
exit;