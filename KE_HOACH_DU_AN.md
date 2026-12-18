# KẾ HOẠCH XÂY DỰNG WEBSITE NHÀ HÀNG "QUÁN NHÀ MÌNH"

- **Tên dự án:** Website giới thiệu & đặt món trực tuyến Nhà hàng Ẩm thực Việt **Quán Nhà Mình**
- **Địa chỉ quán (mô phỏng):** 25 Nguyễn Trãi, Nha Trang, Khánh Hòa
- **Tên miền triển khai:** https://baothy10828.id.vn/
- **Quy mô nhóm:** 5 thành viên
- **Nền tảng kỹ thuật:** WordPress 7.2, PHP 8.3, Theme Twenty Twenty-Five, Elementor, WooCommerce, Yoast SEO, Site Kit by Google, Plugin tự phát triển `qnm-restaurant-tools`

---

## 1. Mục tiêu & Phạm vi dự án
1. **Mục tiêu nghiệp vụ:**
   - Xây dựng website giới thiệu không gian ấm cúng, thực đơn minh bạch 30 món ăn đặc trưng của Quán Nhà Mình.
   - Cho phép thực khách đặt bàn trước trực tuyến và đặt món mang về qua giỏ hàng WooCommerce (hỗ trợ AJAX không tải lại trang, mã giảm giá và ≥ 2 phương thức thanh toán thử nghiệm).
   - Xây dựng chuyên mục Tin tức ẩm thực gồm 20 bài viết chuẩn SEO để thu hút truy cập tự nhiên từ Google.
2. **Mục tiêu kỹ thuật & đồ án:**
   - Đạt chuẩn giao diện đáp ứng (Responsive) trên máy tính và điện thoại.
   - Phát triển plugin tùy biến `qnm-restaurant-tools` chạy ổn định, có giải thích mã nguồn.
   - Đảm bảo an toàn vận hành: HTTPS, Git/GitHub có `.gitignore` & `LICENSE`, bản quyền phần mềm/hình ảnh rõ ràng, chặn đăng nhập sai (`Loginizer`), sao lưu định kỳ (`UpdraftPlus`), đo lường bằng Google Analytics & Google Search Console.

---

## 2. Phân công nhiệm vụ (5 thành viên)

| Thành viên | Vai trò chính | Công việc phụ trách | Sản phẩm bàn giao |
| :--- | :--- | :--- | :--- |
| ** Đỗ Ngọc Bảo Thi ** | UI/UX & Elementor | Thiết kế Trang chủ, Giới thiệu, Không gian quán, chỉnh Responsive Mobile/Desktop | Hệ thống trang Elementor, nhận diện màu `#FAF7F2` / `#1E3A2B` |
| ** Trần Tiến Đạt ** | WooCommerce & Bán hàng | Nhập 30 món ăn, cấu hình Giỏ hàng, Thanh toán (COD/Chuyển khoản), Mã giảm giá | Thực đơn 30 món đồng bộ WooCommerce, luồng đặt món mang về |
| ** Trương Ngọc Ánh Tuyết ** | Nội dung & SEO | Lên cấu trúc 5 chuyên mục, viết 20 bài chuẩn SEO, cấu hình Yoast SEO & Search Console | 20 bài viết, `post-sitemap.xml`, khai báo lập chỉ mục Google |
| ** Nguyễn Duy Tấn Anh ** | Lập trình Plugin & Tương tác | Code plugin `qnm-restaurant-tools.php`, Đặt bàn, Liên hệ, Zalo/FB, đánh giá CusRev | Plugin `v2.0.0`, AJAX Add-to-Cart, trang Liên hệ & Đặt bàn |
| ** Vòng Anh Trúc Dung ** | Hạ tầng, Bảo mật & Git | Cấu hình tên miền `.id.vn` + HTTPS, Loginizer, UpdraftPlus, Site Kit, GitHub & Nhật ký AI | Repo GitHub chuẩn (`README`, `LICENSE`, `.gitignore`), bản backup `133.3 MB` |

---

