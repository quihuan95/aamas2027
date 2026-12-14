if (document.querySelector("#packages #result")) {
    const main = document.querySelector('#main');
    const days = document.querySelector('#days');
    const paper = document.querySelector('#paper');
    const result = document.querySelector('#result');
    function update() {
        const vi = document.documentElement.lang === 'vi';
        const n = Number(days.value);
        let message;
        if (main.value === '0' && paper.value === '1') {
            message = vi ? 'Bài main track cần gói có hội nghị chính.' : 'Choose a package that includes the main conference to cover a main-track paper.';
        } else if (main.value === '0' && !n) {
            message = vi ? 'Hãy chọn ít nhất một ngày tham dự.' : 'Select at least one day to attend.';
        } else {
            const parts = [];
            if (main.value === '1') parts.push(vi ? 'Hội nghị chính' : 'Main Conference');
            if (n) parts.push(vi ? n + ' ngày workshop/tutorial' : n + ' workshop/tutorial ' + (n === 1 ? 'day' : 'days'));
            message = parts.join(' + ');
        }
        result.textContent = message;
    }
    [main, days, paper].forEach(input => input.addEventListener('change', update));
    update();
}


const countdown = document.querySelector('[data-deadline]');
if (countdown) {
    const deadline = Date.parse(countdown.dataset.deadline);
    const locale = document.documentElement.lang;
    const days = new Intl.NumberFormat(locale, { style: 'unit', unit: 'day', unitDisplay: 'long' });
    const hours = new Intl.NumberFormat(locale, { style: 'unit', unit: 'hour', unitDisplay: 'long' });
    const minutes = new Intl.NumberFormat(locale, { style: 'unit', unit: 'minute', unitDisplay: 'long' });
    function refresh() {
        const remaining = Math.ceil((deadline - Date.now()) / 60000);
        countdown.textContent = remaining > 0
            ? [days.format(Math.floor(remaining / 1440)), hours.format(Math.floor(remaining / 60) % 24), minutes.format(remaining % 60)].join(', ')
            : countdown.dataset.ended;
    }
    refresh();
    window.setInterval(refresh, 30000);
}

const orcid = document.querySelector('input[name="orcid"]');
if (orcid) {
    const compact = value => value.replace(/[ -]/g, '').toUpperCase();
    orcid.addEventListener('input', event => {
        const original = orcid.value;
        const before = compact(original.slice(0, orcid.selectionStart)).length;
        const formatted = compact(original).match(/.{1,4}/g)?.join(' ') || '';
        if (formatted === original) return;
        orcid.value = formatted;
        let caret = before + Math.floor(Math.max(0, before - 1) / 4);
        if (event.inputType === 'deleteContentForward' && formatted[caret] === ' ') caret++;
        orcid.setSelectionRange(caret, caret);
    });
}

