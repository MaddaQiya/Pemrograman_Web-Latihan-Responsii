<?php
require_once 'config.php';

// Cek apakah ada pesan sukses
$success = isset($_GET['success']) ? $_GET['success'] : '';

// Ambil semua penerbangan
$flights_query = "SELECT * FROM flights WHERE status = 'scheduled' ORDER BY departure_time ASC";
$flights_result = mysqli_query($conn, $flights_query);

// Jika user sudah login, ambil booking mereka
$bookings_result = null;
if (isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];
    $bookings_query = "SELECT b.*, f.flight_code, f.departure_city, f.arrival_city 
                       FROM bookings b 
                       JOIN flights f ON b.flight_id = f.id 
                       WHERE b.user_id = $user_id 
                       ORDER BY b.booking_date DESC";
    $bookings_result = mysqli_query($conn, $bookings_query);
}

// Handle delete flight (admin only)
if (isset($_GET['delete']) && isset($_SESSION['role']) && $_SESSION['role'] == 'admin') {
    $flight_id = intval($_GET['delete']);
    mysqli_query($conn, "DELETE FROM flights WHERE id = $flight_id");
    header('Location: dashboard.php?success=delete');
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Airline Booking System</title>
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
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        
        .navbar h1 {
            font-size: 20px;
        }
        
        .navbar-right {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
        .user-info {
            font-size: 14px;
        }
        
        .btn {
            padding: 8px 20px;
            border-radius: 5px;
            text-decoration: none;
            font-size: 14px;
            cursor: pointer;
            border: none;
            transition: all 0.3s;
        }
        
        .btn-logout {
            background: white;
            color: #667eea;
        }
        
        .btn-logout:hover {
            background: #f0f0f0;
        }
        
        .btn-login {
            background: white;
            color: #667eea;
        }
        
        .btn-primary {
            background: #28a745;
            color: white;
        }
        
        .btn-primary:hover {
            background: #218838;
        }
        
        .btn-warning {
            background: #ffc107;
            color: #333;
        }
        
        .btn-warning:hover {
            background: #e0a800;
        }
        
        .btn-danger {
            background: #dc3545;
            color: white;
        }
        
        .btn-danger:hover {
            background: #c82333;
        }
        
        .btn-info {
            background: #667eea;
            color: white;
        }
        
        .container {
            max-width: 1200px;
            margin: 30px auto;
            padding: 0 20px;
        }
        
        .alert {
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        
        .alert-success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        
        .section {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            margin-bottom: 30px;
        }
        
        .section h2 {
            color: #333;
            margin-bottom: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .flight-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 20px;
        }
        
        .flight-card {
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 20px;
            transition: transform 0.3s, box-shadow 0.3s;
        }
        
        .flight-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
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
            margin: 5px 0;
        }
        
        .flight-route {
            color: #333;
            font-weight: bold;
        }
        
        .flight-price {
            font-size: 16px;
            color: #28a745;
            font-weight: bold;
            margin-top: 10px;
        }
        
        .flight-actions {
            margin-top: 15px;
            display: flex;
            gap: 10px;
        }
        
        .status-badge {
            display: inline-block;
            padding: 4px 10px;
            border-radius: 12px;
            font-size: 12px;
            font-weight: bold;
        }
        
        .status-scheduled {
            background: #d1ecf1;
            color: #0c5460;
        }
        
        .status-confirmed {
            background: #d4edda;
            color: #155724;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        
        th, td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        
        th {
            background: #667eea;
            color: white;
            font-weight: 600;
        }
        
        tr:hover {
            background: #f8f9fa;
        }
        
        .no-data {
            text-align: center;
            color: #666;
            padding: 20px;
            font-style: italic;
        }
    </style>
    <script>
        function confirmDelete(flightCode) {
            return confirm('Yakin ingin menghapus penerbangan ' + flightCode + '?');
        }
    </script>
</head>
<body>
    <div class="navbar">
        <h1>Airline Booking System</h1>
        <div class="navbar-right">
            <?php if (isset($_SESSION['user_id'])): ?>
                <span class="user-info">
                    Selamat datang, <?php echo $_SESSION['nama_lengkap']; ?> 
                    (<?php echo ucfirst($_SESSION['role']); ?>)
                </span>
                <a href="logout.php" class="btn btn-logout">Logout</a>
            <?php else: ?>
                <a href="index.php" class="btn btn-login">Login</a>
            <?php endif; ?>
        </div>
    </div>
    
    <div class="container">
        <?php if ($success == 'booking'): ?>
            <div class="alert alert-success">Pemesanan berhasil!</div>
        <?php elseif ($success == 'delete'): ?>
            <div class="alert alert-success">Penerbangan berhasil dihapus!</div>
        <?php elseif ($success == 'add'): ?>
            <div class="alert alert-success">Penerbangan berhasil ditambahkan!</div>
        <?php elseif ($success == 'edit'): ?>
            <div class="alert alert-success">Penerbangan berhasil diubah!</div>
        <?php endif; ?>
        
        <!-- Section untuk Admin atau User -->
        <?php if (isset($_SESSION['role']) && $_SESSION['role'] == 'admin'): ?>
            <!-- Admin View -->
            <div class="section">
                <h2>
                    Manajemen Penerbangan
                    <a href="add_flight.php" class="btn btn-primary">+ Tambah Penerbangan</a>
                </h2>
                
                <div class="flight-grid">
                    <?php while ($flight = mysqli_fetch_assoc($flights_result)): ?>
                        <div class="flight-card">
                            <div class="flight-code"><?php echo $flight['flight_code']; ?> - <?php echo $flight['airline_name']; ?></div>
                            <div class="flight-info flight-route">
                                Rute: <?php echo $flight['departure_city']; ?> → <?php echo $flight['arrival_city']; ?>
                            </div>
                            <div class="flight-info">
                                Waktu: <?php echo date('d/m/Y H:i', strtotime($flight['departure_time'])); ?>
                            </div>
                            <div class="flight-info">
                                Kursi: <?php echo $flight['available_seats']; ?>/<?php echo $flight['total_seats']; ?> tersedia
                            </div>
                            <div class="flight-price">Harga: Rp <?php echo number_format($flight['price'], 0, ',', '.'); ?></div>
                            <div class="flight-info">
                                Status: <span class="status-badge status-scheduled"><?php echo ucfirst($flight['status']); ?></span>
                            </div>
                            <div class="flight-actions">
                                <a href="edit_flight.php?id=<?php echo $flight['id']; ?>" class="btn btn-warning">Edit</a>
                                <a href="?delete=<?php echo $flight['id']; ?>" class="btn btn-danger" 
                                   onclick="return confirmDelete('<?php echo $flight['flight_code']; ?>')">Hapus</a>
                            </div>
                        </div>
                    <?php endwhile; ?>
                </div>
            </div>
            
            <!-- Semua Pemesanan -->
            <div class="section">
                <h2>Semua Pemesanan</h2>
                <?php
                $all_bookings = mysqli_query($conn, "SELECT b.*, f.flight_code, u.nama_lengkap AS pemesan 
                                                      FROM bookings b 
                                                      JOIN flights f ON b.flight_id = f.id 
                                                      JOIN users u ON b.user_id = u.id
                                                      ORDER BY b.booking_date DESC");
                ?>
                <table>
                    <thead>
                        <tr>
                            <th>Kode Booking</th>
                            <th>Penerbangan</th>
                            <th>Nama Pemesan</th>
                            <th>Nama Penumpang</th>
                            <th>Harga</th>
                            <th>Status</th>
                            <th>Tanggal</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (mysqli_num_rows($all_bookings) > 0): ?>
                            <?php while ($booking = mysqli_fetch_assoc($all_bookings)): ?>
                                <tr>
                                    <td><?php echo $booking['booking_code']; ?></td>
                                    <td><?php echo $booking['flight_code']; ?></td>
                                    <td><?php echo $booking['pemesan']; ?></td>
                                    <td><?php echo $booking['passenger_name']; ?></td>
                                    <td>Rp <?php echo number_format($booking['price'], 0, ',', '.'); ?></td>
                                    <td><span class="status-badge status-confirmed"><?php echo ucfirst($booking['status']); ?></span></td>
                                    <td><?php echo date('d/m/Y H:i', strtotime($booking['booking_date'])); ?></td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr><td colspan="7" class="no-data">Belum ada pemesanan</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
            
        <?php else: ?>
            <!-- Regular User View -->
            <div class="section">
                <h2>Pesan Tiket Pesawat</h2>
                
                <div class="flight-grid">
                    <?php 
                    mysqli_data_seek($flights_result, 0);
                    while ($flight = mysqli_fetch_assoc($flights_result)): 
                    ?>
                        <div class="flight-card">
                            <div class="flight-code"><?php echo $flight['flight_code']; ?> - <?php echo $flight['airline_name']; ?></div>
                            <div class="flight-info flight-route">
                                Rute: <?php echo $flight['departure_city']; ?> → <?php echo $flight['arrival_city']; ?>
                            </div>
                            <div class="flight-info">
                                Keberangkatan: <?php echo date('d/m/Y H:i', strtotime($flight['departure_time'])); ?>
                            </div>
                            <div class="flight-info">
                                Kedatangan: <?php echo date('d/m/Y H:i', strtotime($flight['arrival_time'])); ?>
                            </div>
                            <div class="flight-info">
                                Kursi Tersedia: <?php echo $flight['available_seats']; ?>
                            </div>
                            <div class="flight-price">Harga: Rp <?php echo number_format($flight['price'], 0, ',', '.'); ?></div>
                            <div class="flight-actions">
                                <?php if (isset($_SESSION['user_id'])): ?>
                                    <a href="book_ticket.php?flight_id=<?php echo $flight['id']; ?>" class="btn btn-info">Pesan Tiket</a>
                                <?php else: ?>
                                    <a href="index.php" class="btn btn-info">Login untuk Pesan</a>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endwhile; ?>
                </div>
            </div>
            
            <?php if (isset($_SESSION['user_id'])): ?>
            <!-- Pemesanan Saya -->
            <div class="section">
                <h2>Pemesanan Saya</h2>
                <?php if ($bookings_result && mysqli_num_rows($bookings_result) > 0): ?>
                <table>
                    <thead>
                        <tr>
                            <th>Kode Booking</th>
                            <th>Penerbangan</th>
                            <th>Rute</th>
                            <th>Nama Penumpang</th>
                            <th>Harga</th>
                            <th>Status</th>
                            <th>Tanggal</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($booking = mysqli_fetch_assoc($bookings_result)): ?>
                            <tr>
                                <td><?php echo $booking['booking_code']; ?></td>
                                <td><?php echo $booking['flight_code']; ?></td>
                                <td><?php echo $booking['departure_city']; ?> → <?php echo $booking['arrival_city']; ?></td>
                                <td><?php echo $booking['passenger_name']; ?></td>
                                <td>Rp <?php echo number_format($booking['price'], 0, ',', '.'); ?></td>
                                <td><span class="status-badge status-confirmed"><?php echo ucfirst($booking['status']); ?></span></td>
                                <td><?php echo date('d/m/Y H:i', strtotime($booking['booking_date'])); ?></td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
                <?php else: ?>
                <div class="no-data">Anda belum melakukan pemesanan apapun</div>
                <?php endif; ?>
            </div>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</body>
</html>