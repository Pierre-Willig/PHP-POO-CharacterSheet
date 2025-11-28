<?php
    namespace RPG\Interfaces;
    interface WeaponInterface {

        public function getName(): string;
        public function getDescription(): string;
        public function getType(): string;
        public function getDamageType(): string;
        public function getAtk(): int;
        public function getMatk(): int;
        public function getHands(): int;
        public function getLevelRequirement(): int;
        public function getStatRequirements(): array;
    }