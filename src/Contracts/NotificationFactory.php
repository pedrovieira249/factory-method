<?php

declare(strict_types=1);

namespace PedroVieira\FactoryMethod\Contracts;

/**
 * Creator abstrato do padrão Factory Method.
 *
 * Declara o factory method `createNotification()` que as subclasses
 * concretas devem sobrescrever para instanciar o produto correto.
 *
 * O método `notify()` é o "template" que usa o produto criado pelo factory,
 * sem jamais depender de uma implementação concreta — apenas da interface.
 */
abstract class NotificationFactory
{
    /**
     * Factory Method: subclasses decidem qual produto (Notification) instanciar.
     */
    abstract protected function createNotification(): Notification;

    /**
     * Orquestra o envio da notificação usando o produto criado pelo factory method.
     *
     * Este método contém a lógica de negócio principal do Creator.
     * Repare que ele nunca sabe *qual* Notification está usando — apenas o contrato.
     */
    public function notify(string $recipient, string $message): void
    {
        $notification = $this->createNotification();

        echo sprintf(
            "[%s] Enviando notificação via '%s' para '%s'...\n",
            date('H:i:s'),
            $notification->getChannel(),
            $recipient,
        );

        $notification->send($recipient, $message);

        echo sprintf(
            "[%s] Notificação via '%s' entregue com sucesso.\n\n",
            date('H:i:s'),
            $notification->getChannel(),
        );
    }
}
