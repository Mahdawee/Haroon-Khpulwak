<!-- begin::Content--> 
<div class="content d-flex flex-column flex-column-fluid" id="kt_content">
    <!--begin::Subheader-->
    <div class="subheader py-2 py-lg-4 subheader-solid" id="kt_subheader">
        <div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
            <!--begin::Info-->
            <div class="d-flex align-items-center flex-wrap mr-2">
                <!--begin::Page Title-->
                <h5 class="text-dark font-weight-bold mt-2 mb-2 mr-5 fw-9"><a href="<?= url('/channel-users'); ?>" class="breadcrum-anchor"><?= _lang($__language,'channel_users__breadcrums_main'); ?></a></h5>
                <!--end::Page Title-->
                <!--begin::Actions-->
                <div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-4 bg-gray-200"></div>
                <span class="font-weight-bold mr-4"><?= _lang($__language,'channel_users__breadcrums_new'); ?></span>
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
                            <form id="channel-user-form" action="<?php echo url('/channel-users/save');?>">
                                <?php echo csrf_field(); ?>
                                <div class="row">
                                    <div class="col-md-2 p-1">
                                        <div class="form-group">
                                            <label><?= _lang($__language,'channel_users__form_input_name'); ?></label>
                                            <input type="text" name="name" placeholder="<?= _lang($__language,'channel_users__form_input_name_placeholder'); ?>" class="form-control">
                                        </div>
                                    </div>
                                    <div class="col-md-2 p-1">
                                        <div class="form-group">
                                            <label><?= _lang($__language,'channel_users__form_input_username'); ?></label>
                                            <input type="text" name="username" placeholder="<?= _lang($__language,'channel_users__form_input_username_placeholder'); ?>" class="form-control">
                                        </div>
                                    </div>
                                    <div class="col-md-2 p-1">
                                        <div class="form-group">
                                            <label><?= _lang($__language,'channel_users__form_input_password'); ?></label>
                                            <input type="password" name="password" placeholder="<?= _lang($__language,'channel_users__form_input_password_placeholder'); ?>" class="form-control">
                                        </div>
                                    </div>
                                    <div class="col-md-2 p-1">
                                        <div class="form-group">
                                            <label><?= _lang($__language,'channel_users__form_input_language'); ?></label>                                
                                            <select class="chosen-select form-control customSelect" name="language">
                                                <option value=""><?= _lang($__language,'channel_users__form_input_language_placeholder'); ?></option>
                                                <?php foreach($languages as $language):?>
                                                <option value="<?= $language['uid']; ?>"><?= $language['name']; ?></option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="radio-inline" style="margin-top: 30px;">
                                            <label class="radio radio-accent radio-success">
                                            <input type="radio" name="status" id="active" value="active" checked>
                                            <span></span><?= _lang($__language,'channel_users__form_input_status_active'); ?> </label>
                                            <label class="radio radio-accent radio-danger">
                                            <input type="radio" name="status" id="in_active" value="in_active">
                                            <span></span><?= _lang($__language,'channel_users__form_input_status_disable'); ?></label>
                                        </div>
                                    </div>
                                </div>

                                <!-- User Access Accordian Tab -->
                                <div class="row" style="margin: 10px 0px;">
                                    <div class="col-md-12">
                                        <!--begin::Accordion-->
                                        <div class="accordion accordion-toggle-arrow" id="user_access_main">
                                            <div class="card">
                                                <div class="card-header bg-dark" >
                                                    <div class="card-title collapsed" data-toggle="collapse" data-target="#manage_users_acc_1" style="color: #fff; font-weight: 800; font-size: 18px;"><?= _lang($__language,'channel_users__rights_section_title'); ?> </div>
                                                </div>
                                                <div id="manage_users_acc_1" class="collapse" data-parent="#user_access_main">
                                                    <div class="card-body">
                                                        <div class="row">
                                                            <div class="col-md-6">
                                                                <div class="accordion accordion-toggle-arrow" id="channel_user_profile">
                                                                    <div class="card">
                                                                        <div class="card-header bg-dark">
                                                                            <div class="card-title collapsed" data-toggle="collapse" data-target="#channel_profile_pannel" style="color: #fff; font-weight: 800; font-size: 14px;"><?= _lang($__language,'channel_users__rights_module_title_profile'); ?></div>
                                                                        </div>
                                                                        <div id="channel_profile_pannel" class="collapse" data-parent="#channel_user_profile">
                                                                            <div class="card-body">
                                                                                <div class="checkbox-inline">
                                                                                    <label style="width: 90px;" class="checkbox checkbox-outline checkbox-success">
                                                                                    <input type="checkbox" name="user_access[]" value="channel_profile_view">
                                                                                    <span></span><?= _lang($__language,'channel_users__rights_section_access_view'); ?></label>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            <div class="col-md-6">
                                                                <div class="accordion accordion-toggle-arrow" id="sent_hawala_rights">
                                                                    <div class="card">
                                                                        <div class="card-header bg-dark">
                                                                            <div class="card-title collapsed" data-toggle="collapse" data-target="#sent_hawala_access" style="color: #fff; font-weight: 800; font-size: 14px;"><?= _lang($__language,'channel_users__rights_module_title_sent_hawala'); ?></div>
                                                                        </div>
                                                                        <div id="sent_hawala_access" class="collapse" data-parent="#sent_hawala_rights">
                                                                            <div class="card-body">
                                                                                <div class="checkbox-inline">
                                                                                    <label style="width: 90px;" class="checkbox checkbox-outline checkbox-success">
                                                                                    <input type="checkbox" name="user_access[]" value="channel_sent_hawala_view">
                                                                                    <span></span><?= _lang($__language,'channel_users__rights_section_access_view'); ?></label>

                                                                                    <label style="width: 90px;" class="checkbox checkbox-outline checkbox-success">
                                                                                    <input type="checkbox" name="user_access[]" value="channel_sent_hawala_add">
                                                                                    <span></span><?= _lang($__language,'channel_users__rights_section_access_add'); ?></label>

                                                                                    <label style="width: 90px;" class="checkbox checkbox-outline checkbox-success">
                                                                                    <input type="checkbox" name="user_access[]" value="channel_sent_hawala_edit">
                                                                                    <span></span><?= _lang($__language,'channel_users__rights_section_access_edit'); ?></label>

                                                                                    <label style="width: 90px;" class="checkbox checkbox-outline checkbox-success">
                                                                                    <input type="checkbox" name="user_access[]" value="channel_sent_hawala_delete">
                                                                                    <span></span><?= _lang($__language,'channel_users__rights_section_access_delete'); ?></label>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>


                                                            <div class="col-md-6">
                                                                <div class="accordion accordion-toggle-arrow" id="received_hawala_rights">
                                                                    <div class="card">
                                                                        <div class="card-header bg-dark">
                                                                            <div class="card-title collapsed" data-toggle="collapse" data-target="#received_hawala_access" style="color: #fff; font-weight: 800; font-size: 14px;"><?= _lang($__language,'channel_users__rights_module_title_received_hawala'); ?></div>
                                                                        </div>
                                                                        <div id="received_hawala_access" class="collapse" data-parent="#received_hawala_rights">
                                                                            <div class="card-body">
                                                                                <div class="checkbox-inline">
                                                                                    <label style="width: 90px;" class="checkbox checkbox-outline checkbox-success">
                                                                                    <input type="checkbox" name="user_access[]" value="channel_received_hawala_view">
                                                                                    <span></span><?= _lang($__language,'channel_users__rights_section_access_view'); ?></label>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            <div class="col-md-6">
                                                                <div class="accordion accordion-toggle-arrow" id="my_ledger_rights">
                                                                    <div class="card">
                                                                        <div class="card-header bg-dark">
                                                                            <div class="card-title collapsed" data-toggle="collapse" data-target="#my_ledger_access" style="color: #fff; font-weight: 800; font-size: 14px;"><?= _lang($__language,'channel_users__rights_module_title_my_ledger'); ?></div>
                                                                        </div>
                                                                        <div id="my_ledger_access" class="collapse" data-parent="#my_ledger_rights">
                                                                            <div class="card-body">
                                                                                <div class="checkbox-inline">
                                                                                    <label style="width: 90px;" class="checkbox checkbox-outline checkbox-success">
                                                                                    <input type="checkbox" name="user_access[]" value="channel_my_ledger_view">
                                                                                    <span></span><?= _lang($__language,'channel_users__rights_section_access_view'); ?></label>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            <div class="col-md-6">
                                                                <div class="accordion accordion-toggle-arrow" id="hawala_statement_rights">
                                                                    <div class="card">
                                                                        <div class="card-header bg-dark">
                                                                            <div class="card-title collapsed" data-toggle="collapse" data-target="#hawala_statement_access" style="color: #fff; font-weight: 800; font-size: 14px;"><?= _lang($__language,'channel_users__rights_module_title_hawala_statement'); ?></div>
                                                                        </div>
                                                                        <div id="hawala_statement_access" class="collapse" data-parent="#hawala_statement_rights">
                                                                            <div class="card-body">
                                                                                <div class="checkbox-inline">
                                                                                    <label style="width: 90px;" class="checkbox checkbox-outline checkbox-success">
                                                                                    <input type="checkbox" name="user_access[]" value="channel_hawala_statement_view">
                                                                                    <span></span><?= _lang($__language,'channel_users__rights_section_access_view'); ?></label>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            <div class="col-md-6">
                                                                <div class="accordion accordion-toggle-arrow" id="hawala_statement_reports_rights">
                                                                    <div class="card">
                                                                        <div class="card-header bg-dark">
                                                                            <div class="card-title collapsed" data-toggle="collapse" data-target="#report_hawala_statement_access" style="color: #fff; font-weight: 800; font-size: 14px;"><?= _lang($__language,'channel_users__rights_module_title_hawala_report'); ?></div>
                                                                        </div>
                                                                        <div id="report_hawala_statement_access" class="collapse" data-parent="#hawala_statement_reports_rights">
                                                                            <div class="card-body">
                                                                                <div class="checkbox-inline">
                                                                                    <label style="width: 90px;" class="checkbox checkbox-outline checkbox-success">
                                                                                    <input type="checkbox" name="user_access[]" value="channel_hawala_report_view">
                                                                                    <span></span><?= _lang($__language,'channel_users__rights_section_access_view'); ?></label>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            <div class="col-md-6">
                                                                <div class="accordion accordion-toggle-arrow" id="users_rights">
                                                                    <div class="card">
                                                                        <div class="card-header bg-dark">
                                                                            <div class="card-title collapsed" data-toggle="collapse" data-target="#users_access" style="color: #fff; font-weight: 800; font-size: 14px;"><?= _lang($__language,'channel_users__rights_module_title_users'); ?></div>
                                                                        </div>
                                                                        <div id="users_access" class="collapse" data-parent="#users_rights">
                                                                            <div class="card-body">
                                                                                <div class="checkbox-inline">
                                                                                    <label style="width: 90px;" class="checkbox checkbox-outline checkbox-success">
                                                                                    <input type="checkbox" name="user_access[]" value="channel_users_view">
                                                                                    <span></span><?= _lang($__language,'channel_users__rights_section_access_view'); ?></label>

                                                                                    <label style="width: 90px;" class="checkbox checkbox-outline checkbox-success">
                                                                                    <input type="checkbox" name="user_access[]" value="channel_users_add">
                                                                                    <span></span><?= _lang($__language,'channel_users__rights_section_access_add'); ?></label>

                                                                                    <label style="width: 90px;" class="checkbox checkbox-outline checkbox-success">
                                                                                    <input type="checkbox" name="user_access[]" value="channel_users_edit">
                                                                                    <span></span><?= _lang($__language,'channel_users__rights_section_access_edit'); ?></label>

                                                                                    <label style="width: 90px;" class="checkbox checkbox-outline checkbox-success">
                                                                                    <input type="checkbox" name="user_access[]" value="channel_users_delete">
                                                                                    <span></span><?= _lang($__language,'channel_users__rights_section_access_delete'); ?></label>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            <div class="col-md-6">
                                                                <div class="accordion accordion-toggle-arrow" id="transaction_rights">
                                                                    <div class="card">
                                                                        <div class="card-header bg-dark">
                                                                            <div class="card-title collapsed" data-toggle="collapse" data-target="#transactions_access" style="color: #fff; font-weight: 800; font-size: 14px;"><?= _lang($__language,'channel_users__rights_module_title_transactions'); ?></div>
                                                                        </div>
                                                                        <div id="transactions_access" class="collapse" data-parent="#transaction_rights">
                                                                            <div class="card-body">
                                                                                <div class="checkbox-inline">
                                                                                    <label style="width: 90px;" class="checkbox checkbox-outline checkbox-success">
                                                                                    <input type="checkbox" name="user_access[]" value="channel_transactions_view">
                                                                                    <span></span><?= _lang($__language,'channel_users__rights_section_access_view'); ?></label>

                                                                                    <label style="width: 90px;" class="checkbox checkbox-outline checkbox-success">
                                                                                    <input type="checkbox" name="user_access[]" value="channel_transactions_add">
                                                                                    <span></span><?= _lang($__language,'channel_users__rights_section_access_add'); ?></label>

                                                                                    <label style="width: 90px;" class="checkbox checkbox-outline checkbox-success">
                                                                                    <input type="checkbox" name="user_access[]" value="channel_transactions_edit">
                                                                                    <span></span><?= _lang($__language,'channel_users__rights_section_access_edit'); ?></label>

                                                                                    <label style="width: 90px;" class="checkbox checkbox-outline checkbox-success">
                                                                                    <input type="checkbox" name="user_access[]" value="channel_transactions_delete">
                                                                                    <span></span><?= _lang($__language,'channel_users__rights_section_access_delete'); ?></label>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            <div class="col-md-6">
                                                                <div class="accordion accordion-toggle-arrow" id="balance_right">
                                                                    <div class="card">
                                                                        <div class="card-header bg-dark">
                                                                            <div class="card-title collapsed" data-toggle="collapse" data-target="#balance_access" style="color: #fff; font-weight: 800; font-size: 14px;"><?= _lang($__language,'channel_users__rights_module_title_balance_sheet'); ?></div>
                                                                        </div>
                                                                        <div id="balance_access" class="collapse" data-parent="#balance_right">
                                                                            <div class="card-body">
                                                                                <div class="checkbox-inline">
                                                                                    <label style="width: 90px;" class="checkbox checkbox-outline checkbox-success">
                                                                                    <input type="checkbox" name="user_access[]" value="channel_balance_view">
                                                                                    <span></span><?= _lang($__language,'channel_users__rights_section_access_view'); ?></label>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <!--end::Accordion-->
                                        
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
                                                <?= _lang($__language,'channel_users__form_input_save_button'); ?>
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