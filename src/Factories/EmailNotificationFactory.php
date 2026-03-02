<?php

declare(strict_types=1);

namespace PedroVieira\FactoryMethod\Factories;

use PedroVieira\FactoryMethod\Contracts\Notification;
use PedroVieira\FactoryMethod\Contracts\NotificationFactory;
use PedroVieira\FactoryMethod\Notifications\EmailNotification;

/**
 * Creator concreto: responsável por criar notificações via E-mail.
 *
 * Sobrescreve o factory method devolvendo o produto concreto correto.
 * O código cliente que usa esta factory jamais precisa conhecer `EmailNotification`.
 */
final class EmailNotificationFactory extends NotificationFactory
{
    protected function createNotification(): Notification
    {
        return new EmailNotification();
    }
}
