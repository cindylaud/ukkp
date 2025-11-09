# UKKP Admin - Structure Documentation

## 📁 File Structure

```
backend-ukkp/
├── public/
│   └── css/
│       └── admin.css          # Main stylesheet untuk admin panel
│
└── resources/
    └── views/
        ├── layouts/
        │   └── admin.blade.php      # Layout template dengan sidebar & navigation
        │
        └── admin/
            ├── dashboard.blade.php   # Dashboard page (extends layout)
            └── kesaksian/
                └── index.blade.php   # Kesaksian list page (extends layout)
```

## 🎨 CSS Organization (admin.css)

File CSS dibagi menjadi section yang jelas:

1. **Reset & Base** - Basic HTML reset & body styles
2. **Sidebar Navigation** - Sidebar menu, header, dan logout button
3. **Main Content Area** - Page header, breadcrumb, user info
4. **Buttons** - Semua button variants (primary, success, danger, outline, sm)
5. **Stats Cards** - KPI cards untuk dashboard
6. **Cards & Panels** - Generic card components
7. **Quick Actions Grid** - Action cards layout
8. **Tables** - Table styling dengan hover effects
9. **Badges & Status** - Badge components untuk status
10. **Filters & Search** - Search box dan filter dropdowns
11. **Empty State** - Placeholder untuk data kosong
12. **Pagination** - Pagination controls
13. **Responsive Design** - Media queries untuk mobile

## 🧩 Layout Template (layouts/admin.blade.php)

Template ini menyediakan:
- **Sidebar** dengan navigation menu
- **Main content area** dengan `@yield('content')`
- **Auto-active menu** berdasarkan route
- **Logout button** di sidebar
- **Stack untuk styles & scripts** tambahan

### Cara Menggunakan Layout:

```blade
@extends('layouts.admin')

@section('title', 'Page Title')

@section('content')
  <!-- Your page content here -->
@endsection

@push('styles')
  <!-- Optional: custom CSS untuk page ini -->
@endpush

@push('scripts')
  <!-- Optional: custom JS untuk page ini -->
@endpush
```

## 🎯 Components Available

### Stats Card (Dashboard KPI)
```blade
<div class="stats-grid">
  <div class="stat-card">
    <div class="stat-header">
      <div>
        <div class="stat-label">Label</div>
        <div class="stat-value">{{ $value }}</div>
        <div class="stat-change">Description</div>
      </div>
      <div class="stat-icon blue">📋</div>
    </div>
  </div>
</div>
```

### Action Card
```blade
<div class="quick-actions">
  <a href="#" class="action-card">
    <div class="action-icon">📖</div>
    <div class="action-title">Title</div>
    <div class="action-desc">Description</div>
  </a>
</div>
```

### Table Card
```blade
<div class="card">
  <div class="card-header">
    <h3>Table Title</h3>
  </div>
  
  <div class="filters">
    <!-- Search & filters -->
  </div>
  
  <div class="table-container">
    <table>
      <!-- Table content -->
    </table>
  </div>
  
  <div class="pagination">
    <!-- Pagination controls -->
  </div>
</div>
```

### Badges
```blade
<span class="badge badge-warning">Menunggu</span>
<span class="badge badge-success">Dipublikasikan</span>
<span class="badge badge-danger">Ditolak</span>
<span class="badge badge-info">Info</span>
```

### Buttons
```blade
<button class="btn btn-primary">Primary</button>
<button class="btn btn-success">Success</button>
<button class="btn btn-danger">Danger</button>
<button class="btn btn-outline">Outline</button>
<button class="btn btn-primary btn-sm">Small</button>
```

## 🎨 Color Palette (Current - Neutral)

Palette saat ini menggunakan warna netral yang bisa diganti:

- **Primary**: #3b82f6 (Blue)
- **Success**: #10b981 (Green)
- **Warning**: #f59e0b (Orange)
- **Danger**: #ef4444 (Red)
- **Gray shades**: #64748b, #e8eaf0, #f5f7fa, dll

### Cara Ganti Color Palette:

Edit `public/css/admin.css` dan ganti nilai warna:

```css
/* Example: Change primary color */
.btn-primary {
  background: #YOUR_COLOR;
}

.stat-icon.blue {
  background: #YOUR_LIGHT_COLOR;
  color: #YOUR_DARK_COLOR;
}
```

## 📱 Responsive Breakpoints

- **Desktop**: Default (sidebar visible)
- **Tablet**: < 1024px (sidebar hidden, can be toggled)
- **Mobile**: < 640px (single column layout)

## ✅ Benefits of This Structure

1. **Maintainable**: CSS terpisah, mudah dicari & diedit
2. **Reusable**: Layout template bisa dipakai semua admin pages
3. **Consistent**: Semua page pakai component & style yang sama
4. **Readable**: Kode Blade jadi pendek & clean
5. **Scalable**: Mudah tambah page baru atau component baru

## 🚀 Next Steps

1. Tambah halaman Khotbah (index, create, edit)
2. Tambah halaman Pengguna
3. Custom color palette sesuai brand UKKP
4. Tambah real-time notifications
5. Tambah charts untuk analytics
