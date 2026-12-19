<style type="text/css">
    td{font-weight: 900 !important; font-size: 15px !important;}
</style>

<div class="content d-flex flex-column flex-column-fluid" id="kt_content">
    <div class="subheader py-2 py-lg-4 subheader-solid" id="kt_subheader">
        <div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
            <!--begin::Info-->
            <div class="d-flex align-items-center flex-wrap mr-2">
                <!--begin::Page Title-->
                <h5 class="text-dark font-weight-bold mt-2 mb-2 mr-5 fw-9"><?= _lang($__language,'channel_received_hawala__breadcrums_main'); ?></h5>
                <!--end::Page Title-->
                <!--begin::Actions-->
                <div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-4 bg-gray-200"></div>
                <span class="font-weight-bold mr-4"><?= _lang($__language,'channel_received_hawala__breadcrums_list'); ?></span>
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
                                <h1 class="card-label" style="font-weight: 900; font-size: 30px;"><?= _lang($__language,'channel_received_hawala__listing_top_title'); ?> </h1>
                            </div>
                            <div class="card-toolbar">
                                
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="radio-inline" style="width: 35%; margin: auto;">
                                        <label class="radio radio-accent radio-success" style="font-size: 22px !important;">
                                        <input type="radio" name="listing_filter_data" data-url="<?= url('/channel-received-hawala?listing_filter=main_office'); ?>" value="main_office" <?php if($listing_filter == 'main_office'){echo "checked";}?>>
                                        <span style="width: 24px !important; height: 24px !important;"></span><?= _lang($__language,'channel_received_hawala__listing_filter_radio_main_branch'); ?></label>
                                        <label class="radio radio-accent radio-danger" style="font-size: 22px !important;">
                                        <input type="radio" name="listing_filter_data" data-url="<?= url('/channel-received-hawala?listing_filter=channel'); ?>" value="channel" <?php if($listing_filter == 'channel'){echo "checked";}?>>
                                        <span style="width: 24px !important; height: 24px !important;"></span><?= _lang($__language,'channel_received_hawala__listing_filter_radio_channel'); ?></label>
                                    </div>
                                </div>
                            </div>
                            <hr>
                            <!--begin: Datatable-->
                            <div class="row">
                                <div class="col-md-12">

                                    <form action="<?php echo url('/channel-received-hawala');?>">
                                        <input type="hidden" name="listing_filter" value="<?= $listing_filter; ?>">
                                        <div class="row clearfix">
                                            <div class="col-md-9">
                                                <div class="row clearfix">
                                                    <div class="col-md-3">
                                                        <div class="form-group">
                                                            <label><?= _lang($__language,'channel_received_hawala__listing_filters_keyword'); ?></label>
                                                            <input type="text" name="_search" value="<?= $_search; ?>" placeholder="<?= _lang($__language,'channel_received_hawala__listing_filters_keyword'); ?>" class="form-control">
                                                        </div>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <div class="form-group">
                                                            <label><?= _lang($__language,'channel_received_hawala__listing_filters_status'); ?></label>
                                                            <select class="chosen-select form-control customSelect" name="status">
                                                                <option value=""><?= _lang($__language,'channel_received_hawala__listing_filters_status_placeholder'); ?></option>
                                                                <option value="pending" <?php if($_status == 'pending'){echo "selected='selected'";}?>><?= _lang($__language,'channel_received_hawala__listing_filters_status_pending'); ?></option>
                                                                <option value="passed" <?php if($_status == 'passed'){echo "selected='selected'";}?>><?= _lang($__language,'channel_received_hawala__listing_filters_status_passed'); ?></option>
                                                                
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <?php
                                                        if($calendar == 'english'){ ?>
                                                            <div class="form-group">
                                                                <label><?= _lang($__language,'channel_received_hawala__listing_filters_from_date'); ?></label>
                                                                <input type="date" name="from" value="<?= $start_date; ?>" placeholder="<?= _lang($__language,'channel_received_hawala__listing_filters_from_date_placeholder'); ?>" class="form-control">
                                                            </div>
                                                        <?php } else{?>
                                                            <div class="form-group">
                                                                <label><?= _lang($__language,'channel_received_hawala__listing_filters_from_date'); ?></label>
                                                                <input type="text" name="from" value="<?= $start_date; ?>" placeholder="<?= _lang($__language,'channel_received_hawala__listing_filters_from_date_placeholder'); ?>" class="form-control persian-date">
                                                            </div>
                                                        <?php } ?>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <?php
                                                        if($calendar == 'english'){ ?>
                                                            <div class="form-group">
                                                                <label><?= _lang($__language,'channel_received_hawala__listing_filters_to_date'); ?></label>
                                                                <input type="date" name="to" value="<?= $end_date; ?>" placeholder="<?= _lang($__language,'channel_received_hawala__listing_filters_to_date_placeholder'); ?>" class="form-control">
                                                            </div>
                                                        <?php } else{?>
                                                            <div class="form-group">
                                                                <label><?= _lang($__language,'channel_received_hawala__listing_filters_to_date'); ?></label>
                                                                <input type="text" name="to" value="<?= $end_date; ?>" placeholder="<?= _lang($__language,'channel_received_hawala__listing_filters_to_date_placeholder'); ?>" class="form-control persian-date">
                                                            </div>
                                                        <?php } ?>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-3" style="margin-top: 23px;">
                                                <div class="form-group">                             
                                                    <input type="submit" class="btn btn-success btn-shadow font-weight-bold filter_btn" value="<?= _lang($__language,'channel_received_hawala__listing_filters_search_button'); ?>" />
                                                </div>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                            
                            <!-- show all columns -->
                            <div class="sent_hawala_all_columns">
                                <div class="table-responsive hide-table-info">
                                    
                                    <table class="table table-bordered table-head-custom table-checkable custom-datatable-long">
                                        <thead>
                                            <tr class="text-center">
                                                <th style="width: 60px; min-width: 60px; max-width: 60px;"><?= _lang($__language,'channel_received_hawala__listing_thead_sr'); ?></th>
                                                <th><?= _lang($__language,'channel_received_hawala__listing_thead_date'); ?></th>
                                                <th><?= _lang($__language,'channel_received_hawala__listing_thead_hawala_number'); ?></th>
                                                <th><?= _lang($__language,'channel_received_hawala__listing_thead_hawala_number_channel'); ?></th>
                                                <th><?= _lang($__language,'channel_received_hawala__listing_thead_channel'); ?></th>
                                                <th><?= _lang($__language,'channel_received_hawala__listing_thead_channel_from'); ?></th>
                                                <th><?= _lang($__language,'channel_received_hawala__listing_thead_sender'); ?></th>
                                                <th><?= _lang($__language,'channel_received_hawala__listing_thead_receiver'); ?></th>
                                                <th><?= _lang($__language,'channel_received_hawala__listing_thead_province'); ?></th>
                                                <th><?= _lang($__language,'channel_received_hawala__listing_thead_amount'); ?></th>
                                                <th><?= _lang($__language,'channel_received_hawala__listing_thead_rate'); ?></th>
                                                <th><?= _lang($__language,'channel_received_hawala__listing_thead_exchange_amount'); ?></th>
                                                <th><?= _lang($__language,'channel_received_hawala__listing_thead_nic'); ?></th>
                                                <th><?= _lang($__language,'channel_received_hawala__listing_thead_mobile'); ?></th>
                                                <th><?= _lang($__language,'channel_received_hawala__listing_thead_details'); ?></th>
                                                <th><?= _lang($__language,'channel_received_hawala__listing_thead_document'); ?></th>
                                                <th><?= _lang($__language,'channel_received_hawala__listing_thead_status'); ?></th>
                                                <th><?= _lang($__language,'channel_received_hawala__listing_thead_action'); ?></th>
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
                                                    if($row['status'] == 'pending')
                                                    {
                                                        $tr_class = 'bg-pending-row';
                                                    }
                                                    else
                                                    {
                                                        $tr_class = 'bg-passed-row';
                                                    }
                                                    $rec_amount_limit = currency_max_limit($row['recieved_currency'],$row['recieved_amount']);
                                                    $rec_commission_limit = currency_max_limit($row['recieved_currency'],$row['commission']);
                                                    $send_commission_limit = currency_max_limit($row['send_currency'],$row['commission']);
                                                    $send_amount_limit = currency_max_limit($row['send_currency'],$row['send_amount']);
                                                    if($user_list_type == 'white_list'){
                                                    if($rec_amount_limit == true && $rec_commission_limit == true && $send_amount_limit == true && $send_commission_limit == true){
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
                                            ?>
                                            <tr class="text-center <?= $tr_class; ?>">
                                                <td><?= $sr_num++; ?></td>
                                                <td>
                                                    <?= display_true_date($row['hawala_date']); ?>
                                                    <br>
                                                    <span class="badge badge-warning" style="padding: 0.3em 0.3em; color: #fff; font-size: 10px;">
                                                        <?php echo date("h:i:s a",strtotime($row['sorting_date_time'])); ?>
                                                    </span>        
                                                </td>
                                                <td><?= $row['hawala_num']; ?></td>
                                                <td><?= $row['rec_haw_num']; ?></td>
                                                <td><?= $row['from_account_name']; ?></td>
                                                <td><?= $row['from_channel_name']; ?></td>
                                                <td><?= $row['sender_name']; ?></td>
                                                <td><?= $row['reciever_name']; ?></td>
                                                <td><?= $row['province']; ?></td>
                                                <td style="font-weight: 900; font-size: 15px;"><?= currency_symbol($row['recieved_currency'])." ".number_format((float)$row['recieved_amount'], 2);?></td>
                                                <td style="font-weight: 900; font-size: 15px;"><?= number_format((float)$row['rate'], 2);?></td>
                                                <td style="font-weight: 900; font-size: 15px;"><?= currency_symbol($row['send_currency'])." ".number_format((float)$row['send_amount'], 2);?></td>
                                                <td class="nic-td"><?= $row['nic'];?></td>
                                                <td class="mobile-td"><?= $row['mobile'];?></td>
                                                <td><?= $row['description'];?></td>
                                                <td class="text-center table-action-td">
                                                    <?php if(!empty($row['hawala_doc'])){?>
                                                    <a href="<?php echo url('/').'/assets/sent_hawala/'.$row['hawala_doc']; ?>" target="_blank" class="btn btn-icon btn-sm btn-bg-light btn-icon-warning btn-hover-warning"><i class="flaticon-eye"></i></a>
                                                    <a href="<?php echo url('/').'/assets/sent_hawala/'.$row['hawala_doc']; ?>" download class="btn btn-icon btn-sm btn-bg-light btn-icon-dark btn-hover-dark"><i class="flaticon-download"></i></a>
                                                    <?php }else{?>
                                                        <span style="width: auto !important; margin-top: 4px; padding: 4px; color: #fff;" class="badge badge-danger"><?= _lang($__language,'channel_received_hawala__listing_thead_document_missing'); ?></span>
                                                    <?php } ?>
                                                </td>
                                                <td class="text-center table-action-td status-td-<?= $row['uid']; ?>">
                                                    <?php if($row['status'] == 'passed'){?>
                                                        <span style="width: 100% !important; height: 100% !important;" class="btn btn-success btn-shadow font-weight-bold btn-sm" title="passed"><?= _lang($__language,'channel_sent_hawala__listing_thead_status_passed'); ?></span>
                                                    <?php }else{ ?>
                                                        <a style="width: 100% !important; height: 100% !important;" href="Javascript:void(0)" title="pending" data-class-td="status-td-<?= $row['uid']; ?>" data-uid-received="<?= $row['received_hawala_uid']; ?>" data-uid-sent="<?= $row['uid']; ?>" class="btn btn-danger btn-shadow font-weight-bold btn-sm channel-received-hawala-status-btn"><?= _lang($__language,'channel_sent_hawala__listing_thead_status_pending'); ?></a>
                                                    <?php } ?>
                                                </td>
                                                <td class="text-center table-action-td">
                                                    <a href="<?php echo url('/channel-received-hawala/voucher').'/'.$row['uid']; ?>" class="btn btn-icon btn-sm btn-bg-light btn-icon-warning btn-hover-warning"><i class="flaticon-eye"></i></a>
                                                </td>
                                            </tr>
                                        <?php }else if(!empty($row['hawala_doc'])){ 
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

                                            ?>
                                            <tr class="text-center <?= $tr_class; ?>">
                                                <td><?= $sr_num++; ?></td>
                                                <td>
                                                    <?= display_true_date($row['hawala_date']); ?>
                                                    <br>
                                                    <span class="badge badge-warning" style="padding: 0.3em 0.3em; color: #fff; font-size: 10px;">
                                                        <?php echo date("h:i:s a",strtotime($row['sorting_date_time'])); ?>
                                                    </span>        
                                                </td>
                                                <td><?= $row['hawala_num']; ?></td>
                                                <td><?= $row['rec_haw_num']; ?></td>
                                                <td><?= $row['from_account_name']; ?></td>
                                                <td><?= $row['from_channel_name']; ?></td>
                                                <td><?= $row['sender_name']; ?></td>
                                                <td><?= $row['reciever_name']; ?></td>
                                                <td><?= $row['province']; ?></td>
                                                <td style="font-weight: 900; font-size: 15px;"><?= currency_symbol($row['recieved_currency'])." ".number_format((float)$row['recieved_amount'], 2);?></td>
                                                <td style="font-weight: 900; font-size: 15px;"><?= number_format((float)$row['rate'], 2);?></td>
                                                <td style="font-weight: 900; font-size: 15px;"><?= currency_symbol($row['send_currency'])." ".number_format((float)$row['send_amount'], 2);?></td>
                                                <td class="nic-td"><?= $row['nic'];?></td>
                                                <td class="mobile-td"><?= $row['mobile'];?></td>
                                                <td><?= $row['description'];?></td>
                                                <td class="text-center table-action-td">
                                                    <?php if(!empty($row['hawala_doc'])){?>
                                                    <a href="<?php echo url('/').'/assets/sent_hawala/'.$row['hawala_doc']; ?>" target="_blank" class="btn btn-icon btn-sm btn-bg-light btn-icon-warning btn-hover-warning"><i class="flaticon-eye"></i></a>
                                                    <a href="<?php echo url('/').'/assets/sent_hawala/'.$row['hawala_doc']; ?>" download class="btn btn-icon btn-sm btn-bg-light btn-icon-dark btn-hover-dark"><i class="flaticon-download"></i></a>
                                                    <?php }else{?>
                                                        <span style="width: auto !important; margin-top: 4px; padding: 4px; color: #fff;" class="badge badge-danger"><?= _lang($__language,'channel_received_hawala__listing_thead_document_missing'); ?></span>
                                                    <?php } ?>
                                                </td>
                                                <td class="text-center table-action-td status-td-<?= $row['uid']; ?>">
                                                    <?php if($row['status'] == 'passed'){?>
                                                        <span style="width: 100% !important; height: 100% !important;" class="btn btn-success btn-shadow font-weight-bold btn-sm" title="passed"><?= _lang($__language,'channel_sent_hawala__listing_thead_status_passed'); ?></span>
                                                    <?php }else{ ?>
                                                        <a style="width: 100% !important; height: 100% !important;" href="Javascript:void(0)" title="pending" data-class-td="status-td-<?= $row['uid']; ?>" data-uid-received="<?= $row['received_hawala_uid']; ?>" data-uid-sent="<?= $row['uid']; ?>" class="btn btn-danger btn-shadow font-weight-bold btn-sm channel-received-hawala-status-btn"><?= _lang($__language,'channel_sent_hawala__listing_thead_status_pending'); ?></a>
                                                    <?php } ?>
                                                </td>
                                                <td class="text-center table-action-td">
                                                    <a href="<?php echo url('/channel-received-hawala/voucher').'/'.$row['uid']; ?>" class="btn btn-icon btn-sm btn-bg-light btn-icon-warning btn-hover-warning"><i class="flaticon-eye"></i></a>
                                                </td>
                                            </tr>
                                        <?php }}else{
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
                                            ?>
                                            <tr class="text-center <?= $tr_class; ?>">
                                                <td><?= $sr_num++; ?></td>
                                                <td>
                                                    <?= display_true_date($row['hawala_date']); ?>
                                                    <br>
                                                    <span class="badge badge-warning" style="padding: 0.3em 0.3em; color: #fff; font-size: 10px;">
                                                        <?php echo date("h:i:s a",strtotime($row['sorting_date_time'])); ?>
                                                    </span>        
                                                </td>
                                                <td><?= $row['hawala_num']; ?></td>
                                                <td><?= $row['rec_haw_num']; ?></td>
                                                <td><?= $row['from_account_name']; ?></td>
                                                <td><?= $row['from_channel_name']; ?></td>
                                                <td><?= $row['sender_name']; ?></td>
                                                <td><?= $row['reciever_name']; ?></td>
                                                <td><?= $row['province']; ?></td>
                                                <td style="font-weight: 900; font-size: 15px;"><?= currency_symbol($row['recieved_currency'])." ".number_format((float)$row['recieved_amount'], 2);?></td>
                                                <td style="font-weight: 900; font-size: 15px;"><?= number_format((float)$row['rate'], 2);?></td>
                                                <td style="font-weight: 900; font-size: 15px;"><?= currency_symbol($row['send_currency'])." ".number_format((float)$row['send_amount'], 2);?></td>
                                                <td class="nic-td"><?= $row['nic'];?></td>
                                                <td class="mobile-td"><?= $row['mobile'];?></td>
                                                <td><?= $row['description'];?></td>
                                                <td class="text-center table-action-td">
                                                    <?php if(!empty($row['hawala_doc'])){?>
                                                    <a href="<?php echo url('/').'/assets/sent_hawala/'.$row['hawala_doc']; ?>" target="_blank" class="btn btn-icon btn-sm btn-bg-light btn-icon-warning btn-hover-warning"><i class="flaticon-eye"></i></a>
                                                    <a href="<?php echo url('/').'/assets/sent_hawala/'.$row['hawala_doc']; ?>" download class="btn btn-icon btn-sm btn-bg-light btn-icon-dark btn-hover-dark"><i class="flaticon-download"></i></a>
                                                    <?php }else{?>
                                                        <span style="width: auto !important; margin-top: 4px; padding: 4px; color: #fff;" class="badge badge-danger"><?= _lang($__language,'channel_received_hawala__listing_thead_document_missing'); ?></span>
                                                    <?php } ?>
                                                </td>
                                                <td class="text-center table-action-td status-td-<?= $row['uid']; ?>">
                                                    <?php if($row['status'] == 'passed'){?>
                                                        <span style="width: 100% !important; height: 100% !important;" class="btn btn-success btn-shadow font-weight-bold btn-sm" title="passed"><?= _lang($__language,'channel_sent_hawala__listing_thead_status_passed'); ?></span>
                                                    <?php }else{ ?>
                                                        <a style="width: 100% !important; height: 100% !important;" href="Javascript:void(0)" title="pending" data-class-td="status-td-<?= $row['uid']; ?>" data-uid-received="<?= $row['received_hawala_uid']; ?>" data-uid-sent="<?= $row['uid']; ?>" class="btn btn-danger btn-shadow font-weight-bold btn-sm channel-received-hawala-status-btn"><?= _lang($__language,'channel_sent_hawala__listing_thead_status_pending'); ?></a>
                                                    <?php } ?>
                                                </td>
                                                <td class="text-center table-action-td">
                                                    <a href="<?php echo url('/channel-received-hawala/voucher').'/'.$row['uid']; ?>" class="btn btn-icon btn-sm btn-bg-light btn-icon-warning btn-hover-warning"><i class="flaticon-eye"></i></a>
                                                </td>
                                            </tr>
                                        <?php }} ?>
                                        <tr class="text-center">
                                            <td style="color: transparent;"><span style="display: none;"><?= $sr_num+90000;?></span></td>
                                            <td><strong style="font-weight: 900; font-size: 15px;"><?= _lang($__language,'channel_received_hawala__listing_thead_total'); ?></strong></td>
                                            <td></td>
                                            <td></td>
                                            <td></td>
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


