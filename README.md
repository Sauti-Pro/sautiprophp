# Sauti Pro for PHP and Laravel

Send SMS, WhatsApp and one-time codes from PHP. Works on its own or as a Laravel package.

```bash
composer require sautipro/sautipro-php
```

Get an API key from **Developers > API keys** in your Sauti Pro portal.

## Plain PHP

```php
$sp = new SautiPro\Client('SP-your-key');

$sp->sms('254712345678', 'Your order has shipped', ['sender_id' => 'ACMEFOODS']);
$sp->whatsapp('SP_WP_7K2M', '254712345678', 'Hello from Acme Foods');
```

## Laravel

Add your key to `.env`. The package is discovered automatically.

```env
SAUTIPRO_API_KEY=SP-your-key
```

```php
use SautiPro\Laravel\SautiPro;

SautiPro::sms('254712345678', 'Your order has shipped');
```

To change the defaults, publish the config: `php artisan vendor:publish --tag=sautipro-config`.

## One-time codes

```php
$otp = $sp->sendOtp('254712345678', ['channel' => 'auto', 'reference' => 'user_4821']);
// later, when the user types the code
if ($sp->checkOtp($otp['otp_id'], $request->code)) {
    // verified
}
```

`channel` can be `auto` (WhatsApp, then SMS), `whatsapp`, `sms` or `voice`.

## Send later, or price it first

```php
$sp->sms('254712345678', 'Happy holidays!', ['send_at' => '2026-12-24T09:00:00+03:00']);
$sp->sms('254712345678', 'Test', ['dry_run' => true]); // price and checks, nothing sent

$sp->scheduled();                       // what's waiting
$sp->cancelScheduled('SCH01J...');
```

## Errors

Every failure throws `SautiPro\SautiProException`:

```php
try {
    $sp->sms($to, $text);
} catch (SautiPro\SautiProException $e) {
    $e->errorCode;     // e.g. insufficient_balance, warmup_limit
    $e->httpStatus;    // e.g. 402
    $e->retryAfter();  // seconds, when the API says to wait
}
```

## Everything else

Any endpoint in the API reference works through `get()` and `post()`:

```php
$sp->post('/api/whatsapp/send-buttons', [...]);
$sp->get('/api/calls/list', ['per_page' => 50]);
```

Full reference: https://www.sautipro.co.ke/developers
