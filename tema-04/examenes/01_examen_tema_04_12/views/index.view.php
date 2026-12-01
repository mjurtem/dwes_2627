<!doctype html>
<html lang="es">
<head>
    <!-- Head layout -->
    <?php require_once __DIR__ . '/layout/head.layout.php'; ?>
    <title>Proyecto 4.3 - CRUD Libros - POO Sin Encapsulamiento</title>
</head>

<body>
    <div class="container mt-3">

       <!-- header y menu layout -->
        <?php require_once __DIR__ . '/partials/header.partial.php'; ?>
        <?php require_once __DIR__ . '/partials/menu.partial.php'; ?>
        <main>
            <div class="content">
                <legend>Tabla de libros - POO</legend>

                <table class="table">
                    <thead>
                        <tr>
                            <th scope="col" class="text-end">Id</th>
                            <th scope="col">Título</th>
                            <th scope="col">Publicación</th>
                            <th scope="col">Autor</th>
                            <th scope="col">Categoría</th>
                            <th scope="col">Etiquetas</th>
                            <th scope="col" class="text-end">Páginas</th>
                            <th scope="col" class="text-end">Stock</th>
                            <th scope="col" class="text-end">Precio</th>
                            <th scope="col">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($libros as $indice => $libro): ?>
                            <tr>
                                <td><?= $libro->id ?></td>
                                <td><?= $libro->titulo ?></td>
                                <td><?= $libro->fecha_publicacion ?></td>
                                <td><?= $libro->autor ?></td>
                                <td><?= $categorias[$libro->categoria] ?></td>
                                <td><?= implode(', ', $tablaLibros->indice_etiquetas_a_nombres($libro->etiquetas)) ?></td>
                                <td><?= $libro->numero_paginas ?></td>
                                <td><?= $libro->stock ?></td>
                                <td><?= $libro->precio ?></td>
                                <td>
                                    <a href="views/edit.view.php?id=<?= $libro->id ?>" class="btn btn-sm btn-primary"><i class="bi bi-pencil-square"></i></a>
                                    <a href="#" class="btn btn-sm btn-danger"><i class="bi bi-trash"></i></a>
                                    <a href="" class="btn btn-sm btn-info"><i class="bi bi-eye"></i></a>
                                    <!-- Detalles libros -->
                                </td>
                            </tr>
                        <?php endforeach ?>
                    </tbody>
                    <tfoot>
                        <tr>
                            <td>Total</td>
                            <!-- mostrar el total de libros en la tabla -->
                            <td colspan="9"></td>
                            <td><?= count($libros) ?></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </main>

        <!-- footer y js bootstrap layout -->
        <?php require_once __DIR__ . '/layout/js_bootstrap.layout.php'; ?>
        <?php require_once __DIR__ . '/partials/footer.partial.php'; ?>
    </div>
</body>

</html>
