<style type="text/css">
    /* This is what we are focused on */
    .table-wrapper{
      overflow-y: scroll;
      height: 465px;
    }

    .table-wrapper th{
        position: sticky;
        top: 0;
    }

    /* A bit more styling to make it look better */
    

    table{
      border-collapse: collapse;
      width: 100%;
    }

    th{
        background: #DDD;
    }

    td,th{
      padding: 4px;
      text-align: center;
    }
    th{font-size: 16px !important; font-weight: 900;}
    .card.card-custom > .card-body {
        padding: 0.5rem 1rem !important;
    }
    .header-fixed.subheader-fixed.subheader-enabled .wrapper {
        padding-top: 50px;
    }
    .table thead th{padding-top: 0.5rem !important; padding-bottom: 0.5rem !important; font-weight: 900 !important;}
    .table td{padding-top: 0.3rem !important; padding-bottom: 0.3rem !important; font-weight: 900 !important;}
</style>
<?php
    $symbol = array_key_exists($currency, $currencies) ? $currencies[$currency]['symbol'] : NULL;
?>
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

                            <div class="" style="margin-bottom: 10px;">
                                <div class="" style="padding: 15px 20px 4px 20px;">

                                    <div class="row">
                                        <div class="col-md-12 custom-col text-right">
                                            <a href="<?php echo url('/customers/voucher').'/'.$customer['uid']; ?>?currency=<?php echo $currency; ?>&module=<?php echo $module;?>&amount_type=<?php echo $amount_type;?>&from=<?php echo $from;?>&to=<?php echo $to; ?>&_search=<?php echo $_search; ?>&order_type=<?php echo $order_type; ?>" target="_blank" class="btn btn-icon btn-sm btn-bg-light btn-icon-dark btn-hover-dark"><i class="flaticon2-print"></i></a>
                                            <a href="<?php echo url('/customers/statement-all').'/'.$customer['uid']; ?>?statement_currency=<?php echo $currency; ?>" title="View All" class="btn btn-icon btn-sm btn-bg-light btn-icon-dark btn-hover-dark"><i class="flaticon-eye"></i></a>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-12">
                                            <form action="<?php echo url('/customers/statement').'/'.$customer['uid']; ?>">
                                                <div class="row">
                                                    <div class="col-md-3">
                                                        <div class="form-group">
                                                            <label><?= _lang($__language,'customer_statement__filter_keyword'); ?></label>
                                                            <input type="text" name="_search" value="<?= $_search; ?>" placeholder="<?= _lang($__language,'customer_statement__filter_keyword'); ?>" class="form-control">
                                                        </div>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <div class="form-group">
                                                            <label><?= _lang($__language,'customer_statement__filter_order_by'); ?></label>
                                                            <select class="chosen-select form-control customSelect" name="order_type">
                                                                <option value="z_to_a" <?php if($order_type == 'z_to_a'){ echo "selected='selected'";}?>><?= _lang($__language,'customer_statement__filter_z_to_a'); ?></option>
                                                                <option value="a_to_z" <?php if($order_type == 'a_to_z'){ echo "selected='selected'";}?>><?= _lang($__language,'customer_statement__filter_a_to_z'); ?></option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <div class="form-group">
                                                            <label><?= _lang($__language,'customer_statement__filter_module'); ?></label>
                                                            <select class="chosen-select form-control customSelect" name="module">
                                                                <option value=""><?= _lang($__language,'customer_statement__filter_module_placeholder'); ?></option>
                                                                <option <?php if($module == 'Journal'){echo "selected='selected;'";}?> value="Journal"><?= _lang($__language,'customer_statement__filter_module_debit_credit'); ?></option>
                                                                <option <?php if($module == 'Exchange'){echo "selected='selected;'";}?> value="Exchange"><?= _lang($__language,'customer_statement__filter_module_exchange'); ?></option>
                                                                <option <?php if($module == 'Transaction'){echo "selected='selected;'";}?> value="Transaction"><?= _lang($__language,'customer_statement__filter_module_account_transaction'); ?></option>
                                                                <option <?php if($module == 'Cheque'){echo "selected='selected;'";}?> value="Cheque"><?= _lang($__language,'customer_statement__filter_module_cheques'); ?></option>
                                                                <option <?php if($module == 'Sent Hawala'){echo "selected='selected;'";}?> value="Sent Hawala"><?= _lang($__language,'customer_statement__filter_module_sent_hawala'); ?></option>
                                                                <option <?php if($module == 'Rec Hawala'){echo "selected='selected;'";}?> value="Rec Hawala"><?= _lang($__language,'customer_statement__filter_module_received_hawala'); ?></option>
                                                                <option <?php if($module == 'Sales'){echo "selected='selected;'";}?> value="Sales"><?= _lang($__language,'customer_statement__filter_module_sales'); ?></option>
                                                                <option <?php if($module == 'Purchases'){echo "selected='selected;'";}?> value="Purchases"><?= _lang($__language,'customer_statement__filter_module_purchases'); ?></option>
                                                                <option <?php if($module == 'Expenses'){echo "selected='selected;'";}?> value="Expenses"><?= _lang($__language,'customer_statement__filter_module_expenses'); ?></option>
                                                                <option <?php if($module == 'Commissions'){echo "selected='selected;'";}?> value="Commissions"><?= _lang($__language,'customer_statement__filter_module_commissions'); ?></option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <div class="form-group">
                                                            <label><?= _lang($__language,'customer_statement__filter_type'); ?></label>
                                                            <select class="chosen-select form-control customSelect" name="amount_type">
                                                                <option value=""><?= _lang($__language,'customer_statement__filter_type_placeholder'); ?></option>
                                                                <option <?php if($amount_type == 'debit'){echo "selected='selected;'";}?> value="debit"><?= _lang($__language,'customer_statement__filter_type_debit'); ?></option>
                                                                <option <?php if($amount_type == 'credit'){echo "selected='selected;'";}?> value="credit"><?= _lang($__language,'customer_statement__filter_type_credit'); ?></option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <div class="form-group">
                                                            <label><?= _lang($__language,'customer_statement__filter_currency'); ?></label>
                                                            <select class="chosen-select form-control customSelect" name="statement_currency">
                                                                <?php foreach($currencies as $currncy):?>
                                                                <option <?php if($currency == $currncy['uid']){echo "selected='selected'";}?> value="<?php echo $currncy['uid']; ?>"><?php echo $currncy['name']; ?></option>
                                                            <?php endforeach;?>
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <?php
                                                        if($calendar == 'english'){ ?>
                                                            <div class="form-group">
                                                                <label><?= _lang($__language,'customer_statement__filter_from'); ?></label>
                                                                <input type="date" name="from" value="<?= $from; ?>" placeholder="<?= _lang($__language,'customer_statement__filter_from_placeholder'); ?>" class="form-control">
                                                            </div>
                                                        <?php } else{?>
                                                            <div class="form-group">
                                                                <label><?= _lang($__language,'customer_statement__filter_from'); ?></label>
                                                                <input type="text" name="from" value="<?= $from; ?>" placeholder="<?= _lang($__language,'customer_statement__filter_from_placeholder'); ?>" class="form-control persian-date">
                                                            </div>
                                                        <?php } ?>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <?php
                                                        if($calendar == 'english'){ ?>
                                                            <div class="form-group">
                                                                <label><?= _lang($__language,'customer_statement__filter_to'); ?></label>
                                                                <input type="date" name="to" value="<?= $to; ?>" placeholder="<?= _lang($__language,'customer_statement__filter_to_placeholder'); ?>" class="form-control">
                                                            </div>
                                                        <?php } else{?>
                                                            <div class="form-group">
                                                                <label><?= _lang($__language,'customer_statement__filter_to'); ?></label>
                                                                <input type="text" name="to" value="<?= $to; ?>" placeholder="<?= _lang($__language,'customer_statement__filter_to_placeholder'); ?>" class="form-control persian-date">
                                                            </div>
                                                        <?php } ?>
                                                    </div>
                                                    <div class="col-md-1 custom-col text-center" style="margin-top: 23px;">
                                                        <div class="form-group">                             
                                                            <input type="submit" class="btn btn-dark filter_btn" value="<?= _lang($__language,'customer_statement__filter_search_button'); ?>" />
                                                        </div>
                                                    </div>
                                                </div>
                                            </form>
                                        </div>
                                    </div>

                                </div>
                            </div>

                            <div class="row">
                                <div class="col-lg-12">
                                    <div class="">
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

                                        <div class="row" style="margin: 0;">
                                            <div class="col-md-12 custom-col">
                                                <table class="table table-bordered" style="width: 100%; margin: 0;">
                                                    <tr style="width: 100%;">
                                                        <td style="width: 35%; background: #181c32; color: #fff;">
                                                            <span><strong><?= _lang($__language,'customer_statement__table_banner_credit_total'); ?>:</strong></span>
                                                            <span id="statement-credit-total-span">0</span>
                                                            <input type="hidden" id="statement-credit-total-input" value="0">
                                                        </td>
                                                        <td style="width: 30%; background: #181c32; color: #fff;">
                                                            <span><strong><?= _lang($__language,'customer_statement__table_banner_balance_total'); ?>:</strong></span>
                                                            <span id="statement-balance-total-span">0</span>
                                                        </td>
                                                        <td style="width: 35%; background: #181c32; color: #fff;">
                                                            <span><strong><?= _lang($__language,'customer_statement__table_banner_debit_total'); ?>:</strong></span>
                                                            <span id="statement-debit-span">0</span>
                                                            <input type="hidden" id="statement-debit-input" value="0">
                                                        </td>
                                                    </tr>
                                                </table>
                                            </div>
                                        </div>                       
                                        
                                    </div>
                                </div>
                            </div>



                            <div class="row" style="margin-top: 5px;">
                                <div class="col-md-12">
                                    <div class="table-responsive table-wrapper">
                                        <table class="table table-bordered theme-color statement_table">
                                            <thead>
                                                <tr>
                                                    <th class="bg-dark" style="min-width: 4%; color: #fff;"><?= _lang($__language,'customer_statement__thead_serial_number'); ?></th>
                                                    <th class="bg-dark" style="color: #fff; min-width: 8%;"><?= _lang($__language,'customer_statement__thead_date'); ?></th>
                                                    <?php if($branch_customer == 'yes'){?>
                                                    <?php if($module == 'Sent Hawala' OR $module == 'Rec Hawala' OR $module == ''){?>
                                                        <th class="bg-dark" style="color: #fff; width: 7%;"><?= _lang($__language,'customer_statement__thead_sent_hawala_number'); ?></th>
                                                        <th class="bg-dark" style="color: #fff; width: 7%;"><?= _lang($__language,'customer_statement__thead_received_hawala_number'); ?></th>
                                                        <th class="bg-dark" style="color: #fff; width: 10%;"><?= _lang($__language,'customer_statement__thead_sender'); ?></th>
                                                        <th class="bg-dark" style="color: #fff; width: 10%;"><?= _lang($__language,'customer_statement__thead_receiver'); ?></th>
                                                    <?php }} ?>
                                                    <th class="bg-dark" style="color: #fff; min-width: 10%;"><?= _lang($__language,'customer_statement__thead_details'); ?></th>
                                                    <th class="bg-dark" style="color: #fff; min-width: 10%;"><?= _lang($__language,'customer_statement__thead_credit'); ?></th>
                                                    <th class="bg-dark" style="color: #fff; min-width: 10%;"><?= _lang($__language,'customer_statement__thead_debit'); ?></th>
                                                    <th class="bg-dark" style="color: #fff; min-width: 10%;"><?= _lang($__language,'customer_statement__thead_balance'); ?></th>
                                                    <th class="bg-dark" style="color: #fff; z-index: 1; min-width: 5%;"><?= _lang($__language,'customer_statement__thead_check'); ?></th>
                                                    <th class="bg-dark" style="color: #fff; z-index: 1; min-width: 5%;"><?= _lang($__language,'customer_statement__thead_color'); ?></th>
                                                    <th class="bg-dark" style="color: #fff; z-index: 1; min-width: 5%;"><?= _lang($__language,'customer_statement__thead_delete'); ?></th>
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
                                                        <td class="action_td"></td>
                                                        <td><strong><?= _lang($__language,'customer_statement__thead_old_balance'); ?></strong></td>
                                                        <td style="color: <?= $font_styling['credit_text_color']; ?> !important;"><?= $symbol." ".number_format((float)$old_balance_credit, 0); ?></td>
                                                        <td style="color: <?= $font_styling['debit_text_color']; ?> !important;"><?= $symbol." ".number_format((float)$old_balance_debit, 0); ?></td>
                                                        <td style="color: <?php if($balance < 0){ echo $font_styling['negative_balance_color'];}else{ echo $font_styling['positive_balance_color'];} ?> !important;" class='font-bold'><?= $symbol." ".number_format((float)$balance, 0); ?></td>
                                                        <td></td>
                                                        <td class="action_td"></td>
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
                                                        <td><a target="_blank" href="<?= url($row['link']); ?>"><?= $sr_num++; ?></a></td>
                                                        <td>
                                                            <?= display_true_date($row['statement_date']); ?>
                                                            <br>
                                                            <span class="badge badge-warning" style="padding: 0.3em 0.3em; color: #fff; font-size: 10px;">
                                                                <?php echo date("h:i:s a",strtotime($row['sorting_date_time'])); ?>
                                                            </span> 
                                                        </td>
                                                        <?php if($branch_customer == 'yes'){?>
                                                        <?php if($module == 'Sent Hawala' OR $module == 'Rec Hawala' OR $module == ''){?>
                                                            <td><?php  if($row['module_name'] == 'Sent Hawala'){ echo $s_hawala_num; } ?></td>
                                                            <td><?php  if($row['module_name'] == 'Rec Hawala'){ echo $r_hawala_num; } ?></td>
                                                            <td>
                                                                <?php  if($row['module_name'] == 'Sent Hawala'){ echo array_key_exists($row['module_uid'], $sent_hawala) ? $sent_hawala[$row['module_uid']]['sender_name'] : NULL; } ?>
                                                                <?php  if($row['module_name'] == 'Rec Hawala'){ echo array_key_exists($row['module_uid'], $rec_hawala) ? $rec_hawala[$row['module_uid']]['sender_name'] : NULL; } ?>
                                                            </td>
                                                            <td>
                                                                <?php  if($row['module_name'] == 'Sent Hawala'){ echo array_key_exists($row['module_uid'], $sent_hawala) ? $sent_hawala[$row['module_uid']]['reciever_name'] : NULL; } ?>
                                                                <?php  if($row['module_name'] == 'Rec Hawala'){ echo array_key_exists($row['module_uid'], $rec_hawala) ? $rec_hawala[$row['module_uid']]['reciever_name'] : NULL; } ?>
                                                            </td>
                                                        <?php }} ?>
                                                        <td><?= $row['description']; ?></td>
                                                        <td style="color: <?= $font_styling['credit_text_color']; ?> !important;">
                                                            <?= $row['currency_symbol']." ".number_format((float)$row['credit'], 0); ?>
                                                            <input class="cus_show_hide_class show_none" type="checkbox" data-val="<?php echo $row['credit']; ?>" name="statement_credit_checkbox" style="width: 7px; height: 7px;">
                                                        </td>
                                                        <td style="color: <?= $font_styling['debit_text_color']; ?> !important;">
                                                            <?= $row['currency_symbol']." ".number_format((float)$row['debit'], 0); ?>
                                                            <input class="cus_show_hide_class show_none" type="checkbox" data-val="<?php echo $row['debit']; ?>" name="statement_debit_checkbox" style="width: 7px; height: 7px;">
                                                        </td>
                                                        <td style="color: <?php if($balance < 0){ echo $font_styling['negative_balance_color'];}else{ echo $font_styling['positive_balance_color'];} ?> !important;" class='font-bold'><?= $row['currency_symbol']." ".number_format((float)$balance, 0); ?></td>
                                                        <td style="z-index: 0;">
                                                            <?php if($row['description'] != 'Customer Opening Balance'){?>
                                                                <div class="checkbox-inline" style="margin-top: 8px;">
                                                                    <label class="checkbox checkbox-outline checkbox-warning">
                                                                    <input type="checkbox" name="cross_check[]" value="<?php echo $row['cross_check_id']; ?>" <?php if (in_array($row['cross_check_id'], $cross_check)){ echo 'checked="checked"'; } ?> onclick="cross_check('<?php echo $row['cross_check_id'];?>')" id="<?php echo $row['cross_check_id']; ?>">
                                                                    <span></span></label>
                                                                </div>
                                                            <?php } ?>
                                                        </td>
                                                        <td><input style="width: 40px;" type="color" class="statement-color-iput" data-uid="<?= $row['uid']; ?>" value="<?= $row['color_code_statement']; ?>"></td>
                                                        <td class="table-action-td" style="z-index: 0;">
                                                            <?php if($row['module_name'] != 'Opening Balance'){?>
                                                                <a href="<?php echo url('/'.$del_link_name.'/delete').'/'.$row['module_uid']; ?>" class="btn btn-icon btn-sm btn-bg-light btn-icon-danger btn-hover-danger delete_btn_elm"><i class="flaticon-delete"></i></a>
                                                            <?php } ?>
                                                        </td>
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
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                    </tr>
                                                    <tr>
                                                        <td></td>
                                                        <td class="font-big" style="color: #9a2409;" colspan="2"><?= _lang($__language,'customer_statement__thead_pending_transactions'); ?></td>
                                                        <?php if($branch_customer == 'yes'){?>
                                                        <?php if($module == 'Sent Hawala' OR $module == 'Rec Hawala' OR $module == ''){?>
                                                            <td></td>
                                                            <td></td>
                                                            <td></td>
                                                            <td></td>
                                                        <?php }} ?>
                                                        <td></td>
                                                        <td></td>
                                                        <td class="font-big" style="color: #9a2409;"><?= $symbol." ".number_format((float)$pending_transaction, 0); ?></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                    </tr>
                                                    <tr>
                                                        <td></td>
                                                        <td class="font-big" colspan="2"><?= _lang($__language,'customer_statement__thead_pending_cheques'); ?></td>
                                                        <?php if($branch_customer == 'yes'){?>
                                                        <?php if($module == 'Sent Hawala' OR $module == 'Rec Hawala' OR $module == ''){?>
                                                            <td></td>
                                                            <td></td>
                                                            <td></td>
                                                            <td></td>
                                                        <?php }} ?>
                                                        <td></td>
                                                        <td></td>
                                                        <td class="font-big" <?= text_color($pending_cheques); ?>><?= $symbol." ".number_format((float)$pending_cheques, 0); ?></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                    </tr>
                                                    <tr style="height: 25px;">
                                                        <td></td>
                                                        <?php if($branch_customer == 'yes'){?>
                                                        <?php if($module == 'Sent Hawala' OR $module == 'Rec Hawala' OR $module == ''){?>
                                                            <td></td>
                                                            <td></td>
                                                            <td></td>
                                                            <td></td>
                                                        <?php }} ?>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                    </tr>
                                                    <tr style="height: 25px;">
                                                        <td></td>
                                                        <?php if($branch_customer == 'yes'){?>
                                                        <?php if($module == 'Sent Hawala' OR $module == 'Rec Hawala' OR $module == ''){?>
                                                            <td></td>
                                                            <td></td>
                                                            <td></td>
                                                            <td></td>
                                                        <?php }} ?>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                    </tr>
                                                    <tr style="height: 25px;">
                                                        <td></td>
                                                        <?php if($branch_customer == 'yes'){?>
                                                        <?php if($module == 'Sent Hawala' OR $module == 'Rec Hawala' OR $module == ''){?>
                                                            <td></td>
                                                            <td></td>
                                                            <td></td>
                                                            <td></td>
                                                        <?php }} ?>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                    </tr>
                                                    <tr style="height: 25px;">
                                                        <td></td>
                                                        <?php if($branch_customer == 'yes'){?>
                                                        <?php if($module == 'Sent Hawala' OR $module == 'Rec Hawala' OR $module == ''){?>
                                                            <td></td>
                                                            <td></td>
                                                            <td></td>
                                                            <td></td>
                                                        <?php }} ?>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                    </tr>
                                                    <tr style="height: 25px;">
                                                        <td></td>
                                                        <?php if($branch_customer == 'yes'){?>
                                                        <?php if($module == 'Sent Hawala' OR $module == 'Rec Hawala' OR $module == ''){?>
                                                            <td></td>
                                                            <td></td>
                                                            <td></td>
                                                            <td></td>
                                                        <?php }} ?>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                    </tr>
                                                    <tr style="height: 25px;">
                                                        <td></td>
                                                        <?php if($branch_customer == 'yes'){?>
                                                        <?php if($module == 'Sent Hawala' OR $module == 'Rec Hawala' OR $module == ''){?>
                                                            <td></td>
                                                            <td></td>
                                                            <td></td>
                                                            <td></td>
                                                        <?php }} ?>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                    </tr>
                                                    <tr style="height: 25px;">
                                                        <td></td>
                                                        <?php if($branch_customer == 'yes'){?>
                                                        <?php if($module == 'Sent Hawala' OR $module == 'Rec Hawala' OR $module == ''){?>
                                                            <td></td>
                                                            <td></td>
                                                            <td></td>
                                                            <td></td>
                                                        <?php }} ?>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                    </tr>
                                                    <tr style="height: 25px;">
                                                        <td></td>
                                                        <?php if($branch_customer == 'yes'){?>
                                                        <?php if($module == 'Sent Hawala' OR $module == 'Rec Hawala' OR $module == ''){?>
                                                            <td></td>
                                                            <td></td>
                                                            <td></td>
                                                            <td></td>
                                                        <?php }} ?>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                    </tr>
                                                    <tr style="height: 25px;">
                                                        <td></td>
                                                        <?php if($branch_customer == 'yes'){?>
                                                        <?php if($module == 'Sent Hawala' OR $module == 'Rec Hawala' OR $module == ''){?>
                                                            <td></td>
                                                            <td></td>
                                                            <td></td>
                                                            <td></td>
                                                        <?php }} ?>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                    </tr>
                                                    <tr style="height: 25px;">
                                                        <td></td>
                                                        <?php if($branch_customer == 'yes'){?>
                                                        <?php if($module == 'Sent Hawala' OR $module == 'Rec Hawala' OR $module == ''){?>
                                                            <td></td>
                                                            <td></td>
                                                            <td></td>
                                                            <td></td>
                                                        <?php }} ?>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                    </tr>
                                                    <tr style="height: 25px;">
                                                        <td></td>
                                                        <?php if($branch_customer == 'yes'){?>
                                                        <?php if($module == 'Sent Hawala' OR $module == 'Rec Hawala' OR $module == ''){?>
                                                            <td></td>
                                                            <td></td>
                                                            <td></td>
                                                            <td></td>
                                                        <?php }} ?>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                    </tr>
                                                    <tr style="height: 25px;">
                                                        <td></td>
                                                        <?php if($branch_customer == 'yes'){?>
                                                        <?php if($module == 'Sent Hawala' OR $module == 'Rec Hawala' OR $module == ''){?>
                                                            <td></td>
                                                            <td></td>
                                                            <td></td>
                                                            <td></td>
                                                        <?php }} ?>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                    </tr>
                                                    <tr style="height: 25px;">
                                                        <td></td>
                                                        <?php if($branch_customer == 'yes'){?>
                                                        <?php if($module == 'Sent Hawala' OR $module == 'Rec Hawala' OR $module == ''){?>
                                                            <td></td>
                                                            <td></td>
                                                            <td></td>
                                                            <td></td>
                                                        <?php }} ?>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                    </tr>
                                                    <tr style="height: 25px;">
                                                        <td></td>
                                                        <?php if($branch_customer == 'yes'){?>
                                                        <?php if($module == 'Sent Hawala' OR $module == 'Rec Hawala' OR $module == ''){?>
                                                            <td></td>
                                                            <td></td>
                                                            <td></td>
                                                            <td></td>
                                                        <?php }} ?>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                    </tr>
                                                    <tr style="height: 25px;">
                                                        <td></td>
                                                        <?php if($branch_customer == 'yes'){?>
                                                        <?php if($module == 'Sent Hawala' OR $module == 'Rec Hawala' OR $module == ''){?>
                                                            <td></td>
                                                            <td></td>
                                                            <td></td>
                                                            <td></td>
                                                        <?php }} ?>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                    </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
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