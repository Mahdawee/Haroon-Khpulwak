<!-- begin::Content--> 
<div class="content d-flex flex-column flex-column-fluid" id="kt_content">
    <!--begin::Subheader-->
    <div class="subheader py-2 py-lg-4 subheader-solid" id="kt_subheader">
        <div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
            <!--begin::Info-->
            <div class="d-flex align-items-center flex-wrap mr-2">
                <!--begin::Page Title-->
                <h5 class="text-dark font-weight-bold mt-2 mb-2 mr-5 fw-9"><a href="<?= url('/channels'); ?>" class="breadcrum-anchor"><?= _lang($__language,'channels__breadcrums_main'); ?></a></h5>
                <!--end::Page Title-->
                <!--begin::Actions-->
                <div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-4 bg-gray-200"></div>
                <span class="font-weight-bold mr-4"><?= _lang($__language,'channels__breadcrums_new'); ?></span>
                <!-- <a href="#" class="btn btn-light-warning font-weight-bolder btn-sm">Add New</a> -->
                <!--end::Actions-->
            </div>
            <!--end::Info-->
        </div>
    </div>
    <!--end::Subheader-->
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
                            <form id="channels-form" action="<?php echo url('/channels/save');?>">
                                <?php echo csrf_field(); ?>
                                <div class="row clearfix">
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label><?= _lang($__language,'channels__form_input_name'); ?> <strong class="text-danger">*</strong></label>
                                            <input type="text" class="form-control custom-bg-input" name="name" placeholder="<?= _lang($__language,'channels__form_input_name_placeholder'); ?>">
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label><?= _lang($__language,'channels__form_input_client'); ?> <strong class="text-danger">*</strong></label>
                                            <select class="chosen-select form-control customSelect" name="account">
                                                <option value=""><?= _lang($__language,'channels__form_input_client_placeholder'); ?></option>
                                                <?php foreach($customers as $customer):?>
                                                <option value="<?php echo $customer['uid']; ?>"><?php echo $customer['account']." (".customer_name($customer['uid']).")"; ?></option>
                                            <?php endforeach;?>
                                            </select>
                                        </div>
                                    </div>
                                    <?php foreach($currencies as $row){?>
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label><?= _lang($__language,'channels__form_input_hawala_num_1').' '.$row['name']; ?> <strong class="text-danger">*</strong></label>
                                                <input type="text" class="form-control custom-bg-input" name="hawala_1_<?= $row['uid']; ?>" placeholder="<?= _lang($__language,'channels__form_input_hawala_num_1_placeholder'); ?>" value="1">
                                            </div>
                                        </div>
                                    <?php } ?>
                                    <?php foreach($currencies as $row){?>
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label><?= _lang($__language,'channels__form_input_hawala_num_2').' '.$row['name']; ?> <strong class="text-danger">*</strong></label>
                                                <input type="text" class="form-control custom-bg-input" name="hawala_2_<?= $row['uid']; ?>" placeholder="<?= _lang($__language,'channels__form_input_hawala_num_2_placeholder'); ?>" value="1">
                                            </div>
                                        </div>
                                    <?php } ?>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label><?= _lang($__language,'channels__form_input_username'); ?> <strong class="text-danger">*</strong></label>
                                            <input type="text" class="form-control custom-bg-input" name="username" placeholder="<?= _lang($__language,'channels__form_input_username_placeholder'); ?>">
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label><?= _lang($__language,'channels__form_input_password'); ?> <strong class="text-danger">*</strong></label>
                                            <input type="password" class="form-control custom-bg-input" name="password" placeholder="<?= _lang($__language,'channels__form_input_password_placeholder'); ?>">
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label><?= _lang($__language,'channels__form_input_contact'); ?></label>
                                            <input type="text" class="form-control custom-bg-input" name="contact" placeholder="<?= _lang($__language,'channels__form_input_contact_placeholder'); ?>">
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label><?= _lang($__language,'channels__form_input_banner'); ?></label>
                                            <div class="body">
                                                <input type="file" class="dropify" name="banner">
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="row clearfix mt-7">
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <button class="btn btn-success btn-shadow font-weight-bold" type="submit">
                                                <span class="svg-icon svg-icon-white svg-icon-2x"><!--begin::Svg Icon | path:C:\wamp64\www\keenthemes\themes\metronic\theme\html\demo1\dist/../src/media/svg/icons\Code\Plus.svg--><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                                    <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                        <rect x="0" y="0" width="24" height="24"/>
                                                        <circle fill="#000000" opacity="0.3" cx="12" cy="12" r="10"/>
                                                        <path d="M11,11 L11,7 C11,6.44771525 11.4477153,6 12,6 C12.5522847,6 13,6.44771525 13,7 L13,11 L17,11 C17.5522847,11 18,11.4477153 18,12 C18,12.5522847 17.5522847,13 17,13 L13,13 L13,17 C13,17.5522847 12.5522847,18 12,18 C11.4477153,18 11,17.5522847 11,17 L11,13 L7,13 C6.44771525,13 6,12.5522847 6,12 C6,11.4477153 6.44771525,11 7,11 L11,11 Z" fill="#000000"/>
                                                    </g>
                                                </svg><!--end::Svg Icon--></span>
                                                <?= _lang($__language,'channels__form_input_save_button'); ?>
                                            </button>                 
                                        </div>
                                    </div>
                                </div>
                            </form>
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