<?php 
    namespace RPG\Interfaces;
    use RPG\Races\{Dwarf, Elf, Gobelin, Human, Seleth};

    interface CharacterInferace {
        public function getName(): string;

        public function getRace(): Dwarf|Elf|Gobelin|Human|Seleth;
    }