<script src="<?= base_url('public/') ?>assets/lib/jquery/jquery.min.js" type="text/javascript"></script>
<script src="<?= base_url('public/') ?>assets/lib/perfect-scrollbar/js/perfect-scrollbar.min.js" type="text/javascript"></script>
<script src="<?= base_url('public/') ?>assets/lib/bootstrap/dist/js/bootstrap.bundle.min.js" type="text/javascript"></script>
<script src="<?= base_url('public/') ?>assets/js/app.js" type="text/javascript"></script>
<script src="<?= base_url('public/') ?>assets/lib/mprogress/js/mprogress.min.js" type="text/javascript"></script>
<script src="<?= base_url('public/') ?>assets/lib/prettify/prettify.js" type="text/javascript"></script>
<script src="<?= base_url('public/') ?>assets/js/app-ajax-loader.js" type="text/javascript"></script>
<script src="<?= base_url('public/') ?>assets/lib/parsley/parsley.min.js" type="text/javascript"></script>
<script type="text/javascript">
    $(document).ready(function(){
        //-initialize the javascript
        App.init();
        App.ajaxLoader();
        $('form').parsley();
        //-Runs prettify
        prettyPrint();
    });
</script>
