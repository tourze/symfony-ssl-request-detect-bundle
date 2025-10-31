# SSL 请求检测 Bundle

[English](README.md) | [中文](README.zh-CN.md)

[![PHP Version](https://img.shields.io/badge/PHP-8.1%2B-blue)](https://php.net)
[![Symfony](https://img.shields.io/badge/Symfony-7.3%2B-green)](https://symfony.com)
[![License](https://img.shields.io/badge/license-MIT-blue.svg)](LICENSE)
[![Build Status](https://img.shields.io/badge/build-passing-brightgreen)](https://github.com/tourze/php-monorepo)

用于基于各种请求头和环境变量检测和强制执行 SSL/HTTPS 请求的 Symfony Bundle。

## 描述

该 Bundle 为运行在代理、负载均衡器后或容器化环境中的 Symfony 应用程序提供自动 SSL/HTTPS 检测功能。它分析请求头和环境变量以确定原始请求是否通过 HTTPS 发起，并相应地设置适当的服务器变量。

## 特性

- 🔒 **自动 HTTPS 检测** - 从各种来源检测 SSL/HTTPS 请求
- 🌐 **代理支持** - 与反向代理和负载均衡器兼容
- 🐳 **容器就绪** - 支持 Kubernetes 和 Docker
- ⚡ **高优先级** - 在请求生命周期早期运行（优先级 9999）
- 🔧 **零配置** - 开箱即用，具有合理的默认设置
- 📋 **多种请求头** - 支持各种转发请求头

## Installation

通过 Composer 安装：

```bash
composer require tourze/symfony-ssl-request-detect-bundle
```

如果您使用 Symfony Flex，Bundle 将自动注册。否则，请在 `config/bundles.php` 中手动添加：

```php
<?php

return [
    // ...
    Tourze\SSLRequestDetectBundle\SSLRequestDetectBundle::class => ['all' => true],
];
```

## Quick Start

安装后，Bundle 会自动工作。它将基于以下条件检测 HTTPS 请求：

### 环境变量
```bash
# 强制所有请求被视为 HTTPS
FORCE_HTTPS=1

# Kubernetes HTTPS 端口检测
KUBERNETES_PORT_443_TCP_PORT=443
```

### HTTP 请求头
Bundle 自动检查这些请求头：
- `X-Forwarded-Port: 443`
- `X-Forwarded-Proto: https`
- `X-Forwarded-Scheme: https`

### 基本使用示例

```php
// 在控制器或服务中
public function someAction(Request $request): Response
{
    // Bundle 自动设置 HTTPS 检测
    if ($request->isSecure()) {
        // 请求被检测为 HTTPS
        return new Response('检测到安全连接！');
    }
    
    return new Response('HTTP 连接');
}
```

## 使用方法

### 自动检测

Bundle 在每个请求上自动运行，具有最高优先级 (9999)，以确保 HTTPS 检测在其他安全检查之前进行。

### 环境配置

```bash
# Docker/容器环境
FORCE_HTTPS=1

# Kubernetes 环境
KUBERNETES_PORT_443_TCP_PORT=443
```

### 代理请求头

自动工作的常见代理配置：

```nginx
# Nginx 代理配置
proxy_set_header X-Forwarded-Proto $scheme;
proxy_set_header X-Forwarded-Port $server_port;
```

```apache
# Apache 代理配置
ProxyPreserveHost On
ProxyPass / http://backend/
ProxyPassReverse / http://backend/
ProxyAddHeaders On
```

### 负载均衡器支持

兼容常见负载均衡器：
- AWS 应用负载均衡器 (ALB)
- Google Cloud 负载均衡器
- Azure 应用网关
- HAProxy
- Nginx
- Traefik

## 高级用法

### 自定义请求头检测

如果需要从自定义请求头检测 HTTPS，可以扩展 Bundle：

```php
use Tourze\SSLRequestDetectBundle\EventSubscriber\SSLDetectSubscriber;
use Symfony\Component\HttpKernel\Event\RequestEvent;

class CustomSSLDetectSubscriber extends SSLDetectSubscriber
{
    public function onRequest(RequestEvent $event): void
    {
        parent::onRequest($event);
        
        $request = $event->getRequest();
        
        // 自定义请求头检测
        if ($request->headers->get('X-Custom-HTTPS') === 'on') {
            $request->server->set('HTTPS', 'on');
        }
    }
}
```

### 测试 HTTPS 检测

```php
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

class SSLDetectionTest extends WebTestCase
{
    public function testHttpsDetection(): void
    {
        $client = static::createClient();
        
        // 通过 X-Forwarded-Proto 模拟 HTTPS 请求
        $client->request('GET', '/', [], [], [
            'HTTP_X_FORWARDED_PROTO' => 'https',
        ]);
        
        $request = $client->getRequest();
        $this->assertTrue($request->isSecure());
    }
}
```

## 配置

Bundle 无需配置，使用默认设置即可工作。所有检测都基于以下自动检测：

1. **环境变量**: `FORCE_HTTPS`, `KUBERNETES_PORT_443_TCP_PORT`
2. **请求头**: `X-Forwarded-Proto`, `X-Forwarded-Scheme`, `X-Forwarded-Port`

## 依赖

该 Bundle 需要：
- PHP 8.1+
- Symfony 7.3+
- symfony/http-foundation
- symfony/http-kernel
- symfony/event-dispatcher

## License

该 Bundle 使用 MIT 许可证。详情请参见 [LICENSE](LICENSE) 文件。