const badge = document.querySelector('[data-badge-input]');
if (badge) {
    const preview = document.querySelector('[data-badge-preview]');
    const affiliation = badge.form.elements.affiliation;
    const organisation = document.querySelector('[data-badge-affiliation]');
    const updateBadge = () => {
        preview.textContent = badge.value;
        organisation.textContent = affiliation.value;
    };
    badge.addEventListener('input', updateBadge);
    affiliation.addEventListener('input', updateBadge);
    updateBadge();
}
const logistics = document.querySelector('.delegate-logistics');
document.querySelectorAll('[data-preference]').forEach(group => {
    const select = group.querySelector('select');
    const details = document.getElementById(select.getAttribute('aria-controls'));
    const input = details.querySelector('input, textarea');
    const sync = () => {
        const other = select.value === 'Other';
        details.hidden = !other;
        input.disabled = !other;
        input.required = other;
    };
    select.addEventListener('change', sync);
    sync();
});
if (logistics) {
    const sync = () => {
        const visa = logistics.querySelector('[name="visa"]').checked;
        const passport = logistics.querySelector('.passport-fields');
        passport.hidden = !visa;
        passport.disabled = !visa;
    };
    logistics.addEventListener('change', sync);
    sync();
}
const wizard = document.querySelector('.delegate .columns form');
if (wizard) {
    const refresh = () => {
        for (const [name, label] of [['category','Delegate category'],['package','Package']]) {
            const choice = wizard.querySelector('input[name="'+name+'"]:checked,select[name="'+name+'"]');
            const output = document.querySelector('[data-summary="'+label+'"]');
            if (choice && output && choice.value) output.textContent = choice.value;
        }
        const proof = wizard.querySelector('[data-field="proof"]');
        if (proof) {
            const category = wizard.elements.category.value;
            proof.hidden = !['Student','Retired','Student/Retired'].includes(category);
            wizard.querySelectorAll('[data-fee-group]').forEach(group => {
                group.hidden = group.dataset.feeGroup !== category;
            });
            wizard.querySelector('[data-fee-pending]').hidden = ['Regular','Student'].includes(category);
        }
        if (wizard.elements.service_cards) {
            wizard.querySelectorAll('.addon').forEach(card => {
                const enabled = card.querySelector('.addon-action input').checked;
                card.querySelectorAll('.addon-fields input,.addon-fields select,.addon-fields textarea').forEach(field => {
                    field.disabled = !enabled;
                });
            });
            const vi = document.documentElement.lang === 'vi';
            const services = [wizard.elements.hotel.checked && (vi ? 'Khách sạn' : 'Hotel'), wizard.elements.transfer.checked && (vi ? 'Đưa đón sân bay' : 'Airport transfer'),
                wizard.elements.dinner_enabled.checked && Number(wizard.elements.guest_dinners.value) > 0 && (vi ? 'Vé tiệc × ' : 'Dinner × ')+wizard.elements.guest_dinners.value];
            document.querySelector('[data-summary="Additional services"]').textContent = services.filter(Boolean).join(', ') || '—';
        }
    };
    wizard.addEventListener('input', refresh);
    refresh();
}

document.querySelectorAll('[data-resend-wait]').forEach(resend => {
    if (!Number(resend.dataset.resendWait)) return;
    const availableAt = Date.now() + Number(resend.dataset.resendWait) * 1000;
    const countdown = resend.querySelector('[data-countdown]');
    function tick() {
        const seconds = Math.max(0, Math.ceil((availableAt - Date.now()) / 1000));
        countdown.textContent = seconds ? ' (' + seconds + 's)' : '';
        resend.disabled = seconds > 0;
        if (seconds) window.setTimeout(tick, 250);
    }
    tick();
});

const directory = document.querySelector('.site-directory');
if (directory) {
    const trigger = directory.querySelector('summary');
    const groups = directory.querySelectorAll('.directory-group');
    groups.forEach(group => {
        group.querySelector('summary').addEventListener('click', event => {
            if (group.open && window.matchMedia('(min-width:761px)').matches) {
                event.preventDefault();
                return;
            }
            groups.forEach(other => { if (other !== group) other.open = false; });
        });
    });
    document.addEventListener('click', event => {
        if (!directory.contains(event.target)) directory.open = false;
    });
    directory.addEventListener('focusout', event => {
        if (event.relatedTarget && !directory.contains(event.relatedTarget)) directory.open = false;
    });
    document.addEventListener('keydown', event => {
        if (event.key === 'Escape' && directory.open) {
            directory.open = false;
            trigger.focus();
        }
    });
}

const paperSearch = document.querySelector('[data-paper-search]');
if (paperSearch) {
    const rows = document.querySelectorAll('.paper-row');
    paperSearch.addEventListener('input', () => {
        const id = paperSearch.value.trim().toLowerCase();
        let matches = 0;
        rows.forEach(row => {
            row.hidden = !row.querySelector('.paper-id').textContent.toLowerCase().includes(id);
            if (!row.hidden) matches++;
        });
        document.querySelector('[data-paper-empty]').hidden = matches > 0;
    });
}

document.querySelectorAll('[data-invoice-field]').forEach(output => {
    const field = document.querySelector('.billing-fields [name="' + output.dataset.invoiceField + '"]');
    const update = () => { output.textContent = field.value.trim() || '—'; };
    field.addEventListener('input', update);
    update();
});
