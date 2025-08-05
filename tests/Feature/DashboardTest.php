<?php

use Illuminate\Support\Facades\Session;

test('guests are redirected to the home page', function () {
    $this->get('/dashboard')->assertRedirect('/attendance');
});

test('authenticated users can visit the dashboard', function () {
    // Set session data to simulate logged in user
    Session::put('current_user', [
        'name' => 'guru0001',
        'role' => 'guru'
    ]);

    $this->get('/dashboard')->assertOk();
});
