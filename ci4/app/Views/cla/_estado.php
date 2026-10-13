<?php if (! empty($editing)): ?>
    <div class="form-group">
        <label>Estado</label>
        <div class="form-check mt-1">
            <label class="custom-control custom-radio">
                <input class="custom-control-input" type="radio" name="inactivo" value="0" <?= (string) $inactivo === '0' ? 'checked' : '' ?>><span class="custom-control-label">Activo</span>
            </label>
            <label class="custom-control custom-radio">
                <input class="custom-control-input" type="radio" name="inactivo" value="1" <?= (string) $inactivo === '1' ? 'checked' : '' ?>><span class="custom-control-label">Inactivo</span>
            </label>
        </div>
    </div>
<?php endif ?>
