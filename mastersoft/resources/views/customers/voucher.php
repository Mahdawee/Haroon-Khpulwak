<style type="text/css">
    #kt_header_mobile{display: none !important;}
    #kt_scrolltop{display: none;}
    #kt_header{display: none;}
    #kt_wrapper{width: 100%; margin: 0 auto; padding: 0; background: #fff; }
    #kt_aside{display: none !important;}
    #kt_footer{display: none !important;}
    th{font-size: 20px !important; padding: 5px !important;}
    th,td{text-align: center !important; font-weight: 900 !important;}
    td{padding: 3px !important;}
    .custom-th{font-size: 16px !important;}

    @media print { 
        #kt_header_mobile{display: none !important;}
        #kt_scrolltop{display: none;}
        #kt_header{display: none;}
        #kt_wrapper{width: 100%; margin: 0 auto; padding: 0; background: #fff; }
        #kt_aside{display: none !important;}
        #kt_footer{display: none !important;}
        ::-webkit-scrollbar { display: none; }
        .h2-custom{font: 40px !important; font-weight: 900 !important;}
        th{font-size: 26px !important; padding: 5px !important;}
        th,td{text-align: center !important; font-weight: 900 !important;}
        .custom-th{font-size: 18px !important;}
        .branch_name{font-size: 28px !important; font-weight: 900;}
        td{font-size: 17px !important; font-weight: 600;}
    }
    
</style>

<?php
    $symbol = array_key_exists($currency, $currencies) ? $currencies[$currency]['symbol'] : NULL;
?>
<?php 
    $branch_id = user_branch_id();
    $branch_name = user_branch_name($branch_id);
?>

<div class="row voucher_banner" style="margin: 0;">
    <div class="col-md-12 text-center" style="text-align: center;">
        <img style="width: 100%;" src="<?php echo get_branch_voucher(); ?>" alt="banner" />
    </div>
</div>


<table style="width: 100%;">
    <tr>
        <td style="width: 33.33%;"><strong style="font-size: 20px;"><?= ucfirst($customer['firstname'])." ".ucfirst($customer['lastname']);?> </strong></td>
        <td style="width: 33.33%;"><strong><?= _lang($__language,'customer_statement__table_banner_title_currency'); ?>:&nbsp; </strong> <?= currency_name($currency); ?></td>
        <td style="width: 33.33%;"><strong><?= _lang($__language,'customer_statement__table_banner_title_date'); ?>:&nbsp; </strong> <?php echo persion_date(date("Y-m-d"))." | ". date("Y-m-d"); ?></td>
    </tr>
    <tr>
        <td style="width: 33.33%;"><strong><?= _lang($__language,'customer_statement__table_banner_title_address'); ?>:&nbsp; <?= $customer['address']; ?> </strong></td>
        <td style="width: 33.33%;"><strong><?= _lang($__language,'customer_statement__table_banner_title_email'); ?>:&nbsp;<?= $customer['email'];?></strong></td>
        <td style="width: 33.33%;"><strong><?= _lang($__language,'customer_statement__table_banner_title_mobile'); ?>:&nbsp; <?= $customer['phone'];?></strong></td>
    </tr>
</table>

