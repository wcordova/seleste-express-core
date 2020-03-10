<!DOCTYPE html>
<html lang="es">

    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
        <link rel="shortcut icon" href="<?= base_url('public/') ?>assets/img/logo-fav.png">
        <title>Seleste Express | Bienvenido</title>

        <!-- Cargar CSS -->
        <?php $this->load->view('layout/header'); ?>

        <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
        <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
        <!--[if lt IE 9]>
                <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.3/html5shiv.js"></script>
                <script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>
            <![endif]-->
    </head>

    <body>
        <div class="be-wrapper be-fixed-sidebar">
            <?php $this->load->view('layout/head'); ?>
            <?php $this->load->view('layout/menu'); ?>
            <div class="be-content">
                <div class="main-content container-fluid">
                    <div class="row">
                        <div class="col-12 col-lg-7 offset-lg-2">
                        <div class="card">
                            <div class="card-header"><span class="title">Using AJAX loader</span></div>
                            <div class="card-body">
                            <p>To use the loader you need to include the following <a href="documentation.html#plugin_mprogress">mprogress</a> plugin files.</p>
                            <p>To use the loader you need to instance the plugin like bellow snippet:</p>
                            </div>
                            <pre class="prettyprint">var mprogress = new Mprogress();
                            // This initialize the progress bar
                            mprogress.start();
                            // This finilize the progress process
                            mprogress.end();
                            </pre>
                        </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg-7 offset-lg-2">
                        <div class="card card-flat be-loading text-center">
                            <div class="card-header">Loader Example</div>
                            <div class="card-body">
                            <p>Aliquam posuere volutpat turpis, ut euimod diam pellentesque at. Sed sit amet nulla a dui dignisim euismod. Morbi luctus elementum dictum. Donec convallis mattis elit id varius. Quisque facilisis sapien quis mauris, erat condimentum.</p>
                            <button class="btn btn-primary btn-xl toggle-loader">Trigger loader</button>
                            </div>
                        </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php $this->load->view('layout/sidebar'); ?>
        </div>
        <!-- Cargar JS -->
        <?php $this->load->view('layout/footer'); ?>

    </body>

</html>