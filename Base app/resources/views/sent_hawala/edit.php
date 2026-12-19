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
                <span class="font-weight-bold mr-4"><?= _lang($__language,'sent_hawala__titles_top_edit'); ?></span>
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
                                    <?php
                                        $edit_url = url('/sent_hawala/update/').'/'.$hawala['uid'];
                                        if($hawala['is_channel'] == 'yes')
                                        {
                                            $edit_url = url('/sent_hawala_channel/update/').'/'.$hawala['uid'];
                                        }
                                    ?>
                                    <form id="sent-hawala-form" action="<?php echo $edit_url; ?>">
                                        <input type="hidden" name="is_channel" value="<?= $hawala['is_channel']; ?>">
                                        <input type="hidden" name="page_to_check" value="edit_sent_hawala">
                                        <input type="hidden" name="edit_to_account" value="<?= $hawala['to_account']; ?>">
                                        <input type="hidden" name="edit_send_currency" value="<?= $hawala['send_currency']; ?>">
                                        <input type="hidden" name="edit_hawala_number" value="<?= $hawala['hawala_num']; ?>">
                                        <?php echo csrf_field(); ?>
                                        <?php if($hawala['is_channel'] == 'yes'){?>
                                            <div class="row">
                                                <div class="col-md-12">
                                                    <div class="alert alert-custom alert-notice alert-light-danger fade show mb-0 p-3 font-weight-bolder" role="alert">
                                                        <?= _lang($__language,'sent_hawala__channel_hawala_update_note'); ?>
                                                    </div>
                                                </div>
                                            </div>
                                        <?php } ?>


                                        <div class="row">
                                            
                                            <div class="col-md-6">

                                                <div class="row">

                                                    <div class="col-md-6 <?php if($hawala['is_channel'] == 'yes'){echo 'pointer-none'; }?>">
                                                        <div class="form-group">
                                                            <label><?= _lang($__language,'sent_hawala__form_hawala_type'); ?></label>  
                                                            <select class="chosen-select form-control customSelect form-custom-select" name="sent_hawala_type">
                                                                <option <?php if($hawala['hawala_type'] == 'sent_hawala_cash'){echo "selected='selected'";}?> value="sent_hawala_cash"><?= _lang($__language,'sent_hawala__form_hawala_type_cash'); ?></option>
                                                                <option <?php if($hawala['hawala_type'] == 'sent_hawala_account'){echo "selected='selected'";}?> value="sent_hawala_account"><?= _lang($__language,'sent_hawala__form_hawala_type_account'); ?></option>
                                                            </select>
                                                        </div>
                                                    </div>

                                                    <div class="col-md-6 <?php if($hawala['is_channel'] == 'yes'){echo 'pointer-none'; }?>">
                                                        <div class="form-group">
                                                            <label><?= _lang($__language,'sent_hawala__form_transaction_type'); ?></label>  
                                                            <select class="chosen-select form-control customSelect form-custom-select" name="hawala_is_rate">
                                                                <option <?php if($hawala['hawala_is_rate'] == 'simple'){echo "selected='selected'";}?> value="simple"><?= _lang($__language,'sent_hawala__form_transaction_type_simple'); ?></option>
                                                                <option <?php if($hawala['hawala_is_rate'] == 'exchange'){echo "selected='selected'";}?> value="exchange"><?= _lang($__language,'sent_hawala__form_transaction_type_exchange'); ?></option>
                                                            </select>
                                                        </div>
                                                    </div>

                                                    <div class="col-md-6">
                                                        <?php
                                                        if($calendar == 'english'){ ?>
                                                            <div class="form-group">
                                                                <label><?= _lang($__language,'sent_hawala__form_input_date'); ?></label>
                                                                <input type="date" name="sent_hawala_date" placeholder="<?= _lang($__language,'sent_hawala__form_input_date_placeholder'); ?>" class="form-control custom-bg-input cv-required" value="<?php echo $hawala['hawala_date']; ?>">
                                                            </div>
                                                        <?php } else{?>
                                                            <div class="form-group">
                                                                <label><?= _lang($__language,'sent_hawala__form_input_date'); ?></label>
                                                                <input type="text" name="sent_hawala_date" placeholder="<?= _lang($__language,'sent_hawala__form_input_date_placeholder'); ?>" class="form-control custom-bg-input persian-date cv-required" value="<?php echo display_true_date($hawala['hawala_date']); ?>">
                                                            </div>
                                                        <?php } ?>
                                                    </div>

                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <label><?= _lang($__language,'sent_hawala__form_input_hawala_number'); ?></label>
                                                            <input type="text" name="hawala_num" value="<?php echo $hawala['hawala_num']; ?>" placeholder="<?= _lang($__language,'sent_hawala__form_input_hawala_number_placeholder'); ?>" class="form-control custom-bg-input sent_hawala_elm_input cv-required">
                                                        </div>
                                                    </div>

                                                    

                                                </div>


                                                <div class="row" style="border: 4px solid #000; width: 100%; margin: 8px auto;">
                                                    <div class="col-md-12">
                                                        <h3 class="text-center" style="border: 1px solid gray; margin-top: 5px; padding: 3px;"><?= _lang($__language,'sent_hawala__form_input_send_section_title'); ?></h3>
                                                    </div>

                                                    <div class="col-md-6" style="z-index: 2">
                                                        <div class="form-group">
                                                            <label><?= _lang($__language,'sent_hawala__form_input_send_currency'); ?></label>
                                                            <select class="chosen-select form-control customSelect form-custom-select s-hawala-sl" name="send_currency">
                                                                <option value=""><?= _lang($__language,'sent_hawala__form_input_send_currency_placeholder'); ?></option>
                                                                <?php foreach($currencies as $currency):?>
                                                                <option <?php if($hawala['send_currency'] == $currency['uid']){echo "selected='selected'";}?> value="<?php echo $currency['uid']; ?>"><?php echo $currency['name']; ?></option>
                                                            <?php endforeach;?>
                                                            </select>
                                                        </div>
                                                    </div>

                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <label><?= _lang($__language,'sent_hawala__form_input_send_amount'); ?></label>
                                                            <input type="text" name="send_amount" value="<?php echo $hawala['send_amount']; ?>" placeholder="<?= _lang($__language,'sent_hawala__form_input_send_amount_placeholder'); ?>" class="form-control custom-bg-input sent_hawala_send_amount cv-required">
                                                        </div>
                                                    </div>

                                                    <div class="col-md-12">
                                                        <div class="sent-hawala-exchange-columns <?php if($hawala['hawala_is_rate'] == 'simple'){echo 'display-none'; }?>" style="height: 70px;"></div>
                                                    </div>

                                                </div>

                                                <div class="row">
                                                    

                                                    <div class="col-md-12 custom-from-sent <?php if($hawala['is_channel'] == 'yes'){echo 'pointer-none'; }?> <?php if($hawala['hawala_type'] == 'sent_hawala_cash'){echo "pointer-none";}?>">
                                                        <div class="form-group" id="sent_hawala_account_row">
                                                            <label><?= _lang($__language,'sent_hawala__form_input_from_account'); ?></label>
                                                            <select class="chosen-select form-control customSelect ex-required" name="from_account">
                                                                <option value=""><?= _lang($__language,'sent_hawala__form_input_from_account_placeholder'); ?></option>
                                                                <?php if($hawala['hawala_type'] == 'sent_hawala_cash'){?>
                                                                    <?php foreach($customers as $customer):?>
                                                                        <option <?php if($hawala['from_account'] == $customer['uid']){echo "selected='selected'";}?> value="<?php echo $customer['uid']; ?>"><?php echo $customer['account']." (".customer_name($customer['uid']).")"; ?></option>
                                                                    <?php endforeach;?>
                                                                <?php }else{ ?>
                                                                    <?php foreach($customers as $customer){?>
                                                                        <?php if($customer['is_customer'] == 'no'){?>
                                                                        <option <?php if($hawala['from_account'] == $customer['uid']){echo "selected='selected'";}?> value="<?php echo $customer['uid']; ?>"><?php echo $customer['account']." (".customer_name($customer['uid']).")"; ?></option>
                                                                    <?php }} ?>
                                                                <?php } ?>
                                                            </select>
                                                        </div>
                                                    </div>


                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <label><?= _lang($__language,'sent_hawala__form_input_credit_comm_currency'); ?></label>
                                                            <select class="chosen-select form-control customSelect form-custom-select s-hawala-sl" name="credit_commission_currency" id="credit_commission_currency">
                                                                <option value=""><?= _lang($__language,'sent_hawala__form_input_credit_comm_currency_placeholder'); ?></option>
                                                                <?php foreach($currencies as $currency):?>
                                                                <option <?php if($hawala['credit_commission_currency'] == $currency['uid']){echo "selected='selected'";}?> value="<?php echo $currency['uid']; ?>"><?php echo $currency['name']; ?></option>
                                                            <?php endforeach;?>
                                                            </select>
                                                        </div>
                                                    </div>

                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <label><?= _lang($__language,'sent_hawala__form_input_credit_comm_amount'); ?></label>
                                                            <input type="text" name="credit_commission" value="<?= $hawala['credit_commission']; ?>" placeholder="<?= _lang($__language,'sent_hawala__form_input_credit_comm_amount_placeholder'); ?>" class="form-control custom-bg-input">
                                                        </div>
                                                    </div>

                                                    <div class="col-md-6 form-group">
                                                        <label><?= _lang($__language,'sent_hawala__form_input_details'); ?></label>
                                                        <input type="text" class="form-control custom-bg-input" name="description" value="<?= $hawala['description']; ?>" placeholder="<?= _lang($__language,'sent_hawala__form_input_details_placeholder'); ?>">
                                                    </div>

                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <label><?= _lang($__language,'sent_hawala__form_input_province'); ?></label>
                                                            <input type="text" name="province" value="<?= $hawala['province']; ?>" placeholder="<?= _lang($__language,'sent_hawala__form_input_province'); ?>" class="form-control custom-bg-input">
                                                        </div>
                                                    </div>

                                                </div>

                                            </div>


                                            
                                            <div class="col-md-6">
                                                <div class="row">
                                                    
                                                    <div class="col-md-6 form-group">
                                                        <label><?= _lang($__language,'sent_hawala__form_from_account_balance'); ?></label>
                                                        <input type="text" id="sent_hawala_purchase_account_span" <?= text_color(customer_currency_balance_text($hawala['from_account'],$hawala['send_currency'])); ?> value="<?= customer_currency_balance_text($hawala['from_account'],$hawala['send_currency']); ?>" class="form-control custom-bg-input" readonly>
                                                    </div>
                                                    <div class="col-md-6 form-group">
                                                        <label><?= _lang($__language,'sent_hawala__form_to_account_balance'); ?></label>
                                                        <input type="text" id="sent_hawala_sale_account_span" <?= text_color(customer_currency_balance_text($hawala['to_account'],$hawala['recieved_currency'])); ?> value="<?= customer_currency_balance_text($hawala['to_account'],$hawala['recieved_currency']); ?>" class="form-control custom-bg-input" readonly>
                                                    </div>

                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <label>
                                                                <?= _lang($__language,'sent_hawala__form_input_sender'); ?>
                                                            </label>
                                                            <input type="text" name="sender_name" value="<?= $hawala['sender_name']; ?>" placeholder="<?= _lang($__language,'sent_hawala__form_input_sender_placeholder'); ?>" class="form-control custom-bg-input">
                                                        </div>
                                                    </div>

                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <label><?= _lang($__language,'sent_hawala__form_input_receiver'); ?>
                                                            </label>
                                                            <input type="text" name="reciever_name" value="<?= $hawala['reciever_name']; ?>" placeholder="<?= _lang($__language,'sent_hawala__form_input_receiver_placeholder'); ?>" class="form-control custom-bg-input">
                                                        </div>
                                                    </div>

                                                </div>


                                                <div class="row" style="border: 4px solid #000; width: 100%; margin: 8px auto;">
                                                    <div class="col-md-12">
                                                        <h3 class="text-center" style="border: 1px solid gray; margin-top: 5px; padding: 3px;"><?= _lang($__language,'sent_hawala__form_input_received_section_title'); ?></h3>
                                                    </div>

                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <label><?= _lang($__language,'sent_hawala__form_input_received_currency'); ?> <span class="text-danger">*</span></label>
                                                            <select class="chosen-select form-control customSelect form-custom-select s-hawala-sl" name="recieved_currency">
                                                                <option value=""><?= _lang($__language,'sent_hawala__form_input_received_currency_placeholder'); ?></option>
                                                                <?php foreach($currencies as $currency):?>
                                                                <option <?php if($hawala['recieved_currency'] == $currency['uid']){echo "selected='selected'";}?> value="<?php echo $currency['uid']; ?>"><?php echo $currency['name']; ?></option>
                                                            <?php endforeach;?>
                                                            </select>
                                                        </div>
                                                    </div>

                                                    <div class="col-md-6 pointer-none">
                                                        <div class="form-group">
                                                            <label><?= _lang($__language,'sent_hawala__form_input_received_amount'); ?></label>
                                                            <input type="text" name="recieved_amount" value="<?php echo $hawala['recieved_amount']; ?>" placeholder="<?= _lang($__language,'sent_hawala__form_input_received_amount_placeholder'); ?>" class="form-control custom-bg-input">
                                                        </div>
                                                    </div>

                                                    <div class="col-md-6 sent-hawala-exchange-columns <?php if($hawala['hawala_is_rate'] == 'simple'){echo 'display-none'; }?>">
                                                        <div class="form-group">
                                                            <label><?= _lang($__language,'exchange__form_input_rate'); ?> <span class="text-danger">*</span></label>
                                                            <input type="text" class="form-control custom-bg-input" name="rate" value="<?php echo $hawala['rate']; ?>" placeholder="0.00" aria-label="Amount (to the nearest dollar)">
                                                        </div>
                                                    </div>

                                                    <div class="col-md-6 sent-hawala-exchange-columns <?php if($hawala['hawala_is_rate'] == 'simple'){echo 'display-none'; }?>">
                                                        <div class="form-group">
                                                            <label><?= _lang($__language,'sent_hawala__form_input_calculation_type'); ?> <span class="text-danger">*</span></label>
                                                            <select class="chosen-select form-control customSelect form-custom-select" name="sent_hawala_calculation_type">
                                                                <option <?php if($hawala['sent_hawala_calculation_type'] == 'multiply'){echo "selected='selected'";}?> value="multiply"><?= _lang($__language,'sent_hawala__form_input_calculation_type_multiply'); ?></option>
                                                                <option <?php if($hawala['sent_hawala_calculation_type'] == 'divide'){echo "selected='selected'";}?> value="divide"><?= _lang($__language,'sent_hawala__form_input_calculation_type_divide'); ?></option>
                                                            </select>
                                                        </div>
                                                    </div>                                                    

                                                </div>


                                                <div class="row">
                                                    

                                                    <div class="col-md-12 <?php if($hawala['is_channel'] == 'yes'){echo 'pointer-none'; }?>">
                                                        <div class="form-group" id="sent_hawala_account_row_to">
                                                            <label><?= _lang($__language,'sent_hawala__form_input_to_account'); ?></label>
                                                            <select class="chosen-select form-control customSelect s-hawala-sl" name="to_account">
                                                                <option value=""><?= _lang($__language,'sent_hawala__form_input_to_account_placeholder'); ?></option>

                                                                <?php foreach($customers_brancher as $branch_row){?>
                                                                    <option <?php if($hawala['to_account'] == $branch_row['uid']){echo "selected='selected'";}?> value="<?php echo $branch_row['uid']; ?>"><?php echo $branch_row['account']." (".customer_name($branch_row['uid']).")"; ?></option>
                                                                <?php } ?>
                                                                
                                                                <?php foreach($customers as $customer){?>
                                                                <?php if($customer['is_customer'] == 'yes' AND $customer['uid'] != branch_company_account()){?>
                                                                <option <?php if($hawala['to_account'] == $customer['uid']){echo "selected='selected'";}?> value="<?php echo $customer['uid']; ?>"><?php echo $customer['account']." (".customer_name($customer['uid']).")"; ?></option>
                                                            <?php }} ?>
                                                            </select>
                                                        </div>
                                                    </div>

                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <label><?= _lang($__language,'sent_hawala__form_input_debit_comm_currency'); ?></label>
                                                            <select class="chosen-select form-control customSelect form-custom-select s-hawala-sl" name="debit_commission_currency" id="debit_commission_currency">
                                                                <option value=""><?= _lang($__language,'sent_hawala__form_input_debit_comm_currency_placeholder'); ?></option>
                                                                <?php foreach($currencies as $currency):?>
                                                                <option <?php if($hawala['debit_commission_currency'] == $currency['uid']){echo "selected='selected'";}?> value="<?php echo $currency['uid']; ?>"><?php echo $currency['name']; ?></option>
                                                            <?php endforeach;?>
                                                            </select>
                                                        </div>
                                                    </div>

                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <label><?= _lang($__language,'sent_hawala__form_input_debit_comm_amount'); ?></label>
                                                            <input type="text" name="debit_commission" value="<?= $hawala['debit_commission']; ?>" placeholder="<?= _lang($__language,'sent_hawala__form_input_debit_comm_amount_placeholder'); ?>" class="form-control custom-bg-input">
                                                        </div>
                                                    </div>

                                                    <div class="col-md-6 hawala_doc_col ">
                                                        <div class="form-group">
                                                            <label><?= _lang($__language,'sent_hawala__form_input_document'); ?></label>
                                                            <div class="body">
                                                                <input type="file" class="dropify" name="hawala_doc">
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="col-md-6 text-right mt-2">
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
                                                                <?= _lang($__language,'sent_hawala__edit_form_update_button'); ?>
                                                            </button>            
                                                        </div>
                                                    </div>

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