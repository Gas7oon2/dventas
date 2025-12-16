<?php

namespace App\Entity;

use App\Repository\UserRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;
use Symfony\Component\Security\Core\User\PasswordAuthenticatedUserInterface;
use Symfony\Component\Security\Core\User\UserInterface;

#[ORM\Entity(repositoryClass: UserRepository::class)]
#[ORM\UniqueConstraint(name: 'UNIQ_IDENTIFIER_EMAIL', fields: ['email'])]
#[UniqueEntity(fields: ['email'], message: 'There is already an account with this email')]
class User implements UserInterface, PasswordAuthenticatedUserInterface
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 180)]
    private ?string $email = null;

    /**
     * @var list<string> The user roles
     */
    #[ORM\Column]
    private array $roles = [];

    /**
     * @var string The hashed password
     */
    #[ORM\Column]
    private ?string $password = null;

    /**
     * @var Collection<int, Turno>
     */
    #[ORM\OneToMany(targetEntity: Turno::class, mappedBy: 'user')]
    private Collection $turnos;

    /**
     * @var Collection<int, MovimientoCaja>
     */
    #[ORM\OneToMany(targetEntity: MovimientoCaja::class, mappedBy: 'user')]
    private Collection $movimientosCaja;

    /**
     * @var Collection<int, Venta>
     */
    #[ORM\OneToMany(targetEntity: Venta::class, mappedBy: 'user')]
    private Collection $ventas;

    /**
     * @var Collection<int, Stock>
     */
    #[ORM\OneToMany(targetEntity: Stock::class, mappedBy: 'user')]
    private Collection $movimientoStock;

    /**
     * @var Collection<int, Gasto>
     */
    #[ORM\OneToMany(targetEntity: Gasto::class, mappedBy: 'user')]
    private Collection $gastos;

    /**
     * @var Collection<int, BalanceCaja>
     */
    #[ORM\OneToMany(targetEntity: BalanceCaja::class, mappedBy: 'user')]
    private Collection $balanceCaja;

    public function __construct()
    {
        $this->turnos = new ArrayCollection();
        $this->movimientosCaja = new ArrayCollection();
        $this->ventas = new ArrayCollection();
        $this->movimientoStock = new ArrayCollection();
        $this->gastos = new ArrayCollection();
        $this->balanceCaja = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getEmail(): ?string
    {
        return $this->email;
    }

    public function setEmail(string $email): static
    {
        $this->email = $email;

        return $this;
    }

    /**
     * A visual identifier that represents this user.
     *
     * @see UserInterface
     */
    public function getUserIdentifier(): string
    {
        return (string) $this->email;
    }

    /**
     * @see UserInterface
     */
    public function getRoles(): array
    {
        $roles = $this->roles;
        // guarantee every user at least has ROLE_USER
        $roles[] = 'ROLE_USER';

        return array_unique($roles);
    }

    /**
     * @param list<string> $roles
     */
    public function setRoles(array $roles): static
    {
        $this->roles = $roles;

        return $this;
    }

    /**
     * @see PasswordAuthenticatedUserInterface
     */
    public function getPassword(): ?string
    {
        return $this->password;
    }

    public function setPassword(string $password): static
    {
        $this->password = $password;

        return $this;
    }

    #[\Deprecated]
    public function eraseCredentials(): void
    {
        // @deprecated, to be removed when upgrading to Symfony 8
    }

    /**
     * @return Collection<int, Turno>
     */
    public function getTurnos(): Collection
    {
        return $this->turnos;
    }

    public function addTurno(Turno $turno): static
    {
        if (!$this->turnos->contains($turno)) {
            $this->turnos->add($turno);
            $turno->setUser($this);
        }

        return $this;
    }

    public function removeTurno(Turno $turno): static
    {
        if ($this->turnos->removeElement($turno)) {
            // set the owning side to null (unless already changed)
            if ($turno->getUser() === $this) {
                $turno->setUser(null);
            }
        }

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
            $movimientosCaja->setUser($this);
        }

        return $this;
    }

    public function removeMovimientosCaja(MovimientoCaja $movimientosCaja): static
    {
        if ($this->movimientosCaja->removeElement($movimientosCaja)) {
            // set the owning side to null (unless already changed)
            if ($movimientosCaja->getUser() === $this) {
                $movimientosCaja->setUser(null);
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
            $venta->setUser($this);
        }

        return $this;
    }

    public function removeVenta(Venta $venta): static
    {
        if ($this->ventas->removeElement($venta)) {
            // set the owning side to null (unless already changed)
            if ($venta->getUser() === $this) {
                $venta->setUser(null);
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
            $movimientoStock->setUser($this);
        }

        return $this;
    }

    public function removeMovimientoStock(Stock $movimientoStock): static
    {
        if ($this->movimientoStock->removeElement($movimientoStock)) {
            // set the owning side to null (unless already changed)
            if ($movimientoStock->getUser() === $this) {
                $movimientoStock->setUser(null);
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
            $gasto->setUser($this);
        }

        return $this;
    }

    public function removeGasto(Gasto $gasto): static
    {
        if ($this->gastos->removeElement($gasto)) {
            // set the owning side to null (unless already changed)
            if ($gasto->getUser() === $this) {
                $gasto->setUser(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, BalanceCaja>
     */
    public function getBalanceCaja(): Collection
    {
        return $this->balanceCaja;
    }

    public function addBalanceCaja(BalanceCaja $balanceCaja): static
    {
        if (!$this->balanceCaja->contains($balanceCaja)) {
            $this->balanceCaja->add($balanceCaja);
            $balanceCaja->setUser($this);
        }

        return $this;
    }

    public function removeBalanceCaja(BalanceCaja $balanceCaja): static
    {
        if ($this->balanceCaja->removeElement($balanceCaja)) {
            // set the owning side to null (unless already changed)
            if ($balanceCaja->getUser() === $this) {
                $balanceCaja->setUser(null);
            }
        }

        return $this;
    }
}