## 3. Kiến trúc trang & Chức năng chính
1. **Trang chủ (`/`):** Hero giới thiệu, câu chuyện quán, món nổi bật, lý do chọn quán, lời nhận xét từ thực khách (CusRev 5 sao), nút đặt bàn.
2. **Giới thiệu (`/quan-nha-minh-gioi-thieu/`):** Dải thông số nổi bật (`30+ Món`, `6 Khu vực`, `100% Tươi`, `10:00 – 22:00`), câu chuyện Bếp Nhà Mình, nút điều hướng sang Thực đơn & Đặt bàn.
3. **Thực đơn (`/quan-nha-minh-thuc-don/`):** 30 món ăn chia theo 6 nhóm, đồng bộ ảnh & link chi tiết sản phẩm WooCommerce, nút `+ Thêm vào giỏ` AJAX.
4. **Không gian quán (`/quan-nha-minh-thu-vien-anh/`):** Giới thiệu 6 khu vực chỗ ngồi (sảnh chính, bàn gia đình 4–8 khách, phòng riêng 8–20 khách, góc trà/tráng miệng).
5. **Tin tức (`/quan-nha-minh-tin-tuc-moi/`):** Bài viết nổi bật (`[bai_viet_noi_bat]`), ô tìm kiếm + lọc theo 5 chuyên mục (`[luoi_tin_tuc]`), lưới 20 bài viết chuẩn SEO và mục **Bài viết liên quan** cuối mỗi bài.
6. **Liên hệ (`/quan-nha-minh-lien-he/`) & Đặt bàn (`/quan-nha-minh-dat-ban/`):** Thông tin quán, Google Maps 25 Nguyễn Trãi, 3 kênh hỗ trợ nhanh, mục Hỏi đáp (FAQ), form đặt bàn/liên hệ và nút nổi Zalo/Facebook/Hotline.
7. **Giỏ hàng (`/?page_id=375`) & Thanh toán (`/?page_id=473`):** Kiểm tra giỏ hàng, áp dụng mã giảm giá (`[qnm_coupon_checker]`), chọn phương thức thanh toán và xác nhận đơn hàng.

---

## 4. Lộ trình triển khai theo từng giai đoạn (12 buổi)

| Giai đoạn | Buổi | Nội dung công việc | Kết quả cần đạt |
| :--- | :---: | :--- | :--- |
| **Giai đoạn 1: Khởi tạo & Giao diện** | 1 – 2 | Chốt chủ đề Quán Nhà Mình; dựng wireframe, cài WordPress, Elementor, WooCommerce; thiết kế các trang chính & menu Responsive | Website chạy được các trang cơ bản trên Desktop & Mobile |
| **Giai đoạn 2: Pháp lý & Plugin riêng** | 3 – 4 | Rà soát giấy phép theme/plugin/ảnh (không dùng nulled); lập trình plugin `qnm-restaurant-tools` (đồng bộ Header/Footer, CSS trang con, AJAX giỏ hàng, shortcode) | Plugin kích hoạt không lỗi; có giải thích từng hàm/hook |
| **Giai đoạn 3: Tên miền & Triển khai** | 5 – 6 | Trỏ tên miền `baothy10828.id.vn`, cài chứng chỉ SSL/HTTPS; nhập đủ 30 món WooCommerce, cấu hình ≥ 2 cách thanh toán & mã giảm giá | Truy cập ổn định qua `https://baothy10828.id.vn/`, đặt món mượt |
| **Giai đoạn 4: Git & Quản lý mã nguồn** | 7 – 9 | Khởi tạo repo GitHub, tạo `README.md`, `LICENSE`, `.gitignore` (chặn `wp-config.php`, `.env`, `.sql`); phân chia 5 thành viên commit đều | Repo sạch sẽ, không lộ mật khẩu, đủ lịch sử commit của nhóm |
| **Giai đoạn 5: Bảo mật, Sao lưu & SEO** | 10 | Cài đặt `Loginizer` (chặn đăng nhập sai), `UpdraftPlus` (sao lưu 133.3 MB); kiểm tra `robots.txt`, `sitemap_index.xml`, đo PageSpeed Mobile (≥ 50) | Website an toàn, có bản sao lưu khôi phục và tốc độ đạt chuẩn |
| **Giai đoạn 6: Nội dung & AI có trách nhiệm** | 11 | Xuất bản đủ 20 bài viết chuẩn SEO (Yoast SEO + Open Graph + Schema); kết nối Site Kit (Analytics & GSC), gửi sitemap; ghi nhật ký sửa lỗi AI (`NHAT_KY_DUNG_AI.md`) | Đủ 20 bài trong `post-sitemap.xml`, nhật ký AI ≥ 3 lần |
| **Giai đoạn 7: Tổng kết & Bảo vệ** | 12 | Rà soát toàn bộ 12 tiêu chí, hoàn thiện slide thuyết trình 12 trang, chuẩn bị vấn đáp & thao tác trực tiếp trong 10 phút | Sẵn sàng demo trực tiếp, vấn đáp và thao tác tại chỗ |

---

## 5. Kế hoạch kiểm thử & Bàn giao trước khi nộp
- [ ] Kiểm tra hiển thị responsive trên điện thoại & máy tính ở tất cả các trang.
- [ ] Thử nghiệm quy trình mua hàng: Thực đơn -> `+ Thêm vào giỏ` (AJAX) -> Giỏ hàng -> Mã giảm giá -> Thanh toán.
- [ ] Kiểm tra trang Tin tức: tìm kiếm từ khóa, lọc chuyên mục, mở bài viết kiểm tra Header/Footer & Bài viết liên quan.
- [ ] Kiểm tra Google Search Console (`post-sitemap.xml` đủ 20 bài) và PageSpeed Insights (Mobile ≥ 50).
- [ ] Kiểm tra GitHub repo có đủ commit của 5 thành viên, không chứa `wp-config.php` hay mật khẩu.
