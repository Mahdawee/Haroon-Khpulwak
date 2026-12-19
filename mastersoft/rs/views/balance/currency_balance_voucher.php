<style type="text/css">

    .header-fixed.subheader-fixed.subheader-enabled .wrapper {
        padding-top: 50px;
    }
    .card.card-custom > .card-body {
        padding: 0.5rem 1rem !important;
    }
    th{padding-top: 0.6rem !important; padding-bottom: 0.6rem !important;}
    td{padding-top: 0.4rem !important; padding-bottom: 0.4rem !important;}

    #kt_header{display: none;}
    #kt_wrapper{width: 100%; margin: 0 auto; padding: 0; background: #fff; }
    #kt_aside{display: none !important;}
    #kt_header_mobile{display: none !important;}
    #kt_footer{display: none !important;}
    #kt_scrolltop{display: none;}
    .bd-widgets-row{text-align: center;}
    @media print { 
        ::-webkit-scrollbar { display: none; }
        th{font-weight: 900 !important; font-size: 24px !important;}
        td{font-weight: 900 !important; font-size: 17px !important;}
        .custom-td{font-size: 20px !important;}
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
                            <div class="row" style="margin-top: 6px;">
                                <div class="col-md-12 text-center" style="text-align: center;">
                                    <img style="width: 100%;" src="<?php echo get_branch_voucher(); ?>" alt="banner" />
                                </div>
                            </div>

                            <h1 class="text-center"><?= _lang($__language,'credit_debit_balance_sheet__title'); ?></h1>


                            <table class="table table-bordered" style="width: 100%;">
                                <thead>
                                    <tr class="text-center">
                                        <th style="background: #181c32 !important; color: #fff !important;"><?= _lang($__language,'credit_debit_balance_sheet__thead_serial_number'); ?></th>
                                        <th style="background: #181c32 !important; color: #fff !important;"><?= _lang($__language,'credit_debit_balance_sheet__thead_account'); ?></th>
                                        <th style="background: #181c32 !important; color: #fff !important;"><?= _lang($__language,'credit_debit_balance_sheet__thead_credit'); ?></th>
                                        <th style="background: #181c32 !important; color: #fff !important;"><?= _lang($__language,'credit_debit_balance_sheet__thead_debit'); ?></th>
                                        <th style="background: #181c32 !important; color: #fff !important;"><?= _lang($__language,'credit_debit_balance_sheet__thead_balance'); ?></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                        $sr_num = 1;
                                        $credit = array();
                                        $debit = array();
                                        $balance = array();
                                        $balance_filter = 0;
                                        foreach($pageData['calculations'] as $row){
                                            if($row['uid'] != $company){
                                                if($row['balance'] != 0){
                                                    // filters of positve and negative amounts
                                                    if($is_filter == 'yes')
                                                    {
                                                        if($row['balance'] >= 0)
                                                        {
                                                            if($row['balance'] < $positive_filter_amounts){ continue; }
                                                        }
                                                        else
                                                        {
                                                            if($row['balance'] > $negative_filter_amounts){ continue; }
                                                        }

                                                        $balance_filter = $row['balance'];
                                                    }

                                                    $credit[] = $row['credit'];
                                                    $debit[] = $row['debit'];
                                                    $balance[] = $row['balance'];
                                                    if($is_filter == 'yes'){if($balance_filter == 0){continue;}}
                                    ?>
                                    <tr class="text-center">
                                        <td><?= $sr_num++; ?></td>
                                        <td><?= $row['account']." (".customer_name($row['uid']).")";?></td>
                                        <td style="font-weight: 900; font-size: 15px; color: <?= $font_styling['credit_text_color']; ?> !important;"><?= currency_symbol($currency)." ".number_format((float)$row['credit'], 2);?></td>
                                        <td style="font-weight: 900; font-size: 15px; color: <?= $font_styling['debit_text_color']; ?> !important;"><?= currency_symbol($currency)." ".number_format((float)$row['debit'], 2);?></td>
                                        <td style="font-weight: 900; font-size: 15px; color: <?= $font_styling['balance_color']; ?> !important;"><?= currency_symbol($currency)." ".number_format((float)$row['balance'], 2);?></td>
                                    </tr>
                                    <?php }}} ?>
                                    <tr class="text-center">
                                        <td class="custom-td" style="font-weight: 900; font-size: 15px;" colspan="2"><?= _lang($__language,'credit_debit_balance_sheet__thead_total'); ?></td>
                                        <td class="custom-td" style="font-weight: 900; font-size: 15px; color: <?= $font_styling['credit_text_color']; ?> !important;"><?= number_format((float)array_sum($credit), 2); ?></td>
                                        <td class="custom-td" style="font-weight: 900; font-size: 15px; color: <?= $font_styling['debit_text_color']; ?> !important;"><?= number_format((float)array_sum($debit), 2); ?></td>
                                        <td class="custom-td" style="font-weight: 900; font-size: 15px; color: <?= $font_styling['balance_color']; ?> !important;"><?= number_format((float)array_sum($balance), 2); ?></td>
                                    </tr>
                                    <tr class="text-center">
                                        <td class="custom-td" style="font-weight: 900; font-size: 15px;" colspan="2"><?= _lang($__language,'credit_debit_balance_sheet__thead_cash_in_hand'); ?></td>
                                        <td class="custom-td" style="font-weight: 900; font-size: 15px;"></td>
                                        <td class="custom-td" style="font-weight: 900; font-size: 15px;"></td>
                                        <td class="custom-td" style="font-weight: 900; font-size: 15px; color: <?php if(($pageData['safe']['safe'] + $hawala) < 0){echo $font_styling['debit_text_color'].' !important;';}else{echo $font_styling['credit_text_color'].' !important';}?>"><?= number_format((float)$pageData['safe']['safe']  + $hawala, 2); ?></td>
                                    </tr>
                                </tbody>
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
