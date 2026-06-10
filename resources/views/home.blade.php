@extends('layouts.app')

@section('title', 'ToolHub — Dashboard')

@section('breadcrumb')
    <span>Dashboard</span>
@endsection

@section('content')

    {{-- ===================== HERO SECTION ===================== --}}
    <section class="hero-section">
        <div class="hero-text">
            <p class="hero-label">WELCOME TO TOOLHUB</p>
            <h1 class="hero-heading">
                Every tool your<br>
                business needs.<br>
                <span class="hero-accent">In one place.</span>
            </h1>
            <p class="hero-sub">100+ powerful tools for files, finance, productivity, and more — no installs, no fluff.</p>
            <div class="hero-actions">
                <a href="{{ url('/tools') }}" class="btn-primary-custom">
                    Browse All Tools <i class="bi bi-arrow-right"></i>
                </a>
                <a href="#categories" class="btn-ghost-custom">
                    Explore Categories
                </a>
            </div>
        </div>
        <div class="hero-stats">
            <div class="stat-card">
                <span class="stat-number">100<span class="stat-plus">+</span></span>
                <span class="stat-label">Total Tools</span>
            </div>
            <div class="stat-card">
                <span class="stat-number">12</span>
                <span class="stat-label">Categories</span>
            </div>
            <div class="stat-card">
                <span class="stat-number">FREE</span>
                <span class="stat-label">To Use</span>
            </div>
        </div>
    </section>

    {{-- ===================== QUICK ACCESS ===================== --}}
    <section class="section-block">
        <div class="section-header">
            <h2 class="section-title">Quick Access</h2>
            <a href="{{ url('/recent') }}" class="section-link">View All <i class="bi bi-arrow-right"></i></a>
        </div>
        <div class="quick-grid">
            <a href="{{ url('/tools/file-converter') }}" class="quick-card">
                <div class="qc-icon"><i class="bi bi-file-earmark-arrow-right"></i></div>
                <span class="qc-label">File Converter</span>
            </a>
            <a href="{{ url('/tools/pdf-tools') }}" class="quick-card">
                <div class="qc-icon"><i class="bi bi-file-earmark-pdf"></i></div>
                <span class="qc-label">PDF Tools</span>
            </a>
            <a href="{{ url('/tools/image-editor') }}" class="quick-card">
                <div class="qc-icon"><i class="bi bi-image"></i></div>
                <span class="qc-label">Image Editor</span>
            </a>
            <a href="{{ url('/tools/ledger') }}" class="quick-card">
                <div class="qc-icon"><i class="bi bi-journal-text"></i></div>
                <span class="qc-label">Ledger</span>
            </a>
            <a href="{{ url('/tools/invoice-generator') }}" class="quick-card">
                <div class="qc-icon"><i class="bi bi-receipt"></i></div>
                <span class="qc-label">Invoice</span>
            </a>
            <a href="{{ url('/tools/qr-generator') }}" class="quick-card">
                <div class="qc-icon"><i class="bi bi-qr-code"></i></div>
                <span class="qc-label">QR Generator</span>
            </a>
            <a href="{{ url('/tools/link-shortener') }}" class="quick-card">
                <div class="qc-icon"><i class="bi bi-calculator"></i></div>
                <span class="qc-label">link shortner</span>
            </a>
            <a href="{{ url('/tools/password-generator') }}" class="quick-card">
                <div class="qc-icon"><i class="bi bi-shield-lock"></i></div>
                <span class="qc-label">Passwords</span>
            </a>
            <a href="{{ url('/tools/whatsapp-link-generator') }}" class="quick-card">
                <div class="qc-icon"><i class="bi bi-whatsapp"></i></div>
                <span class="qc-label">WhatsApp Link</span>
            </a>
        </div>
    </section>

    {{-- ===================== CATEGORIES ===================== --}}
    <section class="section-block" id="categories">
        <div class="section-header">
            <h2 class="section-title">Browse by Category</h2>
            <a href="{{ url('/tools') }}" class="section-link">All Tools <i class="bi bi-arrow-right"></i></a>
        </div>
        <div class="category-grid">

            <a href="{{ url('/tools?category=files') }}" class="category-card">
                <div class="cat-header">
                    <div class="cat-icon"><i class="bi bi-folder2-open"></i></div>
                    <span class="cat-count">18 tools</span>
                </div>
                <h3 class="cat-title">File Tools</h3>
                <p class="cat-desc">Convert, compress, merge, split and manage all your files.</p>
                <div class="cat-tags">
                    <span>PDF</span><span>Converter</span><span>Compressor</span>
                </div>
            </a>

            <a href="{{ url('/tools?category=business') }}" class="category-card">
                <div class="cat-header">
                    <div class="cat-icon"><i class="bi bi-briefcase"></i></div>
                    <span class="cat-count">22 tools</span>
                </div>
                <h3 class="cat-title">Business</h3>
                <p class="cat-desc">Invoices, ledgers, contracts, expense tracking and more.</p>
                <div class="cat-tags">
                    <span>Ledger</span><span>Invoice</span><span>Contracts</span>
                </div>
            </a>

            <a href="{{ url('/tools?category=images') }}" class="category-card">
                <div class="cat-header">
                    <div class="cat-icon"><i class="bi bi-images"></i></div>
                    <span class="cat-count">14 tools</span>
                </div>
                <h3 class="cat-title">Image Tools</h3>
                <p class="cat-desc">Edit, resize, crop, convert and optimize images instantly.</p>
                <div class="cat-tags">
                    <span>Editor</span><span>Resize</span><span>Convert</span>
                </div>
            </a>

            <a href="{{ url('/tools?category=text') }}" class="category-card">
                <div class="cat-header">
                    <div class="cat-icon"><i class="bi bi-type-h1"></i></div>
                    <span class="cat-count">16 tools</span>
                </div>
                <h3 class="cat-title">Text & Writing</h3>
                <p class="cat-desc">Case converters, word counters, formatters and editors.</p>
                <div class="cat-tags">
                    <span>Formatter</span><span>Counter</span><span>Case</span>
                </div>
            </a>

            <a href="{{ url('/tools?category=code') }}" class="category-card">
                <div class="cat-header">
                    <div class="cat-icon"><i class="bi bi-code-square"></i></div>
                    <span class="cat-count">12 tools</span>
                </div>
                <h3 class="cat-title">Developer Tools</h3>
                <p class="cat-desc">JSON, Base64, code formatters, regex testers and more.</p>
                <div class="cat-tags">
                    <span>JSON</span><span>Base64</span><span>Regex</span>
                </div>
            </a>

            <a href="{{ url('/tools?category=calculators') }}" class="category-card">
                <div class="cat-header">
                    <div class="cat-icon"><i class="bi bi-calculator"></i></div>
                    <span class="cat-count">10 tools</span>
                </div>
                <h3 class="cat-title">Calculators</h3>
                <p class="cat-desc">Unit, currency, financial, percentage and scientific calculators.</p>
                <div class="cat-tags">
                    <span>Currency</span><span>Units</span><span>Finance</span>
                </div>
            </a>

            <a href="{{ url('/tools?category=generators') }}" class="category-card">
                <div class="cat-header">
                    <div class="cat-icon"><i class="bi bi-stars"></i></div>
                    <span class="cat-count">8 tools</span>
                </div>
                <h3 class="cat-title">Generators</h3>
                <p class="cat-desc">QR codes, passwords, barcodes, UUIDs and name generators.</p>
                <div class="cat-tags">
                    <span>QR Code</span><span>Password</span><span>UUID</span>
                </div>
            </a>

            <a href="{{ url('/tools?category=security') }}" class="category-card">
                <div class="cat-header">
                    <div class="cat-icon"><i class="bi bi-shield-check"></i></div>
                    <span class="cat-count">6 tools</span>
                </div>
                <h3 class="cat-title">Security</h3>
                <p class="cat-desc">Hash generators, encryption tools and security checkers.</p>
                <div class="cat-tags">
                    <span>Hash</span><span>Encrypt</span><span>Check</span>
                </div>
            </a>

            <a href="{{ url('/tools?category=social') }}" class="category-card">
                <div class="cat-header">
                    <div class="cat-icon"><i class="bi bi-share"></i></div>
                    <span class="cat-count">4 tools</span>
                </div>
                <h3 class="cat-title">Social & Marketing</h3>
                <p class="cat-desc">WhatsApp links, QR codes, bio links and social share tools.</p>
                <div class="cat-tags">
                    <span>WhatsApp</span><span>QR Code</span><span>Bio Link</span>
                </div>
            </a>

        </div>
    </section>

    {{-- ===================== FEATURED / POPULAR ===================== --}}
    <section class="section-block">
        <div class="section-header">
            <h2 class="section-title">Most Popular Tools</h2>
            <a href="{{ url('/tools?sort=popular') }}" class="section-link">See All <i class="bi bi-arrow-right"></i></a>
        </div>
        <div class="tools-list-grid">

            @php
            $popularTools = [
                ['icon'=>'bi-whatsapp','name'=>'WhatsApp Link Generator','desc'=>'Create wa.me links, QR codes & vCards for WhatsApp instantly.','category'=>'Social','url'=>'/tools/whatsapp-link-generator'],
                ['icon'=>'bi-file-earmark-pdf','name'=>'PDF Merger','desc'=>'Combine multiple PDFs into one file instantly.','category'=>'File Tools','url'=>'/tools/pdf-merger'],
                ['icon'=>'bi-image','name'=>'Image Resizer','desc'=>'Resize images to any dimension in seconds.','category'=>'Image Tools','url'=>'/tools/image-resizer'],
                ['icon'=>'bi-receipt','name'=>'Invoice Generator','desc'=>'Create professional invoices with your branding.','category'=>'Business','url'=>'/tools/invoice-generator'],
                ['icon'=>'bi-qr-code','name'=>'QR Code Generator','desc'=>'Generate QR codes for URLs, text, contacts.','category'=>'Generators','url'=>'/tools/qr-generator'],
                ['icon'=>'bi-shield-lock','name'=>'Password Generator','desc'=>'Create strong, secure passwords on demand.','category'=>'Security','url'=>'/tools/password-generator'],
            ];
            @endphp

            @foreach($popularTools as $tool)
            <a href="{{ url($tool['url']) }}" class="tool-list-card">
                <div class="tlc-icon"><i class="bi {{ $tool['icon'] }}"></i></div>
                <div class="tlc-body">
                    <h4 class="tlc-name">{{ $tool['name'] }}</h4>
                    <p class="tlc-desc">{{ $tool['desc'] }}</p>
                </div>
                <span class="tlc-cat">{{ $tool['category'] }}</span>
                <i class="bi bi-arrow-right tlc-arrow"></i>
            </a>
            @endforeach

        </div>
    </section>

@endsection