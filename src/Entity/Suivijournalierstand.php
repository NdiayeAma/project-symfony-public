<?php

namespace App\Entity;

use App\Repository\SuivijournalierstandRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: SuivijournalierstandRepository::class)]
class Suivijournalierstand
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(type: 'date')]
    private \DateTimeInterface $date;

    #[ORM\ManyToOne(inversedBy: 'suivijournalierstands')]
    private ?Evenement $evenement = null;

    #[ORM\ManyToOne(inversedBy: 'suivijournalierstands')]
    private ?InfosStand $stand = null;

    #[ORM\Column(nullable: true)]
    private ?int $sacsDistribues = null;

    #[ORM\Column(nullable: true)]
    private ?int $flyersSensibilisation = null;

    #[ORM\Column(nullable: true)]
    private ?int $bacsDonnes = null;

    #[ORM\Column(length: 10, nullable: true)]
    private ?string $tailleBac = null;

    #[ORM\Column(nullable: true)]
    private ?int $bidonsDonnes = null;

    #[ORM\Column(length: 10, nullable: true)]
    private ?string $tailleBidon = null;

    #[ORM\Column(nullable: true)]
    private ?int $sacsRecuperes = null;


    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $commentaire = null;

    #[ORM\ManyToOne(inversedBy: 'suivijournalierstands')]
    private ?Hall $hall = null;

    #[ORM\ManyToOne(inversedBy: 'suivijournalierstands')]
    private ?Site $site = null;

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

    public function getStand(): ?InfosStand
    {
        return $this->stand;
    }

    public function setStand(?InfosStand $stand): static
    {
        $this->stand = $stand;

        return $this;
    }

    public function getHall(): ?Hall
    {
        return $this->hall;
    }

    public function setHall(?Hall $hall): static
    {
        $this->hall = $hall;

        return $this;
    }

    public function getSite(): ?Site
    {
        return $this->site;
    }

    public function getDate(): \DateTimeInterface
    {
        return $this->date;
    }

    public function setDate(\DateTimeInterface $date): void
    {
        $this->date = $date;
    }

    public function getSacsDistribues(): ?int
    {
        return $this->sacsDistribues;
    }

    public function setSacsDistribues(?int $sacsDistribues): static
    {
        $this->sacsDistribues = $sacsDistribues;
        return $this;
    }

    public function getFlyersSensibilisation(): ?int
    {
        return $this->flyersSensibilisation;
    }

    public function setFlyersSensibilisation(?int $flyersSensibilisation): static
    {
        $this->flyersSensibilisation = $flyersSensibilisation;
        return $this;
    }

    public function getBacsDonnes(): ?int
    {
        return $this->bacsDonnes;
    }

    public function setBacsDonnes(?int $bacsDonnes): static
    {
        $this->bacsDonnes = $bacsDonnes;
        return $this;
    }

    public function getTailleBac(): ?string
    {
        return $this->tailleBac;
    }

    public function setTailleBac(?string $tailleBac): static
    {
        $this->tailleBac = $tailleBac;
        return $this;
    }

    public function getBidonsDonnes(): ?int
    {
        return $this->bidonsDonnes;
    }

    public function setBidonsDonnes(?int $bidonsDonnes): static
    {
        $this->bidonsDonnes = $bidonsDonnes;
        return $this;
    }

    public function getTailleBidon(): ?string
    {
        return $this->tailleBidon;
    }

    public function setTailleBidon(?string $tailleBidon): static
    {
        $this->tailleBidon = $tailleBidon;
        return $this;
    }

    public function getSacsRecuperes(): ?int
    {
        return $this->sacsRecuperes;
    }

    public function setSacsRecuperes(?int $sacsRecuperes): static
    {
        $this->sacsRecuperes = $sacsRecuperes;
        return $this;
    }


    public function getCommentaire(): ?string
    {
        return $this->commentaire;
    }

    public function setCommentaire(?string $commentaire): static
    {
        $this->commentaire = $commentaire;

        return $this;

    }

    public function setSite(?Site $site): static
    {
        $this->site = $site;

        return $this;
    }
}
