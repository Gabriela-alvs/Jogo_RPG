<?php

namespace app\Http\classes\RPG;

use App\Http\classes\RPG\character;

class Jogador extends character
{
    protected int $experience;
    public function __construct(string $name, int $life, int $attack)
    {
        parent::__construct($name, $life, $attack);

        $this->experience = 0;
    }
    public function gainExperience(int $experience): string 
    {
        $this->experience += $experience;
        return "{$this->life} ganhou {$experience} de experiência.";
    }
    public function atacar(): string
    {
        $damage=$this->atacar()*2;
        return "{this->nome} atacou e causou {$damage} de dano";
    }
}