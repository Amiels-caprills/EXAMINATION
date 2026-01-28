<?php
namespace Safari\Parc;

use Safari\Animaux\Animal;

class enclos{
    public $animaux = [];

    public $capacite = 1;
    public $capaciteMax = 5;

    public $proprete;

    public function proprete($statut){
        if($statut == "propre"||$statut == "sale"){
            $this->proprete = $statut;
        }
        else
            return "entre des valeures correcte "."<br>";
    }

    public function nouvelanimal($Animal)
    {
        if( count($this->animaux()) >= $this->capaciteMax ){
            return "Enclos plein !";
        }
        else $this->animaux[] = $Animal;
        return "Bienvenue a $this->Animal"."<br>";
    }

    public function entretenir(){
        $this->proprete = "propre";
        return
            "Nettoyage en cours "."<br>";

    }


    public function visiteguide(){

        foreach ($this->animaux as $animal){
            echo $animal->crier();

        }
        return "voici les animaux de l'enclos "."<br>";
    }
}