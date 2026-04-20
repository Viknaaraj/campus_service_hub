<?php
include 'db.php';
include 'header.php';

// Basic login/register logic moved here for the tabbed interface
$error = "";
$success = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['login'])) {
        $username = htmlspecialchars(trim($_POST['username']));
        $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
        $stmt->execute([$username]);
        $user = $stmt->fetch();
        if ($user && password_verify($_POST['password'], $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];
            header("Location: dashboard.php");
            exit();
        } else {
            $error = "Invalid credentials.";
        }
    } elseif (isset($_POST['register'])) {
        $username = htmlspecialchars(trim($_POST['username']));
        $stmt = $pdo->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
        $pass = password_hash($_POST['password'], PASSWORD_DEFAULT);
        if ($stmt->execute([$username, $_POST['email'], $pass])) {
            $success = "Account created! You can now login.";
        }
    }
}
?>

<div class="row">
    <div class="col-lg-8">
        <div class="card shadow-sm p-4 mb-4">
            <h2 class="fw-bold mb-3">Explore Campus Services</h2>
            <div class="input-group input-group-lg">
                <span class="input-group-text bg-white border-end-0">🔍</span>
                <input type="text" id="searchInput" class="form-control border-start-0" placeholder="What skill are you looking for?">
            </div>
        </div>
        <div id="serviceResults" class="row">
        </div>
    </div>

    <div class="col-lg-4">
        <?php if (!isset($_SESSION['user_id'])): ?>
            <div class="card shadow">
                <div class="card-body">
                    <ul class="nav nav-pills nav-fill mb-3" id="pills-tab" role="tablist">
                        <li class="nav-item">
                            <button class="nav-link active" data-bs-toggle="pill" data-bs-target="#loginTab">Login</button>
                        </li>
                        <li class="nav-item">
                            <button class="nav-link" data-bs-toggle="pill" data-bs-target="#regTab">Register</button>
                        </li>
                    </ul>

                    <?php if ($error) echo "<div class='alert alert-danger'>$error</div>"; ?>
                    <?php if ($success) echo "<div class='alert alert-success'>$success</div>"; ?>

                    <div class="tab-content">
                        <div class="tab-pane fade show active" id="loginTab">
                            <form method="POST">
                                <input type="hidden" name="login" value="1">
                                <div class="mb-3"><input type="text" name="username" class="form-control" placeholder="Username" required></div>
                                <div class="mb-3"><input type="password" name="password" class="form-control" placeholder="Password" required></div>
                                <button class="btn btn-primary w-100 py-2">Sign In</button>
                            </form>
                        </div>
                        <div class="tab-pane fade" id="regTab">
                            <form method="POST">
                                <input type="hidden" name="register" value="1">
                                <div class="mb-3"><input type="text" name="username" class="form-control" placeholder="Username" required></div>
                                <div class="mb-3"><input type="email" name="email" class="form-control" placeholder="Email" required></div>
                                <div class="mb-3"><input type="password" name="password" class="form-control" placeholder="Password" required></div>
                                <button class="btn btn-outline-primary w-100 py-2">Create Account</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        <?php else: ?>
            <div class="card bg-primary text-white text-center p-4">
                <h4>Welcome back, <?php echo $_SESSION['username']; ?>!</h4>
                <a href="dashboard.php" class="btn btn-light mt-2">Manage My Services</a>
            </div>
        <?php endif; ?>
    </div>
</div>

<script>
    document.getElementById('searchInput').addEventListener('input', function() {
        fetch('search_services.php?q=' + this.value)
            .then(res => res.text())
            .then(data => document.getElementById('serviceResults').innerHTML = data);
    });
    window.onload = () => document.getElementById('searchInput').dispatchEvent(new Event('input'));
</script>

<?php include 'footer.php'; ?>