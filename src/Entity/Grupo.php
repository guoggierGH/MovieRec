<?php

namespace App\Entity;

use App\Repository\GrupoRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: GrupoRepository::class)]
class Grupo
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $nombre = null;

    #[ORM\Column(length: 255)]
    private ?string $descripcion = null;

    #[ORM\ManyToOne(inversedBy: 'Grupo')]
    private ?Recomendacion $recomendacion = null;

    /**
     * @var Collection<int, Usuario>
     */
    #[ORM\ManyToMany(targetEntity: Usuario::class, inversedBy: 'grupos')]
    private Collection $Usuario;

    public function __construct()
    {
        $this->Usuario = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNombre(): ?string
    {
        return $this->nombre;
    }

    public function setNombre(string $nombre): static
    {
        $this->nombre = $nombre;

        return $this;
    }

    public function getDescripcion(): ?string
    {
        return $this->descripcion;
    }

    public function setDescripcion(string $descripcion): static
    {
        $this->descripcion = $descripcion;

        return $this;
    }

    public function getRecomendacion(): ?Recomendacion
    {
        return $this->recomendacion;
    }

    public function setRecomendacion(?Recomendacion $recomendacion): static
    {
        $this->recomendacion = $recomendacion;

        return $this;
    }

    /**
     * @return Collection<int, Usuario>
     */
    public function getUsuario(): Collection
    {
        return $this->Usuario;
    }

    public function addUsuario(Usuario $usuario): static
    {
        if (!$this->Usuario->contains($usuario)) {
            $this->Usuario->add($usuario);
        }

        return $this;
    }

    public function removeUsuario(Usuario $usuario): static
    {
        $this->Usuario->removeElement($usuario);

        return $this;
    }

}
