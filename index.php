<?php
require_once 'config/db.php';
require_once 'includes/functions.php';

$page_title = 'Tìm phòng trọ sinh viên';
$base_path = '';

// --- Lấy dữ liệu tìm kiếm từ form (GET) ---
$keyword = isset($_GET['keyword']) ? trim($_GET['keyword']) : '';
$khu_vuc = isset($_GET['khu_vuc']) ? trim($_GET['khu_vuc']) : '';
$gia_min = isset($_GET['gia_min']) && $_GET['gia_min'] !== '' ? (int)$_GET['gia_min'] : null;
$gia_max = isset($_GET['gia_max']) && $_GET['gia_max'] !== '' ? (int)$_GET['gia_max'] : null;

// --- Xây dựng câu truy vấn tìm kiếm động (prepared statement) ---
$sql = "SELECT * FROM phong_tro WHERE 1=1";
$params = [];
$types = '';

if ($keyword !== '') {
    $sql .= " AND (ten_phong LIKE ? OR dia_chi LIKE ?)";
    $kw = "%$keyword%";
    $params[] = $kw; $params[] = $kw;
    $types .= 'ss';
}
if ($khu_vuc !== '') {
    $sql .= " AND khu_vuc = ?";
    $params[] = $khu_vuc;
    $types .= 's';
}
if ($gia_min !== null) {
    $sql .= " AND gia >= ?";
    $params[] = $gia_min;
    $types .= 'i';
}
if ($gia_max !== null) {
    $sql .= " AND gia <= ?";
    $params[] = $gia_max;
    $types .= 'i';
}
$sql .= " ORDER BY ngay_dang DESC";

$stmt = mysqli_prepare($conn, $sql);
if (!empty($params)) {
    mysqli_stmt_bind_param($stmt, $types, ...$params);
}
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

// --- Lấy danh sách khu vực để đổ vào dropdown lọc ---
$khu_vuc_list = mysqli_query($conn, "SELECT DISTINCT khu_vuc FROM phong_tro ORDER BY khu_vuc");

require_once 'includes/header.php';
?>

<div class="search-box">
    <form method="GET" action="index.php">
        <input type="text" name="keyword" placeholder="Tìm theo tên phòng hoặc địa chỉ..." value="<?php echo htmlspecialchars($keyword); ?>">

        <select name="khu_vuc">
            <option value="">-- Tất cả khu vực --</option>
            <?php while ($kv = mysqli_fetch_assoc($khu_vuc_list)): ?>
                <option value="<?php echo htmlspecialchars($kv['khu_vuc']); ?>" <?php echo ($khu_vuc === $kv['khu_vuc']) ? 'selected' : ''; ?>>
                    <?php echo htmlspecialchars($kv['khu_vuc']); ?>
                </option>
            <?php endwhile; ?>
        </select>

        <input type="number" name="gia_min" placeholder="Giá từ (VNĐ)" value="<?php echo htmlspecialchars($gia_min ?? ''); ?>">
        <input type="number" name="gia_max" placeholder="Giá đến (VNĐ)" value="<?php echo htmlspecialchars($gia_max ?? ''); ?>">

        <button type="submit">Tìm kiếm</button>
    </form>
</div>

<?php if (mysqli_num_rows($result) === 0): ?>
    <div class="no-result">Không tìm thấy phòng trọ phù hợp. Hãy thử tiêu chí tìm kiếm khác.</div>
<?php else: ?>
    <div class="room-grid">
        <?php while ($room = mysqli_fetch_assoc($result)): ?>
            <a href="room_detail.php?id=<?php echo $room['id']; ?>" class="room-card">
                <img src="<?php echo room_image($room['hinh_anh'], ''); ?>" alt="<?php echo htmlspecialchars($room['ten_phong']); ?>">
                <div class="room-card-body">
                    <h3><?php echo htmlspecialchars($room['ten_phong']); ?></h3>
                    <div class="addr"><?php echo htmlspecialchars($room['dia_chi']); ?></div>
                    <div class="price"><?php echo number_format($room['gia']); ?> đ/tháng</div>
                    <div class="card-foot">
                        <span class="badge <?php echo $room['trang_thai']; ?>">
                            <?php echo $room['trang_thai'] === 'con_trong' ? 'Còn trống' : 'Đã cho thuê'; ?>
                        </span>
                        <?php if ($room['trang_thai'] === 'con_trong'): ?>
                            <span class="card-cta">Xem &amp; đặt phòng &rarr;</span>
                        <?php endif; ?>
                    </div>
                </div>
            </a>
        <?php endwhile; ?>
    </div>
<?php endif; ?>

<?php require_once 'includes/footer.php'; ?>
