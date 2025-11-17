<?php
require_once 'config.php';

// Cek apakah user adalah admin
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header('Location: dashboard.php');
    exit();
}

// Cek apakah ada ID
if (!isset($_GET['id'])) {
    header('Location: dashboard.php');
    exit();
}

$flight_id = intval($_GET['id']);

// Ambil data penerbangan
$query = "SELECT * FROM flights WHERE id = $flight_id";
$result = mysqli_query($conn, $query);

if (mysqli_num_rows($result) == 0) {
    header('Location: dashboard.php');
    exit();
}

$flight = mysqli_fetch_assoc($result);
$error = '';

// Proses update
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update'])) {
    $airline_name = escape($_POST['airline_name']);
    $departure_city = escape($_POST['departure_city']);
    $arrival_city = escape($_POST['arrival_city']);
    $departure_time = escape($_POST['departure_time']);
    $arrival_time = escape($_POST['arrival_time']);
    $total_seats = intval($_POST['total_seats']);
    $price = floatval($_POST['price']);
    $status = escape($_POST['status']);
    
    // Hitung kursi tersedia berdasarkan perubahan total kursi
    $seat_diff = $total_seats - $flight['total_seats'];
    $new_available = $flight['available_seats'] + $seat_diff;
    if ($new_available < 0) $new_available = 0;
    
    $update_query = "UPDATE flights SET 
                     airline_name = '$airline_name',
                     departure_city = '$departure_city',
                     arrival_city = '$arrival_city',
                     departure_time = '$departure_time',
                     arrival_time = '$arrival_time',
                     total_seats = $total_seats,
                     available_seats = $new_available,
                     price = $price,
                     status = '$status'
                     WHERE id = $flight_id";
    
    if (mysqli_query($conn, $update_query)) {
        header('Location: dashboard.php?success=edit');
        exit();
    } else {
        $error = 'Terjadi kesalahan saat mengubah data!';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Penerbangan - Airline Booking System</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f5f5f5;
        }
        
        .navbar {
            background: #667eea;
            color: white;
            padding: 15px 30px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .navbar h1 {
            font-size: 20px;
        }
        
        .back-btn {
            background: white;
            color: #667eea;
            padding: 8px 20px;
            border-radius: 5px;
            text-decoration: none;
            font-size: 14px;
        }
        
        .back-btn:hover {
            background: #f0f0f0;
        }
        
        .container {
            max-width: 700px;
            margin: 30px auto;
            padding: 0 20px;
        }
        
        .form-container {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        
        h2 {
            color: #333;
            margin-bottom: 25px;
            padding-bottom: 15px;
            border-bottom: 2px solid #667eea;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        label {
            display: block;
            color: #555;
            margin-bottom: 8px;
            font-size: 14px;
            font-weight: 500;
        }
        
        input[type="text"],
        input[type="number"],
        input[type="datetime-local"],
        select {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 14px;
            transition: border-color 0.3s;
        }
        
        input:focus,
        select:focus {
            outline: none;
            border-color: #667eea;
        }
        
        input[readonly] {
            background: #f8f9fa;
            cursor: not-allowed;
        }
        
        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }
        
        .btn {
            padding: 12px 30px;
            border-radius: 5px;
            font-size: 14px;
            cursor: pointer;
            border: none;
            text-decoration: none;
            display: inline-block;
            transition: all 0.3s;
        }
        
        .btn-warning {
            background: #ffc107;
            color: #333;
            width: 100%;
        }
        
        .btn-warning:hover {
            background: #e0a800;
        }
        
        .error {
            background: #fee;
            color: #c33;
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 20px;
            text-align: center;
            font-size: 14px;
        }
        
        .back-link {
            text-align: center;
            margin-top: 20px;
        }
        
        .back-link a {
            color: #667eea;
            text-decoration: none;
            font-size: 14px;
        }
        
        .back-link a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="navbar">
        <h1>Edit Penerbangan</h1>
        <a href="dashboard.php" class="back-btn">Kembali ke Dashboard</a>
    </div>
    
    <div class="container">
        <div class="form-container">
            <h2>Edit Data Penerbangan</h2>
            
            <?php if ($error): ?>
                <div class="error"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <form method="POST" action="">
                <div class="form-group">
                    <label>Kode Penerbangan (Read-only)</label>
                    <input type="text" value="<?php echo $flight['flight_code']; ?>" readonly>
                </div>
                
                <div class="form-group">
                    <label>Nama Maskapai</label>
                    <input type="text" name="airline_name" required 
                           value="<?php echo $flight['airline_name']; ?>">
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label>Kota Keberangkatan</label>
                        <input type="text" name="departure_city" required 
                               value="<?php echo $flight['departure_city']; ?>">
                    </div>
                    
                    <div class="form-group">
                        <label>Kota Kedatangan</label>
                        <input type="text" name="arrival_city" required 
                               value="<?php echo $flight['arrival_city']; ?>">
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label>Waktu Keberangkatan</label>
                        <input type="datetime-local" name="departure_time" required 
                               value="<?php echo date('Y-m-d\TH:i', strtotime($flight['departure_time'])); ?>">
                    </div>
                    
                    <div class="form-group">
                        <label>Waktu Kedatangan</label>
                        <input type="datetime-local" name="arrival_time" required 
                               value="<?php echo date('Y-m-d\TH:i', strtotime($flight['arrival_time'])); ?>">
                    </div>
                </div>
                
                <div class="form-group">
                    <label>Total Kursi</label>
                    <input type="number" name="total_seats" required min="1" 
                           value="<?php echo $flight['total_seats']; ?>">
                </div>
                
                <div class="form-group">
                    <label>Harga Tiket (Rp)</label>
                    <input type="number" name="price" required min="0" step="1000" 
                           value="<?php echo $flight['price']; ?>">
                </div>
                
                <div class="form-group">
                    <label>Status</label>
                    <select name="status" required>
                        <option value="scheduled" <?php if($flight['status']=='scheduled') echo 'selected'; ?>>Scheduled</option>
                        <option value="cancelled" <?php if($flight['status']=='cancelled') echo 'selected'; ?>>Cancelled</option>
                        <option value="completed" <?php if($flight['status']=='completed') echo 'selected'; ?>>Completed</option>
                    </select>
                </div>
                
                <button type="submit" name="update" class="btn btn-warning">
                    Simpan Perubahan
                </button>
            </form>
            
            <div class="back-link">
                <a href="dashboard.php">← Kembali</a>
            </div>
        </div>
    </div>
</body>
</html>