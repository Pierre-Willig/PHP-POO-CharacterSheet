<?php
    namespace RPG\Jobs;
    use RPG\Jobs\Job;

    class WhiteMage extends Job {
        public function __construct(){
            parent::__construct("White Mage", "Healer extraordinaire", 2.5, 1.3, 2.8, 3.5, 4, 4, 0.2, 0.25, 0.34, 0.36, 0.5, 0.45);
        }
    }