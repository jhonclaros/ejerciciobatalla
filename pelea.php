<?php
class Heroe{
    public $nombre;
    public $vida;
    public $dañoMin;
    public $dañoMax;
    public $defensa ;
    

    public function __construct($nombre, $vida, $dañoMin,$dañoMax, $defensa )
    {
        $this->nombre= $nombre;
        $this->vida= $vida;
        $this->dañoMin= $dañoMin;
        $this->dañoMax= $dañoMax;
        $this->defensa = $defensa;
        
    }
    

    public function Atacar($enemigo){
        
        $daño = rand($this->dañoMin, $this->dañoMax);
        $enemigo -> vida -= $daño;
        echo $this->nombre." ataca a ".$enemigo->nombre.PHP_EOL;
        echo $this->nombre." hace un daño de ".$daño.PHP_EOL;
        echo $this->nombre." tiene una vida de ".$this->vida.PHP_EOL;
        echo $enemigo->nombre." tiene una vida de ".$enemigo->vida.PHP_EOL;

        sleep(1);

        echo PHP_EOL;
        
    
    
        
       
    }
    public function VIvo(){
        return $this->vida >0;
    }
    
    

}
$w = new Heroe("Wolverine",(int)readline("ingrese la vida de Wolverine "),10,120,25);

$d = new Heroe("Deadpool",(int)readline("ingrese la vida de Deadpool "),10,100,20);


echo "LA BATALLA INICIA  ".PHP_EOL;
while($w->VIvo()&& $d->VIvo()){
$w-> Atacar($d);
$d-> Atacar($w);

if($w->VIvo()){
    echo "el ganador es ".$w->nombre . " con ". $w->vida . " de vida restante.". PHP_EOL;
}else{
    echo "el ganador es ".$d->nombre . " con ". $d->vida . " de vida restante.". PHP_EOL;
}

}
