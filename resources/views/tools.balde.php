@extends('layouts.app')

@section('title', 'All Tools — ToolHub')

@section('breadcrumb')
    <span><a href="{{ url('/') }}">Dashboard</a></span>
    <i class="bi bi-chevron-right"></i>
    <span>All Tools</span>
@endsection

@section('content')

    {{-- ===================== PAGE HEADER ===================== --}}
    <div class="page-header-block">
        <div>
            <h1 class="page-title">All Tools</h1>
            <p class="page-subtitle">Browse and launch from 100+ tools across 12 categories.</p>
        </div>
        <div class="page-header-actions">
            <div class="filter-search">
                <i class="bi bi-search"></i>
                <input type="text" id="toolFilterSearch" placeholder="Filter tools...">
            </div>
        </div>
    </div>

    {{-- ===================== FILTER TABS ===================== --}}
    <div class="filter-tabs-wrap">
        <div class="filter-tabs" id="categoryTabs">
            <button class="ftab active" data-cat="all">All <span>100+</span></button>
            <button class="ftab" data-cat="files">File Tools <span>18</span></button>
            <button class="ftab" data-cat="business">Business <span>22</span></button>
            <button class="ftab" data-cat="images">Images <span>14</span></button>
            <button class="ftab" data-cat="text">Text <span>16</span></button>
            <button class="ftab" data-cat="code">Developer <span>12</span></button>
            <button class="ftab" data-cat="calculators">Calculators <span>10</span></button>
            <button class="ftab" data-cat="generators">Generators <span>8</span></button>
        </div>
        <div class="view-toggle">
            <button class="view-btn active" id="gridViewBtn" title="Grid View"><i class="bi bi-grid-3x3-gap"></i></button>
            <button class="view-btn" id="listViewBtn" title="List View"><i class="bi bi-list-ul"></i></button>
        </div>
    </div>

    {{-- ===================== TOOLS GRID ===================== --}}
    <div id="toolsContainer" class="tools-catalog-grid">

        @php
        $tools = [
            // FILE TOOLS
            ['icon'=>'bi-file-earmark-arrow-right','name'=>'File Converter','desc'=>'Convert files between formats — DOC, PDF, PNG, MP4 and more.','cat'=>'files','url'=>'/tools/file-converter','new'=>false],
            ['icon'=>'bi-file-earmark-pdf','name'=>'PDF Merger','desc'=>'Merge multiple PDF files into a single document.','cat'=>'files','url'=>'/tools/pdf-merger','new'=>false],
            ['icon'=>'bi-scissors','name'=>'PDF Splitter','desc'=>'Split a PDF into individual pages or custom ranges.','cat'=>'files','url'=>'/tools/pdf-splitter','new'=>false],
            ['icon'=>'bi-file-zip','name'=>'File Compressor','desc'=>'Compress files to ZIP or RAR without quality loss.','cat'=>'files','url'=>'/tools/compressor','new'=>false],
            ['icon'=>'bi-file-earmark-lock','name'=>'PDF Protector','desc'=>'Add a password and protect your PDF documents.','cat'=>'files','url'=>'/tools/pdf-protect','new'=>true],
            ['icon'=>'bi-file-earmark-minus','name'=>'PDF Unlock','desc'=>'Remove password protection from PDF files.','cat'=>'files','url'=>'/tools/pdf-unlock','new'=>false],

            // BUSINESS
            ['icon'=>'bi-journal-text','name'=>'Ledger','desc'=>'Simple double-entry bookkeeping ledger for your business.','cat'=>'business','url'=>'/tools/ledger','new'=>false],
            ['icon'=>'bi-receipt','name'=>'Invoice Generator','desc'=>'Create, customise and download professional invoices.','cat'=>'business','url'=>'/tools/invoice-generator','new'=>false],
            ['icon'=>'bi-graph-down-arrow','name'=>'Expense Tracker','desc'=>'Log, categorise and analyse your business expenses.','cat'=>'business','url'=>'/tools/expense-tracker','new'=>false],
            ['icon'=>'bi-file-earmark-check','name'=>'Contract Builder','desc'=>'Generate standard business contracts from templates.','cat'=>'business','url'=>'/tools/contract-builder','new'=>true],
            ['icon'=>'bi-bar-chart-line','name'=>'Sales Report','desc'=>'Generate visual sales reports from your data.','cat'=>'business','url'=>'/tools/sales-report','new'=>false],
            ['icon'=>'bi-people','name'=>'Payroll Calculator','desc'=>'Calculate employee salaries, deductions and net pay.','cat'=>'business','url'=>'/tools/payroll','new'=>false],

            // IMAGES
            ['icon'=>'bi-image','name'=>'Image Editor','desc'=>'Crop, rotate, adjust brightness and add filters online.','cat'=>'images','url'=>'/tools/image-editor','new'=>false],
            ['icon'=>'bi-aspect-ratio','name'=>'Image Resizer','desc'=>'Resize images to exact pixels or percentage instantly.','cat'=>'images','url'=>'/tools/image-resizer','new'=>false],
            ['icon'=>'bi-file-image','name'=>'Image Converter','desc'=>'Convert between JPG, PNG, WEBP, SVG and more.','cat'=>'images','url'=>'/tools/image-converter','new'=>false],
            ['icon'=>'bi-magic','name'=>'Background Remover','desc'=>'Remove image backgrounds in one click automatically.','cat'=>'images','url'=>'/tools/bg-remover','new'=>true],
            ['icon'=>'bi-compress','name'=>'Image Compressor','desc'=>'Reduce image file size without visible quality loss.','cat'=>'images','url'=>'/tools/image-compressor','new'=>false],
            ['icon'=>'bi-water','name'=>'Watermark Tool','desc'=>'Add text or image watermarks to your photos.','cat'=>'images','url'=>'/tools/watermark','new'=>false],

            // TEXT
            ['icon'=>'bi-type','name'=>'Text Tools','desc'=>'Case converter, word count, find & replace and more.','cat'=>'text','url'=>'/tools/text-tools','new'=>false],
            ['icon'=>'bi-input-cursor-text','name'=>'Word Counter','desc'=>'Count words, characters, sentences and reading time.','cat'=>'text','url'=>'/tools/word-counter','new'=>false],
            ['icon'=>'bi-fonts','name'=>'Font Preview','desc'=>'Preview any Google Font on your own text instantly.','cat'=>'text','url'=>'/tools/font-preview','new'=>false],
            ['icon'=>'bi-translate','name'=>'Lorem Ipsum Generator','desc'=>'Generate placeholder text for your design projects.','cat'=>'text','url'=>'/tools/lorem-ipsum','new'=>false],

            // DEVELOPER
            ['icon'=>'bi-braces','name'=>'JSON Formatter','desc'=>'Beautify, validate, minify and convert JSON data.','cat'=>'code','url'=>'/tools/json-tools','new'=>false],
            ['icon'=>'bi-code-slash','name'=>'Code Formatter','desc'=>'Format HTML, CSS, JS and PHP code automatically.','cat'=>'code','url'=>'/tools/code-formatter','new'=>false],
            ['icon'=>'bi-lock','name'=>'Base64 Encoder','desc'=>'Encode or decode Base64 strings instantly.','cat'=>'code','url'=>'/tools/base64','new'=>false],
            ['icon'=>'bi-link-45deg','name'=>'URL Encoder','desc'=>'Encode and decode URL strings safely.','cat'=>'code','url'=>'/tools/url-encoder','new'=>false],
            ['icon'=>'bi-hash','name'=>'Hash Generator','desc'=>'Generate MD5, SHA1, SHA256 and other hashes.','cat'=>'code','url'=>'/tools/hash-generator','new'=>false],
            ['icon'=>'bi-regex','name'=>'Regex Tester','desc'=>'Test and debug regular expressions with live matching.','cat'=>'code','url'=>'/tools/regex-tester','new'=>true],

            // CALCULATORS
            ['icon'=>'bi-calculator','name'=>'Calculator','desc'=>'Standard and scientific calculator for everyday use.','cat'=>'calculators','url'=>'/tools/calculator','new'=>false],
            ['icon'=>'bi-arrow-left-right','name'=>'Unit Converter','desc'=>'Convert length, weight, temperature, area and more.','cat'=>'calculators','url'=>'/tools/unit-converter','new'=>false],
            ['icon'=>'bi-currency-exchange','name'=>'Currency Converter','desc'=>'Live exchange rates for 170+ world currencies.','cat'=>'calculators','url'=>'/tools/currency-converter','new'=>false],
            ['icon'=>'bi-percent','name'=>'Percentage Calculator','desc'=>'Calculate percentages, discounts and profit margins.','cat'=>'calculators','url'=>'/tools/percentage','new'=>false],
            ['icon'=>'bi-bank','name'=>'Loan Calculator','desc'=>'Calculate EMI, interest and loan repayment schedules.','cat'=>'calculators','url'=>'/tools/loan-calculator','new'=>false],

            // GENERATORS
            ['icon'=>'bi-qr-code','name'=>'QR Code Generator','desc'=>'Generate QR codes for URLs, vCards, text and WiFi.','cat'=>'generators','url'=>'/tools/qr-generator','new'=>false],
            ['icon'=>'bi-shield-lock','name'=>'Password Generator','desc'=>'Create strong, random and customisable passwords.','cat'=>'generators','url'=>'/tools/password-generator','new'=>false],
            ['icon'=>'bi-upc','name'=>'Barcode Generator','desc'=>'Generate CODE128, EAN, QR and other barcodes.','cat'=>'generators','url'=>'/tools/barcode','new'=>false],
            ['icon'=>'bi-fingerprint','name'=>'UUID Generator','desc'=>'Generate unique identifiers (UUID v1, v4, v5).','cat'=>'generators','url'=>'/tools/uuid','new'=>true],
        ];
        @endphp

        @foreach($tools as $tool)
        <a href="{{ url($tool['url']) }}"
           class="tool-catalog-card"
           data-cat="{{ $tool['cat'] }}"
           data-name="{{ strtolower($tool['name']) }}"
           data-desc="{{ strtolower($tool['desc']) }}">
            <div class="tcc-top">
                <div class="tcc-icon"><i class="bi {{ $tool['icon'] }}"></i></div>
                @if($tool['new'])
                    <span class="tcc-badge">NEW</span>
                @endif
                <button class="tcc-fav" title="Bookmark" onclick="event.preventDefault(); toggleFav(this)">
                    <i class="bi bi-bookmark"></i>
                </button>
            </div>
            <h3 class="tcc-name">{{ $tool['name'] }}</h3>
            <p class="tcc-desc">{{ $tool['desc'] }}</p>
            <span class="tcc-launch">Launch Tool <i class="bi bi-arrow-right"></i></span>
        </a>
        @endforeach

    </div>

    {{-- No Results --}}
    <div id="noToolsFound" class="no-results d-none">
        <i class="bi bi-search"></i>
        <p>No tools found. Try a different search.</p>
    </div>

