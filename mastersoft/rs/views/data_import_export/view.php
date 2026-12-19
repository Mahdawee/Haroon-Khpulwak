
<!-- begin::Content--> 
<div class="content d-flex flex-column flex-column-fluid" id="kt_content">
    <div class="subheader py-2 py-lg-4 subheader-solid" id="kt_subheader">
        <div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
            <!--begin::Info-->
            <div class="d-flex align-items-center flex-wrap mr-2">
                <!--begin::Page Title-->
                <h5 class="text-dark font-weight-bold mt-2 mb-2 mr-5 fw-9"><?= _lang($__language,'data_import_export__breadcrums_main'); ?></h5>
                <!--end::Page Title-->
                <!--begin::Actions-->
                <div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-4 bg-gray-200"></div>
                <span class="font-weight-bold mr-4"><?= _lang($__language,'data_import_export__title'); ?></span>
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

                <div class="col-md-6">
                    <div class="card card-custom gutter-b" style="min-height: 350px; margin-top: 30px;">
                        <div class="card-header bg-light-dark">
                            <div class="card-title">
                                <h3 class="card-label"><?= _lang($__language,'data_import_export__title_export_data'); ?></h3>
                            </div>
                        </div>
                        <div class="card-body">
                            <h4><?= _lang($__language,'data_import_export__title_export_click_button_text'); ?></h4>
                            <span class="text-danger" style="font-size: 11px !important;"><?= _lang($__language,'data_import_export__title_export_click_info_text'); ?></span>
                            <br>
                            <br>
                            <br>
                            <?php

                                $file_url = url('/data-import-export/download-file');
                                if(is_file('assets/query/db_query.txt'))
                                {
                                    $file_exist = 'yes';
                                }
                                else
                                {
                                    $file_exist = 'no';
                                }

                            ?>
                            <a href="<?= $file_url; ?>" class="btn btn-light-dark btn-lg data-import-btn"><i class="flaticon2-download"></i><?= _lang($__language,'data_import_export__title_export_button'); ?></a>
                            <br>
                            <?php if($file_exist == 'no'){?>
                                <span class="text-danger data-import-btn-mesaage-span" style="font-size: 11px !important;"><?= _lang($__language,'data_import_export__title_export_no_data_exist'); ?></span>
                            <?php } ?>
                        </div>
                    </div>
                </div>


                <div class="col-md-6">
                    <div class="card card-custom gutter-b" style="min-height: 350px; margin-top: 30px;">
                        <div class="card-header bg-light-dark">
                            <div class="card-title">
                                <h3 class="card-label"><?= _lang($__language,'data_import_export__title_import_data'); ?></h3>
                            </div>
                        </div>
                        <div class="card-body">
                            <h4><?= _lang($__language,'data_import_export__title_import_upload_file_text'); ?></h4>
                            <form id="import-file-form" action="<?php echo url('/data-import-export/save'); ?>">
                                <div class="row">
                                    <div class="col-md-12 mt-8">
                                        <div class="form-group">
                                            <input type="file" name="import_file" class="form-control">
                                        </div>
                                    </div>

                                    <div class="col-md-12">
                                        <div class="form-group">                             
                                            <input type="submit" class="btn btn-light-dark btn-lg" value="<?= _lang($__language,'data_import_export__title_import_button'); ?>" />
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>


            </div>
            
            <!--end::Dashboard-->
        </div>
        <!--end::Container-->
    </div>
    <!--end::Entry-->
</div>