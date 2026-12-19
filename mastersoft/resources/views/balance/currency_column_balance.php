<style type="text/css">
    .table-wrapper{
      overflow-y: scroll;
      height: 600px;
    }

    .table-wrapper th{
        position: sticky;
        top: 0;
    }

    /* A bit more styling to make it look better */
    

    table{
      border-collapse: collapse;
      position: relative;
      width: 100%;
    }

    th{
        background: #DDD;
    }

    td,th{
      padding: 10px;
      text-align: center;
    }
    th{padding-top: 0.7rem !important; padding-bottom: 0.7rem !important; font-size: 16px !important;}
    .header-fixed.subheader-fixed.subheader-enabled .wrapper {
        padding-top: 50px;
    }
    td{ padding-top: 0.4rem !important; padding-bottom: 0.4rem !important;  }
    .card.card-custom > .card-body {
        padding: 0.5rem 1rem !important;
    }
</style>

<!-- begin::Content--> 
<div class="content d-flex flex-column flex-column-fluid" id="kt_content">
    <span class="display-none" id="total-debit-span"><?= _lang($__language,'general_balance_sheet__thead_total_debits_text'); ?></span>
    <span class="display-none" id="total-credit-span"><?= _lang($__language,'general_balance_sheet__thead_total_credits_text'); ?></span>
    <span class="display-none" id="total-profit-loss-span"><?= _lang($__language,'general_balance_sheet__thead_total_profit_loss_text'); ?></span>
    <input type="hidden" name="balance_sheet_amounts" class="balance_sheet_amounts">
    <input type="hidden" name="balance_sheet_amounts_converted" class="balance_sheet_amounts_converted">
    <input type="hidden" name="balance_sheet_rates" class="balance_sheet_rates">
    <input type="hidden" name="balance_sheet_formula" class="balance_sheet_formula">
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
                            <button class="btn btn-dark currency-balance-show-hide" style="font-size: 12px !important; padding: 6px !important; background: #042954;"><?= _lang($__language,'general_balance_sheet__top_show_hide_button'); ?></button>
                            <button class="btn btn-success currency-balance-save-profit" style="font-size: 12px !important; padding: 6px !important;"><?= _lang($__language,'general_balance_sheet__top_save_balance'); ?></button>
                            

                            <div class="row balance_show_hide show_none" style="margin-top: 5px;">
                                <div class="col-md-12">
                                    <form action="<?= url('/balance/currency_column_balance'); ?>">

                                        <div class="row">
                                            <div class="col-md-2">
                                                <div class="form-group row">
                                                    <div class="col-lg-12 col-md-12 col-sm-12">
                                                        <label><?= _lang($__language,'general_balance_sheet__filter_customer_type'); ?></label>
                                                        <select class="form-control selectpicker" multiple="multiple" name="type[]">
                                                            <option <?php if(in_array('branch', $type)){echo "selected='selected'";}?> value="branch"><?= _lang($__language,'general_balance_sheet__filter_option_branch'); ?></option>
                                                            <option <?php if(in_array('customer', $type)){echo "selected='selected'";}?> value="customer"><?= _lang($__language,'general_balance_sheet__filter_option_customer'); ?></option>
                                                            <option <?php if(in_array('sarafy', $type)){echo "selected='selected'";}?> value="sarafy"><?= _lang($__language,'general_balance_sheet__filter_option_sarafy'); ?></option>
                                                            <option <?php if(in_array('bank', $type)){echo "selected='selected'";}?> value="bank"><?= _lang($__language,'general_balance_sheet__filter_option_bank'); ?></option>
                                                            <option <?php if(in_array('commission', $type)){echo "selected='selected'";}?> value="commission"><?= _lang($__language,'general_balance_sheet__filter_option_commission'); ?></option>
                                                            <option <?php if(in_array('temporary', $type)){echo "selected='selected'";}?> value="temporary"><?= _lang($__language,'general_balance_sheet__filter_option_temporary'); ?></option>
                                                        </select>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-md-2">
                                                <div class="form-group">
                                                    <label><?= _lang($__language,'general_balance_sheet__filter_currency'); ?></label>
                                                    <select class="chosen-select form-control customSelect" name="filter_currency">
                                                        <option value="all" <?php if($filter_currency == 'all'){echo "selected='selected'";}?>><?= _lang($__language,'general_balance_sheet__filter_currency_all'); ?></option>
                                                        <?php foreach($currencies_filteration as $currency):?>
                                                        <option <?php if($filter_currency == $currency['uid']){echo "selected='selected'";}?> value="<?php echo $currency['uid']; ?>"><?php echo $currency['name']; ?></option>
                                                    <?php endforeach;?>
                                                    </select>
                                                </div>
                                            </div>

                                            <div class="col-md-2">
                                                <div class="form-group">
                                                    <label><?= _lang($__language,'general_balance_sheet__filter_amounts'); ?></label>
                                                    <select class="chosen-select form-control customSelect" name="filter_amount">
                                                        <option value="all" <?php if($filter_amount == 'all'){echo "selected='selected'";}?>><?= _lang($__language,'general_balance_sheet__filter_amounts_all'); ?></option>
                                                        <option value="debit" <?php if($filter_amount == 'debit'){echo "selected='selected'";}?>><?= _lang($__language,'general_balance_sheet__filter_amounts_debit'); ?></option>
                                                        <option value="credit" <?php if($filter_amount == 'credit'){echo "selected='selected'";}?>><?= _lang($__language,'general_balance_sheet__filter_amounts_credit'); ?></option>
                                                        
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-2 mt-7">
                                                <button class="btn btn-dark" type="submit"><?= _lang($__language,'general_balance_sheet__filter_button'); ?></button>
                                            </div>
                                            <?php
                                                $type_filter = 'type='.implode(',', $type);
                                            ?>
                                            <div class="col-md-3 text-right mt-7">
                                                <a href="<?php echo url('/balance/voucher').'?'.http_build_query($request_data).$type_filter.'&filter_currency='.$filter_currency.'&filter_amount='.$filter_amount; ?>" targer="_blank" class="btn btn-icon btn-sm btn-bg-light btn-icon-dark btn-hover-dark"><i class="flaticon2-print"></i></a>
                                                <a href="<?php echo url('/balance/currency_column_balance_hidden'); ?>" targer="_blank" class="btn btn-dark"><i style="margin: 0px 10px;" class="flaticon-eye"></i><span style="font-size: 14px;"><?= _lang($__language,'general_balance_sheet__filter_button_show_hidden'); ?></span></a>
                                            </div>
                                        </div>
                                    </form>        
                                </div>
                            </div>
                            


                            <div class="row balance_show_hide show_none" id="currency_column_print" style="background: #fff; margin-top: 10px;">
                                <div class="col-lg-12" style="padding: 18px;">
                                    <hr>
                                    <h1 class="text-center" style="font-size: 36px;"><strong><?= _lang($__language,'general_balance_sheet__title'); ?></strong></h1>
                                    <hr>
                                    <form action="<?php echo url('/balance/currency_column_balance'); ?>">
                                        <input type="hidden" name="amount_filter" value="yes">
                                        <div class="row">
                                            <?php foreach($currencies as $currency){?>
                                                <div class="col-md-2 custom-col">
                                                    <div class="form-group">
                                                        <label><?= $currency['name']." "._lang($__language,'general_balance_sheet__filter_positive_sign'); ?></label>
                                                        <input type="text" class="form-control" name="<?php echo $currency['uid'].'_positive'; ?>" placeholder="<?= _lang($__language,'general_balance_sheet__filter_positive_sign_placeholder'); ?>" value="<?php if(isset($positive_filter_amounts[$currency['uid']])){ echo $positive_filter_amounts[$currency['uid']]; }?>">
                                                    </div>
                                                </div>
                                            <?php } ?>
                                        </div>

                                        <div class="row">
                                            <?php foreach($currencies as $currency){?>
                                                <div class="col-md-2 custom-col">
                                                    <div class="form-group">
                                                        <input type="text" class="form-control" name="<?php echo $currency['uid'].'_negative'; ?>" placeholder="<?= _lang($__language,'general_balance_sheet__filter_negative_sign_placeholder'); ?>" value="<?php if(isset($negative_filter_amounts[$currency['uid']])){ echo $negative_filter_amounts[$currency['uid']]; }?>">
                                                    </div>
                                                </div>
                                            <?php } ?>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-12">
                                                <div class="form-group" style="margin: 0;">                             
                                                    <input style="width: 100%; margin: 0;" type="submit" class="btn btn-dark filter_btn" value="<?= _lang($__language,'general_balance_sheet__filter_apply_button'); ?>">
                                                </div>
                                            </div>
                                        </div>
                                    </form>    
                                </div>
                            </div>


                            <div class="row">
                                <div class="col-md-12">
                                    <div class="table-responsive table-wrapper">
                                        <table class="table table-bordered statement_table" border="1">
                                            <thead>
                                                <tr>
                                                    <th class="bg-dark" width="5%" style="color: #fff;"><?= _lang($__language,'general_balance_sheet__thead_serail_number'); ?></th>
                                                    <th class="bg-dark" width="7%" style="z-index: 1; color: #fff;"><?= _lang($__language,'general_balance_sheet__thead_hide'); ?></th>
                                                    <th class="bg-dark" width="15%" style="color: #fff;"><?= _lang($__language,'general_balance_sheet__thead_account'); ?></th>
                                                    <?php $count = 0; foreach($currencies as $currency){?>
                                                        <th class="bg-dark" style="color: #fff;" width="13%"><?= $currency['name']; ?></th>
                                                    <?php $count++;} ?>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <!-- Customer Balances tr -->
                                                <?php 
                                                    $sr = 1;
                                                    $total_balance = array();
                                                    $balance_td = 0;
                                                    $balance_tr = array();
                                                    $positive_balance = array();
                                                    $negative_balance = array();
                                                    $tr_id = '';



                                                    foreach($branch_customers as $branch_customer)
                                                    {
                                                        if(check_if_company($branch_customer['uid']) == false AND $branch_customer['is_safe_equalance'] == 'no'){
                                                            // CALCULATE TOTAL OF TR FOR HIDE AND SHOW PURPOSE
                                                            foreach($currencies as $currency){
                                                                if(isset($pageDate['customer_balances'][$branch_customer['uid']]['balance'][$currency['uid']]['total']))
                                                                {
                                                                    if(!array_key_exists($sr, $balance_tr))
                                                                    {
                                                                        $balance_tr[$sr] = array();
                                                                    }
                                                                    if($pageDate['customer_balances'][$branch_customer['uid']]['balance'][$currency['uid']]['total'] >= 0)
                                                                    {
                                                                        if(isset($positive_filter_amounts[$currency['uid']]) AND !empty($positive_filter_amounts[$currency['uid']]))
                                                                        {
                                                                            if($pageDate['customer_balances'][$branch_customer['uid']]['balance'][$currency['uid']]['total'] < $positive_filter_amounts[$currency['uid']]){ continue; }
                                                                        }
                                                                        
                                                                    }
                                                                    else
                                                                    {
                                                                        if(isset($negative_filter_amounts[$currency['uid']]) AND !empty($negative_filter_amounts[$currency['uid']]))
                                                                        {
                                                                            if($pageDate['customer_balances'][$branch_customer['uid']]['balance'][$currency['uid']]['total'] > $negative_filter_amounts[$currency['uid']]){ continue; }
                                                                        }
                                                                    }
                                                                    $balance_tr[$sr][] = $pageDate['customer_balances'][$branch_customer['uid']]['balance'][$currency['uid']]['total'];
                                                                }
                                                                else
                                                                {
                                                                    $balance_tr[$sr][] = 0;
                                                                }
                                                            }
                                                            // CALCULATE TOTAL OF TR FOR HIDE AND SHOW PURPOSE
                                                            // HIDE IF TR BALANCE IS 0
                                                            if($is_filter == 'yes'){if(array_sum($balance_tr[$sr]) == 0){continue;}}
                                                            if(array_sum($balance_tr[$sr]) == 0){continue;}
                                                            $tr_id = 'currency_column_balance_customer_tr_'.$branch_customer['uid'];
                                                ?>
                                                    <tr id="<?= $tr_id; ?>" <?php if (in_array($tr_id, $balance_hidden_uids)){ echo 'style="display: none;"'; } ?>>
                                                        <td><?php if (!in_array($tr_id, $balance_hidden_uids)){ echo $sr++; } ?></td>
                                                        <td style="z-index: 0;" class="table-action-td">
                                                            <a href="javascript:void(0);" data-id="<?= $tr_id; ?>" title="Hide" class="btn btn-icon btn-sm btn-bg-light btn-icon-warning btn-hover-warning currency-column-balance-hide-tr-elm" style="margin: 0px;"><i class="flaticon2-cross"></i></a>
                                                        </td>
                                                        <td><?= $branch_customer['account']."(". customer_name($branch_customer['uid']).")"; ?></td>
                                                        <?php foreach($currencies as $currency){
                                                            if(isset($pageDate['customer_balances'][$branch_customer['uid']])){
                                                                if(array_key_exists($currency['uid'], $pageDate['customer_balances'][$branch_customer['uid']]['balance']))
                                                                {
                                                                    if(isset($pageDate['customer_balances'][$branch_customer['uid']]['balance'][$currency['uid']]['total']))
                                                                    {
                                                                        $balance_td = $pageDate['customer_balances'][$branch_customer['uid']]['balance'][$currency['uid']]['total'];
                                                                    }
                                                                    else
                                                                    {
                                                                        $balance_td = 0;
                                                                    }
                                                                }
                                                                else
                                                                {
                                                                    $balance_td = 0;
                                                                }
                                                            }
                                                            else
                                                            {
                                                                $balance_td = 0;
                                                            }
                                                        ?>
                                                            <td>
                                                                <a <?= text_color($balance_td); ?> href="<?php echo url('/customers/statement/').'/'.$branch_customer['uid']; ?>?statement_currency=<?php echo $currency['uid']; ?>" target="_blank">
                                                                    <span class="minus-oposite-d">
                                                                    <?php 
                                                                    // APPLY FILTER OF POSITIVE AND NEGATIVE AMOUNTS
                                                                    if($balance_td >= 0)
                                                                    {
                                                                        if(isset($positive_filter_amounts[$currency['uid']]) AND !empty($positive_filter_amounts[$currency['uid']]))
                                                                        {
                                                                            if($balance_td < $positive_filter_amounts[$currency['uid']]){ continue; }
                                                                        }
                                                                        
                                                                        if($filter_amount == 'debit'){ continue; }
                                                                    }
                                                                    else
                                                                    {
                                                                        if(isset($negative_filter_amounts[$currency['uid']]) AND !empty($negative_filter_amounts[$currency['uid']]))
                                                                        {
                                                                            if($balance_td > $negative_filter_amounts[$currency['uid']]){ continue; }
                                                                        }

                                                                        if($filter_amount == 'credit'){ continue; }
                                                                    }
                                                                    // APPLY FILTER OF POSITIVE AND NEGATIVE AMOUNTS
                                                                        echo $currency['symbol']." ".number_format((float)$balance_td, 0);
                                                                        $total_balance[$currency['uid']][] = $balance_td;
                                                                        if($balance_td >= 0)
                                                                        {
                                                                            $positive_balance[$currency['uid']][] = $balance_td;
                                                                        }
                                                                        else
                                                                        {
                                                                            $negative_balance[$currency['uid']][] = $balance_td;
                                                                        }
                                                                    ?>
                                                                    </span>
                                                                </a>
                                                            </td>
                                                        <?php } ?>
                                                    </tr>
                                                <?php } } ?>

                                                <!-- Balance Total Tr -->
                                                <tr id="currency_column_balance_total_balance_tr" <?php if (in_array("currency_column_balance_total_balance_tr", $balance_hidden_uids)){ echo 'style="display: none;"'; } ?>>
                                                    <td><?php if (!in_array("currency_column_balance_total_balance_tr", $balance_hidden_uids)){ echo $sr++; } ?></td>
                                                    <td class="table-action-td">
                                                        <a href="javascript:void(0);" data-id="currency_column_balance_total_balance_tr" title="Hide" class="btn btn-icon btn-sm btn-bg-light btn-icon-warning btn-hover-warning currency-column-balance-hide-tr-elm" style="margin: 0px;"><i class="flaticon2-cross"></i></a>
                                                    </td>
                                                    <td><strong><?= _lang($__language,'general_balance_sheet__thead_total_balance'); ?></strong></td>
                                                    <?php foreach($currencies as $currency){
                                                        if(array_key_exists($currency['uid'], $total_balance))
                                                        {
                                                            $total_balance_amount_row = array_sum($total_balance[$currency['uid']]);
                                                        }
                                                        else
                                                        {
                                                            $total_balance_amount_row = 0;
                                                        }
                                                    ?>
                                                        <td <?= text_color($total_balance_amount_row); ?>>
                                                            <span class="minus-oposite-d">
                                                                <?php echo $currency['symbol']." ".number_format((float)$total_balance_amount_row, 0); ?>
                                                            </span>
                                                        </td>
                                                    <?php } ?>
                                                </tr>

                                                <?php if($filter_amount == 'all'){?>


                                                    <!-- Negative Balance tr -->
                                                    <tr id="currency_column_balance_negative_balance_tr" <?php if (in_array("currency_column_balance_negative_balance_tr", $balance_hidden_uids)){ echo 'style="display: none;"'; } ?>>
                                                        <td><?php if (!in_array("currency_column_balance_negative_balance_tr", $balance_hidden_uids)){ echo $sr++; } ?></td>
                                                        <td class="table-action-td">
                                                            <a href="javascript:void(0);" data-id="currency_column_balance_negative_balance_tr" title="Hide" class="btn btn-icon btn-sm btn-bg-light btn-icon-warning btn-hover-warning currency-column-balance-hide-tr-elm" style="margin: 0px;"><i class="flaticon2-cross"></i></a>
                                                        </td>
                                                        <td><strong><?= _lang($__language,'general_balance_sheet__thead_total_debits'); ?></strong></td>
                                                        <?php foreach($currencies as $currency){?>
                                                            <td style="color: red; font-size: 15px; font-weight: 900;">
                                                                <span class="minus-oposite-d">
                                                                    <?php
                                                                        if(array_key_exists($currency['uid'], $negative_balance))
                                                                        {
                                                                            $negative = array_sum($negative_balance[$currency['uid']]);
                                                                        }
                                                                        else
                                                                        {
                                                                            $negative = 0;
                                                                        }
                                                                        echo $currency['symbol']." ".number_format((float)$negative, 0);
                                                                    ?>
                                                                </span>
                                                            </td>
                                                        <?php } ?>
                                                    </tr>

                                                    <!-- Positive Balance tr -->
                                                    <tr id="currency_column_balance_positive_balance_tr" <?php if (in_array("currency_column_balance_positive_balance_tr", $balance_hidden_uids)){ echo 'style="display: none;"'; } ?>>
                                                        <td><?php if (!in_array("currency_column_balance_positive_balance_tr", $balance_hidden_uids)){ echo $sr++; } ?></td>
                                                        <td class="table-action-td">
                                                            <a href="javascript:void(0);" data-id="currency_column_balance_positive_balance_tr" title="Hide" class="btn btn-icon btn-sm btn-bg-light btn-icon-warning btn-hover-warning currency-column-balance-hide-tr-elm" style="margin: 0px;"><i class="flaticon2-cross"></i></a>
                                                        </td>
                                                        <td><strong><?= _lang($__language,'general_balance_sheet__thead_total_credits'); ?></strong></td>
                                                        <?php foreach($currencies as $currency){?>
                                                            <td style="color: <?= $font_styling['credit_text_color']; ?> !important; font-size: 15px; font-weight: 900;">
                                                                <span class="minus-oposite-d">
                                                                    <?php
                                                                        if(array_key_exists($currency['uid'], $positive_balance))
                                                                        {
                                                                            $positive = array_sum($positive_balance[$currency['uid']]);
                                                                        }
                                                                        else
                                                                        {
                                                                            $positive = 0;
                                                                        }
                                                                        echo $currency['symbol']." ".number_format((float)$positive, 0);
                                                                    ?>
                                                                </span>
                                                            </td>
                                                        <?php } ?>
                                                    </tr>

                                                    <!-- Pending Reference Tr -->
                                                    <tr id="currency_column_balance_pending_ref_balance_tr" <?php if (in_array("currency_column_balance_pending_ref_balance_tr", $balance_hidden_uids)){ echo 'style="display: none;"'; } ?>>
                                                        <td><?php if (!in_array("currency_column_balance_pending_ref_balance_tr", $balance_hidden_uids)){ echo $sr++; } ?></td>
                                                        <td class="table-action-td">
                                                            <a href="javascript:void(0);" data-id="currency_column_balance_pending_ref_balance_tr" title="Hide" class="btn btn-icon btn-sm btn-bg-light btn-icon-warning btn-hover-warning currency-column-balance-hide-tr-elm" style="margin: 0px;"><i class="flaticon2-cross"></i></a>
                                                        </td>
                                                        <td><strong><?= _lang($__language,'general_balance_sheet__thead_pending_hawala'); ?></strong></td>
                                                        <?php 
                                                        $amount = 0.00;
                                                        foreach($currencies as $currency){?>
                                                        <?php
                                                            if(array_key_exists($currency['uid'], $pageDate['hawala']))
                                                            {
                                                                $hawala = $pageDate['hawala'][$currency['uid']];
                                                            }
                                                            else
                                                            {
                                                                $hawala = 0;
                                                            }
                                                        ?>
                                                            <td <?= text_color($hawala); ?>>
                                                                <span class="minus-oposite-d">
                                                                    <?php echo $currency['symbol']." ".number_format((float)$hawala, 0); ?>
                                                                </span>
                                                            </td>
                                                        <?php } ?>
                                                    </tr>

                                                    <!-- Positive Balance + pending ref Balance tr -->
                                                    <tr id="currency_column_balance_pending_ref_positive_balance_tr" <?php if (in_array("currency_column_balance_pending_ref_positive_balance_tr", $balance_hidden_uids)){ echo 'style="display: none;"'; } ?>>
                                                        <td><?php if (!in_array("currency_column_balance_pending_ref_positive_balance_tr", $balance_hidden_uids)){ echo $sr++; } ?></td>
                                                        <td class="table-action-td">
                                                            <a href="javascript:void(0);" data-id="currency_column_balance_pending_ref_positive_balance_tr" title="Hide" class="btn btn-icon btn-sm btn-bg-light btn-icon-warning btn-hover-warning currency-column-balance-hide-tr-elm" style="margin: 0px;"><i class="flaticon2-cross"></i></a>
                                                        </td>
                                                        <td><strong><?= _lang($__language,'general_balance_sheet__thead_credits_pending_hawala'); ?></strong></td>
                                                        <?php foreach($currencies as $currency){ ?>
                                                        <?php
                                                            $total_postive_hwala_amount = 0;
                                                            // positive amount
                                                            if(array_key_exists($currency['uid'], $positive_balance))
                                                            {
                                                                $positive = array_sum($positive_balance[$currency['uid']]);
                                                            }
                                                            else
                                                            {
                                                                $positive = 0;
                                                            }
                                                            // hawala amount
                                                            if(array_key_exists($currency['uid'], $pageDate['hawala']))
                                                            {
                                                                $hawala = $pageDate['hawala'][$currency['uid']];
                                                            }
                                                            else
                                                            {
                                                                $hawala = 0;
                                                            }
                                                            $total_postive_hwala_amount = $positive + $hawala;

                                                        ?>
                                                            <td <?= text_color($total_postive_hwala_amount); ?>>
                                                                <span class="minus-oposite-d">
                                                                    <?= $currency['symbol']." ".number_format((float)$total_postive_hwala_amount, 0); ?>
                                                                </span>
                                                            </td>
                                                        <?php } ?>
                                                    </tr>

                                                    <!-- Safe balance Tr -->
                                                    <tr id="currency_column_balance_safe_balance_tr" <?php if (in_array("currency_column_balance_safe_balance_tr", $balance_hidden_uids)){ echo 'style="display: none;"'; } ?>>
                                                        <td><?php if (!in_array("currency_column_balance_safe_balance_tr", $balance_hidden_uids)){ echo $sr++; } ?></td>
                                                        <td class="table-action-td">
                                                            <a href="javascript:void(0);" data-id="currency_column_balance_safe_balance_tr" title="Hide" class="btn btn-icon btn-sm btn-bg-light btn-icon-warning btn-hover-warning currency-column-balance-hide-tr-elm" style="margin: 0px;"><i class="flaticon2-cross"></i></a>
                                                        </td>
                                                        <td><strong><?= _lang($__language,'general_balance_sheet__thead_cash_in_hand'); ?></strong></td>
                                                        <?php 
                                                            foreach($currencies as $currency){
                                                            if(array_key_exists($currency['uid'], $pageDate['safe']))
                                                            {
                                                                $safe = $pageDate['safe'][$currency['uid']];
                                                            }
                                                            else
                                                            {
                                                                $safe = 0;
                                                            }

                                                            // hawala amount
                                                            if(array_key_exists($currency['uid'], $pageDate['hawala']))
                                                            {
                                                                $hawala = $pageDate['hawala'][$currency['uid']];
                                                            }
                                                            else
                                                            {
                                                                $hawala = 0;
                                                            }

                                                            if(array_key_exists($currency['uid'], $pageDate['hawala_channel']))
                                                            {
                                                                $hawala_channel = $pageDate['hawala_channel'][$currency['uid']];
                                                            }
                                                            else
                                                            {
                                                                $hawala_channel = 0;
                                                            }

                                                            $safe = $safe + $hawala - $hawala_channel;
                                                        ?>

                                                            <td <?= text_color($safe); ?>>
                                                                <span class="minus-oposite-d">
                                                                    <?php 
                                                                        echo $currency['symbol']." ".number_format((float)$safe, 0);
                                                                    ?>
                                                                </span>
                                                            </td>
                                                        <?php } ?>
                                                    </tr>

                                                    <!-- safe balance Tr - Customer balance -->
                                                    <tr id="safe_total_minus_currency_column_balance_company_balance_tr" <?php if (in_array("safe_total_minus_currency_column_balance_company_balance_tr", $balance_hidden_uids)){ echo 'style="display: none;"'; } ?>>
                                                        <td><?php if (!in_array("safe_total_minus_currency_column_balance_company_balance_tr", $balance_hidden_uids)){ echo $sr++; } ?></td>
                                                        <td class="table-action-td">
                                                            <a href="javascript:void(0);" data-id="safe_total_minus_currency_column_balance_company_balance_tr" title="Hide" class="btn btn-icon btn-sm btn-bg-light btn-icon-warning btn-hover-warning currency-column-balance-hide-tr-elm" style="margin: 0px;"><i class="flaticon2-cross"></i></a>
                                                        </td>
                                                        <td><strong><?= _lang($__language,'general_balance_sheet__thead_equity_balance'); ?></strong></td>
                                                        <?php 
                                                        foreach($currencies as $currency){
                                                            if(array_key_exists($currency['uid'], $pageDate['safe']))
                                                            {
                                                                $safe = $pageDate['safe'][$currency['uid']];
                                                            }
                                                            else
                                                            {
                                                                $safe = 0;
                                                            }

                                                            if(array_key_exists($currency['uid'], $total_balance))
                                                            {
                                                                $total_balance_amount_row = array_sum($total_balance[$currency['uid']]);
                                                            }
                                                            else
                                                            {
                                                                $total_balance_amount_row = 0;
                                                            }

                                                            $equity_balance = $safe - $total_balance_amount_row;
                                                        ?>
                                                        
                                                            <td <?= text_color($equity_balance); ?> class="eq_amount_cal_<?php echo $currency['uid']; ?>" eq-elem-amount="<?php echo $equity_balance; ?>">
                                                                <span class="minus-oposite-d">
                                                                    <?= $currency['symbol']." ".number_format((float)$equity_balance, 0); ?>
                                                                </span>
                                                            </td>
                                                        <?php } ?>
                                                    </tr>


                                                    <tr id="eq_currency_column_balance_calculation_tr" <?php if (in_array("eq_currency_column_balance_calculation_tr", $balance_hidden_uids)){ echo 'style="display: none;"'; } ?>>
                                                        <td class="table-action-td">
                                                            <a href="javascript:void(0);" data-id="eq_currency_column_balance_calculation_tr" title="Hide" class="btn btn-icon btn-sm btn-bg-light btn-icon-warning btn-hover-warning currency-column-balance-hide-tr-elm" style="margin: 0px;"><i class="flaticon2-cross"></i></a>
                                                        </td>
                                                        <td colspan="2" style="font-weight: 600; font-size: 17px"><?= _lang($__language,'general_balance_sheet__thead_exchange_equity_balance'); ?></td>
                                                        <?php foreach($currencies as $currency){ ?>
                                                            <td>
                                                                <div>
                                                                    <div class="radio-inline">
                                                                        <label class="radio radio-dark">
                                                                        <input type="radio" name="eq_cal_type_<?php echo $currency['uid'];?>" id="eq_balance_formula_multiply_<?php echo $currency['uid']; ?>" cur-data="<?php echo $currency['uid'];?>" class="eq_tra_type" value="multiply" <?php if($currency['balancesheet_formula'] == 'multiply'){echo "checked";}?>>
                                                                        <span></span>(<?= _lang($__language,'general_balance_sheet__thead_exchange_multiple_sign'); ?>)</label>
                                                                        <label class="radio radio-dark">
                                                                        <input type="radio" name="eq_cal_type_<?php echo $currency['uid'];?>" id="eq_balance_formula_divide_<?php echo $currency['uid']; ?>" cur-data="<?php echo $currency['uid'];?>" class="eq_tra_type" value="divide" <?php if($currency['balancesheet_formula'] == 'divide'){echo "checked";}?>>
                                                                        <span></span>(<?= _lang($__language,'general_balance_sheet__thead_exchange_divide_sign'); ?>)</label>
                                                                    </div>
                                                                </div>
                                                                <input type="text" name="<?php echo $currency['uid']?>" class="form-control eq_amount_cal" value="<?= $currency['balancesheet_rate']; ?>">
                                                                <input type="hidden" class="eq_check_amount_<?php echo $currency['uid'];?>">
                                                            </td>
                                                        <?php } ?>
                                                    </tr>

                                                    <tr id="eq_currency_column_balance_calculation_result_1_tr" <?php if (in_array("eq_currency_column_balance_calculation_result_1_tr", $balance_hidden_uids)){ echo 'style="display: none;"'; } ?>>
                                                        <td class="table-action-td">
                                                            <a href="javascript:void(0);" data-id="eq_currency_column_balance_calculation_result_1_tr" title="Hide" class="btn btn-icon btn-sm btn-bg-light btn-icon-warning btn-hover-warning currency-column-balance-hide-tr-elm" style="margin: 0px;"><i class="flaticon2-cross"></i></a>
                                                        </td>
                                                        <td colspan="2" style="font-weight: 600; font-size: 17px"><?= _lang($__language,'general_balance_sheet__thead_equity_balance_usd'); ?></td>
                                                        <?php foreach($currencies as $currency){ ?>
                                                            <td class="eq_totals_dolars_td" style="font-weight: 600; font-size: 20px" id="eq_calculated_amount_<?php echo $currency['uid'];?>"></td>
                                                        <?php } ?>
                                                    </tr>

                                                    <tr id="eq_currency_column_balance_calculation_result_2_tr" <?php if (in_array("eq_currency_column_balance_calculation_result_2_tr", $balance_hidden_uids)){ echo 'style="display: none;"'; } ?>>
                                                        <td class="table-action-td">
                                                            <a href="javascript:void(0);" data-id="eq_currency_column_balance_calculation_result_2_tr" title="Hide" class="btn btn-icon btn-sm btn-bg-light btn-icon-warning btn-hover-warning currency-column-balance-hide-tr-elm" style="margin: 0px;"><i class="flaticon2-cross"></i></a>
                                                        </td>
                                                        <td colspan="2" style="font-weight: 600; font-size: 17px"><?= _lang($__language,'general_balance_sheet__thead_equity_net_balance_usd'); ?></td>
                                                        <td colspan="<?php echo $count; ?>" style="font-weight: 600; font-size: 17px" class="eq_grand_totals_elem">
                                                            
                                                        </td>
                                                    </tr>



                                                    <!-- Customer balance - safe balance Tr -->
                                                    <tr id="currency_column_balance_company_balance_tr" <?php if (in_array("currency_column_balance_company_balance_tr", $balance_hidden_uids)){ echo 'style="display: none;"'; } ?>>
                                                        <td><?php if (!in_array("currency_column_balance_company_balance_tr", $balance_hidden_uids)){ echo $sr++; } ?></td>
                                                        <td class="table-action-td">
                                                            <a href="javascript:void(0);" data-id="currency_column_balance_company_balance_tr" title="Hide" class="btn btn-icon btn-sm btn-bg-light btn-icon-warning btn-hover-warning currency-column-balance-hide-tr-elm" style="margin: 0px;"><i class="flaticon2-cross"></i></a>
                                                        </td>
                                                        <td><strong><?= _lang($__language,'general_balance_sheet__thead_company_balance'); ?></strong></td>
                                                        <?php 
                                                        foreach($currencies as $currency){
                                                            if(array_key_exists($currency['uid'], $pageDate['safe']))
                                                            {
                                                                $safe = $pageDate['safe'][$currency['uid']];
                                                            }
                                                            else
                                                            {
                                                                $safe = 0;
                                                            }

                                                            if(array_key_exists($currency['uid'], $total_balance))
                                                            {
                                                                $total_balance_amount_row = array_sum($total_balance[$currency['uid']]);
                                                            }
                                                            else
                                                            {
                                                                $total_balance_amount_row = 0;
                                                            }

                                                            $company_balance = $safe - $total_balance_amount_row;
                                                        ?>
                                                        
                                                            <td <?= text_color($company_balance); ?> class="amount_cal_<?php echo $currency['uid']; ?>" elem-amount="<?php echo $company_balance; ?>">
                                                                <span class="minus-oposite-d">
                                                                    <?= $currency['symbol']." ".number_format((float)$company_balance, 0); ?>
                                                                </span>
                                                            </td>
                                                        <?php } ?>
                                                    </tr>

                                                    <tr id="currency_column_balance_calculation_tr" <?php if (in_array("currency_column_balance_calculation_tr", $balance_hidden_uids)){ echo 'style="display: none;"'; } ?>>
                                                        <td class="table-action-td">
                                                            <a href="javascript:void(0);" data-id="currency_column_balance_calculation_tr" title="Hide" class="btn btn-icon btn-sm btn-bg-light btn-icon-warning btn-hover-warning currency-column-balance-hide-tr-elm" style="margin: 0px;"><i class="flaticon2-cross"></i></a>
                                                        </td>
                                                        <td colspan="2" style="font-weight: 600; font-size: 17px"><?= _lang($__language,'general_balance_sheet__thead_exchange_company_balance'); ?></td>
                                                        <?php foreach($currencies as $currency){ ?>
                                                            <td>
                                                                <div>
                                                                    <div class="radio-inline">
                                                                        <label class="radio radio-dark">
                                                                        <input type="radio" name="cal_type_<?php echo $currency['uid'];?>" id="balance_formula_multiply_<?php echo $currency['uid']; ?>" cur-data="<?php echo $currency['uid'];?>" class="tra_type" value="multiply" checked="">
                                                                        <span></span>(<?= _lang($__language,'general_balance_sheet__thead_exchange_multiple_sign'); ?>)</label>
                                                                        <label class="radio radio-dark">
                                                                        <input type="radio" name="cal_type_<?php echo $currency['uid'];?>" id="balance_formula_divide_<?php echo $currency['uid']; ?>" cur-data="<?php echo $currency['uid'];?>" class="tra_type" value="divide">
                                                                        <span></span>(<?= _lang($__language,'general_balance_sheet__thead_exchange_divide_sign'); ?>)</label>
                                                                    </div>
                                                                </div>
                                                                <input type="text" name="<?php echo $currency['uid']?>" class="form-control amount_cal">
                                                                <input type="hidden" class="check_amount_<?php echo $currency['uid'];?>">
                                                            </td>
                                                        <?php } ?>
                                                    </tr>

                                                    <tr id="currency_column_balance_calculation_result_1_tr" <?php if (in_array("currency_column_balance_calculation_result_1_tr", $balance_hidden_uids)){ echo 'style="display: none;"'; } ?>>
                                                        <td class="table-action-td">
                                                            <a href="javascript:void(0);" data-id="currency_column_balance_calculation_result_1_tr" title="Hide" class="btn btn-icon btn-sm btn-bg-light btn-icon-warning btn-hover-warning currency-column-balance-hide-tr-elm" style="margin: 0px;"><i class="flaticon2-cross"></i></a>
                                                        </td>
                                                        <td colspan="2" style="font-weight: 600; font-size: 17px"><?= _lang($__language,'general_balance_sheet__thead_company_balance_usd'); ?></td>
                                                        <?php foreach($currencies as $currency){ ?>
                                                            <td class="totals_dolars_td" style="font-weight: 600; font-size: 20px" id="calculated_amount_<?php echo $currency['uid'];?>"></td>
                                                        <?php } ?>
                                                    </tr>

                                                    <tr id="currency_column_balance_calculation_result_2_tr" <?php if (in_array("currency_column_balance_calculation_result_2_tr", $balance_hidden_uids)){ echo 'style="display: none;"'; } ?>>
                                                        <td class="table-action-td">
                                                            <a href="javascript:void(0);" data-id="currency_column_balance_calculation_result_2_tr" title="Hide" class="btn btn-icon btn-sm btn-bg-light btn-icon-warning btn-hover-warning currency-column-balance-hide-tr-elm" style="margin: 0px;"><i class="flaticon2-cross"></i></a>
                                                        </td>
                                                        <td colspan="2" style="font-weight: 600; font-size: 17px"><?= _lang($__language,'general_balance_sheet__thead_company_net_balance_usd'); ?></td>
                                                        <td colspan="<?php echo $count; ?>" style="font-weight: 600; font-size: 17px" class="grand_totals_elem"></td>
                                                    </tr>
                                                <?php }?>








                                            </tbody>
                                        </table>
                                    </div>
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
<!--end::Content-->


