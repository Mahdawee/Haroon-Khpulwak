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
                <span class="font-weight-bold mr-4"><?= _lang($__language,'assets__breadcrums_edit'); ?></span>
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
                            <form id="assets-form" action="<?php echo url('/asset/update/').'/'.$asset['uid']; ?>">
                                <?php echo csrf_field(); ?>
                                <div class="row">
                                    <div class="col-md-4">
                                        <?php
                                        if($calendar == 'english'){ ?>
                                            <div class="form-group">
                                                <label><?= _lang($__language,'assets__form_input_date'); ?></label>
                                                <input type="date" name="event_date" value="<?php echo date("Y-m-d",strtotime($asset['event_date'])); ?>" placeholder="<?= _lang($__language,'assets__form_input_date'); ?>" class="form-control custom-bg-input">
                                            </div>
                                        <?php } else{?>
                                            <div class="form-group">
                                                <label><?= _lang($__language,'assets__form_input_date'); ?></label>
                                                <input type="text" name="event_date" value="<?php echo display_true_date($asset['event_date']); ?>" placeholder="<?= _lang($__language,'assets__form_input_date'); ?>" class="form-control custom-bg-input persian-date">
                                            </div>
                                        <?php } ?>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label><?= _lang($__language,'assets__form_input_name'); ?></label>
                                            <input type="text" name="name" value="<?= $asset['name']; ?>" placeholder="<?= _lang($__language,'assets__form_input_name'); ?>" class="form-control custom-bg-input">
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label><?= _lang($__language,'assets__form_input_type'); ?></label>
                                            <select class="chosen-select form-control customSelect" name="type">
                                                <option value=""><?= _lang($__language,'assets__form_input_type'); ?></option>
                                                <option <?php if($asset['type'] == 'current_assets'){echo "selected='selected'";}?> value="current_assets"><?= _lang($__language,'assets__form_input_type_current_assets'); ?></option>
                                                <option <?php if($asset['type'] == 'fixed_assets'){echo "selected='selected'";}?> value="fixed_assets"><?= _lang($__language,'assets__form_input_type_fixed_assets'); ?></option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label><?= _lang($__language,'assets__form_input_category'); ?></label>
                                            <select class="chosen-select form-control customSelect" name="category">
                                                <option value=""><?= _lang($__language,'assets__form_input_category'); ?></option>
                                                <?php if($asset['type'] == 'current_assets'){?>
                                                    <option <?php if($asset['category'] == 'cash_in_safe'){ echo 'selected="selected"'; } ?> value="cash_in_safe"><?= _lang($__language,'assets__form_input_category_cash_in_safe'); ?></option>
                                                    <option <?php if($asset['category'] == 'claim_on_dab'){ echo 'selected="selected"'; } ?> value="claim_on_dab"><?= _lang($__language,'assets__form_input_category_claim_on_dab'); ?></option>
                                                    <option <?php if($asset['category'] == 'pre_payments'){ echo 'selected="selected"'; } ?> value="pre_payments"><?= _lang($__language,'assets__form_input_category_pre_payments'); ?></option>
                                                    <option <?php if($asset['category'] == 'pre_paid_purchases'){ echo 'selected="selected"'; } ?> value="pre_paid_purchases"><?= _lang($__language,'assets__form_input_category_pre_paid_purchases'); ?></option>
                                                    <option <?php if($asset['category'] == 'other_payments'){ echo 'selected="selected"'; } ?> value="other_payments"><?= _lang($__language,'assets__form_input_category_other_payments'); ?></option>
                                                <?php } ?>
                                                <?php if($asset['type'] == 'fixed_assets'){?>
                                                    <option <?php if($asset['category'] == 'malmos'){ echo 'selected="selected"'; } ?> value="malmos"><?= _lang($__language,'assets__form_input_category_malmos'); ?></option>
                                                    <option <?php if($asset['category'] == 'ghair_malmos'){ echo 'selected="selected"'; } ?> value="ghair_malmos"><?= _lang($__language,'assets__form_input_category_ghair_malmos'); ?></option>
                                                <?php } ?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label><?= _lang($__language,'assets__form_input_currency'); ?></label>
                                            <select class="chosen-select form-control customSelect" name="currency">
                                                <option value=""><?= _lang($__language,'assets__form_input_currency'); ?></option>
                                                <?php foreach($currencies as $currency):?>
                                                <option <?php if($asset['currency'] == $currency['uid']){echo "selected='selected'";}?> value="<?php echo $currency['uid']; ?>"><?php echo $currency['name']; ?></option>
                                            <?php endforeach;?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label><?= _lang($__language,'assets__form_input_rate'); ?></label>
                                            <input type="text" name="rate" value="<?= $asset['rate']; ?>" placeholder="<?= _lang($__language,'assets__form_input_rate'); ?>" class="form-control custom-bg-input">
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label><?= _lang($__language,'assets__form_input_kahish_rate'); ?></label>
                                            <input type="text" name="kahish_rate" value="<?= $asset['kahish_rate']; ?>" placeholder="<?= _lang($__language,'assets__form_input_kahish_rate'); ?>" class="form-control custom-bg-input">
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <label><?= _lang($__language,'assets__form_input_details'); ?></label>
                                        <input class="form-control custom-bg-input" name="details" placeholder="<?= _lang($__language,'assets__form_input_details_placeholder'); ?>" value="<?= $asset['details']; ?>">
                                    </div>
                                    
                                </div>

                                <div class="row">
                                    <div class="col-md-12 custom-col text-right">
                                        <div class="form-group">                             
                                            <button class="btn btn-success btn-shadow font-weight-bold" type="submit">
                                                <span class="svg-icon">
                                                    <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                                        <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                            <rect x="0" y="0" width="24" height="24"/>
                                                            <path d="M3,13.5 L19,12 L3,10.5 L3,3.7732928 C3,3.70255344 3.01501031,3.63261921 3.04403925,3.56811047 C3.15735832,3.3162903 3.45336217,3.20401298 3.70518234,3.31733205 L21.9867539,11.5440392 C22.098181,11.5941815 22.1873901,11.6833905 22.2375323,11.7948177 C22.3508514,12.0466378 22.2385741,12.3426417 21.9867539,12.4559608 L3.70518234,20.6826679 C3.64067359,20.7116969 3.57073936,20.7267072 3.5,20.7267072 C3.22385763,20.7267072 3,20.5028496 3,20.2267072 L3,13.5 Z" fill="#000000"/>
                                                        </g>
                                                    </svg>
                                                </span>
                                                <?= _lang($__language,'assets__form_input_update_button'); ?>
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