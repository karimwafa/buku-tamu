<?php
if (!file_exists('config.php')) { header('Location: install.php'); exit; }
require_once 'config.php';

$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
$message = ''; $msg_type = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $phone = $_POST['phone'];
    $nik = $_POST['nik'];
    $company_name = $_POST['company_name'];
    $company_address = $_POST['company_address'];
    $vehicle_plate = $_POST['vehicle_plate'];
    $visit_purpose = $_POST['visit_purpose'];
    $visit_date = $_POST['visit_date'];
    $visit_time = $_POST['visit_time'];
    $pic_name = $_POST['pic_name'];
    $pic_department = $_POST['pic_department'];
    
    // Normalize phone
    $phone = preg_replace('/[^0-9]/', '', $phone);
    if (substr($phone, 0, 1) === '0') $phone = '62' . substr($phone, 1);

    if ($name && $phone) {
        $stmt = $conn->prepare("INSERT INTO visitors (name, phone, nik, company_name, company_address, vehicle_plate, visit_purpose, visit_date, visit_time, pic_name, pic_department) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("sssssssssss", $name, $phone, $nik, $company_name, $company_address, $vehicle_plate, $visit_purpose, $visit_date, $visit_time, $pic_name, $pic_department);
        if ($stmt->execute()) {
            $message = "Pendaftaran berhasil! Terima kasih.";
            $msg_type = "success";
        } else {
            $message = "Error: " . $conn->error;
            $msg_type = "error";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buku Tamu</title>
    <link rel="icon" href="data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 100 100%22><text y=%22.9em%22 font-size=%2290%22>📝</text></svg>">
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <link rel="stylesheet" href="flatpickr-custom.css">
</head>
<body>
    <div class="container" style="max-width: 700px;">
        <div class="card">
            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom: 24px;">
                <h1>Form Buku Tamu</h1>
                <a href="login.php" style="text-decoration:none; color: var(--primary); font-size: 0.875rem;">Admin</a>
            </div>
            
            <?php if ($message): ?>
                <div class="alert alert-<?php echo $msg_type; ?>">
                    <?php echo htmlspecialchars($message); ?>
                </div>
            <?php endif; ?>
            
            <form method="POST" autocomplete="off">
                <div class="form-group">
                    <label>Nama Pengunjung</label>
                    <input type="text" name="name" required placeholder="Masukkan nama lengkap" autocomplete="off">
                </div>
                
                <div class="form-group">
                    <label>No. Hp Pengunjung</label>
                    <input type="text" name="phone" required placeholder="08123456789" autocomplete="off">
                </div>
                
                <div class="form-group">
                    <label>NIK Pengunjung</label>
                    <input type="text" name="nik" placeholder="Nomor Induk Kependudukan" autocomplete="off">
                </div>
                
                <div class="form-group">
                    <label>Asal Perusahaan</label>
                    <input type="text" name="company_name" placeholder="Nama perusahaan" autocomplete="off">
                </div>
                
                <div class="form-group">
                    <label>Alamat Perusahaan</label>
                    <textarea name="company_address" rows="3" placeholder="Alamat lengkap perusahaan" autocomplete="off"></textarea>
                </div>
                
                <div class="form-group">
                    <label>No. Pol. Kendaraan</label>
                    <input type="text" name="vehicle_plate" placeholder="B 1234 XYZ" autocomplete="off">
                </div>
                
                <div class="form-group">
                    <label>Tujuan Berkunjung</label>
                    <select name="visit_purpose" required autocomplete="off">
                        <option value="">Pilih tujuan</option>
                        <option value="Meeting">Meeting</option>
                        <option value="Business Visit">Business Visit</option>
                        <option value="Interview">Interview</option>
                        <option value="Delivery">Delivery</option>
                        <option value="Other">Lainnya</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label>Tanggal & Waktu Kunjungan</label>
                    <div style="display:grid; grid-template-columns: 1fr 1fr; gap: 12px;">
                        <input type="date" name="visit_date" required autocomplete="off">
                        <input type="time" name="visit_time" required autocomplete="off">
                    </div>
                </div>
                
                <div class="form-group">
                    <label>Nama PIC</label>
                    <input type="text" name="pic_name" placeholder="Nama Person in Charge" autocomplete="off">
                </div>
                
                <div class="form-group">
                    <label>Departemen PIC</label>
                    <select name="pic_department" autocomplete="off">
                        <option value="">Pilih Departemen</option>
                        <option value="HR">HR</option>
                        <option value="IT">IT</option>
                        <option value="Finance">Finance</option>
                        <option value="Operations">Operations</option>
                        <option value="Marketing">Marketing</option>
                        <option value="Sales">Sales</option>
                        <option value="Other">Lainnya</option>
                    </select>
                </div>

                <button type="submit" class="btn btn-primary" style="width:100%; margin-top: 16px;">Simpan Data</button>
            </form>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script>
        flatpickr("input[name='visit_date']", {
            dateFormat: "Y-m-d",
            minDate: "today",
            locale: {
                firstDayOfWeek: 1
            }
        });
    </script>
</body>
</html>
