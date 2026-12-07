@extends('admin.layouts.app')

@section('title', 'Twilio WhatsApp Test')

@section('content')
<div class="max-w-xl mx-auto space-y-5">
    <div class="flex items-center justify-between border-b border-slate-200 pb-3">
        <div>
            <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-emerald-50 text-emerald-700 text-[10px] font-black uppercase tracking-wider border border-emerald-200">
                Twilio WhatsApp Sandbox / Live Test
            </span>
            <h1 class="text-xl font-black text-slate-900 mt-1">Send Test WhatsApp (sspl_test)</h1>
            <p class="text-xs text-slate-500">
                From: <span class="font-semibold text-slate-700">{{ config('services.twilio.whatsapp_number') }}</span>
                @if(config('services.twilio.messaging_service_sid'))
                    &bull; Service: <span class="font-mono text-slate-700">{{ config('services.twilio.messaging_service_sid') }}</span>
                @endif
            </p>
        </div>
        <a href="{{ route('admin.leads.index') }}" class="px-3 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition">
            &larr; Back to Leads
        </a>
    </div>

    @if(session('success'))
        <div class="p-3.5 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-bold">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="p-3.5 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-xs font-bold">
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="p-3.5 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-xs font-bold">
            {{ $errors->first() }}
        </div>
    @endif

    <div class="bg-white rounded-2xl border border-slate-200 shadow-xs p-5">
        <form method="POST" action="{{ route('admin.whatsapp.test.send') }}" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Recipient Phone Number *</label>
                <input
                    type="text"
                    name="phone"
                    value="{{ old('phone') }}"
                    placeholder="e.g. 9876543210 or +919876543210"
                    required
                    class="w-full px-3.5 py-2.5 text-sm rounded-xl border border-slate-300 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-200 outline-none"
                >
                <p class="text-[11px] text-slate-400 mt-1">10-digit number automatically gets +91 prefix.</p>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Template Content SID</label>
                <input
                    type="text"
                    name="content_sid"
                    value="{{ old('content_sid', 'HX34c7e66e377094a15db9e62e930deebf') }}"
                    class="w-full px-3.5 py-2 text-xs font-mono rounded-xl border border-slate-200 bg-slate-50 text-slate-700 focus:border-emerald-500 outline-none"
                >
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Template Variables JSON (optional)</label>
                <input
                    type="text"
                    name="variables"
                    value="{{ old('variables') }}"
                    placeholder='e.g. {"1":"John"}'
                    class="w-full px-3.5 py-2 text-xs font-mono rounded-xl border border-slate-200 focus:border-emerald-500 outline-none"
                >
            </div>

            <button type="submit" class="w-full py-2.5 px-4 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-bold shadow-xs transition cursor-pointer">
                Send WhatsApp (sspl_test)
            </button>
        </form>
    </div>
</div>
@endsection
