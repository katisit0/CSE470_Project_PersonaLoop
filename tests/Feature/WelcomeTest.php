<?php

namespace Tests\Feature;

use Tests\TestCase;

class WelcomeTest extends TestCase
{
    public function test_the_landing_page_is_displayed(): void
    {
        $this->get('/')->assertOk()->assertSee('PersonaLoop')->assertSee(route('register'));
    }
}
