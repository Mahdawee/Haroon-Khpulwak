
<!-- begin::Content--> 
<div class="content d-flex flex-column flex-column-fluid" id="kt_content">
    <div class="subheader py-2 py-lg-4 subheader-solid" id="kt_subheader">
        <div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
            <!--begin::Info-->
            <div class="d-flex align-items-center flex-wrap mr-2">
                <!--begin::Page Title-->
                <h5 class="text-dark font-weight-bold mt-2 mb-2 mr-5 fw-9"><?= _lang($__language,'employees__breadcrums_main'); ?></h5>
                <!--end::Page Title-->
                <!--begin::Actions-->
                <div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-4 bg-gray-200"></div>
                <span class="font-weight-bold mr-4"><?= _lang($__language,'employees__breadcrums_list'); ?></span>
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
                        <form action="<?= url('/employees'); ?>" style="margin-bottom: 10px;">
                            <div class="row clearfix">
                                <div class="col-md-10">
                                    <div class="row clearfix">

                                        <div class="col-md-3 pd-1">
                                            <div class="form-group">
                                                <label><?= _lang($__language,'employees__form_input_parent'); ?></label>
                                                <select class="chosen-select form-control customSelect" name="parent">
                                                    <option value=""><?= _lang($__language,'employees__filters_parent_placeholder'); ?></option>
                                                    <option <?php if($parent == 'main'){echo "selected='selected'";}?> value="main"><?= _lang($__language,'employees__form_input_parent_main'); ?></option>
                                                    <?php foreach($employees_filter as $row){?>
                                                        <option <?php if($parent == $row['uid']){echo "selected='selected'";}?> value="<?= $row['uid']; ?>"><?= $row['name']; ?></option>
                                                    <?php } ?>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group" style="margin-top: 24px;">                             
                                        <input type="submit" style="width: 100%;" class="btn btn-success btn-shadow font-weight-bold filter_btn" value="<?= _lang($__language,'employees__filters_search_btn'); ?>" />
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
                                <h1 style="font-weight: 900;"><?= _lang($__language,'employees__listing_top_title'); ?> </h1>
                                <!-- <span class="text-muted pt-2 font-size-sm d-block">Javascript array as data source</span></h3> -->
                            </div>
                            <div class="card-toolbar">
                                <!--end::Dropdown-->
                                <!--begin::Button-->
                                <?php if(user_access('new_employees') == true){?>
                                    <a href="<?= url('/employees/add'); ?>" class="btn btn-success btn-shadow font-weight-bold">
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
                                    </span><?= _lang($__language,'employees__listing_add_new_button'); ?>  </a>
                                <?php } ?>
                                <!--end::Button-->
                            </div>
                        </div>
                        <div class="card-body">
                            <!--begin: Datatable-->
                            <div class="table-responsive">
                                <table class="table table-bordered table-head-custom table-checkable custom-datatable-long">
                                    <thead>
                                        <tr>
                                            <th class="bg-info employees-listing-bg-thead"><?= _lang($__language,'employees__listing_thead_serial_number'); ?></th>
                                            <th class="bg-info employees-listing-bg-thead"><?= _lang($__language,'employees__listing_thead_name'); ?></th>
                                            <th class="bg-info employees-listing-bg-thead"><?= _lang($__language,'employees__listing_thead_last_name'); ?></th>
                                            <th class="bg-info employees-listing-bg-thead"><?= _lang($__language,'employees__listing_thead_address'); ?></th>
                                            <th class="bg-info employees-listing-bg-thead"><?= _lang($__language,'employees__listing_thead_mobile'); ?></th>
                                            <th class="bg-info employees-listing-bg-thead"><?= _lang($__language,'employees__listing_thead_position'); ?></th>
                                            <th class="bg-info employees-listing-bg-thead"><?= _lang($__language,'employees__listing_thead_salary'); ?></th>
                                            <th class="bg-info employees-listing-bg-thead"><?= _lang($__language,'employees__listing_thead_image'); ?></th>
                                            <th class="bg-info employees-listing-bg-thead"><?= _lang($__language,'employees__listing_thead_doc'); ?></th>
                                            <th class="bg-info employees-listing-bg-thead"><?= _lang($__language,'employees__listing_thead_by'); ?></th>
                                            <th class="no-sorting text-center bg-info employees-listing-bg-thead" style="width: 120px; min-width: 120px; max-width: 120px;"><?= _lang($__language,'employees__listing_thead_action'); ?></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php 
                                        $sr_num = 1; 
                                            foreach($employees as $row){
                                                $currency = isset($currencies[$row['currency']]) ? $currencies[$row['currency']]['symbol'] : NULL;
                                            ?>
                                        <tr>
                                            <td><?= $sr_num++; ?></td>
                                            <td><?= $row['name']; ?></td>
                                            <td><?= $row['last_name']; ?></td>
                                            <td><?= $row['address']; ?></td>
                                            <td><?= $row['mobile']; ?></td>
                                            <td><?= $row['position']; ?></td>
                                            <td><?= $currency.' '.$row['salary']; ?></td>
                                            <td></td>
                                            <td></td>
                                            <td><?= $row['user_name']; ?></td>
                                            <td class="text-center table-action-td">
                                                <?php if(user_access('edit_employees') == true){?>
                                                    <a href="<?php echo url('/employees/edit').'/'.$row['uid']; ?>" class="btn btn-icon btn-sm btn-bg-light btn-icon-success btn-hover-success mr-2"><i class="flaticon-edit"></i></a>
                                                <?php } ?>

                                                <?php if(user_access('delete_employees') == true){?>
                                                    <a href="<?php echo url('/employees/delete').'/'.$row['uid']; ?>" class="btn btn-icon btn-sm btn-bg-light btn-icon-danger btn-hover-danger mr-2 delete_btn_elm"><i class="flaticon-delete"></i></a>
                                                <?php } ?>
                                            </td>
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