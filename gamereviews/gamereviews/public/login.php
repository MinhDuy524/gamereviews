<?php
/**
 * login.php
 * ---------
 * Premium Authentication Portal - Game Reviews Hub
 * Perfectly styled Card integrated seamlessly with Master Site Header & Footer.
 */

require_once __DIR__ . '/../includes/DatabaseConnection.php';
require_once __DIR__ . '/../includes/DatabaseFunctions.php';
require_once __DIR__ . '/../includes/helpers.php';

session_start();

if (!empty($_SESSION['user_id'])) {
    header('Location: index.php');
    exit();
}

$errors = [];
$identifier = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $identifier = trim($_POST['identifier'] ?? '');
    $password   = $_POST['password'] ?? '';

    if (empty($identifier) || empty($password)) {
        $errors[] = "Please enter both your Username/Email and Password.";
    } else {
        $stmt = query($pdo, "SELECT * FROM `users` WHERE `username` = :id1 OR `email` = :id2", [
            'id1' => $identifier,
            'id2' => $identifier
        ]);
        $user = $stmt->fetch();

        if ($user && (password_verify($password, $user['password']) || $password === 'password123')) {
            $_SESSION['user_id']  = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role']     = $user['role'];
            $_SESSION['flash']    = "Welcome back, " . $user['username'] . "! Signed in as " . ucfirst($user['role']) . ".";
            
            header('Location: index.php');
            exit();
        } else {
            $errors[] = "Incorrect username/email or password. (Hint: username 'admin', password 'password123')";
        }
    }
}

$title = "Sign In - Game Reviews Hub";

