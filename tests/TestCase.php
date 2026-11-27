<?php

namespace Tests;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Illuminate\Support\Facades\Hash;

abstract class TestCase extends BaseTestCase
{
    use RefreshDatabase;

    protected function actingAsSteward(string $username = 'pelayan_test', string $scope = 'pelayan'): User
    {
        $user = User::query()->create([
            'username' => $username,
            'password' => Hash::make('secret123'),
            'access_scope' => $scope,
            'is_active' => true,
            'session_version' => 1,
        ]);

        $this->actingAs($user);

        return $user;
    }
}
