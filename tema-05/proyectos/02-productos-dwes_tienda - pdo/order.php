<?php

/*
    Controlador: show.php
    Descripción: Muestra un formulario con los detalles del producto seleccionado
    Parámetros en URL (método GET):
        - criterio - producto que quiero ver
*/

declare(strict_types=1);

// Carga configuración de la BD, la clase Conexion y el modelo Producto
require_once 'config/configDB.php';
require_once 'class/Conexion.php';
require_once 'class/Producto.php';
require_once 'models/ProductoModel.php';

// Obtengo y valido el criterio de ordenación
$criterio = $_GET['criterio'] ?? null;

// Crear conexión
$db = new Conexion();

// Cargar el modelo
$productoModel = new ProductoModel($db->getConexion());

// Obtener los productos ordenados según el criterio seleccionado
$columnas = [
    1 => 'id',
    2 => 'nombre',
    3 => 'descripcion',
    4 => 'categoria',
    5 => 'stock',
    6 => 'precio',
];
if ($productoModel->orderProducto((int)$criterio)){
    $notify = "Tabla ordenada segun $columnas[$criterio]";
    $productos = $productoModel->orderProducto((int)$criterio);
} else {
    $error = 'Error al ordenar la tabla';
};

// Carga de la vista 
require_once __DIR__ . '/views/index.view.php';