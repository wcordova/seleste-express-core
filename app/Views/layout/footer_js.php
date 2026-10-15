<script src="<?= esc(assets_url('lib/jquery/jquery.min.js'), 'attr') ?>" type="text/javascript"></script>
<script src="<?= esc(assets_url('lib/perfect-scrollbar/js/perfect-scrollbar.min.js'), 'attr') ?>" type="text/javascript"></script>
<script src="<?= esc(assets_url('lib/bootstrap5/js/bootstrap.bundle.min.js'), 'attr') ?>" type="text/javascript"></script>
<script src="<?= esc(base_url('js/bs5-compat.js'), 'attr') ?>" type="text/javascript"></script>
<script src="<?= esc(assets_url('js/app.js'), 'attr') ?>" type="text/javascript"></script>
<script src="<?= esc(assets_url('lib/mprogress/js/mprogress.min.js'), 'attr') ?>" type="text/javascript"></script>
<script src="<?= esc(assets_url('lib/prettify/prettify.js'), 'attr') ?>" type="text/javascript"></script>
<script src="<?= esc(assets_url('js/app-ajax-loader.js'), 'attr') ?>" type="text/javascript"></script>
<script src="<?= esc(assets_url('lib/parsley/parsley.min.js'), 'attr') ?>" type="text/javascript"></script>
<script src="<?= esc(assets_url('lib/datatables/datatables.net/js/jquery.dataTables.js'), 'attr') ?>" type="text/javascript"></script>
<script src="<?= esc(assets_url('lib/datatables/datatables.net-bs4/js/dataTables.bootstrap4.js'), 'attr') ?>" type="text/javascript"></script>
<script src="<?= esc(assets_url('lib/datatables/datatables.net-buttons/js/dataTables.buttons.min.js'), 'attr') ?>" type="text/javascript"></script>
<script src="<?= esc(assets_url('lib/datatables/datatables.net-buttons/js/buttons.flash.min.js'), 'attr') ?>" type="text/javascript"></script>
<script src="<?= esc(assets_url('lib/datatables/jszip/jszip.min.js'), 'attr') ?>" type="text/javascript"></script>
<script src="<?= esc(assets_url('lib/datatables/pdfmake/pdfmake.min.js'), 'attr') ?>" type="text/javascript"></script>
<script src="<?= esc(assets_url('lib/datatables/pdfmake/vfs_fonts.js'), 'attr') ?>" type="text/javascript"></script>
<script src="<?= esc(assets_url('lib/datatables/datatables.net-buttons/js/buttons.colVis.min.js'), 'attr') ?>" type="text/javascript"></script>
<script src="<?= esc(assets_url('lib/datatables/datatables.net-buttons/js/buttons.print.min.js'), 'attr') ?>" type="text/javascript"></script>
<script src="<?= esc(assets_url('lib/datatables/datatables.net-buttons/js/buttons.html5.min.js'), 'attr') ?>" type="text/javascript"></script>
<script src="<?= esc(assets_url('lib/datatables/datatables.net-buttons-bs4/js/buttons.bootstrap4.min.js'), 'attr') ?>" type="text/javascript"></script>
<script src="<?= esc(assets_url('lib/datatables/datatables.net-responsive/js/dataTables.responsive.min.js'), 'attr') ?>" type="text/javascript"></script>
<script src="<?= esc(assets_url('lib/datatables/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js'), 'attr') ?>" type="text/javascript"></script>
<script src="<?= esc(assets_url('js/app-tables-datatables.js'), 'attr') ?>" type="text/javascript"></script>
<script src="<?= esc(assets_url('lib/select2/js/select2.min.js'), 'attr') ?>" type="text/javascript"></script>
<script src="<?= esc(assets_url('lib/select2/js/select2.full.min.js'), 'attr') ?>" type="text/javascript"></script>
<script src="<?= esc(assets_url('js/app-form-elements.js'), 'attr') ?>" type="text/javascript"></script>
<script src="<?= esc(assets_url('lib/datetimepicker/js/bootstrap-datetimepicker.min.js'), 'attr') ?>" type="text/javascript"></script>
<script src="<?= esc(assets_url('lib/bootstrap-slider/bootstrap-slider.min.js'), 'attr') ?>" type="text/javascript"></script>
<script src="<?= esc(assets_url('lib/jquery.maskedinput/jquery.maskedinput.js'), 'attr') ?>" type="text/javascript"></script>
<script src="<?= esc(assets_url('js/app-form-masks.js'), 'attr') ?>" type="text/javascript"></script>
<script src="<?= esc(assets_url('lib/fuelux/js/wizard.js'), 'attr') ?>" type="text/javascript"></script>
<script src="<?= esc(assets_url('js/app-form-wizard.js'), 'attr') ?>" type="text/javascript"></script>
<script src="<?= esc(assets_url('lib/jquery.gritter/js/jquery.gritter.js'), 'attr') ?>" type="text/javascript"></script>
<script src="<?= esc(assets_url('js/app-ui-notifications.js'), 'attr') ?>" type="text/javascript"></script>
<script src="<?= esc(assets_url('lib/sweetalert2/sweetalert2.all.min.js'), 'attr') ?>" type="text/javascript"></script>
<script src="<?= esc(assets_url('js/seleste-alertas.js'), 'attr') ?>" type="text/javascript"></script>
<script type="text/javascript">
    $(document).ready(function() {
        App.init();
        App.formElements();
        App.ajaxLoader();
        $('form').parsley();
        prettyPrint();
        App.dataTables();
        App.masks();

        $('.be-toggle-left-sidebar').on('click', function(e) {
            e.preventDefault();
            var collapsed = $('.be-wrapper').hasClass('be-collapsible-sidebar-collapsed');
            if (window.localStorage) {
                localStorage.setItem('seleste.sidebar', collapsed ? 'collapsed' : 'expanded');
            }
        });
    });
</script>
<?php
$notiTitulo  = session()->getFlashdata('noti_titulo');
$notiDescrip = session()->getFlashdata('noti_descrip');
$notiAlert   = session()->getFlashdata('noti_alert');
?>
<?php if ($notiTitulo): ?>
    <script type="text/javascript">
        $(document).ready(function() {
            $.gritter.add({
                title: <?= json_encode((string) $notiTitulo) ?>,
                text: <?= json_encode((string) $notiDescrip) ?>,
                class_name: <?= json_encode((string) $notiAlert) ?>
            });
        });
    </script>
<?php endif; ?>
