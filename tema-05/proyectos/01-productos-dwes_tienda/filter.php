<?php

/*
    Controlador: filter.php
    Descripción: Filtra los productos mediante una expresión de búsqueda.
*/

declare(strict_types=1);

require_once 'config/configDB.php';
require_once 'class/Conexion.php';
require_once 'class/Producto.php';
require_once 'models/ProductoModel.php';

$expresion = $_GET['expresion'] ?? null;

$db = new Conexion();
$productoModel = new ProductoModel($db->getConexion());

$productos = $productoModel->filterProductos(htmlspecialchars($expresion));
$notify = 'Filtro aplicado: "' . htmlspecialchars($expresion) . '"';

require_once __DIR__ . '/views/index.view.php';

$db->cerrarConexion();