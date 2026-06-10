/* ============================================================
   TOOLHUB — app.js
   jQuery interactions for layout, search, sidebar
   ============================================================ */

$(document).ready(function () {

    /* ========================================================
       SIDEBAR — Mobile open/close
    ======================================================== */
    $('#mobileSidebarOpen').on('click', function () {
        $('#sidebar').addClass('open');
        $('#sidebarOverlay').addClass('active');
        $('body').css('overflow', 'hidden');
    });

    function closeSidebar() {
        $('#sidebar').removeClass('open');
        $('#sidebarOverlay').removeClass('active');
        $('body').css('overflow', '');
    }

    $('#sidebarToggle').on('click', closeSidebar);
    $('#sidebarOverlay').on('click', closeSidebar);

    /* ========================================================
       SIDEBAR — Desktop collapse/expand
    ======================================================== */
    $('#sidebarCollapseBtn').on('click', function () {
        $('body').toggleClass('sidebar-collapsed');
        const isCollapsed = $('body').hasClass('sidebar-collapsed');
        localStorage.setItem('sidebar_collapsed', isCollapsed ? '1' : '0');
    });

    // Restore collapse state on load
    if (localStorage.getItem('sidebar_collapsed') === '1') {
        $('body').addClass('sidebar-collapsed');
    }

    /* ========================================================
       SIDEBAR — Live search filter
    ======================================================== */
    $('#sidebarSearch').on('input', function () {
        const q = $(this).val().toLowerCase().trim();

        if (q === '') {
            $('.nav-item, .nav-label').show();
            return;
        }

        // Hide all labels first
        $('.nav-label').hide();

        $('.nav-item').each(function () {
            const name = $(this).find('span').first().text().toLowerCase();
            if (name.includes(q)) {
                $(this).show();
            } else {
                $(this).hide();
            }
        });
    });

    /* ========================================================
       GLOBAL SEARCH — Topbar
    ======================================================== */

    // Tool data for search (extend as needed)
    const toolData = [
        { name: 'File Converter',     icon: 'bi-file-earmark-arrow-right', cat: 'File Tools',   url: '/tools/file-converter' },
        { name: 'PDF Merger',         icon: 'bi-file-earmark-pdf',         cat: 'File Tools',   url: '/tools/pdf-merger' },
        { name: 'PDF Splitter',       icon: 'bi-scissors',                  cat: 'File Tools',   url: '/tools/pdf-splitter' },
        { name: 'Image Editor',       icon: 'bi-image',                    cat: 'Image Tools',  url: '/tools/image-editor' },
        { name: 'Image Resizer',      icon: 'bi-aspect-ratio',             cat: 'Image Tools',  url: '/tools/image-resizer' },
        { name: 'Background Remover', icon: 'bi-magic',                    cat: 'Image Tools',  url: '/tools/bg-remover' },
        { name: 'Ledger',             icon: 'bi-journal-text',             cat: 'Business',     url: '/tools/ledger' },
        { name: 'Invoice Generator',  icon: 'bi-receipt',                  cat: 'Business',     url: '/tools/invoice-generator' },
        { name: 'Expense Tracker',    icon: 'bi-graph-down-arrow',         cat: 'Business',     url: '/tools/expense-tracker' },
        { name: 'Contract Builder',   icon: 'bi-file-earmark-check',       cat: 'Business',     url: '/tools/contract-builder' },
        { name: 'Payroll Calculator', icon: 'bi-people',                   cat: 'Business',     url: '/tools/payroll' },
        { name: 'JSON Formatter',     icon: 'bi-braces',                   cat: 'Developer',    url: '/tools/json-tools' },
        { name: 'Code Formatter',     icon: 'bi-code-slash',               cat: 'Developer',    url: '/tools/code-formatter' },
        { name: 'Base64 Encoder',     icon: 'bi-lock',                     cat: 'Developer',    url: '/tools/base64' },
        { name: 'Regex Tester',       icon: 'bi-regex',                    cat: 'Developer',    url: '/tools/regex-tester' },
        { name: 'Calculator',         icon: 'bi-calculator',               cat: 'Calculators',  url: '/tools/calculator' },
        { name: 'Unit Converter',     icon: 'bi-arrow-left-right',         cat: 'Calculators',  url: '/tools/unit-converter' },
        { name: 'Currency Converter', icon: 'bi-currency-exchange',        cat: 'Calculators',  url: '/tools/currency-converter' },
        { name: 'Loan Calculator',    icon: 'bi-bank',                     cat: 'Calculators',  url: '/tools/loan-calculator' },
        { name: 'QR Code Generator',  icon: 'bi-qr-code',                  cat: 'Generators',   url: '/tools/qr-generator' },
        { name: 'Password Generator', icon: 'bi-shield-lock',              cat: 'Security',     url: '/tools/password-generator' },
        { name: 'Hash Generator',     icon: 'bi-hash',                     cat: 'Security',     url: '/tools/hash-generator' },
        { name: 'Word Counter',       icon: 'bi-input-cursor-text',        cat: 'Text Tools',   url: '/tools/word-counter' },
        { name: 'Text Tools',         icon: 'bi-type',                     cat: 'Text Tools',   url: '/tools/text-tools' },
        { name: 'File Compressor',    icon: 'bi-file-zip',                 cat: 'File Tools',   url: '/tools/compressor' },
        { name: 'Color Picker',       icon: 'bi-palette',                  cat: 'Utilities',    url: '/tools/color-picker' },
        { name: 'Barcode Generator',  icon: 'bi-upc',                      cat: 'Generators',   url: '/tools/barcode' },
        { name: 'UUID Generator',     icon: 'bi-fingerprint',              cat: 'Generators',   url: '/tools/uuid' },
        { name: 'Watermark Tool',     icon: 'bi-water',                    cat: 'Image Tools',  url: '/tools/watermark' },
        { name: 'Image Converter',    icon: 'bi-file-image',               cat: 'Image Tools',  url: '/tools/image-converter' },
    ];

    let searchTimeout;

    $('#globalSearch').on('input', function () {
        clearTimeout(searchTimeout);
        const q = $(this).val().trim();

        if (q.length < 2) {
            $('#searchOverlay').addClass('d-none');
            return;
        }

        searchTimeout = setTimeout(function () {
            const query = q.toLowerCase();
            const results = toolData.filter(t =>
                t.name.toLowerCase().includes(query) ||
                t.cat.toLowerCase().includes(query)
            ).slice(0, 8);

            $('#searchQuery').text(q);
            const $list = $('#searchResultsList').empty();

            if (results.length === 0) {
                $list.append(`
                    <div class="search-result-item">
                        <i class="bi bi-x-circle"></i>
                        <div>
                            <div class="sri-name">No tools found</div>
                            <div class="sri-cat">Try a different keyword</div>
                        </div>
                    </div>
                `);
            } else {
                results.forEach(function (tool) {
                    $list.append(`
                        <a href="${tool.url}" class="search-result-item">
                            <i class="bi ${tool.icon}"></i>
                            <div>
                                <div class="sri-name">${tool.name}</div>
                                <div class="sri-cat">${tool.cat}</div>
                            </div>
                        </a>
                    `);
                });
            }

            $('#searchOverlay').removeClass('d-none');
        }, 220);
    });

    // Close search overlay
    $('#closeSearch').on('click', function () {
        $('#searchOverlay').addClass('d-none');
        $('#globalSearch').val('');
    });

    // Close on click outside
    $(document).on('click', function (e) {
        if (!$(e.target).closest('.topbar-search, #searchOverlay').length) {
            $('#searchOverlay').addClass('d-none');
        }
    });

    // Navigate to first result on Enter
    $('#globalSearch').on('keydown', function (e) {
        if (e.key === 'Enter') {
            const $first = $('#searchResultsList .search-result-item[href]').first();
            if ($first.length) {
                window.location.href = $first.attr('href');
            }
        }
        if (e.key === 'Escape') {
            $('#searchOverlay').addClass('d-none');
            $(this).val('');
        }
    });

    /* ========================================================
       KEYBOARD SHORTCUT — Ctrl+K / Cmd+K for search
    ======================================================== */
    $(document).on('keydown', function (e) {
        if ((e.ctrlKey || e.metaKey) && e.key === 'k') {
            e.preventDefault();
            $('#globalSearch').focus().select();
        }
    });

    /* ========================================================
       ACTIVE NAV ITEM — highlight from URL
    ======================================================== */
    const currentPath = window.location.pathname;
    $('.nav-item').each(function () {
        const href = $(this).attr('href');
        if (href && href !== '/' && currentPath.startsWith(href)) {
            $(this).addClass('active');
        }
    });

    /* ========================================================
       TOOL CARD — hover state ripple (subtle)
    ======================================================== */
    $(document).on('mouseenter', '.tool-catalog-card, .category-card, .quick-card', function () {
        $(this).css('will-change', 'transform');
    }).on('mouseleave', '.tool-catalog-card, .category-card, .quick-card', function () {
        $(this).css('will-change', 'auto');
    });

    /* ========================================================
       STAGGERED CARD ENTRANCE ANIMATION
    ======================================================== */
    function animateCards($cards) {
        $cards.each(function (i) {
            const $card = $(this);
            $card.css({ opacity: 0, transform: 'translateY(16px)' });
            setTimeout(function () {
                $card.css({
                    transition: 'opacity 0.3s ease, transform 0.3s ease',
                    opacity: 1,
                    transform: 'translateY(0)'
                });
            }, i * 40);
        });
    }

    // Animate on page load
    animateCards($('.tool-catalog-card, .category-card, .quick-card, .tool-list-card, .stat-card'));

    /* ========================================================
       TOOLTIP INIT (Bootstrap)
    ======================================================== */
    $('[title]').not('[data-bs-toggle]').each(function () {
        new bootstrap.Tooltip(this, { trigger: 'hover', delay: { show: 400, hide: 0 } });
    });

});