<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class TwilioWhatsAppService
{
    /**
     * Send a free-form WhatsApp message via Twilio REST API.
     */
    public static function sendMessage(string $toPhone, string $body, ?string $statusCallbackUrl = null): array
    {
        return self::dispatchTwilioMessage($toPhone, ['Body' => $body], $statusCallbackUrl);
    }

    /**
     * Send a WhatsApp Content Template message via Twilio REST API.
     */
    public static function sendTemplate(string $toPhone, string $contentSid, array $contentVariables = [], ?string $statusCallbackUrl = null): array
    {
        $extra = ['ContentSid' => trim($contentSid)];
        if (!empty($contentVariables)) {
            $extra['ContentVariables'] = json_encode($contentVariables);
        }

        return self::dispatchTwilioMessage($toPhone, $extra, $statusCallbackUrl);
    }

    /**
     * Shared dispatcher for Twilio WhatsApp REST API messages.
     *
     * @return array{success:bool, sid:?string, error:?string, response:?array}
     */
    private static function dispatchTwilioMessage(string $toPhone, array $messageParams, ?string $statusCallbackUrl = null): array
    {
        $accountSid = config('services.twilio.account_sid');
        $authSid = config('services.twilio.sid') ?: $accountSid;
        $authToken = config('services.twilio.auth_token');
        $fromNumber = config('services.twilio.whatsapp_number');
        $messagingServiceSid = config('services.twilio.messaging_service_sid');

        if (empty($accountSid) || empty($authSid) || empty($authToken)) {
            $msg = 'Twilio credentials missing in .env (TWILIO_ACCOUNT_SID / TWILIO_SID / TWILIO_AUTH_TOKEN).';
            Log::warning('[Twilio WhatsApp] ' . $msg);
            return ['success' => false, 'sid' => null, 'error' => $msg, 'response' => null];
        }

        $to = self::formatWhatsAppNumber($toPhone);
        if (empty($to)) {
            return ['success' => false, 'sid' => null, 'error' => 'Invalid recipient phone number.', 'response' => null];
        }

        $payload = array_merge(['To' => $to], $messageParams);

        $isTemplate = !empty($messageParams['ContentSid']);

        // For ContentSid templates, Twilio recommends MessagingServiceSid if configured;
        // otherwise use From (whatsapp:+...)
        if ($isTemplate && !empty($messagingServiceSid)) {
            $payload['MessagingServiceSid'] = trim($messagingServiceSid);
        } elseif (!empty($fromNumber)) {
            $payload['From'] = self::formatWhatsAppNumber($fromNumber);
        } elseif (!empty($messagingServiceSid)) {
            $payload['MessagingServiceSid'] = trim($messagingServiceSid);
        } else {
            return ['success' => false, 'sid' => null, 'error' => 'TWILIO_WHATSAPP_NUMBER or TWILIO_MESSAGING_SERVICE_SID is required.', 'response' => null];
        }

        if (!empty($statusCallbackUrl)) {
            $payload['StatusCallback'] = $statusCallbackUrl;
        }

        try {
            $endpoint = "https://api.twilio.com/2010-04-01/Accounts/{$accountSid}/Messages.json";
            $response = Http::withBasicAuth($authSid, $authToken)
                ->asForm()
                ->timeout(15)
                ->post($endpoint, $payload);

            // If MessagingServiceSid failed (e.g. sender not in pool yet) and we have From, retry once with From
            if (!$response->successful() && isset($payload['MessagingServiceSid']) && !empty($fromNumber)) {
                $retryPayload = $payload;
                unset($retryPayload['MessagingServiceSid']);
                $retryPayload['From'] = self::formatWhatsAppNumber($fromNumber);

                $retryResponse = Http::withBasicAuth($authSid, $authToken)
                    ->asForm()
                    ->timeout(15)
                    ->post($endpoint, $retryPayload);

                if ($retryResponse->successful()) {
                    $response = $retryResponse;
                }
            }

            if ($response->successful()) {
                $data = $response->json();
                return [
                    'success' => true,
                    'sid' => $data['sid'] ?? null,
                    'error' => null,
                    'response' => $data,
                ];
            }

            $err = $response->json('message') ?? ('HTTP ' . $response->status());
            $code = $response->json('code');
            $fullErr = $code ? "[Code {$code}] {$err}" : $err;
            Log::warning('[Twilio WhatsApp] Send failed: ' . $fullErr, ['status' => $response->status(), 'body' => $response->body()]);

            return [
                'success' => false,
                'sid' => null,
                'error' => $fullErr,
                'response' => $response->json(),
            ];
        } catch (\Throwable $e) {
            Log::error('[Twilio WhatsApp] Exception: ' . $e->getMessage());
            return ['success' => false, 'sid' => null, 'error' => $e->getMessage(), 'response' => null];
        }
    }

    /**
     * Normalize a phone number to Twilio WhatsApp format (whatsapp:+...).
     */
    public static function formatWhatsAppNumber(string $phone): string
    {
        $clean = trim(str_ireplace('whatsapp:', '', $phone));
        $digits = preg_replace('/[^0-9+]/', '', $clean);
        if (empty($digits)) {
            return '';
        }

        if (!str_starts_with($digits, '+')) {
            // Default to India (+91) for 10-digit numbers
            if (strlen($digits) === 10) {
                $digits = '+91' . $digits;
            } else {
                $digits = '+' . $digits;
            }
        }

        return 'whatsapp:' . $digits;
    }
}
