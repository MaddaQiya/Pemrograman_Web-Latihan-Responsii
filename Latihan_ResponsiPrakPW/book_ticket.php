<?php
require_once 'config.php';

// Cek apakah user sudah login
if (!isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit();
}

// Cek apakah ada flight_id
if (!isset($_GET['flight_id'])) {
    header('Location: dashboard.php');
    exit();
}

$flight_id = intval($_GET['flight_id']);
$user_id = $_SESSION['user_id'];

// Ambil data penerbangan
$flight_query = "SELECT * FROM flights WHERE id = $flight_id AND status = 'scheduled'";
$flight_result = mysqli_query($conn, $flight_query);

if (mysqli_num_rows($flight_result) == 0) {
    header('Location: dashboard.php');
    exit();
}

$flight = mysqli_fetch_assoc($flight_result);
$error = '';

// Proses booking
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['book'])) {
    $passenger_name = escape($_POST['passenger_name']);
    $id_number = escape($_POST['id_number']);
    
    // Cek kursi masih tersedia
    if ($flight['available_seats'] <= 0) {
        $error = 'Maaf, kursi sudah penuh!';
    } else {
        // Generate booking code
        $booking_code = 'BK' . date('Ymd') . 'H' . date('His') . $user_id;
        
        // Insert booking
        $insert_query = "INSERT INTO bookings (booking_code, user_id, flight_id, passenger_name, id_number, price, status) 
                         VALUES ('$booking_code', $user_id, $flight_id, '$passenger_name', '$id_number', {$flight['price']}, 'confirmed')";
        
        if (mysqli_query($conn, $insert_query)) {
            // Update available seats
            $new_seats = $flight['available_seats'] - 1;
            mysqli_query($conn, "UPDATE flights SET available_seats = $new_seats WHERE id = $flight_id");
            
            header('Location: dashboard.php?success=booking');
            exit();
        } else {
            $error = 'Terjadi kesalahan saat pemesanan!';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesan Tiket - Airline Booking System</title>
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
        }
        
        .navbar h1 {
            font-size: 20px;
        }
        
        .container {
            max-width: 700px;
            margin: 30px auto;
            padding: 0 20px;
        }
        
        .back-link {
            display: inline-block;
            color: #667eea;
            text-decoration: none;
            margin-bottom: 20px;
            font-size: 14px;
        }
        
        .back-link:hover {
            text-decoration: underline;
        }
        
        .booking-container {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        
        h2 {
            color: #333;
            margin-bottom: 20px;
        }
        
        .flight-details {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 30px;
            border-left: 4px solid #667eea;
        }
        
        .flight-code {
            font-size: 18px;
            font-weight: bold;
            color: #667eea;
            margin-bottom: 10px;
        }
        
        .flight-info {
            font-size: 14px;
            color: #666;
            margin: 8px 0;
        }
        
        .flight-info strong {
            color: #333;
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
        
        input[type="text"] {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 14px;
            transition: border-color 0.3s;
        }
        
        input:focus {
            outline: none;
            border-color: #667eea;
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
    </style>
</head>
<body>
    <div class="navbar">
        <h1>Airline Booking System</h1>
    </div>
    
    <div class="container">
        <a href="dashboard.php" class="back-link">← Kembali ke Dashboard</a>
        
        <div class="booking-container">
            <h2>Pesan Tiket Pesawat</h2>
            
            <?php if ($error): ?>
                <div class="error"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <div class="flight-details">
                <div class="flight-code"><?php echo $flight['flight_code']; ?> - <?php echo $flight['airline_name']; ?></div>
                <div class="flight-info">
                    <strong>Rute:</strong> <?php echo $flight['departure_city']; ?> → <?php echo $flight['arrival_city']; ?>
                </div>
                <div class="flight-info">
                    <strong>Keberangkatan:</strong> <?php echo date('d/m/Y H:i', strtotime($flight['departure_time'])); ?>
                </div>
                <div class="flight-info">
                    <strong>Kedatangan:</strong> <?php echo date('d/m/Y H:i', strtotime($flight['arrival_time'])); ?>
                </div>
                <div class="flight-info">
                    <strong>Kursi Tersedia:</strong> <?php echo $flight['available_seats']; ?>
                </div>
                <div class="flight-info">
                    <strong>Harga:</strong> <span style="color: #28a745; font-weight: bold; font-size: 16px;">
                        Rp <?php echo number_format($flight['price'], 0, ',', '.'); ?>
                    </span>
                </div>
            </div>
            
            <form method="POST" action="">
                <div class="form-group">
                    <label>Nama Penumpang</label>
                    <input type="text" name="passenger_name" required 
                           placeholder="Masukkan nama sesuai KTP/Passport">
                </div>
                
                <div class="form-group">
                    <label>Nomor ID (KTP/Passport)</label>
                    <input type="text" name="id_number" required 
                           placeholder="Masukkan nomor identitas">
                </div>
                
                <button type="submit" name="book" class="btn btn-primary">
                    Konfirmasi Pemesanan
                </button>
            </form>
            
            <div style="text-align: center; margin-top: 20px;">
                <a href="dashboard.php" class="back-link">← Kembali ke Dashboard</a>
            </div>
        </div>
    </div>
</body>
</html>