<?php

namespace App\Entity;

use App\Repository\TurnoRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use App\Enum\EstadoTurno;

#[ORM\Entity(repositoryClass: TurnoRepository::class)]
class Turno
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(type: Types::DATE_IMMUTABLE)]
    private ?\DateTimeImmutable $fechaApertura = null;

    #[ORM\Column(type: Types::TIME_IMMUTABLE)]
    private ?\DateTimeImmutable $HoraInicio = null;

    #[ORM\Column(type: Types::DATE_IMMUTABLE, nullable: true)]
    private ?\DateTimeImmutable $fechaCierre = null;

    #[ORM\Column(type: Types::TIME_IMMUTABLE, nullable: true)]
    private ?\DateTimeImmutable $horaCierre = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 10, scale: 2)]
    private ?string $saldoInicialCaja = null;

    #[ORM\Column(enumType: EstadoTurno::class)] 
    private EstadoTurno $estado;


    #[ORM\ManyToOne(inversedBy: 'turnos')]
    #[ORM\JoinColumn(nullable: false)]
    private ?User $user = null;

    /**
     * @var Collection<int, MovimientoCaja>
     */
    #[ORM\OneToMany(targetEntity: MovimientoCaja::class, mappedBy: 'turno')]
    private Collection $movimientosCaja;

    /**
     * @var Collection<int, Venta>
     */
    #[ORM\OneToMany(targetEntity: Venta::class, mappedBy: 'turno')]
    private Collection $ventas;

    /**
     * @var Collection<int, Stock>
     */
    #[ORM\OneToMany(targetEntity: Stock::class, mappedBy: 'turno')]
    private Collection $movimientoStock;

    /**
     * @var Collection<int, Gasto>
     */
    #[ORM\OneToMany(targetEntity: Gasto::class, mappedBy: 'turno')]
    private Collection $gastos;

    #[ORM\OneToOne(mappedBy: 'turno', cascade: ['persist', 'remove'])]
    private ?BalanceCaja $balanceCaja = null;

    public function __construct()
    {
        $this->movimientosCaja = new ArrayCollection();
        $this->ventas = new ArrayCollection();
        $this->movimientoStock = new ArrayCollection();
        $this->gastos = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getFechaApertura(): ?\DateTimeImmutable
    {
        return $this->fechaApertura;
    }

    public function setFechaApertura(\DateTimeImmutable $fechaApertura): static
    {
        $this->fechaApertura = $fechaApertura;

        return $this;
    }

    public function getHoraInicio(): ?\DateTimeImmutable
    {
        return $this->HoraInicio;
    }

    public function setHoraInicio(\DateTimeImmutable $HoraInicio): static
    {
        $this->HoraInicio = $HoraInicio;

        return $this;
    }

    public function getFechaCierre(): ?\DateTimeImmutable
    {
        return $this->fechaCierre;
    }

    public function setFechaCierre(?\DateTimeImmutable $fechaCierre): static
    {
        $this->fechaCierre = $fechaCierre;

        return $this;
    }

    public function getHoraCierre(): ?\DateTimeImmutable
    {
        return $this->horaCierre;
    }

    public function setHoraCierre(?\DateTimeImmutable $horaCierre): static
    {
        $this->horaCierre = $horaCierre;

        return $this;
    }

    public function getSaldoInicialCaja(): ?string
    {
        return $this->saldoInicialCaja;
    }

    public function setSaldoInicialCaja(string $saldoInicialCaja): static
    {
        $this->saldoInicialCaja = $saldoInicialCaja;

        return $this;
    }

    public function getEstado(): EstadoTurno
    {
        return $this->estado;
    }

    public function setEstado(EstadoTurno $estado): static
    {
        $this->estado = $estado;

        return $this;
    }

    public function isActivo(): bool
    {
        // Un turno está activo si su estado es ABIERTO
        return $this->estado === EstadoTurno::ABIERTO;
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

    /**
     * @return Collection<int, MovimientoCaja>
     */
    public function getMovimientosCaja(): Collection
    {
        return $this->movimientosCaja;
    }

    public function addMovimientosCaja(MovimientoCaja $movimientosCaja): static
    {
        if (!$this->movimientosCaja->contains($movimientosCaja)) {
            $this->movimientosCaja->add($movimientosCaja);
            $movimientosCaja->setTurno($this);
        }

        return $this;
    }

    public function removeMovimientosCaja(MovimientoCaja $movimientosCaja): static
    {
        if ($this->movimientosCaja->removeElement($movimientosCaja)) {
            // set the owning side to null (unless already changed)
            if ($movimientosCaja->getTurno() === $this) {
                $movimientosCaja->setTurno(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, Venta>
     */
    public function getVentas(): Collection
    {
        return $this->ventas;
    }

    public function addVenta(Venta $venta): static
    {
        if (!$this->ventas->contains($venta)) {
            $this->ventas->add($venta);
            $venta->setTurno($this);
        }

        return $this;
    }

    public function removeVenta(Venta $venta): static
    {
        if ($this->ventas->removeElement($venta)) {
            // set the owning side to null (unless already changed)
            if ($venta->getTurno() === $this) {
                $venta->setTurno(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, Stock>
     */
    public function getMovimientoStock(): Collection
    {
        return $this->movimientoStock;
    }

    public function addMovimientoStock(Stock $movimientoStock): static
    {
        if (!$this->movimientoStock->contains($movimientoStock)) {
            $this->movimientoStock->add($movimientoStock);
            $movimientoStock->setTurno($this);
        }

        return $this;
    }

    public function removeMovimientoStock(Stock $movimientoStock): static
    {
        if ($this->movimientoStock->removeElement($movimientoStock)) {
            // set the owning side to null (unless already changed)
            if ($movimientoStock->getTurno() === $this) {
                $movimientoStock->setTurno(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, Gasto>
     */
    public function getGastos(): Collection
    {
        return $this->gastos;
    }

    public function addGasto(Gasto $gasto): static
    {
        if (!$this->gastos->contains($gasto)) {
            $this->gastos->add($gasto);
            $gasto->setTurno($this);
        }

        return $this;
    }

    public function removeGasto(Gasto $gasto): static
    {
        if ($this->gastos->removeElement($gasto)) {
            // set the owning side to null (unless already changed)
            if ($gasto->getTurno() === $this) {
                $gasto->setTurno(null);
            }
        }

        return $this;
    }

    public function getBalanceCaja(): ?BalanceCaja
    {
        return $this->balanceCaja;
    }

    public function setBalanceCaja(BalanceCaja $balanceCaja): static
    {
        // set the owning side of the relation if necessary
        if ($balanceCaja->getTurno() !== $this) {
            $balanceCaja->setTurno($this);
        }

        $this->balanceCaja = $balanceCaja;

        return $this;
    }
}
