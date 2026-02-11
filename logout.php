<?php
session_start();

$username = isset($_SESSION['username']) ? $_SESSION['username'] : '';

if (isset($_POST['confirm_logout'])) {
    session_destroy();
    header("refresh:2;url=index.php");
    $logout_confirmed = true;
} elseif (isset($_POST['cancel_logout'])) {
    header("Location: dashboard.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Logout</title>

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    min-height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
    padding: 20px;

    background: url('https://images.unsplash.com/photo-1492724441997-5dc865305da7') no-repeat center center/cover;
    position: relative;
}

/* Overlay */
body::before {
    content: "";
    position: absolute;
    inset: 0;
    background: rgba(0,0,0,0.5);
    backdrop-filter: blur(4px);
    z-index: 0;
}

.container {
    position: relative;
    z-index: 1;
    width: 100%;
    max-width: 450px;
    padding: 45px 35px;
    text-align: center;

    background: rgba(255,255,255,0.15);
    backdrop-filter: blur(15px);
    border-radius: 20px;
    border: 1px solid rgba(255,255,255,0.2);
    box-shadow: 0 8px 40px rgba(0,0,0,0.3);

    animation: fadeIn 0.6s ease-in-out;
    color: white;
}

@keyframes fadeIn {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.logout-icon {
    font-size: 60px;
    margin-bottom: 20px;
}

h2 {
    font-size: 28px;
    margin-bottom: 10px;
}

.subtitle {
    font-size: 14px;
    opacity: 0.9;
    margin-bottom: 25px;
    line-height: 1.6;
}

.user-box {
    background: rgba(255,255,255,0.2);
    padding: 15px;
    border-radius: 10px;
    margin-bottom: 25px;
}

.user-box span {
    font-weight: bold;
    color: #ffd6e0;
}

.button-group {
    display: flex;
    gap: 15px;
    margin-bottom: 15px;
}

button {
    flex: 1;
    padding: 12px;
    border: none;
    border-radius: 10px;
    font-weight: 600;
    cursor: pointer;
    transition: 0.3s ease;
}

.confirm-btn {
    background: linear-gradient(135deg, #ff7eb3, #ff758c);
    color: white;
}

.confirm-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(255,117,140,0.6);
}

.cancel-btn {
    background: rgba(255,255,255,0.8);
    color: #333;
}

.cancel-btn:hover {
    background: white;
}

.success-box {
    text-align: center;
}

.success-box h3 {
    margin-bottom: 10px;
}

.redirect-text {
    font-size: 13px;
    opacity: 0.8;
    margin-top: 10px;
}

@media(max-width:480px){
    .button-group{
        flex-direction: column;
    }
}
</style>
</head>

<body>

<div class="container">

<?php if (isset($logout_confirmed)): ?>

    <div class="success-box">
        <div style="font-size:50px; margin-bottom:15px;">✓</div>
        <h3>Logout Successful</h3>
        <p>You have been safely logged out.</p>
        <p class="redirect-text">Redirecting to login page...</p>
    </div>

<?php else: ?>

    <div class="logout-icon">👋</div>
    <h2>Confirm Logout</h2>
    <p class="subtitle">
        Are you sure you want to logout?  
        You will need to login again to access your dashboard.
    </p>

    <?php if ($username): ?>
        <div class="user-box">
            Logged in as <span><?php echo htmlspecialchars($username); ?></span>
        </div>
    <?php endif; ?>

    <form method="POST">
        <div class="button-group">
            <button type="submit" name="confirm_logout" class="confirm-btn">Yes, Logout</button>
            <button type="submit" name="cancel_logout" class="cancel-btn">Cancel</button>
        </div>
    </form>

<?php endif; ?>

</div>

</body>
</html>
