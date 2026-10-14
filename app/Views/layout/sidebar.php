<nav class="be-right-sidebar">
    <div class="sb-content">
        <div class="tab-navigation">
            <ul class="nav nav-tabs nav-justified" role="tablist">
                <li class="nav-item" role="presentation"><a class="nav-link active" href="#tab3" aria-controls="tab3" role="tab" data-bs-toggle="tab">Configuraciones</a></li>
            </ul>
        </div>
        <div class="tab-panel">
            <div class="tab-content">
                <div class="tab-pane tab-settings active" id="tab3" role="tabpanel">
                    <div class="settings-wrapper">
                        <div class="be-scroller-settings"><span class="category-title">General</span>
                            <ul class="settings-list">
                                <li>
                                    <div class="row">
                                        <div class="col-lg-6">
                                            <h4>Cambio al día</h4>
                                        </div>
                                        <div class="col-lg-6">
                                            <h4>Q. <?= esc((string) session('cambio')) ?></h4>
                                        </div>
                                    </div>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</nav>
