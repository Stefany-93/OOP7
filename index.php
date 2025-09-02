<?php

require('bracciodx.php');
require('bracciosx.php');
require('gambe.php');

class IronMan{

    public $attack1;
    public $attack2;
    public $move;
    public static $count = 0;

    public function __construct(BraccioDestro $_attack1, BraccioSinistro $_attack2, Gambe $_move){
        $this->attack1 = $_attack1;
        $this->attack2 = $_attack2;
        $this->move = $_move;
        self::$count++;
    }

    public function attack1(){
        $this->attack1->attack1();
    }

    public function attack2(){
        $this->attack2->attack2();
    }

    public function move(){
        $this->move->move();
    }

    public static function howManyIronMan(){
        return "Il mio esercito è composto da " . self::$count . " Iron Man. \n";
    }

}

$ironman1 = new IronMan(new Razzo, new RaggioMortale, new Volo);
$ironman2 = new IronMan(new RepulsoreEsplosivo, new ArmaturaSovraccarica, new Ipervelocità);
$ironman3 = new IronMan(new Razzo, new ArmaturaSovraccarica, new Volo);
$ironman4 = new IronMan(new RepulsoreEsplosivo, new RaggioMortale, new Ipervelocità);

$ironman1->attack1();
$ironman2->attack2();
$ironman3->move();
$ironman4->attack1();

echo IronMan::howManyIronMan();

