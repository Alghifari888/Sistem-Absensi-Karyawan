<?php

test('registration screen is disabled and returns 404', function () {
    $response = $this->get('/register');

    $response->assertStatus(404);
});

test('registration endpoint is disabled and returns 404', function () {
    $response = $this->post('/register', [
        'name' => 'Test User',
        'email' => 'test@gmail.com',
        'password' => 'Password123*',
        'password_confirmation' => 'Password123*',
    ]);

    $this->assertGuest();
    $response->assertStatus(404);
});
