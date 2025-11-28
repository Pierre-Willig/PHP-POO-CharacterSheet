<?php
    namespace RPG\Weapons;
    use RPG\Weapons\Weapon;

    class GreatSword extends Weapon {
        public function __construct() {
            parent::__construct("GreatSword", "A mighty blade", "2 Handed Sword", "Slashing", 25, 0, 2, 1, ["str" => 0, "dex" => 0, "con" => 0, "int" => 0, "wis" => 0, "cha" => 0]);
        }

        public function getName(): string
        {
            return $this->name;
        }

        public function getAtk(): int{
            return $this->atk;
        }

        public function getMatk(): int
        {
            return $this->matk;
        }

        public function getDamageType(): string {
            return $this->damageType;
        }
        public function getDescription(): string {
            return $this->description;
        }
        public function getHands(): int {
            return $this->hands;
        }
        public function getLevelRequirement(): int {
            return $this->levelRequirement;
        }
        public function getType(): string {
            return $this->type;
        }
        public function getStatRequirements(): array { 
            return $this->statRequirements;
        }
    }