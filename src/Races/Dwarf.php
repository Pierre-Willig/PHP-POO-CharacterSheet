<?php
    namespace RPG\Races;
    use RPG\Races\Race;

    class Dwarf extends Race{
        public function __construct() {
            parent::__construct("Dwarf","Grosse barbe, aime les cailloux",50,9,20, 6, 13, 7, 0.5, 0.25, 0.5, 0.3, 0.25, 0.3, 3, 2, 5, 2, 2, 3);
        }
       
    }