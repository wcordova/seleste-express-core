<script>
(function ($) {
    var buscarUrl = <?= json_encode(site_url('neg/orden/clientes')) ?>;
    var tarifaBase = <?= json_encode(site_url('neg/orden/tarifa')) ?>;
    var tipoProductoUrl = <?= json_encode(site_url('neg/orden/tipo-producto')) ?>;
    var csrfOrden = <?= json_encode(csrf_hash()) ?>;

    var CAMPOS = ['nombres', 'apellidos', 'direccion', 'telefono', 'correo'];
    var CIUDADES = <?= json_encode([
        'GT' => array_map(static fn ($c) => ['id' => (int) $c->ciudad, 'nombre' => (string) $c->nombre], $ciudadesGt),
        'US' => array_map(static fn ($c) => ['id' => (int) $c->ciudad, 'nombre' => (string) $c->nombre], $ciudadesUs),
    ], JSON_UNESCAPED_UNICODE) ?>;

    function opuesto(pais) {
        return pais === 'GT' ? 'US' : 'GT';
    }

    function Lado($card, alCambiarPais) {
        var lado = $card.data('lado');
        var $pais = $('#' + lado + '_pais');
        var $ciudad = $('#' + lado + '_ciudad');
        var $id = $('#' + lado + '_id');
        var $q = $card.find('.lado-q');
        var $lista = $card.find('.lado-lista');
        var $vacio = $card.find('.lado-vacio');
        var $error = $card.find('.lado-error');
        var modo = 'lista';
        var respaldo = null;
        var espera = null;
        var peticion = null;

        function campo(nombre, valor) {
            var $input = $('#' + lado + '_' + nombre);
            if (valor === undefined) {
                return $.trim($input.val() || '');
            }
            $input.val(valor || '');
        }

        function leer() {
            var datos = {};
            CAMPOS.forEach(function (c) { datos[c] = campo(c); });
            return datos;
        }

        function escribir(datos) {
            CAMPOS.forEach(function (c) { campo(c, datos ? datos[c] : ''); });
        }

        function completo() {
            return campo('nombres') !== '' && campo('apellidos') !== '' && campo('direccion') !== '';
        }

        function pais() {
            return $pais.val();
        }

        function nombreCiudad() {
            return $ciudad.find('option:selected').text();
        }

        function nombrePais() {
            return $pais.find('option:selected').text() || pais();
        }

        function llenarCiudades() {
            var actual = $ciudad.val();
            $ciudad.empty().append(new Option('', ''));
            (CIUDADES[pais()] || []).forEach(function (c) {
                $ciudad.append(new Option(c.nombre, String(c.id)));
            });
            if (actual && $ciudad.find('option[value="' + actual + '"]').length) {
                $ciudad.val(actual);
            }
            $card.find('.lado-ciudad-label').text(pais() === 'GT' ? '2. Departamento del envío' : '2. Ciudad del envío');
            $card.find('.lado-cliente .form-label .text-muted').text('(de ' + nombrePais() + ')');
        }

        function ponerPais(nuevo) {
            if (pais() === nuevo) {
                return;
            }
            $pais.val(nuevo);
            cambioDePais();
        }

        function cambioDePais() {
            llenarCiudades();
            aLista();
        }

        function error(texto) {
            $error.text(texto || '').prop('hidden', !texto);
        }

        function mostrar(nuevo) {
            modo = nuevo;
            $card.find('.lado-seleccionado').prop('hidden', modo !== 'seleccionado');
            $card.find('.lado-buscar').prop('hidden', modo !== 'lista');
            $card.find('.lado-datos').prop('hidden', modo !== 'nuevo' && modo !== 'editar');
            $card.find('.lado-datos-titulo').text(modo === 'editar' ? 'Editando cliente' : 'Cliente nuevo');
            $card.find('.lado-aviso-edicion').prop('hidden', modo !== 'editar');
            error('');
        }

        function resumen() {
            var d = leer();
            var lugar = [d.direccion, nombreCiudad()].filter(Boolean).join(', ');
            $card.find('.lado-sel-nombre').text(d.nombres + ' ' + d.apellidos);
            $card.find('.lado-sel-direccion').text(lugar);
            $card.find('.lado-sel-contacto').text([d.telefono, d.correo].filter(Boolean).join(' · '));
        }

        function pintar(filas) {
            var q = $.trim($q.val());
            $lista.empty();
            filas.forEach(function (fila) {
                var $item = $('<button type="button" class="list-group-item list-group-item-action"></button>');
                $('<div class="fw-bold"></div>').text(fila.nombres + ' ' + fila.apellidos).appendTo($item);
                $('<div class="small text-muted"></div>')
                    .text([fila.direccion1, fila.telefono, fila.nit ? 'NIT ' + fila.nit : ''].filter(Boolean).join(' · '))
                    .appendTo($item);
                $item.on('click', function () { elegir(fila); });
                $lista.append($item);
            });
            $vacio.prop('hidden', filas.length > 0).text(q
                ? 'No hay clientes que coincidan con "' + q + '" en ' + nombrePais() + '.'
                : 'Aún no hay clientes en ' + nombrePais() + '.');
        }

        function cargar() {
            if (!pais()) {
                return;
            }
            if (peticion) {
                peticion.abort();
            }
            $vacio.prop('hidden', true);
            $lista.html('<div class="list-group-item text-muted">Cargando clientes…</div>');
            peticion = $.getJSON(buscarUrl, { pais: pais(), q: $.trim($q.val()) })
                .done(pintar)
                .fail(function (xhr, estado) {
                    if (estado !== 'abort') {
                        $lista.html('<div class="list-group-item text-danger">No se pudieron cargar los clientes.</div>');
                    }
                });
        }

        function aLista() {
            $id.val('');
            escribir(null);
            $q.val('');
            mostrar('lista');
            cargar();
        }

        function elegir(fila) {
            $id.val(fila.cliente);
            escribir({
                nombres: fila.nombres,
                apellidos: fila.apellidos,
                direccion: fila.direccion1,
                telefono: fila.telefono,
                correo: fila.correo
            });
            resumen();
            if (completo()) {
                mostrar('seleccionado');
            } else {
                respaldo = leer();
                mostrar('editar');
                error('A este cliente le faltan datos obligatorios; complételos para continuar.');
            }
        }

        function nuevo() {
            var texto = $.trim($q.val());
            var palabras = texto.split(/\s+/).filter(Boolean);
            $id.val('');
            escribir(null);
            if (palabras.length && !/\d/.test(texto)) {
                var mitad = Math.ceil(palabras.length / 2);
                campo('nombres', palabras.slice(0, mitad).join(' '));
                campo('apellidos', palabras.slice(mitad).join(' '));
            }
            mostrar('nuevo');
            $('#' + lado + '_' + (campo('nombres') ? 'direccion' : 'nombres')).trigger('focus');
        }

        $pais.on('change', function () {
            cambioDePais();
            alCambiarPais(lado, pais());
        });
        $ciudad.on('change', function () {
            if (modo === 'seleccionado' || modo === 'editar') {
                resumen();
            }
        });
        $q.on('input', function () {
            clearTimeout(espera);
            espera = setTimeout(cargar, 250);
        }).on('keydown', function (e) {
            if (e.key === 'Enter') {
                e.preventDefault();
            }
        });
        $card.find('.lado-nuevo').on('click', nuevo);
        $card.find('.lado-cambiar').on('click', aLista);
        $card.find('.lado-editar').on('click', function () {
            respaldo = leer();
            mostrar('editar');
        });
        $card.find('.lado-volver').on('click', function () {
            if (modo === 'editar' && $id.val()) {
                escribir(respaldo);
                resumen();
                mostrar('seleccionado');
                return;
            }
            aLista();
        });

        if ($id.val()) {
            resumen();
            mostrar(completo() ? 'seleccionado' : 'editar');
        } else if (campo('nombres') || campo('apellidos')) {
            mostrar('nuevo');
        } else {
            mostrar('lista');
            cargar();
        }

        return {
            lado: lado,
            pais: pais,
            ponerPais: ponerPais,
            validar: function () {
                if (!$ciudad.val()) {
                    error('Seleccione ' + (pais() === 'GT' ? 'el departamento' : 'la ciudad') + '.');
                    return false;
                }
                if (modo === 'lista') {
                    error('Seleccione un cliente de la lista o cree uno nuevo.');
                    return false;
                }
                if (!completo()) {
                    if (modo === 'seleccionado') {
                        respaldo = leer();
                        mostrar('editar');
                    }
                    error('Nombres, apellidos y dirección son obligatorios.');
                    return false;
                }
                var correo = campo('correo');
                if (correo && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(correo)) {
                    error('El correo no es válido.');
                    return false;
                }
                error('');
                return true;
            }
        };
    }

    var lados = [];
    function sincronizarPaises(origenDelCambio, pais) {
        lados.forEach(function (l) {
            if (l.lado !== origenDelCambio && l.pais() === pais) {
                l.ponerPais(opuesto(pais));
            }
        });
    }
    lados = $('.orden-lado').map(function () { return Lado($(this), sincronizarPaises); }).get();
    $('#formEncabezado').on('submit', function (e) {
        var ok = true;
        lados.forEach(function (l) { ok = l.validar() && ok; });
        if (!ok) {
            e.preventDefault();
            e.stopImmediatePropagation();
            var $primero = $('.lado-error:not([hidden])').first();
            if ($primero.length) {
                $('html, body').animate({ scrollTop: $primero.closest('.card').offset().top - 80 }, 200);
            }
        }
    });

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

    var paisDestino = <?= json_encode((string) ($orden->destino ?? '')) ?>;
    var AYUDA_TARIFA = 'Se completa al elegir el producto, según el país de destino (' + (paisDestino || 'GT/US') + ').';

    function filtrarProductos() {
        var tipo = $('#tipo_producto').val();
        var hay = 0;
        $('#producto option').each(function () {
            var propio = $(this).data('tipo');
            if (!propio) {
                return;
            }
            var visible = String(propio) === String(tipo);
            $(this).prop('hidden', !visible).prop('disabled', !visible);
            hay += visible ? 1 : 0;
        });
        $('#producto').prop('disabled', !tipo)
            .find('option[value=""]').text(!tipo ? 'Primero elija el tipo..' : (hay ? 'Seleccione el producto..' : 'No hay productos de este tipo'));
    }

    function ayudaTarifa(texto, alerta) {
        $('#tarifa-ayuda').text(texto).toggleClass('text-danger', !!alerta);
    }

    function elegirTipo(id, nombre) {
        var $tipo = $('#tipo_producto');
        var valor = String(id);
        if (!$tipo.find('option[value="' + valor + '"]').length) {
            $tipo.append(new Option(nombre, valor, true, true));
        }
        $tipo.val(valor).trigger('change');
    }

    function crearTipoProducto(nombre) {
        return $.ajax({
            url: tipoProductoUrl,
            method: 'POST',
            dataType: 'json',
            data: { csrf_test_name: csrfOrden, nombre: nombre },
        }).then(function (data) {
            if (data && data.csrf) {
                csrfOrden = data.csrf;
                $('input[name="csrf_test_name"]').val(data.csrf);
            }
            if (!data || !data.ok) {
                return $.Deferred().reject((data && data.error) || 'No se pudo crear el tipo.').promise();
            }
            elegirTipo(data.tipo_producto, data.nombre);
            if (window.Alertas) {
                Alertas.toast(data.existente ? 'Tipo ya existía; quedó seleccionado.' : 'Tipo de producto creado.', 'exito');
            }
            return data;
        });
    }

    $('#largo, #ancho, #alto, #unidad_medida').on('change', pesoVolumetrico);
    $('#tipo_producto').on('change', function () {
        $('#producto').val('');
        $('#tarifa').val('0');
        $('#moneda_tarifa').val('0');
        ayudaTarifa(AYUDA_TARIFA, false);
        filtrarProductos();
    });
    $('#btn-nuevo-tipo').on('click', function () {
        swal({
            title: 'Nuevo tipo de producto',
            text: 'Quedará disponible en el catálogo y seleccionado en este ítem.',
            input: 'text',
            inputPlaceholder: 'Ej. Ropa, Juguetes…',
            showCancelButton: true,
            confirmButtonText: 'Crear y usar',
            cancelButtonText: 'Cancelar',
            buttonsStyling: false,
            confirmButtonClass: 'btn btn-lg btn-primary mx-1',
            cancelButtonClass: 'btn btn-lg btn-secondary mx-1',
            reverseButtons: true,
            inputValidator: function (value) {
                if (!value || !$.trim(value)) {
                    return 'Escriba el nombre del tipo.';
                }
                if ($.trim(value).length > 60) {
                    return 'Máximo 60 caracteres.';
                }
            },
        }).then(function (result) {
            if (!result || !result.value) {
                return;
            }
            crearTipoProducto($.trim(result.value)).fail(function (err) {
                var msg = 'No se pudo crear el tipo de producto.';
                if (typeof err === 'string') {
                    msg = err;
                } else if (err && err.responseJSON && err.responseJSON.error) {
                    msg = err.responseJSON.error;
                }
                if (window.Alertas) {
                    Alertas.error('No se creó', msg);
                } else {
                    window.alert(msg);
                }
            });
        });
    });
    $('#producto').on('change', function () {
        var producto = $(this).val();
        var pais = $(this).data('pais') || paisDestino;
        if (!producto || !pais) {
            return;
        }
        $.getJSON(tarifaBase + '/' + producto + '/' + encodeURIComponent(pais), function (data) {
            if (data && data.monto !== null) {
                $('#tarifa').val(data.monto);
                $('#moneda_tarifa').val('0');
                ayudaTarifa('Tarifa de este producto para ' + pais + '.', false);
            } else {
                $('#tarifa').val('0');
                ayudaTarifa('No hay tarifa configurada para este producto en ' + pais + '; ingrésela a mano.', true);
            }
        });
    });
    $('#formDetalle').on('submit', function () {
        $('#producto').prop('disabled', false);
    });
    filtrarProductos();
    pesoVolumetrico();
}(jQuery));
</script>
