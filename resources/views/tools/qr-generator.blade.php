@extends('layouts.app')

@section('title', 'QR Code Generator — ToolHub')

@section('head')
<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
<link href="{{ asset('assets/css/qr-generator.css') }}" rel="stylesheet">
@endsection

@section('breadcrumb')
    <a href="{{ url('/') }}">Dashboard</a>
    <i class="bi bi-chevron-right"></i>
    <a href="{{ url('/tools') }}">Tools</a>
    <i class="bi bi-chevron-right"></i>
    <span>QR Generator</span>
@endsection

@section('content')
<div class="qr-page">

    {{-- PAGE HEADER --}}
    <div class="qr-page-header">
        <div>
            <p class="qr-eyebrow">UTILITY TOOLS</p>
            <h1 class="qr-title">QR Code Generator</h1>
            <p class="qr-subtitle">Generate, customize & download stunning QR codes — instantly, no account needed.</p>
        </div>
        <div class="qr-header-badges">
            <span class="qr-badge"><i class="bi bi-lightning-charge-fill"></i> Instant</span>
            <span class="qr-badge"><i class="bi bi-palette-fill"></i> Fully Customizable</span>
            <span class="qr-badge"><i class="bi bi-download"></i> Free Download</span>
        </div>
    </div>

    <div class="qr-layout">

        {{-- ═══════════ CONFIG PANEL ═══════════ --}}
        <div class="qr-config-panel">

            {{-- TYPE SELECTOR --}}
            <div class="qr-section">
                <div class="qr-section-title"><i class="bi bi-grid-3x3-gap"></i> QR Type</div>
                <div class="qr-type-grid" id="qrTypeTabs">
                    <button class="qr-type-btn active" data-type="url"><i class="bi bi-link-45deg"></i><span>URL</span></button>
                    <button class="qr-type-btn" data-type="text"><i class="bi bi-type"></i><span>Text</span></button>
                    <button class="qr-type-btn" data-type="email"><i class="bi bi-envelope"></i><span>Email</span></button>
                    <button class="qr-type-btn" data-type="phone"><i class="bi bi-telephone"></i><span>Phone</span></button>
                    <button class="qr-type-btn" data-type="sms"><i class="bi bi-chat-dots"></i><span>SMS</span></button>
                    <button class="qr-type-btn" data-type="wifi"><i class="bi bi-wifi"></i><span>WiFi</span></button>
                    <button class="qr-type-btn" data-type="vcard"><i class="bi bi-person-badge"></i><span>vCard</span></button>
                    <button class="qr-type-btn" data-type="location"><i class="bi bi-geo-alt"></i><span>Location</span></button>
                    <button class="qr-type-btn" data-type="whatsapp"><i class="bi bi-whatsapp"></i><span>WhatsApp</span></button>
                    <button class="qr-type-btn" data-type="payment"><i class="bi bi-credit-card"></i><span>Payment</span></button>
                </div>
            </div>

            {{-- CONTENT --}}
            <div class="qr-section">
                <div class="qr-section-title"><i class="bi bi-pencil-square"></i> Content</div>
                <div id="qrInputArea"></div>
            </div>

            {{-- COLORS --}}
            <div class="qr-section">
                <div class="qr-section-title"><i class="bi bi-palette2"></i> Colors</div>
                <div class="qr-color-row">
                    <div class="qr-color-field">
                        <label>QR Color</label>
                        <div class="color-input-wrap">
                            <input type="color" id="qrFgColor" value="#000000">
                            <span id="qrFgHex">#000000</span>
                        </div>
                    </div>
                    <div class="qr-color-field">
                        <label>Background</label>
                        <div class="color-input-wrap">
                            <input type="color" id="qrBgColor" value="#ffffff">
                            <span id="qrBgHex">#ffffff</span>
                        </div>
                    </div>
                    <button class="swap-btn" id="swapColorsBtn" title="Swap">
                        <i class="bi bi-arrow-left-right"></i>
                    </button>
                </div>

                <div class="palette-row">
                    <label>Presets</label>
                    <div class="palette-list" id="palettes">
                        <button class="pal active" data-fg="#000000" data-bg="#ffffff"><span style="background:#000"></span><span style="background:#fff;border:1px solid #ddd"></span></button>
                        <button class="pal" data-fg="#ffffff" data-bg="#111111"><span style="background:#fff;border:1px solid #444"></span><span style="background:#111"></span></button>
                        <button class="pal" data-fg="#1a56db" data-bg="#ffffff"><span style="background:#1a56db"></span><span style="background:#eff6ff;border:1px solid #ddd"></span></button>
                        <button class="pal" data-fg="#0e9f6e" data-bg="#f0fdf4"><span style="background:#0e9f6e"></span><span style="background:#f0fdf4;border:1px solid #ddd"></span></button>
                        <button class="pal" data-fg="#7e3af2" data-bg="#f5f3ff"><span style="background:#7e3af2"></span><span style="background:#f5f3ff;border:1px solid #ddd"></span></button>
                        <button class="pal" data-fg="#c81e1e" data-bg="#fff5f5"><span style="background:#c81e1e"></span><span style="background:#fff5f5;border:1px solid #ddd"></span></button>
                        <button class="pal" data-fg="#ff5a1f" data-bg="#fff7ed"><span style="background:#ff5a1f"></span><span style="background:#fff7ed;border:1px solid #ddd"></span></button>
                        <button class="pal" data-fg="#065f46" data-bg="#ecfdf5"><span style="background:#065f46"></span><span style="background:#ecfdf5;border:1px solid #ddd"></span></button>
                    </div>
                </div>

                {{-- Gradient --}}
                <div class="toggle-row">
                    <div class="toggle-info"><span><i class="bi bi-rainbow"></i> Gradient Mode</span><small>Color gradient across the QR dots</small></div>
                    <label class="tgl"><input type="checkbox" id="gradientToggle"><span class="tgl-s"></span></label>
                </div>
                <div id="gradientControls" class="sub-controls" style="display:none">
                    <div class="qr-color-row">
                        <div class="qr-color-field">
                            <label>Color 1</label>
                            <div class="color-input-wrap"><input type="color" id="gradColor1" value="#7e3af2"><span id="gradHex1">#7e3af2</span></div>
                        </div>
                        <div class="qr-color-field">
                            <label>Color 2</label>
                            <div class="color-input-wrap"><input type="color" id="gradColor2" value="#1a56db"><span id="gradHex2">#1a56db</span></div>
                        </div>
                        <div class="qr-color-field">
                            <label>Direction</label>
                            <select id="gradDirection" style="background:var(--bg-3);border:1px solid var(--border);border-radius:var(--radius);color:var(--text-primary);padding:6px 10px;font-size:12px;width:100%">
                                <option value="diagonal">Diagonal</option>
                                <option value="horizontal">Horizontal</option>
                                <option value="vertical">Vertical</option>
                                <option value="radial">Radial</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>

            {{-- DOT & EYE SHAPE --}}
            <div class="qr-section">
                <div class="qr-section-title"><i class="bi bi-shapes"></i> Dot & Eye Shape</div>
                <div class="shape-row">
                    <label>Dot Style</label>
                    <div class="shape-opts" id="dotStyleOpts">
                        <button class="shp active" data-val="square" title="Square"><div class="shp-i sq"></div></button>
                        <button class="shp" data-val="rounded" title="Rounded"><div class="shp-i rnd"></div></button>
                        <button class="shp" data-val="dots" title="Dots"><div class="shp-i dot"></div></button>
                        <button class="shp" data-val="diamond" title="Diamond"><div class="shp-i dia"></div></button>
                        <button class="shp" data-val="star" title="Star"><div class="shp-i str">★</div></button>
                    </div>
                </div>
                <div class="shape-row mt-12">
                    <label>Corner Eyes</label>
                    <div class="shape-opts" id="eyeStyleOpts">
                        <button class="shp active" data-val="square" title="Square"><div class="eye-i e-sq"></div></button>
                        <button class="shp" data-val="rounded" title="Rounded"><div class="eye-i e-rnd"></div></button>
                        <button class="shp" data-val="circle" title="Circle"><div class="eye-i e-cir"></div></button>
                        <button class="shp" data-val="leaf" title="Leaf"><div class="eye-i e-leaf"></div></button>
                    </div>
                </div>
                <div class="toggle-row mt-12">
                    <div class="toggle-info"><span><i class="bi bi-eye"></i> Custom Eye Color</span><small>Different accent for corner eyes</small></div>
                    <label class="tgl"><input type="checkbox" id="customEyeToggle"><span class="tgl-s"></span></label>
                </div>
                <div id="eyeColorControls" class="sub-controls" style="display:none">
                    <div class="qr-color-field">
                        <label>Eye Color</label>
                        <div class="color-input-wrap"><input type="color" id="eyeColor" value="#c81e1e"><span id="eyeColorHex">#c81e1e</span></div>
                    </div>
                </div>
            </div>

            {{-- CENTER LOGO --}}
            <div class="qr-section">
                <div class="qr-section-title"><i class="bi bi-image"></i> Center Logo</div>
                <div class="logo-drop" id="qrLogoArea">
                    <input type="file" id="qrLogoInput" accept="image/*" hidden>
                    <div id="qrLogoPlaceholder" class="logo-drop-ph">
                        <i class="bi bi-cloud-upload"></i>
                        <span>Click or drag logo here</span>
                        <small>PNG with transparent BG works best</small>
                    </div>
                    <div id="qrLogoPreviewWrap" class="logo-drop-prev d-none">
                        <img id="qrLogoThumb" src="" alt="">
                        <button id="qrLogoRemove"><i class="bi bi-x-lg"></i></button>
                    </div>
                </div>
                <div id="logoSizeRow" style="display:none;margin-top:12px">
                    <label style="font-size:12px;color:var(--text-3);font-family:var(--mono)">Logo Size — <span id="logoSizeVal">22</span>%</label>
                    <input type="range" id="logoSize" min="10" max="35" value="22" step="1" style="width:100%;margin-top:6px;accent-color:var(--accent)">
                </div>
            </div>

            {{-- CAPTION --}}
            <div class="qr-section">
                <div class="qr-section-title"><i class="bi bi-fonts"></i> Caption Label</div>
                <div class="toggle-row">
                    <div class="toggle-info"><span>Show label below QR</span><small>Custom text under the QR code</small></div>
                    <label class="tgl"><input type="checkbox" id="labelToggle"><span class="tgl-s"></span></label>
                </div>
                <div id="labelControls" class="sub-controls" style="display:none">
                    <input type="text" id="labelText" placeholder="e.g. Scan to visit our site" class="qr-input mt-8">
                    <div class="qr-color-row mt-8">
                        <div class="qr-color-field">
                            <label>Label Color</label>
                            <div class="color-input-wrap"><input type="color" id="labelColor" value="#333333"><span id="labelColorHex">#333333</span></div>
                        </div>
                        <div class="qr-color-field">
                            <label>Font Size</label>
                            <select id="labelFontSize" class="qr-select">
                                <option value="11">Small</option>
                                <option value="13" selected>Medium</option>
                                <option value="16">Large</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>

            {{-- SIZE & ERROR CORRECTION --}}
            <div class="qr-section">
                <div class="qr-section-title"><i class="bi bi-aspect-ratio"></i> Size & Quality</div>
                <div class="size-presets" id="sizePresets">
                    <button class="sz-btn" data-size="200">200</button>
                    <button class="sz-btn active" data-size="300">300</button>
                    <button class="sz-btn" data-size="400">400</button>
                    <button class="sz-btn" data-size="600">600</button>
                    <button class="sz-btn" data-size="1000">1000px</button>
                </div>
                <div style="margin-top:10px">
                    <label style="font-size:12px;color:var(--text-3);font-family:var(--mono)">Custom: <span id="sizeVal">300</span>px</label>
                    <input type="range" id="qrSize" min="100" max="1200" value="300" step="50" style="width:100%;margin-top:6px;accent-color:var(--accent)">
                </div>
                <div style="margin-top:14px">
                    <label style="font-size:12px;color:var(--text-3);font-family:var(--mono);margin-bottom:8px;display:block">Error Correction</label>
                    <div class="ec-opts" id="ecOpts">
                        <button class="ec-btn" data-val="L" title="7% recovery — smallest file">L</button>
                        <button class="ec-btn" data-val="M" title="15% recovery">M</button>
                        <button class="ec-btn active" data-val="Q" title="25% — good with logo">Q</button>
                        <button class="ec-btn" data-val="H" title="30% — best with logo">H</button>
                    </div>
                </div>
            </div>

            {{-- FRAME --}}
            <div class="qr-section">
                <div class="qr-section-title"><i class="bi bi-border-outer"></i> Frame Style</div>
                <div class="frame-opts" id="frameOpts">
                    <button class="frm active" data-frame="none"><div class="frm-prev frm-none">—</div><span>None</span></button>
                    <button class="frm" data-frame="simple"><div class="frm-prev frm-simple">▣</div><span>Simple</span></button>
                    <button class="frm" data-frame="rounded"><div class="frm-prev frm-rounded">▣</div><span>Rounded</span></button>
                    <button class="frm" data-frame="badge"><div class="frm-prev frm-badge">SCAN</div><span>Badge</span></button>
                    <button class="frm" data-frame="ticket"><div class="frm-prev frm-ticket">↑</div><span>Ticket</span></button>
                </div>
            </div>

        </div>{{-- /config --}}

        {{-- ═══════════ OUTPUT PANEL ═══════════ --}}
        <div class="qr-output-panel">
            <div class="qr-output-sticky">

                {{-- Live preview --}}
                <div class="qr-preview-card" id="qrPreviewCard">
                    <div id="qrFrameWrap" class="qr-frame-wrap" data-frame="none">
                        <div class="qr-canvas-area" id="qrCanvasArea">
                            <div id="qrRender"></div>
                            <div id="qrLogoOverlay" class="qr-logo-ov" style="display:none">
                                <img id="qrLogoOverlayImg" src="" alt="">
                            </div>
                        </div>
                        <div id="qrFrameLabel" class="qr-frame-lbl" style="display:none">SCAN ME</div>
                    </div>
                    <div id="qrCaption" class="qr-caption-lbl" style="display:none"></div>
                </div>

                <canvas id="exportCanvas" style="display:none"></canvas>

                {{-- Stats --}}
                <div class="qr-stats">
                    <div class="qs"><span class="qs-l">Type</span><span class="qs-v" id="statType">URL</span></div>
                    <div class="qs"><span class="qs-l">Size</span><span class="qs-v" id="statSize">300×300</span></div>
                    <div class="qs"><span class="qs-l">EC Level</span><span class="qs-v" id="statEC">Q</span></div>
                    <div class="qs"><span class="qs-l">Chars</span><span class="qs-v" id="statChars">0</span></div>
                </div>

                {{-- Download --}}
                <div class="qr-dl-section">
                    <p class="qr-dl-label">Download As</p>
                    <div class="qr-dl-grid">
                        <button class="dl-btn" id="dlPng"><i class="bi bi-filetype-png"></i> PNG</button>
                        <button class="dl-btn" id="dlJpg"><i class="bi bi-filetype-jpg"></i> JPG</button>
                        <button class="dl-btn" id="dlSvg"><i class="bi bi-filetype-svg"></i> SVG</button>
                        <button class="dl-btn dl-primary" id="dlHD"><i class="bi bi-stars"></i> HD 2× PNG</button>
                    </div>
                </div>

                {{-- Actions --}}
                <div class="qr-act-row">
                    <button class="qr-act" id="copyQrBtn"><i class="bi bi-clipboard"></i> Copy</button>
                    <button class="qr-act" id="whatsappQrBtn"><i class="bi bi-whatsapp"></i> Share</button>
                    <button class="qr-act" id="embedCodeBtn"><i class="bi bi-code-slash"></i> Embed</button>
                    <button class="qr-act" id="printQrBtn"><i class="bi bi-printer"></i> Print</button>
                </div>

                {{-- Embed box --}}
                <div id="embedBox" class="embed-box" style="display:none">
                    <div class="embed-hdr"><span>HTML Embed Code</span><button id="copyEmbedBtn"><i class="bi bi-copy"></i> Copy</button></div>
                    <textarea id="embedCode" readonly rows="3"></textarea>
                </div>

                {{-- History --}}
                <div class="qr-hist">
                    <div class="qr-hist-hdr">
                        <span><i class="bi bi-clock-history"></i> Recent</span>
                        <button id="clearHistoryBtn">Clear all</button>
                    </div>
                    <div id="qrHistoryList" class="qr-hist-list">
                        <p class="qr-hist-empty">Generated QR codes appear here</p>
                    </div>
                </div>

            </div>
        </div>

    </div>{{-- /layout --}}

    {{-- BATCH GENERATOR --}}
    <div class="qr-batch">
        <div class="qr-batch-hdr">
            <div>
                <h3><i class="bi bi-lightning-charge-fill"></i> Batch Generator</h3>
                <p>Generate multiple QR codes at once — one URL/text per line</p>
            </div>
            <button class="inv-btn-primary" id="batchGenerateBtn"><i class="bi bi-play-circle"></i> Generate All</button>
        </div>
        <textarea id="batchInput" rows="4" placeholder="https://example.com&#10;https://toolhub.com&#10;+923001234567&#10;Hello World" class="qr-textarea"></textarea>
        <div id="batchResults" class="batch-results"></div>
    </div>

</div>

<div class="qr-toast" id="qrToast"></div>
@endsection

@section('scripts')
<script src="{{ asset('assets/js/qr-generator.js') }}"></script>
@endsection