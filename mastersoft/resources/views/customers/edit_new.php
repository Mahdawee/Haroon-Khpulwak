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
                                
                                <div class="row">
                                    
                                    <div class="col-md-3 mt-2">
                                        <div class="form-group">
                                            <label><?= _lang($__language,'customers__form_input_name'); ?></label>                                
                                            <input type="text" class="form-control custom-bg-input" value="<?= $customer['firstname']; ?>" placeholder="<?= _lang($__language,'customers__form_input_name_placeholder'); ?>" name="firstname" />
                                        </div>
                                    </div>

                                    <div class="col-md-3 mt-2">
                                        <div class="form-group">
                                            <label><?= _lang($__language,'customers__form_input_last_name'); ?></label>                                
                                            <input type="text" class="form-control custom-bg-input" value="<?= $customer['lastname']; ?>" placeholder="<?= _lang($__language,'customers__form_input_last_name_placeholder'); ?>" name="lastname" />
                                        </div>
                                    </div>

                                    <div class="col-md-3 mt-2">
                                        <div class="form-group">
                                            <label><?= _lang($__language,'customers__form_input_mobile'); ?></label>                                
                                            <input type="text" class="form-control custom-bg-input" value="<?= $customer['phone']; ?>" placeholder="<?= _lang($__language,'customers__form_input_mobile_placeholder'); ?>" name="phone" />
                                        </div>
                                    </div>

                                    <div class="col-md-3 mt-2">
                                        <div class="form-group">
                                            <label><?= _lang($__language,'customers__form_input_whatsapp'); ?></label>                                
                                            <input type="text" class="form-control custom-bg-input" value="<?= $customer['whatsapp']; ?>" placeholder="<?= _lang($__language,'customers__form_input_whatsapp_placeholder'); ?>" name="whatsapp" />
                                        </div>
                                    </div>

                                    <div class="col-md-3 mt-2">
                                        <div class="form-group">
                                            <label><?= _lang($__language,'customers__form_input_email'); ?></label>                                
                                            <input type="text" class="form-control custom-bg-input" value="<?= $customer['email']; ?>" placeholder="<?= _lang($__language,'customers__form_input_email_placeholder'); ?>" name="email" />
                                        </div>
                                    </div>

                                    <div class="col-md-3 mt-2">
                                        <div class="form-group">
                                            <label><?= _lang($__language,'customers__form_input_account'); ?></label>                                
                                            <input type="text" class="form-control custom-bg-input" value="<?= $customer['account']; ?>" placeholder="<?= _lang($__language,'customers__form_input_account_placeholder'); ?>" name="account" readonly/>
                                        </div>
                                    </div>

                                    <div class="col-md-3 mt-2">
                                        <div class="form-group">
                                            <label><?= _lang($__language,'customers__form_input_address'); ?></label>
                                            <input type="text" class="form-control custom-bg-input" value="<?= $customer['address']; ?>" placeholder="<?= _lang($__language,'customers__form_input_address_placeholder'); ?>" name="address" />
                                        </div>
                                    </div>

                                    <div class="col-md-3 mt-2">
                                        <div class="form-group">
                                            <label><?= _lang($__language,'customers__form_input_type'); ?></label>
                                            <select class="chosen-select form-control customSelect form-custom-select" name="type">
                                                <option value="" disabled=""><?= _lang($__language,'customers__form_input_type_placeholder'); ?></option>
                                                <option disabled="" <?php if($customer['type'] == 'bank'){echo "selected='selected'";}?> value="bank"><?= _lang($__language,'customers__form_input_type_bank'); ?></option>
                                                <option disabled="" <?php if($customer['type'] == 'sarafy'){echo "selected='selected'";}?> value="sarafy"><?= _lang($__language,'customers__form_input_type_sarafy'); ?></option>
                                                <option disabled="" <?php if($customer['type'] == 'branch'){echo "selected='selected'";}?> value="branch"><?= _lang($__language,'customers__form_input_type_branch'); ?></option>
                                                <option disabled="" <?php if($customer['type'] == 'customer'){echo "selected='selected'";}?> value="customer"><?= _lang($__language,'customers__form_input_type_customer'); ?></option>
                                            </select>
                                        </div>
                                    </div>

                                    </div>

                                <div class="row">
                                    <div class="col-md-3 mt-2">
                                        <div class="form-group">
                                            <label><?= _lang($__language,'customers__form_input_give_statement_access'); ?></label>
                                            <select class="chosen-select form-control customSelect form-custom-select" name="statement_access">
                                                <option <?php if($customer['statement_access'] == 'no'){echo "selected='selected'";}?> value="no"><?= _lang($__language,'customers__form_input_give_statement_access_no'); ?></option>
                                                <option <?php if($customer['statement_access'] == 'yes'){echo "selected='selected'";}?> value="yes"><?= _lang($__language,'customers__form_input_give_statement_access_yes'); ?></option>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-md-3 mt-4 access_row pointer-none">
                                        <div class="form-group">
                                            <label><?= _lang($__language,'customers__form_input_username'); ?></label>
                                            <input type="text" class="form-control custom-bg-input" value="<?= $customer['username']; ?>" placeholder="<?= _lang($__language,'customers__form_input_username_placeholder'); ?>" name="username" />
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

                                    <?php
                                        $db_opening_balance = [];
                                        if(!empty($customer['opening_balance']))
                                        {
                                            $db_opening_balance = json_decode($customer['opening_balance'],true);
                                        }
                                    ?>

                                    <?php 
                                    foreach($currencies as $row){
                                        $debit_currency_index = 'debit_'.$row['uid'];
                                        $credit_currency_index = 'credit_'.$row['uid'];

                                        if(isset($db_opening_balance[$debit_currency_index])){ $debit_currency =  $db_opening_balance[$debit_currency_index]; }else{ $debit_currency = 0; }
                                        if(isset($db_opening_balance[$credit_currency_index])){ $credit_currency =  $db_opening_balance[$credit_currency_index]; }else{ $credit_currency = 0; }
                                    ?>
                                        <div class="col-md-6 mt-2">
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <div>
                                                        <label class="form-label"><?= ucfirst($row['name']).' '._lang($__language,'customers__form_input_opening_balance_debit'); ?></label>
                                                        <input type="text" class="form-control" name="debit_<?= $row['uid']; ?>" value="<?= $debit_currency; ?>" placeholder="<?= _lang($__language,'customers__form_input_opening_balance_debit'); ?>">
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div>
                                                        <label class="form-label"><?= ucfirst($row['name']).' '._lang($__language,'customers__form_input_opening_balance_credit'); ?></label>
                                                        <input type="text" class="form-control" name="credit_<?= $row['uid']; ?>" value="<?= $credit_currency; ?>" placeholder="<?= _lang($__language,'customers__form_input_opening_balance_credit'); ?>">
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