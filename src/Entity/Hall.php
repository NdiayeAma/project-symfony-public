<?php

namespace App\Entity;

use App\Repository\HallRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: HallRepository::class)]
class Hall
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $nom = null;

    #[ORM\ManyToOne(inversedBy: 'leshalls')]
    private ?Site $site = null;

    #[ORM\ManyToOne(inversedBy: 'leshalls')]
    private ?Client $client = null;

    /**
     * @var Collection<int, Evenement>
     */
    #[ORM\ManyToMany(targetEntity: Evenement::class, mappedBy: 'leshalls')]
    private Collection $evenements;

    /**
     * @var Collection<int, Donation>
     */
    #[ORM\OneToMany(targetEntity: Donation::class, mappedBy: 'Hallentity')]
    private Collection $donations;

    /**
     * @var Collection<int, Suivijournalierstand>
     */
    #[ORM\OneToMany(targetEntity: Suivijournalierstand::class, mappedBy: 'hall')]
    private Collection $suivijournalierstands;

    /**
     * @var Collection<int, InfosStand>
     */
    #[ORM\OneToMany(targetEntity: InfosStand::class, mappedBy: 'hallstand')]
    private Collection $infosStands;

    /**
     * @var Collection<int, InventaireCatalogue>
     */
    #[ORM\OneToMany(targetEntity: InventaireCatalogue::class, mappedBy: 'hall')]
    private Collection $inventaireCatalogues;


    public function __construct()
    {
        $this->evenements = new ArrayCollection();
        $this->donations = new ArrayCollection();
        $this->suivijournalierstands = new ArrayCollection();
        $this->infosStands = new ArrayCollection();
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

    public function getSite(): ?Site
    {
        return $this->site;
    }

    public function setSite(?Site $site): static
    {
        $this->site = $site;

        return $this;
    }

    public function __toString(): string
    {
        // Concaténer le nom avec une autre variable
        return $this->nom . ' (' . $this->site->getNom(). ')' ;
    }

    public function getClient(): ?Client
    {
        return $this->client;
    }

    public function setClient(?Client $client): static
    {
        $this->client = $client;

        return $this;
    }

    /**
     * @return Collection<int, Evenement>
     */
    public function getEvenements(): Collection
    {
        return $this->evenements;
    }

    public function addEvenement(Evenement $evenement): static
    {
        if (!$this->evenements->contains($evenement)) {
            $this->evenements->add($evenement);
            $evenement->addLeshall($this);
        }

        return $this;
    }

    public function removeEvenement(Evenement $evenement): static
    {
        if ($this->evenements->removeElement($evenement)) {
            $evenement->removeLeshall($this);
        }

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
            // Le hall est maintenant géré via stand->setHallstand()
            // Ne pas appeler setHallentity() car cette méthode n'existe plus dans Donation
        }

        return $this;
    }

    public function removeDonation(Donation $donation): static
    {
        if ($this->donations->removeElement($donation)) {
            // Le hall est maintenant géré via stand
            // Ne pas appeler setHallentity(null) car cette méthode n'existe plus
        }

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
            $suivijournalierstand->setHall($this);
        }

        return $this;
    }

    public function removeSuivijournalierstand(Suivijournalierstand $suivijournalierstand): static
    {
        if ($this->suivijournalierstands->removeElement($suivijournalierstand)) {
            // set the owning side to null (unless already changed)
            if ($suivijournalierstand->getHall() === $this) {
                $suivijournalierstand->setHall(null);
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
            $infosStand->setHallstand($this);
        }

        return $this;
    }

    public function removeInfosStand(InfosStand $infosStand): static
    {
        if ($this->infosStands->removeElement($infosStand)) {
            // set the owning side to null (unless already changed)
            if ($infosStand->getHallstand() === $this) {
                $infosStand->setHallstand(null);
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
            $inventaireCatalogue->setHall($this);
        }

        return $this;
    }

    public function removeInventaireCatalogue(InventaireCatalogue $inventaireCatalogue): static
    {
        if ($this->inventaireCatalogues->removeElement($inventaireCatalogue)) {
            // set the owning side to null (unless already changed)
            if ($inventaireCatalogue->getHall() === $this) {
                $inventaireCatalogue->setHall(null);
            }
        }

        return $this;
    }


}
