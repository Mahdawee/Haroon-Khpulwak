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
                <span class="font-weight-bold mr-4"><?= _lang($__language,'customers__breadcrums_edit'); ?></span>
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
                            <form id="customer-form" action="<?php echo url('/customers/update').'/'.$customer['uid']; ?>" autocomplete="off">
                                <?php echo csrf_field(); ?>
                                <input type="hidden" name="is_temporary" value="<?= $customer['is_temporary']; ?>">
                                <div class="row">
                                    <div class="col-md-2 custom-col">
                                        <div class="form-group">
                                            <label><?= _lang($__language,'customers__form_input_name'); ?></label>                                
                                            <input type="text" class="form-control" placeholder="<?= _lang($__language,'customers__form_input_name_placeholder'); ?>" name="firstname" value="<?= $customer['firstname']; ?>" />
                                        </div>
                                    </div>
                                    <div class="col-md-2 custom-col">
                                        <div class="form-group">
                                            <label><?= _lang($__language,'customers__form_input_last_name'); ?></label>                                
                                            <input type="text" class="form-control" placeholder="<?= _lang($__language,'customers__form_input_last_name_placeholder'); ?>" name="lastname" value="<?= $customer['lastname']; ?>"/>
                                        </div>
                                    </div>
                                    <div class="col-md-2 custom-col">
                                        <div class="form-group">
                                            <label><?= _lang($__language,'customers__form_input_mobile'); ?></label>                                
                                            <input type="text" class="form-control" placeholder="<?= _lang($__language,'customers__form_input_mobile_placeholder'); ?>" name="phone" value="<?= $customer['phone']; ?>"/>
                                        </div>
                                    </div>
                                    <div class="col-md-2 custom-col">
                                        <div class="form-group">
                                            <label><?= _lang($__language,'customers__form_input_email'); ?></label>                                
                                            <input type="text" class="form-control" placeholder="<?= _lang($__language,'customers__form_input_email_placeholder'); ?>" name="email" value="<?= $customer['email']; ?>"/>
                                        </div>
                                    </div>
                                    <div class="col-md-2 custom-col">
                                        <div class="form-group">
                                            <label><?= _lang($__language,'customers__form_input_account'); ?></label>                                
                                            <input type="text" class="form-control" placeholder="<?= _lang($__language,'customers__form_input_account_placeholder'); ?>" name="account" value="<?= $customer['account']; ?>"/>
                                        </div>
                                    </div>
                                    <div class="col-md-2 custom-col">
                                        <div class="form-group">
                                            <label><?= _lang($__language,'customers__form_input_address'); ?></label>
                                            <input type="text" class="form-control" placeholder="<?= _lang($__language,'customers__form_input_address_placeholder'); ?>" name="address" value="<?= $customer['address']; ?>"/>
                                        </div>
                                    </div>
                                </div>
                                <?php if($customer['is_temporary'] == 'no'){?>
                                    <div class="row">
                                        <div class="col-md-3 text-center pd-1 pointer-none">
                                            <div class="radio-inline" style="margin-top: 22px;">
                                                <label class="radio radio-accent radio-success">
                                                <input type="radio" name="is_customer" id="customer_yes" value="yes" <?php if($customer['is_customer'] == 'yes'){echo "checked";}?>>
                                                <span></span><?= _lang($__language,'customers__form_input_radio_branch'); ?></label>
                                                <label class="radio radio-accent radio-danger">
                                                <input type="radio" name="is_customer" id="customer_no" value="no" <?php if($customer['is_customer'] == 'no'){echo "checked";}?>>
                                                <span></span><?= _lang($__language,'customers__form_input_radio_customer'); ?></label>
                                            </div>
                                        </div>
                                        <div class="col-md-2 custom-col">
                                            <div class="form-group">
                                                <label><?= _lang($__language,'customers__form_input_type_if_not_customer'); ?></label>
                                                <select class="chosen-select form-control customSelect" name="type">
                                                    <option value=""><?= _lang($__language,'customers__form_input_type_if_not_customer_placeholder'); ?></option>
                                                    <option <?php if($customer['type'] == 'bank'){echo "selected='selected'";}?> value="bank"><?= _lang($__language,'customers__form_input_type_if_not_customer_bank'); ?></option>
                                                    <option <?php if($customer['type'] == 'sarafy'){echo "selected='selected'";}?> value="sarafy"><?= _lang($__language,'customers__form_input_type_if_not_customer_sarafy'); ?></option>
                                                    <option <?php if($customer['type'] == 'hakiki'){echo "selected='selected'";}?> value="hakiki"><?= _lang($__language,'customers__form_input_type_if_not_customer_hakiki'); ?></option>
                                                    <option <?php if($customer['type'] == 'hokmy'){echo "selected='selected'";}?> value="hokmy"><?= _lang($__language,'customers__form_input_type_if_not_customer_hokmy'); ?></option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-2 custom-col">
                                            <div class="form-group">
                                                <label><?= _lang($__language,'customers__form_input_username'); ?></label>
                                                <input type="text" class="form-control" value="<?= $customer['username']; ?>" placeholder="<?= _lang($__language,'customers__form_input_username_placeholder'); ?>" name="username" />
                                            </div>
                                        </div>
                                        <div class="col-md-2 custom-col">
                                            <div class="form-group">
                                                <label><?= _lang($__language,'customers__form_input_password'); ?></label>
                                                <input type="password" class="form-control" placeholder="<?= _lang($__language,'customers__form_input_password_placeholder'); ?>" name="update_password" />
                                            </div>
                                        </div>
                                        <div class="col-md-3 custom-col">
                                            <div class="form-group">
                                                <label><?= _lang($__language,'customers__form_input_statement_url_login'); ?></label>
                                                <input type="text" class="form-control" readonly name="login_url" value="<?php echo url('/'); ?>" />
                                            </div>
                                        </div>
                                    </div>

                                    <!-- hakiki type customer fields row -->
                                    <div class="row hakiki-type-row-fields <?php if($customer['type'] != 'hakiki'){echo 'display-none';}?>">
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label><?= _lang($__language,'customers__form_input_hakiki_passport'); ?></label>
                                                <input type="text" class="form-control" name="passport" value="<?= $customer['passport']; ?>" placeholder="<?= _lang($__language,'customers__form_input_hakiki_passport'); ?>" />
                                            </div>
                                        </div>

                                        <div class="col-md-3">
                                            <?php
                                            if($calendar == 'english'){ ?>
                                                <div class="form-group">
                                                    <label><?= _lang($__language,'customers__form_input_hakiki_expiry_date'); ?></label>
                                                    <input type="date" name="passport_expiry_date" value="<?= $customer['passport_expiry_date']; ?>" placeholder="<?= _lang($__language,'customers__form_input_hakiki_expiry_date'); ?>" class="form-control" value="<?php echo date("Y-m-d"); ?>">
                                                </div>
                                            <?php } else{?>
                                                <div class="form-group">
                                                    <label><?= _lang($__language,'customers__form_input_hakiki_expiry_date'); ?></label>
                                                    <input type="text" name="passport_expiry_date" value="<?php echo display_true_date($customer['passport_expiry_date']); ?>" placeholder="<?= _lang($__language,'customers__form_input_hakiki_expiry_date'); ?>" class="form-control persian-date" value="<?php echo display_true_date(date("Y/m/d")); ?>">
                                                </div>
                                            <?php } ?>
                                        </div>

                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label><?= _lang($__language,'customers__form_input_hakiki_goal_of_account'); ?></label>
                                                <input type="text" class="form-control" name="goal_of_account_hakiki" value="<?= $customer['goal_of_account_hakiki']; ?>" placeholder="<?= _lang($__language,'customers__form_input_hakiki_goal_of_account'); ?>" />
                                            </div>
                                        </div>

                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label><?= _lang($__language,'customers__form_input_hakiki_tin'); ?></label>
                                                <input type="text" class="form-control" name="tin_hakiki" value="<?= $customer['tin_hakiki']; ?>" placeholder="<?= _lang($__language,'customers__form_input_hakiki_tin'); ?>" />
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label><?= _lang($__language,'customers__form_input_hakiki_danger_grade'); ?></label>
                                                <select class="chosen-select form-control customSelect" name="danger_grade_hakiki">
                                                    <option value=""><?= _lang($__language,'customers__form_input_hakiki_danger_grade'); ?></option>
                                                    <option <?php if($customer['danger_grade_hakiki'] == 'small'){echo "selected='selected'";}?> value="small"><?= _lang($__language,'customers__form_input_hakiki_danger_grade_small'); ?></option>
                                                    <option <?php if($customer['danger_grade_hakiki'] == 'medium'){echo "selected='selected'";}?> value="medium"><?= _lang($__language,'customers__form_input_hakiki_danger_grade_medium'); ?></option>
                                                    <option <?php if($customer['danger_grade_hakiki'] == 'big'){echo "selected='selected'";}?> value="big"><?= _lang($__language,'customers__form_input_hakiki_danger_grade_big'); ?></option>
                                                </select>
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label><?= _lang($__language,'customers__form_input_hakiki_attachment'); ?></label>
                                                <div class="body" style="padding: 0;">
                                                    <input type="file" class="dropify" name="hakiki_attachment">
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <label><?= _lang($__language,'customers__form_input_hakiki_sanction_list'); ?></label>
                                            <div class="radio-inline">
                                                <label class="radio radio-accent radio-success">
                                                <input type="radio" name="sanction_list_hakiki" id="sanction_list_yes" value="yes" <?php if($customer['sanction_list_hakiki'] == 'yes'){echo "checked";}?>>
                                                <span></span><?= _lang($__language,'customers__form_input_hakiki_sanction_list_yes'); ?></label>
                                                <label class="radio radio-accent radio-danger">
                                                <input type="radio" name="sanction_list_hakiki" id="sanction_list_no" value="no" <?php if($customer['sanction_list_hakiki'] == 'no'){echo "checked";}?>>
                                                <span></span><?= _lang($__language,'customers__form_input_hakiki_sanction_list_no'); ?></label>
                                            </div>
                                        </div>

                                    </div>
                                    <!-- hakiki type customer fields row -->

                                    <!-- hokmy type customer fields row -->
                                    <div class="row hokmy-type-row-fields <?php if($customer['type'] != 'hokmy'){echo 'display-none';}?>">
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label><?= _lang($__language,'customers__form_input_hokmy_business_name'); ?></label>
                                                <input type="text" class="form-control" name="business_name" value="<?= $customer['business_name']; ?>" placeholder="<?= _lang($__language,'customers__form_input_hokmy_business_name'); ?>" />
                                            </div>
                                        </div>

                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label><?= _lang($__language,'customers__form_input_hokmy_business_license'); ?></label>
                                                <input type="text" class="form-control" name="business_license" value="<?= $customer['business_license']; ?>" placeholder="<?= _lang($__language,'customers__form_input_hokmy_business_license'); ?>" />
                                            </div>
                                        </div>

                                        <div class="col-md-3">
                                            <?php
                                            if($calendar == 'english'){ ?>
                                                <div class="form-group">
                                                    <label><?= _lang($__language,'customers__form_input_hokmy_business_license_issue_date'); ?></label>
                                                    <input type="date" name="bussines_issue_date" value="<?= $customer['bussines_issue_date']; ?>" placeholder="<?= _lang($__language,'customers__form_input_hokmy_business_license_issue_date'); ?>" class="form-control" value="<?php echo date("Y-m-d"); ?>">
                                                </div>
                                            <?php } else{?>
                                                <div class="form-group">
                                                    <label><?= _lang($__language,'customers__form_input_hokmy_business_license_issue_date'); ?></label>
                                                    <input type="text" name="bussines_issue_date" value="<?php echo display_true_date($customer['bussines_issue_date']); ?>" placeholder="<?= _lang($__language,'customers__form_input_hokmy_business_license_issue_date'); ?>" class="form-control persian-date" value="<?php echo display_true_date(date("Y/m/d")); ?>">
                                                </div>
                                            <?php } ?>
                                        </div>

                                        <div class="col-md-3">
                                            <?php
                                            if($calendar == 'english'){ ?>
                                                <div class="form-group">
                                                    <label><?= _lang($__language,'customers__form_input_hokmy_business_license_expiry_date'); ?></label>
                                                    <input type="date" name="bussines_expiry_date" value="<?= $customer['bussines_expiry_date']; ?>" placeholder="<?= _lang($__language,'customers__form_input_hokmy_business_license_expiry_date'); ?>" class="form-control" value="<?php echo date("Y-m-d"); ?>">
                                                </div>
                                            <?php } else{?>
                                                <div class="form-group">
                                                    <label><?= _lang($__language,'customers__form_input_hokmy_business_license_expiry_date'); ?></label>
                                                    <input type="text" name="bussines_expiry_date" value="<?php echo display_true_date($customer['bussines_expiry_date']); ?>" placeholder="<?= _lang($__language,'customers__form_input_hokmy_business_license_expiry_date'); ?>" class="form-control persian-date" value="<?php echo display_true_date(date("Y/m/d")); ?>">
                                                </div>
                                            <?php } ?>
                                        </div>

                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label><?= _lang($__language,'customers__form_input_hokmy_type_of_activity'); ?></label>
                                                <input type="text" class="form-control" name="type_of_activity" value="<?= $customer['type_of_activity']; ?>" placeholder="<?= _lang($__language,'customers__form_input_hokmy_type_of_activity'); ?>" />
                                            </div>
                                        </div>

                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label><?= _lang($__language,'customers__form_input_hokmy_goal_of_account'); ?></label>
                                                <input type="text" class="form-control" name="goal_of_account_hokmy" value="<?= $customer['goal_of_account_hokmy']; ?>" placeholder="<?= _lang($__language,'customers__form_input_hokmy_goal_of_account'); ?>" />
                                            </div>
                                        </div>

                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label><?= _lang($__language,'customers__form_input_hokmy_tin'); ?></label>
                                                <input type="text" class="form-control" name="tin_hokmy" value="<?= $customer['tin_hokmy']; ?>" placeholder="<?= _lang($__language,'customers__form_input_hokmy_tin'); ?>" />
                                            </div>
                                        </div>

                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label><?= _lang($__language,'customers__form_input_hokmy_danger_grade'); ?></label>
                                                <select class="chosen-select form-control customSelect" name="danger_grade_hokmy">
                                                    <option value=""><?= _lang($__language,'customers__form_input_hokmy_danger_grade'); ?></option>
                                                    <option <?php if($customer['danger_grade_hokmy'] == 'small'){echo "selected='selected'";}?> value="small"><?= _lang($__language,'customers__form_input_hokmy_danger_grade_small'); ?></option>
                                                    <option <?php if($customer['danger_grade_hokmy'] == 'medium'){echo "selected='selected'";}?> value="medium"><?= _lang($__language,'customers__form_input_hokmy_danger_grade_medium'); ?></option>
                                                    <option <?php if($customer['danger_grade_hokmy'] == 'big'){echo "selected='selected'";}?> value="big"><?= _lang($__language,'customers__form_input_hokmy_danger_grade_big'); ?></option>
                                                </select>
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label><?= _lang($__language,'customers__form_input_hokmy_attachment'); ?></label>
                                                <div class="body" style="padding: 0;">
                                                    <input type="file" class="dropify" name="hokmy_attachment">
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <label><?= _lang($__language,'customers__form_input_hokmy_sanction_list'); ?></label>
                                            <div class="radio-inline">
                                                <label class="radio radio-accent radio-success">
                                                <input type="radio" name="sanction_list_hokmy" id="sanction_list_yes" value="yes" <?php if($customer['sanction_list_hokmy'] == 'yes'){echo "checked";}?>>
                                                <span></span><?= _lang($__language,'customers__form_input_hokmy_sanction_list_yes'); ?></label>
                                                <label class="radio radio-accent radio-danger">
                                                <input type="radio" name="sanction_list_hokmy" id="sanction_list_no" value="no" <?php if($customer['sanction_list_hokmy'] == 'no'){echo "checked";}?>>
                                                <span></span><?= _lang($__language,'customers__form_input_hokmy_sanction_list_no'); ?></label>
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label><?= _lang($__language,'customers__form_input_hokmy_no_of_shareholders'); ?></label>
                                                <input type="text" class="form-control" name="no_of_shareholders" value="<?= $customer['no_of_shareholders']; ?>" placeholder="<?= _lang($__language,'customers__form_input_hokmy_no_of_shareholders'); ?>" />
                                            </div>
                                        </div>
                                    </div>
                                    <!-- hokmy type customer fields row -->

                                    <hr>

                                    <div class="row" style="margin: 20px auto;">
                                        <div class="col-md-4 custom-col">
                                            <div class="form-group">
                                                <label><?= _lang($__language,'customers__form_input_customer_image'); ?></label>
                                                <div class="body" style="padding: 0;">
                                                    <input type="file" class="dropify" name="profile_img">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-4 custom-col">
                                            <div class="form-group">
                                                <label><?= _lang($__language,'customers__form_input_tazkira_scanned_copy'); ?></label>
                                                <div class="body" style="padding: 0;">
                                                    <input type="file" class="dropify" name="cnic_img">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-4 custom-col">
                                            <div class="form-group">
                                                <label><?= _lang($__language,'customers__form_input_signature_scanned_copy'); ?></label>
                                                <div class="body" style="padding: 0;">
                                                    <input type="file" class="dropify" name="signature_img">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <hr>
                                <?php } ?>
                                <div class="row">
                                    <div class="col-md-12">
                                        <h2 style="margin-bottom: 0px;"><?= _lang($__language,'customers__form_input_opening_balance'); ?></h2>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label><?= _lang($__language,'customers__form_input_opening_balance_currency'); ?></label>
                                            <select class="chosen-select form-control customSelect" id="currency_op_bal">
                                                <option value=""><?= _lang($__language,'customers__form_input_opening_balance_currency_placeholder'); ?></option>
                                                <?php foreach($currencies as $currency): ?>
                                                    <option value="<?= $currency['uid']; ?>" data-symbol="<?= $currency['symbol']; ?>"><?= $currency['symbol']; ?></option>
                                                <?php endforeach; ?>
                                            </select>
                                            <span style="color: red; font-size: 11px;" id="error_op_bal"></span>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label><?= _lang($__language,'customers__form_input_opening_balance_credit'); ?></label>
                                            <input type="text" name="credit[]" placeholder="<?= _lang($__language,'customers__form_input_opening_balance_credit_placeholder'); ?>" class="form-control" id="credit_op_bal">
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label><?= _lang($__language,'customers__form_input_opening_balance_debit'); ?></label>
                                            <input type="text" name="debit[]" placeholder="<?= _lang($__language,'customers__form_input_opening_balance_debit_placeholder'); ?>" class="form-control" id="debit_op_bal">
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <a href="javascript:void(0);" id="cus_bal_trigger" style="margin-top: 22px;" class="btn btn-icon btn-success plus_btn"><i class="flaticon-plus"></i></a>
                                        </div>
                                    </div>
                                </div>

                                <?php if($customer['is_temporary'] == 'no'){?>
                                    <div class="row">
                                        <div class="col-md-12 mt-5 mb-5">
                                            <div class="form-group">
                                                <label><?= _lang($__language,'customers__form_input_branch_address'); ?> </label>
                                                <input type="text" name="branch_address" placeholder="<?= _lang($__language,'customers__form_input_branch_address_placeholder'); ?>" class="form-control" value="<?= $customer['branch_address']; ?>">
                                            </div>
                                        </div>
                                    </div>
                                <?php } ?>
                                <div id="balance_to_append">
                                    <?php foreach($customer_opening_balance as $balance):?>
                                    <div class="row clearfix">
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <input type="text" class="form-control" value="<?= (array_key_exists($balance['currency'], $symbol)) ? $symbol[$balance['currency']]['symbol'] : "Missing"; ?>" readonly>
                                                <input type="hidden" class="currency-iput" name="update_currency[]" value="<?= $balance['uid']; ?>">
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <input type="text" name="update_credit[]" placeholder="رسیدگي مبلغ" class="form-control" value="<?= $balance['credit']; ?>">
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <input type="text" name="update_debit[]" placeholder="بردگي مبلغ" class="form-control" value="<?= $balance['debit']; ?>">
                                            </div>
                                        </div>
                                        <div class="col-md-2">
                                            <div class="form-group">
                                                <a href="javascript:void(0)" data-id="<?= $balance['uid']; ?>" class="btn btn-icon btn-danger del_bal_trigger currency_update" style="width: 38px; height: 38px;"><i style="font-size: 15px;" class="flaticon-delete"></i></a>
                                            </div>
                                        </div>
                                    </div>
                                    <?php endforeach;?>
                                </div>

                                <div class="row">
                                    <div class="col-md-12 text-right">
                                        <a class="btn btn-danger btn-shadow font-weight-bold url-elem" href="<?php echo url('/customers'); ?>"><?= _lang($__language,'customers__form_input_cancel_button'); ?></a>
                                        <button class="btn btn-success btn-shadow font-weight-bold" type="submit">
                                            <span class="svg-icon">
                                                <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                                    <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                        <rect x="0" y="0" width="24" height="24"/>
                                                        <path d="M3,13.5 L19,12 L3,10.5 L3,3.7732928 C3,3.70255344 3.01501031,3.63261921 3.04403925,3.56811047 C3.15735832,3.3162903 3.45336217,3.20401298 3.70518234,3.31733205 L21.9867539,11.5440392 C22.098181,11.5941815 22.1873901,11.6833905 22.2375323,11.7948177 C22.3508514,12.0466378 22.2385741,12.3426417 21.9867539,12.4559608 L3.70518234,20.6826679 C3.64067359,20.7116969 3.57073936,20.7267072 3.5,20.7267072 C3.22385763,20.7267072 3,20.5028496 3,20.2267072 L3,13.5 Z" fill="#000000"/>
                                                    </g>
                                                </svg>
                                            </span>
                                            <?= _lang($__language,'customers__form_input_update_button'); ?>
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