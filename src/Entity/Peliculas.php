<?php

namespace App\Entity;

use App\Repository\PeliculasRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: PeliculasRepository::class)]
class Peliculas
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $titulo = null;

    #[ORM\Column(length: 255)]
    private ?string $detalle = null;

    #[ORM\Column(length: 255)]
    private ?string $genero = null;

    #[ORM\Column]
    private ?int $duracion = null;

    #[ORM\Column]
    private ?int $anio = null;

    #[ORM\OneToOne(mappedBy: 'pelicula', cascade: ['persist', 'remove'])]
    private ?Recomendacion $recomendacion = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getTitulo(): ?string
    {
        return $this->titulo;
    }

    public function setTitulo(string $titulo): static
    {
        $this->titulo = $titulo;

        return $this;
    }

    public function getDetalle(): ?string
    {
        return $this->detalle;
    }

    public function setDetalle(string $detalle): static
    {
        $this->detalle = $detalle;

        return $this;
    }

    public function getGenero(): ?string
    {
        return $this->genero;
    }

    public function setGenero(string $genero): static
    {
        $this->genero = $genero;

        return $this;
    }

    public function getDuracion(): ?int
    {
        return $this->duracion;
    }

    public function setDuracion(int $duracion): static
    {
        $this->duracion = $duracion;

        return $this;
    }

    public function getAnio(): ?int
    {
        return $this->anio;
    }

    public function setAnio(int $anio): static
    {
        $this->anio = $anio;

        return $this;
    }

    public function getRecomendacion(): ?Recomendacion
    {
        return $this->recomendacion;
    }

    public function setRecomendacion(?Recomendacion $recomendacion): static
    {
        // unset the owning side of the relation if necessary
        if ($recomendacion === null && $this->recomendacion !== null) {
            $this->recomendacion->setPelicula(null);
        }

        // set the owning side of the relation if necessary
        if ($recomendacion !== null && $recomendacion->getPelicula() !== $this) {
            $recomendacion->setPelicula($this);
        }

        $this->recomendacion = $recomendacion;

        return $this;
    }
}
