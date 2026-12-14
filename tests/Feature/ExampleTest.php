<?php

namespace Tests\Feature;

use Tests\TestCase;

class ExampleTest extends TestCase
{
    public function test_home_page_renders_the_rakit_labs_site(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('RakitdiLabs');
        $response->assertSee('/img/hero-a.jpg', false);
        $response->assertSee('wa.me/6283172181333', false);
    }
}
