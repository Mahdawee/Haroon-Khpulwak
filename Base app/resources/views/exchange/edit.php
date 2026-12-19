<style type="text/css">
    .select2.select2-container.select2-container--default{width: 100% !important;}
</style>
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
                <span class="font-weight-bold mr-4"><?= _lang($__language,'exchange__breadcrums_edit'); ?></span>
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
                            <form id="exchange-form" action="<?php echo url('/exchange/update/').'/'.$exchange['uid'];?>">
                                <input type="hidden" name="company_account_ex" value="<?= $company_account; ?>">
                                <input type="hidden" name="calculation_input" value="<?= $exchange['calculation_input']; ?>">
                                <?php echo csrf_field(); ?>
                                <div class="row">
                                    <div class="col-md-4 exchange-form-info-col display-none">
                                        <div class="form-group">
                                            <label><?= _lang($__language,'exchange__form_input_sender_info_name'); ?></label>
                                            <input type="text" name="customer_info_name" value="<?php echo $exchange['customer_info_name']; ?>" class="form-control custom-bg-input">
                                        </div>
                                    </div>

                                    <div class="col-md-4 exchange-form-info-col display-none">
                                        <div class="form-group">
                                            <label><?= _lang($__language,'exchange__form_input_sender_info_father_name'); ?></label>
                                            <input type="text" name="customer_info_father_name" value="<?php echo $exchange['customer_info_father_name']; ?>" class="form-control custom-bg-input">
                                        </div>
                                    </div>

                                    <div class="col-md-4 exchange-form-info-col display-none">
                                        <div class="form-group">
                                            <label><?= _lang($__language,'exchange__form_input_sender_info_mobile'); ?></label>
                                            <input type="text" name="customer_info_mobile" value="<?php echo $exchange['customer_info_mobile']; ?>" class="form-control custom-bg-input">
                                        </div>
                                    </div>

                                    <div class="col-md-4 exchange-form-info-col display-none">
                                        <div class="form-group">
                                            <label><?= _lang($__language,'exchange__form_input_sender_info_address'); ?></label>
                                            <input type="text" name="customer_info_address" value="<?php echo $exchange['customer_info_address']; ?>" class="form-control custom-bg-input">
                                        </div>
                                    </div>

                                    <div class="col-md-4 exchange-form-info-col display-none">
                                        <div class="form-group">
                                            <label><?= _lang($__language,'exchange__form_input_sender_info_tazkira'); ?></label>
                                            <input type="text" name="customer_info_tazkira" value="<?php echo $exchange['customer_info_tazkira']; ?>" class="form-control custom-bg-input">
                                        </div>
                                    </div>
                                    <div class="col-md-4 exchange-form-info-col display-none">
                                        <div class="form-group">
                                            <label><?= _lang($__language,'exchange__form_input_sender_info_source_of_income'); ?></label>
                                            <input type="text" name="source_of_income" value="<?php echo $exchange['source_of_income']; ?>" class="form-control custom-bg-input">
                                        </div>
                                    </div>

                                    <div class="col-md-4 exchange-form-info-col display-none">
                                        <div class="form-group">
                                            <label><?= _lang($__language,'exchange__form_input_sender_info_goal_of_exchange'); ?></label>
                                            <input type="text" name="goal_of_exchange" value="<?php echo $exchange['goal_of_exchange']; ?>" class="form-control custom-bg-input">
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label><?= _lang($__language,'exchange__form_exchange_type'); ?></label>  
                                            <select class="chosen-select form-control customSelect form-custom-select" name="exchange_type">
                                                <option <?php if($exchange['exchange_type'] == 'cash_exchange'){echo "selected='selected'";}?> value="cash_exchange"><?= _lang($__language,'exchange__form_exchange_type_cash'); ?></option>
                                                <option <?php if($exchange['exchange_type'] == 'account_exchange'){echo "selected='selected'";}?> value="account_exchange"><?= _lang($__language,'exchange__form_exchange_type_account'); ?></option>
                                                <option <?php if($exchange['exchange_type'] == 'client_to_client'){echo "selected='selected'";}?> value="client_to_client"><?= _lang($__language,'exchange__form_exchange_type_client_to_client'); ?></option>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label><?= _lang($__language,'exchange__form_exchange_type_transaction'); ?></label>  
                                            <select class="chosen-select form-control customSelect form-custom-select" name="sale_purchase_ex">
                                                <option <?php if($exchange['sale_purchase_ex'] == 'purchase'){echo "selected='selected'";}?> value="purchase"><?= _lang($__language,'exchange__form_transaction_type_purchase'); ?></option>
                                                <option <?php if($exchange['sale_purchase_ex'] == 'sale'){echo "selected='selected'";}?> value="sale"><?= _lang($__language,'exchange__form_transaction_type_sale'); ?></option>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <?php
                                        if($calendar == 'english'){ ?>
                                            <div class="form-group">
                                                <label><?= _lang($__language,'exchange__form_input_date'); ?></label>
                                                <input type="date" name="exchange_date" value="<?php echo $exchange['exchange_date']; ?>" placeholder="<?= _lang($__language,'exchange__form_input_date_placeholder'); ?>" class="form-control custom-bg-input" value="<?php echo date("Y-m-d"); ?>">
                                            </div>
                                        <?php } else{?>
                                            <div class="form-group">
                                                <label><?= _lang($__language,'exchange__form_input_date'); ?></label>
                                                <input type="text" name="exchange_date" value="<?php echo display_true_date($exchange['exchange_date']); ?>" placeholder="<?= _lang($__language,'exchange__form_input_date_placeholder'); ?>" class="form-control custom-bg-input persian-date" value="<?php echo display_true_date(date("Y/m/d")); ?>">
                                            </div>
                                        <?php } ?>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label><?= _lang($__language,'exchange__form_input_purchase_currency'); ?></label>
                                            <select class="chosen-select form-control customSelect form-custom-select" name="purchase_currency" id="exchange_purchase_currency">
                                                <option value=""><?= _lang($__language,'exchange__form_input_purchase_currency_placeholder'); ?></option>
                                                <?php foreach($currencies as $currency):?>
                                                <option <?php if($exchange['purchase_currency'] == $currency['uid']){echo "selected='selected'";}?> data-usd-high="<?= $currency['is_high']; ?>" data-rate="<?= $currency['usd_rate']; ?>" value="<?php echo $currency['uid']; ?>"><?php echo $currency['name']; ?></option>
                                            <?php endforeach;?>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label><?= _lang($__language,'exchange__form_input_purchase_amount'); ?></label>
                                            <input type="text" name="purchase_amount" value="<?php echo $exchange['purchase_amount']; ?>" placeholder="<?= _lang($__language,'exchange__form_input_purchase_amount_placeholder'); ?>" class="form-control custom-bg-input exchange_purchase_amount <?php if($exchange['calculation_input'] == 'sale_amount'){echo 'amount_from_calculate'; }else{ echo 'amount_to_calculate'; }?>">
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label><?= _lang($__language,'exchange__form_input_sale_currency'); ?></label>
                                            <select class="chosen-select form-control customSelect form-custom-select" name="sale_currency" id="exchange_sale_currency">
                                                <option value=""><?= _lang($__language,'exchange__form_input_sale_currency_placeholder'); ?></option>
                                                <?php foreach($currencies as $currency):?>
                                                <option <?php if($exchange['sale_currency'] == $currency['uid']){echo "selected='selected'";}?> data-usd-high="<?= $currency['is_high']; ?>" data-rate="<?= $currency['usd_rate']; ?>" value="<?php echo $currency['uid']; ?>"><?php echo $currency['name']; ?></option>
                                            <?php endforeach;?>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label><?= _lang($__language,'exchange__form_input_rate'); ?></label>
                                            <input type="text" name="rate" value="<?php echo $exchange['rate']; ?>" placeholder="<?= _lang($__language,'exchange__form_input_rate_placeholder'); ?>" class="form-control custom-bg-input exchange_rate_field">
                                            <input type="hidden" name="rate_field_default" value="<?php echo $exchange['rate_field_default']; ?>" class="form-control custom-bg-input exchange_rate_field_default">
                                        </div>
                                    </div>
                                    
                                    
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label><?= _lang($__language,'exchange__form_input_rate_calculation'); ?></label>  
                                            <select class="chosen-select form-control customSelect form-custom-select" name="exchange_calculation_type">
                                                <option <?php if($exchange['exchange_calculation_type'] == 'multiply_exchange'){echo "selected='selected'";}?> value="multiply_exchange"><?= _lang($__language,'exchange__form_input_rate_multiply'); ?></option>
                                                <option <?php if($exchange['exchange_calculation_type'] == 'divide_exchange'){echo "selected='selected'";}?> value="divide_exchange"><?= _lang($__language,'exchange__form_input_rate_divide'); ?></option>
                                            </select>
                                        </div>
                                    </div>

                                    <?php
                                        if($exchange['profit_status'] == 'profit')
                                        {
                                            $color_text = 'green !important;';
                                        }
                                        else if($exchange['profit_status'] == 'loss')
                                        {
                                            $color_text = 'red !important;';
                                        }
                                        else
                                        {
                                            $color_text = '#0000b4 !important;';
                                        }
                                    ?>

                                    
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label><?= _lang($__language,'exchange__form_input_sale_amount'); ?></label>
                                            <input type="text" name="sale_amount" value="<?php echo $exchange['sale_amount']; ?>" style="color: <?= $color_text; ?>" placeholder="<?= _lang($__language,'exchange__form_input_sale_amount_placeholder'); ?>" class="form-control custom-bg-input exchange_sale_amount <?php if($exchange['calculation_input'] == 'sale_amount'){echo 'amount_to_calculate'; }else{ echo 'amount_from_calculate'; }?>">
                                            <input type="hidden" name="sale_amount_default" value="<?php echo $exchange['sale_amount_default']; ?>" placeholder="<?= _lang($__language,'exchange__form_input_sale_amount_placeholder'); ?>" class="form-control custom-bg-input exchange_sale_amount_default">
                                        </div>
                                    </div>


                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label><?= _lang($__language,'exchange__form_input_profit_loss'); ?><span class="profit-loss-label"></span></label>
                                            <input type="text" name="profit_loss" value="<?php echo $exchange['profit_loss']; ?>" class="form-control custom-bg-input exchange_profit_loss_amount">
                                            <input type="hidden" name="profit_status" value="<?php echo $exchange['profit_status']; ?>" class="form-control custom-bg-input exchange_profit_status" readonly>
                                        </div>
                                    </div>

                                    <div class="col-md-4 exchange_purchase_account_col exchange_account_row <?php if($exchange['sale_purchase_ex'] == 'purchase' AND $exchange['exchange_type'] == 'account_exchange'){echo 'pointer-none';}?>" style="<?php if($exchange['exchange_type'] == 'cash_exchange'){echo "display: none;";}else{echo "display: flex;";}?>">
                                        <div class="form-group" style="width: 100%;">
                                            <label style="display: block;"><?= _lang($__language,'exchange__form_input_purchase_account'); ?></label>
                                            <select class="chosen-select form-control customSelect form-custom-select" name="purchase_account" id="exchange_purchase_account">
                                                <option value=""><?= _lang($__language,'exchange__form_input_purchase_account_placeholder'); ?></option>
                                                <?php foreach($customers as $customer){
                                                    if($exchange['exchange_type'] == 'client_to_client')
                                                    {
                                                        if($customer['built_in'] == 'yes'){continue;}
                                                    }
                                                ?>
                                                    <option <?php if($exchange['purchase_account'] == $customer['uid']){echo "selected='selected'";}?> value="<?php echo $customer['uid']; ?>"><?php echo $customer['account']." (".customer_name($customer['uid']).")"; ?></option>
                                                <?php } ?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-4 exchange_sale_account_col exchange_account_row  <?php if($exchange['sale_purchase_ex'] == 'sale' AND $exchange['exchange_type'] == 'account_exchange'){echo 'pointer-none';}?>" style="<?php if($exchange['exchange_type'] == 'cash_exchange'){echo "display: none;";}else{echo "display: flex;";}?>">
                                        <div class="form-group" style="width: 100%;">
                                            <label style="display: block;"><?= _lang($__language,'exchange__form_input_sale_account'); ?></label>
                                            <select class="chosen-select form-control customSelect form-custom-select" name="sale_account" id="exchange_sale_account">
                                                <option value=""><?= _lang($__language,'exchange__form_input_sale_account_placeholder'); ?></option>
                                                <?php foreach($customers as $customer){
                                                    if($exchange['exchange_type'] == 'client_to_client')
                                                    {
                                                        if($customer['built_in'] == 'yes'){continue;}
                                                    }
                                                ?>
                                                    <option <?php if($exchange['sale_account'] == $customer['uid']){echo "selected='selected'";}?> value="<?php echo $customer['uid']; ?>"><?php echo $customer['account']." (".customer_name($customer['uid']).")"; ?></option>
                                                <?php } ?>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-md-4 form-group">
                                        <label><?= _lang($__language,'exchange__form_input_details'); ?></label>
                                        <input class="form-control custom-bg-input" name="description" value="<?php echo $exchange['description']; ?>" placeholder="<?= _lang($__language,'exchange__form_input_details_placeholder'); ?>">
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

                                <div class="row mt-2">
                                    <div class="col-md-12 text-right">
                                        <a class="btn btn-danger btn-shadow font-weight-bold url-elem" href="<?php echo url('/exchange'); ?>"><?= _lang($__language,'exchange__form_input_cancel_button'); ?></a>
                                        <button class="btn btn-success btn-shadow font-weight-bold" type="submit">
                                            <span class="svg-icon">
                                                <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                                    <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                        <rect x="0" y="0" width="24" height="24"/>
                                                        <path d="M3,13.5 L19,12 L3,10.5 L3,3.7732928 C3,3.70255344 3.01501031,3.63261921 3.04403925,3.56811047 C3.15735832,3.3162903 3.45336217,3.20401298 3.70518234,3.31733205 L21.9867539,11.5440392 C22.098181,11.5941815 22.1873901,11.6833905 22.2375323,11.7948177 C22.3508514,12.0466378 22.2385741,12.3426417 21.9867539,12.4559608 L3.70518234,20.6826679 C3.64067359,20.7116969 3.57073936,20.7267072 3.5,20.7267072 C3.22385763,20.7267072 3,20.5028496 3,20.2267072 L3,13.5 Z" fill="#000000"/>
                                                    </g>
                                                </svg>
                                            </span>
                                            <?= _lang($__language,'exchange__form_input_update_button'); ?>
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