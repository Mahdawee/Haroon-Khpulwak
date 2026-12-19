<!-- begin::Content--> 
<div class="content d-flex flex-column flex-column-fluid" id="kt_content">
    <!--begin::Subheader-->
    <div class="subheader py-2 py-lg-4 subheader-solid" id="kt_subheader">
        <div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
            <!--begin::Info-->
            <div class="d-flex align-items-center flex-wrap mr-2">
                <!--begin::Page Title-->
                <h5 class="text-dark font-weight-bold mt-2 mb-2 mr-5 fw-9"><a href="<?= url('/employees'); ?>" class="breadcrum-anchor"><?= _lang($__language,'employees__breadcrums_main'); ?></a></h5>
                <!--end::Page Title-->
                <!--begin::Actions-->
                <div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-4 bg-gray-200"></div>
                <span class="font-weight-bold mr-4"><?= _lang($__language,'employees__breadcrums_new'); ?></span>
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
            <div class="row custom-styling-main-wrapper">
                <div class="col-md-12">
                    <div class="card card-custom">
                        
                        <div class="card-body">
                            <form id="employees-form" action="<?php echo url('/employees/save');?>">
                                <?php echo csrf_field(); ?>
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label><?= _lang($__language,'employees__form_input_name'); ?></label>
                                            <input type="text" name="name" placeholder="<?= _lang($__language,'employees__form_input_name'); ?>" class="form-control custom-bg-input">
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label><?= _lang($__language,'employees__form_input_last_name'); ?></label>
                                            <input type="text" name="last_name" placeholder="<?= _lang($__language,'employees__form_input_last_name'); ?>" class="form-control custom-bg-input">
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label><?= _lang($__language,'employees__form_input_address'); ?></label>
                                            <input type="text" name="address" placeholder="<?= _lang($__language,'employees__form_input_address'); ?>" class="form-control custom-bg-input">
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label><?= _lang($__language,'employees__form_input_nic'); ?></label>
                                            <input type="text" name="nic" placeholder="<?= _lang($__language,'employees__form_input_nic'); ?>" class="form-control custom-bg-input">
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label><?= _lang($__language,'employees__form_input_mobile'); ?></label>
                                            <input type="text" name="mobile" placeholder="<?= _lang($__language,'employees__form_input_mobile'); ?>" class="form-control custom-bg-input">
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label><?= _lang($__language,'employees__form_input_position'); ?></label>
                                            <input type="text" name="position" placeholder="<?= _lang($__language,'employees__form_input_position'); ?>" class="form-control custom-bg-input">
                                        </div>
                                    </div>
                                    
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label><?= _lang($__language,'employees__form_input_currency'); ?></label>
                                            <select class="chosen-select form-control customSelect" name="currency">
                                                <option value=""><?= _lang($__language,'employees__form_input_currency'); ?></option>
                                                <?php foreach($currencies as $currency):?>
                                                <option value="<?php echo $currency['uid']; ?>"><?php echo $currency['name']; ?></option>
                                            <?php endforeach;?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label><?= _lang($__language,'employees__form_input_salary'); ?></label>
                                            <input type="text" name="salary" placeholder="<?= _lang($__language,'employees__form_input_salary'); ?>" class="form-control custom-bg-input">
                                        </div>
                                    </div>

                                    <div class="col-md-4 <?php if(empty($main_employee)){echo 'pointer-none';}?>">
                                        <div class="form-group">
                                            <label><?= _lang($__language,'employees__form_input_parent'); ?></label>
                                            <select class="chosen-select form-control customSelect" name="parent">
                                                <option value=""><?= _lang($__language,'employees__form_input_parent'); ?></option>
                                                <?php if(empty($main_employee)){?>
                                                    <option selected="" value="main"><?= _lang($__language,'employees__form_input_parent_main'); ?></option>
                                                <?php } ?>
                                                <?php foreach($employees as $row){?>
                                                    <option value="<?= $row['uid']; ?>"><?= $row['name']; ?></option>
                                                <?php } ?>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label><?= _lang($__language,'employees__form_input_image'); ?></label>
                                            <div class="body" style="padding: 0;">
                                                <input type="file" class="dropify" name="image">
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label><?= _lang($__language,'employees__form_input_doc'); ?></label>
                                            <div class="body" style="padding: 0;">
                                                <input type="file" class="dropify" name="document">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-12 text-right">
                                        <div class="form-group">                             
                                            <button class="btn btn-success btn-shadow font-weight-bold" type="submit">
                                                <span class="svg-icon svg-icon-white svg-icon-2x"><!--begin::Svg Icon | path:C:\wamp64\www\keenthemes\themes\metronic\theme\html\demo1\dist/../src/media/svg/icons\Code\Plus.svg--><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                                    <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                        <rect x="0" y="0" width="24" height="24"/>
                                                        <circle fill="#000000" opacity="0.3" cx="12" cy="12" r="10"/>
                                                        <path d="M11,11 L11,7 C11,6.44771525 11.4477153,6 12,6 C12.5522847,6 13,6.44771525 13,7 L13,11 L17,11 C17.5522847,11 18,11.4477153 18,12 C18,12.5522847 17.5522847,13 17,13 L13,13 L13,17 C13,17.5522847 12.5522847,18 12,18 C11.4477153,18 11,17.5522847 11,17 L11,13 L7,13 C6.44771525,13 6,12.5522847 6,12 C6,11.4477153 6.44771525,11 7,11 L11,11 Z" fill="#000000"/>
                                                    </g>
                                                </svg><!--end::Svg Icon--></span>
                                                <?= _lang($__language,'employees__form_input_save_button'); ?>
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
<!--end::Content