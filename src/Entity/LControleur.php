<?php

namespace App\Entity;

use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
#[ORM\Table(name: 'l_controleur')]
class LControleur
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 100, unique: true)]
    private ?string $nomC = null;

    #[ORM\OneToMany(targetEntity: LLog::class, mappedBy: 'unControleur')]
    private Collection $lesLogs;

    public function __construct() { $this->lesLogs = new ArrayCollection(); }

    public function getId(): ?int { return $this->id; }
    public function getNomC(): ?string { return $this->nomC; }
    public function setNomC(string $nomC): static { $this->nomC = $nomC; return $this; }
    public function getLesLogs(): Collection { return $this->lesLogs; }
    public function __toString(): string { return (string) $this->nomC; }
}
