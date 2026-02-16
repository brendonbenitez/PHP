<!DOCTYPE html>

<head>

    <title> Admin | CrimsonGate</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root {
            --bg-dark: #070707;
            --sidebar-bg: #0f0f0f;
            --crimson: #ff2e2e;
            --crimson-glow: rgba(255, 46, 46, 0.4);
            --glass: rgba(255, 255, 255, 0.03);
            --border: rgba(255, 255, 255, 0.07);
            --text-main: #ffffff;
            --text-dim: #8e8e8e;
            --success: #00ff88;
            --warning: #ffcc00;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Inter', 'Segoe UI', sans-serif;
        }

        body {
            background-color: var(--bg-dark);
            background-image: radial-gradient(circle at 260px 0%, #1a0505 0%, #070707 50%);
            color: var(--text-main);
            display: flex;
            min-height: 100vh;
            overflow-x: hidden;
        }

        .sidebar {
            width: 280px;
            background: var(--sidebar-bg);
            border-right: 1px solid var(--border);
            padding: 2.5rem 1.5rem;
            position: fixed;
            height: 100vh;
            z-index: 10;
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

        .main-content {
            margin-left: 280px;
            flex: 1;
            padding: 3rem;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 3rem;
        }

        .header h2 {
            font-size: 2rem;
            font-weight: 800;
            letter-spacing: -1px;
        }

        .btn-add {
            background: var(--crimson);
            color: white;
            border: none;
            padding: 12px 24px;
            border-radius: 10px;
            font-weight: 700;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 10px;
            transition: 0.3s;
            box-shadow: 0 4px 15px var(--crimson-glow);
        }

        .btn-add:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px var(--crimson-glow);
            filter: brightness(1.2);
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 25px;
            margin-bottom: 3.5rem;
        }

        .stat-card {
            background: var(--glass);
            padding: 25px;
            border-radius: 20px;
            border: 1px solid var(--border);
            backdrop-filter: blur(10px);
            transition: 0.3s;
        }

        .stat-card:hover {
            background: rgba(255, 255, 255, 0.06);
            border-color: rgba(255, 46, 46, 0.3);
            transform: translateY(-5px);
        }

        .stat-card h4 {
            color: var(--text-dim);
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 12px;
        }

        .stat-card p {
            font-size: 1.8rem;
            font-weight: 900;
            color: #fff;
        }

        .table-container {
            background: var(--sidebar-bg);
            border: 1px solid var(--border);
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.4);
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            background: rgba(255, 255, 255, 0.02);
            padding: 20px;
            font-size: 0.75rem;
            color: var(--text-dim);
            text-transform: uppercase;
            letter-spacing: 1px;
            border-bottom: 1px solid var(--border);
        }

        td {
            padding: 22px 20px;
            border-bottom: 1px solid var(--border);
            font-size: 0.95rem;
            vertical-align: middle;
        }

        tr {
            transition: 0.2s;
        }

        tr:last-child td {
            border: none;
        }

        tr:hover td {
            background: rgba(255, 46, 46, 0.02);
            color: white;
        }

        tr:hover {
            box-shadow: inset 4px 0 0 var(--crimson);
        }

        .status-badge {
            padding: 6px 14px;
            border-radius: 8px;
            font-size: 0.7rem;
            font-weight: 800;
            text-transform: uppercase;
        }

        .status-active {
            background: rgba(0, 255, 136, 0.1);
            color: var(--success);
            border: 1px solid rgba(0, 255, 136, 0.2);
        }

        .status-soldout {
            background: rgba(255, 46, 46, 0.1);
            color: var(--crimson);
            border: 1px solid rgba(255, 46, 46, 0.2);
        }

        .actions {
            display: flex;
            gap: 12px;
        }

        .action-btn {
            width: 38px;
            height: 38px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            border: 1px solid var(--border);
            transition: 0.3s;
            background: var(--glass);
            color: var(--text-dim);
        }

        .edit-btn:hover {
            background: var(--warning);
            color: black;
            border-color: var(--warning);
            transform: scale(1.1);
        }

        .delete-btn:hover {
            background: var(--crimson);
            color: white;
            border-color: var(--crimson);
            transform: scale(1.1);
            box-shadow: 0 0 15px var(--crimson-glow);
        }

        @media (max-width: 1100px) {
            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }
    </style>
</head>

<body>

    <aside class="sidebar">
        <div class="logo">CRIMSON<span>ADMIN</span></div>
        <ul class="nav-links">
            <li><a href="admindash.php" class="active"><i class="fas fa-chart-pie"></i> Overview</a></li>
            <li><a href="event.php"><i class="fas fa-calendar-check"></i> Events</a></li>
            <li><a href="bookings.php"><i class="fas fa-ticket-alt"></i> Bookings</a></li>
            <li><a href="user.php"><i class="fas fa-users"></i> Staff</a></li>
            <li style="margin-top: 50px;"><a href="index.php"><i class="fas fa-power-off"></i> Logout</a></li>
        </ul>
    </aside>

    <main class="main-content">
        
        <div class="header">
            <div>
                <h2>Event Console</h2>
                <p style="color: var(--text-dim); font-size: 0.9rem; margin-top: 5px;">Manage and monitor your live gate
                    entries.</p>
            </div>
            
            <a href="createevent.php">
                <button class="btn-add"><i class="fas fa-plus-circle"></i> Create Event</button>
            </a>
        </div>
        

        <div class="stats-grid">
            <div class="stat-card">
                <h4>Total Revenue</h4>
                <p>₱1,240,500</p>
            </div>
            <div class="stat-card">
                <h4>Tickets Sold</h4>
                <p>8,420</p>
            </div>
            <div class="stat-card">
                <h4>Active Events</h4>
                <p>12</p>
            </div>
            <div class="stat-card">
                <h4>Gate Traffic</h4>
                <p>+14%</p>
            </div>
        </div>

        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>Event Artist</th>
                        <th>Venue Location</th>
                        <th>Show Date</th>
                        <th>Gate Status</th>
                        <th>Base Price</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><strong>TJ Monterde</strong></td>
                        <td>Cebu City Sports Center</td>
                        <td>Sept 22, 2026</td>
                        <td><span class="status-badge status-active">Active</span></td>
                        <td>₱1,500</td>
                        <td class="actions">
                            <button class="action-btn edit-btn"><i class="fas fa-pen-nib"></i></button>
                            <button class="action-btn delete-btn"><i class="fas fa-trash-alt"></i></button>
                        </td>
                    </tr>
                    <tr>
                        <td><strong>SB19</strong></td>
                        <td>Philippine Arena</td>
                        <td>May 18, 2026</td>
                        <td><span class="status-badge status-soldout">Sold Out</span></td>
                        <td>₱2,500</td>
                        <td class="actions">
                            <button class="action-btn edit-btn"><i class="fas fa-pen-nib"></i></button>
                            <button class="action-btn delete-btn"><i class="fas fa-trash-alt"></i></button>
                        </td>
                    </tr>
                    <tr>
                        <td><strong>Sarah Geronimo</strong></td>
                        <td>Araneta Coliseum</td>
                        <td>June 05, 2026</td>
                        <td><span class="status-badge status-active">Active</span></td>
                        <td>₱3,000</td>
                        <td class="actions">
                            <button class="action-btn edit-btn"><i class="fas fa-pen-nib"></i></button>
                            <button class="action-btn delete-btn"><i class="fas fa-trash-alt"></i></button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </main>

</body>

</html>