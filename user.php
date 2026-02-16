<?php
include "db.php";
// Standard PHP logic to fetch from your 'user' table
$query = "SELECT id, name, lname, email, role FROM user ORDER BY role ASC";
$result = $conn->query($query);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Staff Directory | CrimsonAdmin</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root {
            --bg: #080808;
            --sidebar-bg: #0f0f0f;
            --card: #121212;
            --crimson: #ff2e2e;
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
            height: 100vh;
            border-right: 1px solid var(--border);
            padding: 2.5rem 1.5rem;
            position: fixed;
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
        }

        .logo span { color: white; }

        .nav-links { list-style: none; }

        .nav-links li { margin-bottom: 8px; }

        .nav-links a {
            text-decoration: none;
            color: var(--text-dim);
            padding: 14px 18px;
            display: flex;
            align-items: center;
            gap: 15px;
            border-radius: 12px;
            transition: all 0.3s ease;
        }

        .nav-links a:hover,
        .nav-links a.active {
            background: var(--glass);
            color: var(--crimson);
            border-left: 3px solid var(--crimson);
        }

        /* --- MAIN CONTENT AREA --- */
        .main-content {
            margin-left: 280px; /* MATCHES SIDEBAR WIDTH */
            padding: 60px;
            width: calc(100% - 280px);
        }

        header h1 {
            font-size: 2.5rem;
            font-weight: 900;
            margin-bottom: 10px;
        }

        .table-card {
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 20px;
            overflow: hidden;
            margin-top: 40px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.4);
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            background: #181818;
            padding: 20px;
            text-align: left;
            font-size: 0.75rem;
            color: var(--text-dim);
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        td {
            padding: 20px;
            border-bottom: 1px solid var(--border);
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .avatar {
            width: 40px;
            height: 40px;
            background: #222;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 900;
            color: var(--crimson);
            border: 1px solid var(--border);
            text-transform: uppercase;
        }

        .badge {
            padding: 6px 12px;
            border-radius: 6px;
            font-size: 0.7rem;
            font-weight: 800;
            text-transform: uppercase;
        }

        .badge-admin { background: rgba(255, 46, 46, 0.1); color: var(--crimson); }
        .badge-user { background: rgba(255, 255, 255, 0.05); color: #fff; }

        .action-icon {
            color: var(--text-dim);
            cursor: pointer;
            transition: 0.3s;
        }

        .action-icon:hover { color: white; }
    </style>
</head>

<body>

    <aside class="sidebar">
        <div class="logo">CRIMSON<span>ADMIN</span></div>
        <ul class="nav-links">
            <li><a href="admindash.php"><i class="fas fa-chart-pie"></i> Overview</a></li>
            <li><a href="event.php"><i class="fas fa-calendar-check"></i> Events</a></li>
            <li><a href="bookings.php"><i class="fas fa-ticket-alt"></i> Bookings</a></li>
            <li><a href="user.php" class="active"><i class="fas fa-users"></i> Staff</a></li>
            <li style="margin-top: auto; padding-top: 50px;">
                <a href="index.php" style="color: #ff4d4d;"><i class="fas fa-power-off"></i> Logout</a>
            </li>
        </ul>
    </aside>

    <main class="main-content">
        <header>
            <h1>Staff Directory</h1>
            <p style="color: var(--text-dim);">Manage administrative permissions and team accounts.</p>
        </header>

        <div class="table-card">
            <table>
                <thead>
                    <tr>
                        <th>User Profile</th>
                        <th>Email Address</th>
                        <th>Role</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td>
                            <div class="user-info">
                                <div class="avatar"><?php echo substr($row['name'], 0, 1) . substr($row['lname'], 0, 1); ?></div>
                                <strong><?php echo $row['name'] . " " . $row['lname']; ?></strong>
                            </div>
                        </td>
                        <td style="color: var(--text-dim);"><?php echo $row['email']; ?></td>
                        <td>
                            <span class="badge <?php echo ($row['role'] == 'admin') ? 'badge-admin' : 'badge-user'; ?>">
                                <?php echo $row['role']; ?>
                            </span>
                        </td>
                        <td><i class="fas fa-pen action-icon"></i></td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </main>

</body>
</html>