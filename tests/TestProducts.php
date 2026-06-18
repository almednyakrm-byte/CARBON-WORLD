<?php
use PHPUnitFrameworkTestCase;
use AppProducts;

class TestProducts extends TestCase
{
    private $products;

    protected function setUp(): void
    {
        $this->products = new Products();
    }

    public function testGetProducts()
    {
        // استخدام مocking أو اتصال بقاعدة بيانات اختبارية
        $result = $this->products->getProducts();
        $this->assertIsArray($result);
    }

    public function testAddProduct()
    {
        // استخدام مocking أو اتصال بقاعدة بيانات اختبارية
        $product = ['name' => 'test', 'price' => 10];
        $result = $this->products->addProduct($product);
        $this->assertTrue($result);
    }

    public function testUpdateProduct()
    {
        // استخدام مocking أو اتصال بقاعدة بيانات اختبارية
        $id = 1;
        $product = ['name' => 'test', 'price' => 10];
        $result = $this->products->updateProduct($id, $product);
        $this->assertTrue($result);
    }

    public function testDeleteProduct()
    {
        // استخدام مocking أو اتصال بقاعدة بيانات اختبارية
        $id = 1;
        $result = $this->products->deleteProduct($id);
        $this->assertTrue($result);
    }
}
