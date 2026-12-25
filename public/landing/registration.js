const paymentDialog = document.getElementById('payment-result-dialog');
if (paymentDialog) {
    paymentDialog.querySelector('button').addEventListener('click', () => paymentDialog.close());
    paymentDialog.showModal();
}

// A valid submission may take time (especially checkout and email). Keep its
// submitter value when disabling buttons, so Save draft and Pay stay distinct.
document.querySelectorAll('form[method="post"]').forEach(form => {
    let externalSubmitter;
    const unlock = () => {
        delete form.dataset.submitting;
        form.removeAttribute('aria-busy');
        form.querySelectorAll('[data-submit-locked]').forEach(button => {
            button.disabled = false;
            delete button.dataset.submitLocked;
        });
        form.querySelector('[data-submit-action]')?.remove();
        form.querySelector('[data-submit-status]')?.remove();
        if (externalSubmitter) {
            externalSubmitter.disabled = false;
            delete externalSubmitter.dataset.submitLocked;
            externalSubmitter = undefined;
        }
    };
    form.addEventListener('submit', event => {
        if (form.dataset.submitting) {
            event.preventDefault();
            return;
        }
        const submitter = event.submitter;
        if (submitter?.name) {
            const action = document.createElement('input');
            action.type = 'hidden';
            action.name = submitter.name;
            action.value = submitter.value;
            action.dataset.submitAction = '';
            form.append(action);
        }
        form.dataset.submitting = 'true';
        form.setAttribute('aria-busy', 'true');
        form.querySelectorAll('button[type="submit"], button:not([type]), input[type="submit"]').forEach(button => {
            if (button.disabled) return;
            button.disabled = true;
            button.dataset.submitLocked = '';
        });
        if (submitter && !form.contains(submitter) && !submitter.disabled) {
            submitter.disabled = true;
            submitter.dataset.submitLocked = '';
            externalSubmitter = submitter;
        }
        const status = document.createElement('span');
        status.dataset.submitStatus = '';
        status.setAttribute('role', 'status');
        status.textContent = document.documentElement.lang === 'vi' ? 'Đang xử lý…' : 'Submitting…';
        form.append(status);
    });
    window.addEventListener('pageshow', event => { if (event.persisted) unlock(); });
});

