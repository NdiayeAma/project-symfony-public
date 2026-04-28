<?php

namespace App\Entity;

use App\Repository\InfosStandRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: InfosStandRepository::class)]
class InfosStand
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;
    #[ORM\Column(length: 100)]
    private string $nom;

    #[ORM\Column(length: 50, nullable: true)]
    private ?string $numero = null;

    #[ORM\Column(type: 'boolean')]
    private bool $qrCodeScanne = false;

    #[ORM\Column(type: 'boolean')]
    private bool $restaurateurSensibilise = false;

    #[ORM\Column(type: 'boolean')]
    private bool $producteurBiodechet = false;

    #[ORM\Column(type: 'boolean')]
    private bool $producteurGraisse = false;

    #[ORM\Column(type: 'boolean')]
    private bool $producteurHuile = false;

    public function getNom(): string
    {
        return $this->nom;
    }

    public function setNom(string $nom): void
    {
        $this->nom = $nom;
    }


    public function getNumero(): ?string
    {
        return $this->numero;
    }

    public function setNumero(?string $numero): void
    {
        $this->numero = $numero;
    }

    public function isQrCodeScanne(): bool
    {
        return $this->qrCodeScanne;
    }

    public function setQrCodeScanne(bool $qrCodeScanne): void
    {
        $this->qrCodeScanne = $qrCodeScanne;
    }

    public function isRestaurateurSensibilise(): bool
    {
        return $this->restaurateurSensibilise;
    }

    public function setRestaurateurSensibilise(bool $restaurateurSensibilise): void
    {
        $this->restaurateurSensibilise = $restaurateurSensibilise;
    }

    public function isProducteurBiodechet(): bool
    {
        return $this->producteurBiodechet;
    }

    public function setProducteurBiodechet(bool $producteurBiodechet): void
    {
        $this->producteurBiodechet = $producteurBiodechet;
    }

    public function isProducteurGraisse(): bool
    {
        return $this->producteurGraisse;
    }

    public function setProducteurGraisse(bool $producteurGraisse): void
    {
        $this->producteurGraisse = $producteurGraisse;
    }

    public function isProducteurHuile(): bool
    {
        return $this->producteurHuile;
    }

    public function setProducteurHuile(bool $producteurHuile): void
    {
        $this->producteurHuile = $producteurHuile;
    }

    public function getCommentaire(): ?string
    {
        return $this->commentaire;
    }

    public function setCommentaire(?string $commentaire): void
    {
        $this->commentaire = $commentaire;
    }

    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $commentaire = null;

    #[ORM\ManyToOne(inversedBy: 'infosStands')]
    private ?Evenement $evenement = null;

    /**
     * @var Collection<int, Suivijournalierstand>
     */
    #[ORM\OneToMany(targetEntity: Suivijournalierstand::class, mappedBy: 'stand')]
    private Collection $suivijournalierstands;

    /**
     * @var Collection<int, Donation>
     */
    #[ORM\OneToMany(targetEntity: Donation::class, mappedBy: 'stand')]
    private Collection $donations;

    /**
     * @var Collection<int, FicheCycleVieStand>
     */
    #[ORM\OneToMany(targetEntity: FicheCycleVieStand::class, mappedBy: 'stand')]
    private Collection $fichesCycleVie;

    #[ORM\ManyToOne(inversedBy: 'infosStands')]
    private ?Hall $hallstand = null;

    public function __construct()
    {
        $this->suivijournalierstands = new ArrayCollection();
        $this->donations = new ArrayCollection();
        $this->fichesCycleVie = new ArrayCollection();
    }

    public function __toString(): string
    {
        return $this->nom;
    }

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
            $suivijournalierstand->setStand($this);
        }

        return $this;
    }

    public function removeSuivijournalierstand(Suivijournalierstand $suivijournalierstand): static
    {
        if ($this->suivijournalierstands->removeElement($suivijournalierstand)) {
            // set the owning side to null (unless already changed)
            if ($suivijournalierstand->getStand() === $this) {
                $suivijournalierstand->setStand(null);
            }
        }

        return $this;
    }

    public function getHallstand(): ?Hall
    {
        return $this->hallstand;
    }

    public function setHallstand(?Hall $hallstand): static
    {
        $this->hallstand = $hallstand;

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
            $donation->setStand($this);
        }

        return $this;
    }

    public function removeDonation(Donation $donation): static
    {
        if ($this->donations->removeElement($donation)) {
            // set the owning side to null (unless already changed)
            if ($donation->getStand() === $this) {
                $donation->setStand(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, FicheCycleVieStand>
     */
    public function getFichesCycleVie(): Collection
    {
        return $this->fichesCycleVie;
    }

    public function addFichesCycleVie(FicheCycleVieStand $fichesCycleVie): static
    {
        if (!$this->fichesCycleVie->contains($fichesCycleVie)) {
            $this->fichesCycleVie->add($fichesCycleVie);
            $fichesCycleVie->setStand($this);
        }

        return $this;
    }

    public function removeFichesCycleVie(FicheCycleVieStand $fichesCycleVie): static
    {
        if ($this->fichesCycleVie->removeElement($fichesCycleVie)) {
            // set the owning side to null (unless already changed)
            if ($fichesCycleVie->getStand() === $this) {
                $fichesCycleVie->setStand(null);
            }
        }

        return $this;
    }
}
