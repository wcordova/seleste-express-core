<script type="text/javascript">
    $(function () {
        var tabla = $('#tabla-clientes').DataTable();
        var COL_PAIS = 2;
        var COL_ESTADO = 7;

        function exacto(valor) {
            return valor === '' ? '' : '^' + $.fn.dataTable.util.escapeRegex(valor) + '$';
        }

        $('#filtro-texto').on('input', function () {
            tabla.search(this.value).draw();
        });

        $('#filtro-pais').on('change', function () {
            tabla.column(COL_PAIS).search(exacto(this.value), true, false).draw();
        });

        $('#filtro-estado').on('change', function () {
            tabla.column(COL_ESTADO).search(exacto(this.value), true, false).draw();
        });
    });
</script>
