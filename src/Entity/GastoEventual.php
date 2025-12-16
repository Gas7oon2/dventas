<?php

namespace App\Entity;

use App\Repository\GastoEventualRepository;
use Doctrine\ORM\Mapping as ORM;
use App\Enum\TipoGastoEventual;

#[ORM\Entity(repositoryClass: GastoEventualRepository::class)]
class GastoEventual
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(enumType: TipoGastoEventual::class)]
    private TipoGastoEventual $tipo;

    #[ORM\Column(length: 255)]
    private ?string $nombreProveedor = null;

    #[ORM\Column(length: 50, nullable: true)]
    private ?string $telefonoContacto = null;

    #[ORM\OneToOne(inversedBy: 'gastoEventual', cascade: ['persist', 'remove'])]
    #[ORM\JoinColumn(nullable: false)]
    private ?Gasto $gasto = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getTipoEventual(): TipoGastoEventual
    {
        return $this->tipo;
    }

    public function setTipoEventual(TipoGastoEventual $tipoEventual): static
    {
        $this->tipo = $tipoEventual;

        return $this;
    }

    public function getNombreProveedor(): ?string
    {
        return $this->nombreProveedor;
    }

    public function setNombreProveedor(string $nombreProveedor): static
    {
        $this->nombreProveedor = $nombreProveedor;

        return $this;
    }

    public function getTelefonoContacto(): ?string
    {
        return $this->telefonoContacto;
    }

    public function setTelefonoContacto(?string $telefonoContacto): static
    {
        $this->telefonoContacto = $telefonoContacto;

        return $this;
    }

    public function getGasto(): ?Gasto
    {
        return $this->gasto;
    }

    public function setGasto(Gasto $gasto): static
    {
        $this->gasto = $gasto;

        return $this;
    }
}
