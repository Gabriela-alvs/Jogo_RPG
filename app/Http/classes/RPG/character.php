<?php

/* Classe Abstrata Personagem */

namespace app\Http\classes\RPG;

abstract class character {
    protected string $name;
    protected int $life;
    protected int $attack;

    public function __construct(string $name, int $life, int $attack)
    {
        $this->name = $name;
        $this->life = $life;
        $this->attack = $attack;        
    }
    
    abstract public function atacar():string;

    public function receberDano(int $damage):string {
        $this->life -= $damage;
        if ($this->life <=0) {
            return "O Personagem" . 
            $this->name . " foi derrotado";
        }
        return "o Personagem" . $this->name . "recebeu" . $damage . "de dano. Vida atual:" . $this->life;
    }

    public function getNome():string {
        return $this->name;
    }
}