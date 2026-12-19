<!-- begin::Content--> 
<div class="content d-flex flex-column flex-column-fluid" id="kt_content">
    <!--begin::Subheader-->
    <div class="subheader py-2 py-lg-4 subheader-solid" id="kt_subheader">
        <div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
            <!--begin::Info-->
            <div class="d-flex align-items-center flex-wrap mr-2">
                <!--begin::Page Title-->
                <h5 class="text-dark font-weight-bold mt-2 mb-2 mr-5 fw-9"><a href="<?= url('/exchange'); ?>" class="breadcrum-anchor"><?= _lang($__language,'exchange__breadcrums_main'); ?></a></h5>
                <!--end::Page Title-->
                <!--begin::Actions-->
                <div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-4 bg-gray-200"></div>
                <span class="font-weight-bold mr-4"><?= _lang($__language,'exchange__breadcrums_new'); ?></span>
                <a href="javascript:void(0)" class="btn btn-light-danger btn-sm mr-3 exchange-form-info-btn"><i class="flaticon2-plus icon-sm"></i><?= _lang($__language,'exchange__form_input_title_button_title'); ?></a>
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
                            <form id="exchange-form" action="<?php echo url('/exchange/save');?>">
                                <input type="hidden" name="company_account_ex" value="<?= $company_account; ?>">
                                <?php echo csrf_field(); ?>
                                <?php if(user_list_type() == 'black_list'){?>
                                    <div class="row" id="exchange_customer_balane_row" style="display: none; border-bottom: 1px solid lightgray; margin-bottom: 5px;">
                                        <div class="col-md-6"><h6 style="width: 60%; color: red; float: left;"><?= _lang($__language,'exchange__form_purchase_account_balance'); ?></h6><span id="exchange_purchase_account_span" style="font-weight: 600; position: relative; bottom: 4px; font-size: 16px;"></span></div>
                                        <div class="col-md-6"><h6 style="width: 50%;  color: red; float: left;"><?= _lang($__language,'exchange__form_sale_account_balance'); ?></h6><span id="exchange_sale_account_span" style="font-weight: 600; position: relative; bottom: 4px; font-size: 16px;"></span></div>
                                    </div>
                                <?php } ?>

                                <div class="row">
                                    <div class="col-md-4 exchange-form-info-col display-none">
                                        <div class="form-group">
                                            <label><?= _lang($__language,'exchange__form_input_sender_info_name'); ?></label>
                                            <input type="text" name="customer_info_name" class="form-control custom-bg-input">
                                        </div>
                                    </div>

                                    <div class="col-md-4 exchange-form-info-col display-none">
                                        <div class="form-group">
                                            <label><?= _lang($__language,'exchange__form_input_sender_info_father_name'); ?></label>
                                            <input type="text" name="customer_info_father_name" class="form-control custom-bg-input">
                                        </div>
                                    </div>

                                    <div class="col-md-4 exchange-form-info-col display-none">
                                        <div class="form-group">
                                            <label><?= _lang($__language,'exchange__form_input_sender_info_mobile'); ?></label>
                                            <input type="text" name="customer_info_mobile" class="form-control custom-bg-input">
                                        </div>
                                    </div>

                                    <div class="col-md-4 exchange-form-info-col display-none">
                                        <div class="form-group">
                                            <label><?= _lang($__language,'exchange__form_input_sender_info_address'); ?></label>
                                            <input type="text" name="customer_info_address" class="form-control custom-bg-input">
                                        </div>
                                    </div>

                                    <div class="col-md-4 exchange-form-info-col display-none">
                                        <div class="form-group">
                                            <label><?= _lang($__language,'exchange__form_input_sender_info_tazkira'); ?></label>
                                            <input type="text" name="customer_info_tazkira" class="form-control custom-bg-input">
                                        </div>
                                    </div>
                                    <div class="col-md-4 exchange-form-info-col display-none">
                                        <div class="form-group">
                                            <label><?= _lang($__language,'exchange__form_input_sender_info_source_of_income'); ?></label>
                                            <input type="text" name="source_of_income" class="form-control custom-bg-input">
                                        </div>
                                    </div>

                                    <div class="col-md-4 exchange-form-info-col display-none">
                                        <div class="form-group">
                                            <label><?= _lang($__language,'exchange__form_input_sender_info_goal_of_exchange'); ?></label>
                                            <input type="text" name="goal_of_exchange" class="form-control custom-bg-input">
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label><?= _lang($__language,'exchange__form_exchange_type'); ?></label>  
                                            <select class="chosen-select form-control customSelect form-custom-select" name="exchange_type">
                                                <option value="cash_exchange"><?= _lang($__language,'exchange__form_exchange_type_cash'); ?></option>
                                                <option value="account_exchange"><?= _lang($__language,'exchange__form_exchange_type_account'); ?></option>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label><?= _lang($__language,'exchange__form_exchange_type_transaction'); ?></label>  
                                            <select class="chosen-select form-control customSelect form-custom-select" name="sale_purchase_ex">
                                                <option value="purchase"><?= _lang($__language,'exchange__form_transaction_type_purchase'); ?></option>
                                                <option value="sale"><?= _lang($__language,'exchange__form_transaction_type_sale'); ?></option>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <?php
                                        if($calendar == 'english'){ ?>
                                            <div class="form-group">
                                                <label><?= _lang($__language,'exchange__form_input_date'); ?></label>
                                                <input type="date" name="exchange_date" placeholder="<?= _lang($__language,'exchange__form_input_date_placeholder'); ?>" class="form-control custom-bg-input" value="<?php echo date("Y-m-d"); ?>">
                                            </div>
                                        <?php } else{?>
                                            <div class="form-group">
                                                <label><?= _lang($__language,'exchange__form_input_date'); ?></label>
                                                <input type="text" name="exchange_date" placeholder="<?= _lang($__language,'exchange__form_input_date_placeholder'); ?>" class="form-control custom-bg-input persian-date" value="<?php echo display_true_date(date("Y/m/d")); ?>">
                                            </div>
                                        <?php } ?>
                                    </div>


                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label><?= _lang($__language,'exchange__form_input_purchase_currency'); ?></label>
                                            <select class="chosen-select form-control customSelect form-custom-select" name="purchase_currency" id="exchange_purchase_currency">
                                                <option value=""><?= _lang($__language,'exchange__form_input_purchase_currency_placeholder'); ?></option>
                                                <?php foreach($currencies as $currency):?>
                                                <option value="<?php echo $currency['uid']; ?>"><?php echo $currency['name']; ?></option>
                                            <?php endforeach;?>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label><?= _lang($__language,'exchange__form_input_rate'); ?></label>
                                            <input type="text" name="rate" placeholder="<?= _lang($__language,'exchange__form_input_rate_placeholder'); ?>" class="form-control custom-bg-input exchange_rate">
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label><?= _lang($__language,'exchange__form_input_sale_currency'); ?></label>
                                            <select class="chosen-select form-control customSelect form-custom-select" name="sale_currency" id="exchange_sale_currency">
                                                <option value=""><?= _lang($__language,'exchange__form_input_sale_currency_placeholder'); ?></option>
                                                <?php foreach($currencies as $currency):?>
                                                <option value="<?php echo $currency['uid']; ?>"><?php echo $currency['name']; ?></option>
                                            <?php endforeach;?>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label><?= _lang($__language,'exchange__form_input_purchase_amount'); ?></label>
                                            <input type="text" name="purchase_amount" placeholder="<?= _lang($__language,'exchange__form_input_purchase_amount_placeholder'); ?>" class="form-control custom-bg-input exchange_purchase_amount">
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label><?= _lang($__language,'exchange__form_input_rate_calculation'); ?></label>  
                                            <select class="chosen-select form-control customSelect form-custom-select" name="exchange_calculation_type">
                                                <option value="multiply_exchange"><?= _lang($__language,'exchange__form_input_rate_multiply'); ?></option>
                                                <option value="divide_exchange"><?= _lang($__language,'exchange__form_input_rate_divide'); ?></option>
                                            </select>
                                        </div>
                                    </div>                                    
                                    
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label><?= _lang($__language,'exchange__form_input_sale_amount'); ?></label>
                                            <input type="text" name="sale_amount" placeholder="<?= _lang($__language,'exchange__form_input_sale_amount_placeholder'); ?>" class="form-control custom-bg-input exchange_sale_amount">
                                        </div>
                                    </div>

                                    <div class="col-md-4 exchange_purchase_account_col exchange_account_row" style="display: none;">
                                        <div class="form-group">
                                            <label style="display: block;"><?= _lang($__language,'exchange__form_input_purchase_account'); ?></label>
                                            <select class="chosen-select form-control customSelect form-custom-select" name="purchase_account" id="exchange_purchase_account">
                                                <option value=""><?= _lang($__language,'exchange__form_input_purchase_account_placeholder'); ?></option>
                                                <?php foreach($customers as $customer):?>
                                                <option value="<?php echo $customer['uid']; ?>"><?php echo $customer['account']." (".customer_name($customer['uid']).")"; ?></option>
                                            <?php endforeach;?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-4 exchange_sale_account_col exchange_account_row" style="display: none;">
                                        <div class="form-group">
                                            <label style="display: block;"><?= _lang($__language,'exchange__form_input_sale_account'); ?></label>
                                            <select class="chosen-select form-control customSelect form-custom-select" name="sale_account" id="exchange_sale_account">
                                                <option value=""><?= _lang($__language,'exchange__form_input_sale_account_placeholder'); ?></option>
                                                <?php foreach($customers as $customer):?>
                                                <option value="<?php echo $customer['uid']; ?>"><?php echo $customer['account']." (".customer_name($customer['uid']).")"; ?></option>
                                            <?php endforeach;?>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-md-4 form-group">
                                        <label><?= _lang($__language,'exchange__form_input_details'); ?></label>
                                        <input class="form-control custom-bg-input" name="description" placeholder="<?= _lang($__language,'exchange__form_input_details_placeholder'); ?>">
                                    </div>
                                    <div class="col-md-4 hawala_doc_col">
                                        <div class="form-group">
                                            <label><?= _lang($__language,'exchange__form_input_document'); ?></label>
                                            <div class="body">
                                                <input type="file" class="dropify" name="exchange_doc">
                                            </div>
                                        </div>
                                    </div>

                                </div>

                                <div class="row alert alert-custom alert-light-warning fade show p-3 m-0">

                                    <div class="col-md-12">
                                        <div class="alert-icon">
                                            <i class="flaticon-warning"></i>
                                            <span class="text-warning"><?= _lang($__language,'exchange__form_alert_info_title'); ?></span>
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-12 text-right">
                                        <a class="btn btn-danger btn-shadow font-weight-bold url-elem" href="<?php echo url('/exchange'); ?>"><?= _lang($__language,'exchange__form_input_cancel_button'); ?></a>
                                        <button class="btn btn-success btn-shadow font-weight-bold" type="submit">
                                            <span class="svg-icon svg-icon-white svg-icon-2x"><!--begin::Svg Icon | path:C:\wamp64\www\keenthemes\themes\metronic\theme\html\demo1\dist/../src/media/svg/icons\Code\Plus.svg--><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                                <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                    <rect x="0" y="0" width="24" height="24"/>
                                                    <circle fill="#000000" opacity="0.3" cx="12" cy="12" r="10"/>
                                                    <path d="M11,11 L11,7 C11,6.44771525 11.4477153,6 12,6 C12.5522847,6 13,6.44771525 13,7 L13,11 L17,11 C17.5522847,11 18,11.4477153 18,12 C18,12.5522847 17.5522847,13 17,13 L13,13 L13,17 C13,17.5522847 12.5522847,18 12,18 C11.4477153,18 11,17.5522847 11,17 L11,13 L7,13 C6.44771525,13 6,12.5522847 6,12 C6,11.4477153 6.44771525,11 7,11 L11,11 Z" fill="#000000"/>
                                                </g>
                                            </svg><!--end::Svg Icon--></span>
                                            <?= _lang($__language,'exchange__form_input_save_button'); ?>
                                        </button>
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
<!--end::Content -->