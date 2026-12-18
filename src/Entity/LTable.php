<?php

namespace App\Entity;

use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
#[ORM\Table(name: 'l_table')]
class LTable
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 50, unique: true)]
    private ?string $nomT = null;

    #[ORM\OneToMany(targetEntity: LLog::class, mappedBy: 'uneTable')]
    private Collection $lesLogs;

    public function __construct() { $this->lesLogs = new ArrayCollection(); }

    public function getId(): ?int { return $this->id; }
    public function getNomT(): ?string { return $this->nomT; }
    public function setNomT(string $nomT): static { $this->nomT = $nomT; return $this; }
    public function getLesLogs(): Collection { return $this->lesLogs; }
    public function __toString(): string { return (string) $this->nomT; }
}
