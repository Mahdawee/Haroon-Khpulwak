<?php if(isset($live_search_data) AND $live_search_data == 'yes'){ ?>
<?php if(isset($records['from'])){ $sr_num = $records['from']; }else{ $sr_num = 1; }?>

            <?php 
            $pending_class = '';
            $sr_num = 1;
            $total_usd = array();
            $total_toman = array();
            $total_com = array();
            
            foreach($pageData as $row):
                if($row['status'] == 'pending'){$pending_class = 'toman-pending';}
                if($row['status'] == 'passed' AND $row['usd_status'] == 'pending'){$pending_class = 'usd-pending';}
                if($row['safe_status'] == 'pending'){$safe_class = 'safe-pending';}else{$safe_class = 'safe-passed';}
            ?>
            <tr class="sales-table-tr-row-<?= $pending_class; ?>">
                <td><?= $sr_num++; ?></td>
                <td>
                    <?= display_true_date($row['sale_date']); ?>
                    <br>
                    <span class="badge badge-warning" style="padding: 0.3em 0.3em; color: #fff; font-size: 10px;">
                        <?php echo date("h:i:s a",strtotime($row['sorting_date_time'])); ?>
                    </span> 
                </td>
                <td><?= ucfirst(agent_name($row['agent'])); ?></td>
                <td><?= customer_account($row['customer'])." (".customer_name($row['customer']).")";; ?></td>
                <td><?= $row['sold_to']; ?></td>
                <td><?= $row['account']; ?></td>
                <td><?= number_format((float)$row['amount_toman'], 0); $total_toman[] = $row['amount_toman']; ?></td>
                <td><?= number_format((float)$row['rate'], 0); ?></td>
                <td><?= "$ ".number_format((float)$row['amount_usd'], 0); $total_usd[] = $row['amount_usd']; ?></td>
                <td><?= number_format((float)$row['toman_com'], 0); ?></td>
                <td><?= "$ ".number_format((float)$row['usd_com'], 0); $total_com[] = $row['usd_com']; ?></td>
                <td class="text-center table-action-td tmn-status-change-elm">
                    <?php if($row['status'] == 'pending'){?>
                        <a href="javascript:void(0);" data-uid="<?= $row['uid']; ?>" data-customer="<?= $row['customer']; ?>" class="btn btn-icon btn-danger btn-circle btn-sm sales-tmn-status-passed" title="pending"><i class="flaticon-cancel"></i></a>
                    <?php }else{ ?>
                        <span class="btn btn-icon btn-success btn-circle btn-sm" title="passed"><i class="flaticon2-check-mark"></i></span>
                    <?php } ?>
                </td>
                <td class="text-center table-action-td usd-status-change-elm">
                    <?php if($row['status'] == 'pending'){?>
                        <a href="javascript:void(0)" class="btn btn-icon btn-warning btn-circle btn-sm" title="unknown"><i style="font-size: 17px !important; position: relative;top: 1px;" class="flaticon-questions-circular-button"></i></a>
                    <?php }else{ if($row['usd_status'] == 'pending'){ $customer_name = customer_account($row['customer'])." (".customer_name($row['customer']).")"; ?>
                        <a href="javascript:void(0)" data-uid="<?= $row['uid']; ?>" data-customer="<?= $row['customer']; ?>" class="btn btn-icon btn-danger btn-circle btn-sm sales-usd-status-passed" title="pending"><i class="flaticon-cancel"></i></a>
                    <?php }else{ ?>
                        <span class="btn btn-icon btn-success btn-circle btn-sm" title="passed"><i class="flaticon2-check-mark"></i></span>
                    <?php }} ?>
                </td>
                <td class="text-center table-action-td safe-status-change-elm">
                    <?php if($row['safe_status'] == 'pending'){?>
                        <a href="javascript:void(0);" data-uid="<?= $row['uid']; ?>" data-customer="<?= $row['customer']; ?>" class="btn btn-icon btn-danger btn-circle btn-sm safe-status-pending-elm" title="pending"><i class="flaticon-cancel"></i></a>
                    <?php }else{ ?>
                        <a href="javascript:void(0);" data-uid="<?= $row['uid']; ?>" data-customer="<?= $row['customer']; ?>" class="btn btn-icon btn-success btn-circle btn-sm safe-status-passed-elm" title="pending"><i class="flaticon2-check-mark"></i></a>
                    <?php } ?>
                </td>
                <td class="text-center table-action-td">
                    <?php if(user_access('sales_edit') == true){?>
                    <a href="<?php echo url('/sales/edit').'/'.$row['uid']; ?>" class="btn btn-icon btn-sm btn-bg-light btn-icon-success btn-hover-success"><i class="flaticon-edit"></i></a>
                    <?php } ?>

                    <?php if(user_access('sales_delete') == true){?>
                    <a href="<?php echo url('/sales/delete').'/'.$row['uid']; ?>" class="btn btn-icon btn-sm btn-bg-light btn-icon-danger btn-hover-danger delete_btn_elm"><i class="flaticon-delete"></i></a>
                <?php } ?>
                </td>
            </tr>
        <?php endforeach; ?>
            <tr>
                <td><?= $sr_num++; ?></td>
                <td></td>
                <td></td>
                <td><strong><?= _lang($__language,'sales__listing_thead_total'); ?></strong></td>
                <td></td>
                <td></td>
                <td><strong><?= number_format((float)array_sum($total_toman), 0); ?></strong></td>
                <td><strong><?= number_format((float)$totals['average_rate'], 0);?></strong></td>
                <td><strong><?= number_format((float)array_sum($total_usd), 0); ?></strong></td>
                <td></td>
                <td><strong><?= number_format((float)array_sum($total_com), 0); ?></strong></td>
                <td class="action_td"></td>
                <td class="action_td"></td>
                <td class="action_td"></td>
                <td class="action_td"></td>
            </tr>

<?php }else{ ?>


<div class="content d-flex flex-column flex-column-fluid" id="kt_content">
    <div class="subheader py-2 py-lg-4 subheader-solid" id="kt_subheader">
        <div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
            <!--begin::Info-->
            <div class="d-flex align-items-center flex-wrap mr-2">
                <!--begin::Page Title-->
                <h5 class="text-dark font-weight-bold mt-2 mb-2 mr-5 fw-9"><?= _lang($__language,'sales__breadcrums_main'); ?></h5>
                <!--end::Page Title-->
                <!--begin::Actions-->
                <div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-4 bg-gray-200"></div>
                <span class="font-weight-bold mr-4"><?= _lang($__language,'sales__breadcrums_list'); ?></span>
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
                                <h1 class="card-label" style="font-weight: 900; font-size: 30px;"><?= _lang($__language,'sales__listing_top_title'); ?></h1>
                                <!-- <span class="text-muted pt-2 font-size-sm d-block">Javascript array as data source</span></h3> -->
                            </div>
                            <div class="card-toolbar">
                                <!--end::Dropdown-->
                                <!--begin::Button-->
                                <?php if(user_list_type() == 'black_list'){?>
                                    <?php if(user_access('sales_add') == true){?>
                                    <a href="<?= url('/sales/add'); ?>" class="btn btn-success btn-shadow font-weight-bold">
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
                                    </span><?= _lang($__language,'sales__listing_add_new_button'); ?> </a>
                                    <!--end::Button-->
                                <?php }} ?>
                            </div>
                        </div>
                        <div class="card-body">
                            <!--begin: Datatable-->
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="row clearfix">
                                        <div class="col-md-4">
                                            <h6><?= _lang($__language,'sales__listing_top_totals_purchase'); ?>: &nbsp;&nbsp;<span><?= number_format((float)$profits['purchases'], 0);?></span></h6>
                                        </div>
                                        <div class="col-md-4">
                                            <h6><?= _lang($__language,'sales__listing_top_totals_sales'); ?>: &nbsp;&nbsp;<span><?= number_format((float)$profits['sales'], 0);?></span></h6>
                                        </div>
                                        <div class="col-md-4">
                                            <h6><?php if($profits['profit'] <= 0){echo _lang($__language,'sales__listing_top_totals_debit').":";}else{echo _lang($__language,'sales__listing_top_totals_credit').":";}?> &nbsp;&nbsp;<span><?= number_format((float)$profits['profit'], 0);?></span></h6>
                                        </div>
                                    </div>
                                    <hr>
                                    <form id="sales-search-form" action="<?php echo url('/sales');?>">
                                        <div class="row clearfix">
                                            <div class="col-md-9">
                                                <div class="row clearfix">
                                                    <div class="col-md-2 custom-col">
                                                        <div class="form-group">
                                                            <label><?= _lang($__language,'sales__filters_customer'); ?></label>
                                                            <select class="chosen-select form-control customSelect" name="customer_search">
                                                                <option value=""><?= _lang($__language,'sales__filters_customer_placeholder'); ?></option>
                                                                <?php foreach($customers as $customer):?>
                                                                <option <?php if($customer_search == $customer['uid']){ echo 'selected="selected"'; } ?> value="<?php echo $customer['uid']; ?>"><?php echo $customer['account']." (".customer_name($customer['uid']).")"; ?></option>
                                                            <?php endforeach;?>
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-2 custom-col">
                                                        <div class="form-group">
                                                            <label><?= _lang($__language,'sales__filters_agent'); ?></label>
                                                            <select class="chosen-select form-control customSelect" name="agent_search">
                                                                <option value=""><?= _lang($__language,'sales__filters_agent_placeholder'); ?></option>
                                                                <?php foreach($agents as $agent):?>
                                                                <option <?php if($agent_search == $agent['uid']){ echo 'selected="selected"'; } ?> value="<?php echo $agent['uid']; ?>"><?php echo $agent['name']; ?></option>
                                                            <?php endforeach;?>
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-2 custom-col">
                                                        <div class="form-group">
                                                            <label><?= _lang($__language,'sales__filters_status'); ?></label>
                                                            <select class="chosen-select form-control customSelect" name="status_search">
                                                                <option value=""><?= _lang($__language,'sales__filters_status_placeholder'); ?></option>
                                                                <option <?php if($status_search == 'pending'){ echo 'selected="selected"'; } ?> value="pending"><?= _lang($__language,'sales__filters_status_pending'); ?></option>
                                                                <option <?php if($status_search == 'passed'){ echo 'selected="selected"'; } ?> value="passed"><?= _lang($__language,'sales__filters_status_passed'); ?></option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-3 custom-col">
                                                        <?php
                                                        if($calendar == 'english'){ ?>
                                                            <div class="form-group">
                                                                <label><?= _lang($__language,'sales__filters_from'); ?></label>
                                                                <input type="date" name="from" value="<?= $start_date; ?>" placeholder="<?= _lang($__language,'sales__filters_from_placeholder'); ?>" class="form-control">
                                                            </div>
                                                        <?php } else{?>
                                                            <div class="form-group">
                                                                <label><?= _lang($__language,'sales__filters_from'); ?></label>
                                                                <input type="text" name="from" value="<?= $start_date; ?>" placeholder="<?= _lang($__language,'sales__filters_from_placeholder'); ?>" class="form-control persian-date">
                                                            </div>
                                                        <?php } ?>
                                                    </div>
                                                    <div class="col-md-3 custom-col">
                                                        <?php
                                                        if($calendar == 'english'){ ?>
                                                            <div class="form-group">
                                                                <label><?= _lang($__language,'sales__filters_to'); ?></label>
                                                                <input type="date" name="to" value="<?= $end_date; ?>" placeholder="<?= _lang($__language,'sales__filters_to_placeholder'); ?>" class="form-control">
                                                            </div>
                                                        <?php } else{?>
                                                            <div class="form-group">
                                                                <label><?= _lang($__language,'sales__filters_to'); ?></label>
                                                                <input type="text" name="to" value="<?= $end_date; ?>" placeholder="<?= _lang($__language,'sales__filters_to_placeholder'); ?>" class="form-control persian-date">
                                                            </div>
                                                        <?php } ?>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-1" style="margin-top: 23px;">
                                                <div class="form-group">                             
                                                    <input type="submit" class="btn btn-success btn-shadow font-weight-bold filter_btn" value="<?= _lang($__language,'sales__filters_search_btn'); ?>" />
                                                </div>
                                            </div>
                                            <div class="col-md-2 custom-col">
                                                <div class="d-flex bd-highlight text-center mt-4">
                                                    <div class="flex-fill bd-highlight">
                                                        <a href="javascript:void(0)" class="btn btn-icon btn-success btn-circle btn-sm mr-2 toman-all-status-elm" title="<?= _lang($__language,'sales__filters_status_pass_toman_title'); ?>"><i class="flaticon2-check-mark"></i></a>
                                                        <p class="mb-0 text-muted"><?= _lang($__language,'sales__filters_status_pass_toman'); ?></p>
                                                    </div>
                                                    <div class="flex-fill bd-highlight">
                                                        <a href="javascript:void(0)" class="btn btn-icon btn-success btn-circle btn-sm mr-2 usd-all-status-elm" title="<?= _lang($__language,'sales__filters_status_pass_usd_title'); ?>"><i class="flaticon2-check-mark"></i></a>
                                                        <p class="mb-0 text-muted"><?= _lang($__language,'sales__filters_status_pass_usd'); ?></p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </form>
                                    <hr>

                                    <div class="row" style="margin-top: 20px;">
                                        <div class="col-md-4 custom-col">
                                            <h6 class="" style="font-size: 14px; text-transform: capitalize;"><?= _lang($__language,'sales__totals_commission_usd'); ?>: <span title="Total Amount"><?= number_format((float)$totals['total_usd'], 0);?></span> :&nbsp;&nbsp;&nbsp;<span title="Pending Amount" style="color: red;"><?= number_format((float)$totals['pending_total_usd'], 0);?></span> :&nbsp;&nbsp;&nbsp;<span title="Passed Amount" style="color: green;"><?= number_format((float)$totals['passed_total_usd'], 0);?></span></h6>
                                        </div>
                                        <div class="col-md-4 custom-col">
                                            <h6 class="" style="font-size: 14px; text-transform: capitalize;"><?= _lang($__language,'sales__totals_commission_toman'); ?>: <span title="Total Amount"><?= number_format((float)$totals['total_toman'], 0);?></span> :&nbsp;&nbsp;&nbsp;<span title="Pending Amount" style="color: red;"><?= number_format((float)$totals['pending_toman'], 0);?></span> :&nbsp;&nbsp;&nbsp;<span title="Passed Amount" style="color: green;"><?= number_format((float)$totals['passed_toman'], 0);?></span></h6>
                                        </div>
                                        <div class="col-md-4 custom-col">
                                            <h6 class="" style="font-size: 14px; text-transform: capitalize;"><?= _lang($__language,'sales__totals_commission_usd_commission'); ?>: <span title="Total Amount"><?= number_format((float)$totals['total_usd_com'], 0);?></span> :&nbsp;&nbsp;&nbsp;<span title="Pending Amount" style="color: red;"><?= number_format((float)$totals['pending_usd_com'], 0);?></span> :&nbsp;&nbsp;&nbsp;<span title="Passed Amount" style="color: green;"><?= number_format((float)$totals['passed_usd_com'], 0);?></span></h6>
                                        </div>
                                    </div>
                                    <hr>
                                </div>
                            </div>
                            <div class="table-responsive hide-table-info">
                                <div class="custom-search-input" style="width: 40%; position: relative; top: 40px; z-index: 1;">
                                    <input type="text" placeholder="Search" name="_hp_live_search" value="<?= $_search; ?>" class="form-control" data-params="customer_search,agent_search,status_search,from,to" data-action="<?= url('/sales'); ?>">
                                </div>

                                <table class="table table-bordered table-head-custom table-checkable custom-datatable-long" id="sales-table-data">
                                    <thead>
                                        <tr class="text-center">
                                            <th><?= _lang($__language,'sales__listing_thead_serial_number'); ?></th>
                                            <th><?= _lang($__language,'sales__listing_thead_date'); ?></th>
                                            <th class="no-sorting"><?= _lang($__language,'sales__listing_thead_agent'); ?></th>
                                            <th class="no-sorting"><?= _lang($__language,'sales__listing_thead_customer'); ?></th>
                                            <th class="no-sorting"><?= _lang($__language,'sales__listing_thead_sold_to'); ?></th>
                                            <th class="no-sorting"><?= _lang($__language,'sales__listing_thead_account'); ?></th>
                                            <th class="no-sorting"><?= _lang($__language,'sales__listing_thead_amount'); ?></th>
                                            <th class="no-sorting"><?= _lang($__language,'sales__listing_thead_rate'); ?></th>
                                            <th class="no-sorting"><?= _lang($__language,'sales__listing_thead_usd'); ?></th>
                                            <th class="no-sorting"><?= _lang($__language,'sales__listing_thead_toman_commission'); ?></th>
                                            <th class="no-sorting"><?= _lang($__language,'sales__listing_thead_usd_commission'); ?></th>
                                            <th class="no-sorting"><?= _lang($__language,'sales__listing_thead_toman_status'); ?></th>
                                            <th class="no-sorting"><?= _lang($__language,'sales__listing_thead_usd_status'); ?></th>
                                            <th class="no-sorting"><?= _lang($__language,'sales__listing_thead_safe'); ?></th>
                                            <th class="no-sorting" style="width: 80px; min-width: 80px; max-width: 80px;"><?= _lang($__language,'sales__listing_thead_action'); ?> </th>
                                        </tr>
                                    </thead>
                                    <tbody id="page-records-body">
                                        <?php 
                                        $pending_class = '';
                                        $sr_num = 1;
                                        $total_usd = array();
                                        $total_toman = array();
                                        $total_com = array();
                                        
                                        foreach($pageData as $row):
                                            if($row['status'] == 'pending'){$pending_class = 'toman-pending';}
                                            if($row['status'] == 'passed' AND $row['usd_status'] == 'pending'){$pending_class = 'usd-pending';}
                                            if($row['safe_status'] == 'pending'){$safe_class = 'safe-pending';}else{$safe_class = 'safe-passed';}
                                        ?>
                                        <tr class="sales-table-tr-row-<?= $pending_class; ?>">
                                            <td><?= $sr_num++; ?></td>
                                            <td>
                                                <?= display_true_date($row['sale_date']); ?>
                                                <br>
                                                <span class="badge badge-warning" style="padding: 0.3em 0.3em; color: #fff; font-size: 10px;">
                                                    <?php echo date("h:i:s a",strtotime($row['sorting_date_time'])); ?>
                                                </span> 
                                            </td>
                                            <td><?= ucfirst(agent_name($row['agent'])); ?></td>
                                            <td><?= customer_account($row['customer'])." (".customer_name($row['customer']).")";; ?></td>
                                            <td><?= $row['sold_to']; ?></td>
                                            <td><?= $row['account']; ?></td>
                                            <td><?= number_format((float)$row['amount_toman'], 0); $total_toman[] = $row['amount_toman']; ?></td>
                                            <td><?= number_format((float)$row['rate'], 0); ?></td>
                                            <td><?= "$ ".number_format((float)$row['amount_usd'], 0); $total_usd[] = $row['amount_usd']; ?></td>
                                            <td><?= number_format((float)$row['toman_com'], 0); ?></td>
                                            <td><?= "$ ".number_format((float)$row['usd_com'], 0); $total_com[] = $row['usd_com']; ?></td>
                                            <td class="text-center table-action-td tmn-status-change-elm">
                                                <?php if($row['status'] == 'pending'){?>
                                                    <a href="javascript:void(0);" data-uid="<?= $row['uid']; ?>" data-customer="<?= $row['customer']; ?>" class="btn btn-icon btn-danger btn-circle btn-sm sales-tmn-status-passed" title="pending"><i class="flaticon-cancel"></i></a>
                                                <?php }else{ ?>
                                                    <span class="btn btn-icon btn-success btn-circle btn-sm" title="passed"><i class="flaticon2-check-mark"></i></span>
                                                <?php } ?>
                                            </td>
                                            <td class="text-center table-action-td usd-status-change-elm">
                                                <?php if($row['status'] == 'pending'){?>
                                                    <a href="javascript:void(0)" class="btn btn-icon btn-warning btn-circle btn-sm" title="unknown"><i style="font-size: 17px !important; position: relative;top: 1px;" class="flaticon-questions-circular-button"></i></a>
                                                <?php }else{ if($row['usd_status'] == 'pending'){ $customer_name = customer_account($row['customer'])." (".customer_name($row['customer']).")"; ?>
                                                    <a href="javascript:void(0)" data-uid="<?= $row['uid']; ?>" data-customer="<?= $row['customer']; ?>" class="btn btn-icon btn-danger btn-circle btn-sm sales-usd-status-passed" title="pending"><i class="flaticon-cancel"></i></a>
                                                <?php }else{ ?>
                                                    <span class="btn btn-icon btn-success btn-circle btn-sm" title="passed"><i class="flaticon2-check-mark"></i></span>
                                                <?php }} ?>
                                            </td>
                                            <td class="text-center table-action-td safe-status-change-elm">
                                                <?php if($row['safe_status'] == 'pending'){?>
                                                    <a href="javascript:void(0);" data-uid="<?= $row['uid']; ?>" data-customer="<?= $row['customer']; ?>" class="btn btn-icon btn-danger btn-circle btn-sm safe-status-pending-elm" title="pending"><i class="flaticon-cancel"></i></a>
                                                <?php }else{ ?>
                                                    <a href="javascript:void(0);" data-uid="<?= $row['uid']; ?>" data-customer="<?= $row['customer']; ?>" class="btn btn-icon btn-success btn-circle btn-sm safe-status-passed-elm" title="pending"><i class="flaticon2-check-mark"></i></a>
                                                <?php } ?>
                                            </td>
                                            <td class="text-center table-action-td">
                                                <?php if(user_access('sales_edit') == true){?>
                                                <a href="<?php echo url('/sales/edit').'/'.$row['uid']; ?>" class="btn btn-icon btn-sm btn-bg-light btn-icon-success btn-hover-success"><i class="flaticon-edit"></i></a>
                                                <?php } ?>

                                                <?php if(user_access('sales_delete') == true){?>
                                                <a href="<?php echo url('/sales/delete').'/'.$row['uid']; ?>" class="btn btn-icon btn-sm btn-bg-light btn-icon-danger btn-hover-danger delete_btn_elm"><i class="flaticon-delete"></i></a>
                                            <?php } ?>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                        <tr>
                                            <td><?= $sr_num++; ?></td>
                                            <td></td>
                                            <td></td>
                                            <td><strong><?= _lang($__language,'sales__listing_thead_total'); ?></strong></td>
                                            <td></td>
                                            <td></td>
                                            <td><strong><?= number_format((float)array_sum($total_toman), 0); ?></strong></td>
                                            <td><strong><?= number_format((float)$totals['average_rate'], 0);?></strong></td>
                                            <td><strong><?= number_format((float)array_sum($total_usd), 0); ?></strong></td>
                                            <td></td>
                                            <td><strong><?= number_format((float)array_sum($total_com), 0); ?></strong></td>
                                            <td class="action_td"></td>
                                            <td class="action_td"></td>
                                            <td class="action_td"></td>
                                            <td class="action_td"></td>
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

<?php } ?>