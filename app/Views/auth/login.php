<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <link rel="icon" type="image/png" href="<?= esc(assets_url('img/logo-seleste.png'), 'attr') ?>">
  <title>Seleste Express | Inicio de Sesión</title>
  <link rel="stylesheet" type="text/css" href="<?= esc(assets_url('lib/perfect-scrollbar/css/perfect-scrollbar.css'), 'attr') ?>"/>
  <link rel="stylesheet" type="text/css" href="<?= esc(assets_url('lib/material-design-icons/css/material-design-iconic-font.min.css'), 'attr') ?>"/>
  <link rel="stylesheet" type="text/css" href="<?= esc(assets_url('lib/bootstrap5/css/bootstrap.min.css'), 'attr') ?>"/>
  <link rel="stylesheet" href="<?= esc(assets_url('css/app.css'), 'attr') ?>" type="text/css"/>
  <link rel="stylesheet" href="<?= esc(assets_url('css/seleste.css'), 'attr') ?>" type="text/css"/>
</head>
<body class="be-splash-screen">
  <div class="be-wrapper be-login">
    <div class="be-content">
      <div class="main-content container-fluid">
        <div class="splash-container">
          <div class="card card-border-color card-border-color-primary">
            <div class="card-header"><img class="logo-img" src="<?= esc(assets_url('img/logo-seleste.png'), 'attr') ?>" alt="Seleste Express" width="120" height="120" style="border-radius: 22px;"><span class="splash-description">Por favor ingrese su información.</span></div>
            <div align="center">
              <h4 style="color: red"><?= esc($error ?? '') ?></h4>
            </div>
            <div class="card-body">
              <form action="<?= site_url('login') ?>" method="post">
                <?= csrf_field() ?>
                <div class="form-group">
                  <label class="visually-hidden" for="username">Usuario</label>
                  <input class="form-control" id="username" name="username" type="text" placeholder="Usuario" autocomplete="username">
                </div>
                <div class="form-group">
                  <label class="visually-hidden" for="password">Contraseña</label>
                  <input class="form-control" id="password" name="password" type="password" placeholder="Contraseña" autocomplete="current-password">
                </div>
                <div class="form-group row login-tools">
                  <div class="col-6 login-remember">
                    <label class="form-check">
                      <input class="form-check-input" type="checkbox"><span class="form-check-label">Recordarme</span>
                    </label>
                  </div>
                </div>
                <div class="form-group login-submit"><button class="btn btn-primary btn-xl" type="submit" onclick="encriptar();">Ingresar</button></div>
              </form>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <script src="<?= esc(assets_url('lib/jquery/jquery.min.js'), 'attr') ?>" type="text/javascript"></script>
  <script src="<?= esc(assets_url('lib/perfect-scrollbar/js/perfect-scrollbar.min.js'), 'attr') ?>" type="text/javascript"></script>
  <script src="<?= esc(assets_url('lib/bootstrap5/js/bootstrap.bundle.min.js'), 'attr') ?>" type="text/javascript"></script>
  <script src="<?= esc(base_url('js/bs5-compat.js'), 'attr') ?>" type="text/javascript"></script>
  <script src="<?= esc(assets_url('js/app.js'), 'attr') ?>" type="text/javascript"></script>
  <script src="<?= esc(base_url('js/encriptB64.js'), 'attr') ?>"></script>
  <script type="text/javascript">
    $(document).ready(function(){
        App.init();
      });

    function encriptar() {
      var dato = $("#password").val();
      $("#password").val(Base64.encode(dato));
    }
  </script>
</body>
</html>
