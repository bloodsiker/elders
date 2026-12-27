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

    public function testEternumSurvivesMissingImportAfterFreshDeploy()
    {
        // test DB has no eternum_* tables, exactly like production before the first `eternum:import`
        $this->get('/')->assertStatus(200)->assertSee('Данные справочника загружаются');
        $this->get('/eternum/monsters')->assertStatus(503);
        $this->get('/sitemap.xml')->assertStatus(200)->assertDontSee('eternum-');
        $this->get('/robots.txt')->assertStatus(200)->assertSee('Sitemap:');
    }

    public function testLegacySkazanieUrlsRedirectPermanently()
    {
        $this->get('/monsters')->assertStatus(301)->assertRedirect('/skazanie/monsters');
        $this->get('/item/3?x=1')->assertStatus(301)->assertRedirect('/skazanie/item/3?x=1');
    }
}
