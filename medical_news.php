<?php
require_once 'includes/db.php';
include 'includes/header.php';

// Fetch all news
$stmt_news = $pdo->query("SELECT * FROM news ORDER BY published_date DESC");
$news_items = $stmt_news->fetchAll();
?>

<div style="padding: 40px 50px;">
    <h2 class="section-title">Medical News & Innovations</h2>
    <p style="text-align: center; margin-bottom: 40px; color: #555;">Stay updated with the latest in medical technology and CARE Group announcements.</p>
    
    <div class="card-container">
        <?php foreach($news_items as $news): ?>
        <div class="card" style="box-shadow: 0 4px 15px rgba(0,0,0,0.1);">
            <img src="assets/images/news/<?= htmlspecialchars($news['image_path']) ?>" alt="<?= htmlspecialchars($news['title']) ?>">
            <div class="card-content">
                <h3><?= htmlspecialchars($news['title']) ?></h3>
                <p style="font-size: 0.8rem; color: #999; margin-bottom: 10px;">
                    <i class="fa-regular fa-calendar"></i> <?= htmlspecialchars($news['published_date']) ?>
                </p>
                <p><?= nl2br(htmlspecialchars($news['content'])) ?></p>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
