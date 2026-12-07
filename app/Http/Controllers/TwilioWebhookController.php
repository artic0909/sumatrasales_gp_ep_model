<?php

namespace App\Http\Controllers;

use App\Models\Lead;
use App\Models\LeadFollowup;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;

class TwilioWebhookController extends Controller
{
    /**
     * Handle incoming WhatsApp messages from Twilio (GET health check + POST webhook).
     */
    public function incoming(Request $request)
    {
        if ($request->isMethod('get')) {
            return response()->json([
                'status' => 'ok',
                'service' => 'Twilio WhatsApp Incoming Webhook',
                'configured_number' => config('services.twilio.whatsapp_number'),
            ]);
        }

        $from        = (string) $request->input('From', '');
        $to          = (string) $request->input('To', '');
        $body        = trim((string) $request->input('Body', ''));
        $messageSid  = (string) $request->input('MessageSid', '');
        $profileName = trim((string) $request->input('ProfileName', ''));
        $waId        = (string) $request->input('WaId', '');
        $numMedia    = (int) $request->input('NumMedia', 0);

        Log::info('[Twilio WhatsApp Incoming]', [
            'message_sid' => $messageSid,
            'from'        => $from,
            'to'          => $to,
            'wa_id'       => $waId,
            'profile'     => $profileName,
            'num_media'   => $numMedia,
            'body'        => $body,
        ]);

        // Match incoming WhatsApp sender against CRM Leads and log in Follow-up timeline
        $rawDigits = preg_replace('/[^0-9]/', '', $waId ?: str_ireplace('whatsapp:', '', $from));
        $last10 = strlen($rawDigits) >= 10 ? substr($rawDigits, -10) : $rawDigits;

        if (!empty($last10) && Schema::hasTable('leads') && Schema::hasTable('lead_followups')) {
            $lead = Lead::where('phone', 'like', "%{$last10}%")
                ->latest()
                ->first();

            if ($lead) {
                $notePrefix = $profileName ? "[Incoming WhatsApp - {$profileName}]" : "[Incoming WhatsApp]";
                $mediaNote = $numMedia > 0 ? " ({$numMedia} attachment" . ($numMedia > 1 ? 's' : '') . ")" : '';
                $fullNote = trim("{$notePrefix}{$mediaNote}: " . ($body !== '' ? $body : '[Media / Empty message]'));

                LeadFollowup::create([
                    'lead_id'         => $lead->id,
                    'type'            => 'whatsapp',
                    'notes'           => $fullNote,
                    'status'          => $lead->status === 'new' ? 'contacted' : $lead->status,
                    'followup_date'   => now(),
                    'created_by_name' => 'Twilio WhatsApp',
                ]);
            }
        }

        // Return empty TwiML response so Twilio marks delivery as 200 OK without auto-replying
        return response('<?xml version="1.0" encoding="UTF-8"?><Response></Response>', 200)
            ->header('Content-Type', 'text/xml');
    }

    /**
     * Handle WhatsApp message delivery status callbacks from Twilio.
     */
    public function status(Request $request)
    {
        if ($request->isMethod('get')) {
            return response()->json([
                'status' => 'ok',
                'service' => 'Twilio WhatsApp Status Callback',
            ]);
        }

        $messageSid    = (string) $request->input('MessageSid', '');
        $messageStatus = (string) $request->input('MessageStatus', '');
        $to            = (string) $request->input('To', '');
        $errorCode     = $request->input('ErrorCode');
        $errorMessage  = $request->input('ErrorMessage');

        $context = [
            'message_sid' => $messageSid,
            'status'      => $messageStatus,
            'to'          => $to,
        ];

        if ($errorCode || $errorMessage) {
            $context['error_code'] = $errorCode;
            $context['error_message'] = $errorMessage;
            Log::warning('[Twilio WhatsApp Status Error]', $context);
        } else {
            Log::info('[Twilio WhatsApp Status]', $context);
        }

        return response()->json(['received' => true]);
    }

    /**
     * Show quick Twilio WhatsApp template test page.
     */
    public function testForm()
    {
        return view('admin.whatsapp_test');
    }

    /**
     * Send a test WhatsApp template message using Twilio ContentSid.
     */
    public function sendTest(Request $request)
    {
        $request->validate([
            'phone' => 'required|string|min:8|max:25',
            'content_sid' => 'nullable|string|max:64',
            'variables' => 'nullable|string',
        ]);

        $contentSid = trim((string) ($request->input('content_sid') ?: 'HX34c7e66e377094a15db9e62e930deebf'));
        $variables = [];
        if ($request->filled('variables')) {
            $decoded = json_decode($request->input('variables'), true);
            if (json_last_error() !== JSON_ERROR_NONE || !is_array($decoded)) {
                return back()->withInput()->with('error', 'Invalid JSON format in Variables field.');
            }
            $variables = $decoded;
        }

        $result = \App\Services\TwilioWhatsAppService::sendTemplate(
            $request->input('phone'),
            $contentSid,
            $variables,
            url('/twilio/whatsapp/status')
        );

        if ($result['success']) {
            return back()->withInput()->with('success', 'WhatsApp template sent! Message SID: ' . ($result['sid'] ?? 'N/A'));
        }

        return back()->withInput()->with('error', 'Twilio Error: ' . ($result['error'] ?? 'Unknown error'));
    }
}
