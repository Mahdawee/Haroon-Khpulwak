<style type="text/css">

    .header-fixed.subheader-fixed.subheader-enabled .wrapper {
        padding-top: 50px;
    }
    .card.card-custom > .card-body {
        padding: 0.5rem 1rem !important;
    }
    th{padding-top: 0.6rem !important; padding-bottom: 0.6rem !important; text-align: center;}
    td{padding-top: 0.4rem !important; padding-bottom: 0.4rem !important; text-align: center; font-weight: 900;}

    @media print { 
        ::-webkit-scrollbar { display: none; }
        #kt_header{display: none;}
        #kt_wrapper{width: 100%; margin: 0 auto; padding: 0; background: #fff; }
        #kt_aside{display: none !important;}
        #kt_header_mobile{display: none !important;}
        #kt_footer{display: none !important;}
        #kt_scrolltop{display: none;}
        h2{font-size: 30px !important;}
        th{font-size: 26px !important;}
        td{font-size: 16px !important;}
        a{text-decoration: none !important;}
        .print-btn{display: none !important;}
        .voucher_banner{display: block !important;}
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
                            <a class="btn btn-icon btn-sm btn-bg-light btn-icon-dark btn-hover-dark print-btn" href="javascript:void(0);" onclick="window.print();"><i class="flaticon2-print"></i></a>
                            <div class="row voucher_banner" style="display: none;">
                                <div class="col-md-12 text-center" style="text-align: center;">
                                    <img style="width: 100%;" src="<?php echo get_branch_voucher(); ?>" alt="banner" />
                                </div>
                            </div>
                            <h2 class="text-center"><strong><?= _lang($__language,'grand_balance_sheet__title'); ?></strong></h2>


                            <div class="table-responsive">
                                <table class="table table-bordered statement_table" border="1">
                                    <thead>
                                        <tr>
                                            <th style="background: #181c32 !important; color: #fff !important;" width="5%"><?= _lang($__language,'grand_balance_sheet__thead_serail_number'); ?></th>
                                            <th style="background: #181c32 !important; color: #fff !important;" width="15%"><?= _lang($__language,'grand_balance_sheet__thead_account'); ?></th>
                                            <?php $count = 0; foreach($currencies as $currency){?>
                                                <th style="background: #181c32 !important; color: #fff !important;" width="13%"><?= $currency['name']; ?></th>
                                            <?php $count++;} ?>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <!-- Customer Balances tr -->
                                        <?php 
                                            $sr = 1;
                                            $total_balance = array();
                                            $balance_td = 0;
                                            $positive_balance = array();
                                            $negative_balance = array();
                                            foreach($pageDate['customer_balances'] as $customer){
                                                // print_rr($customer);
                                                if(check_if_company($customer['customer']) == false){
                                        ?>
                                            <tr>
                                                <td><?= $sr++; ?></td>
                                                <td><?= $customer['account']."(". $customer['firstname']." ".$customer['lastname'].")"; ?></td>
                                                <?php foreach($currencies as $currency){
                                                    if(array_key_exists($currency['uid'], $customer['balance']))
                                                    {
                                                        $balance_td = $customer['balance'][$currency['uid']]['total'];
                                                    }
                                                    else
                                                    {
                                                        $balance_td = 0;
                                                    }
                                                ?>
                                                    <td>
                                                        <a <?= text_color($balance_td); ?> href="<?php echo url('/customers/statement/').'/'.$customer['customer']; ?>?statement_currency=<?php echo $currency['uid']; ?>" target="_blank">
                                                            <?= number_format((float)$balance_td, 2);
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
                                                        </a>
                                                    </td>
                                                <?php } ?>
                                            </tr>
                                        <?php } } ?>

                                        <!-- Balance Total Tr -->
                                        <tr>
                                            <td><?= $sr++; ?></td>
                                            <td><strong><?= _lang($__language,'grand_balance_sheet__thead_total_balance'); ?></strong></td>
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
                                                    <?php echo number_format((float)$total_balance_amount_row, 2); ?>
                                                </td>
                                            <?php } ?>
                                        </tr>
                                        <!-- Negative Balance tr -->
                                        <tr>
                                            <td><?= $sr++; ?></td>
                                            <td><strong><?= _lang($__language,'grand_balance_sheet__thead_total_debits'); ?></strong></td>
                                            <?php foreach($currencies as $currency){?>
                                                <td style="color: red; font-size: 15px; font-weight: 900;">
                                                    <?php
                                                        if(array_key_exists($currency['uid'], $negative_balance))
                                                        {
                                                            $negative = array_sum($negative_balance[$currency['uid']]);
                                                        }
                                                        else
                                                        {
                                                            $negative = 0;
                                                        }
                                                        echo number_format((float)$negative, 2);
                                                    ?>
                                                </td>
                                            <?php } ?>
                                        </tr>

                                        <!-- Positive Balance tr -->
                                        <tr>
                                            <td><?= $sr++; ?></td>
                                            <td><strong><?= _lang($__language,'grand_balance_sheet__thead_total_credits'); ?></strong></td>
                                            <?php foreach($currencies as $currency){?>
                                                <td style="color: <?= $font_styling['credit_text_color']; ?> !important; font-size: 15px; font-weight: 900;">
                                                    <?php
                                                        if(array_key_exists($currency['uid'], $positive_balance))
                                                        {
                                                            $positive = array_sum($positive_balance[$currency['uid']]);
                                                        }
                                                        else
                                                        {
                                                            $positive = 0;
                                                        }
                                                        echo number_format((float)$positive, 2);
                                                    ?>
                                                </td>
                                            <?php } ?>
                                        </tr>

                                        <!-- Pending Reference Tr -->
                                        <tr>
                                            <td><?= $sr++; ?></td>
                                            <td><strong><?= _lang($__language,'grand_balance_sheet__thead_pending_hawala'); ?></strong></td>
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
                                                    <?php echo number_format((float)$hawala, 2); ?>
                                                </td>
                                            <?php } ?>
                                        </tr>

                                        <!-- Positive Balance + pending ref Balance tr -->
                                        <tr>
                                            <td><?= $sr++; ?></td>
                                            <td><strong><?= _lang($__language,'grand_balance_sheet__thead_credits_pending_hawala'); ?></strong></td>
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
                                                    <?= number_format((float)$total_postive_hwala_amount, 2); ?>
                                                </td>
                                            <?php } ?>
                                        </tr>

                                        <!-- Safe balance Tr -->
                                        <tr>
                                            <td><?= $sr++; ?></td>
                                            <td><strong><?= _lang($__language,'grand_balance_sheet__thead_cash_in_hand'); ?></strong></td>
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
                                                    <?php 
                                                        echo number_format((float)$safe, 2);
                                                    ?>
                                                </td>
                                            <?php } ?>
                                        </tr>

                                        <!-- Customer balance - safe balance Tr -->
                                        <tr>
                                            <td><?= $sr++; ?></td>
                                            <td><strong><?= _lang($__language,'grand_balance_sheet__thead_company_balance'); ?></strong></td>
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
                                                    <?= number_format((float)$company_balance, 2); ?>
                                                </td>
                                            <?php } ?>
                                        </tr>

                                        <tr>
                                            <td colspan="2" style="font-weight: 900; font-size: 17px"><?= _lang($__language,'grand_balance_sheet__thead_exchange_company_balance'); ?></td>
                                            <?php foreach($currencies as $currency){ ?>
                                                <td>
                                                    <div>
                                                        <div class="radio-inline">
                                                            <label class="radio radio-dark">
                                                            <input type="radio" name="cal_type_<?php echo $currency['uid'];?>" id="balance_formula_multiply_<?php echo $currency['uid']; ?>" cur-data="<?php echo $currency['uid'];?>" class="tra_type" value="multiply" checked="">
                                                            <span></span>(<?= _lang($__language,'grand_balance_sheet__thead_exchange_multiple_sign'); ?>)</label>
                                                            <label class="radio radio-dark">
                                                            <input type="radio" name="cal_type_<?php echo $currency['uid'];?>" id="balance_formula_divide_<?php echo $currency['uid']; ?>" cur-data="<?php echo $currency['uid'];?>" class="tra_type" value="divide">
                                                            <span></span>(<?= _lang($__language,'grand_balance_sheet__thead_exchange_divide_sign'); ?>)</label>
                                                        </div>
                                                    </div>
                                                    <input type="text" name="<?php echo $currency['uid']?>" class="form-control amount_cal">
                                                    <input type="hidden" class="check_amount_<?php echo $currency['uid'];?>">
                                                </td>
                                            <?php } ?>
                                        </tr>

                                        <tr>
                                            <td colspan="2" style="font-weight: 900; font-size: 17px"><?= _lang($__language,'grand_balance_sheet__thead_company_balance_usd'); ?></td>
                                            <?php foreach($currencies as $currency){ ?>
                                                <td class="totals_dolars_td" style="font-weight: 900; font-size: 20px" id="calculated_amount_<?php echo $currency['uid'];?>"></td>
                                            <?php } ?>
                                        </tr>

                                        <tr>
                                            <td colspan="2" style="font-weight: 900; font-size: 17px"><?= _lang($__language,'grand_balance_sheet__thead_company_net_balance_usd'); ?></td>
                                            <td colspan="<?php echo $count; ?>" style="font-weight: 900; font-size: 17px" class="grand_totals_elem"></td>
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