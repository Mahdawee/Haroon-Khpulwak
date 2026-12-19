    <style type="text/css">
        td{font-weight: 900 !important; font-size: 15px !important;}
    </style>


<div class="content d-flex flex-column flex-column-fluid" id="kt_content">
    <div class="subheader py-2 py-lg-4 subheader-solid" id="kt_subheader">
        <div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
            <!--begin::Info-->
            <div class="d-flex align-items-center flex-wrap mr-2">
                <!--begin::Page Title-->
                <h5 class="text-dark font-weight-bold mt-2 mb-2 mr-5 fw-9"><?= _lang($__language,'sent_hawala__breadcrums_main'); ?></h5>
                <!--end::Page Title-->
                <!--begin::Actions-->
                <div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-4 bg-gray-200"></div>
                <span class="font-weight-bold mr-4"><?= _lang($__language,'sent_hawala__breadcrums_list'); ?></span>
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
                        <form action="<?php echo url('/sent_hawala');?>">
                            <div class="row clearfix">
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label><?= _lang($__language,'sent_hawala__listing_filters_keyword'); ?></label>
                                        <input type="text" name="_search" value="<?= $_search; ?>" placeholder="<?= _lang($__language,'sent_hawala__listing_filters_keyword'); ?>" class="form-control">
                                    </div>
                                </div>

                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label><?= _lang($__language,'sent_hawala__listing_filters_currency_sent'); ?></label>
                                        <select class="chosen-select form-control customSelect" name="currency">
                                            <option value=""><?= _lang($__language,'sent_hawala__listing_filters_currency_sent_placeholder'); ?></option>
                                            <?php foreach($currencies as $row):?>
                                                <option value="<?php echo $row['uid']; ?>" <?php if($currency == $row['uid']){ echo 'selected="selected"'; } ?>><?php echo $row['name']; ?></option>
                                            <?php endforeach;?>
                                        </select>
                                    </div>
                                </div>

                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label><?= _lang($__language,'sent_hawala__listing_filters_account'); ?></label>
                                        <select class="chosen-select form-control customSelect" name="account">
                                            <option value=""><?= _lang($__language,'sent_hawala__listing_filters_account_placeholder'); ?></option>
                                            <?php foreach($all_branch_company_accounts as $c_row):?>
                                                <option value="<?php echo $c_row['uid']; ?>" <?php if($account == $c_row['uid']){ echo 'selected="selected"'; } ?>><?php echo $c_row['account']." (".customer_name($c_row['uid']).")"; ?></option>
                                            <?php endforeach;?>
                                            <?php foreach($customers as $customer):?>
                                            <option value="<?php echo $customer['uid']; ?>" <?php if($account == $customer['uid']){ echo 'selected="selected"'; } ?>><?php echo $customer['account']." (".customer_name($customer['uid']).")"; ?></option>
                                        <?php endforeach;?>
                                        </select>
                                    </div>
                                </div>

                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label><?= _lang($__language,'sent_hawala__listing_filters_type'); ?></label>
                                        <select class="chosen-select form-control customSelect" name="type">
                                            <option value=""><?= _lang($__language,'sent_hawala__listing_filters_type_placeholder'); ?></option>
                                            <option <?php if($type == 'sent_hawala_cash'){ echo 'selected="selected"'; } ?> value="sent_hawala_cash"><?= _lang($__language,'sent_hawala__listing_filters_type_cash'); ?></option>
                                            <option <?php if($type == 'sent_hawala_account'){ echo 'selected="selected"'; } ?> value="sent_hawala_account"><?= _lang($__language,'sent_hawala__listing_filters_type_account'); ?></option>
                                        </select>
                                    </div>
                                </div>

                                <div class="col-md-3">
                                    <?php
                                    if($calendar == 'english'){ ?>
                                        <div class="form-group">
                                            <label><?= _lang($__language,'sent_hawala__listing_filters_from_date'); ?></label>
                                            <input type="date" name="from" value="<?= $start_date; ?>" placeholder="<?= _lang($__language,'sent_hawala__listing_filters_from_date_placeholder'); ?>" class="form-control">
                                        </div>
                                    <?php } else{?>
                                        <div class="form-group">
                                            <label><?= _lang($__language,'sent_hawala__listing_filters_from_date'); ?></label>
                                            <input type="text" name="from" value="<?= $start_date; ?>" placeholder="<?= _lang($__language,'sent_hawala__listing_filters_from_date_placeholder'); ?>" class="form-control persian-date">
                                        </div>
                                    <?php } ?>
                                </div>
                                <div class="col-md-3">
                                    <?php
                                    if($calendar == 'english'){ ?>
                                        <div class="form-group">
                                            <label><?= _lang($__language,'sent_hawala__listing_filters_to_date'); ?></label>
                                            <input type="date" name="to" value="<?= $end_date; ?>" placeholder="<?= _lang($__language,'sent_hawala__listing_filters_to_date_placeholder'); ?>" class="form-control">
                                        </div>
                                    <?php } else{?>
                                        <div class="form-group">
                                            <label><?= _lang($__language,'sent_hawala__listing_filters_to_date'); ?></label>
                                            <input type="text" name="to" value="<?= $end_date; ?>" placeholder="<?= _lang($__language,'sent_hawala__listing_filters_to_date_placeholder'); ?>" class="form-control persian-date">
                                        </div>
                                    <?php } ?>
                                </div>
                                <div class="col-md-1" style="margin-top: 23px;">
                                    <div class="form-group">                             
                                        <input type="submit" class="btn btn-success btn-shadow font-weight-bold filter_btn" value="<?= _lang($__language,'sent_hawala__listing_filters_search_button'); ?>" />
                                    </div>
                                </div>
                                <div class="col-md-2" style="margin-top: 23px;">
                                    <button class="btn btn-info btn-shadow font-weight-bold filter_btn" id="sent_hawala_btn_filter"><?= _lang($__language,'sent_hawala__listing_filters_clear_button'); ?></button>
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
                                <h2 style="font-weight: 900;"><?= _lang($__language,'sent_hawala__listing_top_title'); ?> </h2>
                                <!-- <span class="text-muted pt-2 font-size-sm d-block">Javascript array as data source</span></h3> -->
                            </div>
                            <div class="card-toolbar">
                                <!--end::Dropdown-->
                                <!--begin::Button-->
                                <button class="btn btn-warning btn-shadow font-weight-bold m-2 print-show-none-class" data-toggle="modal" data-target="#columnsPopupSentHawala"><?= _lang($__language,'sent_hawala__listing_columns_button'); ?></button>
                                <?php if(user_access('new_sent_hawala') == true){?>   
                                    <a href="javascript:void(0);" class="btn btn-success btn-shadow font-weight-bold" id="sent-hawala-popup-btn">
                                    <span class="svg-icon svg-icon-md">
                                        <!--begin::Svg Icon | path:assets/media/svg/icons/Design/Flatten.svg-->
                                        <span class="svg-icon svg-icon-white svg-icon-2x"><!--begin::Svg Icon | path:C:\wamp64\www\keenthemes\themes\metronic\theme\html\demo1\dist/../src/media/svg/icons\Code\Plus.svg--><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                            <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                <rect x="0" y="0" width="24" height="24"/>
                                                <circle fill="#000000" opacity="0.3" cx="12" cy="12" r="10"/>
                                                <path d="M11,11 L11,7 C11,6.44771525 11.4477153,6 12,6 C12.5522847,6 13,6.44771525 13,7 L13,11 L17,11 C17.5522847,11 18,11.4477153 18,12 C18,12.5522847 17.5522847,13 17,13 L13,13 L13,17 C13,17.5522847 12.5522847,18 12,18 C11.4477153,18 11,17.5522847 11,17 L11,13 L7,13 C6.44771525,13 6,12.5522847 6,12 C6,11.4477153 6.44771525,11 7,11 L11,11 Z" fill="#000000"/>
                                            </g>
                                        </svg><!--end::Svg Icon--></span>
                                        <!--end::Svg Icon-->
                                    </span><?= _lang($__language,'sent_hawala__listing_add_new_button'); ?>  </a>
                                    <!--end::Button-->
                                <?php } ?>
                            </div>
                        </div>
                        <div class="card-body pt-0">
                            <!--begin: Datatable-->
                            
                            <!-- show all columns -->
                            <div class="sent_hawala_all_columns">
                                <div class="table-responsive hide-table-info">
                                    <table class="table table-bordered table-checkable custom-datatable-long">
                                        <thead>
                                            <tr class="text-center">
                                                <?php if(in_array('date', $listing_columns)){?>
                                                    <th class="bg-warning sent-hawala-listing-bg-thead" style="width: 60px; min-width: 60px; max-width: 60px;"><?= _lang($__language,'sent_hawala__listing_thead_date'); ?></th>
                                                <?php } ?>
                                                <?php if(in_array('sender', $listing_columns)){?>
                                                    <th class="bg-warning sent-hawala-listing-bg-thead"><?= _lang($__language,'sent_hawala__listing_thead_sender'); ?></th>
                                                <?php } ?>
                                                <?php if(in_array('receiver', $listing_columns)){?>
                                                    <th class="bg-warning sent-hawala-listing-bg-thead"><?= _lang($__language,'sent_hawala__listing_thead_receiver'); ?></th>
                                                <?php } ?>
                                                <?php if(in_array('province', $listing_columns)){?>
                                                    <th class="bg-warning sent-hawala-listing-bg-thead"><?= _lang($__language,'sent_hawala__listing_thead_province'); ?></th>
                                                <?php } ?>
                                                <?php if(in_array('from_account', $listing_columns)){?>
                                                    <th class="bg-warning sent-hawala-listing-bg-thead"><?= _lang($__language,'sent_hawala__listing_thead_from_account'); ?></th>
                                                <?php } ?>
                                                <?php if(in_array('to_account', $listing_columns)){?>
                                                    <th class="bg-warning sent-hawala-listing-bg-thead"><?= _lang($__language,'sent_hawala__listing_thead_to_account'); ?></th>
                                                <?php } ?>
                                                <?php if(in_array('hawala', $listing_columns)){?>
                                                    <th class="bg-warning sent-hawala-listing-bg-thead"><?= _lang($__language,'sent_hawala__listing_thead_hawala_number'); ?></th>
                                                <?php } ?>
                                                <?php if(in_array('amount', $listing_columns)){?>
                                                    <th class="bg-warning sent-hawala-listing-bg-thead"><?= _lang($__language,'sent_hawala__listing_thead_amount'); ?></th>
                                                <?php } ?>
                                                <?php if(in_array('rate', $listing_columns)){?>
                                                    <th class="bg-warning sent-hawala-listing-bg-thead"><?= _lang($__language,'channel_sent_hawala__listing_thead_rate'); ?></th>
                                                <?php } ?>
                                                <?php if(in_array('exchange_amount', $listing_columns)){?>
                                                    <th class="bg-warning sent-hawala-listing-bg-thead"><?= _lang($__language,'channel_sent_hawala__listing_thead_exchange_amount'); ?></th>
                                                <?php } ?>
                                                <?php if(in_array('credit_commission', $listing_columns)){?>
                                                    <th class="bg-warning sent-hawala-listing-bg-thead"><?= _lang($__language,'sent_hawala__listing_thead_commission'); ?></th>
                                                <?php } ?>
                                                <?php if(in_array('debit_commission', $listing_columns)){?>
                                                    <th class="bg-warning sent-hawala-listing-bg-thead"><?= _lang($__language,'sent_hawala__listing_thead_dr_commission'); ?></th>
                                                <?php } ?>
                                                <?php if(in_array('details', $listing_columns)){?>
                                                    <th class="bg-warning sent-hawala-listing-bg-thead"><?= _lang($__language,'sent_hawala__listing_thead_details'); ?></th>
                                                <?php } ?>
                                                <?php if(in_array('document', $listing_columns)){?>
                                                    <th class="bg-warning sent-hawala-listing-bg-thead"><?= _lang($__language,'sent_hawala__listing_thead_document'); ?></th>
                                                <?php } ?>
                                                <?php if(in_array('info', $listing_columns)){?>
                                                    <th class="bg-warning sent-hawala-listing-bg-thead"><?= _lang($__language,'sent_hawala__listing_thead_info'); ?></th>
                                                <?php } ?>
                                                <?php if(in_array('status', $listing_columns)){?>
                                                    <th class="bg-warning sent-hawala-listing-bg-thead"><?= _lang($__language,'sent_hawala__listing_thead_status'); ?></th>
                                                <?php } ?>
                                                <?php if(in_array('by', $listing_columns)){?>
                                                    <th class="bg-warning sent-hawala-listing-bg-thead"><?= _lang($__language,'sent_hawala__listing_thead_by'); ?></th>
                                                <?php } ?>
                                                <?php if(in_array('action', $listing_columns)){?>
                                                    <th class="no-sorting bg-warning sent-hawala-listing-bg-thead" style="width: 80px; min-width: 80px; max-width: 80px;"><?= _lang($__language,'sent_hawala__listing_thead_action'); ?>  </th>
                                                <?php } ?>
                                            </tr>
                                        </thead>
                                        <tbody id="page-records-body">
                                            <?php 
                                                $sr_num = 1;
                                                $rec_total = 0;
                                                $send_total = 0;
                                                $rec_currency_totals = array();
                                                $send_currency_totals = array();
                                                $dr_com_totals = [];
                                                $cr_com_totals = [];
                                                $channel_name = NULL;
                                                foreach($pageData as $row){
                                                    if($row['is_channel'] == 'yes')
                                                    {
                                                        $channel_name = channel_account_name($row['to_account']);
                                                    }
                                                    else
                                                    {
                                                        $channel_name = $row['to_account_name'];
                                                    }
                                                    
                                                    $rec_total += $row['recieved_amount'];
                                                    $send_total += $row['send_amount'];

                                                    if(!array_key_exists($row['recieved_currency'], $rec_currency_totals))
                                                    {
                                                        $rec_currency_totals[$row['recieved_currency']] = array();
                                                    }
                                                    $rec_currency_totals[$row['recieved_currency']][] = $row['recieved_amount'];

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
                                                <tr class="text-center">
                                                    <?php if(in_array('date', $listing_columns)){?>
                                                        <td>
                                                            <?= display_true_date($row['hawala_date']); ?>
                                                            <br>
                                                            <span class="badge badge-warning" style="padding: 0.3em 0.3em; color: #fff; font-size: 10px;">
                                                                <?php echo date("h:i:s a",strtotime($row['sorting_date_time'])); ?>
                                                            </span>        
                                                        </td>
                                                    <?php } ?>

                                                    <?php if(in_array('sender', $listing_columns)){?>
                                                        <td><?= $row['sender_name']; ?></td>
                                                    <?php } ?>
                                                    <?php if(in_array('receiver', $listing_columns)){?>
                                                        <td><?= $row['reciever_name']; ?></td>
                                                    <?php } ?>
                                                    <?php if(in_array('province', $listing_columns)){?>
                                                        <td><?= $row['province']; ?></td>
                                                    <?php } ?>
                                                    <?php if(in_array('from_account', $listing_columns)){?>
                                                        <td><?= $row['from_account_name']; ?></td>
                                                    <?php } ?>
                                                    <?php if(in_array('to_account', $listing_columns)){?>
                                                        <td><?= $channel_name; ?></td>
                                                    <?php } ?>
                                                    <?php if(in_array('hawala', $listing_columns)){?>
                                                        <td class="font-manage"><?= $row['hawala_num']; ?></td>
                                                    <?php } ?>
                                                    <?php if(in_array('amount', $listing_columns)){?>
                                                        <td class="font-manage"><?= currency_symbol($row['send_currency'])." ".number_format((float)$row['send_amount'], 2);?></td>
                                                    <?php } ?>
                                                    <?php if(in_array('rate', $listing_columns)){?>
                                                        <td class="font-manage"><?= number_format((float)$row['rate'], 2);?></td>
                                                    <?php } ?>
                                                    <?php if(in_array('exchange_amount', $listing_columns)){?>
                                                        <td class="font-manage"><?= currency_symbol($row['recieved_currency'])." ".number_format((float)$row['recieved_amount'], 2);?></td>
                                                    <?php } ?>
                                                    <?php if(in_array('credit_commission', $listing_columns)){?>
                                                        <td class="font-manage"><?= currency_symbol($row['credit_commission_currency'])." ".number_format((float)$row['credit_commission'], 2);?></td>
                                                    <?php } ?>
                                                    <?php if(in_array('debit_commission', $listing_columns)){?>
                                                        <td class="font-manage"><?= currency_symbol($row['debit_commission_currency'])." ".number_format((float)$row['debit_commission'], 2);?></td>
                                                    <?php } ?>
                                                    <?php if(in_array('details', $listing_columns)){?>
                                                        <td><?= $row['description'];?></td>
                                                    <?php } ?>

                                                    <?php if(in_array('document', $listing_columns)){?>
                                                        <td class="text-center table-action-td">
                                                            <?php if(!empty($row['hawala_doc'])){?>
                                                            <a href="<?php echo url('/').'/assets/sent_hawala/'.$row['hawala_doc']; ?>" target="_blank" class="btn btn-icon btn-sm btn-bg-light btn-icon-warning btn-hover-warning"><i class="flaticon-eye"></i></a>
                                                            <a href="<?php echo url('/').'/assets/sent_hawala/'.$row['hawala_doc']; ?>" download class="btn btn-icon btn-sm btn-bg-light btn-icon-dark btn-hover-dark"><i class="flaticon-download"></i></a>
                                                            <?php }else{?>
                                                                <span style="width: auto !important; margin-top: 4px; padding: 4px; color: #fff;" class="badge badge-danger"><?= _lang($__language,'sent_hawala__listing_thead_document_missing'); ?></span>
                                                            <?php } ?>
                                                        </td>
                                                    <?php } ?>

                                                    <?php if(in_array('info', $listing_columns)){?>
                                                    <td class="text-center table-action-td">
                                                        <a href="Javascript:void(0);" data-uid="<?= $row['uid']; ?>" class="btn btn-icon btn-sm btn-bg-light btn-icon-warning btn-hover-warning sent-hawala-info-btn"><i class="flaticon2-information"></i></a>
                                                    </td>
                                                    <?php } ?>

                                                    <?php if(in_array('status', $listing_columns)){?>
                                                        <td class="text-center table-action-td">
                                                            <?php if($row['status'] == 'pending'){?>
                                                                <a href="Javascript:void(0)" style="width: 100% !important; height: 100% !important;" title="pending" class="btn btn-danger btn-shadow font-weight-bold btn-sm"><?= _lang($__language,'sent_hawala__listing_thead_status_pending'); ?></a>
                                                            <?php }else{?>
                                                                <span style="width: 100% !important; height: 100% !important;" class="btn btn-success btn-shadow font-weight-bold btn-sm" title="passed"><?= _lang($__language,'sent_hawala__listing_thead_status_passed'); ?></span>
                                                            <?php } ?>
                                                        </td>
                                                    <?php } ?>

                                                    <?php if(in_array('by', $listing_columns)){?>
                                                        <td><?= $row['user_name']; ?></td>
                                                    <?php } ?>

                                                    <?php if(in_array('action', $listing_columns)){?>
                                                        <td class="text-center table-action-td">
                                                            <?php if(user_access('edit_sent_hawala') == true){?>
                                                                <a href="<?php echo url('/sent_hawala/edit').'/'.$row['uid']; ?>" class="btn btn-icon btn-sm btn-bg-light btn-icon-success btn-hover-success"><i class="flaticon-edit"></i></a>
                                                            <?php } ?>
                                                            <?php if(user_access('delete_sent_hawala') == true){?>   
                                                            <a href="<?php echo url('/sent_hawala/delete').'/'.$row['uid']; ?>" class="btn btn-icon btn-sm btn-bg-light btn-icon-danger btn-hover-danger delete_btn_elm"><i class="flaticon-delete"></i></a>
                                                            <?php } ?>
                                                            <?php if(user_access('view_sent_hawala') == true){?>   
                                                            <a href="<?php echo url('/sent_hawala/voucher').'/'.$row['uid']; ?>" class="btn btn-icon btn-sm btn-bg-light btn-icon-warning btn-hover-warning"><i class="flaticon-eye"></i></a>
                                                            <?php } ?>
                                                        </td>
                                                    <?php } ?>
                                                </tr>
                                            <?php } ?>
                                            <tr class="text-center">
                                                <?php if(in_array('date', $listing_columns)){?>
                                                    <td style="color: transparent;"><span style="display: none;"><?= $sr_num+90000;?></span></td>
                                                <?php } ?>
                                                <?php if(in_array('sender', $listing_columns)){?>
                                                    <td><strong><?= _lang($__language,'sent_hawala__listing_thead_total'); ?></strong></td>
                                                <?php } ?>
                                                <?php if(in_array('receiver', $listing_columns)){?>
                                                    <td></td>
                                                <?php } ?>
                                                <?php if(in_array('province', $listing_columns)){?>
                                                    <td></td>
                                                <?php } ?>
                                                <?php if(in_array('from_account', $listing_columns)){?>
                                                    <td></td>
                                                <?php } ?>
                                                <?php if(in_array('to_account', $listing_columns)){?>
                                                    <td></td>
                                                <?php } ?>
                                                <?php if(in_array('hawala', $listing_columns)){?>
                                                    <td></td>
                                                <?php } ?>

                                                <?php if(in_array('amount', $listing_columns)){?>
                                                    <td class="font-manage">
                                                        
                                                            <?php 
                                                                if(!empty($send_currency_totals))
                                                                {
                                                                    foreach($send_currency_totals as $r_cr => $row){
                                                                        echo currency_symbol($r_cr).' '.amount_number_format(array_sum($row)).'<br>';
                                                                    }
                                                                }
                                                            ?>
                                                    </td>
                                                <?php } ?>

                                                <?php if(in_array('rate', $listing_columns)){?>
                                                    <td></td>
                                                <?php } ?>

                                                <?php if(in_array('exchange_amount', $listing_columns)){?>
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

                                                <?php if(in_array('credit_commission', $listing_columns)){?>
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


                                                <?php if(in_array('debit_commission', $listing_columns)){?>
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
                                                <?php if(in_array('details', $listing_columns)){?>
                                                    <td></td>
                                                <?php }?>
                                                <?php if(in_array('document', $listing_columns)){?>
                                                    <td></td>
                                                <?php }?>
                                                <?php if(in_array('info', $listing_columns)){?>
                                                    <td></td>
                                                <?php }?>
                                                <?php if(in_array('status', $listing_columns)){?>
                                                    <td></td>
                                                <?php }?>
                                                <?php if(in_array('by', $listing_columns)){?>
                                                    <td></td>
                                                <?php }?>
                                                <?php if(in_array('action', $listing_columns)){?>
                                                    <td></td>
                                                <?php }?>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            <!-- show all columns -->


                            <!-- show filtered columns -->
                            <div class="sent_hawala_hide_columns filter_class_none">
                                <div class="table-responsive hide-table-info">
                                    <div class="custom-search-input" style="width: 40%; position: relative; top: 40px; z-index: 1;">
                                        <input type="text" placeholder="Search" name="_hp_live_search" value="<?= $_search; ?>" class="form-control" data-params="account,from,to" data-action="<?= url('/sent_hawala'); ?>">
                                    </div>
                                    <table class="table table-bordered table-head-custom table-checkable custom-datatable-long">
                                        <thead>
                                            <tr class="text-center">
                                                <th><?= _lang($__language,'sent_hawala__listing_thead_date'); ?></th>
                                                <th><?= _lang($__language,'sent_hawala__listing_thead_hawala_number'); ?></th>
                                                <th><?= _lang($__language,'sent_hawala__listing_thead_send_amount'); ?></th>
                                                <th><?= _lang($__language,'sent_hawala__listing_thead_received_amount'); ?></th>
                                                <th><?= _lang($__language,'sent_hawala__listing_thead_details'); ?></th>
                                                <th class="no-sorting" style="width: 80px; min-width: 80px; max-width: 80px;"><?= _lang($__language,'sent_hawala__listing_thead_action'); ?></th>
                                            </tr>
                                        </thead>
                                            <tbody>
                                                <?php 
                                                    $sr_num = 1;
                                                    $rec_total = 0;
                                                    $send_total = 0;
                                                    foreach($pageData as $row){
                                                        $rec_amount_limit = currency_max_limit($row['recieved_currency'],$row['recieved_amount']);
                                                        $rec_commission_limit = currency_max_limit($row['recieved_currency'],$row['commission']);
                                                        $send_commission_limit = currency_max_limit($row['send_currency'],$row['commission']);
                                                        $send_amount_limit = currency_max_limit($row['send_currency'],$row['send_amount']);
                                                        if($user_list_type == 'white_list'){
                                                        if($rec_amount_limit == true && $rec_commission_limit == true && $send_amount_limit == true && $send_commission_limit == true){
                                                            $rec_total += $row['recieved_amount'];
                                                            $send_total += $row['send_amount'];
                                                ?>
                                                <tr class="text-center">
                                                    <td>
                                                        <?= display_true_date($row['hawala_date']); ?>
                                                        <br>
                                                        <span class="badge badge-warning" style="padding: 0.3em 0.3em; color: #fff; font-size: 10px;">
                                                            <?php echo date("h:i:s a",strtotime($row['sorting_date_time'])); ?>
                                                        </span>        
                                                    </td>
                                                    <td><?= $row['hawala_num']; ?></td>
                                                    <td class="font-manage"><?= currency_symbol($row['send_currency'])." ".number_format((float)$row['send_amount'], 2);?></td>
                                                    <td class="font-manage"><?= currency_symbol($row['recieved_currency'])." ".number_format((float)$row['recieved_amount'], 2);?></td>
                                                    <td><?= $row['description'];?></td>
                                                    <td class="text-center table-action-td">
                                                        <?php if(user_access('edit_sent_hawala') == true){?>
                                                            <a href="<?php echo url('/sent_hawala/edit').'/'.$row['uid']; ?>" class="btn btn-icon btn-sm btn-bg-light btn-icon-success btn-hover-success"><i class="flaticon-edit"></i></a>
                                                        <?php } ?>
                                                        <?php if(user_access('delete_sent_hawala') == true){?>   
                                                        <a href="<?php echo url('/sent_hawala/delete').'/'.$row['uid']; ?>" class="btn btn-icon btn-sm btn-bg-light btn-icon-danger btn-hover-danger delete_btn_elm"><i class="flaticon-delete"></i></a>
                                                        <?php } ?>
                                                        <?php if(user_access('view_sent_hawala') == true){?>   
                                                        <a href="<?php echo url('/sent_hawala/voucher').'/'.$row['uid']; ?>" class="btn btn-icon btn-sm btn-bg-light btn-icon-warning btn-hover-warning"><i class="flaticon-eye"></i></a>
                                                        <?php } ?>
                                                    </td>
                                                </tr>
                                            <?php }else if(!empty($row['hawala_doc'])){ 
                                                $rec_total += $row['recieved_amount'];
                                                $send_total += $row['send_amount'];
                                                ?>
                                                <tr class="text-center">
                                                    <td>
                                                        <?= display_true_date($row['hawala_date']); ?>
                                                        <br>
                                                        <span class="badge badge-warning" style="padding: 0.3em 0.3em; color: #fff; font-size: 10px;">
                                                            <?php echo date("h:i:s a",strtotime($row['sorting_date_time'])); ?>
                                                        </span>        
                                                    </td>
                                                    <td><?= $row['hawala_num']; ?></td>
                                                    <td class="font-manage"><?= currency_symbol($row['send_currency'])." ".number_format((float)$row['send_amount'], 2);?></td>
                                                    <td class="font-manage"><?= currency_symbol($row['recieved_currency'])." ".number_format((float)$row['recieved_amount'], 2);?></td>
                                                    <td><?= $row['description'];?></td>
                                                    <td class="text-center table-action-td">
                                                        <?php if(user_access('edit_sent_hawala') == true){?>
                                                            <a href="<?php echo url('/sent_hawala/edit').'/'.$row['uid']; ?>" class="btn btn-icon btn-sm btn-bg-light btn-icon-success btn-hover-success"><i class="flaticon-edit"></i></a>
                                                        <?php } ?>
                                                        <?php if(user_access('delete_sent_hawala') == true){?>   
                                                        <a href="<?php echo url('/sent_hawala/delete').'/'.$row['uid']; ?>" class="btn btn-icon btn-sm btn-bg-light btn-icon-danger btn-hover-danger delete_btn_elm"><i class="flaticon-delete"></i></a>
                                                        <?php } ?>
                                                        <?php if(user_access('view_sent_hawala') == true){?>   
                                                        <a href="<?php echo url('/sent_hawala/voucher').'/'.$row['uid']; ?>" class="btn btn-icon btn-sm btn-bg-light btn-icon-warning btn-hover-warning"><i class="flaticon-eye"></i></a>
                                                        <?php } ?>
                                                    </td>
                                                </tr>
                                            <?php }}else{
                                                    $rec_total += $row['recieved_amount'];
                                                    $send_total += $row['send_amount'];
                                                ?>
                                                <tr class="text-center">
                                                    <td>
                                                        <?= display_true_date($row['hawala_date']); ?>
                                                        <br>
                                                        <span class="badge badge-warning" style="padding: 0.3em 0.3em; color: #fff; font-size: 10px;">
                                                            <?php echo date("h:i:s a",strtotime($row['sorting_date_time'])); ?>
                                                        </span>        
                                                    </td>
                                                    <td><?= $row['hawala_num']; ?></td>
                                                    <td class="font-manage"><?= currency_symbol($row['send_currency'])." ".number_format((float)$row['send_amount'], 2);?></td>
                                                    <td class="font-manage"><?= currency_symbol($row['recieved_currency'])." ".number_format((float)$row['recieved_amount'], 2);?></td>
                                                    <td><?= $row['description'];?></td>
                                                    <td class="text-center table-action-td">
                                                        <?php if(user_access('edit_sent_hawala') == true){?>
                                                            <a href="<?php echo url('/sent_hawala/edit').'/'.$row['uid']; ?>" class="btn btn-icon btn-sm btn-bg-light btn-icon-success btn-hover-success"><i class="flaticon-edit"></i></a>
                                                        <?php } ?>
                                                        <?php if(user_access('delete_sent_hawala') == true){?>   
                                                        <a href="<?php echo url('/sent_hawala/delete').'/'.$row['uid']; ?>" class="btn btn-icon btn-sm btn-bg-light btn-icon-danger btn-hover-danger delete_btn_elm"><i class="flaticon-delete"></i></a>
                                                        <?php } ?>
                                                        <?php if(user_access('view_sent_hawala') == true){?>   
                                                        <a href="<?php echo url('/sent_hawala/voucher').'/'.$row['uid']; ?>" class="btn btn-icon btn-sm btn-bg-light btn-icon-warning btn-hover-warning"><i class="flaticon-eye"></i></a>
                                                        <?php } ?>
                                                    </td>
                                                </tr>
                                            <?php }} ?>
                                            <tr class="text-center">
                                                <td style="color: transparent;"><span style="display: none;"><?= $sr_num+90000;?></span></td>
                                                <td><strong class="font-manage"><?= _lang($__language,'sent_hawala__listing_thead_total'); ?></strong></td>
                                                <td class="font-manage"><?= number_format((float)$send_total, 2);?></td>
                                                <td class="font-manage"><?= number_format((float)$rec_total, 2);?></td>
                                                <td></td>
                                                <td></td>
                                            </tr>
                                            </tbody>
                                        </table>
                                    </table>
                                </div>
                            </div>
                            <!-- show filtered columns -->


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






<div class="modal fade" id="sent-hawala-info-popup" tabindex="-1" role="dialog" aria-labelledby="exampleModalSizeLg" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel"><?= _lang($__language,'channel_sent_hawala__info_popup_title'); ?></h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <i aria-hidden="true" class="ki ki-close"></i>
                </button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-12">
                        <div id="channel_sent_hawala_info_div" style="font-size: 15px; margin-top: 8px;"></div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light-primary font-weight-bold" data-dismiss="modal"><?= _lang($__language,'channel_sent_hawala__info_popup_close_btn'); ?></button>
            </div>
        </div>
    </div>
</div>



<!--begin::Modal-->
<div class="modal fade" id="columnsPopupSentHawala" tabindex="-1" role="dialog" aria-labelledby="columnsPopupSentHawala" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel"><?= _lang($__language,'sent_hawala__listing_columns_filter_popup_title'); ?></h5>
                <label class="option">
                    <span class="option-control">
                        <span class="checkbox checkbox-success">
                            <input class="-st-columns-checkbox-all" type="checkbox">
                            <span></span>
                        </span>
                    </span>
                    <span class="option-label">
                        <span class="option-head">
                            <span class="option-title font-weight-bolder"><?= _lang($__language,'sent_hawala__listing_columns_filter_popup_check_all'); ?></span>
                        </span>
                    </span>
                </label>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <i aria-hidden="true" class="ki ki-close"></i>
                </button>
            </div>
            <form id="sent-hawala-columns-form" action="<?php echo url('/sent_hawala/save-columns');?>">
                <div class="modal-body">
                    <div class="row">

                        <?php foreach(sent_hawala_columns() as $row){?>
                            <div class="col-md-3">
                                <label class="option">
                                    <span class="option-control">
                                        <span class="checkbox checkbox-success">
                                            <input class="-st-columns-checkbox" type="checkbox" name="columns[]" value="<?= $row; ?>" <?php if(in_array($row, $listing_columns)){echo "checked";}?>>
                                            <span></span>
                                        </span>
                                    </span>
                                    <span class="option-label">
                                        <span class="option-head">
                                            <span class="option-title font-weight-bolder"><?= _lang($__language,'sent_hawala__listing_columns_set_title_'.$row.''); ?></span>
                                        </span>
                                    </span>
                                </label>
                            </div>
                        <?php } ?>

                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light-danger font-weight-bold" data-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-success font-weight-bold">Save changes</button>
                </div>
            </form>
        </div>
    </div>
</div>
<!--end::Modal-->