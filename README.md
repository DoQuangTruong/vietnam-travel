# Việt Nam Du Ký

Website quảng bá hình ảnh và cẩm nang du lịch ba miền Việt Nam, xây dựng bằng PHP thuần, HTML5, CSS3 và JavaScript trên XAMPP.

## Tính năng chính
- **Trang chủ (`index.php`)**: Banner tràn viền tự động chuyển 6 địa danh (5 giây/lần), tìm kiếm nhanh và lọc theo vùng miền (Bắc / Trung / Nam).
- **Trang chi tiết (`destination.php`)**: 16 địa danh chia 2 tab — *Hình ảnh & Tổng quan* và *Cẩm nang: Tháng đi & Lễ hội*, kèm gợi ý địa điểm cùng miền.
- **Cẩm nang (`guides.php`)**: Tổng hợp điểm đến theo 4 mùa, lịch lễ hội trong năm và gợi ý tuyến đường liên tỉnh.
- **Thư viện ảnh (`gallery.php`)**: Tự động nhận diện ảnh có sẵn trong `assets/images/`, lọc theo vùng miền và xem phóng to (Lightbox).
- **Liên hệ (`contact.php`)**: Biểu mẫu góp ý/tư vấn có kiểm tra dữ liệu, chống CSRF và ô ẩn chống spam.
- **Tài khoản (`login.php`, `register.php`, `logout.php`)**: Mã hóa mật khẩu bằng `password_hash()` và xác thực session PHP.

## Cấu trúc thư mục
- `includes/` — Dữ liệu 16 địa danh (`data.php`), thanh điều hướng (`header.php`), chân trang (`footer.php`).
- `assets/css/` — Giao diện (`style.css`).
- `assets/js/` — Xử lý tìm kiếm và slide banner (`main.js`).
- `assets/images/` — Ảnh địa danh.

## Cách chạy cục bộ
1. Cài đặt **XAMPP** và bật **Apache**.
2. Chép thư mục `vietnam-travel` vào `C:\xampp\htdocs\`.
3. Mở trình duyệt truy cập `http://localhost/vietnam-travel/`.
4. Bật MySQL trong XAMPP và import database.sql vào phpMyAdmin
##Video demo vận hành
https://drive.google.com/file/d/1a8nbxN0ihsz3z0U7v5a0MVUM0mP4qwNT/view?usp=drive_link

