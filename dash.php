<?php
session_start();

if (!isset($_SESSION['email'])) {
    header("Location: login.php");
    exit;
}

$user_email = $_SESSION['email'];
$display_name = ucwords(str_replace(['.', '_'], ' ', explode('@', $user_email)[0]));
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>CrimsonGate | Dashboard</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <style>
        :root {
            --bg: #080808;
            --sidebar-bg: rgba(15, 15, 15, 0.95);
            --accent-red: #ff2e2e;
            --card-glass: rgba(255, 255, 255, 0.03);
            --card-border: rgba(255, 255, 255, 0.08);
            --text-main: #ffffff;
            --text-dim: #a0a0a0;
        }

        /* 🌞 LIGHT MODE */
        body.light-mode {
            --bg: #f4f4f4;
            --sidebar-bg: #ffffff;
            --card-glass: #ffffff;
            --card-border: rgba(0, 0, 0, 0.1);
            --text-main: #111111;
            --text-dim: #555555;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Inter', sans-serif;
        }

        body {
            background-color: var(--bg);
            background-image: radial-gradient(circle at 50% -20%, #4b0000 0%, var(--bg) 80%);
            color: var(--text-main);
            display: flex;
            min-height: 100vh;
            transition: 0.3s;
        }

        .sidebar {
            width: 260px;
            background: var(--sidebar-bg);
            border-right: 1px solid var(--card-border);
            padding: 2.5rem 1.2rem;
            position: fixed;
            height: 100vh;
        }

        .logo {
            background: radial-gradient(circle at 50% -20%, #4b0000 0%, var(--text-main) #ffffff 0%);
            font-size: 1.4rem;
            font-weight: 900;
            color: #ff2e2e;
            text-transform: uppercase;
            letter-spacing: 3px;
            transition: 0.3s;
            cursor: pointer;
        }

        .logo:hover {
            text-shadow: 0 0 15px #ff2e2e;
            transform: scale(1.05);
        }

        .logo-link {
            text-decoration: none;
        }


        nav ul {
            list-style: none;
        }

        nav ul li {
            margin-bottom: 0.8rem;
        }

        nav ul li a {
            text-decoration: none;
            color: var(--text-dim);
            display: flex;
            align-items: center;
            padding: 0.9rem 1.2rem;
            border-radius: 12px;
            transition: 0.3s;
        }

        nav ul li a:hover,
        nav ul li.active a {
            background: rgba(255, 46, 46, 0.1);
            color: var(--accent-red);
        }

        .logout-section {
            margin-top: auto;
            border-top: 1px solid var(--card-border);
            padding-top: 1.5rem;
        }

        .main-content {
            margin-left: 260px;
            flex: 1;
            padding: 2.5rem 4rem;
        }

        header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 3rem;
        }

        .user-profile {
            display: flex;
            align-items: center;
            gap: 12px;
            background: var(--card-glass);
            padding: 8px 14px;
            border-radius: 50px;
            border: 1px solid var(--card-border);
        }

        .user-profile img {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            border: 2px solid var(--accent-red);
        }

        .toggle-btn {
            background: var(--accent-red);
            border: none;
            color: white;
            padding: 8px 14px;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 700;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 25px;
            margin-bottom: 3rem;
        }

        .card {
            background: var(--card-glass);
            border: 1px solid var(--card-border);
            border-radius: 20px;
            padding: 2rem;
            transition: 0.3s;
        }

        .card:hover {
            border-color: var(--accent-red);
            transform: translateY(-5px);
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            padding: 1.2rem;
            border-bottom: 1px solid var(--card-border);
        }

        .status {
            padding: 6px 14px;
            border-radius: 20px;
            background: rgba(0, 255, 136, 0.1);
            color: #00ff88;
            font-size: 0.7rem;
            font-weight: 800;
        }
    </style>
</head>

<body>

    <aside class="sidebar">
        <a href="index.php" class="logo-link">
            <div class="logo">CRIMSON<span>GATE</span></div>
        </a>

        </a>
        <nav>
            <br><br><br>
            <ul>
                <li class="active"><a href="#"><i class="fas fa-th-large"></i>&nbsp;Dashboard</a></li>
                <li><a href="ticket.php"><i class="fas fa-ticket-alt"></i>&nbsp;Tickets</a></li>
                <li><a href="profile.php"><i class="fas fa-user"></i>&nbsp;Profile</a></li>
            </ul>
        </nav>

        <div class="logout-section">
            <a href="index.php" style="color:#ff4444;text-decoration:none;">
                <i class="fas fa-sign-out-alt"></i> Sign Out
            </a>
        </div>
    </aside>

    <main class="main-content">
        <header>
            <div>
                <p style="color:var(--accent-red);font-size:0.8rem;font-weight:700;">PORTAL ACCESS ACTIVE</p>
                <h1>Welcome, <?php echo $display_name; ?></h1>
            </div>

            <div style="display:flex;gap:15px;align-items:center;">
                <button id="themeToggle" class="toggle-btn">🌙</button>

                <div class="user-profile">
                    <img
                        src="https://ui-avatars.com/api/?name=<?php echo $display_name; ?>&background=ff2e2e&color=fff">
                    <span><?php echo $display_name; ?></span>
                </div>
            </div>
        </header>

        <section class="stats-grid">
            <div class="card">
                <h3>Active Tickets</h3>
                <div style="font-size:2.5rem;font-weight:800;">14,352</div>
            </div>
            <div class="card">
                <h3>Live Alerts</h3>
                <div style="font-size:2.5rem;font-weight:800;color:var(--accent-red);">05</div>
            </div>
            <div class="card">
                <h3>Points</h3>
                <div style="font-size:2.5rem;font-weight:800;">1,250,654,632</div>
            </div>
        </section>
    </main>

    <script>
        const toggle = document.getElementById("themeToggle");

        if (localStorage.getItem("theme") === "light") {
            document.body.classList.add("light-mode");
            toggle.textContent = "🌞";
        }

        toggle.onclick = () => {
            document.body.classList.toggle("light-mode");
            if (document.body.classList.contains("light-mode")) {
                localStorage.setItem("theme", "light");
                toggle.textContent = "🌞";
            } else {
                localStorage.setItem("theme", "dark");
                toggle.textContent = "🌙";
            }
        };
    </script>

</body>

</html>