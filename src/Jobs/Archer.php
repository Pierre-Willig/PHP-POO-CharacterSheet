<?php
    namespace RPG\Jobs;
    use RPG\Jobs\Job;

    class Archer extends Job {
        public function __construct(){
            parent::__construct("Archer", "Pew pew bang bang", 2.2, 3.5, 3.5, 1.5, 2, 3, 0.25, 0.5, 0.1525, 0.3, 0.35, 0.3);
        }
    }