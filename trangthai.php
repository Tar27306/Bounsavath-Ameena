<?php
require_once 'config/db.php';
require_once 'includes/functions.php';
require_once 'includes/init_booking.php';

$ma  = trim($_POST['ma'] ?? ($_GET['ma'] ?? ''));
$sdt = trim($_POST['sdt'] ?? '');
$row = null;
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $bid = (int)preg_replace('/\D/', '', $ma);
    $sdt_digits = preg_replace('/\D/', '', $sdt);

    if ($bid > 0 && $sdt_digits !== '') {
        $stmt = mysqli_prepare($conn, "SELECT d.*, p.ten_phong, p.dia_chi, p.so_dien_thoai AS sdt_phong
                                       FROM dat_phong d LEFT JOIN phong_tro p ON p.id = d.phong_id
                                       WHERE d.id = ?");
        mysqli_stmt_bind_param($stmt, 'i', $bid);
        mysqli_stmt_execute($stmt);
        $found = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
        // phải đúng cả mã lẫn số điện thoại đã đăng ký mới xem được
        if ($found && preg_replace('/\D/', '', $found['so_dien_thoai']) === $sdt_digits) {
            $row = $found;
        }
    }
    if (!$row) {
        $error = 'Không tìm thấy yêu cầu. Hãy kiểm tra lại mã đặt phòng và số điện thoại bạn đã dùng khi đặt.';
    }
}

$level = 1;
if ($row) {
    $level = ['moi' => 1, 'da_xac_nhan' => 2, 'da_xem' => 3][$row['trang_thai']] ?? 1;
}

$page_title = 'Tra cứu đặt phòng';
$base_path = '';
require_once 'includes/header.php';
?>

<a href="index.php" class="back-link">&larr; Về trang chủ</a>

<div class="book-box" style="margin-top:18px;">
    <h3>Tra cứu đặt phòng</h3>
    <p class="sub">Nhập mã đặt phòng (ví dụ DP-0007) và số điện thoại bạn đã dùng khi gửi yêu cầu.</p>

    <?php if ($error): ?>
        <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <form class="book-form" method="POST" action="trangthai.php">
        <div>
            <label>Mã đặt phòng</label>
            <input type="text" name="ma" value="<?php echo htmlspecialchars($ma); ?>" placeholder="DP-0001" required>
        </div>
        <div>
            <label>Số điện thoại</label>
            <input type="text" name="sdt" value="<?php echo htmlspecialchars($sdt); ?>" required>
        </div>
        <div class="full">
            <button type="submit" class="btn-book">Tra cứu</button>
        </div>
    </form>
</div>

<?php if ($row): ?>
<div class="detail-box">
    <h2 style="font-size:24px;">Yêu cầu <?php echo ma_dat_phong($row['id']); ?></h2>
    <p style="color:var(--muted); margin-bottom:6px;">
        Phòng: <strong><?php echo $row['ten_phong'] ? htmlspecialchars($row['ten_phong']) : '(phòng đã bị xoá)'; ?></strong>
        <?php if ($row['dia_chi']): ?> – <?php echo htmlspecialchars($row['dia_chi']); ?><?php endif; ?>
    </p>

    <div class="steps">
        <div class="step <?php echo $level >= 1 ? 'done' : ''; ?>"><span>1</span><p>Đã gửi yêu cầu<br><small><?php echo date('d/m/Y H:i', strtotime($row['ngay_tao'])); ?></small></p></div>
        <div class="step <?php echo $level >= 2 ? 'done' : ''; ?>"><span>2</span><p>Chủ trọ xác nhận<br><small><?php echo $level >= 2 ? 'Đã xác nhận' : 'Đang chờ'; ?></small></p></div>
        <div class="step <?php echo $level >= 3 ? 'done' : ''; ?>"><span>3</span><p>Đã xem phòng<br><small><?php echo $level >= 3 ? 'Hoàn tất' : 'Chưa xem'; ?></small></p></div>
    </div>

    <table>
        <tr><td>Người đặt</td><td><?php echo htmlspecialchars($row['ho_ten']); ?></td></tr>
        <tr><td>Ngày hẹn xem phòng</td><td><?php echo $row['ngay_hen'] ? date('d/m/Y', strtotime($row['ngay_hen'])) : 'Chưa chọn'; ?></td></tr>
        <?php if ($level === 1): ?>
            <tr><td>Trạng thái</td><td>Đang chờ chủ trọ liên hệ qua số điện thoại bạn đã để lại.</td></tr>
        <?php elseif ($level === 2): ?>
            <tr><td>Trạng thái</td><td>Chủ trọ đã xác nhận. Liên hệ chủ trọ: <strong><?php echo htmlspecialchars($row['sdt_phong'] ?? ''); ?></strong></td></tr>
        <?php else: ?>
            <tr><td>Trạng thái</td><td>Chủ trọ đã ghi nhận bạn xem phòng.</td></tr>
        <?php endif; ?>
    </table>
</div>
<?php endif; ?>

<?php require_once 'includes/footer.php'; ?>
