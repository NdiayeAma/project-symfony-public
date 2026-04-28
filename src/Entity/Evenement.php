<?php

namespace App\Entity;

use App\Repository\EvenementRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: EvenementRepository::class)]
class Evenement
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $nom = null;

    #[ORM\Column(type: Types::DATE_MUTABLE)]
    private ?\DateTimeInterface $datedebut = null;

    #[ORM\Column(type: Types::DATE_MUTABLE)]
    private ?\DateTimeInterface $datefin = null;

    /**
     * @var Collection<int, Site>
     */
    #[ORM\ManyToMany(targetEntity: Site::class,cascade: ['persist'], inversedBy: 'evenements')]
    private Collection $sites;

    /**
     * @var Collection<int, Hall>
     */
    #[ORM\ManyToMany(targetEntity: Hall::class,cascade: ['persist'], inversedBy: 'evenements')]
    private Collection $leshalls;

    #[ORM\ManyToOne(inversedBy: 'evenements',cascade:['persist'])]
    private ?Client $leclient = null;

    #[ORM\Column(type: Types::DATE_MUTABLE, nullable: true)]
    private ?\DateTimeInterface $montageDebut = null;

    #[ORM\Column(type: Types::DATE_MUTABLE, nullable: true)]
    private ?\DateTimeInterface $montageFin = null;

    #[ORM\Column(type: Types::DATE_MUTABLE, nullable: true)]
    private ?\DateTimeInterface $exploitationDebut = null;

    #[ORM\Column(type: Types::DATE_MUTABLE, nullable: true)]
    private ?\DateTimeInterface $exploitationFin = null;

    #[ORM\Column(type: Types::DATE_MUTABLE, nullable: true)]
    private ?\DateTimeInterface $demontageDebut = null;

    #[ORM\Column(type: Types::DATE_MUTABLE, nullable: true)]
    private ?\DateTimeInterface $demontageFin = null;

    /**
     * @var Collection<int, Donation>
     */
    #[ORM\OneToMany(targetEntity: Donation::class, mappedBy: 'evenement')]
    private Collection $donations;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $lien = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $guideQrCode = null;

    /**
     * @var Collection<int, Inventaire>
     */
    #[ORM\OneToMany(targetEntity: Inventaire::class, mappedBy: 'Provenance')]
    private Collection $inventaires;

    #[ORM\OneToOne(cascade: ['persist', 'remove'])]
    private ?Photosarchives $logo = null;

    /**
     * @var Collection<int, Documents>
     */
    #[ORM\OneToMany(targetEntity: Documents::class, mappedBy: 'evenement')]
    private Collection $documents;

    /**
     * @var Collection<int, InfosStand>
     */
    #[ORM\OneToMany(targetEntity: InfosStand::class, mappedBy: 'evenement')]
    private Collection $infosStands;

    #[ORM\Column(nullable: true)]
    private ?bool $Reemploi = null;

    #[ORM\Column(nullable: true)]
    private ?bool $SuiviBiodechet = null;

    #[ORM\Column(nullable: true)]
    private ?bool $InventaireCtalogue = null;

    /**
     * @var Collection<int, Suivijournalierstand>
     */
    #[ORM\OneToMany(targetEntity: Suivijournalierstand::class, mappedBy: 'evenement')]
    private Collection $suivijournalierstands;

    /**
     * @var Collection<int, SuiviPhoto>
     */
    #[ORM\OneToMany(targetEntity: SuiviPhoto::class, mappedBy: 'evenement')]
    private Collection $suiviPhotos;

    /**
     * @var Collection<int, InventaireCatalogue>
     */
    #[ORM\OneToMany(targetEntity: InventaireCatalogue::class, mappedBy: 'evenement')]
    private Collection $inventaireCatalogues;


    public function __construct()
    {
        $this->sites = new ArrayCollection();
        $this->leshalls = new ArrayCollection();
        $this->donations = new ArrayCollection();
        $this->inventaires = new ArrayCollection();
        $this->documents = new ArrayCollection();
        $this->infosStands = new ArrayCollection();
        $this->suivijournalierstands = new ArrayCollection();
        $this->suiviPhotos = new ArrayCollection();
        $this->inventaireCatalogues = new ArrayCollection();
    }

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

    public function getDatedebut(): ?\DateTimeInterface
    {
        return $this->datedebut;
    }

    public function setDatedebut(\DateTimeInterface $datedebut): static
    {
        $this->datedebut = $datedebut;

        return $this;
    }

    public function getDatefin(): ?\DateTimeInterface
    {
        return $this->datefin;
    }

    public function setDatefin(\DateTimeInterface $datefin): static
    {
        $this->datefin = $datefin;

        return $this;
    }

    /**
     * @return Collection<int, Site>
     */
    public function getSites(): Collection
    {
        return $this->sites;
    }

    public function addSite(Site $site): static
    {
        if (!$this->sites->contains($site)) {
            $this->sites->add($site);
        }

        return $this;
    }

    public function removeSite(Site $site): static
    {
        $this->sites->removeElement($site);

        return $this;
    }

    /**
     * @return Collection<int, Hall>
     */
    public function getLeshalls(): Collection
    {
        return $this->leshalls;
    }

    public function addLeshall(Hall $leshall): static
    {
        if (!$this->leshalls->contains($leshall)) {
            $this->leshalls->add($leshall);
        }

        return $this;
    }

    public function removeLeshall(Hall $leshall): static
    {
        $this->leshalls->removeElement($leshall);

        return $this;
    }

    public function getLeclient(): ?Client
    {
        return $this->leclient;
    }

    public function setLeclient(?Client $leclient): static
    {
        $this->leclient = $leclient;

        return $this;
    }
    public function __toString(): string
    {
        return $this->nom ;
    }

    public function getMontageDebut(): ?\DateTimeInterface
    {
        return $this->montageDebut;
    }

    public function setMontageDebut(?\DateTimeInterface $montageDebut): static
    {
        $this->montageDebut = $montageDebut;

        return $this;
    }

    public function getMontageFin(): ?\DateTimeInterface
    {
        return $this->montageFin;
    }

    public function setMontageFin(?\DateTimeInterface $montageFin): static
    {
        $this->montageFin = $montageFin;

        return $this;
    }

    public function getExploitationDebut(): ?\DateTimeInterface
    {
        return $this->exploitationDebut;
    }

    public function setExploitationDebut(?\DateTimeInterface $exploitationDebut): static
    {
        $this->exploitationDebut = $exploitationDebut;

        return $this;
    }

    public function getExploitationFin(): ?\DateTimeInterface
    {
        return $this->exploitationFin;
    }

    public function setExploitationFin(?\DateTimeInterface $exploitationFin): static
    {
        $this->exploitationFin = $exploitationFin;

        return $this;
    }

    public function getDemontageDebut(): ?\DateTimeInterface
    {
        return $this->demontageDebut;
    }

    public function setDemontageDebut(?\DateTimeInterface $demontageDebut): static
    {
        $this->demontageDebut = $demontageDebut;

        return $this;
    }

    public function getDemontageFin(): ?\DateTimeInterface
    {
        return $this->demontageFin;
    }

    public function setDemontageFin(?\DateTimeInterface $demontageFin): static
    {
        $this->demontageFin = $demontageFin;

        return $this;
    }

    /**
     * @return Collection<int, Donation>
     */
    public function getDonations(): Collection
    {
        return $this->donations;
    }

    public function addDonation(Donation $donation): static
    {
        if (!$this->donations->contains($donation)) {
            $this->donations->add($donation);
            // L'événement est maintenant géré via stand->setEvenement()
            // Ne pas appeler setEvenement() car cette méthode n'existe plus dans Donation
        }

        return $this;
    }

    public function removeDonation(Donation $donation): static
    {
        if ($this->donations->removeElement($donation)) {
            // L'événement est maintenant géré via stand
            // Ne pas appeler setEvenement(null) car cette méthode n'existe plus
        }

        return $this;
    }

    public function getLien(): ?string
    {
        return $this->lien;
    }

    public function setLien(?string $lien): static
    {
        $this->lien = $lien;

        return $this;
    }

    public function getGuideQrCode(): ?string
    {
        return $this->guideQrCode;
    }

    public function setGuideQrCode(?string $guideQrCode): static
    {
        $this->guideQrCode = $guideQrCode;

        return $this;
    }

    /**
     * @return Collection<int, Inventaire>
     */
    public function getInventaires(): Collection
    {
        return $this->inventaires;
    }

    public function addInventaire(Inventaire $inventaire): static
    {
        if (!$this->inventaires->contains($inventaire)) {
            $this->inventaires->add($inventaire);
            $inventaire->setProvenance($this);
        }

        return $this;
    }

    public function removeInventaire(Inventaire $inventaire): static
    {
        if ($this->inventaires->removeElement($inventaire)) {
            // set the owning side to null (unless already changed)
            if ($inventaire->getProvenance() === $this) {
                $inventaire->setProvenance(null);
            }
        }

        return $this;
    }

    public function getLogo(): ?Photosarchives
    {
        return $this->logo;
    }

    public function setLogo(?Photosarchives $logo): static
    {
        $this->logo = $logo;

        return $this;
    }

    /**
     * @return Collection<int, Documents>
     */
    public function getDocuments(): Collection
    {
        return $this->documents;
    }

    public function addDocument(Documents $document): static
    {
        if (!$this->documents->contains($document)) {
            $this->documents->add($document);
            $document->setEvenement($this);
        }

        return $this;
    }

    public function removeDocument(Documents $document): static
    {
        if ($this->documents->removeElement($document)) {
            // set the owning side to null (unless already changed)
            if ($document->getEvenement() === $this) {
                $document->setEvenement(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, InfosStand>
     */
    public function getInfosStands(): Collection
    {
        return $this->infosStands;
    }

    public function addInfosStand(InfosStand $infosStand): static
    {
        if (!$this->infosStands->contains($infosStand)) {
            $this->infosStands->add($infosStand);
            $infosStand->setEvenement($this);
        }

        return $this;
    }

    public function removeInfosStand(InfosStand $infosStand): static
    {
        if ($this->infosStands->removeElement($infosStand)) {
            // set the owning side to null (unless already changed)
            if ($infosStand->getEvenement() === $this) {
                $infosStand->setEvenement(null);
            }
        }

        return $this;
    }

    public function isReemploi(): ?bool
    {
        return $this->Reemploi;
    }

    public function setReemploi(?bool $Reemploi): static
    {
        $this->Reemploi = $Reemploi;

        return $this;
    }

    public function isSuiviBiodechet(): ?bool
    {
        return $this->SuiviBiodechet;
    }

    public function setSuiviBiodechet(?bool $SuiviBiodechet): static
    {
        $this->SuiviBiodechet = $SuiviBiodechet;

        return $this;
    }

    public function isInventaireCtalogue(): ?bool
    {
        return $this->InventaireCtalogue;
    }

    public function setInventaireCtalogue(?bool $InventaireCtalogue): static
    {
        $this->InventaireCtalogue = $InventaireCtalogue;

        return $this;
    }

    /**
     * @return Collection<int, Suivijournalierstand>
     */
    public function getSuivijournalierstands(): Collection
    {
        return $this->suivijournalierstands;
    }

    public function addSuivijournalierstand(Suivijournalierstand $suivijournalierstand): static
    {
        if (!$this->suivijournalierstands->contains($suivijournalierstand)) {
            $this->suivijournalierstands->add($suivijournalierstand);
            $suivijournalierstand->setEvenement($this);
        }

        return $this;
    }

    public function removeSuivijournalierstand(Suivijournalierstand $suivijournalierstand): static
    {
        if ($this->suivijournalierstands->removeElement($suivijournalierstand)) {
            // set the owning side to null (unless already changed)
            if ($suivijournalierstand->getEvenement() === $this) {
                $suivijournalierstand->setEvenement(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, SuiviPhoto>
     */
    public function getSuiviPhotos(): Collection
    {
        return $this->suiviPhotos;
    }

    public function addSuiviPhoto(SuiviPhoto $suiviPhoto): static
    {
        if (!$this->suiviPhotos->contains($suiviPhoto)) {
            $this->suiviPhotos->add($suiviPhoto);
            $suiviPhoto->setEvenement($this);
        }

        return $this;
    }

    public function removeSuiviPhoto(SuiviPhoto $suiviPhoto): static
    {
        if ($this->suiviPhotos->removeElement($suiviPhoto)) {
            // set the owning side to null (unless already changed)
            if ($suiviPhoto->getEvenement() === $this) {
                $suiviPhoto->setEvenement(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, InventaireCatalogue>
     */
    public function getInventaireCatalogues(): Collection
    {
        return $this->inventaireCatalogues;
    }

    public function addInventaireCatalogue(InventaireCatalogue $inventaireCatalogue): static
    {
        if (!$this->inventaireCatalogues->contains($inventaireCatalogue)) {
            $this->inventaireCatalogues->add($inventaireCatalogue);
            $inventaireCatalogue->setEvenement($this);
        }

        return $this;
    }

    public function removeInventaireCatalogue(InventaireCatalogue $inventaireCatalogue): static
    {
        if ($this->inventaireCatalogues->removeElement($inventaireCatalogue)) {
            // set the owning side to null (unless already changed)
            if ($inventaireCatalogue->getEvenement() === $this) {
                $inventaireCatalogue->setEvenement(null);
            }
        }

        return $this;
    }

}
