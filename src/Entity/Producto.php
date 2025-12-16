<?php

namespace App\Entity;

use App\Repository\ProductoRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ProductoRepository::class)]
class Producto
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 150)]
    private ?string $nombre = null;

    #[ORM\Column(length: 20)]
    private ?string $codigoBP = null;

    #[ORM\Column]
    private ?int $cantidadStock = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 10, scale: 2)]
    private ?string $precioVentaPublico = null;

    #[ORM\ManyToOne(inversedBy: 'productos')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Categoria $categoria = null;

    /**
     * @var Collection<int, Stock>
     */
    #[ORM\OneToMany(targetEntity: Stock::class, mappedBy: 'producto')]
    private Collection $movimientoStock;

    public function __construct()
    {
        $this->movimientoStock = new ArrayCollection();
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

    public function getCodigoBP(): ?string
    {
        return $this->codigoBP;
    }

    public function setCodigoBP(string $codigoBP): static
    {
        $this->codigoBP = $codigoBP;

        return $this;
    }

    public function getCantidadStock(): ?int
    {
        return $this->cantidadStock;
    }

    public function setCantidadStock(int $cantidadStock): static
    {
        $this->cantidadStock = $cantidadStock;

        return $this;
    }

    public function getPrecioVentaPublico(): ?string
    {
        return $this->precioVentaPublico;
    }

    public function setPrecioVentaPublico(string $precioVentaPublico): static
    {
        $this->precioVentaPublico = $precioVentaPublico;

        return $this;
    }

    public function getCategoria(): ?Categoria
    {
        return $this->categoria;
    }

    public function setCategoria(?Categoria $categoria): static
    {
        $this->categoria = $categoria;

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
            $movimientoStock->setProducto($this);
        }

        return $this;
    }

    public function removeMovimientoStock(Stock $movimientoStock): static
    {
        if ($this->movimientoStock->removeElement($movimientoStock)) {
            // set the owning side to null (unless already changed)
            if ($movimientoStock->getProducto() === $this) {
                $movimientoStock->setProducto(null);
            }
        }

        return $this;
    }
}
