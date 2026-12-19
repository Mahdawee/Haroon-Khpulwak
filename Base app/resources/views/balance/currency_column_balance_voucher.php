<style type="text/css">
    #kt_header{display: none;}
    #kt_wrapper{width: 100%; margin: 0 auto; padding: 0; background: #fff; }
    #kt_aside{display: none !important;}
    #kt_header_mobile{display: none !important;}
    #kt_footer{display: none !important;}
    #kt_scrolltop{display: none;}
    th,td{text-align: center;}
    th{padding-top: 0.4rem !important; padding-bottom: 0.4rem !important;}
    td{padding-top: 0.2rem !important; padding-bottom: 0.2rem !important;}
    @media print { 
        ::-webkit-scrollbar { display: none; }
        th{font-size: 22px !important; padding-top: 0.4rem !important; padding-bottom: 0.4rem !important;}
        td{font-size: 19px !important; padding-top: 0.2rem !important; padding-bottom: 0.2rem !important;}
        a{text-decoration: none !important;}
    }
    
</style>
<span class="display-none" id="total-debit-span"><?= _lang($__language,'general_balance_sheet__thead_total_debits_text'); ?></span>
<span class="display-none" id="total-credit-span"><?= _lang($__language,'general_balance_sheet__thead_total_credits_text'); ?></span>
<span class="display-none" id="total-profit-loss-span"><?= _lang($__language,'general_balance_sheet__thead_total_profit_loss_text'); ?></span>
<div class="row" style="margin: 0; margin-top: 6px;">
    <div class="col-md-12 text-center" style="text-align: center;">
        <img style="width: 100%;" src="<?php echo get_branch_voucher(); ?>" alt="banner" />
    </div>
</div>
<h1 class="text-center" style="margin-bottom: 0;"><strong><?= _lang($__language,'general_balance_sheet__title'); ?></strong></h1>
<textarea class="form-control" style="border-color: #f3f3f3 !important;" placeholder="<?= _lang($__language,'general_balance_sheet__voucher_write_note_placeholder'); ?>:"></textarea>


