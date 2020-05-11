<div class="main-content container-fluid">
    <div class="row wizard-row">
        <div class="col-md-12 fuelux">
            <div class="block-wizard">
                <div class="wizard wizard-ux" id="wizard1">
                    <div class="steps-container">
                        <ul class="steps">
                            <li class="active" data-step="1">Step 1<span class="chevron"></span></li>
                            <li data-step="2">Step 2<span class="chevron"></span></li>
                            <li data-step="3">Step 3<span class="chevron"></span></li>
                        </ul>
                    </div>
                    <div class="actions">
                        <button class="btn btn-xs btn-prev btn-secondary" type="button"><i class="icon mdi mdi-chevron-left"></i> Prev</button>
                        <button class="btn btn-xs btn-next btn-secondary" type="button" data-last="Finish">Next<i class="icon mdi mdi-chevron-right"></i></button>
                    </div>
                    <div class="step-content">
                        <div class="step-pane active" data-step="1">
                            <div class="container p-0">
                                <form class="form-horizontal group-border-dashed" action="#" data-parsley-namespace="data-parsley-" data-parsley-validate="" novalidate="">
                                    <div class="form-group row">
                                        <div class="col-sm-7">
                                            <h3 class="wizard-title">User Info</h3>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-12 col-sm-3 col-form-label text-left text-sm-right">User Name</label>
                                        <div class="col-12 col-sm-8 col-lg-6">
                                            <input class="form-control" type="text" placeholder="User name">
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-12 col-sm-3 col-form-label text-left text-sm-right">E-Mail</label>
                                        <div class="col-12 col-sm-8 col-lg-6">
                                            <input class="form-control" type="text" placeholder="User E-Mail">
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-12 col-sm-3 col-form-label text-left text-sm-right">Password</label>
                                        <div class="col-12 col-sm-8 col-lg-6">
                                            <input class="form-control" type="password" placeholder="Enter your password">
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-12 col-sm-3 col-form-label text-left text-sm-right">Verify Password</label>
                                        <div class="col-12 col-sm-8 col-lg-6">
                                            <input class="form-control" type="password" placeholder="Enter your password again">
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <div class="offset-sm-2 col-sm-10">
                                            <button class="btn btn-secondary btn-space">Cancel</button>
                                            <button class="btn btn-primary btn-space wizard-next" data-wizard="#wizard1">Next Step</button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                        <div class="step-pane" data-step="2">
                            <form class="group-border-dashed" action="#" data-parsley-namespace="data-parsley-" data-parsley-validate="" novalidate="">
                                <div class="form-group row">
                                    <div class="col-sm-7">
                                        <h3 class="wizard-title">Notifications</h3>
                                    </div>
                                </div>
                                <div class="form-group row align-items-center">
                                    <div class="col-sm-7">
                                        <label class="col-form-label">E-Mail Notifications</label>
                                        <p>This option allow you to recieve email notifications by us.</p>
                                    </div>
                                    <div class="col-sm-3">
                                        <div class="switch-button">
                                            <input type="checkbox" checked="" name="swt1" id="swt1"><span>
                                                <label for="swt1"></label></span>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group row align-items-center">
                                    <div class="col-sm-7">
                                        <label class="col-form-label">Phone Notifications</label>
                                        <p>Allow us to send phone notifications to your cell phone.</p>
                                    </div>
                                    <div class="col-sm-3">
                                        <div class="switch-button">
                                            <input type="checkbox" checked="" name="swt2" id="swt2"><span>
                                                <label for="swt2"></label></span>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group row align-items-center">
                                    <div class="col-sm-7">
                                        <label class="col-form-label">Global Notifications</label>
                                        <p>Allow us to send notifications to your dashboard.</p>
                                    </div>
                                    <div class="col-sm-3">
                                        <div class="switch-button">
                                            <input type="checkbox" checked="" name="swt3" id="swt3"><span>
                                                <label for="swt3"></label></span>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <div class="col-sm-12">
                                        <button class="btn btn-secondary btn-space wizard-previous" data-wizard="#wizard1">Previous</button>
                                        <button class="btn btn-primary btn-space wizard-next" data-wizard="#wizard1">Next Step</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                        <div class="step-pane" data-step="3">
                            <form class="form-horizontal group-border-dashed" action="#" data-parsley-namespace="data-parsley-" data-parsley-validate="" novalidate="">
                                <div class="form-group row">
                                    <div class="col-sm-7">
                                        <h3 class="wizard-title">Configuration</h3>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <div class="col-sm-6">
                                        <label class="col-form-label">Buy Credits: <span id="credits">$30</span></label>
                                        <p>This option allow you to buy an amount of credits.</p>
                                        <input class="bslider form-control" id="credit_slider" type="text" value="30">
                                    </div>
                                    <div class="col-sm-6">
                                        <label class="col-form-label">Change Plan</label>
                                        <p>Change your plan many times as you want.</p>
                                        <select class="select2">
                                            <optgroup label="Personal">
                                                <option value="p1">Basic</option>
                                                <option value="p2">Medium</option>
                                            </optgroup>
                                            <optgroup label="Company">
                                                <option value="p3">Standard</option>
                                                <option value="p4">Silver</option>
                                                <option value="p5">Gold</option>
                                            </optgroup>
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <div class="col-sm-6">
                                        <label class="col-form-label">Payment Rate: <span id="rate">5%</span></label>
                                        <p>Choose your payment rate to calculate how much money you will recieve.</p>
                                        <input class="bslider form-control" id="rate_slider" data-slider-min="0" data-slider-max="100" type="text" value="5">
                                    </div>
                                    <div class="col-sm-6">
                                        <label class="col-form-label">Keywords</label>
                                        <p>Write your keywords to do a successful SEO with web search engines.</p>
                                        <select class="tags" multiple="">
                                            <option value="1">Twitter</option>
                                            <option value="2">Google</option>
                                            <option value="3">Facebook</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <div class="col-sm-12">
                                        <button class="btn btn-secondary btn-space wizard-previous" data-wizard="#wizard1">Previous</button>
                                        <button class="btn btn-success btn-space wizard-next" data-wizard="#wizard1">Complete</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>