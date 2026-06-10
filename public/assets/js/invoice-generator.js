/* ============================================================
   TOOLHUB — invoice-generator.js
   Full client-side invoice: live preview, PDF, share
   ============================================================ */

$(document).ready(function () {

    /* ─── STATE ─── */
    let logoDataURL   = null;
    let accentColor   = '#111111';
    let currentTheme  = 'classic';
    let currencySymbol = 'Rs.';
    let itemCount     = 0;

    /* ─── INIT ─── */
    setDefaultDates();
    addItem(); // one row to start
    addItem();
    updatePreview();

    /* ─────────────────────────────────────────
       LOGO UPLOAD
    ───────────────────────────────────────── */
    $('#logoUploadArea').on('click', function (e) {
        if (!$(e.target).is('#logoRemoveBtn, #logoRemoveBtn *')) {
            $('#logoInput').trigger('click');
        }
    });

    $('#logoInput').on('change', function () {
        const file = this.files[0];
        if (!file) return;
        if (file.size > 2 * 1024 * 1024) { showToast('Logo too large — max 2MB'); return; }

        const reader = new FileReader();
        reader.onload = function (e) {
            logoDataURL = e.target.result;
            $('#logoPreviewImg').attr('src', logoDataURL);
            $('#logoPlaceholder').addClass('d-none');
            $('#logoPreviewWrap').removeClass('d-none');
            updatePreview();
        };
        reader.readAsDataURL(file);
    });

    $('#logoRemoveBtn').on('click', function (e) {
        e.stopPropagation();
        logoDataURL = null;
        $('#logoInput').val('');
        $('#logoPreviewWrap').addClass('d-none');
        $('#logoPlaceholder').removeClass('d-none');
        updatePreview();
    });

    /* ─────────────────────────────────────────
       LINE ITEMS
    ───────────────────────────────────────── */
    function addItem(desc = '', qty = 1, rate = '') {
        itemCount++;
        const id = 'item_' + itemCount;
        const amount = (qty && rate) ? fmtNum(qty * rate) : '0.00';

        const $row = $(`
            <div class="item-row" id="${id}">
                <input type="text"   class="item-desc"   placeholder="Item description" value="${desc}">
                <input type="number" class="item-qty"    placeholder="1" value="${qty}" min="0" step="any">
                <input type="number" class="item-rate"   placeholder="0.00" value="${rate}" min="0" step="0.01">
                <div   class="item-amount"               id="amt_${id}">${currencySymbol} ${amount}</div>
                <button class="item-del-btn" data-id="${id}" title="Remove"><i class="bi bi-trash3"></i></button>
            </div>
        `);

        $('#itemsContainer').append($row);

        // Live update on each row change
        $row.find('.item-qty, .item-rate').on('input', function () {
            recalcRow($row);
            updatePreview();
        });
        $row.find('.item-desc').on('input', updatePreview);
    }

    function recalcRow($row) {
        const qty  = parseFloat($row.find('.item-qty').val())  || 0;
        const rate = parseFloat($row.find('.item-rate').val()) || 0;
        const amt  = qty * rate;
        $row.find('.item-amount').text(currencySymbol + ' ' + fmtNum(amt));
    }

    $(document).on('click', '.item-del-btn', function () {
        const id = $(this).data('id');
        $('#' + id).remove();
        updatePreview();
    });

    $('#addItemBtn').on('click', function () { addItem(); });

    /* ─────────────────────────────────────────
       CURRENCY
    ───────────────────────────────────────── */
    $('#currency').on('change', function () {
        const $opt = $(this).find(':selected');
        currencySymbol = $opt.data('symbol') || $opt.val();
        // Re-render all row amounts
        $('.item-row').each(function () { recalcRow($(this)); });
        updatePreview();
    });

    /* ─────────────────────────────────────────
       ALL FORM INPUTS → LIVE PREVIEW
    ───────────────────────────────────────── */
    $(document).on('input change', '#fromName, #fromAddress, #fromEmail, #fromPhone, #fromTax, #fromWebsite, '
        + '#invoiceNumber, #invoiceDate, #dueDate, #paymentTerms, '
        + '#toName, #toAddress, #toEmail, #toPhone, '
        + '#discountPct, #taxPct, #shipping, '
        + '#bankDetails, #invoiceNotes', updatePreview);

    /* ─────────────────────────────────────────
       STYLE THEMES
    ───────────────────────────────────────── */
    $(document).on('click', '.style-option', function () {
        $('.style-option').removeClass('active');
        $(this).addClass('active');
        currentTheme = $(this).data('theme');
        $('#invoicePaper').attr('data-theme', currentTheme);
    });

    /* ─────────────────────────────────────────
       ACCENT COLOR
    ───────────────────────────────────────── */
    $(document).on('click', '.swatch', function () {
        $('.swatch').removeClass('active');
        $(this).addClass('active');
        accentColor = $(this).data('color');
        applyAccent();
    });

    $('#customColor').on('input', function () {
        $('.swatch').removeClass('active');
        accentColor = $(this).val();
        applyAccent();
    });

    function applyAccent() {
        document.getElementById('invoicePaper').style.setProperty('--inv-accent', accentColor);
    }

    /* ─────────────────────────────────────────
       UPDATE LIVE PREVIEW
    ───────────────────────────────────────── */
    function updatePreview() {
        const sym = currencySymbol;

        // Logo
        if (logoDataURL) {
            $('#ipLogo').attr('src', logoDataURL);
            $('#ipLogoWrap').show();
        } else {
            $('#ipLogoWrap').hide();
        }

        // From
        $('#ipFromName').text($('#fromName').val() || 'Your Business Name');

        const addr = $('#fromAddress').val().trim();
        $('#ipFromAddress').text(addr).toggle(!!addr);

        const contact = [
            $('#fromEmail').val(), $('#fromPhone').val(), $('#fromWebsite').val()
        ].filter(Boolean).join(' · ');
        $('#ipFromContact').text(contact).toggle(!!contact);

        const tax = $('#fromTax').val().trim();
        $('#ipFromTax').text(tax ? 'Tax/NTN: ' + tax : '').toggle(!!tax);

        // Invoice meta
        $('#ipNumber').text($('#invoiceNumber').val() || '—');
        $('#ipDate').text(fmtDate($('#invoiceDate').val()) || '—');
        $('#ipDueDate').text(fmtDate($('#dueDate').val()) || '—');

        // Bill To
        $('#ipToName').text($('#toName').val() || 'Client Name');
        const toAddr = $('#toAddress').val().trim();
        $('#ipToAddress').text(toAddr).toggle(!!toAddr);
        const toContact = [$('#toEmail').val(), $('#toPhone').val()].filter(Boolean).join(' · ');
        $('#ipToContact').text(toContact).toggle(!!toContact);

        // Items
        const $tbody = $('#ipItemsBody').empty();
        let subtotal = 0;

        $('.item-row').each(function () {
            const desc = $(this).find('.item-desc').val().trim() || '—';
            const qty  = parseFloat($(this).find('.item-qty').val())  || 0;
            const rate = parseFloat($(this).find('.item-rate').val()) || 0;
            const amt  = qty * rate;
            subtotal  += amt;

            $tbody.append(`
                <tr>
                    <td class="ip-td-desc">${escHtml(desc)}</td>
                    <td class="ip-td-num">${qty}</td>
                    <td class="ip-td-num">${sym} ${fmtNum(rate)}</td>
                    <td class="ip-td-num">${sym} ${fmtNum(amt)}</td>
                </tr>
            `);
        });

        // Totals
        const discPct  = parseFloat($('#discountPct').val()) || 0;
        const taxPct   = parseFloat($('#taxPct').val())      || 0;
        const shipping = parseFloat($('#shipping').val())    || 0;

        const discAmt  = subtotal * (discPct / 100);
        const afterDisc = subtotal - discAmt;
        const taxAmt   = afterDisc * (taxPct / 100);
        const total    = afterDisc + taxAmt + shipping;

        $('#ipSubtotal').text(sym + ' ' + fmtNum(subtotal));

        if (discPct > 0) {
            $('#ipDiscountLabel').text('Discount (' + discPct + '%)');
            $('#ipDiscount').text('- ' + sym + ' ' + fmtNum(discAmt));
            $('.ip-discount-row').removeClass('d-none');
        } else {
            $('.ip-discount-row').addClass('d-none');
        }

        if (taxPct > 0) {
            $('#ipTaxLabel').text('Tax / GST (' + taxPct + '%)');
            $('#ipTax').text(sym + ' ' + fmtNum(taxAmt));
            $('.ip-tax-row').removeClass('d-none');
        } else {
            $('.ip-tax-row').addClass('d-none');
        }

        if (shipping > 0) {
            $('#ipShipping').text(sym + ' ' + fmtNum(shipping));
            $('.ip-shipping-row').removeClass('d-none');
        } else {
            $('.ip-shipping-row').addClass('d-none');
        }

        $('#ipTotal').text(sym + ' ' + fmtNum(total));

        // Payment terms
        const terms = $('#paymentTerms').val().trim();
        $('#ipPaymentTerms').text(terms);
        $('#ipPaymentTermsRow').toggle(!!terms);

        // Bank
        const bank = $('#bankDetails').val().trim();
        $('#ipBankDetails').text(bank);
        $('#ipBankSection').toggle(!!bank);

        // Notes
        const notes = $('#invoiceNotes').val().trim();
        $('#ipNotes').text(notes);
        $('#ipNotesSection').toggle(!!notes);

        // Website in footer
        $('#ipWebsite').text($('#fromWebsite').val().trim());
    }

    /* ─────────────────────────────────────────
       DOWNLOAD PDF
    ───────────────────────────────────────── */
    function downloadPDF() {
        const { jsPDF } = window.jspdf;
        const doc = new jsPDF({ orientation: 'portrait', unit: 'mm', format: 'a4' });

        const sym       = currencySymbol;
        const pageW     = 210;
        const margin    = 14;
        const usableW   = pageW - margin * 2;
        let   cursorY   = 14;

        // Accent color (hex → r,g,b)
        const ac = hexToRgb(accentColor) || [17, 17, 17];

        // ── HEADER BAR (Bold theme) ──
        if (currentTheme === 'bold') {
            doc.setFillColor(...ac);
            doc.rect(0, 0, pageW, 38, 'F');
        }

        // ── LOGO ──
        if (logoDataURL) {
            try {
                const ext = logoDataURL.includes('png') ? 'PNG' : 'JPEG';
                doc.addImage(logoDataURL, ext, margin, cursorY, 30, 16);
                cursorY += 0;
            } catch(e) {}
        }

        // ── FROM NAME ──
        const fromNameVal = $('#fromName').val() || 'Your Business';
        if (currentTheme === 'bold') {
            doc.setTextColor(255, 255, 255);
        } else {
            doc.setTextColor(...ac);
        }
        doc.setFontSize(16);
        doc.setFont('helvetica', 'bold');
        doc.text(fromNameVal, logoDataURL ? margin + 34 : margin, cursorY + 6);

        // FROM meta
        doc.setFontSize(8);
        doc.setFont('helvetica', 'normal');
        doc.setTextColor(currentTheme === 'bold' ? 200 : 100, currentTheme === 'bold' ? 200 : 100, currentTheme === 'bold' ? 200 : 100);
        let metaY = cursorY + 12;
        const fromMeta = [
            $('#fromAddress').val(),
            [$('#fromEmail').val(), $('#fromPhone').val()].filter(Boolean).join('  ·  '),
            $('#fromTax').val() ? 'NTN: ' + $('#fromTax').val() : ''
        ].filter(Boolean);
        fromMeta.forEach(line => {
            doc.text(line, logoDataURL ? margin + 34 : margin, metaY);
            metaY += 4;
        });

        // ── INVOICE TITLE + META (top right) ──
        doc.setFontSize(22);
        doc.setFont('helvetica', 'bold');
        doc.setTextColor(...ac);
        doc.text('INVOICE', pageW - margin, cursorY + 6, { align: 'right' });

        doc.setFontSize(8);
        doc.setFont('helvetica', 'normal');
        doc.setTextColor(80, 80, 80);
        const invMeta = [
            ['Invoice #', $('#invoiceNumber').val() || '—'],
            ['Date',      fmtDate($('#invoiceDate').val()) || '—'],
            ['Due',       fmtDate($('#dueDate').val()) || '—'],
        ];
        let metaRightY = cursorY + 13;
        invMeta.forEach(([label, val]) => {
            doc.setTextColor(150, 150, 150);
            doc.text(label + ':', pageW - margin - 28, metaRightY);
            doc.setTextColor(40, 40, 40);
            doc.setFont('helvetica', 'bold');
            doc.text(val, pageW - margin, metaRightY, { align: 'right' });
            doc.setFont('helvetica', 'normal');
            metaRightY += 4.5;
        });

        cursorY = Math.max(metaY, metaRightY) + 4;

        // ── DIVIDER ──
        doc.setDrawColor(...ac);
        doc.setLineWidth(0.8);
        doc.line(margin, cursorY, pageW - margin, cursorY);
        cursorY += 5;

        // ── BILL TO ──
        doc.setFontSize(7.5);
        doc.setFont('helvetica', 'bold');
        doc.setTextColor(160, 160, 160);
        doc.text('BILL TO', margin, cursorY);
        cursorY += 4;

        doc.setFontSize(11);
        doc.setFont('helvetica', 'bold');
        doc.setTextColor(20, 20, 20);
        doc.text($('#toName').val() || 'Client Name', margin, cursorY);
        cursorY += 4.5;

        doc.setFontSize(8);
        doc.setFont('helvetica', 'normal');
        doc.setTextColor(100, 100, 100);
        const toMeta = [
            $('#toAddress').val(),
            [$('#toEmail').val(), $('#toPhone').val()].filter(Boolean).join('  ·  ')
        ].filter(Boolean);
        toMeta.forEach(line => {
            doc.text(line, margin, cursorY);
            cursorY += 4;
        });
        cursorY += 4;

        // ── ITEMS TABLE ──
        const rows = [];
        let subtotal = 0;
        $('.item-row').each(function () {
            const desc = $(this).find('.item-desc').val().trim() || '—';
            const qty  = parseFloat($(this).find('.item-qty').val())  || 0;
            const rate = parseFloat($(this).find('.item-rate').val()) || 0;
            const amt  = qty * rate;
            subtotal  += amt;
            rows.push([desc, qty.toString(), sym + ' ' + fmtNum(rate), sym + ' ' + fmtNum(amt)]);
        });

        doc.autoTable({
            startY: cursorY,
            head: [['Description', 'Qty', 'Rate', 'Amount']],
            body: rows,
            margin: { left: margin, right: margin },
            headStyles: {
                fillColor: currentTheme === 'bold' ? ac : [245, 245, 245],
                textColor: currentTheme === 'bold' ? [255, 255, 255] : [120, 120, 120],
                fontSize: 8,
                fontStyle: 'bold',
                halign: 'left',
            },
            columnStyles: {
                0: { cellWidth: 'auto' },
                1: { halign: 'right', cellWidth: 18 },
                2: { halign: 'right', cellWidth: 28 },
                3: { halign: 'right', cellWidth: 28 },
            },
            bodyStyles: { fontSize: 9, textColor: [40, 40, 40] },
            alternateRowStyles: { fillColor: [250, 250, 250] },
            theme: 'plain',
            didDrawPage: (data) => { cursorY = data.cursor.y + 4; }
        });

        cursorY = doc.lastAutoTable.finalY + 4;

        // ── TOTALS ──
        const discPct  = parseFloat($('#discountPct').val()) || 0;
        const taxPct   = parseFloat($('#taxPct').val())      || 0;
        const shipping = parseFloat($('#shipping').val())    || 0;
        const discAmt  = subtotal * (discPct / 100);
        const afterDisc = subtotal - discAmt;
        const taxAmt   = afterDisc * (taxPct / 100);
        const total    = afterDisc + taxAmt + shipping;

        const totalsX = pageW - margin - 60;
        const totalsRightX = pageW - margin;

        function totalsRow(label, val, bold = false, color = [60, 60, 60]) {
            doc.setFontSize(bold ? 10 : 8.5);
            doc.setFont('helvetica', bold ? 'bold' : 'normal');
            doc.setTextColor(...color);
            doc.text(label, totalsX, cursorY);
            doc.text(val, totalsRightX, cursorY, { align: 'right' });
            cursorY += 5;
        }

        totalsRow('Subtotal', sym + ' ' + fmtNum(subtotal));
        if (discPct > 0) totalsRow('Discount (' + discPct + '%)', '- ' + sym + ' ' + fmtNum(discAmt), false, [22, 163, 74]);
        if (taxPct  > 0) totalsRow('Tax / GST (' + taxPct + '%)', sym + ' ' + fmtNum(taxAmt));
        if (shipping > 0) totalsRow('Shipping', sym + ' ' + fmtNum(shipping));

        doc.setDrawColor(...ac);
        doc.setLineWidth(0.5);
        doc.line(totalsX, cursorY - 1, totalsRightX, cursorY - 1);
        cursorY += 1;

        totalsRow('TOTAL DUE', sym + ' ' + fmtNum(total), true, ac);
        cursorY += 4;

        // ── PAYMENT TERMS ──
        const terms = $('#paymentTerms').val().trim();
        if (terms) {
            doc.setFontSize(8);
            doc.setFont('helvetica', 'normal');
            doc.setTextColor(120, 120, 120);
            doc.text('Payment Terms: ' + terms, margin, cursorY);
            cursorY += 6;
        }

        // ── BANK DETAILS ──
        const bank = $('#bankDetails').val().trim();
        if (bank) {
            cursorY += 2;
            doc.setFillColor(248, 248, 248);
            const bankLines = doc.splitTextToSize(bank, usableW - 8);
            doc.roundedRect(margin, cursorY - 3, usableW, bankLines.length * 4.5 + 8, 2, 2, 'F');
            doc.setFontSize(7);
            doc.setFont('helvetica', 'bold');
            doc.setTextColor(160, 160, 160);
            doc.text('PAYMENT DETAILS', margin + 4, cursorY + 2);
            cursorY += 6;
            doc.setFontSize(8.5);
            doc.setFont('helvetica', 'normal');
            doc.setTextColor(60, 60, 60);
            doc.text(bankLines, margin + 4, cursorY);
            cursorY += bankLines.length * 4.5 + 4;
        }

        // ── NOTES ──
        const notes = $('#invoiceNotes').val().trim();
        if (notes) {
            doc.setFontSize(8);
            doc.setFont('helvetica', 'italic');
            doc.setTextColor(140, 140, 140);
            doc.text('Note: ' + notes, margin, cursorY);
            cursorY += 6;
        }

        // ── FOOTER ──
        const pageH = doc.internal.pageSize.height;
        doc.setFontSize(7.5);
        doc.setFont('helvetica', 'normal');
        doc.setTextColor(180, 180, 180);
        doc.text($('#fromWebsite').val() || '', margin, pageH - 8);
        doc.text('Generated via ToolHub', pageW - margin, pageH - 8, { align: 'right' });

        const invNum = $('#invoiceNumber').val() || 'invoice';
        doc.save('ToolHub_' + invNum + '.pdf');
        showToast('PDF downloaded!');
    }

    /* ─────────────────────────────────────────
       BUTTONS
    ───────────────────────────────────────── */
    $('#downloadPdfBtn, #downloadPdfBtn2, #downloadPdfBtn3').on('click', downloadPDF);

    $('#printBtn, #printBtn2').on('click', function () { window.print(); });

    $('#clearAllBtn').on('click', function () {
        if (!confirm('Reset all fields?')) return;
        $('input:not(#logoInput):not([type=color]):not([type=date])').val('');
        $('textarea').val('');
        logoDataURL = null;
        $('#logoPreviewWrap').addClass('d-none');
        $('#logoPlaceholder').removeClass('d-none');
        $('#itemsContainer').empty();
        itemCount = 0;
        setDefaultDates();
        addItem();
        addItem();
        updatePreview();
        showToast('Reset!');
    });

    $('#previewBtn').on('click', function () {
        const $clone = $('#invoicePaper').clone();
        $('#modalBody').empty().append($clone);
        $('#previewModal').removeClass('d-none');
    });

    $('#closeModal').on('click', function () { $('#previewModal').addClass('d-none'); });
    $('#previewModal').on('click', function (e) {
        if ($(e.target).is('#previewModal')) $(this).addClass('d-none');
    });

    /* Share buttons */
    $('#copyLinkBtn').on('click', function () {
        const url = window.location.href;
        navigator.clipboard.writeText(url).then(() => showToast('Link copied!'));
    });

    $('#whatsappBtn').on('click', function () {
        const num   = $('#invoiceNumber').val() || 'Invoice';
        const total = getTotalText();
        const name  = $('#toName').val() || 'Client';
        const from  = $('#fromName').val() || 'Us';
        const text  = encodeURIComponent(
            `Hi ${name},\n\nPlease find your *${num}* from *${from}*.\n\nTotal Due: *${total}*\n\nGenerated via ToolHub.`
        );
        window.open('https://wa.me/?text=' + text, '_blank');
    });

    $('#emailBtn').on('click', function () {
        const num   = $('#invoiceNumber').val() || 'Invoice';
        const total = getTotalText();
        const to    = $('#toEmail').val() || '';
        const subj  = encodeURIComponent('Invoice ' + num);
        const body  = encodeURIComponent(
            'Hi,\n\nPlease find attached invoice ' + num + '.\n\nTotal Due: ' + total + '\n\nRegards,\n' + ($('#fromName').val() || '')
        );
        window.location.href = `mailto:${to}?subject=${subj}&body=${body}`;
    });

    /* ─────────────────────────────────────────
       HELPERS
    ───────────────────────────────────────── */
    function setDefaultDates() {
        const today = new Date();
        const due   = new Date(); due.setDate(due.getDate() + 30);
        $('#invoiceDate').val(toInputDate(today));
        $('#dueDate').val(toInputDate(due));
        $('#invoiceNumber').val('INV-' + String(Date.now()).slice(-5));
    }

    function toInputDate(d) {
        return d.toISOString().split('T')[0];
    }

    function fmtDate(str) {
        if (!str) return '';
        const d = new Date(str + 'T00:00:00');
        return d.toLocaleDateString('en-GB', { day: '2-digit', month: 'short', year: 'numeric' });
    }

    function fmtNum(n) {
        return parseFloat(n || 0).toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
    }

    function escHtml(s) {
        return $('<span>').text(s).html();
    }

    function hexToRgb(hex) {
        const r = /^#?([a-f\d]{2})([a-f\d]{2})([a-f\d]{2})$/i.exec(hex);
        return r ? [parseInt(r[1],16), parseInt(r[2],16), parseInt(r[3],16)] : null;
    }

    function getTotalText() {
        let sub = 0;
        $('.item-row').each(function () {
            sub += (parseFloat($(this).find('.item-qty').val()) || 0) *
                   (parseFloat($(this).find('.item-rate').val()) || 0);
        });
        const disc = sub * ((parseFloat($('#discountPct').val()) || 0) / 100);
        const after = sub - disc;
        const tax = after * ((parseFloat($('#taxPct').val()) || 0) / 100);
        const ship = parseFloat($('#shipping').val()) || 0;
        return currencySymbol + ' ' + fmtNum(after + tax + ship);
    }

    function showToast(msg) {
        const $t = $('#invToast').text(msg).addClass('show');
        setTimeout(() => $t.removeClass('show'), 2400);
    }

});