<script type="text/javascript">
    
    function numberFormat(number)
    { 
        if($.trim(number).length > 0)
        {
            return number.replace(/(\d)(?=(\d\d\d)+(?!\d))/g, "$1,");
        }
        else
        {
            return '0.00';
        }
    }

    $(document).on("change",".tra_type",function()
    {
        type = $(this).val();
        name = $(this).attr('cur-data');
        val = $('.check_amount_'+name).val();
        amount = $(".amount_cal_"+name).attr("elem-amount");
        $(".td_amount_"+name).html(val+" ("+type+")");
        console.log(val);
        if($.trim(val).length == 0)
        {
            $("#calculated_amount_"+name).html('');
            grandTotalSum();
        }
        else
        {
            if(type == 'divide')
            {
                total_amount = parseFloat(amount) / parseFloat(val);
            }
            else
            {
                total_amount = parseFloat(amount) * parseFloat(val);
            }
            if(total_amount >= 0)
            {
                $("#calculated_amount_"+name).css('color','green');
            }
            if(total_amount < 0)
            {
                $("#calculated_amount_"+name).css('color','red');
            }
            total_amount = total_amount.toFixed(2);
            $("#calculated_amount_"+name).attr('elem-amount',total_amount);
            total_amount = numberFormat(total_amount);
            $("#calculated_amount_"+name).html(total_amount);
            grandTotalSum();
        }
    });
    $(document).on("keyup",".amount_cal",function()
    {
        val = $(this).val();
        name = $(this).attr('name');
        $(".check_amount_"+name).val(val);
        type = $('input[name=cal_type_'+name+']:checked').val();
        amount = $(".amount_cal_"+name).attr("elem-amount");
        $(".td_amount_"+name).html(val+" ("+type+")");
        if($.trim(val).length == 0)
        {
            $("#calculated_amount_"+name).html('');
            $("#amount_cal_"+name).attr('elem-amount','0');
            $("#calculated_amount_"+name).attr('elem-amount','0');
            grandTotalSum();
        }
        else
        {
            if(type == 'divide')
            {
                total_amount = parseFloat(amount) / parseFloat(val);
            }
            else
            {
                total_amount = parseFloat(amount) * parseFloat(val);
            }
            if(total_amount >= 0)
            {
                $("#calculated_amount_"+name).css('color','green');
            }
            if(total_amount < 0)
            {
                $("#calculated_amount_"+name).css('color','red');
            }
            total_amount = total_amount.toFixed(2);
            $("#calculated_amount_"+name).attr('elem-amount',total_amount);
            total_amount = numberFormat(total_amount);
            $("#calculated_amount_"+name).html(total_amount);
            grandTotalSum();
        }
        
    });

    $(document).on("click","#printBtn",function(e)
    {
        e.preventDefault();
        $("#printDiv").css("display","block");
        var divToPrint=document.getElementById("printDiv");
        newWin= window.open("");
        newWin.document.write(divToPrint.outerHTML);
        newWin.print();
        newWin.close();
        $("#printDiv").css("display","none");
    });

    function grandTotalSum()
    {
        total_init = 0;
        $('.totals_dolars_td').each(function(e)
        {
            amount = $(this).attr('elem-amount');
            if($.trim(amount).length > 0)
            {
                total_init += parseFloat(amount);
            }
        });
        if(total_init >= 0)
        {
            $(".grand_totals_elem").css('color','green');
        }
        else
        {
            $(".grand_totals_elem").css('color','red');
        }
        total_init = total_init.toFixed(2);
        total_init = numberFormat(total_init);
        $('.grand_totals_elem').text(total_init);
    }
