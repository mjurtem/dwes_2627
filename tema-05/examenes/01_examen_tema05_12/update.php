<?php

/*
    Controlador: update.php
    Descripción: Obtiene los valores de la receta y carga la vista principal
*/

// Activa el tipado estricto
declare(strict_types=1);

require_once 'config/configDB.php';
require_once 'class/Conexion.php';
require_once 'class/Receta.php';
require_once 'models/RecetaModel.php';

$id = $_GET['id'] ?? null;
$titulo = $_POST['titulo'] ?? null;
$descripcion = $_POST['descripcion'] ?? null;
$tiempo_minutos = $_POST['tiempo_minutos'] ?? null;
$raciones = $_POST['raciones'] ?? null;
$dificultad = $_POST['dificultad'];
$categoria_id = $_POST['categoria_id'] ?? null;
$ingredientes = $_POST['ingredientes'] ?? [];

$producto = new Receta (null, $titulo, $descripcion, (int)$tiempo_minutos,(int)$raciones, $dificultad, (int)$categoria_id);

try 
{
    $db = new Conexion();

    $productoModel = new RecetaModel($db->getConexion());
    $productoModel->updateReceta($producto, (int)$id, $ingredientes);
    $productos = $productoModel->obtenerRecetas();

    require_once __DIR__ . '/views/index.view.php';

} 
catch (Exception $e) 
{
    require_once __DIR__ . '/views/error.view.php';

} finally 
{
    if (isset($db)) 
    {
        $db = null;
    }
}