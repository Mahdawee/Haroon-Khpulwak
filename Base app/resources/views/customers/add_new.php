<!-- begin::Content--> 
<div class="content d-flex flex-column flex-column-fluid" id="kt_content">
    <!--begin::Subheader-->
    <div class="subheader py-2 py-lg-4 subheader-solid" id="kt_subheader">
        <div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
            <!--begin::Info-->
            <div class="d-flex align-items-center flex-wrap mr-2">
                <!--begin::Page Title-->
                <h5 class="text-dark font-weight-bold mt-2 mb-2 mr-5 fw-9"><a href="<?= url('/customers'); ?>" class="breadcrum-anchor"><?= _lang($__language,'customers__breadcrums_main'); ?></a></h5>
                <!--end::Page Title-->
                <!--begin::Actions-->
                <div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-4 bg-gray-200"></div>
                <span class="font-weight-bold mr-4"><?= _lang($__language,'customers__breadcrums_new'); ?></span>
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
                            <form id="customer-form" action="<?php echo url('/customers/save');?>" autocomplete="off">
                                <?php echo csrf_field(); ?>
                                <div class="row">
                                    
                                    <div class="col-md-3 mt-2">
                                        <div class="form-group">
                                            <label><?= _lang($__language,'customers__form_input_name'); ?></label>                                
                                            <input type="text" class="form-control custom-bg-input" placeholder="<?= _lang($__language,'customers__form_input_name_placeholder'); ?>" name="firstname" />
                                        </div>
                                    </div>

                                    <div class="col-md-3 mt-2">
                                        <div class="form-group">
                                            <label><?= _lang($__language,'customers__form_input_last_name'); ?></label>                                
                                            <input type="text" class="form-control custom-bg-input" placeholder="<?= _lang($__language,'customers__form_input_last_name_placeholder'); ?>" name="lastname" />
                                        </div>
                                    </div>

                                    <div class="col-md-3 mt-2">
                                        <div class="form-group">
                                            <label><?= _lang($__language,'customers__form_input_mobile'); ?></label>                                
                                            <input type="text" class="form-control custom-bg-input" placeholder="<?= _lang($__language,'customers__form_input_mobile_placeholder'); ?>" name="phone" />
                                        </div>
                                    </div>

                                    <div class="col-md-3 mt-2">
                                        <div class="form-group">
                                            <label><?= _lang($__language,'customers__form_input_whatsapp'); ?></label>                                
                                            <input type="text" class="form-control custom-bg-input" placeholder="<?= _lang($__language,'customers__form_input_whatsapp_placeholder'); ?>" name="whatsapp" />
                                        </div>
                                    </div>

                                    <div class="col-md-3 mt-2">
                                        <div class="form-group">
                                            <label><?= _lang($__language,'customers__form_input_email'); ?></label>                                
                                            <input type="text" class="form-control custom-bg-input" placeholder="<?= _lang($__language,'customers__form_input_email_placeholder'); ?>" name="email" />
                                        </div>
                                    </div>

                                    <div class="col-md-3 mt-2">
                                        <div class="form-group">
                                            <label><?= _lang($__language,'customers__form_input_account'); ?></label>                                
                                            <input type="text" class="form-control custom-bg-input" placeholder="<?= _lang($__language,'customers__form_input_account_placeholder'); ?>" name="account" value="<?= $account; ?>" />
                                        </div>
                                    </div>

                                    <div class="col-md-3 mt-2">
                                        <div class="form-group">
                                            <label><?= _lang($__language,'customers__form_input_address'); ?></label>
                                            <input type="text" class="form-control custom-bg-input" placeholder="<?= _lang($__language,'customers__form_input_address_placeholder'); ?>" name="address" />
                                        </div>
                                    </div>

                                    <div class="col-md-3 mt-2">
                                        <div class="form-group">
                                            <label><?= _lang($__language,'customers__form_input_type'); ?></label>
                                            <select class="chosen-select form-control customSelect form-custom-select" name="type">
                                                <option value=""><?= _lang($__language,'customers__form_input_type_placeholder'); ?></option>
                                                <option value="bank"><?= _lang($__language,'customers__form_input_type_bank'); ?></option>
                                                <option value="sarafy"><?= _lang($__language,'customers__form_input_type_sarafy'); ?></option>
                                                <option value="branch"><?= _lang($__language,'customers__form_input_type_branch'); ?></option>
                                                <option value="customer"><?= _lang($__language,'customers__form_input_type_customer'); ?></option>
                                            </select>
                                        </div>
                                    </div>

                                    </div>


                                <div class="row">
                                    <div class="col-md-3 mt-2">
                                        <div class="form-group">
                                            <label><?= _lang($__language,'customers__form_input_give_statement_access'); ?></label>
                                            <select class="chosen-select form-control customSelect form-custom-select" name="statement_access">
                                                <option value="no"><?= _lang($__language,'customers__form_input_give_statement_access_no'); ?></option>
                                                <option value="yes"><?= _lang($__language,'customers__form_input_give_statement_access_yes'); ?></option>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-md-3 mt-4 access_row pointer-none">
                                        <div class="form-group">
                                            <label><?= _lang($__language,'customers__form_input_username'); ?></label>
                                            <input type="text" class="form-control custom-bg-input" placeholder="<?= _lang($__language,'customers__form_input_username_placeholder'); ?>" name="username" />
                                        </div>
                                    </div>
                                    <div class="col-md-3 mt-4 access_row pointer-none">
                                        <div class="form-group">
                                            <label><?= _lang($__language,'customers__form_input_password'); ?></label>
                                            <input type="password" class="form-control custom-bg-input" placeholder="<?= _lang($__language,'customers__form_input_password_placeholder'); ?>" name="password" />
                                        </div>
                                    </div>
                                    <div class="col-md-3 mt-4 access_row pointer-none">
                                        <div class="form-group">
                                            <label><?= _lang($__language,'customers__form_input_statement_url_login'); ?></label>
                                            <input type="text" class="form-control custom-bg-input" readonly name="login_url" style="font-size: 9px;" value="<?php echo url('/'); ?>" />
                                        </div>
                                    </div>

                                    <div class="col-md-3 mt-2">
                                        <div class="form-group">
                                            <label><?= _lang($__language,'customers__form_input_customer_attachment'); ?></label>
                                            <div class="body" style="padding: 0;">
                                                <input type="file" class="dropify" name="attachment">
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-3 mt-2">
                                        <div class="form-group">
                                            <label><?= _lang($__language,'customers__form_input_customer_image'); ?></label>
                                            <div class="body" style="padding: 0;">
                                                <input type="file" class="dropify" name="profile_img">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-3 mt-2">
                                        <div class="form-group">
                                            <label><?= _lang($__language,'customers__form_input_tazkira_scanned_copy'); ?></label>
                                            <div class="body" style="padding: 0;">
                                                <input type="file" class="dropify" name="cnic_img">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-3 mt-2">
                                        <div class="form-group">
                                            <label><?= _lang($__language,'customers__form_input_signature_scanned_copy'); ?></label>
                                            <div class="body" style="padding: 0;">
                                                <input type="file" class="dropify" name="signature_img">
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="row mb-2">
                                    <div class="col-md-12">
                                        <h3><?= _lang($__language,'customers__form_input_opening_balance'); ?></h3>
                                    </div>
                                    <?php foreach($currencies as $row){?>
                                        <div class="col-md-6 mt-2">
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <div>
                                                        <label class="form-label"><?= ucfirst($row['name']).' '._lang($__language,'customers__form_input_opening_balance_debit'); ?></label>
                                                        <input type="text" class="form-control" name="debit_<?= $row['uid']; ?>" placeholder="<?= _lang($__language,'customers__form_input_opening_balance_debit'); ?>">
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div>
                                                        <label class="form-label"><?= ucfirst($row['name']).' '._lang($__language,'customers__form_input_opening_balance_credit'); ?></label>
                                                        <input type="text" class="form-control" name="credit_<?= $row['uid']; ?>" placeholder="<?= _lang($__language,'customers__form_input_opening_balance_credit'); ?>">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    <?php } ?>
                                </div>

                                <div class="row">
                                    <div class="col-md-12 text-right">
                                        <a class="btn btn-danger btn-shadow font-weight-bold url-elem" href="<?php echo url('/customers'); ?>"><?= _lang($__language,'customers__form_input_cancel_button'); ?></a>
                                        <button class="btn btn-success btn-shadow font-weight-bold" type="submit">
                                            <span class="svg-icon svg-icon-white svg-icon-2x"><!--begin::Svg Icon | path:C:\wamp64\www\keenthemes\themes\metronic\theme\html\demo1\dist/../src/media/svg/icons\Code\Plus.svg--><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                                <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                    <rect x="0" y="0" width="24" height="24"/>
                                                    <circle fill="#000000" opacity="0.3" cx="12" cy="12" r="10"/>
                                                    <path d="M11,11 L11,7 C11,6.44771525 11.4477153,6 12,6 C12.5522847,6 13,6.44771525 13,7 L13,11 L17,11 C17.5522847,11 18,11.4477153 18,12 C18,12.5522847 17.5522847,13 17,13 L13,13 L13,17 C13,17.5522847 12.5522847,18 12,18 C11.4477153,18 11,17.5522847 11,17 L11,13 L7,13 C6.44771525,13 6,12.5522847 6,12 C6,11.4477153 6.44771525,11 7,11 L11,11 Z" fill="#000000"/>
                                                </g>
                                            </svg><!--end::Svg Icon--></span>
                                            <?= _lang($__language,'customers__form_input_save_button'); ?>
                                        </button>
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