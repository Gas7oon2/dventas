<?php

namespace App\Entity;

use App\Repository\GastoRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use App\Enum\TipoGasto;

#[ORM\Entity(repositoryClass: GastoRepository::class)]
class Gasto
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $nombre = null;

    #[ORM\Column(enumType: TipoGasto::class)]
    private TipoGasto $tipo;

    #[ORM\Column(type: Types::DECIMAL, precision: 10, scale: 2)]
    private ?string $montoTotal = null;

    #[ORM\Column]
    private ?\DateTimeImmutable $fechaHora = null;

    #[ORM\ManyToOne(inversedBy: 'gastos')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Turno $turno = null;

    #[ORM\ManyToOne(inversedBy: 'gastos')]
    #[ORM\JoinColumn(nullable: false)]
    private ?User $user = null;

    #[ORM\OneToOne(mappedBy: 'gasto', cascade: ['persist', 'remove'])]
    private ?GastoEventual $gastoEventual = null;

    #[ORM\OneToOne(mappedBy: 'gasto', cascade: ['persist', 'remove'])]
    private ?Factura $factura = null;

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

    public function getTipo(): TipoGasto
    {
        return $this->tipo;
    }

    public function setTipo(TipoGasto $tipo): static
    {
        $this->tipo = $tipo;

        return $this;
    }

    public function getMontoTotal(): ?string
    {
        return $this->montoTotal;
    }

    public function setMontoTotal(string $montoTotal): static
    {
        $this->montoTotal = $montoTotal;

        return $this;
    }

    public function getFechaHora(): ?\DateTimeImmutable
    {
        return $this->fechaHora;
    }

    public function setFechaHora(\DateTimeImmutable $fechaHora): static
    {
        $this->fechaHora = $fechaHora;

        return $this;
    }

    public function getTurno(): ?Turno
    {
        return $this->turno;
    }

    public function setTurno(?Turno $turno): static
    {
        $this->turno = $turno;

        return $this;
    }

    public function getUser(): ?User
    {
        return $this->user;
    }

    public function setUser(?User $user): static
    {
        $this->user = $user;

        return $this;
    }

    public function getGastoEventual(): ?GastoEventual
    {
        return $this->gastoEventual;
    }

    public function setGastoEventual(GastoEventual $gastoEventual): static
    {
        // set the owning side of the relation if necessary
        if ($gastoEventual->getGasto() !== $this) {
            $gastoEventual->setGasto($this);
        }

        $this->gastoEventual = $gastoEventual;

        return $this;
    }

    public function getFactura(): ?Factura
    {
        return $this->factura;
    }

    public function setFactura(Factura $factura): static
    {
        // set the owning side of the relation if necessary
        if ($factura->getGasto() !== $this) {
            $factura->setGasto($this);
        }

        $this->factura = $factura;

        return $this;
    }
}
