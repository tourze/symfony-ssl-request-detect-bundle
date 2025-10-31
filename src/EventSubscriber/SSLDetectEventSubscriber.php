<?php

namespace Tourze\SSLRequestDetectBundle\EventSubscriber;

use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use Symfony\Component\HttpKernel\Event\RequestEvent;
use Symfony\Component\HttpKernel\KernelEvents;

class SSLDetectEventSubscriber implements EventSubscriberInterface
{
    public static function getSubscribedEvents(): array
    {
        return [
            KernelEvents::REQUEST => ['onRequest', 9999],
        ];
    }

    public function onRequest(RequestEvent $event): void
    {
        $request = $event->getRequest();

        if ((bool) ($_ENV['FORCE_HTTPS'] ?? 0)) {
            $request->server->set('HTTPS', 'on');
        }
        if (($_ENV['KUBERNETES_PORT_443_TCP_PORT'] ?? false) === '443') {
            $request->server->set('HTTPS', 'on');
        }
        if ('443' === $request->headers->get('x-forwarded-port')) {
            $request->server->set('HTTPS', 'on');
        }
        if ('https' === $request->headers->get('x-forwarded-proto')) {
            $request->server->set('HTTPS', 'on');
        }
        if ('https' === $request->headers->get('x-forwarded-scheme')) {
            $request->server->set('HTTPS', 'on');
        }
    }
}
