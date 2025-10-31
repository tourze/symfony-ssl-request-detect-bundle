<?php

declare(strict_types=1);

namespace Tourze\SSLRequestDetectBundle\Tests;

use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\RunTestsInSeparateProcesses;
use Tourze\PHPUnitSymfonyKernelTest\AbstractBundleTestCase;
use Tourze\SSLRequestDetectBundle\SSLRequestDetectBundle;

/**
 * @internal
 */
#[CoversClass(SSLRequestDetectBundle::class)]
#[RunTestsInSeparateProcesses]
final class SSLRequestDetectBundleTest extends AbstractBundleTestCase
{
}
