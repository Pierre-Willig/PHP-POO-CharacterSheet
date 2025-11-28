<?php 
    namespace RPG\Races;
    use RPG\Interfaces\RaceInterface; 
    abstract class Race implements RaceInterface {
        protected string $name, $description;
        protected int $baseHP, $baseAtk, $baseDef, $baseMatk, $baseMdef, $baseSpeed, $baseStr, $baseDex, $baseCon, $baseInt, $baseWis, $baseCha;
        protected float $strGrowth, $dexGrowth, $conGrowth, $intGrowth, $wisGrowth, $chaGrowth;
        
        public function __construct($name, $description, $baseHP, $baseAtk, $baseDef, $baseMatk, $baseMdef, $baseSpeed, $strGrowth, $dexGrowth, $conGrowth, $intGrowth, $wisGrowth, $chaGrowth, $baseStr, $baseDex, $baseCon, $baseInt, $baseWis, $baseCha) { 
            $this->name = $name;
            $this->description = $description;
            $this->baseHP = $baseHP;
            $this->baseAtk = $baseAtk;
            $this->baseDef = $baseDef;
            $this->baseMatk = $baseMatk;
            $this->baseMdef = $baseMdef;
            $this->baseSpeed = $baseSpeed;
            $this->strGrowth = $strGrowth;
            $this->dexGrowth = $dexGrowth;
            $this->conGrowth = $conGrowth;
            $this->intGrowth = $intGrowth;
            $this->wisGrowth = $wisGrowth;
            $this->chaGrowth = $chaGrowth;
            $this->baseStr = $baseStr;
            $this->baseDex = $baseDex;
            $this->baseCon = $baseCon;
            $this->baseInt = $baseInt;
            $this->baseWis = $baseWis;
            $this->baseCha = $baseCha;
        }

         public function getName(): string {
            return $this->name;
        }

        public function getDescription(): string {
            return $this->description;
        }

        public function getBaseHP(): int {
            return $this->baseHP;
        }

        public function getBaseDef(): int {
            return $this->baseDef;
        }
        public function getBaseMdef(): int {
            return $this->baseMdef;
        }
        public function getBaseAtk(): int {
            return $this->baseAtk;
        }
        public function getBaseMatk(): int {
            return $this->baseMatk;
        }

        public function getBaseStr(): int {
            return $this->baseStr;
        }
        public function getBaseDex(): int {
            return $this->baseDex;
        }
        public function getBaseCon(): int {
            return $this->baseCon;
        }
        public function getBaseInt(): int {
            return $this->baseInt;
        }
        public function getBaseWis(): int {
            return $this->baseWis;
        }
        public function getBaseCha(): int {
            return $this->baseCha;
        }
        public function getBaseSpeed(): int {
            return $this->baseSpeed;
        }

        public function getStrGrowth(): float {
            return $this->strGrowth;
        }

        public function getDexGrowth(): float {
            return $this->dexGrowth;
        }
        public function getconGrowth(): float {
            return $this->conGrowth;
        }
        public function getIntGrowth(): float {
            return $this->intGrowth;
        }
        public function getWisGrowth(): float {
            return $this->wisGrowth;
        }
        public function getChaGrowth(): float {
            return $this->chaGrowth;
        }
        public function setName(string $name): void {
            $this->name = $name;
        }

        public function setDescription(string $description): void {
            $this->description = $description;
        }

        public function setBaseHP(int $baseHP): void {
            $this->baseHP = $baseHP;
        }

        public function setBaseDef(int $baseDef): void {
            $this->baseDef = $baseDef;
        }

        public function setBaseAtk(int $baseAtk): void {
            $this->baseAtk = $baseAtk;
        }
        
        public function setBaseMatk(int $value): void {
            $this->baseMatk = $value;
        }
        public function setBaseMdef(int $baseMdef): void {
            $this->baseMdef = $baseMdef;
        }
        
        public function setBaseSpeed(int $value): void{
            $this->baseSpeed = $value;
        }

        public function setStrGrowth(float $value): void {
            $this->strGrowth = $value;
        }
        public function setDexGrowth(float $value): void {
            $this->dexGrowth = $value;
        }
        public function setConGrowth(float $value): void {
            $this->conGrowth = $value;
        }
        public function setIntGrowth(float $value): void {
            $this->intGrowth = $value;
        }
        public function setWisGrowth(float $value): void {
            $this->wisGrowth = $value;
        }
        public function setChaGrowth(float $value): void {
            $this->chaGrowth = $value;
        }


    }