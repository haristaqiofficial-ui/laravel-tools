@extends('layouts.app')

@section('title', 'Invoice Generator — ToolHub')

@section('head')
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.8.2/jspdf.plugin.autotable.min.js"></script>
<link href="{{ asset('assets/css/invoice-generator.css') }}" rel="stylesheet">
@endsection

@section('breadcrumb')
    <a href="{{ url('/') }}">Dashboard</a>
    <i class="bi bi-chevron-right"></i>
    <a href="{{ url('/tools') }}">Tools</a>
    <i class="bi bi-chevron-right"></i>
    <span>Invoice Generator</span>
@endsection

@section('content')
<div class="inv-page">

    {{-- PAGE HEADER --}}
    <div class="inv-page-header">
        <div>
            <p class="inv-label">BUSINESS TOOLS</p>
            <h1 class="inv-title">Invoice Generator</h1>
            <p class="inv-subtitle">Professional invoices in seconds — no account needed.</p>
        </div>
        <div class="inv-header-actions">
            <button class="inv-btn-ghost" id="clearAllBtn"><i class="bi bi-arrow-counterclockwise"></i> Reset</button>
            <button class="inv-btn-ghost" id="previewBtn"><i class="bi bi-eye"></i> Preview</button>
            <button class="inv-btn-primary" id="downloadPdfBtn"><i class="bi bi-download"></i> Download PDF</button>
        </div>
    </div>

    <div class="inv-layout">

        {{-- ═══════════ FORM PANEL ═══════════ --}}
        <div class="inv-form-panel">

            {{-- Your Business --}}
            <div class="inv-section">
                <div class="inv-section-title"><i class="bi bi-building"></i> Your Business</div>

                <div class="logo-upload-area" id="logoUploadArea">
                    <input type="file" id="logoInput" accept="image/*" hidden>
                    <div class="logo-placeholder" id="logoPlaceholder">
                        <i class="bi bi-image"></i>
                        <span>Click to upload your logo</span>
                        <small>PNG · JPG · SVG — max 2MB</small>
                    </div>
                    <div class="logo-preview-wrap d-none" id="logoPreviewWrap">
                        <img id="logoPreviewImg" src="" alt="Logo">
                        <button class="logo-remove-btn" id="logoRemoveBtn"><i class="bi bi-x-lg"></i></button>
                    </div>
                </div>

                <div class="inv-field-grid">
                    <div class="inv-field inv-field-full">
                        <label>Business / Your Name <span class="req">*</span></label>
                        <input type="text" id="fromName" placeholder="Acme Corp or John Doe">
                    </div>
                    <div class="inv-field inv-field-full">
                        <label>Address</label>
                        <textarea id="fromAddress" rows="2" placeholder="Street, City, Country"></textarea>
                    </div>
                    <div class="inv-field">
                        <label>Email</label>
                        <input type="email" id="fromEmail" placeholder="you@company.com">
                    </div>
                    <div class="inv-field">
                        <label>Phone</label>
                        <input type="tel" id="fromPhone" placeholder="+92 300 0000000">
                    </div>
                    <div class="inv-field">
                        <label>Tax / NTN No.</label>
                        <input type="text" id="fromTax" placeholder="NTN-0000000">
                    </div>
                    <div class="inv-field">
                        <label>Website</label>
                        <input type="text" id="fromWebsite" placeholder="www.yoursite.com">
                    </div>
                </div>
            </div>

            {{-- Invoice Details --}}
            <div class="inv-section">
                <div class="inv-section-title"><i class="bi bi-file-earmark-text"></i> Invoice Details</div>
                <div class="inv-field-grid">
                    <div class="inv-field">
                        <label>Invoice # <span class="req">*</span></label>
                        <input type="text" id="invoiceNumber" placeholder="INV-001">
                    </div>
                    <div class="inv-field">
                        <label>Invoice Date <span class="req">*</span></label>
                        <input type="date" id="invoiceDate">
                    </div>
                    <div class="inv-field">
                        <label>Due Date</label>
                        <input type="date" id="dueDate">
                    </div>
                    <div class="inv-field">
                        <label>Currency</label>
                        <select id="currency">
                            <option value="PKR" data-symbol="Rs.">PKR — Pakistani Rupee</option>
                            <option value="USD" data-symbol="$">USD — US Dollar</option>
                            <option value="EUR" data-symbol="€">EUR — Euro</option>
                            <option value="GBP" data-symbol="£">GBP — British Pound</option>
                            <option value="AED" data-symbol="AED">AED — UAE Dirham</option>
                            <option value="SAR" data-symbol="SAR">SAR — Saudi Riyal</option>
                            <option value="INR" data-symbol="₹">INR — Indian Rupee</option>
                        </select>
                    </div>
                    <div class="inv-field inv-field-full">
                        <label>Payment Terms</label>
                        <input type="text" id="paymentTerms" placeholder="e.g. Due on receipt · Net 30 days">
                    </div>
                </div>
            </div>

            {{-- Bill To --}}
            <div class="inv-section">
                <div class="inv-section-title"><i class="bi bi-person-lines-fill"></i> Bill To (Client)</div>
                <div class="inv-field-grid">
                    <div class="inv-field inv-field-full">
                        <label>Client Name <span class="req">*</span></label>
                        <input type="text" id="toName" placeholder="Client or Company Name">
                    </div>
                    <div class="inv-field inv-field-full">
                        <label>Address</label>
                        <textarea id="toAddress" rows="2" placeholder="Street, City, Country"></textarea>
                    </div>
                    <div class="inv-field">
                        <label>Email</label>
                        <input type="email" id="toEmail" placeholder="client@email.com">
                    </div>
                    <div class="inv-field">
                        <label>Phone</label>
                        <input type="tel" id="toPhone" placeholder="+92 300 0000000">
                    </div>
                </div>
            </div>

            {{-- Line Items --}}
            <div class="inv-section">
                <div class="inv-section-title"><i class="bi bi-list-check"></i> Items / Services</div>
                <div class="items-table-wrap">
                    <div class="items-header">
                        <span class="ih-desc">Description</span>
                        <span class="ih-qty">Qty</span>
                        <span class="ih-rate">Rate</span>
                        <span class="ih-amount">Amount</span>
                        <span class="ih-del"></span>
                    </div>
                    <div id="itemsContainer"></div>
                </div>
                <button class="add-item-btn" id="addItemBtn">
                    <i class="bi bi-plus-circle"></i> Add Line Item
                </button>
            </div>

            {{-- Totals --}}
            <div class="inv-section">
                <div class="inv-section-title"><i class="bi bi-percent"></i> Adjustments</div>
                <div class="inv-field-grid">
                    <div class="inv-field">
                        <label>Discount (%)</label>
                        <input type="number" id="discountPct" value="0" min="0" max="100" step="0.1">
                    </div>
                    <div class="inv-field">
                        <label>Tax / GST (%)</label>
                        <input type="number" id="taxPct" value="0" min="0" max="100" step="0.1">
                    </div>
                    <div class="inv-field">
                        <label>Shipping / Handling</label>
                        <input type="number" id="shipping" value="0" min="0" step="0.01">
                    </div>
                </div>
            </div>

            {{-- Notes & Bank --}}
            <div class="inv-section">
                <div class="inv-section-title"><i class="bi bi-bank"></i> Payment Info & Notes</div>
                <div class="inv-field-grid">
                    <div class="inv-field inv-field-full">
                        <label>Bank / Payment Details</label>
                        <textarea id="bankDetails" rows="3" placeholder="Bank: HBL&#10;Account Title: Acme Corp&#10;IBAN: PK00HABB0000000000000000"></textarea>
                    </div>
                    <div class="inv-field inv-field-full">
                        <label>Notes / Terms</label>
                        <textarea id="invoiceNotes" rows="2" placeholder="Thank you for your business!"></textarea>
                    </div>
                </div>
            </div>

            {{-- Style --}}
            <div class="inv-section">
                <div class="inv-section-title"><i class="bi bi-palette2"></i> Invoice Style</div>
                <div class="style-picker-row">
                    <div class="style-option active" data-theme="classic"><div class="so-preview so-classic"></div><span>Classic</span></div>
                    <div class="style-option" data-theme="modern"><div class="so-preview so-modern"></div><span>Modern</span></div>
                    <div class="style-option" data-theme="minimal"><div class="so-preview so-minimal"></div><span>Minimal</span></div>
                    <div class="style-option" data-theme="bold"><div class="so-preview so-bold"></div><span>Bold</span></div>
                </div>
                <div class="accent-color-row">
                    <label>Accent Color</label>
                    <div class="color-swatches" id="colorSwatches">
                        <button class="swatch active" data-color="#111111" style="background:#111111"></button>
                        <button class="swatch" data-color="#1a56db" style="background:#1a56db"></button>
                        <button class="swatch" data-color="#0e9f6e" style="background:#0e9f6e"></button>
                        <button class="swatch" data-color="#c81e1e" style="background:#c81e1e"></button>
                        <button class="swatch" data-color="#7e3af2" style="background:#7e3af2"></button>
                        <button class="swatch" data-color="#ff5a1f" style="background:#ff5a1f"></button>
                        <input type="color" id="customColor" title="Custom color" value="#111111">
                    </div>
                </div>
            </div>

        </div>{{-- /form --}}

        {{-- ═══════════ LIVE PREVIEW ═══════════ --}}
        <div class="inv-preview-panel">
            <div class="inv-preview-sticky">
                <div class="preview-toolbar">
                    <span class="preview-label">LIVE PREVIEW</span>
                    <div class="preview-toolbar-actions">
                        <button class="inv-btn-ghost sm" id="printBtn"><i class="bi bi-printer"></i> Print</button>
                        <button class="inv-btn-primary sm" id="downloadPdfBtn2"><i class="bi bi-download"></i> PDF</button>
                    </div>
                </div>

                <div class="invoice-paper" id="invoicePaper" data-theme="classic">

                    <div class="ip-header" id="ipHeader">
                        <div class="ip-from">
                            <div class="ip-logo-wrap" id="ipLogoWrap" style="display:none">
                                <img id="ipLogo" src="" alt="Logo">
                            </div>
                            <div class="ip-from-details">
                                <div class="ip-company-name" id="ipFromName">Your Business Name</div>
                                <div class="ip-from-meta" id="ipFromAddress"></div>
                                <div class="ip-from-meta" id="ipFromContact"></div>
                                <div class="ip-from-meta" id="ipFromTax"></div>
                            </div>
                        </div>
                        <div class="ip-invoice-meta">
                            <div class="ip-invoice-title">INVOICE</div>
                            <table class="ip-meta-table">
                                <tr><td>Invoice #</td><td id="ipNumber">—</td></tr>
                                <tr><td>Date</td><td id="ipDate">—</td></tr>
                                <tr><td>Due</td><td id="ipDueDate">—</td></tr>
                            </table>
                        </div>
                    </div>

                    <div class="ip-divider" id="ipDivider"></div>

                    <div class="ip-bill-section">
                        <div class="ip-bill-label">BILL TO</div>
                        <div class="ip-bill-name" id="ipToName">Client Name</div>
                        <div class="ip-bill-meta" id="ipToAddress"></div>
                        <div class="ip-bill-meta" id="ipToContact"></div>
                    </div>

                    <table class="ip-items-table">
                        <thead>
                            <tr>
                                <th class="ip-th-desc">Description</th>
                                <th class="ip-th-num">Qty</th>
                                <th class="ip-th-num">Rate</th>
                                <th class="ip-th-num">Amount</th>
                            </tr>
                        </thead>
                        <tbody id="ipItemsBody">
                            <tr><td class="ip-td-desc">—</td><td class="ip-td-num">—</td><td class="ip-td-num">—</td><td class="ip-td-num">—</td></tr>
                        </tbody>
                    </table>

                    <div class="ip-totals">
                        <table class="ip-totals-table">
                            <tr><td>Subtotal</td><td id="ipSubtotal">—</td></tr>
                            <tr class="ip-discount-row d-none"><td id="ipDiscountLabel">Discount</td><td id="ipDiscount">—</td></tr>
                            <tr class="ip-tax-row d-none"><td id="ipTaxLabel">Tax</td><td id="ipTax">—</td></tr>
                            <tr class="ip-shipping-row d-none"><td>Shipping</td><td id="ipShipping">—</td></tr>
                            <tr class="ip-total-row"><td>TOTAL DUE</td><td id="ipTotal">—</td></tr>
                        </table>
                    </div>

                    <div class="ip-payment-row" id="ipPaymentTermsRow" style="display:none">
                        <span class="ip-pay-label">Payment Terms:</span>
                        <span id="ipPaymentTerms"></span>
                    </div>

                    <div class="ip-bank-section" id="ipBankSection" style="display:none">
                        <div class="ip-section-label">PAYMENT DETAILS</div>
                        <div class="ip-bank-content" id="ipBankDetails"></div>
                    </div>

                    <div class="ip-notes-section" id="ipNotesSection" style="display:none">
                        <div class="ip-section-label">NOTES</div>
                        <div class="ip-notes-content" id="ipNotes"></div>
                    </div>

                    <div class="ip-footer">
                        <span id="ipWebsite"></span>
                        <span class="ip-powered">Generated via ToolHub</span>
                    </div>

                </div>{{-- /invoice-paper --}}
            </div>
        </div>

    </div>{{-- /inv-layout --}}

    {{-- SHARE BAR --}}
    <div class="inv-share-bar">
        <span class="share-label"><i class="bi bi-share-fill"></i> Share or Export</span>
        <div class="share-actions">
            <button class="share-btn" id="copyLinkBtn"><i class="bi bi-link-45deg"></i> Copy Link</button>
            <button class="share-btn whatsapp" id="whatsappBtn"><i class="bi bi-whatsapp"></i> WhatsApp</button>
            <button class="share-btn" id="emailBtn"><i class="bi bi-envelope"></i> Email</button>
            <button class="share-btn" id="downloadPdfBtn3"><i class="bi bi-filetype-pdf"></i> PDF</button>
            <button class="share-btn" id="printBtn2"><i class="bi bi-printer"></i> Print</button>
        </div>
    </div>

</div>

{{-- Preview Modal (mobile) --}}
<div class="inv-modal-overlay d-none" id="previewModal">
    <div class="inv-modal">
        <div class="inv-modal-header">
            <span>Invoice Preview</span>
            <button id="closeModal"><i class="bi bi-x-lg"></i></button>
        </div>
        <div class="inv-modal-body" id="modalBody"></div>
    </div>
</div>

{{-- Toast --}}
<div class="inv-toast" id="invToast"></div>

@endsection

@section('scripts')
<script src="{{ asset('assets/js/invoice-generator.js') }}"></script>
@endsection