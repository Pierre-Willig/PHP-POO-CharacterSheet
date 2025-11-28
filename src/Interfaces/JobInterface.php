<?php 
    namespace RPG\Interfaces;
    interface JobInterface {
        public function getName(): string;
        public function getDescription(): string;
        public function getHpGrowth(): float;
        public function getAtkGrowth(): float;
        public function getMatkGrowth(): float;
        public function getDefGrowth(): float;
        public function getMdefGrowth(): float;
        public function getSpeedGrowth(): float;
        public function getStrGrowth(): float;
        public function getDexGrowth(): float;
        public function getConGrowth(): float;
        public function getIntGrowth(): float;
        public function getWisGrowth(): float;
        public function getChaGrowth(): float;
        public function setName(string $name): void;
        public function setDescription(string $description): void;
        public function setHpGrowth(float $hpGrowth): void;
        public function setatkGrowth(float $atkGrowth): void;
        public function setMatkGrowth(float $matkGrowth): void;
        public function setDefGrowth(float $defGrowth): void;
        public function setMdefGrowth(float $mdefGrowth): void;
        public function setSpeedGrowth(float $speedGrowth): void;
        public function setStrGrowth(float $strGrowth): void;
        public function setDexGrowth(float $dexGrowth): void;
        public function setConGrowth(float $conGrowth): void;
        public function setIntGrowth(float $intGrowth): void;
        public function setWisGrowth(float $wisGrowth): void;
        public function setChaGrowth(float $chaGrowth): void;
    }