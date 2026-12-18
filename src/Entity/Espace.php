<?php
namespace App\Entity;

use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;


#[ORM\Entity]
#[ORM\Table(name:"espace")]
class Espace {

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private int $id;

    #[ORM\Column(nullable:true)]
    private ?string $nomE;

    #[ORM\OneToMany(targetEntity:"Projet", mappedBy:"unEspace")]
    protected ?Collection $lesProjets;

    function __construct() {
        $this->lesProjets = new ArrayCollection();
    }

    public function getId(): int {
        return $this->id;
    }

    public function getNomE(): ?string {
        return $this->nomE;
    }

    public function setId(int $id): void {
        $this->id = $id;
    }

    public function setNomE(?string $nomE): void {
        $this->nomE = $nomE;
    }

        public function getLesProjets(): ?Collection { // ? indique que la valeur peut etre null
        return $this->lesProjets;
    }

    public function setLesProjets(?Collection $lesProjets) {
        $this->lesUtilisateurs = $lesProjets;
    }

    public function addProjet(?Projet $unProjet) {
        $this->lesProjets[] = $unProjet;
    }
    public function __toString() {
        return $this->getNomE();
    }

}
