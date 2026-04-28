<?php

namespace App\Entity;

use App\Repository\PhotosarchivesRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: PhotosarchivesRepository::class)]
class Photosarchives
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $nom = null;



    #[ORM\Column(type: Types::DATE_MUTABLE)]
    private ?\DateTimeInterface $dateupload = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $commentaire = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $titre = null;

    #[ORM\ManyToOne(inversedBy: 'image')]
    private ?Inventaire $inventaire = null;

    #[ORM\ManyToOne(inversedBy: 'image')]
    private ?Formulairemillenium $formulairemillenium = null;

    #[ORM\ManyToOne(inversedBy: 'photos')]
    private ?SuiviPhoto $suiviPhoto = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNom(): ?string
    {
        return $this->nom;
    }

    public function setNom(string $nom): static
    {
        $this->nom = $nom;

        return $this;
    }



    public function getDateupload(): ?\DateTimeInterface
    {
        return $this->dateupload;
    }

    public function setDateupload(\DateTimeInterface $dateupload): static
    {
        $this->dateupload = $dateupload;

        return $this;
    }

    public function __toString(): string
    {
        return $this->nom;
    }

    public function getCommentaire(): ?string
    {
        return $this->commentaire;
    }

    public function setCommentaire(?string $commentaire): static
    {
        $this->commentaire = $commentaire;

        return $this;
    }

    public function getTitre(): ?string
    {
        return $this->titre;
    }

    public function setTitre(?string $titre): static
    {
        $this->titre = $titre;

        return $this;
    }

    public function getInventaire(): ?Inventaire
    {
        return $this->inventaire;
    }

    public function setInventaire(?Inventaire $inventaire): static
    {
        $this->inventaire = $inventaire;

        return $this;
    }

    public function getFormulairemillenium(): ?Formulairemillenium
    {
        return $this->formulairemillenium;
    }

    public function setFormulairemillenium(?Formulairemillenium $formulairemillenium): static
    {
        $this->formulairemillenium = $formulairemillenium;

        return $this;
    }

    public function getSuiviPhoto(): ?SuiviPhoto
    {
        return $this->suiviPhoto;
    }

    public function setSuiviPhoto(?SuiviPhoto $suiviPhoto): static
    {
        $this->suiviPhoto = $suiviPhoto;

        return $this;
    }
}
