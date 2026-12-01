<?php

namespace Tests\Feature;

use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request as ClientRequest;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class GraphHopperProxyTest extends TestCase
{
    use RefreshDatabase;

    public function test_proxy_uses_the_server_key_and_preserves_both_route_points(): void
    {
        config(['services.graphhopper.api_key' => 'server-side-test-key']);
        Http::fake([
            'https://graphhopper.com/api/1/route*' => Http::response([
                'info' => ['errors' => []],
                'paths' => [],
            ]),
        ]);

        $user = User::factory()->create();
        $user->addRole(Role::create(['name' => 'user']));

        $this->actingAs($user)
            ->get('/routing/graphhopper?point=-18.9%2C47.5&point=-19.8%2C47.6&instructions=true&type=json&key=browser-key')
            ->assertOk()
            ->assertJsonPath('paths', []);

        Http::assertSent(static function (ClientRequest $request): bool {
            $url = $request->url();

            return substr_count($url, 'point=') === 2
                && str_contains($url, 'key=server-side-test-key')
                && ! str_contains($url, 'browser-key');
        });
    }

    public function test_proxy_rejects_invalid_coordinates_without_contacting_graphhopper(): void
    {
        config(['services.graphhopper.api_key' => 'server-side-test-key']);
        Http::fake();

        $user = User::factory()->create();
        $user->addRole(Role::create(['name' => 'user']));

        $this->actingAs($user)
            ->get('/routing/graphhopper?point=not-coordinates&point=-19.8%2C47.6')
            ->assertUnprocessable();

        Http::assertNothingSent();
    }

    public function test_proxy_reports_missing_server_configuration_without_contacting_graphhopper(): void
    {
        config(['services.graphhopper.api_key' => null]);
        Http::fake();

        $user = User::factory()->create();
        $user->addRole(Role::create(['name' => 'user']));

        $this->actingAs($user)
            ->get('/routing/graphhopper?point=-18.9%2C47.5&point=-19.8%2C47.6')
            ->assertServiceUnavailable();

        Http::assertNothingSent();
    }

    public function test_proxy_requires_authentication(): void
    {
        Http::fake();

        $this->get('/routing/graphhopper?point=-18.9%2C47.5&point=-19.8%2C47.6')
            ->assertRedirect('/login');

        Http::assertNothingSent();
    }
}
