@php $seoGlobal = \App\Models\SeoSetting::current(); @endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" type="image/png" href="{{ asset('frontend/assets/logo.png') }}?v=2">
    <link rel="shortcut icon" type="image/png" href="{{ asset('frontend/assets/logo.png') }}?v=2">
    <link rel="apple-touch-icon" href="{{ asset('frontend/assets/logo.png') }}?v=2">
    <x-seo-head :slug="$seoSlug ?? request()->path()" />
    @stack('head')
    <style>
        /* Visible border & focus state for main AND expandable top search boxes */
        .ecobazar-search-box {
            border: 1.5px solid #cbd5e1 !important;
            border-radius: 6px !important;
            background-color: #ffffff !important;
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
        }
        .ecobazar-search-box:focus-within {
            border-color: #00b207 !important;
            box-shadow: 0 0 0 3px rgba(0, 178, 7, 0.14) !important;
        }
        .ecobazar-search-box input {
            border: none !important;
            outline: none !important;
            box-shadow: none !important;
            background: transparent !important;
        }
        .ecobazar-search-box button {
            border-top-left-radius: 0 !important;
            border-bottom-left-radius: 0 !important;
        }
        input.ecobazar-expandable-input {
            border: 1.5px solid #cbd5e1 !important;
            border-radius: 6px !important;
            background-color: #ffffff !important;
            padding: 8px 12px !important;
            outline: none !important;
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
        }
        input.ecobazar-expandable-input:focus {
            border-color: #00b207 !important;
            box-shadow: 0 0 0 3px rgba(0, 178, 7, 0.14) !important;
        }

        /* Live Search Autocomplete Dropdown */
        #ecoLiveSearchMenu {
            position: absolute;
            z-index: 99999;
            background: #ffffff;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            box-shadow: 0 18px 40px rgba(15, 23, 42, 0.16);
            display: none;
            overflow: hidden;
            font-family: 'Poppins', system-ui, -apple-system, sans-serif;
            max-height: 460px;
            overflow-y: auto;
        }
        #ecoLiveSearchMenu .eco-ls-sec {
            padding: 8px 14px 4px;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            color: #6b7280;
            background: #f9fafb;
            border-bottom: 1px solid #f3f4f6;
        }
        #ecoLiveSearchMenu .eco-ls-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 9px 14px;
            text-decoration: none;
            color: #111827;
            border-bottom: 1px solid #f3f4f6;
            font-size: 13.5px;
            transition: background 0.12s ease;
        }
        #ecoLiveSearchMenu .eco-ls-item:hover,
        #ecoLiveSearchMenu .eco-ls-item.active {
            background: #f0fdf4;
            color: #00b207;
        }
        #ecoLiveSearchMenu .eco-ls-thumb {
            width: 38px;
            height: 38px;
            object-fit: contain;
            border-radius: 6px;
            border: 1px solid #f3f4f6;
            background: #fff;
            flex-shrink: 0;
        }
        #ecoLiveSearchMenu .eco-ls-price {
            margin-left: auto;
            font-weight: 700;
            color: #00b207;
            font-size: 13px;
            white-space: nowrap;
        }
        #ecoLiveSearchMenu .eco-ls-footer {
            display: block;
            text-align: center;
            padding: 10px;
            background: #f9fafb;
            color: #00b207;
            font-weight: 600;
            font-size: 13px;
            text-decoration: none;
        }
        #ecoLiveSearchMenu .eco-ls-footer:hover {
            background: #ecfdf5;
        }
        #ecoLiveSearchMenu mark {
            background: #dcfce7;
            color: #166534;
            padding: 0 2px;
            border-radius: 3px;
        }
            /* Dynamic Navbar Active Page Indicator */
        .eco-nav-inactive {
            color: #666666 !important;
            font-weight: 500 !important;
            transition: color 0.15s ease;
        }
        .eco-nav-inactive:hover {
            color: #00b207 !important;
        }
        .eco-nav-active {
            color: #00b207 !important;
            font-weight: 600 !important;
        }
    </style>
