<?php
namespace Safari\Animaux;

class Animal
{
    public $nom;
    public $poids;
    public $estmalade;

    public function __construct($nom, $poids, $estmalade )
    {
        $this->nom = $nom;
        $this->poids = $poids;
        $this->estmalade = $estmalade;
    }

    public function manger()
    {
        return "L'animal mange.<br>";
    }

    public function sesoigne()
    {
        $this->estmalade = false;
        return $this->nom . " est maintenant en pleine santé !<br>";
    }

    public function crier()
    {
        return "L'animal crie.<br>";
    }
}