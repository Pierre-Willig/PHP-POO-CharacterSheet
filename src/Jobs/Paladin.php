<?php
    namespace RPG\Jobs;
    use RPG\Jobs\Job;

    class Paladin extends Job {
        public function __construct(){
            parent::__construct("Paladin", "Le protecteur du peuple", 5, 2.5, 5, 2.5, 4, 3, 0.4, 0.15, 0.5, 0.3, 0.4, 0.5);
        }
    }