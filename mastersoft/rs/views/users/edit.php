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
                <span class="font-weight-bold mr-4"><?= _lang($__language,'users__breadcrums_edit'); ?></span>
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
                            <form id="user-form" action="<?php echo url('/users/update').'/'.$user['uid'];?>">
                                <?php echo csrf_field(); ?>
                                <div class="row clearfix">
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label><?= _lang($__language,'users__form_input_name'); ?></label>
                                            <input type="text" name="name" placeholder="<?= _lang($__language,'users__form_input_name_placeholder'); ?>" class="form-control custom-bg-input" value="<?= $user['name']; ?>">
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label><?= _lang($__language,'users__form_input_username'); ?></label>
                                            <input type="text" name="username" placeholder="<?= _lang($__language,'users__form_input_username_placeholder'); ?>" class="form-control custom-bg-input" value="<?= $user['username']; ?>">
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label><?= _lang($__language,'users__form_input_password'); ?></label>
                                            <input type="password" name="update_password" placeholder="<?= _lang($__language,'users__form_input_password_placeholder'); ?>" class="form-control custom-bg-input" value="" autocomplete="off">
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label><?= _lang($__language,'users__form_input_language'); ?></label>                                
                                            <select class="chosen-select form-control customSelect" name="language">
                                                <option value=""><?= _lang($__language,'users__form_input_language_placeholder'); ?></option>
                                                <?php foreach($languages as $language):?>
                                                <option <?php if($user['language'] == $language['uid']){echo "selected='selected'";}?> value="<?= $language['uid']; ?>"><?= $language['name']; ?></option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="row clearfix">
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label><?= _lang($__language,'users__form_input_user_role'); ?></label>                                
                                            <select class="chosen-select form-control customSelect" name="role">
                                                <option value=""><?= _lang($__language,'users__form_input_user_role_placeholder'); ?></option>
                                                <option <?php if($user['role'] == 'admin'){echo "selected='selected'";}?> value="admin"><?= _lang($__language,'users__form_input_user_role_admin'); ?></option>
                                                <option <?php if($user['role'] == 'user'){echo "selected='selected'";}?> value="user"><?= _lang($__language,'users__form_input_user_role_normal'); ?></option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label><?= _lang($__language,'users__form_input_user_type'); ?></label>                                
                                            <select class="chosen-select form-control customSelect" name="list_type">
                                                <option value=""><?= _lang($__language,'users__form_input_user_type_placeholder'); ?></option>
                                                <option <?php if($user['list_type'] == 'white_list'){echo "selected='selected'";}?> value="white_list"><?= _lang($__language,'users__form_input_user_type_white'); ?></option>
                                                <option <?php if($user['list_type'] == 'black_list'){echo "selected='selected'";}?> value="black_list"><?= _lang($__language,'users__form_input_user_type_mix'); ?></option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label><?= _lang($__language,'users__form_input_branch'); ?></label>                                
                                            <select class="chosen-select form-control customSelect" name="branch_id">
                                                <option value=""><?= _lang($__language,'users__form_input_branch_placeholder'); ?></option>
                                                <?php foreach($branches as $branch):?>
                                                <option <?php if($user['branch_id'] == $branch['uid']){echo "selected='selected'";}?> value="<?= $branch['uid']; ?>"><?= $branch['name']; ?></option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="radio-inline" style="margin-top: 30px;">
                                            <label class="radio radio-accent radio-success">
                                            <input type="radio" name="status" id="active" value="active" <?php if($user['status'] == 'active'){echo "checked";}?>>
                                            <span></span><?= _lang($__language,'users__form_input_status_active'); ?> </label>
                                            <label class="radio radio-accent radio-danger">
                                            <input type="radio" name="status" id="in_active" value="in_active" <?php if($user['status'] == 'in_active'){echo "checked";}?>>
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
                                                        <input type="checkbox" name="user_access[]" class="user-roles-rights-checkbox" <?php if (in_array($right, $rolesArray)){ echo 'checked="checked"'; } ?> value="<?= $right; ?>">
                                                        <span class="checkbox-border-success"></span><?= _lang($__language,'roles__form_right_'.$right); ?></label>
                                                    </div>
                                                </div>
                                                <?php } ?>
                                            </div>
                                        </div>
                                    <?php } ?>
                                    </div>
                                

                                <div class="row clearfix">
                                    <div class="col-md-12 text-right">
                                        <div class="form-group">                             
                                            <button class="btn btn-success btn-shadow font-weight-bold" type="submit">
                                                <span class="svg-icon">
                                                    <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                                        <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                            <rect x="0" y="0" width="24" height="24"/>
                                                            <path d="M3,13.5 L19,12 L3,10.5 L3,3.7732928 C3,3.70255344 3.01501031,3.63261921 3.04403925,3.56811047 C3.15735832,3.3162903 3.45336217,3.20401298 3.70518234,3.31733205 L21.9867539,11.5440392 C22.098181,11.5941815 22.1873901,11.6833905 22.2375323,11.7948177 C22.3508514,12.0466378 22.2385741,12.3426417 21.9867539,12.4559608 L3.70518234,20.6826679 C3.64067359,20.7116969 3.57073936,20.7267072 3.5,20.7267072 C3.22385763,20.7267072 3,20.5028496 3,20.2267072 L3,13.5 Z" fill="#000000"/>
                                                        </g>
                                                    </svg>
                                                </span>
                                                <?= _lang($__language,'users__form_input_update_button'); ?>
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