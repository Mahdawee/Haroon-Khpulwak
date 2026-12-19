<div class="content d-flex flex-column flex-column-fluid" id="kt_content">
    <div class="subheader py-2 py-lg-4 subheader-solid" id="kt_subheader">
        <div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
            <!--begin::Info-->
            <div class="d-flex align-items-center flex-wrap mr-2">
                <!--begin::Page Title-->
                <h5 class="text-dark font-weight-bold mt-2 mb-2 mr-5 fw-9"><?= _lang($__language,'settings_synchronization__breadcrums_main'); ?></h5>
                <!--end::Page Title-->
                <!--begin::Actions-->
                <div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-4 bg-gray-200"></div>
                <span class="font-weight-bold mr-4"><?= _lang($__language,'settings_synchronization__breadcrums_synchronization'); ?></span>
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
                        <div class="card-body">
                            <div class="row" style="margin: 20px auto;">
                                <div class="col-md-12" style="text-align: center;">
                                     <h5><?= _lang($__language,'settings_synchronization__form_title_local_database_live'); ?></h5>
                                    <div class="">
                                        <a href="<?= url('/synchronization/sync?channel=local_to_live'); ?>" class="btn btn-outline-dark mr-3 sync-trigger"><i class="flaticon-upload-1"></i><?= _lang($__language,'settings_synchronization__form_input_button'); ?></a>
                                    </div>
                                </div>
                            </div>
                            <hr>
                            <div class="row" style="margin: 20px auto;">
                                <div class="col-md-12" style="text-align: center;">
                                     <h5><?= _lang($__language,'settings_synchronization__form_title_live_database_local'); ?></h5>
                                    <div class="">
                                        <a href="<?= url('/synchronization/sync?channel=live_to_local'); ?>" class="btn btn-outline-dark mr-3 sync-trigger"><i class="flaticon-upload-1"></i><?= _lang($__language,'settings_synchronization__form_input_button'); ?></a>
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



