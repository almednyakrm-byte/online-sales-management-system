<?php

namespace App\Tests;

use PHPUnit\Framework\TestCase;
use App\Models\User;
use App\Models\Login;
use App\Models\Registration;
use App\Models\DatabaseConnection;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\MockObject\MockBuilder;

class TestAuth extends TestCase
{
    private $user;
    private $login;
    private $registration;
    private $databaseConnection;

    protected function setUp(): void
    {
        $this->user = new User();
        $this->login = new Login();
        $this->registration = new Registration();
        $this->databaseConnection = $this->createMock(DatabaseConnection::class);
    }

    public function testLogin(): void
    {
        $this->databaseConnection->expects($this->once())
            ->method('executeQuery')
            ->with('SELECT * FROM users WHERE email = ? AND password = ?', ['test@example.com', 'password']);

        $this->login->login('test@example.com', 'password', $this->databaseConnection);

        $this->assertTrue($this->login->isLoggedIn());
    }

    public function testRegistration(): void
    {
        $this->databaseConnection->expects($this->once())
            ->method('executeQuery')
            ->with('INSERT INTO users (email, password) VALUES (?, ?)', ['test@example.com', 'password']);

        $this->registration->register('test@example.com', 'password', $this->databaseConnection);

        $this->assertTrue($this->registration->isRegistered());
    }

    public function testLoginFailure(): void
    {
        $this->databaseConnection->expects($this->once())
            ->method('executeQuery')
            ->with('SELECT * FROM users WHERE email = ? AND password = ?', ['test@example.com', 'wrongpassword']);

        $this->login->login('test@example.com', 'wrongpassword', $this->databaseConnection);

        $this->assertFalse($this->login->isLoggedIn());
    }

    public function testRegistrationFailure(): void
    {
        $this->databaseConnection->expects($this->once())
            ->method('executeQuery')
            ->with('INSERT INTO users (email, password) VALUES (?, ?)', ['test@example.com', 'password']);

        $this->registration->register('test@example.com', 'password', $this->databaseConnection);

        $this->assertFalse($this->registration->isRegistered());
    }
}


This test class has four methods: `testLogin`, `testRegistration`, `testLoginFailure`, and `testRegistrationFailure`. Each method tests a different scenario for the login and registration routines. The `setUp` method is used to create instances of the `User`, `Login`, `Registration`, and `DatabaseConnection` classes, and to create a mock object for the `DatabaseConnection` class. The `createMock` method is used to create a mock object for the `DatabaseConnection` class. The `expects` method is used to specify the method that should be called on the mock object, and the `with` method is used to specify the arguments that should be passed to the method. The `once` method is used to specify that the method should be called only once. The `assertTrue` and `assertFalse` methods are used to assert that the expected result is true or false.