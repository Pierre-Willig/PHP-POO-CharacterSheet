<?php
    namespace RPG\Jobs;
    use RPG\Jobs\Job;

    class Ninja extends Job {
        public function __construct(){
            parent::__construct("Ninja", "Sneaky sneaky, poke poke, you're dead", 3, 4.5, 4.5, 3.5, 2.5, 5, 0.25, 0.5, 0.35, 0.3, 0.4, 0.35);
        }
    }