<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking Management | CrimsonAdmin</title>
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
            width: 280px; /* Aligned with other pages */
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

        .logo span { color: white; }

        .nav-links { list-style: none; }

        .nav-links li { margin-bottom: 12px; }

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
        .main {
            margin-left: 280px; /* MATCHES SIDEBAR WIDTH */
            padding: 40px 60px;
            width: calc(100% - 280px);
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 40px;
        }

        .btn-export {
            background: transparent;
            border: 1px solid var(--border);
            color: white;
            padding: 10px 20px;
            border-radius: 8px;
            cursor: pointer;
            transition: 0.3s;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .btn-export:hover {
            border-color: var(--crimson);
            background: rgba(255, 46, 46, 0.05);
        }

        /* --- TABLE STYLING --- */
        .table-container {
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.5);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
        }

        th {
            padding: 20px;
            font-size: 0.75rem;
            color: var(--text-dim);
            text-transform: uppercase;
            letter-spacing: 1px;
            background: #181818;
            border-bottom: 1px solid var(--border);
        }

        td {
            padding: 20px;
            border-bottom: 1px solid var(--border);
            font-size: 0.9rem;
        }

        tr:hover { background: rgba(255, 255, 255, 0.02); }

        .seat-tag {
            color: var(--crimson);
            font-weight: 800;
            background: rgba(255, 46, 46, 0.1);
            padding: 4px 8px;
            border-radius: 5px;
        }

        .status-pill {
            padding: 6px 12px;
            border-radius: 50px;
            font-size: 0.7rem;
            font-weight: 700;
            background: rgba(0, 255, 120, 0.1);
            color: #00ff78;
        }

        .method-icon {
            color: var(--text-dim);
            margin-right: 8px;
        }
    </style>
</head>
<body>

    <aside class="sidebar">
        <div class="logo">CRIMSON<span>ADMIN</span></div>
        <ul class="nav-links">
            <li><a href="admindash.php"><i class="fas fa-chart-pie"></i> Overview</a></li>
            <li><a href="event.php"><i class="fas fa-calendar-check"></i> Events</a></li>
            <li><a href="bookings.php" class="active"><i class="fas fa-ticket-alt"></i> Bookings</a></li>
            <li><a href="user.php"><i class="fas fa-users"></i> Staff</a></li>
            <li style="margin-top: auto; padding-bottom: 20px;">
                <a href="index.php" style="color: var(--crimson);"><i class="fas fa-power-off"></i> Logout</a>
            </li>
        </ul>
    </aside>

    <div class="main">
        <div class="header">
            <div>
                <h1 style="font-size: 2.5rem; font-weight: 900; margin:0;">Booking Management</h1>
                <p style="color: var(--text-dim); margin: 5px 0 0 0;">Review and manage active ticket reservations.</p>
            </div>
            <button class="btn-export"><i class="fas fa-download"></i> Export CSV</button>
        </div>

        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>Ref ID</th>
                        <th>Customer</th>
                        <th>Event</th>
                        <th>Seats</th>
                        <th>Total</th>
                        <th>Payment</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td style="color: var(--text-dim);">#CG-8821</td>
                        <td><strong>John Doe</strong></td>
                        <td>TJ Monterde</td>
                        <td><span class="seat-tag">A5, A6</span></td>
                        <td>₱10,000</td>
                        <td><i class="fas fa-bolt method-icon"></i> Maya</td>
                        <td><span class="status-pill">CONFIRMED</span></td>
                    </tr>
                    <tr>
                        <td style="color: var(--text-dim);">#CG-8822</td>
                        <td><strong>Jane Smith</strong></td>
                        <td>SB19</td>
                        <td><span class="seat-tag">F12</span></td>
                        <td>₱2,000</td>
                        <td><i class="fas fa-wallet method-icon"></i> GCash</td>
                        <td><span class="status-pill">CONFIRMED</span></td>
                    </tr>
                    <tr>
                        <td style="color: var(--text-dim);">#CG-8823</td>
                        <td><strong>Mark Tuan</strong></td>
                        <td>TJ Monterde</td>
                        <td><span class="seat-tag">B1, B2, B3</span></td>
                        <td>₱15,000</td>
                        <td><i class="fas fa-credit-card method-icon"></i> Card</td>
                        <td><span class="status-pill">CONFIRMED</span></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

</body>
</html>