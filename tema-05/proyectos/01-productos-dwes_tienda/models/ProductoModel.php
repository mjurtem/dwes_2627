<?php

declare(strict_types=1);

class ProductoModel
{
    private mysqli $conexion;

    /**
     * Constructor: recibe la conexión mediante inyección de dependencias.
     */
    public function __construct(mysqli $conexion)
    {
        $this->conexion = $conexion;
    }

    /**
     * Obtiene todos los productos.
     */
    public function obtenerProductos(): mysqli_result
    {
        try {

            $sql = '
                SELECT
                    productos.id,
                    productos.nombre,
                    productos.descripcion,
                    categorias.nombre AS categoria,
                    productos.stock,
                    productos.precio
                FROM productos
                INNER JOIN categorias
                    ON productos.categoria_id = categorias.id
                ORDER BY productos.id
            ';

            return $this->conexion->query($sql);

        } catch (mysqli_sql_exception $e) {

            throw new Exception(
                'Error al obtener los productos: ' . $e->getMessage(),
                (int) $e->getCode(),
                $e
            );
        }
    }

    /**
     * Obtiene todos los productos.
     */
    public function obtenerCategorias(): array
    {
        try {

            $sql = "SELECT id, nombre as categoria FROM categorias ORDER BY nombre ASC";

            // Ejecuto script sql
            // No es necesario preparar la consulta ya que no hay parámetros de entrada

            // Devuelve un objeto de la clase mysqli_result
            $resultado = $this->conexion->query($sql);

            // Devuelve un array asociativo con las categorias
            return $resultado->fetch_all(MYSQLI_ASSOC);
            
        } catch (mysqli_sql_exception $e) {

            throw new Exception(
                'Error al obtener las categorias: ' . $e->getMessage(),
                (int) $e->getCode(),
                $e
            );
        }
    }

    /*
        Método: createProducto
        Descripción: Añade nuevo producto a la tabla productos
        Parámetros:
            - $producto: objeto de la clase Producto
    */
    public function createProducto(Producto $producto){

        try {

        $prepare_sql = '
            INSERT INTO productos (
                id,
                nombre,
                descripcion,
                precio,
                stock,
                categoria_id
            ) VALUES (null, ?, ?, ?, ?, ?)
        ';

        // Obtengo objeto clase mysqli_stmt
        $stmt = $this->conexion->prepare($prepare_sql);

        // Vincular parámetros con el objeto $producto
        $stmt->bind_param(
            'ssdii',
            $producto->nombre,
            $producto->descripcion,
            $producto->precio,
            $producto->stock,
            $producto->categoria_id    
        );

        return $stmt->execute();

        } catch (mysqli_sql_exception $e) {

            throw new Exception(
                'Error al añadir nuevo producto: ' . $e->getMessage(),
                (int) $e->getCode(),
                $e
            );
        } 

    }

    /*
        Método: readProducto($id)
        Descripción: Obtiene en un objeto de la clase producto, todos los detalles del 
        producto a editar
        Parámetros:
            - $id - producto
        Devuelve:
            - Objeto de la clase producto
    */
    public function readProducto(int $id){

        try {

        $prepare_sql = '
            SELECT id, nombre, descripcion, precio, stock, categoria_id 
            FROM productos WHERE id = ? LIMIT 1;
        ';

        // Obtengo objeto clase mysqli_stmt
        $stmt = $this->conexion->prepare($prepare_sql);

        // Vincular parámetros con el objeto $producto
        $stmt->bind_param(
            'i',
            $id   
        );

        $stmt->execute();
        $fila = $stmt->get_result()->fetch_assoc();

        if (!$fila) {
            return null; 
        }

        return new Producto(
            (int) $fila['id'],
            $fila['nombre'],
            $fila['descripcion'],
            (float) $fila['precio'],
            (int) $fila['stock'],
            (int) $fila['categoria_id']
        );

        } catch (mysqli_sql_exception $e) {

            throw new Exception(
                'Error al añadir nuevo producto: ' . $e->getMessage(),
                (int) $e->getCode(),
                $e
            );
        } 

    }

    /*
        Método: updateProducto($producto, $id)
        Descripción: actualiza los detalles de un producto
        Parámetros:
            - $producto (objeto de la clase Producto)
            - $id - id del producto
    */
    public function updateProducto(Producto $producto, int $id){
        try {

        $prepare_sql = '
            UPDATE productos SET
                nombre = ?,
                descripcion = ?,
                precio = ?,
                stock = ?,
                categoria_id = ?
            WHERE id = ?
        ';

        // Obtengo objeto clase mysqli_stmt
        $stmt = $this->conexion->prepare($prepare_sql);

        // Vincular parámetros con el objeto $producto
        $stmt->bind_param('ssdiii',
            $producto->nombre,
            $producto->descripcion,
            $producto->precio,
            $producto->stock,
            $producto->categoria_id,
            $id
        );

        return $stmt->execute();

        } catch (mysqli_sql_exception $e) {

            throw new Exception(
                'Error al añadir nuevo producto: ' . $e->getMessage(),
                (int) $e->getCode(),
                $e
            );
        } 
    }

    public function deleteProducto(int $id){

        try {

        $prepare_sql = '
            DELETE FROM productos WHERE id = ?
        ';

        // Obtengo objeto clase mysqli_stmt
        $stmt = $this->conexion->prepare($prepare_sql);

        // Vincular parámetros con el objeto $producto
        $stmt->bind_param(
            'i',
            $id   
        );

        return $stmt->execute();

        } catch (mysqli_sql_exception $e) {

            throw new Exception(
                'Error al eliminar producto: ' . $e->getMessage(),
                (int) $e->getCode(),
                $e
            );
        } 

    }

    public function orderProducto(int $criterio): mysqli_result
    {
        $columnas = [
            1 => 'productos.id',
            2 => 'productos.nombre',
            3 => 'productos.descripcion',
            4 => 'categorias.nombre',
            5 => 'productos.stock',
            6 => 'productos.precio',
        ];

        try {
            $sql = '
                SELECT
                    productos.id,
                    productos.nombre,
                    productos.descripcion,
                    categorias.nombre AS categoria,
                    productos.stock,
                    productos.precio
                FROM productos
                INNER JOIN categorias
                    ON productos.categoria_id = categorias.id
                ORDER BY ' . $columnas[$criterio] . ' ASC, productos.id ASC
            ';

           return $this->conexion->query($sql);

        } catch (mysqli_sql_exception $e) {
            throw new Exception(
                'Error al ordenar productos: ' . $e->getMessage(),
                (int) $e->getCode(),
                $e
            );
        }
    }

    public function filterProductos(string $expresion): mysqli_result
    {
        try {
            $sql = "
                SELECT
                    productos.id,
                    productos.nombre,
                    productos.descripcion,
                    categorias.nombre AS categoria,
                    productos.stock,
                    productos.precio
                FROM productos
                INNER JOIN categorias
                    ON productos.categoria_id = categorias.id
                WHERE CONCAT_WS(
                    ' ',
                    productos.id,
                    productos.nombre,
                    productos.descripcion,
                    categorias.nombre,
                    productos.stock,
                    productos.precio
                ) LIKE ?
                ORDER BY productos.id ASC
            ";

            $stmt = $this->conexion->prepare($sql);
            $expresion = '%' . $expresion . '%';
            $stmt->bind_param('s', $expresion);
            $stmt->execute();

            return $stmt->get_result();
        } catch (mysqli_sql_exception $e) {
            throw new Exception(
                'Error al filtrar productos: ' . $e->getMessage(),
                (int) $e->getCode(),
                $e
            );
        }
    }
}