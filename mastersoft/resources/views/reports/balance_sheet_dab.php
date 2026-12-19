<style type="text/css">

    .header-fixed.subheader-fixed.subheader-enabled .wrapper {
        padding-top: 50px;
    }
    .card.card-custom > .card-body {
        padding: 0.5rem 1rem !important;
    }
    th{padding-top: 0.6rem !important; padding-bottom: 0.6rem !important;}
    td{padding-top: 0.4rem !important; padding-bottom: 0.4rem !important;}
</style>

<style type="text/css">
    th,td,h3,h4,h5{color: black !important;}
    @media print { 
        #kt_header{display: none;}
        #kt_wrapper{width: 100%; margin: 0 auto; padding: 0; background: #fff; }
        #kt_aside{display: none !important;}
        #kt_header_mobile{display: none !important;}
        #kt_footer{display: none !important;}
        #kt_scrolltop{display: none;}
        .print-hide-item{display: none !important;}

        ::-webkit-scrollbar { display: none; }
        th{font-size: 22px !important; color: black !important;}
        td{font-size: 19px !important; color: black !important;}
        a{text-decoration: none !important; color: black !important;}
        h3,h4,h5{font-weight: 900 !important; color: black !important;}
        h3{font-size: 26px !important; color: black !important;}
    }
    
