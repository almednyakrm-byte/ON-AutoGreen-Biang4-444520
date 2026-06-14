<?php
use PHPUnitFrameworkTestCase;
use AppAuth;

class TestAuth extends TestCase
{
    public function testLogin()
    {
        // Arrange
        $auth = new Auth();
        $username = 'test';
        $password = 'test';

        // Act
        $result = $auth->login($username, $password);

        // Assert
        $this->assertTrue($result);
    }

    public function testRegister()
    {
        // Arrange
        $auth = new Auth();
        $username = 'test';
        $password = 'test';
        $email = 'test@example.com';

        // Act
        $result = $auth->register($username, $password, $email);

        // Assert
        $this->assertTrue($result);
    }

    public function testLogout()
    {
        // Arrange
        $auth = new Auth();

        // Act
        $result = $auth->logout();

        // Assert
        $this->assertTrue($result);
    }
}
