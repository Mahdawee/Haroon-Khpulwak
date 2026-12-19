<div class="content d-flex flex-column flex-column-fluid" id="kt_content">
    <div class="subheader py-2 py-lg-4 subheader-solid" id="kt_subheader">
        <div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
            <!--begin::Info-->
            <div class="d-flex align-items-center flex-wrap mr-2">
                <!--begin::Page Title-->
                <h5 class="text-dark font-weight-bold mt-2 mb-2 mr-5 fw-9"><?= _lang($__language,'account_transactions__breadcrums_main'); ?></h5>
                <!--end::Page Title-->
                <!--begin::Actions-->
                <div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-4 bg-gray-200"></div>
                <span class="font-weight-bold mr-4"><?= _lang($__language,'account_transactions__breadcrums_list'); ?></span>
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
                        <form action="<?php echo url('/transactions'); ?>">
                            <div class="row clearfix">
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label><?= _lang($__language,'account_transactions__filters_keyword'); ?></label>
                                        <input type="text" name="_search" value="<?= $_search; ?>" placeholder="<?= _lang($__language,'account_transactions__filters_keyword'); ?>" class="form-control">
                                    </div>
                                </div>
                                <div class="col-md-9">
                                    <div class="row clearfix">
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label><?= _lang($__language,'account_transactions__filters_currency'); ?></label>
                                                <select class="chosen-select form-control customSelect" name="currency">
                                                    <option value=""><?= _lang($__language,'account_transactions__filters_currency_placeholder'); ?></option>
                                                    <?php foreach($currencies as $currency):?>
                                                    <option <?php if($currency_id == $currency['uid']){ echo 'selected="selected"'; } ?> value="<?php echo $currency['uid']; ?>"><?php echo $currency['name']; ?></option>
                                                <?php endforeach;?>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label><?= _lang($__language,'account_transactions__filters_account'); ?></label>
                                                <select class="chosen-select form-control customSelect" name="account">
                                                    <option value=""><?= _lang($__language,'account_transactions__filters_account_placeholder'); ?></option>
                                                    <?php foreach($customers as $customer):?>
                                                    <option <?php if($account_id == $customer['uid']){ echo 'selected="selected"'; } ?> value="<?php echo $customer['uid']; ?>"><?php echo $customer['account']." (".customer_name($customer['uid']).")"; ?></option>
                                                <?php endforeach;?>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <?php
                                            if($calendar == 'english'){ ?>
                                                <div class="form-group">
                                                    <label><?= _lang($__language,'account_transactions__filters_from'); ?></label>
                                                    <input type="date" name="from" value="<?= $start_date; ?>" placeholder="<?= _lang($__language,'account_transactions__filters_from_placeholder'); ?>" class="form-control">
                                                </div>
                                            <?php } else{?>
                                                <div class="form-group">
                                                    <label><?= _lang($__language,'account_transactions__filters_from'); ?></label>
                                                    <input type="text" name="from" value="<?= $start_date; ?>" placeholder="<?= _lang($__language,'account_transactions__filters_from_placeholder'); ?>" class="form-control persian-date">
                                                </div>
                                            <?php } ?>
                                        </div>
                                        <div class="col-md-3">
                                            <?php
                                            if($calendar == 'english'){ ?>
                                                <div class="form-group">
                                                    <label><?= _lang($__language,'account_transactions__filters_to'); ?></label>
                                                    <input type="date" name="to" value="<?= $end_date; ?>" placeholder="<?= _lang($__language,'account_transactions__filters_to_placeholder'); ?>" class="form-control">
                                                </div>
                                            <?php } else{?>
                                                <div class="form-group">
                                                    <label><?= _lang($__language,'account_transactions__filters_to'); ?></label>
                                                    <input type="text" name="to" value="<?= $end_date; ?>" placeholder="<?= _lang($__language,'account_transactions__filters_to_placeholder'); ?>" class="form-control persian-date">
                                                </div>
                                            <?php } ?>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-1" style="margin-top: 23px;">
                                    <div class="form-group">                             
                                        <input type="submit" class="btn btn-success btn-shadow font-weight-bold filter_btn" value="<?= _lang($__language,'account_transactions__filters_search_btn'); ?>" />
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
                                <h1 style="font-weight: 900;"><?= _lang($__language,'account_transactions__listing_top_title'); ?> </h1>
                                <!-- <span class="text-muted pt-2 font-size-sm d-block">Javascript array as data source</span></h3> -->
                            </div>
                            <div class="card-toolbar">
                                <!--end::Dropdown-->
                                <!--begin::Button-->
                                <?php if(user_access('new_transactions') == true){?> 
                                    <a href="<?= url('/transactions/add'); ?>" class="btn btn-success btn-shadow font-weight-bold">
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
                                    </span><?= _lang($__language,'account_transactions__listing_add_new_button'); ?> </a>
                                    <!--end::Button-->
                                <?php } ?>
                            </div>
                        </div>
                        <div class="card-body pt-0">
                            <!--begin: Datatable-->
                            <div class="table-responsive hide-table-info">
                                <table class="table table-bordered table-checkable custom-datatable-long">
                                    <thead>
                                        <tr class="text-center">
                                            <th class="bg-success transactions-listing-bg-thead"><?= _lang($__language,'account_transactions__listing_thead_serial_number'); ?></th>
                                            <th class="bg-success transactions-listing-bg-thead"><?= _lang($__language,'account_transactions__listing_thead_date'); ?></th>
                                            <th class="no-sorting bg-success transactions-listing-bg-thead" style="min-width: 80px;"><?= _lang($__language,'account_transactions__listing_thead_transaction_number'); ?></th>
                                            <th class="no-sorting bg-success transactions-listing-bg-thead" style="min-width: 120px; max-width: 120px; width: 120px;"><?= _lang($__language,'account_transactions__listing_thead_debit_account'); ?></th>
                                            <th class="no-sorting bg-success transactions-listing-bg-thead" style="min-width: 120px; max-width: 120px; width: 120px;"><?= _lang($__language,'account_transactions__listing_thead_credit_account'); ?></th>
                                            <th class="no-sorting bg-success transactions-listing-bg-thead"><?= _lang($__language,'account_transactions__listing_thead_debit_amount'); ?></th>
                                            <th class="no-sorting bg-success transactions-listing-bg-thead"><?= _lang($__language,'account_transactions__listing_thead_credit_amount'); ?></th>
                                            <th class="no-sorting bg-success transactions-listing-bg-thead"><?= _lang($__language,'account_transactions__listing_thead_details'); ?></th>
                                            <th class="no-sorting bg-success transactions-listing-bg-thead"><?= _lang($__language,'account_transactions__listing_thead_status'); ?></th>
                                            <th class="no-sorting bg-success transactions-listing-bg-thead"><?= _lang($__language,'account_transactions__listing_thead_by'); ?></th>
                                            <th class="no-sorting bg-success transactions-listing-bg-thead" style="width: 80px; min-width: 80px; max-width: 80px;"><?= _lang($__language,'account_transactions__listing_thead_action'); ?></th>
                                        </tr>
                                    </thead>
                                    <tbody id="page-records-body">
                                        <?php if(isset($records['from'])){ $sr_num = $records['from']; }else{ $sr_num = 1; }?>
                                        <?php foreach($pageData as $row){
                                            // $color = substr(md5(microtime()), 0, 6);
                                            // $row_color = '#'.$color;
                                        ?>
                                        <tr class="text-center">
                                            <td><?= $sr_num++; ?></td>
                                            <td>
                                                <?= display_true_date($row['transaction_date']); ?>
                                                <br>
                                                <span class="badge badge-warning" style="padding: 0.3em 0.3em; color: #fff; font-size: 10px;">
                                                    <?php echo date("h:i:s a",strtotime($row['sorting_date_time'])); ?>
                                                </span> 
                                            </td>
                                            <td><?= $row['transaction_num']; ?></td>
                                            <td>
                                                <?php 
                                                    if($row['transaction_type'] == 'simple_transaction')
                                                    {
                                                        echo customer_account($row['transaction_from_account'])." (".customer_name($row['transaction_from_account']).")";
                                                    }
                                                    if($row['transaction_type'] == 'exchange_transaction')
                                                    {
                                                        echo customer_account($row['transaction_debit_account'])." (".customer_name($row['transaction_debit_account']).")";
                                                    }
                                                ?>
                                            </td>
                                            <td>
                                                <?php 
                                                    if($row['transaction_type'] == 'simple_transaction')
                                                    {
                                                        echo customer_account($row['transaction_to_account'])." (".customer_name($row['transaction_to_account']).")";
                                                    }
                                                    if($row['transaction_type'] == 'exchange_transaction')
                                                    {
                                                        echo customer_account($row['transaction_credit_account'])." (".customer_name($row['transaction_credit_account']).")";
                                                    }
                                                ?>
                                            </td>
                                            <td style="font-weight: 900; font-size: 15px; color: red !important;">
                                                <?php 
                                                    if($row['transaction_type'] == 'simple_transaction')
                                                    {
                                                        echo currency_symbol($row['transaction_currency'])." ".number_format((float)$row['transaction_amount'], 2);
                                                    }
                                                    if($row['transaction_type'] == 'exchange_transaction')
                                                    {
                                                        echo currency_symbol($row['transaction_debit_currency'])." ".number_format((float)$row['transaction_debit_amount'], 2);
                                                    }
                                                ?>
                                            </td>
                                            <td style="font-weight: 900; font-size: 15px; color: green !important;">
                                                <?php 
                                                    if($row['transaction_type'] == 'simple_transaction')
                                                    {
                                                        echo currency_symbol($row['transaction_currency'])." ".number_format((float)$row['transaction_amount'], 2);
                                                    }
                                                    if($row['transaction_type'] == 'exchange_transaction')
                                                    {
                                                        echo currency_symbol($row['transaction_credit_currency'])." ".number_format((float)$row['transaction_credit_amount'], 2);
                                                    }
                                                ?>
                                            </td>
                                            <td><?= $row['description'];?></td>
                                            <td class="text-center table-action-td">
                                                <?php if($row['status'] == 'pending'){?>
                                                    <a href="<?php echo url('/transactions/status').'/'.$row['uid']; ?>" class="btn btn-icon btn-sm btn-bg-light btn-icon-danger btn-hover-danger" title="pending"><i class="flaticon2-cross"></i></a>
                                                <?php }else{ ?>
                                                    <span style="" class="btn btn-icon btn-sm btn-bg-light btn-icon-success btn-hover-success" title="passed"><i class="flaticon2-check-mark"></i></span>
                                                <?php } ?>
                                            </td>
                                            <td><?= $row['user_name']; ?></td>
                                            <td class="text-center table-action-td">
                                                <?php if(user_access('edit_transactions') == true){?> 
                                                <a href="<?php echo url('/transactions/edit').'/'.$row['uid']; ?>" class="btn btn-icon btn-sm btn-bg-light btn-icon-success btn-hover-success"><i class="flaticon-edit"></i></a>
                                                <?php } ?>
                                                <?php if(user_access('delete_transactions') == true){?> 
                                                <a href="<?php echo url('/transactions/delete').'/'.$row['uid']; ?>" class="btn btn-icon btn-sm btn-bg-light btn-icon-danger btn-hover-danger delete_btn_elm"><i class="flaticon-delete"></i></a>
                                                <?php } ?>
                                                <?php if(user_access('view_transactions') == true){?> 
                                                <a href="<?php echo url('/transactions/voucher').'/'.$row['uid']; ?>" class="btn btn-icon btn-sm btn-bg-light btn-icon-warning btn-hover-warning"><i class="flaticon-eye"></i></a>
                                                <?php } ?>
                                            </td>
                                        </tr>
                                    <?php } ?>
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