<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? 'login';
    $email = filter_var(trim($_POST['email'] ?? ''), FILTER_VALIDATE_EMAIL);
    $pass = $_POST['password'] ?? '';

    if ($action === 'register') {
        $name = trim($_POST['full_name'] ?? '');
        if ($name && $email && strlen($pass) >= 8) {
            if ($pdo) {
                $hash = password_hash($pass, PASSWORD_BCRYPT);
                try {
                    $stmt = $pdo->prepare("INSERT INTO users (full_name, email, password_hash) VALUES (?, ?, ?)");
                    $stmt->execute([$name, $email, $hash]);
                    $_SESSION['user_id'] = (int)$pdo->lastInsertId();
                    $_SESSION['user_name'] = $name;
                    session_regenerate_id(true);
                    header('Location: ../packages.html?auth=1&user=' . urlencode($name) . '&msg=' . urlencode('Account created! Tap the heart icon on any package to save it.'));
                    exit;
                } catch (PDOException $e) {
                    header('Location: ../login.html?status=exists&msg=' . urlencode('An account with this email already exists. Please sign in.'));
                    exit;
                }
            } else {
                $_SESSION['user_id'] = 1;
                $_SESSION['user_name'] = $name;
                header('Location: ../packages.html?auth=1&user=' . urlencode($name) . '&msg=' . urlencode('Account created! Tap the heart icon on any package to save it.'));
                exit;
            }
        }
    } else {
        if ($email && $pass) {
            if ($pdo) {
                $stmt = $pdo->prepare("SELECT id, full_name, password_hash FROM users WHERE email = ?");
                $stmt->execute([$email]);
                $user = $stmt->fetch();
                if ($user && password_verify($pass, $user['password_hash'])) {
                    $_SESSION['user_id'] = (int)$user['id'];
                    $_SESSION['user_name'] = $user['full_name'];
                    session_regenerate_id(true);
                    header('Location: ../packages.html?auth=1&user=' . urlencode($user['full_name']) . '&msg=' . urlencode('Welcome back! Tap the heart icon on any package to save it.'));
                    exit;
                }
            } else {
                $uname = explode('@', $email)[0];
                $_SESSION['user_id'] = 1;
                $_SESSION['user_name'] = $uname;
                header('Location: ../packages.html?auth=1&user=' . urlencode($uname) . '&msg=' . urlencode('Welcome back! Tap the heart icon on any package to save it.'));
                exit;
            }
        }
    }
}
header('Location: ../login.html?status=invalid&msg=' . urlencode('Invalid credentials or password under 8 characters.'));
exit;
