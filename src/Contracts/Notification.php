<?php

declare(strict_types=1);

namespace PedroVieira\FactoryMethod\Contracts;

/**
 * Interface Product do padrão Factory Method.
 *
 * Define o contrato que todos os tipos de notificação devem cumprir,
 * garantindo que o Creator nunca dependa de implementações concretas.
 */
interface Notification
{
    /**
     * Envia a notificação para o destinatário.
     *
     * @param string $recipient Identificador do destinatário (e-mail, telefone, device token etc.)
     * @param string $message   Conteúdo da mensagem a ser enviada
     */
    public function send(string $recipient, string $message): void;

    /**
     * Retorna o canal/tipo desta notificação para fins de log e auditoria.
     */
    public function getChannel(): string;
}
