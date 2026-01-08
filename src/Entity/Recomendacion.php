<?php

namespace App\Entity;

use App\Repository\RecomendacionRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: RecomendacionRepository::class)]
class Recomendacion
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $comentario = null;

    #[ORM\Column(length: 255)]
    private ?string $fecha = null;

    #[ORM\Column(length: 255)]
    private ?string $tipo = null;

    /**
     * @var Collection<int, Usuario>
     */
    #[ORM\ManyToMany(targetEntity: Usuario::class, mappedBy: 'Recomendacion')]
    private Collection $usuarios;

    #[ORM\OneToOne(inversedBy: 'recomendacion', cascade: ['persist', 'remove'])]
    private ?Peliculas $pelicula = null;

    /**
     * @var Collection<int, Grupo>
     */
    #[ORM\OneToMany(targetEntity: Grupo::class, mappedBy: 'recomendacion')]
    private Collection $Grupo;

    public function __construct()
    {
        $this->usuarios = new ArrayCollection();
        $this->Grupo = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getComentario(): ?string
    {
        return $this->comentario;
    }

    public function setComentario(string $comentario): static
    {
        $this->comentario = $comentario;

        return $this;
    }

    public function getFecha(): ?string
    {
        return $this->fecha;
    }

    public function setFecha(string $fecha): static
    {
        $this->fecha = $fecha;

        return $this;
    }

    public function getTipo(): ?string
    {
        return $this->tipo;
    }

    public function setTipo(string $tipo): static
    {
        $this->tipo = $tipo;

        return $this;
    }

    /**
     * @return Collection<int, Usuario>
     */
    public function getUsuarios(): Collection
    {
        return $this->usuarios;
    }

    public function addUsuario(Usuario $usuario): static
    {
        if (!$this->usuarios->contains($usuario)) {
            $this->usuarios->add($usuario);
            $usuario->addRecomendacion($this);
        }

        return $this;
    }

    public function removeUsuario(Usuario $usuario): static
    {
        if ($this->usuarios->removeElement($usuario)) {
            $usuario->removeRecomendacion($this);
        }

        return $this;
    }

    public function getPelicula(): ?Peliculas
    {
        return $this->pelicula;
    }

    public function setPelicula(?Peliculas $pelicula): static
    {
        $this->pelicula = $pelicula;

        return $this;
    }

    /**
     * @return Collection<int, Grupo>
     */
    public function getGrupo(): Collection
    {
        return $this->Grupo;
    }

    public function addGrupo(Grupo $grupo): static
    {
        if (!$this->Grupo->contains($grupo)) {
            $this->Grupo->add($grupo);
            $grupo->setRecomendacion($this);
        }

        return $this;
    }

    public function removeGrupo(Grupo $grupo): static
    {
        if ($this->Grupo->removeElement($grupo)) {
            // set the owning side to null (unless already changed)
            if ($grupo->getRecomendacion() === $this) {
                $grupo->setRecomendacion(null);
            }
        }

        return $this;
    }
}
