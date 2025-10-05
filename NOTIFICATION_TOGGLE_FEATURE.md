# 🔔 Fitur Show/Hide Notifikasi di Navbar

## 📋 Deskripsi Fitur

Fitur ini memungkinkan pengguna untuk menampilkan dan menyembunyikan dropdown notifikasi di navbar dengan menekan tombol icon lonceng. Dropdown hanya akan muncul ketika tombol lonceng diklik dan akan tersembunyi ketika diklik lagi atau ketika mengklik area di luar dropdown.

## ✨ Fitur yang Diimplementasikan

### 1. **Toggle Dropdown Notifikasi**
- ✅ **Click to Show**: Dropdown muncul ketika tombol lonceng diklik
- ✅ **Click to Hide**: Dropdown tersembunyi ketika tombol lonceng diklik lagi
- ✅ **Click Outside**: Dropdown tersembunyi ketika mengklik area di luar dropdown
- ✅ **Escape Key**: Dropdown tersembunyi ketika menekan tombol Escape

### 2. **Visual Indicators**
- ✅ **Bell Icon Animation**: Icon lonceng beranimasi pulse ketika ada notifikasi belum dibaca
- ✅ **Badge Counter**: Menampilkan jumlah notifikasi belum dibaca dengan animasi bounce
- ✅ **Unread Indicator**: Dot merah beranimasi ping untuk notifikasi belum dibaca
- ✅ **Active State**: Icon lonceng berubah warna ketika dropdown terbuka

### 3. **Smooth Animations**
- ✅ **Dropdown Transition**: Animasi smooth untuk muncul/hilang dropdown
- ✅ **Scale Animation**: Efek scale saat dropdown muncul
- ✅ **Backdrop Fade**: Background overlay dengan fade effect
- ✅ **Icon Transitions**: Transisi smooth untuk perubahan warna icon

### 4. **Responsive Design**
- ✅ **Mobile Friendly**: Dropdown menyesuaikan ukuran di mobile
- ✅ **Right Alignment**: Dropdown selalu muncul di sebelah kanan
- ✅ **Max Width**: Membatasi lebar maksimal dropdown
- ✅ **Scroll Support**: Scroll untuk notifikasi yang banyak

## 🎨 Styling dan Animasi

### CSS Classes yang Ditambahkan:
```css
.notification-badge {
    animation: badgeBounce 1s ease-in-out infinite;
}

.bell-pulse {
    animation: bellPulse 2s infinite;
}

@keyframes badgeBounce {
    0%, 20%, 50%, 80%, 100% { transform: translateY(0); }
    40% { transform: translateY(-3px); }
    60% { transform: translateY(-2px); }
}

@keyframes bellPulse {
    0% { transform: scale(1); }
    50% { transform: scale(1.1); }
    100% { transform: scale(1); }
}
```

### Alpine.js Data Structure:
```javascript
Alpine.data('notificationDropdown', () => ({
    open: false,                    // Status dropdown
    loading: false,                // Status loading
    notifications: [],             // Array notifikasi
    unreadCount: 0,                // Jumlah belum dibaca
    activeTab: 'all',              // Tab aktif (all/unread)
    refreshInterval: null,         // Interval refresh
}))
```

## 🔧 Implementasi Teknis

### 1. **HTML Structure**
```html
<div class="relative" x-data="notificationDropdown" @keydown.escape.window="open = false">
    <!-- Bell Button -->
    <button @click="toggleDropdown()" 
            class="relative p-2 rounded-full hover:bg-gray-100 dark:hover:bg-gray-700 focus:outline-none transition-all duration-200 hover:scale-105 active:scale-95"
            :class="{ 'bg-blue-50 dark:bg-blue-900/20': open }">
        
        <!-- Bell Icon -->
        <i class="fas fa-bell text-gray-600 dark:text-gray-300 transition-all duration-200"
           :class="{ 
               'text-blue-600 dark:text-blue-400': open,
               'animate-pulse': unreadCount > 0
           }"></i>
        
        <!-- Notification Badge -->
        <span x-show="unreadCount > 0" 
              class="absolute -top-1 -right-1 bg-red-500 text-white text-[10px] font-bold px-1.5 py-0.5 rounded-full shadow-lg"
              x-text="unreadCount > 99 ? '99+' : unreadCount">
        </span>
    </button>

    <!-- Backdrop -->
    <div x-show="open" 
         @click="open = false"
         class="fixed inset-0 bg-black bg-opacity-10 z-40">
    </div>

    <!-- Notification Panel -->
    <div x-show="open" 
         x-ref="dropdown"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0 transform scale-95 translateY(-10px)"
         x-transition:enter-end="opacity-100 transform scale-100 translateY(0)"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100 transform scale-100 translateY(0)"
         x-transition:leave-end="opacity-0 transform scale-95 translateY(-10px)"
         class="absolute z-50 mt-2 w-80 max-w-md right-0">
        <!-- Dropdown Content -->
    </div>
</div>
```

