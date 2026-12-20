<?php

namespace Tests\Feature;

// use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    /**
     * A basic test example.
     */
    public function test_the_application_returns_a_successful_response(): void
    {
        // L'accueil redirige vers la connexion, qui s'affiche.
        $this->get('/')->assertRedirect(route('login'));
        $this->get('/login')->assertStatus(200);
    }
}
