<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Events Console | CrimsonAdmin</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root {
            --bg: #080808;
            --sidebar-bg: #0f0f0f;
            --card: #121212;
            --crimson: #ff2e2e;
            --crimson-glow: rgba(255, 46, 46, 0.4);
            --border: rgba(255, 255, 255, 0.08);
            --text-dim: #a0a0a0;
            --glass: rgba(255, 255, 255, 0.03);
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            background-color: var(--bg);
            color: white;
            font-family: 'Inter', sans-serif;
            display: flex;
            min-height: 100vh;
        }

        /* --- SIDEBAR NAVIGATION --- */
        .sidebar {
            width: 280px;
            background: var(--sidebar-bg);
            border-right: 1px solid var(--border);
            padding: 2.5rem 1.5rem;
            position: fixed;
            height: 100vh;
            z-index: 100;
            display: flex;
            flex-direction: column;
        }

        .logo {
            font-size: 1.6rem;
            font-weight: 900;
            color: var(--crimson);
            margin-bottom: 3.5rem;
            text-align: center;
            letter-spacing: 2px;
            text-shadow: 0 0 15px var(--crimson-glow);
        }

        .logo span {
            color: white;
        }

        .nav-links {
            list-style: none;
        }

        .nav-links li {
            margin-bottom: 12px;
        }

        .nav-links a {
            text-decoration: none;
            color: var(--text-dim);
            padding: 14px 18px;
            display: flex;
            align-items: center;
            gap: 15px;
            border-radius: 12px;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .nav-links a:hover,
        .nav-links a.active {
            background: var(--glass);
            color: var(--crimson);
            transform: translateX(5px);
            border-left: 3px solid var(--crimson);
        }

        /* --- MAIN CONTENT AREA --- */
        .main-content {
            margin-left: 280px; /* MATCHES SIDEBAR WIDTH */
            padding: 40px 60px;
            width: calc(100% - 280px);
        }

        .header-section {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 40px;
        }

        .create-btn {
            background: var(--crimson);
            color: white;
            border: none;
            padding: 14px 28px;
            border-radius: 12px;
            font-weight: 800;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 10px;
            transition: 0.3s;
            box-shadow: 0 4px 15px var(--crimson-glow);
        }

        .create-btn:hover {
            transform: scale(1.05);
            box-shadow: 0 0 25px var(--crimson-glow);
        }

        /* --- EVENT CARDS GRID --- */
        .event-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
            gap: 30px;
        }

        .event-card {
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 24px;
            overflow: hidden;
            transition: 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }

        .event-card:hover {
            border-color: var(--crimson);
            transform: translateY(-10px);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.5);
        }

        .poster-area {
            height: 200px;
            background-color: #1a1a1a;
            background-size: cover;
            background-position: center;
            position: relative;
        }

        .status-badge {
            position: absolute;
            top: 20px;
            right: 20px;
            padding: 6px 14px;
            border-radius: 8px;
            font-size: 0.7rem;
            font-weight: 900;
            backdrop-filter: blur(10px);
        }

        .details-area {
            padding: 25px;
        }

        .details-area h3 {
            margin: 0;
            font-size: 1.4rem;
            font-weight: 800;
        }

        .info-row {
            display: flex;
            justify-content: space-between;
            margin-top: 20px;
            padding-top: 20px;
            border-top: 1px solid var(--border);
        }

        .info-item span {
            display: block;
            color: var(--text-dim);
            font-size: 0.75rem;
            text-transform: uppercase;
            margin-bottom: 4px;
        }

        .info-item b {
            font-size: 1.1rem;
        }
    </style>
</head>

<body>
    <aside class="sidebar">
        <div class="logo">CRIMSON<span>ADMIN</span></div>
        <ul class="nav-links">
            <li><a href="admindash.php"><i class="fas fa-chart-pie"></i> Overview</a></li>
            <li><a href="event.php" class="active"><i class="fas fa-calendar-check"></i> Events</a></li>
            <li><a href="bookings.php"><i class="fas fa-ticket-alt"></i> Bookings</a></li>
            <li><a href="user.php"><i class="fas fa-users"></i> Staff</a></li>
            <li style="margin-top: auto; padding-bottom: 20px;">
                <a href="index.php" style="color: var(--crimson);"><i class="fas fa-power-off"></i> Logout</a>
            </li>
        </ul>
    </aside>

    <main class="main-content">
        <header class="header-section">
            <div>
                <h1 style="font-size: 2.5rem; font-weight: 900; margin: 0;">Event Console</h1>
                <p style="color: var(--text-dim); margin: 5px 0 0 0;">Manage and monitor your live gate entries.</p>
            </div>
            <button class="create-btn">
                <i class="fas fa-plus"></i> Create Event
            </button>
        </header>

        <section class="event-grid">
            <div class="event-card">
                <div class="poster-area" style="background-image: url('https://images.unsplash.com/photo-1540039155733-5bb30b53aa14?auto=format&fit=crop&w=400');">
                    <div class="status-badge" style="background: rgba(0, 255, 120, 0.2); color: #00ff78;">ACTIVE</div>
                </div>
                <div class="details-area">
                    <h3>TJ Monterde</h3>
                    <p style="color: var(--text-dim); font-size: 0.9rem;"><i class="fas fa-map-marker-alt" style="color: var(--crimson);"></i> Cebu City Sports Center</p>
                    <div class="info-row">
                        <div class="info-item"><span>Sold</span><b>142 / 200</b></div>
                        <div class="info-item"><span>Revenue</span><b>₱213,000</b></div>
                    </div>
                </div>
            </div>

            <div class="event-card">
                <div class="poster-area" style="background-image: url('https://images.unsplash.com/photo-1470225620780-dba8ba36b745?auto=format&fit=crop&w=400');">
                    <div class="status-badge" style="background: rgba(255, 46, 46, 0.2); color: var(--crimson);">SOLD OUT</div>
                </div>
                <div class="details-area">
                    <h3>SB19</h3>
                    <p style="color: var(--text-dim); font-size: 0.9rem;"><i class="fas fa-map-marker-alt" style="color: var(--crimson);"></i> Philippine Arena</p>
                    <div class="info-row">
                        <div class="info-item"><span>Sold</span><b>200 / 200</b></div>
                        <div class="info-item"><span>Revenue</span><b>₱500,000</b></div>
                    </div>
                </div>
            </div>
        </section>
    </main>
</body>

</html>