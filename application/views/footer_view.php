<?php
defined('BASEPATH') or exit('No direct script access allowed');

$CI = &get_instance();
$seg1 = strtolower((string) $CI->uri->segment(1));
$ctrl = strtolower((string) $CI->router->fetch_class());
$isDashNav = ($ctrl === 'dashboard' || $seg1 === 'dashboard' || $seg1 === '');
$isProdNav = ($ctrl === 'product' || $seg1 === 'product');
$isUserNav = ($ctrl === 'user' || $seg1 === 'user' || $seg1 === 'users');
$isPcNav   = ($ctrl === 'photocad' || $seg1 === 'photocad');
$isMoreNav = (!$isDashNav && !$isProdNav && !$isUserNav && !$isPcNav);
?>
            </div><!-- /.adm-page-content -->

            <footer class="adm-footer">
                <span>&copy; <?= date('Y') ?> <strong>AXIS Control Center</strong></span>
                <span>Vector &amp; PhotoCAD Administration</span>
            </footer>
        </main><!-- /#main -->
    </div><!-- /.app -->

    <!-- Mobile Bottom Navigation Dock (< 992px) -->
    <nav class="fb-bottom-bar" id="fbBottomBar" aria-label="Mobile Navigation">
        <div class="fb-bot-nav-inner">
            <a href="<?= base_url('dashboard') ?>" class="fb-bot-nav-item <?= $isDashNav ? 'active' : '' ?>">
                <span class="fb-bot-nav-pill">
                    <i class="fa-solid fa-table-cells-large"></i>
                    <span>Home</span>
                </span>
            </a>
            <a href="<?= base_url('product') ?>" class="fb-bot-nav-item <?= $isProdNav ? 'active' : '' ?>">
                <span class="fb-bot-nav-pill">
                    <i class="fa-solid fa-box-open"></i>
                    <span>Products</span>
                </span>
            </a>
            <a href="<?= base_url('user') ?>" class="fb-bot-nav-item <?= $isUserNav ? 'active' : '' ?>">
                <span class="fb-bot-nav-pill">
                    <i class="fa-solid fa-users"></i>
                    <span>Users</span>
                </span>
            </a>
            <a href="<?= base_url('photocad/conversions') ?>" class="fb-bot-nav-item <?= $isPcNav ? 'active' : '' ?>">
                <span class="fb-bot-nav-pill">
                    <i class="fa-solid fa-wand-magic-sparkles"></i>
                    <span>PhotoCAD</span>
                </span>
            </a>
            <button type="button" class="fb-bot-nav-item <?= $isMoreNav ? 'active' : '' ?>" id="fbBotNavMoreBtn" aria-label="More navigation" aria-controls="side" aria-expanded="false">
                <span class="fb-bot-nav-pill">
                    <i class="fa-solid fa-bars"></i>
                    <span>More</span>
                </span>
            </button>
        </div>
    </nav>

    <!-- Bootstrap 5 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
    (function () {
        const $ = (s, r = document) => r.querySelector(s);
        const $$ = (s, r = document) => [...r.querySelectorAll(s)];

        /* ---------- Theme Toggle ---------- */
        function getTheme() {
            try { return localStorage.getItem('ax-theme') || 'light'; } catch (e) { return 'light'; }
        }
        function applyTheme(theme) {
            document.documentElement.setAttribute('data-theme', theme);
            document.documentElement.dataset.theme = theme;
            try { localStorage.setItem('ax-theme', theme); } catch (e) {}
            const themeBtn = $('#theme');
            if (themeBtn) {
                const ic = themeBtn.querySelector('i');
                if (ic) ic.className = theme === 'dark' ? 'fa-regular fa-sun' : 'fa-regular fa-moon';
            }
        }
        applyTheme(getTheme());

        const themeBtn = $('#theme');
        if (themeBtn) {
            themeBtn.addEventListener('click', function () {
                const cur = document.documentElement.dataset.theme === 'dark' ? 'dark' : 'light';
                applyTheme(cur === 'dark' ? 'light' : 'dark');
            });
        }

        /* ---------- Mobile Sidebar Drawer ---------- */
        const side = $('#side');
        const ov = $('#ov');
        const menuBtn = $('#menu');
        const closeBtn = $('#close');
        const moreBtn = $('#fbBotNavMoreBtn');

        function toggleSidebar(open) {
            if (!side || !ov) return;
            side.classList.toggle('open', open);
            ov.classList.toggle('on', open);
            if (menuBtn) menuBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
            if (moreBtn) moreBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
        }
        if (menuBtn) menuBtn.addEventListener('click', () => toggleSidebar(true));
        if (closeBtn) closeBtn.addEventListener('click', () => toggleSidebar(false));
        if (ov) ov.addEventListener('click', () => toggleSidebar(false));
        if (moreBtn) moreBtn.addEventListener('click', (e) => { e.preventDefault(); toggleSidebar(true); });

        $$('.menu a').forEach(a => {
            a.addEventListener('click', () => {
                if (window.innerWidth <= 991) toggleSidebar(false);
            });
        });

        /* ---------- Sidebar Profile Popup ---------- */
        const trigger = $('#userProfileTrigger');
        const pane = $('#userDropdownPane');
        if (trigger && pane) {
            trigger.addEventListener('click', function (e) {
                if (e.target.closest('#userDropdownPane')) return;
                e.stopPropagation();
                pane.classList.toggle('show');
            });
            document.addEventListener('click', function (e) {
                if (!pane.contains(e.target)) pane.classList.remove('show');
            });
        }

        window.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') {
                toggleSidebar(false);
                if (pane) pane.classList.remove('show');
            }
        });

        /* ---------- FilterBook Count-Up & Bar Animations ---------- */
        function countUp(el) {
            const to = Number(el.dataset.to);
            if (isNaN(to)) return;
            const t0 = performance.now();
            (function tick(t) {
                const p = Math.min((t - t0) / 1100, 1);
                const val = Math.round(to * (1 - Math.pow(1 - p, 3)));
                el.textContent = el.dataset.fmt ? val.toLocaleString('en-IN') : String(val);
                if (p < 1) requestAnimationFrame(tick);
            })(t0);
        }

        document.addEventListener('DOMContentLoaded', function () {
            $$('[data-to]').forEach(countUp);
            $$('.kpi').forEach((k, i) => setTimeout(() => k.classList.add('ready'), 120 + i * 90));
            $$('.trk i[data-w]').forEach((bar, i) => {
                setTimeout(() => { bar.style.width = bar.dataset.w + '%'; }, 240 + i * 90);
            });
        });

        /* ---------- Unified Admin AJAX List, Search, Pagination & Status Engine ---------- */
        (function initAdminAjax() {
            let activeAbort = null;
            let searchTimer = null;

            function toastMessage(icon, title) {
                if (typeof Swal === 'undefined') return;
                Swal.fire({
                    toast: true,
                    position: 'top-end',
                    icon: icon,
                    title: title,
                    showConfirmButton: false,
                    timer: 2200,
                    timerProgressBar: true
                });
            }

            function buildFormUrl(form) {
                const action = form.getAttribute('action') || window.location.pathname;
                const url = new URL(action, window.location.origin);
                const fd = new FormData(form);
                for (const [k, v] of fd.entries()) {
                    const val = String(v).trim();
                    if (val !== '') {
                        url.searchParams.set(k, val);
                    }
                }
                return url.toString();
            }

            const PANEL_SELECTOR = '.ax-wrap .ax-panel, [data-ax-ajax-panel]';

            function findMatchingPanel(doc, curPanel) {
                if (curPanel && curPanel.id) {
                    const byId = doc.getElementById(curPanel.id);
                    if (byId) return byId;
                }
                const curPanels = [...document.querySelectorAll(PANEL_SELECTOR)];
                const idx = curPanels.indexOf(curPanel);
                const nextPanels = [...doc.querySelectorAll(PANEL_SELECTOR)];
                if (idx >= 0 && nextPanels[idx]) {
                    return nextPanels[idx];
                }
                return nextPanels[0] || null;
            }

            async function axLoadPanel(url, options) {
                const opts = options || {};
                const allCurPanels = [...document.querySelectorAll(PANEL_SELECTOR)];
                const panel = (opts.targetPanel && document.contains(opts.targetPanel))
                    ? opts.targetPanel
                    : allCurPanels[0];
                if (!panel) {
                    window.location.href = url;
                    return;
                }

                if (activeAbort) {
                    activeAbort.abort();
                }
                activeAbort = new AbortController();
                panel.style.opacity = '0.55';
                panel.style.transition = 'opacity .14s ease';

                const activeEl = document.activeElement;
                const keepSearchFocus = activeEl && activeEl.matches('.ax-search input');
                const selStart = keepSearchFocus ? activeEl.selectionStart : null;
                const selEnd = keepSearchFocus ? activeEl.selectionEnd : null;
                const searchName = keepSearchFocus ? activeEl.getAttribute('name') : null;

                try {
                    const res = await fetch(url, {
                        signal: activeAbort.signal,
                        headers: { 'X-Requested-With': 'XMLHttpRequest' }
                    });
                    if (!res.ok) throw new Error('Request failed');
                    const html = await res.text();
                    const doc = new DOMParser().parseFromString(html, 'text/html');

                    if (opts.syncAllPanels) {
                        const nextPanels = [...doc.querySelectorAll(PANEL_SELECTOR)];
                        if (nextPanels.length === 0) {
                            window.location.href = url;
                            return;
                        }
                        allCurPanels.forEach(function (curP, i) {
                            const match = (curP.id && doc.getElementById(curP.id)) || nextPanels[i];
                            if (match) curP.innerHTML = match.innerHTML;
                        });
                    } else {
                        const nextPanel = findMatchingPanel(doc, panel);
                        if (!nextPanel) {
                            window.location.href = url;
                            return;
                        }
                        panel.innerHTML = nextPanel.innerHTML;
                    }

                    const curHead = document.querySelector('.ax-wrap .ax-head-title h1');
                    const nextHead = doc.querySelector('.ax-wrap .ax-head-title h1');
                    if (curHead && nextHead) {
                        curHead.textContent = nextHead.textContent;
                    }

                    if (!opts.skipPush && window.history && window.history.pushState) {
                        window.history.pushState({ axUrl: url }, '', url);
                    }

                    if (keepSearchFocus && searchName) {
                        const nextInput = panel.querySelector(`.ax-search input[name="${searchName}"]`);
                        if (nextInput) {
                            nextInput.focus({ preventScroll: true });
                            if (selStart !== null && selEnd !== null && typeof nextInput.setSelectionRange === 'function') {
                                try {
                                    nextInput.setSelectionRange(selStart, selEnd);
                                } catch (e) {}
                            }
                        }
                    }
                } catch (err) {
                    if (err && err.name === 'AbortError') return;
                    window.location.href = url;
                } finally {
                    panel.style.opacity = '';
                }
            }

            document.addEventListener('submit', function (e) {
                const form = e.target;
                if (!form || !form.matches('.ax-wrap .ax-panel .ax-toolbar, [data-ax-ajax-panel] .ax-toolbar')) return;
                if ((form.getAttribute('method') || 'GET').toUpperCase() !== 'GET') return;
                e.preventDefault();
                axLoadPanel(buildFormUrl(form), { targetPanel: form.closest(PANEL_SELECTOR) });
            });

            document.addEventListener('change', function (e) {
                const sel = e.target;
                if (!sel || !sel.matches('.ax-wrap .ax-panel .ax-filter-select, [data-ax-ajax-panel] .ax-filter-select')) return;
                const form = sel.closest('form.ax-toolbar');
                if (!form) return;
                axLoadPanel(buildFormUrl(form), { targetPanel: form.closest(PANEL_SELECTOR) });
            });

            document.addEventListener('input', function (e) {
                const inp = e.target;
                if (!inp || !inp.matches('.ax-wrap .ax-panel .ax-search input, [data-ax-ajax-panel] .ax-search input')) return;
                const form = inp.closest('form.ax-toolbar');
                if (!form) return;
                clearTimeout(searchTimer);
                searchTimer = setTimeout(function () {
                    axLoadPanel(buildFormUrl(form), { targetPanel: form.closest(PANEL_SELECTOR) });
                }, 260);
            });

            document.addEventListener('click', function (e) {
                const statusLink = e.target.closest('.ax-wrap .ax-panel a.ax-status[href*="/status/"]');
                if (statusLink) {
                    e.preventDefault();
                    if (statusLink.dataset.busy === '1') return;
                    statusLink.dataset.busy = '1';
                    statusLink.style.opacity = '0.6';

                    fetch(statusLink.href, { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
                        .then(function (r) { return r.json(); })
                        .then(function (data) {
                            if (data && data.status) {
                                const isActive = Number(data.new_status) === 1;
                                statusLink.classList.toggle('active', isActive);
                                statusLink.classList.toggle('inactive', !isActive);
                                statusLink.innerHTML = '<span class="ax-status-dot"></span>' + (isActive ? 'Active' : 'Inactive');
                                toastMessage('success', data.message || 'Status updated');
                            } else {
                                toastMessage('error', (data && data.message) || 'Could not update status');
                            }
                        })
                        .catch(function () {
                            toastMessage('error', 'Failed to update status');
                        })
                        .finally(function () {
                            statusLink.dataset.busy = '0';
                            statusLink.style.opacity = '';
                        });
                    return;
                }

                const ajaxNav = e.target.closest('.ax-wrap .ax-panel .ax-pill-link, .ax-wrap .ax-panel .ax-foot a.page-link, .ax-wrap .ax-panel .ax-search a, [data-ax-ajax-panel] .ax-foot a.page-link');
                if (ajaxNav && ajaxNav.href && !ajaxNav.getAttribute('href').startsWith('#') && !ajaxNav.closest('.disabled')) {
                    e.preventDefault();
                    axLoadPanel(ajaxNav.href, { targetPanel: ajaxNav.closest(PANEL_SELECTOR) });
                }
            });

            window.addEventListener('popstate', function () {
                if (document.querySelector(PANEL_SELECTOR)) {
                    axLoadPanel(window.location.href, { skipPush: true, syncAllPanels: true });
                }
            });

            // Always hoist Bootstrap modals directly under document.body so no parent stacking context traps them behind .modal-backdrop
            document.addEventListener('show.bs.modal', function (e) {
                if (e.target && e.target.parentNode !== document.body) {
                    document.body.appendChild(e.target);
                }
            });
        })();
    })();

    /* ---------- Global SweetAlert Delete Confirmation ---------- */
    function confirmDelete(url, itemName = 'this item') {
        Swal.fire({
            title: 'Are you sure?',
            text: `You want to delete ${itemName}? This cannot be undone!`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#ff6b35',
            cancelButtonColor: '#64748b',
            confirmButtonText: '<i class="fa-solid fa-trash me-1"></i> Yes, delete it',
            cancelButtonText: 'Cancel',
            reverseButtons: true
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = url;
            }
        });
        return false;
    }

    <?php if ($this->session->flashdata('success')): ?>
    Swal.fire({
        toast: true,
        position: 'top-end',
        icon: 'success',
        title: '<?= addslashes($this->session->flashdata('success')) ?>',
        showConfirmButton: false,
        timer: 3200,
        timerProgressBar: true
    });
    <?php endif; ?>

    <?php if ($this->session->flashdata('error')): ?>
    Swal.fire({
        icon: 'error',
        title: 'Notice',
        html: '<?= addslashes($this->session->flashdata('error')) ?>',
        confirmButtonColor: '#ff6b35'
    });
    <?php endif; ?>
    </script>
</body>
</html>
