<?php

    interface TableInterface
    {
        public function save(array $data);
    }

    interface LogInterface
    {
        public function log(string $massage);
    }

    class Table implements TableInterface, LogInterface
    {
        public function save(array $data)
        {
            return "Save method from table class";
        }

        public function log(string $massage)
        {
            return $massage . "\n";
        }
    }

    echo (new Table)->log("Interface from log Interface");
    echo (new Table)->save([]);