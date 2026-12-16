<?php

/*
    Controlador: edit.php
    Descripción: Obtiene la receta y carga la vista de edicion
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

    $receta = $recetaModel->readReceta((int)$id);
    $categorias = $recetaModel->obtenerCategorias();
    $ingredientes = $recetaModel->obtenerIngredientes();
    $ingredientesReceta = $recetaModel->obtenerIngredientesReceta((int)$id);
    $dificultades = RecetaModel::DIFICULTADES;
    
    require_once __DIR__ . '/views/edit.view.php';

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