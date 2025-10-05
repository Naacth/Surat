# 📚 Panduan Penggunaan Notifikasi Navbar Enhanced

## 🎯 **Cara Menggunakan Sistem Notifikasi Baru**

Dropwdown notifikasi di navbar telah diupgrade dengan fitur-fitur canggih dan modern. Berikut panduan lengkap penggunaannya.

---

## 🔔 **Cara Membuka Notifikasi**

### 🖱️ **Cara Manual**
1. **Lihat Icon Bell** 🎯 - Identifikasi icon bell di navbar (ujung kanan)
2. **Ada Notifikasi Baru?** - Cek apakah ada badge merah dengan angka
3. **Klik Bell** - Click icon bell untuk membuka dropdown

### ⌨️ **Hotkeys**
- **Klik Bell** - Membuat/menutup dropdown notifikasi
- **ESC** - Menutup dropdown saat terbuka

---

## 📊 **Tab System**

### 📋 **Tab "Semua"**
- **Menampilkan:** Semua notifikasi (sudah dibaca + belum dibaca)
- **Digunakan untuk:** Melihat riwayat lengkap notifikasi
- **Shortcut:** Click tab "Semua" di bagian atas dropdown

### 🔴 **Tab "Belum Dibaca"**
- **Menampilkan:** Hanya notifikasi yang belum dibaca
- **Badge:** Menunjukkan jumlah notifikasi unread (lingkaran merah)
- **Digunakan untuk:** Fokus pada notifikasi yang perlu perhatian

---

## 🎨 **Visual Indicators**

### 🔴 **Status Indicators**

#### **Badge di Bell Icon:**
- **Red Badge** = Ada notifikasi belum dibaca
- **Number Badge** = Jumlah notifikasi unread
- **"99+"** = Jika jumlah > 99

#### **Bell Icon States:**
- **Normal Gray** = Tidak ada notifikasi
- **Blue When Open** = Dropdown sedang dibuka
- **Pulse Animation** = Ada notifikasi baru

#### **Notifikasi Card:**
- **Blue Left Border** = Notifikasi belum dibaca
- **No Border** = Notifikasi sudah dibaca
- **Blue Dot** = Indikator unread di samping waktu

---

## 🎛️ **Actions yang Tersedia**

### 💫 **Per Notifikasi**

#### **1. Click Notification Card**
- **Action:** Membuka halaman terkait (surat/disposisi)
- **Side Effect:** Otomatis mark as read
- **Navigate to:**
  - 📧 **Letter** → `/letters/{id}`
  - 📨 **Disposition** → `/dispositions/{id}`
  - 🔔 **System** → `/dashboard`

#### **2. Click Check Icon**
- **Action:** Mark notifikasi sebagai sudah dibaca
- **Location:** Icon check di pojok kanan bawah card
- **Effect:** Blue dot hilang, border hilang

### 🌐 **Global Actions**

#### **1. "Tandai Semua" Button**
- **Location:** Header dropdown notifikasi
- **Action:** Mark semua notifikasi sebagai read
- **Disabled:** Jika tidak ada unread notification
- **Feedback:** Toast message "Semua notifikasi telah ditandai sebagai sudah dibaca"

#### **2. "Lihat Semua Notifikasi"**
- **Location:** Footer dropdown
- **Action:** Navigasi ke halaman notifikasi lengkap
- **Purpose:** Untuk melihat detail lengkap dan pengaturan

---

## 🔄 **Auto-Features**

### ⏰ **Auto Refresh**
- **Interval:** Setiap 30 detik
- **Condition:** Hanya saat dropdown tertutup
- **Purpose:** Untuk update notifikasi baru tanpa mengganggu user

### 🔊 **Notification Sounds**
- **Trigger:** Saat ada notifikasi baru masuk
- **Sound:** Pleasant beep tone (800Hz → 600Hz)
- **Condition:** Jika audio permission tersedia