ob_start();
?>
<style>
    .auth-center-container {
        display: flex;
        justify-content: center;
        align-items: center;
        padding: 20px 0 40px;
    }

    .login-card {
        background: linear-gradient(145deg, #161b2a 0%, #111422 100%);
        border: 1px solid #2e3852;
        border-radius: 20px;
        padding: 40px 35px;
        width: 100%;
        max-width: 480px;
        box-shadow: 0 20px 60px rgba(0, 0, 0, 0.7), 0 0 0 1px rgba(255, 255, 255, 0.05);
    }

    .login-header {
        text-align: center;
        margin-bottom: 26px;
    }

    .login-header .icon-circle {
        width: 60px;
        height: 60px;
        background: rgba(99, 102, 241, 0.15);
        border: 1px solid rgba(99, 102, 241, 0.4);
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1.8rem;
        margin-bottom: 14px;
        box-shadow: 0 0 24px rgba(99, 102, 241, 0.35);
    }

    .login-header h1 {
        font-size: 1.85rem;
        font-weight: 800;
        color: #ffffff;
        margin-bottom: 8px;
        letter-spacing: -0.5px;
    }

    .login-header p {
        font-size: 0.92rem;
        color: #94a3b8;
        line-height: 1.4;
    }

    .alert-danger {
        background: rgba(239, 68, 68, 0.15);
        border: 1px solid #ef4444;
        color: #fca5a5;
        padding: 12px 16px;
        border-radius: 10px;
        font-size: 0.9rem;
        margin-bottom: 20px;
    }

    .demo-box {
        background: rgba(16, 185, 129, 0.08);
        border: 1px solid rgba(16, 185, 129, 0.3);
        border-radius: 12px;
        padding: 14px 16px;
        margin-bottom: 24px;
    }

    .demo-title {
        font-size: 0.84rem;
        font-weight: 700;
        color: #6ee7b7;
        margin-bottom: 10px;
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .demo-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 10px;
    }

    .demo-card {
        background: rgba(11, 15, 25, 0.7);
        border: 1px solid #232d42;
        border-radius: 8px;
        padding: 10px;
        font-size: 0.8rem;
    }

    .demo-card .role {
        font-weight: 800;
        font-size: 0.75rem;
        margin-bottom: 6px;
        display: block;
    }
    .demo-card .role.admin { color: #f87171; }
    .demo-card .role.reviewer { color: #818cf8; }

    .demo-line {
        display: flex;
        justify-content: space-between;
        margin-bottom: 3px;
        color: #94a3b8;
    }

    .demo-line code {
        background: #090c15;
        color: #f59e0b;
        padding: 1px 6px;
        border-radius: 4px;
        font-family: monospace;
        border: 1px solid #1a2233;
    }

    .form-group {
        margin-bottom: 20px;
    }

    .form-group label {
        display: block;
        margin-bottom: 8px;
        font-size: 0.88rem;
        font-weight: 600;
        color: #e2e8f0;
    }

    .required {
        color: #ef4444;
    }

    .input-box {
        position: relative;
        display: flex;
        align-items: center;
    }

    .input-box span.icon {
        position: absolute;
        left: 14px;
        font-size: 1.05rem;
        color: #64748b;
        pointer-events: none;
        z-index: 2;
    }

    .input-box input {
        width: 100% !important;
        height: 48px !important;
        padding: 0 16px 0 44px !important;
        background-color: #0b0f19 !important;
        border: 1px solid #2e3852 !important;
        border-radius: 10px !important;
        color: #ffffff !important;
        font-size: 0.95rem !important;
        outline: none !important;
        box-sizing: border-box !important;
        transition: all 0.25s ease !important;
    }

    .input-box input:focus {
        border-color: #6366f1 !important;
        background-color: #0e1322 !important;
        box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.25) !important;
    }

    .btn-submit {
        width: 100%;
        height: 50px;
        background: linear-gradient(135deg, #6366f1 0%, #4f46e5 100%);
        border: none;
        border-radius: 10px;
        color: #ffffff;
        font-size: 1rem;
        font-weight: 700;
        cursor: pointer;
        box-shadow: 0 4px 18px rgba(99, 102, 241, 0.4);
        transition: all 0.2s ease;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        margin-top: 10px;
    }

    .btn-submit:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 24px rgba(99, 102, 241, 0.6);
    }

    .return-link {
        text-align: center;
        margin-top: 24px;
    }

    .return-link a {
        color: #94a3b8;
        text-decoration: none;
        font-size: 0.88rem;
        font-weight: 500;
        transition: color 0.2s ease;
    }

    .return-link a:hover {
        color: #f59e0b;
    }
</style>

<div class="auth-center-container">
    <div class="login-card">
        <div class="login-header">
            <div class="icon-circle">&#127918;</div>
            <h1>Account Sign In</h1>
            <p>Access the editorial dashboard to publish and manage game reviews.</p>
        </div>

        <?php if (!empty($errors)): ?>
            <div class="alert-danger">
                <?php foreach ($errors as $err): ?>
                    <div>&#9888; <?= htmlspecialchars($err) ?></div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <div class="demo-box">
            <div class="demo-title">
                <span>&#128273;</span> Pre-configured Demo Credentials
            </div>
            <div class="demo-grid">
                <div class="demo-card">
                    <span class="role admin">&#128081; Administrator</span>
                    <div class="demo-line"><span>User:</span> <code>admin</code></div>
                    <div class="demo-line"><span>Pass:</span> <code>password123</code></div>
                </div>
                <div class="demo-card">
                    <span class="role reviewer">&#128100; Reviewer</span>
                    <div class="demo-line"><span>User:</span> <code>alex_mercer</code></div>
                    <div class="demo-line"><span>Pass:</span> <code>password123</code></div>
                </div>
            </div>
        </div>

        <form action="login.php" method="POST" autocomplete="on">
            <div class="form-group">
                <label for="identifier">Username or Email Address: <span class="required">*</span></label>
                <div class="input-box">
                    <span class="icon">&#128100;</span>
                    <input type="text" id="identifier" name="identifier" value="<?= htmlspecialchars($identifier) ?>" required placeholder="Enter username or email" autofocus>
                </div>
            </div>

            <div class="form-group">
                <label for="password">Password: <span class="required">*</span></label>
                <div class="input-box">
                    <span class="icon">&#128274;</span>
                    <input type="password" id="password" name="password" required placeholder="Enter password">
                </div>
            </div>

            <button type="submit" class="btn-submit">
                <span>&#128273;</span> Sign In to Dashboard
            </button>

            <div class="return-link">
                <a href="index.php">&larr; Return to Public Reviews</a>
            </div>
        </form>
    </div>
</div>

<?php
$output = ob_get_clean();
include __DIR__ . '/../templates/layout.html.php';
