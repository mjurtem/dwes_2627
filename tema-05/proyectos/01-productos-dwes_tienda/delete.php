<?php

/*
    Controlador: delete.php
    Descripción: Elimina el producto seleccionado
    Parámetros en URL (método GET):
        - id - producto que quiero eliminar
*/

declare(strict_types=1);

// Carga configuración de la BD, la clase Conexion y el modelo Producto
require_once 'config/configDB.php';
require_once 'class/Conexion.php';
require_once 'class/Producto.php';
require_once 'models/ProductoModel.php';

// Obtengo el id del producto
$id = $_GET['id'] ?? null; 

// Crear conexión
$db = new Conexion();

// Cargar el modelo
$productoModel = new ProductoModel($db->getConexion());

// Eliminar el producto
if ($productoModel->deleteProducto((int)$id)){
    $notify = 'Producto eliminado correctamente';
} else {
    $error = 'Error al eliminar el producto';
};

$productos = $productoModel->obtenerProductos();

// Carga de la vista 
require_once __DIR__ . '/views/index.view.php';