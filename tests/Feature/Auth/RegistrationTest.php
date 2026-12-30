<?php

test('registration screen can be rendered', function () {
    $response = $this->get('/register');

    $response->assertStatus(200);
});

test('new users can register', function () {
    $response = $this->post('/register', [
        'full_name' => 'Test User',
        'email' => 'test@example.com',
        'national_id' => '12345678901234',
        'phone_number' => '0501234567',
        'role' => 'citizen',
        'password' => 'Secret123!',
        'password_confirmation' => 'Secret123!',
    ]);

    $this->assertAuthenticated();
    $response->assertRedirect(route('citizen.transactions.create', absolute: false));
});
