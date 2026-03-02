<?php

declare(strict_types=1);

namespace PedroVieira\FactoryMethod\Notifications;

use PedroVieira\FactoryMethod\Contracts\Notification;

/**
 * Produto concreto: notificação via E-mail.
 *
 * Simula o envio de um e-mail transacional. Em um sistema real,
 * esta classe seria um Adapter para um serviço como Mailgun ou SES.
 */
final class EmailNotification implements Notification
{
    private const CHANNEL = 'E-mail';

    public function send(string $recipient, string $message): void
    {
        // Simulação: em produção, aqui estaria a chamada ao cliente SMTP/API
        echo sprintf(
            "  ✉  Para: %s\n  ✉  Assunto: Nova notificação\n  ✉  Mensagem: %s\n",
            $recipient,
            $message,
        );
    }

    public function getChannel(): string
    {
        return self::CHANNEL;
    }
}
