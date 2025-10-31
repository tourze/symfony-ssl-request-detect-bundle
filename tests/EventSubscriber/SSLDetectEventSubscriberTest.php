<?php

namespace Tourze\SSLRequestDetectBundle\Tests\EventSubscriber;

use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\RunTestsInSeparateProcesses;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpKernel\Event\RequestEvent;
use Symfony\Component\HttpKernel\HttpKernelInterface;
use Symfony\Component\HttpKernel\KernelEvents;
use Tourze\PHPUnitSymfonyKernelTest\AbstractEventSubscriberTestCase;
use Tourze\SSLRequestDetectBundle\EventSubscriber\SSLDetectEventSubscriber;

/**
 * @internal
 */
#[CoversClass(SSLDetectEventSubscriber::class)]
#[RunTestsInSeparateProcesses]
final class SSLDetectEventSubscriberTest extends AbstractEventSubscriberTestCase
{
    private Request $request;

    public function testGetSubscribedEvents(): void
    {
        $events = SSLDetectEventSubscriber::getSubscribedEvents();
        $this->assertArrayHasKey(KernelEvents::REQUEST, $events);
        $this->assertEquals(['onRequest', 9999], $events[KernelEvents::REQUEST]);
    }

    public function testOnRequestWithForceHttpsEnabled(): void
    {
        $this->createRequest();
        $_ENV['FORCE_HTTPS'] = '1';

        $kernel = $this->createMock(HttpKernelInterface::class);
        $event = new RequestEvent($kernel, $this->request, HttpKernelInterface::MAIN_REQUEST);
        $subscriber = self::getService(SSLDetectEventSubscriber::class);
        $subscriber->onRequest($event);

        $this->assertEquals('on', $this->request->server->get('HTTPS'));
    }

    public function testOnRequestWithForceHttpsDisabled(): void
    {
        $this->createRequest();
        $_ENV['FORCE_HTTPS'] = '0';

        $kernel = $this->createMock(HttpKernelInterface::class);
        $event = new RequestEvent($kernel, $this->request, HttpKernelInterface::MAIN_REQUEST);
        $subscriber = self::getService(SSLDetectEventSubscriber::class);
        $subscriber->onRequest($event);

        $this->assertNotEquals('on', $this->request->server->get('HTTPS'));
    }

    public function testOnRequestWithKubernetesPort443(): void
    {
        $this->createRequest();
        $_ENV['KUBERNETES_PORT_443_TCP_PORT'] = '443';

        $kernel = $this->createMock(HttpKernelInterface::class);
        $event = new RequestEvent($kernel, $this->request, HttpKernelInterface::MAIN_REQUEST);
        $subscriber = self::getService(SSLDetectEventSubscriber::class);
        $subscriber->onRequest($event);

        $this->assertEquals('on', $this->request->server->get('HTTPS'));
    }

    public function testOnRequestWithKubernetesPortNot443(): void
    {
        $this->createRequest();
        $_ENV['KUBERNETES_PORT_443_TCP_PORT'] = '80';

        $kernel = $this->createMock(HttpKernelInterface::class);
        $event = new RequestEvent($kernel, $this->request, HttpKernelInterface::MAIN_REQUEST);
        $subscriber = self::getService(SSLDetectEventSubscriber::class);
        $subscriber->onRequest($event);

        $this->assertNotEquals('on', $this->request->server->get('HTTPS'));
    }

    public function testOnRequestWithXForwardedPort443(): void
    {
        $this->createRequest();
        $this->request->headers->set('x-forwarded-port', '443');

        $kernel = $this->createMock(HttpKernelInterface::class);
        $event = new RequestEvent($kernel, $this->request, HttpKernelInterface::MAIN_REQUEST);
        $subscriber = self::getService(SSLDetectEventSubscriber::class);
        $subscriber->onRequest($event);

        $this->assertEquals('on', $this->request->server->get('HTTPS'));
    }

    public function testOnRequestWithXForwardedPortNot443(): void
    {
        $this->createRequest();
        $this->request->headers->set('x-forwarded-port', '80');

        $kernel = $this->createMock(HttpKernelInterface::class);
        $event = new RequestEvent($kernel, $this->request, HttpKernelInterface::MAIN_REQUEST);
        $subscriber = self::getService(SSLDetectEventSubscriber::class);
        $subscriber->onRequest($event);

        $this->assertNotEquals('on', $this->request->server->get('HTTPS'));
    }

