<?php

namespace SautiPro\Laravel;

use Illuminate\Support\Facades\Facade;

/**
 * @method static array sms(string $to, string $message, array $options = [])
 * @method static array whatsapp(string $sessionId, string $to, string $message, array $options = [])
 * @method static array whatsappMedia(string $sessionId, string $to, string $type, string $url, array $options = [])
 * @method static array notify(string $to, string $message, array $options = [])
 * @method static array sendOtp(string $to, array $options = [])
 * @method static array verifyOtp(string $otpIdOrPhone, string $code)
 * @method static bool checkOtp(string $otpIdOrPhone, string $code)
 * @method static array scheduled(array $query = [])
 * @method static array cancelScheduled(string $scheduledId)
 * @method static array balance()
 * @method static array account()
 * @method static array get(string $path, array $query = [])
 * @method static array post(string $path, array $body = [])
 *
 * @see \SautiPro\Client
 */
class SautiPro extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return 'sautipro';
    }
}
