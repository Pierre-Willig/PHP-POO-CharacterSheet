<?php
    namespace RPG\Races;
    use RPG\Races\Race;

    class Gobelin extends Race {
        public function __construct() {
            parent::__construct("Gobelin","Petit et vert, pue un peu",25,20,10, 9, 7, 15, 0.1, 0.5, 0.25, 0.25, 0.3, 0.5, 2, 5, 1, 1, 2, 5);
        }
    }