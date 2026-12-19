<!-- begin::Content--> 
<div class="content d-flex flex-column flex-column-fluid" id="kt_content">
    <!--begin::Subheader-->
    <div class="subheader py-2 py-lg-4 subheader-solid" id="kt_subheader">
        <div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
            <!--begin::Info-->
            <div class="d-flex align-items-center flex-wrap mr-2">
                <!--begin::Page Title-->
                <h5 class="text-dark font-weight-bold mt-2 mb-2 mr-5 fw-9"><a href="<?= url('/cheques'); ?>" class="breadcrum-anchor"><?= _lang($__language,'cheques__breadcrums_main'); ?></a></h5>
                <!--end::Page Title-->
                <!--begin::Actions-->
                <div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-4 bg-gray-200"></div>
                <span class="font-weight-bold mr-4"><?= _lang($__language,'cheques__breadcrums_edit'); ?></span>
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
                            <form id="cheque-form" action="<?php echo url('/cheques/update/').'/'.$cheque['uid']; ?>">
                                <?php echo csrf_field(); ?>

                                <div class="row">
                                    <div class="col-md-4">
                                        <?php
                                        if($calendar == 'english'){ ?>
                                            <div class="form-group">
                                                <label><?= _lang($__language,'cheques__form_input_date'); ?></label>
                                                <input type="date" name="cheque_date" value="<?php echo $cheque['cheque_date']; ?>" placeholder="<?= _lang($__language,'cheques__form_input_date_placeholder'); ?>" class="form-control custom-bg-input">
                                            </div>
                                        <?php } else{?>
                                            <div class="form-group">
                                                <label><?= _lang($__language,'cheques__form_input_date'); ?></label>
                                                <input type="text" name="cheque_date" value="<?php echo display_true_date($cheque['cheque_date']); ?>" placeholder="<?= _lang($__language,'cheques__form_input_date_placeholder'); ?>" class="form-control custom-bg-input persian-date">
                                            </div>
                                        <?php } ?>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label><?= _lang($__language,'cheques__form_input_cheques_number'); ?></label>
                                            <input type="text" name="cheque_num"  placeholder="<?= _lang($__language,'cheques__form_input_cheques_number_placeholder'); ?>" class="form-control custom-bg-input" value="<?= $cheque['cheque_num']; ?>">
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label><?= _lang($__language,'cheques__form_input_account'); ?></label>
                                            <select class="chosen-select form-control customSelect" name="cheque_account" id="cheque_account">
                                                <option value=""><?= _lang($__language,'cheques__form_input_account_placeholder'); ?></option>
                                                <?php foreach($customers as $customer):?>
                                                <option <?php if($cheque['cheque_account'] == $customer['uid']){echo "selected='selected'";}?> value="<?php echo $customer['uid']; ?>"><?php echo $customer['account']." (".customer_name($customer['uid']).")"; ?></option>
                                            <?php endforeach;?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label><?= _lang($__language,'cheques__form_input_currency'); ?></label>
                                            <select class="chosen-select form-control customSelect" name="cheque_currency" id="cheque_currency">
                                                <option value=""><?= _lang($__language,'cheques__form_input_currency_placeholder'); ?></option>
                                                <?php foreach($currencies as $currency):?>
                                                <option <?php if($cheque['cheque_currency'] == $currency['uid']){echo "selected='selected'";}?> value="<?php echo $currency['uid']; ?>"><?php echo $currency['name']; ?></option>
                                            <?php endforeach;?>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label><?= _lang($__language,'cheques__form_input_amount'); ?></label>
                                            <input type="text" name="cheque_amount" placeholder="<?= _lang($__language,'cheques__form_input_amount_placeholder'); ?>" class="form-control custom-bg-input" value="<?= $cheque['cheque_amount']; ?>">
                                        </div>
                                    </div>

                                    <div class="col-md-4 form-group custom-col">
                                        <label><?= _lang($__language,'cheques__form_input_details'); ?></label>
                                        <input class="form-control custom-bg-input" name="description" placeholder="<?= _lang($__language,'cheques__form_input_details_placeholder'); ?>" value="<?= $cheque['description']; ?>">
                                    </div>

                                    <div class="col-md-4 hawala_doc_col custom-col">
                                        <div class="form-group">
                                            <label><?= _lang($__language,'cheques__form_input_scanned_copy'); ?></label>
                                            <div class="body">
                                                <input type="file" class="dropify" name="cheque_img">
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-8">
                                        <div class="row alert alert-custom alert-light-warning fade show p-3 m-0">

                                            <div class="col-md-12">
                                                <div class="alert-icon">
                                                    <i class="flaticon-warning"></i>&nbsp;&nbsp;
                                                    <span class="text-warning"><?= _lang($__language,'cheques__form_alert_info_title'); ?></span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="row mt-2">
                                    <div class="col-md-12 text-right">
                                        <a class="btn btn-danger btn-shadow font-weight-bold url-elem" href="<?php echo url('/cheques'); ?>"><?= _lang($__language,'cheques__form_input_cancel_button'); ?></a>
                                        <button class="btn btn-success btn-shadow font-weight-bold" type="submit">
                                            <span class="svg-icon">
                                                <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                                    <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                        <rect x="0" y="0" width="24" height="24"/>
                                                        <path d="M3,13.5 L19,12 L3,10.5 L3,3.7732928 C3,3.70255344 3.01501031,3.63261921 3.04403925,3.56811047 C3.15735832,3.3162903 3.45336217,3.20401298 3.70518234,3.31733205 L21.9867539,11.5440392 C22.098181,11.5941815 22.1873901,11.6833905 22.2375323,11.7948177 C22.3508514,12.0466378 22.2385741,12.3426417 21.9867539,12.4559608 L3.70518234,20.6826679 C3.64067359,20.7116969 3.57073936,20.7267072 3.5,20.7267072 C3.22385763,20.7267072 3,20.5028496 3,20.2267072 L3,13.5 Z" fill="#000000"/>
                                                    </g>
                                                </svg>
                                            </span>
                                            <?= _lang($__language,'cheques__form_input_update_button'); ?>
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