</style>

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
                        <div class="card-body">
                            <!-- top buttons row -->
                            <div class="row print-hide-item">
                                <div class="col-md-12">
                                    <a href="javascript:void(0);" class="btn btn-warning btn-shadow font-weight-bold income-statement-rates-btn">
                                        <i class="flaticon-plus"></i>
                                        <?= _lang($__language,'balance_sheet_dab_report__button_currency_rates'); ?>
                                    </a>

                                    <a href="javascript:void(0);" class="btn btn-success btn-shadow font-weight-bold income-statement-filter-btn">
                                        <i class="flaticon-search-1"></i>
                                        <?= _lang($__language,'balance_sheet_dab_report__button_date_filter'); ?>
                                    </a>

                                    <a href="javascript:void(0);" onclick="window.print()" class="btn btn-primary btn-shadow font-weight-bold">
                                        <i class="flaticon2-print"></i>
                                        <?= _lang($__language,'balance_sheet_dab_report__button_print'); ?>
                                    </a>
                                </div>
                            </div>
                            <!-- top buttons row -->

                            <!-- currency rates row -->
                            <form id="income-statement-rates-form" class="income-statment-currency-rates-row display-none print-hide-item" action="<?php echo url('/reports/income-statement-rates'); ?>">
                            <?php $currencies = fetch_table('currencies'); ?>
                                <div class="row mt-6">
                                    <?php foreach($currencies as $row){?>
                                        <div class="col-md-4">
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label><?= ucfirst($row['name']).' '._lang($__language,'balance_sheet_dab_report__form_input_rate'); ?></label>
                                                        <input type="text" name="<?= $row['uid'].'_rate'; ?>" value="<?= $row['ist_rate']; ?>" placeholder="<?= _lang($__language,'balance_sheet_dab_report__form_input_rate'); ?>" class="form-control">
                                                    </div>
                                                </div>

                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label><?= ucfirst($row['name']).' '._lang($__language,'balance_sheet_dab_report__form_input_formula'); ?></label>
                                                        <select class="chosen-select form-control customSelect" name="<?= $row['uid'].'_formula'; ?>">
                                                            <option <?php if($row['ist_formula'] == 'multiply'){echo "selected='selected'";}?> value="multiply"><?= _lang($__language,'balance_sheet_dab_report__form_input_formula_multiply'); ?></option>
                                                            <option <?php if($row['ist_formula'] == 'divide'){echo "selected='selected'";}?> value="divide"><?= _lang($__language,'balance_sheet_dab_report__form_input_formula_divide'); ?></option>
                                                        </select>
                                                    </div>
                                                </div>

                                            </div>
                                        </div>
                                    <?php } ?>
                                    <div class="col-md-4 mt-6">
                                        <div class="form-group">                             
                                            <input type="submit" class="btn btn-success filter_btn" value="<?= _lang($__language,'balance_sheet_dab_report__form_button_save_reload'); ?>">
                                        </div>
                                    </div>
                                </div>
                            </form>
                            <!-- currency rates row -->

                            <!-- date filters row -->
                            <form action="<?php echo url('/reports/balance-sheet-dab'); ?>" class="income-statment-date-filter-row display-none mt-5 print-hide-item">
                                <div class="row clearfix">
                                    <div class="col-md-10">
                                        <div class="row clearfix">
                                            <div class="col-md-6">
                                                <?php
                                                if($calendar == 'english'){ ?>
                                                    <div class="form-group">
                                                        <label><?= _lang($__language,'balance_sheet_dab_report__form_filter_from'); ?></label>
                                                        <input type="date" name="from" value="<?= $start_date; ?>" placeholder="<?= _lang($__language,'balance_sheet_dab_report__form_filter_from'); ?>" class="form-control">
                                                    </div>
                                                <?php } else{?>
                                                    <div class="form-group">
                                                        <label><?= _lang($__language,'balance_sheet_dab_report__form_filter_from'); ?></label>
                                                        <input type="text" name="from" value="<?= $start_date; ?>" placeholder="<?= _lang($__language,'balance_sheet_dab_report__form_filter_from'); ?>" class="form-control persian-date">
                                                    </div>
                                                <?php } ?>
                                            </div>
                                            <div class="col-md-6">
                                                <?php
                                                if($calendar == 'english'){ ?>
                                                    <div class="form-group">
                                                        <label><?= _lang($__language,'balance_sheet_dab_report__form_filter_to'); ?></label>
                                                        <input type="date" name="to" value="<?= $end_date; ?>" placeholder="<?= _lang($__language,'balance_sheet_dab_report__form_filter_to'); ?>" class="form-control">
                                                    </div>
                                                <?php } else{?>
                                                    <div class="form-group">
                                                        <label><?= _lang($__language,'balance_sheet_dab_report__form_filter_to'); ?></label>
                                                        <input type="text" name="to" value="<?= $end_date; ?>" placeholder="<?= _lang($__language,'balance_sheet_dab_report__form_filter_to'); ?>" class="form-control persian-date">
                                                    </div>
                                                <?php } ?>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-2 mt-6">
                                        <div class="form-group">                             
                                            <input type="submit" class="btn btn-success btn-shadow font-weight-bold" value="<?= _lang($__language,'balance_sheet_dab_report__form_filter_search'); ?>"/>
                                        </div>
                                    </div>
                                </div>
                            </form>


                            <div class="bank-logo-image text-center">
                                <img src="<?= url('/assets/images/dab_logo.png')?>">
                                <h3><?= _lang($__language,'balance_sheet_dab_report__title_bank_name'); ?></h3>
                                <h3><?= _lang($__language,'balance_sheet_dab_report__title_fsp'); ?></h3>
                            </div>

                            <div class="income-statment-heading text-center mt-10">
                                <h3 class="text-uppercase"><u><?= _lang($__language,'balance_sheet_dab_report__title'); ?></u></h3>
                            </div>

                            <table style="width: 80%; margin: 0 auto;" class="table table-bordered">
                                <tr>
                                    <td style="width: 50%; border: 1px solid #000 !important; font-weight: 900; padding: 1px 8px !important;"><?= _lang($__language,'balance_sheet_dab_report__thead_company_name'); ?></td>
                                    <td style="width: 50%; border: 1px solid #000 !important; font-weight: 900; padding: 1px 8px !important;"><?= user_branch_name(user_branch_id()); ?></td>
                                </tr>

                                <tr>
                                    <td style="width: 50%; border: 1px solid #000 !important; font-weight: 900; padding: 1px 8px !important;"><?= _lang($__language,'balance_sheet_dab_report__thead_date_period'); ?></td>
                                    <td style="width: 50%; border: 1px solid #000 !important; font-weight: 900; padding: 1px 8px !important;">
                                        <?php 

                                            if(!empty($start_date)){ $from_text = $start_date; }else{ $from_text = _lang($__language,'balance_sheet_dab_report__button_date_from_text'); }
                                            if(!empty($end_date)){ $to_text = $end_date; }else{ $to_text = _lang($__language,'balance_sheet_dab_report__button_date_to_text'); }

                                        ?>
                                        <span><?= _lang($__language,'balance_sheet_dab_report__button_date_from'); ?>:&nbsp;&nbsp;<?= $from_text; ?></span> - <span><?= _lang($__language,'balance_sheet_dab_report__button_date_to'); ?>:&nbsp;&nbsp;<?= $to_text; ?></span>
                                    </td>
                                </tr>

                                <?php
                                    $afn_currency = fetch_table_where('currencies','is_afghani','yes',true);
                                    $currency_symbol = isset($afn_currency['symbol']) ? $afn_currency['symbol'] : 'Afghani Currency Not Found. Please add afghani currency';
                                ?>
                                <tr>
                                    <td style="width: 50%; border: 1px solid #000 !important; font-weight: 900; padding: 1px 8px !important;"><?= _lang($__language,'balance_sheet_dab_report__thead_currency'); ?></td>
                                    <td style="width: 50%; border: 1px solid #000 !important; font-weight: 900; padding: 1px 8px !important;" class="text-uppercase"><?= ucfirst($currency_symbol);?></td>
                                </tr>

                                <tr>
                                    <td style="width: 50%; border: 1px solid #000 !important; font-weight: 900; padding: 1px 8px !important;"><?= _lang($__language,'balance_sheet_dab_report__thead_frequency'); ?></td>
                                    <td style="width: 50%; border: 1px solid #000 !important; font-weight: 900; padding: 1px 8px !important;"><?= _lang($__language,'balance_sheet_dab_report__thead_frequency_name'); ?></td>
                                </tr>


                            </table>

                            <table class="table table-bordered mt-8">
                                <thead>
                                    <tr>
                                        <th style="width: 6%; border: 1px solid #000 !important; font-weight: 900; padding: 4px 8px !important; background: #8CB5E6 !important; color: #000 !important; font-size: 16px;"><?= _lang($__language,'balance_sheet_dab_report__thead_sr_number'); ?></th>
                                        <th style="width: 47%; border: 1px solid #000 !important; font-weight: 900; padding: 4px 8px !important; background: #8CB5E6 !important; color: #000 !important; font-size: 16px;"><?= _lang($__language,'balance_sheet_dab_report__thead_details'); ?></th>
                                        <th style="width: 47%; border: 1px solid #000 !important; font-weight: 900; padding: 4px 8px !important; background: #8CB5E6 !important; color: #000 !important; font-size: 16px;"><?= _lang($__language,'balance_sheet_dab_report__thead_total'); ?></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td style="border: 1px solid #000 !important; font-weight: 900; padding: 1px 8px !important; background: #c3d69d !important;">1</td>
                                        <td colspan="2" style="border: 1px solid #000 !important; font-weight: 900; padding: 1px 8px !important; background: #c3d69d !important;"><u class="text-uppercase"><?= _lang($__language,'balance_sheet_dab_report__thead_assets'); ?></u></td>
                                    </tr>

                                    <tr>
                                        <td style="border: 1px solid #000 !important; padding: 1px 8px !important;">1:1</td>
                                        <td style="border: 1px solid #000 !important; font-weight: 900; padding: 1px 8px !important;"><u class="text-uppercase"><?= _lang($__language,'balance_sheet_dab_report__thead_current_assets'); ?></u></td>
                                        <td style="border: 1px solid #000 !important; padding: 1px 8px !important;"></td>
                                    </tr>

                                    <?php
                                        $total_current_assets = [];
                                        $safe = isset($pageData['safe_converted']['totals']) ? array_sum($pageData['safe_converted']['totals']) : 0;
                                        $hawala_pending = isset($pageData['hawala_converted']['totals']) ? array_sum($pageData['hawala_converted']['totals']) : 0;
                                        $channel_hawala_pending = isset($pageData['channel_hawala_converted']['totals']) ? array_sum($pageData['channel_hawala_converted']['totals']) : 0;
                                        // $share_capitals_converted = isset($pageData['share_capitals_converted']['totals']) ? array_sum($pageData['share_capitals_converted']['totals']) : 0;

                                        $cash_in_hand = $safe + $hawala_pending;
                                        // $cash_in_hand = $cash_in_hand - $share_capitals_converted;
                                        $total_current_assets[] = $cash_in_hand;
                                    ?>

                                    <tr>
                                        <td style="border: 1px solid #000 !important; padding: 1px 8px !important;">1:2</td>
                                        <td style="border: 1px solid #000 !important; padding: 1px 8px !important;"><?= _lang($__language,'balance_sheet_dab_report__thead_cash_in_hand'); ?></td>
                                        <td style="border: 1px solid #000 !important; padding: 1px 8px !important;"><?= amount_number_format($cash_in_hand); ?></td>
                                    </tr>

                                    <?php

                                        $bank_balance = isset($pageData['bank_balance']['totals']) ? array_sum($pageData['bank_balance']['totals']) : 0;
                                        $total_current_assets[] = $bank_balance;

                                    ?>
                                    <tr>
                                        <td style="border: 1px solid #000 !important; padding: 1px 8px !important;">1:3</td>
                                        <td style="border: 1px solid #000 !important; padding: 1px 8px !important;"><?= _lang($__language,'balance_sheet_dab_report__thead_cash_in_bank'); ?></td>
                                        <td style="border: 1px solid #000 !important; padding: 1px 8px !important;"><?= amount_number_format($bank_balance); ?></td>
                                    </tr>

                                    <?php

                                        $debits_without_banks = isset($pageData['debits_without_banks']['totals']) ? array_sum($pageData['debits_without_banks']['totals']) : 0;
                                        $total_current_assets[] = $debits_without_banks;

                                    ?>

                                    <tr>
                                        <td style="border: 1px solid #000 !important; padding: 1px 8px !important;">1:4</td>
                                        <td style="border: 1px solid #000 !important; padding: 1px 8px !important;"><?= _lang($__language,'balance_sheet_dab_report__thead_account_receivable'); ?></td>
                                        <td style="border: 1px solid #000 !important; padding: 1px 8px !important;"><?= amount_number_format($debits_without_banks); ?></td>
                                    </tr>

                                    <?php

                                        $pre_payments_converted = isset($pageData['pre_payments_converted']['totals']) ? array_sum($pageData['pre_payments_converted']['totals']) : 0;
                                        $total_current_assets[] = $pre_payments_converted;

                                    ?>
                                    <tr>
                                        <td style="border: 1px solid #000 !important; padding: 1px 8px !important;">1:5</td>
                                        <td style="border: 1px solid #000 !important; padding: 1px 8px !important;"><?= _lang($__language,'balance_sheet_dab_report__thead_pre_payments'); ?></td>
                                        <td style="border: 1px solid #000 !important; padding: 1px 8px !important;"><?= amount_number_format($pre_payments_converted); ?></td>
                                    </tr>

                                    <?php

                                        $claim_on_dab_converted = isset($pageData['claim_on_dab_converted']['totals']) ? array_sum($pageData['claim_on_dab_converted']['totals']) : 0;
                                        $total_current_assets[] = $claim_on_dab_converted;

                                    ?>

                                    <tr>
                                        <td style="border: 1px solid #000 !important; padding: 1px 8px !important;">1:6</td>
                                        <td style="border: 1px solid #000 !important; padding: 1px 8px !important;"><?= _lang($__language,'balance_sheet_dab_report__thead_claims_on_dab'); ?></td>
                                        <td style="border: 1px solid #000 !important; padding: 1px 8px !important;"><?= amount_number_format($claim_on_dab_converted); ?></td>
                                    </tr>

                                    <tr>
                                        <td style="border: 1px solid #000 !important; padding: 1px 8px !important;">1:7</td>
                                        <td style="border: 1px solid #000 !important; font-weight: 900; padding: 1px 8px !important;"><u class="text-uppercase"><?= _lang($__language,'balance_sheet_dab_report__thead_total_current_assets'); ?></u></td>
                                        <td style="border: 1px solid #000 !important; font-weight: 900; padding: 1px 8px !important;"><?= amount_number_format(array_sum($total_current_assets)); ?></td>
                                    </tr>

                                    <tr>
                                        <td style="border: 1px solid #000 !important; padding: 10px 8px !important;"></td>
                                        <td style="border: 1px solid #000 !important; padding: 10px 8px !important;"></td>
                                        <td style="border: 1px solid #000 !important; padding: 10px 8px !important;"></td>
                                    </tr>

                                    <tr>
                                        <td style="border: 1px solid #000 !important; padding: 1px 8px !important;">2</td>
                                        <td style="border: 1px solid #000 !important; font-weight: 900; padding: 1px 8px !important;"><u class="text-uppercase"><?= _lang($__language,'balance_sheet_dab_report__thead_non_current_assets'); ?></u></td>
                                        <td style="border: 1px solid #000 !important; padding: 1px 8px !important;"></td>
                                    </tr>

                                    <?php

                                        $total_non_current_assets = [];
                                        $malmos_converted = isset($pageData['malmos_converted']['totals']) ? array_sum($pageData['malmos_converted']['totals']) : 0;

                                    ?>

                                    <tr>
                                        <td style="border: 1px solid #000 !important; padding: 1px 8px !important;">2:1</td>
                                        <td style="border: 1px solid #000 !important; padding: 1px 8px !important;"><?= _lang($__language,'balance_sheet_dab_report__thead_intangible_assets'); ?></td>
                                        <td style="border: 1px solid #000 !important; padding: 1px 8px !important;"><?= amount_number_format($malmos_converted); ?></td>
                                    </tr>

                                    <?php
                                    
                                        $malmos_kahish_converted = isset($pageData['malmos_kahish_converted']['totals']) ? array_sum($pageData['malmos_kahish_converted']['totals']) : 0;
                                        $net_intangible_assets = $malmos_converted - $malmos_kahish_converted;
                                        $total_non_current_assets[] = $malmos_converted;

                                    ?>

                                    <tr>
                                        <td style="border: 1px solid #000 !important; padding: 1px 8px !important;">2:2</td>
                                        <td style="border: 1px solid #000 !important; padding: 1px 8px !important;">&nbsp;&nbsp;&nbsp;<?= _lang($__language,'balance_sheet_dab_report__thead_intangible_assets_less_accumulated_depriciation'); ?></td>
                                        <td style="border: 1px solid #000 !important; padding: 1px 8px !important;"><?= amount_number_format($malmos_kahish_converted); ?></td>
                                    </tr>

                                    <tr>
                                        <td style="border: 1px solid #000 !important; padding: 1px 8px !important;">2:3</td>
                                        <td style="border: 1px solid #000 !important; font-weight: 900; padding: 1px 8px !important;"><u class="text-uppercase"><?= _lang($__language,'balance_sheet_dab_report__thead_net_intangible_assets'); ?></u></td>
                                        <td style="border: 1px solid #000 !important; font-weight: 900; padding: 1px 8px !important;"><?= amount_number_format($net_intangible_assets); ?></td>
                                    </tr>

                                    <?php

                                        $ghair_malmos_converted = isset($pageData['ghair_malmos_converted']['totals']) ? array_sum($pageData['ghair_malmos_converted']['totals']) : 0;

                                    ?>

                                    <tr>
                                        <td style="border: 1px solid #000 !important; padding: 1px 8px !important;">2:4</td>
                                        <td style="border: 1px solid #000 !important; padding: 1px 8px !important;"><?= _lang($__language,'balance_sheet_dab_report__thead_tangible_assets'); ?></td>
                                        <td style="border: 1px solid #000 !important; padding: 1px 8px !important;"><?= amount_number_format($ghair_malmos_converted); ?></td>
                                    </tr>

                                    <?php
                                    
                                        $ghair_malmos_kahish_converted = isset($pageData['ghair_malmos_kahish_converted']['totals']) ? array_sum($pageData['ghair_malmos_kahish_converted']['totals']) : 0;
                                        $net_tangible_fixed_assets = $ghair_malmos_converted - $ghair_malmos_kahish_converted;
                                        $total_non_current_assets[] = $ghair_malmos_converted;

                                    ?>

                                    <tr>
                                        <td style="border: 1px solid #000 !important; padding: 1px 8px !important;">2:5</td>
                                        <td style="border: 1px solid #000 !important; padding: 1px 8px !important;">&nbsp;&nbsp;&nbsp;<?= _lang($__language,'balance_sheet_dab_report__thead_tangible_assets_less_accumulated_depriciation'); ?></td>
                                        <td style="border: 1px solid #000 !important; padding: 1px 8px !important;"><?= amount_number_format($ghair_malmos_kahish_converted); ?></td>
                                    </tr>

                                    <tr>
                                        <td style="border: 1px solid #000 !important; padding: 1px 8px !important;">2:6</td>
                                        <td style="border: 1px solid #000 !important; font-weight: 900; padding: 1px 8px !important;"><u class="text-uppercase"><?= _lang($__language,'balance_sheet_dab_report__thead_net_tangible_assets'); ?></u></td>
                                        <td style="border: 1px solid #000 !important; font-weight: 900; padding: 1px 8px !important;"><?= amount_number_format($net_tangible_fixed_assets); ?></td>
                                    </tr>

                                    <tr>
                                        <td style="border: 1px solid #000 !important; padding: 10px 8px !important;"></td>
                                        <td style="border: 1px solid #000 !important; padding: 10px 8px !important;"></td>
                                        <td style="border: 1px solid #000 !important; padding: 10px 8px !important;"></td>
                                    </tr>

                                    <tr>
                                        <td style="border: 1px solid #000 !important; padding: 1px 8px !important;">2:7</td>
                                        <td style="border: 1px solid #000 !important; font-weight: 900; padding: 1px 8px !important;"><u class="text-uppercase"><?= _lang($__language,'balance_sheet_dab_report__thead_total_non_current_assets'); ?></u></td>
                                        <td style="border: 1px solid #000 !important; font-weight: 900; padding: 1px 8px !important;"><?= amount_number_format(array_sum($total_non_current_assets)); ?></td>
                                    </tr>

                                    <tr>
                                        <td style="border: 1px solid #000 !important; padding: 10px 8px !important;"></td>
                                        <td style="border: 1px solid #000 !important; padding: 10px 8px !important;"></td>
                                        <td style="border: 1px solid #000 !important; padding: 10px 8px !important;"></td>
                                    </tr>

                                    <tr>
                                        <td style="border: 1px solid #000 !important; padding: 1px 8px !important;">2:8</td>
                                        <td style="border: 1px solid #000 !important; font-weight: 900; padding: 1px 8px !important;"><u class="text-uppercase"><?= _lang($__language,'balance_sheet_dab_report__thead_total_assets'); ?></u></td>
                                        <td style="border: 1px solid #000 !important; font-weight: 900; padding: 1px 8px !important;"><?= amount_number_format(array_sum($total_current_assets) + array_sum($total_non_current_assets)); ?></td>
                                    </tr>

                                    <tr>
                                        <td style="border: 1px solid #000 !important; font-weight: 900; padding: 1px 8px !important; background: #c3d69d !important;"></td>
                                        <td colspan="2" style="border: 1px solid #000 !important; font-weight: 900; padding: 1px 8px !important; background: #c3d69d !important;"><u class="text-uppercase"><?= _lang($__language,'balance_sheet_dab_report__thead_liabilities_equities'); ?></u></td>
                                    </tr>

                                    <tr>
                                        <td style="border: 1px solid #000 !important; padding: 1px 8px !important;">3</td>
                                        <td style="border: 1px solid #000 !important; font-weight: 900; padding: 1px 8px !important;"><u class="text-uppercase"><?= _lang($__language,'balance_sheet_dab_report__thead_current_liabilities'); ?></u></td>
                                        <td style="border: 1px solid #000 !important; padding: 1px 8px !important;"></td>
                                    </tr>

                                    <?php

                                        $total_current_liabilities = [];
                                        $bills_payables_converted = isset($pageData['bills_payables_converted']['totals']) ? array_sum($pageData['bills_payables_converted']['totals']) : 0;
                                        $simple_expense_converted = isset($pageData['simple_expense_converted']['totals']) ? array_sum($pageData['simple_expense_converted']['totals']) : 0;
                                        $exchange_expense_converted = isset($pageData['exchange_expense_converted']['totals']) ? array_sum($pageData['exchange_expense_converted']['totals']) : 0;
                                        $total_payable_amount = $bills_payables_converted + $simple_expense_converted + $exchange_expense_converted;
                                        $total_current_liabilities[] = $total_payable_amount;

                                    ?>

                                    <tr>
                                        <td style="border: 1px solid #000 !important; padding: 1px 8px !important;">3:1</td>
                                        <td style="border: 1px solid #000 !important; padding: 1px 8px !important;"><?= _lang($__language,'balance_sheet_dab_report__thead_bills_payables'); ?></td>
                                        <td style="border: 1px solid #000 !important; padding: 1px 8px !important;"><?= amount_number_format($total_payable_amount); ?></td>
                                    </tr>

                                    <?php

                                        $credits_without_banks = isset($pageData['credits_without_banks']['totals']) ? array_sum($pageData['credits_without_banks']['totals']) : 0;
                                        // $share_capitals_converted = isset($pageData['share_capitals_converted']['totals']) ? array_sum($pageData['share_capitals_converted']['totals']) : 0;
                                        // $credits_without_banks = $credits_without_banks - $share_capitals_converted;
                                        $total_current_liabilities[] = $credits_without_banks;

                                    ?>

                                    <tr>
                                        <td style="border: 1px solid #000 !important; padding: 1px 8px !important;">3:2</td>
                                        <td style="border: 1px solid #000 !important; padding: 1px 8px !important;"><?= _lang($__language,'balance_sheet_dab_report__thead_accounts_payables'); ?></td>
                                        <td style="border: 1px solid #000 !important; padding: 1px 8px !important;"><?= amount_number_format($credits_without_banks); ?></td>
                                    </tr>

                                    <?php

                                        $deffered_tax_converted = isset($pageData['deffered_tax_converted']['totals']) ? array_sum($pageData['deffered_tax_converted']['totals']) : 0;
                                        $total_current_liabilities[] = $deffered_tax_converted;

                                    ?>

                                    <tr>
                                        <td style="border: 1px solid #000 !important; padding: 1px 8px !important;">3:3</td>
                                        <td style="border: 1px solid #000 !important; padding: 1px 8px !important;"><?= _lang($__language,'balance_sheet_dab_report__thead_deffered_tax'); ?></td>
                                        <td style="border: 1px solid #000 !important; padding: 1px 8px !important;"><?= amount_number_format($deffered_tax_converted); ?></td>
                                    </tr>

                                    <tr>
                                        <td style="border: 1px solid #000 !important; padding: 1px 8px !important;">3:4</td>
                                        <td style="border: 1px solid #000 !important; font-weight: 900; padding: 1px 8px !important;"><u class="text-uppercase"><?= _lang($__language,'balance_sheet_dab_report__thead_total_current_liabilities'); ?></u></td>
                                        <td style="border: 1px solid #000 !important; font-weight: 900; padding: 1px 8px !important;"><?= amount_number_format(array_sum($total_current_liabilities)); ?></td>
                                    </tr>

                                    <tr>
                                        <td style="border: 1px solid #000 !important; padding: 10px 8px !important;"></td>
                                        <td style="border: 1px solid #000 !important; padding: 10px 8px !important;"></td>
                                        <td style="border: 1px solid #000 !important; padding: 10px 8px !important;"></td>
                                    </tr>

                                    <tr>
                                        <td style="border: 1px solid #000 !important; padding: 1px 8px !important;">4</td>
                                        <td style="border: 1px solid #000 !important; font-weight: 900; padding: 1px 8px !important;"><u class="text-uppercase"><?= _lang($__language,'balance_sheet_dab_report__thead_other_liabilities'); ?></u></td>
                                        <td style="border: 1px solid #000 !important; padding: 1px 8px !important;"></td>
                                    </tr>

                                    <?php

                                        $other_liabilities_converted = isset($pageData['other_liabilities_converted']['totals']) ? array_sum($pageData['other_liabilities_converted']['totals']) : 0;

                                    ?>

                                    <tr>
                                        <td style="border: 1px solid #000 !important; padding: 1px 8px !important;">4:1</td>
                                        <td style="border: 1px solid #000 !important; font-weight: 900; padding: 1px 8px !important;"><u class="text-uppercase"><?= _lang($__language,'balance_sheet_dab_report__thead_total_other_liabilities'); ?></u></td>
                                        <td style="border: 1px solid #000 !important; font-weight: 900; padding: 1px 8px !important;"><?= amount_number_format($other_liabilities_converted); ?></td>
                                    </tr>

                                    <tr>
                                        <td style="border: 1px solid #000 !important; padding: 10px 8px !important;"></td>
                                        <td style="border: 1px solid #000 !important; padding: 10px 8px !important;"></td>
                                        <td style="border: 1px solid #000 !important; padding: 10px 8px !important;"></td>
                                    </tr>

                                    <?php

                                        $total_liabilities = array_sum($total_current_liabilities) + $other_liabilities_converted;

                                    ?>

                                    <tr>
                                        <td style="border: 1px solid #000 !important; padding: 1px 8px !important;">5</td>
                                        <td style="border: 1px solid #000 !important; font-weight: 900; padding: 1px 8px !important;"><u class="text-uppercase"><?= _lang($__language,'balance_sheet_dab_report__thead_total_liabilities'); ?></u></td>
                                        <td style="border: 1px solid #000 !important; font-weight: 900; padding: 1px 8px !important;"><?= amount_number_format($total_liabilities); ?></td>
                                    </tr>

                                    <tr>
                                        <td style="border: 1px solid #000 !important; padding: 10px 8px !important;"></td>
                                        <td style="border: 1px solid #000 !important; padding: 10px 8px !important;"></td>
                                        <td style="border: 1px solid #000 !important; padding: 10px 8px !important;"></td>
                                    </tr>

                                    <tr>
                                        <td style="border: 1px solid #000 !important; padding: 1px 8px !important;">6</td>
                                        <td style="border: 1px solid #000 !important; font-weight: 900; padding: 1px 8px !important;"><u class="text-uppercase"><?= _lang($__language,'balance_sheet_dab_report__thead_equity_capital'); ?></u></td>
                                        <td style="border: 1px solid #000 !important; padding: 1px 8px !important;"></td>
                                    </tr>

                                    <?php

                                        $total_capital = [];
                                        $share_capitals_converted = isset($pageData['share_capitals_converted']['totals']) ? array_sum($pageData['share_capitals_converted']['totals']) : 0;
                                        $total_capital[] = $share_capitals_converted;

                                    ?>

                                    <tr>
                                        <td style="border: 1px solid #000 !important; padding: 1px 8px !important;">6:1</td>
                                        <td style="border: 1px solid #000 !important; padding: 1px 8px !important;"><?= _lang($__language,'balance_sheet_dab_report__thead_share_capital'); ?></td>
                                        <td style="border: 1px solid #000 !important; padding: 1px 8px !important;"><?= amount_number_format($share_capitals_converted); ?></td>
                                    </tr>

                                    <?php

                                        $retained_earnings_converted = isset($pageData['retained_earnings_converted']['totals']) ? array_sum($pageData['retained_earnings_converted']['totals']) : 0;
                                        $total_capital[] = $retained_earnings_converted;

                                    ?>

                                    <tr>
                                        <td style="border: 1px solid #000 !important; padding: 1px 8px !important;">6:2</td>
                                        <td style="border: 1px solid #000 !important; padding: 1px 8px !important;"><?= _lang($__language,'balance_sheet_dab_report__thead_retained_earnings'); ?></td>
                                        <td style="border: 1px solid #000 !important; padding: 1px 8px !important;"><?= amount_number_format($retained_earnings_converted); ?></td>
                                    </tr>

                                    <?php

                                        $profit_loss_converted = isset($pageData['profit_loss_converted']['totals']) ? array_sum($pageData['profit_loss_converted']['totals']) : 0;
                                        $total_capital[] = $profit_loss_converted;

                                    ?>

                                    <tr>
                                        <td style="border: 1px solid #000 !important; padding: 1px 8px !important;">6:3</td>
                                        <td style="border: 1px solid #000 !important; padding: 1px 8px !important;"><?= _lang($__language,'balance_sheet_dab_report__thead_profit_loss'); ?></td>
                                        <td style="border: 1px solid #000 !important; padding: 1px 8px !important;"><?= amount_number_format($profit_loss_converted); ?></td>
                                    </tr>

                                    <?php

                                        $other_equity_components_converted = isset($pageData['other_equity_components_converted']['totals']) ? array_sum($pageData['other_equity_components_converted']['totals']) : 0;
                                        $total_capital[] = $other_equity_components_converted;

                                    ?>

                                    <tr>
                                        <td style="border: 1px solid #000 !important; padding: 1px 8px !important;">6:4</td>
                                        <td style="border: 1px solid #000 !important; padding: 1px 8px !important;"><?= _lang($__language,'balance_sheet_dab_report__thead_reserve_and_other_equity'); ?></td>
                                        <td style="border: 1px solid #000 !important; padding: 1px 8px !important;"><?= amount_number_format($other_equity_components_converted); ?></td>
                                    </tr>

                                    <tr>
                                        <td style="border: 1px solid #000 !important; padding: 1px 8px !important;">6:5</td>
                                        <td style="border: 1px solid #000 !important; font-weight: 900; padding: 1px 8px !important;"><u class="text-uppercase"><?= _lang($__language,'balance_sheet_dab_report__thead_total_equity'); ?></u></td>
                                        <td style="border: 1px solid #000 !important; font-weight: 900; padding: 1px 8px !important;"><?= amount_number_format(array_sum($total_capital)); ?></td>
                                    </tr>

                                    <tr>
                                        <td style="border: 1px solid #000 !important; padding: 10px 8px !important;"></td>
                                        <td style="border: 1px solid #000 !important; padding: 10px 8px !important;"></td>
                                        <td style="border: 1px solid #000 !important; padding: 10px 8px !important;"></td>
                                    </tr>

                                    <?php

                                        $total_liabilities_capitals = $total_liabilities + array_sum($total_capital);

                                    ?>
                                    <tr>
                                        <td style="border: 1px solid #000 !important; padding: 1px 8px !important;"></td>
                                        <td style="border: 1px solid #000 !important; font-weight: 900; padding: 1px 8px !important;"><u class="text-uppercase"><?= _lang($__language,'balance_sheet_dab_report__thead_total_capital_liabiliteis'); ?></u></td>
                                        <td style="border: 1px solid #000 !important; font-weight: 900; padding: 1px 8px !important;"><?= amount_number_format($total_liabilities_capitals); ?></td>
                                    </tr>

                                </tbody>
                            </table>

                            <table style="width: 100%; margin-top: 50px;">
                                <tr>
                                    <td style="width: 50%; text-align: center; font-weight: 600;"><?= _lang($__language,'balance_sheet_dab_report__thead_head_of_finance'); ?></td>
                                    <td style="width: 50%; text-align: center; font-weight: 600;">
                                        ------------------------------<br>
                                        <?= _lang($__language,'balance_sheet_dab_report__thead_stamp_signature_date'); ?>
                                    </td>
                                </tr>
                            </table>

                            <table style="width: 100%; margin-top: 50px;">
                                <tr>
                                    <td style="width: 50%; text-align: center; font-weight: 600;"><?= _lang($__language,'balance_sheet_dab_report__thead_responsible_person'); ?></td>
                                    <td style="width: 50%; text-align: center; font-weight: 600;">
                                        ------------------------------<br>
                                        <?= _lang($__language,'balance_sheet_dab_report__thead_stamp_signature_date'); ?>
                                    </td>
                                </tr>
                            </table>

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
