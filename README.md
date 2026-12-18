# Quán Nhà Mình — Website Nhà Hàng Ẩm Thực Việt

Website giới thiệu nhà hàng và đặt món trực tuyến cho **Quán Nhà Mình** (25 Nguyễn Trãi, Nha Trang), xây dựng trên nền tảng **WordPress + Elementor + WooCommerce** cùng plugin tùy biến **`qnm-restaurant-tools`**.

- **Địa chỉ website:** https://baothy10828.id.vn/
- **Ngôn ngữ & nền tảng:** WordPress 7.2, PHP 8.3, Theme Twenty Twenty-Five, Elementor 4.4.3, WooCommerce 11.3.2.

---

## 1. Cấu trúc thư mục

```text
.
├── qnm-restaurant-tools/
│   └── qnm-restaurant-tools.php   # Plugin tùy biến do nhóm xây dựng (kèm hỗ trợ AI)
├── qnm-restaurant-tools.zip       # Gói cài đặt plugin tải lên WordPress Admin
├── README.md                      # Tài liệu dự án, giấy phép & ghi nguồn
├── LICENSE                        # Giấy phép mã nguồn mở GPL-2.0-or-later
├── .gitignore                     # Loại trừ file cấu hình nhạy cảm (wp-config.php, .env, *.sql...)
└── NHAT_KY_DUNG_AI.md             # Nhật ký sử dụng AI có trách nhiệm
```

> **Bảo mật Git:** File `wp-config.php`, `.env`, mật khẩu cơ sở dữ liệu, bản sao lưu (`.sql`, `.wpress`) và thư mục `wp-content/uploads/` đã được loại trừ trong `.gitignore` và không đưa lên GitHub.

---

## 2. Giải thích plugin tùy biến `qnm-restaurant-tools`

Plugin nằm tại [`qnm-restaurant-tools/qnm-restaurant-tools.php`](qnm-restaurant-tools/qnm-restaurant-tools.php), gồm các phần chính:

1. **Chuẩn hóa điều hướng & tương thích Elementor (`wp_enqueue_scripts` / `wp_head`):**
   - Nạp CSS đồng bộ bảng màu kem ấm (`#FAF7F2`) và xanh rêu (`#1E3A2B`) cho trang chi tiết sản phẩm WooCommerce (`is_product()`), trang chi tiết bài viết (`is_single()`), trang lưu trữ tin tức và lưới 3 cột sản phẩm liên quan.
2. **Đồng bộ Header & Footer trên các trang con (`wp_body_open` / `wp_footer`):**
   - Tự động chèn Header (logo Quán Nhà Mình, thanh điều hướng 1 hàng, nút Đặt bàn) và Footer chuẩn trên các trang không dùng Elementor Canvas như trang chi tiết món WooCommerce và chi tiết bài viết.
3. **Liên kết thẻ món ăn & Thêm vào giỏ hàng không chuyển trang (AJAX Add-to-Cart):**
   - Tạo `productMap` từ danh sách sản phẩm WooCommerce (`get_posts(['post_type' => 'product'])`), đồng bộ ảnh đại diện (`get_the_post_thumbnail_url`) và liên kết chi tiết `/san-pham/...` cho thẻ món trên trang Thực đơn.
   - Chặn chuyển trang mặc định khi bấm `+ Thêm vào giỏ`, gọi `/?wc-ajax=add_to_cart`, cập nhật số lượng trên nút giỏ hàng nổi (`#qnm-floating-cart-pill`) và hiện thông báo toast (`#qnm-ajax-toast`).
4. **Hệ thống Shortcode tùy biến:**
   - `[luoi_tin_tuc]`: Hiển thị lưới bài viết tin tức 3 cột tự động cập nhật.
   - `[qnm_blog_archive]`: Hiển thị trang Tin tức kèm **ô tìm kiếm** (`qnm_q`) và **bộ lọc chuyên mục** (`qnm_cat`).
   - `[qnm_coupon_checker]`: Kiểm tra và áp dụng mã giảm giá WooCommerce.
   - `[qnm_contact_form]`: Biểu mẫu liên hệ có nonce bảo mật (`wp_nonce_field`) và lưu phản hồi.

---

## 3. Giấy phép & Ghi nguồn (Theme, Plugin, Hình ảnh)

Dự án **không sử dụng** bất kỳ theme hay plugin bẻ khóa (nulled/cracked). Toàn bộ thành phần đều dùng bản miễn phí chính thức từ WordPress.org hoặc mã tự viết theo giấy phép GPLv2+:

### A. Theme & Plugin sử dụng
| Tên thành phần | Loại | Giấy phép | Nguồn |
| :--- | :--- | :--- | :--- |
| **Twenty Twenty-Five** | Theme mặc định | GPL-2.0-or-later | WordPress.org |
| **Elementor** | Page Builder | GPL-3.0-or-later | WordPress.org |
| **WooCommerce** | Bán hàng & Giỏ hàng | GPL-3.0-or-later | WordPress.org |
| **Yoast SEO** | Tối ưu SEO & Sitemap | GPL-3.0-or-later | WordPress.org |
| **Site Kit by Google** | Kết nối Analytics & Search Console | Apache-2.0 | WordPress.org |
| **Contact Form 7** | Form liên hệ & Đặt bàn | GPL-2.0-or-later | WordPress.org |
| **WPCode Lite** | Quản lý CSS/PHP Snippet | GPL-2.0-or-later | WordPress.org |
| **Customer Reviews for WooCommerce (CusRev)** | Đánh giá sao & ảnh sản phẩm | GPL-3.0-or-later | WordPress.org |
| **WP Mail SMTP** | Cấu hình gửi email đơn hàng/liên hệ | GPL-2.0-or-later | WordPress.org |
| **Yivic Easy Live Chat** | Nút liên hệ nổi Zalo & Điện thoại | GPL-2.0-or-later | WordPress.org |
| **Akismet Anti-spam** | Chống spam bình luận/form | GPL-2.0-or-later | WordPress.org |
| **QNM Restaurant Tools** | Plugin tùy biến của nhóm | GPL-2.0-or-later | Nhóm tự phát triển |

### B. Nguồn hình ảnh
- Hình ảnh minh họa món ăn và không gian quán: Tải lên trực tiếp vào WordPress Media Library từ nguồn ảnh ẩm thực Việt Nam tự sưu tầm có ghi nhận và ảnh minh họa từ **Unsplash** (theo [Unsplash License](https://unsplash.com/license) — miễn phí sử dụng thương mại và phi thương mại, không sử dụng ảnh AI tạo sinh gây sai lệch thông tin).
