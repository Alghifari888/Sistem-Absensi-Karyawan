<?php

test('forgot password routes are disabled and return 404', function () {
    $this->get('/forgot-password')->assertStatus(404);
    $this->post('/forgot-password', ['email' => 'user@gmail.com'])->assertStatus(404);
    $this->get('/reset-password/dummy-token')->assertStatus(404);
    $this->post('/reset-password', [
        'token' => 'dummy-token',
        'email' => 'user@gmail.com',
        'password' => 'Password123*',
        'password_confirmation' => 'Password123*',
    ])->assertStatus(404);
});
