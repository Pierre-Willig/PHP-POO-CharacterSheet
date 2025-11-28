<?php
    namespace RPG\Interfaces;
    interface RaceInterface {
        public function getBaseHp():int;
        public function getBaseAtk():int;
        public function getBaseMatk():int;
        public function getBaseDef():int;
        public function getBaseMdef():int;
        public function getBaseSpeed():int;
        public function getStrGrowth():float;
        public function getDexGrowth():float;
        public function getConGrowth():float;
        public function getIntGrowth():float;
        public function getWisGrowth():float;
        public function getChaGrowth():float;
        public function getName():string;
        public function getDescription():string;
        public function setBaseHp(int $value): void;
        public function setBaseAtk(int $value): void;
        public function setBaseMatk(int $value): void;
        public function setBaseDef(int $value): void;
        public function setBaseMdef(int $value): void;
        public function setBaseSpeed(int $value):void;
        public function setStrGrowth(float $value):void;
        public function setDexGrowth(float $value):void;
        public function setConGrowth(float $value):void;
        public function setIntGrowth(float $value):void;
        public function setWisGrowth(float $value):void;
        public function setChaGrowth(float $value):void;
        public function setDescription(string $description): void;
        public function setName(string $name): void;

    }