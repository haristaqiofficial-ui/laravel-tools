{{--
    FILE: resources/views/tools/whatsapp-generator.blade.php
    Reuses 100% of classes from qr-generator.css + app.css
--}}
@extends('layouts.app')

@section('title', 'Free WhatsApp Link Generator with QR Code – wa.me Creator Pakistan | ToolHub')

@section('head')
<meta name="description" content="Create WhatsApp click to chat links with custom message, QR code & vCard. Free wa.me link generator for business. No signup needed.">
<meta name="keywords" content="whatsapp link generator, wa.me link, whatsapp qr code, click to chat, whatsapp business link pakistan">
<meta property="og:title" content="Free WhatsApp Link Generator with QR Code | ToolHub">
<meta property="og:description" content="Generate wa.me links, QR codes & vCards for WhatsApp business — free, instant, no signup.">
<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
<link href="{{ asset('assets/css/qr-generator.css') }}" rel="stylesheet">
@endsection

@section('breadcrumb')
    <a href="{{ url('/') }}">Dashboard</a>
    <i class="bi bi-chevron-right"></i>
    <a href="{{ url('/tools') }}">Tools</a>
    <i class="bi bi-chevron-right"></i>
    <span>WhatsApp Link Generator</span>
@endsection

@section('content')
<div class="qr-page">

    {{-- ── PAGE HEADER ── --}}
    <div class="qr-page-header">
        <div>
            <p class="qr-eyebrow">SOCIAL TOOLS</p>
            <h1 class="qr-title">WhatsApp Link Generator</h1>
            <p class="qr-subtitle">Create wa.me links, QR codes & vCards for WhatsApp — no signup needed.</p>
        </div>
        <div class="qr-header-badges">
            <span class="qr-badge"><i class="bi bi-lightning-charge-fill"></i> Instant</span>
            <span class="qr-badge"><i class="bi bi-whatsapp"></i> wa.me Links</span>
            <span class="qr-badge"><i class="bi bi-qr-code"></i> QR Included</span>
            <span class="qr-badge"><i class="bi bi-download"></i> Free</span>
        </div>
    </div>

    <div class="qr-layout">

        {{-- ═══════════════════════════════
             LEFT — CONFIG PANEL
        ═══════════════════════════════ --}}
        <div class="qr-config-panel">

            {{-- SECTION 1: Business Details --}}
            <div class="qr-section">
                <div class="qr-section-title"><i class="bi bi-building"></i> Business Details</div>

                {{-- Business Name --}}
                <div class="qr-field">
                    <label class="qr-label-sm">Business / Your Name</label>
                    <input class="qr-input" type="text" id="waBusinessName" placeholder="e.g. Acme Store" maxlength="80">
                </div>

                {{-- Phone Number with country code --}}
                <div class="qr-field" style="margin-top:10px">
                    <label class="qr-label-sm">WhatsApp Number <span style="color:#888">*</span></label>
                    <div style="display:flex;gap:8px;align-items:stretch">
                        <select id="waCountryCode" style="
                            background:var(--bg-3);border:1px solid var(--border);
                            border-radius:var(--radius);color:var(--text-primary);
                            font-family:var(--font-body);font-size:13px;
                            padding:8px 10px;flex-shrink:0;width:160px;
                            transition:border-color var(--transition)
                        ">
                            <option value="92"  data-flag="🇵🇰" selected>🇵🇰 +92  PK</option>
                            <option value="91"  data-flag="🇮🇳">🇮🇳 +91  IN</option>
                            <option value="880" data-flag="🇧🇩">🇧🇩 +880 BD</option>
                            <option value="971" data-flag="🇦🇪">🇦🇪 +971 AE</option>
                            <option value="966" data-flag="🇸🇦">🇸🇦 +966 SA</option>
                            <option value="1"   data-flag="🇺🇸">🇺🇸 +1   US</option>
                            <option value="44"  data-flag="🇬🇧">🇬🇧 +44  UK</option>
                            <option value="60"  data-flag="🇲🇾">🇲🇾 +60  MY</option>
                            <option value="65"  data-flag="🇸🇬">🇸🇬 +65  SG</option>
                            <option value="20"  data-flag="🇪🇬">🇪🇬 +20  EG</option>
                        </select>
                        <input class="qr-input" type="tel" id="waPhone"
                            placeholder="3001234567" style="flex:1"
                            maxlength="15">
                    </div>
                    <small style="font-family:var(--mono);font-size:10px;color:var(--text-3);margin-top:5px;display:block">
                        Enter number without country code. e.g. 3001234567 for +923001234567
                    </small>
                </div>

                {{-- Pre-filled message --}}
                <div class="qr-field" style="margin-top:10px">
                    <label class="qr-label-sm">Pre-filled Message <span style="color:var(--text-3)">(optional)</span></label>
                    <textarea class="qr-input" id="waMessage" rows="3"
                        placeholder="Hi! I'm interested in your products."></textarea>
                    <small style="font-family:var(--mono);font-size:10px;color:var(--text-3);margin-top:4px;display:block">
                        <span id="waMsgCharCount">0</span> characters
                    </small>
                </div>

                {{-- Toggle: prepend business name --}}
                <div class="toggle-row" style="margin-top:8px">
                    <div class="toggle-info">
                        <span><i class="bi bi-chat-quote"></i> Add business name to message</span>
                        <small>Prepends "Hi, I'm contacting [Name]. " to message</small>
                    </div>
                    <label class="tgl"><input type="checkbox" id="waNameInMsg"><span class="tgl-s"></span></label>
                </div>
            </div>

            {{-- SECTION 2: QR Customization --}}
            <div class="qr-section">
                <div class="qr-section-title"><i class="bi bi-palette2"></i> QR Code Style</div>

                {{-- Colors --}}
                <div class="qr-color-row">
                    <div class="qr-color-field">
                        <label>QR Color</label>
                        <div class="color-input-wrap">
                            <input type="color" id="waFgColor" value="#075e54">
                            <span id="waFgHex">#075e54</span>
                        </div>
                    </div>
                    <div class="qr-color-field">
                        <label>Background</label>
                        <div class="color-input-wrap">
                            <input type="color" id="waBgColor" value="#ffffff">
                            <span id="waBgHex">#ffffff</span>
                        </div>
                    </div>
                    <button class="swap-btn" id="waSwapColors" title="Swap colors">
                        <i class="bi bi-arrow-left-right"></i>
                    </button>
                </div>

                {{-- Presets --}}
                <div class="palette-row">
                    <label>Presets</label>
                    <div class="palette-list" id="waPalettes">
                        <button class="pal active" data-fg="#075e54" data-bg="#ffffff" title="WhatsApp Green"><span style="background:#075e54"></span><span style="background:#fff;border:1px solid #ddd"></span></button>
                        <button class="pal" data-fg="#128c7e" data-bg="#dcf8c6" title="WA Light"><span style="background:#128c7e"></span><span style="background:#dcf8c6;border:1px solid #ddd"></span></button>
                        <button class="pal" data-fg="#000000" data-bg="#ffffff" title="Classic"><span style="background:#000"></span><span style="background:#fff;border:1px solid #ddd"></span></button>
                        <button class="pal" data-fg="#ffffff" data-bg="#111111" title="Inverted"><span style="background:#fff;border:1px solid #444"></span><span style="background:#111"></span></button>
                        <button class="pal" data-fg="#1a56db" data-bg="#eff6ff" title="Blue"><span style="background:#1a56db"></span><span style="background:#eff6ff;border:1px solid #ddd"></span></button>
                        <button class="pal" data-fg="#7e3af2" data-bg="#f5f3ff" title="Purple"><span style="background:#7e3af2"></span><span style="background:#f5f3ff;border:1px solid #ddd"></span></button>
                        <button class="pal" data-fg="#c81e1e" data-bg="#fff5f5" title="Red"><span style="background:#c81e1e"></span><span style="background:#fff5f5;border:1px solid #ddd"></span></button>
                        <button class="pal" data-fg="#ff5a1f" data-bg="#fff7ed" title="Sunset"><span style="background:#ff5a1f"></span><span style="background:#fff7ed;border:1px solid #ddd"></span></button>
                    </div>
                </div>

                {{-- Dot Style --}}
                <div class="shape-row" style="margin-top:4px">
                    <label>Dot Style</label>
                    <div class="shape-opts" id="waDotStyle">
                        <button class="shp active" data-val="square" title="Square"><div class="shp-i sq"></div></button>
                        <button class="shp" data-val="rounded" title="Rounded"><div class="shp-i rnd"></div></button>
                        <button class="shp" data-val="dots" title="Dots"><div class="shp-i dot"></div></button>
                    </div>
                </div>

                {{-- Size --}}
                <div style="margin-top:14px">
                    <div class="size-presets" id="waSizePresets">
                        <button class="sz-btn" data-size="200">200</button>
                        <button class="sz-btn active" data-size="300">300</button>
                        <button class="sz-btn" data-size="400">400</button>
                        <button class="sz-btn" data-size="600">600px</button>
                    </div>
                    <div style="margin-top:10px">
                        <label style="font-size:12px;color:var(--text-3);font-family:var(--mono)">
                            Custom: <span id="waSizeVal">300</span>px
                        </label>
                        <input type="range" id="waQrSize" min="100" max="800" value="300" step="50"
                            style="width:100%;margin-top:6px;accent-color:var(--accent)">
                    </div>
                </div>
            </div>

            {{-- SECTION 3: vCard --}}
            <div class="qr-section">
                <div class="qr-section-title"><i class="bi bi-person-badge"></i> vCard / Contact File</div>
                <div class="toggle-row">
                    <div class="toggle-info">
                        <span><i class="bi bi-file-person"></i> Include vCard download</span>
                        <small>Lets visitors save your contact details directly</small>
                    </div>
                    <label class="tgl"><input type="checkbox" id="waVcardToggle"><span class="tgl-s"></span></label>
                </div>
                <div id="waVcardFields" style="display:none;margin-top:12px">
                    <div class="qr-field" style="margin-bottom:10px">
                        <label class="qr-label-sm">Email</label>
                        <input class="qr-input" type="email" id="waVcEmail" placeholder="you@business.com">
                    </div>
                    <div class="qr-field" style="margin-bottom:10px">
                        <label class="qr-label-sm">Website</label>
                        <input class="qr-input" type="url" id="waVcWebsite" placeholder="https://yourbusiness.com">
                    </div>
                    <div class="qr-field">
                        <label class="qr-label-sm">Address</label>
                        <input class="qr-input" type="text" id="waVcAddress" placeholder="Street, City, Country">
                    </div>
                </div>
            </div>

        </div>{{-- /config panel --}}

        {{-- ═══════════════════════════════
             RIGHT — OUTPUT PANEL
        ═══════════════════════════════ --}}
        <div class="qr-output-panel">
            <div class="qr-output-sticky">

                {{-- Live preview card --}}
                <div class="qr-preview-card" id="waPreviewCard">
                    <div id="waFrameWrap" class="qr-frame-wrap" data-frame="none"
                         style="background:#ffffff;border-radius:8px;padding:12px">
                        <div class="qr-canvas-area" id="waCanvasArea" style="position:relative;display:inline-block;line-height:0">
                            <div id="waQrRender"></div>
                        </div>
                    </div>
                    {{-- Generated link display --}}
                    <div id="waLinkDisplay" style="
                        width:100%;background:var(--bg-3);border:1px solid var(--border);
                        border-radius:var(--radius);padding:10px 14px;
                        font-family:var(--mono);font-size:11px;color:var(--text-2);
                        word-break:break-all;line-height:1.5;margin-top:4px;
                        min-height:38px;
                    ">
                        <span style="color:var(--text-3)">Link will appear here...</span>
                    </div>
                </div>

                <canvas id="waExportCanvas" style="display:none"></canvas>

                {{-- Stats --}}
                <div class="qr-stats">
                    <div class="qs"><span class="qs-l">Type</span><span class="qs-v">WhatsApp</span></div>
                    <div class="qs"><span class="qs-l">Phone</span><span class="qs-v" id="statPhone">—</span></div>
                    <div class="qs"><span class="qs-l">Msg Chars</span><span class="qs-v" id="statMsgLen">0</span></div>
                    <div class="qs"><span class="qs-l">QR Size</span><span class="qs-v" id="statQrSize">300px</span></div>
                </div>

                {{-- Download / Action buttons --}}
                <div class="qr-dl-section">
                    <p class="qr-dl-label">Copy & Download</p>
                    <div style="display:flex;flex-direction:column;gap:8px">

                        {{-- Copy link --}}
                        <button class="dl-btn dl-primary" id="waCopyLinkBtn" style="width:100%;justify-content:center">
                            <i class="bi bi-clipboard-check"></i> Copy WhatsApp Link
                        </button>

                        {{-- Copy for Instagram --}}
                        <button class="dl-btn" id="waCopyInstaBtn" style="width:100%;justify-content:center">
                            <i class="bi bi-instagram"></i> Copy for Instagram Bio
                        </button>

                        <div style="display:grid;grid-template-columns:1fr 1fr;gap:8px">
                            <button class="dl-btn" id="waDlPng">
                                <i class="bi bi-filetype-png"></i> QR PNG
                            </button>
                            <button class="dl-btn" id="waDlHD">
                                <i class="bi bi-stars"></i> QR HD 2×
                            </button>
                        </div>

                        {{-- vCard download — only shown when toggle on --}}
                        <button class="dl-btn" id="waDlVcard" style="display:none;width:100%;justify-content:center">
                            <i class="bi bi-person-badge"></i> Download vCard (.vcf)
                        </button>

                    </div>
                </div>

                {{-- Share on WhatsApp --}}
                <div class="qr-act-row" style="grid-template-columns:1fr 1fr;margin-bottom:14px">
                    <button class="qr-act" id="waOpenLinkBtn" style="background:#075e54;border-color:#075e54;color:#fff">
                        <i class="bi bi-whatsapp"></i> Open in WhatsApp
                    </button>
                    <button class="qr-act" id="waShareBtn">
                        <i class="bi bi-share"></i> Share Link
                    </button>
                </div>

                {{-- History --}}
                <div class="qr-hist">
                    <div class="qr-hist-hdr">
                        <span><i class="bi bi-clock-history"></i> Recent Links</span>
                        <button id="waClearHistory">Clear all</button>
                    </div>
                    <div id="waHistoryList" class="qr-hist-list">
                        <p class="qr-hist-empty">Your generated links appear here</p>
                    </div>
                </div>

            </div>
        </div>{{-- /output panel --}}

    </div>{{-- /qr-layout --}}

    {{-- ═══════════════════════════════
         SEO CONTENT SECTION
    ═══════════════════════════════ --}}
    <div style="
        margin-top:40px;
        background:var(--bg-2);border:1px solid var(--border);
        border-radius:var(--radius-lg);padding:32px 36px;
        color:var(--text-2);line-height:1.8;font-size:14px;
    ">
        <h2 style="font-family:var(--font-display);font-size:26px;letter-spacing:2px;color:var(--text-primary);margin-bottom:20px">
            How to Create a WhatsApp Link for Business
        </h2>

        <p>A <strong style="color:var(--text-primary)">WhatsApp link</strong> (also called a wa.me link or click-to-chat link) is a special URL that opens a WhatsApp conversation directly — without the customer needing to save your number first. With ToolHub's free WhatsApp Link Generator, you can create these links in seconds, add a pre-filled message, generate a QR code, and even download a vCard so visitors can save your contact instantly.</p>

        <h3 style="color:var(--text-primary);font-size:16px;margin:22px 0 8px">What is a wa.me Link?</h3>
        <p>The format is simple: <code style="background:var(--bg-3);padding:2px 7px;border-radius:4px;font-family:var(--mono);font-size:12px">https://wa.me/923001234567?text=Hello!</code>. When someone clicks this link on any device — mobile or desktop — WhatsApp opens immediately with your number pre-loaded and the message pre-typed. The customer just hits send. No saving contacts, no searching. That is the power of a wa.me link.</p>

        <h3 style="color:var(--text-primary);font-size:16px;margin:22px 0 8px">Benefits for Instagram, Facebook & Websites</h3>
        <ul style="padding-left:20px;display:flex;flex-direction:column;gap:6px">
            <li><strong style="color:var(--text-primary)">Instagram Bio:</strong> Instagram only allows one clickable link. Put your wa.me link there and turn every profile visitor into a direct WhatsApp conversation.</li>
            <li><strong style="color:var(--text-primary)">Facebook Page:</strong> Add your WhatsApp link as a call-to-action button. Customers click "Message on WhatsApp" straight from your Facebook page.</li>
            <li><strong style="color:var(--text-primary)">Website & Landing Pages:</strong> Add a floating WhatsApp button or banner. Studies show WhatsApp buttons convert 3× better than contact forms.</li>
            <li><strong style="color:var(--text-primary)">Printed Materials:</strong> Use the QR code version on business cards, flyers, banners, and packaging. Anyone who scans it opens a conversation instantly.</li>
            <li><strong style="color:var(--text-primary)">Email Signatures:</strong> Include your wa.me link so every email becomes a potential WhatsApp chat.</li>
        </ul>

        <h3 style="color:var(--text-primary);font-size:16px;margin:22px 0 8px">How to Add a WhatsApp Link to Your Instagram Bio</h3>
        <ol style="padding-left:20px;display:flex;flex-direction:column;gap:6px">
            <li>Generate your wa.me link using the tool above.</li>
            <li>Click <strong style="color:var(--text-primary)">"Copy for Instagram Bio"</strong> — this copies the clean link without any extra parameters.</li>
            <li>Open Instagram → go to your profile → tap <strong style="color:var(--text-primary)">Edit Profile</strong>.</li>
            <li>In the <strong style="color:var(--text-primary)">Website</strong> or <strong style="color:var(--text-primary)">Links</strong> field, paste your wa.me link.</li>
            <li>Save. Now any visitor can tap your bio link and start a WhatsApp chat in one click.</li>
        </ol>
        <p style="margin-top:8px">Pro tip: use a pre-filled message like "Hi! I found you on Instagram and want to enquire about..." to help customers start the conversation faster.</p>

        <h3 style="color:var(--text-primary);font-size:16px;margin:22px 0 8px">WhatsApp Business vs Normal WhatsApp</h3>
        <p>The wa.me link works identically for both WhatsApp and WhatsApp Business. However, if you use <strong style="color:var(--text-primary)">WhatsApp Business</strong>, you get additional advantages: a business profile with address and hours, quick replies, automated greeting messages, and the ability to use catalog links. For any serious business, WhatsApp Business is strongly recommended — and your wa.me link works exactly the same way.</p>

        <h3 style="color:var(--text-primary);font-size:16px;margin:22px 0 8px">Frequently Asked Questions</h3>

        <p><strong style="color:var(--text-primary)">Can I track how many people click my WhatsApp link?</strong><br>
        The basic wa.me link does not have built-in analytics. To track clicks, wrap it in a URL shortener that supports analytics (like Bitly or a custom short URL), or use UTM parameters on landing pages that redirect to WhatsApp.</p>

        <p style="margin-top:12px"><strong style="color:var(--text-primary)">Is the WhatsApp Link Generator free?</strong><br>
        Yes — completely free. No account required, no limits, no watermarks. ToolHub is built on the principle that essential business tools should be fast, free, and accessible to everyone.</p>

        <p style="margin-top:12px"><strong style="color:var(--text-primary)">Does the link work without the customer saving my number?</strong><br>
        Absolutely. That is the entire purpose of wa.me links. The customer does not need to save your number to their contacts. They just click the link, WhatsApp opens with your number and the pre-filled message ready, and they hit send.</p>

        <p style="margin-top:12px"><strong style="color:var(--text-primary)">What country code should I use for Pakistan?</strong><br>
        Pakistan's country code is <strong style="color:var(--text-primary)">+92</strong>. If your number is 0300-1234567, enter it as 3001234567 in the number field — our tool automatically strips the leading zero and adds 92 to create the correct wa.me link: <code style="background:var(--bg-3);padding:2px 7px;border-radius:4px;font-family:var(--mono);font-size:12px">wa.me/923001234567</code>.</p>

        <p style="margin-top:12px"><strong style="color:var(--text-primary)">Can I use the QR code on print materials?</strong><br>
        Yes. Download the HD 2× PNG version for best print quality. It generates at double the pixel density, keeping the QR sharp on business cards, flyers, and banners at up to A4 size.</p>
    </div>

</div>

{{-- Toast --}}
<div class="qr-toast" id="waToast"></div>

@endsection

@section('scripts')
<script src="{{ asset('assets/js/whatsapp-generator.js') }}"></script>
@endsection