<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['full_name'] ?? '');
    $email = filter_var(trim($_POST['email'] ?? ''), FILTER_VALIDATE_EMAIL);
    $phone = trim($_POST['phone'] ?? '');
    $pkg_id = (int)($_POST['package_id'] ?? 1);
    $date = $_POST['preferred_date'] ?? '';
    $guests = max(1, (int)($_POST['guests'] ?? 1));
    $total_pkr = max(0, (int)($_POST['estimated_total_pkr'] ?? 0));
    $notes = trim($_POST['notes'] ?? '');

    if ($name && $email && $phone && $date) {
        if ($pdo) {
            $stmt = $pdo->prepare("INSERT INTO enquiries (user_id, full_name, email, phone, package_id, preferred_date, guests, estimated_total_pkr, notes) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([$_SESSION['user_id'] ?? null, $name, $email, $phone, $pkg_id, $date, $guests, $total_pkr, $notes]);
        }
        $msg = 'Thank you, ' . htmlspecialchars($name) . '! Your expedition enquiry (' . format_pkr($total_pkr) . ') has been logged with the Bahawalpur Eco-Desk (Office no 6, Bankers Colony BWP, Tel: 0329-3879257).';
        header('Location: ../enquiry.html?status=success&msg=' . urlencode($msg));
        exit;
    }
}
header('Location: ../enquiry.html?status=error');
exit;
