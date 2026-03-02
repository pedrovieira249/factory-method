<?php

declare(strict_types=1);

namespace User\Factorymethod\Factories;

use User\Factorymethod\Contracts\Notification;
use User\Factorymethod\Contracts\NotificationFactory;
use User\Factorymethod\Notifications\PushNotification;

/**
 * Creator concreto: responsável por criar notificações via Push.
 *
 * Sobrescreve o factory method devolvendo o produto concreto correto.
 * O código cliente que usa esta factory jamais precisa conhecer `PushNotification`.
 */
final class PushNotificationFactory extends NotificationFactory
{
    protected function createNotification(): Notification
    {
        return new PushNotification();
    }
}
