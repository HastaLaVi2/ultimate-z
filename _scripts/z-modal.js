/*
    The one modal of ultimate Z: the look of .zModal (_admin/_partials/modal.tpl), opened from script.
      zModal.open({title, text | html | content (Node), buttons, wide, onClose})  -> {el, close(value)}
      zModal.confirm(text, {title, ok, cancel, danger})  -> Promise<boolean>
      zModal.prompt(text, value, {title, ok})            -> Promise<string|null>
      zModal.alert(text, {title})                        -> Promise
      zModal.show(el) / zModal.hide(el)                  existing .zModal markup, opened with the class zOpen
    Esc, a click next to the box and the Close button close it.
*/
(function (global) {
    'use strict';
    var open = [];

    // the layout does not depend on utility classes (pages like the code editor do not load them)
    var style = document.createElement('style');
    style.textContent = [
        '.zModal.zOpen{opacity:1;visibility:visible}',
        '.zModal.zOpen .zModalContent{opacity:1;transform:translate(-50%,-50%) scale(1)}',
        '.zModal .zModalContent{padding:25px}',
        '.zModal .zModalContent>.pad-20,.zModal .zModalContent>.zmPad{padding:0!important}',
        '.zModal .zmHead{margin:0 0 4px}',
        '.zModal .zmHead h5{margin:0;font-size:19px;font-weight:800;color:#4a4a4a}',
        '.zModal .zmBody{padding:14px 0 22px;font-size:15px;line-height:1.5;color:#a8aebb}',
        '.zModal .zmBody .zInput,.zModal .zmBody .zSelect,.zModal .zmBody .zTextarea{width:100%;box-sizing:border-box}',
        '.zModal .zmBody input[type=text]{margin-top:12px}',
        '.zModal .zmBar{display:flex;justify-content:flex-end;align-items:center;gap:14px;flex-wrap:wrap}',
        '.zModal .zmBar .zButton{margin:0}',
        '.zModal .zmBar .zmClose{background:transparent;border:0;box-shadow:none;color:#2c3a47;font-weight:800;cursor:pointer}'
    ].join('');
    document.head.appendChild(style);

    function t(text) { return (global.zModalText && global.zModalText[text]) || text; }
    function node(tag, cls, text) { var e = document.createElement(tag); if (cls) { e.className = cls; } if (text != null) { e.textContent = text; } return e; }

    function show(el) {
        el.classList.add('zOpen');
        if (open.indexOf(el) < 0) { open.push(el); }
        var focus = el.querySelector('[autofocus], input:not([type=hidden]), select, textarea') || el.querySelector('.zButton.primary');
        if (focus) { focus.focus(); setTimeout(function () { focus.focus(); }, 80); }
    }
    function hide(el) {
        el.classList.remove('zOpen');
        open = open.filter(function (m) { return m !== el; });
        el.dispatchEvent(new CustomEvent('zmodal:close'));
    }

    function build(options) {
        var el = node('div', 'zModal');
        el.setAttribute('role', 'dialog'); el.setAttribute('aria-modal', 'true');
        var cancel = node('div', 'zCancel');
        var box = node('div', 'zModalContent rad-big');
        box.style.width = 'min(' + (options.wide ? 760 : 480) + 'px, 92vw)';
        var pad = node('div', 'zmPad');
        var done = false, resolve;

        function close(value) {
            if (done) { return; }
            if (options.keep) { hide(el); if (options.onClose) { options.onClose(value); } return; }
            done = true; hide(el);
            if (!options.keep) { setTimeout(function () { el.remove(); }, 700); }
            if (options.onClose) { options.onClose(value); }
            if (resolve) { resolve(value); }
        }

        if (options.title) {
            var head = node('div', 'zmHead modal-header');
            head.appendChild(node('h5', 'zFont-lg', options.title));
            pad.appendChild(head);
        }
        var body = node('div', 'zmBody zInside');
        if (options.content) { body.appendChild(options.content); }
        else if (options.html != null) { body.innerHTML = options.html; }
        else if (options.text != null) { body.textContent = options.text; body.style.whiteSpace = 'pre-line'; }
        pad.appendChild(body);

        var buttons = options.buttons;
        if (buttons !== false) {
            var bar = node('div', 'zmBar');
            (buttons || [{ label: t('Close'), value: null }]).forEach(function (b) {
                var el2 = node(b.primary ? 'button' : 'span', b.primary ? 'zButton primary' : 'zButton zmClose', b.label);
                if (b.primary) { el2.type = 'button'; }
                if (b.danger) { el2.style.background = '#c0392b'; }
                el2.addEventListener('click', function () {
                    if (b.onClick && b.onClick(close) === false) { return; }
                    if (!b.keepOpen) { close(b.value); }
                });
                bar.appendChild(el2);
            });
            pad.appendChild(bar);
        }
        box.appendChild(pad); el.append(cancel, box);
        cancel.addEventListener('click', function () { close(options.dismissValue === undefined ? null : options.dismissValue); });
        el._zClose = close;
        document.body.appendChild(el);
        var api = { el: el, close: close, body: body, promise: new Promise(function (r) { resolve = r; }) };
        if (options.keep) { api.show = function () { show(el); }; return api; }   // created now, opened later and again
        // opens on the next frame so the transition runs
        requestAnimationFrame(function () { show(el); });
        return api;
    }

    function confirm(text, options) {
        options = options || {};
        var api = build({
            title: options.title || t('Confirm'), text: text, dismissValue: false,
            buttons: [{ label: options.cancel || t('Cancel'), value: false }, { label: options.ok || t('Yes'), value: true, primary: true, danger: options.danger }]
        });
        return api.promise.then(function (v) { return v === true; });
    }
    function prompt(text, value, options) {
        options = options || {};
        var wrap = node('div'), label = node('div', '', text); label.style.whiteSpace = 'pre-line';
        var input = node('input', 'zInput'); input.type = 'text'; input.value = value || ''; input.setAttribute('autofocus', ''); 
        wrap.append(label, input);
        var api = build({
            title: options.title || text, content: wrap, dismissValue: null,
            buttons: [{ label: t('Cancel'), value: null }, { label: options.ok || t('OK'), primary: true, onClick: function (close) { close(input.value); return false; } }]
        });
        input.addEventListener('keydown', function (e) { if (e.key === 'Enter') { e.preventDefault(); api.close(input.value); } });
        return api.promise.then(function (v) { return v == null ? null : v; });
    }
    function alertBox(text, options) {
        options = options || {};
        return build({ title: options.title || t('Notice'), text: text, buttons: [{ label: t('OK'), value: true, primary: true }], dismissValue: true }).promise;
    }

    document.addEventListener('keydown', function (e) {
        if (e.key !== 'Escape' || !open.length || e.defaultPrevented) { return; }
        e.preventDefault(); e.stopPropagation();
        var top = open[open.length - 1];
        if (top._zClose) { top._zClose(null); } else { hide(top); }
    }, true);
    // existing markup: any click on .zCancel or a [data-zmodal-close] closes the modal it is in
    document.addEventListener('click', function (e) {
        var c = e.target.closest && e.target.closest('.zModal.zOpen .zCancel, .zModal.zOpen [data-zmodal-close]');
        if (c) { var m = c.closest('.zModal'); if (m._zClose) { m._zClose(null); } else { hide(m); } }
    });

    global.zModal = { open: build, create: function (o) { o.keep = true; return build(o); }, confirm: confirm, prompt: prompt, alert: alertBox, show: show, hide: hide };
})(window);
