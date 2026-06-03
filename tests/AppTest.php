<?php

namespace Tests\App;

use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\FeatureTestTrait;
use App\Models\UserModel;

class AppTest extends CIUnitTestCase
{
    use FeatureTestTrait;

    // Test 1: Home page returns 200
    public function testHomePage()
    {
        $result = $this->get('/');
        $result->assertStatus(200);
    }

    // Test 2: Register page returns 200
    public function testRegisterPage()
    {
        $result = $this->get('/register');
        $result->assertStatus(200);
    }

    // Test 3: Login page returns 200
    public function testLoginPage()
    {
        $result = $this->get('/login');
        $result->assertStatus(200);
    }

    // Test 4: UserModel validation fails with empty data
    public function testUserModelValidationFails()
    {
        $model = new UserModel();
        $result = $model->save([
            'name'     => '',
            'email'    => 'not-an-email',
            'password' => '123',
        ]);
        $this->assertFalse($result);
    }

    // Test 5: Test assertTrue passes
    public function testAssertTrueWorks()
    {
        $value = true;
        $this->assertTrue($value);
    }
}