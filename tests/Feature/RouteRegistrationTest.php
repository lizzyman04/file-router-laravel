<?php

namespace FileRouter\Laravel\Tests\Feature;

use FileRouter\Laravel\Tests\TestCase;

class RouteRegistrationTest extends TestCase
{
    public function testStaticRoute(): void
    {
        $this->getJson('/about')
            ->assertOk()
            ->assertJson(['route' => 'about']);
    }

    public function testRootRoute(): void
    {
        $this->getJson('/')
            ->assertOk()
            ->assertJson(['route' => 'index']);
    }

    public function testDynamicParamRoute(): void
    {
        $this->getJson('/users/42')
            ->assertOk()
            ->assertJson(['id' => '42', 'method' => 'GET']);
    }

    public function testSecondaryMethodOnSameFile(): void
    {
        $this->putJson('/users/42')
            ->assertOk()
            ->assertJson(['id' => '42', 'method' => 'PUT']);
    }

    public function testMethodNotAllowedIsHandledByLaravel(): void
    {
        // POST isn't declared for users/[id].php -> Laravel returns 405.
        $this->postJson('/users/42')->assertStatus(405);
    }

    public function testCatchAllRoute(): void
    {
        $this->getJson('/files/2024/reports/q1.pdf')
            ->assertOk()
            ->assertJson(['path' => '2024/reports/q1.pdf']);
    }

    public function testUnknownRouteIs404(): void
    {
        $this->getJson('/does-not-exist')->assertNotFound();
    }

    public function testConfiguredMiddlewareIsApplied(): void
    {
        $this->getJson('/users/7')
            ->assertOk()
            ->assertHeader('X-File-Router', 'on');
    }

    public function testCoexistsWithNativeLaravelRoute(): void
    {
        $this->getJson('/native')
            ->assertOk()
            ->assertJson(['route' => 'native']);

        // ...and the file-based route still works alongside it.
        $this->getJson('/about')->assertOk();
    }
}
