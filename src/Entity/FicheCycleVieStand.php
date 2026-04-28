<?php

namespace App\Entity;

use App\Repository\FicheCycleVieStandRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: FicheCycleVieStandRepository::class)]
class FicheCycleVieStand
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(inversedBy: 'fichesCycleVie')]
    private ?InfosStand $stand = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $contactBuilderEntreprise = null;

    #[ORM\Column(type: Types::INTEGER, nullable: true)]
    private ?int $anneePremiereUtilisation = null;

    #[ORM\Column(type: Types::INTEGER, nullable: true)]
    private ?int $nombreMontages = null;

    #[ORM\Column(type: Types::INTEGER, nullable: true)]
    private ?int $utilisationsPrevueRestantes = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $finDeViePrevue = null;

    #[ORM\Column(type: Types::INTEGER, nullable: true)]
    private ?int $utilisationsMoyennesStandsFabriques = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $exigencesExposantsFinDeVie = null;

    #[ORM\Column(type: Types::DATETIME_MUTABLE, nullable: true)]
    private ?\DateTimeInterface $dateCreation = null;

    public function __construct()
    {
        $this->dateCreation = new \DateTime();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getStand(): ?InfosStand
    {
        return $this->stand;
    }

    public function setStand(?InfosStand $stand): static
    {
        $this->stand = $stand;

        return $this;
    }

    public function getContactBuilderEntreprise(): ?string
    {
        return $this->contactBuilderEntreprise;
    }

    public function setContactBuilderEntreprise(?string $contactBuilderEntreprise): static
    {
        $this->contactBuilderEntreprise = $contactBuilderEntreprise;

        return $this;
    }

    public function getAnneePremiereUtilisation(): ?int
    {
        return $this->anneePremiereUtilisation;
    }

    public function setAnneePremiereUtilisation(?int $anneePremiereUtilisation): static
    {
        $this->anneePremiereUtilisation = $anneePremiereUtilisation;

        return $this;
    }

    public function getNombreMontages(): ?int
    {
        return $this->nombreMontages;
    }

    public function setNombreMontages(?int $nombreMontages): static
    {
        $this->nombreMontages = $nombreMontages;

        return $this;
    }

    public function getUtilisationsPrevueRestantes(): ?int
    {
        return $this->utilisationsPrevueRestantes;
    }

    public function setUtilisationsPrevueRestantes(?int $utilisationsPrevueRestantes): static
    {
        $this->utilisationsPrevueRestantes = $utilisationsPrevueRestantes;

        return $this;
    }

    public function getFinDeViePrevue(): ?string
    {
        return $this->finDeViePrevue;
    }

    public function setFinDeViePrevue(?string $finDeViePrevue): static
    {
        $this->finDeViePrevue = $finDeViePrevue;

        return $this;
    }

    public function getUtilisationsMoyennesStandsFabriques(): ?int
    {
        return $this->utilisationsMoyennesStandsFabriques;
    }

    public function setUtilisationsMoyennesStandsFabriques(?int $utilisationsMoyennesStandsFabriques): static
    {
        $this->utilisationsMoyennesStandsFabriques = $utilisationsMoyennesStandsFabriques;

        return $this;
    }

    public function getExigencesExposantsFinDeVie(): ?string
    {
        return $this->exigencesExposantsFinDeVie;
    }

    public function setExigencesExposantsFinDeVie(?string $exigencesExposantsFinDeVie): static
    {
        $this->exigencesExposantsFinDeVie = $exigencesExposantsFinDeVie;

        return $this;
    }

    public function getDateCreation(): ?\DateTimeInterface
    {
        return $this->dateCreation;
    }

    public function setDateCreation(?\DateTimeInterface $dateCreation): static
    {
        $this->dateCreation = $dateCreation;

        return $this;
    }
}

