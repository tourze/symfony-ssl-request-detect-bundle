<?php

namespace Tourze\SSLRequestDetectBundle\Tests\DependencyInjection;

use PHPUnit\Framework\Attributes\CoversClass;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Tourze\PHPUnitSymfonyUnitTest\AbstractDependencyInjectionExtensionTestCase;
use Tourze\SSLRequestDetectBundle\DependencyInjection\SSLRequestDetectExtension;

/**
 * @internal
 */
#[CoversClass(SSLRequestDetectExtension::class)]
final class SSLRequestDetectExtensionTest extends AbstractDependencyInjectionExtensionTestCase
{
    private SSLRequestDetectExtension $extension;

    private ContainerBuilder $container;

    public function testLoad(): void
    {
        $this->extension->load([], $this->container);

        // 验证 EventSubscriber 服务是否被注册（通过自动配置注册的）
        $this->assertTrue($this->container->hasDefinition('Tourze\SSLRequestDetectBundle\EventSubscriber\SSLDetectEventSubscriber'));
    }

    protected function setUp(): void
    {
        parent::setUp();

        $this->extension = new SSLRequestDetectExtension();
        $this->container = new ContainerBuilder();
        $this->container->setParameter('kernel.environment', 'test');
    }
}
