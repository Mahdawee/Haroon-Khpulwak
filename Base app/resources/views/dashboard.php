<?php if(is_customer_user() === true){ ?>
    <?php
        $customer_uid = str_replace("USR","",Session::get('user_id'));
        $customer = fetch_table_where("customers","uid",$customer_uid,true);
        if(!empty($customer))
        {
            $name = $customer['firstname']." ".$customer['lastname'];
        }
        else
        {
            $name = null;
        }
    ?>
    <div class="content d-flex flex-column flex-column-fluid" id="kt_content">
            <!--begin::Entry-->
        <div class="d-flex flex-column-fluid">
            <!--begin::Container-->
            <div class="container-fluid">
                <h5 style="background: #fff; padding: 30px;"><a href="<?= url('/customers/user/statement').'/'.$customer_uid; ?>"><?= _lang($__language,'customer_statement__customer_user_welcome'); ?>&nbsp; <?php echo $name;?>!&nbsp; <?= _lang($__language,'customer_statement__customer_user_click_here'); ?></a></h5>
            </div>
        </div>
    </div>
<?php }else if(is_channel_user() === true){?>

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
        
    </style>
    <?php if($app_direction == 'ltr'){?>
        <link href="<?= url('/'); ?>/assets/css/employee_diagram.css" rel="stylesheet" type="text/css" />
    <?php }else{?>
        <link href="<?= url('/'); ?>/assets/css/employee_diagram_rtl.css" rel="stylesheet" type="text/css" />
    <?php } ?>
    
    <!-- begin::Content--> 
    <div class="content d-flex flex-column flex-column-fluid pb-1" id="kt_content">


            <!--begin::Entry-->
        <div class="d-flex flex-column-fluid">
            <!--begin::Container-->
            <div class="container-fluid">
                <!--begin::Dashboard-->

                <div class="row mt-4">

                    <div class="col-md-3">
                        <div class="card card-custom mb-8 mb-lg-0">
                            <div class="card-body">
                                <div class="d-flex align-items-center p-2">
                                    <div class="d-flex flex-column">
                                        <a href="javascript:void(0);" class="font-weight-bolder font-size-h1 mb-3" style="color: #59d0ff;">
                                            <?= _lang($__language,'dashboard__top_box_title_cash'); ?>
                                        </a>
                                        <?php foreach($currencies as $row){?>
                                            <div class="text-dark-100 font-weight-bolder font-size-h4">
                                                <?php
                                                    $safe_currency_amount = isset($dashboard_data['safe'][$row['uid']]) ? $dashboard_data['safe'][$row['uid']] : 0;
                                                    $hawala_currency_amount = isset($dashboard_data['hawala'][$row['uid']]) ? $dashboard_data['hawala'][$row['uid']] : 0;

                                                    $currency_safe_to_show = $safe_currency_amount + $hawala_currency_amount;

                                                    echo amount_number_format_0($currency_safe_to_show).' <span class="text-muted">'.$row['symbol'].'</span>';
                                                ?>
                                            </div>
                                        <?php } ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>


                    <div class="col-md-3">
                        <div class="card card-custom mb-8 mb-lg-0">
                            <div class="card-body">
                                <div class="d-flex align-items-center p-2">
                                    <div class="d-flex flex-column">
                                        <a href="javascript:void(0);" class="font-weight-bolder font-size-h1 mb-3" style="color: #59d0ff;">
                                            <?= _lang($__language,'dashboard__top_box_title_debits'); ?>
                                        </a>
                                        <?php foreach($currencies as $row){?>
                                            <div class="text-dark-100 font-weight-bolder font-size-h4" style="color: red !important;">
                                                <?php
                                                    $currency_debit_amounts = isset($dashboard_data['customer_balances'][$row['uid']]['negative']) ? array_sum($dashboard_data['customer_balances'][$row['uid']]['negative']) : 0;

                                                    echo amount_number_format_0($currency_debit_amounts).' <span class="text-muted" style="color: red !important;">'.$row['symbol'].'</span>';
                                                ?>
                                            </div>
                                        <?php } ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>


                    <div class="col-md-3">
                        <div class="card card-custom mb-8 mb-lg-0">
                            <div class="card-body">
                                <div class="d-flex align-items-center p-2">
                                    <div class="d-flex flex-column">
                                        <a href="javascript:void(0);" class="font-weight-bolder font-size-h1 mb-3" style="color: #59d0ff;">
                                            <?= _lang($__language,'dashboard__top_box_title_credits'); ?>
                                        </a>
                                        <?php foreach($currencies as $row){?>
                                            <div class="text-dark-100 font-weight-bolder font-size-h4" style="color: green !important;">
                                                <?php
                                                    $currency_credits_amount = isset($dashboard_data['customer_balances'][$row['uid']]['positive']) ? array_sum($dashboard_data['customer_balances'][$row['uid']]['positive']) : 0;

                                                    echo amount_number_format_0($currency_credits_amount).' <span class="text-muted" style="color: green !important;"> '.$row['symbol'].'</span>';
                                                ?>
                                            </div>
                                        <?php } ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>


                    <div class="col-md-3">
                        <div class="card card-custom mb-8 mb-lg-0">
                            <div class="card-body">
                                <div class="d-flex align-items-center p-2">
                                    <div class="d-flex flex-column">
                                        <a href="javascript:void(0);" class="font-weight-bolder font-size-h1 mb-3" style="color: #59d0ff;">
                                            <?= _lang($__language,'dashboard__top_box_title_pending_hawala'); ?>
                                        </a>
                                        <?php foreach($currencies as $row){?>
                                            <div class="text-dark-100 font-weight-bolder font-size-h4">
                                                <?php
                                                    $hawala_currency_amount = isset($dashboard_data['hawala'][$row['uid']]) ? $dashboard_data['hawala'][$row['uid']] : 0;

                                                    echo amount_number_format_0($hawala_currency_amount).' <span class="text-muted">'.$row['symbol'].'</span>';
                                                ?>
                                            </div>
                                        <?php } ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>




                <?php if(env('SYS_DASHBOARD') == 'safi'){?>
                    <div class="row bg-white mt-6 mr-0 ml-0">
                        
                        <div class="col-md-4" style="cursor: pointer;">
                            <div class="col bg-light-danger px-6 py-8 rounded-xl mr-7 mb-7 mt-7">
                                <span class="svg-icon svg-icon-4x svg-icon-danger d-block my-2"><!--begin::Svg Icon | path:C:\wamp64\www\keenthemes\themes\metronic\theme\html\demo1\dist/../src/media/svg/icons\Files\Download.svg--><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                    <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                        <rect x="0" y="0" width="24" height="24"/>
                                        <path d="M2,13 C2,12.5 2.5,12 3,12 C3.5,12 4,12.5 4,13 C4,13.3333333 4,15 4,18 C4,19.1045695 4.8954305,20 6,20 L18,20 C19.1045695,20 20,19.1045695 20,18 L20,13 C20,12.4477153 20.4477153,12 21,12 C21.5522847,12 22,12.4477153 22,13 L22,18 C22,20.209139 20.209139,22 18,22 L6,22 C3.790861,22 2,20.209139 2,18 C2,15 2,13.3333333 2,13 Z" fill="#000000" fill-rule="nonzero" opacity="0.3"/>
                                        <rect fill="#000000" opacity="0.3" transform="translate(12.000000, 8.000000) rotate(-180.000000) translate(-12.000000, -8.000000) " x="11" y="1" width="2" height="14" rx="1"/>
                                        <path d="M7.70710678,15.7071068 C7.31658249,16.0976311 6.68341751,16.0976311 6.29289322,15.7071068 C5.90236893,15.3165825 5.90236893,14.6834175 6.29289322,14.2928932 L11.2928932,9.29289322 C11.6689749,8.91681153 12.2736364,8.90091039 12.6689647,9.25670585 L17.6689647,13.7567059 C18.0794748,14.1261649 18.1127532,14.7584547 17.7432941,15.1689647 C17.3738351,15.5794748 16.7415453,15.6127532 16.3310353,15.2432941 L12.0362375,11.3779761 L7.70710678,15.7071068 Z" fill="#000000" fill-rule="nonzero" transform="translate(12.000004, 12.499999) rotate(-180.000000) translate(-12.000004, -12.499999) "/>
                                    </g>
                                </svg><!--end::Svg Icon--></span>
                                <a href="<?= url('/data-import-export'); ?>" class="text-danger font-weight-bolder font-size-h2"><?= _lang($__language,'dashboard__top_box_title_data_import_export'); ?></a>
                            </div>
                        </div>


                        <div class="col-md-4" style="cursor: pointer;">
                            <div class="col bg-light-info px-6 py-8 rounded-xl mr-7 mb-7 mt-7">
                                <span class="svg-icon svg-icon-4x svg-icon-info d-block my-2"><!--begin::Svg Icon | path:C:\wamp64\www\keenthemes\themes\metronic\theme\html\demo1\dist/../src/media/svg/icons\Shopping\Dollar.svg--><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                    <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                        <rect x="0" y="0" width="24" height="24"/>
                                        <rect fill="#000000" opacity="0.3" x="11.5" y="2" width="2" height="4" rx="1"/>
                                        <rect fill="#000000" opacity="0.3" x="11.5" y="16" width="2" height="5" rx="1"/>
                                        <path d="M15.493,8.044 C15.2143319,7.68933156 14.8501689,7.40750104 14.4005,7.1985 C13.9508311,6.98949895 13.5170021,6.885 13.099,6.885 C12.8836656,6.885 12.6651678,6.90399981 12.4435,6.942 C12.2218322,6.98000019 12.0223342,7.05283279 11.845,7.1605 C11.6676658,7.2681672 11.5188339,7.40749914 11.3985,7.5785 C11.2781661,7.74950085 11.218,7.96799867 11.218,8.234 C11.218,8.46200114 11.2654995,8.65199924 11.3605,8.804 C11.4555005,8.95600076 11.5948324,9.08899943 11.7785,9.203 C11.9621676,9.31700057 12.1806654,9.42149952 12.434,9.5165 C12.6873346,9.61150047 12.9723317,9.70966616 13.289,9.811 C13.7450023,9.96300076 14.2199975,10.1308324 14.714,10.3145 C15.2080025,10.4981676 15.6576646,10.7419985 16.063,11.046 C16.4683354,11.3500015 16.8039987,11.7268311 17.07,12.1765 C17.3360013,12.6261689 17.469,13.1866633 17.469,13.858 C17.469,14.6306705 17.3265014,15.2988305 17.0415,15.8625 C16.7564986,16.4261695 16.3733357,16.8916648 15.892,17.259 C15.4106643,17.6263352 14.8596698,17.8986658 14.239,18.076 C13.6183302,18.2533342 12.97867,18.342 12.32,18.342 C11.3573285,18.342 10.4263378,18.1741683 9.527,17.8385 C8.62766217,17.5028317 7.88033631,17.0246698 7.285,16.404 L9.413,14.238 C9.74233498,14.6433354 10.176164,14.9821653 10.7145,15.2545 C11.252836,15.5268347 11.7879973,15.663 12.32,15.663 C12.5606679,15.663 12.7949989,15.6376669 13.023,15.587 C13.2510011,15.5363331 13.4504991,15.4540006 13.6215,15.34 C13.7925009,15.2259994 13.9286662,15.0740009 14.03,14.884 C14.1313338,14.693999 14.182,14.4660013 14.182,14.2 C14.182,13.9466654 14.1186673,13.7313342 13.992,13.554 C13.8653327,13.3766658 13.6848345,13.2151674 13.4505,13.0695 C13.2161655,12.9238326 12.9248351,12.7908339 12.5765,12.6705 C12.2281649,12.5501661 11.8323355,12.420334 11.389,12.281 C10.9583312,12.141666 10.5371687,11.9770009 10.1255,11.787 C9.71383127,11.596999 9.34650161,11.3531682 9.0235,11.0555 C8.70049838,10.7578318 8.44083431,10.3968355 8.2445,9.9725 C8.04816568,9.54816454 7.95,9.03200304 7.95,8.424 C7.95,7.67666293 8.10199848,7.03700266 8.406,6.505 C8.71000152,5.97299734 9.10899753,5.53600171 9.603,5.194 C10.0970025,4.85199829 10.6543302,4.60183412 11.275,4.4435 C11.8956698,4.28516587 12.5226635,4.206 13.156,4.206 C13.9160038,4.206 14.6918294,4.34533194 15.4835,4.624 C16.2751706,4.90266806 16.9686637,5.31433061 17.564,5.859 L15.493,8.044 Z" fill="#000000"/>
                                    </g>
                                </svg><!--end::Svg Icon--></span>
                                <a href="<?= url('/currency-rates'); ?>" class="text-info font-weight-bolder font-size-h2"><?= _lang($__language,'dashboard__top_box_title_currency_rates'); ?></a>
                            </div>
                        </div>

                        <div class="col-md-4" style="cursor: pointer;">
                            <div class="col bg-light-success px-6 py-8 rounded-xl mr-7 mb-7 mt-7">
                                <span class="svg-icon svg-icon-4x svg-icon-success d-block my-2"><!--begin::Svg Icon | path:C:\wamp64\www\keenthemes\themes\metronic\theme\html\demo1\dist/../src/media/svg/icons\Files\Download.svg--><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                    <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                        <rect x="0" y="0" width="24" height="24"/>
                                        <path d="M2,13 C2,12.5 2.5,12 3,12 C3.5,12 4,12.5 4,13 C4,13.3333333 4,15 4,18 C4,19.1045695 4.8954305,20 6,20 L18,20 C19.1045695,20 20,19.1045695 20,18 L20,13 C20,12.4477153 20.4477153,12 21,12 C21.5522847,12 22,12.4477153 22,13 L22,18 C22,20.209139 20.209139,22 18,22 L6,22 C3.790861,22 2,20.209139 2,18 C2,15 2,13.3333333 2,13 Z" fill="#000000" fill-rule="nonzero" opacity="0.3"/>
                                        <rect fill="#000000" opacity="0.3" transform="translate(12.000000, 8.000000) rotate(-180.000000) translate(-12.000000, -8.000000) " x="11" y="1" width="2" height="14" rx="1"/>
                                        <path d="M7.70710678,15.7071068 C7.31658249,16.0976311 6.68341751,16.0976311 6.29289322,15.7071068 C5.90236893,15.3165825 5.90236893,14.6834175 6.29289322,14.2928932 L11.2928932,9.29289322 C11.6689749,8.91681153 12.2736364,8.90091039 12.6689647,9.25670585 L17.6689647,13.7567059 C18.0794748,14.1261649 18.1127532,14.7584547 17.7432941,15.1689647 C17.3738351,15.5794748 16.7415453,15.6127532 16.3310353,15.2432941 L12.0362375,11.3779761 L7.70710678,15.7071068 Z" fill="#000000" fill-rule="nonzero" transform="translate(12.000004, 12.499999) rotate(-180.000000) translate(-12.000004, -12.499999) "/>
                                    </g>
                                </svg><!--end::Svg Icon--></span>
                                <a href="<?= url('/database-import-export'); ?>" class="text-success font-weight-bolder font-size-h2"><?= _lang($__language,'dashboard__top_box_title_database_import_export'); ?></a>
                            </div>
                        </div>

                    </div>
                <?php } ?>




                <?php if(env('SYS_DASHBOARD') == 'general'){?>
                    <!--begin::Row-->
                    <div class="row mt-8 mb-8">
                        <div class="col-md-12">
                            <div class="card card-custom">
                                <div class="card-body">
                                    <h1 class="text-center"><?= _lang($__language,'micro_balance_sheet__title'); ?></h1>
                                    <div class="table-responsive" style="margin-top: 10px;">
                                        <input type="hidden" class="balance-profit-text" value="<?= _lang($__language,'micro_balance_sheet__thead_title_you_are_in_profit'); ?>">
                                        <input type="hidden" class="balance-loss-text" value="<?= _lang($__language,'micro_balance_sheet__thead_title_you_are_in_loss'); ?>">
                                        <table class="table table-bordered">
                                            <thead>
                                                <tr class="text-center">
                                                    <th colspan="5" style="background: #ededed !important; font-size: 22px !important; font-weight: 900 !important; color: red !important;"><?= _lang($__language,'micro_balance_sheet__thead_title_debits'); ?></th>
                                                    <th colspan="3" style="background: #ededed !important; font-size: 22px !important; font-weight: 900 !important; color: green !important;"><?= _lang($__language,'micro_balance_sheet__thead_title_credits'); ?></th>
                                                </tr>
                                                <tr class="text-center">
                                                    <th style="font-weight: 900 !important; font-size: 18px !important;"><?= _lang($__language,'micro_balance_sheet__thead_title_formula'); ?></th>
                                                    <th style="font-weight: 900 !important; font-size: 18px !important;"><?= _lang($__language,'micro_balance_sheet__thead_title_rate'); ?></th>
                                                    <th style="font-weight: 900 !important; font-size: 18px !important;"><?= _lang($__language,'micro_balance_sheet__thead_title_currency'); ?></th>
                                                    <th style="font-weight: 900 !important; font-size: 18px !important;"><?= _lang($__language,'micro_balance_sheet__thead_title_amount'); ?></th>
                                                    <th style="font-weight: 900 !important; font-size: 18px !important;"><?= _lang($__language,'micro_balance_sheet__thead_title_exchanged'); ?></th>
                                                    <th style="font-weight: 900 !important; font-size: 18px !important;"><?= _lang($__language,'micro_balance_sheet__thead_title_currency'); ?></th>
                                                    <th style="font-weight: 900 !important; font-size: 18px !important;"><?= _lang($__language,'micro_balance_sheet__thead_title_amount'); ?></th>
                                                    <th style="font-weight: 900 !important; font-size: 18px !important;"><?= _lang($__language,'micro_balance_sheet__thead_title_exchanged'); ?></th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php foreach($currencies as $row){
                                                    $_customer_debits = isset($pageDate['customer_balances'][$row['uid']]['debits']) ? array_sum($pageDate['customer_balances'][$row['uid']]['debits']) : 0;
                                                    $_customer_credits = isset($pageDate['customer_balances'][$row['uid']]['credits']) ? array_sum($pageDate['customer_balances'][$row['uid']]['credits']) : 0;
                                                ?>
                                                    <tr class="text-center micro-balance-self-tr">
                                                        <td style=" font-weight: 900 !important; font-size: 17px !important;">
                                                            <div class="radio-inline">
                                                                <label class="radio radio-success">
                                                                <input type="radio" name="formula_type_accounts_<?php echo $row['uid'];?>" id="formula_type_accounts_multiply_<?php echo $row['uid']; ?>" data-type="micro_accounts_formula" data-currency="<?php echo $row['uid'];?>" class="accounts_row_formula" value="multiply" <?php if($row['micro_accounts_formula'] == 'multiply'){echo "checked";}?>>
                                                                <span></span>(*)</label>
                                                                <label class="radio radio-danger">
                                                                <input type="radio" name="formula_type_accounts_<?php echo $row['uid'];?>" id="formula_type_accounts_divide_<?php echo $row['uid']; ?>" data-type="micro_accounts_formula" data-currency="<?php echo $row['uid'];?>" class="accounts_row_formula" value="divide" <?php if($row['micro_accounts_formula'] == 'divide'){echo "checked";}?>>
                                                                <span></span>(/)</label>
                                                            </div>
                                                        </td>
                                                        <td style=" font-weight: 900 !important; font-size: 17px !important;">
                                                            <input type="text" name="accounts_row_input" style="width: 80px;" value="<?= $row['micro_accounts_rate']; ?>" data-type-name="micro_accounts_rate" data-currency="<?php echo $row['uid']; ?>" data-debits="<?= $_customer_debits; ?>" data-credits="<?= $_customer_credits; ?>"  data-exchange-debits="" data-exchange-credits="">
                                                        </td>
                                                        <td style=" font-weight: 900 !important; font-size: 17px !important;"><?= _lang($__language,'micro_balance_sheet__thead_title_account').' - '.$row['name']; ?></td>
                                                        <td style=" font-weight: 900 !important; font-size: 17px !important; color: red !important;"><?= amount_number_format($_customer_debits); ?></td>
                                                        <td style=" font-weight: 900 !important; font-size: 17px !important;" class="exchange_debits"></td>
                                                        <td style=" font-weight: 900 !important; font-size: 17px !important;"><?= _lang($__language,'micro_balance_sheet__thead_title_account').' - '.$row['name']; ?></td>
                                                        <td style=" font-weight: 900 !important; font-size: 17px !important; color: green !important;"><?= amount_number_format($_customer_credits); ?></td>
                                                        <td style=" font-weight: 900 !important; font-size: 17px !important;" class="exchange_credits"></td>
                                                    </tr>
                                                <?php } ?>

                                                <?php foreach($currencies as $row){
                                                    $_cash = isset($pageDate['safe'][$row['uid']]) ? $pageDate['safe'][$row['uid']] : 0;
                                                    $_hawala = isset($pageDate['hawala'][$row['uid']]) ? $pageDate['hawala'][$row['uid']] : 0;
                                                    $_hawala_channel = isset($pageDate['hawala_channel'][$row['uid']]) ? $pageDate['hawala_channel'][$row['uid']] : 0;
                                                    $_cash = $_cash + $_hawala;
                                                ?>
                                                    <tr class="text-center micro-balance-self-tr">
                                                        <td style=" font-weight: 900 !important; font-size: 17px !important;">
                                                            <div class="radio-inline">
                                                                <label class="radio radio-success">
                                                                <input type="radio" name="formula_type_cash_<?php echo $row['uid'];?>" id="formula_type_cash_multiply_<?php echo $row['uid']; ?>" data-type="micro_cash_formula" data-currency="<?php echo $row['uid'];?>" class="accounts_row_formula" value="multiply" <?php if($row['micro_cash_formula'] == 'multiply'){echo "checked";}?>>
                                                                <span></span>(*)</label>
                                                                <label class="radio radio-danger">
                                                                <input type="radio" name="formula_type_cash_<?php echo $row['uid'];?>" id="formula_type_cash_divide_<?php echo $row['uid']; ?>" data-type="micro_cash_formula" data-currency="<?php echo $row['uid'];?>" class="accounts_row_formula" value="divide" <?php if($row['micro_cash_formula'] == 'divide'){echo "checked";}?>>
                                                                <span></span>(/)</label>
                                                            </div>
                                                        </td>
                                                        <td style=" font-weight: 900 !important; font-size: 17px !important;">
                                                            <input type="text" name="accounts_row_input" style="width: 80px;" data-type-name="micro_cash_rate" value="<?= $row['micro_cash_rate']; ?>" data-currency="<?php echo $row['uid']; ?>" data-debits="<?= $_cash; ?>" data-credits="<?= $_hawala; ?>" data-exchange-debits="" data-exchange-credits="">
                                                        </td>
                                                        <td style=" font-weight: 900 !important; font-size: 17px !important;"><?= _lang($__language,'micro_balance_sheet__thead_title_cash').' - '.$row['name']; ?></td>
                                                        <td style=" font-weight: 900 !important; font-size: 17px !important; color: red !important;"><?= amount_number_format($_cash); ?></td>
                                                        <td style=" font-weight: 900 !important; font-size: 17px !important;" class="exchange_debits"></td>
                                                        <td style=" font-weight: 900 !important; font-size: 17px !important;"><?= _lang($__language,'micro_balance_sheet__thead_title_hawala').' - '.$row['name']; ?></td>
                                                        <td style=" font-weight: 900 !important; font-size: 17px !important; color: green !important;"><?= amount_number_format($_hawala); ?></td>
                                                        <td style=" font-weight: 900 !important; font-size: 17px !important;" class="exchange_credits"></td>
                                                    </tr>
                                                <?php } ?>
                                                <tr>
                                                    <td  style="background: #ededed !important; font-weight: 900 !important; font-size: 22px !important; color: red !important;" colspan="2"><?= _lang($__language,'micro_balance_sheet__thead_title_total_debits'); ?></td>
                                                    <td style="background: #ededed !important; font-weight: 900 !important; font-size: 22px !important; color: red !important;"  colspan="3" class="total_debits_td"></td>
                                                    <td style="background: #ededed !important; font-weight: 900 !important; font-size: 22px !important; color: green !important;"  ><?= _lang($__language,'micro_balance_sheet__thead_title_total_credits'); ?></td>
                                                    <td style="background: #ededed !important; font-weight: 900 !important; font-size: 22px !important; color: green !important;"  colspan="2" class="total_credits_td"></td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>

                                    <div class="row mt-5">
                                        <div class="col-md-12 text-center">
                                            <div class="balance-col p-2" style="width: 50%; margin: 0 auto;">
                                                <span class="profit-loss-text" style="font-size: 20px; color: #fff; font-weight: 900;"></span>&nbsp;&nbsp;<span class="balance" style="font-size: 20px; color: #fff; font-weight: 700;"></span>
                                            </div>
                                        </div>
                                    </div>



                                </div>
                            </div>
                        </div>
                    </div>
                    <!--end::Row-->
                <?php } ?>
                

                <div class="row mt-8">

                    <div class="col-md-9">
                        <div class="row">
                            
                            <div class="col-md-4">
                                <div class="card card-custom mb-8 mb-lg-0">
                                    <div class="card-body">
                                        <div class="d-flex align-items-center p-2">
                                            <div class="d-flex flex-column">
                                                <a href="javascript:void(0);" class="font-weight-bolder font-size-h1 mb-3" style="color: #59d0ff;">
                                                    <?= _lang($__language,'dashboard__bottom_box_title_yesterday_cash'); ?>
                                                </a>
                                                <?php foreach($currencies as $row){?>
                                                    <div class="text-dark-100 font-weight-bolder font-size-h4">
                                                        <?php
                                                            $yesterday_safe_amount = isset($cash_data['safe_yesterday'][$row['uid']]) ? $cash_data['safe_yesterday'][$row['uid']] : 0;
                                                            $yesterday_hawala_amount = isset($cash_data['hawala_yesterday'][$row['uid']]) ? $cash_data['hawala_yesterday'][$row['uid']] : 0;
                                                            $yesterday_safe_amount_currency = $yesterday_safe_amount + $yesterday_hawala_amount;

                                                            echo amount_number_format_0($yesterday_safe_amount_currency).' <span class="text-muted">'.$row['symbol'].'</span>';
                                                        ?>
                                                    </div>
                                                <?php } ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>


                            <div class="col-md-4">
                                <div class="card card-custom mb-8 mb-lg-0">
                                    <div class="card-body">
                                        <div class="d-flex align-items-center p-2">
                                            <div class="d-flex flex-column">
                                                <a href="javascript:void(0);" class="font-weight-bolder font-size-h1 mb-3" style="color: #59d0ff;">
                                                    <?= _lang($__language,'dashboard__bottom_box_title_today_cash'); ?>
                                                </a>
                                                <?php foreach($currencies as $row){?>
                                                    <div class="text-dark-100 font-weight-bolder font-size-h4">
                                                        <?php
                                                            $overall_safe_amount = isset($cash_data['safe_overall'][$row['uid']]) ? $cash_data['safe_overall'][$row['uid']] : 0;
                                                            $overall_hawala_amount = isset($cash_data['hawala_overall'][$row['uid']]) ? $cash_data['hawala_overall'][$row['uid']] : 0;
                                                            $overall_safe_amount_currency = $overall_safe_amount + $overall_hawala_amount;

                                                            echo amount_number_format_0($overall_safe_amount_currency).' <span class="text-muted">'.$row['symbol'].'</span>';
                                                        ?>
                                                    </div>
                                                <?php } ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>


                            <div class="col-md-4">
                                <div class="card card-custom mb-8 mb-lg-0">
                                    <div class="card-body">
                                        <div class="d-flex align-items-center p-2">
                                            <div class="d-flex flex-column">
                                                <a href="javascript:void(0);" class="font-weight-bolder font-size-h1 mb-3" style="color: #59d0ff;">
                                                    <?= _lang($__language,'dashboard__bottom_box_title_difference'); ?>
                                                </a>
                                                <?php foreach($currencies as $row){?>
                                                    <div class="text-dark-100 font-weight-bolder font-size-h4">
                                                        <?php

                                                            $yesterday_safe_amount = isset($cash_data['safe_yesterday'][$row['uid']]) ? $cash_data['safe_yesterday'][$row['uid']] : 0;
                                                            $yesterday_hawala_amount = isset($cash_data['hawala_yesterday'][$row['uid']]) ? $cash_data['hawala_yesterday'][$row['uid']] : 0;
                                                            $yesterday_safe_amount_currency = $yesterday_safe_amount + $yesterday_hawala_amount;

                                                            $overall_safe_amount = isset($cash_data['safe_overall'][$row['uid']]) ? $cash_data['safe_overall'][$row['uid']] : 0;
                                                            $overall_hawala_amount = isset($cash_data['hawala_overall'][$row['uid']]) ? $cash_data['hawala_overall'][$row['uid']] : 0;
                                                            $overall_safe_amount_currency = $overall_safe_amount + $overall_hawala_amount;

                                                            $difference = $overall_safe_amount_currency - $yesterday_safe_amount_currency;

                                                            echo amount_number_format_0($difference).' <span class="text-muted">'.$row['symbol'].'</span>';
                                                        ?>
                                                    </div>
                                                <?php } ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>


                        </div>
                    </div>

                    <div class="col-md-3">

                        <div class="row m-0" style="height: calc(100% - 27px); background: #fff;">
                            <div class="col-md-12 p-0">
                                <div class="card card-custom example example-compact gutter-b">
                                    <div class="card-header">
                                        <div class="card-title pt-3">
                                            <h3 class="text-dark"><?= _lang($__language,'dashboard__activities_heading'); ?></h3>
                                        </div>
                                        <div class="form-group" style="display: block; width: 100%;">
                                            <form action="<?= url('/dashboard'); ?>">
                                                <select class="chosen-select form-control customSelectDB" name="activity" onchange="this.form.submit()">
                                                    <option <?php if($_activity == 'All'){ echo 'selected="selected"'; } ?> value="All"><?= _lang($__language,'dashboard__activities_dropdown_option_all'); ?></option>
                                                    <option <?php if($_activity == 'Journal'){ echo 'selected="selected"'; } ?> value="Journal"><?= _lang($__language,'dashboard__activities_dropdown_option_journal'); ?></option>
                                                    <option <?php if($_activity == 'Exchange'){ echo 'selected="selected"'; } ?> value="Exchange"><?= _lang($__language,'dashboard__activities_dropdown_option_exchange'); ?></option>
                                                    <option <?php if($_activity == 'Sent_Hawala'){ echo 'selected="selected"'; } ?> value="Sent_Hawala"><?= _lang($__language,'dashboard__activities_dropdown_option_sent_hawala'); ?></option>
                                                    <option <?php if($_activity == 'Rec_Hawala'){ echo 'selected="selected"'; } ?> value="Rec_Hawala"><?= _lang($__language,'dashboard__activities_dropdown_option_received_hawala'); ?></option>
                                                    <option <?php if($_activity == 'Transaction'){ echo 'selected="selected"'; } ?> value="Transaction"><?= _lang($__language,'dashboard__activities_dropdown_option_transactions'); ?></option>
                                                    <option <?php if($_activity == 'Expenses'){ echo 'selected="selected"'; } ?> value="Expenses"><?= _lang($__language,'dashboard__activities_dropdown_option_expenses'); ?></option>
                                                    <option <?php if($_activity == 'Cheques'){ echo 'selected="selected"'; } ?> value="Cheques"><?= _lang($__language,'dashboard__activities_dropdown_option_cheques'); ?></option>
                                                    <
                                                </select>
                                            </form>
                                        </div>
                                    </div>
                                    <div class="card-body">
                                    <?php if(user_access('activities_section') == true){?>
                                        <div class="scroll scroll-pull ps ps--active-y" id="db-3-act-col" data-scroll="true" style="height: 400px; overflow: hidden;">
                                           
                                            <div class="timeline timeline-2">
                                                <div class="timeline-bar"></div>


                                                <?php
                                                $dabc_count = 0;
                                                $dash_activity_alert_count = 1;
                                                $dash_activity_backgrounds = array('warning','success','danger','info','dark');
                                                ?>
                                                <?php foreach($activity_alerts as $activity_alert_row){ ?>
                                                    <?php
                                                    if($dash_activity_alert_count > 30){ break; }
                                                    if($dabc_count >= 4){ $dabc_count = 0; }
                                                    $dash_activity_background_color = $dash_activity_backgrounds[$dabc_count];
                                                    ?>

                                                <div class="timeline-item">
                                                    <div class="timeline-badge bg-<?= $dash_activity_background_color; ?>"></div>
                                                    <div class="timeline-content d-flex align-items-center justify-content-between">
                                                        <span class="mr-3">
                                                            <a target="_blank" href="<?= url('/').'/'.$activity_alert_row['url']; ?>" class="text-dark" style="font-size: 12px;"><?= ucwords(str_replace('_', ' ', $activity_alert_row['module'])); ?> <?= ucwords($activity_alert_row['activity']); ?>: <?= ucwords($activity_alert_row['details']); ?></a>
                                                        </span>
                                                        <span class="text-muted text-right" style="font-size: 10px;"><?= get_elapsed_time($activity_alert_row['activity_time']); ?></span>
                                                    </div>
                                                </div>

                                                <?php $dash_activity_alert_count++; $dabc_count++; } ?>


                                            </div>
                                            
                                            <div class="ps__rail-x" style="left: 0px; bottom: 0px;">
                                                <div class="ps__thumb-x" tabindex="0" style="left: 0px; width: 0px;"></div>
                                            </div>

                                            <div class="ps__rail-y" style="top: 0px; height: 200px; right: -2px;">
                                                <div class="ps__thumb-y" tabindex="0" style="top: 0px; height: 40px;"></div>
                                            </div>

                                        </div>
                                        
                                    <?php } ?>
                                    </div>
                                </div>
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
    $(document).ready(function()
    {
        calculate_micro_balance_sheet_amounts();
    });
</script>