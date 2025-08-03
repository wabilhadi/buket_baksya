<?php include __DIR__ . '/../templates/header.php'; ?>

<div class="row justify-content-center">
    <div class="col-md-5">
        <div class="card shadow">
            <div class="card-header bg-dark text-white"><h4><i class="bi bi-box-arrow-in-right"></i> Login</h4></div>
            <div class="card-body p-4">
                
                <?php if (isset($_SESSION['pesan_redirect'])): ?>
                    <div class="alert alert-info">
                        <?= $_SESSION['pesan_redirect'] ?>
                    </div>
                    <?php unset($_SESSION['pesan_redirect']); ?>
                <?php endif; ?>

                <?php if (!empty($error)): ?>
                    <div class="alert alert-danger"><?= $error ?></div>
                <?php endif; ?>
                
                <form method="post" action="login.php">
                    <div class="mb-3"><label class="form-label">Email</label><input type="email" name="email" class="form-control" required></div>
                    <div class="mb-3"><label class="form-label">Password</label><input type="password" name="password" class="form-control" required></div>
                    <div class="d-grid"><button type="submit" class="btn btn-primary">Login</button></div>
                </form>
            </div>
            <div class="card-footer text-center"><p class="mb-0">Belum punya akun? <a href="register.php">Daftar sekarang</a></p></div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../templates/footer.php'; ?>