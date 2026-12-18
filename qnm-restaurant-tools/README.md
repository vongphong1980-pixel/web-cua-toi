# Quán Nhà Mình - Restaurant Tools (`qnm-restaurant-tools`)

Plugin WordPress nhỏ do nhóm phát triển cho website **Quán Nhà Mình**, giúp bổ sung đầy đủ các chức năng theo yêu cầu đồ án.

## Cách cài đặt lên WordPress
1. Vào **WP Admin → Plugins (Gói mở rộng) → Add New (Cài mới) → Upload Plugin**.
2. Chọn file `qnm-restaurant-tools.zip` tại thư mục dự án và bấm **Install Now → Activate Plugin**.
3. Có thể chèn các shortcode sau vào bất kỳ trang Elementor nào bằng widget **Shortcode**:
   - `[qnm_coupon_checker]` — Kiểm tra mã giảm giá thử (`NHAMINH10`, `SUMHOP50K`).
   - `[qnm_contact_form]` — Form liên hệ bảo mật (có nonce + gửi email về `admin_email`).
   - `[qnm_blog_archive]` — Danh sách bài viết có tìm kiếm & lọc theo chuyên mục.

## Giải thích từng phần code (dùng để thuyết trình)
1. **Bảo vệ truy cập trực tiếp (`ABSPATH`)**: Ngăn không cho chạy file PHP trực tiếp ngoài WordPress.
2. **`qnm_tools_enqueue_styles()` (hook `wp_enqueue_scripts`)**: Nạp CSS giao diện chung, sửa lỗi menu mobile không bị `position: absolute` đè lên Hero, và tạo kiểu cho nút nổi Zalo/Facebook.
3. **`qnm_tools_render_social_float()` (hook `wp_footer`)**: Tự động hiển thị 2 nút nổi **Zalo** và **Facebook** ở góc dưới phải trên mọi trang.
4. **`qnm_tools_coupon_shortcode()` (`[qnm_coupon_checker]`)**: Shortcode kiểm tra mã giảm giá thử nghiệm bằng JavaScript (`NHAMINH10` giảm 10%, `SUMHOP50K` giảm 50.000đ cho đơn từ 300.000đ).
5. **`qnm_tools_contact_form_shortcode()` (`[qnm_contact_form]`)**: Form liên hệ sử dụng `wp_nonce_field` / `wp_verify_nonce` chống CSRF, làm sạch dữ liệu bằng `sanitize_text_field` / `sanitize_textarea_field`, và gửi email qua `wp_mail()`.
6. **`qnm_tools_blog_archive_shortcode()` (`[qnm_blog_archive]`)**: Truy vấn `WP_Query` theo từ khóa (`s`) và chuyên mục (`cat`), có `esc_html` / `esc_attr` chống XSS.
