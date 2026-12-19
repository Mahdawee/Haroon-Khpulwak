<!-- begin::Content--> 
<div class="content d-flex flex-column flex-column-fluid" id="kt_content">
    <div class="subheader py-2 py-lg-4 subheader-solid" id="kt_subheader">
        <div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
            <!--begin::Info-->
            <div class="d-flex align-items-center flex-wrap mr-2">
                <!--begin::Page Title-->
                <h5 class="text-dark font-weight-bold mt-2 mb-2 mr-5 fw-9"><?= _lang($__language,'customers__breadcrums_main'); ?></h5>
                <!--end::Page Title-->
                <!--begin::Actions-->
                <div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-4 bg-gray-200"></div>
                <span class="font-weight-bold mr-4"><?= _lang($__language,'customers__breadcrums_list'); ?></span>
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
            <div class="row display-none">
                <div class="col-md-12">
                    <div class="card-body bg-white mb-6 mt-3">
                        <form action="<?php echo url('/customers'); ?>" style="margin-bottom: 10px;">
                            <div class="row clearfix">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label><?= _lang($__language,'customers__listing_filter_customer_type'); ?></label>
                                        <select class="chosen-select form-control customSelect" name="cfilter">
                                            <option value=""><?= _lang($__language,'customers__listing_filter_customer_type_all'); ?></option>
                                            <option <?php if($cfilter == 'bank'){echo "selected='selected'";}?> value="bank"><?= _lang($__language,'customers__listing_filter_customer_type_bank'); ?></option>
                                            <option <?php if($cfilter == 'sarafy'){echo "selected='selected'";}?> value="sarafy"><?= _lang($__language,'customers__listing_filter_customer_type_sarafy'); ?></option>
                                            <option <?php if($cfilter == 'hakiki'){echo "selected='selected'";}?> value="hakiki"><?= _lang($__language,'customers__listing_filter_customer_type_hakiki'); ?></option>
                                            <option <?php if($cfilter == 'hokmy'){echo "selected='selected'";}?> value="hokmy"><?= _lang($__language,'customers__listing_filter_customer_type_hokmy'); ?></option>
                                            <option <?php if($cfilter == 'temporary'){echo "selected='selected'";}?> value="temporary"><?= _lang($__language,'customers__listing_filter_customer_type_temporary'); ?></option>
                                            <option <?php if($cfilter == 'regular'){echo "selected='selected'";}?> value="regular"><?= _lang($__language,'customers__listing_filter_customer_type_regular'); ?></option>
                                        </select>
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label><?= _lang($__language,'customers__listing_filter_sanction_list'); ?></label>
                                        <select class="chosen-select form-control customSelect" name="sanction_list">
                                            <option value=""><?= _lang($__language,'customers__listing_filter_sanction_list'); ?></option>
                                            <option <?php if($sanction_list == 'yes'){echo "selected='selected'";}?> value="yes"><?= _lang($__language,'customers__listing_filter_sanction_list_yes'); ?></option>
                                            <option <?php if($sanction_list == 'no'){echo "selected='selected'";}?> value="no"><?= _lang($__language,'customers__listing_filter_sanction_list_no'); ?></option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-2" style="margin-top: 23px; text-align: right;">
                                    <div class="form-group">                             
                                        <input style="min-width:99%;" type="submit" class="btn btn-success btn-shadow font-weight-bold filter_btn" value="<?= _lang($__language,'journal__listing_filters_button_search'); ?>"/>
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
                                <h1 style="font-weight: 900;"><?= _lang($__language,'customers__listing_top_title'); ?></h1>
                                <!-- <span class="text-muted pt-2 font-size-sm d-block">Javascript array as data source</span></h3> -->
                            </div>
                            <div class="card-toolbar">
                                <!--end::Dropdown-->
                                <!--begin::Button-->
                                <?php if(user_access('new_customers') == true){?>
                                    <a href="<?= url('/customers/add'); ?>" class="btn btn-success btn-shadow font-weight-bold m-2">
                                    <span class="svg-icon svg-icon-md">
                                        <!--begin::Svg Icon | path:assets/media/svg/icons/Design/Flatten.svg-->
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
                                    </span><?= _lang($__language,'customers__listing_add_new_button'); ?> </a>
                                <?php } ?>
                                <!--end::Button-->
                            </div>
                        </div>
                        <div class="card-body pt-0">
                            <!--begin: Datatable-->
                            <div class="table-responsive">
                                <table class="table table-bordered table-head-custom table-checkable custom-datatable-long">
                                    <thead>
                                        <tr class="text-center">
                                            <th class="bg-success"><?= _lang($__language,'customers__listing_thead_serial_number'); ?></th>
                                            <th class="bg-success"><?= _lang($__language,'customers__listing_thead_name'); ?></th>
                                            <th class="bg-success"><?= _lang($__language,'customers__listing_thead_last_name'); ?></th>
                                            <th class="bg-success"><?= _lang($__language,'customers__listing_thead_mobile'); ?></th>
                                            <th class="bg-success"><?= _lang($__language,'customers__listing_thead_account'); ?></th>
                                            <th class="bg-success"><?= _lang($__language,'customers__listing_thead_address'); ?></th>
                                            <th class="bg-success"><?= _lang($__language,'customers__listing_thead_statement'); ?></th>
                                            <th class="bg-success"><?= _lang($__language,'customers__listing_thead_fingerprint'); ?></th>
                                            <th class="bg-success"><?= _lang($__language,'customers__listing_thead_by'); ?></th>
                                            <th class="no-sorting bg-success" style="width: 110px; min-width: 110px; max-width: 100px;"><?= _lang($__language,'customers__listing_thead_action'); ?></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                            <?php $sr_num = 1; foreach($pageData as $row):?>
                                            <tr class="text-center">
                                                <td><?= $sr_num++; ?></td>
                                                <td><?= $row['firstname']; ?></td>
                                                <td><?= $row['lastname']; ?></td>
                                                <td><?= $row['phone']; ?></td>
                                                <td><?= $row['account']; ?></td>
                                                <td><?= $row['address']; ?></td>
                                                <td class="text-center table-action-td">
                                                    <?php if(user_access('customers_statement') == true){?>
                                                        <a href="<?php echo url('/customers/statement').'/'.$row['uid']; ?>" class="btn btn-icon btn-sm btn-bg-light btn-icon-warning btn-hover-warning mr-2"><i class="flaticon-eye"></i></a>
                                                    <?php } ?>
                                                </td>
                                                <td class="text-center table-action-td finger_td_<?= $row['uid']; ?>">
                                                    <?php if(!array_key_exists($row['uid'], $finger_data)){?>
                                                        <?php
                                                            $base_path = url('/').'/fingerscript/';
                                                            $url_register = base64_encode($base_path."register.php?user_id=".$row['uid']);
                                                        ?>
                                                        <a href="finspot:FingerspotReg;<?= $url_register; ?>" class="btn btn-icon btn-sm btn-bg-light btn-icon-danger btn-hover-danger mr-2" onclick="check_user_registration_status('<?= $row['uid']; ?>')"><i class="flaticon-like"></i></a>
                                                    <?php }else{ ?>
                                                        <a href="Javascript:void(0);" class="btn btn-icon btn-sm btn-bg-light btn-icon-success btn-hover-success mr-2"><i class="flaticon2-checkmark"></i></a>
                                                    <?php }?>
                                                </td>
                                                <td><?= $row['user_name']; ?></td>
                                                <td style="width: 160px;" class="text-center table-action-td">
                                                    <?php if(user_access('customers_profile') == true){?>
                                                        <a href="<?php echo url('/customers/profile').'/'.$row['uid']; ?>" class="btn btn-icon btn-sm btn-bg-light btn-icon-warning btn-hover-warning mr-2"><i class="flaticon-user"></i></a>
                                                    <?php } ?>
                                                    <?php if(user_access('edit_customers') == true){?>
                                                        <a href="<?php echo url('/customers/edit').'/'.$row['uid']; ?>" class="btn btn-icon btn-sm btn-bg-light btn-icon-success btn-hover-success mr-2"><i class="flaticon-edit"></i></a>
                                                    <?php } ?>
                                                    
                                                    <?php if($row['built_in'] == 'no'){?>
                                                    <?php if($row['is_commission'] == 'no'){?>
                                                    <?php if(user_access('delete_customers') == true){?>
                                                        <a href="<?php echo url('/customers/delete').'/'.$row['uid']; ?>" class="btn btn-icon btn-sm btn-bg-light btn-icon-danger btn-hover-danger mr-2 delete_btn_elm_customers"><i class="flaticon-delete"></i></a>
                                                    <?php }}} ?>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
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