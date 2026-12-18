<?php
namespace App\Entity;

use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

 #[ORM\Entity]
 #[ORM\Table(name:"projet")]
class Projet {

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type:"integer")]
    private $id;

    #[ORM\Column(type:"string")]
    private $nomP;

    #[ORM\Column(type:"string")]
    private $schemaP;

    #[ORM\ManyToOne(targetEntity:"Espace", inversedBy:"lesProjets")]
    private ?Espace $unEspace;

    #[ORM\ManyToMany(targetEntity:"Materiau", inversedBy:"lesProjets")]
    private ?Collection $lesMateriaux;

    function __construct() {
        $this->lesMateriaux = new ArrayCollection();
    }

    public function getLesMateriaux(): ?Collection { // ? indique que la valeur peut etre null
        return $this->lesMateriaux;
    }

    public function setLesMateriaux(?Collection $lesMateriaux) {
        $this->lesMateriaux = $lesMateriaux;
    }

    public function addMateriau(?Materiau $unMateriau) {
        $this->lesMateriaux[] = $unMateriau;
    }


    public function getId() {
        return $this->id;
    }

    public function getNomP() {
        return $this->nomP;
    }

    public function getSchemaP() {
        return $this->schemaP;
    }

    public function setId($id): void {
        $this->id = $id;
    }

    public function setNomP($nomP): void {
        $this->nomP = $nomP;
    }

    public function setSchemaP($schemaP): void {
        $this->schemaP = $schemaP;
    }

    public function getUnEspace(): ?Espace {
        return $this->unEspace;
    }

    public function setUnEspace(?Espace $unEspace): void {
        $this->unEspace = $unEspace;
    }
}
