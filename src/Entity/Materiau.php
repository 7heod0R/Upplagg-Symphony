<?php
namespace App\Entity;

use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

 #[ORM\Entity]
 #[ORM\Table(name:"materiau")]
class Materiau {

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type:"integer")]
    private $id;

    #[ORM\Column(type:"string")]
    private $nomM;

    #[ORM\ManyToMany(targetEntity:"Projet", mappedBy:"lesMateriaux")]
    private ?Collection $lesProjets;

    function __construct() {
        $this->lesProjets = new ArrayCollection();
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

    public function getId() {
        return $this->id;
    }

    public function getNomM() {
        return $this->nomM;
    }

    public function setId($id): void {
        $this->id = $id;
    }

    public function setNomM($nomM): void {
        $this->nomM = $nomM;
    }
}
