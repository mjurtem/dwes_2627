<?php

/*
    Controlador: delete.php
    Descripción: Elimina la receta y carga la vista principal
*/

declare(strict_types=1);

require_once 'config/configDB.php';
require_once 'class/Conexion.php';
require_once 'class/Receta.php';
require_once 'models/RecetaModel.php';

$id = $_GET['id'] ?? null;

try 
{    
    $db = new Conexion();
    $recetaModel = new RecetaModel($db->getConexion());

    if ($recetaModel->deleteReceta((int)$id))
    {
        $notify = 'Receta eliminada correctamente';
    }
    else
    {
        $error = 'Error al eliminar la receta';
    }
    $recetas = $recetaModel->obtenerRecetas();
    
    require_once __DIR__ . '/views/index.view.php';

} 
catch (Exception $e) 
{
    require_once __DIR__ . '/views/error.view.php';

} 
finally 
{
    if (isset($db)) 
    {
        $db = null;
    }
}