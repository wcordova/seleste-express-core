<script>
(function ($) {
    var buscarUrl = <?= json_encode(site_url('neg/orden/clientes')) ?>;
    var tarifaBase = <?= json_encode(site_url('neg/orden/tarifa')) ?>;

    function buscar(lado, pais) {
        var nombres = $('#' + lado + '_nombres').val();
        var apellidos = $('#' + lado + '_apellidos').val();
        if (!nombres || !apellidos) {
            return;
        }
        $.getJSON(buscarUrl, { nombres: nombres, apellidos: apellidos, pais: pais }, function (filas) {
            var caja = $('#coincide-' + lado).empty();
            if (!filas.length) {
                return;
            }
            var lista = $('<ul class="list-group mb-2"></ul>');
            filas.forEach(function (fila) {
                var item = $('<button type="button" class="list-group-item list-group-item-action"></button>');
                item.text(fila.nombres + ' ' + fila.apellidos);
                item.on('click', function () {
                    $('#' + lado + '_id').val(fila.cliente);
                    $('#' + lado + '_nombres').val(fila.nombres);
                    $('#' + lado + '_apellidos').val(fila.apellidos);
                    $('#' + lado + '_ciudad').val(String(fila.ciudad));
                    $('#' + lado + '_direccion').val(fila.direccion1);
                    $('#' + lado + '_telefono').val(fila.telefono);
                    $('#' + lado + '_correo').val(fila.correo);
                    caja.empty();
                });
                lista.append(item);
            });
            caja.append(lista);
        });
    }

    function pesoVolumetrico() {
        var largo = parseFloat($('#largo').val()) || 0;
        var ancho = parseFloat($('#ancho').val()) || 0;
        var alto = parseFloat($('#alto').val()) || 0;
        var divisor = $('#unidad_medida').val() === 'in' ? 139 : 5000;
        var factor = $('#unidad_medida').val() === 'in' ? 1 : 0.5;
        var volumen = largo * ancho * alto;
        var peso = factor * Math.ceil((volumen / divisor) / factor);
        $('#unidad_peso_vol').text($('#unidad_medida').val() === 'in' ? 'lb' : 'kg');
        if (largo > 0 && ancho > 0 && alto > 0) {
            $('#peso_volumetrico').val(peso);
        }
    }

    function filtrarProductos() {
        var tipo = $('#tipo_producto').val();
        $('#producto option').each(function () {
            var propio = $(this).data('tipo');
            if (!propio) {
                return;
            }
            $(this).prop('hidden', String(propio) !== String(tipo));
        });
    }

    $('#origen_nombres, #origen_apellidos').on('blur', function () { buscar('origen', 'GT'); });
    $('#destino_nombres, #destino_apellidos').on('blur', function () { buscar('destino', 'US'); });
    $('#largo, #ancho, #alto, #unidad_medida').on('change', pesoVolumetrico);
    $('#tipo_producto').on('change', filtrarProductos);
    $('#producto').on('change', function () {
        var producto = $(this).val();
        var ciudad = $(this).data('ciudad');
        if (!producto || !ciudad) {
            return;
        }
        $.getJSON(tarifaBase + '/' + producto + '/' + ciudad, function (data) {
            if (data && data.monto !== null) {
                $('#tarifa').val(data.monto);
                $('#moneda_tarifa').val('0');
            }
        });
    });
    filtrarProductos();
    pesoVolumetrico();
}(jQuery));
</script>
