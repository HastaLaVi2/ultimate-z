/* Shared property filters for simple-datatables 7.2 and server-backed database grids. */
(function (global) {
    'use strict';
    const states = new Map();
    const text = (key) => (global.zTableFilterText || {})[key] || key;
    const normalize = (value) => String(value == null ? '' : value).toLocaleLowerCase('tr-TR').normalize('NFC').trim();
    function number(value) {
        let s = String(value).trim().replace(/\s/g, '');
        const unit = s.match(/(KB|MB|GB|TB|B)$/i);
        if (unit) s = s.slice(0, -unit[0].length);
        if (s.includes(',') && s.includes('.')) s = s.lastIndexOf(',') > s.lastIndexOf('.') ? s.replace(/\./g, '').replace(',', '.') : s.replace(/,/g, '');
        else s = s.replace(',', '.');
        if (!/^-?\d+(?:\.\d+)?$/.test(s)) return NaN;
        const factor = unit ? Math.pow(1024, ['B','KB','MB','GB','TB'].indexOf(unit[1].toUpperCase())) : 1;
        return Number(s) * factor;
    }
    function day(value) {
        const s = String(value).trim();
        let m = s.match(/^(\d{4})-(\d{2})-(\d{2})/);
        if (m) return `${m[1]}-${m[2]}-${m[3]}`;
        m = s.match(/^(\d{2})[./](\d{2})[./](\d{4})/);
        return m ? `${m[3]}-${m[2]}-${m[1]}` : '';
    }
    // Read the library's virtual DOM without creating images/scripts or reading every select option as its value.
    function attribute(data, name) {
        if (!data || typeof data !== 'object') return null;
        if (Array.isArray(data)) { for (const node of data) { const found = attribute(node, name); if (found !== null) return found; } return null; }
        if (data.attributes && Object.prototype.hasOwnProperty.call(data.attributes, name)) return data.attributes[name];
        return attribute(data.childNodes, name);
    }
    function read(data) {
        if (data == null) return '';
        if (typeof data !== 'object') return String(data);
        if (Array.isArray(data)) return data.map(read).filter(Boolean).join(' ').trim();
        const attrs = data.attributes || {}, tag = String(data.nodeName || '').toUpperCase();
        if (Object.prototype.hasOwnProperty.call(attrs, 'data-z-filter-value')) return attrs['data-z-filter-value'];
        if (tag === 'SELECT') {
            const opts = (data.childNodes || []).filter(n => String(n.nodeName).toUpperCase() === 'OPTION');
            return read(opts.find(n => Object.prototype.hasOwnProperty.call(n.attributes || {}, 'selected')) || opts.find(n => !Object.prototype.hasOwnProperty.call(n.attributes || {}, 'disabled')));
        }
        if (tag === 'INPUT') {
            if (attrs.type === 'hidden') return '';
            if (attrs.type === 'checkbox') return Object.prototype.hasOwnProperty.call(attrs, 'checked') ? '1' : '0';
            return attrs.value || '';
        }
        if (tag === 'BUTTON' || (tag === 'A' && /\bzButton\b/.test(attrs.class || ''))) return '';
        if (/\bzdb-null\b/.test(attrs.class || '')) return '';
        return data.childNodes ? read(data.childNodes) : String(data.data == null ? '' : data.data);
    }
    function value(data, field) {
        let result = field.attribute ? attribute(data, field.attribute) : attribute(data, 'data-z-filter-value');
        if (result === null && !field.attribute) result = read(data);
        if (field.type === 'boolean' && (result === null || result === '')) result = '0';
        return field.multiple ? String(result || '').split(',').map(s => s.trim()).filter(Boolean) : result;
    }
    function matches(actual, clause, field) {
        const values = Array.isArray(actual) ? actual : [actual];
        if (clause.op === 'empty') return !values.some(v => String(v == null ? '' : v).trim() !== '');
        if (clause.op === 'notempty') return values.some(v => String(v == null ? '' : v).trim() !== '');
        const test = (v) => {
            let a = normalize(v), b = normalize(clause.value);
            if (field.type === 'number') { a = number(v); b = number(clause.value); if (Number.isNaN(a) || Number.isNaN(b)) return false; }
            if (field.type === 'date') { a = day(v); b = day(clause.value); if (!a || !b) return false; }
            switch (clause.op) {
                case 'eq': case 'ne': return a === b;
                case 'contains': return a.includes(b);
                case 'starts': return a.startsWith(b);
                case 'gt': return a > b;
                case 'gte': return a >= b;
                case 'lt': return a < b;
                case 'lte': return a <= b;
                default: return false;
            }
        };
        return clause.op === 'ne' ? !values.some(test) : values.some(test);
    }
    function node(tag, cls, content) { const el = document.createElement(tag); if (cls) el.className = cls; if (content != null) el.textContent = content; return el; }
    function option(select, val, label) { const el = node('option', '', label); el.value = val; select.appendChild(el); }
    // dates are chosen with the site's date picker (calentim); the value stays Y-m-d, which day() reads
    function attachDatepicker(input) {
        const $ = global.jQuery;
        if (!$ || !$.fn || !$.fn.calentim || !global.moment) { input.type = 'date'; return; }
        input.autocomplete = 'off'; input.placeholder = (global.zDateFormat || 'DD.MM.YYYY');
        Object.defineProperty(input, 'value', {
            get() { const raw = Object.getOwnPropertyDescriptor(HTMLInputElement.prototype, 'value').get.call(input); const m = global.moment(raw, global.zDateFormat || 'DD.MM.YYYY', true); return m.isValid() ? m.format('YYYY-MM-DD') : raw; },
            set(v) { const m = global.moment(v, 'YYYY-MM-DD', true); Object.getOwnPropertyDescriptor(HTMLInputElement.prototype, 'value').set.call(input, m.isValid() ? m.format(global.zDateFormat || 'DD.MM.YYYY') : v); },
            configurable: true
        });
        const start = () => $(input).calentim({ format: global.zDateFormat || 'DD.MM.YYYY', singleDate: true, calendarCount: 1, startEmpty: true, autoCloseOnSelect: true, showHeader: false, showFooter: false, showTimePickers: false, startOnMonday: true, showOn: 'bottom', autoAlign: true, locale: document.documentElement.lang || 'en' });
        setTimeout(start, 0);
    }
    function create(wrapper, fields, key, apply, optionsFor) {
        const state = states.get(key) || { clauses: [] }; states.set(key, state);
        state.clauses = state.clauses.filter(c => fields.some(f => f.key === c.field));
        const old = wrapper.querySelector(':scope > .z-table-filters'); if (old) old.remove();
        const bar = node('div', 'z-table-filters'); bar.setAttribute('role', 'group'); bar.setAttribute('aria-label', text('Filters'));
        const row = node('div', 'z-filter-controls');
        const trigger = node('button', 'zButton secondary z-filter-trigger', '+ ' + text('Add filter')); trigger.type = 'button';
        trigger.setAttribute('aria-label', text('Add filter')); trigger.setAttribute('aria-haspopup', 'dialog');
        if (wrapper._zFilterModal) wrapper._zFilterModal.el.remove();   // the table is built again: no popup is left behind
        const popupBody = node('div', 'z-filter-popup');
        let add; const modal = global.zModal.create({title: text('Add filter'), content: popupBody, buttons: [{label: text('Close'), value: null}, {label: text('Apply filter'), primary: true, onClick: () => { add.click(); return false; }}]});
        const fieldSelect = node('select', 'zSelect'); fieldSelect.setAttribute('aria-label', text('Field'));
        for (const field of fields) option(fieldSelect, field.key, field.label);
        const op = node('select', 'zSelect'); op.setAttribute('aria-label', text('Condition'));
        const valueSlot = node('div', 'z-filter-value');
        add = node('button', 'zButton primary', text('Apply filter')); add.type = 'button';
        const reset = node('button', 'zButton ghost z-filter-reset', text('Clear filters')); reset.type = 'button';
        const chips = node('div', 'z-filter-chips'); chips.setAttribute('aria-live', 'polite');
        function labeled(label, control) { const wrap=node('label','z-filter-popup-field'); wrap.append(node('span','',text(label)),control); return wrap; }
        wrapper._zFilterModal = modal;
        popupBody.append(labeled('Field',fieldSelect),labeled('Condition',op),labeled('Value',valueSlot));
        row.append(trigger); bar.append(row, chips); wrapper.prepend(bar);
        const search = wrapper.querySelector('.datatable-search'); if (search) { search.classList.add('z-filter-search'); row.prepend(search); }
        const dropdown = wrapper.querySelector('.datatable-dropdown'); if (dropdown) row.append(dropdown);
        const top = wrapper.querySelector('.datatable-top'); if (top && !top.children.length) top.classList.add('z-filter-empty-top');
        chips.append(reset);
        trigger.addEventListener('click', () => { modal.show(); fieldSelect.focus(); });
        let input;
        function selected() { return fields.find(f => f.key === fieldSelect.value); }
        function operators() {
            const field = selected(); op.replaceChildren();
            const names = field && ['number','date'].includes(field.type) ? ['eq','ne','gt','gte','lt','lte'] : field && ['select','boolean'].includes(field.type) ? ['eq','ne'] : ['contains','eq','ne','starts'];
            names.concat(['empty','notempty']).forEach(name => option(op, name, text(name)));
            renderInput();
        }
        function renderInput() {
            const field = selected(); if (!field) return;
            const previous = input ? input.value : ''; valueSlot.replaceChildren();
            if (field.type === 'select' || field.type === 'boolean') {
                input = node('select', 'zSelect'); option(input, '', text('Choose a value'));
                const choices = field.type === 'boolean' ? [{value:'1',label:text('Yes')},{value:'0',label:text('No')}] : optionsFor(field);
                for (const choice of choices) option(input, String(choice.value), choice.label);
            } else {
                input = node('input', 'zInput'); input.type = field.type === 'number' && !field.size ? 'number' : 'text'; input.step = 'any';
                if (field.type === 'date') attachDatepicker(input);
            }
            input.setAttribute('aria-label', text('Value')); input.value = previous; input.disabled = ['empty','notempty'].includes(op.value);
            input.addEventListener('keydown', e => { if (e.key === 'Enter') { e.preventDefault(); add.click(); } });
            valueSlot.appendChild(input);
        }
        function redraw() {
            chips.replaceChildren(); chips.hidden = !state.clauses.length;
            state.clauses.forEach((clause, index) => {
                const field = fields.find(f => f.key === clause.field); if (!field) return;
                const choice = (field.type === 'boolean' ? [{value:'1',label:text('Yes')},{value:'0',label:text('No')}] : optionsFor(field)).find(o => String(o.value) === String(clause.value));
                const chip = node('button', 'z-filter-chip', `${field.label} ${text(clause.op)}${['empty','notempty'].includes(clause.op) ? '' : ' ' + (choice ? choice.label : clause.value)} ×`); chip.type = 'button';
                chip.setAttribute('aria-label', text('Remove filter') + ': ' + chip.textContent);
                chip.addEventListener('click', () => { state.clauses.splice(index, 1); redraw(); apply(state.clauses); }); chips.appendChild(chip);
            });
            if (state.clauses.length) chips.append(reset);
        }
        fieldSelect.addEventListener('change', operators); op.addEventListener('change', renderInput);
        add.addEventListener('click', () => {
            const field = selected(); if (!field || state.clauses.length >= 20) return;
            if (!input.disabled && (!input.value.trim() || !input.checkValidity())) { input.reportValidity(); input.focus(); return; }
            state.clauses.push({field:field.key, op:op.value, value:input.disabled ? '' : input.value.trim()}); redraw(); modal.close(); apply(state.clauses);
        });
        reset.addEventListener('click', () => { state.clauses = []; redraw(); apply([]); });
        operators(); redraw();
        return {state, bar, refreshOptions: () => { if (selected() && selected().type === 'select') renderInput(); }};
    }
    function describe(table, index) {
        const fields = [], headers = [...table.querySelectorAll('thead tr:first-child th')];
        headers.forEach((th, column) => {
            const label = th.textContent.trim(); if (!label || th.dataset.zFilter === 'off') return;
            const cells = [...table.querySelectorAll('tbody tr')].map(tr => tr.cells[column]).filter(Boolean);
            let type = th.dataset.zFilterType || (cells.some(td => td.querySelector('select')) ? 'select' : /^ID$/i.test(label) ? 'number' : 'text');
            fields.push({key:'column-'+column, label, column, type, size:th.dataset.zFilterSize === '1', initialOptions: cells.flatMap(td => [...td.querySelectorAll('select option:not([disabled])')].map(o => ({value:o.textContent.trim(),label:o.textContent.trim()})))});
        });
        try { for (const field of JSON.parse(table.dataset.zFilters || '[]')) fields.push(field); } catch (e) { console.error('Invalid table filter configuration', e); }
        return {fields, key:location.pathname + location.search + ':' + (table.id || headers.map(h=>h.textContent.trim()).join('|') + ':' + index)};
    }
    function attach(dt, schema) {
        const fields = schema.fields, managed = new Set();
        if (!fields.length) return;
        function choices(field) {
            if (field.options) return field.options;
            const all = (field.initialOptions || []).concat(dt.data.data.flatMap(row => {
                const v = value(row[field.column] && row[field.column].data, field); return (Array.isArray(v) ? v : [v]).filter(v=>v!=null && String(v)!=='').map(v=>({value:String(v),label:String(v)}));
            }));
            return [...new Map(all.map(o=>[String(o.value),o])).values()].sort((a,b)=>a.label.localeCompare(b.label));
        }
        function apply(clauses) {
            // This adapter uses the pinned library's native column predicates, retaining all rows, sorting and paging.
            for (const column of managed) delete dt.columns._state.filters[column]; managed.clear();
            const byColumn = new Map();
            for (const clause of clauses) { const field=fields.find(f=>f.key===clause.field); if (!field) continue; if (!byColumn.has(field.column)) byColumn.set(field.column,[]); byColumn.get(field.column).push({field,clause}); }
            byColumn.forEach((tests,column) => { dt.columns._state.filters[column] = data => tests.every(t=>matches(value(data,t.field),t.clause,t.field)); managed.add(column); });
            dt._currentPage = 1; dt.update(); dt.emit('datatable.page',1);
        }
        const controls=create(dt.wrapperDOM,fields,schema.key,apply,choices);
        function updateInfo() {
            const total = dt.pages.reduce((n,page)=>n+page.length,0);
            const info = dt.wrapperDOM.querySelector('.datatable-info');
            const per = dt.options.perPage > 0 ? dt.options.perPage : total;
            const start = total ? (dt._currentPage-1)*per+1 : 0;
            if (info) info.textContent = total ? (global.showingOf || dt.options.labels.info).replace(/\{start\}/g,start).replace(/\{end\}/g,Math.min(start+per-1,total)).replace(/\{rows\}/g,total).replace(/\{page\}/g,dt._currentPage).replace(/\{pages\}/g,dt.pages.length) : '';
        }
        dt.on('datatable.update',()=>{controls.refreshOptions();updateInfo();});
        ['datatable.page','datatable.search','datatable.sort','datatable.perpage'].forEach(event => dt.on(event,updateInfo));
        updateInfo();
        if (controls.state.clauses.length) apply(controls.state.clauses);
    }
    function server(wrapper, headers, key, apply) {
        const fields=headers.filter(h=>h.key).map(h=>({key:h.key,label:h.label,type:h.filterType || 'text',column:h.key}));
        return create(wrapper,fields,location.pathname+location.search+':server:'+key,apply,()=>[]);
    }
    global.ZTableFilters={describe,attach,server,matches,read,number,day};
})(window);
