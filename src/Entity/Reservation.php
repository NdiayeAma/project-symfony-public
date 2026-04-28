<?php

namespace App\Entity;

use App\Repository\ReservationRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ReservationRepository::class)]
class Reservation
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(inversedBy: 'reservations')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Filiere $filiere = null;

    #[ORM\ManyToOne(inversedBy: 'reservations')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Inventaire $inventaire = null;

    #[ORM\Column]
    private ?int $quantiteReservee = null;

    #[ORM\Column(type: Types::DATE_MUTABLE)]
    private ?\DateTimeInterface $dateDebut = null;

    #[ORM\Column(type: Types::DATE_MUTABLE)]
    private ?\DateTimeInterface $dateFin = null;
    
    #[ORM\Column(length: 255, nullable: true)]
    private ?string $statut = null;

   #[ORM\Column(length: 255, nullable: true)]
    private ?string $token = null;

    #[ORM\Column(type: Types::DATE_MUTABLE, nullable: true)]
    private ?\DateTimeInterface $datecollecte = null;

    #[ORM\Column(type: Types::ARRAY, nullable: true)]
    private ?array $prestationsLogistiques = [];

    #[ORM\Column(type: Types::DATE_MUTABLE, nullable: true)]
    private ?\DateTimeInterface $dateRetrait = null;

    #[ORM\Column(length: 10, nullable: true)]
    private ?string $heureRetrait = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $lieuRetrait = null;

    #[ORM\Column(length: 50, nullable: true)]
    private ?string $statutRetrait = null;
    
    public function getId(): ?int
    {
        return $this->id;
    }

    public function getFiliere(): ?Filiere
    {
        return $this->filiere;
    }

    public function setFiliere(?Filiere $filiere): static
    {
        $this->filiere = $filiere;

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

    public function getQuantiteReservee(): ?int
    {
        return $this->quantiteReservee;
    }

    public function setQuantiteReservee(int $quantiteReservee): static
    {
        $this->quantiteReservee = $quantiteReservee;

        return $this;
    }

    public function getDateDebut(): ?\DateTimeInterface
    {
        return $this->dateDebut;
    }

    public function setDateDebut(\DateTimeInterface $dateDebut): static
    {
        $this->dateDebut = $dateDebut;

        return $this;
    }

    public function getDateFin(): ?\DateTimeInterface
    {
        return $this->dateFin;
    }

    public function setDateFin(\DateTimeInterface $dateFin): static
    {
        $this->dateFin = $dateFin;

        return $this;
    }
     public function getStatut(): ?string
    {
        return $this->statut;
    }

    public function setStatut(?string $statut): static
    {
        $this->statut = $statut;

        return $this;
    }
      public function getToken(): ?string
    {
        return $this->token;
    }

    public function setToken(?string $token): static
    {
        $this->token = $token;

        return $this;
    }

    public function getDatecollecte(): ?\DateTimeInterface
    {
        return $this->datecollecte;
    }

    public function setDatecollecte(?\DateTimeInterface $datecollecte): static
    {
        $this->datecollecte = $datecollecte;

        return $this;
    }

    public function getPrestationsLogistiques(): ?array
    {
        return $this->prestationsLogistiques;
    }

    public function setPrestationsLogistiques(?array $prestationsLogistiques): static
    {
        $this->prestationsLogistiques = $prestationsLogistiques;
        return $this;
    }

    public function addPrestationLogistique(string $type, string $nom): static
    {
        if (!in_array($type, $this->prestationsLogistiques ?? [])) {
            $this->prestationsLogistiques[] = $type;
        }
        return $this;
    }

    public function hasPrestation(string $type): bool
    {
        return in_array($type, $this->prestationsLogistiques ?? []);
    }

    public function getPrestationsActives(): array
    {
        return $this->prestationsLogistiques ?? [];
    }

    public function getPrestationsNoms(): array
    {
        $prestationsNoms = [
            'chariot_elevateur' => 'Aide au chargement avec chariot élévateur',
            'manutention' => 'Aide au chargement manutention',
            'livraison_idf' => 'Livraison Île de France'
        ];
        
        $noms = [];
        foreach ($this->prestationsLogistiques ?? [] as $type) {
            if (isset($prestationsNoms[$type])) {
                $noms[] = $prestationsNoms[$type];
            }
        }
        return $noms;
    }

    public function getDateRetrait(): ?\DateTimeInterface
    {
        return $this->dateRetrait;
    }

    public function setDateRetrait(?\DateTimeInterface $dateRetrait): static
    {
        $this->dateRetrait = $dateRetrait;
        return $this;
    }

    public function getHeureRetrait(): ?string
    {
        return $this->heureRetrait;
    }

    public function setHeureRetrait(?string $heureRetrait): static
    {
        $this->heureRetrait = $heureRetrait;
        return $this;
    }

    public function getLieuRetrait(): ?string
    {
        return $this->lieuRetrait;
    }

    public function setLieuRetrait(?string $lieuRetrait): static
    {
        $this->lieuRetrait = $lieuRetrait;
        return $this;
    }

    public function getStatutRetrait(): ?string
    {
        return $this->statutRetrait;
    }

    public function setStatutRetrait(?string $statutRetrait): static
    {
        $this->statutRetrait = $statutRetrait;
        return $this;
    }
}

