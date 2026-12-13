/* Show or hide the columns of a zTable. Every user chooses for themselves (kept in this browser, per user);
   a column starts hidden only if its <th> has data-z-col-default="hidden", so tables look as they always did.
   <th data-z-col="fixed"> and the Edit/Delete-like columns (data-z-filter="off", unless data-z-col="optional") cannot be hidden. */
(function (global) {
    'use strict';
    const text = (key) => (global.zTableColumnText || {})[key] || key;
    const node = (tag, cls, content) => { const el = document.createElement(tag); if (cls) el.className = cls; if (content != null) el.textContent = content; return el; };

    // read the headers before the table is built: the library does not keep their attributes
    function describe(table) {
        const headers = [...table.querySelectorAll('thead tr:first-child th')];
        const columns = [];
        headers.forEach((th, index) => {
            const label = th.textContent.trim();
            if (!label || th.dataset.zCol === 'fixed' || (th.dataset.zFilter === 'off' && th.dataset.zCol !== 'optional')) { return; }
            columns.push({ index, label, hiddenByDefault: th.dataset.zColDefault === 'hidden' });
        });
        const key = location.pathname + ':' + (table.id || headers.map(h => h.textContent.trim()).join('|'));
        return { columns, key };
    }

    function storageKey(schema) { return 'zTableColumns:' + (global.zTableUser || '0') + ':' + schema.key; }
    function load(schema) {
        try { const saved = JSON.parse(localStorage.getItem(storageKey(schema)) || '{}'); return saved && typeof saved === 'object' ? saved : {}; } catch (e) { return {}; }
    }
    function save(schema, choices) {
        try {
            if (Object.keys(choices).length) { localStorage.setItem(storageKey(schema), JSON.stringify(choices)); }
            else { localStorage.removeItem(storageKey(schema)); }
        } catch (e) { /* storage may be blocked: the choice then lasts until the page changes */ }
    }

    function attach(dt, schema) {
        if (!schema || !schema.columns.length) { return; }
        const choices = load(schema);
        const visible = (column) => Object.prototype.hasOwnProperty.call(choices, column.label) ? choices[column.label] : !column.hiddenByDefault;
        const shown = new Map();
        function apply(column, on) {
            if (shown.get(column.index) === on) { return; }
            shown.set(column.index, on);
            if (on) { dt.columns.show([column.index]); } else { dt.columns.hide([column.index]); }
        }
        schema.columns.forEach(column => { if (!visible(column)) { apply(column, false); } else { shown.set(column.index, true); } });

        const wrapper = dt.wrapperDOM;
        let controls = wrapper.querySelector('.z-filter-controls');
        if (!controls) {
            controls = node('div', 'z-filter-controls');
            wrapper.prepend(controls);
        }
        const holder = node('div', 'z-columns');
        const trigger = node('button', 'zButton secondary z-columns-trigger'); trigger.type = 'button';
        trigger.setAttribute('aria-haspopup', 'true'); trigger.setAttribute('aria-expanded', 'false');
        const icon = node('i', 'fas fa-table-columns'); trigger.append(icon, document.createTextNode(' ' + text('Columns')));
        const menu = node('div', 'z-columns-menu'); menu.hidden = true; menu.setAttribute('role', 'group'); menu.setAttribute('aria-label', text('Columns'));
        const boxes = [];
        schema.columns.forEach(column => {
            const label = node('label', 'z-columns-item');
            const box = node('input'); box.type = 'checkbox'; box.checked = visible(column);
            box.addEventListener('change', () => {
                // keep at least one column on screen
                if (!box.checked && boxes.filter(b => b.checked).length === 0) { box.checked = true; return; }
                choices[column.label] = box.checked;
                const standard = !column.hiddenByDefault === box.checked;
                if (standard) { delete choices[column.label]; }
                save(schema, choices);
                apply(column, box.checked);
            });
            boxes.push(box);
            const check = node('span', 'z-columns-check'); check.setAttribute('aria-hidden', 'true'); check.append(node('i', 'fas fa-check'));
            label.append(box, check, node('span', 'z-columns-text', column.label));
            menu.append(label);
        });
        const reset = node('button', 'z-columns-reset', text('Default columns')); reset.type = 'button';
        reset.addEventListener('click', () => {
            Object.keys(choices).forEach(k => delete choices[k]);
            save(schema, choices);
            schema.columns.forEach((column, i) => { boxes[i].checked = !column.hiddenByDefault; apply(column, !column.hiddenByDefault); });
        });
        menu.append(reset);
        holder.append(trigger, menu);
        const filterButton = controls.querySelector('.z-filter-trigger');
        if (filterButton && filterButton.nextSibling) { controls.insertBefore(holder, filterButton.nextSibling); } else { controls.append(holder); }

        function close() { menu.hidden = true; trigger.setAttribute('aria-expanded', 'false'); }
        trigger.addEventListener('click', () => { menu.hidden = !menu.hidden; trigger.setAttribute('aria-expanded', String(!menu.hidden)); });
        const outside = (e) => { if (!holder.isConnected) { document.removeEventListener('click', outside); return; } if (!holder.contains(e.target)) { close(); } };
        document.addEventListener('click', outside);
        holder.addEventListener('keydown', (e) => { if (e.key === 'Escape' && !menu.hidden) { e.stopPropagation(); e.preventDefault(); close(); trigger.focus(); } });
    }

    global.ZTableColumns = { describe, attach };
})(window);
