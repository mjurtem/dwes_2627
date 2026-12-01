<?php
/*
    Ejemplo: conexion objeto de la clase mysqli
    Servidor:
    Base de datos: dwes_tienda
    Usuario: user_dwes_tienda
    Contraseña: 123456
    Obtener todos los productos de la tabla productos
    Ejemplo: uso de la clase mysqli_result
*/

declare(strict_types=1);
// Conexion a la base de datos
$conexion = new mysqli('localhost', 'user_dwes_tienda', '123456', 'dwes_tienda');
// No hace falta comprobar si hay errores 

// juego de caracteres en español UTF-8
$conexion->set_charset('utf8');
// Consulta a la base de datos
$resultado = $conexion->query('SELECT * FROM productos;');

var_dump($resultado);

//Mostrar el resultado de la consulta
echo 'Numero de filas ' . $resultado->num_rows . '<br>';

// Obtener array de resultados
$array_productos = $resultado->fetch_all(MYSQLI_ASSOC);

//Mostrar array de resultados
echo '<pre>';
print_r($array_productos);
?>