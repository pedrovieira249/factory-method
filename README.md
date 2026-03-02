# Design Pattern: Factory Method

Exercício prático de fixação do padrão de projeto **Factory Method** (GoF — Padrões de Criação), implementado em **PHP 8.4** com Composer.

---

## O que é o Factory Method?

O **Factory Method** é um padrão de projeto criacional que define uma interface para criar um objeto, mas delega às subclasses a decisão de *qual* classe concreta instanciar.

Em vez de chamar `new ProdutoConcreto()` diretamente no código cliente, você chama um **factory method** que retorna um objeto do tipo da interface/classe abstrata. Quem decide o que criar são as subclasses do Creator.

```
"Define an interface for creating an object, but let subclasses decide
which class to instantiate."
— Gang of Four
```

---

## Problema que ele resolve

Imagine um sistema que precisa enviar notificações. Sem o padrão, o código cliente ficaria assim:

```php
// ❌ Ruim: o cliente conhece e depende de todas as implementações concretas
if ($channel === 'email') {
    $notification = new EmailNotification();
} elseif ($channel === 'sms') {
    $notification = new SmsNotification();
} else {
    $notification = new PushNotification();
}

$notification->send($recipient, $message);
```

Isso viola o **OCP** (Open/Closed Principle): para adicionar um canal novo, você precisa modificar esse bloco `if/else`.

Com o Factory Method, o cliente nunca menciona implementações concretas:

```php
// ✅ Bom: cliente depende apenas da abstração
function clientCode(NotificationFactory $factory): void
{
    $factory->notify($recipient, $message); // não sabe o que está sendo criado
}
```

---

## Estrutura do projeto

```
Factory Method/
├── composer.json
├── index.php                              ← Ponto de entrada / demonstração
└── src/
    ├── Contracts/
    │   ├── Notification.php               ← Interface (Product)
    │   └── NotificationFactory.php        ← Creator abstrato
    ├── Notifications/
    │   ├── EmailNotification.php          ← Produto concreto
    │   ├── SmsNotification.php            ← Produto concreto
    │   └── PushNotification.php           ← Produto concreto
    └── Factories/
        ├── EmailNotificationFactory.php   ← Creator concreto
        ├── SmsNotificationFactory.php     ← Creator concreto
        └── PushNotificationFactory.php    ← Creator concreto
```

---

## Diagrama de classes

```
                    ┌─────────────────────────┐
                    │   «interface»           │
                    │     Notification        │
                    │─────────────────────────│
                    │ + send(): void          │
                    │ + getChannel(): string  │
                    └───────────┬─────────────┘
                                │ implements
          ┌─────────────────────┼─────────────────────┐
          │                     │                     │
┌─────────┴────────┐  ┌─────────┴────────┐  ┌─────────┴────────┐
│ EmailNotification│  │ SmsNotification  │  │ PushNotification │
└──────────────────┘  └──────────────────┘  └──────────────────┘


                    ┌─────────────────────────┐
                    │   «abstract»            │
                    │  NotificationFactory    │
                    │─────────────────────────│
                    │ # createNotification()  │  ← Factory Method
                    │ + notify(): void        │  ← Template Method
                    └───────────┬─────────────┘
                                │ extends
          ┌─────────────────────┼─────────────────────┐
          │                     │                     │
┌─────────┴──────────┐ ┌────────┴───────────┐ ┌───────┴────────────┐
│EmailNotification   │ │SmsNotification     │ │PushNotification    │
│Factory             │ │Factory             │ │Factory             │
│────────────────────│ │────────────────────│ │────────────────────│
│# createNotif...()  │ │# createNotif...()  │ │# createNotif...()  │
└────────────────────┘ └────────────────────┘ └────────────────────┘
```

---

## Participantes do padrão

| Participante | Papel no GoF | Arquivo neste projeto |
|---|---|---|
| **Product** | Interface que define o contrato do objeto criado | `Contracts/Notification.php` |
| **ConcreteProduct** | Implementação concreta do Product | `Notifications/Email|Sms|PushNotification.php` |
| **Creator** | Classe abstrata com o factory method e a lógica de negócio | `Contracts/NotificationFactory.php` |
| **ConcreteCreator** | Subclasse que decide *qual* ConcreteProduct instanciar | `Factories/Email|Sms|PushNotificationFactory.php` |

---

## Como funciona o fluxo

