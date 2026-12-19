<div class="content d-flex flex-column flex-column-fluid" id="kt_content">
    <div class="subheader py-2 py-lg-4 subheader-solid" id="kt_subheader">
        <div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
            <!--begin::Info-->
            <div class="d-flex align-items-center flex-wrap mr-2">
                <!--begin::Page Title-->
                <h5 class="text-dark font-weight-bold mt-2 mb-2 mr-5 fw-9"><a href="<?= url('/customers'); ?>" class="breadcrum-anchor"><?= _lang($__language,'customers__breadcrums_main'); ?></a></h5>
                <!--end::Page Title-->
                <!--begin::Actions-->
                <div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-4 bg-gray-200"></div>
                <span class="font-weight-bold mr-4"><?= _lang($__language,'customers__breadcrums_profile'); ?></span>
                <!-- <a href="#" class="btn btn-light-warning font-weight-bolder btn-sm">Add New</a> -->
                <!--end::Actions-->
            </div>
            <!--end::Info-->
        </div>
    </div>
    <!--begin::Container-->
    <div class="container-fluid">
        <!--begin::Profile Overview-->
        <div class="d-flex flex-row">
            <!--begin::Aside-->
            <div class="flex-row-auto offcanvas-mobile w-300px w-xl-350px" id="kt_profile_aside">
                <!--begin::Profile Card-->
                <div class="card card-custom card-stretch">
                    <!--begin::Body-->
                    <div class="card-body pt-4">
                        <!--begin::User-->
                        <div class="d-flex align-items-center">
                            <div class="symbol symbol-60 symbol-xxl-100 mr-5 align-self-start align-self-xxl-center">
                                <div class="symbol-label" style="background-image:url('<?php echo image_path($customer['profile_img']); ?>'); width: 120px; height: 120px;"></div>
                                <i class="symbol-badge bg-success"></i>
                            </div>
                            <div>
                                <a href="#" class="font-weight-bolder font-size-h5 text-dark-75 text-hover-primary"><?php echo $customer['firstname']." ".$customer['lastname']; ?></a>
                                <div class="text-muted"><?= _lang($__language,'customers__profile_heading_account_number'); ?> :  <?php echo $customer['account']; ?></div>
                                <div class="mt-2">
                                    <a href="<?php echo url('customers/edit/').'/'.$customer['uid']; ?>" class="btn btn-sm btn-primary font-weight-bold mr-2 py-2 px-3 px-xxl-5 my-1"><?= _lang($__language,'customers__profile_heading_edit_button'); ?></a>
                                </div>
                            </div>
                        </div>
                        <!--end::User-->
                        <!--begin::Contact-->
                        <div class="py-9">
                            <div class="d-flex align-items-center justify-content-between mb-2">
                                <span class="font-weight-bold mr-2"><?= _lang($__language,'customers__profile_heading_email'); ?> :</span>
                                <a href="#" class="text-muted text-hover-primary"><?php echo $customer['email']; ?></a>
                            </div>
                            <div class="d-flex align-items-center justify-content-between mb-2">
                                <span class="font-weight-bold mr-2"><?= _lang($__language,'customers__profile_heading_mobile'); ?> :</span>
                                <span class="text-muted"><?php echo $customer['phone']; ?></span>
                            </div>
                            <div class="d-flex align-items-center justify-content-between">
                                <span class="font-weight-bold mr-2"><?= _lang($__language,'customers__profile_heading_location'); ?>:</span>
                                <span class="text-muted"><?php if(!empty($customer['address'])){echo $customer['address'];}else{echo _lang($__language,'customers__profile_heading_location_placeholder');}; ?></span>
                            </div>
                        </div>
                        <!--end::Contact-->
                        <div class="statement-button">
                            <a href="<?php echo url('customers/statement/').'/'.$customer['uid']; ?>" class="btn btn-success btn-sm"><i class="flaticon-eye"></i><?= _lang($__language,'customers__profile_heading_statement'); ?> </a>
                        </div>
                    </div>
                    <!--end::Body-->
                </div>
                <!--end::Profile Card-->
            </div>
            <!--end::Aside-->
            <!--begin::Content-->
            <div class="flex-row-fluid ml-lg-8">
                <!--begin::Row-->
                <div class="row">
                    <div class="col-lg-6">
                        <!--begin::List Widget 14-->
                        <div class="card card-custom card-stretch gutter-b">
                            <!--begin::Body-->
                            <div class="card-body pt-2">
                                <!--begin::Item-->
                                <div class="d-flex flex-wrap align-items-center mb-10">
                                    <!--begin::Title-->
                                    <div class="d-flex flex-column flex-grow-1 my-lg-0 my-2 pr-3" style="display: block;width: 100%;">
                                        <a href="javascript:void(0);" class="text-dark-75 font-weight-bolder text-hover-primary font-size-h1"><?= _lang($__language,'customers__profile_heading_tazkira_scanned_copy'); ?> </a>
                                        
                                    </div>
                                    <!--end::Title-->
                                    <!--begin::Symbol-->
                                    <div class="symbol symbol-60 symbol-2by3 flex-shrink-0 mr-4">
                                        <div class="symbol-label" style="background-image: url('<?php echo image_path($customer['cnic_img']); ?>'); width: 120px; height: 120px;"></div>
                                        <a target="_blank" href="<?php echo image_path($customer['cnic_img']); ?>" class="btn btn-icon btn-sm btn-bg-light btn-icon-danger btn-hover-danger mr-2"><i class="flaticon-eye"></i></a>
                                    </div>
                                    <!--end::Symbol-->
                                    
                                </div>
                                <!--end::Item-->
                            </div>
                            <!--end::Body-->
                        </div>
                        <!--end::List Widget 14-->
                    </div>


                    <div class="col-lg-6">
                        <!--begin::List Widget 14-->
                        <div class="card card-custom card-stretch gutter-b">
                            <!--begin::Body-->
                            <div class="card-body pt-2">
                                <!--begin::Item-->
                                <div class="d-flex flex-wrap align-items-center mb-10">
                                    <!--begin::Title-->
                                    <div class="d-flex flex-column flex-grow-1 my-lg-0 my-2 pr-3" style="display: block;width: 100%;">
                                        <a href="javascript:void(0);" class="text-dark-75 font-weight-bolder text-hover-primary font-size-h1"><?= _lang($__language,'customers__profile_heading_signatue_scanned_copy'); ?></a>
                                        
                                    </div>
                                    <!--end::Title-->
                                    <!--begin::Symbol-->
                                    <div class="symbol symbol-60 symbol-2by3 flex-shrink-0 mr-4">
                                        <div class="symbol-label" style="background-image: url('<?php echo image_path($customer['signature_img']); ?>'); width: 120px; height: 120px;"></div>
                                        <a target="_blank" href="<?php echo image_path($customer['signature_img']); ?>" class="btn btn-icon btn-sm btn-bg-light btn-icon-danger btn-hover-danger mr-2"><i class="flaticon-eye"></i></a>
                                    </div>
                                    <!--end::Symbol-->
                                    
                                </div>
                                <!--end::Item-->
                            </div>
                            <!--end::Body-->
                        </div>
                        <!--end::List Widget 14-->
                    </div>

                    
                </div>
                <!--end::Row-->
            </div>
            <!--end::Content-->
        </div>
        <!--end::Profile Overview-->
    </div>
    <!--end::Container-->
</div>