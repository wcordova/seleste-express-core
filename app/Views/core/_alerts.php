<?php
$ok  = session()->getFlashdata('eok');
$err = session()->getFlashdata('eerror');
?>
<?php if ($ok): ?>
    <div class="alert alert-success alert-dismissible" role="alert">
        <div class="icon"><span class="mdi mdi-check"></span></div>
        <div class="message">
            <button class="close" type="button" data-bs-dismiss="alert" aria-label="Close"><span class="mdi mdi-close" aria-hidden="true"></span></button>
            <strong>Ok!</strong> <?= esc($ok) ?>
        </div>
    </div>
<?php endif ?>
<?php if ($err): ?>
    <div class="alert alert-danger alert-dismissible" role="alert">
        <div class="icon"><span class="mdi mdi-close-circle-o"></span></div>
        <div class="message">
            <button class="close" type="button" data-bs-dismiss="alert" aria-label="Close"><span class="mdi mdi-close" aria-hidden="true"></span></button>
            <strong>Error!</strong> <?= esc($err) ?>
        </div>
    </div>
<?php endif ?>
