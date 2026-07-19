<?php
require_once 'includes/db.php';
include 'includes/header.php';

// Fetch Specialties
$stmt = $pdo->query("SELECT * FROM specialties");
$specialties = $stmt->fetchAll();

// Fetch Cities
$stmt_cities = $pdo->query("SELECT * FROM cities");
$cities = $stmt_cities->fetchAll();

// Fetch News
$stmt_news = $pdo->query("SELECT * FROM news ORDER BY published_date DESC LIMIT 3");
$news_items = $stmt_news->fetchAll();

// Fetch Diseases
$stmt_diseases = $pdo->query("SELECT * FROM diseases LIMIT 3");
$disease_items = $stmt_diseases->fetchAll();
?>

<!-- Hero Section -->
<section class="hero">
    <div class="hero-content">
        <h1>Your Health, Our Priority</h1>
        <p>Book appointments with the best specialists across Pakistan from the comfort of your home.</p>
        <a href="#specialist" class="btn-primary">Find a Doctor</a>
    </div>
</section>

<!-- Search Specialist Section -->
<section id="specialist" class="search-section">
    <h2>Find a Specialist Doctor</h2>
    <form class="search-form" action="find_doctor.php" method="GET">
        <select name="city" required>
            <option value="">Select City</option>
            <?php foreach($cities as $city): ?>
                <option value="<?= $city['id'] ?>"><?= htmlspecialchars($city['name']) ?></option>
            <?php endforeach; ?>
        </select>
        
        <select name="specialty" required>
            <option value="">Select Specialty</option>
            <?php foreach($specialties as $specialty): ?>
                <option value="<?= $specialty['id'] ?>"><?= htmlspecialchars($specialty['name']) ?></option>
            <?php endforeach; ?>
        </select>
        
        <button type="submit" class="btn-primary">Search Doctor</button>
    </form>
</section>

<!-- Common Diseases & Health Guides -->
<section id="diseases" class="diseases">
    <h2 class="section-title">Common Diseases & Health Guides</h2>
    <div class="card-container">
        <?php foreach($disease_items as $disease): ?>
        <div class="card">
            <img src="assets/images/diseases/<?= htmlspecialchars($disease['image_path']) ?>" alt="<?= htmlspecialchars($disease['name']) ?>">
            <div class="card-content">
                <h3><?= htmlspecialchars($disease['name']) ?></h3>
                <p><strong>Prevention:</strong> <?= htmlspecialchars(substr($disease['prevention'], 0, 80)) ?>...</p>
                <p style="margin-top: 10px;"><a href="health_guides.php" style="color: var(--primary-color); font-weight: bold;">Read More &rarr;</a></p>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    <div style="text-align: center; margin-top: 30px;">
        <a href="health_guides.php" class="btn-primary">View All Health Guides</a>
    </div>
</section>

<!-- Medical News & Innovations -->
<section id="news" class="news" style="background-color: var(--white);">
    <h2 class="section-title">Medical News & Innovations</h2>
    <div class="card-container">
        <?php foreach($news_items as $news): ?>
        <div class="card" style="box-shadow: 0 4px 15px rgba(0,0,0,0.1);">
            <img src="assets/images/news/<?= htmlspecialchars($news['image_path']) ?>" alt="<?= htmlspecialchars($news['title']) ?>">
            <div class="card-content">
                <h3><?= htmlspecialchars($news['title']) ?></h3>
                <p style="font-size: 0.8rem; color: #999; margin-bottom: 10px;">
                    <i class="fa-regular fa-calendar"></i> <?= htmlspecialchars($news['published_date']) ?>
                </p>
                <p><?= htmlspecialchars(substr($news['content'], 0, 100)) ?>...</p>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    <div style="text-align: center; margin-top: 30px;">
        <a href="medical_news.php" class="btn-primary">View All Medical News</a>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
