<div class="content d-flex flex-column flex-column-fluid" id="kt_content">
    <div class="subheader py-2 py-lg-4 subheader-solid" id="kt_subheader">
        <div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
            <!--begin::Info-->
            <div class="d-flex align-items-center flex-wrap mr-2">
                <!--begin::Page Title-->
                <h5 class="text-dark font-weight-bold mt-2 mb-2 mr-5 fw-9"><a href="<?= url('/sent_hawala'); ?>" class="breadcrum-anchor"><?= _lang($__language,'sent_hawala__breadcrums_main'); ?></a></h5>
                <!--end::Page Title-->
                <!--begin::Actions-->
                <div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-4 bg-gray-200"></div>
                <span class="font-weight-bold mr-4"><?= _lang($__language,'sent_hawala__breadcrums_new'); ?></span>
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
                                    <form id="sent-hawala-form" action="<?php echo url('/sent_hawala/save');?>" style="z-index: 1;">
                                        <?php echo csrf_field(); ?>
                                        <input type="hidden" id="company_account" value="<?php echo branch_company_account(); ?>">
                                        <input type="hidden" id="company_account_name" value="<?php echo customer_account(branch_company_account()); ?>">
                                        <?php if(user_list_type() == 'black_list'){?>
                                        <div class="row" style="border-bottom: 1px solid lightgray; margin-bottom: 5px;">
                                            <div class="col-md-6"><h6 style="width: 60%; color: red; float: left;"><?= _lang($__language,'sent_hawala__form_from_account_balance'); ?></h6><span id="sent_hawala_purchase_account_span" style="font-weight: 600; position: relative; bottom: 4px; font-size: 16px;"></span></div>
                                            <div class="col-md-6"><h6 style="width: 50%;  color: red; float: left;"><?= _lang($__language,'sent_hawala__form_to_account_balance'); ?></h6><span id="sent_hawala_sale_account_span" style="font-weight: 600; position: relative; bottom: 4px; font-size: 16px;"></span></div>
                                        </div>
                                        <?php } ?>

                                        <div class="row">
                                            <!-- send side row -->
                                            <div class="col-md-6">
                                                <div class="row">

                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <label><?= _lang($__language,'sent_hawala__form_input_hawala_number'); ?></label>
                                                            <input type="text" name="hawala_num" placeholder="<?= _lang($__language,'sent_hawala__form_input_hawala_number_placeholder'); ?>" class="form-control custom-bg-input sent_hawala_elm_input" value="<?= $hawala_num; ?>">
                                                        </div>
                                                    </div>

                                                    <div class="col-md-6">
                                                        <?php
                                                        if($calendar == 'english'){ ?>
                                                            <div class="form-group">
                                                                <label><?= _lang($__language,'sent_hawala__form_input_date'); ?></label>
                                                                <input type="date" name="sent_hawala_date" placeholder="<?= _lang($__language,'sent_hawala__form_input_date_placeholder'); ?>" class="form-control custom-bg-input" value="<?php echo date("Y-m-d"); ?>">
                                                            </div>
                                                        <?php } else{?>
                                                            <div class="form-group">
                                                                <label><?= _lang($__language,'sent_hawala__form_input_date'); ?></label>
                                                                <input type="text" name="sent_hawala_date" placeholder="<?= _lang($__language,'sent_hawala__form_input_date_placeholder'); ?>" class="form-control custom-bg-input persian-date" value="<?php echo display_true_date(date("Y/m/d")); ?>">
                                                            </div>
                                                        <?php } ?>
                                                    </div>

                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <label><?= _lang($__language,'sent_hawala__form_input_received_currency'); ?></label>
                                                            <select class="chosen-select form-control customSelect form-custom-select s-hawala-sl" name="recieved_currency" id="sent_hawala_recieved_currency">
                                                                <option value=""><?= _lang($__language,'sent_hawala__form_input_received_currency_placeholder'); ?></option>
                                                                <?php foreach($currencies as $currency):?>
                                                                <option value="<?php echo $currency['uid']; ?>"><?php echo $currency['name']; ?></option>
                                                            <?php endforeach;?>
                                                            </select>
                                                        </div>
                                                    </div>

                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <label><?= _lang($__language,'sent_hawala__form_input_receiver'); ?>
                                                                <a href="javascript:void(0)" style="height: calc(0.75em + 1.1rem + 2px); width: calc(0.75em + 1.1rem + 2px);" title="<?= _lang($__language,'sent_hawala__form_input_title_add_more_info'); ?>" class="btn btn-icon btn-light-warning btn-sm mr-2 reciever-more-info-btn">
                                                                    <i class="flaticon2-plus"></i>
                                                                </a>
                                                            </label>
                                                            <input type="text" name="reciever_name" placeholder="<?= _lang($__language,'sent_hawala__form_input_receiver_placeholder'); ?>" class="form-control custom-bg-input">
                                                        </div>
                                                    </div>

                                                    <div class="col-md-6 hawala_exchange_type_row" style="display: none;">
                                                        <div class="form-group" style="width: 100%;">
                                                            <label><?= _lang($__language,'sent_hawala__form_input_calculation_type'); ?></label>  
                                                            <select class="chosen-select form-control customSelect form-custom-select" name="sent_hawala_calculation_type">
                                                                <option value="multiply_sent_hawala"><?= _lang($__language,'sent_hawala__form_input_calculation_type_multiply'); ?></option>
                                                                <option value="divide_sent_hawala"><?= _lang($__language,'sent_hawala__form_input_calculation_type_divide'); ?></option>
                                                            </select>
                                                        </div>
                                                    </div>

                                                    <div class="col-md-6 hawala_exchange_type_row" style="display: none;">
                                                        <div class="form-group" style="width: 100%;">
                                                            <label><?= _lang($__language,'sent_hawala__form_input_rate'); ?></label>
                                                            <input type="text" name="rate" placeholder="<?= _lang($__language,'sent_hawala__form_input_rate_placeholder'); ?>" class="form-control custom-bg-input sent_hawala_rate">
                                                        </div>
                                                    </div>

                                                    <div class="col-md-6">
                                                        <div class="form-group" id="sent_hawala_account_row_to">
                                                            <label><?= _lang($__language,'sent_hawala__form_input_to_account'); ?>&nbsp;<a href="javascript:void(0)" class="btn btn-success btn-sm sent-hawala-to-finger-scan-btn"><?= _lang($__language,'general__fingerprint_scan_finger'); ?></a></label>
                                                            <select class="chosen-select form-control customSelect form-custom-select s-hawala-sl" name="to_account" id="sent_hawala_to_account">
                                                                
                                                            </select>
                                                        </div>
                                                    </div>

                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <label><?= _lang($__language,'sent_hawala__form_input_received_amount'); ?></label>
                                                            <input type="text" name="recieved_amount" placeholder="<?= _lang($__language,'sent_hawala__form_input_received_amount_placeholder'); ?>" class="form-control custom-bg-input sent_hawala_rec_amount">
                                                        </div>
                                                    </div>

                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <label><?= _lang($__language,'sent_hawala__form_input_debit_comm_currency'); ?></label>
                                                            <select class="chosen-select form-control customSelect form-custom-select s-hawala-sl" name="debit_commission_currency" id="debit_commission_currency">
                                                                <option value=""><?= _lang($__language,'sent_hawala__form_input_debit_comm_currency_placeholder'); ?></option>
                                                                <?php foreach($currencies as $currency):?>
                                                                <option value="<?php echo $currency['uid']; ?>"><?php echo $currency['name']; ?></option>
                                                            <?php endforeach;?>
                                                            </select>
                                                        </div>
                                                    </div>

                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <label><?= _lang($__language,'sent_hawala__form_input_debit_comm_amount'); ?></label>
                                                            <input type="text" name="debit_commission" placeholder="<?= _lang($__language,'sent_hawala__form_input_debit_comm_amount_placeholder'); ?>" class="form-control custom-bg-input">
                                                        </div>
                                                    </div>

                                                    <div class="col-md-6 send-hawala-reciever-info-col display-none">
                                                        <div class="form-group">
                                                            <label><?= _lang($__language,'sent_hawala__form_input_sender_info_name'); ?></label>
                                                            <input type="text" name="reciever_info_name" class="form-control custom-bg-input">
                                                        </div>
                                                    </div>

                                                    <div class="col-md-6 send-hawala-reciever-info-col display-none">
                                                        <div class="form-group">
                                                            <label><?= _lang($__language,'sent_hawala__form_input_sender_info_father_name'); ?></label>
                                                            <input type="text" name="reciever_info_father_name" class="form-control custom-bg-input">
                                                        </div>
                                                    </div>

                                                    <div class="col-md-6 send-hawala-reciever-info-col display-none">
                                                        <div class="form-group">
                                                            <label><?= _lang($__language,'sent_hawala__form_input_sender_info_mobile'); ?></label>
                                                            <input type="text" name="reciever_info_mobile" class="form-control custom-bg-input">
                                                        </div>
                                                    </div>

                                                    <div class="col-md-6 send-hawala-reciever-info-col display-none">
                                                        <div class="form-group">
                                                            <label><?= _lang($__language,'sent_hawala__form_input_sender_info_address'); ?></label>
                                                            <input type="text" name="reciever_info_address" class="form-control custom-bg-input">
                                                        </div>
                                                    </div>

                                                    <div class="col-md-6 send-hawala-reciever-info-col display-none">
                                                        <div class="form-group">
                                                            <label><?= _lang($__language,'sent_hawala__form_input_sender_info_tazkira'); ?></label>
                                                            <input type="text" name="reciever_info_tazkira" class="form-control custom-bg-input">
                                                        </div>
                                                    </div>

                                                </div>
                                            </div>
                                            <!-- send side row -->

                                            <!-- receive side row -->
                                            <div class="col-md-6">
                                                <div class="row">
                                                    
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <label><?= _lang($__language,'sent_hawala__form_transaction_type'); ?></label>  
                                                            <select class="chosen-select form-control customSelect form-custom-select" name="hawala_is_rate">
                                                                <option value="simple"><?= _lang($__language,'sent_hawala__form_transaction_type_simple'); ?></option>
                                                                <option value="exchange"><?= _lang($__language,'sent_hawala__form_transaction_type_exchange'); ?></option>
                                                            </select>
                                                        </div>
                                                    </div>

                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <label><?= _lang($__language,'sent_hawala__form_hawala_type'); ?></label>  
                                                            <select class="chosen-select form-control customSelect form-custom-select" name="sent_hawala_type">
                                                                <option value="sent_hawala_cash"><?= _lang($__language,'sent_hawala__form_hawala_type_cash'); ?></option>
                                                                <option value="sent_hawala_account"><?= _lang($__language,'sent_hawala__form_hawala_type_account'); ?></option>
                                                            </select>
                                                        </div>
                                                    </div>

                                                    <div class="col-md-6" style="z-index: 2">
                                                        <div class="form-group">
                                                            <label><?= _lang($__language,'sent_hawala__form_input_send_currency'); ?></label>
                                                            <select class="chosen-select form-control customSelect form-custom-select s-hawala-sl" name="send_currency" id="sent_hawala_send_currency">
                                                                <option value=""><?= _lang($__language,'sent_hawala__form_input_send_currency_placeholder'); ?></option>
                                                                <?php foreach($currencies as $currency):?>
                                                                <option value="<?php echo $currency['uid']; ?>"><?php echo $currency['name']; ?></option>
                                                            <?php endforeach;?>
                                                            </select>
                                                        </div>
                                                    </div>

                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <label>
                                                                <?= _lang($__language,'sent_hawala__form_input_sender'); ?>
                                                                <a href="javascript:void(0)" style="height: calc(0.75em + 1.1rem + 2px); width: calc(0.75em + 1.1rem + 2px);" title="<?= _lang($__language,'sent_hawala__form_input_title_add_more_info'); ?>" class="btn btn-icon btn-light-warning btn-sm mr-2 sender-more-info-btn">
                                                                    <i class="flaticon2-plus"></i>
                                                                </a>
                                                            </label>
                                                            <input type="text" name="sender_name" placeholder="<?= _lang($__language,'sent_hawala__form_input_sender_placeholder'); ?>" class="form-control custom-bg-input">
                                                        </div>
                                                    </div>

                                                    <div class="col-md-6" style="z-index: 1;">
                                                        <?php
                                                            $url = url('/').'/fingerscript/verification.php?user_id='.branch_company_account();
                                                            $base_url = base64_encode($url);
                                                            $base_url = 'finspot:FingerspotVer;'.$base_url;
                                                        ?>
                                                        <div class="form-group" id="sent_hawala_account_row">
                                                            <label><?= _lang($__language,'sent_hawala__form_input_from_account'); ?>&nbsp;<a href="<?= $base_url; ?>" class="btn btn-success btn-sm sent-hawala-from-finger-scan-btn"><?= _lang($__language,'general__fingerprint_scan_finger'); ?></a></label>
                                                            <div class="custom-from-sent pointer-none">
                                                                <select class="chosen-select form-control customSelect form-custom-select" name="from_account" id="sent_hwala_from_account">
                                                                    
                                                                </select>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <label><?= _lang($__language,'sent_hawala__form_input_send_amount'); ?></label>
                                                            <input type="text" name="send_amount" placeholder="<?= _lang($__language,'sent_hawala__form_input_send_amount_placeholder'); ?>" class="form-control custom-bg-input sent_hawala_send_amount">
                                                        </div>
                                                    </div>

                                                    <div class="col-md-6 form-group">
                                                        <label><?= _lang($__language,'sent_hawala__form_input_details'); ?></label>
                                                        <input type="text" class="form-control custom-bg-input" name="description" placeholder="<?= _lang($__language,'sent_hawala__form_input_details_placeholder'); ?>">
                                                    </div>

                                                    <div class="col-md-6 hawala_doc_col ">
                                                        <div class="form-group">
                                                            <label><?= _lang($__language,'sent_hawala__form_input_document'); ?></label>
                                                            <div class="body">
                                                                <input type="file" class="dropify" name="hawala_doc">
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <label><?= _lang($__language,'sent_hawala__form_input_credit_comm_currency'); ?></label>
                                                            <select class="chosen-select form-control customSelect form-custom-select s-hawala-sl" name="credit_commission_currency" id="credit_commission_currency">
                                                                <option value=""><?= _lang($__language,'sent_hawala__form_input_credit_comm_currency_placeholder'); ?></option>
                                                                <?php foreach($currencies as $currency):?>
                                                                <option value="<?php echo $currency['uid']; ?>"><?php echo $currency['name']; ?></option>
                                                            <?php endforeach;?>
                                                            </select>
                                                        </div>
                                                    </div>
                                                    
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <label><?= _lang($__language,'sent_hawala__form_input_credit_comm_amount'); ?></label>
                                                            <input type="text" name="credit_commission" placeholder="<?= _lang($__language,'sent_hawala__form_input_credit_comm_amount_placeholder'); ?>" class="form-control custom-bg-input">
                                                        </div>
                                                    </div>

                                                    <div class="col-md-6 send-hawala-sender-info-col display-none">
                                                        <div class="form-group">
                                                            <label><?= _lang($__language,'sent_hawala__form_input_sender_info_name'); ?></label>
                                                            <input type="text" name="sender_info_name" class="form-control custom-bg-input">
                                                        </div>
                                                    </div>

                                                    <div class="col-md-6 send-hawala-sender-info-col display-none">
                                                        <div class="form-group">
                                                            <label><?= _lang($__language,'sent_hawala__form_input_sender_info_father_name'); ?></label>
                                                            <input type="text" name="sender_info_father_name" class="form-control custom-bg-input">
                                                        </div>
                                                    </div>

                                                    <div class="col-md-6 send-hawala-sender-info-col display-none">
                                                        <div class="form-group">
                                                            <label><?= _lang($__language,'sent_hawala__form_input_sender_info_mobile'); ?></label>
                                                            <input type="text" name="sender_info_mobile" class="form-control custom-bg-input">
                                                        </div>
                                                    </div>

                                                    <div class="col-md-6 send-hawala-sender-info-col display-none">
                                                        <div class="form-group">
                                                            <label><?= _lang($__language,'sent_hawala__form_input_sender_info_address'); ?></label>
                                                            <input type="text" name="sender_info_address" class="form-control custom-bg-input">
                                                        </div>
                                                    </div>

                                                    <div class="col-md-6 send-hawala-sender-info-col display-none">
                                                        <div class="form-group">
                                                            <label><?= _lang($__language,'sent_hawala__form_input_sender_info_tazkira'); ?></label>
                                                            <input type="text" name="sender_info_tazkira" class="form-control custom-bg-input">
                                                        </div>
                                                    </div>

                                                </div>
                                            </div>
                                            <!-- receive side row -->

                                            <div class="col-md-12">
                                                <div class="row alert alert-custom alert-light-info fade show p-3 m-0 mt-6">

                                                    <div class="col-md-12">
                                                        <div class="alert-icon">
                                                            <i class="flaticon-warning"></i>&nbsp;&nbsp;
                                                            <span class="text-info"><?= _lang($__language,'sent_hawala__form_alert_info_title'); ?></span>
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
                                                        <?= _lang($__language,'sent_hawala__form_input_save_button'); ?>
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