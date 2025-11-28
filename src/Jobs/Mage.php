<?php
    namespace RPG\Jobs;
    use RPG\Jobs\Job;

    class Mage extends Job{
        public function __construct(){
            parent::__construct("Mage", "I cast Fireball", 2, 1, 2.5, 3, 2.5, 2, 0.1, 0.3, 0.22, 0.5, 0.4, 0.35);
        }
    }