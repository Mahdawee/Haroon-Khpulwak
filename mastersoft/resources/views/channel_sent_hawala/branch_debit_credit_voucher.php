<style type="text/css">
    #kt_header_mobile{display: none !important;}
    #kt_scrolltop{display: none;}
    #kt_header{display: none;}
    #kt_wrapper{width: 100%; margin: 0 auto; padding: 0; background: #fff; }
    #kt_aside{display: none !important;}
    #kt_footer{display: none !important;}
    th{font-size: 20px !important;}
    th,td{text-align: center !important; font-weight: 900 !important;}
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
        th{font-size: 26px !important;}
        th,td{text-align: center !important; font-weight: 900 !important;}
        .custom-th{font-size: 20px !important;}
        td{font-size: 14px !important;}
    }
    
</style>

<h2 class="text-center h2-custom" style="font-size: 30px !important;"><?= _lang($__language,'hawala_statement__titles_top_report'); ?></h2>



<table class="table table-bordered" style="width: 100%;">
    <thead>
        <tr style="background: #1a1d34 !important;">
            <th style="background: #1a1d34 !important; color: #fff !important;" colspan="10"><?= _lang($__language,'hawala_statement__top_table_title_send_hawala'); ?></th>
            <th style="background: #1a1d34 !important; color: #fff !important;" colspan="2"></th>
            <th style="background: #1a1d34 !important; color: #fff !important;" colspan="10"><?= _lang($__language,'hawala_statement__top_table_title_received_hawala'); ?></th>
        </tr>
        <?php
        $credit_balance = array();
        $debit_balance = array();
        if($is_all == 'no'){
            if($pageDate['old_balance'] >= 0){$credit_balance[] = $pageDate['old_balance'];}else{$debit_balance[] = abs($pageDate['old_balance']);}
        ?>
            <tr style="background: #1a1d34 !important;">
                <th style="background: #06f7ec !important; color: #000;" colspan="10"><?= _lang($__language,'hawala_statement__top_table_title_previous_balance'); ?></th>
                <th style="background: #06f7ec !important; color: <?= text_color_amount($pageDate['old_balance']); ?>;" colspan="2"><?php echo number_format((float)$pageDate['old_balance'], 0); ?></th>
                <th style="background: #06f7ec !important; color: #000;" colspan="10"><?= _lang($__language,'hawala_statement__top_table_title_previous_balance'); ?></th>
            </tr>
        <?php } ?>
        <tr style="background: #1a1d34 !important; color: #fff !important; height: 40px; min-height: 40px;">
            <th class="custom-th" style="background: #1a1d34 !important; color: #fff !important; padding: .4rem; width: 9%;"><?= _lang($__language,'hawala_statement__table_thead_date'); ?></th>
            <th class="custom-th" style="background: #1a1d34 !important; color: #ff88e6; padding: .4rem; width: 7%;"><?= _lang($__language,'hawala_statement__table_thead_hawala_number'); ?></th>
            <th class="custom-th" style="background: #1a1d34 !important; color: #fff !important; padding: .4rem; width: 6%;"><?= _lang($__language,'hawala_statement__table_thead_sender'); ?></th>
            <th class="custom-th" style="background: #1a1d34 !important; color: #fff !important; padding: .4rem; width: 6%;"><?= _lang($__language,'hawala_statement__table_thead_receiver'); ?></th>
            <th class="custom-th" style="background: #1a1d34 !important; color: #fff !important; padding: .4rem; width: 5%;"><?= _lang($__language,'hawala_statement__table_thead_amount'); ?></th>
            <th class="custom-th" style="background: #1a1d34 !important; color: #fff !important; padding: .4rem; width: 6%;"><?= _lang($__language,'hawala_statement__table_thead_rate'); ?></th>
            <th class="custom-th" style="background: #1a1d34 !important; color: #fff !important; padding: .4rem; width: 6%;"><?= _lang($__language,'hawala_statement__table_thead_ex_amount'); ?></th>
            <th class="custom-th" style="background: #1a1d34 !important; color: #fff !important; padding: .4rem; width: 5%;"><?= _lang($__language,'hawala_statement__table_thead_province'); ?></th>
            <th class="custom-th" style="background: #1a1d34 !important; color: #fff !important; padding: .4rem; width: 11%;"><?= _lang($__language,'hawala_statement__table_thead_details'); ?></th>
            <th class="custom-th" style="background: #1a1d34 !important; color: #fff !important; padding: .4rem; width: 5%;"><?= _lang($__language,'hawala_statement__table_thead_source'); ?></th>
            <th class="custom-th" style="background: #1a1d34 !important; color: #fff !important; padding: .4rem; width: 6%; background: #06f7ec !important; color: black !important;" colspan="2"><?= _lang($__language,'hawala_statement__top_table_center_balance'); ?></th>
            <th class="custom-th" style="background: #1a1d34 !important; color: #fff !important; padding: .4rem; width: 9%;"><?= _lang($__language,'hawala_statement__table_thead_date'); ?></th>
            <th class="custom-th" style="background: #1a1d34 !important; color: #fff !important; padding: .4rem; width: 6%;"><?= _lang($__language,'hawala_statement__table_thead_sender'); ?></th>
            <th class="custom-th" style="background: #1a1d34 !important; color: #fff !important; padding: .4rem; width: 6%;"><?= _lang($__language,'hawala_statement__table_thead_receiver'); ?></th>
            <th class="custom-th" style="background: #1a1d34 !important; color: #ff88e6; padding: .4rem; width: 7%;"><?= _lang($__language,'hawala_statement__table_thead_hawala_number'); ?></th>
            <th class="custom-th" style="background: #1a1d34 !important; color: #fff !important; padding: .4rem; width: 5%;"><?= _lang($__language,'hawala_statement__table_thead_amount'); ?></th>
            <th class="custom-th" style="background: #1a1d34 !important; color: #fff !important; padding: .4rem; width: 6%;"><?= _lang($__language,'hawala_statement__table_thead_rate'); ?></th>
            <th class="custom-th" style="background: #1a1d34 !important; color: #fff !important; padding: .4rem; width: 6%;"><?= _lang($__language,'hawala_statement__table_thead_ex_amount'); ?></th>
            <th class="custom-th" style="background: #1a1d34 !important; color: #fff !important; padding: .4rem; width: 5%;"><?= _lang($__language,'hawala_statement__table_thead_province'); ?></th>
            <th class="custom-th" style="background: #1a1d34 !important; color: #fff !important; padding: .4rem; width: 11%;"><?= _lang($__language,'hawala_statement__table_thead_details'); ?></th>
            <th class="custom-th" style="background: #1a1d34 !important; color: #fff !important; padding: .4rem; width: 5%;"><?= _lang($__language,'hawala_statement__table_thead_source'); ?></th>
        </tr>
    </thead>
    <tbody>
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
                <td style="padding: 0.2rem;"><?php if(isset($row['sent_amount']) AND !empty($row['sent_amount']) AND $row['sent_amount'] != 0){ echo $s_sender_name; }?></td>
                <td style="padding: 0.2rem;"><?php if(isset($row['sent_amount']) AND !empty($row['sent_amount']) AND $row['sent_amount'] != 0){ echo $s_reciever_name; }?></td>
                
                <td style="padding: 0.2rem;" class="sent_amount_td">
                    <?php if($row['sent_amount'] != 0 AND !empty($row['sent_amount'])){?>
                        <?php if($row['sent_amount'] != 0){echo $s_send_currency_symbol.' '.number_format((float)$s_send_amount, 0);} ?>
                        <input type="checkbox" data-val="<?php echo $s_send_amount; ?>" name="sent_amount_checkbox" style="width: 7px; height: 7px;">
                    <?php } ?>
                </td>
                <td style="padding: 0.2rem;" class="sent_amount_td">
                    <?php if($row['sent_amount'] != 0 AND !empty($row['sent_amount'])){?>
                        <?php if($row['sent_amount'] != 0){echo number_format((float)$s_rate, 0);} ?>
                    <?php } ?>
                </td>
                <td style="padding: 0.2rem;" class="sent_amount_td">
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
                <td class="rec_amount_td">
                    <?php if(isset($row['rec_uid']) AND !empty($row['rec_uid'] AND $row['rec_amount'] != 0)){?>
                    <?php if(isset($row['rec_uid']) AND !empty($row['rec_uid'])){?>
                    <?php if(isset($row['rec_uid']) AND !empty($row['rec_uid'])){?>
                        <?php if($row['rec_amount'] != 0){echo number_format((float)$r_rate, 0);} ?>
                    <?php }}} ?>
                </td>
                <td class="rec_amount_td">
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
            </tr>
        <?php $sic++; } ?>
    </tbody>
</table>