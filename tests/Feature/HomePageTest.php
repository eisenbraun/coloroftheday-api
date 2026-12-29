<?php

namespace Tests\Feature;

use Tests\TestCase;

class HomePageTest extends TestCase
{
    public function test_home_page_loads(): void
    {
        $this->get('/')->assertOk()->assertSee('Color of the Day')->assertSee('/api/v2');
    }

    public function test_home_page_credits_the_author(): void
    {
        $this->get('/')->assertSeeText('API by Michael Eisenbraun');
    }
}
