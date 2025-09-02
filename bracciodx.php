<?php

abstract class BraccioDestro{
    abstract public function attack1();
}

class Razzo extends BraccioDestro{
    public function attack1(){
        echo "Boom boom \n";
    }
}

class RepulsoreEsplosivo extends BraccioDestro{
    public function attack1(){
        echo "Frizzz \n";
    }
}