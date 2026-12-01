<?php
class TablaLibros
{
    public ?array $Tlibros;

    public function __construct()
    {
        $this->Tlibros = [];
    }

    public function create(Libro $libro): void
    {
        $this->Tlibros[] = $libro;
    }

    public function read(int $indice): ?Libro
    {
        return $this->Tlibros[$indice];
    }

    public function update(Libro $libro, int $indice): void
    {
        $this->Tlibros[$indice] = $libro;
    }

    public function delete(int $indice): void
    {
        unset($this->Tlibros[$indice]);

        $this->Tlibros = array_values($this->Tlibros);
    }

    public function addLibros(): void
    {
        $this->create(new Libro(1, 'Los caballeros de la mesa redonda', '30/11/1998', 'Anonimo', 0, [1,2], 230, 12, 15.5));
    }

    static public function getCategorias(): array
    {
        return ['Aventura', 'Fantasia', 'Suspense', 'Ciencia ficcion'];
    }

    static public function getEtiquetas(): array
    {
        return ['Bestseller', 'Clásico', 'Recomendado', 'Premiado'];
    }

    public function getIndiceById(int $id): ?int
    {
        foreach ($this->Tlibros as $indice => $libro)
        {
            if ($libro->id === $id)
            {
                return $indice;
            }
        }

        return null;
    }

    public function indice_etiquetas_a_nombres(array $indices): ?array
    {
        $categorias = self::getCategorias();
        $categoriasLibro = [];

        foreach ($indices as $indice) 
        {
            if (isset($categorias[$indice])) 
            {
                $categoriasLibro[] = $categorias[$indice];
            }
        }

        return $categoriasLibro;
    }

    public function nuevoId(): ?int
    {
        $ultimoLibro = end($this->Tlibros);
        return $ultimoLibro->id + 1;
    }
}
?>
