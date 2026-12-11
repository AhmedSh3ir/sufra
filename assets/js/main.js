/* =====================================================================
   Sufra Restaurant - small UI script
   - dark / light mode switch (remembered in localStorage)
   - quantity steppers
   - add-to-cart without leaving the page
   - scroll reveal + back to top
   ===================================================================== */
(function () {
    'use strict';

    /* ---------- theme ---------- */
    var root = document.documentElement;
    var toggle = document.getElementById('themeToggle');

    function setTheme(theme) {
        root.setAttribute('data-bs-theme', theme);
        try { localStorage.setItem('sufra-theme', theme); } catch (e) {}
    }

    if (toggle) {
        toggle.addEventListener('click', function () {
            setTheme(root.getAttribute('data-bs-theme') === 'dark' ? 'light' : 'dark');
        });
    }

    /* ---------- quantity steppers ---------- */
    document.querySelectorAll('.qty').forEach(function (box) {
        var input = box.querySelector('input');
        box.querySelectorAll('button').forEach(function (btn) {
            btn.addEventListener('click', function () {
                var step = btn.dataset.step === 'up' ? 1 : -1;
                var value = Math.max(0, Math.min(20, (parseInt(input.value, 10) || 0) + step));
                input.value = value;
                input.dispatchEvent(new Event('change', { bubbles: true }));
            });
        });
    });

    /* ---------- add to cart (AJAX) ---------- */
    var badge = document.getElementById('cartBadge');

    document.querySelectorAll('form.add-to-cart').forEach(function (form) {
        form.addEventListener('submit', function (event) {
            if (!window.fetch) { return; }               // very old browser: normal POST
            event.preventDefault();
            var button = form.querySelector('button[type="submit"]');
            var original = button ? button.innerHTML : '';
            if (button) { button.disabled = true; }

            fetch(form.action, {
                method: 'POST',
                body: new FormData(form),
                headers: { 'X-Requested-With': 'fetch' }
            })
                .then(function (r) { return r.json(); })
                .then(function (data) {
                    if (data && data.ok) {
                        if (badge) {
                            badge.textContent = data.count;
                            badge.classList.remove('d-none');
                        }
                        if (button) {
                            button.innerHTML = '<i class="bi bi-check2"></i>';
                            setTimeout(function () { button.innerHTML = original; button.disabled = false; }, 1200);
                        }
                        showToast(data.message || 'Added to cart');
                    } else if (button) {
                        button.disabled = false;
                        showToast((data && data.message) || 'Could not add this item');
                    }
                })
                .catch(function () { form.submit(); });
        });
    });

    /* ---------- toast ---------- */
    function showToast(message) {
        var holder = document.getElementById('toastHolder');
        if (!holder) {
            holder = document.createElement('div');
            holder.id = 'toastHolder';
            holder.className = 'toast-container position-fixed bottom-0 end-0 p-3';
            holder.style.zIndex = 1090;
            document.body.appendChild(holder);
        }
        var el = document.createElement('div');
        el.className = 'toast align-items-center border-0';
        el.setAttribute('role', 'status');
        el.innerHTML = '<div class="d-flex"><div class="toast-body"></div>' +
            '<button type="button" class="btn-close me-2 m-auto" data-bs-dismiss="toast"></button></div>';
        el.querySelector('.toast-body').textContent = message;
        holder.appendChild(el);
        var toast = new bootstrap.Toast(el, { delay: 2200 });
        toast.show();
        el.addEventListener('hidden.bs.toast', function () { el.remove(); });
    }
    window.sufraToast = showToast;

    /* ---------- reveal on scroll ---------- */
    var items = document.querySelectorAll('.reveal');
    if ('IntersectionObserver' in window) {
        var io = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    entry.target.classList.add('in');
                    io.unobserve(entry.target);
                }
            });
        }, { threshold: 0.12 });
        items.forEach(function (item) { io.observe(item); });
    } else {
        items.forEach(function (item) { item.classList.add('in'); });
    }

    /* ---------- back to top ---------- */
    var top = document.getElementById('toTop');
    if (top) {
        window.addEventListener('scroll', function () {
            top.classList.toggle('show', window.scrollY > 500);
        });
        top.addEventListener('click', function () {
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });
    }

    /* ---------- auto submit the cart quantity form ---------- */
    document.querySelectorAll('form[data-autosubmit] input[type="number"]').forEach(function (input) {
        input.addEventListener('change', function () {
            input.closest('form').submit();
        });
    });
})();
