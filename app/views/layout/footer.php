</main>

<!-- ── Footer ── -->
<footer
    style="background:var(--bg-dark);color:#FFFFFF;text-align:center;padding:24px 48px;font-size:0.875rem;margin-top:48px;border-top:4px solid var(--primary-color);">
    <div
        style="max-width:1200px;margin:0 auto;display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:16px;">
        <div style="font-weight:700;letter-spacing:0.05em;display:flex;align-items:center;gap:8px;">
            <i class="material-icons-round" style="color:var(--primary-color);">domain</i>
            <?= APP_NAME ?> &copy; <?= date('Y') ?>
        </div>
        <div style="opacity:0.8;display:flex;align-items:center;gap:12px;">
            <a href="http://ec2-54-157-238-146.compute-1.amazonaws.com/" 
               style="color:#fff;text-decoration:none;display:flex;align-items:center;transition:opacity 0.2s" 
               onmouseover="this.style.opacity='0.7'" onmouseout="this.style.opacity='1'">
                <i class="material-icons-round" style="font-size:1.2rem;margin-right:4px;">arrow_back</i>
                Portal Polaris
            </a>
            <span style="opacity:0.5">|</span>
            <span>Cementos Tequendama S.A.S. - GAIA</span>
        </div>
    </div>
</footer>

<!-- ── Modal de Confirmación Estilizado ── -->
<div id="confirmModal" class="modal" style="max-width:400px;border-radius:12px;">
    <div class="modal-content" style="padding:32px;text-align:center;">
        <i class="material-icons-round"
            style="font-size:4rem;color:var(--primary-color);margin-bottom:16px;">help_outline</i>
        <h5 id="confirmModalTitle" style="font-weight:700;margin-top:0;">Confirmar acción</h5>
        <p id="confirmModalMessage" style="font-size:1.1rem;color:var(--text-light);"></p>
    </div>
    <div class="modal-footer"
        style="padding:0 32px 32px 32px;height:auto;display:flex;justify-content:center;gap:12px;background:none;border:none;">
        <a href="#!" class="modal-close btn-flat waves-effect"
            style="border:1px solid #ddd;border-radius:8px;font-weight:600;color:var(--text-dark);">CANCELAR</a>
        <button id="confirmBtn" class="btn waves-effect"
            style="border-radius:8px;font-weight:600;padding:0 24px;">ACEPTAR</button>
    </div>
</div>

<!-- Materialize JS -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/js/materialize.min.js"></script>
<!-- Awesomplete JS -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/awesomplete/1.1.5/awesomplete.min.js"></script>
<!-- Leaflet JS -->
<?php if (!empty($needsLeaflet)): ?>
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<?php endif; ?>
<!-- App JS -->
<script src="<?= APP_URL ?>assets/js/app.js?v=<?= time() ?>"></script>
<!-- Inline page JS -->
<?php if (!empty($pageScript)): ?>
    <script><?= $pageScript ?></script>
<?php endif; ?>
</body>

</html>
