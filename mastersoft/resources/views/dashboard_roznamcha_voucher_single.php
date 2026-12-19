<style type="text/css">
    #kt_header{display: none;}
    #kt_wrapper{width: 100%; margin: 0 auto; padding: 0; background: #fff; }
    #kt_aside{display: none !important;}
    #kt_header_mobile{display: none !important;}
    #kt_footer{display: none !important;}
    #kt_scrolltop{display: none;}
    @media print { 
        .table.table-hover.theme-color.statement_table th {
            -webkit-print-color-adjust:exact;
        }
        .pashto-text{font-size: 32px !important; font-weight: 900 !important;}
        .english-text{font-size: 22px !important; font-weight: 900 !important;}
        .safe-td{border-radius: 6px !important;}
        .td-currency-text{font-size: 26px !important; font-weight: 800;}
        .roz-print-head{font-size: 36px !important; font-weight: 900; margin-bottom: 10px !important;}
        .roz-table-data-th{font-size: 18px !important; font-weight: 900 !important;}
        .roz-table-data{font-size: 13px !important; font-weight: 900 !important;}
    }
    .custom-safe-table td, .custom-safe-table th { padding: 0rem !important; }
    .custom-safe-table{margin-bottom: 0.1rem !important;}
    .header-fixed.subheader-fixed.subheader-enabled .wrapper{padding-top: 41px;}
    .container-fluid{padding: 0px 15px;}
    .card.card-custom > .card-header{min-height: 30px;}
    .card.card-custom > .card-body { padding: 0.3rem 0.45rem; }
    .roznamcha-textarea{border: none !important;}
    .roznamcha-textarea:focus{border: none !important; outline: none !important;}
    .roznamcha-textarea:active{border: none !important; outline: none !important;}
    
</style>
<h3 class="text-center roz-print-head" style="width: 100%; margin: 0; margin-top: 4px; font-weight: 900; font-size: 24px;"><?= _lang($__language,'roznamcha__listing_title'); ?> </h3>

