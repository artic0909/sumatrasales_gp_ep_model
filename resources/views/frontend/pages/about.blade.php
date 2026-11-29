@extends('frontend.layouts.app')

@section('title', 'About Us - Sumatra Sales Private Limited')

@section('content')
<main class="w-full bg-slate-50 min-h-screen py-10 sm:py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12 sm:space-y-16">

        <!-- 1. HERO SECTION -->
        <div class="relative overflow-hidden rounded-3xl bg-gradient-to-r from-slate-900 via-blue-950 to-slate-900 text-white p-8 sm:p-14 shadow-2xl border border-slate-800">
            <div class="absolute -right-10 -top-10 w-96 h-96 bg-blue-500/15 rounded-full blur-3xl pointer-events-none"></div>
            <div class="absolute left-1/3 -bottom-10 w-72 h-72 bg-cyan-500/10 rounded-full blur-3xl pointer-events-none"></div>

            <div class="relative z-10 max-w-3xl space-y-4">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-blue-500/20 text-cyan-300 text-xs font-black uppercase tracking-wider border border-blue-400/30">
                    <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                    <span>Corporate Profile & Company Vision</span>
                </div>
                <h1 class="text-3xl sm:text-5xl font-black text-white tracking-tight leading-tight">
                    Empowering India's Digital Future Through Local Partnerships
                </h1>
                <p class="text-sm sm:text-base text-slate-300 leading-relaxed font-normal">
                    Sumatra Sales Private Limited is a registered Indian enterprise technology provider. We bridge ready-to-deploy digital solutions with ambitious local entrepreneurs across 100+ cities with ₹0 upfront investment.
                </p>
                <div class="pt-2 flex flex-wrap items-center gap-3">
                    <a href="{{ route('partner.register') }}" class="px-6 py-3 rounded-xl bg-[#2964F2] hover:bg-blue-600 text-white font-black text-xs transition shadow-lg shadow-blue-600/30 inline-flex items-center gap-2">
                        <span>Become a Partner</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" /></svg>
                    </a>
                    <a href="{{ route('contact') }}" class="px-5 py-3 rounded-xl bg-white/10 hover:bg-white/15 text-white font-bold text-xs transition border border-white/20">
                        Contact Helpdesk
                    </a>
                    <a href="{{ route('investor.trust') }}" class="px-5 py-3 rounded-xl bg-white/10 hover:bg-white/15 text-cyan-300 font-bold text-xs transition border border-white/20">
                        Investor & Governance Hub →
                    </a>
                </div>
            </div>
        </div>

        <!-- 2. AT A GLANCE STATS METRICS BAR -->
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 sm:gap-6">
            <div class="p-6 rounded-2xl bg-white border border-slate-200/90 shadow-xs text-center space-y-1">
                <span class="text-3xl sm:text-4xl font-black text-[#2964F2] tracking-tight">100+</span>
                <span class="block text-xs font-bold text-slate-500 uppercase tracking-wider">Cities Reached</span>
            </div>
            <div class="p-6 rounded-2xl bg-white border border-slate-200/90 shadow-xs text-center space-y-1">
                <span class="text-3xl sm:text-4xl font-black text-emerald-600 tracking-tight">₹0</span>
                <span class="block text-xs font-bold text-slate-500 uppercase tracking-wider">Zero Upfront Fee</span>
            </div>
            <div class="p-6 rounded-2xl bg-white border border-slate-200/90 shadow-xs text-center space-y-1">
                <span class="text-3xl sm:text-4xl font-black text-purple-600 tracking-tight">4+</span>
                <span class="block text-xs font-bold text-slate-500 uppercase tracking-wider">Proprietary Platforms</span>
            </div>
            <div class="p-6 rounded-2xl bg-white border border-slate-200/90 shadow-xs text-center space-y-1">
                <span class="text-3xl sm:text-4xl font-black text-amber-600 tracking-tight">100%</span>
                <span class="block text-xs font-bold text-slate-500 uppercase tracking-wider">Statutory Compliant</span>
            </div>
        </div>

        <!-- 3. OUR STORY & MISSION -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
            
            <div class="lg:col-span-6 space-y-5">
                <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-blue-50 text-[#2964F2] text-xs font-black uppercase tracking-wider border border-blue-200">
                    <span>Our Purpose & Philosophy</span>
                </div>
                <h2 class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tight">
                    Why Sumatra Sales was Founded
                </h2>
                <div class="space-y-4 text-xs sm:text-sm text-slate-600 leading-relaxed font-normal">
                    <p>
                        Across India, thousands of small businesses, clinics, schools, and merchants want modern software, but lack technical expertise or affordable regional access. At the same time, thousands of educated professionals and youth seek respectable, high-earning digital careers without gambling large franchise deposits.
                    </p>
                    <p>
                        <strong class="text-slate-900 font-bold">Sumatra Sales Private Limited</strong> was established to solve both sides of this equation. We develop world-class digital platforms in-house, and empower local <strong>Executive Partners (EP)</strong> and <strong>Ground Partners (GP)</strong> to deliver them with localized trust, hands-on client relationship management, and transparent revenue share.
                    </p>
                    <p>
                        We have eliminated upfront fees, security deposits, and multi-level marketing mechanics. Every rupee earned by our partners is directly tied to genuine client satisfaction and verified SaaS adoption.
                    </p>
                </div>
            </div>

            <div class="lg:col-span-6 grid grid-cols-1 sm:grid-cols-2 gap-4">
                <!-- Mission Card -->
                <div class="p-6 rounded-2xl bg-white border border-slate-200/90 shadow-xs space-y-3">
                    <div class="w-10 h-10 rounded-xl bg-blue-50 text-[#2964F2] flex items-center justify-center font-black">
                        🎯
                    </div>
                    <h3 class="text-base font-extrabold text-slate-900">Our Mission</h3>
                    <p class="text-xs text-slate-500 leading-relaxed">
                        To democratize digital transformation in tier-2, tier-3, and rural India by turning local youth and professionals into respected digital business partners.
                    </p>
                </div>

                <!-- Vision Card -->
                <div class="p-6 rounded-2xl bg-white border border-slate-200/90 shadow-xs space-y-3">
                    <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center font-black">
                        🔭
                    </div>
                    <h3 class="text-base font-extrabold text-slate-900">Our Vision</h3>
                    <p class="text-xs text-slate-500 leading-relaxed">
                        To establish India’s largest and most trusted decentralized tech distribution network, driving technology adoption across healthcare, education, and commerce.
                    </p>
                </div>

                <!-- Transparency Card -->
                <div class="p-6 rounded-2xl bg-white border border-slate-200/90 shadow-xs space-y-3">
                    <div class="w-10 h-10 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center font-black">
                        🛡️
                    </div>
                    <h3 class="text-base font-extrabold text-slate-900">100% Transparency</h3>
                    <p class="text-xs text-slate-500 leading-relaxed">
                        Statutory GST compliance, regular banking TDS deductors, and clear contractual charters ensuring absolute security for all stakeholders.
                    </p>
                </div>

                <!-- Zero Exploitation Card -->
                <div class="p-6 rounded-2xl bg-white border border-slate-200/90 shadow-xs space-y-3">
                    <div class="w-10 h-10 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center font-black">
                        🤝
                    </div>
                    <h3 class="text-base font-extrabold text-slate-900">Zero Upfront Risk</h3>
                    <p class="text-xs text-slate-500 leading-relaxed">
                        No hidden application costs, no kit fees, and no compulsory inventory purchases. Partners advance solely based on diligence and sales capability.
                    </p>
                </div>
            </div>

        </div>

        <!-- 4. CORE TECHNOLOGY PRODUCTS SUITE -->
        <div class="space-y-6">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div>
                    <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-cyan-50 text-cyan-700 text-xs font-black uppercase tracking-wider border border-cyan-200">
                        <span>Proprietary Software Platforms</span>
                    </div>
                    <h2 class="text-2xl font-black text-slate-900 tracking-tight mt-1">
                        Products Developed & Managed by Sumatra Sales
                    </h2>
                </div>
                <a href="{{ route('home') }}#platforms" class="text-xs font-bold text-[#2964F2] hover:underline">
                    Explore Platform Specs →
                </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-5">
                
                <!-- Product 1: Doctorwala -->
                <div class="p-6 rounded-2xl bg-white border border-slate-200/90 shadow-xs hover:shadow-md transition space-y-3 flex flex-col justify-between">
                    <div class="space-y-2">
                        <div class="h-10 flex items-center gap-2">
                            <span class="w-3 h-3 rounded-full bg-[#4DCBDC]"></span>
                            <span class="text-base font-black text-slate-900">DOCTORwala™</span>
                        </div>
                        <p class="text-xs text-slate-500 leading-relaxed">
                            Complete clinic, doctor appointment scheduling, pathology test, and OPD electronic health management system for hospitals and clinics.
                        </p>
                    </div>
                    <a href="https://www.doctorwala.info/" target="_blank" class="text-[11px] font-bold text-cyan-700 hover:underline inline-flex items-center gap-1">
                        <span>doctorwala.info</span>
                        <span>↗</span>
                    </a>
                </div>

                <!-- Product 2: Schoolwala -->
                <div class="p-6 rounded-2xl bg-white border border-slate-200/90 shadow-xs hover:shadow-md transition space-y-3 flex flex-col justify-between">
                    <div class="space-y-2">
                        <div class="h-10 flex items-center gap-2">
                            <span class="w-3 h-3 rounded-full bg-[#F5DB3C]"></span>
                            <span class="text-base font-black text-slate-900">Schoolwala™</span>
                        </div>
                        <p class="text-xs text-slate-500 leading-relaxed">
                            State board curriculum digital education platform with bilingual video lectures, chapter notes, and exam prep for students.
                        </p>
                    </div>
                    <a href="https://schoolwala.info/" target="_blank" class="text-[11px] font-bold text-amber-700 hover:underline inline-flex items-center gap-1">
                        <span>schoolwala.info</span>
                        <span>↗</span>
                    </a>
                </div>

                <!-- Product 3: Rani Matrimonial -->
                <div class="p-6 rounded-2xl bg-white border border-slate-200/90 shadow-xs hover:shadow-md transition space-y-3 flex flex-col justify-between">
                    <div class="space-y-2">
                        <div class="h-10 flex items-center gap-2">
                            <span class="w-3 h-3 rounded-full bg-[#3F0001]"></span>
                            <span class="text-base font-black text-slate-900">Rani Matrimonial™</span>
                        </div>
                        <p class="text-xs text-slate-500 leading-relaxed">
                            Privacy-first matrimonial and community matchmaking matchmaking platform with 100% verified biodatas and shielded contact privacy.
                        </p>
                    </div>
                    <a href="https://ranimatrimonial.com/" target="_blank" class="text-[11px] font-bold text-rose-900 hover:underline inline-flex items-center gap-1">
                        <span>ranimatrimonial.com</span>
                        <span>↗</span>
                    </a>
                </div>

                <!-- Product 4: Custom Software & App Development -->
                <div class="p-6 rounded-2xl bg-white border border-slate-200/90 shadow-xs hover:shadow-md transition space-y-3 flex flex-col justify-between">
                    <div class="space-y-2">
                        <div class="h-10 flex items-center gap-2">
                            <span class="w-3 h-3 rounded-full bg-[#4F46E5]"></span>
                            <span class="text-base font-black text-slate-900">Custom Software &amp; Apps™</span>
                        </div>
                        <p class="text-xs text-slate-500 leading-relaxed">
                            Turnkey web application engineering, native Android and iOS mobile app development, custom billing, and enterprise ERP/CRM cloud solutions.
                        </p>
                    </div>
                    <a href="{{ route('home') }}#solutions" class="text-[11px] font-bold text-indigo-700 hover:underline inline-flex items-center gap-1">
                        <span>Explore Software Solutions</span>
                        <span>↗</span>
                    </a>
                </div>

            </div>
        </div>

        <!-- 5. STATUTORY CREDENTIALS, REGISTRATIONS & LEADERSHIP -->
        <div class="space-y-6">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div>
                    <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-emerald-50 text-emerald-700 text-xs font-black uppercase tracking-wider border border-emerald-200">
                        <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                        <span>Verified Government Registrations</span>
                    </div>
                    <h2 class="text-2xl font-black text-slate-900 tracking-tight mt-1">
                        Statutory Credentials &amp; Corporate Governance
                    </h2>
                    <p class="text-xs sm:text-sm text-slate-500 mt-1">
                        Official incorporation, tax, and trade credentials of <strong class="text-slate-700">Sumatra Sales Private Limited</strong> registered in India.
                    </p>
                </div>
                <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-white border border-slate-200 text-[11px] font-bold text-slate-700 shadow-2xs self-start sm:self-auto">
                    <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12c0 1.268-.63 2.39-1.593 3.068a3.745 3.745 0 0 1-1.043 3.296 3.745 3.745 0 0 1-3.296 1.043A3.745 3.745 0 0 1 12 21c-1.268 0-2.39-.63-3.068-1.593a3.746 3.746 0 0 1-3.296-1.043 3.745 3.745 0 0 1-1.043-3.296A3.745 3.745 0 0 1 3 12c0-1.268.63-2.39 1.593-3.068a3.745 3.745 0 0 1 1.043-3.296 3.746 3.746 0 0 1 3.296-1.043A3.746 3.746 0 0 1 12 3c1.268 0 2.39.63 3.068 1.593a3.746 3.746 0 0 1 3.296 1.043 3.746 3.746 0 0 1 1.043 3.296A3.745 3.745 0 0 1 21 12Z" /></svg>
                    <span>Incorporated: 03 July 2020</span>
                </span>
            </div>

            <!-- 4 Official Registration Cards -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                <!-- 1. MCA Certificate of Incorporation -->
                <div class="p-6 rounded-2xl bg-white border border-slate-200/90 shadow-xs space-y-4">
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <span class="text-[10px] font-black uppercase tracking-wider text-[#2964F2] bg-blue-50 px-2.5 py-0.5 rounded-md border border-blue-200/80">Ministry of Corporate Affairs</span>
                            <h3 class="text-base font-black text-slate-900 mt-2">Certificate of Incorporation</h3>
                        </div>
                        <span class="text-[10px] font-bold text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded-md border border-emerald-200">Active</span>
                    </div>
                    <dl class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs pt-2 border-t border-slate-100">
                        <div>
                            <dt class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">CIN</dt>
                            <dd class="font-mono font-bold text-slate-900 mt-0.5 select-all">U51909WB2020PTC237800</dd>
                        </div>
                        <div>
                            <dt class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Date of Incorporation</dt>
                            <dd class="font-bold text-slate-800 mt-0.5">03 July 2020</dd>
                        </div>
                        <div>
                            <dt class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Company Category</dt>
                            <dd class="font-semibold text-slate-700 mt-0.5">Private Limited (Limited by Shares)</dd>
                        </div>
                        <div>
                            <dt class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Registrar</dt>
                            <dd class="font-semibold text-slate-700 mt-0.5">RoC — Central Registration Centre</dd>
                        </div>
                    </dl>
                    <p class="text-[11px] text-slate-500 leading-relaxed pt-2 border-t border-slate-100">
                        Incorporated under the Companies Act, 2013 (18 of 2013). Registered Office: 17 Ranihati, Panchla, Howrah, West Bengal - 711322.
                    </p>
                </div>

                <!-- 2. GST Registration (Form GST REG-06) -->
                <div class="p-6 rounded-2xl bg-white border border-slate-200/90 shadow-xs space-y-4">
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <span class="text-[10px] font-black uppercase tracking-wider text-purple-700 bg-purple-50 px-2.5 py-0.5 rounded-md border border-purple-200/80">Goods &amp; Services Tax (Form REG-06)</span>
                            <h3 class="text-base font-black text-slate-900 mt-2">GST Registration Certificate</h3>
                        </div>
                        <span class="text-[10px] font-bold text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded-md border border-emerald-200">Regular</span>
                    </div>
                    <dl class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs pt-2 border-t border-slate-100">
                        <div>
                            <dt class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">GSTIN</dt>
                            <dd class="font-mono font-bold text-slate-900 mt-0.5 select-all">19ABDCS8853N1ZG</dd>
                        </div>
                        <div>
                            <dt class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Liability / Issue Date</dt>
                            <dd class="font-bold text-slate-800 mt-0.5">31 Jul 2020 (Issued 06 Aug 2020)</dd>
                        </div>
                        <div>
                            <dt class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Jurisdiction</dt>
                            <dd class="font-semibold text-slate-700 mt-0.5">Shibpur, West Bengal</dd>
                        </div>
                        <div>
                            <dt class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Constitution</dt>
                            <dd class="font-semibold text-slate-700 mt-0.5">Private Limited Company</dd>
                        </div>
                    </dl>
                    <p class="text-[11px] text-slate-500 leading-relaxed pt-2 border-t border-slate-100">
                        Principal Place of Business: 17, Ranihati - Amta Road, Ranihati, Howrah, West Bengal - 711322.
                    </p>
                </div>

                <!-- 3. Income Tax PAN & TAN -->
                <div class="p-6 rounded-2xl bg-white border border-slate-200/90 shadow-xs space-y-4">
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <span class="text-[10px] font-black uppercase tracking-wider text-amber-800 bg-amber-50 px-2.5 py-0.5 rounded-md border border-amber-200/80">Income Tax Department, Govt. of India</span>
                            <h3 class="text-base font-black text-slate-900 mt-2">PAN &amp; TAN Registrations</h3>
                        </div>
                        <span class="text-[10px] font-bold text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded-md border border-emerald-200">Verified</span>
                    </div>
                    <dl class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs pt-2 border-t border-slate-100">
                        <div>
                            <dt class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Permanent Account Number (PAN)</dt>
                            <dd class="font-mono font-bold text-slate-900 mt-0.5 select-all">ABDCS8853N</dd>
                        </div>
                        <div>
                            <dt class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Tax Deduction Account (TAN)</dt>
                            <dd class="font-mono font-bold text-slate-900 mt-0.5 select-all">CALS49015B</dd>
                        </div>
                        <div>
                            <dt class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Registered Entity Name</dt>
                            <dd class="font-semibold text-slate-700 mt-0.5">SUMATRA SALES PRIVATE LIMITED</dd>
                        </div>
                        <div>
                            <dt class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Date of Formation</dt>
                            <dd class="font-semibold text-slate-700 mt-0.5">03/07/2020</dd>
                        </div>
                    </dl>
                    <p class="text-[11px] text-slate-500 leading-relaxed pt-2 border-t border-slate-100">
                        Registered corporate tax entity and authorized TDS deductor for partner commissions and vendor payouts.
                    </p>
                </div>

                <!-- 4. Trade License / Registration (Form 11) -->
                <div class="p-6 rounded-2xl bg-white border border-slate-200/90 shadow-xs space-y-4">
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <span class="text-[10px] font-black uppercase tracking-wider text-cyan-800 bg-cyan-50 px-2.5 py-0.5 rounded-md border border-cyan-200/80">Govt. of West Bengal (Form 11)</span>
                            <h3 class="text-base font-black text-slate-900 mt-2">Trade Registration Certificate</h3>
                        </div>
                        <span class="text-[10px] font-bold text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded-md border border-emerald-200">Valid 2024–2027</span>
                    </div>
                    <dl class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs pt-2 border-t border-slate-100">
                        <div>
                            <dt class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Trade Registration No.</dt>
                            <dd class="font-mono font-bold text-slate-900 mt-0.5">1234 <span class="font-sans font-normal text-slate-500">(Since 14 Jul 2020)</span></dd>
                        </div>
                        <div>
                            <dt class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Validity Period</dt>
                            <dd class="font-bold text-slate-800 mt-0.5">2024–25, 2025–26, 2026–27</dd>
                        </div>
                        <div>
                            <dt class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Issuing Authority</dt>
                            <dd class="font-semibold text-slate-700 mt-0.5">Bikihakola GP, Panchla, Howrah</dd>
                        </div>
                        <div>
                            <dt class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Docket Reference</dt>
                            <dd class="font-mono font-semibold text-slate-700 mt-0.5">NOCPQYP63901672</dd>
                        </div>
                    </dl>
                    <p class="text-[11px] text-slate-500 leading-relaxed pt-2 border-t border-slate-100">
                        Registered Trade: E-Commerce Online or Offline Trading • Village: Ranihati, Para: Market, P.O. Joynagar, P.S. Panchla, Howrah - 711302.
                    </p>
                </div>

            </div>

            <!-- Board of Directors & Key Managerial Persons -->
            <div class="p-6 sm:p-8 rounded-2xl bg-white border border-slate-200/90 shadow-xs space-y-4">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 pb-3 border-b border-slate-100">
                    <div>
                        <h3 class="text-base sm:text-lg font-black text-slate-900">Board of Directors &amp; Key Managerial Persons</h3>
                        <p class="text-xs text-slate-500">As recorded under Ministry of Corporate Affairs &amp; GST Annexure-B</p>
                    </div>
                    <span class="text-[11px] font-bold text-slate-500">Resident State: West Bengal</span>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="flex items-center gap-4 p-4 rounded-xl bg-slate-50 border border-slate-200/80">
                        <div class="w-11 h-11 rounded-xl bg-[#2964F2] text-white font-black text-sm flex items-center justify-center shrink-0">
                            AH
                        </div>
                        <div>
                            <h4 class="text-sm font-black text-slate-900">Arif Hossain Sekh</h4>
                            <p class="text-xs font-bold text-[#2964F2]">Managing Director</p>
                            <p class="text-[11px] text-slate-500 mt-0.5">West Bengal, India</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-4 p-4 rounded-xl bg-slate-50 border border-slate-200/80">
                        <div class="w-11 h-11 rounded-xl bg-slate-800 text-white font-black text-sm flex items-center justify-center shrink-0">
                            NP
                        </div>
                        <div>
                            <h4 class="text-sm font-black text-slate-900">Nibedita Parvin</h4>
                            <p class="text-xs font-bold text-slate-600">Director</p>
                            <p class="text-[11px] text-slate-500 mt-0.5">West Bengal, India</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- 6. CORPORATE HEADQUARTERS & GOVERNANCE CONTACT -->
        <div class="p-8 sm:p-10 rounded-3xl bg-white border border-slate-200/90 shadow-sm space-y-6">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-4 border-b border-slate-100">
                <div>
                    <h3 class="text-lg sm:text-xl font-black text-slate-900">Corporate Registered Information</h3>
                    <p class="text-xs text-slate-400 mt-0.5">Sumatra Sales Private Limited • CIN: U51909WB2020PTC237800</p>
                </div>
                <a href="{{ route('investor.trust') }}" class="px-4 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-800 text-xs font-bold transition inline-flex items-center gap-1.5">
                    <span>View Investor Governance Charter</span>
                    <span>→</span>
                </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 text-xs">
                <div class="space-y-1.5 p-4 rounded-2xl bg-slate-50 border border-slate-200/80">
                    <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Registered Corporate Address</span>
                    <p class="font-bold text-slate-800 text-xs leading-relaxed">
                        {{ site_setting('office_address', '17, Ranihati - Amta Road, Ranihati, Panchla, Howrah, West Bengal - 711322') }}
                    </p>
                </div>
                <div class="space-y-1.5 p-4 rounded-2xl bg-slate-50 border border-slate-200/80">
                    <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">General Corporate Inquiries</span>
                    <p class="font-bold text-slate-800 text-xs">
                        <a href="mailto:{{ site_setting('email', 'partner@sumatrasales.com') }}" class="text-[#2964F2] hover:underline">
                            {{ site_setting('email', 'partner@sumatrasales.com') }}
                        </a>
                    </p>
                    <p class="font-semibold text-slate-600">
                        Phone: <a href="tel:{{ preg_replace('/[^0-9+]/', '', site_setting('phone', '+91 98765 43210')) }}" class="hover:underline">{{ site_setting('phone', '+91 98765 43210') }}</a>
                    </p>
                </div>
                <div class="space-y-1.5 p-4 rounded-2xl bg-slate-50 border border-slate-200/80">
                    <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Operating Working Hours</span>
                    <p class="font-bold text-slate-800 text-xs">
                        {{ site_setting('working_hours', 'Monday – Saturday: 9:30 AM – 7:00 PM IST') }}
                    </p>
                    <p class="text-[11px] text-emerald-600 font-semibold">
                        Toll-Free/Support: {{ site_setting('support_phone', '+91 98765 43210') }}
                    </p>
                </div>
            </div>
        </div>

    </div>
</main>
@endsection
