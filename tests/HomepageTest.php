<?php
use PHPUnit\Framework\TestCase;

class HomepageTest extends TestCase
{
    public function testHomepageContent()
    {
        // Test the homepage content directly without HTTP
        ob_start();
        require __DIR__ . '/../public/pages/home.php';
        $content = ob_get_clean();

        $this->assertStringContainsString('Welcome to Your PurePHP WebKit', $content, 'Homepage should contain welcome text');
    }

    public function testDatabaseConnection()
    {
        // Test database connection
        require_once __DIR__ . '/../vendor/autoload.php';
        require_once __DIR__ . '/../system/env.php';
        require_once __DIR__ . '/../system/db.php';

        try {
            $pdo = App\System\DB::connect();
            $this->assertNotNull($pdo, 'Database connection should work');
        } catch (Exception $e) {
            $this->fail('Database connection failed: ' . $e->getMessage());
        }
    }

    public function testRouting()
    {
        // Test routing functionality
        $_SERVER['REQUEST_URI'] = '/';
        $_SERVER['REQUEST_METHOD'] = 'GET';

        ob_start();
        require_once __DIR__ . '/../system/router.php';
        $output = ob_get_clean();

        $this->assertStringContainsString('Welcome to Your PurePHP WebKit', $output, 'Routing should load homepage correctly');
    }
}