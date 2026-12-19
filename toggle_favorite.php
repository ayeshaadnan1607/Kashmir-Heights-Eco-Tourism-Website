<?php
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/db.php';

// GET returns current login status & saved package IDs for the logged-in user
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    if (!is_logged_in()) {
        echo json_encode(['logged_in' => false, 'saved_ids' => []]);
        exit;
    }
    $saved_ids = [];
    if ($pdo) {
        $stmt = $pdo->prepare("SELECT package_id FROM favorites WHERE user_id = ?");
        $stmt->execute([$_SESSION['user_id']]);
        $saved_ids = array_map('intval', $stmt->fetchAll(PDO::FETCH_COLUMN));
    } else {
        $saved_ids = array_values(array_map('intval', $_SESSION['saved_favorites'] ?? []));
    }
    echo json_encode([
        'logged_in' => true,
        'user_name' => $_SESSION['user_name'] ?? 'Traveler',
        'saved_ids' => $saved_ids
    ]);
    exit;
}

// POST toggles favorite state for authenticated users only
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!is_logged_in()) {
        http_response_code(401);
        echo json_encode([
            'status' => 'unauthorized',
            'message' => 'Please sign up or sign in to save packages to your wishlist.',
            'redirect' => 'login.html?status=auth_required'
        ]);
        exit;
    }

    $input = json_decode(file_get_contents('php://input'), true);
    $package_id = (int)($input['package_id'] ?? $_POST['package_id'] ?? 0);

    if ($package_id <= 0) {
        http_response_code(400);
        echo json_encode(['status' => 'error', 'message' => 'Invalid package ID.']);
        exit;
    }

    $user_id = (int)$_SESSION['user_id'];
    $saved = false;

    if ($pdo) {
        $check = $pdo->prepare("SELECT id FROM favorites WHERE user_id = ? AND package_id = ?");
        $check->execute([$user_id, $package_id]);
        if ($check->fetch()) {
            $del = $pdo->prepare("DELETE FROM favorites WHERE user_id = ? AND package_id = ?");
            $del->execute([$user_id, $package_id]);
            $saved = false;
        } else {
            $ins = $pdo->prepare("INSERT INTO favorites (user_id, package_id) VALUES (?, ?)");
            $ins->execute([$user_id, $package_id]);
            $saved = true;
        }
        $list = $pdo->prepare("SELECT package_id FROM favorites WHERE user_id = ?");
        $list->execute([$user_id]);
        $saved_ids = array_map('intval', $list->fetchAll(PDO::FETCH_COLUMN));
    } else {
        $favs = $_SESSION['saved_favorites'] ?? [];
        if (in_array($package_id, $favs, true)) {
            $favs = array_values(array_diff($favs, [$package_id]));
            $saved = false;
        } else {
            $favs[] = $package_id;
            $saved = true;
        }
        $_SESSION['saved_favorites'] = $favs;
        $saved_ids = $favs;
    }

    echo json_encode([
        'status' => 'ok',
        'saved' => $saved,
        'package_id' => $package_id,
        'saved_ids' => $saved_ids,
        'message' => $saved ? 'Package saved to your wishlist!' : 'Package removed from your wishlist.'
    ]);
    exit;
}
