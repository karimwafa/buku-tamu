<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

$config_file = 'config.php';
$message = '';
$msg_type = '';

if (file_exists($config_file)) {
    die('<link rel="stylesheet" href="style.css"><div class="container"><div class="card"><h1>Already Installed</h1><p>The configuration file already exists. If you want to reinstall, please delete config.php.</p><br><a href="index.php"><button class="btn btn-primary">Go to System</button></a></div></div>');
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $db_host = $_POST['db_host'] ?: 'localhost';
    $db_name = $_POST['db_name'];
    $db_user = $_POST['db_user'];
    $db_pass = $_POST['db_pass'];
    
    $admin_user = $_POST['admin_user'];
    $admin_pass = $_POST['admin_pass'];
    
    try {
        $conn = new mysqli($db_host, $db_user, $db_pass);
        if ($conn->connect_error) {
            throw new Exception("Connection failed: " . $conn->connect_error);
        }

        $sql = "CREATE DATABASE IF NOT EXISTS `$db_name`";
        if (!$conn->query($sql)) {
            throw new Exception("Error creating database: " . $conn->error);
        }
        
        $conn->select_db($db_name);
        
        // Corporate Visitor Management Schema
        $sql = "CREATE TABLE IF NOT EXISTS visitors (
            id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(100) NOT NULL,
            phone VARCHAR(20) NOT NULL,
            nik VARCHAR(20),
            company_name VARCHAR(100),
            company_address TEXT,
            vehicle_plate VARCHAR(20),
            visit_purpose VARCHAR(50),
            visit_date DATE,
            visit_time TIME,
            pic_name VARCHAR(100),
            pic_department VARCHAR(50),
            check_in_time DATETIME DEFAULT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )";
        if (!$conn->query($sql)) {
            throw new Exception("Error creating table 'visitors': " . $conn->error);
        }

        $sql = "CREATE TABLE IF NOT EXISTS admins (
            id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            username VARCHAR(50) NOT NULL UNIQUE,
            password VARCHAR(255) NOT NULL
        )";
        if (!$conn->query($sql)) {
            throw new Exception("Error creating table 'admins': " . $conn->error);
        }

        $password_hash = password_hash($admin_pass, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("INSERT INTO admins (username, password) VALUES (?, ?)");
        $stmt->bind_param("ss", $admin_user, $password_hash);
        try { $stmt->execute(); } catch (Exception $e) {}
        
        $config_content = "<?php\n";
        $config_content .= "define('DB_HOST', '" . addslashes($db_host) . "');\n";
        $config_content .= "define('DB_USER', '" . addslashes($db_user) . "');\n";
        $config_content .= "define('DB_PASS', '" . addslashes($db_pass) . "');\n";
        $config_content .= "define('DB_NAME', '" . addslashes($db_name) . "');\n";
        $config_content .= "?>";
        
        if (file_put_contents($config_file, $config_content) === false) {
             throw new Exception("Failed to write config.php.");
        }

        $message = "Installation successful! Redirecting...";
        $msg_type = "success";
        echo '<meta http-equiv="refresh" content="2;url=login.php">';
        
    } catch (Exception $e) {
        $message = $e->getMessage();
        $msg_type = "error";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Install Visitor Management System</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container" style="max-width: 600px;">
        <div class="card">
            <h1>Visitor Management Setup</h1>
            
            <?php if ($message): ?>
                <div class="alert alert-<?php echo $msg_type; ?>">
                    <?php echo htmlspecialchars($message); ?>
                </div>
            <?php endif; ?>

            <?php if ($msg_type !== 'success'): ?>
            <form method="POST">
                <h2>Database Configuration</h2>
                <label>Host</label>
                <input type="text" name="db_host" value="localhost" required>
                
                <label>Database Name</label>
                <input type="text" name="db_name" value="visitor_db" required>
                
                <label>User</label>
                <input type="text" name="db_user" placeholder="root" required>
                
                <label>Password</label>
                <input type="password" name="db_pass">

                <h2>Admin Account</h2>
                <label>Username</label>
                <input type="text" name="admin_user" placeholder="admin" required>
                
                <label>Password</label>
                <input type="password" name="admin_pass" required>
                
                <button type="submit" class="btn btn-primary" style="width: 100%">Install System</button>
            </form>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
