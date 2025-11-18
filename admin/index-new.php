<?php 
$name = htmlspecialchars($_GET['username'] ?? 'Admin', ENT_QUOTES, 'UTF-8');
$qs = isset($_GET['username']) ? ('?username=' . urlencode($_GET['username'])) : '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Rezky Eticketing</title>
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="../assets/css/admin-style.css">
</head>
<body>
    <!-- Header -->
    <header class="admin-header">
        <div class="container">
            <div class="header-content">
                <a href="index.php" class="logo">
                    <i class="fas fa-ticket-alt"></i> Rezky Eticketing
                </a>
                <div class="user-menu">
                    <div class="user-info">
                        <i class="fas fa-user-circle"></i>
                        <span><?php echo $name; ?></span>
                    </div>
                    <a href="../login.php" class="btn btn-sm" style="background: rgba(255,255,255,0.2); color: white;">
                        <i class="fas fa-sign-out-alt"></i> Keluar
                    </a>
                </div>
            </div>
        </div>
    </header>

    <div class="admin-layout">
        <!-- Sidebar -->
        <aside class="sidebar">
            <nav>
                <ul class="nav-menu">
                    <li class="nav-item">
                        <a href="index.php<?php echo $qs; ?>" class="nav-link active">
                            <i class="fas fa-tachometer-alt"></i>
                            <span>Dashboard</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="orders.php<?php echo $qs; ?>" class="nav-link">
                            <i class="fas fa-clipboard-check"></i>
                            <span>Validasi Pesanan</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="#" class="nav-link">
                            <i class="fas fa-users"></i>
                            <span>Kelola Pengguna</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="#" class="nav-link">
                            <i class="fas fa-ticket-alt"></i>
                            <span>Kelola Tiket</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="#" class="nav-link">
                            <i class="fas fa-chart-bar"></i>
                            <span>Laporan</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="#" class="nav-link">
                            <i class="fas fa-cog"></i>
                            <span>Pengaturan</span>
                        </a>
                    </li>
                </ul>
            </nav>
        </aside>

        <!-- Main Content -->
        <main class="main-content">
            <h1>Dashboard Admin</h1>
            
            <!-- Stats Cards -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon primary">
                        <i class="fas fa-shopping-cart"></i>
                    </div>
                    <div class="stat-info">
                        <h3>Total Pesanan</h3>
                        <p>1,234</p>
                    </div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon warning">
                        <i class="fas fa-clock"></i>
                    </div>
                    <div class="stat-info">
                        <h3>Menunggu Validasi</h3>
                        <p>24</p>
                    </div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon success">
                        <i class="fas fa-users"></i>
                    </div>
                    <div class="stat-info">
                        <h3>Total Pengguna</h3>
                        <p>589</p>
                    </div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon danger">
                        <i class="fas fa-ticket-alt"></i>
                    </div>
                    <div class="stat-info">
                        <h3>Total Tiket Terjual</h3>
                        <p>3,456</p>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="card">
                <div class="card-header">
                    <h2 class="card-title">Aksi Cepat</h2>
                </div>
                <div class="card-body">
                    <div class="dashboard-menu">
                        <a href="orders.php<?php echo $qs; ?>" class="menu-item">
                            <i class="fas fa-clipboard-check"></i>
                            <h3>Validasi Pesanan</h3>
                        </a>
                        <a href="#" class="menu-item">
                            <i class="fas fa-user-plus"></i>
                            <h3>Tambah Pengguna</h3>
                        </a>
                        <a href="#" class="menu-item">
                            <i class="fas fa-plus-circle"></i>
                            <h3>Tambah Tiket</h3>
                        </a>
                        <a href="#" class="menu-item">
                            <i class="fas fa-file-export"></i>
                            <h3>Ekspor Laporan</h3>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Recent Orders -->
            <div class="card">
                <div class="card-header">
                    <h2 class="card-title">Pesanan Terbaru</h2>
                    <a href="orders.php<?php echo $qs; ?>" class="btn btn-primary btn-sm">
                        <i class="fas fa-eye"></i> Lihat Semua
                    </a>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>ID Pesanan</th>
                                    <th>Nama</th>
                                    <th>Tanggal</th>
                                    <th>Jumlah</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>#ORD-001</td>
                                    <td>John Doe</td>
                                    <td>18 Nov 2023</td>
                                    <td>2 Tiket</td>
                                    <td><span class="badge" style="background: #e3f2fd; color: #1976d2; padding: 4px 8px; border-radius: 12px; font-size: 0.75rem;">Menunggu</span></td>
                                    <td>
                                        <a href="#" class="btn btn-sm" style="background: #e3f2fd; color: #1976d2;">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                    </td>
                                </tr>
                                <!-- More rows can be added here -->
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <!-- Footer -->
    <footer style="background: #f8f9fa; padding: 1.5rem 0; margin-top: 2rem; border-top: 1px solid #eee;">
        <div class="container" style="text-align: center; color: #6c757d; font-size: 0.875rem;">
            <p>&copy; <?php echo date('Y'); ?> Rezky Eticketing. All rights reserved.</p>
        </div>
    </footer>

    <!-- Scripts -->
    <script>
        // Simple script for active menu item
        document.addEventListener('DOMContentLoaded', function() {
            // Get current page URL
            const currentLocation = window.location.pathname.split('/').pop();
            
            // Get all menu items
            const menuItems = document.querySelectorAll('.nav-link');
            
            // Loop through menu items
            menuItems.forEach(item => {
                // Get the href attribute of the menu item
                const href = item.getAttribute('href').split('?')[0];
                
                // Check if the current page matches the menu item href
                if (href === currentLocation || 
                    (currentLocation === '' && href === 'index.php')) {
                    item.classList.add('active');
                } else {
                    item.classList.remove('active');
                }
            });
        });
    </script>
</body>
</html>
