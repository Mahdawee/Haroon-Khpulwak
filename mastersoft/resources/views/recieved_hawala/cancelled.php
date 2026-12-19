<style type="text/css">
    td{font-weight: 900 !important; font-size: 15px !important;}

    @media print { 
        #kt_header_mobile{display: none !important;}
        #kt_scrolltop{display: none;}
        #kt_header{display: none;}
        #kt_wrapper{width: 100%; margin: 0 auto; padding: 0; background: #fff; }
        #kt_aside{display: none !important;}
        #kt_footer{display: none !important;}
        .pb-md-20, .py-md-20 {
            padding-bottom: 1rem !important;
        }
        .print-show-none-class{display: none !important;}
        .dt-buttons.btn-group{display: none !important;}
        .records-stats{display: none !important;}
        #pagination-stats{display: none !important;}
    }
</style>

<div class="content d-flex flex-column flex-column-fluid" id="kt_content">
    <div class="subheader py-2 py-lg-4 subheader-solid" id="kt_subheader">
        <div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
            <!--begin::Info-->
            <div class="d-flex align-items-center flex-wrap mr-2">
                <!--begin::Page Title-->
                <h5 class="text-dark font-weight-bold mt-2 mb-2 mr-5 fw-9"><?= _lang($__language,'received_hawala__breadcrums_main'); ?></h5>
                <!--end::Page Title-->
                <!--begin::Actions-->
                <div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-4 bg-gray-200"></div>
                <span class="font-weight-bold mr-4"><?= _lang($__language,'received_hawala__breadcrums_list'); ?></span>
                <!-- <a href="#" class="btn btn-light-warning font-weight-bolder btn-sm">Add New</a> -->
                <!--end::Actions-->
            </div>
            <!--end::Info-->
        </div>
    </div>
    <!--begin::Entry-->
    <div class="d-flex flex-column-fluid">
        <!--begin::Container-->
        <div class="container-fluid">
            <!--begin::Dashboard-->

            <div class="row">
                <div class="col-md-12">
                    <div class="card-body bg-white mb-6 mt-3">
                        <form action="<?php echo url('/recieved_hawala');?>" class="print-show-none-class">
                            <input type="hidden" name="listing_filter" value="<?= $listing_filter; ?>">
                            <div class="row clearfix">
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label><?= _lang($__language,'received_hawala__listing_filters_keyword'); ?></label>
                                        <input type="text" name="_search" value="<?= $_search; ?>" placeholder="<?= _lang($__language,'received_hawala__listing_filters_keyword'); ?>" class="form-control">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <label><?= _lang($__language,'received_hawala__listing_filters_status'); ?> </label>
                                    <select class="chosen-select form-control customSelect" name="status">
                                        <option value=""><?= _lang($__language,'received_hawala__listing_filters_status_placeholder'); ?></option>
                                        <option <?php if($status == 'pending'){echo "selected='selected'";}?> value="pending"><?= _lang($__language,'received_hawala__listing_filters_status_pending'); ?></option>
                                        <option <?php if($status == 'passed'){echo "selected='selected'";}?> value="passed"><?= _lang($__language,'received_hawala__listing_filters_status_passed'); ?></option>
                                    </select>
                                </div>

                                <?php if($listing_filter == 'channel'){
                                    $customers = fetch_table_branch('channels');
                                ?>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label><?= _lang($__language,'received_hawala__listing_filters_account'); ?></label>
                                            <select class="chosen-select form-control customSelect" name="account">
                                                <option value=""><?= _lang($__language,'received_hawala__listing_filters_account_placeholder'); ?></option>
                                                <?php foreach($customers as $customer):?>
                                                <option value="<?php echo $customer['account']; ?>" <?php if($account == $customer['account']){ echo 'selected="selected"'; } ?>><?php echo $customer['name']; ?></option>
                                            <?php endforeach;?>
                                            </select>
                                        </div>
                                    </div>
                                <?php }else{?>

                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label><?= _lang($__language,'received_hawala__listing_filters_account'); ?></label>
                                            <select class="chosen-select form-control customSelect" name="account">
                                                <option value=""><?= _lang($__language,'received_hawala__listing_filters_account_placeholder'); ?></option>
                                                <?php foreach(all_branch_company_accounts() as $c_row):?>
                                                    <option value="<?php echo $c_row['uid']; ?>" <?php if($account == $c_row['uid']){ echo 'selected="selected"'; } ?>><?php echo $c_row['account']." (".customer_name($c_row['uid']).")"; ?></option>
                                                <?php endforeach;?>
                                                <?php foreach($customers as $customer):?>
                                                <option value="<?php echo $customer['uid']; ?>" <?php if($account == $customer['uid']){ echo 'selected="selected"'; } ?>><?php echo $customer['account']." (".customer_name($customer['uid']).")"; ?></option>
                                            <?php endforeach;?>
                                            </select>
                                        </div>
                                    </div>

                                <?php } ?>


                                
                                <div class="col-md-3">
                                    <?php
                                    if($calendar == 'english'){ ?>
                                        <div class="form-group">
                                            <label><?= _lang($__language,'received_hawala__listing_filters_from_date'); ?></label>
                                            <input type="date" name="from" value="<?= $start_date; ?>" placeholder="<?= _lang($__language,'received_hawala__listing_filters_from_date_placeholder'); ?>" class="form-control">
                                        </div>
                                    <?php } else{?>
                                        <div class="form-group">
                                            <label><?= _lang($__language,'received_hawala__listing_filters_from_date'); ?></label>
                                            <input type="text" name="from" value="<?= $start_date; ?>" placeholder="<?= _lang($__language,'received_hawala__listing_filters_from_date_placeholder'); ?>" class="form-control persian-date">
                                        </div>
                                    <?php } ?>
                                </div>
                                <div class="col-md-3">
                                    <?php
                                    if($calendar == 'english'){ ?>
                                        <div class="form-group">
                                            <label><?= _lang($__language,'received_hawala__listing_filters_to_date'); ?></label>
                                            <input type="date" name="to" value="<?= $end_date; ?>" placeholder="<?= _lang($__language,'received_hawala__listing_filters_to_date_placeholder'); ?>" class="form-control">
                                        </div>
                                    <?php } else{?>
                                        <div class="form-group">
                                            <label><?= _lang($__language,'received_hawala__listing_filters_to_date'); ?></label>
                                            <input type="text" name="to" value="<?= $end_date; ?>" placeholder="<?= _lang($__language,'received_hawala__listing_filters_to_date_placeholder'); ?>" class="form-control persian-date">
                                        </div>
                                    <?php } ?>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label><?= _lang($__language,'received_hawala__listing_filters_type'); ?></label>
                                        <select class="chosen-select form-control customSelect" name="type">
                                            <option value=""><?= _lang($__language,'received_hawala__listing_filters_type_placeholder'); ?></option>
                                            <option <?php if($type == 'central'){echo "selected='selected'";}?> value="central"><?= _lang($__language,'received_hawala__listing_filters_type_main_branch'); ?></option>
                                            <option <?php if($type == 'transit'){echo "selected='selected'";}?> value="transit"><?= _lang($__language,'received_hawala__listing_filters_type_transit'); ?></option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-1" style="margin-top: 23px;">
                                    <div class="form-group">                             
                                        <input type="submit" class="btn btn-success btn-shadow filter_btn" value="<?= _lang($__language,'received_hawala__listing_filters_search_button'); ?>" />
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <!--begin::Row-->
            <div class="row">
                <div class="col-md-12">
                    <div class="card card-custom">
                        <div class="card-header flex-wrap border-0 pb-0">
                            <div class="card-title">
                                <h2 style="font-weight: 900;"><?= _lang($__language,'received_hawala__listing_top_title_cancelled'); ?></h2>
                            </div>
                        </div>

                        <div class="card-body">
                            <!--begin: Datatable-->
                            
                            <!-- show all columns -->
                            <div class="recieved_hawala_all_columns">
                                <div class="table-responsive hide-table-info">
                                    <table class="table table-bordered table-checkable custom-datatable-long mt-8">
                                        <thead>
                                            <tr class="text-center">
                                                <?php if(in_array('serial_num', $listing_columns)){?>
                                                    <th class="bg-success rec-hawala-listing-bg-thead" style="width: 60px; min-width: 60px; max-width: 60px;"><?= _lang($__language,'received_hawala__listing_thead_sr'); ?></th>
                                                <?php } ?>

                                                <?php if(in_array('date', $listing_columns)){?>
                                                    <th class="bg-success rec-hawala-listing-bg-thead" style="width: 60px; min-width: 60px; max-width: 60px;"><?= _lang($__language,'received_hawala__listing_thead_date'); ?></th>
                                                <?php } ?>

                                                <?php if(in_array('hawala_num', $listing_columns)){?>
                                                    <th class="bg-success rec-hawala-listing-bg-thead" style="width: 60px; min-width: 60px; max-width: 60px;"><?= _lang($__language,'received_hawala__listing_thead_hawala_number'); ?></th>
                                                <?php } ?>

                                                <?php if(in_array('sender', $listing_columns)){?>
                                                    <th class="bg-success rec-hawala-listing-bg-thead" style="width: 110px; min-width: 110px; max-width: 110px;"><?= _lang($__language,'received_hawala__listing_thead_sender'); ?></th>
                                                <?php } ?>

                                                <?php if(in_array('receiver', $listing_columns)){?>
                                                    <th class="bg-success rec-hawala-listing-bg-thead" style="width: 110px; min-width: 110px; max-width: 110px;"><?= _lang($__language,'received_hawala__listing_thead_receiver'); ?></th>
                                                <?php } ?>

                                                <?php if(in_array('from_channel', $listing_columns)){?>
                                                    <th class="bg-success rec-hawala-listing-bg-thead" style="width: 110px; min-width: 120px; max-width: 120px;"><?= _lang($__language,'channel_received_hawala__listing_thead_from_channel'); ?></th>
                                                <?php } ?>

                                                <?php if(in_array('to_channel', $listing_columns)){?>
                                                    <th class="bg-success rec-hawala-listing-bg-thead" style="width: 120px; min-width: 120px; max-width: 120px;"><?= _lang($__language,'channel_received_hawala__listing_thead_to_channel'); ?></th>
                                                <?php } ?>

                                                <?php if(in_array('province', $listing_columns)){?>
                                                    <th class="bg-success rec-hawala-listing-bg-thead" style="width: 100px; min-width: 100px; max-width: 100px;"><?= _lang($__language,'received_hawala__listing_thead_province'); ?></th>
                                                <?php } ?>

                                                <?php if(in_array('amount', $listing_columns)){?>
                                                    <th class="bg-success rec-hawala-listing-bg-thead" style="width: 120px; min-width: 120px; max-width: 120px;"><?= _lang($__language,'received_hawala__listing_thead_amount'); ?></th>
                                                <?php } ?>

                                                <?php if(in_array('rate', $listing_columns)){?>
                                                    <th class="bg-success rec-hawala-listing-bg-thead" style="width: 60px; min-width: 60px; max-width: 60px;"><?= _lang($__language,'received_hawala__listing_thead_rate'); ?></th>
                                                <?php } ?>

                                                <?php if(in_array('ex_amount', $listing_columns)){?>
                                                    <th class="bg-success rec-hawala-listing-bg-thead" style="width: 120px; min-width: 120px; max-width: 120px;"><?= _lang($__language,'received_hawala__listing_thead_exchange_amount'); ?></th>
                                                <?php } ?>

                                                <?php if(in_array('nic', $listing_columns)){?>
                                                    <th class="bg-success rec-hawala-listing-bg-thead" style="width: 120px; min-width: 120px; max-width: 120px;"><?= _lang($__language,'received_hawala__listing_thead_nic'); ?></th>
                                                <?php } ?>

                                                <?php if(in_array('mobile', $listing_columns)){?>
                                                    <th class="bg-success rec-hawala-listing-bg-thead" style="width: 80px; min-width: 80px; max-width: 80px;"><?= _lang($__language,'received_hawala__listing_thead_mobile'); ?></th>
                                                <?php } ?>

                                                <?php if(in_array('doc', $listing_columns)){?>
                                                    <th class="bg-success rec-hawala-listing-bg-thead" style="width: 60px; min-width: 60px; max-width: 60px;"><?= _lang($__language,'received_hawala__listing_thead_document'); ?></th>
                                                <?php } ?>

                                                <?php if(in_array('s_h_num', $listing_columns)){?>
                                                    <th class="bg-success rec-hawala-listing-bg-thead" style="width: 110px; min-width: 120px; max-width: 120px;"><?= _lang($__language,'channel_received_hawala__listing_thead_sent_hawala_number'); ?></th>
                                                <?php } ?>

                                                <?php if(in_array('status', $listing_columns)){?>
                                                    <th class="bg-success rec-hawala-listing-bg-thead" style="width: 100px; min-width: 100px; max-width: 100px;"><?= _lang($__language,'received_hawala__listing_thead_status'); ?></th>
                                                <?php } ?>

                                                <?php if(in_array('account', $listing_columns)){?>
                                                    <th class="bg-success rec-hawala-listing-bg-thead" style="width: 100px; min-width: 100px; max-width: 100px;"><?= _lang($__language,'received_hawala__listing_thead_to_account'); ?></th>
                                                <?php } ?>

                                                <?php if(in_array('ch_com', $listing_columns)){?>
                                                    <th class="bg-success rec-hawala-listing-bg-thead" style="width: 100px; min-width: 100px; max-width: 100px;"><?= _lang($__language,'received_hawala__listing_thead_channel_commission'); ?></th>
                                                <?php } ?>

                                                <?php if(in_array('mo_com', $listing_columns)){?>
                                                    <th class="bg-success rec-hawala-listing-bg-thead" style="width: 100px; min-width: 100px; max-width: 100px;"><?= _lang($__language,'received_hawala__listing_thead_branch_commission'); ?></th>
                                                <?php } ?>

                                                <?php if(in_array('by', $listing_columns)){?>
                                                    <th class="bg-success rec-hawala-listing-bg-thead" style="width: 100px; min-width: 100px; max-width: 100px;"><?= _lang($__language,'received_hawala__listing_thead_by'); ?></th>
                                                <?php } ?>

                                                <?php if(in_array('action', $listing_columns)){?>
                                                    <th class="no-sorting bg-success rec-hawala-listing-bg-thead" style="width: 80px; min-width: 80px; max-width: 80px;"><?= _lang($__language,'received_hawala__listing_thead_action'); ?></th>
                                                <?php } ?>
                                            </tr>
                                        </thead>

                                        <tbody id="page-records-body">
                                            <?php 
                                                $sr_num = (float)$records['from'];
                                                $rec_total = 0;
                                                $send_total = 0;

                                                $rec_currency_totals = array();
                                                $send_currency_totals = array();
                                                $dr_com_totals = [];
                                                $cr_com_totals = [];
                                                foreach($pageData as $row){  
                                                    $shnum = NULL;
                                                    $sent_hawala = fetch_table_where('sent_hawala','received_hawala_uid',$row['uid'],true);
                                                    if(!empty($sent_hawala))
                                                    {
                                                        $shnum = $sent_hawala['hawala_num'];
                                                    }
                                                    if($row['status'] == 'pending')
                                                    {
                                                        $tr_class = 'bg-pending-row';
                                                    }
                                                    else if($row['status'] == 'transferred')
                                                    {
                                                        $tr_class = 'bg-transferred-row';
                                                    }
                                                    else
                                                    {
                                                        $tr_class = 'bg-passed-row';
                                                    }
                                                $action_hawala = 'do_action';                                               
                                                    if(!empty($row['sent_hawala_ref']))
                                                    {
                                                        $path = 'sent_hawala';
                                                    }
                                                    else
                                                    {
                                                        $path = 'recieved_hawala';
                                                    }

                                                    if($row['is_channel'] == 'yes' AND $row['status'] != 'pending' AND $row['channel_type'] == 'transit')
                                                    {
                                                        $action_hawala = 'no_action';
                                                    }
                                                    $rec_amount_limit = currency_max_limit($row['rec_currency'],$row['rec_amount']);
                                                    $rec_commission_limit = currency_max_limit($row['rec_currency'],$row['commission']);
                                                    $send_commission_limit = currency_max_limit($row['send_currency'],$row['commission']);
                                                    $send_amount_limit = currency_max_limit($row['send_currency'],$row['send_amount']);
                                                    if($user_list_type == 'white_list'){
                                                    if($rec_amount_limit == true && $rec_commission_limit == true && $send_amount_limit == true && $send_commission_limit == true){
                                                        $rec_total += $row['rec_amount'];
                                                        $send_total += $row['send_amount'];

                                                        if(!array_key_exists($row['rec_currency'], $rec_currency_totals))
                                                        {
                                                            $rec_currency_totals[$row['rec_currency']] = array();
                                                        }
                                                        $rec_currency_totals[$row['rec_currency']][] = $row['rec_amount'];

                                                        if(!array_key_exists($row['send_currency'], $send_currency_totals))
                                                        {
                                                            $send_currency_totals[$row['send_currency']] = array();
                                                        }
                                                        $send_currency_totals[$row['send_currency']][] = $row['send_amount'];

                                                        if(!array_key_exists($row['debit_commission_currency'], $dr_com_totals))
                                                        {
                                                            $dr_com_totals[$row['debit_commission_currency']] = array();
                                                        }
                                                        $dr_com_totals[$row['debit_commission_currency']][] = $row['debit_commission'];

                                                        if(!array_key_exists($row['credit_commission_currency'], $cr_com_totals))
                                                        {
                                                            $cr_com_totals[$row['credit_commission_currency']] = array();
                                                        }
                                                        $cr_com_totals[$row['credit_commission_currency']][] = $row['credit_commission'];

                                            ?>
                                            <tr class="text-center <?= $tr_class; ?>">
                                                <?php if(in_array('serial_num', $listing_columns)){?>
                                                    <td><?= $sr_num++; ?></td>
                                                <?php } ?>

                                                <?php if(in_array('date', $listing_columns)){?>
                                                    <td>
                                                        <?= display_true_date($row['rec_hawala_date']); ?>
                                                        <br>
                                                        <span class="badge badge-warning" style="padding: 0.3em 0.3em; color: #fff; font-size: 10px;">
                                                            <?php echo date("h:i:s a",strtotime($row['sorting_date_time'])); ?>
                                                        </span> 
                                                    </td>
                                                <?php } ?>

                                                <?php if(in_array('hawala_num', $listing_columns)){?>
                                                    <td><?= $row['rec_hawala_num']; ?></td>
                                                <?php } ?>

                                                <?php if(in_array('sender', $listing_columns)){?>
                                                    <td><?= $row['sender_name']; ?></td>
                                                <?php } ?>

                                                <?php if(in_array('receiver', $listing_columns)){?>
                                                    <td><?= $row['reciever_name']; ?></td>
                                                <?php } ?>


                                                <?php if(in_array('from_channel', $listing_columns)){?>
                                                    <?php if($row['is_channel'] == 'yes'){?>
                                                        <td><?= channel_account_name($row['from_account']); ?></td>
                                                    <?php }else{?>
                                                        <td><?= $row['from_account_name']; ?></td>
                                                    <?php } ?>
                                                <?php } ?>

                                                <?php if(in_array('to_channel', $listing_columns)){?>
                                                    <?php if($row['is_channel'] == 'yes'){?>
                                                        <td><?= channel_account_name($row['to_account']); ?></td>
                                                    <?php }else{?>
                                                        <td><?= $row['to_account_name']; ?></td>
                                                    <?php } ?>
                                                <?php } ?>

                                                <?php if(in_array('province', $listing_columns)){?>
                                                    <td><?= $row['province']; ?></td>
                                                <?php } ?>

                                                <?php if(in_array('amount', $listing_columns)){?>
                                                    <td class="font-manage"><?= currency_symbol($row['rec_currency'])." ".number_format((float)$row['rec_amount'], 2);?></td>
                                                <?php } ?>

                                                <?php if(in_array('rate', $listing_columns)){?>
                                                    <td class="font-manage"><?= number_format((float)$row['rate'], 2);?></td>
                                                <?php } ?>

                                                <?php if(in_array('ex_amount', $listing_columns)){?>
                                                    <td class="font-manage"><?= currency_symbol($row['send_currency'])." ".number_format((float)$row['send_amount'], 2);?></td>
                                                <?php } ?>

                                                <?php if(in_array('nic', $listing_columns)){?>
                                                    <td><?= $row['nic'];?></td>
                                                <?php } ?>

                                                <?php if(in_array('mobile', $listing_columns)){?>
                                                    <td><?= $row['mobile'];?></td>
                                                <?php } ?>

                                                <?php if(in_array('doc', $listing_columns)){?>
                                                    <td class="text-center table-action-td">
                                                        <?php if(!empty($row['hawala_doc'])){?>
                                                        <a href="<?php echo url('/').'/assets/'.$path.'/'.$row['hawala_doc']; ?>" target="_blank" class="btn btn-icon btn-sm btn-bg-light btn-icon-warning btn-hover-warning"><i class="flaticon-eye"></i></a>
                                                        <a href="<?php echo url('/').'/assets/'.$path.'/'.$row['hawala_doc']; ?>" download class="btn btn-icon btn-sm btn-bg-light btn-icon-dark btn-hover-dark"><i class="flaticon-download"></i></a>
                                                        <?php }else{?>
                                                            <span class="badge badge-danger" style="padding: 0.3em 0.3em; color: #fff; font-size: 11px; font-weight: 900; width: 100% !important;">اسناد نسته</span>
                                                        <?php } ?>
                                                    </td>
                                                <?php } ?>


                                                <?php if(in_array('s_h_num', $listing_columns)){?>
                                                    <td><?= $shnum; ?></td>
                                                <?php } ?>

                                                <?php if(in_array('status', $listing_columns)){?>
                                                    <td><span style="width: 100% !important; height: 100% !important;" class="btn btn-danger btn-shadow font-weight-bold btn-sm" title="passed"><?= _lang($__language,'channel_received_hawala__listing_filters_status_cancelled'); ?></span></td>
                                                <?php } ?>

                                                <?php if(in_array('account', $listing_columns)){?>
                                                    <td class="font-manage"><?= $row['to_account_name'];?></td>
                                                <?php } ?>

                                                <?php if(in_array('ch_com', $listing_columns)){?>
                                                    <td class="font-manage"><?= currency_symbol($row['credit_commission_currency'])." ".number_format((float)$row['credit_commission'], 2);?></td>
                                                <?php } ?>

                                                <?php if(in_array('mo_com', $listing_columns)){?>
                                                    <td class="font-manage"><?= currency_symbol($row['debit_commission_currency'])." ".number_format((float)$row['debit_commission'], 2);?></td>
                                                <?php } ?>

                                                <?php if(in_array('by', $listing_columns)){?>
                                                    <td class="font-manage"><?= $row['user_name'];?></td>
                                                <?php } ?>

                                                <?php if(in_array('action', $listing_columns)){?>
                                                    <td class="text-center table-action-td">
                                                        <?php if(user_access('delete_received_hawala') == true){?>
                                                        <a href="<?php echo url('/recieved_hawala/delete').'/'.$row['uid']; ?>" data-msg="<?= _lang($__language,'received_hawala__no_action_text_msg'); ?>" class="btn btn-icon btn-sm btn-bg-light btn-icon-danger btn-hover-danger delete_btn_elm <?= $action_hawala; ?>"><i class="flaticon-delete"></i></a>
                                                        <?php } ?>
                                                    </td>
                                                <?php } ?>
                                            </tr>
                                        <?php }else if(!empty($row['hawala_doc'])){
                                                $rec_total += $row['rec_amount'];
                                                $send_total += $row['send_amount'];

                                                if(!array_key_exists($row['rec_currency'], $rec_currency_totals))
                                                {
                                                    $rec_currency_totals[$row['rec_currency']] = array();
                                                }
                                                $rec_currency_totals[$row['rec_currency']][] = $row['rec_amount'];

                                                if(!array_key_exists($row['send_currency'], $send_currency_totals))
                                                {
                                                    $send_currency_totals[$row['send_currency']] = array();
                                                }
                                                $send_currency_totals[$row['send_currency']][] = $row['send_amount'];

                                                if(!array_key_exists($row['debit_commission_currency'], $dr_com_totals))
                                                {
                                                    $dr_com_totals[$row['debit_commission_currency']] = array();
                                                }
                                                $dr_com_totals[$row['debit_commission_currency']][] = $row['debit_commission'];

                                                if(!array_key_exists($row['credit_commission_currency'], $cr_com_totals))
                                                {
                                                    $cr_com_totals[$row['credit_commission_currency']] = array();
                                                }
                                                $cr_com_totals[$row['credit_commission_currency']][] = $row['credit_commission'];
                                            ?>
                                            <tr class="text-center <?= $tr_class; ?>">

                                                <?php if(in_array('serial_num', $listing_columns)){?>
                                                    <td><?= $sr_num++; ?></td>
                                                <?php } ?>

                                                <?php if(in_array('date', $listing_columns)){?>
                                                    <td>
                                                        <?= display_true_date($row['rec_hawala_date']); ?>
                                                        <br>
                                                        <span class="badge badge-warning" style="padding: 0.3em 0.3em; color: #fff; font-size: 10px;">
                                                            <?php echo date("h:i:s a",strtotime($row['sorting_date_time'])); ?>
                                                        </span> 
                                                    </td>
                                                <?php } ?>

                                                <?php if(in_array('hawala_num', $listing_columns)){?>
                                                    <td><?= $row['rec_hawala_num']; ?></td>
                                                <?php } ?>

                                                <?php if(in_array('sender', $listing_columns)){?>
                                                    <td><?= $row['sender_name']; ?></td>
                                                <?php } ?>

                                                <?php if(in_array('receiver', $listing_columns)){?>
                                                    <td><?= $row['reciever_name']; ?></td>
                                                <?php } ?>


                                                <?php if(in_array('from_channel', $listing_columns)){?>
                                                    <?php if($row['is_channel'] == 'yes'){?>
                                                        <td><?= channel_account_name($row['from_account']); ?></td>
                                                    <?php }else{?>
                                                        <td><?= $row['from_account_name']; ?></td>
                                                    <?php } ?>
                                                <?php } ?>

                                                <?php if(in_array('to_channel', $listing_columns)){?>
                                                    <?php if($row['is_channel'] == 'yes'){?>
                                                        <td><?= channel_account_name($row['to_account']); ?></td>
                                                    <?php }else{?>
                                                        <td><?= $row['to_account_name']; ?></td>
                                                    <?php } ?>
                                                <?php } ?>

                                                <?php if(in_array('province', $listing_columns)){?>
                                                    <td><?= $row['province']; ?></td>
                                                <?php } ?>

                                                <?php if(in_array('amount', $listing_columns)){?>
                                                    <td class="font-manage"><?= currency_symbol($row['rec_currency'])." ".number_format((float)$row['rec_amount'], 2);?></td>
                                                <?php } ?>

                                                <?php if(in_array('rate', $listing_columns)){?>
                                                    <td class="font-manage"><?= number_format((float)$row['rate'], 2);?></td>
                                                <?php } ?>

                                                <?php if(in_array('ex_amount', $listing_columns)){?>
                                                    <td class="font-manage"><?= currency_symbol($row['send_currency'])." ".number_format((float)$row['send_amount'], 2);?></td>
                                                <?php } ?>

                                                <?php if(in_array('nic', $listing_columns)){?>
                                                    <td><?= $row['nic'];?></td>
                                                <?php } ?>

                                                <?php if(in_array('mobile', $listing_columns)){?>
                                                    <td><?= $row['mobile'];?></td>
                                                <?php } ?>

                                                <?php if(in_array('doc', $listing_columns)){?>
                                                    <td class="text-center table-action-td">
                                                        <?php if(!empty($row['hawala_doc'])){?>
                                                        <a href="<?php echo url('/').'/assets/'.$path.'/'.$row['hawala_doc']; ?>" target="_blank" class="btn btn-icon btn-sm btn-bg-light btn-icon-warning btn-hover-warning"><i class="flaticon-eye"></i></a>
                                                        <a href="<?php echo url('/').'/assets/'.$path.'/'.$row['hawala_doc']; ?>" download class="btn btn-icon btn-sm btn-bg-light btn-icon-dark btn-hover-dark"><i class="flaticon-download"></i></a>
                                                        <?php }else{?>
                                                            <span class="badge badge-danger" style="padding: 0.3em 0.3em; color: #fff; font-size: 11px; font-weight: 900; width: 100% !important;">اسناد نسته</span>
                                                        <?php } ?>
                                                    </td>
                                                <?php } ?>


                                                <?php if(in_array('s_h_num', $listing_columns)){?>
                                                    <td><?= $shnum; ?></td>
                                                <?php } ?>

                                                <?php if(in_array('status', $listing_columns)){?>
                                                    <td><span style="width: 100% !important; height: 100% !important;" class="btn btn-danger btn-shadow font-weight-bold btn-sm" title="passed"><?= _lang($__language,'channel_received_hawala__listing_filters_status_cancelled'); ?></span></td>
                                                <?php } ?>

                                                <?php if(in_array('account', $listing_columns)){?>
                                                    <td class="font-manage"><?= $row['to_account_name'];?></td>
                                                <?php } ?>


                                                <?php if(in_array('ch_com', $listing_columns)){?>
                                                    <td class="font-manage"><?= currency_symbol($row['credit_commission_currency'])." ".number_format((float)$row['credit_commission'], 2);?></td>
                                                <?php } ?>

                                                <?php if(in_array('mo_com', $listing_columns)){?>
                                                    <td class="font-manage"><?= currency_symbol($row['debit_commission_currency'])." ".number_format((float)$row['debit_commission'], 2);?></td>
                                                <?php } ?>

                                                <?php if(in_array('by', $listing_columns)){?>
                                                    <td class="font-manage"><?= $row['user_name'];?></td>
                                                <?php } ?>

                                                <?php if(in_array('action', $listing_columns)){?>
                                                    <td class="text-center table-action-td">
                                                        <?php if(user_access('delete_received_hawala') == true){?>
                                                        <a href="<?php echo url('/recieved_hawala/delete').'/'.$row['uid']; ?>" data-msg="<?= _lang($__language,'received_hawala__no_action_text_msg'); ?>" class="btn btn-icon btn-sm btn-bg-light btn-icon-danger btn-hover-danger delete_btn_elm <?= $action_hawala; ?>"><i class="flaticon-delete"></i></a>
                                                        <?php } ?>
                                                    </td>
                                                <?php } ?>
                                            </tr>
                                        <?php } }else{
                                                $rec_total += $row['rec_amount'];
                                                $send_total += $row['send_amount'];

                                                if(!array_key_exists($row['rec_currency'], $rec_currency_totals))
                                                {
                                                    $rec_currency_totals[$row['rec_currency']] = array();
                                                }
                                                $rec_currency_totals[$row['rec_currency']][] = $row['rec_amount'];

                                                if(!array_key_exists($row['send_currency'], $send_currency_totals))
                                                {
                                                    $send_currency_totals[$row['send_currency']] = array();
                                                }
                                                $send_currency_totals[$row['send_currency']][] = $row['send_amount'];

                                                if(!array_key_exists($row['debit_commission_currency'], $dr_com_totals))
                                                {
                                                    $dr_com_totals[$row['debit_commission_currency']] = array();
                                                }
                                                $dr_com_totals[$row['debit_commission_currency']][] = $row['debit_commission'];

                                                if(!array_key_exists($row['credit_commission_currency'], $cr_com_totals))
                                                {
                                                    $cr_com_totals[$row['credit_commission_currency']] = array();
                                                }
                                                $cr_com_totals[$row['credit_commission_currency']][] = $row['credit_commission'];
                                            ?>
                                            <tr class="text-center <?= $tr_class; ?>">
                                                <?php if(in_array('serial_num', $listing_columns)){?>
                                                    <td><?= $sr_num++; ?></td>
                                                <?php } ?>

                                                <?php if(in_array('date', $listing_columns)){?>
                                                    <td>
                                                        <?= display_true_date($row['rec_hawala_date']); ?>
                                                        <br>
                                                        <span class="badge badge-warning" style="padding: 0.3em 0.3em; color: #fff; font-size: 10px;">
                                                            <?php echo date("h:i:s a",strtotime($row['sorting_date_time'])); ?>
                                                        </span> 
                                                    </td>
                                                <?php } ?>

                                                <?php if(in_array('hawala_num', $listing_columns)){?>
                                                    <td><?= $row['rec_hawala_num']; ?></td>
                                                <?php } ?>

                                                <?php if(in_array('sender', $listing_columns)){?>
                                                    <td><?= $row['sender_name']; ?></td>
                                                <?php } ?>

                                                <?php if(in_array('receiver', $listing_columns)){?>
                                                    <td><?= $row['reciever_name']; ?></td>
                                                <?php } ?>


                                                <?php if(in_array('from_channel', $listing_columns)){?>
                                                    <?php if($row['is_channel'] == 'yes'){?>
                                                        <td><?= channel_account_name($row['from_account']); ?></td>
                                                    <?php }else{?>
                                                        <td><?= $row['from_account_name']; ?></td>
                                                    <?php } ?>
                                                <?php } ?>

                                                <?php if(in_array('to_channel', $listing_columns)){?>
                                                    <?php if($row['is_channel'] == 'yes'){?>
                                                        <td><?= channel_account_name($row['to_account']); ?></td>
                                                    <?php }else{?>
                                                        <td><?= $row['to_account_name']; ?></td>
                                                    <?php } ?>
                                                <?php } ?>

                                                <?php if(in_array('province', $listing_columns)){?>
                                                    <td><?= $row['province']; ?></td>
                                                <?php } ?>

                                                <?php if(in_array('amount', $listing_columns)){?>
                                                    <td class="font-manage"><?= currency_symbol($row['rec_currency'])." ".number_format((float)$row['rec_amount'], 2);?></td>
                                                <?php } ?>

                                                <?php if(in_array('rate', $listing_columns)){?>
                                                    <td class="font-manage"><?= number_format((float)$row['rate'], 2);?></td>
                                                <?php } ?>

                                                <?php if(in_array('ex_amount', $listing_columns)){?>
                                                    <td class="font-manage"><?= currency_symbol($row['send_currency'])." ".number_format((float)$row['send_amount'], 2);?></td>
                                                <?php } ?>

                                                <?php if(in_array('nic', $listing_columns)){?>
                                                    <td><?= $row['nic'];?></td>
                                                <?php } ?>

                                                <?php if(in_array('mobile', $listing_columns)){?>
                                                    <td><?= $row['mobile'];?></td>
                                                <?php } ?>

                                                <?php if(in_array('doc', $listing_columns)){?>
                                                    <td class="text-center table-action-td">
                                                        <?php if(!empty($row['hawala_doc'])){?>
                                                        <a href="<?php echo url('/').'/assets/'.$path.'/'.$row['hawala_doc']; ?>" target="_blank" class="btn btn-icon btn-sm btn-bg-light btn-icon-warning btn-hover-warning"><i class="flaticon-eye"></i></a>
                                                        <a href="<?php echo url('/').'/assets/'.$path.'/'.$row['hawala_doc']; ?>" download class="btn btn-icon btn-sm btn-bg-light btn-icon-dark btn-hover-dark"><i class="flaticon-download"></i></a>
                                                        <?php }else{?>
                                                            <span class="badge badge-danger" style="padding: 0.3em 0.3em; color: #fff; font-size: 11px; font-weight: 900; width: 100% !important;">اسناد نسته</span>
                                                        <?php } ?>
                                                    </td>
                                                <?php } ?>


                                                <?php if(in_array('s_h_num', $listing_columns)){?>
                                                    <td><?= $shnum; ?></td>
                                                <?php } ?>

                                                <?php if(in_array('status', $listing_columns)){?>
                                                    <td><span style="width: 100% !important; height: 100% !important;" class="btn btn-danger btn-shadow font-weight-bold btn-sm" title="passed"><?= _lang($__language,'channel_received_hawala__listing_filters_status_cancelled'); ?></span></td>
                                                <?php } ?>

                                                <?php if(in_array('account', $listing_columns)){?>
                                                    <td class="font-manage"><?= $row['to_account_name'];?></td>
                                                <?php } ?>

                                                <?php if(in_array('ch_com', $listing_columns)){?>
                                                    <td class="font-manage"><?= currency_symbol($row['credit_commission_currency'])." ".number_format((float)$row['credit_commission'], 2);?></td>
                                                <?php } ?>

                                                <?php if(in_array('mo_com', $listing_columns)){?>
                                                    <td class="font-manage"><?= currency_symbol($row['debit_commission_currency'])." ".number_format((float)$row['debit_commission'], 2);?></td>
                                                <?php } ?>

                                                <?php if(in_array('by', $listing_columns)){?>
                                                    <td class="font-manage"><?= $row['user_name'];?></td>
                                                <?php } ?>

                                                <?php if(in_array('action', $listing_columns)){?>
                                                    <td class="text-center table-action-td">
                                                        <?php if(user_access('delete_received_hawala') == true){?>
                                                        <a href="<?php echo url('/recieved_hawala/delete').'/'.$row['uid']; ?>" data-msg="<?= _lang($__language,'received_hawala__no_action_text_msg'); ?>" class="btn btn-icon btn-sm btn-bg-light btn-icon-danger btn-hover-danger delete_btn_elm <?= $action_hawala; ?>"><i class="flaticon-delete"></i></a>
                                                        <?php } ?>
                                                    </td>
                                                <?php } ?>
                                            </tr>
                                        <?php }} ?>
                                        <tr class="text-center">
                                            <?php if(in_array('serial_num', $listing_columns)){?>
                                                <td style="color: transparent;"><span style="display: none;"><?= $sr_num+90000;?></span></td>
                                            <?php } ?>

                                            <?php if(in_array('date', $listing_columns)){?>
                                                <td></td>
                                            <?php } ?>

                                            <?php if(in_array('hawala_num', $listing_columns)){?>
                                                <td ><strong class="font-manage"><?= _lang($__language,'received_hawala__listing_thead_total'); ?></strong></td>
                                            <?php } ?>


                                            <?php if(in_array('sender', $listing_columns)){?>
                                                <td></td>
                                            <?php } ?>

                                            <?php if(in_array('receiver', $listing_columns)){?>
                                                <td></td>
                                            <?php } ?>

                                            <?php if(in_array('from_channel', $listing_columns)){?>
                                                <td></td>
                                            <?php } ?>

                                            <?php if(in_array('to_channel', $listing_columns)){?>
                                                <td></td>
                                            <?php } ?>

                                            <?php if(in_array('province', $listing_columns)){?>
                                                <td></td>
                                            <?php } ?>

                                            <?php if(in_array('amount', $listing_columns)){?>
                                                <td class="font-manage">
                                                    
                                                        <?php 
                                                            if(!empty($rec_currency_totals))
                                                            {
                                                                foreach($rec_currency_totals as $r_cr => $row){
                                                                    echo currency_symbol($r_cr).' '.amount_number_format(array_sum($row)).'<br>';
                                                                }
                                                            }
                                                        ?>
                                                </td>
                                            <?php } ?>

                                            <?php if(in_array('rate', $listing_columns)){?>
                                                <td></td>
                                            <?php } ?>

                                            <?php if(in_array('ex_amount', $listing_columns)){?>
                                                <td class="font-manage">
                                                    <?php 
                                                        if(!empty($send_currency_totals))
                                                        {
                                                            foreach($send_currency_totals as $s_cr => $row){
                                                                echo currency_symbol($s_cr).' '.amount_number_format(array_sum($row)).'<br>';
                                                            }
                                                        }
                                                    ?>
                                                </td>
                                            <?php } ?>

                                            <?php if(in_array('nic', $listing_columns)){?>
                                                <td></td>
                                            <?php } ?>
                                            <?php if(in_array('mobile', $listing_columns)){?>
                                                <td></td>
                                            <?php } ?>
                                            <?php if(in_array('doc', $listing_columns)){?>
                                                <td></td>
                                            <?php } ?>
                                            <?php if(in_array('s_h_num', $listing_columns)){?>
                                                <td></td>
                                            <?php } ?>
                                            <?php if(in_array('status', $listing_columns)){?>
                                                <td></td>
                                            <?php } ?>

                                            <?php if(in_array('account', $listing_columns)){?>
                                                <td></td>
                                            <?php } ?>

                                            <?php if(in_array('ch_com', $listing_columns)){?>
                                                <td class="font-manage">
                                                    
                                                        <?php 
                                                            if(!empty($cr_com_totals))
                                                            {
                                                                foreach($cr_com_totals as $r_cr => $row){
                                                                    echo currency_symbol($r_cr).' '.amount_number_format(array_sum($row)).'<br>';
                                                                }
                                                            }
                                                        ?>
                                                </td>
                                            <?php } ?>

                                            <?php if(in_array('mo_com', $listing_columns)){?>
                                                <td class="font-manage">
                                                    
                                                        <?php 
                                                            if(!empty($dr_com_totals))
                                                            {
                                                                foreach($dr_com_totals as $r_cr => $row){
                                                                    echo currency_symbol($r_cr).' '.amount_number_format(array_sum($row)).'<br>';
                                                                }
                                                            }
                                                        ?>
                                                </td>
                                            <?php } ?>

                                            <?php if(in_array('by', $listing_columns)){?>
                                                <td class="font-manage"></td>
                                            <?php } ?>

                                            <?php if(in_array('action', $listing_columns)){?>
                                                <td></td>
                                            <?php } ?>
                                        </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            <!-- show all columns -->
                            <!--end: Datatable-->
                            <div class="pagination-wrap hide-table-info">
                                <div class="row">
                                    <div class="col-md-6" id="pagination-stats">
                                        <span class="records-stats">Showing <?= (float)$records['from']; ?> - <?= (float)$records['to']; ?> of <?= $records['total']; ?></span>
                                    </div>
                                    <div class="col-md-6 text-right" id="pagination-pages">
                                        <?= $pagination; ?>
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