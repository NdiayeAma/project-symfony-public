<?php

namespace App\Entity;

use App\Repository\SiteRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: SiteRepository::class)]
class Site
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $nom = null;

    /**
     * @var Collection<int, Hall>
     */
    #[ORM\OneToMany(targetEntity: Hall::class, mappedBy: 'site')]
    private Collection $leshalls;

    /**
     * @var Collection<int, Client>
     */
    #[ORM\ManyToMany(targetEntity: Client::class, inversedBy: 'sites')]
    private Collection $leclient;

    /**
     * @var Collection<int, Evenement>
     */
    #[ORM\ManyToMany(targetEntity: Evenement::class, mappedBy: 'sites')]
    private Collection $evenements;

    /**
     * @var Collection<int, Inventaire>
     */
    #[ORM\OneToMany(targetEntity: Inventaire::class, mappedBy: 'site')]
    private Collection $inventaires;

    /**
     * @var Collection<int, Suivijournalierstand>
     */
    #[ORM\OneToMany(targetEntity: Suivijournalierstand::class, mappedBy: 'site')]
    private Collection $suivijournalierstands;






    public function __construct()
    {
        $this->leshalls = new ArrayCollection();
        $this->leclient = new ArrayCollection();
        $this->evenements = new ArrayCollection();
        $this->inventaires = new ArrayCollection();
        $this->suivijournalierstands = new ArrayCollection();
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
            $leshall->setSite($this);
        }

        return $this;
    }

    public function removeLeshall(Hall $leshall): static
    {
        if ($this->leshalls->removeElement($leshall)) {
            // set the owning side to null (unless already changed)
            if ($leshall->getSite() === $this) {
                $leshall->setSite(null);
            }
        }

        return $this;
    }

    public function getLeclient(): Collection
    {
        return $this->leclient;
    }



    public function __toString(): string
    {
        return $this->nom; // Remplacez "nom" par le nom de la propriété que vous souhaitez afficher
    }

    public function addLeclient(Client $leclient): static
    {
        if (!$this->leclient->contains($leclient)) {
            $this->leclient->add($leclient);
        }

        return $this;
    }

    public function removeLeclient(Client $leclient): static
    {
        $this->leclient->removeElement($leclient);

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
            $evenement->addSite($this);
        }

        return $this;
    }

    public function removeEvenement(Evenement $evenement): static
    {
        if ($this->evenements->removeElement($evenement)) {
            $evenement->removeSite($this);
        }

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
            $inventaire->setSite($this);
        }

        return $this;
    }

    public function removeInventaire(Inventaire $inventaire): static
    {
        if ($this->inventaires->removeElement($inventaire)) {
            // set the owning side to null (unless already changed)
            if ($inventaire->getSite() === $this) {
                $inventaire->setSite(null);
            }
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
            $suivijournalierstand->setSite($this);
        }

        return $this;
    }

    public function removeSuivijournalierstand(Suivijournalierstand $suivijournalierstand): static
    {
        if ($this->suivijournalierstands->removeElement($suivijournalierstand)) {
            // set the owning side to null (unless already changed)
            if ($suivijournalierstand->getSite() === $this) {
                $suivijournalierstand->setSite(null);
            }
        }

        return $this;
    }



}
