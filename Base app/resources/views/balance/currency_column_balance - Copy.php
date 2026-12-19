<style type="text/css">
    .table-wrapper{
      overflow-y: scroll;
      height: 500px;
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
</style>

<!-- Exportable Table -->
<div>
    <a href="<?php echo url('/balance/voucher').'?'.http_build_query($request_data); ?>" targer="_blank" class="btn btn-info"><i class="zmdi zmdi-print"></i></a>

    <a href="<?php echo url('/balance/currency_column_balance_hidden'); ?>" targer="_blank" class="btn btn-warning"><i style="margin: 0px 10px;" class="zmdi zmdi-eye"></i><span style="font-size: 14px;">Hidden Rows</span></a>
</div>
<div class="row clearfix" id="currency_column_print" style="background: #fff;">
    <div class="col-lg-12">
        <div class="card">
            <div class="header">
                <h2><strong>د شرکت عمومي بیلانس شیټ</strong></h2>
                <form action="<?php echo url('/balance/currency_column_balance'); ?>">
                    <div class="row">
                        <?php foreach($currencies as $currency){?>
                            <div class="col-md-2 custom-col">
                                <div class="form-group">
                                    <label><?= $currency['name']." +"; ?></label>
                                    <input type="text" class="form-control" name="<?php echo $currency['uid'].'_positive'; ?>" placeholder="positive" value="<?php if(isset($positive_filter_amounts[$currency['uid']])){ echo $positive_filter_amounts[$currency['uid']]; }?>">
                                </div>
                            </div>
                        <?php } ?>
                    </div>

                    <div class="row">
                        <?php foreach($currencies as $currency){?>
                            <div class="col-md-2 custom-col">
                                <div class="form-group">
                                    <label><?= $currency['name']." -"; ?></label>
                                    <input type="text" class="form-control" name="<?php echo $currency['uid'].'_negative'; ?>" placeholder="negative" value="<?php if(isset($negative_filter_amounts[$currency['uid']])){ echo $negative_filter_amounts[$currency['uid']]; }?>">
                                </div>
                            </div>
                        <?php } ?>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group" style="margin: 0;">                             
                                <input style="width: 100%; margin: 0;" type="submit" class="btn btn-info filter_btn" value="Apply Filter">
                            </div>
                        </div>
                    </div>
                </form>
            </div>
                <div class="table-responsive table-wrapper">
                    <table class="table table-hover theme-color table-bordered statement_table" border="1">
                        <thead>
                            <tr>
                                <th width="5%">ضماره</th>
                                <th width="5%" style="z-index: 1;">Hide</th>
                                <th width="15%">اکاونټ/حساب</th>
                                <?php $count = 0; foreach($currencies as $currency){?>
                                    <th width="13%"><?= $currency['name']; ?></th>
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
                                foreach($pageDate['customer_balances'] as $customer){
                                    if(check_if_company($customer['customer']) == false){

                                        // CALCULATE TOTAL OF TR FOR HIDE AND SHOW PURPOSE
                                        foreach($currencies as $currency){
                                            if(isset($customer['balance'][$currency['uid']]['total']))
                                            {
                                                if(!array_key_exists($sr, $balance_tr))
                                                {
                                                    $balance_tr[$sr] = array();
                                                }
                                                if($customer['balance'][$currency['uid']]['total'] >= 0)
                                                {
                                                    if(isset($positive_filter_amounts[$currency['uid']]) AND !empty($positive_filter_amounts[$currency['uid']]))
                                                    {
                                                        if($customer['balance'][$currency['uid']]['total'] < $positive_filter_amounts[$currency['uid']]){ continue; }
                                                    }
                                                    
                                                }
                                                else
                                                {
                                                    if(isset($negative_filter_amounts[$currency['uid']]) AND !empty($negative_filter_amounts[$currency['uid']]))
                                                    {
                                                        if($customer['balance'][$currency['uid']]['total'] > $negative_filter_amounts[$currency['uid']]){ continue; }
                                                    }
                                                }
                                                $balance_tr[$sr][] = $customer['balance'][$currency['uid']]['total'];
                                            }
                                        }
                                        // CALCULATE TOTAL OF TR FOR HIDE AND SHOW PURPOSE

                                        // HIDE IF TR BALANCE IS 0
                                        if($is_filter == 'yes'){if(array_sum($balance_tr[$sr]) == 0){continue;}}
                                        $tr_id = 'currency_column_balance_customer_tr_'.$customer['customer'];
                            ?>
                                <tr id="<?= $tr_id; ?>" <?php if (in_array($tr_id, $balance_hidden_uids)){ echo 'style="display: none;"'; } ?>>
                                    <td><?php if (!in_array($tr_id, $balance_hidden_uids)){ echo $sr++; } ?></td>
                                    <td style="z-index: 0;">
                                        <a href="javascript:void(0);" data-id="<?= $tr_id; ?>" title="Hide" class="btn btn-warning bg-red btn-icon btn-icon-mini btn-round currency-column-balance-hide-tr-elm" style="margin: 0px;"><i style="font-size: 11px !important; position: relative; bottom: 1px;" class="zmdi zmdi-shuffle"></i></a>
                                    </td>
                                    <td><?= $customer['account']."(". $customer['firstname']." ".$customer['lastname'].")"; ?></td>
                                    <?php foreach($currencies as $currency){
                                        if(array_key_exists($currency['uid'], $customer['balance']))
                                        {
                                            if(isset($customer['balance'][$currency['uid']]['total']))
                                            {
                                                $balance_td = $customer['balance'][$currency['uid']]['total'];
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
                                            <a <?= text_color($balance_td); ?> href="<?php echo url('/customers/statement/').'/'.$customer['customer']; ?>?statement_currency=<?php echo $currency['uid']; ?>" target="_blank">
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
                            <tr id="currency_column_balance_total_balance_tr" <?php if (in_array("currency_column_balance_total_balance_tr", $balance_hidden_uids)){ echo 'style="display: none;"'; } ?>>
                                <td><?php if (!in_array("currency_column_balance_total_balance_tr", $balance_hidden_uids)){ echo $sr++; } ?></td>
                                <td>
                                    <a href="javascript:void(0);" data-id="currency_column_balance_total_balance_tr" title="Hide" class="btn btn-warning bg-red btn-icon btn-icon-mini btn-round currency-column-balance-hide-tr-elm" style="margin: 0px;"><i style="font-size: 11px !important; position: relative; bottom: 1px;" class="zmdi zmdi-shuffle"></i></a>
                                </td>
                                <td><strong>ټوټل بیلانس</strong></td>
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
                            <!-- Negative Balance tr -->
                            <tr id="currency_column_balance_negative_balance_tr" <?php if (in_array("currency_column_balance_negative_balance_tr", $balance_hidden_uids)){ echo 'style="display: none;"'; } ?>>
                                <td><?php if (!in_array("currency_column_balance_negative_balance_tr", $balance_hidden_uids)){ echo $sr++; } ?></td>
                                <td>
                                    <a href="javascript:void(0);" data-id="currency_column_balance_negative_balance_tr" title="Hide" class="btn btn-warning bg-red btn-icon btn-icon-mini btn-round currency-column-balance-hide-tr-elm" style="margin: 0px;"><i style="font-size: 11px !important; position: relative; bottom: 1px;" class="zmdi zmdi-shuffle"></i></a>
                                </td>
                                <td><strong>جمله زمت</strong></td>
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
                                <td>
                                    <a href="javascript:void(0);" data-id="currency_column_balance_positive_balance_tr" title="Hide" class="btn btn-warning bg-red btn-icon btn-icon-mini btn-round currency-column-balance-hide-tr-elm" style="margin: 0px;"><i style="font-size: 11px !important; position: relative; bottom: 1px;" class="zmdi zmdi-shuffle"></i></a>
                                </td>
                                <td><strong>جمله طلب</strong></td>
                                <?php foreach($currencies as $currency){?>
                                    <td style="color: green; font-size: 15px; font-weight: 900;">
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
                                <td>
                                    <a href="javascript:void(0);" data-id="currency_column_balance_pending_ref_balance_tr" title="Hide" class="btn btn-warning bg-red btn-icon btn-icon-mini btn-round currency-column-balance-hide-tr-elm" style="margin: 0px;"><i style="font-size: 11px !important; position: relative; bottom: 1px;" class="zmdi zmdi-shuffle"></i></a>
                                </td>
                                <td><strong>نا اجراء حوالې</strong></td>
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
                                <td>
                                    <a href="javascript:void(0);" data-id="currency_column_balance_pending_ref_positive_balance_tr" title="Hide" class="btn btn-warning bg-red btn-icon btn-icon-mini btn-round currency-column-balance-hide-tr-elm" style="margin: 0px;"><i style="font-size: 11px !important; position: relative; bottom: 1px;" class="zmdi zmdi-shuffle"></i></a>
                                </td>
                                <td><strong>طلب + نا اجراء حوالې</strong></td>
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
                                <td>
                                    <a href="javascript:void(0);" data-id="currency_column_balance_safe_balance_tr" title="Hide" class="btn btn-warning bg-red btn-icon btn-icon-mini btn-round currency-column-balance-hide-tr-elm" style="margin: 0px;"><i style="font-size: 11px !important; position: relative; bottom: 1px;" class="zmdi zmdi-shuffle"></i></a>
                                </td>
                                <td><strong>د دخل نقد حساب</strong></td>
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

                                    $safe = $safe + $hawala;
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

                            <!-- Customer balance - safe balance Tr -->
                            <tr id="currency_column_balance_company_balance_tr" <?php if (in_array("currency_column_balance_company_balance_tr", $balance_hidden_uids)){ echo 'style="display: none;"'; } ?>>
                                <td><?php if (!in_array("currency_column_balance_company_balance_tr", $balance_hidden_uids)){ echo $sr++; } ?></td>
                                <td>
                                    <a href="javascript:void(0);" data-id="currency_column_balance_company_balance_tr" title="Hide" class="btn btn-warning bg-red btn-icon btn-icon-mini btn-round currency-column-balance-hide-tr-elm" style="margin: 0px;"><i style="font-size: 11px !important; position: relative; bottom: 1px;" class="zmdi zmdi-shuffle"></i></a>
                                </td>
                                <td><strong>د شرکت بیلانس</strong></td>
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

                            <tr>
                                <td colspan="3" style="font-weight: 600; font-size: 17px">ټوله بیلانس تبادله و ډالر ته</td>
                                <?php foreach($currencies as $currency){ ?>
                                    <td>
                                        <div>
                                            <div class="radio balance_radio">
                                                <input type="radio" name="cal_type_<?php echo $currency['uid'];?>" id="balance_formula_multiply_<?php echo $currency['uid']; ?>" cur-data="<?php echo $currency['uid'];?>" class="tra_type" value="multiply" checked="">
                                                <label style="font-size: 16px; font-weight: 900;" for="balance_formula_multiply_<?php echo $currency['uid']; ?>">(*)</label>
                                            </div>
                                            <div class="radio balance_radio">
                                                <input type="radio" name="cal_type_<?php echo $currency['uid'];?>" id="balance_formula_divide_<?php echo $currency['uid']; ?>" cur-data="<?php echo $currency['uid'];?>" class="tra_type" value="divide">
                                                <label style="font-size: 16px; font-weight: 900;" for="balance_formula_divide_<?php echo $currency['uid']; ?>">(/)</label>
                                            </div>
                                        </div>
                                        <input type="text" name="<?php echo $currency['uid']?>" class="form-control amount_cal">
                                        <input type="hidden" class="check_amount_<?php echo $currency['uid'];?>">
                                    </td>
                                <?php } ?>
                            </tr>

                            <tr>
                                <td colspan="3" style="font-weight: 600; font-size: 17px">د شرکت بیلانس په ډالر</td>
                                <?php foreach($currencies as $currency){ ?>
                                    <td class="totals_dolars_td" style="font-weight: 600; font-size: 20px" id="calculated_amount_<?php echo $currency['uid'];?>"></td>
                                <?php } ?>
                            </tr>

                            <tr>
                                <td colspan="3" style="font-weight: 600; font-size: 17px">د شرکت عمومي بیلانس په ډالر</td>
                                <td colspan="<?php echo $count; ?>" style="font-weight: 600; font-size: 17px" class="grand_totals_elem"></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>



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