<div class="container login-wrap">
    <h2>🔐 Login</h2>

    <?php if ($error): ?>
        <p class="error-msg">Login gagal! Username atau password salah.</p>
    <?php endif; ?>

    <form method="post" action="<?= $baseUrl ?>/login" class="form">
        <label>Username</label>
        <input type="text" name="username" placeholder="Username" required autocomplete="username">

        <label>Password</label>
        <input type="password" name="password" placeholder="Password" required autocomplete="current-password">

        <button class="btn" type="submit">Login</button>
    </form>

    <p><small>Demo: admin / 123</small></p>
</div>
