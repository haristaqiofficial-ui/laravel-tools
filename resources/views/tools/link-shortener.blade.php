@extends('layouts.app')

@section('title', 'Free URL Link Shortener — Custom Slugs & QR Codes | ToolHub')

@section('head')
<meta name="description" content="Shorten any URL with a custom slug, track clicks, generate QR codes and set expiry dates. Free link shortener — no signup needed.">
<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
<link href="{{ asset('assets/css/link-shortener.css') }}" rel="stylesheet">
@endsection

@section('breadcrumb')
    <a href="{{ url('/') }}">Dashboard</a>
    <i class="bi bi-chevron-right"></i>
    <a href="{{ url('/tools') }}">Tools</a>
    <i class="bi bi-chevron-right"></i>
    <span>Link Shortener</span>
@endsection

@section('content')
<div class="qr-page ls-page">

    {{-- PAGE HEADER --}}
    <div class="qr-page-header">
        <div>
            <p class="qr-eyebrow">UTILITY TOOLS</p>
            <h1 class="qr-title">Link Shortener</h1>
            <p class="qr-subtitle">Shorten any URL with a custom alias, track clicks & generate QR codes — free, no signup.</p>
        </div>
        <div class="qr-header-badges">
            <span class="qr-badge"><i class="bi bi-lightning-charge-fill"></i> Instant</span>
            <span class="qr-badge"><i class="bi bi-pencil-square"></i> Custom Slugs</span>
            <span class="qr-badge"><i class="bi bi-bar-chart-line"></i> Click Tracking</span>
            <span class="qr-badge"><i class="bi bi-qr-code"></i> QR Included</span>
        </div>
    </div>

    <div class="qr-layout">

        {{-- ═══════ LEFT — INPUT PANEL ═══════ --}}
        <div class="qr-config-panel">

            {{-- MAIN INPUT --}}
            <div class="qr-section">
                <div class="qr-section-title"><i class="bi bi-link-45deg"></i> Your Long URL</div>
                <div class="qr-field">
                    <label class="qr-label-sm">Paste any URL to shorten <span style="color:#888">*</span></label>
                    <div class="ls-url-input-wrap">
                        <i class="bi bi-link-45deg ls-url-icon"></i>
                        <input class="qr-input ls-url-input" type="url" id="lsOriginalUrl"
                            placeholder="https://wa.me/923037854545?text=Hello..."
                            autocomplete="off">
                        <button class="ls-paste-btn" id="lsPasteBtn" title="Paste from clipboard">
                            <i class="bi bi-clipboard"></i>
                        </button>
                    </div>
                </div>

                {{-- URL Preview / Title auto-fetch indicator --}}
                <div id="lsUrlPreview" class="ls-url-preview" style="display:none">
                    <div class="ls-url-preview-inner">
                        <div class="ls-url-favicon" id="lsFavicon"></div>
                        <div class="ls-url-meta">
                            <div class="ls-url-domain" id="lsUrlDomain"></div>
                            <div class="ls-url-length">
                                <span id="lsCharCount">0</span> characters
                                <span class="ls-compression" id="lsCompression"></span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- CUSTOM SLUG --}}
            <div class="qr-section">
                <div class="qr-section-title"><i class="bi bi-pencil-square"></i> Custom Alias (Slug)</div>
                <div class="qr-field">
                    <label class="qr-label-sm">Choose your short link text</label>
                    <div class="ls-slug-wrap">
                        <span class="ls-slug-prefix" id="lsSlugPrefix">{{ url('/s/') }}/</span>
                        <input class="qr-input ls-slug-input" type="text" id="lsSlug"
                            placeholder="clickme"
                            maxlength="50"
                            pattern="[a-zA-Z0-9\-_]+"
                            autocomplete="off">
                        <div class="ls-slug-status" id="lsSlugStatus"></div>
                    </div>
                    <small class="ls-hint">Letters, numbers, hyphens only. Leave blank for auto-generated.</small>
                </div>

                {{-- Short URL preview --}}
                <div class="ls-short-preview" id="lsShortPreview">
                    <span class="ls-short-label">Your short link:</span>
                    <span class="ls-short-url" id="lsShortUrlPreview">{{ url('/s/') }}/<em>your-alias</em></span>
                </div>
            </div>

            {{-- LINK TITLE --}}
            <div class="qr-section">
                <div class="qr-section-title"><i class="bi bi-tag"></i> Link Options</div>
                <div class="qr-field" style="margin-bottom:12px">
                    <label class="qr-label-sm">Link Title <span style="color:var(--text-3)">(optional — for your reference)</span></label>
                    <input class="qr-input" type="text" id="lsTitle" placeholder="e.g. WhatsApp Business Link" maxlength="200">
                </div>

                {{-- Expiry --}}
                <div class="qr-field" style="margin-bottom:12px">
                    <label class="qr-label-sm">Link Expiry</label>
                    <select class="qr-select" id="lsExpiry">
                        <option value="">Never expires</option>
                        <option value="1">Expires in 1 day</option>
                        <option value="7">Expires in 7 days</option>
                        <option value="30">Expires in 30 days</option>
                        <option value="90">Expires in 90 days</option>
                        <option value="365">Expires in 1 year</option>
                    </select>
                </div>

                {{-- Password protection toggle --}}
                <div class="toggle-row">
                    <div class="toggle-info">
                        <span><i class="bi bi-lock"></i> Password Protect</span>
                        <small>Visitors must enter a password before being redirected</small>
                    </div>
                    <label class="tgl"><input type="checkbox" id="lsPasswordToggle"><span class="tgl-s"></span></label>
                </div>
                <div id="lsPasswordField" style="display:none;margin-top:10px">
                    <input class="qr-input" type="password" id="lsPassword"
                        placeholder="Enter link password" maxlength="100">
                </div>
            </div>

            {{-- QR STYLE --}}
            <div class="qr-section">
                <div class="qr-section-title"><i class="bi bi-palette2"></i> QR Code Style</div>

                <div class="qr-color-row">
                    <div class="qr-color-field">
                        <label>QR Color</label>
                        <div class="color-input-wrap">
                            <input type="color" id="lsFgColor" value="#000000">
                            <span id="lsFgHex">#000000</span>
                        </div>
                    </div>
                    <div class="qr-color-field">
                        <label>Background</label>
                        <div class="color-input-wrap">
                            <input type="color" id="lsBgColor" value="#ffffff">
                            <span id="lsBgHex">#ffffff</span>
                        </div>
                    </div>
                    <button class="swap-btn" id="lsSwapColors" title="Swap colors">
                        <i class="bi bi-arrow-left-right"></i>
                    </button>
                </div>

                <div class="palette-row">
                    <label>Presets</label>
                    <div class="palette-list" id="lsPalettes">
                        <button class="pal active" data-fg="#000000" data-bg="#ffffff"><span style="background:#000"></span><span style="background:#fff;border:1px solid #ddd"></span></button>
                        <button class="pal" data-fg="#ffffff" data-bg="#111111"><span style="background:#fff;border:1px solid #444"></span><span style="background:#111"></span></button>
                        <button class="pal" data-fg="#1a56db" data-bg="#eff6ff"><span style="background:#1a56db"></span><span style="background:#eff6ff;border:1px solid #ddd"></span></button>
                        <button class="pal" data-fg="#0e9f6e" data-bg="#f0fdf4"><span style="background:#0e9f6e"></span><span style="background:#f0fdf4;border:1px solid #ddd"></span></button>
                        <button class="pal" data-fg="#7e3af2" data-bg="#f5f3ff"><span style="background:#7e3af2"></span><span style="background:#f5f3ff;border:1px solid #ddd"></span></button>
                        <button class="pal" data-fg="#c81e1e" data-bg="#fff5f5"><span style="background:#c81e1e"></span><span style="background:#fff5f5;border:1px solid #ddd"></span></button>
                        <button class="pal" data-fg="#ff5a1f" data-bg="#fff7ed"><span style="background:#ff5a1f"></span><span style="background:#fff7ed;border:1px solid #ddd"></span></button>
                        <button class="pal" data-fg="#065f46" data-bg="#ecfdf5"><span style="background:#065f46"></span><span style="background:#ecfdf5;border:1px solid #ddd"></span></button>
                    </div>
                </div>

                <div class="shape-row">
                    <label>Dot Style</label>
                    <div class="shape-opts" id="lsDotStyle">
                        <button class="shp active" data-val="square" title="Square"><div class="shp-i sq"></div></button>
                        <button class="shp" data-val="rounded" title="Rounded"><div class="shp-i rnd"></div></button>
                        <button class="shp" data-val="dots" title="Dots"><div class="shp-i dot"></div></button>
                    </div>
                </div>
            </div>

            {{-- SUBMIT --}}
            <button class="ls-shorten-btn" id="lsShortenBtn">
                <i class="bi bi-scissors"></i>
                Shorten Link
            </button>

        </div>{{-- /config --}}

        {{-- ═══════ RIGHT — OUTPUT PANEL ═══════ --}}
        <div class="qr-output-panel">
            <div class="qr-output-sticky">

                {{-- RESULT CARD — hidden until first shorten --}}
                <div class="ls-result-card" id="lsResultCard" style="display:none">
                    <div class="ls-result-header">
                        <div class="ls-result-check"><i class="bi bi-check-circle-fill"></i></div>
                        <div>
                            <div class="ls-result-title">Link shortened!</div>
                            <div class="ls-result-sub" id="lsResultSub"></div>
                        </div>
                    </div>

                    {{-- The short URL --}}
                    <div class="ls-copy-bar">
                        <div class="ls-copy-url" id="lsResultUrl"></div>
                        <button class="ls-copy-btn" id="lsCopyShortBtn">
                            <i class="bi bi-clipboard"></i> Copy
                        </button>
                    </div>

                    {{-- Original URL truncated --}}
                    <div class="ls-original-display">
                        <span class="ls-orig-label">Original:</span>
                        <span class="ls-orig-url" id="lsOrigDisplay"></span>
                    </div>

                    {{-- Stats --}}
                    <div class="qr-stats" style="margin:14px 0 0">
                        <div class="qs"><span class="qs-l">Clicks</span><span class="qs-v" id="lsStatClicks">0</span></div>
                        <div class="qs"><span class="qs-l">Compression</span><span class="qs-v" id="lsStatComp">—</span></div>
                        <div class="qs"><span class="qs-l">Expires</span><span class="qs-v" id="lsStatExpiry">Never</span></div>
                        <div class="qs"><span class="qs-l">Protected</span><span class="qs-v" id="lsStatPwd">No</span></div>
                    </div>
                </div>

                {{-- QR Preview --}}
                <div class="qr-preview-card" id="lsQrCard" style="display:none">
                    <div class="qr-frame-wrap" data-frame="none"
                         style="background:#fff;border-radius:8px;padding:12px">
                        <div class="qr-canvas-area" style="position:relative;display:inline-block;line-height:0">
                            <div id="lsQrRender"></div>
                        </div>
                    </div>
                    <p style="font-family:var(--mono);font-size:10px;color:var(--text-3);margin-top:8px;letter-spacing:1px">
                        QR CODE OF SHORT LINK
                    </p>
                </div>

                <canvas id="lsExportCanvas" style="display:none"></canvas>

                {{-- ACTION BUTTONS --}}
                <div id="lsActionButtons" style="display:none">
                    <div class="qr-dl-section">
                        <p class="qr-dl-label">Share & Export</p>
                        <div style="display:flex;flex-direction:column;gap:8px">
                            <button class="dl-btn dl-primary" id="lsCopyBtn2" style="width:100%;justify-content:center">
                                <i class="bi bi-clipboard-check"></i> Copy Short Link
                            </button>
                            <div style="display:grid;grid-template-columns:1fr 1fr;gap:8px">
                                <button class="dl-btn" id="lsQrPngBtn">
                                    <i class="bi bi-filetype-png"></i> QR PNG
                                </button>
                                <button class="dl-btn" id="lsQrHdBtn">
                                    <i class="bi bi-stars"></i> QR HD 2×
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="qr-act-row" style="grid-template-columns:repeat(3,1fr);margin-bottom:14px">
                        <button class="qr-act" id="lsWhatsappBtn">
                            <i class="bi bi-whatsapp"></i> WhatsApp
                        </button>
                        <button class="qr-act" id="lsOpenBtn">
                            <i class="bi bi-box-arrow-up-right"></i> Open
                        </button>
                        <button class="qr-act" id="lsNewBtn">
                            <i class="bi bi-plus-circle"></i> New
                        </button>
                    </div>
                </div>

                {{-- EMPTY STATE (before first shorten) --}}
                <div id="lsEmptyState" class="ls-empty-state">
                    <div class="ls-empty-icon"><i class="bi bi-scissors"></i></div>
                    <p class="ls-empty-title">Paste a URL on the left</p>
                    <p class="ls-empty-sub">Your shortened link & QR code will appear here</p>
                    <div class="ls-empty-example">
                        <div class="ls-ex-row">
                            <span class="ls-ex-label">Long URL</span>
                            <span class="ls-ex-url">https://wa.me/923037854545?text=Hello...</span>
                        </div>
                        <div class="ls-ex-arrow"><i class="bi bi-arrow-down"></i></div>
                        <div class="ls-ex-row">
                            <span class="ls-ex-label">Short URL</span>
                            <span class="ls-ex-url ls-ex-short">{{ url('/s/clickme') }}</span>
                        </div>
                    </div>
                </div>

                {{-- HISTORY --}}
                <div class="qr-hist" style="margin-top:14px">
                    <div class="qr-hist-hdr">
                        <span><i class="bi bi-clock-history"></i> Recent Links</span>
                        <button id="lsClearHistory">Clear</button>
                    </div>
                    <div id="lsHistoryList" class="qr-hist-list">
                        <p class="qr-hist-empty">Your shortened links appear here</p>
                    </div>
                </div>

            </div>
        </div>

    </div>{{-- /layout --}}

    {{-- STATS CHECKER --}}
    <div class="ls-stats-section">
        <div class="ls-stats-header">
            <div>
                <h3><i class="bi bi-bar-chart-line"></i> Check Link Stats</h3>
                <p>Enter any ToolHub short link slug to see its click count and details</p>
            </div>
        </div>
        <div class="ls-stats-input-row">
            <span class="ls-slug-prefix">{{ url('/s/') }}/</span>
            <input class="qr-input" type="text" id="lsStatsSlug" placeholder="enter-slug-here" style="flex:1">
            <button class="dl-btn dl-primary" id="lsCheckStatsBtn">
                <i class="bi bi-search"></i> Check Stats
            </button>
        </div>
        <div id="lsStatsResult" class="ls-stats-result" style="display:none"></div>
    </div>

</div>

<div class="qr-toast" id="lsToast"></div>
@endsection

@section('scripts')
<script src="{{ asset('assets/js/link-shortener.js') }}"></script>
@endsection