<?php

namespace App\Entity;

use App\Repository\LLogRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: LLogRepository::class)]
#[ORM\Table(name: 'l_log')]
class LLog
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(type: Types::DATETIME_MUTABLE)]
    private ?\DateTime $dateHeure = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $message = null;

    #[ORM\ManyToOne(targetEntity: LUtilisateur::class, inversedBy: 'lesLogs')]
    #[ORM\JoinColumn(nullable: false)]
    private ?LUtilisateur $unUtilisateur = null;

    #[ORM\ManyToOne(targetEntity: LControleur::class, inversedBy: 'lesLogs')]
    #[ORM\JoinColumn(nullable: false)]
    private ?LControleur $unControleur = null;

    // nullable : une page comme l'accueil ne touche aucune table
    #[ORM\ManyToOne(targetEntity: LTable::class, inversedBy: 'lesLogs')]
    #[ORM\JoinColumn(nullable: true)]
    private ?LTable $uneTable = null;

    #[ORM\ManyToOne(targetEntity: LAcces::class, inversedBy: 'lesLogs')]
    #[ORM\JoinColumn(nullable: false)]
    private ?LAcces $unAcces = null;

    public function getId(): ?int { return $this->id; }
    public function getDateHeure(): ?\DateTime { return $this->dateHeure; }
    public function setDateHeure(\DateTime $dateHeure): static { $this->dateHeure = $dateHeure; return $this; }
    public function getMessage(): ?string { return $this->message; }
    public function setMessage(?string $message): static { $this->message = $message; return $this; }
    public function getUnUtilisateur(): ?LUtilisateur { return $this->unUtilisateur; }
    public function setUnUtilisateur(LUtilisateur $u): static { $this->unUtilisateur = $u; return $this; }
    public function getUnControleur(): ?LControleur { return $this->unControleur; }
    public function setUnControleur(LControleur $c): static { $this->unControleur = $c; return $this; }
    public function getUneTable(): ?LTable { return $this->uneTable; }
    public function setUneTable(?LTable $t): static { $this->uneTable = $t; return $this; }
    public function getUnAcces(): ?LAcces { return $this->unAcces; }
    public function setUnAcces(LAcces $a): static { $this->unAcces = $a; return $this; }
}
