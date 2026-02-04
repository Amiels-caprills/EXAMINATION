<?php
namespace App;
use Exception;
class Fusee {
    private $nom;
    private $niveauCarburant = 0;
    private $equipage = [];
    private $estLancee = false;

    public function __construct($nom) {
        $this->nom = $nom;
    }
    public function getNom() {
        return $this->nom;
    }
    public function ajouterCarburant($litres) {
        if ($litres < 0) {
            throw new Exception("Pas de siphonage de carburant autorisé !");
        }
        $this->niveauCarburant += $litres;
    }

    public function embarquerAstronaute($nom) {
        if (in_array($nom, $this->equipage)) {
            throw new Exception("L'astronaute $nom est déjà à bord.");
        }
        $this->equipage[] = $nom;
    }
    public function getEquipage() {
        return $this->equipage;
    }
    public function decoller() {
        if($this-> niveauCarburant < 100) {
            return "Echec";
        }
        $this->estLancee = true;
        return "Succès";
    }
    public function CalculerPortee($fuel) {
        return $this->$fuel*2.5;
    }



}