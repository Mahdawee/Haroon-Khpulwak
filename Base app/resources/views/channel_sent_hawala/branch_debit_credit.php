<style type="text/css">
    /* This is what we are focused on */
    .table-wrapper{
      overflow-y: scroll;
      height: 475px;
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
    .table thead th, .table td{padding-top: 0.3rem !important; padding-bottom: 0.3rem !important; font-weight: 900 !important;}
</style>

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
                            <h2 class="text-center"><?= _lang($__language,'hawala_statement__titles_top_report'); ?> </h2>


                            <div class="row">
                                <div class="col-md-10">
                                    <form action="<?php echo url('/channel-hawala-statement'); ?>">
                                        <div class="row">
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label><?= _lang($__language,'hawala_statement__filters_currency'); ?></label>
                                                    <select class="chosen-select form-control customSelect" name="currency">
                                                        <?php foreach($currencies as $currncy):?>
                                                        <option <?php if($currency == $currncy['uid']){echo "selected='selected'";}?> value="<?php echo $currncy['uid']; ?>"><?php echo $currncy['name']; ?></option>
                                                    <?php endforeach;?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label><?= _lang($__language,'hawala_statement__filters_account'); ?></label>
                                                    <select class="chosen-select form-control customSelect" name="customer">
                                                        <?php foreach($customer_data as $customr):?>
                                                        <option <?php if($customer == $customr['uid']){echo "selected='selected'";}?> value="<?php echo $customr['uid']; ?>"><?php echo $customr['account']." (".customer_name($customr['uid']).")"; ?></option>
                                                    <?php endforeach;?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <?php
                                                if($calendar == 'english'){ ?>
                                                    <div class="form-group">
                                                        <label><?= _lang($__language,'hawala_statement__filters_from'); ?></label>
                                                        <input type="date" name="from" value="<?= $from; ?>" placeholder="<?= _lang($__language,'hawala_statement__filters_from_placeholder'); ?>" class="form-control">
                                                    </div>
                                                <?php } else{?>
                                                    <div class="form-group">
                                                        <label><?= _lang($__language,'hawala_statement__filters_from'); ?></label>
                                                        <input type="text" name="from" value="<?= $from; ?>" placeholder="<?= _lang($__language,'hawala_statement__filters_from_placeholder'); ?>" class="form-control persian-date">
                                                    </div>
                                                <?php } ?>
                                            </div>
                                            <div class="col-md-3">
                                                <?php
                                                if($calendar == 'english'){ ?>
                                                    <div class="form-group">
                                                        <label><?= _lang($__language,'hawala_statement__filters_to'); ?></label>
                                                        <input type="date" name="to" value="<?= $to; ?>" placeholder="<?= _lang($__language,'hawala_statement__filters_to_placeholder'); ?>" class="form-control">
                                                    </div>
                                                <?php } else{?>
                                                    <div class="form-group">
                                                        <label><?= _lang($__language,'hawala_statement__filters_to'); ?></label>
                                                        <input type="text" name="to" value="<?= $to; ?>" placeholder="<?= _lang($__language,'hawala_statement__filters_to_placeholder'); ?>" class="form-control persian-date">
                                                    </div>
                                                <?php } ?>
                                            </div>

                                            <div class="col-md-2">
                                                <div class="form-group">
                                                    <label><?= _lang($__language,'hawala_statement__filters_sent_hawala_from'); ?></label>
                                                    <input type="text" name="sent_hawala_from" value="<?= $sent_hawala_from; ?>" placeholder="<?= _lang($__language,'hawala_statement__filters_sent_hawala_from'); ?>" class="form-control">
                                                </div>
                                            </div>

                                            <div class="col-md-2">
                                                <div class="form-group">
                                                    <label><?= _lang($__language,'hawala_statement__filters_sent_hawala_to'); ?></label>
                                                    <input type="text" name="sent_hawala_to" value="<?= $sent_hawala_to; ?>" placeholder="<?= _lang($__language,'hawala_statement__filters_sent_hawala_to'); ?>" class="form-control">
                                                </div>
                                            </div>

                                            <div class="col-md-2">
                                                <div class="form-group">
                                                    <label><?= _lang($__language,'hawala_statement__filters_rec_hawala_from'); ?></label>
                                                    <input type="text" name="rec_hawala_from" value="<?= $rec_hawala_from; ?>" placeholder="<?= _lang($__language,'hawala_statement__filters_rec_hawala_from'); ?>" class="form-control">
                                                </div>
                                            </div>

                                            <div class="col-md-2">
                                                <div class="form-group">
                                                    <label><?= _lang($__language,'hawala_statement__filters_rec_hawala_to'); ?></label>
                                                    <input type="text" name="rec_hawala_to" value="<?= $rec_hawala_to; ?>" placeholder="<?= _lang($__language,'hawala_statement__filters_rec_hawala_to'); ?>" class="form-control">
                                                </div>
                                            </div>
                                            
                                            <div class="col-md-2" style="margin-top: 23px;">
                                                <div class="form-group">                             
                                                    <input type="submit" class="btn btn-success btn-shadow font-weight-bold filter_btn" value="<?= _lang($__language,'hawala_statement__filters_search_btn'); ?>" />
                                                </div>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                                <?php 

                                    if($is_all == 'yes')
                                    {
                                        $url = url('/channel-hawala-statement-voucher-all').'?currency='.$currency.'&customer='.$customer.'&sent_hawala_from='.$sent_hawala_from.'&sent_hawala_to='.$sent_hawala_to.'&rec_hawala_from='.$rec_hawala_from.'&rec_hawala_to='.$rec_hawala_to.'';
                                    }
                                    else
                                    {
                                        $url = url('/channel-hawala-statement-voucher').'?currency='.$currency.'&customer='.$customer.'&from='.$from.'&to='.$to.'&sent_hawala_from='.$sent_hawala_from.'&sent_hawala_to='.$sent_hawala_to.'&rec_hawala_from='.$rec_hawala_from.'&rec_hawala_to='.$rec_hawala_to.'';
                                    }
                                ?>
                                <div class="col-md-2 text-right" style="margin-top: 25px;">            
                                    <a href="<?php echo $url; ?>" title="Print" class="btn btn-icon btn-sm btn-bg-light btn-icon-dark btn-hover-dark"><i class="flaticon2-print"></i></a>
                                </div>
                            </div>


                            <div class="row" style="margin: 0;">
                                <div class="col-md-12 custom-col">
                                    <table class="table table-bordered" style="width: 100%; margin: 0;">
                                        <tr style="width: 100%;" class="text-center">
                                            <td style="width: 35%; background: #1a1d34; color: #fff;">
                                                <span><strong><?= _lang($__language,'hawala_statement__top_received_hawala_amount'); ?></strong></span>
                                                <span id="sent-total-span">0</span>
                                                <input type="hidden" id="sent-total-input" value="0">
                                            </td>
                                            <td style="width: 30%; background: #1a1d34; color: #fff;">
                                                <span><strong><?= _lang($__language,'hawala_statement__top_total_balance'); ?></strong></span>
                                                <span id="balance-total-span">0</span>
                                            </td>
                                            <td style="width: 35%; background: #1a1d34; color: #fff;">
                                                <span><strong><?= _lang($__language,'hawala_statement__top_sent_hawala_amount'); ?></strong></span>
                                                <span id="rec-total-span">0</span>
                                                <input type="hidden" id="rec-total-input" value="0">
                                            </td>
                                        </tr>
                                    </table>
                                </div>
                            </div>



                            <div class="table-responsive table-wrapper" style="margin-top: 10px;">
                                <table class="table table-bordered" style="width: 100%;">
                                    <thead>
                                        <tr style="background: #1a1d34;">
                                            <th style="background: #1a1d34; color: #fff;" colspan="11"><?= _lang($__language,'hawala_statement__top_table_title_received_hawala'); ?></th>
                                            <th style="background: #06f7ec; color: #fff;" colspan="2"></th>
                                            <th style="background: #1a1d34; color: #fff;" colspan="11"><?= _lang($__language,'hawala_statement__top_table_title_send_hawala'); ?></th>
                                        </tr>
                                        <?php
                                        $credit_balance = array();
                                        $debit_balance = array();
                                        if($is_all == 'no'){
                                            if($pageDate['old_balance'] >= 0){$credit_balance[] = $pageDate['old_balance'];}else{$debit_balance[] = abs($pageDate['old_balance']);}
                                        ?>
                                            <tr style="background: #1a1d34;">
                                                <th style="background: #06f7ec; color: #000;" colspan="11"><?= _lang($__language,'hawala_statement__top_table_title_previous_balance'); ?></th>
                                                <th style="background: #06f7ec; color: <?= text_color_amount($pageDate['old_balance']); ?>;" colspan="2"><?php echo number_format((float)$pageDate['old_balance'], 0); ?></th>
                                                <th style="background: #06f7ec; color: #000;" colspan="11"><?= _lang($__language,'hawala_statement__top_table_title_previous_balance'); ?></th>
                                            </tr>
                                        <?php } ?>
                                        <tr style="background: #1a1d34; color: #fff; height: 40px; min-height: 40px;">
                                            <th style="font-size: 13px !important; background: #1a1d34; color: #fff; padding: .2rem; width: 80px;"><?= _lang($__language,'hawala_statement__table_thead_date'); ?></th>
                                            <th style="font-size: 13px !important; background: #1a1d34; color: #ff88e6; padding: .2rem; width: 40px;"><?= _lang($__language,'hawala_statement__table_thead_hawala_number'); ?></th>
                                            <th style="font-size: 13px !important; background: #1a1d34; color: #fff; padding: .2rem; width: 120px;"><?= _lang($__language,'hawala_statement__table_thead_sender'); ?></th>
                                            <th style="font-size: 13px !important; background: #1a1d34; color: #fff; padding: .2rem; width: 80px;"><?= _lang($__language,'hawala_statement__table_thead_receiver'); ?></th>
                                            <th style="font-size: 13px !important; background: #1a1d34; color: #fff; padding: .2rem; width: 80px;"><?= _lang($__language,'hawala_statement__table_thead_amount'); ?></th>
                                            <th style="font-size: 13px !important; background: #1a1d34; color: #fff; padding: .2rem; width: 80px;"><?= _lang($__language,'hawala_statement__table_thead_rate'); ?></th>
                                            <th style="font-size: 13px !important; background: #1a1d34; color: #fff; padding: .2rem; width: 80px;"><?= _lang($__language,'hawala_statement__table_thead_ex_amount'); ?></th>
                                            <th style="font-size: 13px !important; background: #1a1d34; color: #fff; padding: .2rem; width: 80px;"><?= _lang($__language,'hawala_statement__table_thead_province'); ?></th>
                                            <th style="font-size: 13px !important; background: #1a1d34; color: #fff; padding: .2rem; width: 180px;"><?= _lang($__language,'hawala_statement__table_thead_details'); ?></th>
                                            <th style="font-size: 13px !important; background: #1a1d34; color: #fff; padding: .2rem; width: 70px;"><?= _lang($__language,'hawala_statement__table_thead_source'); ?></th>
                                            <th style="font-size: 13px !important; background: #1a1d34; color: #fff; padding: .2rem; width: 140px; z-index: 0;"><?= _lang($__language,'hawala_statement__table_thead_action'); ?></th>
                                            <th style="font-size: 13px !important; background: #1a1d34; color: #fff; padding: .2rem; width: 80px; background: #06f7ec; color: black;" colspan="2"><?= _lang($__language,'hawala_statement__top_table_center_balance'); ?></th>
                                            <th style="font-size: 13px !important; background: #1a1d34; color: #fff; padding: .2rem; width: 80px;"><?= _lang($__language,'hawala_statement__table_thead_date'); ?></th>
                                            <th style="font-size: 13px !important; background: #1a1d34; color: #ff88e6; padding: .2rem; width: 40px;"><?= _lang($__language,'hawala_statement__table_thead_hawala_number'); ?></th>
                                            <th style="font-size: 13px !important; background: #1a1d34; color: #fff; padding: .2rem; width: 120px;"><?= _lang($__language,'hawala_statement__table_thead_sender'); ?></th>
                                            <th style="font-size: 13px !important; background: #1a1d34; color: #fff; padding: .2rem; width: 80px;"><?= _lang($__language,'hawala_statement__table_thead_receiver'); ?></th>
                                            <th style="font-size: 13px !important; background: #1a1d34; color: #fff; padding: .2rem; width: 80px;"><?= _lang($__language,'hawala_statement__table_thead_amount'); ?></th>
                                            <th style="font-size: 13px !important; background: #1a1d34; color: #fff; padding: .2rem; width: 80px;"><?= _lang($__language,'hawala_statement__table_thead_rate'); ?></th>
                                            <th style="font-size: 13px !important; background: #1a1d34; color: #fff; padding: .2rem; width: 80px;"><?= _lang($__language,'hawala_statement__table_thead_ex_amount'); ?></th>
                                            <th style="font-size: 13px !important; background: #1a1d34; color: #fff; padding: .2rem; width: 80px;"><?= _lang($__language,'hawala_statement__table_thead_province'); ?></th>
                                            <th style="font-size: 13px !important; background: #1a1d34; color: #fff; padding: .2rem; width: 180px;"><?= _lang($__language,'hawala_statement__table_thead_details'); ?></th>
                                            <th style="font-size: 13px !important; background: #1a1d34; color: #fff; padding: .2rem; width: 70px;"><?= _lang($__language,'hawala_statement__table_thead_source'); ?></th>
                                            <th style="font-size: 13px !important; background: #1a1d34; color: #fff; padding: .2rem; width: 140px;z-index: 0;"><?= _lang($__language,'hawala_statement__table_thead_action'); ?></th>
                                        </tr>
                                    </thead>
                                    <tbody id="branch-debit-credit-tbody">
                                        <?php
                                        $s_hawala_number = null;
                                        $s_sender_name = null;
                                        $s_reciever_name = null;
                                        $s_send_currency_symbol = null;
                                        $s_send_amount = null;
                                        $s_rate = null;
                                        $s_recieved_currency_symbol = null;
                                        $s_recieved_amount = null;
                                        $s_province = null;
                                        $s_description = null;
                                        $r_hawala_number = null;
                                        $r_sender_name = null;
                                        $r_reciever_name = null;
                                        $r_send_currency_symbol = null;
                                        $r_send_amount = null;
                                        $r_rate = null;
                                        $r_recieved_currency_symbol = null;
                                        $r_recieved_amount = null;
                                        $r_province = null;
                                        $r_description = null;
                                        $sent_url = '#';
                                        $rec_url = '#';

                                         $sic = 1; foreach($pageDate['entries'] as $row){

                                            if(isset($row['sent_uid']) AND !empty($row['sent_uid']))
                                            {
                                                if(array_key_exists($row['sent_uid'], $sent_hawala_entries))
                                                {   
                                                    $data_entries = $sent_hawala_entries;
                                                    $s_hawala_number = isset($sent_hawala_entries[$row['sent_uid']]['hawala_num']) ? $sent_hawala_entries[$row['sent_uid']]['hawala_num'] : null;
                                                    $s_sender_name = isset($sent_hawala_entries[$row['sent_uid']]['sender_name']) ? $sent_hawala_entries[$row['sent_uid']]['sender_name'] : null;
                                                    $s_reciever_name = isset($sent_hawala_entries[$row['sent_uid']]['reciever_name']) ? $sent_hawala_entries[$row['sent_uid']]['reciever_name'] : null;
                                                    $s_send_currency_symbol = isset($sent_hawala_entries[$row['sent_uid']]['send_currency_symbol']) ? $sent_hawala_entries[$row['sent_uid']]['send_currency_symbol'] : null;
                                                    $s_send_amount = isset($sent_hawala_entries[$row['sent_uid']]['send_amount']) ? $sent_hawala_entries[$row['sent_uid']]['send_amount'] : null;
                                                    $s_rate = isset($sent_hawala_entries[$row['sent_uid']]['rate']) ? $sent_hawala_entries[$row['sent_uid']]['rate'] : null;
                                                    $s_recieved_currency_symbol = isset($sent_hawala_entries[$row['sent_uid']]['recieved_currency_symbol']) ? $sent_hawala_entries[$row['sent_uid']]['recieved_currency_symbol'] : null;
                                                    $s_recieved_amount = isset($sent_hawala_entries[$row['sent_uid']]['recieved_amount']) ? $sent_hawala_entries[$row['sent_uid']]['recieved_amount'] : null;
                                                    $s_province = isset($sent_hawala_entries[$row['sent_uid']]['province']) ? $sent_hawala_entries[$row['sent_uid']]['province'] : null;
                                                    $s_description = isset($sent_hawala_entries[$row['sent_uid']]['description']) ? $sent_hawala_entries[$row['sent_uid']]['description'] : null;
                                                    $sent_url = url('/sent_hawala/edit').'/'.$row['sent_uid'];
                                                }

                                                if(array_key_exists($row['sent_uid'], $rec_hawala_entries))
                                                {
                                                    $data_entries = $rec_hawala_entries;
                                                    $s_hawala_number = isset($rec_hawala_entries[$row['sent_uid']]['rec_hawala_num']) ? $rec_hawala_entries[$row['sent_uid']]['rec_hawala_num'] : null;
                                                    $s_sender_name = isset($rec_hawala_entries[$row['sent_uid']]['sender_name']) ? $rec_hawala_entries[$row['sent_uid']]['sender_name'] : null;
                                                    $s_reciever_name = isset($rec_hawala_entries[$row['sent_uid']]['reciever_name']) ? $rec_hawala_entries[$row['sent_uid']]['reciever_name'] : null;
                                                    $s_send_currency_symbol = isset($rec_hawala_entries[$row['sent_uid']]['send_currency_symbol']) ? $rec_hawala_entries[$row['sent_uid']]['send_currency_symbol'] : null;
                                                    $s_send_amount = isset($rec_hawala_entries[$row['sent_uid']]['send_amount']) ? $rec_hawala_entries[$row['sent_uid']]['send_amount'] : null;
                                                    $s_rate = isset($rec_hawala_entries[$row['sent_uid']]['rate']) ? $rec_hawala_entries[$row['sent_uid']]['rate'] : null;
                                                    $s_recieved_currency_symbol = isset($rec_hawala_entries[$row['sent_uid']]['rec_currency_symbol']) ? $rec_hawala_entries[$row['sent_uid']]['rec_currency_symbol'] : null;
                                                    $s_recieved_amount = isset($rec_hawala_entries[$row['sent_uid']]['rec_amount']) ? $rec_hawala_entries[$row['sent_uid']]['rec_amount'] : null;
                                                    $s_province = isset($rec_hawala_entries[$row['sent_uid']]['province']) ? $rec_hawala_entries[$row['sent_uid']]['province'] : null;
                                                    $s_description = isset($rec_hawala_entries[$row['sent_uid']]['description']) ? $rec_hawala_entries[$row['sent_uid']]['description'] : null;
                                                    $sent_url = url('/recieved_hawala/edit').'/'.$row['sent_uid'];
                                                }

                                            }

                                            if(isset($row['rec_uid']) AND !empty($row['rec_uid']))
                                            {
                                                if(array_key_exists($row['rec_uid'], $sent_hawala_entries))
                                                {
                                                    $data_entries = $sent_hawala_entries;
                                                    $r_hawala_number = isset($sent_hawala_entries[$row['rec_uid']]['hawala_num']) ? $sent_hawala_entries[$row['rec_uid']]['hawala_num'] : null;
                                                    $r_sender_name = isset($sent_hawala_entries[$row['rec_uid']]['sender_name']) ? $sent_hawala_entries[$row['rec_uid']]['sender_name'] : null;
                                                    $r_reciever_name = isset($sent_hawala_entries[$row['rec_uid']]['reciever_name']) ? $sent_hawala_entries[$row['rec_uid']]['reciever_name'] : null;
                                                    $r_send_currency_symbol = isset($sent_hawala_entries[$row['rec_uid']]['send_currency_symbol']) ? $sent_hawala_entries[$row['rec_uid']]['send_currency_symbol'] : null;
                                                    $r_send_amount = isset($sent_hawala_entries[$row['rec_uid']]['send_amount']) ? $sent_hawala_entries[$row['rec_uid']]['send_amount'] : null;
                                                    $r_rate = isset($sent_hawala_entries[$row['rec_uid']]['rate']) ? $sent_hawala_entries[$row['rec_uid']]['rate'] : null;
                                                    $r_recieved_currency_symbol = isset($sent_hawala_entries[$row['rec_uid']]['recieved_currency_symbol']) ? $sent_hawala_entries[$row['rec_uid']]['recieved_currency_symbol'] : null;
                                                    $r_recieved_amount = isset($sent_hawala_entries[$row['rec_uid']]['recieved_amount']) ? $sent_hawala_entries[$row['rec_uid']]['recieved_amount'] : null;
                                                    $r_province = isset($sent_hawala_entries[$row['rec_uid']]['province']) ? $sent_hawala_entries[$row['rec_uid']]['province'] : null;
                                                    $r_description = isset($sent_hawala_entries[$row['rec_uid']]['description']) ? $sent_hawala_entries[$row['rec_uid']]['description'] : null;
                                                    $rec_url = url('/sent_hawala/edit').'/'.$row['rec_uid'];
                                                }

                                                if(array_key_exists($row['rec_uid'], $rec_hawala_entries))
                                                {
                                                    $data_entries = $rec_hawala_entries;
                                                    $r_hawala_number = isset($rec_hawala_entries[$row['rec_uid']]['rec_hawala_num']) ? $rec_hawala_entries[$row['rec_uid']]['rec_hawala_num'] : null;
                                                    $r_sender_name = isset($rec_hawala_entries[$row['rec_uid']]['sender_name']) ? $rec_hawala_entries[$row['rec_uid']]['sender_name'] : null;
                                                    $r_reciever_name = isset($rec_hawala_entries[$row['rec_uid']]['reciever_name']) ? $rec_hawala_entries[$row['rec_uid']]['reciever_name'] : null;
                                                    $r_send_currency_symbol = isset($rec_hawala_entries[$row['rec_uid']]['send_currency_symbol']) ? $rec_hawala_entries[$row['rec_uid']]['send_currency_symbol'] : null;
                                                    $r_send_amount = isset($rec_hawala_entries[$row['rec_uid']]['send_amount']) ? $rec_hawala_entries[$row['rec_uid']]['send_amount'] : null;
                                                    $r_rate = isset($rec_hawala_entries[$row['rec_uid']]['rate']) ? $rec_hawala_entries[$row['rec_uid']]['rate'] : null;
                                                    $r_recieved_currency_symbol = isset($rec_hawala_entries[$row['rec_uid']]['rec_currency_symbol']) ? $rec_hawala_entries[$row['rec_uid']]['rec_currency_symbol'] : null;
                                                    $r_recieved_amount = isset($rec_hawala_entries[$row['rec_uid']]['rec_amount']) ? $rec_hawala_entries[$row['rec_uid']]['rec_amount'] : null;
                                                    $r_province = isset($rec_hawala_entries[$row['rec_uid']]['province']) ? $rec_hawala_entries[$row['rec_uid']]['province'] : null;
                                                    $r_description = isset($rec_hawala_entries[$row['rec_uid']]['description']) ? $rec_hawala_entries[$row['rec_uid']]['description'] : null;
                                                    $rec_url = url('/recieved_hawala/edit').'/'.$row['rec_uid'];
                                                }
                                            }

                                            $credit_balance[] = $row['sent_amount'];
                                            $debit_balance[] = $row['rec_amount'];
                                            $sent_url = url('/sent_hawala/add').'?currency='.$currency.'&customer='.$customer.'';
                                            $rec_url = url('/recieved_hawala/add').'?currency='.$currency.'&customer='.$customer.'';
                                            if ($sic % 2 == 0){ $background_color = '#f5f5f5'; }else{ $background_color = '#fdfdfd'; }
                                        ?>
                                            <tr style="background: <?= $background_color; ?>">
                                                <td style="padding: 0.2rem;">
                                                    <?php if($row['sent_amount'] != 0 AND !empty($row['sent_amount'])){?>
                                                        <?php 
                                                        if(!empty($row['sent_date'])){
                                                            echo display_true_date(date("Y-m-d",strtotime($row['sent_date']))); ?>
                                                            <br>
                                                            <span class="badge badge-warning" style="padding: 0.3em 0.3em; color: #fff; font-size: 10px;">
                                                                <?php echo date("h:i:s a",strtotime($row['sent_date_sorting'])); ?>
                                                            </span>  
                                                        <?php } ?>
                                                    <?php } ?>
                                                        
                                                </td>
                                                <td style="color: #e81dbe  !important; padding: 0.2rem;">
                                                    <?php if($row['sent_amount'] != 0 AND !empty($row['sent_amount'])){?>
                                                        <a href="<?= $sent_url; ?>" target="_blank">
                                                            <?php if(isset($row['sent_uid']) AND !empty($row['sent_uid'])){ echo $s_hawala_number; }?>
                                                        </a>
                                                    <?php } ?>
                                                </td>
                                                <td class="font-manage" style="padding: 0.2rem;"><?php if(isset($row['sent_amount']) AND !empty($row['sent_amount']) AND $row['sent_amount'] != 0){ echo $s_sender_name; }?></td>
                                                <td class="font-manage" style="padding: 0.2rem;"><?php if(isset($row['sent_amount']) AND !empty($row['sent_amount']) AND $row['sent_amount'] != 0){ echo $s_reciever_name; }?></td>
                                                
                                                <td class="font-manage" style="padding: 0.2rem;" class="sent_amount_td">
                                                    <?php if($row['sent_amount'] != 0 AND !empty($row['sent_amount'])){?>
                                                        <?php if($row['sent_amount'] != 0){echo $s_send_currency_symbol.' '.number_format((float)$s_send_amount, 0);} ?>
                                                        <input type="checkbox" data-val="<?php echo $s_send_amount; ?>" name="sent_amount_checkbox" style="width: 7px; height: 7px;">
                                                    <?php } ?>
                                                </td>
                                                <td class="font-manage" style="padding: 0.2rem;" class="sent_amount_td">
                                                    <?php if($row['sent_amount'] != 0 AND !empty($row['sent_amount'])){?>
                                                        <?php if($row['sent_amount'] != 0){echo number_format((float)$s_rate, 0);} ?>
                                                    <?php } ?>
                                                </td>
                                                <td class="font-manage" style="padding: 0.2rem;" class="sent_amount_td">
                                                    <?php if($row['sent_amount'] != 0 AND !empty($row['sent_amount'])){?>
                                                        <?php if($row['sent_amount'] != 0){echo $s_recieved_currency_symbol.' '.number_format((float)$s_recieved_amount, 0);} ?>
                                                    <?php } ?>
                                                </td>

                                                <td style="padding: 0.2rem;">
                                                    <?php if($row['sent_amount'] != 0 AND !empty($row['sent_amount'])){?>
                                                    <?= $s_province; ?>
                                                    <?php } ?>
                                                    </td>
                                                <td style="padding: 0.2rem;">
                                                    <?php if($row['sent_amount'] != 0 AND !empty($row['sent_amount'])){?>        
                                                    <?= $row['sent_des']; ?>
                                                    <?php } ?>
                                                </td>
                                                <td style="padding: 0.2rem;">
                                                    <?php if($row['sent_amount'] != 0 AND !empty($row['sent_amount'])){?>        
                                                    <?php if(isset($row['sent_uid']) AND !empty($row['sent_uid'])){ echo $row['sent_ref']; } ?>
                                                    <?php } ?>
                                                </td>
                                                <td class="table-action-td" style="z-index: 0; padding: 0.2rem;">
                                                    <?php if($row['sent_amount'] != 0 AND !empty($row['sent_amount'])){?>
                                                        <?php if(user_access('sent_hawala_edit') == true){?>
                                                            <a href="<?php echo url('/sent_hawala/edit').'/'.$row['sent_uid']; ?>" class="btn btn-icon btn-sm btn-bg-light btn-icon-success btn-hover-success" style="padding: 1px 8px; margin: 0px; margin-top: 5px;"><i class="flaticon-edit"></i></a>
                                                        <?php } ?>
                                                        <?php if(user_access('sent_hawala_delete') == true){?>   
                                                        <a href="<?php echo url('/sent_hawala/delete').'/'.$row['sent_uid']; ?>" class="btn btn-icon btn-sm btn-bg-light btn-icon-danger btn-hover-danger delete_btn_elm" style="padding: 1px 8px; margin: 0px; margin-top: 5px;"><i class="flaticon-delete"></i></a>
                                                        <?php } ?>
                                                    <?php } ?>
                                                </td>
                                                <?php 
                                                    $balance = (float)array_sum($credit_balance) - (float)array_sum($debit_balance);
                                                ?>
                                                <td style="background: #06f7ec ; padding: 0.2rem; color: <?= text_color_amount($balance); ?>;" colspan="2">
                                                    <span><?php echo number_format((float)$balance, 0); ?></span>
                                                </td>
                                                <td style="padding: 0.2rem;">
                                                    <?php if(isset($row['rec_uid']) AND !empty($row['rec_uid'] AND $row['rec_amount'] != 0)){?>
                                                        <?php 
                                                        if(!empty($row['rec_date'])){
                                                            echo display_true_date(date("Y-m-d",strtotime($row['rec_date']))); ?>
                                                            <br>
                                                            <span class="badge badge-warning" style="padding: 0.3em 0.3em; color: #fff; font-size: 10px;">
                                                                <?php echo date("h:i:s a",strtotime($row['rec_date_sorting'])); ?>
                                                            </span>  
                                                        <?php } ?>
                                                    <?php } ?>
                                                        
                                                </td>
                                                <td style="color: #e81dbe  !important; padding: 0.2rem;">
                                                    <?php if(isset($row['rec_uid']) AND !empty($row['rec_uid'] AND $row['rec_amount'] != 0)){?>
                                                        <a href="<?= $rec_url; ?>" target="_blank">
                                                            <?php if(isset($row['rec_uid']) AND !empty($row['rec_uid'])){ echo $r_hawala_number; }?>
                                                        </a>
                                                    <?php } ?>
                                                </td>
                                                <td style="padding: 0.2rem;">
                                                    <?php if(isset($row['rec_uid']) AND !empty($row['rec_uid'] AND $row['rec_amount'] != 0)){?>
                                                    <?php if(isset($row['rec_uid']) AND !empty($row['rec_uid'])){ echo $r_sender_name; }?>
                                                    <?php } ?>
                                                </td>
                                                <td style="padding: 0.2rem;">
                                                    <?php if(isset($row['rec_uid']) AND !empty($row['rec_uid'] AND $row['rec_amount'] != 0)){?>
                                                    <?php if(isset($row['rec_uid']) AND !empty($row['rec_uid'])){ echo $r_reciever_name; }?>
                                                    <?php } ?>        
                                                </td>
                                                <td class="rec_amount_td">
                                                    <?php if(isset($row['rec_uid']) AND !empty($row['rec_uid'] AND $row['rec_amount'] != 0)){?>
                                                    <?php if($row['rec_amount'] != 0){echo $r_send_currency_symbol.' '.number_format((float)$r_send_amount, 0);} ?>
                                                            <input type="checkbox" data-val="<?php echo $r_send_amount; ?>" name="rec_amount_checkbox" style="width: 7px; height: 7px;">
                                                    <?php } ?>
                                                </td>
                                                <td class="font-manage" class="rec_amount_td">
                                                    <?php if(isset($row['rec_uid']) AND !empty($row['rec_uid'] AND $row['rec_amount'] != 0)){?>
                                                    <?php if(isset($row['rec_uid']) AND !empty($row['rec_uid'])){?>
                                                    <?php if(isset($row['rec_uid']) AND !empty($row['rec_uid'])){?>
                                                        <?php if($row['rec_amount'] != 0){echo number_format((float)$r_rate, 0);} ?>
                                                    <?php }}} ?>
                                                </td>
                                                <td class="font-manage" class="rec_amount_td">
                                                    <?php if(isset($row['rec_uid']) AND !empty($row['rec_uid'] AND $row['rec_amount'] != 0)){?>
                                                        <?php if($row['rec_amount'] != 0){echo $r_recieved_currency_symbol.' '.number_format((float)$r_recieved_amount, 0);} ?>
                                                    <?php } ?>
                                                </td>
                                                <td style="padding: 0.2rem;">
                                                    <?php if(isset($row['rec_uid']) AND !empty($row['rec_uid'] AND $row['rec_amount'] != 0)){?>
                                                    <?php if(!empty($r_province)){ echo $r_province; } ?>
                                                    <?php } ?>
                                                </td>
                                                <td style="padding: 0.2rem;">
                                                    <?php if(isset($row['rec_uid']) AND !empty($row['rec_uid'] AND $row['rec_amount'] != 0)){?>
                                                    <?php if(!empty($row['rec_des'])){ echo $row['rec_des']; } ?>
                                                    <?php } ?>
                                                </td>
                                                <td class="table-action-td" style="padding: 0.2rem;">
                                                    <?php if(isset($row['rec_uid']) AND !empty($row['rec_uid'] AND $row['rec_amount'] != 0)){?>
                                                    <?php if(isset($row['rec_uid']) AND !empty($row['rec_uid'])){?>
                                                        <?php if($row['rec_ref'] == 'pending'){ ?>
                                                            <a href="<?php echo url('/recieved_hawala/status').'/'.$row['rec_uid']; ?>" title="pending" target="_blank" class="btn btn-icon btn-sm btn-bg-light btn-icon-danger btn-hover-danger"><i class="flaticon2-check-mark"></i></a>
                                                        <?php }else{?>
                                                            <?= $row['rec_ref']; ?>
                                                        <?php } ?>
                                                    <?php }} ?>
                                                </td>
                                                <td class="table-action-td" style="z-index: 0; padding: 0.2rem;">
                                                    <?php if(isset($row['rec_uid']) AND !empty($row['rec_uid']) AND $row['rec_amount'] != 0){?>
                                                        <?php if(user_access('recieved_hawala_edit') == true){?>
                                                        <a href="<?php echo url('/recieved_hawala/edit').'/'.$row['rec_uid']; ?>" class="btn btn-icon btn-sm btn-bg-light btn-icon-success btn-hover-success" style="padding: 1px 8px; margin: 0px; margin-top: 5px;"><i class="flaticon-edit"></i></a>
                                                        <?php } ?>
                                                        <?php if(user_access('recieved_hawala_delete') == true){?>
                                                        <a href="<?php echo url('/recieved_hawala/delete').'/'.$row['rec_uid']; ?>" class="btn btn-icon btn-sm btn-bg-light btn-icon-danger btn-hover-danger delete_btn_elm" style="padding: 1px 8px; margin: 0px; margin-top: 5px;"><i class="flaticon-delete"></i></a>
                                                        <?php } ?>
                                                    <?php } ?>
                                                </td>
                                            </tr>
                                        <?php $sic++; } ?>
                                        <tr style="height: 35px;">
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td colspan="2" ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                        </tr>
                                        <tr style="height: 35px;">
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td colspan="2" ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                        </tr>
                                        <tr style="height: 35px;">
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td colspan="2" ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                        </tr>
                                        <tr style="height: 35px;">
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td colspan="2" ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                        </tr>
                                        <tr style="height: 35px;">
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td colspan="2" ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                        </tr>
                                        <tr style="height: 35px;">
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td colspan="2" ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                        </tr>
                                        <tr style="height: 35px;">
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td colspan="2" ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                        </tr>
                                        <tr style="height: 35px;">
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td colspan="2" ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                        </tr>
                                        <tr style="height: 35px;">
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td colspan="2" ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                        </tr>
                                        <tr style="height: 35px;">
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td colspan="2" ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                        </tr>
                                        <tr style="height: 35px;">
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td colspan="2" ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                        </tr>
                                        <tr style="height: 35px;">
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td colspan="2" ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                        </tr>
                                        <tr style="height: 35px;">
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td colspan="2" ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                        </tr>
                                        <tr style="height: 35px;">
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td colspan="2" ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                        </tr>
                                        <tr style="height: 35px;">
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td colspan="2" ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                        </tr>
                                        <tr style="height: 35px;">
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td colspan="2" ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                        </tr>
                                        <tr style="height: 35px;">
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td colspan="2" ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                        </tr>
                                        <tr style="height: 35px;">
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td colspan="2" ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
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
