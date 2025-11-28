<?php
    namespace RPG\Races;
    use RPG\Races\Race;

    class Elf extends Race {
        public function __construct() {
            parent::__construct("Elf","Oreilles pointues, turlututu",28,12,14, 15, 12, 15, 0.3, 0.5, 0.35, 0.4, 0.45, 0.35, 1, 4, 2, 5, 4, 3);
        }
    }