<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Lead;
use App\Services\FacebookCapiService;
use Illuminate\Http\Request;

class LeadController extends Controller
{
    /**
     * Display Facebook Leads listing with search & filters.
     */
    public function index(Request $request)
    {
        $query = Lead::query();

        $decodedCampaignRef = null;
        if ($request->filled('campaign_ref')) {
            $b64 = strtr(trim($request->campaign_ref), '-_', '+/');
            $pad = strlen($b64) % 4;
            if ($pad) {
                $b64 .= str_repeat('=', 4 - $pad);
            }
            $decoded = base64_decode($b64, true);
            if ($decoded !== false && $decoded !== '') {
                $decodedCampaignRef = $decoded;
            }
        }

        $activeCampaignLabel = $request->campaign ?: ($decodedCampaignRef ?: ($request->ad ?: $request->campaign_id));

        // Filter by Campaign, Ad Name, or Ad ID (Exact or Fuzzy Match)
        if ($request->filled('campaign') || $decodedCampaignRef || $request->filled('campaign_id') || $request->filled('ad')) {
            $filter = trim($request->campaign ?: ($decodedCampaignRef ?: ($request->campaign_id ?: $request->ad)));
            $explicitId = $request->filled('campaign_id') ? trim($request->campaign_id) : null;

            // Clean any leading 'Post: "' and trailing quotes/emojis for flexible matching
            $cleanKeyword = preg_replace('/^Post:\s*"/ui', '', $filter);
            $cleanKeyword = trim(trim($cleanKeyword, "\"'\t\n\r\0\x0B"));

            $query->where(function ($q) use ($filter, $cleanKeyword, $explicitId) {
                $q->where('campaign_id', $filter)
                  ->orWhere('ad_id', $filter)
                  ->orWhere('form_id', $filter)
                  ->orWhere('campaign_name', 'like', "%{$filter}%")
                  ->orWhere('ad_name', 'like', "%{$filter}%")
                  ->orWhere('form_name', 'like', "%{$filter}%");

                if ($explicitId && $explicitId !== $filter) {
                    $q->orWhere('campaign_id', $explicitId)
                      ->orWhere('ad_id', $explicitId);
                }

                if (!empty($cleanKeyword) && mb_strlen($cleanKeyword) >= 3) {
                    $subWord = mb_substr($cleanKeyword, 0, 20);
                    $q->orWhere('campaign_name', 'like', "%{$subWord}%")
                      ->orWhere('ad_name', 'like', "%{$subWord}%")
                      ->orWhere('form_name', 'like', "%{$subWord}%");
                }
            });
        }

        // Search by keyword
        if ($request->filled('search')) {
            $search = trim($request->search);
            $cleanSearch = preg_replace('/^Post:\s*"/ui', '', $search);
            $cleanSearch = trim(trim($cleanSearch, "\"'\t\n\r\0\x0B"));

            $query->where(function ($q) use ($search, $cleanSearch) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%")
                  ->orWhere('ad_name', 'like', "%{$search}%")
                  ->orWhere('campaign_name', 'like', "%{$search}%")
                  ->orWhere('form_name', 'like', "%{$search}%")
                  ->orWhere('fb_leadgen_id', 'like', "%{$search}%");

                if (!empty($cleanSearch) && $cleanSearch !== $search && mb_strlen($cleanSearch) >= 3) {
                    $subWord = mb_substr($cleanSearch, 0, 20);
                    $q->orWhere('campaign_name', 'like', "%{$subWord}%")
                      ->orWhere('ad_name', 'like', "%{$subWord}%")
                      ->orWhere('form_name', 'like', "%{$subWord}%");
                }
            });
        }

        // Filter by status
        if ($request->filled('status') && in_array($request->status, ['new', 'good_lead', 'bad_lead', 'contacted'])) {
            $query->where('status', $request->status);
        }

        // Filter by Meta CAPI sync status
        if ($request->filled('synced')) {
            if ($request->synced === 'synced') {
                $query->where('synced_to_fb', true);
            } elseif ($request->synced === 'unsynced') {
                $query->where('synced_to_fb', false);
            }
        }

        // Filter by Date Range (From Date & To Date)
        if ($request->filled('from_date')) {
            $query->whereDate('created_at', '>=', $request->from_date);
        }
        if ($request->filled('to_date')) {
            $query->whereDate('created_at', '<=', $request->to_date);
        }

