<script type="text/javascript">
    $(function () {
        var paisInicial = <?= json_encode((string) old('pais', $resultado->pais ?? '')) ?>;
        var ciudadInicial = <?= json_encode((string) old('ciudad', (string) ($resultado->ciudad ?? ''))) ?>;

        function llenar($select, filas, seleccionado) {
            $select.empty();
            $select.append(new Option('Seleccione una ciudad...', ''));
            if (!filas || !filas.length) {
                $select.append(new Option('No existen registros que mostrar..', ''));
            } else {
                filas.forEach(function (fila) {
                    var id = String(fila.ciudad);
                    $select.append(new Option(fila.nombre, id, false, id === String(seleccionado)));
                });
            }
            $select.trigger('change.select2');
        }

        function cargarCiudad(pais) {
            if (!pais) {
                llenar($('#ciudad'), [], '');
                return;
            }
            $.getJSON(<?= json_encode(site_url('cla/ciudades')) ?> + '/' + encodeURIComponent(pais), function (data) {
                llenar($('#ciudad'), data, ciudadInicial);
                ciudadInicial = '';
            });
        }

        $('#pais').on('change', function () {
            cargarCiudad(this.value);
        });
        cargarCiudad(paisInicial);
    });
</script>
