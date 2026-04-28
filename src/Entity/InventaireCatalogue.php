<?php

namespace App\Entity;

use App\Repository\InventaireCatalogueRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: InventaireCatalogueRepository::class)]
class InventaireCatalogue
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(inversedBy: 'inventaireCatalogues')]
    private ?Evenement $evenement = null;

    #[ORM\ManyToOne(inversedBy: 'inventaireCatalogues')]
    private ?Hall $hall = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $localisation = null;

    #[ORM\Column(length: 255)]
    private ?string $titre = null;

    #[ORM\Column( nullable: true)]
    private ?int $quantiteFin = null;

    #[ORM\Column( nullable: true)]
    private ?int $quantiteDebut = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getEvenement(): ?Evenement
    {
        return $this->evenement;
    }

    public function setEvenement(?Evenement $evenement): static
    {
        $this->evenement = $evenement;

        return $this;
    }

    public function getHall(): ?Hall
    {
        return $this->hall;
    }

    public function setHall(?Hall $hall): static
    {
        $this->hall = $hall;

        return $this;
    }

    public function getLocalisation(): ?string
    {
        return $this->localisation;
    }

    public function setLocalisation(?string $localisation): static
    {
        $this->localisation = $localisation;

        return $this;
    }

    public function getTitre(): ?string
    {
        return $this->titre;
    }

    public function setTitre(string $titre): static
    {
        $this->titre = $titre;

        return $this;
    }

    public function getQuantiteFin(): ?int
    {
        return $this->quantiteFin;
    }

    public function setQuantiteFin(int $quantiteFin): static
    {
        $this->quantiteFin = $quantiteFin;

        return $this;
    }

    public function getQuantiteDebut(): ?int
    {
        return $this->quantiteDebut;
    }

    public function setQuantiteDebut(int $quantiteDebut): static
    {
        $this->quantiteDebut = $quantiteDebut;

        return $this;
    }
}
