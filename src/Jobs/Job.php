<?php
    namespace RPG\Jobs;
    use RPG\Interfaces\JobInterface;
    abstract class Job implements JobInterface {
        protected string $name, $description;
        protected float $hpGrowth, $atkGrowth, $defGrowth, $matkGrowth, $mdefGrowth, $speedGrowth;
        protected float $strGrowth, $dexGrowth, $conGrowth, $intGrowth, $wisGrowth, $chaGrowth;

        public function __construct($name, $description, $hpGrowth, $atkGrowth, $defGrowth, $matkGrowth, $mdefGrowth, $speedGrowth, $strGrowth, $dexGrowth, $conGrowth, $intGrowth, $wisGrowth, $chaGrowth) {
            $this->name = $name;
            $this->description = $description;
            $this->hpGrowth = $hpGrowth;
            $this->atkGrowth = $atkGrowth;
            $this->defGrowth = $defGrowth;
            $this->matkGrowth = $matkGrowth;
            $this->mdefGrowth = $mdefGrowth;
            $this->speedGrowth = $speedGrowth;
            $this->strGrowth = $strGrowth;
            $this->dexGrowth = $dexGrowth;
            $this->conGrowth = $conGrowth;
            $this->intGrowth = $intGrowth;
            $this->wisGrowth = $wisGrowth;
            $this->chaGrowth = $chaGrowth;
        }

        public function getAtkGrowth(): float {
            return $this->atkGrowth;
        }

        public function setAtkGrowth(float $matkGrowth): void{
            $this->matkGrowth = $matkGrowth;
        }
        public function getMatkGrowth(): float {
            return $this->matkGrowth;
        }

        public function setMatkGrowth(float $atkGrowth): void{
            $this->atkGrowth = $atkGrowth;
        }

        public function getDefGrowth(): float {
            return $this->defGrowth;
        }

        public function setDefGrowth(float $defGrowth): void{
            $this->defGrowth = $defGrowth;
        }
        public function getMdefGrowth(): float {
            return $this->mdefGrowth;
        }

        public function setMdefGrowth(float $mdefGrowth): void{
            $this->mdefGrowth = $mdefGrowth;
        }

        public function getSpeedGrowth(): float {
            return $this->speedGrowth;
        }

        public function setSpeedGrowth(float $value): void{
            $this->speedGrowth = $value;
        }

        public function getHpGrowth(): float {
            return $this->hpGrowth;
        }

        public function setHpGrowth(float $hpGrowth): void{
            $this->hpGrowth = $hpGrowth;
        }

        public function getName(): string{
            return $this->name;
        }

        public function setName(string $name): void{
            $this->name= $name;
        }

        public function getDescription(): string{
            return $this->description;
        }

        public function setDescription(string $description): void{
            $this->description= $description;
        }

        public function getStrGrowth(): float {
            return $this->strGrowth;
        }
        public function getDexGrowth(): float {
            return $this->dexGrowth;
        }
        public function getConGrowth(): float {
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

        public function setStrGrowth(float $strGrowth): void {
            $this->strGrowth = $strGrowth;
        }
        public function setDexGrowth(float $strGrowth): void {
            $this->strGrowth = $strGrowth;
        }
        public function setConGrowth(float $strGrowth): void {
            $this->strGrowth = $strGrowth;
        }
        public function setIntGrowth(float $strGrowth): void {
            $this->strGrowth = $strGrowth;
        }
        public function setWisGrowth(float $strGrowth): void {
            $this->strGrowth = $strGrowth;
        }
        public function setChaGrowth(float $strGrowth): void {
            $this->strGrowth = $strGrowth;
        }
    }