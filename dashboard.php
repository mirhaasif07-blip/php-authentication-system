<?php
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard</title>

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    min-height: 100vh;
    background: url('https://images.unsplash.com/photo-1492724441997-5dc865305da7') no-repeat center center/cover;
    position: relative;
    padding: 20px;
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

.wrapper {
    position: relative;
    z-index: 1;
    max-width: 1200px;
    margin: auto;
}

/* Navbar */
.navbar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 20px 30px;
    border-radius: 15px;
    background: rgba(255,255,255,0.15);
    backdrop-filter: blur(15px);
    border: 1px solid rgba(255,255,255,0.2);
    color: white;
    margin-bottom: 30px;
}

.navbar h2 {
    font-weight: 600;
}

.logout-btn {
    padding: 10px 20px;
    border-radius: 8px;
    background: linear-gradient(135deg, #ff7eb3, #ff758c);
    color: white;
    text-decoration: none;
    font-weight: 500;
    transition: 0.3s ease;
}

.logout-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(255,117,140,0.6);
}

/* Welcome Card */
.welcome-card {
    padding: 40px;
    border-radius: 20px;
    margin-bottom: 30px;
    background: rgba(255,255,255,0.15);
    backdrop-filter: blur(15px);
    border: 1px solid rgba(255,255,255,0.2);
    color: white;
    animation: fadeIn 0.6s ease-in-out;
}

.welcome-card h1 {
    font-size: 32px;
    margin-bottom: 10px;
}

.username {
    color: #ffd6e0;
    font-weight: bold;
}

.welcome-card p {
    opacity: 0.9;
    line-height: 1.6;
}

/* Cards */
.cards {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
    gap: 20px;
    margin-bottom: 30px;
}

.card {
    padding: 30px;
    border-radius: 20px;
    background: rgba(255,255,255,0.15);
    backdrop-filter: blur(15px);
    border: 1px solid rgba(255,255,255,0.2);
    color: white;
    transition: 0.3s ease;
}

.card:hover {
    transform: translateY(-5px);
    box-shadow: 0 15px 40px rgba(0,0,0,0.3);
}

.card h3 {
    margin-bottom: 10px;
}

.card p {
    font-size: 14px;
    opacity: 0.9;
}

/* Stats Section */
.stats {
    padding: 30px;
    border-radius: 20px;
    background: rgba(255,255,255,0.15);
    backdrop-filter: blur(15px);
    border: 1px solid rgba(255,255,255,0.2);
    color: white;
}

.stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
    gap: 20px;
    margin-top: 20px;
}

.stat-box {
    padding: 25px;
    border-radius: 15px;
    text-align: center;
    background: linear-gradient(135deg, #ff7eb3, #ff758c);
    transition: 0.3s ease;
}

.stat-box:hover {
    transform: scale(1.05);
}

.stat-number {
    font-size: 28px;
    font-weight: bold;
}

.stat-label {
    font-size: 14px;
    margin-top: 5px;
}

/* Animation */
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

@media(max-width:768px){
    .navbar {
        flex-direction: column;
        gap: 15px;
        text-align: center;
    }
}
</style>
</head>

<body>

<div class="wrapper">

    <div class="navbar">
        <h2>My Dashboard</h2>
        <a href="logout.php" class="logout-btn">Logout</a>
    </div>

    <div class="welcome-card">
        <h1>Welcome, <span class="username"><?php echo htmlspecialchars($_SESSION['username']); ?></span> 👋</h1>
        <p>This is your professional dashboard. You can manage your profile, security settings and view account statistics from here.</p>
    </div>

    <div class="cards">
        <div class="card">
            <h3>👤 Profile</h3>
            <p>Update your personal information and manage your account details.</p>
        </div>

        <div class="card">
            <h3>🔒 Security</h3>
            <p>Change your password and enhance your account protection.</p>
        </div>

        <div class="card">
            <h3>⚙️ Settings</h3>
            <p>Customize your preferences and notification settings.</p>
        </div>
    </div>

    <div class="stats">
        <h3>Your Account Stats</h3>

        <div class="stats-grid">
            <div class="stat-box">
                <div class="stat-number">1</div>
                <div class="stat-label">Active Session</div>
            </div>

            <div class="stat-box">
                <div class="stat-number">100%</div>
                <div class="stat-label">Verified</div>
            </div>

            <div class="stat-box">
                <div class="stat-number">0</div>
                <div class="stat-label">Notifications</div>
            </div>
        </div>
    </div>

</div>

</body>
</html>
