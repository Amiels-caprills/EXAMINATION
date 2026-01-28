<?php
spl_autoload_register(function ($class) {
    $file = str_replace('\\', '/', $class).'.php';
    if(file_exists($file)) require $file;
});

use Safari\Animaux\Animal;
use Safari\Animaux\lion;
use Safari\Animaux\perroquet;
use Safari\Parc\enclos;

$Enclos = new enclos();

$Enclos->capaciteMax=3;

$lion = new Lion("Simba", 190, false);

$perroquets1 = new perroquet("Rio", 2, false);


$perroquets2 = new perroquet("jago", 2, false);

$lou = new animal();
$lou->nom = "alpha";
$lou->poids = 110;


