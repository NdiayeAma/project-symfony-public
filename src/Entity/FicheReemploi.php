<?php

namespace App\Entity;

use App\Repository\FicheReemploiRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;

#[ORM\Entity(repositoryClass: FicheReemploiRepository::class)]
class FicheReemploi
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(inversedBy: 'ficheReemplois')]
    private ?Donation $donation = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $phase = null;

    #[ORM\Column(type: Types::DATE_MUTABLE, nullable: true)]
    private ?\DateTimeInterface $dateRdv = null;

    #[ORM\Column(nullable: true)]
    private ?bool $donBois = null;

    #[ORM\Column(type: Types::ARRAY, nullable: true)]
    private ?array $typeBois = null;

    #[ORM\Column(type: Types::ARRAY, nullable: true)]
    private ?array $formatBois = null;

    #[ORM\Column(type: Types::ARRAY, nullable: true)]
    private ?array $volumeBois = null;

    #[ORM\Column(type: Types::ARRAY, nullable: true)]
    private ?array $poidsBois = null;

    #[ORM\Column(type: Types::ARRAY, nullable: true)]
    private ?array $nombrePanneauxBois = null;

    #[ORM\Column(type: Types::ARRAY, nullable: true)]
    private ?array $typeMateriaux = null;

    #[ORM\Column(type: Types::ARRAY, nullable: true)]
    private ?array $formatMateriaux = null;

    #[ORM\Column(type: Types::ARRAY, nullable: true)]
    private ?array $volumeMateriaux = null;

    #[ORM\Column(type: Types::ARRAY, nullable: true)]
    private ?array $poidsMateriaux = null;

    #[ORM\Column(type: Types::ARRAY, nullable: true)]
    private ?array $nombrePanneauxMateriaux = null;

    #[ORM\Column(type: Types::ARRAY, nullable: true)]
    private ?array $nombrePaletteBois = null;

    #[ORM\Column(type: Types::ARRAY, nullable: true)]
    private ?array $ficheTechniqueBois = null;

    #[ORM\Column(type: Types::ARRAY, nullable: true)]
    private ?array $ficheTechniqueMateriaux = null;

    #[ORM\Column(type: Types::ARRAY, nullable: true)]
    private ?array $nombrePaletteMateriaux = null;

    #[ORM\Column(nullable: true)]
    private ?bool $confirmation = null;

    #[ORM\Column(nullable: true)]
    private ?bool $reception = null;

    public function __construct()
    {
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getPhase(): ?string
    {
        return $this->phase;
    }

    public function setPhase(string $phase): static
    {
        $this->phase = $phase;

        return $this;
    }

    public function getDateRdv(): ?\DateTimeInterface
    {
        return $this->dateRdv;
    }

    public function setDateRdv(?\DateTimeInterface $dateRdv): static
    {
        $this->dateRdv = $dateRdv;

        return $this;
    }

    public function isDonBois(): ?bool
    {
        return $this->donBois;
    }

    public function setDonBois(bool $donBois): static
    {
        $this->donBois = $donBois;

        return $this;
    }

    public function getTypeBois(): ?array
    {
        return $this->typeBois;
    }

    public function setTypeBois(?array $typeBois): static
    {
        $this->typeBois = $typeBois;

        return $this;
    }

    public function getFormatBois(): ?array
    {
        return $this->formatBois;
    }

    public function setFormatBois(?array $formatBois): static
    {
        $this->formatBois = $formatBois;

        return $this;
    }

    public function getVolumeBois(): ?array
    {
        return $this->volumeBois;
    }

    public function setVolumeBois(?array $volumeBois): static
    {
        $this->volumeBois = $volumeBois;

        return $this;
    }

    public function getPoidsBois(): ?array
    {
        return $this->poidsBois;
    }

    public function setPoidsBois(?array $poidsBois): static
    {
        $this->poidsBois = $poidsBois;

        return $this;
    }

    public function getNombrePanneauxBois(): ?array
    {
        return $this->nombrePanneauxBois;
    }

    public function setNombrePanneauxBois(?array $nombrePanneauxBois): static
    {
        $this->nombrePanneauxBois = $nombrePanneauxBois;

        return $this;
    }

    public function getTypeMateriaux(): ?array
    {
        return $this->typeMateriaux;
    }

    public function setTypeMateriaux(?array $typeMateriaux): static
    {
        $this->typeMateriaux = $typeMateriaux;

        return $this;
    }

    public function getFormatMateriaux(): ?array
    {
        return $this->formatMateriaux;
    }

    public function setFormatMateriaux(?array $formatMateriaux): static
    {
        $this->formatMateriaux = $formatMateriaux;

        return $this;
    }

    public function getVolumeMateriaux(): ?array
    {
        return $this->volumeMateriaux;
    }

    public function setVolumeMateriaux(?array $volumeMateriaux): static
    {
        $this->volumeMateriaux = $volumeMateriaux;

        return $this;
    }

    public function getPoidsMateriaux(): ?array
    {
        return $this->poidsMateriaux;
    }

    public function setPoidsMateriaux(?array $poidsMateriaux): static
    {
        $this->poidsMateriaux = $poidsMateriaux;

        return $this;
    }

    public function getNombrePanneauxMateriaux(): ?array
    {
        return $this->nombrePanneauxMateriaux;
    }

    public function setNombrePanneauxMateriaux(?array $nombrePanneauxMateriaux): static
    {
        $this->nombrePanneauxMateriaux = $nombrePanneauxMateriaux;

        return $this;
    }

    public function getNombrePaletteBois(): ?array
    {
        return $this->nombrePaletteBois;
    }

    public function setNombrePaletteBois(?array $nombrePaletteBois): static
    {
        $this->nombrePaletteBois = $nombrePaletteBois;

        return $this;
    }

    public function getFicheTechniqueBois(): ?array
    {
        return $this->ficheTechniqueBois;
    }

    public function setFicheTechniqueBois(?array $ficheTechniqueBois): static
    {
        $this->ficheTechniqueBois = $ficheTechniqueBois;

        return $this;
    }

    public function getFicheTechniqueMateriaux(): ?array
    {
        return $this->ficheTechniqueMateriaux;
    }

    public function setFicheTechniqueMateriaux(?array $ficheTechniqueMateriaux): static
    {
        $this->ficheTechniqueMateriaux = $ficheTechniqueMateriaux;

        return $this;
    }

    public function getNombrePaletteMateriaux(): ?array
    {
        return $this->nombrePaletteMateriaux;
    }

    public function setNombrePaletteMateriaux(?array $nombrePaletteMateriaux): static
    {
        $this->nombrePaletteMateriaux = $nombrePaletteMateriaux;

        return $this;
    }

    public function isConfirmation(): ?bool
    {
        return $this->confirmation;
    }

    public function setConfirmation(bool $confirmation): static
    {
        $this->confirmation = $confirmation;

        return $this;
    }

    public function isReception(): ?bool
    {
        return $this->reception;
    }

    public function setReception(bool $reception): static
    {
        $this->reception = $reception;

        return $this;
    }

    public function getDonation(): ?Donation
    {
        return $this->donation;
    }

    public function setDonation(?Donation $donation): static
    {
        $this->donation = $donation;

        return $this;
    }
}
