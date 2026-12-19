<?php
require_once __DIR__ . '/../includes/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $sname = trim($_POST['sender_name'] ?? '');
    $semail = filter_var(trim($_POST['sender_email'] ?? ''), FILTER_VALIDATE_EMAIL);
    $subj = trim($_POST['subject'] ?? '');
    $body = trim($_POST['message'] ?? '');

    if ($sname && $semail && $subj && $body) {
        if ($pdo) {
            $stmt = $pdo->prepare("INSERT INTO contact_messages (sender_name, sender_email, subject, message) VALUES (?, ?, ?, ?)");
            $stmt->execute([$sname, $semail, $subj, $body]);
        }
        $msg = 'Message delivered to Bahawalpur Eco-Desk (kashmirheights@gmail.com | 0329-3879257).';
        header('Location: ../contact.html?status=success&msg=' . urlencode($msg));
        exit;
    }
}
header('Location: ../contact.html?status=error');
exit;
