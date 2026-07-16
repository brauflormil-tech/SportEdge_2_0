<?php

require_once "../config/conexion.php";

if($_SERVER["REQUEST_METHOD"] !== "POST"){
    header("Location: agregar_producto.php");
    exit;
}

$nombre = $_POST["nombre"];
$precio = $_POST["precio"];
$categoria = $_POST["categoria"];
$etiqueta = $_POST["etiqueta"];
$stock = $_POST["stock"];
$descripcion = $_POST["descripcion"];
$colores = $_POST["colores"];
$tallas = $_POST["tallas"];

$carpeta = "../assets/img/uploads/";

if(!is_dir($carpeta)){
    mkdir($carpeta, 0777, true);
}

$imagenNombre = "";

if(isset($_FILES["imagen"]) && $_FILES["imagen"]["error"] === 0){
    $extension = pathinfo($_FILES["imagen"]["name"], PATHINFO_EXTENSION);
    $imagenNombre = "producto_" . time() . "." . $extension;
    move_uploaded_file($_FILES["imagen"]["tmp_name"], $carpeta . $imagenNombre);
}

$imagenRuta = "assets/img/uploads/" . $imagenNombre;

$sql = "INSERT INTO productos 
(nombre, precio, categoria, etiqueta, stock, descripcion, imagen, colores, tallas)
VALUES
(:nombre, :precio, :categoria, :etiqueta, :stock, :descripcion, :imagen, :colores, :tallas)";

$stmt = $pdo->prepare($sql);

$stmt->execute([
    ":nombre" => $nombre,
    ":precio" => $precio,
    ":categoria" => $categoria,
    ":etiqueta" => $etiqueta,
    ":stock" => $stock,
    ":descripcion" => $descripcion,
    ":imagen" => $imagenRuta,
    ":colores" => $colores,
    ":tallas" => $tallas
]);

header("Location: productos.php");
exit;