    public function testOnRequestWithXForwardedProtoHttps(): void
    {
        $this->createRequest();
        $this->request->headers->set('x-forwarded-proto', 'https');

        $kernel = $this->createMock(HttpKernelInterface::class);
        $event = new RequestEvent($kernel, $this->request, HttpKernelInterface::MAIN_REQUEST);
        $subscriber = self::getService(SSLDetectEventSubscriber::class);
        $subscriber->onRequest($event);

        $this->assertEquals('on', $this->request->server->get('HTTPS'));
    }

    public function testOnRequestWithXForwardedProtoHttp(): void
    {
        $this->createRequest();
        $this->request->headers->set('x-forwarded-proto', 'http');

        $kernel = $this->createMock(HttpKernelInterface::class);
        $event = new RequestEvent($kernel, $this->request, HttpKernelInterface::MAIN_REQUEST);
        $subscriber = self::getService(SSLDetectEventSubscriber::class);
        $subscriber->onRequest($event);

        $this->assertNotEquals('on', $this->request->server->get('HTTPS'));
    }

    public function testOnRequestWithXForwardedSchemeHttps(): void
    {
        $this->createRequest();
        $this->request->headers->set('x-forwarded-scheme', 'https');

        $kernel = $this->createMock(HttpKernelInterface::class);
        $event = new RequestEvent($kernel, $this->request, HttpKernelInterface::MAIN_REQUEST);
        $subscriber = self::getService(SSLDetectEventSubscriber::class);
        $subscriber->onRequest($event);

        $this->assertEquals('on', $this->request->server->get('HTTPS'));
    }

    public function testOnRequestWithXForwardedSchemeHttp(): void
    {
        $this->createRequest();
        $this->request->headers->set('x-forwarded-scheme', 'http');

        $kernel = $this->createMock(HttpKernelInterface::class);
        $event = new RequestEvent($kernel, $this->request, HttpKernelInterface::MAIN_REQUEST);
        $subscriber = self::getService(SSLDetectEventSubscriber::class);
        $subscriber->onRequest($event);

        $this->assertNotEquals('on', $this->request->server->get('HTTPS'));
    }

    public function testOnRequestWithMultipleConditions(): void
    {
        $this->createRequest();
        $_ENV['FORCE_HTTPS'] = '1';
        $_ENV['KUBERNETES_PORT_443_TCP_PORT'] = '443';
        $this->request->headers->set('x-forwarded-port', '443');
        $this->request->headers->set('x-forwarded-proto', 'https');
        $this->request->headers->set('x-forwarded-scheme', 'https');

        $kernel = $this->createMock(HttpKernelInterface::class);
        $event = new RequestEvent($kernel, $this->request, HttpKernelInterface::MAIN_REQUEST);
        $subscriber = self::getService(SSLDetectEventSubscriber::class);
        $subscriber->onRequest($event);

        $this->assertEquals('on', $this->request->server->get('HTTPS'));
    }

    public function testOnRequestWithNoConditionsMet(): void
    {
        $this->createRequest();
        $_ENV['FORCE_HTTPS'] = '0';
        $_ENV['KUBERNETES_PORT_443_TCP_PORT'] = '80';
        $this->request->headers->set('x-forwarded-port', '80');
        $this->request->headers->set('x-forwarded-proto', 'http');
        $this->request->headers->set('x-forwarded-scheme', 'http');

        $kernel = $this->createMock(HttpKernelInterface::class);
        $event = new RequestEvent($kernel, $this->request, HttpKernelInterface::MAIN_REQUEST);
        $subscriber = self::getService(SSLDetectEventSubscriber::class);
        $subscriber->onRequest($event);

        $this->assertNotEquals('on', $this->request->server->get('HTTPS'));
    }

    protected function onSetUp(): void
    {
        // EventSubscriber 测试不需要特殊的设置
    }

    private function createRequest(): void
    {
        $this->request = new Request();
        // 重置环境变量
        unset($_ENV['FORCE_HTTPS'], $_ENV['KUBERNETES_PORT_443_TCP_PORT']);
    }
}
