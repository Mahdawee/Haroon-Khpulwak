<style type="text/css">
    td{font-weight: 900 !important; font-size: 16px !important;}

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
<span class="display-none" id="rec-hawala-text-cancel"><?= _lang($__language,'channel_received_hawala__listing_filters_status_cancelled'); ?></span>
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
                                        <option <?php if($status == 'cancelled'){echo "selected='selected'";}?> value="cancelled"><?= _lang($__language,'channel_received_hawala__listing_filters_status_cancelled'); ?></option>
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
                                <div class="col-md-3" style="margin-top: 23px;">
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
                                <h2 style="font-weight: 900;"><?= _lang($__language,'received_hawala__listing_top_title'); ?></h2>
                                <div class="radio-inline display-none" style="margin: 0px 40px;">
                                    <label class="radio radio-accent radio-success" style="font-size: 22px !important;">
                                    <input type="radio" name="listing_filter_data" data-url="<?= url('/recieved_hawala?listing_filter=main_office'); ?>" value="main_office" <?php if($listing_filter == 'main_office'){echo "checked";}?>>
                                    <span style="width: 24px !important; height: 24px !important;"></span><?= _lang($__language,'received_hawala__listing_filter_radio_main_branch'); ?></label>
                                    <label class="radio radio-accent radio-danger" style="font-size: 22px !important;">
                                    <input type="radio" name="listing_filter_data" value="channel" data-url="<?= url('/recieved_hawala?listing_filter=channel'); ?>" <?php if($listing_filter == 'channel'){echo "checked";}?>>
                                    <span style="width: 24px !important; height: 24px !important;"></span><?= _lang($__language,'received_hawala__listing_filter_radio_channel'); ?></label>
                                </div>
                                <!-- <span class="text-muted pt-2 font-size-sm d-block">Javascript array as data source</span></h3> -->
                            </div>
                            <div class="card-toolbar">
                                <!--end::Dropdown-->
                                <button class="btn btn-primary btn-shadow font-weight-bold m-2 print-show-none-class received-hawala-multiple-pass-elm"><?= _lang($__language,'received_hawala__listing_pass_all_btn'); ?></button>
                                <button class="btn btn-danger btn-shadow font-weight-bold m-2 print-show-none-class" onclick="window.print()"><?= _lang($__language,'received_hawala__listing_print_list_button'); ?></button>
                                <button class="btn btn-warning btn-shadow font-weight-bold m-2 print-show-none-class" data-toggle="modal" data-target="#columnsPopup"><?= _lang($__language,'received_hawala__listing_set_column_button'); ?></button>
                                <?php if(user_access('new_received_hawala') == true){?>   
                                    <!--begin::Button-->
                                    <a href="javascript:void(0);" id="rec-hawala-popup-btn" class="btn btn-success btn-shadow font-weight-bold print-show-none-class">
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
                                    </span><?= _lang($__language,'received_hawala__listing_add_new_button'); ?> </a>
                                    <!--end::Button-->
                                <?php } ?>
                                &nbsp;&nbsp;&nbsp;
                                    <!--begin::Button-->
                                    <a href="<?= url('/channel-sent-hawala/add').'?pagevar=main'; ?>" class="btn btn-info btn-shadow font-weight-bold print-show-none-class">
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
                                    </span><?= _lang($__language,'received_hawala__listing_add_new_button_channel'); ?> </a>
                                    <!--end::Button-->
                            </div>
                        </div>

                        <div class="card-body">
                            <!--begin: Datatable-->
                            
                            <!-- show all columns -->
                            <div class="recieved_hawala_all_columns">
                                <div class="table-responsive hide-table-info">
                                    <div class="custom-search-input" style="width: 40%; position: relative; top: 40px; z-index: 1;">
                                        <div class="form-group">
                                            <label><?= _lang($__language,'received_hawala__listing_thead_pass_account'); ?></label>
                                            <select class="chosen-select form-control customSelect form-custom-select hawala-passing-account" name="hawala_passing_account">
                                                <option value=""><?= _lang($__language,'received_hawala__listing_thead_pass_account'); ?></option>
                                                <?php foreach($customers as $customer){?>
                                                    <option value="<?php echo $customer['uid']; ?>"><?php echo $customer['account']." (".customer_name($customer['uid']).")"; ?></option>
                                                <?php } ?>
                                            </select>
                                        </div>
                                    </div>
                                    <table class="table table-bordered table-checkable custom-datatable-long-received-hawala mt-8">
                                        <thead>
                                            <tr class="text-center">
                                                <?php if(in_array('serial_num', $listing_columns)){?>
                                                    <th class="bg-success rec-hawala-listing-bg-thead" style="width: 60px; min-width: 60px; max-width: 60px;"><?= _lang($__language,'received_hawala__listing_thead_sr'); ?></th>
                                                <?php } ?>

                                                <?php if(in_array('date', $listing_columns)){?>
                                                    <th class="bg-success rec-hawala-listing-bg-thead" style="width: 60px; min-width: 60px; max-width: 60px;"><?= _lang($__language,'received_hawala__listing_thead_date'); ?></th>
                                                <?php } ?>

                                                <?php if(in_array('status_date', $listing_columns)){?>
                                                    <th class="bg-success rec-hawala-listing-bg-thead" style="width: 60px; min-width: 60px; max-width: 60px;"><?= _lang($__language,'received_hawala__listing_thead_pass_date'); ?></th>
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

                                                <?php if(in_array('transfer', $listing_columns)){?>
                                                    <th class="bg-success rec-hawala-listing-bg-thead" style="width: 100px; min-width: 100px; max-width: 100px;"><?= _lang($__language,'received_hawala__listing_thead_transfer'); ?></th>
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

                                                <?php if(in_array('pass_com', $listing_columns)){?>
                                                    <th class="bg-success rec-hawala-listing-bg-thead" style="width: 100px; min-width: 100px; max-width: 100px;"><?= _lang($__language,'received_hawala__listing_thead_passing_commission'); ?></th>
                                                <?php } ?>

                                                <?php if(in_array('by', $listing_columns)){?>
                                                    <th class="bg-success rec-hawala-listing-bg-thead" style="width: 100px; min-width: 100px; max-width: 100px;"><?= _lang($__language,'received_hawala__listing_thead_by'); ?></th>
                                                <?php } ?>

                                                <?php if(in_array('action', $listing_columns)){?>
                                                    <th class="no-sorting bg-success rec-hawala-listing-bg-thead" style="width: 150px; min-width: 150px; max-width: 150px;"><?= _lang($__language,'received_hawala__listing_thead_action'); ?></th>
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
                                                $pass_com_totals = [];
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
                                                    if($row['cancelled'] == 'yes')
                                                    {
                                                        $tr_class = 'bg-cancelled-row';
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

                                                    if(!array_key_exists($row['pass_commission_currency'], $pass_com_totals))
                                                    {
                                                        $pass_com_totals[$row['pass_commission_currency']] = array();
                                                    }
                                                    $pass_com_totals[$row['pass_commission_currency']][] = $row['pass_commission'];

                                                ?>
                                                <tr class="text-center <?= $tr_class; ?> received-hawala-rows">
                                                    <?php if(in_array('serial_num', $listing_columns)){?>
                                                        <td class="text-center">
                                                            <div class="checkbox-inline" style="margin-top: 8px;">
                                                            <?php if($row['status'] == 'pending'){?>
                                                                <label class="checkbox checkbox-outline checkbox-dark">
                                                                <input type="checkbox" class="approvals-entries-checkbox" data-uid="<?php echo $row['uid']; ?>" name="action_elm[]" value="<?php echo $row['uid']; ?>">
                                                                <span style="border-color: #000 !important;"></span></label>
                                                            <?php } ?>
                                                            <?= $sr_num++; ?>
                                                            </div>
                                                        </td>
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

                                                    <?php if(in_array('status_date', $listing_columns)){?>
                                                        <td>
                                                            <?php if(!empty($row['status_date'])){?>
                                                                <?= display_true_date($row['status_date']); ?>
                                                                <br>
                                                                <span class="badge badge-warning" style="padding: 0.3em 0.3em; color: #fff; font-size: 10px;">
                                                                    <?php echo date("h:i:s a",strtotime($row['sorting_date_time'])); ?>
                                                                </span> 
                                                            <?php } ?>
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
                                                        <td>
                                                            <?php if(!empty($row['nic_copy'])){?>
                                                            <a href="<?php echo url('/').'/assets/recieved_hawala/'.$row['nic_copy']; ?>" target="_blank" class="btn btn-icon btn-sm btn-bg-light btn-icon-warning btn-hover-warning"><i class="flaticon-eye"></i></a>
                                                            <a href="<?php echo url('/').'/assets/recieved_hawala/'.$row['nic_copy']; ?>" download class="btn btn-icon btn-sm btn-bg-light btn-icon-info btn-hover-info"><i class="flaticon-download"></i></a>
                                                            <?php }?>
                                                        </td>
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
                                                        <?php if($row['cancelled'] == 'no'){?>
                                                            <?php if($row['channel_type'] == 'transit'){?>
                                                                <td class="text-center rec-hawala-cncl-status-td table-action-td <?= 'td_'.$row['uid']; ?>">
                                                                    <?php if($row['status'] == 'pending'){?>
                                                                        <a href="Javascript:void(0)" style="width: 100% !important; height: 100% !important;" title="pending" data-uid="<?= $row['uid']; ?>" class="btn btn-danger btn-shadow font-weight-bold btn-sm transit-hwala-transfer-btn"><i class="flaticon-paper-plane"></i><?= _lang($__language,'channel_sent_hawala__listing_thead_status_pending'); ?></a>
                                                                    <?php }else if($row['status'] == 'transferred'){ ?>
                                                                        <span style="width: 100% !important; height: 100% !important;" class="btn btn-primary btn-shadow font-weight-bold btn-sm" title="transferred"><i class="flaticon-paper-plane"></i><?= _lang($__language,'channel_sent_hawala__listing_thead_status_transferred'); ?></span>
                                                                    <?php }else{ ?>
                                                                        <span style="width: 100% !important; height: 100% !important;" class="btn btn-success btn-shadow font-weight-bold btn-sm" title="passed"><i class="flaticon-paper-plane"></i><?= _lang($__language,'channel_sent_hawala__listing_thead_status_passed'); ?></span>
                                                                    <?php } ?>
                                                                </td>
                                                            <?php }else{ ?>
                                                                <td class="text-center rec-hawala-cncl-status-td table-action-td">
                                                                    <?php if($row['status'] == 'pending'){?>
                                                                        <a style="width: 100% !important; height: 100% !important;" href="<?php echo url('/recieved_hawala/status').'/'.$row['uid']; ?>" title="pending" class="btn btn-danger btn-shadow font-weight-bold btn-sm"><?= _lang($__language,'channel_sent_hawala__listing_thead_status_pending'); ?></a>
                                                                    <?php }else{ ?>
                                                                        <span style="width: 100% !important; height: 100% !important;" class="btn btn-success btn-shadow font-weight-bold btn-sm" title="passed"><?= _lang($__language,'channel_sent_hawala__listing_thead_status_passed'); ?></span>
                                                                    <?php } ?>
                                                                </td>
                                                            <?php } ?>
                                                        <?php }else{ ?>
                                                            <td class="rec-hawala-cncl-status-td"><span style="width: 100% !important; height: 100% !important;" class="btn btn-danger btn-shadow font-weight-bold btn-sm" title="passed"><?= _lang($__language,'channel_received_hawala__listing_filters_status_cancelled'); ?></span></td>
                                                    <?php } ?>
                                                    <?php } ?>

                                                    <?php if(in_array('transfer', $listing_columns)){?>
                                                        <td class="text-center table-action-td">
                                                            <?php if(is_central_branch_exist() == 'yes'){?>
                                                            <?php if(is_central_branch() == 'yes'){?>
                                                                <?php if($row['status'] == 'pending'){?>
                                                                    <a href="Javascript:void(0)" style="width: 100% !important; height: 100% !important;" data-uid="<?= $row['uid']; ?>" class="btn btn-info btn-shadow font-weight-bold btn-sm branch-hwala-transfer-btn cancelled-hide-elm branch-tbtn-<?= $row['uid']; ?>"><i class="flaticon-paper-plane"></i><?= _lang($__language,'channel_sent_hawala__listing_thead_status_pending'); ?></a>
                                                                <?php } ?>
                                                            <?php } ?>
                                                            <?php }else{ ?>
                                                                <?php if($row['status'] == 'pending'){?>
                                                                    <a href="Javascript:void(0)" style="width: 100% !important; height: 100% !important;" data-uid="<?= $row['uid']; ?>" class="btn btn-info btn-shadow font-weight-bold btn-sm branch-hwala-transfer-btn cancelled-hide-elm branch-tbtn-<?= $row['uid']; ?>"><i class="flaticon-paper-plane"></i><?= _lang($__language,'channel_sent_hawala__listing_thead_status_pending'); ?></a>
                                                                <?php } ?>
                                                            <?php } ?>
                                                        </td>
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

                                                    <?php if(in_array('pass_com', $listing_columns)){?>
                                                        <td class="font-manage"><?= currency_symbol($row['pass_commission_currency'])." ".number_format((float)$row['pass_commission'], 2);?></td>
                                                    <?php } ?>

                                                    <?php if(in_array('by', $listing_columns)){?>
                                                        <td class="font-manage"><?= $row['user_name'];?></td>
                                                    <?php } ?>

                                                    <?php if(in_array('action', $listing_columns)){?>
                                                        <td class="text-center table-action-td">
                                                            <?php if($row['cancelled'] == 'no'){?>
                                                            <?php if(user_access('edit_received_hawala') == true){?>
                                                            <a href="<?php echo url('/recieved_hawala/edit').'/'.$row['uid']; ?>" data-msg="<?= _lang($__language,'received_hawala__no_action_text_msg'); ?>" class="btn btn-icon btn-sm btn-bg-light btn-icon-success btn-hover-success cancelled-hide-elm <?= $action_hawala; ?>"><i class="flaticon-edit"></i></a>
                                                            <?php }} ?>
                                                            <?php if(user_access('delete_received_hawala') == true){?>
                                                            <a href="<?php echo url('/recieved_hawala/delete').'/'.$row['uid']; ?>" data-msg="<?= _lang($__language,'received_hawala__no_action_text_msg'); ?>" class="btn btn-icon btn-sm btn-bg-light btn-icon-danger btn-hover-danger delete_btn_elm <?= $action_hawala; ?>"><i class="flaticon-delete"></i></a>
                                                            <?php } ?>
                                                            <?php if($row['cancelled'] == 'no'){?>
                                                                <?php if(user_access('view_received_hawala') == true){?>
                                                                <a href="<?php echo url('/recieved_hawala/voucher').'/'.$row['uid']; ?>" class="btn btn-icon btn-sm btn-bg-light btn-icon-warning btn-hover-warning cancelled-hide-elm"><i class="flaticon-eye"></i></a>
                                                                <?php } ?>
                                                                <?php if(user_access('cancel_received_hawala') == true){?>
                                                                <a href="<?php echo url('/recieved_hawala/cancel').'/'.$row['uid']; ?>" class="btn btn-icon btn-sm btn-bg-light btn-icon-danger btn-hover-danger cancelled-hide-elm cancel_btn_elm"><i class="flaticon2-cross"></i></a>
                                                                <?php } ?>
                                                                <?php if(user_access('edit_received_hawala') == true){
                                                                    if($row['rec_hawala_type'] == 'rec_hawala_without_account' AND $row['status'] == 'passed'){
                                                                ?>
                                                                    <a href="<?php echo url('/recieved_hawala/status').'/'.$row['uid']; ?>" class="btn btn-icon btn-sm btn-bg-light btn-icon-info btn-hover-info cancelled-hide-elm"><i class="flaticon-edit"></i></a>
                                                                <?php }} ?>
                                                            <?php } ?>
                                                        </td>
                                                    <?php } ?>
                                                </tr>
                                            <?php } ?>
                                            <tr class="text-center">
                                                <?php if(in_array('serial_num', $listing_columns)){?>
                                                    <td style="color: transparent;"><span style="display: none;"><?= $sr_num+90000;?></span></td>
                                                <?php } ?>

                                                <?php if(in_array('date', $listing_columns)){?>
                                                    <td></td>
                                                <?php } ?>

                                                <?php if(in_array('status_date', $listing_columns)){?>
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

                                                <?php if(in_array('transfer', $listing_columns)){?>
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

                                                <?php if(in_array('pass_com', $listing_columns)){?>
                                                    <td class="font-manage">
                                                        
                                                            <?php 
                                                                if(!empty($pass_com_totals))
                                                                {
                                                                    foreach($pass_com_totals as $r_cr => $row){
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



<div class="modal fade" id="transit-transfer-popup" tabindex="-1" role="dialog" aria-labelledby="transit-transfer-popup" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel"><?= _lang($__language,'received_hawala__transfer_popup_title'); ?></h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <i aria-hidden="true" class="ki ki-close"></i>
                </button>
            </div>
            <div class="modal-body">
                <input type="hidden" name="hawala_uid">
                <input type="hidden" name="error_text" value="<?= _lang($__language,'received_hawala__transfer_popup_account_empty_error'); ?>">
                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label><?= _lang($__language,'received_hawala__transfer_popup_input_title'); ?> <strong class="text-danger">*</strong></label>
                            <input type="text" class="form-control" name="channel_hawala_number">
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="form-group">
                            <label><?= _lang($__language,'received_hawala__transfer_popup_input_com_title'); ?></label>
                            <input type="text" class="form-control" name="commission" placeholder="<?= _lang($__language,'received_hawala__transfer_popup_input_com_placeholder'); ?>">
                        </div>
                    </div>

                    <?php
                        $account = 'yes';
                        $data_c = std_obj_to_array(DB::table('customers')->where('branch_id',user_branch_id())->where('is_safe_equalance','no')->where(function ($query) use ($account){ $query->where('built_in','yes')->orWhere('is_commission','yes'); })->get());
                    ?>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label><?= _lang($__language,'received_hawala__transfer_popup_input_account'); ?></label>
                            <select class="chosen-select form-control customSelect" name="account" id="transfer-popup-com-account">
                                <option value=""><?= _lang($__language,'received_hawala__transfer_popup_input_account_placeholder'); ?></option>
                                <?php foreach($data_c as $customer){?>
                                    <option value="<?php echo $customer['uid']; ?>"><?php echo $customer['account']." (".customer_name($customer['uid']).")"; ?></option>
                                <?php } ?>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="row mt-4">
                    <div class="col-md-12 text-right">
                        <button type="button" class="btn btn-primary font-weight-bold received-hawala-transfer-popup-save-btn"><?= _lang($__language,'received_hawala__transfer_popup_transfer'); ?></button>
                        <button type="button" class="btn btn-danger font-weight-bold received-hawala-transfer-popup-edit-elm-btn"><?= _lang($__language,'received_hawala__transfer_popup_edit_location'); ?></button>
                    </div>
                </div>
                <div class="rec-popup-edit-row display-none">
                    <div class="row">
                        <div class="col-md-12">
                            <div id="channel_hawala_info_div" style="font-size: 15px; margin-top: 8px;"></div>
                        </div>
                    </div>
                    <?php
                        $channels = fetch_table_branch('channels');
                        $company_account = std_obj_to_array(DB::table('customers')->where('branch_id',user_branch_id())->where('built_in','yes')->where('is_safe_equalance','no')->get()->first());
                    ?>
                    <div class="row mt-6">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label><?= _lang($__language,'received_hawala__transfer_popup_change_to'); ?></label>
                                <select class="chosen-select form-control customSelect" name="channel_account">
                                    <option value=""><?= _lang($__language,'received_hawala__transfer_popup_change_to_placeholder'); ?></option>
                                    <option data-type="company" value="<?= $company_account['uid']; ?>"><?= $company_account['firstname'].' '.$company_account['lastname']; ?></option>
                                    <?php foreach($channels as $row){?>
                                        <option data-type="channel" value="<?php echo $row['account']; ?>"><?php echo $row['name']; ?></option>
                                    <?php } ?>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-6 mt-7">
                            <button type="button" class="btn btn-success font-weight-bold received-hawala-transfer-popup-edit-transfer-elm-btn"><?= _lang($__language,'received_hawala__transfer_popup_edit_btn'); ?></button>
                        </div>
                    </div>
                </div>

            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light-primary font-weight-bold" data-dismiss="modal"><?= _lang($__language,'received_hawala__transfer_popup_close'); ?></button>
            </div>
        </div>
    </div>
</div>


<div class="modal fade" id="hawala-branch-transfer-popup" tabindex="-1" role="dialog" aria-labelledby="hawala-branch-transfer-popup" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel"><?= _lang($__language,'received_hawala__transfer_popup_title'); ?></h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <i aria-hidden="true" class="ki ki-close"></i>
                </button>
            </div>
            <form id="hawala-branch-transfer-form" action="<?= url('/recieved_hawala/branch-transfer'); ?>">
                <div class="modal-body">
                    <input type="hidden" name="t_uid">
                    <div class="row">

                        <?php
                            $account = 'yes';
                            $data_c = std_obj_to_array(DB::table('customers')->where('branch_id','<>',user_branch_id())->where('is_safe_equalance','no')->where('built_in','yes')->get());
                        ?>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label><?= _lang($__language,'received_hawala__transfer_popup_input_branch'); ?></label>
                                <select class="chosen-select form-control customSelect hawala-branch-transfer-account" name="branch">
                                    <option value=""><?= _lang($__language,'received_hawala__transfer_popup_input_branch_placeholder'); ?></option>
                                    <?php foreach($data_c as $customer){?>
                                        <option value="<?php echo $customer['uid']; ?>"><?php echo $customer['account']." (".customer_name($customer['uid']).")"; ?></option>
                                    <?php } ?>
                                    <?php foreach($channels as $row):?>
                                        <option value="<?php echo $row['account']; ?>" ><?php echo $row['name']." (".$row['account_name'].")"; ?></option>
                                    <?php endforeach;?>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="form-group">
                                <label><?= _lang($__language,'received_hawala__transfer_popup_input_title'); ?> <strong class="text-danger">*</strong></label>
                                <input type="text" class="form-control hawala-branch-transfer-number" name="hawala_num">
                            </div>
                        </div>

                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-light-success font-weight-bold"><?= _lang($__language,'received_hawala__transfer_popup_save'); ?></button>
                    <button type="button" class="btn btn-light-primary font-weight-bold" data-dismiss="modal"><?= _lang($__language,'received_hawala__transfer_popup_close'); ?></button>
                </div>
            </form>
        </div>
    </div>
</div>




<!--begin::Modal-->
<div class="modal fade" id="columnsPopup" tabindex="-1" role="dialog" aria-labelledby="columnsPopup" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel"><?= _lang($__language,'received_hawala__listing_columns_filter_popup_title'); ?></h5>
                <label class="option">
                    <span class="option-control">
                        <span class="checkbox checkbox-success">
                            <input class="-st-columns-checkbox-all" type="checkbox">
                            <span></span>
                        </span>
                    </span>
                    <span class="option-label">
                        <span class="option-head">
                            <span class="option-title font-weight-bolder"><?= _lang($__language,'received_hawala__listing_columns_filter_popup_input_check_all'); ?></span>
                        </span>
                    </span>
                </label>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <i aria-hidden="true" class="ki ki-close"></i>
                </button>
            </div>
            <form id="recieved-hawala-columns-form" action="<?php echo url('/recieved_hawala/save-columns');?>">
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-3">
                            <label class="option">
                                <span class="option-control">
                                    <span class="checkbox checkbox-success">
                                        <input class="-st-columns-checkbox" type="checkbox" name="columns[]" value="serial_num" <?php if(in_array('serial_num', $listing_columns)){echo "checked";}?>>
                                        <span></span>
                                    </span>
                                </span>
                                <span class="option-label">
                                    <span class="option-head">
                                        <span class="option-title font-weight-bolder"><?= _lang($__language,'received_hawala__listing_columns_filter_popup_input_serail_num'); ?></span>
                                    </span>
                                </span>
                            </label>
                        </div>

                        <div class="col-md-3">
                            <label class="option">
                                <span class="option-control">
                                    <span class="checkbox checkbox-success">
                                        <input class="-st-columns-checkbox" type="checkbox" name="columns[]" value="date" <?php if(in_array('date', $listing_columns)){echo "checked";}?>>
                                        <span></span>
                                    </span>
                                </span>
                                <span class="option-label">
                                    <span class="option-head">
                                        <span class="option-title font-weight-bolder"><?= _lang($__language,'received_hawala__listing_columns_filter_popup_input_date'); ?></span>
                                    </span>
                                </span>
                            </label>
                        </div>

                        <div class="col-md-3">
                            <label class="option">
                                <span class="option-control">
                                    <span class="checkbox checkbox-success">
                                        <input class="-st-columns-checkbox" type="checkbox" name="columns[]" value="status_date" <?php if(in_array('status_date', $listing_columns)){echo "checked";}?>>
                                        <span></span>
                                    </span>
                                </span>
                                <span class="option-label">
                                    <span class="option-head">
                                        <span class="option-title font-weight-bolder"><?= _lang($__language,'received_hawala__listing_columns_filter_popup_input_pass_date'); ?></span>
                                    </span>
                                </span>
                            </label>
                        </div>

                        <div class="col-md-3">
                            <label class="option">
                                <span class="option-control">
                                    <span class="checkbox checkbox-success">
                                        <input class="-st-columns-checkbox" type="checkbox" name="columns[]" value="hawala_num" <?php if(in_array('hawala_num', $listing_columns)){echo "checked";}?>>
                                        <span></span>
                                    </span>
                                </span>
                                <span class="option-label">
                                    <span class="option-head">
                                        <span class="option-title font-weight-bolder"><?= _lang($__language,'received_hawala__listing_columns_filter_popup_input_hawala'); ?></span>
                                    </span>
                                </span>
                            </label>
                        </div>

                        <div class="col-md-3">
                            <label class="option">
                                <span class="option-control">
                                    <span class="checkbox checkbox-success">
                                        <input class="-st-columns-checkbox" type="checkbox" name="columns[]" value="sender" <?php if(in_array('sender', $listing_columns)){echo "checked";}?>>
                                        <span></span>
                                    </span>
                                </span>
                                <span class="option-label">
                                    <span class="option-head">
                                        <span class="option-title font-weight-bolder"><?= _lang($__language,'received_hawala__listing_columns_filter_popup_input_sender'); ?></span>
                                    </span>
                                </span>
                            </label>
                        </div>

                        <div class="col-md-3">
                            <label class="option">
                                <span class="option-control">
                                    <span class="checkbox checkbox-success">
                                        <input class="-st-columns-checkbox" type="checkbox" name="columns[]" value="receiver" <?php if(in_array('receiver', $listing_columns)){echo "checked";}?>>
                                        <span></span>
                                    </span>
                                </span>
                                <span class="option-label">
                                    <span class="option-head">
                                        <span class="option-title font-weight-bolder"><?= _lang($__language,'received_hawala__listing_columns_filter_popup_input_receiver'); ?></span>
                                    </span>
                                </span>
                            </label>
                        </div>

                        <div class="col-md-3">
                            <label class="option">
                                <span class="option-control">
                                    <span class="checkbox checkbox-success">
                                        <input class="-st-columns-checkbox" type="checkbox" name="columns[]" value="from_channel" <?php if(in_array('from_channel', $listing_columns)){echo "checked";}?>>
                                        <span></span>
                                    </span>
                                </span>
                                <span class="option-label">
                                    <span class="option-head">
                                        <span class="option-title font-weight-bolder"><?= _lang($__language,'received_hawala__listing_columns_filter_popup_input_from_channel'); ?></span>
                                    </span>
                                </span>
                            </label>
                        </div>

                        <div class="col-md-3">
                            <label class="option">
                                <span class="option-control">
                                    <span class="checkbox checkbox-success">
                                        <input class="-st-columns-checkbox" type="checkbox" name="columns[]" value="to_channel" <?php if(in_array('to_channel', $listing_columns)){echo "checked";}?>>
                                        <span></span>
                                    </span>
                                </span>
                                <span class="option-label">
                                    <span class="option-head">
                                        <span class="option-title font-weight-bolder"><?= _lang($__language,'received_hawala__listing_columns_filter_popup_input_to_channel'); ?></span>
                                    </span>
                                </span>
                            </label>
                        </div>

                        <div class="col-md-3">
                            <label class="option">
                                <span class="option-control">
                                    <span class="checkbox checkbox-success">
                                        <input class="-st-columns-checkbox" type="checkbox" name="columns[]" value="province" <?php if(in_array('province', $listing_columns)){echo "checked";}?>>
                                        <span></span>
                                    </span>
                                </span>
                                <span class="option-label">
                                    <span class="option-head">
                                        <span class="option-title font-weight-bolder"><?= _lang($__language,'received_hawala__listing_columns_filter_popup_input_province'); ?></span>
                                    </span>
                                </span>
                            </label>
                        </div>

                        <div class="col-md-3">
                            <label class="option">
                                <span class="option-control">
                                    <span class="checkbox checkbox-success">
                                        <input class="-st-columns-checkbox" type="checkbox" name="columns[]" value="amount" <?php if(in_array('amount', $listing_columns)){echo "checked";}?>>
                                        <span></span>
                                    </span>
                                </span>
                                <span class="option-label">
                                    <span class="option-head">
                                        <span class="option-title font-weight-bolder"><?= _lang($__language,'received_hawala__listing_columns_filter_popup_input_amount'); ?></span>
                                    </span>
                                </span>
                            </label>
                        </div>

                        <div class="col-md-3">
                            <label class="option">
                                <span class="option-control">
                                    <span class="checkbox checkbox-success">
                                        <input class="-st-columns-checkbox" type="checkbox" name="columns[]" value="rate" <?php if(in_array('rate', $listing_columns)){echo "checked";}?>>
                                        <span></span>
                                    </span>
                                </span>
                                <span class="option-label">
                                    <span class="option-head">
                                        <span class="option-title font-weight-bolder"><?= _lang($__language,'received_hawala__listing_columns_filter_popup_input_rate'); ?></span>
                                    </span>
                                </span>
                            </label>
                        </div>

                        <div class="col-md-3">
                            <label class="option">
                                <span class="option-control">
                                    <span class="checkbox checkbox-success">
                                        <input class="-st-columns-checkbox" type="checkbox" name="columns[]" value="ex_amount" <?php if(in_array('ex_amount', $listing_columns)){echo "checked";}?>>
                                        <span></span>
                                    </span>
                                </span>
                                <span class="option-label">
                                    <span class="option-head">
                                        <span class="option-title font-weight-bolder"><?= _lang($__language,'received_hawala__listing_columns_filter_popup_input_ex_amount'); ?></span>
                                    </span>
                                </span>
                            </label>
                        </div>

                        <div class="col-md-3">
                            <label class="option">
                                <span class="option-control">
                                    <span class="checkbox checkbox-success">
                                        <input class="-st-columns-checkbox" type="checkbox" name="columns[]" value="nic" <?php if(in_array('nic', $listing_columns)){echo "checked";}?>>
                                        <span></span>
                                    </span>
                                </span>
                                <span class="option-label">
                                    <span class="option-head">
                                        <span class="option-title font-weight-bolder"><?= _lang($__language,'received_hawala__listing_columns_filter_popup_input_nic'); ?></span>
                                    </span>
                                </span>
                            </label>
                        </div>

                        <div class="col-md-3">
                            <label class="option">
                                <span class="option-control">
                                    <span class="checkbox checkbox-success">
                                        <input class="-st-columns-checkbox" type="checkbox" name="columns[]" value="mobile" <?php if(in_array('mobile', $listing_columns)){echo "checked";}?>>
                                        <span></span>
                                    </span>
                                </span>
                                <span class="option-label">
                                    <span class="option-head">
                                        <span class="option-title font-weight-bolder"><?= _lang($__language,'received_hawala__listing_columns_filter_popup_input_mobile'); ?></span>
                                    </span>
                                </span>
                            </label>
                        </div>

                        <div class="col-md-3">
                            <label class="option">
                                <span class="option-control">
                                    <span class="checkbox checkbox-success">
                                        <input class="-st-columns-checkbox" type="checkbox" name="columns[]" value="doc" <?php if(in_array('doc', $listing_columns)){echo "checked";}?>>
                                        <span></span>
                                    </span>
                                </span>
                                <span class="option-label">
                                    <span class="option-head">
                                        <span class="option-title font-weight-bolder"><?= _lang($__language,'received_hawala__listing_columns_filter_popup_input_doc'); ?></span>
                                    </span>
                                </span>
                            </label>
                        </div>

                        <div class="col-md-3">
                            <label class="option">
                                <span class="option-control">
                                    <span class="checkbox checkbox-success">
                                        <input class="-st-columns-checkbox" type="checkbox" name="columns[]" value="s_h_num" <?php if(in_array('s_h_num', $listing_columns)){echo "checked";}?>>
                                        <span></span>
                                    </span>
                                </span>
                                <span class="option-label">
                                    <span class="option-head">
                                        <span class="option-title font-weight-bolder"><?= _lang($__language,'received_hawala__listing_columns_filter_popup_input_sent_h_num'); ?></span>
                                    </span>
                                </span>
                            </label>
                        </div>

                        <div class="col-md-3">
                            <label class="option">
                                <span class="option-control">
                                    <span class="checkbox checkbox-success">
                                        <input class="-st-columns-checkbox" type="checkbox" name="columns[]" value="status" <?php if(in_array('status', $listing_columns)){echo "checked";}?>>
                                        <span></span>
                                    </span>
                                </span>
                                <span class="option-label">
                                    <span class="option-head">
                                        <span class="option-title font-weight-bolder"><?= _lang($__language,'received_hawala__listing_columns_filter_popup_input_status'); ?></span>
                                    </span>
                                </span>
                            </label>
                        </div>

                        <div class="col-md-3">
                            <label class="option">
                                <span class="option-control">
                                    <span class="checkbox checkbox-success">
                                        <input class="-st-columns-checkbox" type="checkbox" name="columns[]" value="transfer" <?php if(in_array('transfer', $listing_columns)){echo "checked";}?>>
                                        <span></span>
                                    </span>
                                </span>
                                <span class="option-label">
                                    <span class="option-head">
                                        <span class="option-title font-weight-bolder"><?= _lang($__language,'received_hawala__listing_columns_filter_popup_input_transfer'); ?></span>
                                    </span>
                                </span>
                            </label>
                        </div>

                        <div class="col-md-3">
                            <label class="option">
                                <span class="option-control">
                                    <span class="checkbox checkbox-success">
                                        <input class="-st-columns-checkbox" type="checkbox" name="columns[]" value="account" <?php if(in_array('account', $listing_columns)){echo "checked";}?>>
                                        <span></span>
                                    </span>
                                </span>
                                <span class="option-label">
                                    <span class="option-head">
                                        <span class="option-title font-weight-bolder"><?= _lang($__language,'received_hawala__listing_columns_filter_popup_input_account'); ?></span>
                                    </span>
                                </span>
                            </label>
                        </div>

                        <div class="col-md-3">
                            <label class="option">
                                <span class="option-control">
                                    <span class="checkbox checkbox-success">
                                        <input class="-st-columns-checkbox" type="checkbox" name="columns[]" value="ch_com" <?php if(in_array('ch_com', $listing_columns)){echo "checked";}?>>
                                        <span></span>
                                    </span>
                                </span>
                                <span class="option-label">
                                    <span class="option-head">
                                        <span class="option-title font-weight-bolder"><?= _lang($__language,'received_hawala__listing_columns_filter_popup_input_channel_com'); ?></span>
                                    </span>
                                </span>
                            </label>
                        </div>

                        <div class="col-md-3">
                            <label class="option">
                                <span class="option-control">
                                    <span class="checkbox checkbox-success">
                                        <input class="-st-columns-checkbox" type="checkbox" name="columns[]" value="mo_com" <?php if(in_array('mo_com', $listing_columns)){echo "checked";}?>>
                                        <span></span>
                                    </span>
                                </span>
                                <span class="option-label">
                                    <span class="option-head">
                                        <span class="option-title font-weight-bolder"><?= _lang($__language,'received_hawala__listing_columns_filter_popup_input_main_office_com'); ?></span>
                                    </span>
                                </span>
                            </label>
                        </div>

                        <div class="col-md-3">
                            <label class="option">
                                <span class="option-control">
                                    <span class="checkbox checkbox-success">
                                        <input class="-st-columns-checkbox" type="checkbox" name="columns[]" value="pass_com" <?php if(in_array('pass_com', $listing_columns)){echo "checked";}?>>
                                        <span></span>
                                    </span>
                                </span>
                                <span class="option-label">
                                    <span class="option-head">
                                        <span class="option-title font-weight-bolder"><?= _lang($__language,'received_hawala__listing_columns_filter_popup_input_pass_com'); ?></span>
                                    </span>
                                </span>
                            </label>
                        </div>

                        <div class="col-md-3">
                            <label class="option">
                                <span class="option-control">
                                    <span class="checkbox checkbox-success">
                                        <input class="-st-columns-checkbox" type="checkbox" name="columns[]" value="by" <?php if(in_array('by', $listing_columns)){echo "checked";}?>>
                                        <span></span>
                                    </span>
                                </span>
                                <span class="option-label">
                                    <span class="option-head">
                                        <span class="option-title font-weight-bolder"><?= _lang($__language,'received_hawala__listing_columns_filter_popup_input_by'); ?></span>
                                    </span>
                                </span>
                            </label>
                        </div>

                        <div class="col-md-3">
                            <label class="option">
                                <span class="option-control">
                                    <span class="checkbox checkbox-success">
                                        <input class="-st-columns-checkbox" type="checkbox" name="columns[]" value="action" <?php if(in_array('action', $listing_columns)){echo "checked";}?>>
                                        <span></span>
                                    </span>
                                </span>
                                <span class="option-label">
                                    <span class="option-head">
                                        <span class="option-title font-weight-bolder"><?= _lang($__language,'received_hawala__listing_columns_filter_popup_input_action'); ?></span>
                                    </span>
                                </span>
                            </label>
                        </div>

                        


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