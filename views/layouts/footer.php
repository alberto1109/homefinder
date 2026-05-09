</main> <footer class="bg-dark text-white-50 py-5">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-6 text-center text-md-start">
                <h5 class="text-white fw-bold mb-1">HOMEFINDER</h5>
                <p class="small mb-0">© <?php echo date('Y'); ?> - <?php echo $lang['footer_texto'] ?? 'Tu portal inmobiliario premium.'; ?></p>
            </div>
            <div class="col-md-6 text-center text-md-end mt-4 mt-md-0">
                
                <div class="dropdown d-inline-block me-3">
                    <button class="btn btn-outline-light btn-sm dropdown-toggle" data-bs-toggle="dropdown">
                        <i class="fas fa-globe me-1"></i> <?php echo strtoupper($idiomaActual); ?>
                    </button>
                    <ul class="dropdown-menu shadow">
                        <li><a class="dropdown-item" href="<?php echo urlIdioma('es'); ?>">Español</a></li>
                        <li><a class="dropdown-item" href="<?php echo urlIdioma('en'); ?>">English</a></li>
                        <li><a class="dropdown-item" href="<?php echo urlIdioma('de'); ?>">Deutsch</a></li>
                        <li><a class="dropdown-item" href="<?php echo urlIdioma('pt'); ?>">Português</a></li>
                        <li><a class="dropdown-item" href="<?php echo urlIdioma('fr'); ?>">Français</a></li>
                        <li><a class="dropdown-item" href="<?php echo urlIdioma('it'); ?>">Italiano</a></li>
                    </ul>
                </div>

                <div class="d-inline-flex gap-3 fs-5 align-middle">
                    <a href="#" class="text-white-50"><i class="fab fa-facebook"></i></a>
                    <a href="#" class="text-white-50"><i class="fab fa-instagram"></i></a>
                    <a href="#" class="text-white-50"><i class="fab fa-linkedin"></i></a>
                </div>
            </div>
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>