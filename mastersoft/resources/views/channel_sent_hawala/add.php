<div class="content d-flex flex-column flex-column-fluid" id="kt_content">
    <div class="subheader py-2 py-lg-4 subheader-solid" id="kt_subheader">
        <div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
            <!--begin::Info-->
            <div class="d-flex align-items-center flex-wrap mr-2">
                <!--begin::Page Title-->
                <h5 class="text-dark font-weight-bold mt-2 mb-2 mr-5 fw-9"><a href="<?= url('/channel-sent-hawala'); ?>" class="breadcrum-anchor"><?= _lang($__language,'channel_sent_hawala__breadcrums_main'); ?></a></h5>
                <!--end::Page Title-->
                <!--begin::Actions-->
                <div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-4 bg-gray-200"></div>
                <span class="font-weight-bold mr-4"><?= _lang($__language,'channel_sent_hawala__breadcrums_new'); ?></span>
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
                                    <form id="channel-sent-hawala-form" action="<?php echo url('/channel-sent-hawala/save');?>" style="z-index: 1;">
                                        <?php echo csrf_field(); ?>
                                        
                                        <div class="row">
                                            <div class="col-md-8 text-center">
                                                <div class="radio-inline">
                                                    <label class="radio radio-accent radio-success">
                                                    <input type="radio" name="hawala_channel_type" id="central" value="central" checked>
                                                    <span></span><?= _lang($__language,'channel_sent_hawala__form_transaction_type_central'); ?>  </label>
                                                    <label class="radio radio-accent radio-danger">
                                                    <input type="radio" name="hawala_channel_type" id="transit" value="transit">
                                                    <span></span><?= _lang($__language,'channel_sent_hawala__form_transaction_type_transit'); ?> </label>
                                                </div>
                                            </div>

                                            <div class="col-md-4 text-center">
                                                <div class="radio-inline">
                                                    <label class="radio radio-accent radio-success">
                                                    <input type="radio" name="channel_hawala_is_rate" id="exchange" value="exchange" >
                                                    <span></span><?= _lang($__language,'channel_sent_hawala__form_transaction_type_exchange'); ?>  </label>
                                                    <label class="radio radio-accent radio-danger">
                                                    <input type="radio" name="channel_hawala_is_rate" id="simple" value="simple" checked>
                                                    <span></span><?= _lang($__language,'channel_sent_hawala__form_transaction_type_simple'); ?> </label>
                                                </div>
                                            </div>

                                        </div>
                                        <hr class="entry_type_hr">

                                        <div class="row">
                                            

                                            <div class="col-md-6">
                                                <div class="row">
                                                    
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <label><?= _lang($__language,'channel_sent_hawala__form_input_hawala_number_manual'); ?></label>
                                                            <input type="text" name="hawala_num_manual" placeholder="<?= _lang($__language,'channel_sent_hawala__form_input_hawala_number_manual_placeholder'); ?>" class="form-control">
                                                        </div>
                                                    </div>

                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <label><?= _lang($__language,'channel_sent_hawala__form_input_province'); ?></label>
                                                            <input type="text" name="province" placeholder="<?= _lang($__language,'channel_sent_hawala__form_input_province_placeholder'); ?>" class="form-control">
                                                        </div>
                                                    </div>

                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <label><?= _lang($__language,'channel_sent_hawala__form_input_sender'); ?></label>
                                                            <input type="text" name="sender_name" placeholder="<?= _lang($__language,'channel_sent_hawala__form_input_sender_placeholder'); ?>" class="form-control">
                                                        </div>
                                                    </div>

                                                    <div class="col-md-6" style="z-index: 2">
                                                        <div class="form-group">
                                                            <label><?= _lang($__language,'channel_sent_hawala__form_input_send_currency'); ?></label>
                                                            <select class="chosen-select form-control customSelect s-hawala-sl" name="send_currency" id="channel_sent_hawala_send_currency">
                                                                <option value=""><?= _lang($__language,'channel_sent_hawala__form_input_send_currency_placeholder'); ?></option>
                                                                <?php foreach($currencies as $currency):?>
                                                                <option value="<?php echo $currency['uid']; ?>"><?php echo $currency['name']; ?></option>
                                                            <?php endforeach;?>
                                                            </select>
                                                        </div>
                                                    </div>

                                                    <div class="col-md-6 custom-from-sent <?php if($page_var == 'channel'){echo 'pointer-none';}?>" style="z-index: 1;">
                                                        <div class="form-group" id="sent_hawala_account_row">
                                                            <label><?= _lang($__language,'channel_sent_hawala__form_input_from_account'); ?></label>
                                                            <select class="chosen-select form-control customSelect" name="from_account" id="channel_sent_hwala_from_account">
                                                                <option value=""><?= _lang($__language,'channel_sent_hawala__form_input_from_account_placeholder'); ?></option>
                                                                <?php foreach($customers as $customer){
                                                                    if(check_if_channel($customer['uid']) == 'no'){continue;}
                                                                ?>
                                                                    <option <?php if($customer['uid'] == channel_account()){echo "selected='selected'";}?> value="<?php echo $customer['uid']; ?>"><?php echo $customer['account']." (".customer_name($customer['uid']).")"; ?></option>
                                                                <?php }?>
                                                            </select>
                                                        </div>
                                                    </div>

                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <label><?= _lang($__language,'channel_sent_hawala__form_input_send_amount'); ?></label>
                                                            <input type="text" name="send_amount" placeholder="<?= _lang($__language,'channel_sent_hawala__form_input_send_amount_placeholder'); ?>" class="form-control channel_sent_hawala_send_amount">
                                                        </div>
                                                    </div>

                                                    <div class="col-md-6 form-group">
                                                        <label><?= _lang($__language,'channel_sent_hawala__form_input_details'); ?></label>
                                                        <input class="form-control custom-bg-input" name="description" placeholder="<?= _lang($__language,'channel_sent_hawala__form_input_details_placeholder'); ?>">
                                                    </div>

                                                </div>
                                            </div>

                                            <div class="col-md-6">
                                                <div class="row">

                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <label><?= _lang($__language,'channel_sent_hawala__form_input_hawala_number'); ?></label>
                                                            <input type="text" name="hawala_num" value="<?= get_channel_user_sent_hawala_number(null,channel_account()); ?>" placeholder="<?= _lang($__language,'channel_sent_hawala__form_input_hawala_number_placeholder'); ?>" class="form-control sent_hawala_elm_input">
                                                        </div>
                                                    </div>

                                                    <div class="col-md-6">
                                                        <?php
                                                        if($calendar == 'english'){ ?>
                                                            <div class="form-group">
                                                                <label><?= _lang($__language,'channel_sent_hawala__form_input_date'); ?></label>
                                                                <input type="date" name="hawala_date" placeholder="<?= _lang($__language,'channel_sent_hawala__form_input_date_placeholder'); ?>" class="form-control" value="<?php echo date("Y-m-d"); ?>">
                                                            </div>
                                                        <?php } else{?>
                                                            <div class="form-group">
                                                                <label><?= _lang($__language,'channel_sent_hawala__form_input_date'); ?></label>
                                                                <input type="text" name="hawala_date" placeholder="<?= _lang($__language,'channel_sent_hawala__form_input_date_placeholder'); ?>" class="form-control persian-date" value="<?php echo display_true_date(date("Y/m/d")); ?>">
                                                            </div>
                                                        <?php } ?>
                                                    </div>

                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <label><?= _lang($__language,'channel_sent_hawala__form_input_receiver'); ?></label>
                                                            <input type="text" name="reciever_name" placeholder="<?= _lang($__language,'channel_sent_hawala__form_input_receiver_placeholder'); ?>" class="form-control">
                                                        </div>
                                                    </div>

                                                    <div class="col-md-6 channel_hawala_exchange_type_row display-none">
                                                        <div class="form-group" style="width: 100%;">
                                                            <label><?= _lang($__language,'channel_sent_hawala__form_input_received_currency'); ?></label>
                                                            <select class="chosen-select form-control customSelect s-hawala-sl" name="recieved_currency" id="channel_sent_hawala_recieved_currency">
                                                                <option value=""><?= _lang($__language,'channel_sent_hawala__form_input_received_currency_placeholder'); ?></option>
                                                                <?php foreach($currencies as $currency):?>
                                                                <option value="<?php echo $currency['uid']; ?>"><?php echo $currency['name']; ?></option>
                                                            <?php endforeach;?>
                                                            </select>
                                                        </div>
                                                    </div>
                                                    
                                                    <div class="col-md-6 text-center channel_hawala_exchange_type_row display-none">
                                                        <div class="radio-inline" style="margin-top: 23px;">
                                                            <label class="radio radio-accent radio-success" style="width: 150px;">
                                                            <input type="radio" name="channel_sent_hawala_calculation_type" id="multiply_sent_hawala" value="multiply_rec_hawala" checked>
                                                            <span></span><?= _lang($__language,'channel_sent_hawala__form_input_calculation_type_multiply'); ?> </label>
                                                            <label class="radio radio-accent radio-danger">
                                                            <input type="radio" name="channel_sent_hawala_calculation_type" id="divide_sent_hawala" value="divide_rec_hawala" >
                                                            <span></span><?= _lang($__language,'channel_sent_hawala__form_input_calculation_type_divide'); ?> </label>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6 channel_hawala_exchange_type_row display-none">
                                                        <div class="form-group channle-rate-input">
                                                            <label><?= _lang($__language,'channel_sent_hawala__form_input_rate'); ?></label>
                                                            <input type="text" name="rate" placeholder="<?= _lang($__language,'channel_sent_hawala__form_input_rate_placeholder'); ?>" class="form-control channel_sent_hawala_rate">
                                                        </div>
                                                    </div>

                                                    <?php
                                                        $company_account = branch_company_account();
                                                        $company_account_name = customer_name($company_account);
                                                    ?>
                                                    <div class="col-md-6">
                                                        <div class="form-group" id="sent_hawala_account_row_to">
                                                            <label><?= _lang($__language,'channel_sent_hawala__form_input_to_account'); ?></label>
                                                            <select class="chosen-select form-control customSelect s-hawala-sl" name="to_account" id="channel_sent_hawala_to_account">
                                                                <option value="<?= $company_account; ?>"><?= $company_account_name; ?></option>
                                                                <?php foreach($channels as $row){?>
                                                                    <option value="<?= $row['account']; ?>"><?= $row['name']; ?></option>
                                                                <?php } ?>
                                                            </select>
                                                        </div>
                                                    </div>

                                                    <div class="col-md-6 channel_hawala_exchange_type_row display-none">
                                                        <div class="form-group">
                                                            <label><?= _lang($__language,'channel_sent_hawala__form_input_received_amount'); ?></label>
                                                            <input type="text" name="recieved_amount" placeholder="<?= _lang($__language,'channel_sent_hawala__form_input_received_amount_placeholder'); ?>" class="form-control channel_sent_hawala_rec_amount">
                                                        </div>
                                                    </div>

                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <label><?= _lang($__language,'channel_sent_hawala__form_input_commission'); ?></label>
                                                            <input type="text" name="commission" placeholder="<?= _lang($__language,'channel_sent_hawala__form_input_commission_placeholder'); ?>" class="form-control">
                                                        </div>
                                                    </div>
                                                    
                                                    <div class="col-md-6 hawala_doc_col">
                                                        <div class="form-group">
                                                            <label><?= _lang($__language,'channel_sent_hawala__form_input_document'); ?></label>
                                                            <div class="body">
                                                                <input type="file" class="dropify" name="hawala_doc">
                                                            </div>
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
                                                        <?= _lang($__language,'channel_sent_hawala__form_input_save_button'); ?>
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