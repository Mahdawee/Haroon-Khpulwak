<!-- begin::Content--> 
<div class="content d-flex flex-column flex-column-fluid" id="kt_content">
    <!--begin::Subheader-->
    <div class="subheader py-2 py-lg-4 subheader-solid" id="kt_subheader">
        <div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
            <!--begin::Info-->
            <div class="d-flex align-items-center flex-wrap mr-2">
                <!--begin::Page Title-->
                <h5 class="text-dark font-weight-bold mt-2 mb-2 mr-5 fw-9"><a href="<?= url('/users'); ?>" class="breadcrum-anchor"><?= _lang($__language,'users__breadcrums_main'); ?></a></h5>
                <!--end::Page Title-->
                <!--begin::Actions-->
                <div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-4 bg-gray-200"></div>
                <span class="font-weight-bold mr-4"><?= _lang($__language,'users__breadcrums_new'); ?></span>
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
                            <form id="user-form" action="<?php echo url('/users/save');?>">
                                <?php echo csrf_field(); ?>
                                <div class="row">
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label><?= _lang($__language,'users__form_input_name'); ?></label>
                                            <input type="text" name="name" placeholder="<?= _lang($__language,'users__form_input_name_placeholder'); ?>" class="form-control custom-bg-input">
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label><?= _lang($__language,'users__form_input_username'); ?></label>
                                            <input type="text" name="username" placeholder="<?= _lang($__language,'users__form_input_username_placeholder'); ?>" class="form-control custom-bg-input">
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label><?= _lang($__language,'users__form_input_password'); ?></label>
                                            <input type="password" name="password" placeholder="<?= _lang($__language,'users__form_input_password_placeholder'); ?>" class="form-control custom-bg-input">
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label><?= _lang($__language,'users__form_input_language'); ?></label>                                
                                            <select class="chosen-select form-control customSelect" name="language">
                                                <option value=""><?= _lang($__language,'users__form_input_language_placeholder'); ?></option>
                                                <?php foreach($languages as $language):?>
                                                <option value="<?= $language['uid']; ?>"><?= $language['name']; ?></option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label><?= _lang($__language,'users__form_input_user_role'); ?></label>                                
                                            <select class="chosen-select form-control customSelect" name="role">
                                                <option value=""><?= _lang($__language,'users__form_input_user_role_placeholder'); ?></option>
                                                <option value="admin"><?= _lang($__language,'users__form_input_user_role_admin'); ?></option>
                                                <option value="user"><?= _lang($__language,'users__form_input_user_role_normal'); ?></option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label><?= _lang($__language,'users__form_input_user_type'); ?></label>                                
                                            <select class="chosen-select form-control customSelect" name="list_type">
                                                <option value=""><?= _lang($__language,'users__form_input_user_type_placeholder'); ?></option>
                                                <option value="white_list"><?= _lang($__language,'users__form_input_user_type_white'); ?></option>
                                                <option value="black_list"><?= _lang($__language,'users__form_input_user_type_mix'); ?></option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label><?= _lang($__language,'users__form_input_branch'); ?></label>                                
                                            <select class="chosen-select form-control customSelect" name="branch_id">
                                                <option value=""><?= _lang($__language,'users__form_input_branch_placeholder'); ?></option>
                                                <?php foreach($branches as $branch):?>
                                                <option value="<?= $branch['uid']; ?>"><?= $branch['name']; ?></option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="radio-inline" style="margin-top: 30px;">
                                            <label class="radio radio-accent radio-success">
                                            <input type="radio" name="status" id="active" value="active" checked>
                                            <span></span><?= _lang($__language,'users__form_input_status_active'); ?> </label>
                                            <label class="radio radio-accent radio-danger">
                                            <input type="radio" name="status" id="in_active" value="in_active">
                                            <span></span><?= _lang($__language,'users__form_input_status_disable'); ?></label>
                                        </div>
                                    </div>
                                </div>


                                <?php $app_rights = app_rights(); ?>
                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="checkbox-rights-wrapper p-1">
                                                <div class="checkbox-inline">
                                                    <label class="checkbox checkbox-success">
                                                    <input type="checkbox" name="role_check_all" class="user-roles-rights-checkbox">
                                                    <span class="checkbox-border-success"></span><?= _lang($__language,'roles__form_module_title_check_all'); ?></label>
                                                </div>
                                            </div>
                                        </div>
                                    <?php foreach($app_rights as $module => $module_rights){ ?>
                                        <div class="col-md-4 mb-4">
                                            <div class="list-group">
                                                <label class="list-group-item bg-success text-white">
                                                    <?= _lang($__language,'roles__form_module_title_'.$module); ?>
                                                </label>

                                                <?php foreach($module_rights as $right){ ?>
                                                <div class="checkbox-rights-wrapper p-1">
                                                    <div class="checkbox-inline">
                                                        <label class="checkbox checkbox-success">
                                                        <input type="checkbox" name="user_access[]" class="user-roles-rights-checkbox" value="<?= $right; ?>">
                                                        <span class="checkbox-border-success"></span><?= _lang($__language,'roles__form_right_'.$right); ?></label>
                                                    </div>
                                                </div>
                                                <?php } ?>
                                            </div>
                                        </div>
                                    <?php } ?>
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
                                                <?= _lang($__language,'users__form_input_save_button'); ?>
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