</script>


<script type="text/javascript">
    $(document).on("change",".eq_tra_type",function()
    {
        type = $(this).val();
        name = $(this).attr('cur-data');
        val = $('.eq_check_amount_'+name).val();
        amount = $(".eq_amount_cal_"+name).attr("eq-elem-amount");
        $(".td_amount_"+name).html(val+" ("+type+")");
        console.log(val);

        // save formula to database
        url = app_url()+'/currencies/update-balance-db-formula/'+name+'?type='+type;
        $.ajax
        ({
            url:url,
        });
        // save formula to database
        if($.trim(val).length == 0)
        {
            $("#eq_calculated_amount_"+name).html('');
            grandTotalSumEquity();
        }
        else
        {
            if(type == 'divide')
            {
                total_amount = parseFloat(amount) / parseFloat(val);
            }
            else
            {
                total_amount = parseFloat(amount) * parseFloat(val);
            }
            if(total_amount >= 0)
            {
                $("#eq_calculated_amount_"+name).css('color','green');
            }
            if(total_amount < 0)
            {
                $("#eq_calculated_amount_"+name).css('color','red');
            }
            total_amount = total_amount.toFixed(2);
            $("#eq_calculated_amount_"+name).attr('eq-elem-amount',total_amount);
            total_amount = numberFormat(total_amount);
            $("#eq_calculated_amount_"+name).html(total_amount);
            grandTotalSumEquity();
        }
    });
    $(document).on("keyup",".eq_amount_cal",function()
    {
        val = $(this).val();
        name = $(this).attr('name');

        // save rates to database
        url = app_url()+'/currencies/update-balance-db-rate/'+name+'?rate='+val;
        $.ajax
        ({
            url:url,
        });
        // save rates to database

        $(".eq_check_amount_"+name).val(val);
        type = $('input[name=eq_cal_type_'+name+']:checked').val();
        amount = $(".eq_amount_cal_"+name).attr("eq-elem-amount");
        $(".td_amount_"+name).html(val+" ("+type+")");
        if($.trim(val).length == 0)
        {
            $("#eq_calculated_amount_"+name).html('');
            $("#eq_amount_cal_"+name).attr('eq-elem-amount','0');
            $("#eq_calculated_amount_"+name).attr('eq-elem-amount','0');
            grandTotalSumEquity();
        }
        else
        {
            if(type == 'divide')
            {
                total_amount = parseFloat(amount) / parseFloat(val);
            }
            else
            {
                total_amount = parseFloat(amount) * parseFloat(val);
            }
            if(total_amount >= 0)
            {
                $("#eq_calculated_amount_"+name).css('color','green');
            }
            if(total_amount < 0)
            {
                $("#eq_calculated_amount_"+name).css('color','red');
            }
            total_amount = total_amount.toFixed(2);
            $("#eq_calculated_amount_"+name).attr('eq-elem-amount',total_amount);
            total_amount = numberFormat(total_amount);
            $("#eq_calculated_amount_"+name).html(total_amount);
            grandTotalSumEquity();
            set_daily_profit_loss_array();
        }
        
    });

    function grandTotalSumEquity()
    {
        total_init = 0;
        total_debits = 0;
        total_credits = 0;
        debit_text = $("#total-debit-span").text();
        credit_text = $("#total-credit-span").text();
        profit_loss_text = $("#total-profit-loss-span").text();
        $('.eq_totals_dolars_td').each(function(e)
        {
            amount = $(this).attr('eq-elem-amount');
            if($.trim(amount).length > 0)
            {
                if(amount < 0)
                {
                    amount = Math.abs(amount);
                    total_debits += parseFloat(amount);
                }
                else
                {
                    total_credits += parseFloat(amount);
                }
                total_init += parseFloat(amount);
            }
        });
        profit_loss = total_credits - total_debits;
        total_credits = total_credits.toFixed(2);
        total_credits = numberFormat(total_credits);

        total_debits = total_debits.toFixed(2);
        total_debits = numberFormat(total_debits);

        profit_loss = profit_loss.toFixed(2);
        profit_loss = numberFormat(profit_loss);

        if(profit_loss < 0)
        {
            css_color = 'red !important';
        }
        else
        {
            css_color = 'green !important';
        }
        html_show = '<span class="total-credits" style="color: green; font-weight: 900; font-size: 17px;">'+credit_text+': '+total_credits+'</span> | <span class="total-credits" style="color: red; font-weight: 900; font-size: 17px;">'+debit_text+': '+total_debits+'</span> | <span class="total-profit-loss" style="color: '+css_color+'; font-weight: 900; font-size: 17px;">'+profit_loss_text+': '+profit_loss+'</span>';
        $('.eq_grand_totals_elem').html(html_show);
    }