</head>
<body class="@yield('body_class')">
    {!! $seoGlobal->body_open_scripts !!}
    @yield('content')

    <div id="ecoLiveSearchMenu" role="listbox" aria-label="Search suggestions"></div>

    <script>
        (function () {
            const HOME_URL = @json(route('frontend.home'));
            const CONTACT_URL = @json(route('frontend.contact'));
            const BLOG_URL = @json(route('frontend.blog'));
            const LIVE_SEARCH_URL = @json(route('frontend.search.live'));
            const FULL_SEARCH_URL = @json(route('frontend.search'));

            // 1. Disable "Home -> Home 1" dropdown across all pages
            function disableHomeDropdown() {
                document.querySelectorAll('nav a, nav button, header a, header button, .nav-link, .menu-item a').forEach(function (el) {
                    const text = (el.textContent || '').replace(/\s+/g, ' ').trim();
                    if (/^home$/i.test(text)) {
                        // Remove any dropdown arrow icon inside the Home trigger
                        el.querySelectorAll('svg, i, img[src*="arrow" i], img[src*="down" i], .caret, .arrow').forEach(function (ic) {
                            ic.remove();
                        });
                        // Turn into direct link to Home
                        if (el.tagName === 'A') {
                            el.setAttribute('href', HOME_URL);
                            el.removeAttribute('data-bs-toggle');
                            el.removeAttribute('data-toggle');
                        } else {
                            el.addEventListener('click', function (e) {
                                e.preventDefault();
                                e.stopImmediatePropagation();
                                window.location.href = HOME_URL;
                            }, true);
                        }
                        // Remove the sibling dropdown menu containing "Home 1"
                        const parent = el.closest('li, .dropdown, .relative, .group, .nav-item') || el.parentElement;
                        if (parent) {
                            parent.querySelectorAll('ul, .dropdown-menu, [class*="dropdown"], [class*="submenu"]').forEach(function (menu) {
                                if (menu !== el && /home\s*1/i.test(menu.textContent || '')) {
                                    menu.remove();
                                }
                            });
                            parent.classList.remove('dropdown', 'group');
                        }
                    }
                });
            }

            // 2. Apply visible borders to main AND expandable top search inputs + attach live search
            const menu = document.getElementById('ecoLiveSearchMenu');
            let activeInput = null;
            let activeIndex = -1;
            let debounceTimer = null;

            function escapeHtml(str) {
                return String(str).replace(/[&<>"']/g, s => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[s]));
            }

            function highlight(text, q) {
                const safe = escapeHtml(text);
                if (!q) return safe;
                const escQ = q.replace(/[.*+?^${}()|[\]\\]/g, '\\$&');
                return safe.replace(new RegExp('(' + escQ + ')', 'ig'), '<mark>$1</mark>');
            }

            function positionMenu(input) {
                const target = input.closest('.ecobazar-search-box') || input;
                const rect = target.getBoundingClientRect();
                menu.style.left = (rect.left + window.scrollX) + 'px';
                menu.style.top = (rect.bottom + window.scrollY + 6) + 'px';
                menu.style.width = Math.max(rect.width, 300) + 'px';
            }

            function renderResults(data, input) {
                const q = data.query || '';
                let html = '';

                if (data.products && data.products.length) {
                    html += '<div class="eco-ls-sec">Products</div>';
                    data.products.forEach(function (p) {
                        html += '<a class="eco-ls-item" href="' + escapeHtml(p.url) + '">'
                             + '<img class="eco-ls-thumb" src="' + escapeHtml(p.image) + '" alt="">'
                             + '<span>' + highlight(p.title, q) + '</span>'
                             + '<span class="eco-ls-price">' + escapeHtml(p.price || '') + '</span>'
                             + '</a>';
                    });
                }

                if (data.categories && data.categories.length) {
                    html += '<div class="eco-ls-sec">Categories</div>';
                    data.categories.forEach(function (c) {
                        html += '<a class="eco-ls-item" href="' + escapeHtml(c.url) + '">'
                             + '<span>📁 ' + highlight(c.name, q) + '</span>'
                             + '</a>';
                    });
                }

                if (data.pages && data.pages.length) {
                    html += '<div class="eco-ls-sec">Store Pages</div>';
                    data.pages.forEach(function (pg) {
                        html += '<a class="eco-ls-item" href="' + escapeHtml(pg.url) + '">'
                             + '<span>🔗 ' + highlight(pg.title, q) + '</span>'
                             + '</a>';
                    });
                }

                if (!html) {
                    html = '<div style="padding:16px;text-align:center;color:#6b7280;font-size:13px;">No matches found for &ldquo;' + escapeHtml(q) + '&rdquo;</div>';
                }

                html += '<a class="eco-ls-footer" href="' + FULL_SEARCH_URL + '?q=' + encodeURIComponent(q) + '">View all search results' + (q ? ' for &ldquo;' + escapeHtml(q) + '&rdquo;' : '') + ' &rarr;</a>';

                menu.innerHTML = html;
                positionMenu(input);
                menu.style.display = 'block';
                activeIndex = -1;
            }

            function fetchSuggestions(input) {
                const q = input.value.trim();
                clearTimeout(debounceTimer);
                debounceTimer = setTimeout(function () {
                    fetch(LIVE_SEARCH_URL + '?q=' + encodeURIComponent(q), {
                        headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
                    })
                    .then(r => r.json())
                    .then(data => {
                        if (activeInput === input) renderResults(data, input);
                    })
                    .catch(() => {});
                }, 180);
            }

            function bindSearchInputs() {
                document.querySelectorAll('input[type="search"], input[placeholder*="Search" i]').forEach(function (inp) {
                    if (inp.dataset.ecoSearchBound || inp.closest('#dynamicShopApp, #dynamicBlogApp, .dblog-sidebar, #dynamicShop2App, aside, .dshop-sidebar, .dshop2-bar')) return;
                    inp.dataset.ecoSearchBound = '1';
                    inp.setAttribute('autocomplete', 'off');

                    // Apply border to wrapper (if paired with button) OR directly to expandable input
                    let el = inp.parentElement;
                    let wrapped = false;
                    for (let i = 0; i < 3 && el; i++) {
                        const btn = el.querySelector('button');
                        if (btn && !el.querySelector('img[src*="logo.png"]')) {
                            el.classList.add('ecobazar-search-box');
                            wrapped = true;
                            btn.addEventListener('click', function (e) {
                                e.preventDefault();
                                window.location.href = FULL_SEARCH_URL + '?q=' + encodeURIComponent(inp.value.trim());
                            });
                            break;
                        }
                        el = el.parentElement;
                    }
                    if (!wrapped) {
                        inp.classList.add('ecobazar-expandable-input');
                    }

                    // Handle parent <form> submit
                    const form = inp.closest('form');
                    if (form && !form.action.includes('/search')) {
                        form.addEventListener('submit', function (e) {
                            e.preventDefault();
                            window.location.href = FULL_SEARCH_URL + '?q=' + encodeURIComponent(inp.value.trim());
                        });
                    }

                    inp.addEventListener('focus', function () {
                        activeInput = inp;
                        fetchSuggestions(inp);
                    });

                    inp.addEventListener('input', function () {
                        activeInput = inp;
                        fetchSuggestions(inp);
                    });

                    inp.addEventListener('keydown', function (e) {
                        const items = menu.querySelectorAll('.eco-ls-item');
                        if (e.key === 'ArrowDown' && items.length) {
                            e.preventDefault();
                            activeIndex = (activeIndex + 1) % items.length;
                            items.forEach((it, idx) => it.classList.toggle('active', idx === activeIndex));
                        } else if (e.key === 'ArrowUp' && items.length) {
                            e.preventDefault();
                            activeIndex = (activeIndex - 1 + items.length) % items.length;
                            items.forEach((it, idx) => it.classList.toggle('active', idx === activeIndex));
                        } else if (e.key === 'Enter') {
                            e.preventDefault();
                            if (activeIndex >= 0 && items[activeIndex]) {
                                window.location.href = items[activeIndex].getAttribute('href');
                            } else {
                                window.location.href = FULL_SEARCH_URL + '?q=' + encodeURIComponent(inp.value.trim());
                            }
                        } else if (e.key === 'Escape') {
                            menu.style.display = 'none';
                        }
                    });
                });
            }

            document.addEventListener('click', function (e) {
                if (activeInput && !menu.contains(e.target) && !activeInput.contains(e.target) && !(activeInput.closest('.ecobazar-search-box') && activeInput.closest('.ecobazar-search-box').contains(e.target))) {
                    menu.style.display = 'none';
                }
            });

            window.addEventListener('resize', function () {
                if (activeInput && menu.style.display === 'block') positionMenu(activeInput);
            });

            // 1b. Disable "Blog -> Blog Grid" dropdown and link Blog directly to /blog across all pages
            function disableBlogDropdown() {
                document.querySelectorAll('nav a, nav button, nav span, header a, header button, header span, .nav-link, .menu-item a').forEach(function (el) {
                    const text = (el.textContent || '').replace(/\s+/g, ' ').trim();
                    if (!/^blog$/i.test(text)) return;
                    if (el.closest('footer')) return;

                    // Remove down-arrow / chevron icon inside or right next to Blog
                    el.querySelectorAll('svg, i, img[src*="arrow" i], img[src*="down" i], .caret, .arrow').forEach(function (ic) {
                        ic.remove();
                    });
                    if (el.nextElementSibling && /^(SVG|I|IMG)$/.test(el.nextElementSibling.tagName)) {
                        const ns = el.nextElementSibling;
                        if (ns.tagName !== 'IMG' || /arrow|down/i.test(ns.getAttribute('src') || '')) {
                            ns.remove();
                        }
                    }

                    // Link directly to /blog
                    if (el.tagName === 'A') {
                        el.setAttribute('href', BLOG_URL);
                        el.removeAttribute('data-bs-toggle');
                        el.removeAttribute('data-toggle');
                    } else {
                        el.style.cursor = 'pointer';
                        el.addEventListener('click', function (e) {
                            e.preventDefault();
                            e.stopImmediatePropagation();
                            window.location.href = BLOG_URL;
                        }, true);
                    }

                    // Remove "Blog Grid" / Blog dropdown submenu container
                    const parent = el.closest('li, .dropdown, .relative, .group, .nav-item') || el.parentElement;
                    if (parent) {
                        parent.querySelectorAll('ul, .dropdown-menu, [class*="dropdown"], [class*="submenu"]').forEach(function (menu) {
                            if (menu !== el && /blog\s*grid|blog/i.test(menu.textContent || '')) {
                                menu.remove();
                            }
                        });
                        // Also remove any sibling arrow icon inside parent trigger wrapper
                        parent.querySelectorAll(':scope > svg, :scope > i, :scope > img[src*="arrow" i], :scope > img[src*="down" i]').forEach(function (ic) {
                            ic.remove();
                        });
                        parent.classList.remove('dropdown', 'group');
                    }
                });
            }

            disableHomeDropdown();
            // 1c. Ensure "Contact Us" link appears right after "About Us" in the navbar on every page
            function ensureContactNavLink() {
                const isContactPage = window.location.pathname.replace(/\/+$/, '') === '/contact';

                document.querySelectorAll('header nav, nav, header').forEach(function (container) {
                    if (container.closest('footer')) return;

                    const links = Array.from(container.querySelectorAll('a'));
                    const aboutLink = links.find(function (a) {
                        return !a.closest('footer') && /^about(\s+us)?$/i.test((a.textContent || '').replace(/\s+/g, ' ').trim());
                    });
                    if (!aboutLink) return;

                    // Check if Contact already exists inside this same nav bar
                    const navGroup = aboutLink.closest('ul, nav') || aboutLink.parentElement?.parentElement || container;
                    const existingContact = Array.from(navGroup.querySelectorAll('a')).find(function (a) {
                        return !a.closest('footer') && /^contact(\s+us)?$/i.test((a.textContent || '').replace(/\s+/g, ' ').trim());
                    });
                    if (existingContact) {
                        existingContact.setAttribute('href', CONTACT_URL);
                        if (isContactPage) existingContact.style.color = '#00b207';
                        return;
                    }

                    const aboutWrapper = aboutLink.parentElement && aboutLink.parentElement.tagName === 'LI'
                        ? aboutLink.parentElement
                        : aboutLink;

                    const cloned = aboutWrapper.cloneNode(true);
                    const contactLink = cloned.tagName === 'A' ? cloned : cloned.querySelector('a');
                    if (!contactLink) return;

                    contactLink.setAttribute('href', CONTACT_URL);
                    contactLink.textContent = 'Contact Us';
                    contactLink.classList.remove('active');
                    if (isContactPage) {
                        contactLink.style.color = '#00b207';
                        contactLink.style.fontWeight = '600';
                    }

                    aboutWrapper.insertAdjacentElement('afterend', cloned);
                });
            }

            disableBlogDropdown();
            // 1d. Dynamically highlight the active navbar link (Home, Shop, Pages, Blog, About Us, Contact Us)
            function syncNavbarActiveState() {
                const path = (window.location.pathname || '/').replace(/\/+$/, '') || '/';

                let activeKey = '';
                if (path === '/' || path === '/home') activeKey = 'home';
                else if (path === '/shop' || path === '/shop-2' || path.startsWith('/product') || path === '/search') activeKey = 'shop';
                else if (path === '/cart' || path === '/checkout' || path === '/wishlist') activeKey = 'pages';
                else if (path === '/blog' || path.startsWith('/blog/')) activeKey = 'blog';
                else if (path === '/about' || path.startsWith('/about/')) activeKey = 'about';
                else if (path === '/contact' || path.startsWith('/contact/')) activeKey = 'contact';

                const matchers = {
                    home: /^home$/i,
                    shop: /^shop$/i,
                    pages: /^pages$/i,
                    blog: /^blog$/i,
                    about: /^about(\s+us)?$/i,
                    contact: /^contact(\s+us)?$/i,
                };

                document.querySelectorAll('header nav a, header nav button, nav a, nav button, header a').forEach(function (el) {
                    if (el.closest('footer, .dropdown-menu, [class*="dropdown-menu"], [class*="submenu"]')) return;
                    const text = (el.textContent || '').replace(/\s+/g, ' ').trim();

                    let key = null;
                    for (const [k, rx] of Object.entries(matchers)) {
                        if (rx.test(text)) { key = k; break; }
                    }
                    if (!key) return;

                    // Strip hardcoded green/active utility classes & inline colors
                    el.classList.remove('active', 'text-green-600', 'text-green-500', 'text-[#00B207]', 'text-[#00b207]', 'font-semibold', 'font-bold', 'eco-nav-active', 'eco-nav-inactive');
                    el.style.removeProperty('color');
                    el.style.removeProperty('font-weight');

                    if (key === activeKey) {
                        el.classList.add('eco-nav-active');
                        el.setAttribute('aria-current', 'page');
                    } else {
                        el.classList.add('eco-nav-inactive');
                        el.removeAttribute('aria-current');
                    }
                });
            }

            ensureContactNavLink();
            syncNavbarActiveState();
            bindSearchInputs();

            // Re-apply if an expandable search bar is dynamically toggled/injected
            new MutationObserver(bindSearchInputs).observe(document.body, { childList: true, subtree: true });
        })();
    </script>

    
    {{-- Universal Expandable Top Search Bar (triggered by header search icon on /about, /shop, /contact, etc.) --}}
    <div id="ecoExpandableSearchOverlay" style="display:none;position:fixed;top:0;left:0;right:0;z-index:99990;background:#ffffff;border-bottom:1px solid #e5e7eb;box-shadow:0 14px 36px rgba(15,23,42,.14);padding:16px 20px;">
        <div style="max-width:780px;margin:0 auto;display:flex;align-items:center;gap:10px;">
            <form action="{{ route('frontend.shop') }}" method="GET" style="flex:1;display:flex;border:1.5px solid #cbd5e1;border-radius:8px;overflow:hidden;background:#fff;" class="ecobazar-search-box">
                <input type="text" id="ecoExpandableSearchInput" name="q" placeholder="Search organic products, categories, or pages..." style="flex:1;padding:11px 14px;font-size:14.5px;border:none;outline:none;">
                <button type="submit" style="background:#00b207;color:#fff;border:none;padding:0 22px;font-weight:600;font-size:14px;cursor:pointer;">Search</button>
            </form>
            <button type="button" id="ecoExpandableSearchClose" aria-label="Close search" style="width:40px;height:40px;border-radius:50%;border:1px solid #e5e7eb;background:#f9fafb;font-size:20px;cursor:pointer;line-height:1;">&times;</button>
        </div>
    </div>
    <script>
        (function () {
            const overlay = document.getElementById('ecoExpandableSearchOverlay');
            const input = document.getElementById('ecoExpandableSearchInput');
            const closeBtn = document.getElementById('ecoExpandableSearchClose');
            if (!overlay || !input) return;

            function openSearchBar(e) {
                if (e) { e.preventDefault(); e.stopPropagation(); }
                overlay.style.display = 'block';
                setTimeout(() => input.focus(), 30);
            }
            function closeSearchBar() {
                overlay.style.display = 'none';
                const m = document.getElementById('ecoLiveSearchMenu');
                if (m) m.style.display = 'none';
            }

            if (closeBtn) closeBtn.addEventListener('click', closeSearchBar);
            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape' && overlay.style.display === 'block') closeSearchBar();
            });
            document.addEventListener('click', function (e) {
                if (overlay.style.display !== 'block') return;
                const menu = document.getElementById('ecoLiveSearchMenu');
                if (!overlay.contains(e.target) && !(menu && menu.contains(e.target))) {
                    closeSearchBar();
                }
            });

            // Bind every header search icon button (magnifying glass / searchicon.png / search toggle)
            document.querySelectorAll('header button, header a, nav button, nav a, header img[src*="search" i], nav img[src*="search" i]').forEach(function (el) {
                const trigger = el.tagName === 'IMG' ? (el.closest('button, a') || el) : el;
                if (trigger.dataset.ecoExpandBound || trigger.closest('.ecobazar-search-box, #ecoExpandableSearchOverlay')) return;

                const isSearchImg = trigger.tagName === 'IMG' || !!trigger.querySelector('img[src*="search" i]');
                const isSearchSvg = !!trigger.querySelector('svg') && /search/i.test((trigger.getAttribute('aria-label') || '') + ' ' + (trigger.getAttribute('title') || '') + ' ' + (trigger.className || '') + ' ' + (trigger.id || ''));
                const isSearchClass = /search[-_]?(btn|icon|toggle|trigger)/i.test((trigger.className || '') + ' ' + (trigger.id || ''));

                if (isSearchImg || isSearchSvg || isSearchClass) {
                    trigger.dataset.ecoExpandBound = '1';
                    trigger.style.cursor = 'pointer';
                    trigger.addEventListener('click', openSearchBar, true);
                }
            });

            // Keep header cart & wishlist count badges synced from localStorage across all pages
            function syncHeaderCounters() {
                try {
                    const cart = JSON.parse(localStorage.getItem('cart') || '[]');
                    const wish = JSON.parse(localStorage.getItem('wishlist') || '[]');
                    const cartQty = cart.reduce((s, i) => s + Number(i.qty || i.quantity || 1), 0);
                    const cartSum = cart.reduce((s, i) => s + (Number(i.price || 0) * Number(i.qty || i.quantity || 1)), 0);

                    document.querySelectorAll('#cart-count, .cart-count, [data-cart-count]').forEach(el => el.textContent = cartQty);
                    document.querySelectorAll('#wishlist-count, .wishlist-count, [data-wishlist-count]').forEach(el => el.textContent = wish.length);
                    document.querySelectorAll('#cart-total, .cart-total, [data-cart-total]').forEach(el => el.textContent = '$' + cartSum.toFixed(2));
                } catch {}
            }
            syncHeaderCounters();
            window.addEventListener('storage', syncHeaderCounters);
        })();
    </script>
    @stack('scripts')
    {!! $seoGlobal->body_close_scripts !!}
</body>
</html>
