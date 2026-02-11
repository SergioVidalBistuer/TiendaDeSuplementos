<section class="container py-5 text-center">

    <div class="card shadow-lg border-0 mx-auto" style="max-width:600px;">
        <div class="card-body p-5">

            <div class="mb-4">
                <svg xmlns="http://www.w3.org/2000/svg"
                     width="64" height="64"
                     fill="#C9A24D"
                     class="bi bi-check-circle-fill"
                     viewBox="0 0 16 16">
                    <path d="M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0zM6.97 11.03a.75.75 0 0 0 1.08 0l3.992-3.992a.75.75 0 1 0-1.06-1.06L7.5 9.439 5.53 7.47a.75.75 0 1 0-1.06 1.06l2.5 2.5z"/>
                </svg>
            </div>

            <h2 class="fw-bold mb-3">
                ¡Pedido realizado con éxito!
            </h2>

            <p class="text-muted mb-4">
                Gracias por tu compra. Hemos recibido tu pedido correctamente
                y lo estamos preparando.
            </p>

            <div class="d-grid gap-3">
                <a href="<?= BASE_URL ?>index.php?controller=pedido&action=factura&id=<?= (int)$_GET['id'] ?>"
                   class="btn btn-warning btn-lg">
                    Descargar factura (PDF)
                </a>

                <a href="<?= BASE_URL ?>"
                   class="btn btn-outline-dark">
                    Volver a la tienda
                </a>
            </div>

        </div>
    </div>

</section>