// function to handle balancesheet real time calculations on document ready
$(document).ready(function()
{
    calculate_equity_net_usd_balance_tra_type();
    calculate_equity_net_usd_balance_amount();
});

function calculate_equity_net_usd_balance_tra_type()
{
    $(".eq_tra_type").each(function(e)
    {
        type = $(this).val();
        name = $(this).attr('cur-data');
        val = $('.eq_check_amount_'+name).val();
        amount = $(".eq_amount_cal_"+name).attr("eq-elem-amount");
        $(".td_amount_"+name).html(val+" ("+type+")");
        console.log(val);
        if($.trim(val).length == 0)
        {
            $("#eq_calculated_amount_"+name).html('');
            grandTotalSumEquity();
        }
        else
        {
            if(type == 'divide')
            {
                total_amount = parseFloat(amount) / parseFloat(val);
            }
            else
            {
                total_amount = parseFloat(amount) * parseFloat(val);
            }
            if(total_amount >= 0)
            {
                $("#eq_calculated_amount_"+name).css('color','green');
            }
            if(total_amount < 0)
            {
                $("#eq_calculated_amount_"+name).css('color','red');
            }
            total_amount = total_amount.toFixed(2);
            $("#eq_calculated_amount_"+name).attr('eq-elem-amount',total_amount);
            total_amount = numberFormat(total_amount);
            $("#eq_calculated_amount_"+name).html(total_amount);
            grandTotalSumEquity();
            set_daily_profit_loss_array();
        }
    });
}

