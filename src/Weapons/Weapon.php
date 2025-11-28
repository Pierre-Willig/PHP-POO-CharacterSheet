<?php
    namespace RPG\Weapons;
    use RPG\Interfaces\WeaponInterface;

    abstract class Weapon implements WeaponInterface {
        protected string $name, $description, $type, $damageType;
        protected int $atk, $matk, $hands, $levelRequirement;
        protected array $statRequirements = [];

        public function __construct(string $name, string $description, string $type, string $damageType, int $atk, int $matk, int $hands, int $levelRequirement, array $statRequirements) {
            $this->name = $name;
            $this->description = $description;
            $this->type = $type;
            $this->atk = $atk;
            $this->matk = $matk;
            $this->hands = $hands;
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