        // Per page pagination
        $perPageInput = strtolower(trim((string) $request->input('per_page', '10')));
        if ($perPageInput === 'all') {
            $totalCount = (clone $query)->count();
            $perPage = max($totalCount, 1);
        } elseif (in_array((int)$perPageInput, [10, 20, 50, 100])) {
            $perPage = (int) $perPageInput;
        } else {
            $perPage = 10;
        }

        if (\Illuminate\Support\Facades\Schema::hasTable('lead_followups')) {
            $query->withCount('followups')->with('latestFollowup');
        }

        $leads = $query->latest()->paginate($perPage)->withQueryString();

        // Counters for quick stats
        $totalLeads  = Lead::count();
        $newCount    = Lead::where('status', 'new')->count();
        $goodCount   = Lead::where('status', 'good_lead')->count();
        $badCount    = Lead::where('status', 'bad_lead')->count();
        $syncedCount = Lead::where('synced_to_fb', true)->count();

        // Get list of distinct Ads & Campaigns for filtering
        $availableAds = Lead::where(function($q) {
                $q->whereNotNull('ad_name')->where('ad_name', '!=', '')
                  ->orWhereNotNull('campaign_name')->where('campaign_name', '!=', '')
                  ->orWhereNotNull('form_name')->where('form_name', '!=', '');
            })
            ->select('ad_name', 'ad_id')
            ->distinct()
            ->orderBy('ad_name')
            ->get();

