<?php

declare(strict_types=1);

require_once __DIR__ . '/vendor/autoload.php';

use PedroVieira\FactoryMethod\Contracts\NotificationFactory;
use PedroVieira\FactoryMethod\Factories\EmailNotificationFactory;
use PedroVieira\FactoryMethod\Factories\PushNotificationFactory;
use PedroVieira\FactoryMethod\Factories\SmsNotificationFactory;

/**
 * Código cliente: demonstra o padrão Factory Method em ação.
 *
 * Observe que `clientCode()` aceita qualquer `NotificationFactory` — ela
 * não conhece Email, SMS ou Push. Isso é o Princípio da Inversão de
 * Dependência (DIP) em ação: dependemos da abstração, não da implementação.
 */
function clientCode(NotificationFactory $factory, string $recipient, string $message): void
{
    $factory->notify($recipient, $message);
}

$separador = str_repeat('=', 60);
echo "$separador\n";
echo "  Demonstração do Padrão Factory Method\n";
echo "  Sistema de Notificações Multi-Canal\n";
echo "$separador\n\n";

// O cliente apenas escolhe *qual factory* usar.
// A criação do produto concreto (Notification) é responsabilidade da factory.

echo "--- Cenário 1: Notificação por E-mail ---\n";
clientCode(
    factory  : new EmailNotificationFactory(),
    recipient: 'pedro@exemplo.com',
    message  : 'Seu pedido #4521 foi confirmado!',
);

echo "--- Cenário 2: Notificação por SMS ---\n";
clientCode(
    factory  : new SmsNotificationFactory(),
    recipient: '+55 11 99999-0000',
    message  : 'Código de verificação: 847291. Válido por 5 minutos.',
);

echo "--- Cenário 3: Push Notification ---\n";
clientCode(
    factory  : new PushNotificationFactory(),
    recipient: 'device-token-abc123xyz',
    message  : 'Você tem uma nova mensagem de Ana Lima.',
);

echo "$separador\n";
echo "  OCP em ação: para adicionar um novo canal (ex.: WhatsApp),\n";
echo "  basta criar WhatsAppNotification + WhatsAppNotificationFactory.\n";
echo "  Zero alterações no código existente.\n";
echo "$separador\n";
