</main>

<!-- ── Footer ── -->
<footer
    style="text-align:center;padding:20px;color:#9e9e9e;font-size:.8rem;margin-top:32px;border-top:1px solid #e0e0e0">
    <?= APP_NAME ?> &copy;
    <?= date('Y') ?> – Cementos Tequendama S.A.S.
</footer>

<!-- Materialize JS -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/js/materialize.min.js"></script>
<!-- Leaflet JS -->
<?php if (!empty($needsLeaflet)): ?>
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<?php endif; ?>
<!-- App JS -->
<script src="<?= APP_URL ?>/assets/js/app.js"></script>
<!-- Inline page JS -->
<?php if (!empty($pageScript)): ?>
    <script><?= $pageScript ?></script>
<?php endif; ?>
</body>

</html>