        return view('admin.leads.ads.index', compact(
            'leads',
            'totalLeads',
            'newCount',
            'goodCount',
            'badCount',
            'syncedCount',
            'availableAds',
            'activeCampaignLabel'
        ));
    }

    /**
     * Show the form for creating a new lead manually.
     */
    public function create()
    {
        return view('admin.leads.ads.create');
    }

    /**
     * Store a newly created lead in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'          => 'required|string|max:255',
            'email'         => 'nullable|email|max:255',
            'phone'         => 'nullable|string|max:50',
            'ad_name'       => 'nullable|string|max:255',
            'ad_id'         => 'nullable|string|max:100',
            'campaign_name' => 'nullable|string|max:255',
            'status'        => 'required|in:new,good_lead,bad_lead,contacted',
            'notes'         => 'nullable|string',
        ]);

        $lead = Lead::create($validated);

        // If marked as good lead right away, trigger Meta CAPI
        if ($lead->status === 'good_lead') {
            $capiResult = FacebookCapiService::sendStatusEvent($lead, 'QualifiedLead');
            if ($capiResult['success']) {
                $lead->update([
                    'synced_to_fb' => true,
                    'synced_at' => now(),
                ]);
            }
        }

        return redirect()->route('admin.leads.index')->with('success', 'Lead created successfully!');
    }

    /**
     * Display the specified lead.
     */
    public function show($id)
    {
        $lead = Lead::findOrFail($id);
        return view('admin.leads.ads.view', compact('lead'));
    }

    /**
     * Show the form for editing the specified lead.
     */
    public function edit($id)
    {
        $lead = Lead::findOrFail($id);
        return view('admin.leads.ads.edit', compact('lead'));
    }

    /**
     * Update the specified lead in storage.
     */
    public function update(Request $request, $id)
    {
        $lead = Lead::findOrFail($id);

        $validated = $request->validate([
            'name'          => 'required|string|max:255',
            'email'         => 'nullable|email|max:255',
            'phone'         => 'nullable|string|max:50',
            'ad_name'       => 'nullable|string|max:255',
            'campaign_name' => 'nullable|string|max:255',
            'status'        => 'required|in:new,good_lead,bad_lead,contacted',
            'notes'         => 'nullable|string',
        ]);

        $oldStatus = $lead->status;
        $lead->update($validated);

        // If status changed to good_lead and not synced yet, push to Meta CAPI
        if ($lead->status === 'good_lead' && ($oldStatus !== 'good_lead' || !$lead->synced_to_fb)) {
            $capiResult = FacebookCapiService::sendStatusEvent($lead, 'QualifiedLead');
            if ($capiResult['success']) {
                $lead->update([
                    'synced_to_fb' => true,
                    'synced_at' => now(),
                ]);
                return redirect()->route('admin.leads.index')->with('success', 'Lead updated and successfully synced to Meta CAPI as QualifiedLead!');
            } else {
                return redirect()->route('admin.leads.index')->with('warning', 'Lead updated, but Meta CAPI sync returned: ' . ($capiResult['error'] ?? 'Unknown error'));
            }
        }

        return redirect()->route('admin.leads.index')->with('success', 'Lead updated successfully!');
    }

    /**
     * Update lead review status and trigger CAPI feedback loop when marked as 'good_lead'.
     */
    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:new,good_lead,bad_lead,contacted'
        ]);

        $lead = Lead::findOrFail($id);
        $lead->status = $request->status;

        $syncedMessage = '';

        if ($request->status === 'good_lead') {
            $capiResult = FacebookCapiService::sendStatusEvent($lead, 'QualifiedLead');
            if ($capiResult['success']) {
                $lead->synced_to_fb = true;
                $lead->synced_at = now();
                $syncedMessage = ' and successfully synced with Meta CAPI (QualifiedLead event)!';
            } else {
                $syncedMessage = ', but Meta CAPI sync failed: ' . ($capiResult['error'] ?? 'Unknown error');
            }
        }

        $lead->save();

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'status' => $lead->status,
                'synced_to_fb' => $lead->synced_to_fb,
                'message' => 'Lead status updated' . $syncedMessage
            ]);
        }

        return back()->with('success', 'Lead status updated to ' . ucfirst(str_replace('_', ' ', $lead->status)) . $syncedMessage);
    }

    /**
     * Explicitly trigger / resync Meta CAPI for a lead.
     */
    public function syncCapi($id)
    {
        $lead = Lead::findOrFail($id);
        $eventName = ($lead->status === 'good_lead') ? 'QualifiedLead' : 'Lead';

        $result = FacebookCapiService::sendStatusEvent($lead, $eventName);

        if ($result['success']) {
            $lead->update([
                'synced_to_fb' => true,
                'synced_at' => now(),
            ]);
            return back()->with('success', "Meta CAPI event ({$eventName}) sent successfully!");
        }

        return back()->with('error', 'Meta CAPI delivery failed: ' . ($result['error'] ?? 'Unknown error'));
    }

    /**
     * Delete a single lead.
     */
    public function destroy($id)
    {
        $lead = Lead::findOrFail($id);
        $lead->delete();

        return redirect()->route('admin.leads.index')->with('success', 'Lead deleted successfully.');
    }

    /**
     * Bulk delete leads.
     */
    public function bulkDestroy(Request $request)
    {
        $ids = $request->input('ids', []);
        if (!empty($ids)) {
            Lead::whereIn('id', $ids)->delete();
            return redirect()->route('admin.leads.index')->with('success', count($ids) . ' leads deleted successfully.');
        }

        return redirect()->route('admin.leads.index')->with('error', 'No leads selected for deletion.');
    }

    /**
     * Fetch past historical leads directly from Facebook Instant Forms across all pages & ad campaigns.
     */
    public function syncPastLeads()
    {
        try {
            $beforeCount = Lead::count();
            $exitCode = \Illuminate\Support\Facades\Artisan::call('fb:sync-past-leads');
            $output = \Illuminate\Support\Facades\Artisan::output();
            $afterCount = Lead::count();
            $newlyAdded = max(0, $afterCount - $beforeCount);

            if ($exitCode !== 0) {
                return back()->with('error', 'Meta Lead Ads sync failed: ' . trim($output));
            }

            $syncedCount = 0;
            if (preg_match('/Total\s+(\d+)\s+new\/updated\s+lead\(s\)\s+synced/i', $output, $m)) {
                $syncedCount = (int) $m[1];
            }

            return back()->with('success', "Meta Lead Ads synchronized! Synced {$syncedCount} lead(s) ({$newlyAdded} newly added). Total {$afterCount} lead(s) in CRM.");
        } catch (\Throwable $e) {
            return back()->with('error', 'Exception while syncing past leads: ' . $e->getMessage());
        }
    }

    /**
     * Send a brand-specific WhatsApp template message to a lead via Twilio.
     */
    public function sendWhatsApp(Request $request, $id)
    {
        $request->validate([
            'brand'        => 'required|string|in:sspl,doctorwala_patient,doctorwala_partner,rani_matrimonial,schoolwala,geofence',
            'partner_type' => 'nullable|string|in:opd,pathology,opd_pathology,doctor',
            'language'     => 'required|string|in:english,bengali',
        ]);

        $lead = Lead::findOrFail($id);
        if (empty($lead->phone)) {
            return response()->json(['success' => false, 'message' => 'This lead does not have a phone number.'], 422);
        }

        $brand = $request->input('brand');
        $partnerType = $request->input('partner_type');
        $language = $request->input('language');

        if ($brand === 'doctorwala_partner' && empty($partnerType)) {
            return response()->json(['success' => false, 'message' => 'Please select a Doctorwala Partner type.'], 422);
        }

        // Template SID mapping table
        $templateMap = [
            'sspl' => [
                'bengali' => 'HX9671f9cfd19bb743905bcee0b8692d13', // sspl_sspl_bng
                'english' => 'HXdca3ee0c9e413924b232734eab54edfa', // sspl_sspl_eng
            ],
            'doctorwala_patient' => [
                'bengali' => 'HX4f1d7f5c924adb171cd2c2460cfc488e', // sspl_dw_user_bng
                'english' => 'HX8d0fdc569ec11cc58800a14fef761705', // sspl_dw_user_eng
            ],
            'doctorwala_partner' => [
                'opd' => [
                    'english' => 'HX72cf0e2a6debf01e643986fb11c333d9', // sspl_dw_partner_opd_eng
                    'bengali' => 'HX7f586c04d5f6cccf63d1d7a0efcc42b5', // sspl_dw_partner_opd_bng
                ],
                'pathology' => [
                    'english' => 'HX578e69979a33af901f1105eecf9dad0f', // sspl_dw_partner_path_eng
                    'bengali' => 'HXa4221696703bfbedca15a8ffbe5b8dce', // sspl_dw_partner_path_bng
                ],
                'opd_pathology' => [
                    'english' => 'HX28afac452f687428fdb385c2ad68a2da', // sspl_dw_partner_opd_path_eng
                    'bengali' => 'HXa444c9505ddbe5ad6a9187f3bed00c35', // sspl_dw_partner_opd_path_bng
                ],
                'doctor' => [
                    'english' => 'HXdb5b6e910de917674310708e40aa61d8', // sspl_dw_partner_doctor_eng
                    'bengali' => 'HX090062a1f6441da103d3e160e177cf27', // sspl_dw_partner_doctor_bng
                ],
                'bengali' => 'HX7b80e7cb9fa0d07a7871d00fa88d1770', // sspl_dw_partner_bng (fallback)
                'english' => 'HX865892cf6511f4f371523c851b7c716c', // sspl_dw_partner_eng (fallback)
            ],
            'rani_matrimonial' => [
                'english' => 'HX22af7c7b718b04742182f1646c598884', // sspl_rm_eng
                'bengali' => 'HXe3e6153cb20233dbf39f84aec3157c60', // sspl_rm_bng
            ],
            'schoolwala' => [
                'english' => 'HX868e74d6911a33b35699dc07bdc347cd', // Schoolwala EN (named sspl_rm_eng in Twilio)
                'bengali' => 'HX773edfad1ee07e162aa5f2069ba38300', // sspl_sw_bng
            ],
            'geofence' => [
                'english' => 'HX7f0601920aec61126934068378d8c1a1', // sspl_geofence_beng (EN)
                'bengali' => 'HX069fd7fb621bceeec56d1951d81bc75d', // sspl_geofence_bng
            ],
        ];

        $templateSid = null;
        if ($brand === 'doctorwala_partner') {
            $templateSid = $templateMap[$brand][$partnerType][$language]
                ?? ($templateMap[$brand][$language] ?? null);
        } else {
            $templateSid = $templateMap[$brand][$language] ?? null;
        }

        if (empty($templateSid)) {
            return response()->json([
                'success' => false,
                'message' => 'WhatsApp template is not configured yet for this brand/language.',
            ], 422);
        }

        $leadName = trim((string) $lead->name) ?: 'Customer';
        $result = \App\Services\TwilioWhatsAppService::sendTemplate(
            $lead->phone,
            $templateSid,
            ['1' => $leadName],
            url('/twilio/whatsapp/status')
        );

        if (!$result['success']) {
            return response()->json([
                'success' => false,
                'message' => 'Twilio Error: ' . ($result['error'] ?? 'Failed to send WhatsApp message.'),
            ], 422);
        }

        $followupsCount = null;
        if (\Illuminate\Support\Facades\Schema::hasTable('lead_followups')) {
            $brandLabel = ucwords(str_replace('_', ' ', $brand)) . ($partnerType ? ' (' . strtoupper($partnerType) . ')' : '');
            $langLabel = ucfirst($language);

            \App\Models\LeadFollowup::create([
                'lead_id'         => $lead->id,
                'type'            => 'whatsapp',
                'notes'           => "Sent WhatsApp Template: {$brandLabel} - {$langLabel}",
                'status'          => $lead->status === 'new' ? 'contacted' : $lead->status,
                'followup_date'   => now(),
                'user_id'         => auth()->id(),
                'created_by_name' => auth()->user()->name ?? 'Admin',
            ]);

            $followupsCount = $lead->followups()->count();
        }

        return response()->json([
            'success'         => true,
            'message'         => 'WhatsApp message sent successfully!',
            'followups_count' => $followupsCount,
        ]);
    }
}

