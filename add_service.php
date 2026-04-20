<?php
include 'db.php';
include 'header.php';

// Restricted access: Ensure user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

$error = "";
$success = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Task 4b: Server-side validation 
    $title = htmlspecialchars(trim($_POST['title'])); // Task 7: Prevent XSS 
    $description = htmlspecialchars(trim($_POST['description']));
    $price = $_POST['price'];
    $user_id = $_SESSION['user_id'];

    // Task 3c: File upload handling [cite: 38]
    $target_dir = "uploads/";
    if (!is_dir($target_dir)) mkdir($target_dir, 0777, true);

    $file_name = time() . "_" . basename($_FILES["image"]["name"]);
    $target_file = $target_dir . $file_name;
    $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

    // Validate file type and size [cite: 38]
    if ($_FILES["image"]["size"] > 2000000) { // 2MB limit
        $error = "File is too large (Max 2MB).";
    } elseif (!in_array($imageFileType, ['jpg', 'png', 'jpeg'])) {
        $error = "Only JPG, JPEG & PNG allowed.";
    } else {
        if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
            // Task 7: Prepared Statement 
            $stmt = $pdo->prepare("INSERT INTO services (user_id, title, description, price, image_path) VALUES (?, ?, ?, ?, ?)");
            if ($stmt->execute([$user_id, $title, $description, $price, $target_file])) {
                $success = "Service published successfully! <a href='dashboard.php'>View Dashboard</a>";
            } else {
                $error = "Database error. Please try again.";
            }
        } else {
            $error = "Failed to upload image.";
        }
    }
}
?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-primary text-white py-3">
                    <h4 class="mb-0">Add New Campus Service</h4>
                </div>
                <div class="card-body p-4">
                    <?php if ($error): ?>
                        <div class="alert alert-danger shadow-sm"><?php echo $error; ?></div>
                    <?php endif; ?>
                    <?php if ($success): ?>
                        <div class="alert alert-success shadow-sm"><?php echo $success; ?></div>
                    <?php endif; ?>

                    <form action="" method="POST" enctype="multipart/form-data" id="addServiceForm">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Service Title</label>
                            <input type="text" name="title" class="form-control" placeholder="e.g., Programming Tutor" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Detailed Description</label>
                            <textarea name="description" class="form-control" rows="4" placeholder="Describe your skills and what you offer..." required></textarea>
                        </div>

                        <div class="row mb-4">
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Price (RM)</label>
                                <div class="input-group">
                                    <span class="input-group-text">RM</span>
                                    <input type="number" step="0.01" name="price" class="form-control" placeholder="0.00" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Service Image (JPG/PNG)</label>
                                <input type="file" name="image" id="image" class="form-control" accept=".jpg,.png,.jpeg" required>
                            </div>
                        </div>

                        <div class="d-grid gap-2 d-md-flex justify-content-md-end border-top pt-3">
                            <a href="dashboard.php" class="btn btn-outline-secondary px-4">Cancel</a>
                            <button type="submit" class="btn btn-primary px-4">Publish Service</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    [cite_start] // Task 4a: Client-side validation [cite: 40]
    document.getElementById('addServiceForm').onsubmit = function() {
        const fileInput = document.getElementById('image');
        if (fileInput.files.length > 0) {
            const fileSize = fileInput.files[0].size / 1024 / 1024; // Convert to MB
            if (fileSize > 2) {
                alert("The file is too large. Maximum size allowed is 2MB.");
                return false;
            }
        }
        return true;
    };
</script>

<?php include 'footer.php'; ?>