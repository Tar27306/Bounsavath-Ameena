# Website Tìm Kiếm và Quản Lý Phòng Trọ Dành Cho Sinh Viên

## Công nghệ sử dụng
- PHP (thuần, không framework)
- MySQL / MariaDB
- HTML, CSS thuần
- Chạy trên XAMPP (Apache + MySQL)

## Cấu trúc thư mục
```
phongtro-sv/
├── admin/                 # Khu vực quản trị (đăng nhập, thêm/sửa/xoá phòng)
├── assets/
│   ├── css/style.css
│   └── uploads/           # Ảnh phòng trọ được upload lưu ở đây
├── config/db.php          # File kết nối CSDL
├── includes/               # header.php / footer.php dùng chung
├── sql/phongtro.sql        # File CSDL để import vào phpMyAdmin
├── index.php               # Trang chủ - danh sách + tìm kiếm phòng
├── room_detail.php         # Trang chi tiết 1 phòng trọ
└── README.md
```

## Hướng dẫn cài đặt (XAMPP + VS Code)

1. **Cài XAMPP**, bật Apache và MySQL trong XAMPP Control Panel.

2. **Copy thư mục `phongtro-sv`** vào:
   - Windows: `C:\xampp\htdocs\phongtro-sv`
   - macOS: `/Applications/XAMPP/htdocs/phongtro-sv`

3. **Tạo cơ sở dữ liệu**:
   - Mở trình duyệt vào `http://localhost/phpmyadmin`
   - Vào tab **Import** → chọn file `sql/phongtro.sql` → nhấn **Go**
   - CSDL `phongtro_db` cùng bảng `admin`, `phong_tro` và 4 phòng mẫu sẽ được tạo.

4. **Tạo tài khoản admin đầu tiên**:
   - Truy cập `http://localhost/phongtro-sv/admin/create_admin.php`
   - Tài khoản mặc định: **admin / admin123**
   - Sau khi thấy thông báo thành công, hãy **xoá file `create_admin.php`** để bảo mật.

5. **Mở website**:
   - Trang người dùng: `http://localhost/phongtro-sv/`
   - Trang quản trị: `http://localhost/phongtro-sv/admin/login.php`

6. **Mở project bằng VS Code** để chỉnh sửa code: mở thư mục `phongtro-sv` bằng
   `File > Open Folder`, nên cài thêm extension **PHP Intelephense** để hỗ trợ gõ code PHP.

## Chức năng
### Phía người dùng (không cần đăng nhập)
- Xem danh sách phòng trọ
- Tìm kiếm theo từ khoá (tên phòng / địa chỉ)
- Lọc theo khu vực
- Lọc theo khoảng giá (giá từ - giá đến)
- Xem chi tiết từng phòng trọ

### Phía quản trị viên (/admin)
- Đăng nhập / đăng xuất (bảo mật bằng session + mật khẩu mã hoá bcrypt)
- Xem danh sách toàn bộ phòng trọ
- Thêm phòng trọ mới (kèm upload ảnh)
- Sửa thông tin phòng trọ
- Xoá phòng trọ

## Có thể phát triển thêm (nếu còn thời gian)
- Phân trang (pagination) khi danh sách phòng quá nhiều
- Thêm nhiều ảnh cho 1 phòng trọ
- Thống kê số lượng phòng còn trống / đã thuê trên dashboard admin
- Cho phép admin đổi mật khẩu
