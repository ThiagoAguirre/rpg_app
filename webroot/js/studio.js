/**
 * ManiaDiceRpg — Estúdio (logged in home).
 *
 * Tabs, orbit categories, menus, "New story" modal, library search, explore
 * tiles and timeline. Data is kept per user in localStorage until stories and
 * entries get their own database tables.
 */
(function () {
    'use strict';

    var config = JSON.parse(document.getElementById('studio-config').textContent);
    var T = config.t;
    var CATS = config.categories;
    var ORDER = Object.keys(CATS);
    var PAGE = 3;

    var $ = function (sel, root) { return (root || document).querySelector(sel); };
    var $$ = function (sel, root) { return Array.prototype.slice.call((root || document).querySelectorAll(sel)); };
    var fmt = function (tpl) {
        var args = Array.prototype.slice.call(arguments, 1);
        return tpl.replace(/\{(\d+)\}/g, function (m, i) { return args[i] !== undefined ? args[i] : m; });
    };
    var count = function (n, one, many) { return fmt(n === 1 ? one : many, n); };
    var el = function (tag, cls, text) {
        var node = document.createElement(tag);
        if (cls) { node.className = cls; }
        if (text !== undefined) { node.textContent = text; }
        return node;
    };
    var svg = function (paths, size, stroke) {
        var ns = 'http://www.w3.org/2000/svg';
        var s = document.createElementNS(ns, 'svg');
        s.setAttribute('width', size); s.setAttribute('height', size); s.setAttribute('viewBox', '0 0 24 24');
        s.setAttribute('fill', 'none'); s.setAttribute('stroke', 'currentColor'); s.setAttribute('stroke-width', stroke || 1.8);
        s.setAttribute('stroke-linecap', 'round'); s.setAttribute('stroke-linejoin', 'round'); s.setAttribute('aria-hidden', 'true');
        paths.forEach(function (d) { var p = document.createElementNS(ns, 'path'); p.setAttribute('d', d); s.appendChild(p); });
        return s;
    };
    var BOOK = ['M2 5h7a3 3 0 0 1 3 3v12a2 2 0 0 0-2-2H2z', 'M22 5h-7a3 3 0 0 0-3 3v12a2 2 0 0 1 2-2h8z'];

    // ---------------------------------------------------------------- state
    var defaults = function () {
        var items = {};
        ORDER.forEach(function (k) { items[k] = []; });
        return { stories: [], items: items, log: [], notifRead: false, nextId: 1 };
    };
    var load = function () {
        try {
            var saved = JSON.parse(localStorage.getItem(config.storageKey) || 'null');
            if (saved && typeof saved === 'object') {
                var base = defaults();
                ORDER.forEach(function (k) { if (Array.isArray(saved.items && saved.items[k])) { base.items[k] = saved.items[k]; } });
                base.stories = Array.isArray(saved.stories) ? saved.stories : [];
                base.log = Array.isArray(saved.log) ? saved.log : [];
                base.notifRead = !!saved.notifRead;
                base.nextId = saved.nextId || base.stories.length + 1;
                return base;
            }
        } catch (e) { /* corrupted storage: start fresh */ }
        return defaults();
    };
    var data = load();
    var save = function () {
        try { localStorage.setItem(config.storageKey, JSON.stringify(data)); } catch (e) { /* storage full or blocked */ }
    };
    var ui = { tab: 'estudio', cat: 'historia', side: 'home', selStory: null, offset: 0, search: '' };

    var addLog = function (text) {
        data.log.unshift({ time: Date.now(), text: text });
        data.log = data.log.slice(0, 200);
    };
    var timeLabel = function (ts) {
        try {
            return new Date(ts).toLocaleString(config.locale, { day: '2-digit', month: 'short', hour: '2-digit', minute: '2-digit' });
        } catch (e) { return new Date(ts).toLocaleString(); }
    };

    // ---------------------------------------------------------------- render
    var storyCard = function (s, selected) {
        var card = el('button', 'st-card' + (selected ? ' sel' : ''));
        card.type = 'button';
        card.setAttribute('aria-pressed', selected ? 'true' : 'false');
        card.appendChild(el('div', 'st-card__ov'));
        var body = el('div', 'st-card__body');
        body.appendChild(el('span', 'st-card__title', s.title));
        var meta = el('span', 'st-card__meta');
        var ch = el('span', 'st-card__chapters');
        ch.appendChild(svg(BOOK, 16));
        ch.appendChild(document.createTextNode(count(s.chapters, T.chapter, T.chapters)));
        meta.appendChild(ch);
        if (s.status !== 'progress') {
            meta.appendChild(el('span', 'st-badge' + (s.status === 'editing' ? ' editing' : ''), config.statuses[s.status] || s.status));
        }
        body.appendChild(meta);
        if (s.status === 'progress') {
            var prog = el('span', 'st-progress');
            var bar = el('span', 'st-progress__bar');
            var fill = el('span');
            fill.style.width = (s.progress || 0) + '%';
            bar.appendChild(fill);
            prog.appendChild(bar);
            prog.appendChild(document.createTextNode((s.progress || 0) + '%'));
            body.appendChild(prog);
        }
        card.appendChild(body);
        return card;
    };

    var renderTabs = function () {
        $$('.st-tab').forEach(function (b) { b.classList.toggle('on', b.dataset.tab === ui.tab); });
        $$('[data-panel]').forEach(function (p) { p.hidden = p.dataset.panel !== ui.tab; });
        $$('.st-side-btn[data-cat], .st-side-btn[data-tab]').forEach(function (b) {
            b.classList.toggle('on', (b.dataset.cat || b.dataset.tab) === ui.side);
        });
    };

    var renderCategory = function () {
        var cat = CATS[ui.cat];
        var list = data.items[ui.cat];
        $$('.st-node').forEach(function (n) {
            var on = n.dataset.cat === ui.cat;
            n.classList.toggle('on', on);
            n.setAttribute('aria-pressed', on ? 'true' : 'false');
        });
        $('[data-cat-name]').textContent = cat.name;
        $('[data-cat-desc]').textContent = cat.desc;
        $('[data-cat-count]').textContent = count(list.length, T.record, T.records);
        $('[data-cat-empty]').hidden = list.length > 0;
        $('#new-item').placeholder = cat.placeholder;
        var ul = $('[data-cat-list]');
        ul.textContent = '';
        list.forEach(function (text, i) {
            var li = el('li');
            li.appendChild(el('span', '', text));
            var rm = el('button', 'st-remove');
            rm.type = 'button';
            rm.setAttribute('aria-label', T.remove);
            rm.appendChild(svg(['M6 6l12 12M18 6L6 18'], 16, 2));
            rm.addEventListener('click', function () {
                data.items[ui.cat].splice(i, 1);
                save(); renderCategory(); renderTiles();
            });
            li.appendChild(rm);
            ul.appendChild(li);
        });
    };

    var renderStories = function () {
        var max = Math.max(0, data.stories.length - PAGE);
        ui.offset = Math.min(ui.offset, max);
        var box = $('[data-stories]');
        box.textContent = '';
        data.stories.slice(ui.offset, ui.offset + PAGE).forEach(function (s) {
            var card = storyCard(s, s.id === ui.selStory);
            card.addEventListener('click', function () { ui.selStory = s.id; renderStories(); });
            box.appendChild(card);
        });
        $('[data-action="prev"]').disabled = ui.offset <= 0;
        $('[data-action="next"]').disabled = ui.offset >= max;
    };

    var renderLibrary = function () {
        var q = ui.search.trim().toLowerCase();
        var list = data.stories.filter(function (s) { return !q || s.title.toLowerCase().indexOf(q) >= 0; });
        var box = $('[data-library]');
        box.textContent = '';
        list.forEach(function (s) {
            var card = storyCard(s, false);
            card.addEventListener('click', function () {
                var idx = data.stories.indexOf(s);
                ui.selStory = s.id;
                ui.offset = Math.max(0, Math.min(idx, data.stories.length - PAGE));
                setTab('estudio');
            });
            box.appendChild(card);
        });
        $('[data-no-results]').hidden = list.length > 0;
    };

    var renderTiles = function () {
        var box = $('[data-tiles]');
        box.textContent = '';
        ORDER.forEach(function (k) {
            var tile = el('button', 'st-tile');
            tile.type = 'button';
            tile.appendChild(el('span', 'st-tile__name', CATS[k].name));
            tile.appendChild(el('span', 'st-tile__desc', CATS[k].desc));
            tile.appendChild(el('span', 'st-tile__count', count(data.items[k].length, T.record, T.records)));
            tile.addEventListener('click', function () { pickCat(k); });
            box.appendChild(tile);
        });
    };

    var renderLog = function () {
        var ol = $('[data-log]');
        ol.textContent = '';
        data.log.forEach(function (e) {
            var li = el('li');
            li.appendChild(el('div', 'st-timeline__time', timeLabel(e.time)));
            li.appendChild(el('div', 'st-timeline__text', e.text));
            ol.appendChild(li);
        });
        $('[data-no-log]').hidden = data.log.length > 0;
    };

    var renderNotifs = function () {
        var box = $('[data-notifs]');
        box.textContent = '';
        var n = el('div', 'st-notif' + (data.notifRead ? ' read' : ''));
        n.appendChild(el('span', 'st-notif__dot'));
        n.appendChild(el('span', '', T.welcome));
        box.appendChild(n);
        $('[data-unread]').hidden = data.notifRead;
    };

    var renderAll = function () {
        renderTabs(); renderCategory(); renderStories(); renderLibrary(); renderTiles(); renderLog(); renderNotifs();
    };

    // ---------------------------------------------------------------- actions
    var closeMenus = function () {
        $$('[data-toggle]').forEach(function (b) {
            b.setAttribute('aria-expanded', 'false');
            document.getElementById(b.dataset.toggle).hidden = true;
        });
    };
    var setTab = function (tab) {
        ui.tab = tab;
        ui.side = tab === 'estudio' ? 'home' : tab;
        closeMenus();
        renderAll();
        window.scrollTo({ top: 0, behavior: 'smooth' });
    };
    var pickCat = function (k) {
        ui.cat = k; ui.tab = 'estudio'; ui.side = k;
        $('#new-item').value = '';
        closeMenus();
        renderAll();
    };

    var modal = $('[data-modal]');
    var form = $('[data-story-form]');
    var openModal = function () {
        closeMenus();
        form.reset();
        $('[data-form-error]').hidden = true;
        modal.hidden = false;
        document.body.style.overflow = 'hidden';
        $('#f-title').focus();
    };
    var closeModal = function () {
        modal.hidden = true;
        document.body.style.overflow = '';
    };

    $$('[data-tab]').forEach(function (b) { b.addEventListener('click', function () { setTab(b.dataset.tab); }); });
    $('[data-tab-link]').addEventListener('click', function (e) { e.preventDefault(); setTab('estudio'); });
    $$('[data-cat]').forEach(function (b) { b.addEventListener('click', function () { pickCat(b.dataset.cat); }); });
    $$('[data-action="open-modal"]').forEach(function (b) { b.addEventListener('click', openModal); });
    $$('[data-action="close-modal"]').forEach(function (b) { b.addEventListener('click', closeModal); });
    $('[data-action="prev"]').addEventListener('click', function () { ui.offset = Math.max(0, ui.offset - 1); renderStories(); });
    $('[data-action="next"]').addEventListener('click', function () { ui.offset += 1; renderStories(); });
    $('[data-action="mark-read"]').addEventListener('click', function () { data.notifRead = true; save(); renderNotifs(); });
    $('[data-search]').addEventListener('input', function (e) { ui.search = e.target.value; renderLibrary(); });

    $$('[data-toggle]').forEach(function (b) {
        b.addEventListener('click', function (e) {
            e.stopPropagation();
            var menu = document.getElementById(b.dataset.toggle);
            var open = menu.hidden;
            closeMenus();
            menu.hidden = !open;
            b.setAttribute('aria-expanded', open ? 'true' : 'false');
        });
    });
    $$('.st-menu').forEach(function (m) { m.addEventListener('click', function (e) { e.stopPropagation(); }); });
    document.addEventListener('click', closeMenus);
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') { closeMenus(); if (!modal.hidden) { closeModal(); } }
    });

    $('[data-cat-form]').addEventListener('submit', function (e) {
        e.preventDefault();
        var input = $('#new-item');
        var v = input.value.trim();
        if (!v) { return; }
        data.items[ui.cat].push(v);
        addLog(fmt(T.added, CATS[ui.cat].name, v));
        input.value = '';
        save(); renderAll();
    });

    form.addEventListener('submit', function (e) {
        e.preventDefault();
        var title = form.elements.title.value.trim();
        if (!title) { $('[data-form-error]').hidden = false; form.elements.title.focus(); return; }
        var chapters = parseInt(form.elements.chapters.value, 10);
        var story = {
            id: data.nextId++,
            title: title,
            chapters: isNaN(chapters) || chapters < 0 ? 0 : chapters,
            status: config.statuses[form.elements.status.value] ? form.elements.status.value : 'draft',
            progress: 0
        };
        data.stories.unshift(story);
        addLog(fmt(T.storyCreated, story.title));
        ui.selStory = story.id; ui.offset = 0;
        save(); closeModal(); setTab('estudio');
    });
    form.elements.title.addEventListener('input', function () { $('[data-form-error]').hidden = true; });

    renderAll();
})();
