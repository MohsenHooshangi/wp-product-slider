# WC Product Slider – WordPress Product & Campaign Slider Plugin

A lightweight WordPress plugin to showcase **WooCommerce products** and **marketing campaigns** in responsive sliders.  
Built for performance and easy integration via **shortcodes** or **template tags**.

---

## 🔧 Project Overview

- **Role:** Full plugin development (PHP + CSS + JS)
- **Status:** Completed
- **Test Environment:** [Localhost – mh-develop.local](http://mh-develop.local)

---

## 🧰 Technologies Used

- **PHP (WordPress)** – Shortcodes, settings page, template loader.
- **JavaScript** – Slider behavior using `swiper-bundle.min.js`.
- **CSS** – Custom styles + `swiper-bundle.min.css` for UI.
- **WooCommerce** – Product querying & data (price, thumbnail, link).

---

## 🧠 Features

- Responsive **product slider** (latest, on-sale, featured, by category).
- Optional **campaign slider** (custom slides/images/banners).
- **Shortcode** for easy placement inside pages/posts or Elementor HTML widget.
- Slider options: slides per view, autoplay, loop, navigation, pagination.
- Admin settings page for default behavior.
- Works with any theme; RTL friendly.


---

## 📄 File Details

### `core.php`
- Initializes the plugin.
- Registers **shortcode** (e.g. `[wc_ps_slider]`).
- Enqueues Swiper & plugin assets.
- Loads view template.

### `assets/css/front/style.css`
- Base styles for slider wrapper, cards, titles, prices, controls.
- RTL-safe adjustments.

### `assets/css/front/swiper-bundle.min.css`
- Vendor CSS for Swiper slider UI (navigation, pagination).

### `assets/js/admin/main.js`
- Initializes Swiper instance(s).
- Reads data attributes (autoplay, loop, slides-per-view) from markup.

### `view/wc-ps-product-slider.php`
- Renders slider HTML.
- Loops over WooCommerce products (query args via shortcode attributes).

---

## ▶️ Shortcode Usage

```text
[wc_ps_slider
  type="latest"          /* latest|featured|onsale|category */
  category="drives"      /* slug of product category */
  per_page="12"          /* number of products to fetch */
  slides_per_view="4"    /* 1..6 */
  autoplay="true"        /* true|false */
  loop="true"            /* true|false */
  pagination="true"      /* true|false */
  navigation="true"      /* true|false */
]

[wc_ps_slider type="latest" slides_per_view="4" autoplay="true" loop="true"]
[wc_ps_slider type="category" category="industrial-electricity" slides_per_view="3"]

---

## 📸 Screenshots

| Screenshot                      | Description             |
| ------------------------------- | ----------------------- |
| `Sample-Product-Slider.JPG`     | Frontend product slider |
| `Sample-Slider.JPG`             | Alternate slider style  |
| `Slider-Settings-Dashboard.png` | Admin settings page     |

---

## 🗂️ Installation

1. Upload the wc-product-slider folder to wp-content/plugins/.
2. Activate WC Product Slider from Dashboard → Plugins.
3. Use the [wc_ps_slider] shortcode in pages/posts or a shortcode widget.

---

## 📌 Notes

- Requires WooCommerce active for product queries.
- Swiper assets are bundled locally for reliability.
- Tested on PHP 8.x and WordPress 6.x.

---

## 📬 Contact

If you’d like to learn more or collaborate:

- 📧 Email: **mr.hooshangi.official@gmail.com**  
- 🌐 Website: [www.mohsenhooshangi.ir](https://www.mohsenhooshangi.ir)  
- 🖥️ GitHub: [github.com/MohsenHooshangi](https://github.com/MohsenHooshangi)
- 🖥️ Linkedin: [linkedin.com/in/mohsen-houshangi](https://linkedin.com/in/mohsen-houshangi)
