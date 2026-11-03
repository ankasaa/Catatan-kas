<?php

use Inertia\Testing\AssertableInertia as Assert;

it('renders the empty application shell', function () {
    $response = $this->get(route('home'));

    $response->assertOk();
    $response->assertInertia(fn (Assert $page) => $page->component('shell'));
});
