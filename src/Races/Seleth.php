<?php
    namespace RPG\Races;
    use RPG\Races\Race;

    class Seleth extends Race {
        public function __construct() {
            parent::__construct("Seleth","Scaly !",45,9,18, 7, 8, 10, 0.4, 0.3, 0.4, 0.3, 0.35, 0.5, 5, 3, 4, 3, 3, 5);
        }
    }