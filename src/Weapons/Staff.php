<?php
    namespace RPG\Weapons;
    use RPG\Weapons\Weapon;

    class Staff extends Weapon {
        public function __construct() {
            parent::__construct("Staff", "A regular staff", "2 Handed Staff", "Blunt/Non Elemental", 8, 30, 2, 1, ["str" => 0, "dex" => 0, "con" => 0, "int" => 0, "wis" => 0, "cha" => 0]);
        }
    }