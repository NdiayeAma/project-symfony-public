<?php

namespace App\Entity;

use App\Repository\PanierRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: PanierRepository::class)]
class Panier
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    /**
     * @var Collection<int, Inventaire>
     */
    #[ORM\ManyToMany(targetEntity: Inventaire::class, inversedBy: 'paniers')]
    private Collection $elements;

    #[ORM\OneToOne(cascade: ['persist', 'remove'])]
    private ?User $proprietaire = null;
    #[ORM\Column(type: 'json', nullable: true)]
    private ?array $quantites = [];


    public function __construct()
    {
        $this->elements = new ArrayCollection();
    }
    public function getQuantites(): ?array
    {
        return $this->quantites;
    }

    public function setQuantites(?array $quantites): self
    {
        $this->quantites = $quantites;
        return $this;
    }

    public function getQuantiteForElement(int $inventaireId): int
    {
        return $this->quantites[$inventaireId] ?? 1;  // 1 par défaut
    }

    public function setQuantiteForElement(int $inventaireId, int $quantite): self
    {
        $this->quantites[$inventaireId] = $quantite;
        return $this;
    }
    public function getId(): ?int
    {
        return $this->id;
    }

    /**
     * @return Collection<int, Inventaire>
     */
    public function getElements(): Collection
    {
        return $this->elements;
    }

    public function addElement(Inventaire $element): static
    {
        if (!$this->elements->contains($element)) {
            $this->elements->add($element);
        }

        return $this;
    }
    public function removeQuantiteForElement(int $inventaireId): self
    {
        if (isset($this->quantites[$inventaireId])) {
            unset($this->quantites[$inventaireId]);
        }
        return $this;
    }
    public function removeElement(Inventaire $element): static
    {
        $this->elements->removeElement($element);

        return $this;
    }

    public function getProprietaire(): ?User
    {
        return $this->proprietaire;
    }

    public function setProprietaire(?User $proprietaire): static
    {
        $this->proprietaire = $proprietaire;

        return $this;
    }
}
