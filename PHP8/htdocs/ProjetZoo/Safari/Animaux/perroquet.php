<?php
namespace Safari\Animaux;
class perroquet extends Animal{
    public function crier()
    {
        parent::crier();
        return "Coco veut un gateau ! ".this->$nom."<br>";
    }
    public function voler(){
        return "Le perrroquet s'envole "."<br>";
    }
}