1. O **código cliente** recebe ou instancia um `ConcreteCreator` (ex.: `EmailNotificationFactory`).
2. O cliente chama `$factory->notify(...)` — método definido no Creator abstrato.
3. `notify()` chama internamente `$this->createNotification()` — o **factory method**.
4. O ConcreteCreator sobrescreve `createNotification()` e retorna o `ConcreteProduct` correto.
5. `notify()` usa o produto retornado através da interface `Notification`, sem saber o tipo real.

```
Cliente
  │
  └─▶ EmailNotificationFactory::notify()        [ Creator abstrato ]
            │
            └─▶ $this->createNotification()     [ Factory Method ]
                      │
                      └─▶ new EmailNotification()  [ ConcreteProduct ]
                                │
                                └─▶ send()       [ contrato da interface ]
```

---

## Princípios SOLID aplicados

| Princípio | Aplicação |
|---|---|
| **SRP** | Cada classe tem uma única responsabilidade: a factory cria, a notification envia |
| **OCP** | Adicionar um novo canal exige apenas *novos* arquivos — nenhuma classe existente é alterada |
| **LSP** | Qualquer `ConcreteNotification` substitui `Notification` sem quebrar o comportamento |
| **DIP** | O Creator e o cliente dependem de `Notification` (abstração), nunca de `EmailNotification` (concreção) |

---

## Pré-requisitos

- PHP **8.1+** (testado em 8.4)
- Composer **2.x**

---

## Como rodar

**1. Clone o repositório (ou acesse a pasta do projeto)**

```bash
cd "Factory Method"
```

**2. Instale as dependências (gera o autoload)**

```bash
composer install
```

**3. Execute a demonstração**

```bash
php index.php
```

**Saída esperada:**

```
============================================================
  Demonstração do Padrão Factory Method
  Sistema de Notificações Multi-Canal
============================================================

--- Cenário 1: Notificação por E-mail ---
[17:56:13] Enviando notificação via 'E-mail' para 'pedro@exemplo.com'...
  ✉  Para: pedro@exemplo.com
  ✉  Assunto: Nova notificação
  ✉  Mensagem: Seu pedido #4521 foi confirmado!
[17:56:13] Notificação via 'E-mail' entregue com sucesso.

--- Cenário 2: Notificação por SMS ---
[17:56:13] Enviando notificação via 'SMS' para '+55 11 99999-0000'...
  📱 Para: +55 11 99999-0000
  📱 Mensagem (truncada a 160 chars): Código de verificação: 847291. Válido por 5 minutos.
[17:56:13] Notificação via 'SMS' entregue com sucesso.

--- Cenário 3: Push Notification ---
[17:56:13] Enviando notificação via 'Push Notification' para 'device-token-abc123xyz'...
  🔔 Device Token: device-token-abc123xyz
  🔔 Payload: {"title": "Notificação", "body": "Você tem uma nova mensagem de Ana Lima."}
[17:56:13] Notificação via 'Push Notification' entregue com sucesso.

============================================================
  OCP em ação: para adicionar um novo canal (ex.: WhatsApp),
  basta criar WhatsAppNotification + WhatsAppNotificationFactory.
  Zero alterações no código existente.
============================================================
```

---

## Como estender: adicionando um novo canal

Demonstração do **OCP em ação**. Para adicionar notificação via WhatsApp, basta criar dois arquivos:

**1. O novo Produto concreto**

```php
// src/Notifications/WhatsAppNotification.php
final class WhatsAppNotification implements Notification
{
    private const CHANNEL = 'WhatsApp';

    public function send(string $recipient, string $message): void
    {
        echo "  💬 WhatsApp para {$recipient}: {$message}\n";
    }

    public function getChannel(): string
    {
        return self::CHANNEL;
    }
}
```

**2. O novo Creator concreto**

```php
// src/Factories/WhatsAppNotificationFactory.php
final class WhatsAppNotificationFactory extends NotificationFactory
{
    protected function createNotification(): Notification
    {
        return new WhatsAppNotification();
    }
}
```

Pronto. Nenhuma linha do código existente foi alterada.

---

## Quando usar o Factory Method?

- Quando o código não sabe antecipadamente qual classe concreta precisará instanciar.
- Quando você quer que subclasses decidam quais objetos criar.
- Quando deseja encapsular a lógica de criação de objetos complexos em um único lugar.
- Quando precisa adicionar novos tipos de produtos sem quebrar o código existente (**OCP**).

## Quando *não* usar?

- Quando há apenas um tipo de produto e isso não vai mudar — seria over-engineering.
- Quando `new ProdutoConcreto()` direto é suficiente e a hierarquia não traz nenhum benefício real.
