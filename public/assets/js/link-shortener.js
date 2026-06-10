/* ============================================================
   TOOLHUB — link-shortener.js
   Full link shortener: AJAX shorten, QR, history, stats checker
   ============================================================ */

$(document).ready(function () {

    /* ══════════════════════════════
       STATE
    ══════════════════════════════ */
    const state = {
        shortUrl:    '',
        originalUrl: '',
        slug:        '',
        fgColor:     '#000000',
        bgColor:     '#ffffff',
        qrSize:      280,
    };

    let slugCheckTimer  = null;
    let currentShortUrl = '';
    let history         = JSON.parse(localStorage.getItem('ls_history') || '[]');

    const csrfToken = $('meta[name="csrf-token"]').attr('content');

    /* ══════════════════════════════
       URL INPUT
    ══════════════════════════════ */
    $('#lsOriginalUrl').on('input', function () {
        const url = $(this).val().trim();
        if (!url) { $('#lsUrlPreview').hide(); return; }

        try {
            const parsed = new URL(url);
            const domain = parsed.hostname;

            // Show preview
            $('#lsUrlDomain').text(domain);
            $('#lsCharCount').text(url.length);

            // Favicon
            $('#lsFavicon').html(`<img src="https://www.google.com/s2/favicons?domain=${domain}&sz=32" alt="" onerror="this.parentNode.innerHTML='🔗'">`);

            // Compression estimate
            const shortLen = (window.location.origin + '/s/xxxxxx').length;
            const saving   = Math.max(0, Math.round((1 - shortLen / url.length) * 100));
            if (url.length > shortLen) {
                $('#lsCompression').text('~' + saving + '% shorter').show();
            } else {
                $('#lsCompression').hide();
            }

            $('#lsUrlPreview').show();
        } catch {
            $('#lsUrlPreview').hide();
        }
    });

    /* ══════════════════════════════
       PASTE BUTTON
    ══════════════════════════════ */
    $('#lsPasteBtn').on('click', function () {
        navigator.clipboard.readText().then((text) => {
            $('#lsOriginalUrl').val(text).trigger('input');
            showToast('Pasted from clipboard!');
        }).catch(() => {
            showToast('Allow clipboard access to use paste button');
        });
    });

    /* ══════════════════════════════
       SLUG INPUT — live availability check
    ══════════════════════════════ */
    $('#lsSlug').on('input', function () {
        const slug = $(this).val().trim().toLowerCase();

        // Update short URL preview live
        const preview = slug
            ? window.location.origin + '/s/' + slug
            : window.location.origin + '/s/<em>your-alias</em>';
        $('#lsShortUrlPreview').html(preview);

        if (!slug) {
            $('#lsSlugStatus').html('').removeClass('available taken checking');
            return;
        }

        // Validate characters
        if (!/^[a-zA-Z0-9\-_]+$/.test(slug)) {
            $('#lsSlugStatus').html('<i class="bi bi-x-circle-fill" style="color:#c81e1e"></i>').removeClass('available checking').addClass('taken');
            return;
        }

        // Debounced availability check
        clearTimeout(slugCheckTimer);
        $('#lsSlugStatus').html('<i class="bi bi-arrow-repeat"></i>').addClass('checking').removeClass('available taken');

        slugCheckTimer = setTimeout(() => {
            $.get('/api/check-slug', { slug }, (data) => {
                if (data.available) {
                    $('#lsSlugStatus').html('<i class="bi bi-check-circle-fill"></i>').removeClass('checking taken').addClass('available');
                } else {
                    $('#lsSlugStatus').html('<i class="bi bi-x-circle-fill"></i>').removeClass('checking available').addClass('taken');
                }
            }).fail(() => {
                $('#lsSlugStatus').html('').removeClass('checking available taken');
            });
        }, 400);
    });

    /* ══════════════════════════════
       PASSWORD TOGGLE
    ══════════════════════════════ */
    $('#lsPasswordToggle').on('change', function () {
        $('#lsPasswordField').toggle($(this).is(':checked'));
    });

    /* ══════════════════════════════
       COLORS
    ══════════════════════════════ */
    $('#lsFgColor').on('input', function () {
        state.fgColor = $(this).val();
        $('#lsFgHex').text(state.fgColor);
    });
    $('#lsBgColor').on('input', function () {
        state.bgColor = $(this).val();
        $('#lsBgHex').text(state.bgColor);
    });
    $('#lsSwapColors').on('click', function () {
        const tmp = state.fgColor;
        state.fgColor = state.bgColor;
        state.bgColor = tmp;
        $('#lsFgColor').val(state.fgColor); $('#lsFgHex').text(state.fgColor);
        $('#lsBgColor').val(state.bgColor); $('#lsBgHex').text(state.bgColor);
        if (state.shortUrl) renderQR(state.shortUrl);
    });

    $('#lsPalettes').on('click', '.pal', function () {
        $('#lsPalettes .pal').removeClass('active');
        $(this).addClass('active');
        state.fgColor = $(this).data('fg');
        state.bgColor = $(this).data('bg');
        $('#lsFgColor').val(state.fgColor); $('#lsFgHex').text(state.fgColor);
        $('#lsBgColor').val(state.bgColor); $('#lsBgHex').text(state.bgColor);
        if (state.shortUrl) renderQR(state.shortUrl);
    });

    /* ══════════════════════════════
       SHORTEN BUTTON — AJAX POST
    ══════════════════════════════ */
    $('#lsShortenBtn').on('click', function () {
        const url  = $('#lsOriginalUrl').val().trim();
        const slug = $('#lsSlug').val().trim().toLowerCase();

        // Validate URL
        if (!url) { showToast('Please paste a URL first'); return; }
        try { new URL(url); } catch { showToast('Please enter a valid URL (include https://)'); return; }

        // Validate slug if provided
        if (slug && !/^[a-zA-Z0-9\-_]+$/.test(slug)) {
            showToast('Slug can only contain letters, numbers, hyphens');
            return;
        }

        // Check slug status
        if ($('#lsSlugStatus').hasClass('taken')) {
            showToast('That slug is already taken — choose another');
            return;
        }

        // Loading state
        const $btn = $(this);
        $btn.html('<i class="bi bi-hourglass-split"></i> Shortening...').prop('disabled', true);

        const payload = {
            original_url: url,
            slug:         slug || undefined,
            title:        $('#lsTitle').val().trim() || undefined,
            expires_in:   $('#lsExpiry').val() || undefined,
            password:     $('#lsPasswordToggle').is(':checked') ? $('#lsPassword').val() : undefined,
            _token:       csrfToken,
        };

        $.ajax({
            url:         '/api/shorten',
            method:      'POST',
            data:        JSON.stringify(payload),
            contentType: 'application/json',
            success: function (data) {
                if (data.success) {
                    onShortenSuccess(data, url);
                } else {
                    showToast(data.message || 'Something went wrong');
                }
            },
            error: function (xhr) {
                const msg = xhr.responseJSON?.message
                    || Object.values(xhr.responseJSON?.errors || {})[0]?.[0]
                    || 'Error shortening link';
                showToast(msg);
            },
            complete: function () {
                $btn.html('<i class="bi bi-scissors"></i> Shorten Link').prop('disabled', false);
            }
        });
    });

    /* ══════════════════════════════
       ON SHORTEN SUCCESS
    ══════════════════════════════ */
    function onShortenSuccess(data, originalUrl) {
        state.shortUrl    = data.short_url;
        state.originalUrl = originalUrl;
        state.slug        = data.slug;
        currentShortUrl   = data.short_url;

        // Show result card
        $('#lsEmptyState').hide();
        $('#lsResultCard').show();
        $('#lsQrCard').show();
        $('#lsActionButtons').show();

        // Populate result card
        $('#lsResultUrl').text(data.short_url);
        $('#lsOrigDisplay').text(
            originalUrl.length > 80 ? originalUrl.slice(0, 77) + '...' : originalUrl
        );

        // Stats
        const expiry = data.expires_at
            ? new Date(data.expires_at).toLocaleDateString()
            : 'Never';
        const compression = Math.max(0, Math.round((1 - data.short_url.length / originalUrl.length) * 100));

        $('#lsResultSub').text('Created · Slug: ' + data.slug);
        $('#lsStatClicks').text(data.clicks);
        $('#lsStatComp').text(compression > 0 ? compression + '% shorter' : 'Same length');
        $('#lsStatExpiry').text(expiry);
        $('#lsStatPwd').text($('#lsPasswordToggle').is(':checked') ? 'Yes' : 'No');

        // Render QR of the short link
        renderQR(data.short_url);

        // Save to history
        addToHistory(data, originalUrl);

        showToast('Link shortened!');

        // Scroll result into view on mobile
        if (window.innerWidth < 1100) {
            document.getElementById('lsResultCard').scrollIntoView({ behavior: 'smooth', block: 'start' });
        }
    }

    /* ══════════════════════════════
       RENDER QR
    ══════════════════════════════ */
    function renderQR(url) {
        const $container = $('#lsQrRender').empty();

        new QRCode($container[0], {
            text:         url,
            width:        state.qrSize,
            height:       state.qrSize,
            colorDark:    state.fgColor,
            colorLight:   state.bgColor,
            correctLevel: QRCode.CorrectLevel.Q,
        });

        setTimeout(() => {
            $container.find('img').css({ display: 'none', position: 'absolute', pointerEvents: 'none' });
            const cv = $container.find('canvas')[0];
            if (cv) {
                cv.style.display = 'block';
                cv.style.width   = state.qrSize + 'px';
                cv.style.height  = state.qrSize + 'px';
            }
        }, 60);
    }

    /* ══════════════════════════════
       BUILD EXPORT CANVAS
    ══════════════════════════════ */
    function buildExportCanvas(scale) {
        return new Promise((resolve) => {
            if (!state.shortUrl) { resolve(null); return; }
            const size   = state.qrSize * scale;
            const canvas = document.getElementById('lsExportCanvas');
            canvas.width = canvas.height = size;
            const ctx = canvas.getContext('2d');

            const $tmp = $('<div>').css({ position: 'absolute', left: '-9999px', top: '-9999px' }).appendTo('body');
            new QRCode($tmp[0], {
                text:         state.shortUrl,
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
        a.href = dataURL; a.download = filename; a.click();
    }

    /* ══════════════════════════════
       ACTION BUTTONS
    ══════════════════════════════ */
    function copyShortLink() {
        if (!state.shortUrl) return;
        navigator.clipboard.writeText(state.shortUrl)
            .then(() => {
                showToast('Short link copied!');
                // Visual feedback on copy bar btn
                $('#lsCopyShortBtn').addClass('copied').html('<i class="bi bi-check-lg"></i> Copied!');
                setTimeout(() => {
                    $('#lsCopyShortBtn').removeClass('copied').html('<i class="bi bi-clipboard"></i> Copy');
                }, 2000);
            })
            .catch(() => fallbackCopy(state.shortUrl));
    }

    $('#lsCopyShortBtn, #lsCopyBtn2').on('click', copyShortLink);

    $('#lsQrPngBtn').on('click', function () {
        buildExportCanvas(1).then((canvas) => {
            if (!canvas) { showToast('Shorten a link first'); return; }
            triggerDownload(canvas.toDataURL('image/png'), 'ToolHub_ShortLink_QR.png');
            showToast('QR PNG downloaded!');
        });
    });

    $('#lsQrHdBtn').on('click', function () {
        buildExportCanvas(2).then((canvas) => {
            if (!canvas) { showToast('Shorten a link first'); return; }
            triggerDownload(canvas.toDataURL('image/png'), 'ToolHub_ShortLink_QR_HD.png');
            showToast('QR HD downloaded!');
        });
    });

    $('#lsWhatsappBtn').on('click', function () {
        if (!state.shortUrl) return;
        const text = encodeURIComponent('Check this out: ' + state.shortUrl);
        window.open('https://wa.me/?text=' + text, '_blank');
    });

    $('#lsOpenBtn').on('click', function () {
        if (!state.shortUrl) return;
        window.open(state.shortUrl, '_blank');
    });

    $('#lsNewBtn').on('click', function () {
        // Reset form
        $('#lsOriginalUrl').val('');
        $('#lsSlug').val('');
        $('#lsTitle').val('');
        $('#lsExpiry').val('');
        $('#lsPassword').val('');
        $('#lsPasswordToggle').prop('checked', false);
        $('#lsPasswordField').hide();
        $('#lsUrlPreview').hide();
        $('#lsSlugStatus').html('').removeClass('available taken');
        $('#lsShortUrlPreview').html(window.location.origin + '/s/<em>your-alias</em>');
        $('#lsResultCard, #lsQrCard, #lsActionButtons').hide();
        $('#lsEmptyState').show();
        state.shortUrl = '';
        $('#lsOriginalUrl').focus();
    });

    /* ══════════════════════════════
       HISTORY
    ══════════════════════════════ */
    function addToHistory(data, originalUrl) {
        // Avoid duplicate
        if (history.length && history[0].short_url === data.short_url) return;

        history.unshift({
            short_url:    data.short_url,
            slug:         data.slug,
            original_url: originalUrl,
            time:         new Date().toLocaleTimeString(),
        });
        if (history.length > 8) history.pop();
        localStorage.setItem('ls_history', JSON.stringify(history));
        renderHistory();
    }

    function renderHistory() {
        const $list = $('#lsHistoryList').empty();
        if (!history.length) {
            $list.html('<p class="qr-hist-empty">Your shortened links appear here</p>');
            return;
        }
        history.forEach((h) => {
            const origTrunc = h.original_url.length > 50
                ? h.original_url.slice(0, 47) + '...'
                : h.original_url;

            $list.append(`
                <div class="hist-item" style="flex-direction:column;align-items:flex-start;gap:4px;cursor:default">
                    <div style="display:flex;align-items:center;justify-content:space-between;width:100%;gap:8px">
                        <div style="min-width:0;flex:1">
                            <div class="hist-item-text" style="color:#0e9f6e;font-weight:600;font-family:var(--mono);font-size:12px">
                                ${escHtml(h.short_url)}
                            </div>
                            <div class="hist-item-meta">${escHtml(origTrunc)} · ${h.time}</div>
                        </div>
                        <button class="hist-copy-btn"
                            data-url="${escHtml(h.short_url)}"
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
        });
    }

    $(document).on('click', '.hist-copy-btn', function () {
        const url = $(this).data('url');
        navigator.clipboard.writeText(url)
            .then(() => showToast('Link copied!'))
            .catch(() => fallbackCopy(url));
    });

    $('#lsClearHistory').on('click', function () {
        history = [];
        localStorage.removeItem('ls_history');
        renderHistory();
        showToast('History cleared');
    });

    /* ══════════════════════════════
       STATS CHECKER
    ══════════════════════════════ */
    $('#lsCheckStatsBtn').on('click', function () {
        const slug = $('#lsStatsSlug').val().trim();
        if (!slug) { showToast('Enter a slug to check'); return; }

        const $btn = $(this).html('<i class="bi bi-hourglass-split"></i> Checking...').prop('disabled', true);

        $.get('/api/link-stats/' + encodeURIComponent(slug), function (data) {
            const expiry  = data.expires_at ? new Date(data.expires_at).toLocaleDateString() : 'Never';
            const created = new Date(data.created_at).toLocaleDateString();
            const comp    = Math.max(0, Math.round((1 - data.short_url.length / data.original_url.length) * 100));

            $('#lsStatsResult').html(`
                <div style="margin-bottom:10px">
                    <div style="font-family:var(--mono);font-size:12px;color:#0e9f6e;font-weight:600;margin-bottom:4px">${escHtml(data.short_url)}</div>
                    <div style="font-size:11px;color:var(--text-3);word-break:break-all">${escHtml(data.original_url)}</div>
                </div>
                <div class="ls-stats-grid">
                    <div class="ls-stat-item">
                        <div class="ls-stat-item-label">Total Clicks</div>
                        <div class="ls-stat-item-val">${data.clicks.toLocaleString()}</div>
                    </div>
                    <div class="ls-stat-item">
                        <div class="ls-stat-item-label">Created</div>
                        <div class="ls-stat-item-val" style="font-size:13px">${created}</div>
                    </div>
                    <div class="ls-stat-item">
                        <div class="ls-stat-item-label">Expires</div>
                        <div class="ls-stat-item-val" style="font-size:13px">${expiry}</div>
                    </div>
                    <div class="ls-stat-item">
                        <div class="ls-stat-item-label">Compression</div>
                        <div class="ls-stat-item-val" style="font-size:13px">${comp > 0 ? comp + '%' : '—'}</div>
                    </div>
                </div>
            `).show();
        }).fail(function (xhr) {
            if (xhr.status === 404) {
                $('#lsStatsResult').html('<p style="color:#c81e1e;font-size:13px;padding:8px 0"><i class="bi bi-x-circle"></i> No link found with that slug.</p>').show();
            } else {
                showToast('Error fetching stats');
            }
        }).always(function () {
            $btn.html('<i class="bi bi-search"></i> Check Stats').prop('disabled', false);
        });
    });

    // Allow Enter key on stats input
    $('#lsStatsSlug').on('keydown', function (e) {
        if (e.key === 'Enter') $('#lsCheckStatsBtn').trigger('click');
    });

    // Allow Enter key on main URL input
    $('#lsOriginalUrl').on('keydown', function (e) {
        if (e.key === 'Enter') $('#lsShortenBtn').trigger('click');
    });

    /* ══════════════════════════════
       HELPERS
    ══════════════════════════════ */
    function showToast(msg) {
        const $t = $('#lsToast').text(msg).addClass('show');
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
    $('#lsOriginalUrl').focus();

});