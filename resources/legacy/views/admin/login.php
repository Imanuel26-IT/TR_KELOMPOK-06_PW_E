<?php
include '../config/koneksi.php';

// Jika admin sudah login, langsung lempar ke dashboard admin
if (isset($_SESSION['admin'])) {
    header("Location: index.php");
    exit;
}

$pesan_error = "";

if (isset($_POST['login'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password'];

    // Cek data admin di database
    $query = mysqli_query($conn, "SELECT * FROM admin WHERE username='$username'");
    
    if (mysqli_num_rows($query) > 0) {
        $row = mysqli_fetch_assoc($query);
        // Cek kecocokan password (mendukung teks biasa atau hash)
        if ($password === $row['password'] || password_verify($password, $row['password'])) {
            $_SESSION['admin'] = $row['username'];
            $_SESSION['admin_nama'] = $row['nama_lengkap'];
            header("Location: index.php");
            exit;
        } else {
            $pesan_error = "Password salah!";
        }
    } else {
        $pesan_error = "Username admin tidak ditemukan!";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - Toko Parfum</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-4">
                <div class="card shadow-sm border-0 rounded-3">
                    <div class="card-body p-4 text-center">
                        <h4 class="fw-bold mb-3">Login Admin Toko</h4>
                        <p class="text-muted small mb-4">Silakan login untuk mengelola produk & stok</p>

                        <?php if ($pesan_error != ""): ?>
                            <div class="alert alert-danger py-2 small"><?php echo $pesan_error; ?></div>
                        <?php endif; ?>

                        <form method="POST">
                            <div class="mb-3 text-start">
                                <label class="form-label small text-muted">Username</label>
                                <input type="text" name="username" class="form-control" placeholder="Contoh: admintp" required>
                            </div>
                            <div class="mb-3 text-start">
                                <label class="form-label small text-muted">Password</label>
                                <input type="password" name="password" class="form-control" placeholder="Masukkan password" required>
                            </div>
                            <button type="submit" name="login" class="btn btn-dark w-100 py-2 fw-semibold">Masuk ke Panel</button>
                        </form>
                        
                        <div class="mt-4 pt-3 border-top">
                            <a href="../index.php" class="text-decoration-none small text-secondary">← Kembali ke Halaman Toko</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

<script>
// Fitur Tampilkan/Sembunyikan Password dengan Teks
document.addEventListener("DOMContentLoaded", function() {
    const inputPassword = document.querySelector('input[name="password"]');
    
    if (inputPassword) {
        const wrapper = document.createElement('div');
        wrapper.style.position = 'relative';
        
        inputPassword.parentNode.insertBefore(wrapper, inputPassword);
        wrapper.appendChild(inputPassword);

        const toggleBtn = document.createElement('span');
        toggleBtn.innerHTML = 'Tampilkan';
        toggleBtn.style.cssText = 'position: absolute; right: 15px; top: 50%; transform: translateY(-50%); cursor: pointer; color: #6c757d; font-size: 0.85rem; font-weight: 600; user-select: none;';
        wrapper.appendChild(toggleBtn);

        // Logika saat teks diklik
        toggleBtn.addEventListener('click', function() {
            const isPassword = inputPassword.type === 'password';
            
            inputPassword.type = isPassword ? 'text' : 'password';
            
            toggleBtn.innerHTML = isPassword ? 'Sembunyikan' : 'Tampilkan';
            toggleBtn.style.color = isPassword ? '#212529' : '#6c757d'; 
        });
    }
});
</script>
</body>
</html>
