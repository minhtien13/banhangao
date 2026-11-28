# TÀI LIỆU PHÁT HÀNH VÀ TÍNH NĂNG NỔI BẬT - WEBSITE SHOP 24/7

---

## 📌 TỔNG QUAN HỆ THỐNG
**Shop 24/7** là hệ thống website thương mại điện tử trực tuyến bán hàng 24/7 được xây dựng trên nền tảng **Laravel Framework (v9.x)** kết hợp cùng PHP 8.x, MySQL và giao diện phản hồi linh hoạt (Responsive Frontend).

---

## 🚀 TÍNH NĂNG ĐÃ PHÁT HÀNH (CURRENT RELEASED FEATURES)

### 1. Phân hệ Khách hàng (Client Site)
- **Quản lý Tài khoản & Xác thực:**
  - Đăng ký tài khoản mới, đăng nhập, đăng xuất bảo mật.
  - Trang cá nhân: Quản lý thông tin tài khoản, thay đổi mật khẩu.
  - Sổ địa chỉ giao hàng và quản lý danh sách đơn hàng đã đặt.
- **Trải nghiệm Mua sắm & Sản phẩm:**
  - Trang chủ hiển thị danh mục nổi bật, banner slider, sản phẩm mới nhất.
  - Xem danh sách sản phẩm theo danh mục và lọc sản phẩm linh hoạt.
  - Chi tiết sản phẩm với bộ sưu tập hình ảnh (slider), thông tin chi tiết, giá bán.
  - Tìm kiếm sản phẩm thông minh theo từ khóa.
  - Modal thông báo / Popup khuyến mãi lưu bằng Cookie (`boxup`).
- **Giỏ hàng & Đặt hàng (Cart & Checkout):**
  - Thêm sản phẩm vào giỏ hàng bằng AJAX không nạp lại trang.
  - Cập nhật số lượng sản phẩm, xóa sản phẩm khỏi giỏ hàng.
  - Hiển thị badge đếm số lượng giỏ hàng real-time.
  - Trang đặt hàng (Checkout), lưu thông tin giao hàng và tạo đơn hàng.
- **Tin tức, Bài viết & Hỗ trợ:**
  - Trang tin tức / blog mua sắm, xem chi tiết bài viết, tìm kiếm bài viết.
  - Trang Giới thiệu (Intro) và Trang Liên hệ (Contact).
  - Form gửi liên hệ trực tuyến cho cửa hàng.

---

### 2. Phân hệ Quản trị (Admin & Management Panel)
- **Bảo mật & Phân quyền Hệ thống:**
  - Đăng nhập/Đăng xuất Admin riêng biệt.
  - Kiểm tra trạng thái tài khoản (Khóa/Mở khóa tài khoản `staturs`).
  - Middleware phân quyền người dùng (`auth` & `manage`).
- **Quản lý Danh mục & Menu:**
  - Thêm, sửa, xóa, sắp xếp danh mục sản phẩm và menu hệ thống.
- **Quản lý Sản phẩm & Slider:**
  - Thêm/sửa/xóa sản phẩm, tự động tạo Slug tối ưu SEO.
  - Quản lý bộ sưu tập ảnh (Product Slider) cho từng sản phẩm.
- **Quản lý Đơn hàng:**
  - Xem danh sách đơn hàng của khách hàng.
  - Xem chi tiết thông tin giao hàng và từng mặt hàng trong đơn.
  - Xóa hoặc cập nhật trạng thái đơn hàng.
- **Quản lý Khách hàng & Quản trị viên:**
  - Quản lý danh sách khách hàng (`contomer`), cập nhật thông tin & đổi mật khẩu.
  - Quản lý danh sách tài khoản Admin/Manager, cấp quyền và quản lý tài khoản.
- **Quản lý Nội dung & Truyền thông:**
  - Quản lý bài viết tin tức, bài giới thiệu, thông tin liên hệ.
  - Quản lý liên kết Mạng xã hội (Social) và các Chính sách mua hàng (Policy).
  - Module Upload File/Hình ảnh tập trung phục vụ toàn hệ thống.

---

