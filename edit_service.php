<?php
include 'db.php';
include 'header.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

$id = $_GET['id'] ?? null;
if (!$id) {
    header("Location: dashboard.php");
    exit();
}

// Fetch existing data and check authorization (Task 3d)
$stmt = $pdo->prepare("SELECT * FROM services WHERE id = ?");
$stmt->execute([$id]);
$service = $stmt->fetch();

if (!$service || ($service['user_id'] != $_SESSION['user_id'] && $_SESSION['role'] !== 'admin')) {
    echo "<div class='alert alert-danger'>Unauthorized access.</div>";
    include 'footer.php';
    exit();
}

$error = "";
$success = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = htmlspecialchars(trim($_POST['title'])); // Task 7: Prevent XSS
    $description = htmlspecialchars(trim($_POST['description']));
    $price = $_POST['price'];
    $image_path = $service['image_path']; // Default to old image

    // Task 3c: Handle File Upload if a new file is selected
    if (!empty($_FILES['image']['name'])) {
        $target_dir = "uploads/";
        $file_name = time() . "_" . basename($_FILES["image"]["name"]);
        $target_file = $target_dir . $file_name;
        $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

        if ($_FILES["image"]["size"] > 2000000) {
            $error = "File is too large (Max 2MB).";
        } elseif (!in_array($imageFileType, ['jpg', 'png', 'jpeg'])) {
            $error = "Only JPG, JPEG, & PNG files are allowed.";
        } else {
            if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
                $image_path = $target_file;
            } else {
                $error = "Failed to upload image.";
            }
        }
    }

    if (empty($error)) {
        // Task 7: Prepared Statements
        $update = $pdo->prepare("UPDATE services SET title = ?, description = ?, price = ?, image_path = ? WHERE id = ?");
        if ($update->execute([$title, $description, $price, $image_path, $id])) {
            $success = "Service updated successfully! <a href='dashboard.php'>Back to Dashboard</a>";
        } else {
            $error = "Database update failed.";
        }
    }
}
?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-warning text-dark py-3">
                    <h4 class="mb-0">Edit Service</h4>
                </div>
                <div class="card-body p-4">
                    <?php if ($error): ?>
                        <div class="alert alert-danger"><?php echo $error; ?></div>
                    <?php endif; ?>
                    <?php if ($success): ?>
                        <div class="alert alert-success"><?php echo $success; ?></div>
                    <?php endif; ?>

                    <form method="POST" enctype="multipart/form-data" id="editForm">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Service Title</label>
                            <input type="text" name="title" class="form-control" value="<?php echo htmlspecialchars($service['title']); ?>" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Description</label>
                            <textarea name="description" class="form-control" rows="4" required><?php echo htmlspecialchars($service['description']); ?></textarea>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Price (RM)</label>
                                <input type="number" step="0.01" name="price" class="form-control" value="<?php echo $service['price']; ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Update Image (Optional)</label>
                                <input type="file" name="image" class="form-control" accept=".jpg,.png,.jpeg">
                                <small class="text-muted">Current: <a href="<?php echo $service['image_path']; ?>" target="_blank">View Image</a></small>
                            </div>
                        </div>

                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <a href="dashboard.php" class="btn btn-outline-secondary px-4">Cancel</a>
                            <button type="submit" class="btn btn-warning px-4">Save Changes</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // Task 4a: Client-side validation
    document.getElementById('editForm').onsubmit = function() {
        const fileInput = document.querySelector('input[type="file"]');
        if (fileInput.files.length > 0) {
            const size = fileInput.files[0].size / 1024 / 1024;
            if (size > 2) {
                alert("New image must be under 2MB.");
                return false;
            }
        }
        return true;
    };
</script>

<?php include 'footer.php'; ?>