if (document.querySelector('[data-package-recommender]')) {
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
    let automatic = !badge.value;
    const fillName = () => {
        if (automatic) badge.value = [badge.form.elements.given_name.value, badge.form.elements.family_name.value].filter(Boolean).join(' ').slice(0, 30);
        updateBadge();
    };
    for (const field of [badge.form.elements.given_name, badge.form.elements.family_name]) field.addEventListener('input', fillName);
    badge.addEventListener('input', () => { automatic = !badge.value; updateBadge(); });
    fillName();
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
        const notice = passport.querySelector('[data-visa-exemptions]');
        notice.hidden = !visa || !notice.dataset.visaExemptions.split(',').includes(passport.querySelector('[name="nationality"]').value);
        const expiry = passport.querySelector('[name="expiry"]').value;
        const departure = passport.querySelector('[name="departure_date"]').value;
        const warning = passport.querySelector('[data-passport-expiry-warning]');
        warning.hidden = true;
        if (visa && /^\d{4}-\d{2}-\d{2}$/.test(expiry) && /^\d{4}-\d{2}-\d{2}$/.test(departure)) {
            const threshold = new Date(`${departure}T00:00:00`);
            const expiryDate = new Date(`${expiry}T00:00:00`);
            if (!Number.isNaN(threshold.getTime()) && !Number.isNaN(expiryDate.getTime())) {
                const day = threshold.getDate();
                threshold.setDate(1);
                threshold.setMonth(threshold.getMonth() + 6);
                threshold.setDate(Math.min(day, new Date(threshold.getFullYear(), threshold.getMonth() + 1, 0).getDate()));
                warning.hidden = expiryDate >= threshold;
            }
        }
    };
    logistics.addEventListener('change', sync);
    logistics.addEventListener('input', sync);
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
            const emailProof = wizard.querySelector('[data-proof-email]');
            emailProof.hidden = emailProof.disabled = category !== 'Local / LMIC';
            proof.hidden = !['Student','Retired','Student/Retired','Local / LMIC'].includes(category)
                || (!emailProof.disabled && wizard.elements.proof_method.value === 'institutional_email');
            proof.querySelector('input').disabled = proof.hidden;
            proof.querySelectorAll('[data-proof-guidance]').forEach(hint => {
                hint.hidden = ![hint.dataset.proofGuidance, 'Student/Retired'].includes(category);
            });
        }
        if (wizard.elements.package) {
            const selected = wizard.elements.package.value;
            const oneDay = ['Main + 1 W/T Day', 'W/T Only (1 day)'].includes(selected);
            const otherDays = [...wizard.querySelectorAll('[data-field="day_1"] select,[data-field="day_2"] select')];
            wizard.querySelectorAll('[data-field="day_1"],[data-field="day_2"]').forEach(row => {
                row.hidden = selected === 'Main';
                const field = row.querySelector('select');
                field.disabled = row.hidden || (oneDay && !field.value && otherDays.some(day => day !== field && day.value));
            });
            const dc = wizard.querySelector('[data-dc]');
            if (dc) {
                dc.hidden = selected.startsWith('W/T Only');
                dc.querySelector('input').disabled = dc.hidden;
            }
        }
        if (wizard.elements.service_cards) {
            wizard.querySelectorAll('.addon').forEach(card => {
                const enabled = card.querySelector('.addon-action input').checked;
                card.querySelectorAll('.addon-fields input,.addon-fields select,.addon-fields textarea').forEach(field => {
                    field.disabled = !enabled;
                });
            });
            wizard.querySelectorAll('[data-guest-index]').forEach(row => {
                const active = wizard.elements.dinner_enabled?.checked && Number(row.dataset.guestIndex) < Number(wizard.elements.guest_dinners.value);
                row.hidden = !active;
                row.disabled = !active;
            });
            const vi = document.documentElement.lang === 'vi';
            const services = [wizard.elements.hotel?.checked && (vi ? 'Khách sạn' : 'Hotel'), wizard.elements.transfer.checked && (vi ? 'Đưa đón sân bay' : 'Airport transfer'),
                wizard.elements.dinner_enabled?.checked && Number(wizard.elements.guest_dinners.value) > 0 && (vi ? 'Vé tiệc × ' : 'Dinner × ')+wizard.elements.guest_dinners.value];
            document.querySelector('[data-summary="Additional services"]').textContent = services.filter(Boolean).join(', ') || '—';
        }
    };
    wizard.addEventListener('input', refresh);
    refresh();
}

