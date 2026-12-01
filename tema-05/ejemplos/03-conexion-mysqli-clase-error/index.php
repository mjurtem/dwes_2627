<?php
/*
    Ejemplo: conexion objeto de la clase mysqli
    Servidor:
    Base de datos: dwes_tienda
    Usuario: user_dwes_tienda
    Contraseña: 123456
    Obtener todos los productos de la tabla productos
*/

declare(strict_types=1);
// Conexion a la base de datos
$conexion = new mysqli('localhost', 'user_dwes_tienda', '23456', 'dwes_tienda');
// Comprobar si hay error de conexion 
// Ya no es necesario a partir de la version PHP 8.1, ya que mysqli lanza una excepcion en caso de error
if ($conexion->connect_errno)
{
    echo "Error al conectar con la base de datos: " . $conexion->connect_error;
    exit();
}
// juego de caracteres en español UTF-8
$conexion->set_charset('utf8');
// Consulta a la base de datos
$resultado = mysqli_query($conexion, 'SELECT * FROM productos;');

var_dump($resultado);

?>