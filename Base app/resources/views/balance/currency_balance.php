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

                            <form action="<?php echo url('/balance/currency_balance');?>">
                                <div class="row" style="margin: 20px auto;">
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <select class="chosen-select form-control customSelect" name="balance_currency">
                                                <?php foreach($currencies as $currncy):?>
                                                <option <?php if($currency == $currncy['uid']){echo "selected='selected'";}?> value="<?php echo $currncy['uid']; ?>"><?php echo $currncy['name']; ?></option>
                                            <?php endforeach;?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <input type="text" name="from_account" value="<?= $from_account; ?>" class="form-control" placeholder="<?= _lang($__language,'credit_debit_balance_sheet__filters_from_account'); ?>">
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <input type="text" name="to_account" value="<?= $to_account; ?>" class="form-control" placeholder="<?= _lang($__language,'credit_debit_balance_sheet__filters_to_account'); ?>">
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <input type="text" name="positive_filter_amounts" value="<?= $positive_filter_amounts; ?>" class="form-control" placeholder="<?= _lang($__language,'credit_debit_balance_sheet__filters_positive_sign_placeholder'); ?>">
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <input type="text" name="negative_filter_amounts" value="<?= $negative_filter_amounts; ?>" class="form-control" placeholder="<?= _lang($__language,'credit_debit_balance_sheet__filters_negative_sign_placeholder'); ?>">
                                        </div>
                                    </div>
                                    <div class="col-md-1">
                                        <button type="submit" class="btn btn-dark"><?= _lang($__language,'credit_debit_balance_sheet__filters_search_btn'); ?></button>
                                    </div>
                                    <div class="col-md-1 text-right">            
                                        <a target="_blank" href="<?= url('/balance/currency_balance_voucher').'?balance_currency='.$currency.'&positive_filter_amounts='.$positive_filter_amounts.'&negative_filter_amounts='.$negative_filter_amounts.'&from_account='.$from_account.'&to_account='.$to_account; ?>" class="btn btn-icon btn-sm btn-bg-light btn-icon-dark btn-hover-dark"><i class="flaticon2-print"></i></a>
                                    </div>
                                </div>
                            </form>


                            <h1 class="text-center"><?= _lang($__language,'credit_debit_balance_sheet__title'); ?></h1>


                            <div class="table-responsive" style="margin-top: 10px;">
                                <table class="table table-bordered table-head-custom table-checkable custom-datatable-long">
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
                                            <td></td>
                                            <td style="font-weight: 900; font-size: 15px;"><?= _lang($__language,'credit_debit_balance_sheet__thead_total'); ?></td>
                                            <td style="font-weight: 900; font-size: 15px; color: <?= $font_styling['credit_text_color']; ?> !important;"><?= number_format((float)array_sum($credit), 2); ?></td>
                                            <td style="font-weight: 900; font-size: 15px; color: <?= $font_styling['debit_text_color']; ?> !important;"><?= number_format((float)array_sum($debit), 2); ?></td>
                                            <td style="font-weight: 900; font-size: 15px; color: <?= $font_styling['balance_color']; ?> !important;"><?= number_format((float)array_sum($balance), 2); ?></td>
                                        </tr>
                                        <tr class="text-center">
                                            <td></td>
                                            <td style="font-weight: 900; font-size: 15px;"><?= _lang($__language,'credit_debit_balance_sheet__thead_cash_in_hand'); ?></td>
                                            <td style="font-weight: 900; font-size: 15px;"></td>
                                            <td style="font-weight: 900; font-size: 15px;"></td>
                                            <td style="font-weight: 900; font-size: 15px; color: <?php if(($pageData['safe']['safe'] + $hawala) < 0){echo $font_styling['debit_text_color'].' !important;';}else{echo $font_styling['credit_text_color'].' !important';}?>"><?= number_format((float)$pageData['safe']['safe'] + $hawala, 2); ?></td>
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
