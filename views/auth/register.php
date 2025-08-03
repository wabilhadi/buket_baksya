<?php include __DIR__ . '/../templates/header.php'; ?>

<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card shadow">
            <div class="card-header bg-dark text-white"><h4><i class="bi bi-person-plus-fill"></i> Buat Akun Baru</h4></div>
            <div class="card-body p-4">
                <?php if ($message): ?><div class="alert alert-success"><?= $message ?></div><?php endif; ?>
                <?php if ($error): ?><div class="alert alert-danger"><?= $error ?></div><?php endif; ?>
                
                <?php if (!$message): ?>
                <form method="post" action="register.php">
                    <div class="mb-3"><label class="form-label">Nama Lengkap</label><input type="text" name="nama" class="form-control" required></div>
                    <div class="mb-3"><label class="form-label">Email</label><input type="email" name="email" class="form-control" required></div>
                    <div class="mb-3"><label class="form-label">Password</label><input type="password" name="password" class="form-control" required></div>
                    <div class="d-grid"><button type="submit" class="btn btn-primary">Daftar</button></div>
                </form>
                <?php endif; ?>
            </div>
            <div class="card-footer text-center"><p class="mb-0">Sudah punya akun? <a href="login.php">Login di sini</a></p></div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../templates/footer.php'; ?>