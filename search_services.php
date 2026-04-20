<?php
include 'db.php';
$query = $_GET['q'] ?? '';

$stmt = $pdo->prepare("SELECT services.*, users.username FROM services 
                       JOIN users ON services.user_id = users.id 
                       WHERE title LIKE ? ORDER BY created_at DESC");
$stmt->execute(["%$query%"]);
$results = $stmt->fetchAll(PDO::FETCH_ASSOC);

if (!$results) echo "<div class='col-12'><p class='text-muted'>No services found matching your search.</p></div>";

foreach ($results as $row) {
    echo "
    <div class='col-md-6 mb-4'>
        <div class='card h-100 shadow-sm'>
            <img src='" . ($row['image_path'] ?: 'https://via.placeholder.com/300x200') . "' class='card-img-top' style='height:200px; object-fit:cover;'>
            <div class='card-body'>
                <div class='d-flex justify-content-between align-items-start'>
                    <h5 class='card-title fw-bold text-primary'>" . htmlspecialchars($row['title']) . "</h5>
                    <span class='badge bg-success'>RM" . number_format($row['price'], 2) . "</span>
                </div>
                <p class='card-text text-muted small'>" . htmlspecialchars($row['description']) . "</p>
                <div class='mt-auto border-top pt-2'>
                    <small class='text-muted'>Posted by: <strong>@" . $row['username'] . "</strong></small>
                </div>
            </div>
        </div>
    </div>";
}