<!-- safe balance row -->
<table style="width: 100%; margin-bottom: 0px;" class="table table-bordered custom-safe-table">
    <tr>
        <td class="pashto-text" style="font-size: 17px; font-weight: 900; text-align: center !important;"><strong class="td-currency-text" style="font-size: 17px; font-weight: 900; text-align: center !important;"><?= _lang($__language,'roznamcha__listing_cash_thead_currency'); ?></strong></td>
        <?php foreach($currencies as $currency){
            if($currency['is_hide'] == 'no'){
        ?>
            <td style="font-size: 17px; font-weight: 900; text-align: center !important;"><strong class="td-currency-text" style="font-size: 16px; font-weight: 900; text-align: center !important;"><?php echo $currency['name']; ?></strong></td>
        <?php }} ?>
    </tr>

    <tr>
        <td class="safe-td" style="background: #560ee8 !important; text-align: center !important; border-radius: 6px !important; color: #fff !important; font-weight: 900 !important; font-size: 20px !important;"><span class="pashto-text"><?= _lang($__language,'roznamcha__listing_cash_thead_all_cash'); ?>  </span></td>
        <?php foreach($currencies as $currency){
            if($currency['is_hide'] == 'no'){
        ?>
            <td class="safe-td" style="background: #560ee8 !important; text-align: center !important; border-radius: 6px !important; color: #fff !important;">
                <?php
                    if(array_key_exists($currency['uid'], $balance['safe_overall']))
                    {
                        $safe_overall = $balance['safe_overall'][$currency['uid']];
                    }
                    else
                    {
                        $safe_overall = 0;
                    }

                    if(array_key_exists($currency['uid'], $balance['hawala_overall']))
                    {
                        $hawala_overall = $balance['hawala_overall'][$currency['uid']];
                    }
                    else
                    {
                        $hawala_overall = 0;
                    }

                    if(array_key_exists($currency['uid'], $balance['hawala_overall_channel']))
                    {
                        $hawala_overall_channel = $balance['hawala_overall_channel'][$currency['uid']];
                    }
                    else
                    {
                        $hawala_overall_channel = 0;
                    }

                    $overall_safe_balance = $safe_overall + $hawala_overall;
                ?>
                <span class="english-text" style="color: #fff; font-weight: 900 !important; margin-top: 7px; display: block;"><?= number_format((float)$overall_safe_balance, 0); ?></span>
            </td>
        <?php }} ?>
    </tr>

    <tr>
        <td class="safe-td" style="background: #f10c25 !important; text-align: center !important; border-radius: 6px !important; color: #fff !important; font-weight: 900 !important; font-size: 20px !important;"><span class="pashto-text"><?= _lang($__language,'roznamcha__listing_cash_thead_yesterday_cash'); ?>   </span></td>
        <?php 
        $roznamcha_total_debits = [];
        $roznamcha_total_credits = [];
        foreach($currencies as $currency){
            if($currency['is_hide'] == 'no'){
        ?>
            <td class="safe-td" style="background: #f10c25 !important; text-align: center !important; border-radius: 6px !important; color: #fff !important;">
                <?php
                    if(array_key_exists($currency['uid'], $balance['safe_yesterday']))
                    {
                        $safe_yesterday = $balance['safe_yesterday'][$currency['uid']];
                    }
                    else
                    {
                        $safe_yesterday = 0;
                    }

                    if(array_key_exists($currency['uid'], $balance['hawala_yesterday']))
                    {
                        $hawala_yesterday = $balance['hawala_yesterday'][$currency['uid']];
                    }
                    else
                    {
                        $hawala_yesterday = 0;
                    }

                    if(array_key_exists($currency['uid'], $balance['hawala_yesterday_channel']))
                    {
                        $hawala_yesterday_channel = $balance['hawala_yesterday_channel'][$currency['uid']];
                    }
                    else
                    {
                        $hawala_yesterday_channel = 0;
                    }

                    // $yesterday_safe_balance = $safe_yesterday + $hawala_yesterday - $hawala_yesterday_channel;
                    $yesterday_safe_balance = $safe_yesterday + $hawala_yesterday;
                    if(!array_key_exists($currency['uid'], $roznamcha_total_debits))
                    {
                        $roznamcha_total_debits[$currency['uid']] = [];
                    }
                    if(!array_key_exists($currency['uid'], $roznamcha_total_credits))
                    {
                        $roznamcha_total_credits[$currency['uid']] = [];
                    }

                    if($yesterday_safe_balance < 0)
                    {
                        $roznamcha_total_debits[$currency['uid']][] = $yesterday_safe_balance;
                    }
                    else
                    {
                        $roznamcha_total_credits[$currency['uid']][] = $yesterday_safe_balance;
                    }
                ?>
                <span class="english-text" style="color: #fff; font-weight: 900 !important; margin-top: 7px; display: block;"><?= number_format((float)$yesterday_safe_balance, 0); ?></span>
            </td>
        <?php }} ?>
    </tr>
</table>
<!-- safe balance row -->

