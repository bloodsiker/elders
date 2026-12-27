<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    /**
     * A basic test example.
     *
     * @return void
     */
    public function testBasicTest()
    {
        // «Вечность» (site root) needs `eternum:import` data, «Сказание» lives on migrations
        $response = $this->get('/skazanie');

        $response->assertStatus(200);
    }

    public function testLegacySkazanieUrlsRedirectPermanently()
    {
        $this->get('/monsters')->assertStatus(301)->assertRedirect('/skazanie/monsters');
        $this->get('/item/3?x=1')->assertStatus(301)->assertRedirect('/skazanie/item/3?x=1');
    }
}
