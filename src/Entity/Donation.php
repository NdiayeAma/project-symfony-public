<?php

namespace App\Entity;

use App\Repository\DonationRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: DonationRepository::class)]
class Donation
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(type: Types::STRING, length: 255, nullable: true)]
    private ?string $contactBuilder = null;

    #[ORM\Column(type: Types::BOOLEAN, nullable: true)]
    private ?bool $csrFormDownloaded = null;

    #[ORM\Column(type: Types::DATE_MUTABLE, nullable: true)]
    private ?\DateTimeInterface $dateupload = null;

    #[ORM\Column(type: Types::BOOLEAN, nullable: true)]
    private ?bool $reemploi = false;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $comments = null;

    #[ORM\Column(nullable: true)]
    private ?bool $confirmation = false;

    #[ORM\Column(nullable: true)]
    private ?bool $reception = false;

    #[ORM\Column(nullable: true)]
    private ?bool $sensibilisation = false;

    /**
     * Relation vers InfosStand - source de vérité pour les informations du stand
     * L'événement et le hall sont accessibles via stand->getEvenement() et stand->getHallstand()
     */
    #[ORM\ManyToOne(inversedBy: 'donations')]
    private ?InfosStand $stand = null;

    /**
     * @var Collection<int, FicheReemploi>
     */
    #[ORM\OneToMany(targetEntity: FicheReemploi::class, mappedBy: 'donation')]
    private Collection $ficheReemplois;

    public function __construct()
    {
        $this->ficheReemplois = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getContactBuilder(): ?string
    {
        return $this->contactBuilder;
    }

    public function setContactBuilder(string $contactBuilder): self
    {
        $this->contactBuilder = $contactBuilder;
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

    public function getCsrFormDownloaded(): ?bool
    {
        return $this->csrFormDownloaded;
    }

    public function setCsrFormDownloaded(bool $csrFormDownloaded): self
    {
        $this->csrFormDownloaded = $csrFormDownloaded;
        return $this;
    }

    public function isReemploi(): ?bool
    {
        return $this->reemploi;
    }

    public function setReemploi(bool $reemploi): self
    {
        $this->reemploi = $reemploi;
        return $this;
    }

    public function getComments(): ?string
    {
        return $this->comments;
    }

    public function setComments(?string $comments): self
    {
        $this->comments = $comments;
        return $this;
    }

    /**
     * Obtenir l'événement via le stand
     */
    public function getEvenement(): ?Evenement
    {
        return $this->stand?->getEvenement();
    }

    public function isConfirmation(): ?bool
    {
        return $this->confirmation;
    }

    public function setConfirmation(?bool $confirmation): static
    {
        $this->confirmation = $confirmation;
        return $this;
    }

    public function isReception(): ?bool
    {
        return $this->reception;
    }

    public function setReception(?bool $reception): static
    {
        $this->reception = $reception;
        return $this;
    }

    public function isSensibilisation(): ?bool
    {
        return $this->sensibilisation;
    }

    public function setSensibilisation(bool $sensibilisation): static
    {
        $this->sensibilisation = $sensibilisation;
        return $this;
    }

    /**
     * Obtenir le hall via le stand
     */
    public function getHallentity(): ?Hall
    {
        return $this->stand?->getHallstand();
    }

    /**
     * @return Collection<int, FicheReemploi>
     */
    public function getFicheReemplois(): Collection
    {
        return $this->ficheReemplois;
    }

    public function addFicheReemploi(FicheReemploi $ficheReemploi): static
    {
        if (!$this->ficheReemplois->contains($ficheReemploi)) {
            $this->ficheReemplois->add($ficheReemploi);
            $ficheReemploi->setDonation($this);
        }

        return $this;
    }

    public function removeFicheReemploi(FicheReemploi $ficheReemploi): static
    {
        if ($this->ficheReemplois->removeElement($ficheReemploi)) {
            if ($ficheReemploi->getDonation() === $this) {
                $ficheReemploi->setDonation(null);
            }
        }

        return $this;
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
}
