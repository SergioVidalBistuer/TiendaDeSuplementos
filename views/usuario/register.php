<section class="container d-flex justify-content-center align-items-center" style="min-height:75vh">

    <div class="col-12 col-md-7 col-lg-5">
        <div class="card shadow-lg border-0 rounded-4">
            <div class="card-body p-4">

                <h3 class="text-center fw-bold mb-4">
                    Crear cuenta
                </h3>

                <form method="POST"
                      action="<?= BASE_URL ?>index.php?controller=usuario&action=save">

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nombre</label>
                        <input type="text"
                               name="nombre"
                               class="form-control"
                               required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Apellidos</label>
                        <input type="text"
                               name="apellidos"
                               class="form-control"
                               required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Email</label>
                        <input type="email"
                               name="email"
                               class="form-control"
                               required>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-semibold">Contraseña</label>
                        <input type="password"
                               name="password"
                               class="form-control"
                               required>
                    </div>

                    <button type="submit"
                            class="btn btn-warning w-100 fw-bold">
                        Registrarse
                    </button>

                </form>

                <p class="text-center mt-4 mb-0">
                    ¿Ya tienes cuenta?
                    <a href="<?= BASE_URL ?>index.php?controller=usuario&action=login"
                       class="text-decoration-none fw-semibold">
                        Inicia sesión
                    </a>
                </p>

            </div>
        </div>
    </div>

</section>
