<?php 

namespace app\Http\Controllers;

use Illuminate\Http\Request; 
use Illuminate\Routing\Controller; 

use app\Httpttp\classes\RPG\player;
use app\Httpttp\classes\RPG\weapon;
use app\Http\classes\RPG\Villain;


class rpgcontroller extends Controller
{

    public function simularcombate(): view
    {

        $hero = new player('gandalf', 200, 30);
        $wand = new weapon(name:'varinha magica', weight:5.0, additionaldamage:50);
        $voldemort = new villain('voldemort maligno', 60, 10, 'voldemort', 25);

        $hero->equipitem($wand);
        $resulte = $hero->attack();
        $damage_monster = 70;
        $resulte_damage = $voldemort->receivedamage($damage_monster);
        $drop_item = $voldemort->dropitem();

        return view(view: 'combate', data: [
          'hero_name' => $hero->getname(),
          'status_attack' => $resulte,
          'status_voldemort' => $resulte_damage,
          'status_loot' => $drop_item            
        ]);
    }
}