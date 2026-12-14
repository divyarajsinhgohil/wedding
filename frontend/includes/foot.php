<div class="drawer-backdrop" data-close-overlays></div>

<!-- Design preview switcher: remove once a design option is chosen -->
<div class="theme-switch" role="group" aria-label="Design option">
    <span class="ts-label"><i class="fas fa-palette"></i> Design</span>
    <?php $n = 0; foreach (THEMES as $key => $label): $n++; ?>
        <a href="<?= e(theme_url($key)) ?>" class="ts-opt ts-<?= $key ?><?= THEME === $key ? ' active' : '' ?>"<?= THEME === $key ? ' aria-current="true"' : '' ?>>
            <b><?= $n ?></b><span><?= e($label) ?></span>
        </a>
    <?php endforeach; ?>
</div>

<script src="<?= ASSET_URL ?>/js/main.js"></script>
<?php if (!empty($pageScript)): ?>
<script><?= $pageScript ?></script>
<?php endif; ?>
</body>
</html>