### 🎊 **Toast Messages**
- **Success:** Hijau - "Semua notifikasi telah ditandai sebagai sudah dibaca"
- **Error:** Merah - "Error menandai notifikasi"
- **Info:** Biru - Notifikasi baru masuk
- **Auto Hide:** 5 detik kemudian

---

## 📱 **Responsive Behavior**

### 💻 **Desktop**
- **Width:** Maximum 500px
- **Position:** Appears from right side
- **Features:** Full hover effects, smooth animations

### 📱 **Mobile**
- **Width:** Adaptive `calc(100vw-2rem)`
- **Position:** Centered/side-aware
- **Touch:** Large target areas untuk touch interaction

---

## 🧪 **Developer Testing**

### 🔍 **Test Functions**

#### **Test New Notification:**
```javascript
// Buka Developer Console (F12)
testNotification();
```

#### **Manual Trigger:**
```javascript
// Trigger custom notification
triggerNewNotification({
    title: 'Custom Test',
    message: 'Ini adalah test notification',
    type: 'system' // 'system', 'letter', 'disposition'
});
```

---

## 🎯 **Notification Types**

### 📧 **Letter Notifications**
- **Icon:** 📧 Fa-envelope-open-text
- **Color:** Blue
- **Action:** Navigate to letter detail
- **Trigger:** Saat surat baru dibuat atau diupdate

### 📨 **Disposition Notifications**
- **Icon:** 📨 Fa-share-alt  
- **Color:** Green
- **Action:** Navigate to disposition detail
- **Trigger:** Saat ada disposisi baru

### 🔔 **System Notifications**
- **Icon:** 🔔 Fa-bell
- **Color:** Gray
- **Action:* Navigate to dashboard
- **Trigger:** Event sistem atau maintenance

---

## 📊 **Time Formatting**

### ⏰ **Relative Time**
- **"Baru saja"** → < 1 menit
- **"X menit yang lalu"** → < 1 jam
- **"X jam yang lalu"** → < 1 hari
- **Date"** → Format Indonesia untuk > 1 hari

---

## 🎨 **Customization**

### 🎯 **CSS Customization**
```css
/* Override notification colors */
.notification-type-letter {
    background-color: your-blue-color !important;
}

.notification-type-disposition {
    background-color: your-green-color !important;
}
```

### 🔊 **Sound Customization**
```javascript
// Override notification sound
playNotificationSound() {
    // Custom audio implementation
    const audio = new Audio('/path/to/custom-sound.mp3');
    audio.play();
}
```

---

## 📋 **Troubleshooting**

### ❌ **Common Issues**

#### **Bell Icon Tidak Terlihat:**
1. Cek apakah user sudah login
2. Cek CSS loading
3. Cek JavaScript errors di console

#### **Notifikasi Tidak Load:**
1. Cek connection ke `/api/notifications`
2. Cek authentication
3. Cek server response

#### **Animations Lambat:**
1. Cek browser performance
2. Disable animations di Developer Tools
3. Check CSS transitions

#### **Sound Tidak Berfungsi:**
1. Cek browser audio permission
2. Cek user interaction requirement
3. Test di incognito mode

---

## 🎉 **Best Practices**

### ✅ **User Experience**
1. **Check Regularly** - Lihat notifikasi secara berkala
2. **Use Filter Tabs** - Gunakan tab "Belum Dibaca" untuk fokus
3. **Mark as Read** - Tandai notifikasi yang sudah dihandle
4. **Quick Actions** - Gunakan klik card untuk navigasi cepat

### 🏃 **Performance Tips**
1. **Close Dropdown** - Tutup dropdown jika tidak digunakan
2. **Reduce Auto Refresh** - Sistem otomatis refresh tanpa mengganggu
3. **Efficient Loading** - Loading state untuk transisi smooth

---

**🎊 Sistem notifikasi navbar enhanced siap digunakan!**

*Untuk pertanyaan atau masalah, hubungi developer atau cek JavaScript console untuk debugging.*
