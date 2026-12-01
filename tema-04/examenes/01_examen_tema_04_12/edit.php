<?php
require_once __DIR__ . '/class/Libro.php';
require_once __DIR__ . '/class/TablaLibros.php';

$id = $_GET['id'];

$tablaLibros = new TablaLibros();

$tablaLibros->addLibros();

$libro = $tablaLibros->getIndiceById($id);

$categorias = TablaLibros::getCategorias();
$etiqueta = TablaLibros::getEtiquetas();

include __DIR__ . '/views/edit.view.php';
?>