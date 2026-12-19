@php($emails = preg_split('/[\s,;]+/', $values['dc_emails'] ?? '', flags: PREG_SPLIT_NO_EMPTY))
<div class="dc-email-table" wire:ignore x-data="{
    rows: @js($emails ?: ['']),
    sync() {
        $wire.$set('values.dc_emails', this.rows.map(email => email.trim()).filter(Boolean).join('\n'), false)
    },
    focusRow(index) {
        $nextTick(() => $refs.body.querySelectorAll('input')[index]?.focus())
    },
    add() {
        this.rows.push('')
        this.focusRow(this.rows.length - 1)
    },
    remove(index) {
        this.rows.splice(index, 1)
        if (!this.rows.length) this.rows.push('')
        this.sync()
        this.focusRow(Math.min(index, this.rows.length - 1))
    },
    paste(event, index) {
        const text = event.clipboardData.getData('text/plain').trimEnd()
        if (!/[\r\n\t]/.test(text)) return
        event.preventDefault()
        const cells = text.split(/\r\n|[\r\n\t]/).map(cell => cell.trim())
        cells.forEach((cell, offset) => { this.rows[index + offset] = cell })
        this.sync()
        this.focusRow(index + cells.length - 1)
    }
}">
    <table>
        <caption>Danh sách đại biểu được chọn dự Doctoral Consortium</caption>
        <thead><tr><th scope="col">STT</th><th scope="col">Email đăng ký</th><th scope="col"><span class="sr-only">Thao tác</span></th></tr></thead>
        <tbody x-ref="body">
            <template x-for="(email, index) in rows" :key="index">
                <tr>
                    <th scope="row" x-text="index + 1"></th>
                    <td><input type="email" :aria-label="'Email dòng ' + (index + 1)" :value="email"
                        @input="rows[index] = $event.target.value; sync()" @paste="paste($event, index)"
                        @keydown.enter.prevent="index === rows.length - 1 ? add() : focusRow(index + 1)"
                        autocomplete="off" spellcheck="false"></td>
                    <td><button type="button" @click="remove(index)" :aria-label="'Xóa dòng ' + (index + 1)">Xóa</button></td>
                </tr>
            </template>
        </tbody>
    </table>
    <div class="dc-email-tools">
        <button type="button" @click="add()">+ Thêm dòng</button>
        <span>Dán một cột email từ Excel hoặc nhấn Enter để nhập dòng tiếp theo.</span>
    </div>
</div>
