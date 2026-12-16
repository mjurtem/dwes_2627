<?php

declare(strict_types=1);

/*
    Clase: RecetaModel
    Descripción: Modelo que gestiona las operaciones CRUD sobre la tabla recetas
                 (relación 1:N con categorias y M:N con ingredientes)
*/
class RecetaModel
{
    private PDO $conexion;

    // Valores válidos del ENUM dificultad
    public const DIFICULTADES = ['facil' => 'Fácil', 'media' => 'Media', 'dificil' => 'Difícil'];

    public function __construct(PDO $conexion)
    {
        $this->conexion = $conexion;
    }

    /*
        Método: sqlListado()
        Descripción: SELECT base del listado (receta + categoría + ingredientes concatenados) sin ORDER BY
    */
    private function sqlListado(): string
    {
        return "
            SELECT
                recetas.id,
                recetas.titulo,
                recetas.descripcion,
                categorias.nombre AS categoria,
                (
                    SELECT GROUP_CONCAT(DISTINCT ingredientes.nombre ORDER BY ingredientes.nombre SEPARATOR ', ')
                    FROM recetas_ingredientes
                    INNER JOIN ingredientes
                        ON recetas_ingredientes.ingrediente_id = ingredientes.id
                    WHERE recetas_ingredientes.receta_id = recetas.id
                ) AS ingredientes,
                recetas.tiempo_minutos,
                recetas.raciones,
                recetas.dificultad
            FROM recetas
            INNER JOIN categorias
                ON recetas.categoria_id = categorias.id
        ";
    }

