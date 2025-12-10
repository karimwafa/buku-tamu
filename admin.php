<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) { header('Location: login.php'); exit; }
require_once 'config.php';
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// Handle Actions
if (isset($_GET['delete'])) {
    $conn->query("DELETE FROM visitors WHERE id=".intval($_GET['delete']));
    header("Location: admin.php"); exit;
}
if (isset($_GET['checkin'])) {
    $conn->query("UPDATE visitors SET check_in_time=NOW() WHERE id=".intval($_GET['checkin']));
    header("Location: admin.php"); exit;
}

// Search & Filter
$search = $_GET['search'] ?? '';
$department = $_GET['department'] ?? '';
$purpose = $_GET['purpose'] ?? '';

$where = "WHERE 1=1";
if ($search) {
    $where .= " AND (name LIKE '%$search%' OR company_name LIKE '%$search%' OR pic_name LIKE '%$search%')";
}
if ($department) {
    $where .= " AND pic_department='$department'";
}
if ($purpose) {
    $where .= " AND visit_purpose='$purpose'";
}

// Stats
$total_visitors = $conn->query("SELECT COUNT(*) as c FROM visitors")->fetch_assoc()['c'];
$today_visitors = $conn->query("SELECT COUNT(*) as c FROM visitors WHERE visit_date=CURDATE()")->fetch_assoc()['c'];
$checked_in = $conn->query("SELECT COUNT(*) as c FROM visitors WHERE check_in_time IS NOT NULL")->fetch_assoc()['c'];

$visitors = $conn->query("SELECT * FROM visitors $where ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Visitor Management Dashboard</title>
    <link rel="icon" href="data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 100 100%22><text y=%22.9em%22 font-size=%2290%22>👥</text></svg>">
    <link rel="stylesheet" href="style.css">
    <style>
        /* Admin Page - Static Sky Background */
        body.admin-page {
            background: linear-gradient(135deg, #e3f2fd 0%, #bbdefb 100%);
            animation: none;
        }
        body.admin-page::before {
            display: none;
        }
    </style>
    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
</head>
<body class="admin-page">
    <div class="container">
        <div class="header-flex">
            <h1>VISITOR MANAGEMENT DASHBOARD</h1>
            <div style="display:flex; gap:10px;">
                <a href="index.php" class="btn btn-primary btn-sm">Registration Form</a>
                <a href="login.php?logout=1" class="btn btn-sm">Logout</a>
            </div>
        </div>

        <div class="stats-grid">
            <div class="stat-card stat-blue">
                <div class="stat-icon"><ion-icon name="people"></ion-icon></div>
                <div class="stat-info">
                    <h3>Total Visitors</h3>
                    <div class="value"><?php echo $total_visitors; ?></div>
                </div>
            </div>
            <div class="stat-card stat-pink">
                <div class="stat-icon"><ion-icon name="calendar"></ion-icon></div>
                <div class="stat-info">
                    <h3>Today's Visitors</h3>
                    <div class="value"><?php echo $today_visitors; ?></div>
                </div>
            </div>
            <div class="stat-card stat-blue">
                <div class="stat-icon"><ion-icon name="checkmark-circle"></ion-icon></div>
                <div class="stat-info">
                    <h3>Checked In</h3>
                    <div class="value"><?php echo $checked_in; ?></div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="filter-bar">
                <strong>Visitor List</strong>
                <div style="display:flex; gap:10px; flex-wrap:wrap;">
                    <form style="display:flex; gap:10px; align-items:center;" method="GET">
                        <input type="text" name="search" placeholder="Search..." value="<?php echo htmlspecialchars($search); ?>" style="width:200px; margin:0;">
                        <select name="department" style="width:150px; margin:0;">
                            <option value="">All Departments</option>
                            <option value="HR" <?php echo $department=='HR'?'selected':''; ?>>HR</option>
                            <option value="IT" <?php echo $department=='IT'?'selected':''; ?>>IT</option>
                            <option value="Finance" <?php echo $department=='Finance'?'selected':''; ?>>Finance</option>
                            <option value="Operations" <?php echo $department=='Operations'?'selected':''; ?>>Operations</option>
                        </select>
                        <select name="purpose" style="width:150px; margin:0;">
                            <option value="">All Purposes</option>
                            <option value="Meeting" <?php echo $purpose=='Meeting'?'selected':''; ?>>Meeting</option>
                            <option value="Business Visit" <?php echo $purpose=='Business Visit'?'selected':''; ?>>Business Visit</option>
                            <option value="Interview" <?php echo $purpose=='Interview'?'selected':''; ?>>Interview</option>
                        </select>
                        <button type="submit" class="btn btn-sm btn-primary">Filter</button>
                        <?php if($search || $department || $purpose): ?>
                        <a href="admin.php" class="btn btn-sm">Reset</a>
                        <?php endif; ?>
                    </form>
                </div>
            </div>

            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Visitor Name</th>
                            <th>Company</th>
                            <th>Phone/NIK</th>
                            <th>Purpose</th>
                            <th>Visit Date</th>
                            <th>PIC</th>
                            <th>Check-in</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($visitors->num_rows > 0): $no = 1; while($row = $visitors->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo $no++; ?></td>
                            <td>
                                <strong><?php echo htmlspecialchars($row['name']); ?></strong>
                                <?php if($row['vehicle_plate']): ?>
                                <br><small style="color:#666">🚗 <?php echo htmlspecialchars($row['vehicle_plate']); ?></small>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php echo htmlspecialchars($row['company_name'] ?: '-'); ?>
                            </td>
                            <td>
                                <small><?php echo $row['phone']; ?></small>
                                <?php if($row['nik']): ?>
                                <br><small style="color:#666">NIK: <?php echo $row['nik']; ?></small>
                                <?php endif; ?>
                            </td>
                            <td>
                                <span class="badge badge-default"><?php echo $row['visit_purpose'] ?: '-'; ?></span>
                            </td>
                            <td>
                                <?php echo $row['visit_date'] ? date('d/m/Y', strtotime($row['visit_date'])) : '-'; ?>
                                <?php if($row['visit_time']): ?>
                                <br><small><?php echo substr($row['visit_time'], 0, 5); ?></small>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if($row['pic_name']): ?>
                                <strong><?php echo htmlspecialchars($row['pic_name']); ?></strong>
                                <br><small style="color:#666"><?php echo $row['pic_department']; ?></small>
                                <?php else: echo '-'; endif; ?>
                            </td>
                            <td>
                                <?php if($row['check_in_time']): ?>
                                    <span style="color:green; font-weight:600;"><?php echo date('H:i', strtotime($row['check_in_time'])); ?></span>
                                <?php else: ?>
                                    <span style="color:#ccc;">-</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div style="display:flex; gap:6px;">
                                    <a href="https://wa.me/<?php echo $row['phone']; ?>" target="_blank" class="btn btn-sm btn-wa" title="WhatsApp">
                                        <ion-icon name="logo-whatsapp"></ion-icon>
                                    </a>
                                    <?php if(!$row['check_in_time']): ?>
                                    <a href="?checkin=<?php echo $row['id']; ?>" class="btn btn-sm btn-primary" title="Check-in">
                                        <ion-icon name="checkmark"></ion-icon>
                                    </a>
                                    <?php endif; ?>
                                    <a href="?delete=<?php echo $row['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete?')" title="Delete">
                                        <ion-icon name="trash"></ion-icon>
                                    </a>
                                </div>
                            </td>
                        </tr>
                        <?php endwhile; else: ?>
                        <tr><td colspan="9" style="text-align:center;">No visitors found.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>
