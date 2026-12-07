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

const badge = document.querySelector('[data-badge-input]');
if (badge) {
    const preview = document.querySelector('[data-badge-preview]');
    const updateBadge = () => { preview.textContent = badge.value; };
    badge.addEventListener('input', updateBadge);
    updateBadge();
}
for (const [toggle, fields] of Object.entries({
    hotel: ['room', 'arrival', 'departure', 'room_notes'],
    visa: ['passport_name','birth','gender','nationality','passport','expiry','entry','exit','port'],
})) {
    const control = document.querySelector('input[name="' + toggle + '"]');
    if (!control) continue;
    function updateFields() {
        for (const field of fields) {
            const label = document.querySelector('[data-field="' + field + '"]');
            label.hidden = !control.checked;
        }
    }
    control.addEventListener('change', updateFields);
    updateFields();
}
const category = document.querySelector('select[name="category"]');
if (category) {
    const proof = document.querySelector('[data-field="proof"]');
    const showProof = () => { proof.hidden = category.value !== 'Student/Retired'; };
    category.addEventListener('change', showProof);
    showProof();
}
