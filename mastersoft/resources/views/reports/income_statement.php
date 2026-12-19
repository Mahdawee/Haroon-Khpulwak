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
                                    <a href="javascript:void(0);" class="btn btn-success btn-shadow font-weight-bold income-statement-filter-btn">
                                        <i class="flaticon-search-1"></i>
                                        <?= _lang($__language,'income_statement_report__button_date_filter'); ?>
                                    </a>

                                    <a href="javascript:void(0);" onclick="window.print()" class="btn btn-primary btn-shadow font-weight-bold">
                                        <i class="flaticon2-print"></i>
                                        <?= _lang($__language,'income_statement_report__button_print'); ?>
                                    </a>
                                </div>
                            </div>
                            <!-- top buttons row -->

                            <!-- date filters row -->
                            <form action="<?php echo url('/reports/income-statement'); ?>" class="income-statment-date-filter-row display-none mt-5 print-hide-item">
                                <div class="row clearfix">
                                    <div class="col-md-10">
                                        <div class="row clearfix">
                                            <div class="col-md-6">
                                                <?php
                                                if($calendar == 'english'){ ?>
                                                    <div class="form-group">
                                                        <label><?= _lang($__language,'income_statement_report__form_filter_from'); ?></label>
                                                        <input type="date" name="from" value="<?= $start_date; ?>" placeholder="<?= _lang($__language,'income_statement_report__form_filter_from'); ?>" class="form-control">
                                                    </div>
                                                <?php } else{?>
                                                    <div class="form-group">
                                                        <label><?= _lang($__language,'income_statement_report__form_filter_from'); ?></label>
                                                        <input type="text" name="from" value="<?= $start_date; ?>" placeholder="<?= _lang($__language,'income_statement_report__form_filter_from'); ?>" class="form-control persian-date">
                                                    </div>
                                                <?php } ?>
                                            </div>
                                            <div class="col-md-6">
                                                <?php
                                                if($calendar == 'english'){ ?>
                                                    <div class="form-group">
                                                        <label><?= _lang($__language,'income_statement_report__form_filter_to'); ?></label>
                                                        <input type="date" name="to" value="<?= $end_date; ?>" placeholder="<?= _lang($__language,'income_statement_report__form_filter_to'); ?>" class="form-control">
                                                    </div>
                                                <?php } else{?>
                                                    <div class="form-group">
                                                        <label><?= _lang($__language,'income_statement_report__form_filter_to'); ?></label>
                                                        <input type="text" name="to" value="<?= $end_date; ?>" placeholder="<?= _lang($__language,'income_statement_report__form_filter_to'); ?>" class="form-control persian-date">
                                                    </div>
                                                <?php } ?>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-2 mt-6">
                                        <div class="form-group">                             
                                            <input type="submit" class="btn btn-success btn-shadow font-weight-bold" value="<?= _lang($__language,'income_statement_report__form_filter_search'); ?>"/>
                                        </div>
                                    </div>
                                </div>
                            </form>

                            <h1 class="text-center"><?= _lang($__language,'income_statement_report__title_incomes'); ?></h1>

                            <table class="table table-bordered">
                                <thead>
                                    <tr class="text-center">
                                        <th style="width: 15px; background: #d6f5ff !important; border-bottom: 1px solid #000 !important;"><?= _lang($__language,'income_statement_report__table_incomes_thead_sr_no'); ?></th>
                                        <th style="width: 400px; background: #d6f5ff !important; border-bottom: 1px solid #000 !important;"><?= _lang($__language,'income_statement_report__table_incomes_thead_description'); ?></th>
                                        <?php foreach($currencies as $row){?>
                                            <th style="background: #d6f5ff !important; border-bottom: 1px solid #000 !important;"><?= $row['name']; ?></th>
                                        <?php } ?>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                        $total_incomes = [];
                                        $total_expenses = [];
                                    ?>
                                    <tr class="text-center" style="border: 1px solid #000 !important;">
                                        <td style="border: 1px solid #000 !important;">1</td>
                                        <td style="border: 1px solid #000 !important;"><?= _lang($__language,'income_statement_report__table_incomes_thead_incomes_of_exchange'); ?></td>
                                        <?php 
                                        foreach($currencies as $row){
                                            if(!array_key_exists($row['uid'], $total_incomes)){ $total_incomes[$row['uid']] = []; }
                                            $currency_exchange = isset($pageData['currency_exchanges'][$row['uid']]['balance']) ? $pageData['currency_exchanges'][$row['uid']]['balance'] : 0;
                                            $total_incomes[$row['uid']][] = $currency_exchange;
                                        ?>
                                            <td style="border: 1px solid #000 !important;"><?= amount_number_format($currency_exchange); ?></td>
                                        <?php } ?>
                                    </tr>
                                    <tr class="text-center" style="border: 1px solid #000 !important;">
                                        <td style="border: 1px solid #000 !important;">2</td>
                                        <td style="border: 1px solid #000 !important;"><?= _lang($__language,'income_statement_report__table_incomes_thead_incomes_of_commission'); ?></td>
                                        <?php foreach($currencies as $row){
                                            $currency_commission = isset($pageData['currency_commissions'][$row['uid']]['balance']) ? $pageData['currency_commissions'][$row['uid']]['balance'] : 0;
                                            $total_incomes[$row['uid']][] = $currency_commission;
                                        ?>
                                            <td style="border: 1px solid #000 !important;"><?= amount_number_format($currency_commission); ?></td>
                                        <?php } ?>
                                    </tr>
                                    <tr class="text-center">
                                        <td colspan="2" style="background: #efeeee !important;"><?= _lang($__language,'income_statement_report__table_incomes_thead_total_income'); ?></td>
                                        <?php foreach($currencies as $row){
                                            $currency_income_total = isset($total_incomes[$row['uid']]) ? array_sum($total_incomes[$row['uid']]) : 0;
                                        ?>
                                            <td style="background: #37c73c !important;"><?= amount_number_format($currency_income_total); ?></td>
                                        <?php } ?>
                                    </tr>
                                </tbody>
                            </table>


                            <h1 class="text-center"><?= _lang($__language,'income_statement_report__title_expenses'); ?></h1>

                            <table class="table table-bordered">
                                <thead>
                                    <tr class="text-center">
                                        <th style="width: 15px; background: #d6f5ff !important; border-bottom: 1px solid #000 !important;"><?= _lang($__language,'income_statement_report__table_expenses_thead_sr_no'); ?></th>
                                        <th style="width: 400px; background: #d6f5ff !important; border-bottom: 1px solid #000 !important;"><?= _lang($__language,'income_statement_report__table_expenses_thead_description'); ?></th>
                                        <?php foreach($currencies as $row){?>
                                            <th style="background: #d6f5ff !important; border-bottom: 1px solid #000 !important;"><?= $row['name']; ?></th>
                                        <?php } ?>
                                    </tr>
                                </thead>
                                <tbody>

                                    <?php
                                    $sr = 1;
                                    $expense_types_data = isset($pageData['currency_wise_expense_categories']) ? $pageData['currency_wise_expense_categories'] : [];
                                    foreach($expense_types_data as $ex_row){
                                        $expense_type_name = isset($ex_row['name']) ? $ex_row['name'] : NULL;
                                    ?>
                                        <tr class="text-center">
                                            <td style="border: 1px solid #000 !important;"><?= $sr++; ?></td>
                                            <td style="border: 1px solid #000 !important;"><?= ucwords($expense_type_name); ?></td>
                                            <?php foreach($currencies as $row){
                                                if(!array_key_exists($row['uid'], $total_expenses)){ $total_expenses[$row['uid']] = []; }
                                                $currency_expense_amount = isset($ex_row['records'][$row['uid']]['amount']) ? $ex_row['records'][$row['uid']]['amount'] : 0;
                                                $total_expenses[$row['uid']][] = $currency_expense_amount;
                                            ?>
                                                <td style="border: 1px solid #000 !important;"><?= amount_number_format($currency_expense_amount); ?></td>
                                            <?php } ?>
                                        </tr>
                                    <?php } ?>
                                    
                                    <tr class="text-center">
                                        <td colspan="2" style="background: #efeeee !important;"><?= _lang($__language,'income_statement_report__table_expenses_thead_total_expenses'); ?></td>
                                        <?php foreach($currencies as $row){
                                            $currency_expense_total = isset($total_expenses[$row['uid']]) ? array_sum($total_expenses[$row['uid']]) : 0;
                                        ?>
                                            <td style="background: #ff9776 !important;"><?= amount_number_format($currency_expense_total); ?></td>
                                        <?php } ?>
                                    </tr>
                                </tbody>
                            </table>

                            <table class="table table-bordered">
                                    
                                    <tr class="text-center">
                                        <td colspan="2" rowspan="2" style="width: 160px; background: #f1ffe0 !important; vertical-align: middle;"><?= _lang($__language,'income_statement_report__table_net_income'); ?></td>
                                        <?php foreach($currencies as $row){?>
                                            <td style="background: #f1ffe0 !important;"><?= $row['name']; ?></td>
                                        <?php } ?>
                                    </tr>
                                    <tr class="text-center">
                                        <?php 
                                        foreach($currencies as $row){
                                            $currency_income_amount = isset($total_incomes[$row['uid']]) ? array_sum($total_incomes[$row['uid']]) : 0;
                                            $currency_expense_amount = isset($total_expenses[$row['uid']]) ? array_sum($total_expenses[$row['uid']]) : 0;
                                            $currency_net_income = $currency_income_amount - $currency_expense_amount;
                                        ?>
                                            <td style="background: #96ceff !important;"><?= amount_number_format($currency_net_income); ?></td>
                                        <?php } ?>
                                    </tr>
                            </table>

                            <table style="width: 100%; margin-top: 50px;">
                                <tr>
                                    <td style="width: 50%; font-weight: 600;">
                                        <?= _lang($__language,'income_statement_report__thead_print_date'); ?>
                                        <?= display_true_date(date('Y-m-d')); ?>
                                    </td>
                                    <td style="width: 50%; font-weight: 600;">
                                        <?= _lang($__language,'income_statement_report__thead_authorized_signature'); ?>--------------------------------------------
                                    </td>
                                </tr>
                                <tr>
                                    <td style="width: 50%; font-weight: 600;">
                                        <?= _lang($__language,'income_statement_report__thead_print_time'); ?>
                                        <?= date('h:i:s a'); ?>
                                    </td>
                                    <td style="width: 50%; font-weight: 600;">
                                    </td>
                                </tr>
                                <tr>
                                    <td style="width: 50%; font-weight: 600;">
                                        <?= _lang($__language,'income_statement_report__thead_print_by'); ?>
                                        <?= active_user_name(); ?>
                                    </td>
                                    <td style="width: 50%; font-weight: 600;">
                                        <?= _lang($__language,'income_statement_report__thead_ceo_signature'); ?>---------------------------------------------------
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
