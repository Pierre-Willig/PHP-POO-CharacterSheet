<?php
    namespace RPG\Races;
    use RPG\Races\Race;

    class Human extends Race {
        public function __construct() {
            parent::__construct("Human","La base de la base",25,8,16, 8, 8, 8, 0.35, 0.35, 0.35, 0.35, 0.35, 0.35, 3, 3, 3, 4, 4, 3);
        }
    }