<!-- begin::Content--> 
<div class="content d-flex flex-column flex-column-fluid" id="kt_content">
    <div class="subheader py-2 py-lg-4 subheader-solid" id="kt_subheader">
        <div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
            <!--begin::Info-->
            <div class="d-flex align-items-center flex-wrap mr-2">
                <!--begin::Page Title-->
                <h5 class="text-dark font-weight-bold mt-2 mb-2 mr-5 fw-9"><?= _lang($__language,'cheques__breadcrums_main'); ?></h5>
                <!--end::Page Title-->
                <!--begin::Actions-->
                <div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-4 bg-gray-200"></div>
                <span class="font-weight-bold mr-4"><?= _lang($__language,'cheques__breadcrums_list'); ?></span>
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
                        <form action="<?php echo url('/cheques'); ?>">
                            <div class="row clearfix">

                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label><?= _lang($__language,'cheques__filters_keyword'); ?></label>
                                        <input type="text" name="_search" value="<?= $_search; ?>" placeholder="<?= _lang($__language,'cheques__filters_keyword'); ?>" class="form-control">
                                    </div>
                                </div>

                                <div class="col-md-9">
                                    <div class="row clearfix">
                                        <div class="col-md-3">
                                            <label><?= _lang($__language,'cheques__filters_status'); ?></label>
                                            <select class="chosen-select form-control customSelect" name="status">
                                                <option value=""><?= _lang($__language,'cheques__filters_status_placeholder'); ?></option>
                                                <option <?php if($status == 'pending'){echo "selected='selected'";}?> value="pending"><?= _lang($__language,'cheques__filters_status_pending'); ?></option>
                                                <option <?php if($status == 'passed'){echo "selected='selected'";}?> value="passed"><?= _lang($__language,'cheques__filters_status_passed'); ?></option>
                                            </select>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                 <label><?= _lang($__language,'cheques__filters_account'); ?></label>
                                                <select class="chosen-select form-control customSelect" name="account">
                                                    <option value=""><?= _lang($__language,'cheques__filters_account_placeholder'); ?></option>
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
                                                    <label><?= _lang($__language,'cheques__filters_from'); ?></label>
                                                    <input type="date" name="from" value="<?= $start_date; ?>" placeholder="<?= _lang($__language,'cheques__filters_from_placeholder'); ?>" class="form-control">
                                                </div>
                                            <?php } else{?>
                                                <div class="form-group">
                                                    <label><?= _lang($__language,'cheques__filters_from'); ?></label>
                                                    <input type="text" name="from" value="<?= $start_date; ?>" placeholder="<?= _lang($__language,'cheques__filters_from_placeholder'); ?>" class="form-control persian-date">
                                                </div>
                                            <?php } ?>
                                        </div>
                                        <div class="col-md-3">
                                            <?php
                                            if($calendar == 'english'){ ?>
                                                <div class="form-group">
                                                    <label><?= _lang($__language,'cheques__filters_to'); ?></label>
                                                    <input type="date" name="to" value="<?= $end_date; ?>" placeholder="<?= _lang($__language,'cheques__filters_to_placeholder'); ?>" class="form-control">
                                                </div>
                                            <?php } else{?>
                                                <div class="form-group">
                                                    <label><?= _lang($__language,'cheques__filters_to'); ?></label>
                                                    <input type="text" name="to" value="<?= $end_date; ?>" placeholder="<?= _lang($__language,'cheques__filters_to_placeholder'); ?>" class="form-control persian-date">
                                                </div>
                                            <?php } ?>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-1">
                                    <div class="form-group">                             
                                        <input type="submit" class="btn btn-success btn-shadow font-weight-bold filter_btn" style="margin-top: 23px;" value="<?= _lang($__language,'cheques__filters_search_btn'); ?>" />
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
                                <h1 style="font-weight: 900;"><?= _lang($__language,'cheques__listing_top_title'); ?> </h1>
                                <!-- <span class="text-muted pt-2 font-size-sm d-block">Javascript array as data source</span></h3> -->
                            </div>
                            <div class="card-toolbar">
                                <!--end::Dropdown-->
                                <!--begin::Button-->
                                <?php if(channel_user_access('new_cheques') == true){?>
                                    <a href="<?= url('/cheques/add'); ?>" class="btn btn-success btn-shadow font-weight-bold">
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
                                    </span><?= _lang($__language,'cheques__listing_add_new_button'); ?></a>
                                <?php } ?>
                                <!--end::Button-->
                            </div>
                        </div>
                        <div class="card-body pt-0">
                            <!--begin: Datatable-->
                            <div class="table-responsive hide-table-info">
                                <table class="table table-bordered table-checkable custom-datatable-long">
                                    <thead>
                                        <tr class="text-center">
                                            <th class="bg-danger cheques-hawala-listing-bg-thead"><?= _lang($__language,'cheques__listing_thead_serial_number'); ?></th>
                                            <th class="bg-danger cheques-hawala-listing-bg-thead"><?= _lang($__language,'cheques__listing_thead_date'); ?></th>
                                            <th class="bg-danger cheques-hawala-listing-bg-thead"><?= _lang($__language,'cheques__listing_thead_amount'); ?></th>
                                            <th class="bg-danger cheques-hawala-listing-bg-thead"><?= _lang($__language,'cheques__listing_thead_account'); ?></th>
                                            <th class="bg-danger cheques-hawala-listing-bg-thead"><?= _lang($__language,'cheques__listing_thead_cheque_number'); ?></th>
                                            <th class="bg-danger cheques-hawala-listing-bg-thead"><?= _lang($__language,'cheques__listing_thead_details'); ?></th>
                                            <th class="bg-danger cheques-hawala-listing-bg-thead"><?= _lang($__language,'cheques__listing_thead_scanned_copy'); ?></th>
                                            <th class="bg-danger cheques-hawala-listing-bg-thead"><?= _lang($__language,'cheques__listing_thead_status'); ?></th>
                                            <th class="bg-danger cheques-hawala-listing-bg-thead"><?= _lang($__language,'cheques__listing_thead_by'); ?></th>
                                            <th class="no-sorting bg-danger cheques-hawala-listing-bg-thead" style="width: 110px; min-width: 110px; max-width: 100px;"><?= _lang($__language,'cheques__listing_thead_action'); ?> </th>
                                        </tr>
                                    </thead>
                                    <tbody id="page-records-body">
                                        <?php if(isset($records['from'])){ $sr_num = $records['from']; }else{ $sr_num = 1; }?>
                                            <?php $total = 0; $sr_num = 1; foreach($pageData as $row):
                                                $total += $row['cheque_amount'];
                                            ?>
                                                <tr class="text-center">
                                                    <td><?= $sr_num++; ?></td>
                                                    <td>
                                                        <?= display_true_date($row['cheque_date']); ?>
                                                        <br>
                                                        <span class="badge badge-warning" style="padding: 0.3em 0.3em; color: #fff; font-size: 10px;">
                                                            <?php echo date("h:i:s a",strtotime($row['sorting_date_time'])); ?>
                                                        </span> 
                                                    </td>
                                                    <td class="font-manage"><?= currency_symbol($row['cheque_currency'])." ".number_format((float)$row['cheque_amount'], 2); ?></td>
                                                    <td><?= customer_account($row['cheque_account'])." (".customer_name($row['cheque_account']).")"; ?></td>
                                                    <td class="font-manage"><?= $row['cheque_num'];?></td>
                                                    <td><?= $row['description'];?></td>
                                                    <td class="table-action-td">
                                                        <?php if(!empty($row['cheque_img'])){?>
                                                            <a href="<?php echo url('/').'/assets/cheques/'.$row['cheque_img']; ?>" target="_blank" class="btn btn-icon btn-sm btn-bg-light btn-icon-warning btn-hover-warning mr-2"><i class="flaticon-eye"></i></a>
                                                            <a href="<?php echo url('/').'/assets/cheques/'.$row['cheque_img']; ?>" download class="btn btn-icon btn-sm btn-bg-light btn-icon-info btn-hover-info mr-2"><i class="flaticon-download"></i></a>
                                                        <?php }else{?>
                                                        <span style="width: auto !important; margin-top: 4px; padding: 4px; color: #fff;" class="badge badge-danger"><?= _lang($__language,'cheques__listing_thead_scanned_copy_missing'); ?></span>
                                                        <?php } ?>
                                                    </td>
                                                    <td class="table-action-td">
                                                        <?php if($row['status'] == 'pending'){?>
                                                            <a href="<?php echo url('/cheques/status').'/'.$row['uid']; ?>" title="pending" class="btn btn-icon btn-sm btn-bg-light btn-icon-danger btn-hover-danger mr-2"><i class="flaticon-refresh"></i></a>
                                                        <?php }else{ ?>
                                                            <span style="" class="btn btn-icon btn-sm btn-bg-light btn-icon-success btn-hover-success mr-2" title="passed"><i class="flaticon-like"></i></span>
                                                        <?php } ?>
                                                    </td>
                                                    <td><?= $row['user_name'];?></td>
                                                    <td class="text-center table-action-td">
                                                        <?php if(user_access('edit_cheques') == true){?>
                                                            <a href="<?= url('/cheques/edit').'/'.$row['uid']; ?>" class="btn btn-icon btn-sm btn-bg-light btn-icon-success btn-hover-success mr-2"><i class="flaticon2-pen"></i></a>
                                                        <?php } ?>
                                                        <?php if(user_access('delete_cheques') == true){?> 
                                                            <a href="<?= url('/cheques/delete').'/'.$row['uid']; ?>" class="btn btn-icon btn-sm btn-bg-light btn-icon-danger btn-hover-danger mr-2 delete_btn_elm"><i class="flaticon-delete"></i></a>
                                                        <?php } ?>
                                                        <?php if(user_access('view_cheques') == true){?> 
                                                            <a href="<?= url('/cheques/voucher').'/'.$row['uid']; ?>" class="btn btn-icon btn-sm btn-bg-light btn-icon-warning btn-hover-warning mr-2"><i class="flaticon-eye"></i></a>
                                                        <?php } ?>
                                                    </td>
                                                </tr>
                                            <?php endforeach; ?>
                                            <tr class="text-center">
                                                <td style="color: transparent;"><span style="display: none;"><?= $sr_num+90000;?></span></td>
                                                <td><strong><?= _lang($__language,'cheques__listing_thead_total'); ?></strong></td>
                                                <td class="font-manage"><?= number_format((float)$total, 2);?></td>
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