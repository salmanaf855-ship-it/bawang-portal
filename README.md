<div align="center">

# 🧅 Bawang Merah

### Portal Bawang Merah — Menghubungkan Petani dengan Pasar

[![Laravel](https://img.shields.io/badge/Laravel-13-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)](https://laravel.com)
[![PHP](https://img.shields.io/badge/PHP-8.5-777BB4?style=for-the-badge&logo=php&logoColor=white)](https://php.net)
[![Tailwind CSS](https://img.shields.io/badge/Tailwind-4-06B6D4?style=for-the-badge&logo=tailwindcss&logoColor=white)](https://tailwindcss.com)
[![MySQL](https://img.shields.io/badge/MySQL-MariaDB-4479A1?style=for-the-badge&logo=mysql&logoColor=white)](https://mysql.com)
[![License](https://img.shields.io/badge/License-MIT-green?style=for-the-badge)](LICENSE)

<br>

> 🌾 **Menghubungkan hasil panen petani dengan kebutuhan pembeli dan pasar.**
> Perdagangan bawang merah · Penyediaan benih · Kemitraan petani

</div>

---

## ✨ Tentang Project

**Bawang Portal** adalah portal web yang menghubungkan petani bawang merah dengan pasar — menyediakan informasi produk, harga terkini, edukasi varietas benih, dan kanal komunikasi untuk kemitraan.

Dibangun dengan **Laravel 13**, **Tailwind CSS 4**, dan **MySQL** — responsive, cepat, dan mudah dikelola lewat panel admin.

---

## 🎯 Fitur Utama

<table>
<tr>
<td width="50%">

### 🌐 Halaman Publik
- 🏠 **Beranda** — Hero, tentang, produk, alur, distribusi
- 📖 **Tentang Kami** — Profil, layanan, galeri kegiatan
- 🧅 **Produk** — Katalog bawang merah & benih
- 💰 **Harga** — Harga dinamis + riwayat perubahan
- 🤝 **Kemitraan** — Alur & syarat penawaran petani
- 📚 **Edukasi** — 7 varietas unggul + artikel
- 📞 **Kontak** — Form → DB, WhatsApp, FAQ, lokasi

</td>
<td width="50%">

### 🔐 Admin Panel
- 📊 **Dashboard** — Statistik dinamis
- 🧅 **Kelola Produk** — CRUD katalog
- 💰 **Kelola Harga** — CRUD + riwayat otomatis
- 📜 **Riwayat Harga** — Manual entry & edit
- 💬 **Pesan Masuk** — Inbox dari form kontak
- 🔑 **Autentikasi** — Login/logout admin
- 🛡️ **Middleware** — Proteksi route admin

</td>
</tr>
</table>

---

## 🎨 Preview

> 📸 *Screenshots coming soon — tambahkan gambar di folder `docs/screenshots/`*

| Beranda | Produk | Harga |
|:---:|:---:|:---:|
| 🏠 Hero + stat | 🧅 Katalog | 💰 Dinamis |
| *screenshot* | *screenshot* | *screenshot* |

| Edukasi | Admin Dashboard | Admin Produk |
|:---:|:---:|:---:|
| 📚 7 varietas | 📊 Statistik | 🧅 CRUD |
| *screenshot* | *screenshot* | *screenshot* |

---

## 🛠️ Tech Stack

<div align="center">

| Backend | Frontend | Database | Tools |
|:---:|:---:|:---:|:---:|
| ![Laravel](https://img.shields.io/badge/Laravel_13-FF2D20?logo=laravel&logoColor=white) | ![Tailwind](https://img.shields.io/badge/Tailwind_4-06B6D4?logo=tailwindcss&logoColor=white) | ![MySQL](https://img.shields.io/badge/MySQL_8-4479A1?logo=mysql&logoColor=white) | ![Vite](https://img.shields.io/badge/Vite-646CFF?logo=vite&logoColor=white) |
| ![PHP](https://img.shields.io/badge/PHP_8.5-777BB4?logo=php&logoColor=white) | ![Alpine](https://img.shields.io/badge/Vanilla_JS-F7DF1E?logo=javascript&logoColor=black) | ![MariaDB](https://img.shields.io/badge/MariaDB_13-003545?logo=mariadb&logoColor=white) | ![Composer](https://img.shields.io/badge/Composer-885630?logo=composer&logoColor=white) |

</div>

### 🎨 Design System

Token warna terpusat di `resources/css/app.css` via Tailwind v4 `@theme`:

```css
@theme {
    /* Brand Pink */
    --color-brand:      #c94670;
    --color-brand-dark: #a92f55;
    --color-brand-soft: #fff0f4;
    --color-brand-tint: #fff8fa;

    /* Leaf Green (Benih) */
    --color-leaf:       #587b50;
    --color-leaf-dark:  #41633b;
    --color-leaf-soft:  #f1f4e9;

    /* Neutral */
    --color-ink:        #30232a;
    --color-muted:      #82767c;
    --color-line:       #f1e5e9;
}
