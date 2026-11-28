<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_pages_load_with_demo_data(): void
    {
        $this->seed();

        foreach (['/', '/rooms', '/rooms/1', '/house-rules', '/applications/track', '/login', '/owner/login'] as $url) {
            $this->get($url)->assertOk();
        }
    }
}
