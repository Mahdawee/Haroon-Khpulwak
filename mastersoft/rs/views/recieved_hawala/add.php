<div class="content d-flex flex-column flex-column-fluid" id="kt_content">
    <div class="subheader py-2 py-lg-4 subheader-solid" id="kt_subheader">
        <div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
            <!--begin::Info-->
            <div class="d-flex align-items-center flex-wrap mr-2">
                <!--begin::Page Title-->
                <h5 class="text-dark font-weight-bold mt-2 mb-2 mr-5 fw-9"><a href="<?= url('/recieved_hawala'); ?>" class="breadcrum-anchor"><?= _lang($__language,'received_hawala__breadcrums_main'); ?></a></h5>
                <!--end::Page Title-->
                <!--begin::Actions-->
                <div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-4 bg-gray-200"></div>
                <span class="font-weight-bold mr-4"><?= _lang($__language,'received_hawala__breadcrums_new'); ?></span>
                <!-- <a href="#" class="btn btn-light-warning font-weight-bolder btn-sm">Add New</a> -->
                <!--end::Actions-->
            </div>
            <!--end::Info-->
        </div>
    </div>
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
                            <div class="row">
                                <div class="col-md-12">

                                    <form id="recieved-hawala-form" action="<?php echo url('/recieved_hawala/save');?>">
                                        <?php echo csrf_field(); ?>

                                        <?php if(user_list_type() == 'black_list'){?>
                                        <div class="row" style="border-bottom: 1px solid lightgray; margin-bottom: 5px;">
                                            <div class="col-md-6"><h6 style="width: 60%; color: red; float: left;"><?= _lang($__language,'received_hawala__form_from_account_balance'); ?></h6><span id="recieved_hawala_purchase_account_span" style="font-weight: 600; position: relative; bottom: 4px; font-size: 16px;"></span></div>
                                            <div class="col-md-6"><h6 style="width: 50%;  color: red; float: left;"><?= _lang($__language,'received_hawala__form_to_account_balance'); ?></h6><span id="recieved_hawala_sale_account_span" style="font-weight: 600; position: relative; bottom: 4px; font-size: 16px;"></span></div>
                                        </div>
                                        <?php } ?>
                                        <div class="row">
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label><?= _lang($__language,'received_hawala__form_transaction_type'); ?></label>  
                                                    <select class="chosen-select form-control customSelect form-custom-select" name="rec_hawala_type">
                                                        <option value="rec_hawala_without_account"><?= _lang($__language,'received_hawala__form_transaction_type_cash'); ?></option>
                                                        <option value="rec_hawala_with_account"><?= _lang($__language,'received_hawala__form_transaction_type_account'); ?></option>
                                                    </select>
                                                </div>
                                            </div>

                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label><?= _lang($__language,'received_hawala__form_transaction_type'); ?></label>  
                                                    <select class="chosen-select form-control customSelect form-custom-select" name="hawala_is_rate">
                                                        <option value="exchange"><?= _lang($__language,'received_hawala__form_is_rate_exchange'); ?></option>
                                                        <option value="simple"><?= _lang($__language,'received_hawala__form_is_rate_simple'); ?></option>
                                                    </select>
                                                </div>
                                            </div>

                                            <div class="col-md-3">
                                                <?php
                                                if($calendar == 'english'){ ?>
                                                    <div class="form-group">
                                                        <label><?= _lang($__language,'received_hawala__form_input_date'); ?></label>
                                                        <input type="date" name="rec_hawala_date" placeholder="<?= _lang($__language,'received_hawala__form_input_date_placeholder'); ?>" class="form-control custom-bg-input" value="<?php echo date("Y-m-d"); ?>">
                                                    </div>
                                                <?php } else{?>
                                                    <div class="form-group">
                                                        <label><?= _lang($__language,'received_hawala__form_input_date'); ?></label>
                                                        <input type="text" name="rec_hawala_date" placeholder="<?= _lang($__language,'received_hawala__form_input_date_placeholder'); ?>" class="form-control custom-bg-input persian-date" value="<?php echo display_true_date(date("Y/m/d")); ?>">
                                                    </div>
                                                <?php } ?>
                                            </div>

                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label><?= _lang($__language,'received_hawala__form_input_hawala_number'); ?></label>
                                                    <input type="text" name="rec_hawala_num" placeholder="<?= _lang($__language,'received_hawala__form_input_hawala_number_placeholder'); ?>" class="form-control custom-bg-input rec_hawala_elm_input" value="<?= $hawala_num; ?>">
                                                </div>
                                            </div>

                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label><?= _lang($__language,'received_hawala__form_input_sender'); ?>
                                                        <a href="javascript:void(0)" style="height: calc(0.75em + 1.1rem + 2px); width: calc(0.75em + 1.1rem + 2px);" title="<?= _lang($__language,'sent_hawala__form_input_title_add_more_info'); ?>" class="btn btn-icon btn-light-warning btn-sm mr-2 sender-more-info-btn-rec-hawala">
                                                            <i class="flaticon2-plus"></i>
                                                        </a>
                                                    </label>
                                                    <input type="text" name="sender_name" placeholder="<?= _lang($__language,'received_hawala__form_input_sender_placeholder'); ?>" class="form-control custom-bg-input">
                                                </div>
                                            </div>

                                            <div class="col-md-3 received-hawala-sender-info-col display-none">
                                                <div class="form-group">
                                                    <label><?= _lang($__language,'received_hawala__form_input_sender_info_name'); ?></label>
                                                    <input type="text" name="sender_info_name" class="form-control custom-bg-input">
                                                </div>
                                            </div>

                                            <div class="col-md-3 received-hawala-sender-info-col display-none">
                                                <div class="form-group">
                                                    <label><?= _lang($__language,'received_hawala__form_input_sender_info_father_name'); ?></label>
                                                    <input type="text" name="sender_info_father_name" class="form-control custom-bg-input">
                                                </div>
                                            </div>

                                            <div class="col-md-3 received-hawala-sender-info-col display-none">
                                                <div class="form-group">
                                                    <label><?= _lang($__language,'received_hawala__form_input_sender_info_mobile'); ?></label>
                                                    <input type="text" name="sender_info_mobile" class="form-control custom-bg-input">
                                                </div>
                                            </div>

                                            <div class="col-md-3 received-hawala-sender-info-col display-none">
                                                <div class="form-group">
                                                    <label><?= _lang($__language,'received_hawala__form_input_sender_info_address'); ?></label>
                                                    <input type="text" name="sender_info_address" class="form-control custom-bg-input">
                                                </div>
                                            </div>

                                            <div class="col-md-3 received-hawala-sender-info-col display-none">
                                                <div class="form-group">
                                                    <label><?= _lang($__language,'received_hawala__form_input_sender_info_tazkira'); ?></label>
                                                    <input type="text" name="sender_info_tazkira" class="form-control custom-bg-input">
                                                </div>
                                            </div>

                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label><?= _lang($__language,'received_hawala__form_input_receiver'); ?>
                                                        <a href="javascript:void(0)" style="height: calc(0.75em + 1.1rem + 2px); width: calc(0.75em + 1.1rem + 2px);" title="<?= _lang($__language,'received_hawala__form_input_title_add_more_info'); ?>" class="btn btn-icon btn-light-warning btn-sm mr-2 reciever-more-info-btn-rec-hawala">
                                                            <i class="flaticon2-plus"></i>
                                                        </a>
                                                    </label>
                                                    <input type="text" name="reciever_name" placeholder="<?= _lang($__language,'received_hawala__form_input_receiver_placeholder'); ?>" class="form-control custom-bg-input">
                                                </div>
                                            </div>

                                            <div class="col-md-3 received-hawala-reciever-info-col display-none">
                                                <div class="form-group">
                                                    <label><?= _lang($__language,'received_hawala__form_input_sender_info_name'); ?></label>
                                                    <input type="text" name="reciever_info_name" class="form-control custom-bg-input">
                                                </div>
                                            </div>

                                            <div class="col-md-3 received-hawala-reciever-info-col display-none">
                                                <div class="form-group">
                                                    <label><?= _lang($__language,'received_hawala__form_input_sender_info_father_name'); ?></label>
                                                    <input type="text" name="reciever_info_father_name" class="form-control custom-bg-input">
                                                </div>
                                            </div>

                                            <div class="col-md-3 received-hawala-reciever-info-col display-none">
                                                <div class="form-group">
                                                    <label><?= _lang($__language,'received_hawala__form_input_sender_info_mobile'); ?></label>
                                                    <input type="text" name="reciever_info_mobile" class="form-control custom-bg-input">
                                                </div>
                                            </div>

                                            <div class="col-md-3 received-hawala-reciever-info-col display-none">
                                                <div class="form-group">
                                                    <label><?= _lang($__language,'received_hawala__form_input_sender_info_address'); ?></label>
                                                    <input type="text" name="reciever_info_address" class="form-control custom-bg-input">
                                                </div>
                                            </div>

                                            <div class="col-md-3 received-hawala-reciever-info-col display-none">
                                                <div class="form-group">
                                                    <label><?= _lang($__language,'received_hawala__form_input_sender_info_tazkira'); ?></label>
                                                    <input type="text" name="reciever_info_tazkira" class="form-control custom-bg-input">
                                                </div>
                                            </div>

                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label><?= _lang($__language,'received_hawala__form_input_send_currency'); ?></label>
                                                    <select class="chosen-select form-control customSelect form-custom-select" name="send_currency" id="rec_hawala_send_currency">
                                                        <option value=""><?= _lang($__language,'received_hawala__form_input_send_currency_placeholder'); ?></option>
                                                        <?php foreach($currencies as $currency):?>
                                                        <option value="<?php echo $currency['uid']; ?>"><?php echo $currency['name']; ?></option>
                                                    <?php endforeach;?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label><?= _lang($__language,'received_hawala__form_input_send_amount'); ?></label>
                                                    <input type="text" name="send_amount" placeholder="<?= _lang($__language,'received_hawala__form_input_send_amount_placeholder'); ?>" class="form-control custom-bg-input">
                                                </div>
                                            </div>

                                            <div class="col-md-3 rec-hawala-rate-row">
                                                <div class="form-group">
                                                    <label><?= _lang($__language,'received_hawala__form_caluclation_type'); ?></label>  
                                                    <select class="chosen-select form-control customSelect form-custom-select" name="rec_hawala_calculation_type">
                                                        <option value="divide_rec_hawala"><?= _lang($__language,'received_hawala__form_caluclation_type_divide'); ?></option>
                                                        <option value="multiply_rec_hawala"><?= _lang($__language,'received_hawala__form_caluclation_type_multiply'); ?></option>
                                                    </select>
                                                </div>
                                            </div>

                                            <div class="col-md-3 rec-hawala-rate-row">
                                                <div class="form-group">
                                                    <label><?= _lang($__language,'received_hawala__form_input_rate'); ?></label>
                                                    <input type="text" name="rate" placeholder="<?= _lang($__language,'received_hawala__form_input_rate_placeholder'); ?>" class="form-control custom-bg-input">
                                                </div>
                                            </div>

                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label><?= _lang($__language,'received_hawala__form_input_rec_currency'); ?></label>
                                                    <select class="chosen-select form-control customSelect form-custom-select" name="rec_currency" id="rec_hawala_recieved_currency">
                                                        <option value=""><?= _lang($__language,'received_hawala__form_input_rec_currency_placeholder'); ?></option>
                                                        <?php foreach($currencies as $currency):?>
                                                        <option value="<?php echo $currency['uid']; ?>"><?php echo $currency['name']; ?></option>
                                                    <?php endforeach;?>
                                                    </select>
                                                </div>
                                            </div>

                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label><?= _lang($__language,'received_hawala__form_input_rec_amount'); ?></label>
                                                    <input type="text" name="rec_amount" placeholder="<?= _lang($__language,'received_hawala__form_input_rec_amount_placeholder'); ?>" class="form-control custom-bg-input">
                                                </div>
                                            </div>

                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label><?= _lang($__language,'received_hawala__form_input_from_account'); ?>&nbsp;<a href="javascript:void(0)" class="btn btn-success btn-sm rec-hawala-from-finger-scan-btn"><?= _lang($__language,'general__fingerprint_scan_finger'); ?></a></label>
                                                    <select class="chosen-select form-control customSelect" name="from_account" id="recieved_hawala_from_account">
                                                        <option value=""><?= _lang($__language,'received_hawala__form_input_from_account_placeholder'); ?></option>
                                                        <?php foreach($customers as $customer){?>
                                                        <?php if($customer['is_customer'] == 'yes' AND $customer['uid'] != branch_company_account()){?>
                                                        <option <?php if($_customer == $customer['uid']){echo "selected='selected'";}?> value="<?php echo $customer['uid']; ?>"><?php echo $customer['account']." (".customer_name($customer['uid']).")"; ?></option>
                                                    <?php } } ?>
                                                    </select>
                                                </div>
                                            </div>

                                            <div class="col-md-3 rec_hawala_with_account_row" style="display: none;">
                                                <div class="form-group">
                                                    <label><?= _lang($__language,'received_hawala__form_input_to_account'); ?>&nbsp;<a href="javascript:void(0)" class="btn btn-success btn-sm rec-hawala-to-finger-scan-btn"><?= _lang($__language,'general__fingerprint_scan_finger'); ?></a></label>
                                                    <select class="chosen-select form-control customSelect" name="to_account" id="recieved_hawala_to_account">
                                                        <option value=""><?= _lang($__language,'received_hawala__form_input_to_account_placeholder'); ?></option>
                                                        <?php foreach($customers as $customer){?>
                                                            <option value="<?php echo $customer['uid']; ?>"><?php echo $customer['account']." (".customer_name($customer['uid']).")"; ?></option>
                                                        <?php } ?>
                                                    </select>
                                                </div>
                                            </div>

                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label><?= _lang($__language,'received_hawala__form_input_province'); ?></label>
                                                    <input type="text" name="province" placeholder="<?= _lang($__language,'received_hawala__form_input_province_placeholder'); ?>" class="form-control custom-bg-input">
                                                </div>
                                            </div>

                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label><?= _lang($__language,'received_hawala__form_input_credit_com_currency'); ?></label>
                                                    <select class="chosen-select form-control customSelect form-custom-select s-hawala-sl" name="credit_commission_currency" id="credit_commission_currency">
                                                        <option value=""><?= _lang($__language,'received_hawala__form_input_credit_com_currency_placeholder'); ?></option>
                                                        <?php foreach($currencies as $currency):?>
                                                        <option value="<?php echo $currency['uid']; ?>"><?php echo $currency['name']; ?></option>
                                                    <?php endforeach;?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label><?= _lang($__language,'received_hawala__form_input_credit_com_amount'); ?></label>
                                                    <input type="text" name="credit_commission" placeholder="<?= _lang($__language,'received_hawala__form_input_credit_com_amount_placeholder'); ?>" class="form-control custom-bg-input">
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label><?= _lang($__language,'received_hawala__form_input_debit_com_currency'); ?></label>
                                                    <select class="chosen-select form-control customSelect form-custom-select s-hawala-sl" name="debit_commission_currency" id="debit_commission_currency">
                                                        <option value=""><?= _lang($__language,'received_hawala__form_input_debit_com_currency_placeholder'); ?></option>
                                                        <?php foreach($currencies as $currency):?>
                                                        <option value="<?php echo $currency['uid']; ?>"><?php echo $currency['name']; ?></option>
                                                    <?php endforeach;?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label><?= _lang($__language,'received_hawala__form_input_debit_com_amount'); ?></label>
                                                    <input type="text" name="debit_commission" placeholder="<?= _lang($__language,'received_hawala__form_input_debit_com_amount_placeholder'); ?>" class="form-control custom-bg-input">
                                                </div>
                                            </div>

                                            <div class="col-md-3 form-group">
                                                <label><?= _lang($__language,'received_hawala__form_input_details'); ?></label>
                                                <input type="text" class="form-control custom-bg-input" name="description" placeholder="<?= _lang($__language,'received_hawala__form_input_details_placeholder'); ?>">
                                            </div>
                                            <div class="col-md-3 hawala_doc_col">
                                                <div class="form-group">
                                                    <label><?= _lang($__language,'received_hawala__form_input_document'); ?></label>
                                                    <div class="body">
                                                        <input type="file" class="dropify" name="hawala_doc">
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-md-12">
                                                <div class="row alert alert-custom alert-light-danger fade show p-3 m-0 mt-6">

                                                    <div class="col-md-12">
                                                        <div class="alert-icon">
                                                            <i class="flaticon-warning"></i>&nbsp;&nbsp;
                                                            <span class="text-danger"><?= _lang($__language,'received_hawala__form_alert_info_title'); ?></span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                        </div>
                                        
                                        <div class="row">
                                            <div class="col-md-12 text-right mt-2">
                                                <div class="form-group">                   
                                                    <button class="btn btn-success btn-shadow font-weight-bold" type="submit">
                                                        <span class="svg-icon svg-icon-white svg-icon-2x"><!--begin::Svg Icon | path:C:\wamp64\www\keenthemes\themes\metronic\theme\html\demo1\dist/../src/media/svg/icons\Code\Plus.svg--><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                                            <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                                <rect x="0" y="0" width="24" height="24"/>
                                                                <circle fill="#000000" opacity="0.3" cx="12" cy="12" r="10"/>
                                                                <path d="M11,11 L11,7 C11,6.44771525 11.4477153,6 12,6 C12.5522847,6 13,6.44771525 13,7 L13,11 L17,11 C17.5522847,11 18,11.4477153 18,12 C18,12.5522847 17.5522847,13 17,13 L13,13 L13,17 C13,17.5522847 12.5522847,18 12,18 C11.4477153,18 11,17.5522847 11,17 L11,13 L7,13 C6.44771525,13 6,12.5522847 6,12 C6,11.4477153 6.44771525,11 7,11 L11,11 Z" fill="#000000"/>
                                                            </g>
                                                        </svg><!--end::Svg Icon--></span>
                                                        <?= _lang($__language,'received_hawala__form_save_button'); ?>
                                                    </button>          
                                                </div>
                                            </div>
                                        </div>
                                    </form>
                                    
                                </div>
                            </div>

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