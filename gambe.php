<?php

abstract class Gambe{
    abstract public function move();
}

class Volo extends Gambe{
    public function move(){
        echo "Verso l'infinito e oltre \n";
    }
}
class Ipervelocità extends Gambe{
    public function move(){
        echo "You can't see me \n";
    }
}