## 🔮 BẢN ĐỒ PHÁT TRIỂN & TÍNH NĂNG MỞ RỘNG TIỀM NĂNG (FUTURE RELEASE ROADMAP)

Các tính năng nâng cao có thể viết và tích hợp vào **Shop 24/7** trong các bản phát hành tiếp theo:

### ⚡ 1. Thanh toán Trực tuyến (Online Payment Gateways)
- Tích hợp cổng thanh toán **VNPAY** (QR code, Thẻ ATM/Visa).
- Tích hợp ví điện tử **MoMo**, **ZaloPay**, **ShopeePay**.
- Tự động xác nhận thanh toán qua IPN / Webhook và cập nhật trạng thái đơn hàng.

### 🏷️ 2. Mã Giảm giá & Khuyến mãi (Voucher & Discount Coupon System)
- Tạo mã giảm giá theo số tiền cố định hoặc theo phần trăm (%).
- Áp dụng điều kiện mã giảm giá (giá trị đơn hàng tối thiểu, số lần sử dụng, thời hạn).
- Nhập mã giảm giá trực tiếp tại trang checkout.

### ⭐ 3. Đánh giá & Bình luận Sản phẩm (Product Reviews & Ratings)
- Khách hàng đã mua hàng có thể đánh giá 1-5 sao và viết bình luận.
- Đăng tải hình ảnh thực tế của sản phẩm từ người mua.
- Admin duyệt đánh giá trước khi hiển thị công khai.

### 📦 4. Quản lý Biến thể Sản phẩm & Tồn kho (Product Variants & Inventory)
- Hỗ trợ sản phẩm nhiều biến thể (Màu sắc, Kích thước, Dung lượng,...).
- Quản lý số lượng tồn kho từng SKU. Tự động trừ kho khi đơn hàng được chốt.

### 🚚 5. Tích hợp Đơn vị Vận chuyển (Shipping Carrier Integration)
- Kết nối API tính phí giao hàng tự động với **Giao Hàng Nhanh (GHN)**, **Giao Hàng Tiết Kiệm (GHTK)**, **Viettel Post**.
- Tra cứu hành trình vận đơn real-time trực tiếp trong trang quản lý đơn hàng.

### 🔔 6. Thông báo & Email Tự động (Notification & Mail Services)
- Gửi Email xác nhận đơn hàng tự động cho khách hàng khi đặt hàng thành công.
- Gửi thông báo Email cho Admin khi có đơn hàng mới phát sinh.
- Thông báo trạng thái đơn hàng qua Email / SMS / Zalo ZNS.

### 📊 7. Báo cáo & Thống kê Doanh thu (Analytics & Reports Dashboard)
- Biểu đồ thống kê doanh thu theo ngày, tuần, tháng, năm.
- Thống kê top sản phẩm bán chạy nhất, sản phẩm sắp hết hàng.
- Báo cáo số lượng khách hàng mới và tỷ lệ chuyển đổi.

### ❤️ 8. Danh sách Yêu thích & So sánh Sản phẩm (Wishlist & Comparison)
- Thêm sản phẩm yêu thích (Wishlist) vào tài khoản cá nhân.
- So sánh thông số kỹ thuật và giá cả giữa 2 hoặc nhiều sản phẩm.

---

## 🛠️ HƯỚNG DẪN CÀI ĐẶT & CHẠY DỰ ÁN

```bash
# 1. Clone repository hoặc mở thư mục dự án
cd e:/workplce/laragon/www/shop-24-7

# 2. Cài đặt các thư viện PHP qua Composer
composer install

# 3. Cài đặt các thư viện JavaScript qua NPM
npm install

# 4. Tạo file cấu hình môi trường .env từ .env.example
cp .env.example .env

# 5. Tạo App Key cho Laravel
php artisan key:generate

# 6. Chạy Migration và Seeder (nếu có)
php artisan migrate

# 7. Biên dịch tài nguyên CSS/JS (Laravel Mix)
npm run dev

# 8. Khởi chạy máy chủ ảo (nếu không dùng Laragon VirtualHost)
php artisan serve
```

---

*Tài liệu này được tổng hợp và biên soạn tự động cho hệ thống **Shop 24/7**.*
