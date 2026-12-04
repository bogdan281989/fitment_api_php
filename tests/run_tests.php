<?php

declare(strict_types=1);

/**
 * Standalone test runner for Fitment PHP SDK.
 * Executes all tests without needing PHPUnit or Composer.
 */

require_once __DIR__ . '/../autoload.php';

// Autoload test classes
spl_autoload_register(function (string $class): void {
    $prefix = 'Fitment\\Tests\\';
    $baseDir = __DIR__ . '/';

    $len = strlen($prefix);
    if (strncmp($prefix, $class, $len) !== 0) {
        return;
    }

    $relativeClass = substr($class, $len);
    $file = $baseDir . str_replace('\\', '/', $relativeClass) . '.php';

    if (file_exists($file)) {
        require_once $file;
    }
});

// Enable assertions
ini_set('assert.active', '1');
ini_set('assert.exception', '1');

$testClasses = [
    \Fitment\Tests\Unit\ClientTest::class,
    \Fitment\Tests\Unit\TiresServiceTest::class,
    \Fitment\Tests\Unit\MotoTiresServiceTest::class,
    \Fitment\Tests\Unit\WipersServiceTest::class,
    \Fitment\Tests\Unit\BatteriesServiceTest::class,
    \Fitment\Tests\Unit\LampsServiceTest::class,
    \Fitment\Tests\Unit\ImagesServiceTest::class,
    \Fitment\Tests\Unit\ApiResponseTest::class,
    \Fitment\Tests\Unit\PaginatorTest::class,
];

echo "========================================\n";
echo "Running Fitment PHP SDK Test Suite\n";
echo "PHP Version: " . PHP_VERSION . "\n";
echo "========================================\n\n";

$passed = 0;
$failed = 0;
$startTime = microtime(true);

foreach ($testClasses as $className) {
    $reflection = new ReflectionClass($className);
    $instance = new $className();
    $methods = $reflection->getMethods(ReflectionMethod::IS_PUBLIC);

    foreach ($methods as $method) {
        if (strpos($method->getName(), 'test') === 0) {
            $testName = $reflection->getShortName() . '::' . $method->getName();
            try {
                $method->invoke($instance);
                echo " [PASS] {$testName}\n";
                $passed++;
            } catch (Throwable $e) {
                echo " [FAIL] {$testName}\n";
                echo "        " . $e->getMessage() . "\n";
                echo "        in " . $e->getFile() . ':' . $e->getLine() . "\n";
                $failed++;
            }
        }
    }
}

$duration = round((microtime(true) - $startTime) * 1000, 2);

echo "\n========================================\n";
echo "Tests finished in {$duration} ms\n";
echo "Passed: {$passed}, Failed: {$failed}\n";
echo "========================================\n";

if ($failed > 0) {
    exit(1);
}
exit(0);
