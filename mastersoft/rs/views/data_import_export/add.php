<!-- begin::Content--> 
<div class="content d-flex flex-column flex-column-fluid" id="kt_content">
    <!--begin::Subheader-->
    <div class="subheader py-2 py-lg-4 subheader-solid" id="kt_subheader">
        <div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
            <!--begin::Info-->
            <div class="d-flex align-items-center flex-wrap mr-2">
                <!--begin::Page Title-->
                <h5 class="text-dark font-weight-bold mt-2 mb-2 mr-5 fw-9"><a href="<?= url('/asset'); ?>" class="breadcrum-anchor"><?= _lang($__language,'assets__breadcrums_main'); ?></a></h5>
                <!--end::Page Title-->
                <!--begin::Actions-->
                <div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-4 bg-gray-200"></div>
                <span class="font-weight-bold mr-4"><?= _lang($__language,'assets__breadcrums_new'); ?></span>
                <!-- <a href="#" class="btn btn-light-warning font-weight-bolder btn-sm">Add New</a> -->
                <!--end::Actions-->
            </div>
            <!--end::Info-->
        </div>
    </div>

    <span id="assets-category" class="display-none"><?= _lang($__language,'assets__form_input_category'); ?></span>
    <span id="assets-category-malmos" class="display-none"><?= _lang($__language,'assets__form_input_category_malmos'); ?></span>
    <span id="assets-category-ghair-malmos" class="display-none"><?= _lang($__language,'assets__form_input_category_ghair_malmos'); ?></span>
    <span id="assets-category-cash-in-safe" class="display-none"><?= _lang($__language,'assets__form_input_category_cash_in_safe'); ?></span>
    <span id="assets-category-claim-on-dab" class="display-none"><?= _lang($__language,'assets__form_input_category_claim_on_dab'); ?></span>
    <span id="assets-category-pre-payments" class="display-none"><?= _lang($__language,'assets__form_input_category_pre_payments'); ?></span>
    <span id="assets-category-pre-paid-purchases" class="display-none"><?= _lang($__language,'assets__form_input_category_pre_paid_purchases'); ?></span>
    <span id="assets-category-other-payments" class="display-none"><?= _lang($__language,'assets__form_input_category_other_payments'); ?></span>

    <!--end::Subheader-->
    <!--begin::Entry-->
    <div class="d-flex flex-column-fluid">
        <!--begin::Container-->
        <div class="container-fluid">
            <!--begin::Dashboard-->
            <!--begin::Row-->
            <div class="row custom-styling-main-wrapper">
                <div class="col-md-12">
                    <div class="card card-custom">
                        
                        <div class="card-body">
                            <form id="assets-form" action="<?php echo url('/asset/save');?>">
                                <?php echo csrf_field(); ?>
                                <div class="row">
                                    <div class="col-md-4">
                                        <?php
                                        if($calendar == 'english'){ ?>
                                            <div class="form-group">
                                                <label><?= _lang($__language,'assets__form_input_date'); ?></label>
                                                <input type="date" name="event_date" value="<?php echo date("Y-m-d"); ?>" placeholder="<?= _lang($__language,'assets__form_input_date'); ?>" class="form-control custom-bg-input">
                                            </div>
                                        <?php } else{?>
                                            <div class="form-group">
                                                <label><?= _lang($__language,'assets__form_input_date'); ?></label>
                                                <input type="text" name="event_date" value="<?php echo display_true_date(date("Y/m/d")); ?>" placeholder="<?= _lang($__language,'assets__form_input_date'); ?>" class="form-control custom-bg-input persian-date">
                                            </div>
                                        <?php } ?>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label><?= _lang($__language,'assets__form_input_name'); ?></label>
                                            <input type="text" name="name" placeholder="<?= _lang($__language,'assets__form_input_name'); ?>" class="form-control custom-bg-input">
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label><?= _lang($__language,'assets__form_input_type'); ?></label>
                                            <select class="chosen-select form-control customSelect" name="type">
                                                <option value=""><?= _lang($__language,'assets__form_input_type'); ?></option>
                                                <option value="current_assets"><?= _lang($__language,'assets__form_input_type_current_assets'); ?></option>
                                                <option value="fixed_assets"><?= _lang($__language,'assets__form_input_type_fixed_assets'); ?></option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label><?= _lang($__language,'assets__form_input_category'); ?></label>
                                            <select class="chosen-select form-control customSelect" name="category">
                                                <option value=""><?= _lang($__language,'assets__form_input_category'); ?></option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label><?= _lang($__language,'assets__form_input_currency'); ?></label>
                                            <select class="chosen-select form-control customSelect" name="currency">
                                                <option value=""><?= _lang($__language,'assets__form_input_currency'); ?></option>
                                                <?php foreach($currencies as $currency):?>
                                                <option value="<?php echo $currency['uid']; ?>"><?php echo $currency['name']; ?></option>
                                            <?php endforeach;?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label><?= _lang($__language,'assets__form_input_rate'); ?></label>
                                            <input type="text" name="rate" placeholder="<?= _lang($__language,'assets__form_input_rate'); ?>" class="form-control custom-bg-input">
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label><?= _lang($__language,'assets__form_input_kahish_rate'); ?></label>
                                            <input type="text" name="kahish_rate" placeholder="<?= _lang($__language,'assets__form_input_kahish_rate'); ?>" class="form-control custom-bg-input">
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <label><?= _lang($__language,'assets__form_input_details'); ?></label>
                                        <input class="form-control custom-bg-input" name="details" placeholder="<?= _lang($__language,'assets__form_input_details_placeholder'); ?>">
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-12 custom-col text-right">
                                        <div class="form-group">                             
                                            <button class="btn btn-success btn-shadow font-weight-bold" type="submit">
                                                <span class="svg-icon svg-icon-white svg-icon-2x"><!--begin::Svg Icon | path:C:\wamp64\www\keenthemes\themes\metronic\theme\html\demo1\dist/../src/media/svg/icons\Code\Plus.svg--><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                                    <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                        <rect x="0" y="0" width="24" height="24"/>
                                                        <circle fill="#000000" opacity="0.3" cx="12" cy="12" r="10"/>
                                                        <path d="M11,11 L11,7 C11,6.44771525 11.4477153,6 12,6 C12.5522847,6 13,6.44771525 13,7 L13,11 L17,11 C17.5522847,11 18,11.4477153 18,12 C18,12.5522847 17.5522847,13 17,13 L13,13 L13,17 C13,17.5522847 12.5522847,18 12,18 C11.4477153,18 11,17.5522847 11,17 L11,13 L7,13 C6.44771525,13 6,12.5522847 6,12 C6,11.4477153 6.44771525,11 7,11 L11,11 Z" fill="#000000"/>
                                                    </g>
                                                </svg><!--end::Svg Icon--></span>
                                                <?= _lang($__language,'assets__form_input_save_button'); ?>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <!--end::Row-->
            
            <!--end::Dashboard-->
        </div>
        <!--end::Container-->
    </div>
    <!--end::Entry-->
</div>
<!--end::Content