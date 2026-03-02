<?php

declare(strict_types=1);

namespace PedroVieira\FactoryMethod\Notifications;

use PedroVieira\FactoryMethod\Contracts\Notification;

/**
 * Produto concreto: notificação via Push.
 *
 * Simula o envio de uma push notification. Em um sistema real,
 * esta classe seria um Adapter para Firebase Cloud Messaging (FCM) ou APNs.
 */
final class PushNotification implements Notification
{
    private const CHANNEL = 'Push Notification';

    public function send(string $recipient, string $message): void
    {
        // Simulação: em produção, aqui estaria a chamada ao FCM/APNs
        echo sprintf(
            "  🔔 Device Token: %s\n  🔔 Payload: {\"title\": \"Notificação\", \"body\": \"%s\"}\n",
            $recipient,
            $message,
        );
    }

    public function getChannel(): string
    {
        return self::CHANNEL;
    }
}
