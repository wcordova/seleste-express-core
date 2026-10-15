/*
 * Alertas de Seleste Express sobre SweetAlert2 (v7, incluido en el tema).
 *
 *   Alertas.confirmar({ titulo, texto | html, boton, tipo }) -> Promise<boolean>
 *   Alertas.exito(titulo, texto) / Alertas.error(...) / Alertas.aviso(...) / Alertas.info(...)
 *   Alertas.toast(mensaje, tipo)
 *
 * Declarativo, en <form> o <a>:
 *   data-confirmar="Texto"            (obligatorio; activa la confirmación)
 *   data-confirmar-titulo="Título"
 *   data-confirmar-html="<b>..</b>"   (en lugar del texto; debe venir escapado del servidor)
 *   data-confirmar-boton="Sí, completar"
 *   data-confirmar-tipo="pregunta|positivo|aviso|peligro"
 */
var Alertas = (function ($) {
    'use strict';

    var TIPOS = {
        pregunta: { icono: 'question', clase: 'btn-primary' },
        positivo: { icono: 'question', clase: 'btn-success' },
        aviso:    { icono: 'warning',  clase: 'btn-warning' },
        peligro:  { icono: 'warning',  clase: 'btn-danger' },
        exito:    { icono: 'success',  clase: 'btn-success' },
        error:    { icono: 'error',    clase: 'btn-danger' },
        info:     { icono: 'info',     clase: 'btn-primary' }
    };

    function tipo(nombre) {
        return TIPOS[nombre] || TIPOS.pregunta;
    }

    function base(opciones, t) {
        var config = {
            title: opciones.titulo || '',
            type: t.icono,
            buttonsStyling: false,
            confirmButtonClass: 'btn btn-lg ' + t.clase + ' mx-1',
            cancelButtonClass: 'btn btn-lg btn-secondary mx-1',
            confirmButtonText: opciones.boton || 'Aceptar',
            cancelButtonText: opciones.cancelar || 'Cancelar',
            reverseButtons: true
        };
        if (opciones.html) {
            config.html = opciones.html;
        } else {
            config.text = opciones.texto || '';
        }
        return config;
    }

    function confirmar(opciones) {
        var t = tipo(opciones.tipo);
        var config = base(opciones, t);
        config.showCancelButton = true;
        config.focusCancel = opciones.tipo === 'peligro';
        return swal(config).then(function (r) { return !!r.value; });
    }

    function mensaje(nombre) {
        return function (titulo, texto) {
            return swal(base({ titulo: titulo, texto: texto }, tipo(nombre)));
        };
    }

    function toast(texto, nombre) {
        return swal({
            toast: true,
            position: 'top-end',
            type: tipo(nombre || 'exito').icono,
            title: texto,
            showConfirmButton: false,
            timer: 3500
        });
    }

    function desdeDatos($el) {
        return {
            titulo: $el.data('confirmar-titulo'),
            texto:  $el.data('confirmar'),
            html:   $el.data('confirmar-html'),
            boton:  $el.data('confirmar-boton'),
            tipo:   $el.data('confirmar-tipo')
        };
    }

    function procesando($form) {
        $form.find('button[type=submit], input[type=submit]').prop('disabled', true).each(function () {
            if (this.tagName === 'BUTTON') {
                $(this).html('<span class="spinner-border spinner-border-sm me-1"></span> Procesando…');
            }
        });
    }

    $(document).on('submit', 'form[data-confirmar]', function (e) {
        var $form = $(this);
        if ($form.data('confirmado')) {
            return;
        }
        e.preventDefault();
        e.stopImmediatePropagation();
        confirmar(desdeDatos($form)).then(function (ok) {
            if (!ok) {
                return;
            }
            $form.data('confirmado', true);
            procesando($form);
            $form.get(0).submit();
        });
    });

    $(document).on('click', 'a[data-confirmar]', function (e) {
        var href = this.href;
        e.preventDefault();
        confirmar(desdeDatos($(this))).then(function (ok) {
            if (ok) {
                window.location.href = href;
            }
        });
    });

    return {
        confirmar: confirmar,
        exito: mensaje('exito'),
        error: mensaje('error'),
        aviso: mensaje('aviso'),
        info: mensaje('info'),
        toast: toast
    };
})(jQuery);
