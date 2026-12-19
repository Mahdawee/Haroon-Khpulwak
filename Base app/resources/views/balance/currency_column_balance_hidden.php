<style type="text/css">
    .table-wrapper{
      overflow-y: scroll;
      height: 470px;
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
                            <a href="javascript:void(0);" class="btn btn-dark show-all-hidden-rows-elm"><i style="margin: 0px 10px;" class="flaticon-eye"></i><span style="font-size: 14px;"><?= _lang($__language,'general_balance_sheet__filter_button_show_all'); ?></span></a>
                            <h2 class="text-center"><strong><?= _lang($__language,'general_balance_sheet__title'); ?></strong></h2>

                            <div class="table-responsive table-wrapper">
                                <table class="table table-bordered statement_table" border="1">
                                    <thead>
                                        <tr>
                                            <th width="5%" class="bg-dark" style="color: #fff;"><?= _lang($__language,'general_balance_sheet__thead_serail_number'); ?></th>
                                            <th width="5%" class="bg-dark" style="z-index: 0; color: #fff;"><?= _lang($__language,'general_balance_sheet__thead_hide'); ?></th>
                                            <th width="15%" class="bg-dark" style="color: #fff;"><?= _lang($__language,'general_balance_sheet__thead_account'); ?></th>
                                            <?php $count = 0; foreach($currencies as $currency){?>
                                                <th width="13%" class="bg-dark" style="color: #fff;"><?= $currency['name']; ?></th>
                                            <?php $count++;} ?>
                                        </tr>
                                    </thead>
                                    <tbody id="currency-column-hidden-tbody">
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
                                                if(check_if_company($branch_customer['uid']) == false AND $branch_customer['built_in'] == 'no'){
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
                                                            $balance_tr[$sr][] = '';
                                                        }
                                                    }
                                                    // CALCULATE TOTAL OF TR FOR HIDE AND SHOW PURPOSE
                                                    // HIDE IF TR BALANCE IS 0
                                                    if($is_filter == 'yes'){if(array_sum($balance_tr[$sr]) == 0){continue;}}
                                                    $tr_id = 'currency_column_balance_customer_tr_'.$branch_customer['uid'];
                                        ?>
                                            <tr id="<?= $tr_id; ?>" <?php if (!in_array($tr_id, $balance_hidden_uids)){ echo 'style="display: none;"'; } ?>>
                                                <td><?php if (in_array($tr_id, $balance_hidden_uids)){ echo $sr++; } ?></td>
                                                <td style="z-index: 0;" class="table-action-td">
                                                    <?php if (in_array($tr_id, $balance_hidden_uids)){ ?>
                                                        <a href="javascript:void(0);" data-id="<?= $tr_id; ?>" title="Show" class="btn btn-icon btn-sm btn-bg-light btn-icon-info btn-hover-info currency-column-balance-show-tr-elm" style="margin: 0px;"><i style="font-size: 11px !important; position: relative; bottom: 1px;" class="flaticon2-check-mark"></i></a>
                                                    <?php }else{ ?>
                                                        <a href="javascript:void(0);" data-id="<?= $tr_id; ?>" title="Hide" class="btn btn-icon btn-sm btn-bg-light btn-icon-warning btn-hover-warning" style="margin: 0px;"><i class="flaticon2-cross"></i></a>
                                                    <?php } ?>
                                                    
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
                                                                
                                                            }
                                                            else
                                                            {
                                                                if(isset($negative_filter_amounts[$currency['uid']]) AND !empty($negative_filter_amounts[$currency['uid']]))
                                                                {
                                                                    if($balance_td > $negative_filter_amounts[$currency['uid']]){ continue; }
                                                                }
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
                                        <tr id="currency_column_balance_total_balance_tr" <?php if (!in_array('currency_column_balance_total_balance_tr', $balance_hidden_uids)){ echo 'style="display: none;"'; } ?>>
                                            <td><?php if (in_array('currency_column_balance_total_balance_tr', $balance_hidden_uids)){ echo  $sr++; } ?></td>
                                            <td style="z-index: 0;" class="table-action-td">
                                                <?php if (in_array('currency_column_balance_total_balance_tr', $balance_hidden_uids)){ ?>
                                                    <a href="javascript:void(0);" data-id="currency_column_balance_total_balance_tr" title="Show" class="btn btn-icon btn-sm btn-bg-light btn-icon-info btn-hover-info currency-column-balance-show-tr-elm" style="margin: 0px;"><i style="font-size: 11px !important; position: relative; bottom: 1px;" class="flaticon2-check-mark"></i></a>
                                                <?php }else{ ?>
                                                    <a href="javascript:void(0);" data-id="<?= $tr_id; ?>" title="Hide" class="btn btn-icon btn-sm btn-bg-light btn-icon-warning btn-hover-warning" style="margin: 0px;"><i class="flaticon2-cross"></i></a>
                                                <?php } ?>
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
                                                        <?php echo $currency['symbol']." ".number_format((float)$total_balance_amount_row, 2); ?>
                                                    </span>
                                                </td>
                                            <?php } ?>
                                        </tr>
                                        <!-- Negative Balance tr -->
                                        <tr id="currency_column_balance_negative_balance_tr" <?php if (!in_array("currency_column_balance_negative_balance_tr", $balance_hidden_uids)){ echo 'style="display: none;"'; } ?>>
                                            <td><?php if (in_array('currency_column_balance_negative_balance_tr', $balance_hidden_uids)){ echo  $sr++; } ?></td>
                                            <td style="z-index: 0;" class="table-action-td">
                                                <?php if (in_array('currency_column_balance_negative_balance_tr', $balance_hidden_uids)){ ?>
                                                    <a href="javascript:void(0);" data-id="currency_column_balance_negative_balance_tr" title="Show" class="btn btn-icon btn-sm btn-bg-light btn-icon-info btn-hover-info currency-column-balance-show-tr-elm" style="margin: 0px;"><i style="font-size: 11px !important; position: relative; bottom: 1px;" class="flaticon2-check-mark"></i></a>
                                                <?php }else{ ?>
                                                    <a href="javascript:void(0);" data-id="<?= $tr_id; ?>" title="Hide" class="btn btn-icon btn-sm btn-bg-light btn-icon-warning btn-hover-warning" style="margin: 0px;"><i class="flaticon2-cross"></i></a>
                                                <?php } ?>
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
                                                            echo $currency['symbol']." ".number_format((float)$negative, 2);
                                                        ?>
                                                    </span>
                                                </td>
                                            <?php } ?>
                                        </tr>

                                        <!-- Positive Balance tr -->
                                        <tr id="currency_column_balance_positive_balance_tr" <?php if (!in_array('currency_column_balance_positive_balance_tr', $balance_hidden_uids)){ echo 'style="display: none;"'; } ?>>
                                            <td><?php if (in_array('currency_column_balance_positive_balance_tr', $balance_hidden_uids)){ echo  $sr++; } ?></td>
                                            <td style="z-index: 0;" class="table-action-td">
                                                <?php if (in_array('currency_column_balance_positive_balance_tr', $balance_hidden_uids)){ ?>
                                                    <a href="javascript:void(0);" data-id="currency_column_balance_positive_balance_tr" title="Show" class="btn btn-icon btn-sm btn-bg-light btn-icon-info btn-hover-info currency-column-balance-show-tr-elm" style="margin: 0px;"><i style="font-size: 11px !important; position: relative; bottom: 1px;" class="flaticon2-check-mark"></i></a>
                                                <?php }else{ ?>
                                                    <a href="javascript:void(0);" data-id="<?= $tr_id; ?>" title="Hide" class="btn btn-icon btn-sm btn-bg-light btn-icon-warning btn-hover-warning" style="margin: 0px;"><i class="flaticon2-cross"></i></a>
                                                <?php } ?>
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
                                                            echo $currency['symbol']." ".number_format((float)$positive, 2);
                                                        ?>
                                                    </span>
                                                </td>
                                            <?php } ?>
                                        </tr>

                                        <!-- Pending Reference Tr -->
                                        <tr id="currency_column_balance_pending_ref_balance_tr" <?php if (!in_array('currency_column_balance_pending_ref_balance_tr', $balance_hidden_uids)){ echo 'style="display: none;"'; } ?>>
                                            <td><?php if (in_array('currency_column_balance_pending_ref_balance_tr', $balance_hidden_uids)){ echo  $sr++; } ?></td>
                                            
                                            <td style="z-index: 0;" class="table-action-td">
                                                <?php if (in_array('currency_column_balance_pending_ref_balance_tr', $balance_hidden_uids)){ ?>
                                                    <a href="javascript:void(0);" data-id="currency_column_balance_pending_ref_balance_tr" title="Show" class="btn btn-icon btn-sm btn-bg-light btn-icon-info btn-hover-info currency-column-balance-show-tr-elm" style="margin: 0px;"><i style="font-size: 11px !important; position: relative; bottom: 1px;" class="flaticon2-check-mark"></i></a>
                                                <?php }else{ ?>
                                                    <a href="javascript:void(0);" data-id="<?= $tr_id; ?>" title="Hide" class="btn btn-icon btn-sm btn-bg-light btn-icon-warning btn-hover-warning" style="margin: 0px;"><i class="flaticon2-cross"></i></a>
                                                <?php } ?>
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
                                                        <?php echo $currency['symbol']." ".number_format((float)$hawala, 2); ?>
                                                    </span>
                                                </td>
                                            <?php } ?>
                                        </tr>

                                        <!-- Positive Balance + pending ref Balance tr -->
                                        <tr id="currency_column_balance_pending_ref_positive_balance_tr" <?php if (!in_array('currency_column_balance_pending_ref_positive_balance_tr', $balance_hidden_uids)){ echo 'style="display: none;"'; } ?>>
                                            <td><?php if (in_array('currency_column_balance_pending_ref_positive_balance_tr', $balance_hidden_uids)){ echo  $sr++; } ?></td>
                                            <td style="z-index: 0;" class="table-action-td">
                                                <?php if (in_array('currency_column_balance_pending_ref_positive_balance_tr', $balance_hidden_uids)){ ?>
                                                    <a href="javascript:void(0);" data-id="currency_column_balance_pending_ref_positive_balance_tr" title="Show" class="btn btn-icon btn-sm btn-bg-light btn-icon-info btn-hover-info currency-column-balance-show-tr-elm" style="margin: 0px;"><i style="font-size: 11px !important; position: relative; bottom: 1px;" class="flaticon2-check-mark"></i></a>
                                                <?php }else{ ?>
                                                    <a href="javascript:void(0);" data-id="<?= $tr_id; ?>" title="Hide" class="btn btn-icon btn-sm btn-bg-light btn-icon-warning btn-hover-warning" style="margin: 0px;"><i class="flaticon2-cross"></i></a>
                                                <?php } ?>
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
                                                        <?= $currency['symbol']." ".number_format((float)$total_postive_hwala_amount, 2); ?>
                                                    </span>
                                                </td>
                                            <?php } ?>
                                        </tr>

                                        <!-- Safe balance Tr -->
                                        <tr id="currency_column_balance_safe_balance_tr" <?php if (!in_array('currency_column_balance_safe_balance_tr', $balance_hidden_uids)){ echo 'style="display: none;"'; } ?>>
                                            <td><?php if (in_array('currency_column_balance_safe_balance_tr', $balance_hidden_uids)){ echo  $sr++; } ?></td>
                                            
                                            <td style="z-index: 0;" class="table-action-td">
                                                <?php if (in_array('currency_column_balance_safe_balance_tr', $balance_hidden_uids)){ ?>
                                                    <a href="javascript:void(0);" data-id="currency_column_balance_safe_balance_tr" title="Show" class="btn btn-icon btn-sm btn-bg-light btn-icon-info btn-hover-info currency-column-balance-show-tr-elm" style="margin: 0px;"><i style="font-size: 11px !important; position: relative; bottom: 1px;" class="flaticon2-check-mark"></i></a>
                                                <?php }else{ ?>
                                                    <a href="javascript:void(0);" data-id="<?= $tr_id; ?>" title="Hide" class="btn btn-icon btn-sm btn-bg-light btn-icon-warning btn-hover-warning" style="margin: 0px;"><i class="flaticon2-cross"></i></a>
                                                <?php } ?>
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
                                                            echo $currency['symbol']." ".number_format((float)$safe, 2);
                                                        ?>
                                                    </span>
                                                </td>
                                            <?php } ?>
                                        </tr>


                                        <!-- safe balance Tr - Customer balance -->
                                        <tr id="safe_total_minus_currency_column_balance_company_balance_tr" <?php if (!in_array("safe_total_minus_currency_column_balance_company_balance_tr", $balance_hidden_uids)){ echo 'style="display: none;"'; } ?>>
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


                                        <tr id="eq_currency_column_balance_calculation_tr" <?php if (!in_array("eq_currency_column_balance_calculation_tr", $balance_hidden_uids)){ echo 'style="display: none;"'; } ?>>
                                            <td class="table-action-td">
                                                <a href="javascript:void(0);" data-id="eq_currency_column_balance_calculation_tr" title="Hide" class="btn btn-icon btn-sm btn-bg-light btn-icon-warning btn-hover-warning currency-column-balance-hide-tr-elm" style="margin: 0px;"><i class="flaticon2-cross"></i></a>
                                            </td>
                                            <td colspan="2" style="font-weight: 600; font-size: 17px"><?= _lang($__language,'general_balance_sheet__thead_exchange_equity_balance'); ?></td>
                                            <?php foreach($currencies as $currency){ ?>
                                                <td>
                                                    <div>
                                                        <div class="radio-inline">
                                                            <label class="radio radio-dark">
                                                            <input type="radio" name="eq_cal_type_<?php echo $currency['uid'];?>" id="eq_balance_formula_multiply_<?php echo $currency['uid']; ?>" cur-data="<?php echo $currency['uid'];?>" class="eq_tra_type" value="multiply" checked="">
                                                            <span></span>(<?= _lang($__language,'general_balance_sheet__thead_exchange_multiple_sign'); ?>)</label>
                                                            <label class="radio radio-dark">
                                                            <input type="radio" name="eq_cal_type_<?php echo $currency['uid'];?>" id="eq_balance_formula_divide_<?php echo $currency['uid']; ?>" cur-data="<?php echo $currency['uid'];?>" class="eq_tra_type" value="divide">
                                                            <span></span>(<?= _lang($__language,'general_balance_sheet__thead_exchange_divide_sign'); ?>)</label>
                                                        </div>
                                                    </div>
                                                    <input type="text" name="<?php echo $currency['uid']?>" class="form-control eq_amount_cal">
                                                    <input type="hidden" class="eq_check_amount_<?php echo $currency['uid'];?>">
                                                </td>
                                            <?php } ?>
                                        </tr>

                                        <tr id="eq_currency_column_balance_calculation_result_1_tr" <?php if (!in_array("eq_currency_column_balance_calculation_result_1_tr", $balance_hidden_uids)){ echo 'style="display: none;"'; } ?>>
                                            <td class="table-action-td">
                                                <a href="javascript:void(0);" data-id="eq_currency_column_balance_calculation_result_1_tr" title="Hide" class="btn btn-icon btn-sm btn-bg-light btn-icon-warning btn-hover-warning currency-column-balance-hide-tr-elm" style="margin: 0px;"><i class="flaticon2-cross"></i></a>
                                            </td>
                                            <td colspan="2" style="font-weight: 600; font-size: 17px"><?= _lang($__language,'general_balance_sheet__thead_equity_balance_usd'); ?></td>
                                            <?php foreach($currencies as $currency){ ?>
                                                <td class="eq_totals_dolars_td" style="font-weight: 600; font-size: 20px" id="eq_calculated_amount_<?php echo $currency['uid'];?>"></td>
                                            <?php } ?>
                                        </tr>

                                        <tr id="eq_currency_column_balance_calculation_result_2_tr" <?php if (!in_array("eq_currency_column_balance_calculation_result_2_tr", $balance_hidden_uids)){ echo 'style="display: none;"'; } ?>>
                                            <td class="table-action-td">
                                                <a href="javascript:void(0);" data-id="eq_currency_column_balance_calculation_result_2_tr" title="Hide" class="btn btn-icon btn-sm btn-bg-light btn-icon-warning btn-hover-warning currency-column-balance-hide-tr-elm" style="margin: 0px;"><i class="flaticon2-cross"></i></a>
                                            </td>
                                            <td colspan="2" style="font-weight: 600; font-size: 17px"><?= _lang($__language,'general_balance_sheet__thead_equity_net_balance_usd'); ?></td>
                                            <td colspan="<?php echo $count; ?>" style="font-weight: 600; font-size: 17px" class="eq_grand_totals_elem"></td>
                                        </tr>

                                        <!-- Customer balance - safe balance Tr -->
                                        <tr id="currency_column_balance_company_balance_tr" <?php if (!in_array('currency_column_balance_company_balance_tr', $balance_hidden_uids)){ echo 'style="display: none;"'; } ?>>
                                            <td><?php if (in_array('currency_column_balance_company_balance_tr', $balance_hidden_uids)){ echo  $sr++; } ?></td>
                                            
                                            <td style="z-index: 0;" class="table-action-td">
                                                <?php if (in_array('currency_column_balance_company_balance_tr', $balance_hidden_uids)){ ?>
                                                    <a href="javascript:void(0);" data-id="currency_column_balance_company_balance_tr" title="Show" class="btn btn-icon btn-sm btn-bg-light btn-icon-info btn-hover-info currency-column-balance-show-tr-elm" style="margin: 0px;"><i style="font-size: 11px !important; position: relative; bottom: 1px;" class="flaticon2-check-mark"></i></a>
                                                <?php }else{ ?>
                                                    <a href="javascript:void(0);" data-id="<?= $tr_id; ?>" title="Hide" class="btn btn-icon btn-sm btn-bg-light btn-icon-warning btn-hover-warning" style="margin: 0px;"><i class="flaticon2-cross"></i></a>
                                                <?php } ?>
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
                                                        <?= $currency['symbol']." ".number_format((float)$company_balance, 2); ?>
                                                    </span>
                                                </td>
                                            <?php } ?>
                                        </tr>

                                        <tr id="currency_column_balance_calculation_tr" <?php if (!in_array("currency_column_balance_calculation_tr", $balance_hidden_uids)){ echo 'style="display: none;"'; } ?>>
                                            
                                            <td style="z-index: 0;" class="table-action-td">
                                                <?php if (in_array('currency_column_balance_calculation_tr', $balance_hidden_uids)){ ?>
                                                    <a href="javascript:void(0);" data-id="currency_column_balance_calculation_tr" title="Show" class="btn btn-icon btn-sm btn-bg-light btn-icon-info btn-hover-info currency-column-balance-show-tr-elm" style="margin: 0px;"><i style="font-size: 11px !important; position: relative; bottom: 1px;" class="flaticon2-check-mark"></i></a>
                                                <?php }else{ ?>
                                                    <a href="javascript:void(0);" data-id="<?= $tr_id; ?>" title="Hide" class="btn btn-icon btn-sm btn-bg-light btn-icon-warning btn-hover-warning" style="margin: 0px;"><i class="flaticon2-cross"></i></a>
                                                <?php } ?>
                                            </td>
                                            <td colspan="2" style="font-weight: 600; font-size: 17px"><?= _lang($__language,'general_balance_sheet__thead_exchange_company_balance'); ?></td>
                                            <?php foreach($currencies as $currency){ ?>
                                                <td>
                                                    <div>
                                                        <div class="radio balance_radio">
                                                            <input type="radio" name="cal_type_<?php echo $currency['uid'];?>" id="balance_formula_multiply_<?php echo $currency['uid']; ?>" cur-data="<?php echo $currency['uid'];?>" class="tra_type" value="multiply" checked="">
                                                            <label style="font-size: 16px; font-weight: 900;" for="balance_formula_multiply_<?php echo $currency['uid']; ?>">(<?= _lang($__language,'general_balance_sheet__thead_exchange_multiple_sign'); ?>)</label>
                                                        </div>
                                                        <div class="radio balance_radio">
                                                            <input type="radio" name="cal_type_<?php echo $currency['uid'];?>" id="balance_formula_divide_<?php echo $currency['uid']; ?>" cur-data="<?php echo $currency['uid'];?>" class="tra_type" value="divide">
                                                            <label style="font-size: 16px; font-weight: 900;" for="balance_formula_divide_<?php echo $currency['uid']; ?>">(<?= _lang($__language,'general_balance_sheet__thead_exchange_divide_sign'); ?>)</label>
                                                        </div>
                                                    </div>
                                                    <input type="text" name="<?php echo $currency['uid']?>" class="form-control amount_cal">
                                                    <input type="hidden" class="check_amount_<?php echo $currency['uid'];?>">
                                                </td>
                                            <?php } ?>
                                        </tr>

                                        <tr id="currency_column_balance_calculation_result_1_tr" <?php if (!in_array("currency_column_balance_calculation_result_1_tr", $balance_hidden_uids)){ echo 'style="display: none;"'; } ?>>
                                            
                                            <td style="z-index: 0;" class="table-action-td">
                                                <?php if (in_array('currency_column_balance_calculation_result_1_tr', $balance_hidden_uids)){ ?>
                                                    <a href="javascript:void(0);" data-id="currency_column_balance_calculation_result_1_tr" title="Show" class="btn btn-icon btn-sm btn-bg-light btn-icon-info btn-hover-info currency-column-balance-show-tr-elm" style="margin: 0px;"><i style="font-size: 11px !important; position: relative; bottom: 1px;" class="flaticon2-check-mark"></i></a>
                                                <?php }else{ ?>
                                                    <a href="javascript:void(0);" data-id="<?= $tr_id; ?>" title="Hide" class="btn btn-icon btn-sm btn-bg-light btn-icon-warning btn-hover-warning" style="margin: 0px;"><i class="flaticon2-cross"></i></a>
                                                <?php } ?>
                                            </td>
                                            <td colspan="2" style="font-weight: 600; font-size: 17px"><?= _lang($__language,'general_balance_sheet__thead_company_balance_usd'); ?></td>
                                            <?php foreach($currencies as $currency){ ?>
                                                <td class="totals_dolars_td" style="font-weight: 600; font-size: 20px" id="calculated_amount_<?php echo $currency['uid'];?>"></td>
                                            <?php } ?>
                                        </tr>

                                        <tr id="currency_column_balance_calculation_result_2_tr" <?php if (!in_array("currency_column_balance_calculation_result_2_tr", $balance_hidden_uids)){ echo 'style="display: none;"'; } ?>>
                                            
                                            <td style="z-index: 0;" class="table-action-td">
                                                <?php if (in_array('currency_column_balance_calculation_result_2_tr', $balance_hidden_uids)){ ?>
                                                    <a href="javascript:void(0);" data-id="currency_column_balance_calculation_result_2_tr" title="Show" class="btn btn-icon btn-sm btn-bg-light btn-icon-info btn-hover-info currency-column-balance-show-tr-elm" style="margin: 0px;"><i style="font-size: 11px !important; position: relative; bottom: 1px;" class="flaticon2-check-mark"></i></a>
                                                <?php }else{ ?>
                                                    <a href="javascript:void(0);" data-id="<?= $tr_id; ?>" title="Hide" class="btn btn-icon btn-sm btn-bg-light btn-icon-warning btn-hover-warning" style="margin: 0px;"><i class="flaticon2-cross"></i></a>
                                                <?php } ?>
                                            </td>
                                            <td colspan="2" style="font-weight: 600; font-size: 17px"><?= _lang($__language,'general_balance_sheet__thead_company_net_balance_usd'); ?></td>
                                            <td colspan="<?php echo $count; ?>" style="font-weight: 600; font-size: 17px" class="grand_totals_elem"></td>
                                        </tr>

                                    </tbody>
                                </table>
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