<table class="table table-bordered statement_table table-wrapper" border="1">
    <thead>
        <tr>
            <th style="background: #1a1a27 !important; color: #fff !important;"><?= _lang($__language,'general_balance_sheet__thead_serail_number'); ?></th>
            <th style="background: #1a1a27 !important; color: #fff !important;"><?= _lang($__language,'general_balance_sheet__thead_account'); ?></th>
            <?php $count = 0; foreach($currencies as $currency){?>
                <th style="background: #1a1a27 !important; color: #fff !important;"><?= $currency['name']; ?></th>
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
                    // if($is_filter == 'yes'){}
                    if($is_filter == 'yes'){if(array_sum($balance_tr[$sr]) == 0){continue;}}
                    if(array_sum($balance_tr[$sr]) == 0){continue;}
                    $tr_id = 'currency_column_balance_customer_tr_'.$branch_customer['uid'];
        ?>
            <tr id="<?= $tr_id; ?>" <?php if (in_array($tr_id, $balance_hidden_uids)){ echo 'style="display: none;"'; } ?>>
                <td><?php if (!in_array($tr_id, $balance_hidden_uids)){ echo $sr++; } ?></td>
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
                                echo number_format((float)$balance_td, 0);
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
                        <?php echo number_format((float)$total_balance_amount_row, 0); ?>
                    </span>
                </td>
            <?php } ?>
        </tr>






        <?php if($filter_amount == 'all'){?>
            <!-- Negative Balance tr -->
            <tr id="currency_column_balance_negative_balance_tr" <?php if (in_array("currency_column_balance_negative_balance_tr", $balance_hidden_uids)){ echo 'style="display: none;"'; } ?>>
                <td><?php if (!in_array("currency_column_balance_negative_balance_tr", $balance_hidden_uids)){ echo $sr++; } ?></td>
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
                                echo number_format((float)$negative, 0);
                            ?>
                        </span>
                    </td>
                <?php } ?>
            </tr>

            <!-- Positive Balance tr -->
            <tr id="currency_column_balance_positive_balance_tr" <?php if (in_array("currency_column_balance_positive_balance_tr", $balance_hidden_uids)){ echo 'style="display: none;"'; } ?>>
                <td><?php if (!in_array("currency_column_balance_positive_balance_tr", $balance_hidden_uids)){ echo $sr++; } ?></td>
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
                                echo number_format((float)$positive, 0);
                            ?>
                        </span>
                    </td>
                <?php } ?>
            </tr>

            <!-- Pending Reference Tr -->
            <tr id="currency_column_balance_pending_ref_balance_tr" <?php if (in_array("currency_column_balance_pending_ref_balance_tr", $balance_hidden_uids)){ echo 'style="display: none;"'; } ?>>
                <td><?php if (!in_array("currency_column_balance_pending_ref_balance_tr", $balance_hidden_uids)){ echo $sr++; } ?></td>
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
                            <?php echo number_format((float)$hawala, 0); ?>
                        </span>
                    </td>
                <?php } ?>
            </tr>

            <!-- Positive Balance + pending ref Balance tr -->
            <tr id="currency_column_balance_pending_ref_positive_balance_tr" <?php if (in_array("currency_column_balance_pending_ref_positive_balance_tr", $balance_hidden_uids)){ echo 'style="display: none;"'; } ?>>
                <td><?php if (!in_array("currency_column_balance_pending_ref_positive_balance_tr", $balance_hidden_uids)){ echo $sr++; } ?></td>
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
                            <?= number_format((float)$total_postive_hwala_amount, 0); ?>
                        </span>
                    </td>
                <?php } ?>
            </tr>

            <!-- Safe balance Tr -->
            <tr id="currency_column_balance_safe_balance_tr" <?php if (in_array("currency_column_balance_safe_balance_tr", $balance_hidden_uids)){ echo 'style="display: none;"'; } ?>>
                <td><?php if (!in_array("currency_column_balance_safe_balance_tr", $balance_hidden_uids)){ echo $sr++; } ?></td>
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
                                echo number_format((float)$safe, 0);
                            ?>
                        </span>
                    </td>
                <?php } ?>
            </tr>


            <!-- safe balance Tr - Customer balance -->
            <tr id="safe_total_minus_currency_column_balance_company_balance_tr" <?php if (in_array("safe_total_minus_currency_column_balance_company_balance_tr", $balance_hidden_uids)){ echo 'style="display: none;"'; } ?>>
                <td><?php if (!in_array("safe_total_minus_currency_column_balance_company_balance_tr", $balance_hidden_uids)){ echo $sr++; } ?></td>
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
                
                <td colspan="2" style="font-weight: 600; font-size: 17px"><?= _lang($__language,'general_balance_sheet__thead_equity_balance_usd'); ?></td>
                <?php foreach($currencies as $currency){ ?>
                    <td class="eq_totals_dolars_td" style="font-weight: 600; font-size: 20px" id="eq_calculated_amount_<?php echo $currency['uid'];?>"></td>
                <?php } ?>
            </tr>

            <tr id="eq_currency_column_balance_calculation_result_2_tr" <?php if (in_array("eq_currency_column_balance_calculation_result_2_tr", $balance_hidden_uids)){ echo 'style="display: none;"'; } ?>>
                
                <td colspan="2" style="font-weight: 600; font-size: 17px"><?= _lang($__language,'general_balance_sheet__thead_equity_net_balance_usd'); ?></td>
                <td colspan="<?php echo $count; ?>" style="font-weight: 600; font-size: 17px" class="eq_grand_totals_elem"></td>
            </tr>




            <!-- Customer balance - safe balance Tr -->
            <tr id="currency_column_balance_company_balance_tr" <?php if (in_array("currency_column_balance_company_balance_tr", $balance_hidden_uids)){ echo 'style="display: none;"'; } ?>>
                <td><?php if (!in_array("currency_column_balance_company_balance_tr", $balance_hidden_uids)){ echo $sr++; } ?></td>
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
                            <?= number_format((float)$company_balance, 0); ?>
                        </span>
                    </td>
                <?php } ?>
            </tr>

            <tr id="currency_column_balance_calculation_tr" <?php if (in_array("currency_column_balance_calculation_tr", $balance_hidden_uids)){ echo 'style="display: none;"'; } ?>>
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
                <td colspan="2" style="font-weight: 600; font-size: 17px"><?= _lang($__language,'general_balance_sheet__thead_company_balance_usd'); ?></td>
                <?php foreach($currencies as $currency){ ?>
                    <td class="totals_dolars_td" style="font-weight: 600; font-size: 20px" id="calculated_amount_<?php echo $currency['uid'];?>"></td>
                <?php } ?>
            </tr>

            <tr id="currency_column_balance_calculation_result_2_tr" <?php if (in_array("currency_column_balance_calculation_result_2_tr", $balance_hidden_uids)){ echo 'style="display: none;"'; } ?>>
                <td colspan="2" style="font-weight: 600; font-size: 17px"><?= _lang($__language,'general_balance_sheet__thead_company_net_balance_usd'); ?></td>
                <td colspan="<?php echo $count; ?>" style="font-weight: 600; font-size: 17px" class="grand_totals_elem"></td>
            </tr>
        <?php } ?>
    </tbody>
</table>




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
            }
        });
    }
</script>