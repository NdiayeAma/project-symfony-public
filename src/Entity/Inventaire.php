<?php

namespace App\Entity;

use App\Repository\InventaireRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: InventaireRepository::class)]
class Inventaire
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    #[ORM\Column(type: 'float', nullable: true)]
    private $longueur;

    #[ORM\Column(type: 'float', nullable: true)]
    private $largeur;

    #[ORM\Column(type: 'float', nullable: true)]
    private $hauteur;

    /**
     * @return mixed
     */
    public function getLongueur()
    {
        return $this->longueur;
    }

    /**
     * @param mixed $longueur
     */
    public function setLongueur($longueur): void
    {
        $this->longueur = $longueur;
    }

    /**
     * @return mixed
     */
    public function getLargeur()
    {
        return $this->largeur;
    }

    /**
     * @param mixed $largeur
     */
    public function setLargeur($largeur): void
    {
        $this->largeur = $largeur;
    }

    /**
     * @return mixed
     */
    public function getHauteur()
    {
        return $this->hauteur;
    }

    /**
     * @param mixed $hauteur
     */
    public function setHauteur($hauteur): void
    {
        $this->hauteur = $hauteur;
    }

    /**
     * @return mixed
     */
    public function getDiametre()
    {
        return $this->diametre;
    }

    /**
     * @param mixed $diametre
     */
    public function setDiametre($diametre): void
    {
        $this->diametre = $diametre;
    }

    /**
     * @return mixed
     */
    public function getUniteDiametre()
    {
        return $this->uniteDiametre;
    }

    /**
     * @param mixed $uniteDiametre
     */
    public function setUniteDiametre($uniteDiametre): void
    {
        $this->uniteDiametre = $uniteDiametre;
    }

    /**
     * @return mixed
     */
    public function getMateriaux()
    {
        return $this->materiaux;
    }

    /**
     * @param mixed $materiaux
     */
    public function setMateriaux($materiaux): void
    {
        $this->materiaux = $materiaux;
    }

    /**
     * @return mixed
     */
    public function getColor1()
    {
        return $this->color1;
    }

    /**
     * @param mixed $color1
     */
    public function setColor1($color1): void
    {
        $this->color1 = $color1;
    }

    /**
     * @return mixed
     */
    public function getMarque()
    {
        return $this->marque;
    }

    /**
     * @param mixed $marque
     */
    public function setMarque($marque): void
    {
        $this->marque = $marque;
    }



    /**
     * @return mixed
     */
    public function getEtat()
    {
        return $this->etat;
    }

    /**
     * @param mixed $etat
     */
    public function setEtat($etat): void
    {
        $this->etat = $etat;
    }

    /**
     * @return mixed
     */
    public function getDescription()
    {
        return $this->description;
    }

    /**
     * @param mixed $description
     */
    public function setDescription($description): void
    {
        $this->description = $description;
    }


    /**
     * @return mixed
     */
    public function getConditionnement()
    {
        return $this->conditionnement;
    }

    /**
     * @param mixed $conditionnement
     */
    public function setConditionnement($conditionnement): void
    {
        $this->conditionnement = $conditionnement;
    }

    /**
     * @return mixed
     */
    public function getRisquesPrecautions()
    {
        return $this->risquesPrecautions;
    }

    /**
     * @param mixed $risquesPrecautions
     */
    public function setRisquesPrecautions($risquesPrecautions): void
    {
        $this->risquesPrecautions = $risquesPrecautions;
    }

    /**
     * @return mixed
     */
    public function getEtape()
    {
        return $this->etape;
    }

    /**
     * @param mixed $etape
     */
    public function setEtape($etape): void
    {
        $this->etape = $etape;
    }

    /**
     * @return mixed
     */
    public function getQuantite()
    {
        return $this->quantite;
    }

    /**
     * @param mixed $quantite
     */
    public function setQuantite($quantite): void
    {
        $this->quantite = $quantite;
    }

    /**
     * @return mixed
     */
    public function getUniteQuantite()
    {
        return $this->uniteQuantite;
    }

    /**
     * @param mixed $uniteQuantite
     */
    public function setUniteQuantite($uniteQuantite): void
    {
        $this->uniteQuantite = $uniteQuantite;
    }

    /**
     * @return mixed
     */
    public function getActions()
    {
        return $this->actions;
    }

    /**
     * @param mixed $actions
     */
    public function setActions($actions): void
    {
        $this->actions = $actions;
    }



    /**
     * @return mixed
     */
    public function getLocalisation()
    {
        return $this->localisation;
    }

    /**
     * @param mixed $localisation
     */
    public function setLocalisation($localisation): void
    {
        $this->localisation = $localisation;
    }

    #[ORM\Column(type: 'float', nullable: true)]
    private $diametre;

    #[ORM\Column(type: 'string', length: 50, nullable: true)]
    private $uniteDiametre;

    #[ORM\Column(type: 'string', length: 255, nullable: true)]
    private $materiaux;

    #[ORM\Column(type: 'string', length: 7)]
    private $color1;

    #[ORM\Column(type: 'string', length: 255,nullable: true)]
    private $marque;



    #[ORM\Column(type: 'string', length: 50)]
    private $etat;

    #[ORM\Column(type: 'text',nullable: true)]
    private $description;


    #[ORM\Column(type: 'text', nullable: true)]
    private $conditionnement;

    #[ORM\Column(type: 'text', nullable: true)]
    private $risquesPrecautions;

    #[ORM\Column(type: 'string', length: 50)]
    private $etape;

    #[ORM\Column(type: 'float')]
    private $quantite;

    #[ORM\Column(type: 'string', length: 50)]
    private $uniteQuantite;

    #[ORM\Column(type: 'string', length: 50, nullable: true)]
    private $actions;



    #[ORM\Column(type: 'string', length: 255)]
    private $localisation;

    /**
     * @var Collection<int, Photosarchives>
     */
    #[ORM\OneToMany(targetEntity: Photosarchives::class, mappedBy: 'inventaire',cascade: ['remove'])]
    private Collection $image;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $visuel = null;

  

    #[ORM\Column]
    private array $lesvisuels = [];

    #[ORM\ManyToOne(inversedBy: 'inventaires')]
    private ?Site $site = null;

    #[ORM\ManyToOne(inversedBy: 'inventaires')]
    private ?Evenement $Provenance = null;

    #[ORM\Column(nullable: true)]
    private ?float $poids = null;

    #[ORM\Column(nullable: true)]
    private ?int $quantiteReservee = null;

    #[ORM\Column(type: Types::DATE_MUTABLE, nullable: true)]
    private ?\DateTimeInterface $dateDebutReservation = null;

    #[ORM\Column(type: Types::DATE_MUTABLE, nullable: true)]
    private ?\DateTimeInterface $dateFinReservation = null;

    /**
     * @var Collection<int, Reservation>
     */
    #[ORM\OneToMany(targetEntity: Reservation::class, mappedBy: 'inventaire')]
    private Collection $reservations;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $designation = null;

    /**
     * @var Collection<int, Panier>
     */
    #[ORM\ManyToMany(targetEntity: Panier::class, mappedBy: 'elements')]
    private Collection $paniers;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $categorie = null;

    public function __construct()
    {
        $this->image = new ArrayCollection();
        $this->reservations = new ArrayCollection();
        $this->paniers = new ArrayCollection();
    }

    /**
     * @return Collection<int, Photosarchives>
     */
    public function getImage(): Collection
    {
        return $this->image;
    }

    public function addImage(Photosarchives $image): static
    {
        if (!$this->image->contains($image)) {
            $this->image->add($image);
            $image->setInventaire($this);
        }

        return $this;
    }

    public function removeImage(Photosarchives $image): static
    {
        if ($this->image->removeElement($image)) {
            // set the owning side to null (unless already changed)
            if ($image->getInventaire() === $this) {
                $image->setInventaire(null);
            }
        }

        return $this;
    }

    public function getVisuel(): ?string
    {
        return $this->visuel;
    }

    public function setVisuel(?string $visuel): static
    {
        $this->visuel = $visuel;

        return $this;
    }


  

    public function getLesvisuels(): array
    {
        return $this->lesvisuels;
    }

    public function setLesvisuels(array $lesvisuels): static
    {
        $this->lesvisuels = $lesvisuels;

        return $this;
    }

    public function getSite(): ?Site
    {
        return $this->site;
    }

    public function setSite(?Site $site): static
    {
        $this->site = $site;

        return $this;
    }

    public function getProvenance(): ?Evenement
    {
        return $this->Provenance;
    }

    public function setProvenance(?Evenement $Provenance): static
    {
        $this->Provenance = $Provenance;

        return $this;
    }

    public function getPoids(): ?float
    {
        return $this->poids;
    }

    public function setPoids(?float $poids): static
    {
        $this->poids = $poids;

        return $this;
    }

    public function getQuantiteReservee(): ?int
    {
        return $this->quantiteReservee;
    }

    public function setQuantiteReservee(?int $quantiteReservee): static
    {
        $this->quantiteReservee = $quantiteReservee;

        return $this;
    }

    public function getDateDebutReservation(): ?\DateTimeInterface
    {
        return $this->dateDebutReservation;
    }

    public function setDateDebutReservation(?\DateTimeInterface $dateDebutReservation): static
    {
        $this->dateDebutReservation = $dateDebutReservation;

        return $this;
    }

    public function getDateFinReservation(): ?\DateTimeInterface
    {
        return $this->dateFinReservation;
    }

    public function setDateFinReservation(?\DateTimeInterface $dateFinReservation): static
    {
        $this->dateFinReservation = $dateFinReservation;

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
            $reservation->setInventaire($this);
        }

        return $this;
    }

    public function removeReservation(Reservation $reservation): static
    {
        if ($this->reservations->removeElement($reservation)) {
            // set the owning side to null (unless already changed)
            if ($reservation->getInventaire() === $this) {
                $reservation->setInventaire(null);
            }
        }

        return $this;
    }

    public function getDesignation(): ?string
    {
        return $this->designation;
    }

    public function setDesignation(?string $designation): static
    {
        $this->designation = $designation;

        return $this;
    }
  /**
     * @return Collection<int, Panier>
     */
    public function getPaniers(): Collection
    {
        return $this->paniers;
    }

    public function addPanier(Panier $panier): static
    {
        if (!$this->paniers->contains($panier)) {
            $this->paniers->add($panier);
            $panier->addElement($this);
        }

        return $this;
    }

    public function removePanier(Panier $panier): static
    {
        if ($this->paniers->removeElement($panier)) {
            $panier->removeElement($this);
        }

        return $this;
    }

    public function getCategorie(): ?string
    {
        return $this->categorie;
    }

    public function setCategorie(?string $categorie): static
    {
        $this->categorie = $categorie;

        return $this;
    }
}