<div class="modal fade" id="channel-status-modal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel"><?= _lang($__language,'channel_received_hawala__status_popup_title'); ?></h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <i aria-hidden="true" class="ki ki-close"></i>
                </button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <input type="hidden" name="data_class">
                    <input type="hidden" name="sent_uid">
                    <input type="hidden" name="rec_uid">
                    <div class="col-md-6 ">
                        <div class="form-group">
                            <label><?= _lang($__language,'channel_received_hawala__status_input_nic'); ?></label>
                            <input type="text" name="nic" placeholder="<?= _lang($__language,'channel_received_hawala__status_input_nic_placeholder'); ?>" class="form-control">
                        </div>
                    </div>
                    <div class="col-md-6 ">
                        <div class="form-group">
                            <label><?= _lang($__language,'channel_received_hawala__status_input_mobile'); ?></label>
                            <input type="text" name="mobile" placeholder="<?= _lang($__language,'channel_received_hawala__status_input_mobile_placeholder'); ?>" class="form-control">
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12 mt-5">
                        <div class="form-group">
                            <label><?= _lang($__language,'channel_received_hawala__status_input_details'); ?></label>
                            <input type="text" name="details" placeholder="<?= _lang($__language,'channel_received_hawala__status_input_details_placeholder'); ?>" class="form-control">
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light-success font-weight-bold" data-dismiss="modal"><?= _lang($__language,'channel_received_hawala__status_popup_cancel'); ?></button>
                <button type="button" class="btn btn-success font-weight-bold channel-hawala-status-pass-btn"><?= _lang($__language,'channel_received_hawala__status_popup_save'); ?></button>
            </div>
        </div>
    </div>
</div>