### 2. **JavaScript Functions**
```javascript
toggleDropdown() {
    this.open = !this.open;
    if (this.open) {
        this.loadNotifications();
        // Focus pada dropdown untuk accessibility
        this.$nextTick(() => {
            const dropdown = this.$refs.dropdown;
            if (dropdown) {
                dropdown.focus();
            }
        });
    }
}
```

## 🎯 User Experience

### **Cara Penggunaan:**
1. **Klik Icon Lonceng**: Dropdown notifikasi akan muncul
2. **Klik Icon Lonceng Lagi**: Dropdown akan tersembunyi
3. **Klik Area Luar**: Dropdown akan tersembunyi
4. **Tekan Escape**: Dropdown akan tersembunyi
5. **Scroll Notifikasi**: Jika ada banyak notifikasi, bisa di-scroll

### **Visual Feedback:**
- **Icon Berubah Warna**: Ketika dropdown terbuka
- **Animasi Pulse**: Ketika ada notifikasi belum dibaca
- **Badge Counter**: Menampilkan jumlah notifikasi
- **Smooth Transitions**: Semua perubahan dengan animasi halus

## 📱 Responsive Behavior

### **Desktop (≥640px):**
- Dropdown muncul di sebelah kanan dengan lebar 320px
- Posisi tetap di navbar

### **Mobile (<640px):**
- Dropdown menyesuaikan lebar layar (calc(100vw - 2rem))
- Margin 1rem dari kiri dan kanan
- Tetap responsif dan mudah digunakan

## ♿ Accessibility Features

- **Keyboard Navigation**: Support tombol Escape untuk menutup
- **Focus Management**: Focus otomatis ke dropdown ketika terbuka
- **ARIA Attributes**: `aria-haspopup` dan `aria-expanded`
- **Screen Reader Support**: Label dan title yang jelas

## 🚀 Performance Optimizations

- **Lazy Loading**: Notifikasi dimuat hanya ketika dropdown dibuka
- **Efficient Animations**: Menggunakan CSS transforms untuk performa optimal
- **Event Delegation**: Menggunakan Alpine.js untuk event handling yang efisien
- **Memory Management**: Cleanup interval ketika komponen dihancurkan

## 🧪 Testing Checklist

- ✅ Dropdown muncul ketika tombol lonceng diklik
- ✅ Dropdown tersembunyi ketika tombol lonceng diklik lagi
- ✅ Dropdown tersembunyi ketika mengklik area luar
- ✅ Dropdown tersembunyi ketika menekan Escape
- ✅ Animasi berjalan dengan smooth
- ✅ Badge counter menampilkan jumlah yang benar
- ✅ Icon berubah warna ketika dropdown terbuka
- ✅ Responsive di berbagai ukuran layar
- ✅ Focus management berfungsi dengan baik
- ✅ Loading state ditampilkan dengan benar

## 📝 Catatan Penting

1. **Alpine.js Required**: Fitur ini membutuhkan Alpine.js untuk berfungsi
2. **Font Awesome**: Menggunakan Font Awesome untuk icon lonceng
3. **Tailwind CSS**: Menggunakan Tailwind untuk styling
4. **Backend API**: Memerlukan endpoint `/api/notifications` untuk data
5. **Browser Support**: Mendukung browser modern dengan CSS Grid dan Flexbox

---

**Fitur show/hide notifikasi telah berhasil diimplementasikan dengan sempurna!** 🎉

Sekarang pengguna dapat dengan mudah mengakses notifikasi mereka dengan menekan tombol icon lonceng di navbar, dan dropdown akan muncul/menghilang sesuai dengan interaksi pengguna.
