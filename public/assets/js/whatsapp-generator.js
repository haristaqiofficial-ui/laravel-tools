/* ============================================================
   TOOLHUB — whatsapp-generator.js
   WhatsApp wa.me link generator with QR code, vCard & history
   ============================================================ */

$(document).ready(function () {

    /* ══════════════════════════════
       STATE
    ══════════════════════════════ */
    const state = {
        phone:        '',
        countryCode:  '92',
        message:      '',
        businessName: '',
        nameInMsg:    false,
        fgColor:      '#075e54',
        bgColor:      '#ffffff',
        size:         300,
        dotStyle:     'square',
        vcardOn:      false,
        vcEmail:      '',
        vcWebsite:    '',
        vcAddress:    '',
        generatedUrl: '',
    };

    let generateTimer = null;
    let history = JSON.parse(localStorage.getItem('wa_history') || '[]');

    /* ══════════════════════════════
       BUILD wa.me URL
    ══════════════════════════════ */
    function buildWaUrl() {
        let raw = $('#waPhone').val().trim();
        if (!raw) return '';

        // Strip everything except digits
        raw = raw.replace(/\D/g, '');

        // Remove leading zero (common in Pakistan: 03001234567 → 3001234567)
        if (raw.charAt(0) === '0') {
            raw = raw.substring(1);
        }

        const cc    = state.countryCode;
        const full  = cc + raw;

        // Build message
        let msg = state.message.trim();
        if (state.nameInMsg && state.businessName.trim()) {
            msg = 'Hi, I\'m contacting ' + state.businessName.trim() + '. ' + msg;
        }

        const url = 'https://wa.me/' + full + (msg ? '?text=' + encodeURIComponent(msg) : '');
        return { url, fullPhone: '+' + cc + raw, msg };
    }

    /* ══════════════════════════════
       GENERATE
    ══════════════════════════════ */
    function generate(debounce = true) {
        if (debounce) {
            clearTimeout(generateTimer);
            generateTimer = setTimeout(_doGenerate, 300);
        } else {
            _doGenerate();
        }
    }

    function _doGenerate() {
        const result = buildWaUrl();

        if (!result || !result.url) {
            $('#waLinkDisplay').html('<span style="color:var(--text-3)">Enter a phone number to generate your link...</span>');
            $('#waQrRender').empty();
            $('#statPhone').text('—');
            $('#statMsgLen').text('0');
            state.generatedUrl = '';
            return;
        }

        const { url, fullPhone, msg } = result;
        state.generatedUrl = url;

        // Update link display
        $('#waLinkDisplay').html(
            '<span style="color:#25d366">' + escHtml(url) + '</span>'
        );

        // Update stats
        $('#statPhone').text(fullPhone);
        $('#statMsgLen').text(msg.length);
        $('#statQrSize').text(state.size + 'px');

        // Render QR
        renderQR(url, state.size);
    }

    /* ══════════════════════════════
       RENDER QR
    ══════════════════════════════ */
    function renderQR(content, size) {
        const $container = $('#waQrRender');

        // Fully clear to prevent double render
        $container.empty();

        new QRCode($container[0], {
            text:         content,
            width:        size,
            height:       size,
            colorDark:    state.fgColor,
            colorLight:   state.bgColor,
            correctLevel: QRCode.CorrectLevel.Q,
        });

        // qrcode.js creates both <canvas> + <img> — hide the img to keep square
        setTimeout(() => {
            $container.find('img').css({ display: 'none', position: 'absolute', pointerEvents: 'none' });
            const cv = $container.find('canvas')[0];
            if (cv) {
                cv.style.display = 'block';
                cv.style.width   = size + 'px';
                cv.style.height  = size + 'px';
            }
        }, 60);
    }

    /* ══════════════════════════════
       BUILD EXPORT CANVAS
    ══════════════════════════════ */
    function buildExportCanvas(scaleFactor) {
        return new Promise((resolve) => {
            if (!state.generatedUrl) { resolve(null); return; }

            const size = state.size * scaleFactor;
            const canvas = document.getElementById('waExportCanvas');
            canvas.width  = size;
            canvas.height = size;
            const ctx = canvas.getContext('2d');

            const $tmp = $('<div>').css({ position: 'absolute', left: '-9999px', top: '-9999px' }).appendTo('body');

            new QRCode($tmp[0], {
                text:         state.generatedUrl,
                width:        size,
                height:       size,
                colorDark:    state.fgColor,
                colorLight:   state.bgColor,
                correctLevel: QRCode.CorrectLevel.Q,
            });

            setTimeout(() => {
                const $cv = $tmp.find('canvas');
                if ($cv.length) {
                    ctx.fillStyle = state.bgColor;
                    ctx.fillRect(0, 0, size, size);
                    ctx.drawImage($cv[0], 0, 0);
                }
                $tmp.remove();
                resolve(canvas);
            }, 200);
        });
    }

    function triggerDownload(dataURL, filename) {
        const a = document.createElement('a');
        a.href     = dataURL;
        a.download = filename;
        a.click();
    }

    /* ══════════════════════════════
       ALL INPUTS → LIVE UPDATE
    ══════════════════════════════ */
    $('#waBusinessName').on('input', function () {
        state.businessName = $(this).val();
        generate();
    });

    $('#waPhone').on('input', function () {
        state.phone = $(this).val();
        generate();
    });

    $('#waCountryCode').on('change', function () {
        state.countryCode = $(this).val();
        generate(false);
    });

    $('#waMessage').on('input', function () {
        state.message = $(this).val();
        $('#waMsgCharCount').text($(this).val().length);
        generate();
    });

    $('#waNameInMsg').on('change', function () {
        state.nameInMsg = $(this).is(':checked');
        generate(false);
    });

    /* ── Colors ── */
    $('#waFgColor').on('input', function () {
        state.fgColor = $(this).val();
        $('#waFgHex').text(state.fgColor);
        generate();
    });
    $('#waBgColor').on('input', function () {
        state.bgColor = $(this).val();
        $('#waBgHex').text(state.bgColor);
        generate();
    });
    $('#waSwapColors').on('click', function () {
        const tmp = state.fgColor;
        state.fgColor = state.bgColor;
        state.bgColor = tmp;
        $('#waFgColor').val(state.fgColor); $('#waFgHex').text(state.fgColor);
        $('#waBgColor').val(state.bgColor); $('#waBgHex').text(state.bgColor);
        generate(false);
    });

    /* ── Palettes ── */
    $('#waPalettes').on('click', '.pal', function () {
        $('#waPalettes .pal').removeClass('active');
        $(this).addClass('active');
        state.fgColor = $(this).data('fg');
        state.bgColor = $(this).data('bg');
        $('#waFgColor').val(state.fgColor); $('#waFgHex').text(state.fgColor);
        $('#waBgColor').val(state.bgColor); $('#waBgHex').text(state.bgColor);
        generate(false);
    });

    /* ── Dot Style ── */
    $('#waDotStyle').on('click', '.shp', function () {
        $('#waDotStyle .shp').removeClass('active');
        $(this).addClass('active');
        state.dotStyle = $(this).data('val');
        // dot style is visual-only via post-processing; re-render triggers it
        generate(false);
    });

    /* ── Size presets ── */
    $('#waSizePresets').on('click', '.sz-btn', function () {
        $('.sz-btn').removeClass('active');
        $(this).addClass('active');
        state.size = parseInt($(this).data('size'));
        $('#waQrSize').val(state.size);
        $('#waSizeVal').text(state.size);
        $('#statQrSize').text(state.size + 'px');
        generate(false);
    });
    $('#waQrSize').on('input', function () {
        state.size = parseInt($(this).val());
        $('#waSizeVal').text(state.size);
        $('#statQrSize').text(state.size + 'px');
        $('#waSizePresets .sz-btn').removeClass('active');
        generate();
    });

    /* ── vCard Toggle ── */
    $('#waVcardToggle').on('change', function () {
        state.vcardOn = $(this).is(':checked');
        $('#waVcardFields').toggle(state.vcardOn);
        $('#waDlVcard').toggle(state.vcardOn);
    });
    $('#waVcEmail').on('input',   function () { state.vcEmail   = $(this).val(); });
    $('#waVcWebsite').on('input', function () { state.vcWebsite = $(this).val(); });
    $('#waVcAddress').on('input', function () { state.vcAddress = $(this).val(); });

    /* ══════════════════════════════
       COPY / DOWNLOAD BUTTONS
    ══════════════════════════════ */

    // Copy full wa.me link
    $('#waCopyLinkBtn').on('click', function () {
        if (!state.generatedUrl) { showToast('Generate a link first'); return; }
        navigator.clipboard.writeText(state.generatedUrl)
            .then(() => {
                showToast('WhatsApp link copied!');
                addToHistory();
            })
            .catch(() => fallbackCopy(state.generatedUrl));
    });

    // Copy clean link for Instagram bio (no pre-filled text)
    $('#waCopyInstaBtn').on('click', function () {
        const raw    = $('#waPhone').val().trim().replace(/\D/g, '').replace(/^0/, '');
        const cc     = state.countryCode;
        const clean  = 'https://wa.me/' + cc + raw;
        if (!raw) { showToast('Enter a phone number first'); return; }
        navigator.clipboard.writeText(clean)
            .then(() => showToast('Instagram bio link copied!'))
            .catch(() => fallbackCopy(clean));
    });

    // Download PNG
    $('#waDlPng').on('click', function () {
        if (!state.generatedUrl) { showToast('Generate a link first'); return; }
        buildExportCanvas(1).then((canvas) => {
            if (!canvas) return;
            triggerDownload(canvas.toDataURL('image/png'), 'ToolHub_WA_QR.png');
            addToHistory();
            showToast('QR PNG downloaded!');
        });
    });

    // Download HD 2x PNG
    $('#waDlHD').on('click', function () {
        if (!state.generatedUrl) { showToast('Generate a link first'); return; }
        buildExportCanvas(2).then((canvas) => {
            if (!canvas) return;
            triggerDownload(canvas.toDataURL('image/png'), 'ToolHub_WA_QR_HD.png');
            addToHistory();
            showToast('HD QR PNG downloaded!');
        });
    });

    // Download vCard
    $('#waDlVcard').on('click', function () {
        const name    = state.businessName.trim() || 'Contact';
        const raw     = $('#waPhone').val().trim().replace(/\D/g, '').replace(/^0/, '');
        const phone   = '+' + state.countryCode + raw;
        const email   = state.vcEmail.trim();
        const website = state.vcWebsite.trim();
        const address = state.vcAddress.trim();

        const vcf = [
            'BEGIN:VCARD',
            'VERSION:3.0',
            'FN:' + name,
            'TEL;TYPE=CELL,VOICE:' + phone,
            email   ? 'EMAIL:' + email   : '',
            website ? 'URL:' + website   : '',
            address ? 'ADR:;;' + address + ';;;;' : '',
            'END:VCARD',
        ].filter(Boolean).join('\n');

        const blob = new Blob([vcf], { type: 'text/vcard' });
        const url  = URL.createObjectURL(blob);
        triggerDownload(url, (name.replace(/\s+/g, '_') || 'contact') + '.vcf');
        URL.revokeObjectURL(url);
        showToast('vCard downloaded!');
    });

    /* ── Open in WhatsApp ── */
    $('#waOpenLinkBtn').on('click', function () {
        if (!state.generatedUrl) { showToast('Enter a phone number first'); return; }
        window.open(state.generatedUrl, '_blank');
        addToHistory();
    });

    /* ── Share link (Web Share API or fallback copy) ── */
    $('#waShareBtn').on('click', function () {
        if (!state.generatedUrl) { showToast('Generate a link first'); return; }
        if (navigator.share) {
            navigator.share({
                title: 'WhatsApp Link',
                text:  'Contact me on WhatsApp',
                url:   state.generatedUrl,
            }).catch(() => {});
        } else {
            navigator.clipboard.writeText(state.generatedUrl)
                .then(() => showToast('Link copied to share!'))
                .catch(() => fallbackCopy(state.generatedUrl));
        }
    });

    /* ══════════════════════════════
       HISTORY
    ══════════════════════════════ */
    function addToHistory() {
        if (!state.generatedUrl) return;
        const raw     = $('#waPhone').val().trim().replace(/\D/g, '').replace(/^0/, '');
        const phone   = '+' + state.countryCode + raw;

        // Avoid duplicate consecutive entries
        if (history.length && history[0].url === state.generatedUrl) return;

        history.unshift({
            url:     state.generatedUrl,
            phone:   phone,
            message: state.message.trim().slice(0, 50) || '(no message)',
            time:    new Date().toLocaleTimeString(),
        });

        if (history.length > 5) history.pop();
        localStorage.setItem('wa_history', JSON.stringify(history));
        renderHistory();
    }

    function renderHistory() {
        const $list = $('#waHistoryList').empty();
        if (!history.length) {
            $list.html('<p class="qr-hist-empty">Your generated links appear here</p>');
            return;
        }
        history.forEach((h, idx) => {
            const $item = $(`
                <div class="hist-item" style="flex-direction:column;align-items:flex-start;gap:4px;cursor:default">
                    <div style="display:flex;align-items:center;justify-content:space-between;width:100%;gap:8px">
                        <div>
                            <div class="hist-item-text" style="color:var(--text-primary);font-weight:600">${escHtml(h.phone)}</div>
                            <div class="hist-item-meta">${escHtml(h.message)} · ${h.time}</div>
                        </div>
                        <button class="hist-copy-btn" data-url="${escHtml(h.url)}"
                            style="background:var(--bg-4);border:1px solid var(--border);
                                   border-radius:var(--radius);color:var(--text-2);
                                   font-size:11px;padding:4px 10px;cursor:pointer;
                                   font-family:var(--mono);white-space:nowrap;
                                   transition:all var(--transition)">
                            <i class="bi bi-clipboard"></i> Copy
                        </button>
                    </div>
                </div>
            `);
            $list.append($item);
        });
    }

    $(document).on('click', '.hist-copy-btn', function () {
        const url = $(this).data('url');
        navigator.clipboard.writeText(url)
            .then(() => showToast('Link copied!'))
            .catch(() => fallbackCopy(url));
    });

    $('#waClearHistory').on('click', function () {
        history = [];
        localStorage.removeItem('wa_history');
        renderHistory();
        showToast('History cleared');
    });

    /* ══════════════════════════════
       HELPERS
    ══════════════════════════════ */
    function showToast(msg) {
        const $t = $('#waToast').text(msg).addClass('show');
        setTimeout(() => $t.removeClass('show'), 2600);
    }

    function escHtml(str) {
        return $('<span>').text(String(str)).html();
    }

    function fallbackCopy(text) {
        const $ta = $('<textarea>').val(text).css({ position: 'fixed', opacity: 0 }).appendTo('body');
        $ta[0].select();
        document.execCommand('copy');
        $ta.remove();
        showToast('Copied!');
    }

    /* ══════════════════════════════
       INIT
    ══════════════════════════════ */
    renderHistory();

    // Pre-fill with sample data so QR shows immediately
    $('#waMessage').val('Hi! I\'m interested in your services.');
    state.message = $('#waMessage').val();
    $('#waMsgCharCount').text(state.message.length);

    // Trigger initial generate if phone has a value already
    generate(false);

});