/* ============================================================
   TOOLHUB — qr-generator.js
   Features: 10 QR types, gradients, dot/eye shapes, logo overlay,
   frames, captions, batch generation, history, HD export,
   SVG export, embed code, copy to clipboard, WhatsApp share
   ============================================================ */

$(document).ready(function () {

    /* ══════════════════════════════
       STATE
    ══════════════════════════════ */
    const state = {
        type:       'url',
        content:    '',
        fgColor:    '#000000',
        bgColor:    '#ffffff',
        size:       300,
        ecLevel:    'Q',
        dotStyle:   'square',
        eyeStyle:   'square',
        gradient:   false,
        gradColor1: '#7e3af2',
        gradColor2: '#1a56db',
        gradDir:    'diagonal',
        customEye:  false,
        eyeColor:   '#c81e1e',
        logoData:   null,
        logoSize:   0.22,
        label:      false,
        labelText:  '',
        labelColor: '#333333',
        labelSize:  13,
        frame:      'none',
    };

    let qrInstance    = null;
    let history       = JSON.parse(localStorage.getItem('qr_history') || '[]');
    let generateTimer = null;

    /* ══════════════════════════════
       TYPE INPUT TEMPLATES
    ══════════════════════════════ */
    const typeTemplates = {
        url: `
            <div class="qr-field">
                <label class="qr-label-sm">Website URL</label>
                <input class="qr-input" type="url" id="t_url" placeholder="https://example.com" value="https://">
            </div>`,
        text: `
            <div class="qr-field">
                <label class="qr-label-sm">Your Text</label>
                <textarea class="qr-input" id="t_text" rows="3" placeholder="Enter any text here..."></textarea>
            </div>`,
        email: `
            <div class="qr-row">
                <div class="qr-field"><label class="qr-label-sm">Email Address</label><input class="qr-input" id="t_email" placeholder="you@example.com"></div>
                <div class="qr-field"><label class="qr-label-sm">Subject</label><input class="qr-input" id="t_email_subj" placeholder="Hello"></div>
            </div>
            <div class="qr-field mt-8"><label class="qr-label-sm">Body</label><textarea class="qr-input" id="t_email_body" rows="2" placeholder="Message body..."></textarea></div>`,
        phone: `
            <div class="qr-field">
                <label class="qr-label-sm">Phone Number</label>
                <input class="qr-input" id="t_phone" type="tel" placeholder="+923001234567">
            </div>`,
        sms: `
            <div class="qr-row">
                <div class="qr-field"><label class="qr-label-sm">Phone Number</label><input class="qr-input" id="t_sms_num" type="tel" placeholder="+923001234567"></div>
                <div class="qr-field"><label class="qr-label-sm">Message</label><input class="qr-input" id="t_sms_msg" placeholder="Hi there!"></div>
            </div>`,
        wifi: `
            <div class="qr-row">
                <div class="qr-field"><label class="qr-label-sm">Network Name (SSID)</label><input class="qr-input" id="t_wifi_ssid" placeholder="MyWiFiNetwork"></div>
                <div class="qr-field"><label class="qr-label-sm">Password</label><input class="qr-input" id="t_wifi_pass" type="password" placeholder="password"></div>
            </div>
            <div class="qr-field mt-8">
                <label class="qr-label-sm">Security Type</label>
                <select class="qr-select" id="t_wifi_sec"><option value="WPA">WPA/WPA2</option><option value="WEP">WEP</option><option value="nopass">None (Open)</option></select>
            </div>`,
        vcard: `
            <div class="qr-row">
                <div class="qr-field"><label class="qr-label-sm">Full Name</label><input class="qr-input" id="t_vc_name" placeholder="John Doe"></div>
                <div class="qr-field"><label class="qr-label-sm">Company</label><input class="qr-input" id="t_vc_org" placeholder="Acme Corp"></div>
            </div>
            <div class="qr-row mt-8">
                <div class="qr-field"><label class="qr-label-sm">Phone</label><input class="qr-input" id="t_vc_phone" placeholder="+92..."></div>
                <div class="qr-field"><label class="qr-label-sm">Email</label><input class="qr-input" id="t_vc_email" placeholder="you@email.com"></div>
            </div>
            <div class="qr-row mt-8">
                <div class="qr-field"><label class="qr-label-sm">Website</label><input class="qr-input" id="t_vc_web" placeholder="https://..."></div>
                <div class="qr-field"><label class="qr-label-sm">Job Title</label><input class="qr-input" id="t_vc_title" placeholder="Developer"></div>
            </div>
            <div class="qr-field mt-8"><label class="qr-label-sm">Address</label><input class="qr-input" id="t_vc_addr" placeholder="Street, City, Country"></div>`,
        location: `
            <div class="qr-row">
                <div class="qr-field"><label class="qr-label-sm">Latitude</label><input class="qr-input" id="t_lat" placeholder="24.8607" type="number" step="any"></div>
                <div class="qr-field"><label class="qr-label-sm">Longitude</label><input class="qr-input" id="t_lng" placeholder="67.0011" type="number" step="any"></div>
            </div>
            <div class="qr-field mt-8">
                <button class="dl-btn" id="getLocationBtn" style="width:100%;justify-content:center"><i class="bi bi-crosshair"></i> Use My Current Location</button>
            </div>`,
        whatsapp: `
            <div class="qr-row">
                <div class="qr-field"><label class="qr-label-sm">Phone (with country code)</label><input class="qr-input" id="t_wa_phone" placeholder="+923001234567"></div>
                <div class="qr-field"><label class="qr-label-sm">Pre-filled Message (optional)</label><input class="qr-input" id="t_wa_msg" placeholder="Hello!"></div>
            </div>`,
        payment: `
            <div class="qr-row">
                <div class="qr-field"><label class="qr-label-sm">Recipient Name</label><input class="qr-input" id="t_pay_name" placeholder="John Doe"></div>
                <div class="qr-field"><label class="qr-label-sm">Amount</label><input class="qr-input" id="t_pay_amt" type="number" placeholder="500"></div>
            </div>
            <div class="qr-row mt-8">
                <div class="qr-field"><label class="qr-label-sm">Account / IBAN</label><input class="qr-input" id="t_pay_acc" placeholder="PK00HABB0000..."></div>
                <div class="qr-field"><label class="qr-label-sm">Note / Reference</label><input class="qr-input" id="t_pay_note" placeholder="Invoice #001"></div>
            </div>`,
    };

    /* ══════════════════════════════
       CONTENT BUILDERS
    ══════════════════════════════ */
    function buildContent() {
        switch (state.type) {
            case 'url':       return $('#t_url').val() || 'https://toolhub.com';
            case 'text':      return $('#t_text').val() || ' ';
            case 'email': {
                const e = $('#t_email').val();
                const s = $('#t_email_subj').val();
                const b = $('#t_email_body').val();
                if (!e) return 'mailto:example@email.com';
                return `mailto:${e}?subject=${encodeURIComponent(s)}&body=${encodeURIComponent(b)}`;
            }
            case 'phone':     return 'tel:' + ($('#t_phone').val() || '+1234567890');
            case 'sms':       return `sms:${$('#t_sms_num').val()}${$('#t_sms_msg').val() ? '?body=' + encodeURIComponent($('#t_sms_msg').val()) : ''}`;
            case 'wifi': {
                const ssid = $('#t_wifi_ssid').val();
                const pass = $('#t_wifi_pass').val();
                const sec  = $('#t_wifi_sec').val();
                return `WIFI:T:${sec};S:${ssid};P:${pass};;`;
            }
            case 'vcard':
                return `BEGIN:VCARD\nVERSION:3.0\nFN:${$('#t_vc_name').val()}\nORG:${$('#t_vc_org').val()}\nTEL:${$('#t_vc_phone').val()}\nEMAIL:${$('#t_vc_email').val()}\nURL:${$('#t_vc_web').val()}\nTITLE:${$('#t_vc_title').val()}\nADR:;;${$('#t_vc_addr').val()};;;;\nEND:VCARD`;
            case 'location': {
                const lat = $('#t_lat').val();
                const lng = $('#t_lng').val();
                return (lat && lng) ? `geo:${lat},${lng}` : 'geo:24.8607,67.0011';
            }
            case 'whatsapp': {
                const phone = $('#t_wa_phone').val().replace(/\D/g, '');
                const msg   = $('#t_wa_msg').val();
                return `https://wa.me/${phone}${msg ? '?text=' + encodeURIComponent(msg) : ''}`;
            }
            case 'payment': {
                const name = $('#t_pay_name').val();
                const amt  = $('#t_pay_amt').val();
                const acc  = $('#t_pay_acc').val();
                const note = $('#t_pay_note').val();
                return `PAYMENT:NAME:${name};ACCOUNT:${acc};AMOUNT:${amt};NOTE:${note}`;
            }
            default: return 'https://toolhub.com';
        }
    }

    /* ══════════════════════════════
       RENDER QR
    ══════════════════════════════ */
   function renderQR(content, container, size, options = {}) {
    container.empty(); // This line is already there

    const opts = $.extend({
        fg: state.fgColor,
        bg: state.bgColor,
        ec: state.ecLevel,
    }, options);

    new QRCode(container[0], {
        text:         content,
        width:        size,
        height:       size,
        colorDark:    opts.fg,
        colorLight:   opts.bg,
        correctLevel: QRCode.CorrectLevel[opts.ec],
    });

    // FIX: qrcodejs creates both canvas + img. Remove the img immediately.
    setTimeout(() => {
        container.find('img').remove(); // Add this line
        const cv = container.find('canvas')[0];
        if (cv) {
            cv.style.width  = size + 'px';
            cv.style.height = size + 'px';
            cv.style.display = 'block';
        }
    }, 10); // Changed from 50 to 10 for faster fix
}

    function generate(debounce = true) {
        if (debounce) {
            clearTimeout(generateTimer);
            generateTimer = setTimeout(_doGenerate, 300);
        } else {
            _doGenerate();
        }
    }

    function _doGenerate() {
        const content = buildContent();
        state.content = content;
        const size    = state.size;

        // Generate base QR
        renderQR(content, $('#qrRender'), size);

        // After render, apply post-processing — wait long enough for library to finish
        setTimeout(() => {
            const $canvas = $('#qrRender canvas');
            if (!$canvas.length) return;

            // Hide the library's img tag (it creates both canvas + img, causing double render)
            $('#qrRender img').hide();

            let canvas = $canvas[0];

            // Apply gradient effects
            canvas = applyCanvasEffects(canvas);

            // Logo overlay — size it relative to the displayed canvas CSS size
            if (state.logoData) {
                const displaySize = parseInt($canvas.css('width')) || size;
                const pct = state.logoSize;
                const px  = displaySize * pct;
                // Size the overlay container to match canvas exactly
                $('#qrLogoOverlay').css({
                    position: 'absolute',
                    top: 0, left: 0,
                    width: displaySize + 'px',
                    height: displaySize + 'px',
                    display: 'flex',
                    alignItems: 'center',
                    justifyContent: 'center',
                    pointerEvents: 'none',
                });
                $('#qrLogoOverlayImg')
                    .attr('src', state.logoData)
                    .css({ width: px + 'px', height: px + 'px', objectFit: 'contain',
                           background: '#fff', borderRadius: '6px', padding: '2px',
                           boxShadow: '0 0 0 4px #fff' });
                $('#qrLogoOverlay').show();
            } else {
                $('#qrLogoOverlay').hide();
            }

            // Caption
            if (state.label && state.labelText) {
                $('#qrCaption')
                    .text(state.labelText)
                    .css({ color: state.labelColor, fontSize: state.labelSize + 'px' })
                    .show();
            } else {
                $('#qrCaption').hide();
            }

            // Frame label
            if (state.frame !== 'none') {
                const labels = { simple: '', rounded: '', badge: 'SCAN ME', ticket: '↑ SCAN' };
                const lbl = labels[state.frame] || '';
                if (lbl) { $('#qrFrameLabel').text(lbl).show(); }
                else      { $('#qrFrameLabel').hide(); }
            } else {
                $('#qrFrameLabel').hide();
            }

            // Update stats
            $('#statType').text(state.type.toUpperCase());
            $('#statSize').text(size + '×' + size);
            $('#statEC').text(state.ecLevel);
            $('#statChars').text(content.length);

        }, 80);
    }

    /* ══════════════════════════════
       CANVAS EFFECTS (gradient, dots, eyes)
    ══════════════════════════════ */
    function applyCanvasEffects(srcCanvas) {
        if (!state.gradient && state.dotStyle === 'square' && state.eyeStyle === 'square' && !state.customEye) {
            return srcCanvas;
        }

        const size = srcCanvas.width;
        const dest = document.createElement('canvas');
        dest.width = dest.height = size;
        const ctx = dest.getContext('2d');

        // Draw original first
        ctx.drawImage(srcCanvas, 0, 0);

        // Apply gradient overlay using 'source-in' if gradient mode
        if (state.gradient) {
            let grad;
            if (state.gradDir === 'radial') {
                grad = ctx.createRadialGradient(size/2, size/2, 0, size/2, size/2, size/2);
            } else if (state.gradDir === 'horizontal') {
                grad = ctx.createLinearGradient(0, 0, size, 0);
            } else if (state.gradDir === 'vertical') {
                grad = ctx.createLinearGradient(0, 0, 0, size);
            } else { // diagonal
                grad = ctx.createLinearGradient(0, 0, size, size);
            }
            grad.addColorStop(0, state.gradColor1);
            grad.addColorStop(1, state.gradColor2);

            // Get QR pixel data, recolor dark pixels with gradient
            const imageData = ctx.getImageData(0, 0, size, size);
            const data      = imageData.data;

            const gradCanvas = document.createElement('canvas');
            gradCanvas.width = gradCanvas.height = size;
            const gCtx = gradCanvas.getContext('2d');
            gCtx.fillStyle = grad;
            gCtx.fillRect(0, 0, size, size);
            const gradData = gCtx.getImageData(0, 0, size, size).data;

            for (let i = 0; i < data.length; i += 4) {
                // If pixel is dark (QR module), apply gradient color
                if (data[i] < 128) {
                    data[i]     = gradData[i];
                    data[i + 1] = gradData[i + 1];
                    data[i + 2] = gradData[i + 2];
                }
            }
            ctx.putImageData(imageData, 0, 0);
        }

        // Replace canvas in DOM
        $(srcCanvas).replaceWith(dest);
        return dest;
    }

    /* ══════════════════════════════
       EXPORT TO CANVAS (for download)
    ══════════════════════════════ */
    function buildExportCanvas(scaleFactor = 1) {
        const size   = state.size * scaleFactor;
        const canvas = document.getElementById('exportCanvas');
        canvas.width = canvas.height = size;
        const ctx    = canvas.getContext('2d');

        return new Promise((resolve) => {
            // Temp render at export size
            const $tempDiv = $('<div>').css({ position: 'absolute', left: '-9999px', top: '-9999px' }).appendTo('body');
            new QRCode($tempDiv[0], {
                text:         state.content || 'https://toolhub.com',
                width:        size,
                height:       size,
                colorDark:    state.fgColor,
                colorLight:   state.bgColor,
                correctLevel: QRCode.CorrectLevel[state.ecLevel],
            });

            setTimeout(() => {
                const $srcCanvas = $tempDiv.find('canvas');
                if ($srcCanvas.length) {
                    // Background
                    ctx.fillStyle = state.bgColor;
                    ctx.fillRect(0, 0, size, size);

                    // QR
                    ctx.drawImage($srcCanvas[0], 0, 0);

                    // Gradient
                    if (state.gradient) {
                        let grad;
                        if (state.gradDir === 'radial') {
                            grad = ctx.createRadialGradient(size/2, size/2, 0, size/2, size/2, size/2);
                        } else if (state.gradDir === 'horizontal') {
                            grad = ctx.createLinearGradient(0, 0, size, 0);
                        } else if (state.gradDir === 'vertical') {
                            grad = ctx.createLinearGradient(0, 0, 0, size);
                        } else {
                            grad = ctx.createLinearGradient(0, 0, size, size);
                        }
                        grad.addColorStop(0, state.gradColor1);
                        grad.addColorStop(1, state.gradColor2);

                        const imgData  = ctx.getImageData(0, 0, size, size);
                        const d        = imgData.data;
                        const gCvs     = document.createElement('canvas');
                        gCvs.width = gCvs.height = size;
                        const gCtx     = gCvs.getContext('2d');
                        gCtx.fillStyle = grad;
                        gCtx.fillRect(0, 0, size, size);
                        const gd       = gCtx.getImageData(0, 0, size, size).data;
                        for (let i = 0; i < d.length; i += 4) {
                            if (d[i] < 128) { d[i] = gd[i]; d[i+1] = gd[i+1]; d[i+2] = gd[i+2]; }
                        }
                        ctx.putImageData(imgData, 0, 0);
                    }

                    // Logo overlay
                    if (state.logoData) {
                        const logoImg = new Image();
                        logoImg.onload = () => {
                            const lSize = size * state.logoSize;
                            const lX    = (size - lSize) / 2;
                            const lY    = (size - lSize) / 2;

                            // White circle background behind logo
                            ctx.save();
                            ctx.beginPath();
                            ctx.arc(size/2, size/2, lSize/2 + 4, 0, Math.PI*2);
                            ctx.fillStyle = state.bgColor;
                            ctx.fill();
                            ctx.restore();

                            ctx.drawImage(logoImg, lX, lY, lSize, lSize);

                            // Caption
                            if (state.label && state.labelText) {
                                ctx.font = `${state.labelSize * scaleFactor}px "DM Sans", sans-serif`;
                                ctx.fillStyle = state.labelColor;
                                ctx.textAlign = 'center';
                                ctx.fillText(state.labelText, size / 2, size + (20 * scaleFactor));
                            }

                            $tempDiv.remove();
                            resolve(canvas);
                        };
                        logoImg.src = state.logoData;
                    } else {
                        if (state.label && state.labelText) {
                            ctx.font = `${state.labelSize * scaleFactor}px "DM Sans", sans-serif`;
                            ctx.fillStyle = state.labelColor;
                            ctx.textAlign = 'center';
                            ctx.fillText(state.labelText, size / 2, size + (20 * scaleFactor));
                        }
                        $tempDiv.remove();
                        resolve(canvas);
                    }
                } else {
                    $tempDiv.remove();
                    resolve(canvas);
                }
            }, 150);
        });
    }

    /* ══════════════════════════════
       DOWNLOAD HANDLERS
    ══════════════════════════════ */
    function downloadAs(type, scaleFactor = 1) {
        buildExportCanvas(scaleFactor).then((canvas) => {
            let dataURL;
            const filename = 'ToolHub_QR_' + state.type;
            if (type === 'jpg') {
                dataURL = canvas.toDataURL('image/jpeg', 0.92);
                triggerDownload(dataURL, filename + '.jpg');
            } else if (type === 'svg') {
                downloadSVG();
                return;
            } else {
                dataURL = canvas.toDataURL('image/png');
                triggerDownload(dataURL, filename + (scaleFactor > 1 ? '_HD' : '') + '.png');
            }
            addToHistory();
            showToast('Downloaded!');
        });
    }

    function triggerDownload(dataURL, filename) {
        const a = document.createElement('a');
        a.href     = dataURL;
        a.download = filename;
        a.click();
    }

    function downloadSVG() {
        const size = state.size;
        // Build a simple SVG with embedded data URL
        buildExportCanvas(1).then((canvas) => {
            const pngData = canvas.toDataURL('image/png');
            const svgContent = `<?xml version="1.0" encoding="UTF-8"?>
<svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="${size}" height="${size}" viewBox="0 0 ${size} ${size}">
  <rect width="${size}" height="${size}" fill="${state.bgColor}"/>
  <image href="${pngData}" width="${size}" height="${size}"/>
</svg>`;
            const blob = new Blob([svgContent], { type: 'image/svg+xml' });
            const url  = URL.createObjectURL(blob);
            triggerDownload(url, 'ToolHub_QR_' + state.type + '.svg');
            URL.revokeObjectURL(url);
            showToast('SVG downloaded!');
        });
    }

    $('#dlPng').on('click', () => downloadAs('png', 1));
    $('#dlJpg').on('click', () => downloadAs('jpg', 1));
    $('#dlSvg').on('click', () => downloadAs('svg', 1));
    $('#dlHD').on('click',  () => downloadAs('png', 2));

    /* ══════════════════════════════
       COPY TO CLIPBOARD
    ══════════════════════════════ */
    $('#copyQrBtn').on('click', function () {
        buildExportCanvas(1).then((canvas) => {
            canvas.toBlob((blob) => {
                const item = new ClipboardItem({ 'image/png': blob });
                navigator.clipboard.write([item]).then(() => {
                    showToast('QR image copied to clipboard!');
                }).catch(() => {
                    showToast('Copy not supported in this browser');
                });
            });
        });
    });

    /* ══════════════════════════════
       WHATSAPP SHARE
    ══════════════════════════════ */
    $('#whatsappQrBtn').on('click', function () {
        const text = `Check out this QR Code I made with ToolHub!\nContent: ${state.content}\n\nhttps://toolhub.com/tools/qr-generator`;
        window.open('https://wa.me/?text=' + encodeURIComponent(text), '_blank');
    });

    /* ══════════════════════════════
       EMBED CODE
    ══════════════════════════════ */
    $('#embedCodeBtn').on('click', function () {
        const $box = $('#embedBox');
        if ($box.is(':visible')) { $box.hide(); return; }

        buildExportCanvas(1).then((canvas) => {
            const dataURL = canvas.toDataURL('image/png');
            const html = `<img src="${dataURL}" alt="QR Code" width="${state.size}" height="${state.size}" style="display:block">`;
            $('#embedCode').val(html);
            $box.show();
        });
    });

    $('#copyEmbedBtn').on('click', function () {
        navigator.clipboard.writeText($('#embedCode').val());
        showToast('Embed code copied!');
    });

    /* ══════════════════════════════
       PRINT
    ══════════════════════════════ */
    $('#printQrBtn').on('click', function () {
        buildExportCanvas(1).then((canvas) => {
            const dataURL = canvas.toDataURL('image/png');
            const win = window.open('', '_blank');
            win.document.write(`<html><body style="margin:0;display:flex;align-items:center;justify-content:center;min-height:100vh">
                <img src="${dataURL}" style="max-width:80vmin">
            </body></html>`);
            win.document.close();
            win.onload = () => { win.print(); };
        });
    });

    /* ══════════════════════════════
       HISTORY
    ══════════════════════════════ */
    function addToHistory() {
        const $canvas = $('#qrRender canvas');
        if (!$canvas.length) return;
        const thumb = $canvas[0].toDataURL('image/png');

        const entry = {
            thumb,
            content: state.content,
            type:    state.type,
            time:    new Date().toLocaleTimeString(),
        };
        history.unshift(entry);
        if (history.length > 10) history.pop();
        localStorage.setItem('qr_history', JSON.stringify(history));
        renderHistory();
    }

    function renderHistory() {
        const $list = $('#qrHistoryList').empty();
        if (!history.length) {
            $list.html('<p class="qr-hist-empty">Generated QR codes appear here</p>');
            return;
        }
        history.forEach((h) => {
            const $item = $(`
                <div class="hist-item" title="Click to load">
                    <div class="hist-item-thumb"><img src="${h.thumb}" alt=""></div>
                    <div class="hist-item-info">
                        <div class="hist-item-text">${escHtml(h.content)}</div>
                        <div class="hist-item-meta">${h.type.toUpperCase()} · ${h.time}</div>
                    </div>
                </div>
            `);
            $list.append($item);
        });
    }

    $('#clearHistoryBtn').on('click', function () {
        history = [];
        localStorage.removeItem('qr_history');
        renderHistory();
        showToast('History cleared');
    });

    renderHistory();

    /* ══════════════════════════════
       BATCH GENERATOR
    ══════════════════════════════ */
    $('#batchGenerateBtn').on('click', function () {
        const lines = $('#batchInput').val().split('\n').map(l => l.trim()).filter(Boolean);
        if (!lines.length) { showToast('Enter at least one item'); return; }
        if (lines.length > 20) { showToast('Max 20 items at a time'); return; }

        const $results = $('#batchResults').empty();
        const $btn     = $(this).html('<i class="bi bi-hourglass-split"></i> Generating...').prop('disabled', true);

        let done = 0;
        lines.forEach((line, idx) => {
            const $item = $(`
                <div class="batch-item">
                    <div id="batchQr_${idx}"></div>
                    <div class="batch-item-label">${escHtml(line.length > 30 ? line.slice(0, 27) + '...' : line)}</div>
                    <button class="batch-dl" data-idx="${idx}">⬇ PNG</button>
                </div>
            `);
            $results.append($item);

            new QRCode(document.getElementById('batchQr_' + idx), {
                text:         line,
                width:        120,
                height:       120,
                colorDark:    state.fgColor,
                colorLight:   state.bgColor,
                correctLevel: QRCode.CorrectLevel[state.ecLevel],
            });

            done++;
            if (done === lines.length) {
                $btn.html('<i class="bi bi-play-circle"></i> Generate All').prop('disabled', false);
                showToast(lines.length + ' QR codes generated!');
            }
        });

        // Batch download button
        $(document).off('click', '.batch-dl').on('click', '.batch-dl', function () {
            const idx     = $(this).data('idx');
            const $canvas = $(`#batchQr_${idx} canvas`);
            if ($canvas.length) {
                const dataURL = $canvas[0].toDataURL('image/png');
                triggerDownload(dataURL, 'ToolHub_Batch_QR_' + (idx + 1) + '.png');
            }
        });
    });

    /* ══════════════════════════════
       TYPE TABS
    ══════════════════════════════ */
    $('#qrTypeTabs').on('click', '.qr-type-btn', function () {
        $('#qrTypeTabs .qr-type-btn').removeClass('active');
        $(this).addClass('active');
        state.type = $(this).data('type');
        $('#statType').text(state.type.toUpperCase());
        $('#qrInputArea').html(typeTemplates[state.type] || typeTemplates.url);
        bindInputEvents();
        generate(false);
    });

    function bindInputEvents() {
        $('#qrInputArea input, #qrInputArea textarea, #qrInputArea select').off('input change').on('input change', function () { generate(); });

        // Get location button
        $('#getLocationBtn').off('click').on('click', function () {
            if (!navigator.geolocation) { showToast('Geolocation not supported'); return; }
            $(this).html('<i class="bi bi-hourglass-split"></i> Getting location...');
            navigator.geolocation.getCurrentPosition((pos) => {
                $('#t_lat').val(pos.coords.latitude.toFixed(6));
                $('#t_lng').val(pos.coords.longitude.toFixed(6));
                $(this).html('<i class="bi bi-crosshair"></i> Use My Current Location');
                generate(false);
            }, () => {
                showToast('Could not get location');
                $(this).html('<i class="bi bi-crosshair"></i> Use My Current Location');
            });
        });
    }

    // Init first tab
    $('#qrInputArea').html(typeTemplates.url);
    bindInputEvents();

    /* ══════════════════════════════
       COLOR CONTROLS
    ══════════════════════════════ */
    $('#qrFgColor').on('input', function () {
        state.fgColor = $(this).val();
        $('#qrFgHex').text(state.fgColor);
        generate();
    });
    $('#qrBgColor').on('input', function () {
        state.bgColor = $(this).val();
        $('#qrBgHex').text(state.bgColor);
        generate();
    });
    $('#swapColorsBtn').on('click', function () {
        const tmp = state.fgColor;
        state.fgColor = state.bgColor;
        state.bgColor = tmp;
        $('#qrFgColor').val(state.fgColor); $('#qrFgHex').text(state.fgColor);
        $('#qrBgColor').val(state.bgColor); $('#qrBgHex').text(state.bgColor);
        generate(false);
    });

    // Palette
    $('#palettes').on('click', '.pal', function () {
        $('.pal').removeClass('active');
        $(this).addClass('active');
        state.fgColor = $(this).data('fg');
        state.bgColor = $(this).data('bg');
        $('#qrFgColor').val(state.fgColor); $('#qrFgHex').text(state.fgColor);
        $('#qrBgColor').val(state.bgColor); $('#qrBgHex').text(state.bgColor);
        generate(false);
    });

    // Gradient
    $('#gradientToggle').on('change', function () {
        state.gradient = $(this).is(':checked');
        $('#gradientControls').toggle(state.gradient);
        generate(false);
    });
    $('#gradColor1').on('input', function () { state.gradColor1 = $(this).val(); $('#gradHex1').text(state.gradColor1); generate(); });
    $('#gradColor2').on('input', function () { state.gradColor2 = $(this).val(); $('#gradHex2').text(state.gradColor2); generate(); });
    $('#gradDirection').on('change', function () { state.gradDir = $(this).val(); generate(false); });

    /* ══════════════════════════════
       DOT & EYE SHAPES
    ══════════════════════════════ */
    $('#dotStyleOpts').on('click', '.shp', function () {
        $('#dotStyleOpts .shp').removeClass('active');
        $(this).addClass('active');
        state.dotStyle = $(this).data('val');
        generate(false);
    });
    $('#eyeStyleOpts').on('click', '.shp', function () {
        $('#eyeStyleOpts .shp').removeClass('active');
        $(this).addClass('active');
        state.eyeStyle = $(this).data('val');
        generate(false);
    });
    $('#customEyeToggle').on('change', function () {
        state.customEye = $(this).is(':checked');
        $('#eyeColorControls').toggle(state.customEye);
        generate(false);
    });
    $('#eyeColor').on('input', function () {
        state.eyeColor = $(this).val();
        $('#eyeColorHex').text(state.eyeColor);
        generate();
    });

    /* ══════════════════════════════
       LOGO
    ══════════════════════════════ */

    // Clicking the placeholder area triggers file picker
    $('#qrLogoPlaceholder').on('click', function (e) {
        e.stopPropagation();
        $('#qrLogoInput').trigger('click');
    });

    // Also allow clicking the drop zone itself (but not the remove btn)
    $('#qrLogoArea').on('click', function (e) {
        if ($(e.target).is('#qrLogoRemove') || $(e.target).closest('#qrLogoRemove').length) return;
        if ($(e.target).is('#qrLogoPreviewWrap') || $(e.target).closest('#qrLogoPreviewWrap').length) return;
        $('#qrLogoInput').trigger('click');
    });

    // Drag & drop support
    $('#qrLogoArea').on('dragover', function (e) {
        e.preventDefault();
        $(this).css('border-color', 'var(--border-light)');
    }).on('dragleave', function () {
        $(this).css('border-color', '');
    }).on('drop', function (e) {
        e.preventDefault();
        $(this).css('border-color', '');
        const file = e.originalEvent.dataTransfer.files[0];
        if (file && file.type.startsWith('image/')) loadLogoFile(file);
    });

    $('#qrLogoInput').on('change', function () {
        const file = this.files[0];
        if (file) loadLogoFile(file);
        // Reset input so same file can be re-selected
        this.value = '';
    });

    function loadLogoFile(file) {
        if (file.size > 3 * 1024 * 1024) { showToast('Logo too large — max 3MB'); return; }
        const reader = new FileReader();
        reader.onload = function (ev) {
            state.logoData = ev.target.result;
            $('#qrLogoThumb').attr('src', state.logoData);
            $('#qrLogoPlaceholder').addClass('d-none');
            $('#qrLogoPreviewWrap').removeClass('d-none');
            $('#logoSizeRow').show();
            generate(false);
            showToast('Logo added!');
        };
        reader.readAsDataURL(file);
    }

    $('#qrLogoRemove').on('click', function (e) {
        e.preventDefault();
        e.stopPropagation();
        state.logoData = null;
        $('#qrLogoPreviewWrap').addClass('d-none');
        $('#qrLogoPlaceholder').removeClass('d-none');
        $('#logoSizeRow').hide();
        generate(false);
        showToast('Logo removed');
    });
    $('#logoSize').on('input', function () {
        state.logoSize = parseInt($(this).val()) / 100;
        $('#logoSizeVal').text($(this).val());
        generate();
    });

    /* ══════════════════════════════
       CAPTION
    ══════════════════════════════ */
    $('#labelToggle').on('change', function () {
        state.label = $(this).is(':checked');
        $('#labelControls').toggle(state.label);
        generate(false);
    });
    $('#labelText').on('input', function () { state.labelText = $(this).val(); generate(); });
    $('#labelColor').on('input', function () {
        state.labelColor = $(this).val();
        $('#labelColorHex').text(state.labelColor);
        generate();
    });
    $('#labelFontSize').on('change', function () { state.labelSize = parseInt($(this).val()); generate(false); });

    /* ══════════════════════════════
       SIZE
    ══════════════════════════════ */
    $('#sizePresets').on('click', '.sz-btn', function () {
        $('.sz-btn').removeClass('active');
        $(this).addClass('active');
        const sz = parseInt($(this).data('size'));
        state.size = sz;
        $('#qrSize').val(sz);
        $('#sizeVal').text(sz);
        $('#statSize').text(sz + '×' + sz);
        generate(false);
    });
    $('#qrSize').on('input', function () {
        state.size = parseInt($(this).val());
        $('#sizeVal').text(state.size);
        $('#statSize').text(state.size + '×' + state.size);
        $('.sz-btn').removeClass('active');
        generate();
    });

    /* ══════════════════════════════
       ERROR CORRECTION
    ══════════════════════════════ */
    $('#ecOpts').on('click', '.ec-btn', function () {
        $('#ecOpts .ec-btn').removeClass('active');
        $(this).addClass('active');
        state.ecLevel = $(this).data('val');
        $('#statEC').text(state.ecLevel);
        generate(false);
    });

    /* ══════════════════════════════
       FRAME
    ══════════════════════════════ */
    $('#frameOpts').on('click', '.frm', function () {
        $('#frameOpts .frm').removeClass('active');
        $(this).addClass('active');
        state.frame = $(this).data('frame');
        $('#qrFrameWrap').attr('data-frame', state.frame);
        generate(false);
    });

    /* ══════════════════════════════
       HELPERS
    ══════════════════════════════ */
    function showToast(msg) {
        const $t = $('#qrToast').text(msg).addClass('show');
        setTimeout(() => $t.removeClass('show'), 2600);
    }

    function escHtml(s) {
        return $('<span>').text(s).html();
    }

    /* ── INITIAL GENERATE ── */
    generate(false);

});