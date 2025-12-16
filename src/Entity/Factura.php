<?php

namespace App\Entity;

use App\Repository\FacturaRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use App\Enum\TipoFactura;

#[ORM\Entity(repositoryClass: FacturaRepository::class)]
class Factura
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $razonSocial = null;

    #[ORM\Column(length: 25)]
    private ?string $cuit = null;

    #[ORM\Column(length: 100)]
    private ?string $actividadEconomica = null;

    #[ORM\Column(length: 150)]
    private ?string $numeroFactura = null;

    #[ORM\Column(enumType: TipoFactura::class)]
    private TipoFactura $tipoFactura;

    #[ORM\Column(type: Types::DECIMAL, precision: 10, scale: 2)]
    private ?string $importeNeto = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 10, scale: 2)]
    private ?string $ImporteIva = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 10, scale: 2, nullable: true)]
    private ?string $descuento = null;

    #[ORM\OneToOne(inversedBy: 'factura', cascade: ['persist', 'remove'])]
    #[ORM\JoinColumn(nullable: false)]
    private ?Gasto $gasto = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getRazonSocial(): ?string
    {
        return $this->razonSocial;
    }

    public function setRazonSocial(string $razonSocial): static
    {
        $this->razonSocial = $razonSocial;

        return $this;
    }

    public function getCuit(): ?string
    {
        return $this->cuit;
    }

    public function setCuit(string $cuit): static
    {
        $this->cuit = $cuit;

        return $this;
    }

    public function getActividadEconomica(): ?string
    {
        return $this->actividadEconomica;
    }

    public function setActividadEconomica(string $actividadEconomica): static
    {
        $this->actividadEconomica = $actividadEconomica;

        return $this;
    }

    public function getNumeroFactura(): ?string
    {
        return $this->numeroFactura;
    }

    public function setNumeroFactura(string $numeroFactura): static
    {
        $this->numeroFactura = $numeroFactura;

        return $this;
    }

    public function getTipoFactura(): TipoFactura
    {
        return $this->tipoFactura;
    }

    public function setTipoFactura(TipoFactura $tipoFactura): static
    {
        $this->tipoFactura = $tipoFactura;

        return $this;
    }

    public function getImporteNeto(): ?string
    {
        return $this->importeNeto;
    }

    public function setImporteNeto(string $importeNeto): static
    {
        $this->importeNeto = $importeNeto;

        return $this;
    }

    public function getImporteIva(): ?string
    {
        return $this->ImporteIva;
    }

    public function setImporteIva(string $ImporteIva): static
    {
        $this->ImporteIva = $ImporteIva;

        return $this;
    }

    public function getDescuento(): ?string
    {
        return $this->descuento;
    }

    public function setDescuento(?string $descuento): static
    {
        $this->descuento = $descuento;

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