    /*
        Método: obtenerRecetas()
        Descripción: Consulta todas las recetas con su categoría e ingredientes ordenadas por ID
        Devuelve: PDOStatement (filas como stdClass)
    */
    public function obtenerRecetas(): PDOStatement
    {
        try {
            $this->conexion->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_OBJ);

            return $this->conexion->query($this->sqlListado() . ' ORDER BY recetas.id ASC');

        } catch (PDOException $e) {
            throw new RuntimeException(
                'Error al obtener las recetas: ' . $e->getMessage(),
                (int) $e->getCode(),
                $e
            );
        }
    }

    /*
        Método: obtenerCategorias()
        Descripción: Devuelve [id => categoria] ordenado alfabéticamente
    */
    public function obtenerCategorias(): array
    {
        try {
            $this->conexion->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_KEY_PAIR);

            return $this->conexion
                ->query('SELECT id, nombre AS categoria FROM categorias ORDER BY nombre ASC')
                ->fetchAll();

        } catch (PDOException $e) {
            throw new Exception(
                'Error al obtener las categorias: ' . $e->getMessage(),
                (int) $e->getCode(),
                $e
            );
        }
    }

    /*
        Método: obtenerIngredientes()
        Descripción: Devuelve [id => ingrediente] ordenado alfabéticamente
    */
    public function obtenerIngredientes(): array
    {
        try {
            $this->conexion->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_KEY_PAIR);

            return $this->conexion
                ->query('SELECT id, nombre AS ingrediente FROM ingredientes ORDER BY nombre ASC')
                ->fetchAll();

        } catch (PDOException $e) {
            throw new Exception(
                'Error al obtener los ingredientes: ' . $e->getMessage(),
                (int) $e->getCode(),
                $e
            );
        }
    }

    /*
        Método: insertarIngredientes()
        Descripción: Inserta las filas de la tabla intermedia para una receta (se usa dentro de una transacción)
    */
    private function insertarIngredientes(int $receta_id, array $ingredientes): void
    {
        $stmt = $this->conexion->prepare('
            INSERT INTO recetas_ingredientes (receta_id, ingrediente_id)
            VALUES (:receta_id, :ingrediente_id)
        ');
        $stmt->bindValue(':receta_id', $receta_id, PDO::PARAM_INT);
        $ingrediente_id = 0;
        $stmt->bindParam(':ingrediente_id', $ingrediente_id, PDO::PARAM_INT);

        foreach (array_unique($ingredientes) as $valor) {
            $ingrediente_id = (int) $valor;
            $stmt->execute();
        }
    }

    /*
        Método: createReceta()
        Descripción: Inserta una receta y sus ingredientes en UNA ÚNICA TRANSACCIÓN
        Lanza: RuntimeException - Si falla, tras hacer rollBack
    */
    public function createReceta(Receta $receta, array $ingredientes): bool
    {
        try 
        {
            $this->conexion->beginTransaction();

            $stmt = $this->conexion->prepare('
                INSERT INTO recetas (titulo, descripcion, tiempo_minutos, raciones, dificultad, categoria_id)
                VALUES (:titulo, :descripcion, :tiempo_minutos, :raciones, :dificultad, :categoria_id)
            ');
            $stmt->bindValue(':titulo', $receta->titulo, PDO::PARAM_STR);
            $stmt->bindValue(':descripcion', $receta->descripcion, PDO::PARAM_STR);
            $stmt->bindValue(':tiempo_minutos', $receta->tiempo_minutos, PDO::PARAM_INT);
            $stmt->bindValue(':raciones', $receta->raciones, PDO::PARAM_INT);
            $stmt->bindValue(':dificultad', $receta->dificultad, PDO::PARAM_STR);
            $stmt->bindValue(':categoria_id', $receta->categoria_id, PDO::PARAM_INT);
            $stmt->execute();

            $receta_id = (int) $this->conexion->lastInsertId();

            $this->insertarIngredientes($receta_id, $ingredientes);

            $this->conexion->commit();

            return true;

        } catch (PDOException $e) {
            if ($this->conexion->inTransaction()) {
                $this->conexion->rollBack();
            }

            throw new RuntimeException(
                'Error al añadir nueva receta: ' . $e->getMessage(),
                (int) $e->getCode(),
                $e
            );
        }
    }

    public function readReceta(int $id): ?Receta
    {
        try
        {
            $stmt = $this->conexion->prepare('SELECT id, titulo, descripcion, tiempo_minutos, raciones, dificultad, categoria_id FROM recetas WHERE id = :id LIMIT 1');
            $stmt->bindValue(':id', $id, PDO::PARAM_INT);
            $stmt->execute();
            $stmt->setFetchMode(PDO::FETCH_CLASS, 'Receta');
            return $stmt->fetch();
        }
        catch (PDOException $e)
        {
            throw new RuntimeException
            (
                'Error al obtener la receta: ' . $e->getMessage(),
                (int) $e->getCode(),
                $e
            );
        }
    }

    public function obtenerIngredientesReceta(int $id): array
    {
         try
        {
            $stmt = $this->conexion->prepare('SELECT ingrediente_id FROM recetas_ingredientes WHERE receta_id = :id');
            $stmt->bindValue(':id', $id, PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_COLUMN);
        }
        catch (PDOException $e)
        {
            throw new RuntimeException
            (
                'Error al obtener los ingedientes: ' . $e->getMessage(),
                (int) $e->getCode(),
                $e
            );
        }
    }

     public function updateReceta(Receta $receta, int $id, array $ingredientes): bool
    {
        try 
        {
            $this->conexion->beginTransaction();

            $sql = $this->conexion->prepare('
                UPDATE recetas
                SET titulo = :titulo,
                    descripcion = :descripcion,
                    tiempo_minutos = :tiempo_minutos,
                    raciones = :raciones,
                    dificultad = :dificultad,
                    categoria_id = :categoria_id,
                    update_at = CURRENT_TIMESTAMP
                WHERE id = :id
            ');
            $sql->bindValue(':titulo', $receta->titulo, PDO::PARAM_STR);
            $sql->bindValue(':descripcion', $receta->descripcion, PDO::PARAM_STR);
            $sql->bindValue(':tiempo_minutos', $receta->tiempo_minutos, PDO::PARAM_INT);
            $sql->bindValue(':raciones', $receta->raciones, PDO::PARAM_INT);
            $sql->bindValue(':dificultad', $receta->raciones, PDO::PARAM_STR);
            $sql->bindValue(':categoria_id', $receta->categoria_id, PDO::PARAM_INT);
            $sql->bindValue(':id', $id, PDO::PARAM_INT);
            $sql->execute();

            $sql_delete = $this->conexion->prepare('DELETE FROM recetas_ingredientes WHERE receta_id = :id');
            $sql_delete->bindValue(':id', $id, PDO::PARAM_INT);
            $sql_delete->execute();

            $sql_etiqueta = $this->conexion->prepare('INSERT INTO recetas_ingredientes (receta_id, ingrediente_id) VALUES (:receta_id, :ingrediente_id)');
            $sql_etiqueta->bindParam(':receta_id', $id, PDO::PARAM_INT);
            $ingrediente_id_param = 0;
            $sql_etiqueta->bindParam(':ingrediente_id', $ingrediente_id_param, PDO::PARAM_INT);

            foreach ($ingredientes as $ingrediente_id) 
            {
                $ingrediente_id_param = (int) $ingrediente_id;
                $sql_etiqueta->execute();
            }

            $this->conexion->commit();

            return true;
        } 
        catch (PDOException $e) 
        {
            if ($this->conexion->inTransaction()) 
                {
                $this->conexion->rollBack();
            }

            throw new RuntimeException
            (
                'Error al actualizar el receta: ' . $e->getMessage(),
                (int) $e->getCode(),
                $e
            );
        }
    }

    public function deleteReceta(int $id): bool
    {
        try 
        {
            $this->conexion->beginTransaction();

            $stmt = $this->conexion->prepare('DELETE FROM recetas_ingredientes WHERE ingrediente_id = :id');
            $stmt->bindValue(':id', $id, PDO::PARAM_INT);
            $stmt->execute();

            $stmt = $this->conexion->prepare('DELETE FROM recetas WHERE id = :id');
            $stmt->bindValue(':id', $id, PDO::PARAM_INT);
            $stmt->execute();


           if ($stmt->rowCount() > 0)
            {
                $this->conexion->commit();
                return true;
            }
            else
            {
                return false;
            }

        } catch (PDOException $e) {
            if ($this->conexion->inTransaction()) {
                $this->conexion->rollBack();
            }

            throw new RuntimeException(
                'Error al eliminar nueva receta: ' . $e->getMessage(),
                (int) $e->getCode(),
                $e
            );
        }
    }
}
