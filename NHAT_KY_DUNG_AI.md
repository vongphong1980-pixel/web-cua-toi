# Nhật Ký Sử Dụng AI Có Trách Nhiệm

Dự án: **Website Quán Nhà Mình (`baothy10828.id.vn`)**  
Nguyên tắc: Mọi mã nguồn và nội dung do AI hỗ trợ đều được nhóm kiểm tra trực tiếp trên website, phát hiện lỗi/thiếu sót và chỉnh sửa lại trước khi nghiệm thu.

---

## Lần 1: Đồng bộ giao diện trang con & Menu trên điện thoại
- **Hỏi AI việc gì:** Nhờ AI viết CSS & HTML để đồng bộ Header/Footer và trang chi tiết sản phẩm WooCommerce (`single-product`), chi tiết bài viết (`single-post`) khớp với Trang chủ.
- **AI sai hoặc thiếu chỗ nào:** Khi hiển thị trên điện thoại và trang con, menu mặc định của theme Twenty Twenty-Five vẫn hiện đè thành nhiều dòng ở đầu trang, đồng thời khu vực "Sản phẩm liên quan" bên dưới trang chi tiết món bị bóp hẹp thành 1 cột hẹp làm chữ rớt dòng.
- **Kiểm tra và sửa thế nào:** Nhóm kiểm tra trực tiếp bằng DevTools trên trình duyệt (chế độ mobile và desktop), bổ sung CSS ẩn block header/footer mặc định của theme trên `is_product()` / `is_single()`, ép lưới `.products` thành 3 cột cân đối (`grid-template-columns: repeat(3, 1fr)`) và kiểm tra lại không còn vỡ bố cục.

## Lần 2: Chức năng Thêm vào giỏ hàng & Liên kết ảnh sản phẩm vào Thực đơn
- **Hỏi AI việc gì:** Nhờ AI viết chức năng bấm `+ Thêm vào giỏ` trên trang Thực đơn và tự động đồng bộ hình ảnh sản phẩm WooCommerce lên thẻ món ăn.
- **AI sai hoặc thiếu chỗ nào:**
  1. Ban đầu nút `+ Thêm vào giỏ` gắn link `?add-to-cart=ID` khiến khách bấm vào bị chuyển thẳng sang trang Giỏ hàng/Thanh toán thay vì ở lại chọn thêm món.
  2. Khi đồng bộ ảnh sản phẩm lên trang Thực đơn, thẻ `<img>` của Elementor vẫn giữ thuộc tính `srcset` cũ nên trình duyệt ưu tiên tải ảnh cũ thay vì ảnh sản phẩm mới.
- **Kiểm tra và sửa thế nào:** Nhóm thử bấm mua nhiều món liên tiếp, phát hiện lỗi chuyển trang nên yêu cầu viết lại sự kiện bằng `fetch('/?wc-ajax=add_to_cart')` kèm thông báo toast (`#qnm-ajax-toast`), đồng thời xóa thuộc tính `srcset` (`imgEl.removeAttribute('srcset')`) sau khi gán `imgEl.src` mới và kiểm tra lại trên trang Thực đơn.

## Lần 3: Sửa lỗi ảnh 404 trên trang Không gian quán & Bổ sung tìm kiếm Tin tức
- **Hỏi AI việc gì:** Nhờ AI chuyển đổi trang "Thư viện ảnh" thành "Không gian quán" và kiểm tra các tiêu chí chấm điểm website.
- **AI sai hoặc thiếu chỗ nào:**
  1. Trên trang Không gian quán mới xuất bản, ảnh ở thẻ thứ 2 (*Không gian quán ăn gia đình*) bị lỗi vỡ ảnh do Elementor tự sinh `srcset` trỏ tới file thumbnail `...-150x150.jpeg` không tồn tại trên máy chủ (HTTP 404).
  2. Trang Tin tức chỉ mới hiển thị lưới bài viết mà chưa bật ô tìm kiếm và lọc chuyên mục.
- **Kiểm tra và sửa thế nào:** Nhóm mở trang trực tiếp kiểm tra Network/ảnh hiển thị, phát hiện mã lỗi 404 ở file thumbnail và cập nhật ảnh sang URL gốc đầy đủ (`full`), đồng thời đối chiếu lại shortcode `[qnm_blog_archive]` để bật tìm kiếm và lọc theo chuyên mục.