function calculate_equity_net_usd_balance_amount()
{
    $(".eq_amount_cal").each(function(e)
    {
        val = $(this).val();
        name = $(this).attr('name');
        $(".eq_check_amount_"+name).val(val);
        type = $('input[name=eq_cal_type_'+name+']:checked').val();
        amount = $(".eq_amount_cal_"+name).attr("eq-elem-amount");
        $(".td_amount_"+name).html(val+" ("+type+")");
        if($.trim(val).length == 0)
        {
            $("#eq_calculated_amount_"+name).html('');
            $("#eq_amount_cal_"+name).attr('eq-elem-amount','0');
            $("#eq_calculated_amount_"+name).attr('eq-elem-amount','0');
            grandTotalSumEquity();
        }
        else
        {
            if(type == 'divide')
            {
                total_amount = parseFloat(amount) / parseFloat(val);
            }
            else
            {
                total_amount = parseFloat(amount) * parseFloat(val);
            }
            if(total_amount >= 0)
            {
                $("#eq_calculated_amount_"+name).css('color','green');
            }
            if(total_amount < 0)
            {
                $("#eq_calculated_amount_"+name).css('color','red');
            }
            total_amount = total_amount.toFixed(2);
            $("#eq_calculated_amount_"+name).attr('eq-elem-amount',total_amount);
            total_amount = numberFormat(total_amount);
            $("#eq_calculated_amount_"+name).html(total_amount);
            grandTotalSumEquity();
            set_daily_profit_loss_array();
        }
    });
}

