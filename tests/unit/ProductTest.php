<?php
use PHPUnit\Framework\TestCase;
require_once __DIR__ . '/../../backend/classes/Product.php';

class ProductTest extends TestCase {
    public function testProductModel() {
        $product = new Product();
        $product->name = "Laptop";
        $product->price = 1200;

        $this->assertEquals("Laptop", $product->name);
        $this->assertEquals(1200, $product->price);
    }
}
