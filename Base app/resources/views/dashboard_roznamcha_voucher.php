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

                    $overall_safe_balance = $safe_overall + $hawala_overall;
                ?>
                <span class="english-text" style="color: #fff; font-weight: 900 !important; margin-top: 7px; display: block;"><?= number_format((float)$overall_safe_balance, 0); ?></span>
            </td>
        <?php }} ?>
    </tr>

    <tr>
        <td class="safe-td" style="background: #f10c25 !important; text-align: center !important; border-radius: 6px !important; color: #fff !important; font-weight: 900 !important; font-size: 20px !important;"><span class="pashto-text"><?= _lang($__language,'roznamcha__listing_cash_thead_yesterday_cash'); ?>   </span></td>
        <?php foreach($currencies as $currency){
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

                    $yesterday_safe_balance = $safe_yesterday + $hawala_yesterday;
                ?>
                <span class="english-text" style="color: #fff; font-weight: 900 !important; margin-top: 7px; display: block;"><?= number_format((float)$yesterday_safe_balance, 0); ?></span>
            </td>
        <?php }} ?>
    </tr>
</table>
<!-- safe balance row -->

<table style="width: 100%;" class="table table-bordered">
    <tr>
        <td style="width: 50%; text-align: center; padding: 0 !important;">
            <strong class="roz-print-head" style="font-size: 30px;"><?= _lang($__language,'roznamcha__listing_table_title_credit_part'); ?></strong>
            <table style="width: 100%;">
                <thead>
                    <tr>
                        <th class="roz-table-data-th" style="width: 3%; font-size: 16px; background: #181C32 !important; color: #fff !important; padding: 3px;"><?= _lang($__language,'roznamcha__listing_table_credit_thead_number'); ?></th>
                        <th class="roz-table-data-th" style="width: 30%; font-size: 16px; background: #181C32 !important; color: #fff !important; padding: 3px;"><?= _lang($__language,'roznamcha__listing_table_credit_thead_details'); ?></th>
                        <?php foreach($currencies as $currency){
                            if($currency['is_hide'] == 'no'){
                        ?>
                            <th class="roz-table-data-th" style="width: 9%; font-size: 16px; background: #181C32 !important; color: #fff !important; padding: 3px;"><?php echo $currency['name']; ?></th>
                        <?php }} ?>
                    </tr>

                    <tbody>
                        <?php 
                            $sr_cre = 1;
                            $credit_total_array = array();
                            $del_link_name = '';
                            foreach($credits as $row){
                                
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
                                if(empty($row['credit']) OR $row['credit'] == 0){continue;}
                                // setting delete link
                        ?>
                        <tr style="height: 42px !important; max-height: 42px !important;">
                            <td class="roz-table-data" style="font-weight: 900; padding-right: 0 !important; padding-left: 0 !important; padding-top: 0px !important; padding-bottom: 0px !important; font-size: 12px;">
                                <?php echo $sr_cre++; ?>
                            </td>
                            <td class="roz-table-data" style="font-weight: 900; padding-right: 0 !important; padding-left: 0 !important; padding-top: 0px !important; padding-bottom: 0px !important; font-size: 12px;"><?php echo mb_substr($row['description'],0,70,'UTF-8'); ?></td>
                            <?php foreach($currencies as $currency){
                                if($currency['is_hide'] == 'no'){
                            ?>
                                <td class="roz-table-data" style="font-weight: 900; padding-right: 0 !important; padding-left: 0 !important; padding-top: 0px !important; padding-bottom: 0px !important; font-size: 12px; color: <?= $font_styling['credit_text_color']; ?> !important;">
                                    <?php if($currency['uid'] == $row['currency']){echo number_format((float)$row['credit'], 0); $credit_total_array[$currency['uid']][] = $row['credit'];}?>
                                    <?php if($currency['uid'] == $row['currency']){ ?>
                                        <input class="show_hide_class show_none" type="checkbox" data-val="<?php if($currency['uid'] == $row['currency']){echo $row['credit'];}?>" name="roz_credit_checkbox" style="width: 7px; height: 7px;">
                                    <?php } ?>
                                </td>
                            <?php }} ?>
                        </tr>
                        <?php } ?>
                        <tr style="height: 42px !important; max-height: 42px !important;">
                            <td class="roz-table-data" style="font-weight: 900; padding-right: 0 !important; padding-left: 0 !important; padding-top: 0px !important; padding-bottom: 0px !important; font-size: 12px;"></td>
                            <td class="roz-table-data" style="font-weight: 900; padding-right: 0 !important; padding-left: 0 !important; padding-top: 0px !important; padding-bottom: 0px !important; font-size: 12px;"><strong style="color: <?= $font_styling['credit_text_color']; ?> !important; font-size: 19px; font-weight: 800;"><?= _lang($__language,'roznamcha__listing_table_thead_total'); ?></strong></td>
                            <?php foreach($currencies as $currency){
                                if($currency['is_hide'] == 'no'){
                            ?>
                                <td class="roz-table-data" style=" font-weight: 900; padding-right: 0 !important; padding-left: 0 !important; padding-top: 0px !important; padding-bottom: 0px !important; font-size: 12px; color: <?= $font_styling['credit_text_color']; ?> !important;">
                                    <?php 
                                        if(array_key_exists($currency['uid'], $credit_total_array))
                                        {
                                            echo number_format((float)array_sum($credit_total_array[$currency['uid']]), 0);
                                        }
                                    ?>
                                </td>
                            <?php }} ?>
                        </tr>
                    </tbody>
                </thead>
            </table>
        </td>
        <td style="width: 50%; text-align: center;padding: 0px !important;">
            <strong class="roz-print-head" style="font-size: 30px;"><?= _lang($__language,'roznamcha__listing_table_title_debit_part'); ?></strong>
            <table style="width: 100%;">
                <thead>
                    <tr>
                        <th class="roz-table-data-th" style="width: 3%; font-size: 16px;background: #181C32 !important; color: #fff !important; padding: 3px;"><?= _lang($__language,'roznamcha__listing_table_debit_thead_number'); ?></th>
                        <th class="roz-table-data-th" style="width: 37%; font-size: 16px;background: #181C32 !important; color: #fff !important; padding: 3px;"><?= _lang($__language,'roznamcha__listing_table_debit_thead_details'); ?></th>
                        <?php foreach($currencies as $currency){
                            if($currency['is_hide'] == 'no'){
                        ?>
                            <th class="roz-table-data-th" style="width: 9%; font-size: 16px;background: #181C32 !important; color: #fff !important; padding: 3px;"><?php echo $currency['name']; ?></th>
                        <?php }} ?>
                    </tr>

                    <tbody>
                        <?php 
                            $sr_db = 1;
                            $debit_total_array = array();
                            $del_link_name = '';
                            foreach($debits as $row){
                                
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
                                if(empty($row['debit']) OR $row['debit'] == 0){continue;}
                                // setting delete link
                        ?>
                        <tr style="height: 42px !important; max-height: 42px !important;">
                            <td class="roz-table-data" style="font-weight: 900; padding-right: 0 !important; padding-left: 0 !important; padding-top: 0px !important; padding-bottom: 0px !important; font-size: 12px;">
                                <?php echo $sr_db++; ?>
                            </td>
                            <td class="roz-table-data" style="font-weight: 900; padding-right: 0 !important; padding-left: 0 !important; padding-top: 0px !important; padding-bottom: 0px !important; font-size: 12px;"><?php echo mb_substr($row['description'],0,70,'UTF-8');//substr($row['description'],50); ?></td>
                            <?php foreach($currencies as $currency){
                                if($currency['is_hide'] == 'no'){
                            ?>
                                <td class="roz-table-data" style="font-weight: 900; padding-right: 0 !important; padding-left: 0 !important; padding-top: 0px !important; padding-bottom: 0px !important; font-size: 12px; color: <?= $font_styling['debit_text_color']; ?> !important;">
                                    <?php if($currency['uid'] == $row['currency']){echo number_format((float)$row['debit'], 0); $debit_total_array[$currency['uid']][] = $row['debit'];}?>
                                    <?php if($currency['uid'] == $row['currency']){ ?>
                                        <input class="show_hide_class show_none" type="checkbox" data-val="<?php if($currency['uid'] == $row['currency']){echo $row['debit'];}?>" name="roz_debit_checkbox" style="width: 7px; height: 7px;">
                                    <?php } ?>
                                </td>
                            <?php }} ?>
                        </tr>
                        <?php } ?>

                        <tr style="height: 42px !important; max-height: 42px !important;">
                            <td class="roz-table-data" style="font-weight: 900; padding-right: 0 !important; padding-left: 0 !important; padding-top: 0px !important; padding-bottom: 0px !important; font-size: 12px;"></td>
                            <td class="roz-table-data" style="font-weight: 900; padding-right: 0 !important; padding-left: 0 !important; padding-top: 0px !important; padding-bottom: 0px !important; font-size: 12px;"><strong style="color: <?= $font_styling['debit_text_color']; ?> !important; font-size: 19px; font-weight: 800;"><?= _lang($__language,'roznamcha__listing_table_thead_total'); ?></strong></td>
                            <?php foreach($currencies as $currency){
                                if($currency['is_hide'] == 'no'){
                            ?>
                                <td class="roz-table-data" style="font-weight: 900; padding-right: 0 !important; padding-left: 0 !important; padding-top: 0px !important; padding-bottom: 0px !important; font-size: 12px; color: <?= $font_styling['debit_text_color']; ?> !important;">
                                    <?php 
                                        if(array_key_exists($currency['uid'], $debit_total_array))
                                        {
                                            echo number_format((float)array_sum($debit_total_array[$currency['uid']]), 0);
                                        }
                                    ?>
                                </td>
                            <?php }} ?>
                        </tr>
                    </tbody>
                </thead>
            </table>
        </td>
    </tr>    
</table>