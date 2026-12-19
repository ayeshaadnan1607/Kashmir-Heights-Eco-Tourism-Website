<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/db.php';
require_login();

if (isset($_GET['logout'])) {
    session_destroy();
    header('Location: index.html?logout=1');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['remove_fav_id'])) {
    $rem_id = (int)$_POST['remove_fav_id'];
    if ($pdo) {
        $del = $pdo->prepare("DELETE FROM favorites WHERE user_id = ? AND package_id = ?");
        $del->execute([$_SESSION['user_id'], $rem_id]);
    } else {
        $_SESSION['saved_favorites'] = array_values(array_diff($_SESSION['saved_favorites'] ?? [], [$rem_id]));
    }
    header('Location: dashboard.php?removed=1');
    exit;
}

$saved_packages = [];
$user_enquiries = [];
if ($pdo) {
    $stmt = $pdo->prepare("SELECT p.* FROM packages p JOIN favorites f ON p.id = f.package_id WHERE f.user_id = ? ORDER BY f.created_at DESC");
    $stmt->execute([$_SESSION['user_id']]);
    $saved_packages = $stmt->fetchAll();

    $stmt2 = $pdo->prepare("SELECT e.*, p.title AS package_title FROM enquiries e LEFT JOIN packages p ON e.package_id = p.id WHERE e.user_id = ? ORDER BY e.created_at DESC");
    $stmt2->execute([$_SESSION['user_id']]);
    $user_enquiries = $stmt2->fetchAll();
} else {
    foreach ($_SESSION['saved_favorites'] ?? [] as $fid) {
        if (isset($FALLBACK_PACKAGES[$fid])) {
            $saved_packages[] = $FALLBACK_PACKAGES[$fid];
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Saved Wishlist &amp; Dashboard | Kashmir Heights Eco-Tourism</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<header class="site-header">
    <div class="container nav-wrapper">
        <a href="index.html" class="brand-logo"><span>&#9968;</span><span>Kashmir Heights</span></a>
        <nav class="primary-nav">
            <ul>
                <li><a href="index.html">Home</a></li>
                <li><a href="packages.html">Packages</a></li>
                <li><a href="guides.html">Guides</a></li>
                <li><a href="lodges.html">Eco-Lodges</a></li>
                <li><a href="enquiry.html">Enquire</a></li>
                <li><a href="contact.html">Contact</a></li>
                <li><a href="dashboard.php?logout=1" class="btn-nav">Sign Out</a></li>
            </ul>
        </nav>
    </div>
</header>
<main class="section">
    <div class="container">
        <h1>Welcome, <?php echo htmlspecialchars($_SESSION['user_name'] ?? 'Traveler'); ?></h1>
        <p style="margin-bottom:2rem;">Your heart-saved PKR eco-packages and Bahawalpur Eco-Desk enquiries are listed below.</p>
        <?php if (isset($_GET['removed'])): ?>
            <div class="alert alert-success">Package removed from your saved wishlist.</div>
        <?php endif; ?>
        <h2>&#9829; Saved Eco-Packages (<?php echo count($saved_packages); ?>)</h2>
        <?php if (empty($saved_packages)): ?>
            <div class="card card-body" style="margin:1rem 0 2.5rem;">
                <p>You haven't saved any packages yet. Visit <a href="packages.html">Packages</a> or <a href="index.html">Home</a> and click the heart button (&hearts;) on any expedition to save it here.</p>
            </div>
        <?php else: ?>
            <div class="grid-3" style="margin:1rem 0 2.5rem;">
                <?php foreach ($saved_packages as $sp): ?>
                <article class="card card-body">
                    <span class="badge"><?php echo htmlspecialchars($sp['region']); ?> &bull; <?php echo (int)$sp['duration_days']; ?> Days</span>
                    <h3><?php echo htmlspecialchars($sp['title']); ?></h3>
                    <div class="price-tag"><?php echo format_pkr($sp['price_pkr']); ?> <small>/ person</small></div>
                    <div class="card-actions">
                        <a href="enquiry.html?package_id=<?php echo (int)$sp['id']; ?>" class="btn btn-primary">Book in PKR</a>
                        <form method="POST" style="display:inline;">
                            <input type="hidden" name="remove_fav_id" value="<?php echo (int)$sp['id']; ?>">
                            <button type="submit" class="btn btn-outline" aria-label="Remove from saved packages">Remove &hearts;</button>
                        </form>
                    </div>
                </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <h2>Your Expedition Enquiries</h2>
        <?php if (empty($user_enquiries)): ?>
            <p>No enquiries submitted yet. <a href="enquiry.html">Plan a trip in PKR</a>.</p>
        <?php else: ?>
            <div class="grid-2" style="margin-top:1rem;">
                <?php foreach ($user_enquiries as $enq): ?>
                <div class="card card-body">
                    <span class="badge"><?php echo htmlspecialchars($enq['status']); ?></span>
                    <h3><?php echo htmlspecialchars($enq['package_title'] ?? 'Custom Expedition'); ?></h3>
                    <p>Date: <?php echo htmlspecialchars($enq['preferred_date']); ?> &bull; Guests: <?php echo (int)$enq['guests']; ?></p>
                    <div class="price-tag"><?php echo format_pkr($enq['estimated_total_pkr']); ?></div>
                </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</main>
<footer class="site-footer">
    <div class="container footer-grid">
        <div class="footer-col"><h3>Kashmir Heights Eco-Tourism</h3><p>All expedition rates are billed transparently in Pakistani Rupees (PKR).</p></div>
        <div class="footer-col"><h4>Bahawalpur Eco-Desk</h4><address><p><strong>Office:</strong> Office no 6, Bankers Colony BWP</p><p><strong>Phone:</strong> 0329-3879257</p><p><strong>Email:</strong> kashmirheights@gmail.com</p></address></div>
    </div>
</footer>
</body>
</html>
