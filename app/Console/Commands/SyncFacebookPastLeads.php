<?php

namespace App\Console\Commands;

use App\Models\Lead;
use App\Services\FacebookCapiService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class SyncFacebookPastLeads extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'fb:sync-past-leads {--page_id= : Specific Facebook Page ID} {--form_id= : Specific Form ID} {--ad_account_id= : Meta Ad Account ID}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Fetch and backfill historical leads from Meta Lead Ads across all pages, ad campaigns & lead forms.';

    protected array $syncErrors = [];

    /**
     * Execute the console command.
     */
    public function handle()
    {
        // Prefer System User / CAPI token first (has Ad Account + multi-page permissions), fallback to Page token
        $rawToken = config('services.facebook.capi_access_token')
            ?: env('FB_CAPI_ACCESS_TOKEN')
            ?: config('services.facebook.page_access_token')
            ?: env('FB_PAGE_ACCESS_TOKEN');

        if (empty($rawToken)) {
            $this->error('Facebook Access Token is missing in .env (FB_CAPI_ACCESS_TOKEN or FB_PAGE_ACCESS_TOKEN).');
            return 1;
        }

        $adAccountIdInput = $this->option('ad_account_id') ?: (config('services.facebook.ad_account_id') ?: env('FB_AD_ACCOUNT_ID'));
        $actId = !empty($adAccountIdInput) ? (str_starts_with((string)$adAccountIdInput, 'act_') ? $adAccountIdInput : 'act_' . $adAccountIdInput) : null;
        $directFormId = $this->option('form_id');

        $this->info("=======================================================");
        $this->info("Starting Comprehensive Meta Lead Ads Synchronization...");
        $this->info("=======================================================");
        $totalSynced = 0;
        $processedLeadIds = [];
        $processedFormIds = [];
        $discoveredPages = [];
        $this->syncErrors = [];

        // If user passed --form_id directly, sync it immediately
        if ($directFormId) {
            $res = $this->syncLeadsEndpoint("https://graph.facebook.com/v19.0/{$directFormId}/leads", $rawToken, [
                'form_id' => $directFormId,
            ], $processedLeadIds);
            $totalSynced += $res['count'];
            if ($res['success']) {
                $processedFormIds[] = $directFormId;
            }
        }

        // -------------------------------------------------------------
        // STRATEGY 1: Fetch all Lead Forms directly from the Ad Account
        // -------------------------------------------------------------
        if ($actId) {
            $this->info("Scanning Ad Account: {$actId} for Lead Forms (/leadgen_forms)...");
            try {
                $formsRes = Http::timeout(20)->get("https://graph.facebook.com/v19.0/{$actId}/leadgen_forms", [
                    'fields' => 'id,name,status,leads_count,page_id,page{id,name}',
                    'limit' => 100,
                    'access_token' => $rawToken,
                ]);

                if ($formsRes->successful()) {
                    $accountForms = $formsRes->json('data') ?? [];
                    $this->info("Found " . count($accountForms) . " form(s) registered in Ad Account {$actId}.");

                    foreach ($accountForms as $form) {
                        $fId = $form['id'];
                        $fName = $form['name'] ?? 'Lead Form';
                        $formPageId = $form['page']['id'] ?? ($form['page_id'] ?? null);
                        $pageName = $form['page']['name'] ?? ($formPageId ?? 'Meta Page');
                        $leadsCount = $form['leads_count'] ?? '?';

                        if ($formPageId) {
                            $discoveredPages[$formPageId] = ['id' => $formPageId, 'name' => $pageName];
                        }

                        $formToken = $formPageId
                            ? (FacebookCapiService::resolvePageAccessToken($rawToken, (string)$formPageId) ?: $rawToken)
                            : $rawToken;

                        $this->line("Fetching leads for Form: \"{$fName}\" (Page: {$pageName}, Leads: {$leadsCount})...");

                        $res = $this->syncLeadsEndpoint("https://graph.facebook.com/v19.0/{$fId}/leads", $formToken, [
                            'form_id' => $fId,
                            'form_name' => $fName,
                            'page_id' => $formPageId,
                            'campaign_name' => $fName,
                        ], $processedLeadIds);

                        if ($res['success']) {
                            $processedFormIds[] = $fId;
                            $totalSynced += $res['count'];
                            $this->info("  -> Imported {$res['count']} lead(s) from \"{$fName}\".");
                        } else {
                            $this->warn("  -> Could not fetch \"{$fName}\": " . ($res['error'] ?? 'API error'));
                        }
                    }
                } else {
                    $errMsg = $formsRes->json('error.message') ?? 'Not supported';
                    $this->line("Ad Account leadgen_forms notice: " . $errMsg);
                }
            } catch (\Throwable $e) {
                $this->warn("Ad account forms scan exception: " . $e->getMessage());
            }
        }

        // -------------------------------------------------------------
        // STRATEGY 2: Fetch Leads directly for each Ad (/ad_id/leads) & Creative Forms
        // -------------------------------------------------------------
        if ($actId) {
            $this->info("Scanning all Ads in {$actId} for Direct Ad Leads & Attached Forms...");
            try {
                $adsNextUrl = "https://graph.facebook.com/v19.0/{$actId}/ads?" . http_build_query([
                    'fields' => 'id,name,effective_object_story_id,campaign{id,name},adset{id,name},creative{id,name,object_story_spec,asset_feed_spec}',
                    'limit' => 100,
                    'access_token' => $rawToken,
                ]);

                $adPageCount = 0;
                $allAds = [];
                while ($adsNextUrl && $adPageCount < 10) {
                    $adPageCount++;
                    $adsResponse = Http::timeout(20)->get($adsNextUrl);
                    if (!$adsResponse->successful()) {
                        $this->warn("Ad level scan error: " . ($adsResponse->json('error.message') ?? 'HTTP ' . $adsResponse->status()));
                        break;
                    }
                    $allAds = array_merge($allAds, $adsResponse->json('data') ?? []);
                    $adsNextUrl = $adsResponse->json('paging.next') ?? null;
                }

                $this->info("Found " . count($allAds) . " ad(s) in Ad Account.");

                foreach ($allAds as $ad) {
                    $adId = $ad['id'] ?? null;
                    $adName = $ad['name'] ?? null;
                    $campaignId = $ad['campaign']['id'] ?? null;
                    $campaignName = $ad['campaign']['name'] ?? null;
                    $adsetId = $ad['adset']['id'] ?? null;
                    $adsetName = $ad['adset']['name'] ?? null;

                    $creative = $ad['creative'] ?? [];
                    $adPageId = $creative['object_story_spec']['page_id'] ?? null;
                    if (!$adPageId && !empty($ad['effective_object_story_id']) && str_contains($ad['effective_object_story_id'], '_')) {
                        $adPageId = explode('_', $ad['effective_object_story_id'])[0];
                    }
                    if ($adPageId) {
                        $discoveredPages[$adPageId] = $discoveredPages[$adPageId] ?? ['id' => $adPageId, 'name' => 'Page ' . $adPageId];
                    }

                    $adToken = $adPageId
                        ? (FacebookCapiService::resolvePageAccessToken($rawToken, (string)$adPageId) ?: $rawToken)
                        : $rawToken;

                    $creativeFormId = $this->extractFormIdFromCreative($creative);

                    if ($creativeFormId && !in_array($creativeFormId, $processedFormIds)) {
                        $this->line("Found Form {$creativeFormId} in creative for Ad \"{$adName}\"...");
                        $res = $this->syncLeadsEndpoint("https://graph.facebook.com/v19.0/{$creativeFormId}/leads", $adToken, [
                            'page_id' => $adPageId,
                            'form_id' => $creativeFormId,
                            'ad_id' => $adId,
                            'ad_name' => $adName,
                            'campaign_id' => $campaignId,
                            'campaign_name' => $campaignName,
                            'adset_id' => $adsetId,
                            'adset_name' => $adsetName,
                        ], $processedLeadIds);
                        if ($res['success']) {
                            $processedFormIds[] = $creativeFormId;
                            $totalSynced += $res['count'];
                        }
                    }

                    // Also query direct /{ad_id}/leads
                    if ($adId) {
                        $this->line("Checking direct leads for Ad: \"{$adName}\" (ID: {$adId})...");
                        $res = $this->syncLeadsEndpoint("https://graph.facebook.com/v19.0/{$adId}/leads", $rawToken, [
                            'page_id' => $adPageId,
                            'ad_id' => $adId,
                            'ad_name' => $adName,
                            'campaign_id' => $campaignId,
                            'campaign_name' => $campaignName,
                            'adset_id' => $adsetId,
                            'adset_name' => $adsetName,
                        ], $processedLeadIds);

                        if (!$res['success'] && $adToken !== $rawToken) {
                            $res = $this->syncLeadsEndpoint("https://graph.facebook.com/v19.0/{$adId}/leads", $adToken, [
                                'page_id' => $adPageId,
                                'ad_id' => $adId,
                                'ad_name' => $adName,
                                'campaign_id' => $campaignId,
                                'campaign_name' => $campaignName,
                                'adset_id' => $adsetId,
                                'adset_name' => $adsetName,
                            ], $processedLeadIds);
                        }

                        if ($res['count'] > 0) {
                            $this->info("  -> Found & synced {$res['count']} lead(s) directly from Ad \"{$adName}\"!");
                            $totalSynced += $res['count'];
                        }
                    }
                }
            } catch (\Throwable $e) {
                $this->warn("Ad level scan exception: " . $e->getMessage());
            }

            // Also check direct /{campaign_id}/leads for any Lead Gen campaigns
            $this->info("Scanning Campaigns in {$actId} for Direct Campaign Leads...");
            try {
                $campsRes = Http::timeout(20)->get("https://graph.facebook.com/v19.0/{$actId}/campaigns", [
                    'fields' => 'id,name,objective',
                    'limit' => 100,
                    'access_token' => $rawToken,
                ]);

                if ($campsRes->successful()) {
                    $campaigns = $campsRes->json('data') ?? [];
                    foreach ($campaigns as $camp) {
                        $cId = $camp['id'] ?? null;
                        $cName = $camp['name'] ?? null;

                        if ($cId) {
                            $res = $this->syncLeadsEndpoint("https://graph.facebook.com/v19.0/{$cId}/leads", $rawToken, [
                                'campaign_id' => $cId,
                                'campaign_name' => $cName,
                            ], $processedLeadIds);

                            if ($res['count'] > 0) {
                                $this->info("  -> Found & synced {$res['count']} lead(s) directly from Campaign \"{$cName}\"!");
                                $totalSynced += $res['count'];
                            }
                        }
                    }
                }
            } catch (\Throwable $e) {
                $this->warn("Campaign level scan exception: " . $e->getMessage());
            }
        }

        // -------------------------------------------------------------
        // STRATEGY 3: Discover all Business Pages and fetch their Forms
        // -------------------------------------------------------------
        $pages = [];
        if ($this->option('page_id')) {
            $pages = [['id' => $this->option('page_id'), 'name' => 'Specified Page']];
        } else {
            $this->info("Discovering all Facebook Pages in Business Portfolio...");
            
            // Try /me/accounts
            try {
                $accRes = Http::timeout(10)->get("https://graph.facebook.com/v19.0/me/accounts", [
                    'fields' => 'id,name,access_token',
                    'limit' => 100,
                    'access_token' => $rawToken,
                ]);
                if ($accRes->successful() && !empty($accRes->json('data'))) {
                    foreach ($accRes->json('data') as $p) {
                        $pages[$p['id']] = $p;
                    }
                }
            } catch (\Throwable $e) {}

            // Try /me/businesses to get all owned and client pages
            try {
                $bizRes = Http::timeout(10)->get("https://graph.facebook.com/v19.0/me/businesses", [
                    'fields' => 'id,name',
                    'access_token' => $rawToken,
                ]);
                if ($bizRes->successful() && !empty($bizRes->json('data'))) {
                    foreach ($bizRes->json('data') as $biz) {
                        $bizId = $biz['id'];
                        // Owned pages
                        $ownedRes = Http::timeout(10)->get("https://graph.facebook.com/v19.0/{$bizId}/owned_pages", [
                            'fields' => 'id,name,access_token',
                            'limit' => 50,
                            'access_token' => $rawToken,
                        ]);
                        if ($ownedRes->successful() && !empty($ownedRes->json('data'))) {
                            foreach ($ownedRes->json('data') as $p) {
                                $pages[$p['id']] = $p;
                            }
                        }
                        // Client pages
                        $clientRes = Http::timeout(10)->get("https://graph.facebook.com/v19.0/{$bizId}/client_pages", [
                            'fields' => 'id,name,access_token',
                            'limit' => 50,
                            'access_token' => $rawToken,
                        ]);
                        if ($clientRes->successful() && !empty($clientRes->json('data'))) {
                            foreach ($clientRes->json('data') as $p) {
                                $pages[$p['id']] = $p;
                            }
                        }
                    }
                }
            } catch (\Throwable $e) {}

            // Known Facebook Pages in Business Portfolio
            $knownPages = [
                '1310217108840460' => 'Sumatra Sales Private Limited',
                '762432300289937'  => 'Schoolwala.info',
                '1093893383804955' => 'Doctorwala medical eco system',
                '1351775608010540' => 'Rani Matrimonial',
            ];

            foreach ($knownPages as $id => $name) {
                if (!isset($pages[$id])) {
                    $pages[$id] = [
                        'id' => $id,
                        'name' => $name,
                    ];
                }
            }

            foreach ($discoveredPages as $id => $pInfo) {
                if (!isset($pages[$id])) {
                    $pages[$id] = $pInfo;
                }
            }

            $this->info("Discovered " . count($pages) . " Facebook Page(s): " . implode(', ', array_column($pages, 'name')));
        }

        // Fetch forms for each discovered page
        foreach ($pages as $pId => $page) {
            $pName = $page['name'] ?? 'Facebook Page';
            $pToken = $page['access_token'] ?? FacebookCapiService::resolvePageAccessToken($rawToken, (string)$pId);

            $this->line("Fetching forms for Page: {$pName} (ID: {$pId})...");
            try {
                $formsNextUrl = "https://graph.facebook.com/v19.0/{$pId}/leadgen_forms?" . http_build_query([
                    'access_token' => $pToken,
                    'limit' => 50,
                ]);

                $formPageLoop = 0;
                while ($formsNextUrl && $formPageLoop < 10) {
                    $formPageLoop++;
                    $formsResponse = Http::timeout(15)->get($formsNextUrl);
                    if (!$formsResponse->successful()) {
                        $errMsg = $formsResponse->json('error.message') ?? ('HTTP ' . $formsResponse->status());
                        $this->warn("  -> Forms fetch error on {$pName}: {$errMsg}");
                        break;
                    }

                    $forms = $formsResponse->json('data') ?? [];
                    foreach ($forms as $form) {
                        $fId = $form['id'];
                        $fName = $form['name'] ?? 'Instant Form';

                        if (!in_array($fId, $processedFormIds)) {
                            $this->line("Checking Form: \"{$fName}\" (ID: {$fId}) on {$pName}...");
                            $res = $this->syncLeadsEndpoint("https://graph.facebook.com/v19.0/{$fId}/leads", $pToken, [
                                'page_id' => $pId,
                                'form_id' => $fId,
                                'form_name' => $fName,
                                'campaign_name' => $fName,
                            ], $processedLeadIds);
                            if ($res['success']) {
                                $processedFormIds[] = $fId;
                                $totalSynced += $res['count'];
                            } else {
                                $this->warn("  -> Form \"{$fName}\" error: " . ($res['error'] ?? 'API error'));
                            }
                        }
                    }

                    $formsNextUrl = $formsResponse->json('paging.next') ?? null;
                }
            } catch (\Throwable $e) {
                $this->warn("Page forms exception ({$pName}): " . $e->getMessage());
            }
        }

        $totalInDatabase = Lead::count();
        $this->info("\n=======================================================");
        $this->info("Completed! Total {$totalSynced} new/updated lead(s) synced.");
        $this->info("Current Total Leads in your CRM Database: {$totalInDatabase}");
        $this->info("=======================================================\n");

        return 0;
    }

    /**
     * Extract lead_gen_form_id from any Meta Ad creative structure (link, video, photo, template, or dynamic asset feed).
     */
    private function extractFormIdFromCreative(array $creative): ?string
    {
        $spec = $creative['object_story_spec'] ?? [];
        foreach (['link_data', 'video_data', 'photo_data', 'template_data'] as $key) {
            if (!empty($spec[$key]['call_to_action']['value']['lead_gen_form_id'])) {
                return (string)$spec[$key]['call_to_action']['value']['lead_gen_form_id'];
            }
        }

        $ctas = $creative['asset_feed_spec']['call_to_actions'] ?? [];
        foreach ($ctas as $cta) {
            if (!empty($cta['value']['lead_gen_form_id'])) {
                return (string)$cta['value']['lead_gen_form_id'];
            }
        }

        return null;
    }

    /**
     * Download and paginate leads from any Meta Graph API leads endpoint.
     *
     * @return array{count:int, success:bool, error:?string}
     */
    private function syncLeadsEndpoint(string $endpointUrl, string $token, array $defaultAttribution, array &$processedLeadIds): array
    {
        $count = 0;
        $hadSuccess = false;
        $lastError = null;
        $separator = str_contains($endpointUrl, '?') ? '&' : '?';
        $nextUrl = "{$endpointUrl}{$separator}fields=id,created_time,ad_id,ad_name,adset_id,adset_name,campaign_id,campaign_name,form_id,is_organic,field_data&access_token={$token}&limit=100";
        $pageLimit = 25; // Up to 2,500 leads
        $p = 0;

        while ($nextUrl && $p < $pageLimit) {
            $p++;
            try {
                $response = Http::timeout(25)->get($nextUrl);
                if (!$response->successful()) {
                    $lastError = $response->json('error.message') ?? ('HTTP ' . $response->status());
                    Log::warning("[FB Sync Leads] Endpoint failed ({$endpointUrl}): {$lastError}");
                    break;
                }

                $hadSuccess = true;
                $data = $response->json();
                $leads = $data['data'] ?? [];

                if (empty($leads)) {
                    break;
                }

                foreach ($leads as $leadItem) {
                    $leadgenId = (string)($leadItem['id'] ?? '');
                    if (empty($leadgenId)) {
                        continue;
                    }

                    $adId = $leadItem['ad_id'] ?? ($defaultAttribution['ad_id'] ?? null);
                    $adName = $leadItem['ad_name'] ?? ($defaultAttribution['ad_name'] ?? null);
                    $adsetId = $leadItem['adset_id'] ?? ($defaultAttribution['adset_id'] ?? null);
                    $adsetName = $leadItem['adset_name'] ?? ($defaultAttribution['adset_name'] ?? null);
                    $campaignId = $leadItem['campaign_id'] ?? ($defaultAttribution['campaign_id'] ?? null);
                    $campaignName = $leadItem['campaign_name'] ?? ($defaultAttribution['campaign_name'] ?? null);
                    $formId = $leadItem['form_id'] ?? ($defaultAttribution['form_id'] ?? null);
                    $formName = $defaultAttribution['form_name'] ?? null;
                    $createdAt = isset($leadItem['created_time']) ? \Carbon\Carbon::parse($leadItem['created_time']) : now();

                    $fieldData = collect($leadItem['field_data'] ?? []);
                    $email = null;
                    $phone = null;
                    $fullName = null;

                    foreach ($fieldData as $field) {
                        $name = strtolower($field['name'] ?? '');
                        $val = $field['values'][0] ?? null;

                        if (in_array($name, ['email', 'user_email', 'work_email'])) {
                            $email = $val;
                        } elseif (in_array($name, ['phone_number', 'phone', 'contact_number', 'mobile_number'])) {
                            $phone = $val;
                        } elseif (in_array($name, ['full_name', 'name', 'first_name', 'last_name'])) {
                            if ($name === 'full_name' || empty($fullName)) {
                                $fullName = $val;
                            }
                        }
                    }

                    $finalCampaignName = $campaignName ?: ($adName ?: ($formName ?: 'Meta Lead Campaign'));

                    $existing = Lead::where('fb_leadgen_id', $leadgenId)->first();
                    $attributes = [
                        'page_id'       => $defaultAttribution['page_id'] ?? ($existing->page_id ?? '1310217108840460'),
                        'form_id'       => $formId ?: ($existing->form_id ?? null),
                        'form_name'     => $formName ?: ($existing->form_name ?? null),
                        'ad_id'         => $adId ?: ($existing->ad_id ?? null),
                        'ad_name'       => $adName ?: ($existing->ad_name ?? null),
                        'adset_id'      => $adsetId ?: ($existing->adset_id ?? null),
                        'adset_name'    => $adsetName ?: ($existing->adset_name ?? null),
                        'campaign_id'   => $campaignId ?: ($existing->campaign_id ?? null),
                        'campaign_name' => $finalCampaignName,
                        'name'          => $fullName ?: ($existing->name ?? null),
                        'email'         => $email ?: ($existing->email ?? null),
                        'phone'         => $phone ?: ($existing->phone ?? null),
                        'raw_data'      => $leadItem,
                        'created_at'    => $createdAt,
                    ];

                    if (!$existing) {
                        $attributes['status'] = 'new';
                    }

                    Lead::updateOrCreate(['fb_leadgen_id' => $leadgenId], $attributes);

                    $processedLeadIds[$leadgenId] = true;
                    $count++;
                }

                $nextUrl = $data['paging']['next'] ?? null;
            } catch (\Throwable $e) {
                $lastError = $e->getMessage();
                Log::warning("[FB Sync Leads] Exception ({$endpointUrl}): {$lastError}");
                break;
            }
        }

        return [
            'count' => $count,
            'success' => $hadSuccess,
            'error' => $lastError,
        ];
    }
}
