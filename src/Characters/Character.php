<?php
    namespace RPG\Characters;
    use RPG\Interfaces\CharacterInferace;
    use RPG\Races\{Dwarf, Seleth, Elf, Human, Gobelin};
    abstract class Character implements CharacterInferace {
        protected $nom;
        protected $race;

        public function __construct($nom, $raceName) {
            $this->nom = $nom;
            $this->race = match ($raceName) {
                "Elf" => new Elf(),
                "Dwarf" => new Dwarf(),
                "Human" => new Human(),
                "Gobelin" => new Gobelin(),
                "Seleth" => new Seleth()
            };
        }
        public function getName(): string{
            return $this->nom;
        }

        public function getRace(): Dwarf|Elf|Gobelin|Human|Seleth {
            return $this->race;
        }
    }