# Icon Component Usage Guide

Dự án đã được tích hợp Heroicons thông qua component Blade `<x-site-icon>` (không dùng `<x-icon>` vì trùng với component của Blade Icons/Filament).

## Cách sử dụng

### Cơ bản
```blade
<x-site-icon name="user" />
```

### Với class tùy chỉnh
```blade
<x-site-icon name="envelope" class="w-6 h-6 text-primary" />
```

### Các icon có sẵn

#### Navigation & UI
- `arrow-right`, `arrow-left`
- `chevron-right`, `chevron-left`, `chevron-up`, `chevron-down`
- `bars-3` (menu)
- `x-mark` (close)

#### Communication
- `envelope` (email)
- `phone`
- `link`

#### Location & Time
- `map-pin`
- `calendar`
- `clock`

#### Actions
- `check`
- `plus`
- `minus`
- `download`
- `upload`
- `share`
- `printer`

#### Content
- `document-text`
- `book-open`
- `academic-cap`
- `globe`
- `home`

#### Feedback
- `information-circle`
- `exclamation-triangle`
- `star`
- `heart`

#### Search & Navigation
- `magnifying-glass`
- `user`

## Ví dụ sử dụng

### Trong button
```blade
<button class="flex items-center gap-2">
    <x-site-icon name="download" class="w-5 h-5" />
    Download
</button>
```

### Trong link
```blade
<a href="#" class="flex items-center gap-2">
    <x-site-icon name="envelope" class="w-4 h-4" />
    Contact Us
</a>
```

### Với text
```blade
<div class="flex items-center gap-2">
    <x-site-icon name="map-pin" class="w-5 h-5 text-primary" />
    <span>123 Main Street</span>
</div>
```

## Thêm icon mới

Để thêm icon mới, chỉnh sửa file `resources/views/components/site-icon.blade.php` và thêm path SVG vào mảng `$icons`.

Bạn có thể tìm icon tại: https://heroicons.com/

