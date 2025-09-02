<?php

abstract class BraccioSinistro{
    abstract public function attack2();
}

class RaggioMortale extends BraccioSinistro{
    public function attack2(){
        echo "Zium zium \n";
    }
}

class ArmaturaSovraccarica extends BraccioSinistro{
    public function attack2(){
        echo "Putenza \n";
    }
}