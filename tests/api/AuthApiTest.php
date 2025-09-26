<?php
use PHPUnit\Framework\TestCase;

class AuthApiTest extends TestCase {
    public function testRegisterAndLogin() {
        $registerResponse = $this->request('/backend/api/auth/register.php', [
            'name' => 'Tester',
            'email' => 'tester@example.com',
            'password' => 'secret123'
        ]);

        $this->assertEquals(201, $registerResponse['status']);

        $loginResponse = $this->request('/backend/api/auth/login.php', [
            'email' => 'tester@example.com',
            'password' => 'secret123'
        ]);

        $this->assertEquals(200, $loginResponse['status']);
        $this->assertArrayHasKey('token', $loginResponse['data']);
    }

    private function request($endpoint, $data) {
        $ch = curl_init("http://localhost" . $endpoint);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
        $result = curl_exec($ch);
        curl_close($ch);
        return json_decode($result, true);
    }
}
