document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.toast').forEach(function (toast) { new bootstrap.Toast(toast).show(); });

    document.querySelectorAll('[data-theme-toggle]').forEach(function (button) {
        function updateLabel() {
            const label = 'Ganti ke mode ' + (document.documentElement.dataset.bsTheme === 'dark' ? 'terang' : 'gelap');
            button.setAttribute('aria-label', label);
            button.title = label;
        }
        button.addEventListener('click', function () {
            const theme = document.documentElement.dataset.bsTheme === 'dark' ? 'light' : 'dark';
            document.documentElement.dataset.bsTheme = theme;
            try { localStorage.setItem('theme', theme); } catch (error) {}
            updateLabel();
        });
        updateLabel();
    });

    document.querySelectorAll('[data-password-toggle]').forEach(function (button) {
        const input = document.getElementById(button.getAttribute('aria-controls'));
        button.addEventListener('click', function () {
            const visible = input.type === 'password';
            input.type = visible ? 'text' : 'password';
            button.setAttribute('aria-pressed', String(visible));
            button.setAttribute('aria-label', button.getAttribute('aria-label').replace(/^\S+/, visible ? 'Sembunyikan' : 'Tampilkan'));
        });
    });

    const filter = document.querySelector('[data-filter]');
    if (filter && window.matchMedia('(max-width: 767.98px)').matches) { filter.open = false; }

    const savedScroll = JSON.parse(sessionStorage.getItem('scroll') || 'null');
    sessionStorage.removeItem('scroll');
    if (savedScroll && savedScroll.url === location.href) { window.scrollTo(0, savedScroll.top); }
    document.querySelectorAll('[data-keep-scroll] a').forEach(function (link) {
        link.addEventListener('click', function () {
            if (link.hash && window.matchMedia('(max-width: 991.98px)').matches) { return; }
            link.hash = '';
            sessionStorage.setItem('scroll', JSON.stringify({ url: link.href, top: window.scrollY }));
        });
    });

    document.querySelectorAll('[data-chart]').forEach(function (chart) {
        const readout = chart.querySelector('[data-chart-readout]');
        chart.querySelectorAll('[data-chart-text]').forEach(function (bar) {
            bar.addEventListener('pointerenter', function () {
                chart.querySelectorAll('.active').forEach(function (other) { other.classList.remove('active'); });
                bar.classList.add('active');
                readout.textContent = bar.dataset.chartText;
            });
        });
    });

    function formatAmount(value) {
        return value.replace(/,.*$/, '').replace(/\D/g, '').replace(/^0+(?=\d)/, '').replace(/\B(?=(\d{3})+$)/g, '.');
    }
    document.querySelectorAll('[data-amount-input]').forEach(function (input) {
        input.addEventListener('input', function () {
            const digitsAfter = input.value.slice(input.selectionStart).replace(/\D/g, '').length;
            input.value = formatAmount(input.value);
            let position = input.value.length;
            for (let left = digitsAfter; left > 0 && position > 0; position--) {
                if (input.value[position - 1] !== '.') { left--; }
            }
            input.setSelectionRange(position, position);
        });
    });

    const draft = JSON.parse(sessionStorage.getItem('draft') || 'null');
    if (draft && draft.path === location.pathname) {
        const hasNewCategory = new URLSearchParams(location.search).has('category');
        draft.fields.forEach(function ([name, value]) {
            if (hasNewCategory && (name === 'type' || name === 'category_id')) { return; }
            document.querySelectorAll('.content form [name="' + name + '"]').forEach(function (input) {
                if (input.type === 'radio') { input.checked = input.value === value; } else { input.value = value; }
            });
        });
    }
    if (draft && !document.querySelector('input[name="from"][type="hidden"]')) { sessionStorage.removeItem('draft'); }
    document.querySelectorAll('[data-keep-draft]').forEach(function (link) {
        link.addEventListener('click', function () {
            const data = new FormData(link.closest('form'));
            const fields = Array.from(data).filter(function ([name]) { return name[0] !== '_'; });
            sessionStorage.setItem('draft', JSON.stringify({ path: location.pathname, fields: fields }));
            if (data.get('type')) {
                const url = new URL(link.href);
                url.searchParams.set('type', data.get('type'));
                link.href = url;
            }
        });
    });

    document.querySelectorAll('[data-type-form]').forEach(function (form) {
        const selects = Array.from(form.querySelectorAll('select')).map(function (select) {
            return { select: select, groups: Array.from(select.querySelectorAll('optgroup[data-for-type]')) };
        });
        function applyType() {
            const type = new FormData(form).get('type');
            selects.forEach(function (item) {
                const value = item.select.value;
                item.groups.forEach(function (group) {
                    if (group.dataset.forType === type) { item.select.append(group); } else { group.remove(); }
                });
                item.select.value = value;
                if (item.select.selectedIndex < 0) { item.select.selectedIndex = 0; }
            });
            form.querySelectorAll('div[data-for-type]').forEach(function (element) {
                element.hidden = element.dataset.forType !== type;
            });
        }
        form.addEventListener('change', function (event) {
            if (event.target.name === 'type') { applyType(); }
        });
        applyType();
    });

    document.querySelectorAll('form[method="POST"]').forEach(function (form) {
        form.addEventListener('submit', function (event) {
            if (form.dataset.sent) { event.preventDefault(); }
            form.dataset.sent = 'yes';
        });
    });
    window.addEventListener('pageshow', function () {
        document.querySelectorAll('form[data-sent]').forEach(function (form) { delete form.dataset.sent; });
    });
});
