<?php

use App\Fusee;

use PHPUnit\Framework\TestCase;


class FuseeTest extends TestCase{
    public function testEtatinitial()
    {
        $Ariane = new Fusee("Ariane");
        $this->assertEquals('Ariane', $Ariane->getNom());
        $this->assertEmpty($Ariane->getEquipage());
    }

    public function testErreurCarburant()
    {
        $this->expectException(\Exception::class);

        $fusee = new Fusee("Ariane");

        $fusee->ajouterCarburant(10);
    }

    public function fournisseurPortee() {
        return [
            [0,0],
            [100,250],
            [1000,2500],
        ];
    }

    public function testEquipage()
    {
        $Fusee = new Fusee("Ariane");

        $Fusee->embarquerAstronaute("Thomas");
        $this->assertContains("Thomas",$Fusee->getEquipage());
    }

    #[DataProvider('fournisseurPortee')]

    public function testCalculPortee($litres,$attendu){
        $fusee = new Fusee("Ariane");
        $fusee->ajouterCarburant($litres);
        $this->assertEquals($attendu,$fusee->calculerportee($litres));

    }

}