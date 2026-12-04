<?php
declare(strict_types=1);

$basePath = $basePath ?? '../../';
?>
                </div>
                <!-- /.container-fluid -->
            </div>
            <!-- Final del contenido de la página -->

            <!-- Footer -->
            <footer class="sticky-footer bg-white">
                <div class="container my-auto">
                    <div class="copyright text-center my-auto">
                        <span>BookManager &copy; <?= date('Y') ?></span>
                    </div>
                </div>
            </footer>
        </div>
        <!-- Final del contenedor -->
    </div>

    <script src="<?= htmlspecialchars($basePath, ENT_QUOTES, 'UTF-8') ?>assets/vendor/jquery/jquery.min.js"></script>
    <script src="<?= htmlspecialchars($basePath, ENT_QUOTES, 'UTF-8') ?>assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="<?= htmlspecialchars($basePath, ENT_QUOTES, 'UTF-8') ?>assets/js/sb-admin-2.min.js"></script>
</body>
</html>