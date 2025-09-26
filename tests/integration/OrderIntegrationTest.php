<?php
use PHPUnit\Framework\TestCase;

class OrderIntegrationTest extends TestCase {
    public function testCreateOrderFlow() {
        $login = $this->request('/backend/api/auth/login.php', [
            'email' => 'customer@example.com',
            'password' => 'password123'
        ]);
        $token = $login['data']['token'];

        $order = $this->request('/backend/api/orders/create.php', [
            'token' => $token,
            'items' => json_encode([['product_id' => 1, 'quantity' => 2]]),
            'address' => '123 Test Street'
        ]);

        $this->assertEquals(201, $order['status']);
        $this->assertArrayHasKey('order_id', $order['data']);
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
