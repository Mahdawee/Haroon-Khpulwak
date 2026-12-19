<!-- begin::Content--> 
<div class="content d-flex flex-column flex-column-fluid" id="kt_content">
    <!--begin::Subheader-->
    <div class="subheader py-2 py-lg-4 subheader-solid" id="kt_subheader">
        <div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
            <!--begin::Info-->
            <div class="d-flex align-items-center flex-wrap mr-2">
                <!--begin::Page Title-->
                <h5 class="text-dark font-weight-bold mt-2 mb-2 mr-5 fw-9"><a href="<?= url('/expenses'); ?>" class="breadcrum-anchor"><?= _lang($__language,'expenses__breadcrums_main'); ?></a></h5>
                <!--end::Page Title-->
                <!--begin::Actions-->
                <div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-4 bg-gray-200"></div>
                <span class="font-weight-bold mr-4"><?= _lang($__language,'expenses__breadcrums_new'); ?></span>
                <!-- <a href="#" class="btn btn-light-warning font-weight-bolder btn-sm">Add New</a> -->
                <!--end::Actions-->
            </div>
            <!--end::Info-->
        </div>
    </div>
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
                            <form id="expense-form" action="<?php echo url('/expenses/save');?>">
                                <?php echo csrf_field(); ?>
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label><?= _lang($__language,'expenses__form_type'); ?></label>  
                                            <select class="chosen-select form-control customSelect form-custom-select" name="expense_type">
                                                <option value="simple_expense"><?= _lang($__language,'expenses__form_type_simple'); ?></option>
                                                <option value="exchange_expense"><?= _lang($__language,'expenses__form_type_exchange'); ?></option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <?php
                                        if($calendar == 'english'){ ?>
                                            <div class="form-group">
                                                <label><?= _lang($__language,'expenses__form_input_date'); ?></label>
                                                <input type="date" name="expense_date" value="<?php echo date("Y-m-d"); ?>" placeholder="<?= _lang($__language,'expenses__form_input_date_placeholder'); ?>" class="form-control custom-bg-input">
                                            </div>
                                        <?php } else{?>
                                            <div class="form-group">
                                                <label><?= _lang($__language,'expenses__form_input_date'); ?></label>
                                                <input type="text" name="expense_date" value="<?php echo display_true_date(date("Y/m/d")); ?>" placeholder="<?= _lang($__language,'expenses__form_input_date_placeholder'); ?>" class="form-control custom-bg-input persian-date">
                                            </div>
                                        <?php } ?>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label><?= _lang($__language,'expenses__form_input_name'); ?></label>
                                            <input type="text" name="expense_title" placeholder="<?= _lang($__language,'expenses__form_input_name_placeholder'); ?>" class="form-control custom-bg-input">
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label><?= _lang($__language,'expenses__form_input_category'); ?></label>
                                            <select class="chosen-select form-control customSelect" name="expense_category">
                                                <option value=""><?= _lang($__language,'expenses__form_input_category_placeholder'); ?></option>
                                                <?php foreach($categories as $category):?>
                                                <option value="<?php echo $category['uid']; ?>"><?php echo $category['name']; ?></option>
                                            <?php endforeach;?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label><?= _lang($__language,'expenses__form_input_currency'); ?></label>
                                            <select class="chosen-select form-control customSelect" name="expense_currency_1">
                                                <option value=""><?= _lang($__language,'expenses__form_input_currency_placeholder'); ?></option>
                                                <?php foreach($currencies as $currency):?>
                                                <option value="<?php echo $currency['uid']; ?>"><?php echo $currency['name']; ?></option>
                                            <?php endforeach;?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label><?= _lang($__language,'expenses__form_input_amount'); ?></label>
                                            <input type="text" name="expense_amount_1" placeholder="<?= _lang($__language,'expenses__form_input_amount_placeholder'); ?>" class="form-control custom-bg-input">
                                        </div>
                                    </div>

                                    <div class="col-md-4 expense_exchange_row" style="display: none;">
                                        <div class="form-group">
                                            <label><?= _lang($__language,'expenses__form_input_exchange_currency'); ?></label>
                                            <select class="chosen-select form-control customSelect" name="expense_currency_2">
                                                <option value=""><?= _lang($__language,'expenses__form_input_exchange_currency_placeholder'); ?></option>
                                                <?php foreach($currencies as $currency):?>
                                                <option value="<?php echo $currency['uid']; ?>"><?php echo $currency['name']; ?></option>
                                            <?php endforeach;?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-4 expense_exchange_row" style="display: none;">
                                        <div class="form-group">
                                            <label><?= _lang($__language,'expenses__form_input_exchange_amount'); ?></label>
                                            <input type="text" name="expense_amount_2" placeholder="<?= _lang($__language,'expenses__form_input_exchange_amount_placeholder'); ?>" class="form-control custom-bg-input">
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <label><?= _lang($__language,'expenses__form_input_details'); ?></label>
                                        <input class="form-control custom-bg-input" name="description" placeholder="<?= _lang($__language,'expenses__form_input_details_placeholder'); ?>">
                                    </div>

                                    <div class="col-md-12">
                                        <div class="row alert alert-custom alert-light-warning fade show p-3 m-0 mt-6">

                                            <div class="col-md-12">
                                                <div class="alert-icon">
                                                    <i class="flaticon-warning"></i>&nbsp;&nbsp;
                                                    <span class="text-warning"><?= _lang($__language,'expenses__form_alert_info_title'); ?></span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    
                                </div>

                                <div class="row">
                                    <div class="col-md-12 text-right">
                                        <div class="form-group">                             
                                            <button class="btn btn-success btn-shadow font-weight-bold" type="submit">
                                                <span class="svg-icon svg-icon-white svg-icon-2x"><!--begin::Svg Icon | path:C:\wamp64\www\keenthemes\themes\metronic\theme\html\demo1\dist/../src/media/svg/icons\Code\Plus.svg--><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                                    <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                        <rect x="0" y="0" width="24" height="24"/>
                                                        <circle fill="#000000" opacity="0.3" cx="12" cy="12" r="10"/>
                                                        <path d="M11,11 L11,7 C11,6.44771525 11.4477153,6 12,6 C12.5522847,6 13,6.44771525 13,7 L13,11 L17,11 C17.5522847,11 18,11.4477153 18,12 C18,12.5522847 17.5522847,13 17,13 L13,13 L13,17 C13,17.5522847 12.5522847,18 12,18 C11.4477153,18 11,17.5522847 11,17 L11,13 L7,13 C6.44771525,13 6,12.5522847 6,12 C6,11.4477153 6.44771525,11 7,11 L11,11 Z" fill="#000000"/>
                                                    </g>
                                                </svg><!--end::Svg Icon--></span>
                                                <?= _lang($__language,'expenses__form_input_save_button'); ?>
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