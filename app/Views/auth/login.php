<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Login - Manajemen Barang</title>

    <link rel="stylesheet"
          href="<?= base_url('assets/adminlte/bootstrap-icons/font/bootstrap-icons.min.css') ?>">

    <link rel="stylesheet"
          href="<?= base_url('assets/adminlte/css/adminlte.min.css') ?>">

    <style>
        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #0d6efd, #173b70);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .login-box {
            width: 100%;
            max-width: 420px;
        }

        .login-card {
            border: none;
            border-radius: 18px;
            overflow: hidden;
            box-shadow: 0 15px 45px rgba(0, 0, 0, .2);
        }

        .login-header {
            background: #fff;
            text-align: center;
            padding: 30px 25px 10px;
        }

        .login-icon {
            width: 75px;
            height: 75px;
            border-radius: 20px;
            background: #e8f1ff;
            color: #0d6efd;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 35px;
            margin: auto auto 15px;
        }

        .login-body {
            padding: 25px 30px 30px;
        }

        .form-control {
            min-height: 45px;
        }

        .input-group-text {
            background: #f8f9fa;
        }

        .btn-login {
            min-height: 45px;
            font-weight: 600;
            border-radius: 8px;
        }

        @media (max-width: 480px) {
            .login-body {
                padding: 20px;
            }
        }
    </style>
</head>

<body>

<div class="login-box">

    <div class="card login-card">

        <div class="login-header">

            <div class="login-icon">
                <i class="bi bi-box-seam"></i>
            </div>

            <h3 class="fw-bold mb-1">Manajemen Barang</h3>

            <p class="text-secondary mb-0">
                Silakan login untuk melanjutkan
            </p>

        </div>


        <div class="login-body">

            <?php if (session()->getFlashdata('error')) : ?>
                <div class="alert alert-danger">
                    <i class="bi bi-exclamation-circle me-2"></i>
                    <?= esc(session()->getFlashdata('error')) ?>
                </div>
            <?php endif; ?>

            <?php if (session()->getFlashdata('success')) : ?>
                <div class="alert alert-success">
                    <i class="bi bi-check-circle me-2"></i>
                    <?= esc(session()->getFlashdata('success')) ?>
                </div>
            <?php endif; ?>


            <form action="<?= base_url('login') ?>" method="post">

                <?= csrf_field() ?>

                <div class="mb-3">

                    <label class="form-label fw-semibold">
                        Username
                    </label>

                    <div class="input-group">

                        <span class="input-group-text">
                            <i class="bi bi-person"></i>
                        </span>

                        <input type="text"
                               name="username"
                               class="form-control"
                               placeholder="Masukkan username"
                               value="<?= esc(old('username') ?? '') ?>"
                               autocomplete="username"
                               required
                               autofocus>

                    </div>

                </div>


                <div class="mb-4">

                    <label class="form-label fw-semibold">
                        Password
                    </label>

                    <div class="input-group">

                        <span class="input-group-text">
                            <i class="bi bi-lock"></i>
                        </span>

                        <input type="password"
                               name="password"
                               id="password"
                               class="form-control"
                               placeholder="Masukkan password"
                               autocomplete="current-password"
                               required>

                        <button type="button"
                                class="input-group-text"
                                onclick="lihatPassword()"
                                aria-label="Tampilkan password">

                            <i class="bi bi-eye" id="ikonPassword"></i>

                        </button>

                    </div>

                </div>


                <button type="submit"
                        class="btn btn-primary w-100 btn-login">

                    <i class="bi bi-box-arrow-in-right me-2"></i>
                    Login

                </button>

            </form>

        </div>

    </div>


    <div class="text-center text-white mt-3">

        <small>
            &copy; <?= date('Y') ?> Sistem Manajemen Barang
        </small>

    </div>

</div>


<script>
function lihatPassword() {

    const password = document.getElementById('password');
    const ikon = document.getElementById('ikonPassword');

    if (password.type === 'password') {
        password.type = 'text';
        ikon.classList.remove('bi-eye');
        ikon.classList.add('bi-eye-slash');
    } else {
        password.type = 'password';
        ikon.classList.remove('bi-eye-slash');
        ikon.classList.add('bi-eye');
    }

}
</script>

</body>
</html>
