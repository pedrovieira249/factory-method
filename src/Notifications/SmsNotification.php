<?php

declare(strict_types=1);

namespace PedroVieira\FactoryMethod\Notifications;

use PedroVieira\FactoryMethod\Contracts\Notification;

/**
 * Produto concreto: notificação via SMS.
 *
 * Simula o envio de uma mensagem de texto. Em um sistema real,
 * esta classe seria um Adapter para um serviço como Twilio ou AWS SNS.
 */
final class SmsNotification implements Notification
{
    private const CHANNEL = 'SMS';

    public function send(string $recipient, string $message): void
    {
        // Simulação: em produção, aqui estaria a chamada à API do gateway de SMS
        echo sprintf(
            "  📱 Para: %s\n  📱 Mensagem (truncada a 160 chars): %s\n",
            $recipient,
            mb_substr($message, 0, 160),
        );
    }

    public function getChannel(): string
    {
        return self::CHANNEL;
    }
}
