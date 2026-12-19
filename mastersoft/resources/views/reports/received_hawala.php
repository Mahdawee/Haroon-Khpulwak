<style type="text/css">

    .header-fixed.subheader-fixed.subheader-enabled .wrapper {
        padding-top: 50px;
    }
    .card.card-custom > .card-body {
        padding: 0.5rem 1rem !important;
    }
    th{padding-top: 0.6rem !important; padding-bottom: 0.6rem !important;}
    td{padding-top: 0.4rem !important; padding-bottom: 0.4rem !important;}
</style>

<!-- begin::Content--> 
<div class="content d-flex flex-column flex-column-fluid" id="kt_content">
    <!--begin::Entry-->
    <div class="d-flex flex-column-fluid">
        <!--begin::Container-->
        <div class="container-fluid">
            <!--begin::Dashboard-->
            <div class="row">
                <div class="col-md-12">
                    <div class="card-body bg-white mb-6 mt-3">
                        <form action="<?php echo url('/reports/received-hawala');?>">
                            <div class="row clearfix">

                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label><?= _lang($__language,'received_hawala_report__filters_branch'); ?></label>
                                        <select class="chosen-select form-control customSelect" data-live-search="true" name="branch">
                                            <option value=""><?= _lang($__language,'received_hawala_report__filters_branch'); ?></option>
                                            <?php foreach($branches as $row):?>
                                            <option <?php if($branch == $row['uid']){echo "selected='selected'";}?> value="<?php echo $row['uid']; ?>"><?php echo $row['name']; ?></option>
                                        <?php endforeach;?>
                                        </select>
                                    </div>
                                </div>

                                <div class="col-md-3">
                                    <?php
                                    if($calendar == 'english'){ ?>
                                        <div class="form-group">
                                            <label><?= _lang($__language,'received_hawala_report__filters_from'); ?></label>
                                            <input type="date" name="from" value="<?= $from; ?>" placeholder="<?= _lang($__language,'received_hawala_report__filters_from'); ?>" class="form-control">
                                        </div>
                                    <?php } else{?>
                                        <div class="form-group">
                                            <label><?= _lang($__language,'received_hawala_report__filters_from'); ?></label>
                                            <input type="text" name="from" value="<?= $from; ?>" placeholder="<?= _lang($__language,'received_hawala_report__filters_from'); ?>" class="form-control persian-date">
                                        </div>
                                    <?php } ?>
                                </div>
                                <div class="col-md-3">
                                    <?php
                                    if($calendar == 'english'){ ?>
                                        <div class="form-group">
                                            <label><?= _lang($__language,'received_hawala_report__filters_to'); ?></label>
                                            <input type="date" name="to" value="<?= $to; ?>" placeholder="<?= _lang($__language,'received_hawala_report__filters_to'); ?>" class="form-control">
                                        </div>
                                    <?php } else{?>
                                        <div class="form-group">
                                            <label><?= _lang($__language,'received_hawala_report__filters_to'); ?></label>
                                            <input type="text" name="to" value="<?= $to; ?>" placeholder="<?= _lang($__language,'received_hawala_report__filters_to'); ?>" class="form-control persian-date">
                                        </div>
                                    <?php } ?>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">                             
                                        <input type="submit" style="margin-top: 22px;" class="btn btn-success btn-shadow font-weight-bold filter_btn" value="<?= _lang($__language,'received_hawala_report__filters_search'); ?>" />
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
                        <div class="card-body pt-0">

                            <h1 class="text-center"><?= _lang($__language,'received_hawala_report__title'); ?></h1>

                            <div class="table-responsive" style="margin-top: 10px;">
                                <table class="table table-bordered table-head-custom table-checkable custom-datatable-long">
                                    <thead>
                                        <tr class="text-center">
                                            <?php if(in_array('serial_num', $listing_columns)){?>
                                                <th class="bg-success rec-hawala-report-listing-bg-thead"><?= _lang($__language,'received_hawala__listing_thead_sr'); ?></th>
                                            <?php } ?>

                                            <?php if(in_array('date', $listing_columns)){?>
                                                <th class="bg-success rec-hawala-report-listing-bg-thead"><?= _lang($__language,'received_hawala__listing_thead_date'); ?></th>
                                            <?php } ?>

                                            <?php if(in_array('hawala_num', $listing_columns)){?>
                                                <th class="bg-success rec-hawala-report-listing-bg-thead"><?= _lang($__language,'received_hawala__listing_thead_hawala_number'); ?></th>
                                            <?php } ?>

                                            <?php if(in_array('sender', $listing_columns)){?>
                                                <th class="bg-success rec-hawala-report-listing-bg-thead"><?= _lang($__language,'received_hawala__listing_thead_sender'); ?></th>
                                            <?php } ?>

                                            <th class="bg-success rec-hawala-report-listing-bg-thead"><?= _lang($__language,'received_hawala_report__listing_thead_father_name'); ?></th>
                                            <th class="bg-success rec-hawala-report-listing-bg-thead"><?= _lang($__language,'received_hawala_report__listing_thead_mobile'); ?></th>
                                            <th class="bg-success rec-hawala-report-listing-bg-thead"><?= _lang($__language,'received_hawala_report__listing_thead_address'); ?></th>
                                            <th class="bg-success rec-hawala-report-listing-bg-thead"><?= _lang($__language,'received_hawala_report__listing_thead_tazkira'); ?></th>

                                            <?php if(in_array('receiver', $listing_columns)){?>
                                                <th class="bg-success rec-hawala-report-listing-bg-thead"><?= _lang($__language,'received_hawala__listing_thead_receiver'); ?></th>
                                            <?php } ?>

                                            <th class="bg-success rec-hawala-report-listing-bg-thead"><?= _lang($__language,'received_hawala_report__listing_thead_father_name'); ?></th>
                                            <th class="bg-success rec-hawala-report-listing-bg-thead"><?= _lang($__language,'received_hawala_report__listing_thead_mobile'); ?></th>
                                            <th class="bg-success rec-hawala-report-listing-bg-thead"><?= _lang($__language,'received_hawala_report__listing_thead_address'); ?></th>
                                            <th class="bg-success rec-hawala-report-listing-bg-thead"><?= _lang($__language,'received_hawala_report__listing_thead_tazkira'); ?></th>

                                            <?php if(in_array('province', $listing_columns)){?>
                                                <th class="bg-success rec-hawala-report-listing-bg-thead"><?= _lang($__language,'received_hawala__listing_thead_province'); ?></th>
                                            <?php } ?>

                                            <?php if(in_array('amount', $listing_columns)){?>
                                                <th class="bg-success rec-hawala-report-listing-bg-thead"><?= _lang($__language,'received_hawala__listing_thead_amount'); ?></th>
                                            <?php } ?>

                                            <?php if(in_array('rate', $listing_columns)){?>
                                                <th class="bg-success rec-hawala-report-listing-bg-thead"><?= _lang($__language,'received_hawala__listing_thead_rate'); ?></th>
                                            <?php } ?>

                                            <?php if(in_array('ex_amount', $listing_columns)){?>
                                                <th class="bg-success rec-hawala-report-listing-bg-thead"><?= _lang($__language,'received_hawala__listing_thead_exchange_amount'); ?></th>
                                            <?php } ?>

                                            <?php if(in_array('nic', $listing_columns)){?>
                                                <th class="bg-success rec-hawala-report-listing-bg-thead"><?= _lang($__language,'received_hawala__listing_thead_nic'); ?></th>
                                            <?php } ?>

                                            <?php if(in_array('mobile', $listing_columns)){?>
                                                <th class="bg-success rec-hawala-report-listing-bg-thead"><?= _lang($__language,'received_hawala__listing_thead_mobile'); ?></th>
                                            <?php } ?>

                                            <?php if(in_array('doc', $listing_columns)){?>
                                                <th class="bg-success rec-hawala-report-listing-bg-thead"><?= _lang($__language,'received_hawala__listing_thead_document'); ?></th>
                                            <?php } ?>

                                            <?php if(in_array('status', $listing_columns)){?>
                                                <th class="bg-success rec-hawala-report-listing-bg-thead"><?= _lang($__language,'received_hawala__listing_thead_status'); ?></th>
                                            <?php } ?>

                                            <?php if(in_array('account', $listing_columns)){?>
                                                <th class="bg-success rec-hawala-report-listing-bg-thead"><?= _lang($__language,'received_hawala__listing_thead_to_account'); ?></th>
                                            <?php } ?>

                                            <?php if(in_array('ch_com', $listing_columns)){?>
                                                <th class="bg-success rec-hawala-report-listing-bg-thead" style="width: 70px; min-width: 70px;"><?= _lang($__language,'received_hawala__listing_thead_channel_commission'); ?></th>
                                            <?php } ?>

                                            <?php if(in_array('mo_com', $listing_columns)){?>
                                                <th class="bg-success rec-hawala-report-listing-bg-thead" style="width: 70px; min-width: 70px;"><?= _lang($__language,'received_hawala__listing_thead_branch_commission'); ?></th>
                                            <?php } ?>

                                            <?php if(in_array('by', $listing_columns)){?>
                                                <th class="bg-success rec-hawala-report-listing-bg-thead"><?= _lang($__language,'received_hawala__listing_thead_by'); ?></th>
                                            <?php } ?>
                                        </tr>
                                    </thead>
                                    <tbody>
                                            <?php 
                                                $sr_num = 1;
                                                $rec_total = 0;
                                                $send_total = 0;

                                                $rec_currency_totals = array();
                                                $send_currency_totals = array();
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

                                                <td><?= $row['sender_info_father_name']; ?></td>
                                                <td><?= $row['sender_info_mobile']; ?></td>
                                                <td><?= $row['sender_info_address']; ?></td>
                                                <td><?= $row['sender_info_tazkira']; ?></td>

                                                <?php if(in_array('receiver', $listing_columns)){?>
                                                    <td><?= $row['reciever_name']; ?></td>
                                                <?php } ?>

                                                <td><?= $row['reciever_info_father_name']; ?></td>
                                                <td><?= $row['reciever_info_mobile']; ?></td>
                                                <td><?= $row['reciever_info_address']; ?></td>
                                                <td><?= $row['reciever_info_tazkira']; ?></td>

                                                <?php if(in_array('province', $listing_columns)){?>
                                                    <td><?= $row['province']; ?></td>
                                                <?php } ?>

                                                <?php if(in_array('amount', $listing_columns)){?>
                                                    <td style="font-weight: 900; font-size: 15px;"><?= currency_symbol($row['rec_currency'])." ".number_format((float)$row['rec_amount'], 2);?></td>
                                                <?php } ?>

                                                <?php if(in_array('rate', $listing_columns)){?>
                                                    <td style="font-weight: 900; font-size: 15px;"><?= number_format((float)$row['rate'], 2);?></td>
                                                <?php } ?>

                                                <?php if(in_array('ex_amount', $listing_columns)){?>
                                                    <td style="font-weight: 900; font-size: 15px;"><?= currency_symbol($row['send_currency'])." ".number_format((float)$row['send_amount'], 2);?></td>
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

                                                <?php if(in_array('status', $listing_columns)){?>
                                                    <?php if($row['channel_type'] == 'transit'){?>
                                                        <td class="text-center table-action-td <?= 'td_'.$row['uid']; ?>">
                                                            <?php if($row['status'] == 'pending'){?>
                                                                <a href="Javascript:void(0)" style="width: 100% !important; height: 100% !important;" title="pending" data-uid="<?= $row['uid']; ?>" class="btn btn-danger btn-shadow font-weight-bold btn-sm transit-hwala-transfer-btn"><i class="flaticon-paper-plane"></i><?= _lang($__language,'channel_sent_hawala__listing_thead_status_pending'); ?></a>
                                                            <?php }else if($row['status'] == 'transferred'){ ?>
                                                                <span style="width: 100% !important; height: 100% !important;" class="btn btn-primary btn-shadow font-weight-bold btn-sm" title="transferred"><i class="flaticon-paper-plane"></i><?= _lang($__language,'channel_sent_hawala__listing_thead_status_transferred'); ?></span>
                                                            <?php }else{ ?>
                                                                <span style="width: 100% !important; height: 100% !important;" class="btn btn-success btn-shadow font-weight-bold btn-sm" title="passed"><i class="flaticon-paper-plane"></i><?= _lang($__language,'channel_sent_hawala__listing_thead_status_passed'); ?></span>
                                                            <?php } ?>
                                                        </td>
                                                    <?php }else{ ?>
                                                        <td class="text-center table-action-td">
                                                            <?php if($row['status'] == 'pending'){?>
                                                                <a style="width: 100% !important; height: 100% !important;" href="<?php echo url('/recieved_hawala/status').'/'.$row['uid']; ?>" title="pending" class="btn btn-danger btn-shadow font-weight-bold btn-sm"><?= _lang($__language,'channel_sent_hawala__listing_thead_status_pending'); ?></a>
                                                            <?php }else{ ?>
                                                                <span style="width: 100% !important; height: 100% !important;" class="btn btn-success btn-shadow font-weight-bold btn-sm" title="passed"><?= _lang($__language,'channel_sent_hawala__listing_thead_status_passed'); ?></span>
                                                            <?php } ?>
                                                        </td>
                                                    <?php } ?>
                                                <?php } ?>

                                                <?php if(in_array('account', $listing_columns)){?>
                                                    <td style="font-weight: 900; font-size: 15px;"><?= $row['to_account_name'];?></td>
                                                <?php } ?>

                                                <?php if(in_array('ch_com', $listing_columns)){?>
                                                    <td style="font-weight: 900; font-size: 15px;"><?= currency_symbol($row['credit_commission_currency'])." ".number_format((float)$row['credit_commission'], 2);?></td>
                                                <?php } ?>

                                                <?php if(in_array('mo_com', $listing_columns)){?>
                                                    <td style="font-weight: 900; font-size: 15px;"><?= currency_symbol($row['debit_commission_currency'])." ".number_format((float)$row['debit_commission'], 2);?></td>
                                                <?php } ?>

                                                <?php if(in_array('by', $listing_columns)){?>
                                                    <td style="font-weight: 900; font-size: 15px;"><?= $row['user_name'];?></td>
                                                <?php } ?>
                                            </tr>
                                        <?php } ?>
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
<!--end::Content-->
