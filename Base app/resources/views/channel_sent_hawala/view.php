    <style type="text/css">
        td{font-weight: 900 !important; font-size: 15px !important;}
    </style>

<div class="content d-flex flex-column flex-column-fluid" id="kt_content">
    <div class="subheader py-2 py-lg-4 subheader-solid" id="kt_subheader">
        <div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
            <!--begin::Info-->
            <div class="d-flex align-items-center flex-wrap mr-2">
                <!--begin::Page Title-->
                <h5 class="text-dark font-weight-bold mt-2 mb-2 mr-5 fw-9"><?= _lang($__language,'channel_sent_hawala__breadcrums_main'); ?></h5>
                <!--end::Page Title-->
                <!--begin::Actions-->
                <div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-4 bg-gray-200"></div>
                <span class="font-weight-bold mr-4"><?= _lang($__language,'channel_sent_hawala__breadcrums_list'); ?></span>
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
            <!--begin::Row-->
            <div class="row">
                <div class="col-md-12">
                    <div class="card card-custom">
                        <div class="card-header flex-wrap border-0 pt-6 pb-0">
                            <div class="card-title">
                                <h1 class="card-label" style="font-weight: 900; font-size: 30px;"><?= _lang($__language,'channel_sent_hawala__listing_top_title'); ?> </h1>
                                <!-- <span class="text-muted pt-2 font-size-sm d-block">Javascript array as data source</span></h3> -->
                            </div>
                            <div class="card-toolbar">
                                <!--end::Dropdown-->
                                <!--begin::Button-->
                                <?php if(channel_user_access('channel_sent_hawala_add') == true){?>
                                <a href="<?= url('/channel-sent-hawala/add'); ?>" class="btn btn-success btn-shadow font-weight-bold">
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
                                </span><?= _lang($__language,'channel_sent_hawala__listing_add_new_button'); ?> </a>
                                <?php } ?>
                                <!--end::Button-->
                            </div>
                        </div>

                        <div class="card-body">

                            <div class="row">
                                <div class="col-md-12">
                                    <div class="radio-inline" style="width: 35%; margin: auto;">
                                        <label class="radio radio-accent radio-success" style="font-size: 22px !important;">
                                        <input type="radio" name="listing_filter_data" data-url="<?= url('/channel-sent-hawala?listing_filter=main_office'); ?>" value="main_office" <?php if($listing_filter == 'main_office'){echo "checked";}?>>
                                        <span style="width: 24px !important; height: 24px !important;"></span><?= _lang($__language,'channel_sent_hawala__listing_filter_radio_main_branch'); ?></label>
                                        <label class="radio radio-accent radio-danger" style="font-size: 22px !important;">
                                        <input type="radio" name="listing_filter_data" data-url="<?= url('/channel-sent-hawala?listing_filter=channel'); ?>" value="channel" <?php if($listing_filter == 'channel'){echo "checked";}?>>
                                        <span style="width: 24px !important; height: 24px !important;"></span><?= _lang($__language,'channel_sent_hawala__listing_filter_radio_channel'); ?></label>
                                    </div>
                                </div>
                            </div>
                            <hr>

                            <!--begin: Datatable-->
                            <div class="row">
                                <div class="col-md-12">

                                    <form action="<?php echo url('/channel-sent-hawala');?>">
                                        <input type="hidden" name="listing_filter" value="<?= $listing_filter; ?>">
                                        <div class="row clearfix">
                                            <div class="col-md-2">
                                                <div class="form-group">
                                                    <label><?= _lang($__language,'channel_sent_hawala__listing_filters_keyword'); ?></label>
                                                    <input type="text" name="_search" value="<?= $_search; ?>" placeholder="<?= _lang($__language,'channel_sent_hawala__listing_filters_keyword'); ?>" class="form-control">
                                                </div>
                                            </div>
                                            <div class="col-md-9">
                                                <div class="row clearfix">
                                                    <div class="col-md-3">
                                                        <label><?= _lang($__language,'channel_sent_hawala__listing_filters_status'); ?> </label>
                                                        <select class="chosen-select form-control customSelect" name="status">
                                                            <option value=""><?= _lang($__language,'channel_sent_hawala__listing_filters_status_placeholder'); ?></option>
                                                            <option <?php if($status == 'pending'){echo "selected='selected'";}?> value="pending"><?= _lang($__language,'channel_sent_hawala__listing_filters_status_pending'); ?></option>
                                                            <option <?php if($status == 'passed'){echo "selected='selected'";}?> value="passed"><?= _lang($__language,'channel_sent_hawala__listing_filters_status_passed'); ?></option>
                                                        </select>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <div class="form-group">
                                                            <label><?= _lang($__language,'channel_sent_hawala__listing_filters_account'); ?></label>
                                                            <select class="chosen-select form-control customSelect" name="account">
                                                                <option value=""><?= _lang($__language,'channel_sent_hawala__listing_filters_account_placeholder'); ?></option>
                                                                <?php foreach($customers as $customer):?>
                                                                <option value="<?php echo $customer['uid']; ?>" <?php if($account == $customer['uid']){ echo 'selected="selected"'; } ?>><?php echo $customer['account']." (".customer_name($customer['uid']).")"; ?></option>
                                                            <?php endforeach;?>
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <?php
                                                        if($calendar == 'english'){ ?>
                                                            <div class="form-group">
                                                                <label><?= _lang($__language,'channel_sent_hawala__listing_filters_from_date'); ?></label>
                                                                <input type="date" name="from" value="<?= $start_date; ?>" placeholder="<?= _lang($__language,'channel_sent_hawala__listing_filters_from_date_placeholder'); ?>" class="form-control">
                                                            </div>
                                                        <?php } else{?>
                                                            <div class="form-group">
                                                                <label><?= _lang($__language,'channel_sent_hawala__listing_filters_from_date'); ?></label>
                                                                <input type="text" name="from" value="<?= $start_date; ?>" placeholder="<?= _lang($__language,'channel_sent_hawala__listing_filters_from_date_placeholder'); ?>" class="form-control persian-date">
                                                            </div>
                                                        <?php } ?>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <?php
                                                        if($calendar == 'english'){ ?>
                                                            <div class="form-group">
                                                                <label><?= _lang($__language,'channel_sent_hawala__listing_filters_to_date'); ?></label>
                                                                <input type="date" name="to" value="<?= $end_date; ?>" placeholder="<?= _lang($__language,'channel_sent_hawala__listing_filters_to_date_placeholder'); ?>" class="form-control">
                                                            </div>
                                                        <?php } else{?>
                                                            <div class="form-group">
                                                                <label><?= _lang($__language,'channel_sent_hawala__listing_filters_to_date'); ?></label>
                                                                <input type="text" name="to" value="<?= $end_date; ?>" placeholder="<?= _lang($__language,'channel_sent_hawala__listing_filters_to_date_placeholder'); ?>" class="form-control persian-date">
                                                            </div>
                                                        <?php } ?>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-1" style="margin-top: 23px;">
                                                <div class="form-group">                             
                                                    <input type="submit" class="btn btn-success btn-shadow font-weight-bold filter_btn" value="<?= _lang($__language,'channel_sent_hawala__listing_filters_search_button'); ?>" />
                                                </div>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                            
                            <!-- show all columns -->
                            <div class="recieved_hawala_all_columns">
                                <div class="table-responsive hide-table-info">
                                    <table class="table table-bordered table-head-custom table-checkable custom-datatable-long mt-8">
                                        <thead>
                                            <tr class="text-center">
                                                <th style="width: 60px; min-width: 60px; max-width: 60px;"><?= _lang($__language,'channel_sent_hawala__listing_thead_sr'); ?></th>
                                                <th style="width: 60px; min-width: 60px; max-width: 60px;"><?= _lang($__language,'channel_sent_hawala__listing_thead_date'); ?></th>
                                                <th style="width: 60px; min-width: 60px; max-width: 60px;"><?= _lang($__language,'channel_sent_hawala__listing_thead_hawala_number'); ?></th>
                                                <th style="width: 100px; min-width: 100px; max-width: 100px;"><?= _lang($__language,'channel_sent_hawala__listing_thead_channel'); ?></th>
                                                <th style="width: 110px; min-width: 110px; max-width: 110px;"><?= _lang($__language,'channel_sent_hawala__listing_thead_sender'); ?></th>
                                                <th style="width: 110px; min-width: 110px; max-width: 110px;"><?= _lang($__language,'channel_sent_hawala__listing_thead_receiver'); ?></th>
                                                <th style="width: 100px; min-width: 100px; max-width: 100px;"><?= _lang($__language,'channel_sent_hawala__listing_thead_province'); ?></th>
                                                <th style="width: 120px; min-width: 120px; max-width: 120px;"><?= _lang($__language,'channel_sent_hawala__listing_thead_amount'); ?></th>
                                                <th style="width: 60px; min-width: 60px; max-width: 60px;"><?= _lang($__language,'channel_sent_hawala__listing_thead_rate'); ?></th>
                                                <th style="width: 120px; min-width: 120px; max-width: 120px;"><?= _lang($__language,'channel_sent_hawala__listing_thead_exchange_amount'); ?></th>
                                                <th style="width: 120px; min-width: 120px; max-width: 120px;"><?= _lang($__language,'channel_sent_hawala__listing_thead_nic'); ?></th>
                                                <th style="width: 80px; min-width: 80px; max-width: 80px;"><?= _lang($__language,'channel_sent_hawala__listing_thead_mobile'); ?></th>
                                                <th style="width: 60px; min-width: 60px; max-width: 60px;"><?= _lang($__language,'channel_sent_hawala__listing_thead_document'); ?></th>
                                                <th style="width: 60px; min-width: 60px; max-width: 60px;"><?= _lang($__language,'channel_sent_hawala__listing_thead_status'); ?></th>
                                                <th style="width: 100px; min-width: 100px; max-width: 100px;"><?= _lang($__language,'channel_sent_hawala__listing_thead_channel_commission'); ?></th>
                                                <th style="width: 100px; min-width: 100px; max-width: 100px;"><?= _lang($__language,'channel_sent_hawala__listing_thead_branch_commission'); ?></th>
                                                <th class="no-sorting" style="width: 80px; min-width: 80px; max-width: 80px;"><?= _lang($__language,'channel_sent_hawala__listing_thead_action'); ?></th>
                                            </tr>
                                        </thead>

                                        <tbody id="page-records-body">
                                            <?php 
                                                $sr_num = (float)$records['from'];
                                                $rec_total = 0;
                                                $send_total = 0;
                                                $rec_currency_totals = array();
                                                $send_currency_totals = array();

                                                foreach($pageData as $row){
                                                $action_hawala = 'do_action';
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
                                                    if(!empty($row['sent_hawala_ref']))
                                                    {
                                                        $path = 'sent_hawala';
                                                    }
                                                    else
                                                    {
                                                        $path = 'recieved_hawala';
                                                    }

                                                    if($row['is_channel'] == 'yes' AND $row['status'] != 'pending')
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

                                            ?>
                                            <tr class="text-center <?= $tr_class; ?>">
                                                <td><?= $sr_num++; ?></td>
                                                <td>
                                                    <?= display_true_date($row['rec_hawala_date']); ?>
                                                    <br>
                                                    <span class="badge badge-warning" style="padding: 0.3em 0.3em; color: #fff; font-size: 10px;">
                                                        <?php echo date("h:i:s a",strtotime($row['sorting_date_time'])); ?>
                                                    </span> 
                                                </td>
                                                <td><?= $row['rec_hawala_num']; ?></td>
                                                <td><?= $row['to_account_name']; ?></td>
                                                <td><?= $row['sender_name']; ?></td>
                                                <td><?= $row['reciever_name']; ?></td>
                                                <td><?= $row['province']; ?></td>
                                                <td style="font-weight: 900; font-size: 15px;"><?= currency_symbol($row['rec_currency'])." ".number_format((float)$row['rec_amount'], 2);?></td>
                                                <td style="font-weight: 900; font-size: 15px;"><?= number_format((float)$row['rate'], 2);?></td>
                                                <td style="font-weight: 900; font-size: 15px;"><?= currency_symbol($row['send_currency'])." ".number_format((float)$row['send_amount'], 2);?></td>
                                                <td><?= $row['nic'];?></td>
                                                <td><?= $row['mobile'];?></td>
                                                <td class="text-center table-action-td">
                                                    <?php if(!empty($row['hawala_doc'])){?>
                                                    <a href="<?php echo url('/').'/assets/'.$path.'/'.$row['hawala_doc']; ?>" target="_blank" class="btn btn-icon btn-sm btn-bg-light btn-icon-warning btn-hover-warning"><i class="flaticon-eye"></i></a>
                                                    <a href="<?php echo url('/').'/assets/'.$path.'/'.$row['hawala_doc']; ?>" download class="btn btn-icon btn-sm btn-bg-light btn-icon-dark btn-hover-dark"><i class="flaticon-download"></i></a>
                                                    <?php }else{?>
                                                        <span class="badge badge-danger" style="padding: 0.3em 0.3em; width: 100% !important; color: #fff; font-size: 11px; font-weight: 900;">اسناد نسته</span>
                                                    <?php } ?>
                                                </td>
                                                <?php if($row['channel_type'] == 'transit'){?>
                                                    <td class="text-center table-action-td">
                                                        <?php if($row['status'] == 'pending'){?>
                                                            <a href="Javascript:void(0)" style="width: 100% !important; height: 100% !important;" title="pending" data-uid="<?= $row['uid']; ?>" class="btn btn-danger btn-shadow font-weight-bold btn-sm"><?= _lang($__language,'channel_sent_hawala__listing_thead_status_pending'); ?></a>
                                                        <?php }else if($row['status'] == 'transferred'){ ?>
                                                            <span style="width: 100% !important; height: 100% !important;" class="btn btn-primary btn-shadow font-weight-bold btn-sm" title="transferred"><?= _lang($__language,'channel_sent_hawala__listing_thead_status_transferred'); ?></span>
                                                        <?php }else{ ?>
                                                            <span style="width: 100% !important; height: 100% !important;" class="btn btn-success btn-shadow font-weight-bold btn-sm" title="passed"><?= _lang($__language,'channel_sent_hawala__listing_thead_status_passed'); ?></span>
                                                        <?php } ?>
                                                    </td>
                                                <?php }else{ ?>
                                                    <td class="text-center table-action-td">
                                                        <?php if($row['status'] == 'pending'){?>
                                                            <a style="width: 100% !important; height: 100% !important;" href="Javascript:void(0)" title="pending" class="btn btn-danger btn-shadow font-weight-bold btn-sm"><?= _lang($__language,'channel_sent_hawala__listing_thead_status_pending'); ?></a>
                                                        <?php }else{ ?>
                                                            <span style="width: 100% !important; height: 100% !important;" class="btn btn-success btn-shadow font-weight-bold btn-sm" title="passed"><?= _lang($__language,'channel_sent_hawala__listing_thead_status_passed'); ?></span>
                                                        <?php } ?>
                                                    </td>
                                                <?php } ?>
                                                <td style="font-weight: 900; font-size: 15px;"><?= currency_symbol($row['credit_commission_currency'])." ".number_format((float)$row['credit_commission'], 2);?></td>
                                                <td style="font-weight: 900; font-size: 15px;"><?= currency_symbol($row['debit_commission_currency'])." ".number_format((float)$row['debit_commission'], 2);?></td>
                                                <td class="text-center table-action-td">
                                                    <?php if(channel_user_access('channel_sent_hawala_edit') == true){?>
                                                        <a href="<?php echo url('/channel-sent-hawala/edit').'/'.$row['uid']; ?>" data-msg="<?= _lang($__language,'received_hawala__no_action_text_msg'); ?>" class="btn btn-icon btn-sm btn-bg-light btn-icon-success btn-hover-success <?= $action_hawala; ?>"><i class="flaticon-edit"></i></a>
                                                    <?php } ?>
                                                    <?php if(channel_user_access('channel_sent_hawala_delete') == true){?>
                                                        <a href="<?php echo url('/channel-sent-hawala/delete').'/'.$row['uid']; ?>" data-msg="<?= _lang($__language,'received_hawala__no_action_text_msg'); ?>" class="btn btn-icon btn-sm btn-bg-light btn-icon-danger btn-hover-danger delete_btn_elm <?= $action_hawala; ?>"><i class="flaticon-delete"></i></a>
                                                    <?php } ?>
                                                    <?php if(channel_user_access('channel_sent_hawala_view') == true){?>
                                                        <a href="<?php echo url('/channel-sent-hawala/voucher').'/'.$row['uid']; ?>" class="btn btn-icon btn-sm btn-bg-light btn-icon-warning btn-hover-warning"><i class="flaticon-eye"></i></a>
                                                    <?php } ?>
                                                </td>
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

                                            ?>
                                            <tr class="text-center <?= $tr_class; ?>">
                                                <td><?= $sr_num++; ?></td>
                                                <td>
                                                    <?= display_true_date($row['rec_hawala_date']); ?>
                                                    <br>
                                                    <span class="badge badge-warning" style="padding: 0.3em 0.3em; color: #fff; font-size: 10px;">
                                                        <?php echo date("h:i:s a",strtotime($row['sorting_date_time'])); ?>
                                                    </span> 
                                                </td>
                                                <td><?= $row['rec_hawala_num']; ?></td>
                                                <td><?= $row['to_account_name']; ?></td>
                                                <td><?= $row['sender_name']; ?></td>
                                                <td><?= $row['reciever_name']; ?></td>
                                                <td><?= $row['province']; ?></td>
                                                <td style="font-weight: 900; font-size: 15px;"><?= currency_symbol($row['rec_currency'])." ".number_format((float)$row['rec_amount'], 2);?></td>
                                                <td style="font-weight: 900; font-size: 15px;"><?= number_format((float)$row['rate'], 2);?></td>
                                                <td style="font-weight: 900; font-size: 15px;"><?= currency_symbol($row['send_currency'])." ".number_format((float)$row['send_amount'], 2);?></td>
                                                <td><?= $row['nic'];?></td>
                                                <td><?= $row['mobile'];?></td>
                                                <td class="text-center table-action-td">
                                                    <?php if(!empty($row['hawala_doc'])){?>
                                                    <a href="<?php echo url('/').'/assets/'.$path.'/'.$row['hawala_doc']; ?>" target="_blank" class="btn btn-icon btn-sm btn-bg-light btn-icon-warning btn-hover-warning"><i class="flaticon-eye"></i></a>
                                                    <a href="<?php echo url('/').'/assets/'.$path.'/'.$row['hawala_doc']; ?>" download class="btn btn-icon btn-sm btn-bg-light btn-icon-dark btn-hover-dark"><i class="flaticon-download"></i></a>
                                                    <?php }else{?>
                                                        <span class="badge badge-danger" style="padding: 0.3em 0.3em; width: 100% !important; color: #fff; font-size: 11px; font-weight: 900;">اسناد نسته</span>
                                                    <?php } ?>
                                                </td>
                                                <?php if($row['channel_type'] == 'transit'){?>
                                                    <td class="text-center table-action-td">
                                                        <?php if($row['status'] == 'pending'){?>
                                                            <a href="Javascript:void(0)" style="width: 100% !important; height: 100% !important;" title="pending" data-uid="<?= $row['uid']; ?>" class="btn btn-danger btn-shadow font-weight-bold btn-sm"><?= _lang($__language,'channel_sent_hawala__listing_thead_status_pending'); ?></a>
                                                        <?php }else if($row['status'] == 'transferred'){ ?>
                                                            <span style="width: 100% !important; height: 100% !important;" class="btn btn-primary btn-shadow font-weight-bold btn-sm" title="transferred"><?= _lang($__language,'channel_sent_hawala__listing_thead_status_transferred'); ?></span>
                                                        <?php }else{ ?>
                                                            <span style="width: 100% !important; height: 100% !important;" class="btn btn-success btn-shadow font-weight-bold btn-sm" title="passed"><?= _lang($__language,'channel_sent_hawala__listing_thead_status_passed'); ?></span>
                                                        <?php } ?>
                                                    </td>
                                                <?php }else{ ?>
                                                    <td class="text-center table-action-td">
                                                        <?php if($row['status'] == 'pending'){?>
                                                            <a style="width: 100% !important; height: 100% !important;" href="Javascript:void(0)" title="pending" class="btn btn-danger btn-shadow font-weight-bold btn-sm"><?= _lang($__language,'channel_sent_hawala__listing_thead_status_pending'); ?></a>
                                                        <?php }else{ ?>
                                                            <span style="width: 100% !important; height: 100% !important;" class="btn btn-success btn-shadow font-weight-bold btn-sm" title="passed"><?= _lang($__language,'channel_sent_hawala__listing_thead_status_passed'); ?></span>
                                                        <?php } ?>
                                                    </td>
                                                <?php } ?>
                                                <td style="font-weight: 900; font-size: 15px;"><?= currency_symbol($row['credit_commission_currency'])." ".number_format((float)$row['credit_commission'], 2);?></td>
                                                <td style="font-weight: 900; font-size: 15px;"><?= currency_symbol($row['debit_commission_currency'])." ".number_format((float)$row['debit_commission'], 2);?></td>
                                                <td class="text-center table-action-td">
                                                    <?php if(channel_user_access('channel_sent_hawala_edit') == true){?>
                                                        <a href="<?php echo url('/channel-sent-hawala/edit').'/'.$row['uid']; ?>" data-msg="<?= _lang($__language,'received_hawala__no_action_text_msg'); ?>" class="btn btn-icon btn-sm btn-bg-light btn-icon-success btn-hover-success <?= $action_hawala; ?>"><i class="flaticon-edit"></i></a>
                                                    <?php } ?>
                                                    <?php if(channel_user_access('channel_sent_hawala_delete') == true){?>
                                                        <a href="<?php echo url('/channel-sent-hawala/delete').'/'.$row['uid']; ?>" data-msg="<?= _lang($__language,'received_hawala__no_action_text_msg'); ?>" class="btn btn-icon btn-sm btn-bg-light btn-icon-danger btn-hover-danger delete_btn_elm <?= $action_hawala; ?>"><i class="flaticon-delete"></i></a>
                                                    <?php } ?>
                                                    <?php if(channel_user_access('channel_sent_hawala_view') == true){?>
                                                        <a href="<?php echo url('/channel-sent-hawala/voucher').'/'.$row['uid']; ?>" class="btn btn-icon btn-sm btn-bg-light btn-icon-warning btn-hover-warning"><i class="flaticon-eye"></i></a>
                                                    <?php } ?>
                                                </td>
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
                                            ?>
                                            <tr class="text-center <?= $tr_class; ?>">
                                                <td><?= $sr_num++; ?></td>
                                                <td>
                                                    <?= display_true_date($row['rec_hawala_date']); ?>
                                                    <br>
                                                    <span class="badge badge-warning" style="padding: 0.3em 0.3em; color: #fff; font-size: 10px;">
                                                        <?php echo date("h:i:s a",strtotime($row['sorting_date_time'])); ?>
                                                    </span> 
                                                </td>
                                                <td><?= $row['rec_hawala_num']; ?></td>
                                                <td><?= $row['to_account_name']; ?></td>
                                                <td><?= $row['sender_name']; ?></td>
                                                <td><?= $row['reciever_name']; ?></td>
                                                <td><?= $row['province']; ?></td>
                                                <td style="font-weight: 900; font-size: 15px;"><?= currency_symbol($row['rec_currency'])." ".number_format((float)$row['rec_amount'], 2);?></td>
                                                <td style="font-weight: 900; font-size: 15px;"><?= number_format((float)$row['rate'], 2);?></td>
                                                <td style="font-weight: 900; font-size: 15px;"><?= currency_symbol($row['send_currency'])." ".number_format((float)$row['send_amount'], 2);?></td>
                                                <td><?= $row['nic'];?></td>
                                                <td><?= $row['mobile'];?></td>
                                                <td class="text-center table-action-td">
                                                    <?php if(!empty($row['hawala_doc'])){?>
                                                    <a href="<?php echo url('/').'/assets/'.$path.'/'.$row['hawala_doc']; ?>" target="_blank" class="btn btn-icon btn-sm btn-bg-light btn-icon-warning btn-hover-warning"><i class="flaticon-eye"></i></a>
                                                    <a href="<?php echo url('/').'/assets/'.$path.'/'.$row['hawala_doc']; ?>" download class="btn btn-icon btn-sm btn-bg-light btn-icon-dark btn-hover-dark"><i class="flaticon-download"></i></a>
                                                    <?php }else{?>
                                                        <span class="badge badge-danger" style="padding: 0.3em 0.3em; width: 100% !important; color: #fff; font-size: 11px; font-weight: 900;">اسناد نسته</span>
                                                    <?php } ?>
                                                </td>
                                                <?php if($row['channel_type'] == 'transit'){?>
                                                    <td class="text-center table-action-td">
                                                        <?php if($row['status'] == 'pending'){?>
                                                            <a href="Javascript:void(0)" style="width: 100% !important; height: 100% !important;" title="pending" data-uid="<?= $row['uid']; ?>" class="btn btn-danger btn-shadow font-weight-bold btn-sm"><?= _lang($__language,'channel_sent_hawala__listing_thead_status_pending'); ?></a>
                                                        <?php }else if($row['status'] == 'transferred'){ ?>
                                                            <span style="width: 100% !important; height: 100% !important;" class="btn btn-primary btn-shadow font-weight-bold btn-sm" title="transferred"><?= _lang($__language,'channel_sent_hawala__listing_thead_status_transferred'); ?></span>
                                                        <?php }else{ ?>
                                                            <span style="width: 100% !important; height: 100% !important;" class="btn btn-success btn-shadow font-weight-bold btn-sm" title="passed"><?= _lang($__language,'channel_sent_hawala__listing_thead_status_passed'); ?></span>
                                                        <?php } ?>
                                                    </td>
                                                <?php }else{ ?>
                                                    <td class="text-center table-action-td">
                                                        <?php if($row['status'] == 'pending'){?>
                                                            <a style="width: 100% !important; height: 100% !important;" href="Javascript:void(0)" title="pending" class="btn btn-danger btn-shadow font-weight-bold btn-sm"><?= _lang($__language,'channel_sent_hawala__listing_thead_status_pending'); ?></a>
                                                        <?php }else{ ?>
                                                            <span style="width: 100% !important; height: 100% !important;" class="btn btn-success btn-shadow font-weight-bold btn-sm" title="passed"><?= _lang($__language,'channel_sent_hawala__listing_thead_status_passed'); ?></span>
                                                        <?php } ?>
                                                    </td>
                                                <?php } ?>
                                                <td style="font-weight: 900; font-size: 15px;"><?= currency_symbol($row['credit_commission_currency'])." ".number_format((float)$row['credit_commission'], 2);?></td>
                                                <td style="font-weight: 900; font-size: 15px;"><?= currency_symbol($row['debit_commission_currency'])." ".number_format((float)$row['debit_commission'], 2);?></td>
                                                <td class="text-center table-action-td">
                                                    <?php if(channel_user_access('channel_sent_hawala_edit') == true){?>
                                                        <a href="<?php echo url('/channel-sent-hawala/edit').'/'.$row['uid']; ?>" data-msg="<?= _lang($__language,'received_hawala__no_action_text_msg'); ?>" class="btn btn-icon btn-sm btn-bg-light btn-icon-success btn-hover-success <?= $action_hawala; ?>"><i class="flaticon-edit"></i></a>
                                                    <?php } ?>
                                                    <?php if(channel_user_access('channel_sent_hawala_delete') == true){?>
                                                        <a href="<?php echo url('/channel-sent-hawala/delete').'/'.$row['uid']; ?>" data-msg="<?= _lang($__language,'received_hawala__no_action_text_msg'); ?>" class="btn btn-icon btn-sm btn-bg-light btn-icon-danger btn-hover-danger delete_btn_elm <?= $action_hawala; ?>"><i class="flaticon-delete"></i></a>
                                                    <?php } ?>
                                                    <?php if(channel_user_access('channel_sent_hawala_view') == true){?>
                                                        <a href="<?php echo url('/channel-sent-hawala/voucher').'/'.$row['uid']; ?>" class="btn btn-icon btn-sm btn-bg-light btn-icon-warning btn-hover-warning"><i class="flaticon-eye"></i></a>
                                                    <?php } ?>
                                                </td>
                                            </tr>
                                        <?php }} ?>
                                        <tr class="text-center">
                                            <td style="color: transparent;"><span style="display: none;"><?= $sr_num+90000;?></span></td>
                                            <td></td>
                                            <td ><strong style="font-weight: 900; font-size: 15px;"><?= _lang($__language,'channel_sent_hawala__listing_thead_total'); ?></strong></td>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                            <td style="font-weight: 900; font-size: 15px;">
                                                
                                                    <?php 
                                                        if(!empty($rec_currency_totals))
                                                        {
                                                            foreach($rec_currency_totals as $r_cr => $row){
                                                                echo currency_symbol($r_cr).' '.amount_number_format(array_sum($row)).'<br>';
                                                            }
                                                        }
                                                    ?>
                                            </td>
                                            <td></td>
                                            <td style="font-weight: 900; font-size: 15px;">
                                                <?php 
                                                    if(!empty($send_currency_totals))
                                                    {
                                                        foreach($send_currency_totals as $s_cr => $row){
                                                            echo currency_symbol($s_cr).' '.amount_number_format(array_sum($row)).'<br>';
                                                        }
                                                    }
                                                ?>
                                            </td>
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