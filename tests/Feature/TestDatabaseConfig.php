<?php

namespace Tests\Feature;

/** Adds the "tests" group CodeIgniter requires, copied from the default connection. */
class TestDatabaseConfig extends \Config\Database
{
    public array $tests = [];

    public function __construct()
    {
        parent::__construct();
        // Env overrides (database.default.*) only apply to a class named Database.
        $this->default = (new \Config\Database())->default;
        $this->tests   = $this->default;
    }
}