const priceForm = document.querySelector('form[data-preview]');
if (priceForm) {
    const output = document.querySelector('[data-total]');
    const fields = new Set(['category','author','package','selected[]','guest_dinners','transfer','transfer_direction','hotel','room','arrival','departure']);
    let timer;
    let lastRequest;
    const updatePrice = () => {
        clearTimeout(timer);
        lastRequest?.abort();
        lastRequest = new AbortController();
        const {signal} = lastRequest;
        output.textContent = output.dataset.pending;
        timer = setTimeout(async () => {
            const body = new URLSearchParams();
            for (const [name,value] of new FormData(priceForm)) {
                if (fields.has(name) && value !== '') body.append(name,value);
            }
            try {
                const response = await fetch(priceForm.dataset.preview, {
                    method:'POST', signal, body, headers:{Accept:'application/json','X-CSRF-TOKEN':priceForm.elements._token.value}
                });
                if (!response.ok) return;
                const {total} = await response.json();
                if (!signal.aborted && total !== null) {
                    output.textContent = Number(total).toLocaleString(document.documentElement.lang,{minimumFractionDigits:2,maximumFractionDigits:2}) + ' USD';
                }
            } catch { /* Keep pending until a valid quote is available. */ }
        },180);
    };
    priceForm.addEventListener('change',updatePrice);
    updatePrice();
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

const paperAuthor = document.querySelector('[data-paper-author]');
const paperStep = document.querySelector('[data-paper-step]');
if (paperAuthor && paperStep) {
    const togglePaperStep = () => { paperStep.hidden = !paperAuthor.checked; };
    paperAuthor.addEventListener('change', togglePaperStep);
    togglePaperStep();
}

const paperFields = document.querySelector('[data-paper-fields]');
if (paperFields) {
    const updatePapers = () => {
        const warning = paperFields.querySelector('[data-paper-upgrade]');
        if (warning) warning.hidden = !paperFields.querySelector('[data-upgrade="1"]:checked:not(:disabled)');
        const count = paperFields.querySelectorAll('[name="selected[]"]:checked:not(:disabled)').length;
        paperFields.querySelector('[data-extra-count]').textContent = Math.max(0, Math.ceil(count / 2) - 1);
    };
    paperFields.addEventListener('change', updatePapers);
    updatePapers();
}

document.querySelectorAll('[data-invoice-field]').forEach(output => {
    const field = document.querySelector('.billing-fields [name="' + output.dataset.invoiceField + '"]');
    const update = () => { output.textContent = field.value.trim() || '—'; };
    field.addEventListener('input', update);
    update();
});

const roster = document.querySelector('[data-group-members]');
if (roster) {
    let next = Math.max(-1, ...Array.from(roster.querySelectorAll('[name^="members["]'))
        .map(field => Number(field.name.match(/^members\[(\d+)\]/)?.[1] ?? -1))) + 1;
    document.querySelector('[data-add-member]').addEventListener('click', () => {
        const member = roster.firstElementChild.cloneNode(true);
        member.querySelectorAll('[name]').forEach(field => {
            field.name = field.name.replace(/members\[\d+\]/, 'members[' + next + ']');
            if (field.tagName === 'SELECT') field.selectedIndex = 0;
            else field.value = '';
        });
        next++;
        roster.append(member);
        member.querySelector('input').focus();
    });
    roster.addEventListener('click', event => {
        if (event.target.matches('[data-remove-member]') && roster.children.length > 1) event.target.closest('fieldset').remove();
    });
}

const affiliationInput = document.querySelector('[data-ror-url]');
if (affiliationInput) {
    let timer;
    const list = document.querySelector('#ror-affiliations');
    affiliationInput.addEventListener('input', () => {
        clearTimeout(timer);
        list.replaceChildren();
        const query = affiliationInput.value.trim();
        if (query.length < 3) return;
        timer = setTimeout(async () => {
            try {
                const url = new URL(affiliationInput.dataset.rorUrl);
                url.searchParams.set('q', query);
                const response = await fetch(url, {headers: {Accept:'application/json'}});
                if (!response.ok) return;
                const names = await response.json();
                if (affiliationInput.value.trim() === query) list.replaceChildren(...names.map(name => new Option(name,name)));
            } catch { /* Free-text affiliations remain available offline. */ }
        },350);
    });
}

// Keep the current step visible when the progress bar overflows on a phone.
const progressViewport = document.querySelector('.progress-scroll');
if (progressViewport) {
    const current = progressViewport.querySelector('[aria-current="step"]');
    const centerCurrentStep = () => {
        if (!current || progressViewport.scrollWidth <= progressViewport.clientWidth) return;
        const offset = current.getBoundingClientRect().left - progressViewport.getBoundingClientRect().left;
        progressViewport.scrollLeft += offset - (progressViewport.clientWidth - current.offsetWidth) / 2;
    };
    centerCurrentStep();
    window.addEventListener('resize', centerCurrentStep);
}
