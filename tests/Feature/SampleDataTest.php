<?php

namespace Tests\Feature;

use Tests\TestCase;

class SampleDataTest extends TestCase
{
    public function test_the_accounts_from_the_readme_can_log_in(): void
    {
        $this->seed();

        foreach (['andi', 'budi', 'citra'] as $name) {
            $this->postJson('/api/v1/login', ['email' => "$name@example.com", 'password' => 'password'])->assertOk();
        }
    }
}