function set_daily_profit_loss_array()
{
    params_array = [];
    params_array_converted = [];
    params_array_rate = [];
    params_array_formula = [];
    
    $(".eq_amount_cal").each(function(e)
    {
        val = $(this).val();
        name = $(this).attr('name');
        $(".eq_check_amount_"+name).val(val);
        type = $('input[name=eq_cal_type_'+name+']:checked').val();
        amount = $(".eq_amount_cal_"+name).attr("eq-elem-amount");
        $(".td_amount_"+name).html(val+" ("+type+")");
        if($.trim(val).length == 0)
        {
            $("#eq_calculated_amount_"+name).html('');
            $("#eq_amount_cal_"+name).attr('eq-elem-amount','0');
            $("#eq_calculated_amount_"+name).attr('eq-elem-amount','0');
            grandTotalSumEquity();
        }
        else
        {
            if(type == 'divide')
            {
                total_amount = parseFloat(amount) / parseFloat(val);
            }
            else
            {
                total_amount = parseFloat(amount) * parseFloat(val);
            }
            if(total_amount >= 0)
            {
                $("#eq_calculated_amount_"+name).css('color','green');
            }
            if(total_amount < 0)
            {
                $("#eq_calculated_amount_"+name).css('color','red');
            }
            total_amount = total_amount.toFixed(2);
            $("#eq_calculated_amount_"+name).attr('eq-elem-amount',total_amount);
            total_amount = numberFormat(total_amount);
            // $("#eq_calculated_amount_"+name).html(total_amount);
            params_array[name] = amount;
            params_array_converted[name] = total_amount;
            params_array_rate[name] = val;
            params_array_formula[name] = type;
        }
    });

    console.log(params_array);
    console.log(params_array_converted);
    console.log(params_array_rate);
    console.log(params_array_formula);

    $('.balance_sheet_amounts').val(params_array);
    $('.balance_sheet_amounts_converted').val(params_array_converted);
    $('.balance_sheet_rates').val(params_array_converted);
    $('.balance_sheet_formula').val(params_array_formula);
}

