<style type="text/css">
    /*#kt_header{display: none;}*/
    .aside-enabled .header.header-fixed{left: 0 !important; right: 0 !important; background: #f4f4f4;}
    #kt_wrapper{width: 100%; margin: 0 auto; padding: 0; padding-top: 40px; background: #fff; }
    #kt_aside{display: none !important;}
    #kt_header_mobile{display: none !important;}
    #kt_footer{display: none !important;}
    #kt_scrolltop{display: none;}
    body{color: #000 !important;}
    .table-wrapper{
      overflow-y: scroll;
      height: 500px;
    }

    .table-wrapper th{
        position: sticky;
        top: 0;
    }

    .select2-container--default .select2-selection--single .select2-selection__rendered
    {font-size: 11px !important; padding: 6px !important;}
    .daily-transactions-input
    {
        padding: 12px !important;
        height: 30px !important;
        font-size: 11px !important;
    }
</style>

<?php
$today_date = get_true_date($date_filter);
$yesterday_date = date("Y-m-d", strtotime($today_date . ' -1 day '));
$table_currencies_span = 1;
$table_records_currencies_span = 1;
$currencies_count = count($currencies);
if($currencies_count > 0){$table_currencies_span = $currencies_count * 2; $table_records_currencies_span = $currencies_count;}
?>
<!-- begin::Content--> 
<div class="content d-flex flex-column flex-column-fluid" id="kt_content">
    <!--begin::Entry-->
    <div class="d-flex flex-column-fluid">
        <!--begin::Container-->
        <div class="container-fluid">
            <!--begin::Dashboard-->
            <!--begin::Row-->
            <div class="row">
                <div class="col-md-12">
                    <div class="card card-custom">
                        <div class="card-body p-2">
                            
                            <div id="daily-transactions-top-table-row">
                                <!-- daily transactions top table -->
                                <table class="table table-bordered">
                                    <!-- yesteday cash rows -->
                                    <tr class="text-center">
                                        <th colspan="<?= $table_currencies_span; ?>" style="padding: 2px !important; color: #000; border-color: #000 !important; font-size: 12px !important; font-weight: 900 !important; background: #d9d8d8 !important;"><?= _lang($__language,'roznamcha_daily_transactions__listing_cash_thead_yesterday_cash').' ('.display_true_date($yesterday_date).')'; ?></th>
                                    </tr>
                                    <tr class="text-center">
                                        <?php foreach($currencies as $crow){?>
                                            <td colspan="2" style="padding: 2px !important; color: #000; border-color: #000 !important; font-size: 12px !important; font-weight: 900 !important;"><?= $crow['name']; ?></td>
                                        <?php } ?>
                                    </tr>
                                    <tr class="text-center">
                                        <?php foreach($currencies as $crow){
                                            $yesterday_currency_safe = isset($safe_details['safe_yesterday'][$crow['uid']]) ? $safe_details['safe_yesterday'][$crow['uid']] : 0;
                                            $yesterday_currency_hawala = isset($safe_details['hawala_yesterday'][$crow['uid']]) ? $safe_details['hawala_yesterday'][$crow['uid']] : 0;
                                            $actual_yesterday_cash = $yesterday_currency_safe + $yesterday_currency_hawala;
                                        ?>
                                            <td colspan="2" style="padding: 2px !important; color: #000; border-color: #000 !important; font-size: 12px !important; font-weight: 900 !important;">
                                                <?= system_amount_number_format($actual_yesterday_cash); ?>
                                            </td>
                                        <?php } ?>
                                    </tr>
                                    <!-- yesteday cash rows -->

                                    <!-- today debit credits rows -->
                                    <tr class="text-center">
                                        <th colspan="<?= $table_currencies_span; ?>" style="padding: 2px !important; color: #000; border-color: #000 !important; font-size: 12px !important; font-weight: 900 !important; background: #d9d8d8 !important;"><?= _lang($__language,'roznamcha_daily_transactions__listing_cash_thead_today_debit_credits').' ('.display_true_date($today_date).')'; ?></th>
                                    </tr>
                                    <tr class="text-center">
                                        <?php foreach($currencies as $crow){?>
                                            <td style="padding: 2px !important; background: #d9ffd6 !important; color: #000; border-color: #000 !important; font-size: 12px !important; font-weight: 900 !important;"><?= _lang($__language,'roznamcha_daily_transactions__listing_table_title_credit').' '.$crow['name']; ?></td>
                                            <td style="padding: 2px !important; background: #ffd6d6 !important; color: #000; border-color: #000 !important; font-size: 12px !important; font-weight: 900 !important;"><?= _lang($__language,'roznamcha_daily_transactions__listing_table_title_debit').' '.$crow['name']; ?></td>
                                        <?php } ?>
                                    </tr>
                                    <tr class="text-center">
                                        <?php foreach($currencies as $crow){
                                            $today_safe_credits = isset($safe_details['safe_same_day'][$crow['uid']]['credit']) ? $safe_details['safe_same_day'][$crow['uid']]['credit'] : 0;
                                            $today_safe_debits = isset($safe_details['safe_same_day'][$crow['uid']]['debit']) ? $safe_details['safe_same_day'][$crow['uid']]['debit'] : 0;
                                            $today_currency_hawala = isset($safe_details['hawala_same_day'][$crow['uid']]) ? $safe_details['hawala_same_day'][$crow['uid']] : 0;
                                            $today_safe_credits = $today_safe_credits + $today_currency_hawala;
                                        ?>
                                            <td style="padding: 2px !important; color: #000; border-color: #000 !important; font-size: 12px !important; font-weight: 900 !important;">
                                                <?= system_amount_number_format($today_safe_credits); ?>
                                            </td>
                                            <td style="padding: 2px !important; color: #000; border-color: #000 !important; font-size: 12px !important; font-weight: 900 !important;">
                                                <?= system_amount_number_format($today_safe_debits); ?>
                                            </td>
                                        <?php } ?>
                                    </tr>
                                    <!-- today debit credits rows -->

                                    <!-- today cash rows -->
                                    <tr class="text-center">
                                        <th colspan="<?= $table_currencies_span; ?>" style="padding: 2px !important; color: #000; border-color: #000 !important; font-size: 12px !important; font-weight: 900 !important; background: #d9d8d8 !important;"><?= _lang($__language,'roznamcha_daily_transactions__listing_cash_thead_all_cash').' ('.display_true_date($today_date).')'; ?></th>
                                    </tr>
                                    <tr class="text-center">
                                        <?php foreach($currencies as $crow){?>
                                            <td colspan="2" style="padding: 2px !important; color: #000; border-color: #000 !important; font-size: 12px !important; font-weight: 900 !important;"><?= $crow['name']; ?></td>
                                        <?php } ?>
                                    </tr>
                                    <tr class="text-center">
                                        <?php foreach($currencies as $crow){
                                            $all_currency_safe = isset($safe_details['safe_overall'][$crow['uid']]) ? $safe_details['safe_overall'][$crow['uid']] : 0;
                                            $all_currency_hawala = isset($safe_details['hawala_overall'][$crow['uid']]) ? $safe_details['hawala_overall'][$crow['uid']] : 0;
                                            $actual_all_cash = $all_currency_safe + $all_currency_hawala;
                                        ?>
                                            <td colspan="2" style="padding: 2px !important; color: #000; border-color: #000 !important; font-size: 12px !important; font-weight: 900 !important;">
                                                <?= system_amount_number_format($actual_all_cash); ?>
                                            </td>
                                        <?php } ?>
                                    </tr>
                                    <!-- today cash rows -->
                                </table>
                                <!-- daily transactions top table -->
                            </div>



                            <!-- daily transactions records sections -->
                            <form id="daily-transactions-search-form" action="<?= url('/daily-transactions'); ?>">
                                <div class="row m-0">

                                    <div class="col-md-9">
                                        <div class="row">
                                            <div class="col-md-3">
                                                <?php
                                                if($calendar == 'english'){ ?>
                                                    <div class="form-group">
                                                        <label style="font-size: 13px !important;"><?= _lang($__language,'roznamcha_daily_transactions__listing_filters_date_title'); ?></label>
                                                        <input type="date" style="padding: 4px 10px !important; font-size: 11px !important;" name="date_filter" value="<?= $date_filter; ?>" placeholder="<?= _lang($__language,'roznamcha_daily_transactions__listing_filters_date_placeholder'); ?>" class="form-control daily-transactions-input">
                                                    </div>
                                                <?php } else{?>
                                                    <div class="form-group">
                                                        <label style="font-size: 13px !important;"><?= _lang($__language,'roznamcha_daily_transactions__listing_filters_date_title'); ?></label>
                                                        <input type="text" style="padding: 4px 10px !important; font-size: 11px !important;" name="date_filter" value="<?= $date_filter; ?>" placeholder="<?= _lang($__language,'roznamcha_daily_transactions__listing_filters_date_placeholder'); ?>" class="form-control persian-date daily-transactions-input">
                                                    </div>
                                                <?php } ?>
                                            </div>
                                            <div class="col-md-3">
                                                <button type="submit" class="btn btn-outline-success btn-sm mr-3 mt-6"><i class="flaticon-search"></i><?= _lang($__language,'roznamcha_daily_transactions__listing_filters_button_search'); ?></button>
                                            </div>
                                            <div class="col-md-6">
                                                <h6 class="text-center"><?= _lang($__language,'roznamcha_daily_transactions__listing_title'); ?></h6>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-3 text-right">
                                        <button type="button" class="btn btn-outline-danger btn-sm mr-3 mt-6 daily-transactions-journal-form-elm"><i class="flaticon2-plus"></i><?= _lang($__language,'roznamcha_daily_transactions__listing_filters_button_add_journal'); ?></button>
                                        <button type="button" class="btn btn-outline-warning btn-sm mr-3 mt-6 daily-transactions-exchange-form-elm"><i class="flaticon2-plus"></i><?= _lang($__language,'roznamcha_daily_transactions__listing_filters_button_add_exchange'); ?></button>
                                    </div>
                                </div>
                            </form>

                            <!-- journal entry form -->
                            <div class="daily-transactions-journal-form-row display-none" style="margin-top: 3px; margin-bottom: 3px;">
                                <form id="daily-transactions-journal-form" action="<?= url('/journal/save-daily-transaction'); ?>">
                                    <div class="row m-0" style="border-top: 1px solid #d5d2d2; border-bottom: 1px solid #d5d2d2;">
                                        <div class="col-md-2">
                                            <div class="form-group">
                                                <label style="font-size: 11px !important;"><?= _lang($__language,'journal__form_account_title'); ?></label>
                                                <select class="chosen-select form-control customSelect form-custom-select cv-required" name="account">
                                                    <option value=""><?= _lang($__language,'journal__listing_filters_customer_placeholder'); ?></option>
                                                    <?php foreach($customers as $row){?>
                                                        <option value="<?= $row['uid']; ?>"><?= $row['account'].' ('.customer_name($row['uid']).')'; ?></option>
                                                    <?php } ?>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-2">
                                            <div class="form-group">
                                                <label style="font-size: 11px !important;"><?= _lang($__language,'journal__form_transaction_type_title'); ?></label>
                                                <select class="chosen-select form-control customSelect form-custom-select" name="type">
                                                    <option value="debit"><?= _lang($__language,'journal__form_transaction_type_debit'); ?></option>
                                                    <option value="credit"><?= _lang($__language,'journal__form_transaction_type_credit'); ?></option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-2">
                                            <div class="form-group">
                                                <label style="font-size: 11px !important;"><?= _lang($__language,'journal__form_currency_title'); ?></label>
                                                <select class="chosen-select form-control customSelect form-custom-select cv-required" name="currency">
                                                    <option value=""><?= _lang($__language,'journal__form_currency_placeholder'); ?></option>
                                                    <?php foreach($currencies as $currency):?>
                                                    <option value="<?php echo $currency['uid']; ?>"><?php echo $currency['name']; ?></option>
                                                <?php endforeach;?>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-2">
                                            <div class="form-group">
                                                <label style="font-size: 11px !important;"><?= _lang($__language,'journal__form_amount_title'); ?></label>
                                                <input type="text" name="amount" placeholder="<?= _lang($__language,'journal__form_amount_placeholder'); ?>" class="form-control custom-bg-input daily-transactions-input cv-required">
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <label style="font-size: 11px !important;"><?= _lang($__language,'journal__form_description_title'); ?></label>
                                            <input type="text" class="form-control custom-bg-input daily-transactions-input" name="description" placeholder="<?= _lang($__language,'journal__form_description_placeholder'); ?>">
                                        </div>
                                        <div class="col-md-1">
                                            <button type="submit" class="btn btn-outline-success btn-sm mr-3 mt-5"><i class="flaticon-plus"></i><?= _lang($__language,'journal__new_button_save'); ?></button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                            <!-- journal entry form -->


                            <!-- exchange entry form -->
                            <div class="daily-transactions-exchange-form-row display-none" style="margin-top: 3px; margin-bottom: 3px;">
                                <form id="daily-transactions-exchange-form" action="<?= url('/exchange/save-daily-transaction'); ?>">
                                    <input type="hidden" name="calculation_input" value="sale_amount">
                                    <div class="row m-0" style="border-top: 1px solid #d5d2d2; border-bottom: 1px solid #d5d2d2;">
                                        <div class="col-md-2 p-1">
                                            <div class="form-group">
                                                <label style="font-size: 11px !important;"><?= _lang($__language,'roznamcha_daily_transactions__listing_form_exchange_customer'); ?></label>
                                                <select class="chosen-select form-control customSelect form-custom-select cv-required" name="customer">
                                                    <option value=""><?= _lang($__language,'roznamcha_daily_transactions__listing_form_exchange_customer_placeholder'); ?></option>
                                                    <?php foreach($customers as $row){?>
                                                        <option value="<?= $row['uid']; ?>"><?= $row['account'].' ('.customer_name($row['uid']).')'; ?></option>
                                                    <?php } ?>
                                                </select>
                                            </div>
                                        </div>

                                        <div class="col-md-7">
                                            <div class="row">
                                                <div class="col-md-2 p-1">
                                                    <div class="form-group">
                                                        <label style="font-size: 11px !important;"><?= _lang($__language,'roznamcha_daily_transactions__listing_form_exchange_purchase_currency'); ?></label>
                                                        <select class="chosen-select form-control customSelect form-custom-select cv-required" name="purchase_currency">
                                                            <option value=""><?= _lang($__language,'roznamcha_daily_transactions__listing_form_exchange_purchase_currency_placeholder'); ?></option>
                                                            <?php foreach($currencies as $currency):?>
                                                            <option data-usd-high="<?= $currency['is_high']; ?>" data-rate="<?= $currency['usd_rate']; ?>" value="<?php echo $currency['uid']; ?>"><?php echo $currency['name']; ?></option>
                                                        <?php endforeach;?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-md-2 p-1">
                                                    <div class="form-group">
                                                        <label style="font-size: 11px !important;"><?= _lang($__language,'roznamcha_daily_transactions__listing_form_exchange_purchase_amount'); ?></label>
                                                        <input type="text" name="purchase_amount" class="form-control custom-bg-input daily-transactions-input cv-required">
                                                    </div>
                                                </div>
                                                <div class="col-md-2 p-1">
                                                    <div class="form-group">
                                                        <label style="font-size: 11px !important;"><?= _lang($__language,'roznamcha_daily_transactions__listing_form_exchange_sale_currency'); ?></label>
                                                        <select class="chosen-select form-control customSelect form-custom-select cv-required" name="sale_currency">
                                                            <option value=""><?= _lang($__language,'roznamcha_daily_transactions__listing_form_exchange_sale_currency_placeholder'); ?></option>
                                                            <?php foreach($currencies as $currency):?>
                                                            <option data-usd-high="<?= $currency['is_high']; ?>" data-rate="<?= $currency['usd_rate']; ?>" value="<?php echo $currency['uid']; ?>"><?php echo $currency['name']; ?></option>
                                                        <?php endforeach;?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-md-2 p-1">
                                                    <div class="form-group">
                                                        <label style="font-size: 11px !important;"><?= _lang($__language,'roznamcha_daily_transactions__listing_form_exchange_rate'); ?></label>
                                                        <input type="text" name="rate" class="form-control custom-bg-input daily-transactions-input exchange_rate_field_transactions cv-required">
                                                        <input type="hidden" name="rate_field_default" class="form-control custom-bg-input daily-transactions-input exchange_rate_field_default_transactions">
                                                    </div>
                                                </div>
                                                <div class="col-md-2 p-1">
                                                    <div class="form-group">
                                                        <label style="font-size: 11px !important;"><?= _lang($__language,'roznamcha_daily_transactions__listing_form_exchange_formula'); ?></label>
                                                        <select class="chosen-select form-control customSelect form-custom-select" name="exchange_calculation_type">
                                                            <option value="multiply_exchange"><?= _lang($__language,'roznamcha_daily_transactions__listing_form_exchange_formula_multiply'); ?></option>
                                                            <option value="divide_exchange"><?= _lang($__language,'roznamcha_daily_transactions__listing_form_exchange_formula_divide'); ?></option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-md-2 p-1">
                                                    <div class="form-group">
                                                        <label style="font-size: 11px !important;"><?= _lang($__language,'roznamcha_daily_transactions__listing_form_exchange_sale_amount'); ?></label>
                                                        <input type="text" name="sale_amount" class="form-control custom-bg-input daily-transactions-input exchange_sale_amount amount_to_calculate cv-required">
                                                        <input type="hidden" name="sale_amount_default" class="form-control custom-bg-input daily-transactions-input exchange_sale_amount_default">
                                                        <input type="hidden" name="profit_loss" class="form-control custom-bg-input exchange_profit_loss_amount">
                                                        <input type="hidden" name="profit_status" class="form-control custom-bg-input exchange_profit_status" readonly>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-2 p-1">
                                            <label style="font-size: 11px !important;"><?= _lang($__language,'roznamcha_daily_transactions__listing_form_exchange_description'); ?></label>
                                            <input type="text" class="form-control custom-bg-input daily-transactions-input" name="description">
                                        </div>
                                        <div class="col-md-1 p-1">
                                            <button type="submit" class="btn btn-outline-success btn-sm mr-3 mt-6"><i class="flaticon-plus"></i><?= _lang($__language,'journal__new_button_save'); ?></button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                            <!-- exchange entry form -->

                            <table class="table table-bordered" style="margin-top: 3px;">
                                <thead>
                                    <tr class="text-center">
                                        <th style="padding: 2px !important; color: #000; border-color: #000 !important; font-size: 12px !important; font-weight: 900 !important; vertical-align: middle;" rowspan="2"><?= _lang($__language,'roznamcha_daily_transactions__listing_table_debit_thead_number'); ?></th>
                                        <th style="padding: 2px !important; color: #000; border-color: #000 !important; font-size: 12px !important; font-weight: 900 !important; vertical-align: middle;" rowspan="2"><?= _lang($__language,'roznamcha_daily_transactions__listing_table_debit_thead_customer'); ?></th>
                                        <th style="padding: 2px !important; color: #000; border-color: #000 !important; font-size: 12px !important; font-weight: 900 !important; vertical-align: middle;" rowspan="2"><?= _lang($__language,'roznamcha_daily_transactions__listing_table_debit_thead_details'); ?></th>
                                        <th style="padding: 2px !important; color: #000; border-color: #000 !important; font-size: 12px !important; font-weight: 900 !important; vertical-align: middle;" rowspan="2"><?= _lang($__language,'roznamcha_daily_transactions__listing_table_debit_thead_rate'); ?></th>
                                        <th style="padding: 2px !important; color: #000; border-color: #000 !important; font-size: 12px !important; font-weight: 900 !important; background: #b6e5b2 !important;" colspan="<?= $table_records_currencies_span; ?>"><?= _lang($__language,'roznamcha_daily_transactions__listing_table_title_credit_section'); ?></th>
                                        <th style="padding: 2px !important; color: #000; border-color: #000 !important; font-size: 12px !important; font-weight: 900 !important; background: #efadad !important;" colspan="<?= $table_records_currencies_span; ?>"><?= _lang($__language,'roznamcha_daily_transactions__listing_table_title_debit_section'); ?></th>
                                    </tr>
                                    <tr class="text-center">
                                        <?php foreach($currencies as $crow){?>
                                            <th style="padding: 2px !important; background: #d9ffd6 !important; color: #000; border-color: #000 !important; font-size: 12px !important; font-weight: 900 !important;"><?= $crow['name']; ?></th>
                                        <?php } ?>
                                        <?php foreach($currencies as $crow){?>
                                            <th style="padding: 2px !important; background: #ffd6d6 !important; color: #000; border-color: #000 !important; font-size: 12px !important; font-weight: 900 !important;"><?= $crow['name']; ?></th>
                                        <?php } ?>
                                    </tr>
                                </thead>
                                <tbody id="daily-transactions-tbody">
                                    <?php $sr = 1; foreach($entries as $row){?>
                                        <tr class="text-center">
                                            <td style="padding: 2px !important; color: #000; border-color: #000 !important; font-size: 12px !important; font-weight: 900 !important;"><?= $sr++; ?></td>
                                            <td style="padding: 2px !important; color: #000; border-color: #000 !important; font-size: 12px !important; font-weight: 900 !important;"><?= $row['customer_name']; ?></td>
                                            <td style="padding: 2px !important; color: #000; border-color: #000 !important; font-size: 12px !important; font-weight: 900 !important;"><?= $row['description']; ?></td>
                                            <td style="padding: 2px !important; color: #000; border-color: #000 !important; font-size: 12px !important; font-weight: 900 !important;"><?= $row['rate']; ?></td>
                                            <?php foreach($currencies as $crow){ if($crow['uid'] == $row['currency']){$credit_amount = (float)$row['credit'];}else{$credit_amount = 0;} ?>
                                                <td style="padding: 2px !important; background: #eaffe8 !important; color: #000; border-color: #000 !important; font-size: 12px !important; font-weight: 900 !important;">
                                                    <?php if($credit_amount != 0){ echo system_amount_number_format($credit_amount);} ?>
                                                </td>
                                            <?php } ?>

                                            <?php foreach($currencies as $crow){ if($crow['uid'] == $row['currency']){$debit_amount = (float)$row['debit'];}else{$debit_amount = 0;} ?>
                                                <td style="padding: 2px !important; background: #ffe8e8 !important; color: #000; border-color: #000 !important; font-size: 12px !important; font-weight: 900 !important;">
                                                    <?php if($debit_amount != 0){ echo system_amount_number_format($debit_amount);} ?>
                                                </td>
                                            <?php } ?>
                                        </tr>
                                    <?php } ?>
                                </tbody>
                            </table>
                            <!-- daily transactions records sections -->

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
<!--end::Content-->
