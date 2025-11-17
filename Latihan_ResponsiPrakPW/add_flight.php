<?php
require_once 'config.php';

// Cek apakah user adalah admin
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header('Location: dashboard.php');
    exit();
}

$error = '';

// Proses tambah penerbangan
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add'])) {
    $flight_code = escape($_POST['flight_code']);
    $airline_name = escape($_POST['airline_name']);
    $departure_city = escape($_POST['departure_city']);
    $arrival_city = escape($_POST['arrival_city']);
    $departure_time = escape($_POST['departure_time']);
    $arrival_time = escape($_POST['arrival_time']);
    $total_seats = intval($_POST['total_seats']);
    $price = floatval($_POST['price']);
    $status = escape($_POST['status']);
    
    // Cek apakah kode penerbangan sudah ada
    $check = mysqli_query($conn, "SELECT * FROM flights WHERE flight_code = '$flight_code'");
    if (mysqli_num_rows($check) > 0) {
        $error = 'Kode penerbangan sudah ada!';
    } else {
        $query = "INSERT INTO flights (flight_code, airline_name, departure_city, arrival_city, 
                  departure_time, arrival_time, total_seats, available_seats, price, status) 
                  VALUES ('$flight_code', '$airline_name', '$departure_city', '$arrival_city', 
                  '$departure_time', '$arrival_time', $total_seats, $total_seats, $price, '$status')";
        
        if (mysqli_query($conn, $query)) {
            header('Location: dashboard.php?success=add');
            exit();
        } else {
            $error = 'Terjadi kesalahan saat menambah penerbangan!';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Penerbangan - Airline Booking System</title>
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
        
        .btn-primary {
            background: #28a745;
            color: white;
            width: 100%;
        }
        
        .btn-primary:hover {
            background: #218838;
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
        <h1>Tambah Penerbangan Baru</h1>
        <a href="dashboard.php" class="back-btn">Kembali ke Dashboard</a>
    </div>
    
    <div class="container">
        <div class="form-container">
            <h2>Tambah Penerbangan Baru</h2>
            
            <?php if ($error): ?>
                <div class="error"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <form method="POST" action="">
                <div class="form-group">
                    <label>Kode Penerbangan (misal: GA101)</label>
                    <input type="text" name="flight_code" required placeholder="Contoh: GA101">
                </div>
                
                <div class="form-group">
                    <label>Nama Maskapai</label>
                    <input type="text" name="airline_name" required placeholder="Contoh: Garuda Indonesia">
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label>Kota Keberangkatan</label>
                        <input type="text" name="departure_city" required placeholder="Contoh: Jakarta">
                    </div>
                    
                    <div class="form-group">
                        <label>Kota Kedatangan</label>
                        <input type="text" name="arrival_city" required placeholder="Contoh: Surabaya">
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label>Waktu Keberangkatan</label>
                        <input type="datetime-local" name="departure_time" required>
                    </div>
                    
                    <div class="form-group">
                        <label>Waktu Kedatangan</label>
                        <input type="datetime-local" name="arrival_time" required>
                    </div>
                </div>
                
                <div class="form-group">
                    <label>Total Kursi</label>
                    <input type="number" name="total_seats" required min="1" placeholder="Contoh: 180">
                </div>
                
                <div class="form-group">
                    <label>Harga Tiket (Rp)</label>
                    <input type="number" name="price" required min="0" step="1000" placeholder="Contoh: 500000">
                </div>
                <button type="submit" name="add" class="btn btn-primary">
                    Tambah Penerbangan
                </button>
            </form>
            
            <div class="back-link">
                <a href="dashboard.php">← Kembali</a>
            </div>
        </div>
    </div>
</body>
</html>