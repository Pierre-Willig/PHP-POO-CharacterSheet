<?php 
    namespace RPG\Characters;
    use RPG\Characters\Character;
    use RPG\Jobs\{Archer, Paladin, Ninja, Mage};
    use RPG\Weapons\{GreatSword, Staff, Wakizashi, Bow};
    class BattleCharacter extends Character { 
        private $job;
        private $mainHand;
        private int $level, $effectiveLevel, $exp, $hp, $atk, $def, $matk, $mdef, $speed;
        private array $stats = [];
        private array $statRate = [];

        public function __construct(string $nom, string $raceName, string $jobName, int $level = 1, int $exp = 0) {
            parent::__construct($nom, $raceName);
            $this->level = $level;
            $this->level >= 80 ? $this->effectiveLevel = 80 : $this->effectiveLevel = $this->level;
            $this->exp = $exp;
            $this->job = match($jobName) {
                "Paladin" => new Paladin(),
                "Ninja" => new Ninja(),
                "Archer" => new Archer(),
                "Mage" => new Mage(),
            };
            $this->statRate["str"] = $this->job->getStrGrowth() + $this->race->getStrGrowth();
            $this->statRate["dex"] = $this->job->getDexGrowth() + $this->race->getDexGrowth();
            $this->statRate["con"] = $this->job->getConGrowth() + $this->race->getConGrowth();
            $this->statRate["int"] = $this->job->getIntGrowth() + $this->race->getIntGrowth();
            $this->statRate["wis"] = $this->job->getWisGrowth() + $this->race->getWisGrowth();
            $this->statRate["cha"] = $this->job->getChaGrowth() + $this->race->getChaGrowth();
            foreach ($this->statRate as $key => $value) {
                if ($value > 0.99) {
                    $this->statRate[$key] = "★★★";
                } else if ($value > 0.9) {
                    $this->statRate[$key] = "★★";
                } else if ($value > 0.8) {
                    $this->statRate[$key] = "★";
                } else if ($value > 0.7) {
                    $this->statRate[$key] = "A";
                } else if ($value > 0.6) {
                    $this->statRate[$key] = "B";
                } else if ($value > 0.5) { 
                    $this->statRate[$key] = "C";
                } else {
                    $this->statRate[$key] = "D";
                }
            }
            $this->stats["str"] = $this->race->getBaseStr() + ($this->job->getStrGrowth() + $this->race->getStrGrowth()) * $this->effectiveLevel;
            $this->stats["dex"] = $this->race->getBaseDex() + ($this->job->getDexGrowth() + $this->race->getDexGrowth()) * $this->effectiveLevel;
            $this->stats["con"] = $this->race->getBaseCon() + ($this->job->getConGrowth() + $this->race->getConGrowth()) * $this->effectiveLevel;
            $this->stats["int"] = $this->race->getBaseInt() + ($this->job->getIntGrowth() + $this->race->getIntGrowth()) * $this->effectiveLevel;
            $this->stats["wis"] = $this->race->getBaseWis() + ($this->job->getWisGrowth() + $this->race->getWisGrowth()) * $this->effectiveLevel;
            $this->stats["cha"] = $this->race->getBaseCha() + ($this->job->getChaGrowth() + $this->race->getChaGrowth()) * $this->effectiveLevel;
            $this->mainHand = match($jobName) {
                "Paladin" => new GreatSword(),
                "Ninja" => new Wakizashi(),
                "Archer" => new Bow(),
                "Mage" => new Staff()
            };
            $this->hp = round($this->job->getHpGrowth() * $this->effectiveLevel) + round($this->stats["con"]*5) + $this->race->getBaseHP();
            if (is_a($this->mainHand, GreatSword::class)) {
                $this->atk = round($this->job->getAtkGrowth() * $this->effectiveLevel) + round($this->stats["str"]*1.7) + $this->race->getBaseAtk() + $this->mainHand->getAtk();
            } else {
                $this->atk = round($this->job->getAtkGrowth() * $this->effectiveLevel) + round($this->stats["dex"]*2) + $this->race->getBaseAtk() + $this->mainHand->getAtk();
            }
            $this->def = round($this->job->getDefGrowth() * $this->effectiveLevel) + round($this->stats["con"]*4) + $this->race->getBaseDef();
            $this->matk = round($this->job->getMatkGrowth() * $this->effectiveLevel) + round($this->stats["int"]*2.25) + $this->race->getBaseMatk() + $this->mainHand->getMatk();
            $this->mdef = round($this->job->getMdefGrowth() * $this->effectiveLevel) + round($this->stats["wis"]*5) + $this->race->getBaseMdef();
            $this->speed = round($this->job->getSpeedGrowth() * $this->effectiveLevel) + round($this->stats["dex"]*5) + $this->race->getBaseSpeed();
        }

        public function getHp() :int {
            return $this->hp;
        }
        
        public function setHpByLevel(int $value): void{
            $this->hp = $this->job->getHpGrowth() * $this->effectiveLevel + round($this->stats["con"]*5) + $this->race->getBaseHP();
        }

        public function setHp(int $value): void {
            $this->hp = $value;
        }

        public function getLevel(): int{
            return $this->level;
        }

        public function getEffectiveLevel(): int{
            return $this->effectiveLevel;
        }

        public function getJob(): Paladin|Ninja|Mage|Archer{
            return $this->job;
        }
        
        public function getDef(): int{
            return $this->def;
        }
        public function getAtk(): int{
            return $this->atk;
        }

        public function getMdef(): int{
            return $this->mdef;
        }

        public function getMatk(): int {
            return $this->matk;
        }

        public function getSpeed(): int{
            return $this->speed;
        }

        public function getStats(): array{
            return $this->stats;
        }

        public function getStatRate(): array{
            return $this->statRate;
        }

        public function getMainHand(): GreatSword|Staff|Wakizashi|Bow{
            return $this->mainHand;
        }

        public function attack(BattleCharacter $target): int{
            return round($this->atk * 0.8 - $target->getDef()/2);
        }
        public function mAttack(BattleCharacter $target): int{
            return round(($this->matk *1.2 - $target->getMdef()/2));
        }
    }