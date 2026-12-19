    <style type="text/css">
        label{margin-bottom: 2px !important; font-weight: 900 !important; font-size: 14px !important; color: black !important;}
        .form-group{margin-bottom: 2px !important;}
    </style>

<!-- begin::Content--> 
<div class="content d-flex flex-column flex-column-fluid" id="kt_content">
    <div class="subheader py-2 py-lg-4 subheader-solid" id="kt_subheader">
        <div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
            <!--begin::Info-->
            <div class="d-flex align-items-center flex-wrap mr-2">
                <!--begin::Page Title-->
                <h5 class="text-dark font-weight-bold mt-2 mb-2 mr-5 fw-9"><?= _lang($__language,'exchange__breadcrums_main'); ?></h5>
                <!--end::Page Title-->
                <!--begin::Actions-->
                <div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-4 bg-gray-200"></div>
                <span class="font-weight-bold mr-4"><?= _lang($__language,'exchange__breadcrums_list'); ?></span>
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
                        <form action="<?php echo url('/exchange');?>">
                            <div class="row clearfix">
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label><?= _lang($__language,'exchange__filters_keyword'); ?></label>
                                        <input type="text" name="_search" value="<?= $_search; ?>" placeholder="<?= _lang($__language,'exchange__filters_keyword'); ?>" class="form-control">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label><?= _lang($__language,'exchange__filters_purchase_currency'); ?></label>
                                        <select class="chosen-select form-control customSelect" data-live-search="true" name="purchase_currency">
                                            <option value=""><?= _lang($__language,'exchange__filters_purchase_currency_placeholder'); ?></option>
                                            <?php foreach($currencies as $currency):?>
                                            <option <?php if($purchase_currency == $currency['uid']){echo "selected='selected'";}?> value="<?php echo $currency['uid']; ?>"><?php echo $currency['name']; ?></option>
                                        <?php endforeach;?>
                                        </select>
                                    </div>
                                </div>

                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label><?= _lang($__language,'exchange__filters_sale_currency'); ?></label>
                                        <select class="chosen-select form-control customSelect" data-live-search="true" name="sale_currency">
                                            <option value=""><?= _lang($__language,'exchange__filters_sale_currency_placeholder'); ?></option>
                                            <?php foreach($currencies as $currency):?>
                                            <option <?php if($sale_currency == $currency['uid']){echo "selected='selected'";}?> value="<?php echo $currency['uid']; ?>"><?php echo $currency['name']; ?></option>
                                        <?php endforeach;?>
                                        </select>
                                    </div>
                                </div>

                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label><?= _lang($__language,'exchange__filters_purchase_account'); ?></label>
                                        <select class="chosen-select form-control customSelect" data-live-search="true" name="purchase_account">
                                            <option value=""><?= _lang($__language,'exchange__filters_purchase_account_placeholder'); ?></option>
                                            <?php foreach($customers as $row):?>
                                            <option <?php if($purchase_account == $row['uid']){echo "selected='selected'";}?> value="<?php echo $row['uid']; ?>"><?php echo $row['account']." (".customer_name($row['uid']).")"; ?></option>
                                        <?php endforeach;?>
                                        </select>
                                    </div>
                                </div>

                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label><?= _lang($__language,'exchange__filters_sale_account'); ?></label>
                                        <select class="chosen-select form-control customSelect" data-live-search="true" name="sale_account">
                                            <option value=""><?= _lang($__language,'exchange__filters_sale_account_placeholder'); ?></option>
                                            <?php foreach($customers as $row):?>
                                            <option <?php if($sale_account == $row['uid']){echo "selected='selected'";}?> value="<?php echo $row['uid']; ?>"><?php echo $row['account']." (".customer_name($row['uid']).")"; ?></option>
                                        <?php endforeach;?>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label><?= _lang($__language,'exchange__filters_type'); ?></label>
                                        <select class="chosen-select form-control customSelect" data-live-search="true" name="type">
                                            <option value=""><?= _lang($__language,'exchange__filters_type_placeholder'); ?></option>
                                            <option <?php if($type == 'sale'){echo "selected='selected'";}?> value="sale"><?= _lang($__language,'exchange__filters_type_sale'); ?></option>
                                            <option <?php if($type == 'purchase'){echo "selected='selected'";}?> value="purchase"><?= _lang($__language,'exchange__filters_type_purchase'); ?></option>
                                        </select>
                                    </div>
                                </div>

                                <div class="col-md-3">
                                    <?php
                                    if($calendar == 'english'){ ?>
                                        <div class="form-group">
                                            <label><?= _lang($__language,'exchange__filters_from'); ?></label>
                                            <input type="date" name="from" value="<?= $start_date; ?>" placeholder="<?= _lang($__language,'exchange__filters_from_placeholder'); ?>" class="form-control">
                                        </div>
                                    <?php } else{?>
                                        <div class="form-group">
                                            <label><?= _lang($__language,'exchange__filters_from'); ?></label>
                                            <input type="text" name="from" value="<?= $start_date; ?>" placeholder="<?= _lang($__language,'exchange__filters_from_placeholder'); ?>" class="form-control persian-date">
                                        </div>
                                    <?php } ?>
                                </div>
                                <div class="col-md-3">
                                    <?php
                                    if($calendar == 'english'){ ?>
                                        <div class="form-group">
                                            <label><?= _lang($__language,'exchange__filters_to'); ?></label>
                                            <input type="date" name="to" value="<?= $end_date; ?>" placeholder="<?= _lang($__language,'exchange__filters_to_placeholder'); ?>" class="form-control">
                                        </div>
                                    <?php } else{?>
                                        <div class="form-group">
                                            <label><?= _lang($__language,'exchange__filters_to'); ?></label>
                                            <input type="text" name="to" value="<?= $end_date; ?>" placeholder="<?= _lang($__language,'exchange__filters_to_placeholder'); ?>" class="form-control persian-date">
                                        </div>
                                    <?php } ?>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">                             
                                        <input type="submit" style="width: 100%; margin-top: 22px;" class="btn btn-success btn-shadow font-weight-bold filter_btn" value="<?= _lang($__language,'exchange__filters_search_btn'); ?>" />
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
                        <div class="card-header flex-wrap border-0 pt-6 pb-0">
                            <div class="card-title">
                                <h2 style="font-weight: 900;"><?= _lang($__language,'exchange__listing_top_title'); ?> </h2>
                                <!-- <span class="text-muted pt-2 font-size-sm d-block">Javascript array as data source</span></h3> -->
                            </div>
                            <div class="card-toolbar">
                                <!--end::Dropdown-->
                                <!--begin::Button-->
                                <?php if(user_access('new_exchanges') == true){?>
                                    <a href="javascript:void(0);" class="btn btn-success btn-shadow font-weight-bold" id="exchange-popup-btn">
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
                                    </span><?= _lang($__language,'exchange__listing_add_new_button'); ?> </a>
                                <?php } ?>
                                <!--end::Button-->
                            </div>
                        </div>
                        <div class="card-body mt-0">
                            <!--begin: Datatable-->
                            <div class="table-responsive hide-table-info">
                                
                                <table class="table table-bordered table-checkable custom-datatable-long">
                                    <thead>
                                        <tr class="text-center">
                                            <th class="no-sorting bg-primary exchange-listing-bg-thead"><?= _lang($__language,'exchange__listing_thead_serial_number'); ?></th>
                                            <th class="no-sorting bg-primary exchange-listing-bg-thead"><?= _lang($__language,'exchange__listing_thead_date'); ?></th>
                                            <th class="no-sorting bg-primary exchange-listing-bg-thead"><?= _lang($__language,'exchange__listing_thead_type'); ?></th>
                                            <th class="no-sorting bg-primary exchange-listing-bg-thead"><?= _lang($__language,'exchange__listing_thead_rate'); ?></th>
                                            <th class="no-sorting bg-primary exchange-listing-bg-thead"><?= _lang($__language,'exchange__listing_thead_purchase_account'); ?></th>
                                            <th class="no-sorting bg-primary exchange-listing-bg-thead"><?= _lang($__language,'exchange__listing_thead_purchase_amount'); ?></th>
                                            <th class="no-sorting bg-primary exchange-listing-bg-thead"><?= _lang($__language,'exchange__listing_thead_sale_account'); ?></th>
                                            <th class="no-sorting bg-primary exchange-listing-bg-thead"><?= _lang($__language,'exchange__listing_thead_sale_amount'); ?></th>
                                            <th class="no-sorting bg-primary exchange-listing-bg-thead"><?= _lang($__language,'exchange__listing_thead_default_rate'); ?></th>
                                            <th class="no-sorting bg-primary exchange-listing-bg-thead"><?= _lang($__language,'exchange__listing_thead_profit_loss'); ?></th>
                                            <th class="no-sorting bg-primary exchange-listing-bg-thead"><?= _lang($__language,'exchange__listing_thead_document'); ?></th>
                                            <th class="no-sorting bg-primary exchange-listing-bg-thead"><?= _lang($__language,'exchange__listing_thead_details'); ?></th>
                                            <th class="no-sorting bg-primary exchange-listing-bg-thead"><?= _lang($__language,'exchange__listing_thead_by'); ?></th>
                                            <th class="no-sorting bg-primary exchange-listing-bg-thead" style="width: 80px; min-width: 80px; max-width: 80px;"><?= _lang($__language,'exchange__listing_thead_action'); ?> </th>
                                        </tr>
                                    </thead>
                                    <tbody id="page-records-body">
                                        <?php if(isset($records['from'])){ $sr_num = $records['from']; }else{ $sr_num = 1; }?>
                                        <?php 
                                            $purchase_currency_totals = [];
                                            $sale_currency_totals = [];
                                            $profit_currency_totals = [];
                                            $loss_currency_totals = [];
                                            foreach($pageData as $row){
                                                $purchase_amount_limit = currency_max_limit($row['purchase_currency'],$row['purchase_amount']);
                                                $sale_amount_limit = currency_max_limit($row['sale_currency'],$row['sale_amount']);
                                                if($user_list_type == 'white_list'){
                                                if($purchase_amount_limit == true && $sale_amount_limit == true){

                                                    if(!empty($row['purchase_currency']))
                                                    {
                                                        if(!array_key_exists($row['purchase_currency'], $purchase_currency_totals))
                                                        {
                                                            $purchase_currency_totals[$row['purchase_currency']] = array();
                                                        }
                                                        $purchase_currency_totals[$row['purchase_currency']][] = $row['purchase_amount'];
                                                    }

                                                    if(!empty($row['sale_currency']))
                                                    {
                                                        if(!array_key_exists($row['sale_currency'], $sale_currency_totals))
                                                        {
                                                            $sale_currency_totals[$row['sale_currency']] = array();
                                                        }
                                                        $sale_currency_totals[$row['sale_currency']][] = $row['sale_amount'];
                                                    }
                                                    if(!empty($row['sale_currency']))
                                                    {
                                                        if(!array_key_exists($row['sale_currency'], $profit_currency_totals))
                                                        {
                                                            $profit_currency_totals[$row['sale_currency']] = array();
                                                        }

                                                        if($row['profit_status'] == 'profit')
                                                        {
                                                            $profit_currency_totals[$row['sale_currency']][] = $row['profit_loss'];
                                                        }
                                                    }

                                                    if(!empty($row['sale_currency']))
                                                    {
                                                        if(!array_key_exists($row['sale_currency'], $loss_currency_totals))
                                                        {
                                                            $loss_currency_totals[$row['sale_currency']] = array();
                                                        }

                                                        if($row['profit_status'] == 'loss')
                                                        {
                                                            $loss_currency_totals[$row['sale_currency']][] = $row['profit_loss'];
                                                        }
                                                    }
                                        ?>
                                        <tr class="text-center">
                                            <td><?= $sr_num++; ?></td>
                                            <td>
                                                <?php echo display_true_date($row['created_at']); ?>
                                                <br>
                                                <span class="badge badge-warning" style="padding: 0.3em 0.3em; color: #fff; font-size: 10px;">
                                                    <?php echo date("h:i:s a",strtotime($row['sorting_date_time'])); ?>
                                                </span> 
                                            </td>
                                            <td><?php if($row['exchange_type'] == 'cash_exchange'){echo  _lang($__language,'exchange__listing_thead_type_cash');}else{echo  _lang($__language,'exchange__listing_thead_type_account');} ?></td>
                                            <td class="font-manage"><?= $row['rate']; ?></td>
                                            <td>
                                                <?php
                                                    if($row['exchange_type'] == 'cash_exchange')
                                                    {
                                                        if($row['is_journal'] == 'yes')
                                                        {
                                                            echo customer_account($row['journal_account'])." (".customer_name($row['journal_account']).")";
                                                        }
                                                        else
                                                        {
                                                            echo customer_account($branch_company_account)." (".customer_name($branch_company_account).")";
                                                        }
                                                    }
                                                    else
                                                    {
                                                        echo customer_account($row['purchase_account'])." (".customer_name($row['purchase_account']).")";
                                                    }
                                                ?>
                                                </td>
                                            <td class="font-manage"><?= currency_symbol($row['purchase_currency'])." ".number_format((float)$row['purchase_amount'], 2);?></td>
                                            <td>
                                                <?php
                                                    if($row['exchange_type'] == 'cash_exchange')
                                                    {
                                                        echo _lang($__language,'exchange__listing_thead_type_cash');
                                                    }
                                                    else
                                                    {
                                                        echo customer_account($row['sale_account'])." (".customer_name($row['sale_account']).")";
                                                    }
                                                ?>
                                            </td>
                                            <td class="font-manage"><?= currency_symbol($row['sale_currency'])." ".number_format((float)$row['sale_amount'], 2);?></td>
                                            <td><?= $row['rate_field_default']; ?></td>
                                            <?php
                                                if($row['profit_status'] == 'profit')
                                                {
                                                    $color_text = 'green !important;';
                                                }
                                                else if($row['profit_status'] == 'loss')
                                                {
                                                    $color_text = 'red !important;';
                                                }
                                                else
                                                {
                                                    $color_text = '#0000b4 !important;';
                                                }
                                            ?>
                                            <td style="color: <?= $color_text; ?>"><?= currency_symbol($row['sale_currency'])." ".number_format((float)$row['profit_loss'], 2); ?></td>
                                            
                                            <td class="table-action-td">
                                                <?php if(!empty($row['exchange_doc'])){?>
                                                <a href="<?php echo url('/').'/assets/exchange/'.$row['exchange_doc']; ?>" target="_blank" class="btn btn-icon btn-sm btn-bg-light btn-icon-warning btn-hover-warning"><i class="flaticon-eye"></i></a>
                                                <a href="<?php echo url('/').'/assets/exchange/'.$row['exchange_doc']; ?>" download class="btn btn-icon btn-sm btn-bg-light btn-icon-info btn-hover-info"><i class="flaticon-download"></i></a>
                                                <?php }else{?>
                                                    <span style="width: auto !important; margin-top: 4px; padding: 4px; color: #fff;" class="badge badge-warning"><?= _lang($__language,'exchange__listing_thead_document_missing'); ?></span>
                                                <?php } ?>
                                            </td>
                                            <td><?= $row['description'];?></td>
                                            <td><?= $row['user_name']; ?></td>
                                            <td class="text-center table-action-td">
                                                <?php if($row['is_journal'] == 'no' AND $row['is_sent_hawala'] == 'no' AND $row['is_rec_hawala'] == 'no'){?>
                                                <?php if(user_access('edit_exchanges') == true){?>
                                                    <a href="<?= url('/exchange/edit').'/'.$row['uid']; ?>" class="btn btn-icon btn-sm btn-bg-light btn-icon-success btn-hover-success"><i class="flaticon2-pen"></i></a>
                                                <?php } ?>
                                                <?php if(user_access('delete_exchanges') == true){?> 
                                                    <a href="<?= url('/exchange/delete').'/'.$row['uid']; ?>" class="btn btn-icon btn-sm btn-bg-light btn-icon-danger btn-hover-danger delete_btn_elm"><i class="flaticon-delete"></i></a>
                                                <?php } ?>
                                                <?php } ?>
                                                <?php if(user_access('view_exchanges') == true){?> 
                                                    <a href="<?= url('/exchange/voucher').'/'.$row['uid']; ?>" class="btn btn-icon btn-sm btn-bg-light btn-icon-warning btn-hover-warning"><i class="flaticon-eye"></i></a>
                                                <?php } ?>
                                            </td>
                                        </tr>
                                    <?php }else if(!empty($row['exchange_doc'])){

                                        if(!empty($row['purchase_currency']))
                                        {
                                            if(!array_key_exists($row['purchase_currency'], $purchase_currency_totals))
                                            {
                                                $purchase_currency_totals[$row['purchase_currency']] = array();
                                            }
                                            $purchase_currency_totals[$row['purchase_currency']][] = $row['purchase_amount'];
                                        }

                                        if(!empty($row['sale_currency']))
                                        {
                                            if(!array_key_exists($row['sale_currency'], $sale_currency_totals))
                                            {
                                                $sale_currency_totals[$row['sale_currency']] = array();
                                            }
                                            $sale_currency_totals[$row['sale_currency']][] = $row['sale_amount'];
                                        }
                                        if(!empty($row['sale_currency']))
                                        {
                                            if(!array_key_exists($row['sale_currency'], $profit_currency_totals))
                                            {
                                                $profit_currency_totals[$row['sale_currency']] = array();
                                            }

                                            if($row['profit_status'] == 'profit')
                                            {
                                                $profit_currency_totals[$row['sale_currency']][] = $row['profit_loss'];
                                            }
                                        }

                                        if(!empty($row['sale_currency']))
                                        {
                                            if(!array_key_exists($row['sale_currency'], $loss_currency_totals))
                                            {
                                                $loss_currency_totals[$row['sale_currency']] = array();
                                            }

                                            if($row['profit_status'] == 'loss')
                                            {
                                                $loss_currency_totals[$row['sale_currency']][] = $row['profit_loss'];
                                            }
                                        }
                                        ?>
                                        <tr class="text-center">
                                            <td><?= $sr_num++; ?></td>
                                            <td>
                                                <?php echo display_true_date($row['created_at']); ?>
                                                <br>
                                                <span class="badge badge-warning" style="padding: 0.3em 0.3em; color: #fff; font-size: 10px;">
                                                    <?php echo date("h:i:s a",strtotime($row['sorting_date_time'])); ?>
                                                </span> 
                                            </td>
                                            <td><?php if($row['exchange_type'] == 'cash_exchange'){echo "Cash";}else{echo "Account";} ?></td>
                                            <td><?= $row['rate']; ?></td>
                                            <td>
                                                <?php
                                                    if($row['exchange_type'] == 'cash_exchange')
                                                    {
                                                        if($row['is_journal'] == 'yes')
                                                        {
                                                            echo customer_account($row['journal_account'])." (".customer_name($row['journal_account']).")";
                                                        }
                                                        else
                                                        {
                                                            echo customer_account($branch_company_account)." (".customer_name($branch_company_account).")";
                                                        }
                                                    }
                                                    else
                                                    {
                                                        echo customer_account($row['purchase_account'])." (".customer_name($row['purchase_account']).")";
                                                    }
                                                ?>
                                                </td>
                                            <td class="font-manage"><?= currency_symbol($row['purchase_currency'])." ".number_format((float)$row['purchase_amount'], 2);?></td>
                                            <td>
                                                <?php
                                                    if($row['exchange_type'] == 'cash_exchange')
                                                    {
                                                        echo "Cash";
                                                    }
                                                    else
                                                    {
                                                        echo customer_account($row['sale_account'])." (".customer_name($row['sale_account']).")";
                                                    }
                                                ?>
                                            </td>
                                            <td class="font-manage"><?= currency_symbol($row['sale_currency'])." ".number_format((float)$row['sale_amount'], 2);?></td>
                                            <td><?= $row['rate_field_default']; ?></td>
                                            <?php
                                                if($row['profit_status'] == 'profit')
                                                {
                                                    $color_text = 'green !important;';
                                                }
                                                else if($row['profit_status'] == 'loss')
                                                {
                                                    $color_text = 'red !important;';
                                                }
                                                else
                                                {
                                                    $color_text = '#0000b4 !important;';
                                                }
                                            ?>
                                            <td style="color: <?= $color_text; ?>"><?= currency_symbol($row['sale_currency'])." ".number_format((float)$row['profit_loss'], 2); ?></td>
                                            
                                            <td class="table-action-td">
                                                <?php if(!empty($row['exchange_doc'])){?>
                                                <a href="<?php echo url('/').'/assets/exchange/'.$row['exchange_doc']; ?>" target="_blank" class="btn btn-icon btn-sm btn-bg-light btn-icon-warning btn-hover-warning"><i class="flaticon-eye"></i></a>
                                                <a href="<?php echo url('/').'/assets/exchange/'.$row['exchange_doc']; ?>" download class="btn btn-icon btn-sm btn-bg-light btn-icon-info btn-hover-info"><i class="flaticon-download"></i></a>
                                                <?php }else{?>
                                                    <span style="width: auto !important; margin-top: 4px; padding: 4px; color: #fff;" class="badge badge-warning"><?= _lang($__language,'exchange__listing_thead_document_missing'); ?></span>
                                                <?php } ?>
                                            </td>
                                            <td><?= $row['description'];?></td>
                                            <td><?= $row['user_name']; ?></td>
                                            <td class="text-center table-action-td">
                                                <?php if($row['is_journal'] == 'no' AND $row['is_sent_hawala'] == 'no' AND $row['is_rec_hawala'] == 'no'){?>
                                                <?php if(user_access('edit_exchanges') == true){?>
                                                    <a href="<?= url('/exchange/edit').'/'.$row['uid']; ?>" class="btn btn-icon btn-sm btn-bg-light btn-icon-success btn-hover-success "><i class="flaticon2-pen"></i></a>
                                                <?php } ?>
                                                <?php if(user_access('delete_exchanges') == true){?> 
                                                    <a href="<?= url('/exchange/delete').'/'.$row['uid']; ?>" class="btn btn-icon btn-sm btn-bg-light btn-icon-danger btn-hover-danger  delete_btn_elm"><i class="flaticon-delete"></i></a>
                                                <?php } ?>
                                                <?php } ?>
                                                <?php if(user_access('view_exchanges') == true){?> 
                                                    <a href="<?= url('/exchange/voucher').'/'.$row['uid']; ?>" class="btn btn-icon btn-sm btn-bg-light btn-icon-warning btn-hover-warning "><i class="flaticon-eye"></i></a>
                                                <?php } ?>
                                            </td>
                                        </tr>
                                    <?php }}else{
                                        if(!empty($row['purchase_currency']))
                                        {
                                            if(!array_key_exists($row['purchase_currency'], $purchase_currency_totals))
                                            {
                                                $purchase_currency_totals[$row['purchase_currency']] = array();
                                            }
                                            $purchase_currency_totals[$row['purchase_currency']][] = $row['purchase_amount'];
                                        }

                                        if(!empty($row['sale_currency']))
                                        {
                                            if(!array_key_exists($row['sale_currency'], $sale_currency_totals))
                                            {
                                                $sale_currency_totals[$row['sale_currency']] = array();
                                            }
                                            $sale_currency_totals[$row['sale_currency']][] = $row['sale_amount'];
                                        }

                                        if(!empty($row['sale_currency']))
                                        {
                                            if(!array_key_exists($row['sale_currency'], $profit_currency_totals))
                                            {
                                                $profit_currency_totals[$row['sale_currency']] = array();
                                            }

                                            if($row['profit_status'] == 'profit')
                                            {
                                                $profit_currency_totals[$row['sale_currency']][] = $row['profit_loss'];
                                            }
                                        }

                                        if(!empty($row['sale_currency']))
                                        {
                                            if(!array_key_exists($row['sale_currency'], $loss_currency_totals))
                                            {
                                                $loss_currency_totals[$row['sale_currency']] = array();
                                            }

                                            if($row['profit_status'] == 'loss')
                                            {
                                                $loss_currency_totals[$row['sale_currency']][] = $row['profit_loss'];
                                            }
                                        }

                                        ?>
                                        <tr class="text-center">
                                            <td><?= $sr_num++; ?></td>
                                            <td>
                                                <?php echo display_true_date($row['created_at']); ?>
                                                <br>
                                                <span class="badge badge-warning" style="padding: 0.3em 0.3em; color: #fff; font-size: 10px;">
                                                    <?php echo date("h:i:s a",strtotime($row['sorting_date_time'])); ?>
                                                </span> 
                                            </td>
                                            <td><?php if($row['exchange_type'] == 'cash_exchange'){echo "Cash";}else{echo "Account";} ?></td>
                                            <td><?= $row['rate']; ?></td>
                                            <td>
                                                <?php
                                                    if($row['exchange_type'] == 'cash_exchange')
                                                    {
                                                        if($row['is_journal'] == 'yes')
                                                        {
                                                            echo customer_account($row['journal_account'])." (".customer_name($row['journal_account']).")";
                                                        }
                                                        else
                                                        {
                                                            echo customer_account($branch_company_account)." (".customer_name($branch_company_account).")";
                                                        }
                                                    }
                                                    else
                                                    {
                                                        echo customer_account($row['purchase_account'])." (".customer_name($row['purchase_account']).")";
                                                    }
                                                ?>
                                                </td>
                                            <td class="font-manage"><?= currency_symbol($row['purchase_currency'])." ".number_format((float)$row['purchase_amount'], 2);?></td>
                                            <td>
                                                <?php
                                                    if($row['exchange_type'] == 'cash_exchange')
                                                    {
                                                        echo "Cash";
                                                    }
                                                    else
                                                    {
                                                        echo customer_account($row['sale_account'])." (".customer_name($row['sale_account']).")";
                                                    }
                                                ?>
                                            </td>
                                            <td class="font-manage"><?= currency_symbol($row['sale_currency'])." ".number_format((float)$row['sale_amount'], 2);?></td>
                                            <td><?= $row['rate_field_default']; ?></td>
                                            <?php
                                                if($row['profit_status'] == 'profit')
                                                {
                                                    $color_text = 'green !important;';
                                                }
                                                else if($row['profit_status'] == 'loss')
                                                {
                                                    $color_text = 'red !important;';
                                                }
                                                else
                                                {
                                                    $color_text = '#0000b4 !important;';
                                                }
                                            ?>
                                            <td style="color: <?= $color_text; ?>"><?= currency_symbol($row['sale_currency'])." ".number_format((float)$row['profit_loss'], 2); ?></td>
                                            
                                            <td class="table-action-td">
                                                <?php if(!empty($row['exchange_doc'])){?>
                                                <a href="<?php echo url('/').'/assets/exchange/'.$row['exchange_doc']; ?>" target="_blank" class="btn btn-icon btn-sm btn-bg-light btn-icon-warning btn-hover-warning "><i class="flaticon-eye"></i></a>
                                                <a href="<?php echo url('/').'/assets/exchange/'.$row['exchange_doc']; ?>" download class="btn btn-icon btn-sm btn-bg-light btn-icon-info btn-hover-info "><i class="flaticon-download"></i></a>
                                                <?php }else{?>
                                                    <span style="width: auto !important; margin-top: 4px; padding: 4px; color: #fff;" class="badge badge-warning"><?= _lang($__language,'exchange__listing_thead_document_missing'); ?></span>
                                                <?php } ?>
                                            </td>
                                            <td><?= $row['description'];?></td>
                                            <td><?= $row['user_name']; ?></td>
                                            <td class="text-center table-action-td">
                                                <?php if($row['is_journal'] == 'no' AND $row['is_sent_hawala'] == 'no' AND $row['is_rec_hawala'] == 'no'){?>
                                                <?php if(user_access('edit_exchanges') == true){?>
                                                    <a href="<?= url('/exchange/edit').'/'.$row['uid']; ?>" class="btn btn-icon btn-sm btn-bg-light btn-icon-success btn-hover-success "><i class="flaticon2-pen"></i></a>
                                                <?php } ?>
                                                <?php if(user_access('delete_exchanges') == true){?> 
                                                    <a href="<?= url('/exchange/delete').'/'.$row['uid']; ?>" class="btn btn-icon btn-sm btn-bg-light btn-icon-danger btn-hover-danger  delete_btn_elm"><i class="flaticon-delete"></i></a>
                                                <?php } ?>
                                                <?php } ?>
                                                <?php if(user_access('view_exchanges') == true){?> 
                                                    <a href="<?= url('/exchange/voucher').'/'.$row['uid']; ?>" class="btn btn-icon btn-sm btn-bg-light btn-icon-warning btn-hover-warning "><i class="flaticon-eye"></i></a>
                                                <?php } ?>
                                            </td>
                                        </tr>
                                    <?php }} ?>
                                    <tr class="text-center">
                                        <td><span><?php echo $sr_num;?></span></td>
                                        <td class="font-manage"><?= _lang($__language,'exchange__listing_thead_total'); ?></td>
                                        <td></td>
                                        <td class="font-manage">
                                            
                                        </td>
                                        <td></td>
                                        <td class="font-manage">
                                            <?php 
                                                if(!empty($purchase_currency_totals))
                                                {
                                                    foreach($purchase_currency_totals as $r_cr => $row){
                                                        echo currency_symbol($r_cr).' '.amount_number_format(array_sum($row)).'<br>';
                                                    }
                                                }
                                            ?>
                                        </td>
                                        <td></td>
                                        <td class="font-manage">
                                            <?php 
                                                if(!empty($sale_currency_totals))
                                                {
                                                    foreach($sale_currency_totals as $r_cr => $row){
                                                        echo currency_symbol($r_cr).' '.amount_number_format(array_sum($row)).'<br>';
                                                    }
                                                }
                                            ?>
                                        </td>
                                        <td></td>
                                        <td class="font-manage">
                                            <?php 
                                                if(!empty($profit_currency_totals))
                                                {
                                                    $profits = 0;
                                                    foreach($profit_currency_totals as $r_cr => $row){
                                                        $profits = array_sum($row);
                                                        $loss = isset($loss_currency_totals[$r_cr]) ? array_sum($loss_currency_totals[$r_cr]) : 0;
                                                        $profit_loss = $profits - $loss;
                                                        echo currency_symbol($r_cr).' '.amount_number_format($profit_loss).'<br>';
                                                    }
                                                }
                                            ?>
                                        </td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                    </tr>
                                    </tbody>
                                </table>
                            </div>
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
<!--end::Content -->
