<?php
    namespace RPG\Weapons;
    use RPG\Weapons\Weapon;

    class Bow extends Weapon {
        public function __construct() {
            parent::__construct("Bow", "A simple oak bow", "2 Handed Ranged Weapon", "Piercing", 18, 0, 2, 1, ["str" => 0, "dex" => 0, "con" => 0, "int" => 0, "wis" => 0, "cha" => 0]);
        }
    }