<?php

namespace App\Entity;

use App\Repository\FormulairemilleniumRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: FormulairemilleniumRepository::class)]
class Formulairemillenium
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(type: 'datetime')]
    private $date;

    #[ORM\Column(type: 'string')]
    private string $site;

    #[ORM\Column(type: 'string')]
    private string $salon;

    // Plastic Bottles
    #[ORM\Column(type: 'string')]
    private string $bouteillePlastique;

    #[ORM\Column(type: 'integer')]
    private int $bouteillePlastiqueNombre;

    #[ORM\Column(type: 'string')]
    private string $bouteillePlastiqueTypeContenant;

    #[ORM\Column(type: 'float', nullable: true)]
    private ?float $bouteillePlastiquePoids = null;

    // Cans
    #[ORM\Column(type: 'string')]
    private string $canettes;

    #[ORM\Column(type: 'integer')]
    private int $canettesNombre;

    #[ORM\Column(type: 'string')]
    private string $canettesTypeContenant;

    #[ORM\Column(type: 'float', nullable: true)]
    private ?float $canettesPoids = null;

    // Glass
    #[ORM\Column(type: 'string')]
    private string $verre;

    #[ORM\Column(type: 'integer')]
    private int $verreNombre;

    #[ORM\Column(type: 'string')]
    private string $verreTypeContenant;

    #[ORM\Column(type: 'float', nullable: true)]
    private ?float $verrePoids = null;

    // Paper Catalogs
    #[ORM\Column(type: 'string')]
    private string $papierCatalogues;

    #[ORM\Column(type: 'integer')]
    private int $papierCataloguesNombre;

    #[ORM\Column(type: 'string')]
    private string $papierCataloguesTypeContenant;

    #[ORM\Column(type: 'float', nullable: true)]
    private ?float $papierCataloguesPoids = null;

    // Soft Plastic
    #[ORM\Column(type: 'string')]
    private string $plastiqueSouple;

    #[ORM\Column(type: 'integer')]
    private int $plastiqueSoupleNombre;

    #[ORM\Column(type: 'string')]
    private string $plastiqueSoupleTypeContenant;

    #[ORM\Column(type: 'float', nullable: true)]
    private ?float $plastiqueSouplePoids = null;

    // Others
    #[ORM\Column(type: 'string')]
    private string $autres;

    #[ORM\Column(type: 'integer')]
    private int $autresNombre;

    #[ORM\Column(type: 'string')]
    private string $autresTypeContenant;

    #[ORM\Column(type: 'float', nullable: true)]
    private ?float $autresPoids = null;

    // DR
    #[ORM\Column(type: 'string')]
    private string $dr;

    #[ORM\Column(type: 'integer')]
    private int $drNombre;

    #[ORM\Column(type: 'string')]
    private string $drTypeContenant;

    #[ORM\Column(type: 'float', nullable: true)]
    private ?float $drPoids = null;

    // Wood
    #[ORM\Column(type: 'string')]
    private string $bois;

    #[ORM\Column(type: 'integer')]
    private int $boisNombre;

    #[ORM\Column(type: 'string')]
    private string $boisTypeContenant;

    #[ORM\Column(type: 'float', nullable: true)]
    private ?float $boisPoids = null;

    // Carpet
    #[ORM\Column(type: 'string')]
    private string $moquette;

    #[ORM\Column(type: 'integer')]
    private int $moquetteNombre;

    #[ORM\Column(type: 'string')]
    private string $moquetteTypeContenant;

    #[ORM\Column(type: 'float', nullable: true)]
    private ?float $moquettePoids = null;

    // Cardboard
    #[ORM\Column(type: 'string')]
    private string $carton;

    #[ORM\Column(type: 'integer')]
    private int $cartonNombre;

    #[ORM\Column(type: 'string')]
    private string $cartonTypeContenant;

    #[ORM\Column(type: 'float', nullable: true)]
    private ?float $cartonPoids = null;

    // Metal
    #[ORM\Column(type: 'string')]
    private string $metal;

    #[ORM\Column(type: 'integer')]
    private int $metalNombre;

    #[ORM\Column(type: 'string')]
    private string $metalTypeContenant;

    #[ORM\Column(type: 'float', nullable: true)]
    private ?float $metalPoids = null;

    // Cotton/Gratings
    #[ORM\Column(type: 'string')]
    private string $cotonGratte;

    #[ORM\Column(type: 'integer')]
    private int $cotonGratteNombre;

    #[ORM\Column(type: 'string')]
    private string $cotonGratteTypeContenant;

    #[ORM\Column(type: 'float', nullable: true)]
    private ?float $cotonGrattePoids = null;

    // Debris
    #[ORM\Column(type: 'string')]
    private string $gravats;

    #[ORM\Column(type: 'integer')]
    private int $gravatsNombre;

    #[ORM\Column(type: 'string')]
    private string $gravatsTypeContenant;

    #[ORM\Column(type: 'float', nullable: true)]
    private ?float $gravatsPoids = null;

    // Organic Waste
    #[ORM\Column(type: 'string')]
    private string $biodechets;

    #[ORM\Column(type: 'integer')]
    private int $biodechetsNombre;

    #[ORM\Column(type: 'string')]
    private string $biodechetsTypeContenant;

    #[ORM\Column(type: 'float', nullable: true)]
    private ?float $biodechetsPoids = null;

    // Trois F
    #[ORM\Column(type: 'string')]
    private string $troisF;

    #[ORM\Column(type: 'integer')]
    private int $troisFNombre;

    #[ORM\Column(type: 'string')]
    private string $troisFTypeContenant;

    #[ORM\Column(type: 'float', nullable: true)]
    private ?float $troisFPoids = null;

    #[ORM\ManyToOne(inversedBy: 'formulaireMillenium')]
    #[ORM\JoinColumn(nullable: false)]
    private ?User $auteur = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $hall;

    /**
     * @var Collection<int, Photosarchives>
     */
    #[ORM\OneToMany(targetEntity: Photosarchives::class, mappedBy: 'formulairemillenium')]
    private Collection $image;

    public function __construct()
    {
        $this->image = new ArrayCollection();
    }

    // Getters and Setters

    public function getId(): int
    {
        return $this->id;
    }

    public function getSite(): string
    {
        return $this->site;
    }

    public function setSite(string $site): self
    {
        $this->site = $site;
        return $this;
    }

    public function getSalon(): string
    {
        return $this->salon;
    }

    public function setSalon(string $salon): self
    {
        $this->salon = $salon;
        return $this;
    }

    public function getDate()
    {
        return $this->date;
    }

    public function setDate($date): void
    {
        $this->date = $date;
    }

    // Plastic Bottles
    public function getBouteillePlastique(): string
    {
        return $this->bouteillePlastique;
    }

    public function setBouteillePlastique(string $bouteillePlastique): self
    {
        $this->bouteillePlastique = $bouteillePlastique;
        return $this;
    }

    public function getBouteillePlastiqueNombre(): int
    {
        return $this->bouteillePlastiqueNombre;
    }

    public function setBouteillePlastiqueNombre(int $bouteillePlastiqueNombre): self
    {
        $this->bouteillePlastiqueNombre = $bouteillePlastiqueNombre;
        return $this;
    }

    public function getBouteillePlastiqueTypeContenant(): string
    {
        return $this->bouteillePlastiqueTypeContenant;
    }

    public function setBouteillePlastiqueTypeContenant(string $bouteillePlastiqueTypeContenant): self
    {
        $this->bouteillePlastiqueTypeContenant = $bouteillePlastiqueTypeContenant;
        return $this;
    }

    public function getBouteillePlastiquePoids(): ?float
    {
        return $this->bouteillePlastiquePoids;
    }

    public function setBouteillePlastiquePoids(?float $bouteillePlastiquePoids): self
    {
        $this->bouteillePlastiquePoids = $bouteillePlastiquePoids;
        return $this;
    }

    // Cans
    public function getCanettes(): string
    {
        return $this->canettes;
    }

    public function setCanettes(string $canettes): self
    {
        $this->canettes = $canettes;
        return $this;
    }

    public function getCanettesNombre(): int
    {
        return $this->canettesNombre;
    }

    public function setCanettesNombre(int $canettesNombre): self
    {
        $this->canettesNombre = $canettesNombre;
        return $this;
    }

    public function getCanettesTypeContenant(): string
    {
        return $this->canettesTypeContenant;
    }

    public function setCanettesTypeContenant(string $canettesTypeContenant): self
    {
        $this->canettesTypeContenant = $canettesTypeContenant;
        return $this;
    }

    public function getCanettesPoids(): ?float
    {
        return $this->canettesPoids;
    }

    public function setCanettesPoids(?float $canettesPoids): self
    {
        $this->canettesPoids = $canettesPoids;
        return $this;
    }

    // Glass
    public function getVerre(): string
    {
        return $this->verre;
    }

    public function setVerre(string $verre): self
    {
        $this->verre = $verre;
        return $this;
    }

    public function getVerreNombre(): int
    {
        return $this->verreNombre;
    }

    public function setVerreNombre(int $verreNombre): self
    {
        $this->verreNombre = $verreNombre;
        return $this;
    }

    public function getVerreTypeContenant(): string
    {
        return $this->verreTypeContenant;
    }

    public function setVerreTypeContenant(string $verreTypeContenant): self
    {
        $this->verreTypeContenant = $verreTypeContenant;
        return $this;
    }

    public function getVerrePoids(): ?float
    {
        return $this->verrePoids;
    }

    public function setVerrePoids(?float $verrePoids): self
    {
        $this->verrePoids = $verrePoids;
        return $this;
    }

    // Paper Catalogs
    public function getPapierCatalogues(): string
    {
        return $this->papierCatalogues;
    }

    public function setPapierCatalogues(string $papierCatalogues): self
    {
        $this->papierCatalogues = $papierCatalogues;
        return $this;
    }

    public function getPapierCataloguesNombre(): int
    {
        return $this->papierCataloguesNombre;
    }

    public function setPapierCataloguesNombre(int $papierCataloguesNombre): self
    {
        $this->papierCataloguesNombre = $papierCataloguesNombre;
        return $this;
    }

    public function getPapierCataloguesTypeContenant(): string
    {
        return $this->papierCataloguesTypeContenant;
    }

    public function setPapierCataloguesTypeContenant(string $papierCataloguesTypeContenant): self
    {
        $this->papierCataloguesTypeContenant = $papierCataloguesTypeContenant;
        return $this;
    }

    public function getPapierCataloguesPoids(): ?float
    {
        return $this->papierCataloguesPoids;
    }

    public function setPapierCataloguesPoids(?float $papierCataloguesPoids): self
    {
        $this->papierCataloguesPoids = $papierCataloguesPoids;
        return $this;
    }

    // Soft Plastic
    public function getPlastiqueSouple(): string
    {
        return $this->plastiqueSouple;
    }

    public function setPlastiqueSouple(string $plastiqueSouple): self
    {
        $this->plastiqueSouple = $plastiqueSouple;
        return $this;
    }

    public function getPlastiqueSoupleNombre(): int
    {
        return $this->plastiqueSoupleNombre;
    }

    public function setPlastiqueSoupleNombre(int $plastiqueSoupleNombre): self
    {
        $this->plastiqueSoupleNombre = $plastiqueSoupleNombre;
        return $this;
    }

    public function getPlastiqueSoupleTypeContenant(): string
    {
        return $this->plastiqueSoupleTypeContenant;
    }

    public function setPlastiqueSoupleTypeContenant(string $plastiqueSoupleTypeContenant): self
    {
        $this->plastiqueSoupleTypeContenant = $plastiqueSoupleTypeContenant;
        return $this;
    }

    public function getPlastiqueSouplePoids(): ?float
    {
        return $this->plastiqueSouplePoids;
    }

    public function setPlastiqueSouplePoids(?float $plastiqueSouplePoids): self
    {
        $this->plastiqueSouplePoids = $plastiqueSouplePoids;
        return $this;
    }

    // Others
    public function getAutres(): string
    {
        return $this->autres;
    }

    public function setAutres(string $autres): self
    {
        $this->autres = $autres;
        return $this;
    }

    public function getAutresNombre(): int
    {
        return $this->autresNombre;
    }

    public function setAutresNombre(int $autresNombre): self
    {
        $this->autresNombre = $autresNombre;
        return $this;
    }

    public function getAutresTypeContenant(): string
    {
        return $this->autresTypeContenant;
    }

    public function setAutresTypeContenant(string $autresTypeContenant): self
    {
        $this->autresTypeContenant = $autresTypeContenant;
        return $this;
    }

    public function getAutresPoids(): ?float
    {
        return $this->autresPoids;
    }

    public function setAutresPoids(?float $autresPoids): self
    {
        $this->autresPoids = $autresPoids;
        return $this;
    }

    // DR
    public function getDr(): string
    {
        return $this->dr;
    }

    public function setDr(string $dr): void
    {
        $this->dr = $dr;
    }

    public function getDrNombre(): int
    {
        return $this->drNombre;
    }

    public function setDrNombre(int $drNombre): void
    {
        $this->drNombre = $drNombre;
    }

    public function getDrTypeContenant(): string
    {
        return $this->drTypeContenant;
    }

    public function setDrTypeContenant(string $drTypeContenant): void
    {
        $this->drTypeContenant = $drTypeContenant;
    }

    public function getDrPoids(): ?float
    {
        return $this->drPoids;
    }

    public function setDrPoids(?float $drPoids): self
    {
        $this->drPoids = $drPoids;
        return $this;
    }

    // Wood
    public function getBois(): string
    {
        return $this->bois;
    }

    public function setBois(string $bois): void
    {
        $this->bois = $bois;
    }

    public function getBoisNombre(): int
    {
        return $this->boisNombre;
    }

    public function setBoisNombre(int $boisNombre): void
    {
        $this->boisNombre = $boisNombre;
    }

    public function getBoisTypeContenant(): string
    {
        return $this->boisTypeContenant;
    }

    public function setBoisTypeContenant(string $boisTypeContenant): void
    {
        $this->boisTypeContenant = $boisTypeContenant;
    }

    public function getBoisPoids(): ?float
    {
        return $this->boisPoids;
    }

    public function setBoisPoids(?float $boisPoids): self
    {
        $this->boisPoids = $boisPoids;
        return $this;
    }

    // Carpet
    public function getMoquette(): string
    {
        return $this->moquette;
    }

    public function setMoquette(string $moquette): void
    {
        $this->moquette = $moquette;
    }

    public function getMoquetteNombre(): int
    {
        return $this->moquetteNombre;
    }

    public function setMoquetteNombre(int $moquetteNombre): void
    {
        $this->moquetteNombre = $moquetteNombre;
    }

    public function getMoquetteTypeContenant(): string
    {
        return $this->moquetteTypeContenant;
    }

    public function setMoquetteTypeContenant(string $moquetteTypeContenant): void
    {
        $this->moquetteTypeContenant = $moquetteTypeContenant;
    }

    public function getMoquettePoids(): ?float
    {
        return $this->moquettePoids;
    }

    public function setMoquettePoids(?float $moquettePoids): self
    {
        $this->moquettePoids = $moquettePoids;
        return $this;
    }

    // Cardboard
    public function getCarton(): string
    {
        return $this->carton;
    }

    public function setCarton(string $carton): void
    {
        $this->carton = $carton;
    }

    public function getCartonNombre(): int
    {
        return $this->cartonNombre;
    }

    public function setCartonNombre(int $cartonNombre): void
    {
        $this->cartonNombre = $cartonNombre;
    }

    public function getCartonTypeContenant(): string
    {
        return $this->cartonTypeContenant;
    }

    public function setCartonTypeContenant(string $cartonTypeContenant): void
    {
        $this->cartonTypeContenant = $cartonTypeContenant;
    }

    public function getCartonPoids(): ?float
    {
        return $this->cartonPoids;
    }

    public function setCartonPoids(?float $cartonPoids): self
    {
        $this->cartonPoids = $cartonPoids;
        return $this;
    }

    // Metal
    public function getMetal(): string
    {
        return $this->metal;
    }

    public function setMetal(string $metal): void
    {
        $this->metal = $metal;
    }

    public function getMetalNombre(): int
    {
        return $this->metalNombre;
    }

    public function setMetalNombre(int $metalNombre): void
    {
        $this->metalNombre = $metalNombre;
    }

    public function getMetalTypeContenant(): string
    {
        return $this->metalTypeContenant;
    }

    public function setMetalTypeContenant(string $metalTypeContenant): void
    {
        $this->metalTypeContenant = $metalTypeContenant;
    }

    public function getMetalPoids(): ?float
    {
        return $this->metalPoids;
    }

    public function setMetalPoids(?float $metalPoids): self
    {
        $this->metalPoids = $metalPoids;
        return $this;
    }

    // Cotton/Gratings
    public function getCotonGratte(): string
    {
        return $this->cotonGratte;
    }

    public function setCotonGratte(string $cotonGratte): void
    {
        $this->cotonGratte = $cotonGratte;
    }

    public function getCotonGratteNombre(): int
    {
        return $this->cotonGratteNombre;
    }

    public function setCotonGratteNombre(int $cotonGratteNombre): void
    {
        $this->cotonGratteNombre = $cotonGratteNombre;
    }

    public function getCotonGratteTypeContenant(): string
    {
        return $this->cotonGratteTypeContenant;
    }

    public function setCotonGratteTypeContenant(string $cotonGratteTypeContenant): void
    {
        $this->cotonGratteTypeContenant = $cotonGratteTypeContenant;
    }

    public function getCotonGrattePoids(): ?float
    {
        return $this->cotonGrattePoids;
    }

    public function setCotonGrattePoids(?float $cotonGrattePoids): self
    {
        $this->cotonGrattePoids = $cotonGrattePoids;
        return $this;
    }

    // Debris
    public function getGravats(): string
    {
        return $this->gravats;
    }

    public function setGravats(string $gravats): void
    {
        $this->gravats = $gravats;
    }

    public function getGravatsNombre(): int
    {
        return $this->gravatsNombre;
    }

    public function setGravatsNombre(int $gravatsNombre): void
    {
        $this->gravatsNombre = $gravatsNombre;
    }

    public function getGravatsTypeContenant(): string
    {
        return $this->gravatsTypeContenant;
    }

    public function setGravatsTypeContenant(string $gravatsTypeContenant): void
    {
        $this->gravatsTypeContenant = $gravatsTypeContenant;
    }

    public function getGravatsPoids(): ?float
    {
        return $this->gravatsPoids;
    }

    public function setGravatsPoids(?float $gravatsPoids): self
    {
        $this->gravatsPoids = $gravatsPoids;
        return $this;
    }

    // Organic Waste
    public function getBiodechets(): string
    {
        return $this->biodechets;
    }

    public function setBiodechets(string $biodechets): void
    {
        $this->biodechets = $biodechets;
    }

    public function getBiodechetsNombre(): int
    {
        return $this->biodechetsNombre;
    }

    public function setBiodechetsNombre(int $biodechetsNombre): void
    {
        $this->biodechetsNombre = $biodechetsNombre;
    }

    public function getBiodechetsTypeContenant(): string
    {
        return $this->biodechetsTypeContenant;
    }

    public function setBiodechetsTypeContenant(string $biodechetsTypeContenant): void
    {
        $this->biodechetsTypeContenant = $biodechetsTypeContenant;
    }

    public function getBiodechetsPoids(): ?float
    {
        return $this->biodechetsPoids;
    }

    public function setBiodechetsPoids(?float $biodechetsPoids): self
    {
        $this->biodechetsPoids = $biodechetsPoids;
        return $this;
    }

    // Trois F
    public function getTroisF(): string
    {
        return $this->troisF;
    }

    public function setTroisF(string $troisF): void
    {
        $this->troisF = $troisF;
    }

    public function getTroisFNombre(): int
    {
        return $this->troisFNombre;
    }

    public function setTroisFNombre(int $troisFNombre): void
    {
        $this->troisFNombre = $troisFNombre;
    }

    public function getTroisFTypeContenant(): string
    {
        return $this->troisFTypeContenant;
    }

    public function setTroisFTypeContenant(string $troisFTypeContenant): void
    {
        $this->troisFTypeContenant = $troisFTypeContenant;
    }

    public function getTroisFPoids(): ?float
    {
        return $this->troisFPoids;
    }

    public function setTroisFPoids(?float $troisFPoids): self
    {
        $this->troisFPoids = $troisFPoids;
        return $this;
    }

    // Relationships
    public function getAuteur(): ?User
    {
        return $this->auteur;
    }

    public function setAuteur(?User $auteur): static
    {
        $this->auteur = $auteur;
        return $this;
    }

    public function getHall(): ?string
    {
        return $this->hall;
    }

    public function setHall(string $hall): static
    {
        $this->hall = $hall;
        return $this;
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
            $image->setFormulairemillenium($this);
        }
        return $this;
    }

    public function removeImage(Photosarchives $image): static
    {
        if ($this->image->removeElement($image)) {
            if ($image->getFormulairemillenium() === $this) {
                $image->setFormulairemillenium(null);
            }
        }
        return $this;
    }
}