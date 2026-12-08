<?php

namespace Tests\Feature;

use Tests\TestCase;

class DeploymentTest extends TestCase
{
    public function test_links_stay_https_behind_a_trusted_proxy(): void
    {
        config(['trustedproxy.proxies' => '*']);

        $this->get('/about', ['X-Forwarded-Proto' => 'https'])
            ->assertOk()
            ->assertSee('https://localhost/', false);
    }

    public function test_forwarded_headers_are_ignored_without_a_trusted_proxy(): void
    {
        config(['trustedproxy.proxies' => null]);

        $this->get('/about', ['X-Forwarded-Proto' => 'https'])
            ->assertOk()
            ->assertDontSee('https://localhost/', false);
    }
}
