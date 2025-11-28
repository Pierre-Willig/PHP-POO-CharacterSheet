<?php
    namespace RPG\Weapons;
    use RPG\Weapons\Weapon;

    class Wakizashi extends Weapon {
        public function __construct() {
            parent::__construct("Wakizashi", "A short eastern sword", "1 Handed Blade", "Slashing", 33, 0, 1, 1, ["str" => 0, "dex" => 0, "con" => 0, "int" => 0, "wis" => 0, "cha" => 0]);
        }
    }