<?php

namespace App\Entity;

use App\Repository\BalanceCajaRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: BalanceCajaRepository::class)]
class BalanceCaja
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 10, scale: 2)]
    private ?string $totalVentas = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 10, scale: 2)]
    private ?string $totalProductos = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 10, scale: 2)]
    private ?string $totalServicios = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 10, scale: 2)]
    private ?string $totalEfectivo = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 10, scale: 2)]
    private ?string $totalTransferencia = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 10, scale: 2)]
    private ?string $totalTarjeta = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 10, scale: 2)]
    private ?string $totalGastos = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 10, scale: 2)]
    private ?string $saldoInicial = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 10, scale: 2)]
    private ?string $saldoFinalCalculado = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 10, scale: 2)]
    private ?string $diferencia = null;

    #[ORM\Column]
    private ?\DateTimeImmutable $fechaHoraCierre = null;

    #[ORM\OneToOne(inversedBy: 'balanceCaja', cascade: ['persist', 'remove'])]
    #[ORM\JoinColumn(nullable: false)]
    private ?Turno $turno = null;

    #[ORM\ManyToOne(inversedBy: 'balanceCaja')]
    #[ORM\JoinColumn(nullable: false)]
    private ?User $user = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getTotalVentas(): ?string
    {
        return $this->totalVentas;
    }

    public function setTotalVentas(string $totalVentas): static
    {
        $this->totalVentas = $totalVentas;

        return $this;
    }

    public function getTotalProductos(): ?string
    {
        return $this->totalProductos;
    }

    public function setTotalProductos(string $totalProductos): static
    {
        $this->totalProductos = $totalProductos;

        return $this;
    }

    public function getTotalServicios(): ?string
    {
        return $this->totalServicios;
    }

    public function setTotalServicios(string $totalServicios): static
    {
        $this->totalServicios = $totalServicios;

        return $this;
    }

    public function getTotalEfectivo(): ?string
    {
        return $this->totalEfectivo;
    }

    public function setTotalEfectivo(string $totalEfectivo): static
    {
        $this->totalEfectivo = $totalEfectivo;

        return $this;
    }

    public function getTotalTransferencia(): ?string
    {
        return $this->totalTransferencia;
    }

    public function setTotalTransferencia(string $totalTransferencia): static
    {
        $this->totalTransferencia = $totalTransferencia;

        return $this;
    }

    public function getTotalTarjeta(): ?string
    {
        return $this->totalTarjeta;
    }

    public function setTotalTarjeta(string $totalTarjeta): static
    {
        $this->totalTarjeta = $totalTarjeta;

        return $this;
    }

    public function getTotalGastos(): ?string
    {
        return $this->totalGastos;
    }

    public function setTotalGastos(string $totalGastos): static
    {
        $this->totalGastos = $totalGastos;

        return $this;
    }

    public function getSaldoInicial(): ?string
    {
        return $this->saldoInicial;
    }

    public function setSaldoInicial(string $saldoInicial): static
    {
        $this->saldoInicial = $saldoInicial;

        return $this;
    }

    public function getSaldoFinalCalculado(): ?string
    {
        return $this->saldoFinalCalculado;
    }

    public function setSaldoFinalCalculado(string $saldoFinalCalculado): static
    {
        $this->saldoFinalCalculado = $saldoFinalCalculado;

        return $this;
    }

    public function getDiferencia(): ?string
    {
        return $this->diferencia;
    }

    public function setDiferencia(string $diferencia): static
    {
        $this->diferencia = $diferencia;

        return $this;
    }

    public function getFechaHoraCierre(): ?\DateTimeImmutable
    {
        return $this->fechaHoraCierre;
    }

    public function setFechaHoraCierre(\DateTimeImmutable $fechaHoraCierre): static
    {
        $this->fechaHoraCierre = $fechaHoraCierre;

        return $this;
    }

    public function getTurno(): ?Turno
    {
        return $this->turno;
    }

    public function setTurno(Turno $turno): static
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
}
