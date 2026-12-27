/* Elders — small progressive enhancements. Pages work without JS. */
(() => {
    'use strict';

    /* ---------- Broken images → placeholder ---------- */
    const PLACEHOLDER = '<svg aria-hidden="true" focusable="false"><use href="#i-image"></use></svg>';
    const replaceBroken = (img) => {
        const holder = img.closest('.thumb, .portrait');
        if (!holder || !img.isConnected) return;
        img.remove();
        holder.insertAdjacentHTML('beforeend', PLACEHOLDER);
    };
    document.addEventListener('error', (event) => {
        if (event.target instanceof HTMLImageElement) replaceBroken(event.target);
    }, true);
    // images that already failed before this deferred script ran
    document.querySelectorAll('.thumb img, .portrait img').forEach((img) => {
        if (img.complete && img.naturalWidth === 0) replaceBroken(img);
    });

    /* ---------- Live filtering ----------
       <div data-filter>
         <input data-filter-input>                    text search on [data-name]
         <input type="radio" name="…" data-filter-type data-filter-key="type" value="all|…">  optional filters on [data-<key>]
         [data-filter-item data-name="…" data-type="…"]
         [data-filter-group]   hidden when none of its items are visible
         [data-filter-count]   number of visible items inside the closest group (or the whole scope)
         [data-filter-empty]   shown when nothing matches
       </div>
    */
    const normalize = (value) => value.toLocaleLowerCase('ru').replace(/ё/g, 'е').trim();

    document.querySelectorAll('[data-filter]').forEach((scope) => {
        const input = scope.querySelector('[data-filter-input]');
        const typeInputs = [...scope.querySelectorAll('[data-filter-type]')];
        const items = [...scope.querySelectorAll('[data-filter-item]')];
        const groups = [...scope.querySelectorAll('[data-filter-group]')];
        const empty = scope.querySelector('[data-filter-empty]');

        items.forEach((item) => { item._name = normalize(item.dataset.name || item.textContent); });

        const apply = () => {
            const query = input ? normalize(input.value) : '';
            // every radio group (by name) is an independent filter on data-<key> (data-filter-key, default "type")
            const active = typeInputs
                .filter((el) => el.checked && el.value !== 'all')
                .map((el) => [el.dataset.filterKey || 'type', el.value]);
            let visibleTotal = 0;

            items.forEach((item) => {
                const matchText = !query || item._name.includes(query);
                const matchType = active.every(([key, value]) => item.dataset[key] === value);
                const visible = matchText && matchType;
                item.hidden = !visible;
                if (visible) visibleTotal++;
            });

            groups.forEach((group) => {
                const visible = group.querySelectorAll('[data-filter-item]:not([hidden])').length;
                group.hidden = visible === 0;
                group.querySelectorAll('[data-filter-count]').forEach((el) => { el.textContent = visible; });
            });

            scope.querySelectorAll('[data-filter-count]:not([data-filter-group] [data-filter-count])')
                .forEach((el) => { el.textContent = visibleTotal; });

            if (empty) empty.hidden = visibleTotal !== 0;
        };

        input?.addEventListener('input', apply);
        typeInputs.forEach((el) => el.addEventListener('change', apply));

        // keyboard: "/" focuses the filter field
        if (input) {
            document.addEventListener('keydown', (event) => {
                if (event.key !== '/' || event.target.closest('input, textarea, [contenteditable]')) return;
                event.preventDefault();
                input.focus();
            });
        }

        apply();
    });

    /* ---------- Infinite scroll with server-side filters ----------
       <div data-infinite>
         <form data-infinite-form>…inputs…</form>     GET form; changes re-query the list
         <span data-infinite-total>                   total number of matches
         <ul data-infinite-list>                      receives pages of <li>
         [data-infinite-empty]                         shown when nothing matches
         <div data-infinite-sentinel><a data-infinite-next href="…?page=2">  next page link (no-JS fallback)
       Server answers "?fragment=1" with JSON {html, next, total}.
    */
    document.querySelectorAll('[data-infinite]').forEach((root) => {
        const form = root.querySelector('[data-infinite-form]');
        const list = root.querySelector('[data-infinite-list]');
        const totalEl = root.querySelector('[data-infinite-total]');
        const empty = root.querySelector('[data-infinite-empty]');
        const sentinel = root.querySelector('[data-infinite-sentinel]');
        const nextLink = root.querySelector('[data-infinite-next]');
        if (!list || !sentinel || !nextLink) return;

        let next = sentinel.hidden ? null : nextLink.href;
        let controller = null;
        let generation = 0;
        let loading = false;

        const withFragment = (url) => {
            const u = new URL(url, location.href);
            u.searchParams.set('fragment', '1');
            return u;
        };

        const setNext = (url) => {
            next = url;
            sentinel.hidden = !url;
            if (url) nextLink.href = url;
        };

        const fetchPage = async (url, replace) => {
            controller?.abort();
            controller = new AbortController();
            const gen = ++generation;
            loading = true;
            list.setAttribute('aria-busy', 'true');
            try {
                const response = await fetch(withFragment(url), {
                    headers: { Accept: 'application/json' },
                    signal: controller.signal,
                });
                if (!response.ok) throw new Error(response.status);
                const data = await response.json();
                if (gen !== generation) return; // a newer request has started
                if (replace) list.innerHTML = data.html; else list.insertAdjacentHTML('beforeend', data.html);
                if (totalEl) totalEl.textContent = new Intl.NumberFormat('ru-RU').format(data.total);
                if (empty) empty.hidden = data.total !== 0;
                setNext(data.next);
            } catch (error) {
                if (error.name !== 'AbortError') setNext(next); // keep the "show more" link as a fallback
            } finally {
                if (gen === generation) {
                    loading = false;
                    list.setAttribute('aria-busy', 'false');
                    // the list may still be shorter than the screen: re-observing fires the
                    // callback again with the current visibility, so loading continues
                    if (next) {
                        observer.unobserve(sentinel);
                        observer.observe(sentinel);
                    }
                }
            }
        };

        const observer = new IntersectionObserver((entries) => {
            if (entries.some((e) => e.isIntersecting) && next && !loading) fetchPage(next, false);
        }, { rootMargin: '600px 0px' });
        observer.observe(sentinel);

        nextLink.addEventListener('click', (event) => {
            event.preventDefault();
            if (next && !loading) fetchPage(next, false);
        });

        if (form) {
            const apply = () => {
                const params = new URLSearchParams(new FormData(form));
                for (const [key, value] of [...params]) {
                    if (value === '' || value === 'all') params.delete(key);
                }
                const url = new URL(form.action, location.href);
                url.search = params.toString();
                history.replaceState(null, '', url);
                fetchPage(url.href, true);
            };
            let timer;
            form.addEventListener('input', (event) => {
                clearTimeout(timer);
                timer = setTimeout(apply, event.target.type === 'search' ? 300 : 0);
            });
            form.addEventListener('submit', (event) => {
                event.preventDefault();
                clearTimeout(timer);
                apply();
            });

            const hotkeyInput = form.querySelector('[data-filter-hotkey]');
            if (hotkeyInput) {
                document.addEventListener('keydown', (event) => {
                    if (event.key !== '/' || event.target.closest('input, textarea, [contenteditable]')) return;
                    event.preventDefault();
                    hotkeyInput.focus();
                });
            }
        }
    });
})();
