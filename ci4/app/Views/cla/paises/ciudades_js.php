<script type="text/javascript">
    var csrfCla = <?= json_encode(csrf_hash()) ?>;
    function cambiarEstado(checkbox) {
        $.ajax({
            url: <?= json_encode(site_url('cla/ciudades')) ?> + '/' + encodeURIComponent(checkbox.value) + '/estado',
            method: 'POST',
            dataType: 'json',
            data: { csrf_test_name: csrfCla },
            success: function (data) {
                if (data && data.csrf) {
                    csrfCla = data.csrf;
                    $('input[name="csrf_test_name"]').val(data.csrf);
                }
                if (!data || !data.ok) {
                    checkbox.checked = !checkbox.checked;
                    return;
                }
                var fila = $(checkbox).closest('tr');
                fila.find('.estado').text(data.inactivo === 1 ? 'Inactivo' : 'Activo');
                fila.toggleClass('primary', data.inactivo !== 1).toggleClass('danger', data.inactivo === 1);
            },
            error: function () {
                checkbox.checked = !checkbox.checked;
            }
        });
    }
</script>
