<?php

it('redirects the root to the dashboard', function () {
    $response = $this->get('/');

    $response->assertRedirect(route('dashboard'));
});

it('redirects unauthenticated users from the dashboard to login', function () {
    $response = $this->get('/dashboard');

    $response->assertRedirect(route('login'));
});