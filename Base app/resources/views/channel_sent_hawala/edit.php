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
                <span class="font-weight-bold mr-4"><?= _lang($__language,'channel_sent_hawala__titles_top_edit'); ?></span>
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
                                    <form id="channel-sent-hawala-form" action="<?php echo url('/channel-sent-hawala/update/').'/'.$hawala['uid']; ?>">
                                        <?php echo csrf_field(); ?>
                                        
                                        <div class="row">
                                            <div class="col-md-8 text-center">
                                                <div class="radio-inline">
                                                    <label class="radio radio-accent radio-success">
                                                    <input type="radio" name="hawala_channel_type" id="central" value="central" <?php if($hawala['channel_type'] == 'central'){echo "checked";}?>>
                                                    <span></span><?= _lang($__language,'channel_sent_hawala__form_transaction_type_central'); ?>  </label>
                                                    <label class="radio radio-accent radio-danger">
                                                    <input type="radio" name="hawala_channel_type" id="transit" value="transit" <?php if($hawala['channel_type'] == 'transit'){echo "checked";}?>>
                                                    <span></span><?= _lang($__language,'channel_sent_hawala__form_transaction_type_transit'); ?> </label>
                                                </div>
                                            </div>

                                            <div class="col-md-4 text-center">
                                                <div class="radio-inline">
                                                    <label class="radio radio-accent radio-success">
                                                    <input type="radio" name="channel_hawala_is_rate" id="exchange" value="exchange" <?php if($hawala['rec_hawala_is_rate'] == 'exchange'){echo "checked";}?>>
                                                    <span></span><?= _lang($__language,'channel_sent_hawala__form_transaction_type_exchange'); ?>  </label>
                                                    <label class="radio radio-accent radio-danger">
                                                    <input type="radio" name="channel_hawala_is_rate" id="simple" value="simple" <?php if($hawala['rec_hawala_is_rate'] == 'simple'){echo "checked";}?>>
                                                    <span></span><?= _lang($__language,'channel_sent_hawala__form_transaction_type_simple'); ?> </label>
                                                </div>
                                            </div>

                                        </div>
                                        <hr class="entry_type_hr">
                                        <?php if(user_list_type() == 'black_list'){?>
                                        <div class="row" style="border-bottom: 1px solid lightgray; margin-bottom: 5px;">
                                            <div class="col-md-6"><h6 style="width: 60%; color: red; float: left;"><?= _lang($__language,'channel_sent_hawala__form_from_account_balance'); ?></h6><span id="channel_sent_hawala_purchase_account_span" style="font-weight: 600; position: relative; bottom: 4px; font-size: 16px;"></span></div>
                                            <div class="col-md-6"><h6 style="width: 50%;  color: red; float: left;"><?= _lang($__language,'channel_sent_hawala__form_to_account_balance'); ?></h6><span id="channel_sent_hawala_sale_account_span" style="font-weight: 600; position: relative; bottom: 4px; font-size: 16px;"></span></div>
                                        </div>
                                        <?php } ?>

                                        <div class="row">
                                            

                                            <div class="col-md-6">
                                                <div class="row">
                                                    
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <label><?= _lang($__language,'channel_sent_hawala__form_input_hawala_number_manual'); ?></label>
                                                            <input type="text" name="hawala_num_manual" value="<?= $hawala['hawala_num_manual']; ?>" placeholder="<?= _lang($__language,'channel_sent_hawala__form_input_hawala_number_manual_placeholder'); ?>" class="form-control">
                                                        </div>
                                                    </div>

                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <label><?= _lang($__language,'channel_sent_hawala__form_input_province'); ?></label>
                                                            <input type="text" name="province" value="<?= $hawala['province']; ?>" placeholder="<?= _lang($__language,'channel_sent_hawala__form_input_province_placeholder'); ?>" class="form-control">
                                                        </div>
                                                    </div>

                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <label><?= _lang($__language,'channel_sent_hawala__form_input_sender'); ?></label>
                                                            <input type="text" name="sender_name" placeholder="<?= _lang($__language,'channel_sent_hawala__form_input_sender_placeholder'); ?>" class="form-control" value="<?= $hawala['sender_name']; ?>">
                                                        </div>
                                                    </div>

                                                    <div class="col-md-6" style="z-index: 2">
                                                        <div class="form-group">
                                                            <label><?= _lang($__language,'channel_sent_hawala__form_input_send_currency'); ?></label>
                                                            <select class="chosen-select form-control customSelect s-hawala-sl" name="send_currency" id="channel_sent_hawala_send_currency">
                                                                <option value=""><?= _lang($__language,'channel_sent_hawala__form_input_send_currency_placeholder'); ?></option>
                                                                <?php foreach($currencies as $currency):?>
                                                                <option <?php if($hawala['send_currency'] == $currency['uid']){echo "selected='selected'";}?> value="<?php echo $currency['uid']; ?>"><?php echo $currency['name']; ?></option>
                                                            <?php endforeach;?>
                                                            </select>
                                                        </div>
                                                    </div>

                                                    <div class="col-md-6 custom-from-sent pointer-none" style="z-index: 1;">
                                                        <div class="form-group" id="sent_hawala_account_row">
                                                            <label><?= _lang($__language,'channel_sent_hawala__form_input_from_account'); ?></label>
                                                            <select class="chosen-select form-control customSelect" name="from_account" id="channel_sent_hwala_from_account">
                                                                <option value=""><?= _lang($__language,'channel_sent_hawala__form_input_from_account_placeholder'); ?></option>
                                                                <?php foreach($customers as $customer){?>
                                                                <option <?php if($customer['uid'] == channel_account()){echo "selected='selected'";}?> value="<?php echo $customer['uid']; ?>"><?php echo $customer['account']." (".customer_name($customer['uid']).")"; ?></option>
                                                            <?php }?>
                                                            </select>
                                                        </div>
                                                    </div>

                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <label><?= _lang($__language,'channel_sent_hawala__form_input_send_amount'); ?></label>
                                                            <input type="text" name="send_amount" value="<?= $hawala['send_amount']; ?>" placeholder="<?= _lang($__language,'channel_sent_hawala__form_input_send_amount_placeholder'); ?>" class="form-control channel_sent_hawala_send_amount">
                                                        </div>
                                                    </div>

                                                    <div class="col-md-6 form-group">
                                                        <label><?= _lang($__language,'channel_sent_hawala__form_input_details'); ?></label>
                                                        <input class="form-control custom-bg-input" name="description" placeholder="<?= _lang($__language,'channel_sent_hawala__form_input_details_placeholder'); ?>" value="<?= $hawala['description']; ?>">
                                                    </div>


                                                </div>
                                            </div>

                                            <div class="col-md-6">
                                                <div class="row">
                                                    
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <label><?= _lang($__language,'channel_sent_hawala__form_input_hawala_number'); ?></label>
                                                            <input type="text" name="hawala_num" placeholder="<?= _lang($__language,'channel_sent_hawala__form_input_hawala_number_placeholder'); ?>" class="form-control sent_hawala_elm_input" value="<?= $hawala['rec_hawala_num']; ?>">
                                                        </div>
                                                    </div>

                                                    <div class="col-md-6">
                                                        <?php
                                                        if($calendar == 'english'){ ?>
                                                            <div class="form-group">
                                                                <label><?= _lang($__language,'channel_sent_hawala__form_input_date'); ?></label>
                                                                <input type="date" name="hawala_date" placeholder="<?= _lang($__language,'channel_sent_hawala__form_input_date_placeholder'); ?>" class="form-control" value="<?php echo $hawala['rec_hawala_date']; ?>">
                                                            </div>
                                                        <?php } else{?>
                                                            <div class="form-group">
                                                                <label><?= _lang($__language,'channel_sent_hawala__form_input_date'); ?></label>
                                                                <input type="text" name="hawala_date" placeholder="<?= _lang($__language,'channel_sent_hawala__form_input_date_placeholder'); ?>" class="form-control persian-date" value="<?php echo display_true_date($hawala['rec_hawala_date']); ?>">
                                                            </div>
                                                        <?php } ?>
                                                    </div>

                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <label><?= _lang($__language,'channel_sent_hawala__form_input_receiver'); ?></label>
                                                            <input type="text" name="reciever_name" placeholder="<?= _lang($__language,'channel_sent_hawala__form_input_receiver_placeholder'); ?>" class="form-control" value="<?= $hawala['reciever_name']; ?>">
                                                        </div>
                                                    </div>

                                                    <div class="col-md-6 channel_hawala_exchange_type_row <?php if($hawala['channel_hawala_is_rate'] == 'simple'){echo 'display-none';}?>">
                                                        <div class="form-group">
                                                            <label><?= _lang($__language,'channel_sent_hawala__form_input_received_currency'); ?></label>
                                                            <select class="chosen-select form-control customSelect s-hawala-sl" name="recieved_currency" id="channel_sent_hawala_recieved_currency">
                                                                <option value=""><?= _lang($__language,'channel_sent_hawala__form_input_received_currency_placeholder'); ?></option>
                                                                <?php foreach($currencies as $currency):?>
                                                                <option <?php if($hawala['rec_currency'] == $currency['uid']){echo "selected='selected'";}?> value="<?php echo $currency['uid']; ?>"><?php echo $currency['name']; ?></option>
                                                            <?php endforeach;?>
                                                            </select>
                                                        </div>
                                                    </div>

                                                    <div class="col-md-6 text-center channel_hawala_exchange_type_row <?php if($hawala['channel_hawala_is_rate'] == 'simple'){echo 'display-none';}?>">
                                                        <div class="radio-inline" style="margin-top: 23px;">
                                                            <label class="radio radio-accent radio-success" style="width: 150px;">
                                                            <input type="radio" name="channel_sent_hawala_calculation_type" id="multiply_sent_hawala" value="multiply_rec_hawala" <?php if($hawala['rec_hawala_calculation_type'] == 'multiply_rec_hawala'){echo "checked";}?>>
                                                            <span></span><?= _lang($__language,'channel_sent_hawala__form_input_calculation_type_multiply'); ?> </label>
                                                            <label class="radio radio-accent radio-danger">
                                                            <input type="radio" name="channel_sent_hawala_calculation_type" id="divide_sent_hawala" value="divide_rec_hawala" <?php if($hawala['rec_hawala_calculation_type'] == 'divide_rec_hawala'){echo "checked";}?>>
                                                            <span></span><?= _lang($__language,'channel_sent_hawala__form_input_calculation_type_divide'); ?> </label>
                                                        </div>
                                                    </div>

                                                    <div class="col-md-6 channel_hawala_exchange_type_row <?php if($hawala['channel_hawala_is_rate'] == 'simple'){echo 'display-none';}?>">
                                                        <div class="form-group channle-rate-input">
                                                            <label><?= _lang($__language,'channel_sent_hawala__form_input_rate'); ?></label>
                                                            <input type="text" name="rate" placeholder="<?= _lang($__language,'channel_sent_hawala__form_input_rate_placeholder'); ?>" class="form-control channel_sent_hawala_rate" value="<?= $hawala['rate']; ?>">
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
                                                                <option value="<?= $hawala['to_account']; ?>"><?= $hawala['to_account_name']; ?></option>
                                                            </select>
                                                        </div>
                                                    </div>

                                                    <div class="col-md-6 channel_hawala_exchange_type_row <?php if($hawala['channel_hawala_is_rate'] == 'simple'){echo 'display-none';}?>">
                                                        <div class="form-group">
                                                            <label><?= _lang($__language,'channel_sent_hawala__form_input_received_amount'); ?></label>
                                                            <input type="text" name="recieved_amount" value="<?= $hawala['rec_amount']; ?>" placeholder="<?= _lang($__language,'channel_sent_hawala__form_input_received_amount_placeholder'); ?>" class="form-control channel_sent_hawala_rec_amount">
                                                        </div>
                                                    </div>

                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <label><?= _lang($__language,'channel_sent_hawala__form_input_commission'); ?></label>
                                                            <input type="text" name="commission" placeholder="<?= _lang($__language,'channel_sent_hawala__form_input_commission_placeholder'); ?>" value="<?= $hawala['debit_commission']; ?>" class="form-control">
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
                                                        <span class="svg-icon">
                                                            <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                                                <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                                    <rect x="0" y="0" width="24" height="24"/>
                                                                    <path d="M3,13.5 L19,12 L3,10.5 L3,3.7732928 C3,3.70255344 3.01501031,3.63261921 3.04403925,3.56811047 C3.15735832,3.3162903 3.45336217,3.20401298 3.70518234,3.31733205 L21.9867539,11.5440392 C22.098181,11.5941815 22.1873901,11.6833905 22.2375323,11.7948177 C22.3508514,12.0466378 22.2385741,12.3426417 21.9867539,12.4559608 L3.70518234,20.6826679 C3.64067359,20.7116969 3.57073936,20.7267072 3.5,20.7267072 C3.22385763,20.7267072 3,20.5028496 3,20.2267072 L3,13.5 Z" fill="#000000"/>
                                                                </g>
                                                            </svg>
                                                        </span>
                                                        <?= _lang($__language,'channel_sent_hawala__edit_form_update_button'); ?>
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