<?php
require_once 'includes/db.php';
include 'includes/header.php';

$city = $_GET['city'] ?? '';
$specialty = $_GET['specialty'] ?? '';

$where_clauses = [];
$params = [];

if ($city) {
    $where_clauses[] = "d.city_id = ?";
    $params[] = $city;
}
if ($specialty) {
    $where_clauses[] = "d.specialty_id = ?";
    $params[] = $specialty;
}

$where_clauses[] = "d.is_approved = 1";

$where_sql = count($where_clauses) > 0 ? "WHERE " . implode(" AND ", $where_clauses) : "";

$stmt_docs = $pdo->prepare("SELECT d.*, c.name as city_name, s.name as specialty_name 
                            FROM doctors d 
                            JOIN cities c ON d.city_id = c.id 
                            JOIN specialties s ON d.specialty_id = s.id 
                            $where_sql ORDER BY d.id ASC");
$stmt_docs->execute($params);
$doctors = $stmt_docs->fetchAll();

$cities = $pdo->query("SELECT * FROM cities")->fetchAll();
$specialties = $pdo->query("SELECT * FROM specialties")->fetchAll();

// removed static doctor images glob
?>

<div style="padding: 40px 50px;">
    <h2>Find a Specialist Doctor</h2>

    <form method="GET" class="search-form" style="justify-content: flex-start; margin-bottom: 30px; background:var(--white); padding: 20px; border-radius:8px;">
        <select name="city">
            <option value="">All Cities</option>
            <?php foreach($cities as $c): ?>
                <option value="<?= $c['id'] ?>" <?= $city == $c['id'] ? 'selected' : '' ?>><?= htmlspecialchars($c['name']) ?></option>
            <?php endforeach; ?>
        </select>
        <select name="specialty">
            <option value="">All Specialties</option>
            <?php foreach($specialties as $s): ?>
                <option value="<?= $s['id'] ?>" <?= $specialty == $s['id'] ? 'selected' : '' ?>><?= htmlspecialchars($s['name']) ?></option>
            <?php endforeach; ?>
        </select>
        <button type="submit" class="btn-primary">Search</button>
    </form>

    <div class="card-container">
        <?php if(empty($doctors)): ?>
            <p>No doctors found matching your criteria.</p>
        <?php else: ?>
            <?php foreach($doctors as $doc): ?>
                <div class="card" style="box-shadow: 0 4px 15px rgba(0,0,0,0.1);">
                    <?php if(!empty($doc['profile_image'])): ?>
                        <img src="assets/images/doctors/<?= htmlspecialchars($doc['profile_image']) ?>" alt="<?= htmlspecialchars($doc['name']) ?>" style="height: 250px; object-fit: cover; object-position: top; width: 100%;">
                    <?php else: ?>
                        <div style="height: 250px; display:flex; align-items:center; justify-content:center; background:#eee; color:#999; font-size: 50px;">
                            <i class="fa-solid fa-user fa-3x"></i>
                        </div>
                    <?php endif; ?>
                    <div class="card-content">
                        <h3 style="color: var(--primary-color);"><?= htmlspecialchars($doc['name']) ?></h3>
                        <p style="font-weight: 500; color: #555;"><?= htmlspecialchars($doc['specialty_name']) ?> | <?= htmlspecialchars($doc['city_name']) ?></p>
                        <p style="margin: 10px 0; font-size: 0.9rem;"><?= htmlspecialchars($doc['bio']) ?></p>
                        <p style="font-weight: bold; color: var(--secondary-color);">Consultation Fee: PKR <?= number_format($doc['fee'], 2) ?></p>
                        
                        <?php 
                        $slots = json_decode($doc['availability_slots'], true) ?: [];
                        if(!empty($slots)): 
                        ?>
                            <div style="margin-top:10px; font-size:0.85rem; background:#f9f9f9; padding:10px; border-radius:5px;">
                                <strong>Availability:</strong>
                                <ul style="margin-top:5px; padding-left:15px; list-style-type:circle;">
                                <?php foreach($slots as $slot): ?>
                                    <li><?= htmlspecialchars($slot['day']) ?>: <?= date("h:i A", strtotime($slot['start'])) ?> - <?= date("h:i A", strtotime($slot['end'])) ?></li>
                                <?php endforeach; ?>
                                </ul>
                            </div>
                        <?php endif; ?>
                        
                        <a href="patient/search_doctor.php?city=<?= $doc['city_id'] ?>&specialty=<?= $doc['specialty_id'] ?>" class="btn-primary" style="margin-top: 15px; width:100%; display:block; text-align:center;">Book Appointment</a>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>

<?php include 'includes/footer.php'; ?>