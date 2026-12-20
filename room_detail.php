<?php
session_start();
require_once 'config/db.php';
require_once 'includes/functions.php';
require_once 'includes/init_booking.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$stmt = mysqli_prepare($conn, "SELECT * FROM phong_tro WHERE id = ?");
mysqli_stmt_bind_param($stmt, 'i', $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$room = mysqli_fetch_assoc($result);

if (!$room) {
    header('Location: index.php');
    exit;
}

// --- Xử lý gửi yêu cầu đặt phòng ---
$book_error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['dat_phong'])) {
    $ho_ten   = trim($_POST['ho_ten'] ?? '');
    $sdt      = trim($_POST['so_dien_thoai'] ?? '');
    $ngay     = trim($_POST['ngay_hen'] ?? '');
    $loi_nhan = trim($_POST['loi_nhan'] ?? '');

    if ($room['trang_thai'] !== 'con_trong') {
        $book_error = 'Phòng này đã được cho thuê.';
    } elseif ($ho_ten === '' || !preg_match('/^[0-9+\s.\-]{8,15}$/', $sdt)) {
        $book_error = 'Vui lòng nhập họ tên và số điện thoại hợp lệ.';
    } else {
        $ngay_db = preg_match('/^\d{4}-\d{2}-\d{2}$/', $ngay) ? $ngay : null;
        $ins = mysqli_prepare($conn, "INSERT INTO dat_phong (phong_id, ho_ten, so_dien_thoai, ngay_hen, loi_nhan) VALUES (?, ?, ?, ?, ?)");
        mysqli_stmt_bind_param($ins, 'issss', $id, $ho_ten, $sdt, $ngay_db, $loi_nhan);
        mysqli_stmt_execute($ins);
        $_SESSION['ma_dat_phong'] = mysqli_insert_id($conn);
        header('Location: room_detail.php?id=' . $id . '&dat=ok#dat-phong');
        exit;
    }
}

$page_title = htmlspecialchars($room['ten_phong']);
$base_path = '';
require_once 'includes/header.php';
?>

<a href="index.php" class="back-link">&larr; Quay lại danh sách</a>

<div class="detail-box">
    <img class="cover" src="<?php echo room_image($room['hinh_anh'], ''); ?>" alt="<?php echo htmlspecialchars($room['ten_phong']); ?>">

    <h2><?php echo htmlspecialchars($room['ten_phong']); ?></h2>
    <span class="badge <?php echo $room['trang_thai']; ?>">
        <?php echo $room['trang_thai'] === 'con_trong' ? 'Còn trống' : 'Đã cho thuê'; ?>
    </span>
    <div class="price"><?php echo number_format($room['gia']); ?> đ / tháng</div>

    <table>
        <tr><td>Địa chỉ</td><td><?php echo htmlspecialchars($room['dia_chi']); ?></td></tr>
        <tr><td>Khu vực</td><td><?php echo htmlspecialchars($room['khu_vuc']); ?></td></tr>
        <tr><td>Diện tích</td><td><?php echo htmlspecialchars($room['dien_tich']); ?> m²</td></tr>
        <tr><td>Số người ở tối đa</td><td><?php echo htmlspecialchars($room['so_nguoi_o']); ?> người</td></tr>
        <tr><td>Số điện thoại liên hệ</td><td><?php echo htmlspecialchars($room['so_dien_thoai']); ?></td></tr>
        <tr><td>Ngày đăng</td><td><?php echo date('d/m/Y', strtotime($room['ngay_dang'])); ?></td></tr>
    </table>

    <h3>Mô tả</h3>
    <p style="margin-top:8px; white-space:pre-line;"><?php echo htmlspecialchars($room['mo_ta']); ?></p>
</div>

<div class="book-box" id="dat-phong">
    <h3>Đặt phòng</h3>
    <?php if (isset($_GET['dat']) && $_GET['dat'] === 'ok'): ?>
        <div class="alert alert-success">
            Đã gửi yêu cầu đặt phòng. Chủ trọ sẽ liên hệ với bạn qua số điện thoại sớm nhất.
            <?php if (!empty($_SESSION['ma_dat_phong'])): ?>
                <br>Mã đặt phòng của bạn: <strong><?php echo ma_dat_phong($_SESSION['ma_dat_phong']); ?></strong>.
                Hãy lưu lại mã này để <a href="trangthai.php?ma=<?php echo ma_dat_phong($_SESSION['ma_dat_phong']); ?>" class="auth-link-inline">tra cứu trạng thái</a> (cần nhập kèm số điện thoại đã đăng ký).
            <?php endif; ?>
        </div>
    <?php endif; ?>

    <?php if ($room['trang_thai'] !== 'con_trong'): ?>
        <p class="book-closed">Phòng này đã được cho thuê nên hiện chưa nhận đặt thêm.</p>
    <?php else: ?>
        <p class="sub">Để lại thông tin, chủ trọ sẽ liên hệ để hẹn xem phòng.</p>
        <?php if ($book_error): ?>
            <div class="alert alert-error"><?php echo htmlspecialchars($book_error); ?></div>
        <?php endif; ?>
        <form class="book-form" method="POST" action="room_detail.php?id=<?php echo $id; ?>#dat-phong">
            <div>
                <label>Họ và tên</label>
                <input type="text" name="ho_ten" required>
            </div>
            <div>
                <label>Số điện thoại</label>
                <input type="text" name="so_dien_thoai" required>
            </div>
            <div class="full">
                <label>Ngày muốn xem phòng / vào ở</label>
                <input type="date" name="ngay_hen" min="<?php echo date('Y-m-d'); ?>">
            </div>
            <div class="full">
                <label>Lời nhắn</label>
                <textarea name="loi_nhan" placeholder="Ví dụ: mình là sinh viên năm 2, muốn xem phòng vào buổi tối..."></textarea>
            </div>
            <div class="full">
                <button type="submit" name="dat_phong" value="1" class="btn-book">Gửi yêu cầu đặt phòng</button>
            </div>
        </form>
    <?php endif; ?>
</div>

<?php require_once 'includes/footer.php'; ?>
