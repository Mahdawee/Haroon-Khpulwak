<?php if(is_customer_user() === true){ ?>
    <?php
        $customer_uid = str_replace("USR","",Session::get('user_id'));
        $customer = fetch_table_where("customers","uid",$customer_uid,true);
        $name = $customer['firstname']." ".$customer['lastname'];
    ?>
    <div class="content d-flex flex-column flex-column-fluid" id="kt_content">
            <!--begin::Entry-->
        <div class="d-flex flex-column-fluid">
            <!--begin::Container-->
            <div class="container-fluid">
                <h5 style="background: #fff; padding: 30px;"><a href="<?= url('/customers/user/statement').'/'.$customer_uid; ?>">Welcome <?php echo $name;?>! Click here to view statement</a></h5>
            </div>
        </div>
    </div>
<?php }else{?>


    <style type="text/css">
        .header-fixed.subheader-fixed.subheader-enabled .wrapper {
            padding-top: 45px;
        }
        .dataTables_wrapper .dataTable th, .dataTables_wrapper .dataTable td{padding: 0.5rem 0.5rem !important;}
        /*.gutter-b{margin-bottom: 0px !important;}*/
        .card.card-custom.card-stretch.gutter-b {
             height: calc(100% - 0px); 
        }
        .b2p{border: 1px solid black !important; padding: 0.2rem 0.6rem !important;}
        .cb{color: black !important;}
        table th{font-weight: 500 !important; font-size: 14px !important;}
        table td{font-weight: 500 !important; font-size: 12px !important;}

        #kt_header{display: none;}
        #kt_wrapper{width: 100%; margin: 0 auto; padding: 0; background: #fff; }
        #kt_aside{display: none !important;}
        #kt_header_mobile{display: none !important;}
        #kt_footer{display: none !important;}
        #kt_scrolltop{display: none;}
        @media print { 
            ::-webkit-scrollbar { display: none; }
            .b2p{border: 1px solid black !important; padding: 0.2rem 0.6rem !important;}
            .cb{color: black !important;}
            table th{font-weight: 500 !important; font-size: 14px !important; border: 2px solid black !important;}
            table td{font-weight: 500 !important; font-size: 12px !important; border: 2px solid black !important;}
        }

    </style>
    <!-- begin::Content--> 
    <div class="content d-flex flex-column flex-column-fluid" id="kt_content" style="padding-top: 0px;">


            <!--begin::Entry-->
        <div class="d-flex flex-column-fluid">
            <!--begin::Container-->
            <div class="container-fluid">
                <!--begin::Dashboard-->


                <div class="row">
                    <div class="col-md-12">

                        <div class="car card-custom bg-white">
                            <div class="card-body">
                                <!-- table row -->
                                <div class="row" id="bd-balance-print-row">
                                    <div class="col-md-12">
                                        <div class="row" style="margin-top: 6px;">
                                            <div class="col-md-12 text-center" style="text-align: center;">
                                                <img style="width: 100%;" src="<?php echo get_branch_voucher(); ?>" alt="" />
                                            </div>
                                        </div>
                                        <h2 class="text-center cb">Equal Balance of Dashboard </h2>

                                        <div class="table-responsive">
                                            <table class="table table-bordered cb b2p">
                                                <thead>
                                                    <tr class="text-center">
                                                        <th colspan="3" class="cb b2p" style="background: #2ab67b !important; color: #fff !important;"><strong style="font-size: 16px;">Payable Balance</strong></th>
                                                        <th class="cb b2p" style="width: 100px; background: #2ab67b !important; min-width: 100px; max-width: 100px;"></th>
                                                        <th colspan="3" class="cb b2p" style="background: #2ab67b !important; color: #fff !important;"><strong style="font-size: 16px;">Receiveble Balance</strong></th>
                                                        <th class="cb b2p" style="background: #2ab67b !important; color: #fff !important;"><strong style="font-size: 16px;">Balance</strong></th>
                                                    </tr>
                                                    <tr>
                                                        <th class="cb b2p" style="background: #a8f3d3 !important;">Source</th>
                                                        <th class="cb b2p text-center" style="background: #a8f3d3 !important;">Amount</th>
                                                        <th class="cb b2p text-center" style="background: #a8f3d3 !important;">Usd Amount</th>
                                                        <th class="cb b2p text-center" style="background: #a8f3d3 !important;">Rate</th>
                                                        <th class="cb b2p" style="background: #a8f3d3 !important;">Source</th>
                                                        <th class="cb b2p text-center" style="background: #a8f3d3 !important;">Amount</th>
                                                        <th class="cb b2p text-center" style="background: #a8f3d3 !important;">Usd Amount</th>
                                                        <th class="cb b2p text-center" style="background: #a8f3d3 !important;"></th>
                                                    </tr>
                                                </thead>
                                                <tbody id="db-equal-balance-tbody">

                                                    <?php
                                                    
                                                    $totol_positive_by_usd = array();
                                                    $totol_negative_by_usd = array();
                                                    $totol_safe_by_usd = array();
                                                    $totol_expense_by_usd = array();
                                                    $totol_com_by_usd = array();
                                                    $totol_com_by_usd_all = array();
                                                    foreach($currencies as $row)
                                                    {

                                                        if(empty($row['db_rate']))
                                                        {
                                                            $row['db_rate'] = 1;
                                                        }
                                                        $positive_tr = 0;
                                                        $hawala_tr = 0;
                                                        $positive_tr_usd = 0;
                                                        $negative_tr = 0;
                                                        $negative_tr_usd = 0;
                                                        $safe_tr = 0;
                                                        $safe_tr_p = 0;
                                                        $safe_tr_n = 0;
                                                        $expense_tr_simple = 0;
                                                        $expense_tr_ex = 0;
                                                        $com_tr_ex = 0;
                                                        $com_tr_ex_all = 0;

                                                        if(array_key_exists($row['uid'], $dashboard_data['hawala']))
                                                        {
                                                            if(!empty($dashboard_data['hawala'][$row['uid']]))
                                                            {
                                                                $hawala_tr = $dashboard_data['hawala'][$row['uid']];                                                                
                                                            }
                                                        }

                                                        if(array_key_exists($row['uid'], $dashboard_data['safe']))
                                                        {
                                                            if(!empty($dashboard_data['safe'][$row['uid']]))
                                                            {
                                                                $safe_tr = $dashboard_data['safe'][$row['uid']];
                                                            }

                                                            // echo $safe_tr;die;
                                                            $safe_tr = $safe_tr + $hawala_tr;
                                                            if($safe_tr >= 0)
                                                            {
                                                                $safe_tr_n = $safe_tr;
                                                            }
                                                            else
                                                            {
                                                                $safe_tr_p = abs($safe_tr);
                                                            }
                                                            // echo $safe_tr_p;die;
                                                            
                                                            if($row['is_high'] == 'no')
                                                            {
                                                                $safe_tr_usd = $safe_tr / (float)$row['db_rate'];
                                                            }
                                                            else
                                                            {
                                                                $safe_tr_usd = $safe_tr * (float)$row['db_rate'];
                                                            }
                                                            $totol_safe_by_usd[] = $safe_tr_usd;
                                                        }

                                                        if(array_key_exists($row['uid'], $dashboard_data['customer_balances']))
                                                        {
                                                            if(!empty($dashboard_data['customer_balances'][$row['uid']]['positive']))
                                                            {
                                                                $positive_tr = array_sum($dashboard_data['customer_balances'][$row['uid']]['positive']);
                                                            }

                                                            $positive_tr = $positive_tr + $hawala_tr + $safe_tr_p;
                                                            if($row['is_high'] == 'no')
                                                            {
                                                                $positive_tr_usd = $positive_tr / (float)$row['db_rate'];
                                                            }
                                                            else
                                                            {
                                                                $positive_tr_usd = $positive_tr * (float)$row['db_rate'];    
                                                            }
                                                            
                                                            $totol_positive_by_usd[] = $positive_tr_usd;
                                                        }

                                                        if(array_key_exists($row['uid'], $dashboard_data['customer_balances']))
                                                        {
                                                            if(!empty($dashboard_data['customer_balances'][$row['uid']]['negative']))
                                                            {
                                                                $negative_tr = array_sum($dashboard_data['customer_balances'][$row['uid']]['negative']);
                                                            }

                                                            $negative_tr = $negative_tr + $safe_tr_n;
                                                            if($row['is_high'] == 'no')
                                                            {
                                                                $negative_tr_usd = $negative_tr / (float)$row['db_rate'];
                                                            }
                                                            else
                                                            {
                                                                $negative_tr_usd = $negative_tr * (float)$row['db_rate'];
                                                            }
                                                            $totol_negative_by_usd[] = $negative_tr_usd;
                                                        }

                                                        // if(array_key_exists($row['uid'], $dashboard_data['safe']))
                                                        // {
                                                        //     if(!empty($dashboard_data['safe'][$row['uid']]))
                                                        //     {
                                                        //         $safe_tr = $dashboard_data['safe'][$row['uid']];
                                                                
                                                        //         if($row['is_high'] == 'no')
                                                        //         {
                                                        //             $safe_tr_usd = $safe_tr / (float)$row['db_rate'];
                                                        //         }
                                                        //         else
                                                        //         {
                                                        //             $safe_tr_usd = $safe_tr * (float)$row['db_rate'];
                                                        //         }
                                                        //         $totol_safe_by_usd[] = $safe_tr_usd;
                                                        //     }
                                                        // }

                                                        if(array_key_exists($row['uid'], $dashboard_data['expenses']))
                                                        {
                                                            if(!empty($dashboard_data['expenses'][$row['uid']]))
                                                            {
                                                                $expense_tr_simple = $dashboard_data['expenses'][$row['uid']];
                                                            }
                                                        }

                                                        if(array_key_exists($row['uid'], $dashboard_data['expenses_ex']))
                                                        {
                                                            if(!empty($dashboard_data['expenses_ex'][$row['uid']]))
                                                            {
                                                                $expense_tr_ex = $dashboard_data['expenses_ex'][$row['uid']];
                                                            }
                                                        }

                                                        if(array_key_exists($row['uid'], $dashboard_data['commission_tran']))
                                                        {
                                                            if(!empty($dashboard_data['commission_tran'][$row['uid']]))
                                                            {
                                                                $com_tr_ex = $dashboard_data['commission_tran'][$row['uid']];
                                                            }
                                                        }


                                                        if(array_key_exists($row['uid'], $dashboard_data['commission_all']))
                                                        {
                                                            if(!empty($dashboard_data['commission_all'][$row['uid']]))
                                                            {
                                                                $com_tr_ex_all = $dashboard_data['commission_all'][$row['uid']];
                                                            }
                                                        }

                                                        $expenses_tr = $expense_tr_simple + $expense_tr_ex;
                                                        if($row['is_high'] == 'no')
                                                        {
                                                            $expense_tr_usd = $expenses_tr / (float)$row['db_rate'];
                                                        }
                                                        else
                                                        {
                                                            $expense_tr_usd = $expenses_tr * (float)$row['db_rate'];
                                                        }
                                                        
                                                        $totol_expense_by_usd[] = $expense_tr_usd;



                                                        
                                                        if($row['is_high'] == 'no')
                                                        {
                                                            $com_tr_amount = $com_tr_ex / (float)$row['db_rate'];
                                                        }
                                                        else
                                                        {
                                                            $com_tr_amount = $com_tr_ex * (float)$row['db_rate'];
                                                        }
                                                        $totol_com_by_usd[] = $com_tr_amount;

                                                        
                                                        if($row['is_high'] == 'no')
                                                        {
                                                            $com_all_amount = $com_tr_ex_all / (float)$row['db_rate'];
                                                        }
                                                        else
                                                        {
                                                            $com_all_amount = $com_tr_ex_all * (float)$row['db_rate'];
                                                        }
                                                        $totol_com_by_usd_all[] = $com_all_amount;

                                                    ?>
                                                        <tr class="db-equal-balance-row">
                                                            <input type="hidden" class="positive_tr_row" data-value="<?= $positive_tr; ?>" name="positive_tr_row" value="<?= $positive_tr; ?>">
                                                            <input type="hidden" class="negative_tr_row" data-value="<?= $negative_tr; ?>" name="negative_tr_row" value="<?= $negative_tr; ?>">
                                                            <!-- <input type="hidden" class="safe_tr_balance" data-value="<?= $safe_tr; ?>" name="safe_tr_balance" value="<?= $safe_tr; ?>"> -->
                                                            <input type="hidden" class="expenses_tr_balance" data-value="<?= $expenses_tr; ?>" name="expenses_tr_balance" value="<?= $expenses_tr; ?>">
                                                            <input type="hidden" class="com_tr_balance" data-value="<?= $com_tr_ex; ?>" name="com_tr_balance" value="<?= $com_tr_ex; ?>">
                                                            <input type="hidden" class="com_tr_balance_all" data-value="<?= $com_all_amount; ?>" name="com_tr_balance_all" value="<?= $com_tr_ex_all; ?>">
                                                            <td class="cb b2p"><?= $row['name']; ?> Customers</td>
                                                            <td class="cb b2p db-equal-positive-td text-center "><?= round_decimels_digits($positive_tr); ?></td>
                                                            <td class="cb b2p db-equal-positive-usd-td text-center "><?= round_decimels_digits($positive_tr_usd); ?></td>
                                                            <td class="cb b2p text-center">
                                                                <?= $row['db_rate']; ?>
                                                            </td>
                                                            <td class="cb b2p"><?= $row['name']; ?> Customers</td>
                                                            <td class="cb b2p db-equal-negative-td text-center "><?= round_decimels_digits($negative_tr); ?></td>
                                                            <td class="cb b2p db-equal-negative-usd-td text-center "><?= round_decimels_digits($negative_tr_usd); ?></td>
                                                            <?php
                                                                $row_balance = (float)$negative_tr - (float)$positive_tr;
                                                                if($row_balance < 0){$color_text = 'red !important';}else{$color_text = 'black !important';}
                                                            ?>
                                                            <td class="cb b2p text-center" style="color: <?= $color_text; ?>"><?= round_decimels_digits($row_balance); ?></td>
                                                        </tr>
                                                    <?php } ?>

                                                    <tr class="">
                                                        <td class="cb b2p">Profit</td>
                                                        <td class="cb b2p text-center"></td>
                                                        <td class="cb b2p text-center profit-total-usd"><?= round_decimels_digits(abs($profit_eq)); ?></td>
                                                        <td class="cb b2p text-center"></td>
                                                        <td class="cb b2p">Loss</td>
                                                        <td class="cb b2p text-center"></td>
                                                        <td class="cb b2p text-center loss-total-usd"><?= round_decimels_digits(abs($loss_eq)); ?></td>
                                                        <td class="cb b2p text-center"></td>
                                                    </tr>

                                                    <?php 
                                                        $payable_com = 0;
                                                        $receivable_com = 0;
                                                        $commission = array_sum($totol_com_by_usd);
                                                        if($commission >= 0)
                                                        {
                                                            $receivable_com = $commission;
                                                        }
                                                        else
                                                        {
                                                            $payable_com = $commission;
                                                        }
                                                    ?>

                                                    <tr class="">
                                                        <td class="cb b2p">Commissions</td>
                                                        <td class="cb b2p"></td>
                                                        <td class="cb b2p payable-com-total-usd text-center"><?= round_decimels_digits(abs($payable_com)); ?></td>
                                                        <td class="cb b2p"></td>
                                                        <td class="cb b2p">Commissions</td>
                                                        <td class="cb b2p"></td>
                                                        <td class="cb b2p receivable-com-total-usd text-center"><?= round_decimels_digits(abs($receivable_com)); ?></td>
                                                        <td class="cb b2p text-center"></td>
                                                    </tr>

                                                    <!-- <tr class="">
                                                        <td class="cb b2p"></td>
                                                        <td class="cb b2p"></td>
                                                        <td class="cb b2p"></td>
                                                        <td class="cb b2p"></td>
                                                        <td class="cb b2p">Safe on Usd</td>
                                                        <td class="cb b2p"></td>
                                                        <td class="cb b2p safe-total-usd text-center"><?= round_decimels_digits(array_sum($totol_safe_by_usd)); ?></td>
                                                        <td class="cb b2p text-center"></td>
                                                    </tr> -->
                                                    <tr class="">
                                                        <td class="cb b2p"></td>
                                                        <td class="cb b2p"></td>
                                                        <td class="cb b2p"></td>
                                                        <td class="cb b2p"></td>
                                                        <td class="cb b2p">Expenses on Usd</td>
                                                        <td class="cb b2p"></td>
                                                        <td class="cb b2p expenses-total-usd text-center"><?= round_decimels_digits(array_sum($totol_expense_by_usd)); ?></td>
                                                        <td class="cb b2p text-center"></td>
                                                    </tr>
                                                    <?php

                                                        $total_payable = array_sum($totol_positive_by_usd) + abs(abs($profit_eq)) + abs($payable_com);
                                                        // $total_receiveable = array_sum($totol_negative_by_usd) + array_sum($totol_safe_by_usd) + array_sum($totol_expense_by_usd) + abs(abs($loss_eq)) + abs($receivable_com);
                                                        $total_receiveable = array_sum($totol_negative_by_usd) + array_sum($totol_expense_by_usd) + abs(abs($loss_eq)) + abs($receivable_com);
                                                        $equity = $total_payable - $total_receiveable;

                                                    ?>
                                                    <tr>
                                                        <td colspan="2" class="cb b2p text-center" style="background: #a8f3d3 !important;"><strong style="font-size: 16px;">Total:&nbsp;&nbsp;&nbsp;</strong><span style="font-size: 15px;" class="total-payable-usd-span"><?= round_decimels_digits($total_payable); ?></span></td>
                                                        <td colspan="3" class="cb b2p text-center" style="background: #a8f3d3 !important;"><strong style="font-size: 16px;">Equity:&nbsp;&nbsp;&nbsp; </strong><span class="equity-span" style="font-size: 16px;"><?= round_decimels_digits($equity); ?></span></td>
                                                        <td colspan="3" class="cb b2p text-center" style="text-align: right; background: #a8f3d3 !important;"><strong style="font-size: 16px;">Total:&nbsp;&nbsp;&nbsp;</strong><span class="total-receivable-usd-span" style="font-size: 15px;"><?= round_decimels_digits($total_receiveable); ?></span></td>
                                                    </tr>

                                                    <tr>
                                                        <td class="cb b2p text-center" colspan="8" style="background: #2ab67b !important; color: #fff !important; padding-top: 6px !important; font-size: 16px !important;">Net Balance of Profit & Loss</td>
                                                    </tr>

                                                    <tr>
                                                        <td class="cb b2p text-center" colspan="3" style="background: #a8f3d3 !important; padding-top: 6px !important; font-size: 16px !important;">Loss Details</td>
                                                        <td class="cb b2p text-center" colspan="2" style="background: #a8f3d3 !important; padding-top: 6px !important; font-size: 16px !important;"></td>
                                                        <td class="cb b2p text-center" colspan="3" style="background: #a8f3d3 !important; padding-top: 6px !important; font-size: 16px !important;">Profit Details</td>
                                                    </tr>
                                                    
                                                    <tr>
                                                        <td class="cb b2p" colspan="2">Loss</td>
                                                        <td class="cb b2p net-balance-tr-loss text-center"><?= round_decimels_digits(abs($db_exchange_data['loss'])); ?></td>
                                                        <td class="cb b2p" colspan="2"></td>
                                                        <td class="cb b2p" colspan="2">Profit</td>
                                                        <td class="cb b2p net-balance-tr-profit text-center"><?= round_decimels_digits(abs($db_exchange_data['profit'])); ?></td>
                                                    </tr>

                                                    <?php 
                                                        $payable_com_all = 0;
                                                        $receivable_com_all = 0;
                                                        $commission_all = array_sum($totol_com_by_usd_all);
                                                        if($commission_all >= 0)
                                                        {
                                                            $receivable_com_all = abs($commission_all);
                                                        }
                                                        else
                                                        {
                                                            $payable_com_all = abs($commission_all);
                                                        }
                                                    ?>

                                                    <tr>
                                                        <td class="cb b2p" colspan="2">Commissions</td>
                                                        <td class="cb b2p net-balance-tr-com-rec text-center"><?= round_decimels_digits($receivable_com_all); ?></td>
                                                        <td class="cb b2p" colspan="2"></td>
                                                        <td class="cb b2p" colspan="2">Commissions</td>
                                                        <td class="cb b2p net-balance-tr-com-pay text-center"><?= round_decimels_digits($payable_com_all); ?></td>
                                                    </tr>

                                                    <tr>
                                                        <td class="cb b2p" colspan="2">Expenses</td>
                                                        <td class="cb b2p net-balance-tr-expense text-center"><?= round_decimels_digits(array_sum($totol_expense_by_usd)); ?></td>
                                                        <td class="cb b2p" colspan="2"></td>
                                                        <td class="cb b2p" colspan="2"></td>
                                                        <td class="cb b2p"></td>
                                                    </tr>

                                                    <?php 
                                                        $loss_total = (float)abs($loss_eq) + array_sum($totol_expense_by_usd) + (float)$receivable_com_all;
                                                        $profit_total = (float)abs($profit_eq) + (float)$payable_com_all;
                                                        $net_balance = $profit_total - $loss_total;
                                                        $color = "#000 !important";
                                                        if($net_balance < 0)
                                                        {
                                                            $color = "red !important";
                                                        }
                                                    ?>

                                                    <tr>
                                                        <td class="cb b2p" colspan="2">Total</td>
                                                        <td class="cb b2p net-balance-tr-total-loss text-center"><?= round_decimels_digits($loss_total); ?></td>
                                                        <td class="cb b2p" colspan="2"></td>
                                                        <td class="cb b2p" colspan="2">Total</td>
                                                        <td class="cb b2p net-balance-tr-total-profit text-center"><?= round_decimels_digits($profit_total); ?></td>
                                                    </tr>

                                                    <tr>
                                                        <td class="cb b2p text-center net-balance-sv-trigger" colspan="2" style="background: #f64e60 !important; color: #fff !important; padding-top: 6px !important; font-size: 17px !important;">Net Balance</td>
                                                        <td class="cb b2p" rowspan="2" colspan="6">
                                                            <textarea class="form-control" readonly style="width: 100%; padding: 5px; border: none !important;" rows="3"><?= branch_db_note(); ?></textarea>
                                                        </td>
                                                    </tr>

                                                    <tr>
                                                        <td class="cb b2p text-center net-balance-tr-totals" colspan="2" style="padding-top: 6px !important; font-size: 16px !important; color: <?= $color; ?>"><?= round_decimels_digits($net_balance); ?></td>
                                                    </tr>

                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                                <!-- table row -->
                            </div>
                        </div>
                    </div>
                </div>
                
                <!--end::Dashboard-->
            </div>
            <!--end::Container-->
        </div>
        <!--end::Entry-->
    </div>


<?php } ?>


<script type="text/javascript">
    var _DBCHART = function () {
        const apexChart = "#chart_profit_loss";
        var options = {
            series: [{
                name: 'Profit',
                data: [<?= $month_wise_profit; ?>]
            }, {
                name: 'Loss',
                data: [<?= $month_wise_loss; ?>]
            }],
            chart: {
                height: 240,
                type: 'area'
            },
            dataLabels: {
                enabled: false
            },
            stroke: {
                curve: 'smooth'
            },
            xaxis: {
                type: 'text',
                categories: [<?= $months; ?>]
            },
            tooltip: {
                x: {
                    format: 'dd/MM/yy HH:mm'
                },
            },
            colors: [primary, danger]
        };

        var chart = new ApexCharts(document.querySelector(apexChart), options);
        chart.render();
    }

    $(document).ready(function()
    {
        dashboard_net_profit_calculations_custom_print();
    });
</script>

<script src="<?php echo url('/'); ?>/assets/js/pages/features/charts/apexcharts.js"></script>