<table class="table table-bordered" style="width: 100%;">
    <thead>
        <tr class="text-center">
            <th style="font-size: 16px !important; background: #181C32 !important; color: #fff !important; padding: 3px;"><?= _lang($__language,'roznamcha__listing_table_credit_thead_number'); ?></th>
            <th style="font-size: 16px !important; background: #181C32 !important; color: #fff !important; padding: 3px;"><?= _lang($__language,'roznamcha__listing_table_credit_thead_date'); ?></th>
            <th style="font-size: 16px !important; background: #181C32 !important; color: #fff !important; padding: 3px; width: 350px;"><?= _lang($__language,'roznamcha__listing_table_credit_thead_details'); ?></th>
            <th style="font-size: 16px !important; background: #181C32 !important; color: #fff !important; padding: 3px;"><?= _lang($__language,'roznamcha__listing_table_credit_thead_currency'); ?></th>
            <th style="font-size: 16px !important; background: #181C32 !important; color: #fff !important; padding: 3px;"><?= _lang($__language,'roznamcha__listing_table_credit_thead_debit'); ?></th>
            <th style="font-size: 16px !important; background: #181C32 !important; color: #fff !important; padding: 3px;"><?= _lang($__language,'roznamcha__listing_table_credit_thead_credit'); ?></th>
            <th style="font-size: 16px !important; background: #181C32 !important; color: #fff !important; padding: 3px;"><?= _lang($__language,'roznamcha__listing_table_credit_thead_balance'); ?></th>
            <th style="font-size: 16px !important; background: #181C32 !important; color: #fff !important; padding: 3px;"><?= _lang($__language,'roznamcha__listing_table_thead_by'); ?></th>
        </tr>

        <tbody>
            <?php 
                $sr_cre = 1;
                // $credit_total_array = array();
                // $debit_total_array = array();
                $del_link_name = '';
                $debits = [];
                $credits = [];
                $row_color = '#fff';
                foreach($entries as $row){
                    $debits[] = $row['debit'];
                    $credits[] = $row['credit'];
                    if(array_key_exists($row['module_uid'], $pending_hawala)){ continue; }
                    $currency_hide = array_key_exists($row['currency'], $currencies) ? $currencies[$row['currency']]['is_hide'] : 'no';                                                                
                    $customer_name = array_key_exists($row['customer'], $customers) ? $customers[$row['customer']]['firstname'] : NULL;
                    // setting delete link
                    if($row['module_name'] == 'Journal'){ $del_link_name = 'journal'; }
                    if($row['module_name'] == 'Exchange'){ $del_link_name = 'exchange'; }
                    if($row['module_name'] == 'Transaction'){ $del_link_name = 'transactions'; }
                    if($row['module_name'] == 'Sent Hawala'){ $del_link_name = 'sent_hawala'; }
                    if($row['module_name'] == 'Rec Hawala'){ $del_link_name = 'recieved_hawala'; }
                    if($row['module_name'] == 'Expenses'){ $del_link_name = 'expenses'; }
                    if($row['module_name'] == 'Sales'){ $del_link_name = 'sales'; }
                    if($row['module_name'] == 'Purchases'){ $del_link_name = 'purchases'; }
                    if($row['module_name'] == 'Cheque'){ $del_link_name = 'cheques'; }

                    if(!empty($row['debit']) AND $row['debit'] != 0)
                    {
                        $row_color = '#fce0e0';
                    }
                    if(!empty($row['credit']) AND $row['credit'] != 0)
                    {
                        $row_color = '#e1f9df';
                    }
                    // setting delete link
            ?>
            <tr style="height: 42px !important; max-height: 42px !important; text-align: center; background: <?= $row_color.' !important;'; ?>">
                <td style="font-weight: 900; background: <?= $row_color.' !important;'; ?> padding-right: 0 !important; padding-left: 0 !important; padding-top: 0px !important; padding-bottom: 0px !important; font-size: 12px !important;">
                    <?php echo $sr_cre++; ?>
                </td>
                <td style="font-weight: 900; background: <?= $row_color.' !important;'; ?> padding-right: 0 !important; padding-left: 0 !important; padding-top: 0px !important; padding-bottom: 0px !important; font-size: 12px !important;">
                    <?= display_true_date($row['statement_date']); ?>
                    <br>
                    <span class="badge badge-warning" style="color: #fff; font-weight: 900;">
                        <?php echo date("h:i:s a",strtotime($row['sorting_date_time'])); ?>
                    </span>    
                </td>
                <td style="font-weight: 900; background: <?= $row_color.' !important;'; ?> padding-right: 0 !important; padding-left: 0 !important; padding-top: 0px !important; padding-bottom: 0px !important; font-size: 12px !important;"><?php echo mb_substr($row['description'],0,70,'UTF-8'); ?></td>
                <td style="font-weight: 900; background: <?= $row_color.' !important;'; ?> padding-right: 0 !important; padding-left: 0 !important; padding-top: 0px !important; padding-bottom: 0px !important; font-size: 12px !important;">
                    <?= $row['currency_symbol']; ?>
                </td>

                <td style="font-weight: 900; background: <?= $row_color.' !important;'; ?> padding-right: 0 !important; padding-left: 0 !important; padding-top: 0px !important; padding-bottom: 0px !important; font-size: 12px !important; color: <?= $font_styling['debit_text_color']; ?> !important;">
                    <?php
                    if($row['debit'] != 0)
                    {
                        echo $row['currency_symbol'].' '.number_format((float)$row['debit'], 0);
                    }
                        if(!empty($row['currency']))
                        {
                            if(!array_key_exists($row['currency'], $debit_total_array))
                            {
                                $debit_total_array[$row['currency']] = array();
                            }
                            $debit_total_array[$row['currency']][] = $row['debit'];
                            $roznamcha_total_debits[$row['currency']][] = $row['debit'];
                        }
                    ?>
                    <input class="show_hide_class show_none" type="checkbox" data-val="<?php echo $row['debit'];?>" name="roz_debit_checkbox" style="width: 7px; height: 7px;">
                </td>

                <td style="font-weight: 900; background: <?= $row_color.' !important;'; ?> padding-right: 0 !important; padding-left: 0 !important; padding-top: 0px !important; padding-bottom: 0px !important; font-size: 12px !important; color: <?= $font_styling['credit_text_color']; ?> !important;">
                    <?php 
                    if($row['credit'] != 0)
                    {
                        echo $row['currency_symbol'].' '.number_format((float)$row['credit'], 0);
                    }
                        if(!empty($row['currency']))
                        {
                            if(!array_key_exists($row['currency'], $credit_total_array))
                            {
                                $credit_total_array[$row['currency']] = array();
                            }
                            $credit_total_array[$row['currency']][] = $row['credit'];
                            $roznamcha_total_credits[$row['currency']][] = $row['credit'];
                        }
                    ?>
                    <input class="show_hide_class show_none" type="checkbox" data-val="<?php echo $row['credit'];?>" name="roz_credit_checkbox" style="width: 7px; height: 7px;">
                </td>
                <?php
                    // $balance = array_sum($credits) - array_sum($debits);
                    $balance = array_sum($roznamcha_total_credits[$row['currency']]) - array_sum($roznamcha_total_debits[$row['currency']]);
                    if($balance < 0)
                    {
                        $balance_color = $font_styling['debit_text_color'].' !important;';
                    }
                    else
                    {
                        $balance_color = $font_styling['credit_text_color'].' !important;';
                    }
                ?>
                <td style="font-weight: 900; background: <?= $row_color.' !important;'; ?> padding-right: 0 !important; padding-left: 0 !important; padding-top: 0px !important; padding-bottom: 0px !important; font-size: 12px !important; color: <?= $balance_color; ?>">
                    <?php echo amount_number_format_0($balance); ?>
                </td>
                <td style="background: <?= $row_color.' !important;'; ?>"><?= $row['user_name']; ?></td>
            </tr>
            <?php } ?>
            <tr class="text-center" style="height: 42px !important; max-height: 42px !important;">
                <td style="font-weight: 900; padding-right: 0 !important; padding-left: 0 !important; padding-top: 0px !important; padding-bottom: 0px !important; font-size: 12px !important;"></td>
                <td style="font-weight: 900; padding-right: 0 !important; padding-left: 0 !important; padding-top: 0px !important; padding-bottom: 0px !important; font-size: 12px !important;"></td>
                <td style="font-weight: 900; padding-right: 0 !important; padding-left: 0 !important; padding-top: 0px !important; padding-bottom: 0px !important; font-size: 12px !important;"><strong style="color: #218838 !important; font-size: 19px; font-weight: 800;"><?= _lang($__language,'roznamcha__listing_table_thead_total'); ?></strong></td>
                <td></td>
                <td style=" font-weight: 900; padding-right: 0 !important; padding-left: 0 !important; padding-top: 0px !important; padding-bottom: 0px !important; font-size: 12px !important; color: <?= $font_styling['debit_text_color']; ?> !important;">
                    <?php 
                        if(!empty($roznamcha_total_debits))
                        {
                            foreach($roznamcha_total_debits as $r_cr => $drtotal){
                                echo currency_symbol($r_cr).' '.amount_number_format(array_sum($drtotal)).'<br>';
                            }
                        }
                    ?>
                </td>

                <td style=" font-weight: 900; padding-right: 0 !important; padding-left: 0 !important; padding-top: 0px !important; padding-bottom: 0px !important; font-size: 12px !important; color: <?= $font_styling['credit_text_color']; ?> !important;">
                    <?php 
                        if(!empty($roznamcha_total_credits))
                        {
                            foreach($roznamcha_total_credits as $r_cr => $crtotal){
                                echo currency_symbol($r_cr).' '.amount_number_format(array_sum($crtotal)).'<br>';
                            }
                        }
                    ?>
                </td>
                <td></td>
                <td></td>
            </tr>
        </tbody>
    </thead>
</table>