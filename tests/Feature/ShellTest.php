<?php

use App\Models\User;
use Inertia\Testing\AssertableInertia as Assert;

it('renders the application shell for authenticated users', function () {
    $this->actingAs(User::factory()->create());

    $response = $this->get(route('catat'));

    $response->assertOk();
    $response->assertInertia(fn (Assert $page) => $page->component('shell'));
});
