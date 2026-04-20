<?php
include 'db.php';
include 'header.php';

// Restricted access: Ensure user is logged in 
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$role = $_SESSION['role'];

// Task 1d & 6: Role-based access control with JOIN [cite: 38, 70]
if ($role === 'admin') {
    $stmt = $pdo->prepare("SELECT services.*, users.username FROM services 
                           JOIN users ON services.user_id = users.id 
                           ORDER BY services.created_at DESC");
    $stmt->execute();
} else {
    $stmt = $pdo->prepare("SELECT * FROM services WHERE user_id = ? 
                           ORDER BY created_at DESC");
    $stmt->execute([$user_id]);
}
$services = $stmt->fetchAll();
?>

<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold text-dark mb-0">My Dashboard</h2>
            <p class="text-muted mb-0">Manage your campus services as <strong><?php echo ucfirst($role); ?></strong></p>
        </div>
        <a href="add_service.php" class="btn btn-primary shadow-sm px-4">
            <span class="me-1">+</span> Add New Service
        </a>
    </div>

    <div class="card shadow-sm border-0 overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light text-secondary">
                    <tr>
                        <th class="ps-4 py-3 border-0">Service Image</th>
                        <th class="py-3 border-0">Title & Description</th>
                        <th class="py-3 border-0">Price</th>
                        <?php if ($role === 'admin'): ?>
                            <th class="py-3 border-0">Provider</th>
                        <?php endif; ?>
                        <th class="py-3 border-0 text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($services) > 0): ?>
                        <?php foreach ($services as $s): ?>
                            <tr>
                                <td class="ps-4 py-3">
                                    <img src="<?php echo !empty($s['image_path']) ? $s['image_path'] : 'https://via.placeholder.com/100'; ?>"
                                        class="rounded shadow-sm"
                                        style="width: 80px; height: 60px; object-fit: cover;"
                                        alt="Service Image">
                                </td>
                                <td class="py-3">
                                    <h6 class="fw-bold mb-1 text-primary"><?php echo htmlspecialchars($s['title']); ?></h6>
                                    <p class="text-muted small mb-0 text-truncate" style="max-width: 250px;">
                                        <?php echo htmlspecialchars($s['description']); ?>
                                    </p>
                                </td>
                                <td class="py-3">
                                    <span class="fw-bold text-dark">RM <?php echo number_format($s['price'], 2); ?></span>
                                </td>
                                <?php if ($role === 'admin'): ?>
                                    <td class="py-3">
                                        <span class="badge bg-light text-dark border">@<?php echo htmlspecialchars($s['username']); ?></span>
                                    </td>
                                <?php endif; ?>
                                <td class="py-3 text-center">
                                    <div class="btn-group shadow-sm" role="group">
                                        <a href="edit_service.php?id=<?php echo $s['id']; ?>" class="btn btn-sm btn-outline-warning px-3">
                                            Edit
                                        </a>
                                        <a href="delete_service.php?id=<?php echo $s['id']; ?>"
                                            class="btn btn-sm btn-outline-danger px-3"
                                            onclick="return confirm('Are you sure you want to delete this service?')">
                                            Delete
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" class="text-center py-5">
                                <p class="text-muted mb-0">No services found. Start by adding your first service!</p>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>