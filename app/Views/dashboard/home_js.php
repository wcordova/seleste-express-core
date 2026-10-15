<?php $json = static fn (mixed $v): string => json_encode($v, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?>
<script src="<?= esc(assets_url('lib/chartjs/Chart.min.js'), 'attr') ?>" type="text/javascript"></script>
<script src="<?= esc(assets_url('lib/datetimepicker/js/locales/bootstrap-datetimepicker.es.js'), 'attr') ?>" type="text/javascript"></script>
<script type="text/javascript">
    $(function() {
        var periodo = $('#periodo');
        var maximo = periodo.data('max').split('-');
        var maxAnio = Number(maximo[0]);
        var maxMes = Number(maximo[1]);
        var picker = $('#periodoPicker').datetimepicker({
            language: 'es',
            startView: 3,
            minView: 3,
            autoclose: true,
            keyboardNavigation: false,
            endDate: new Date(maxAnio, maxMes - 1, 1),
            componentIcon: '.mdi.mdi-calendar',
            navIcons: {
                rightIcon: 'mdi mdi-chevron-right',
                leftIcon: 'mdi mdi-chevron-left'
            }
        }).on('changeDate', function() {
            periodo.closest('form').trigger('submit');
        });

        // La librería cuenta las flechas del encabezado como meses al aplicar endDate y bloquea dos meses de más.
        var instancia = picker.data('datetimepicker');
        var fill = instancia.fill;
        instancia.fill = function() {
            fill.apply(this, arguments);
            var anio = this.viewDate.getUTCFullYear();
            this.picker.find('.datetimepicker-months span.month').each(function(i) {
                $(this).toggleClass('disabled', anio > maxAnio || (anio === maxAnio && i + 1 > maxMes));
            });
        };
        instancia.fill();
        $('#periodoTexto').on('click', function() {
            $('#periodoPicker').datetimepicker('show');
        });

        var azul = '#4285f4';
        var paleta = ['#4285f4', '#34a853', '#fbbc05', '#ea4335', '#8e6cef', '#1fb5ad', '#ff7a45', '#7a8ba6'];
        var dinero = function(v) {
            return '$' + Number(v).toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
        };

        Chart.defaults.global.defaultFontFamily = "'Roboto', 'Helvetica Neue', Arial, sans-serif";
        Chart.defaults.global.defaultFontColor = '#6c757d';

        var tendencia = document.getElementById('chartTendencia');
        if (tendencia) {
            var guias = <?= $json($tendencia['guias']) ?>;
            new Chart(tendencia, {
                type: 'bar',
                data: {
                    labels: <?= $json($tendencia['meses']) ?>,
                    datasets: [{
                        label: 'Ingresos (USD)',
                        data: <?= $json($tendencia['ingresos']) ?>,
                        backgroundColor: 'rgba(66, 133, 244, 0.75)',
                        hoverBackgroundColor: azul,
                        borderWidth: 0
                    }]
                },
                options: {
                    maintainAspectRatio: false,
                    legend: { display: false },
                    scales: {
                        xAxes: [{ gridLines: { display: false } }],
                        yAxes: [{
                            ticks: { beginAtZero: true, callback: dinero },
                            gridLines: { color: 'rgba(18, 38, 63, 0.06)', zeroLineColor: 'rgba(18, 38, 63, 0.1)' }
                        }]
                    },
                    tooltips: {
                        callbacks: {
                            label: function(item) {
                                return dinero(item.yLabel) + ' · ' + guias[item.index] + (guias[item.index] === 1 ? ' guía' : ' guías');
                            }
                        }
                    }
                }
            });
        }

        var tipos = document.getElementById('chartTipos');
        if (tipos) {
            var nombres = <?= $json($porTipo['nombres']) ?>;
            new Chart(tipos, {
                type: 'doughnut',
                data: {
                    labels: nombres,
                    datasets: [{
                        data: <?= $json($porTipo['montos']) ?>,
                        backgroundColor: nombres.map(function(_, i) { return paleta[i % paleta.length]; }),
                        borderWidth: 2,
                        borderColor: '#fff'
                    }]
                },
                options: {
                    maintainAspectRatio: false,
                    cutoutPercentage: 62,
                    legend: { position: 'right', labels: { boxWidth: 12 } },
                    tooltips: {
                        callbacks: {
                            label: function(item, data) {
                                return data.labels[item.index] + ': ' + dinero(data.datasets[0].data[item.index]);
                            }
                        }
                    }
                }
            });
        }
    });
</script>
