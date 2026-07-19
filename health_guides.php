<?php
require_once 'includes/db.php';
include 'includes/header.php';

// Fetch all diseases
$stmt_diseases = $pdo->query("SELECT * FROM diseases");
$disease_items = $stmt_diseases->fetchAll();
?>

<div style="padding: 40px 50px;">
    <h2 class="section-title">Health Guides & Common Diseases</h2>
    <p style="text-align: center; margin-bottom: 40px; color: #555;">Learn about common diseases, how to prevent them, and available cures.</p>
    
    <div class="card-container">
        <?php foreach($disease_items as $disease): ?>
        <div class="card">
            <img src="assets/images/diseases/<?= htmlspecialchars($disease['image_path']) ?>" alt="<?= htmlspecialchars($disease['name']) ?>">
            <div class="card-content">
                <h3><?= htmlspecialchars($disease['name']) ?></h3>
                <p><strong>Prevention:</strong> <br><?= nl2br(htmlspecialchars($disease['prevention'])) ?></p>
                <p style="margin-top: 10px;"><strong>Cure/Treatment:</strong> <br><?= nl2br(htmlspecialchars($disease['cure'])) ?></p>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
