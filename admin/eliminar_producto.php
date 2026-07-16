<?php

require_once "../config/conexion.php";

$id = $_GET["id"] ?? 0;

$stmt = $pdo->prepare("DELETE FROM productos WHERE id = :id");
$stmt->execute([":id" => $id]);

header("Location: productos.php");
exit;