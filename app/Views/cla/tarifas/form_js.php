<script type="text/javascript">
    $(function () {
        var paisInicial = <?= json_encode((string) old('pais', $resultado->pais ?? '')) ?>;
        var ciudadInicial = <?= json_encode((string) old('ciudad', (string) ($resultado->ciudad ?? ''))) ?>;
        var tipoInicial = <?= json_encode((string) old('tipo_producto', (string) ($resultado->tipo_producto ?? ''))) ?>;
        var productoInicial = <?= json_encode((string) old('producto', (string) ($resultado->producto ?? ''))) ?>;

        function llenar($select, filas, clave, seleccionado) {
            var valor = $select.val();
            $select.empty();
            $select.append(new Option('Seleccione una opción..', ''));
            if (!filas || !filas.length) {
                $select.append(new Option('No existen registros que mostrar..', ''));
            } else {
                filas.forEach(function (fila) {
                    var id = String(fila[clave]);
                    $select.append(new Option(fila.nombre, id, false, id === String(seleccionado)));
                });
            }
            if (valor && !seleccionado) {
                $select.val(valor);
            }
            $select.trigger('change.select2');
        }

        function cargarCiudad(pais) {
            var $ciudad = $('#ciudad');
            if (!pais) {
                llenar($ciudad, [], 'ciudad', '');
                return;
            }
            $.getJSON(<?= json_encode(site_url('cla/ciudades')) ?> + '/' + encodeURIComponent(pais), function (data) {
                llenar($ciudad, data, 'ciudad', ciudadInicial);
                ciudadInicial = '';
            });
        }

        function cargarProducto(tipo) {
            var $producto = $('#producto');
            if (!tipo) {
                llenar($producto, [], 'producto', '');
                return;
            }
            $.getJSON(<?= json_encode(site_url('cla/productos/tipo')) ?> + '/' + encodeURIComponent(tipo), function (data) {
                llenar($producto, data, 'producto', productoInicial);
                productoInicial = '';
            });
        }

        $('#pais').on('change', function () {
            cargarCiudad(this.value);
        });
        $('#tipo_producto').on('change', function () {
            cargarProducto(this.value);
        });

        cargarCiudad(paisInicial);
        cargarProducto(tipoInicial);
    });
</script>
