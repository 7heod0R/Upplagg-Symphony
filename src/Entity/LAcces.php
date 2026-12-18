<?php

namespace App\Entity;

use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
#[ORM\Table(name: 'l_acces')]
class LAcces
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 20, unique: true)]
    private ?string $libelleA = null;

    #[ORM\OneToMany(targetEntity: LLog::class, mappedBy: 'unAcces')]
    private Collection $lesLogs;

    public function __construct() { $this->lesLogs = new ArrayCollection(); }

    public function getId(): ?int { return $this->id; }
    public function getLibelleA(): ?string { return $this->libelleA; }
    public function setLibelleA(string $libelleA): static { $this->libelleA = $libelleA; return $this; }
    public function getLesLogs(): Collection { return $this->lesLogs; }
    public function __toString(): string { return (string) $this->libelleA; }
}
