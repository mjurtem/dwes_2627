<?php

require_once __DIR__ . '/class/Libro.php';
require_once __DIR__ . '/class/TablaLibros.php';

$titulo = $_POST['titulo'];
$fecha_publicacion = $_POST['fecha_publicacion'];
$autor = $_POST['autor'];
$categoria = $_POST['categoria'];
$etiquetas = $_POST['etiquetas'];
$numero_paginas = $_POST['numero_paginas'];
$stock = $_POST['stock'];
$precio = $_POST['precio'];

$tablaLibros = new TablaLibros();


$id = $tablaLibros->nuevoId();

$libro = new Libro($id, $titulo, $fecha_publicacion, $autor, $categoria, $etiquetas, $numero_paginas, $stock, $precio);

$categorias = TablaLibros::getCategorias();
$etiqueta = TablaLibros::getEtiquetas();

$tablaLibros->create($libro);
$tablaLibros->addLibros();

$libros = $tablaLibros->Tlibros;

include __DIR__ . '/views/index.view.php';
?>