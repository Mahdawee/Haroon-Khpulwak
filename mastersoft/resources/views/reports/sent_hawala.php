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
                        <form action="<?php echo url('/reports/sent-hawala');?>">
                            <div class="row clearfix">

                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label><?= _lang($__language,'sent_hawala_report__filters_branch'); ?></label>
                                        <select class="chosen-select form-control customSelect" data-live-search="true" name="branch">
                                            <option value=""><?= _lang($__language,'sent_hawala_report__filters_branch'); ?></option>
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
                                            <label><?= _lang($__language,'sent_hawala_report__filters_from'); ?></label>
                                            <input type="date" name="from" value="<?= $from; ?>" placeholder="<?= _lang($__language,'sent_hawala_report__filters_from'); ?>" class="form-control">
                                        </div>
                                    <?php } else{?>
                                        <div class="form-group">
                                            <label><?= _lang($__language,'sent_hawala_report__filters_from'); ?></label>
                                            <input type="text" name="from" value="<?= $from; ?>" placeholder="<?= _lang($__language,'sent_hawala_report__filters_from'); ?>" class="form-control persian-date">
                                        </div>
                                    <?php } ?>
                                </div>
                                <div class="col-md-3">
                                    <?php
                                    if($calendar == 'english'){ ?>
                                        <div class="form-group">
                                            <label><?= _lang($__language,'sent_hawala_report__filters_to'); ?></label>
                                            <input type="date" name="to" value="<?= $to; ?>" placeholder="<?= _lang($__language,'sent_hawala_report__filters_to'); ?>" class="form-control">
                                        </div>
                                    <?php } else{?>
                                        <div class="form-group">
                                            <label><?= _lang($__language,'sent_hawala_report__filters_to'); ?></label>
                                            <input type="text" name="to" value="<?= $to; ?>" placeholder="<?= _lang($__language,'sent_hawala_report__filters_to'); ?>" class="form-control persian-date">
                                        </div>
                                    <?php } ?>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">                             
                                        <input type="submit" style="margin-top: 22px;" class="btn btn-success btn-shadow font-weight-bold filter_btn" value="<?= _lang($__language,'sent_hawala_report__filters_search'); ?>" />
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

                            <h1 class="text-center"><?= _lang($__language,'sent_hawala_report__title'); ?></h1>

                            <div class="table-responsive" style="margin-top: 10px;">
                                <table class="table table-bordered table-head-custom table-checkable custom-datatable-long">
                                    <thead>
                                        <tr class="text-center">
                                            <th class="bg-primary sent-hawala-report-listing-bg-thead"><?= _lang($__language,'sent_hawala_report__listing_thead_date'); ?></th>
                                            <th class="bg-primary sent-hawala-report-listing-bg-thead"><?= _lang($__language,'sent_hawala_report__listing_thead_sender'); ?></th>
                                            <th class="bg-primary sent-hawala-report-listing-bg-thead"><?= _lang($__language,'sent_hawala_report__listing_thead_father_name'); ?></th>
                                            <th class="bg-primary sent-hawala-report-listing-bg-thead"><?= _lang($__language,'sent_hawala_report__listing_thead_mobile'); ?></th>
                                            <th class="bg-primary sent-hawala-report-listing-bg-thead"><?= _lang($__language,'sent_hawala_report__listing_thead_address'); ?></th>
                                            <th class="bg-primary sent-hawala-report-listing-bg-thead"><?= _lang($__language,'sent_hawala_report__listing_thead_tazkira'); ?></th>
                                            <th class="bg-primary sent-hawala-report-listing-bg-thead"><?= _lang($__language,'sent_hawala_report__listing_thead_receiver'); ?></th>
                                            <th class="bg-primary sent-hawala-report-listing-bg-thead"><?= _lang($__language,'sent_hawala_report__listing_thead_father_name'); ?></th>
                                            <th class="bg-primary sent-hawala-report-listing-bg-thead"><?= _lang($__language,'sent_hawala_report__listing_thead_mobile'); ?></th>
                                            <th class="bg-primary sent-hawala-report-listing-bg-thead"><?= _lang($__language,'sent_hawala_report__listing_thead_address'); ?></th>
                                            <th class="bg-primary sent-hawala-report-listing-bg-thead"><?= _lang($__language,'sent_hawala_report__listing_thead_tazkira'); ?></th>
                                            <th class="bg-primary sent-hawala-report-listing-bg-thead"><?= _lang($__language,'sent_hawala_report__listing_thead_channel'); ?></th>
                                            <th class="bg-primary sent-hawala-report-listing-bg-thead"><?= _lang($__language,'sent_hawala_report__listing_thead_hawala_number'); ?></th>
                                            <th class="bg-primary sent-hawala-report-listing-bg-thead"><?= _lang($__language,'sent_hawala_report__listing_thead_amount'); ?></th>
                                            <th class="bg-primary sent-hawala-report-listing-bg-thead"><?= _lang($__language,'sent_hawala_report__listing_thead_details'); ?></th>
                                            <th class="bg-primary sent-hawala-report-listing-bg-thead"><?= _lang($__language,'sent_hawala_report__listing_thead_document'); ?></th>
                                            <th class="bg-primary sent-hawala-report-listing-bg-thead"><?= _lang($__language,'sent_hawala_report__listing_thead_by'); ?></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                            <?php 
                                                $sr_num = 1;
                                                $rec_total = 0;
                                                $send_total = 0;
                                                $rec_currency_totals = array();
                                                $channel_name = NULL;
                                                foreach($pageData as $row){
                                                    if($row['is_channel'] == 'yes')
                                                    {
                                                        $channel_name = channel_account_name($row['to_account']);
                                                    }
                                                    $rec_total += $row['recieved_amount'];
                                                    $send_total += $row['send_amount'];

                                                    if(!array_key_exists($row['recieved_currency'], $rec_currency_totals))
                                                    {
                                                        $rec_currency_totals[$row['recieved_currency']] = array();
                                                    }
                                                    $rec_currency_totals[$row['recieved_currency']][] = $row['recieved_amount'];
                                                        
                                            ?>
                                            <tr class="text-center">
                                                <td>
                                                    <?= display_true_date($row['hawala_date']); ?>
                                                    <br>
                                                    <span class="badge badge-warning" style="padding: 0.3em 0.3em; color: #fff; font-size: 10px;">
                                                        <?php echo date("h:i:s a",strtotime($row['sorting_date_time'])); ?>
                                                    </span>        
                                                </td>
                                                <td><?= $row['sender_info_name']; ?></td>
                                                <td><?= $row['sender_info_father_name']; ?></td>
                                                <td><?= $row['sender_info_mobile']; ?></td>
                                                <td><?= $row['sender_info_address']; ?></td>
                                                <td><?= $row['sender_info_tazkira']; ?></td>
                                                <td><?= $row['reciever_name']; ?></td>
                                                <td><?= $row['reciever_info_father_name']; ?></td>
                                                <td><?= $row['reciever_info_mobile']; ?></td>
                                                <td><?= $row['reciever_info_address']; ?></td>
                                                <td><?= $row['reciever_info_tazkira']; ?></td>
                                                <td><?= $channel_name; ?></td>
                                                <td><?= $row['hawala_num']; ?></td>
                                                <td style="font-weight: 900; font-size: 15px;"><?= currency_symbol($row['recieved_currency'])."".number_format((float)$row['recieved_amount'], 2);?></td>
                                                <td><?= $row['description'];?></td>
                                                <td class="text-center table-action-td">
                                                    <?php if(!empty($row['hawala_doc'])){?>
                                                    <a href="<?php echo url('/').'/assets/sent_hawala/'.$row['hawala_doc']; ?>" target="_blank" class="btn btn-icon btn-sm btn-bg-light btn-icon-warning btn-hover-warning"><i class="flaticon-eye"></i></a>
                                                    <a href="<?php echo url('/').'/assets/sent_hawala/'.$row['hawala_doc']; ?>" download class="btn btn-icon btn-sm btn-bg-light btn-icon-dark btn-hover-dark"><i class="flaticon-download"></i></a>
                                                    <?php }else{?>
                                                        <span style="width: auto !important; margin-top: 4px; padding: 4px; color: #fff;" class="badge badge-danger"><?= _lang($__language,'sent_hawala__listing_thead_document_missing'); ?></span>
                                                    <?php } ?>
                                                </td>

                                                <td><?= $row['user_name']; ?></td>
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
