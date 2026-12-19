<style type="text/css">
    .header-fixed.subheader-fixed.subheader-enabled .wrapper{padding-top: 41px;}
    .container-fluid{padding: 0px 15px;}
    .card.card-custom > .card-header{min-height: 30px;}
    .card.card-custom > .card-body {
        padding: 0.3rem 0.45rem;
    }
    .custom-safe-table th, .custom-safe-table td{padding: 0px; text-align: center;}
    .form-group {
        margin-bottom: 0.2rem;
    }
    .table-wrapper{
      overflow-y: scroll;
      height: 500px;
    }

    .table-wrapper th{
        position: sticky;
        top: 0;
    }
    .bg-danger {
        background-color: #f10c25 !important;
    }
    .bg-info {
        background-color: #560ee8 !important;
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
                            <!-- filter form row -->
                            <div class="row show_hide_class show_none">
                                <div class="col-md-12">
                                    <h3 class="text-center" style="width: 100%; margin: 0; margin-top: 4px; font-weight: 900; font-size: 24px;"><?= _lang($__language,'roznamcha__listing_title'); ?></h3>
                                    <form action="<?php echo url('/dashboard-roznamcha'); ?>" id="roznamcha-form">
                                        <div class="row">
                                            <div class="col-md-2 p-0">
                                                <?php
                                                if($calendar == 'english'){ ?>
                                                    <div class="form-group">
                                                        <label><?= _lang($__language,'roznamcha__listing_filters_from_title'); ?></label>
                                                        <input type="date" name="from" value="<?= $start_date; ?>" placeholder="<?= _lang($__language,'roznamcha__listing_filters_from_placeholder'); ?>" class="form-control">
                                                    </div>
                                                <?php } else{?>
                                                    <div class="form-group">
                                                        <label><?= _lang($__language,'roznamcha__listing_filters_from_title'); ?></label>
                                                        <input type="text" name="from" value="<?= $start_date; ?>" placeholder="<?= _lang($__language,'roznamcha__listing_filters_from_placeholder'); ?>" class="form-control persian-date">
                                                    </div>
                                                <?php } ?>
                                            </div>
                                            <div class="col-md-2 p-0">
                                                <?php
                                                if($calendar == 'english'){ ?>
                                                    <div class="form-group">
                                                        <label><?= _lang($__language,'roznamcha__listing_filters_to_title'); ?></label>
                                                        <input type="date" name="to" value="<?= $end_date; ?>" placeholder="<?= _lang($__language,'roznamcha__listing_filters_to_placeholder'); ?>" class="form-control">
                                                    </div>
                                                <?php } else{?>
                                                    <div class="form-group">
                                                        <label><?= _lang($__language,'roznamcha__listing_filters_to_title'); ?></label>
                                                        <input type="text" name="to" value="<?= $end_date; ?>" placeholder="<?= _lang($__language,'roznamcha__listing_filters_to_placeholder'); ?>" class="form-control persian-date">
                                                    </div>
                                                <?php } ?>
                                            </div>

                                            <div class="col-md-4 p-0">
                                                <div class="form-group">                             
                                                    <a style="margin-top: 25px !important;" href="<?php echo url('/dashboard-roznamcha'); ?>" class="btn btn-danger"><?= _lang($__language,'roznamcha__listing_filters_button_clear'); ?></a>
                                                    <input style="margin-top: 25px !important;" type="submit" class="btn btn-primary filter_btn" value="<?= _lang($__language,'roznamcha__listing_filters_button_search'); ?>"/>
                                                    <a style="margin-top: 25px !important;" href="<?php echo url('/dashboard'); ?>" class="btn btn-warning"><?= _lang($__language,'roznamcha__listing_filters_button_back'); ?></a>
                                                    <a style="margin-top: 25px !important;" href="<?php echo url('/dashboard-roznamcha-print'); ?>?from=<?php echo $start_date; ?>&to=<?php echo $end_date; ?>&general_search=<?php echo $general_search; ?>" class="btn btn-dark"><?= _lang($__language,'roznamcha__listing_filters_button_print'); ?></a>
                                                </div>
                                            </div>

                                            <div class="col-md-4 p-0">
                                                <label class="col-form-label">Show All Records</label>
                                                <div class="">
                                                    <span class="switch switch-outline switch-icon switch-success">
                                                        <label>
                                                            <?php 
                                                                $status = 'all';
                                                                $general_settings = general_settings();
                                                                // print_rr($general_settings);
                                                                if(!empty($general_settings))
                                                                {
                                                                    if(!empty($general_settings['records_switch_roznamcha']))
                                                                    {
                                                                        $status = $general_settings['records_switch_roznamcha'];
                                                                    }
                                                                }
                                                            ?>
                                                            <input type="checkbox" name="records_switch_roznamcha" <?php if($status == 'all'){echo "checked";}?>/>
                                                            <span></span>
                                                        </label>
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                            <!-- filter form row -->

                            <!-- safe balance row -->
                            <div class="table-responsive">
                                <table style="width: 100%; margin-bottom: 0px;" class="table table-bordered custom-safe-table">
                                    <tr>
                                        <td><strong style="font-size: 17px; font-weight: 900;"><?= _lang($__language,'roznamcha__listing_cash_thead_currency'); ?></strong></td>
                                        <?php foreach($currencies as $currency){
                                            if($currency['is_hide'] == 'no'){
                                        ?>
                                            <td><strong style="font-size: 16px; font-weight: 900;"><?php echo $currency['name']; ?></strong></td>
                                        <?php }} ?>
                                    </tr>

                                    <tr>
                                        <td>
                                            <a href="javascript:void(0)" class="card card-custom bg-info bg-hover-state-info card-stretch gutter-b" style="margin: 0;">
                                                <!--begin::Body-->
                                                <div class="card-body">
                                                    <div class="text-inverse-info font-weight-bolder font-size-h6"><?= _lang($__language,'roznamcha__listing_cash_thead_all_cash'); ?> </div>
                                                </div>
                                                <!--end::Body-->
                                            </a>
                                        </td>
                                        <?php foreach($currencies as $currency){
                                            if($currency['is_hide'] == 'no'){
                                        ?>
                                            <td style="color: #0c2da0 !important; font-weight: 900;">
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
                                                <a href="javascript:void(0)" class="card card-custom bg-info bg-hover-state-info card-stretch gutter-b" style="margin: 0;">
                                                    <!--begin::Body-->
                                                    <div class="card-body">
                                                        <div class="text-inverse-info font-weight-bolder font-size-h6"><?= number_format((float)$overall_safe_balance, 0);?></div>
                                                    </div>
                                                    <!--end::Body-->
                                                </a>
                                            </td>
                                        <?php }} ?>
                                    </tr>

                                    <tr>
                                        <td>
                                            <a href="javascript:void(0)" class="card card-custom bg-danger bg-hover-state-danger card-stretch gutter-b" style="margin: 0;">
                                                <!--begin::Body-->
                                                <div class="card-body">
                                                    <div class="text-inverse-danger font-weight-bolder font-size-h6"><?= _lang($__language,'roznamcha__listing_cash_thead_yesterday_cash'); ?></div>
                                                </div>
                                                <!--end::Body-->
                                            </a>
                                        </td>
                                        <?php foreach($currencies as $currency){
                                            if($currency['is_hide'] == 'no'){
                                        ?>
                                            <td style="color: #bc0b3e !important; font-weight: 900;">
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
                                                ?>
                                                <a href="javascript:void(0)" class="card card-custom bg-danger bg-hover-state-danger card-stretch gutter-b" style="margin: 0;">
                                                    <!--begin::Body-->
                                                    <div class="card-body">
                                                        <div class="text-inverse-danger font-weight-bolder font-size-h6"><?= number_format((float)$yesterday_safe_balance, 0);?></div>
                                                    </div>
                                                    <!--end::Body-->
                                                </a>
                                            </td>
                                        <?php }} ?>
                                    </tr>
                                </table>
                            </div>
                            <!-- safe balance row -->

                            <!-- total balance row show hide -->
                            <div class="row show_hide_class show_none" style="margin: 0;">
                                <div class="col-md-12 custom-col">
                                    <table class="table table-bordered" style="width: 100%; margin: 0;">
                                        <tr style="width: 100%;">
                                            <td style="width: 35%; padding: 0.3rem; text-align: center; background: #042954; color: #fff;">
                                                <span><strong><?= _lang($__language,'roznamcha__listing_table_title_credit_total'); ?>:</strong></span>
                                                <span id="roz-credit-total-span">0</span>
                                                <input type="hidden" id="roz-credit-total-input" value="0">
                                            </td>
                                            <td style="width: 30%; padding: 0.3rem; text-align: center; background: #042954; color: #fff;">
                                                <span><strong><?= _lang($__language,'roznamcha__listing_table_title_balance'); ?>:</strong></span>
                                                <span id="roz-balance-total-span">0</span>
                                            </td>
                                            <td style="width: 35%; padding: 0.3rem; text-align: center; background: #042954; color: #fff;">
                                                <span><strong><?= _lang($__language,'roznamcha__listing_table_title_debit_total'); ?>:</strong></span>
                                                <span id="roz-debit-span">0</span>
                                                <input type="hidden" id="roz-debit-input" value="0">
                                            </td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                            <!-- total balance row show hide -->

                            <div class="row mt-2">
                                <div class="col-md-12">
                                    <button class="btn btn-dark roznamcha-show-hide-btn" style="font-size: 12px !important; font-weight: 900 !important; padding: 6px !important;"><?= _lang($__language,'roznamcha__listing_table_title_show_hide_btn'); ?></button> &nbsp;&nbsp;
                                    <form action="<?php echo url('/dashboard-roznamcha'); ?>" style="width: 50%; display: block; float: <?php if($app_direction == 'ltr'){ echo "right"; }else{echo "left";}?>;">
                                        <input type="text" class="form-control" name="general_search" value="<?= $general_search; ?>" placeholder="<?= _lang($__language,'roznamcha__listing_table_search'); ?>">
                                        <input type="hidden" name="from" value="<?= $start_date; ?>">
                                        <input type="hidden" name="to" value="<?= $end_date; ?>">
                                    </form>
                                </div>
                            </div>

                            <!-- table listing -->
                            <div class="table-wrapper">
                                <table style="width: 100%;" class="table table-bordered">
                                    <tr>
                                        <td style="width: 50%; text-align: center; padding: 0 !important;">
                                            <strong style="font-size: 30px;"> <button class="btn btn-dark roznamcha-show-hide-btn" style="font-size: 12px !important; font-weight: 900 !important; padding: 6px !important;"><?= _lang($__language,'roznamcha__listing_table_title_show_hide_btn'); ?></button> &nbsp;&nbsp;<?= _lang($__language,'roznamcha__listing_table_title_credit_part'); ?></strong>
                                            <table style="width: 100%;">
                                                <thead>
                                                    <tr>
                                                        <th style="width: 3%; background: #181C32 !important; color: #fff !important; padding: 3px;"><?= _lang($__language,'roznamcha__listing_table_credit_thead_number'); ?></th>
                                                        <th style="width: 3%; background: #181C32 !important; color: #fff !important; padding: 3px;"><?= _lang($__language,'roznamcha__listing_table_credit_thead_date'); ?></th>
                                                        <th style="width: 30%; background: #181C32 !important; color: #fff !important; padding: 3px;"><?= _lang($__language,'roznamcha__listing_table_credit_thead_details'); ?></th>
                                                        <?php foreach($currencies as $currency){
                                                            if($currency['is_hide'] == 'no'){
                                                        ?>
                                                            <th style="width: 9%; background: #181C32 !important; color: #fff !important; padding: 3px;"><?php echo $currency['name']; ?></th>
                                                        <?php }} ?>
                                                        <th style="width: 3%; background: #181C32 !important; color: #fff !important; padding: 3px;"><?= _lang($__language,'roznamcha__listing_table_thead_by'); ?></th>
                                                        <th style="width: 3%; background: #181C32 !important; color: #fff !important; z-index: 1; padding: 3px;"><?= _lang($__language,'roznamcha__listing_table_credit_thead_delete'); ?></th>
                                                    </tr>

                                                    <tbody>
                                                        <?php 
                                                            $sr_cre = 1;
                                                            $credit_total_array = array();
                                                            $del_link_name = '';
                                                            foreach($credits as $row){
                                                                $currency_hide = array_key_exists($row['currency'], $currencies) ? $currencies[$row['currency']]['is_hide'] : 'no';
                                                                if($currency_hide == 'no'){
                                                                if(!array_key_exists($row['currency'], $credit_total_array))
                                                                {
                                                                    $credit_total_array[$row['currency']] = [];
                                                                }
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
                                                            <td style="font-weight: 900; padding-right: 0 !important; padding-left: 0 !important; padding-top: 0px !important; padding-bottom: 0px !important; ">
                                                                <a href="<?= url($row['link']); ?>" title="<?= $row['module_name']; ?>"  target="_blank"><?php echo $sr_cre++; ?></a>
                                                            </td>
                                                            <td style="font-weight: 900; padding-right: 0 !important; padding-left: 0 !important; padding-top: 0px !important; padding-bottom: 0px !important; ">
                                                                <?= display_true_date($row['sorting_date_time']); ?>
                                                                <br>
                                                                <span class="badge badge-warning" style="color: #fff; font-weight: 900;">
                                                                    <?php echo date("h:i:s a",strtotime($row['sorting_date_time'])); ?>
                                                                </span>    
                                                            </td>
                                                            <td style="font-weight: 900; padding-right: 0 !important; padding-left: 0 !important; padding-top: 0px !important; padding-bottom: 0px !important; "><?php echo mb_substr($row['description'],0,70,'UTF-8'); ?></td>
                                                            <?php foreach($currencies as $currency){
                                                                if($currency['is_hide'] == 'no'){
                                                            ?>
                                                                <td style="font-weight: 900; padding-right: 0 !important; padding-left: 0 !important; padding-top: 0px !important; padding-bottom: 0px !important;  color: <?= $font_styling['credit_text_color']; ?> !important;">
                                                                    <?php if($currency['uid'] == $row['currency']){echo number_format((float)$row['credit'], 0); $credit_total_array[$currency['uid']][] = $row['credit'];}?>
                                                                    <?php if($currency['uid'] == $row['currency']){ ?>
                                                                        <input class="show_hide_class show_none" type="checkbox" data-val="<?php if($currency['uid'] == $row['currency']){echo $row['credit'];}?>" name="roz_credit_checkbox" style="width: 7px; height: 7px;">
                                                                    <?php } ?>
                                                                </td>
                                                            <?php }} ?>
                                                            <td><?= $row['user_name']; ?></td>
                                                            <td class="action_td" style="z-index: 0;">
                                                                <a style="width: 25px; height: 25px;" href="<?php echo url('/'.$del_link_name.'/delete').'/'.$row['module_uid']; ?>" class="btn btn-warning btn-icon btn-icon-mini btn-round delete_btn_elm"><i style="font-size: 13px;" class="far fa-trash-alt"></i></a>
                                                            </td>
                                                        </tr>
                                                        <?php }} ?>
                                                        <tr style="height: 42px !important; max-height: 42px !important;">
                                                            <td style="font-weight: 900; padding-right: 0 !important; padding-left: 0 !important; padding-top: 0px !important; padding-bottom: 0px !important; "></td>
                                                            <td style="font-weight: 900; padding-right: 0 !important; padding-left: 0 !important; padding-top: 0px !important; padding-bottom: 0px !important; "></td>
                                                            <td style="font-weight: 900; padding-right: 0 !important; padding-left: 0 !important; padding-top: 0px !important; padding-bottom: 0px !important; "><strong style="color: <?= $font_styling['credit_text_color']; ?> !important; font-size: 19px; font-weight: 800;"><?= _lang($__language,'roznamcha__listing_table_thead_total'); ?></strong></td>
                                                            <?php foreach($currencies as $currency){
                                                                if($currency['is_hide'] == 'no'){
                                                            ?>
                                                                <td style=" font-weight: 900; padding-right: 0 !important; padding-left: 0 !important; padding-top: 0px !important; padding-bottom: 0px !important;  color: <?= $font_styling['credit_text_color']; ?> !important;">
                                                                    <?php 
                                                                        if(array_key_exists($currency['uid'], $credit_total_array))
                                                                        {
                                                                            echo number_format((float)array_sum($credit_total_array[$currency['uid']]), 0);
                                                                        }
                                                                    ?>
                                                                </td>
                                                            <?php }} ?>
                                                            <td></td>
                                                            <td></td>
                                                        </tr>
                                                    </tbody>
                                                </thead>
                                            </table>
                                        </td>
                                        <td style="width: 50%; text-align: center;padding: 0px !important;">
                                            <strong style="font-size: 30px;"><?= _lang($__language,'roznamcha__listing_table_title_debit_part'); ?></strong>
                                            <table style="width: 100%;">
                                                <thead>
                                                    <tr>
                                                        <th style="width: 3%;background: #181C32 !important; color: #fff !important; padding: 3px;"><?= _lang($__language,'roznamcha__listing_table_debit_thead_number'); ?></th>
                                                        <th style="width: 3%;background: #181C32 !important; color: #fff !important; padding: 3px;"><?= _lang($__language,'roznamcha__listing_table_debit_thead_date'); ?></th>
                                                        <th style="width: 37%;background: #181C32 !important; color: #fff !important; padding: 3px;"><?= _lang($__language,'roznamcha__listing_table_debit_thead_details'); ?></th>
                                                        <?php foreach($currencies as $currency){
                                                            if($currency['is_hide'] == 'no'){
                                                        ?>
                                                            <th style="width: 9%;background: #181C32 !important; color: #fff !important; padding: 3px;"><?php echo $currency['name']; ?></th>
                                                        <?php }} ?>
                                                        <th style="width: 3%; background: #181C32 !important; color: #fff !important; padding: 3px;"><?= _lang($__language,'roznamcha__listing_table_thead_by'); ?></th>
                                                        <th style="width: 3%; background: #181C32 !important; color: #fff !important; padding: 3px; z-index: 1;"><?= _lang($__language,'roznamcha__listing_table_debit_thead_delete'); ?></th>
                                                    </tr>

                                                    <tbody>
                                                        <?php 
                                                            $sr_db = 1;
                                                            $debit_total_array = array();
                                                            $del_link_name = '';
                                                            foreach($debits as $row){
                                                                $currency_hide = array_key_exists($row['currency'], $currencies) ? $currencies[$row['currency']]['is_hide'] : 'no';
                                                                if($currency_hide == 'no'){
                                                                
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
                                                            <td style="font-weight: 900; padding-right: 0 !important; padding-left: 0 !important; padding-top: 0px !important; padding-bottom: 0px !important; ">
                                                                <a href="<?= url($row['link']); ?>" title="<?= $row['module_name']; ?>"  target="_blank"><?php echo $sr_db++; ?></a>
                                                            </td>
                                                            <td style="font-weight: 900; padding-right: 0 !important; padding-left: 0 !important; padding-top: 0px !important; padding-bottom: 0px !important; ">
                                                                <?= display_true_date($row['sorting_date_time']); ?>
                                                                <br>
                                                                <span class="badge badge-warning" style="color: #fff; font-weight: 900;">
                                                                    <?php echo date("h:i:s a",strtotime($row['sorting_date_time'])); ?>
                                                                </span>    
                                                            </td>
                                                            <td style="font-weight: 900; padding-right: 0 !important; padding-left: 0 !important; padding-top: 0px !important; padding-bottom: 0px !important; "><?php echo mb_substr($row['description'],0,70,'UTF-8');//substr($row['description'],50); ?></td>
                                                            <?php foreach($currencies as $currency){
                                                                if($currency['is_hide'] == 'no'){
                                                            ?>
                                                                <td style="font-weight: 900; padding-right: 0 !important; padding-left: 0 !important; padding-top: 0px !important; padding-bottom: 0px !important;  color: <?= $font_styling['debit_text_color']; ?> !important;">
                                                                    <?php if($currency['uid'] == $row['currency']){echo number_format((float)$row['debit'], 0); $debit_total_array[$currency['uid']][] = $row['debit'];}?>
                                                                    <?php if($currency['uid'] == $row['currency']){ ?>
                                                                        <input class="show_hide_class show_none" type="checkbox" data-val="<?php if($currency['uid'] == $row['currency']){echo $row['debit'];}?>" name="roz_debit_checkbox" style="width: 7px; height: 7px;">
                                                                    <?php } ?>
                                                                </td>
                                                            <?php }} ?>
                                                            <td><?= $row['user_name']; ?></td>
                                                            <td class="action_td" style="z-index: 0;">
                                                                <a style="width: 25px; height: 25px;" href="<?php echo url('/'.$del_link_name.'/delete').'/'.$row['module_uid']; ?>" class="btn btn-warning btn-icon btn-icon-mini btn-round delete_btn_elm"><i style="font-size: 13px;" class="far fa-trash-alt"></i></a>
                                                            </td>
                                                        </tr>
                                                        <?php }} ?>

                                                        <tr style="height: 42px !important; max-height: 42px !important;">
                                                            <td style="font-weight: 900; padding-right: 0 !important; padding-left: 0 !important; padding-top: 0px !important; padding-bottom: 0px !important; "></td>
                                                            <td style="font-weight: 900; padding-right: 0 !important; padding-left: 0 !important; padding-top: 0px !important; padding-bottom: 0px !important; "></td>
                                                            <td style="font-weight: 900; padding-right: 0 !important; padding-left: 0 !important; padding-top: 0px !important; padding-bottom: 0px !important; "><strong style="color: <?= $font_styling['debit_text_color']; ?> !important; font-size: 19px; font-weight: 800;"><?= _lang($__language,'roznamcha__listing_table_thead_total'); ?></strong></td>
                                                            <?php foreach($currencies as $currency){
                                                                if($currency['is_hide'] == 'no'){
                                                            ?>
                                                                <td style="font-weight: 900; padding-right: 0 !important; padding-left: 0 !important; padding-top: 0px !important; padding-bottom: 0px !important;  color: <?= $font_styling['debit_text_color']; ?> !important;">
                                                                    <?php 
                                                                        if(array_key_exists($currency['uid'], $debit_total_array))
                                                                        {
                                                                            echo number_format((float)array_sum($debit_total_array[$currency['uid']]), 0);
                                                                        }
                                                                    ?>
                                                                </td>
                                                            <?php }} ?>
                                                            <td></td>
                                                            <td></td>
                                                        </tr>
                                                    </tbody>
                                                </thead>
                                            </table>
                                        </td>
                                    </tr>    
                                </table>
                            </div>
                            <!-- table listing -->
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
