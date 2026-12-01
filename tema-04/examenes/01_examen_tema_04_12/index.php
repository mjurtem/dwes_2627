<?php

require_once __DIR__ . '/class/Libro.php';
require_once __DIR__ . '/class/TablaLibros.php';

$tablaLibros = new TablaLibros();
$tablaLibros->addLibros();

$categorias = TablaLibros::getCategorias();
$etiqueta = TablaLibros::getEtiquetas();

$libros = $tablaLibros->Tlibros;

include __DIR__ . '/views/index.view.php';
?>