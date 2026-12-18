<?php

namespace App\Entity;

use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
#[ORM\Table(name: 'l_utilisateur')]
class LUtilisateur
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 50, unique: true)]
    private ?string $login = null;

    #[ORM\Column(length: 50)]
    private ?string $role = null;

    #[ORM\OneToMany(targetEntity: LLog::class, mappedBy: 'unUtilisateur')]
    private Collection $lesLogs;

    public function __construct() { $this->lesLogs = new ArrayCollection(); }

    public function getId(): ?int { return $this->id; }
    public function getLogin(): ?string { return $this->login; }
    public function setLogin(string $login): static { $this->login = $login; return $this; }
    public function getRole(): ?string { return $this->role; }
    public function setRole(string $role): static { $this->role = $role; return $this; }
    public function getLesLogs(): Collection { return $this->lesLogs; }
    public function __toString(): string { return (string) $this->login; }
}