$(document).on('click','.currency-balance-save-profit',function()
{
    Swal.fire({
        title: 'Are you sure',
        text: '',
        icon: "warning",
        showCancelButton: true,
        confirmButtonText: 'Yes'
    }).then(function(result) {
        if (result.value) {
           save_daily_profit_loss();
        }
    });
});

function save_daily_profit_loss()
{
    params_array = {};
    params_array_converted = {};
    params_array_rate = {};
    params_array_formula = {}
    
    $(".eq_amount_cal").each(function(e)
    {
        val = $(this).val();
        name = $(this).attr('name');
        $(".eq_check_amount_"+name).val(val);
        type = $('input[name=eq_cal_type_'+name+']:checked').val();
        amount = $(".eq_amount_cal_"+name).attr("eq-elem-amount");
        $(".td_amount_"+name).html(val+" ("+type+")");
        if($.trim(val).length == 0)
        {
            $("#eq_calculated_amount_"+name).html('');
            $("#eq_amount_cal_"+name).attr('eq-elem-amount','0');
            $("#eq_calculated_amount_"+name).attr('eq-elem-amount','0');
            grandTotalSumEquity();
        }
        else
        {
            if(type == 'divide')
            {
                total_amount = parseFloat(amount) / parseFloat(val);
            }
            else
            {
                total_amount = parseFloat(amount) * parseFloat(val);
            }
            if(total_amount >= 0)
            {
                $("#eq_calculated_amount_"+name).css('color','green');
            }
            if(total_amount < 0)
            {
                $("#eq_calculated_amount_"+name).css('color','red');
            }
            total_amount = total_amount.toFixed(2);
            $("#eq_calculated_amount_"+name).attr('eq-elem-amount',total_amount);
            total_amount = numberFormat(total_amount);
            // $("#eq_calculated_amount_"+name).html(total_amount);
            params_array[name] = amount;
            params_array_converted[name] = total_amount;
            params_array_rate[name] = val;
            params_array_formula[name] = type;
        }
    });

    $.ajax(
    {
        url: app_url()+'/settings/save_daily_profit_loss?params_array='+JSON.stringify(params_array)+'&params_array_converted='+JSON.stringify(params_array_converted)+'&params_array_rate='+JSON.stringify(params_array_rate)+'&params_array_formula='+JSON.stringify(params_array_formula),
        success: function(data)
        {
            response = JSON.parse(data);
            toastr.options = { closeButton: true, progressBar: true, showMethod: 'slideDown', timeOut: 5000 };
            toastr.success(response.message, 'Success');
        }
    });
}




</script>


