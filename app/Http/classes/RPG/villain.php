<?php

namespace app\Http\classes\RPG;

abstract class Villain extends character {
    private int $experiencia;
    private array $lootTable = [];

     public function __construct(string $name, int $life, int $attack)
    {
        $this->name = $name;
        $this->life = $life;
        $this->attack = $attack;
    }

    abstract public function attack():string;

    public function receiveDamage(int $damage):string {
        $this->life -= $damage;
        if ($this->life <= 0) {
            return "O vilão " . $this->name . " foi derrotado";
        }

        return "O vilão " . $this->name . " recebeu " . $damage . " de dano. Vida atual: " . $this->life;
    }

    public function getName():string {
        return $this->name;
    }
    public function dropExperience(): int {
        return $this->experiencia;
    }
    public function dropItems(): array {
        $itensDropados = [];
        foreach ($this->lootTable as $drop) {
            $item = $drop['item'];
            $chance = $drop ['drop'];
            $sorteio = rand(1, 3);
            if ($sorteio <= $chance) {
                $itensDropados[] = $item;
            }
        }
        return $itensDropados;
    }
}