@endsection

@section('scripts')
<script>
$(document).ready(function () {

    // Category filter tabs
    $('#categoryTabs .ftab').on('click', function () {
        $('#categoryTabs .ftab').removeClass('active');
        $(this).addClass('active');
        const cat = $(this).data('cat');
        filterTools();
    });

    // Search filter
    $('#toolFilterSearch').on('input', function () {
        filterTools();
    });

    function filterTools() {
        const cat   = $('#categoryTabs .ftab.active').data('cat');
        const query = $('#toolFilterSearch').val().toLowerCase().trim();
        let visible = 0;

        $('.tool-catalog-card').each(function () {
            const cardCat  = $(this).data('cat');
            const cardName = $(this).data('name');
            const cardDesc = $(this).data('desc');
            const catMatch = (cat === 'all' || cardCat === cat);
            const qMatch   = (query === '' || cardName.includes(query) || cardDesc.includes(query));

            if (catMatch && qMatch) {
                $(this).removeClass('hidden').css('display','');
                visible++;
            } else {
                $(this).addClass('hidden').css('display','none');
            }
        });

        $('#noToolsFound').toggleClass('d-none', visible > 0);
    }

    // Grid / List toggle
    $('#gridViewBtn').on('click', function () {
        $(this).addClass('active');
        $('#listViewBtn').removeClass('active');
        $('#toolsContainer').removeClass('tools-catalog-list').addClass('tools-catalog-grid');
    });

    $('#listViewBtn').on('click', function () {
        $(this).addClass('active');
        $('#gridViewBtn').removeClass('active');
        $('#toolsContainer').removeClass('tools-catalog-grid').addClass('tools-catalog-list');
    });

});

// Bookmark toggle
function toggleFav(btn) {
    const $btn = $(btn);
    $btn.toggleClass('fav-active');
    const icon = $btn.find('i');
    if ($btn.hasClass('fav-active')) {
        icon.removeClass('bi-bookmark').addClass('bi-bookmark-fill');
    } else {
        icon.removeClass('bi-bookmark-fill').addClass('bi-bookmark');
    }
}
</script>
@endsection