<table class="table table-bordered theme-color statement_table">
    <thead>
        <tr>
            <th style="background: #181C32 !important; color: #fff !important;"><?= _lang($__language,'customer_statement__thead_serial_number'); ?></th>
            <th style="min-width: 90px; background: #181C32 !important; color: #fff !important;"><?= _lang($__language,'customer_statement__thead_date'); ?></th>
            <?php if($branch_customer == 'yes'){?>
            <?php if($module == 'Sent Hawala' OR $module == 'Rec Hawala' OR $module == ''){?>
                <th style="background: #181C32 !important; color: #fff !important;"><?= _lang($__language,'customer_statement__thead_sent_hawala_number'); ?></th>
                <th style="background: #181C32 !important; color: #fff !important;"><?= _lang($__language,'customer_statement__thead_received_hawala_number'); ?></th>
                <th style="background: #181C32 !important; color: #fff !important;"><?= _lang($__language,'customer_statement__thead_sender'); ?></th>
                <th style="background: #181C32 !important; color: #fff !important;"><?= _lang($__language,'customer_statement__thead_receiver'); ?></th>
            <?php }} ?>
            <th style="background: #181C32 !important; color: #fff !important;"><?= _lang($__language,'customer_statement__thead_details'); ?></th>
            <th style="background: #181C32 !important; color: #fff !important;"><?= _lang($__language,'customer_statement__thead_credit'); ?></th>
            <th style="background: #181C32 !important; color: #fff !important;"><?= _lang($__language,'customer_statement__thead_debit'); ?></th>
            <th style="background: #181C32 !important; color: #fff !important;"><?= _lang($__language,'customer_statement__thead_balance'); ?></th>
        </tr>
    </thead>
    <tbody>

        <?php 
        $sr_num = 1;
        $s_hawala_num = '';
        $r_hawala_num = '';
        $balance = 0;
        $credits = array();
        $debits = array();
        $row_color = '';
        $del_link_name = '';
        if($is_filter == 'no'){
            $credits[] = $old_balance_credit;
            $debits[] = $old_balance_debit;
            $balance = array_sum($credits) - array_sum($debits);
        ?>
            <tr style="color: <?= $row_color; ?>">
                <td><?= $sr_num++; ?></td>
                <?php if($branch_customer == 'yes'){?>
                        <?php if($module == 'Sent Hawala' OR $module == 'Rec Hawala' OR $module == ''){?>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                <?php }} ?>
                <td></td>
                <td><strong><?= _lang($__language,'customer_statement__thead_old_balance'); ?></strong></td>
                <td style="color: <?= $font_styling['credit_text_color']; ?> !important;"><?= $symbol." ".number_format((float)$old_balance_credit, 0); ?></td>
                <td style="color: <?= $font_styling['debit_text_color']; ?> !important;"><?= $symbol." ".number_format((float)$old_balance_debit, 0); ?></td>
                <td style="color: <?php if($balance < 0){ echo $font_styling['negative_balance_color'];}else{ echo $font_styling['positive_balance_color'];} ?> !important;" class='font-bold'><?= $symbol." ".number_format((float)$balance, 0); ?></td>
            </tr>
        <?php }?>
        <?php 
        foreach($customer_data as $row){
            if($row['credit'] != 0 || $row['debit'] != 0){
            $row_color = '';
            // setting delete link
            if($row['module_name'] == 'Journal'){ $del_link_name = 'journal'; }
            if($row['module_name'] == 'Exchange'){ $del_link_name = 'exchange'; }
            if($row['module_name'] == 'Transaction'){ $del_link_name = 'transactions'; }
            if($row['module_name'] == 'Sent Hawala')
            {
                $del_link_name = 'sent_hawala';
                $s_hawala_num = array_key_exists($row['module_uid'], $sent_hawala) ? $sent_hawala[$row['module_uid']]['hawala_num'] : NULL;
            }
            if($row['module_name'] == 'Rec Hawala')
            {
                $del_link_name = 'recieved_hawala';
                $r_hawala_num = array_key_exists($row['module_uid'], $rec_hawala) ? $rec_hawala[$row['module_uid']]['rec_hawala_num'] : NULL;
            }
            if($row['module_name'] == 'Expenses'){ $del_link_name = 'expenses'; }
            if($row['module_name'] == 'Sales'){ $del_link_name = 'sales'; }
            if($row['module_name'] == 'Purchases'){ $del_link_name = 'purchases'; }
            if($row['module_name'] == 'Cheque'){ $del_link_name = 'cheques'; }
            // setting delete link
            $credits[] = $row['credit'];
            $debits[] = $row['debit'];
            $balance = array_sum($credits) - array_sum($debits);
            if($row['module_name'] == 'Transaction')
            {
                $pending = check_if_transaction_pending($row['module_uid'],$row['customer']);
                if($pending == 'pending')
                {
                    $row_color = '#9a2409';
                }
            }
        ?>
            <tr style="color: <?= $row_color; ?>; background: <?= $row['color_code_statement'].' !important;'; ?>">
                <td style="background: <?= $row['color_code_statement'].' !important;'; ?>"><?= $sr_num++; ?></td>
                <td style="background: <?= $row['color_code_statement'].' !important;'; ?>">
                    <?= display_true_date($row['statement_date']); ?>
                    <br>
                    <span class="badge badge-warning" style="padding: 0.3em 0.3em; color: #fff; border: none;">
                        <?php echo date("h:i:s a",strtotime($row['sorting_date_time'])); ?>
                    </span> 
                </td>
                <?php if($branch_customer == 'yes'){?>
                <?php if($module == 'Sent Hawala' OR $module == 'Rec Hawala' OR $module == ''){?>
                    <td style="background: <?= $row['color_code_statement'].' !important;'; ?>"><?php  if($row['module_name'] == 'Sent Hawala'){ echo $s_hawala_num; } ?></td>
                    <td style="background: <?= $row['color_code_statement'].' !important;'; ?>"><?php  if($row['module_name'] == 'Rec Hawala'){ echo $r_hawala_num; } ?></td>
                    <td style="background: <?= $row['color_code_statement'].' !important;'; ?>">
                        <?php  if($row['module_name'] == 'Sent Hawala'){ echo array_key_exists($row['module_uid'], $sent_hawala) ? $sent_hawala[$row['module_uid']]['sender_name'] : NULL; } ?>
                        <?php  if($row['module_name'] == 'Rec Hawala'){ echo array_key_exists($row['module_uid'], $rec_hawala) ? $rec_hawala[$row['module_uid']]['sender_name'] : NULL; } ?>
                    </td>
                    <td style="background: <?= $row['color_code_statement'].' !important;'; ?>">
                        <?php  if($row['module_name'] == 'Sent Hawala'){ echo array_key_exists($row['module_uid'], $sent_hawala) ? $sent_hawala[$row['module_uid']]['reciever_name'] : NULL; } ?>
                        <?php  if($row['module_name'] == 'Rec Hawala'){ echo array_key_exists($row['module_uid'], $rec_hawala) ? $rec_hawala[$row['module_uid']]['reciever_name'] : NULL; } ?>
                    </td>
                <?php }} ?>
                <td style="background: <?= $row['color_code_statement'].' !important;'; ?>"><?= $row['description']; ?></td>
                <td style="background: <?= $row['color_code_statement'].' !important;'; ?> color: <?= $font_styling['credit_text_color']; ?> !important;"><?= $symbol." ".number_format((float)$row['credit'], 0); ?></td>
                <td style="background: <?= $row['color_code_statement'].' !important;'; ?> color: <?= $font_styling['debit_text_color']; ?> !important; "><?= $symbol." ".number_format((float)$row['debit'], 0); ?></td>
                <td style="background: <?= $row['color_code_statement'].' !important;'; ?> color: <?php if($balance < 0){ echo $font_styling['negative_balance_color'];}else{ echo $font_styling['positive_balance_color'];} ?> !important;" class='font-bold'><?= $symbol." ".number_format((float)$balance, 0); ?></td>
            </tr>
        <?php }} ?>
            <tr>
                <td></td>
                <td class="font-big" colspan="2"><?= _lang($__language,'customer_statement__thead_total'); ?></td>
                <?php if($branch_customer == 'yes'){?>
                        <?php if($module == 'Sent Hawala' OR $module == 'Rec Hawala' OR $module == ''){?>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                <?php }} ?>
                <td style="color: <?= $font_styling['credit_text_color']; ?> !important;"><?= $symbol." ".number_format((float)array_sum($credits), 0); ?></td>
                <td style="color: <?= $font_styling['debit_text_color']; ?> !important;"><?= $symbol." ".number_format((float)array_sum($debits), 0); ?></td>
                <td style="color: <?php if($balance < 0){ echo $font_styling['negative_balance_color'];}else{ echo $font_styling['positive_balance_color'];} ?> !important;" class='font-bold'><?= $symbol." ".number_format((float)$balance, 0); ?></td>
            </tr>
    </tbody>
</table>