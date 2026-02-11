<div class="container d-flex justify-content-center align-items-center"
     style="min-height:70vh;">

    <div class="card shadow-lg border-0 p-4"
         style="max-width:420px; width:100%; border-radius:16px;">

        <h3 class="text-center fw-bold mb-3">
            Iniciar sesión
        </h3>

        <p class="text-center text-muted mb-4">
            Accede a tu cuenta KARMA FIT
        </p>

        <!-- ERROR LOGIN -->
        <?php if (isset($_SESSION['login_error'])): ?>
            <div class="alert alert-danger text-center">
                <?= $_SESSION['login_error'] ?>
            </div>
            <?php unset($_SESSION['login_error']); ?>
        <?php endif; ?>

        <form method="POST"
              action="<?= BASE_URL ?>index.php?controller=usuario&action=auth">

            <div class="mb-3">
                <label>Email</label>
                <input type="email" name="email" class="form-control" required>
            </div>

            <div class="mb-3">
                <label>Contraseña</label>
                <input type="password" name="password" class="form-control" required>
            </div>

            <button type="submit" class="btn btn-warning w-100">
                Entrar
            </button>
        </form>


        <hr class="my-4">

        <p class="text-center mb-0">
            ¿No tienes cuenta?
            <a href="<?= BASE_URL ?>index.php?controller=usuario&action=register"
               class="fw-semibold text-decoration-none">
                Regístrate
            </a>
        </p>

    </div>

</div>
