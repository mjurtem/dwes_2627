<?php
class Libro
{
    public ?string $id;
    public ?string $titulo;
    public ?string $fecha_publicacion;
    public ?string $autor;
    public ?int $categoria;
    public ?array $etiquetas;
    public ?int $numero_paginas;
    public ?int $stock;
    public ?float $precio;

    public function __construct(?string $id, ?string $titulo, ?string $fecha_publicacion, ?string $autor, ?int $categoria, ?array $etiquetas, ?int $numero_paginas, 
    ?int $stock, ?float $precio)
    {
        $this->id = $id;
        $this->titulo = $titulo;
        $this->fecha_publicacion = $fecha_publicacion;
        $this->autor = $autor;
        $this->categoria = $categoria;
        $this->etiquetas = $etiquetas;
        $this->numero_paginas = $numero_paginas;
        $this->stock = $stock;
        $this->precio = $precio;
    }
}
?>