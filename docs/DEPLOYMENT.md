# 🚀 Deployment Guide – All-in-One-Shop

## Local Deployment
- Use PHP built-in server: `php -S localhost:8000 -t frontend/`

## Production Deployment
### Apache
- Enable `mod_rewrite`
- Use provided `config/apache.conf`

### Nginx
- Use provided `config/nginx.conf`

### Database
- Import schema: `mysql -u root -p all_in_one_shop < database/schema.sql`

### Deployment Script
Run:

Backups:
```bash
bash scripts/deploy.sh
bash scripts/backup.sh

bash scripts/backup.sh


---

# 📂 `tests/`

---

## 📄 `api/AuthTest.php`
Example unit test (using PHPUnit).

```php
<?php
use PHPUnit\Framework\TestCase;

class AuthTest extends TestCase {
    public function testLoginFailsWithInvalidCredentials() {
        $response = $this->makeRequest('/backend/api/auth/login.php', [
            'email' => 'fake@example.com',
            'password' => 'wrong'
        ]);

        $this->assertEquals(401, $response['status']);
    }

    private function makeRequest($endpoint, $data) {
        $ch = curl_init("http://localhost" . $endpoint);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
        $result = curl_exec($ch);
        curl_close($ch);
        return json_decode($result, true);
    }
}
