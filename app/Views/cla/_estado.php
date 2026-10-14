<?php if (! empty($editing)): ?>
    <div class="form-group">
        <label>Estado</label>
        <div class="form-check mt-1">
            <label class="form-check form-check-inline">
                <input class="form-check-input" type="radio" name="inactivo" value="0" <?= (string) $inactivo === '0' ? 'checked' : '' ?>><span class="form-check-label">Activo</span>
            </label>
            <label class="form-check form-check-inline">
                <input class="form-check-input" type="radio" name="inactivo" value="1" <?= (string) $inactivo === '1' ? 'checked' : '' ?>><span class="form-check-label">Inactivo</span>
            </label>
        </div>
    </div>
<?php endif ?>
