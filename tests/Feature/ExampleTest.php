<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_returns_a_successful_response(): void
    {
        Http::fake([
            'mycompany.pe/*' => Http::response([]),
            '*' => Http::response('', 200),
        ]);

        $response = $this->get(route('home'));

        $response->assertOk();
    }
}
