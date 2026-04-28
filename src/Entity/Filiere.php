<?php

namespace App\Entity;

use App\Repository\FiliereRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: FiliereRepository::class)]
class Filiere
{

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: 'integer')]
    private ?int $id = null;

    #[ORM\Column(type: 'string', length: 255)]
    private string $nomStructure;

    #[ORM\Column(type: 'string', length: 255)]
    private string $typeStructure;

    #[ORM\Column(type: 'string', length: 255)]
    private string $typesProjet;

    #[ORM\Column(type: 'integer')]
    private int $volumeVehicule;

    #[ORM\Column(type: 'boolean')]
    private bool $manutention;

    #[ORM\Column(type: 'string', length: 255)]
    private string $adresse;

    #[ORM\Column(type: 'string', length: 255)]
    private string $nomContact;

    #[ORM\Column(type: 'string', length: 255)]
    private string $emailContact;

    #[ORM\Column(type: 'string', length: 20)]
    private string $telephoneContact;

    #[ORM\Column(type: 'string', length: 255, nullable: true)]
    private ?string $siteWeb = null;

    #[ORM\Column(type: 'string', length: 255, nullable: true)]
    private ?string $linkedin = null;

    #[ORM\Column(type: 'json')]
    private array $ressources = [];

    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $details = null;



    #[ORM\OneToOne(inversedBy: 'filiere', cascade: ['persist', 'remove'])]
    private ?User $user = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $validation = null;

 

    /**
     * @var Collection<int, Reservation>
     */
    #[ORM\OneToMany(targetEntity: Reservation::class, mappedBy: 'filiere')]
    private Collection $reservations;

    public function __construct()
    {
        $this->reservations = new ArrayCollection();
    }

    // Getters and Setters
    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNomStructure(): string
    {
        return $this->nomStructure;
    }

    public function setNomStructure(string $nomStructure): self
    {
        $this->nomStructure = $nomStructure;
        return $this;
    }

    public function getTypeStructure(): string
    {
        return $this->typeStructure;
    }

    public function setTypeStructure(string $typeStructure): self
    {
        $this->typeStructure = $typeStructure;
        return $this;
    }

    public function getTypesProjet(): string
    {
        return $this->typesProjet;
    }

    public function setTypesProjet(string $typesProjet): self
    {
        $this->typesProjet = $typesProjet;
        return $this;
    }

    public function getVolumeVehicule(): int
    {
        return $this->volumeVehicule;
    }

    public function setVolumeVehicule(int $volumeVehicule): self
    {
        $this->volumeVehicule = $volumeVehicule;
        return $this;
    }

    public function getManutention(): bool
    {
        return $this->manutention;
    }

    public function setManutention(bool $manutention): self
    {
        $this->manutention = $manutention;
        return $this;
    }

    public function getAdresse(): string
    {
        return $this->adresse;
    }

    public function setAdresse(string $adresse): self
    {
        $this->adresse = $adresse;
        return $this;
    }

    public function getNomContact(): string
    {
        return $this->nomContact;
    }

    public function setNomContact(string $nomContact): self
    {
        $this->nomContact = $nomContact;
        return $this;
    }

    public function getEmailContact(): string
    {
        return $this->emailContact;
    }

    public function setEmailContact(string $emailContact): self
    {
        $this->emailContact = $emailContact;
        return $this;
    }

    public function getTelephoneContact(): string
    {
        return $this->telephoneContact;
    }

    public function setTelephoneContact(string $telephoneContact): self
    {
        $this->telephoneContact = $telephoneContact;
        return $this;
    }

    public function getSiteWeb(): ?string
    {
        return $this->siteWeb;
    }

    public function setSiteWeb(?string $siteWeb): self
    {
        $this->siteWeb = $siteWeb;
        return $this;
    }

    public function getLinkedin(): ?string
    {
        return $this->linkedin;
    }

    public function setLinkedin(?string $linkedin): self
    {
        $this->linkedin = $linkedin;
        return $this;
    }

    public function getRessources(): array
    {
        return $this->ressources;
    }

    public function setRessources(array $ressources): self
    {
        $this->ressources = $ressources;
        return $this;
    }

    public function getDetails(): ?string
    {
        return $this->details;
    }

    public function setDetails(?string $details): self
    {
        $this->details = $details;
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

    public function getValidation(): ?string
    {
        return $this->validation;
    }

    public function setValidation(?string $validation): static
    {
        $this->validation = $validation;

        return $this;
    }

 

  

    /**
     * @return Collection<int, Reservation>
     */
    public function getReservations(): Collection
    {
        return $this->reservations;
    }

    public function addReservation(Reservation $reservation): static
    {
        if (!$this->reservations->contains($reservation)) {
            $this->reservations->add($reservation);
            $reservation->setFiliere($this);
        }

        return $this;
    }

    public function removeReservation(Reservation $reservation): static
    {
        if ($this->reservations->removeElement($reservation)) {
            // set the owning side to null (unless already changed)
            if ($reservation->getFiliere() === $this) {
                $reservation->setFiliere(null);
            }
        }

        return $this;
    }
       public function __toString(): string
    {
        return $this->nom ?? '';
    }
}
