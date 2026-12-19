<div class="content d-flex flex-column flex-column-fluid" id="kt_content">
    <div class="subheader py-2 py-lg-4 subheader-solid" id="kt_subheader">
        <div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
            <!--begin::Info-->
            <div class="d-flex align-items-center flex-wrap mr-2">
                <!--begin::Page Title-->
                <h5 class="text-dark font-weight-bold mt-2 mb-2 mr-5 fw-9"><a href="<?= url('/recieved_hawala'); ?>" class="breadcrum-anchor"><?= _lang($__language,'received_hawala__breadcrums_main'); ?></a></h5>
                <!--end::Page Title-->
                <!--begin::Actions-->
                <div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-4 bg-gray-200"></div>
                <span class="font-weight-bold mr-4"><?= _lang($__language,'received_hawala__breadcrums_status'); ?></span>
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
            <!--begin::Row-->
            <div class="row custom-styling-main-wrapper">
                <div class="col-md-12">
                    <div class="card card-custom">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-12">

                                    <form id="recieved-hawala-status-form" action="<?php echo url('/recieved_hawala/status_update/').'/'.$hawala['uid']; ?>" enctype="multipart/form-data">
                                        <?php echo csrf_field(); ?>
                                        <div class="row">
                                            <?php
                                            $type_selected_cash = null;
                                            $type_selected_account = null;
                                            $show_account_row = 'no';
                                                if($hawala['status'] == 'passed')
                                                {
                                                    if($hawala['hawala_status_type'] == 'hawala_status_cash')
                                                    {
                                                        $type_selected_cash = 'selected="selected"';
                                                    }
                                                    if($hawala['hawala_status_type'] == 'hawala_status_account')
                                                    {
                                                        $type_selected_account = 'selected="selected"';
                                                        $show_account_row = 'yes';
                                                    }
                                                }
                                            ?>
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label><?= _lang($__language,'received_hawala__form_status'); ?></label>  
                                                    <select class="chosen-select form-control customSelect form-custom-select" name="hawala_status_type">
                                                        <option value="hawala_status_cash" <?= $type_selected_cash; ?>><?= _lang($__language,'received_hawala__form_status_cash'); ?></option>
                                                        <option value="hawala_status_account" <?= $type_selected_account; ?>><?= _lang($__language,'received_hawala__form_status_account'); ?></option>
                                                    </select>
                                                </div>
                                            </div>

                                            <?php
                                            $type_selected_simple = null;
                                            $type_selected_exchange = null;
                                            $show_exchange_row = 'no';
                                                if($hawala['status'] == 'passed')
                                                {
                                                    if($hawala['rec_hawala_is_rate'] == 'simple')
                                                    {
                                                        $type_selected_simple = 'selected="selected"';
                                                    }

                                                    if($hawala['rec_hawala_is_rate'] == 'exchange')
                                                    {
                                                        $type_selected_exchange = 'selected="selected"';
                                                        $show_exchange_row = 'yes';
                                                    }
                                                }

                                            ?>

                                            <div class="col-md-3 display-none">
                                                <div class="form-group">
                                                    <label><?= _lang($__language,'received_hawala__form_status_transaction_type'); ?></label>  
                                                    <select class="chosen-select form-control customSelect form-custom-select" name="rec_hawala_is_rate">
                                                        <option value="simple" <?= $type_selected_simple; ?>><?= _lang($__language,'received_hawala__form_status_simple'); ?></option>
                                                    </select>
                                                </div>
                                            </div>

                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label><?= _lang($__language,'received_hawala__form_input_from_account'); ?></label>
                                                    <input type="text" name="from_account" class="form-control custom-bg-input" value="<?= customer_account($hawala['from_account']).' ('.customer_name($hawala['from_account']).')'; ?>" readonly>
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label><?= _lang($__language,'received_hawala__form_input_amount'); ?></label>
                                                    <input type="text" class="form-control custom-bg-input" value="<?= currency_symbol($hawala['rec_currency']). $hawala['rec_amount']; ?>" readonly>
                                                    <input type="hidden" name="send_amount" class="form-control rec_hawala_rec_amount" value="<?= $hawala['rec_amount']; ?>" readonly>
                                                    <input type="hidden" name="status_send_currency" value="<?= $hawala['rec_currency']; ?>">
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label><?= _lang($__language,'received_hawala__form_input_hawala_number'); ?></label>
                                                    <input type="text" name="rec_hawala_num" value="<?= $hawala['rec_hawala_num']; ?>" placeholder="<?= _lang($__language,'received_hawala__form_input_hawala_number_placeholder'); ?>" class="form-control custom-bg-input">
                                                </div>
                                            </div>

                                            <div class="col-md-3">

                                                <?php
                                                $date_manage = date('Y-m-d');
                                                    if($hawala['status'] == 'passed')
                                                    {
                                                        $date_manage = $hawala['rec_hawala_date'];
                                                    }

                                                ?>

                                                <?php
                                                if($calendar == 'english'){ ?>
                                                    <div class="form-group">
                                                        <label><?= _lang($__language,'received_hawala__form_input_date'); ?></label>
                                                        <input type="date" name="rec_hawala_date" placeholder="<?= _lang($__language,'received_hawala__form_input_date_placeholder'); ?>" class="form-control custom-bg-input" value="<?php echo $date_manage; ?>">
                                                    </div>
                                                <?php } else{?>
                                                    <div class="form-group">
                                                        <label><?= _lang($__language,'received_hawala__form_input_date'); ?></label>
                                                        <input type="text" name="rec_hawala_date" placeholder="<?= _lang($__language,'received_hawala__form_input_date_placeholder'); ?>" class="form-control custom-bg-input persian-date" value="<?php echo display_true_date(date("Y/m/d",strtotime($date_manage))); ?>">
                                                    </div>
                                                <?php } ?>
                                            </div>

                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label><?= _lang($__language,'received_hawala__form_input_sender'); ?></label>
                                                    <input type="text" name="sender_name" value="<?= $hawala['sender_name']; ?>" placeholder="<?= _lang($__language,'received_hawala__form_input_sender_placeholder'); ?>" class="form-control custom-bg-input">
                                                </div>
                                            </div>

                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label><?= _lang($__language,'received_hawala__form_input_receiver'); ?></label>
                                                    <input type="text" name="reciever_name" value="<?= $hawala['reciever_name']; ?>" placeholder="<?= _lang($__language,'received_hawala__form_input_receiver_placeholder'); ?>" class="form-control custom-bg-input">
                                                </div>
                                            </div>

                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label><?= _lang($__language,'received_hawala__form_input_province'); ?></label>
                                                    <input type="text" name="province" value="<?= $hawala['province']; ?>" placeholder="<?= _lang($__language,'received_hawala__form_input_province_placeholder'); ?>" class="form-control custom-bg-input">
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label><?= _lang($__language,'received_hawala__form_input_nic'); ?></label>
                                                    <input type="text" name="nic" value="<?= $hawala['nic']; ?>" placeholder="<?= _lang($__language,'received_hawala__form_input_nic_placeholder'); ?>" class="form-control custom-bg-input">
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label><?= _lang($__language,'received_hawala__form_input_mobile'); ?></label>
                                                    <input type="text" name="mobile" value="<?= $hawala['mobile']; ?>" placeholder="<?= _lang($__language,'received_hawala__form_input_mobile_placeholder'); ?>" class="form-control custom-bg-input">
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <label><?= _lang($__language,'received_hawala__form_input_details'); ?></label>
                                                <input type="text" class="form-control custom-bg-input" value="<?= $hawala['description']; ?>" name="status_description" placeholder="<?= _lang($__language,'received_hawala__form_input_details_placeholder'); ?>">
                                            </div>

                                            <div class="col-md-3 display-none">
                                                <div class="form-group" style="width: 100%;">
                                                    <label><?= _lang($__language,'received_hawala__form_status_rate_formula'); ?></label>  
                                                    <select class="chosen-select form-control customSelect form-custom-select" name="rec_hawala_calculation_type">
                                                        <option <?php if($hawala['rec_hawala_calculation_type'] == 'divide_rec_hawala'){echo "selected='selected'";}?> value="divide_rec_hawala"><?= _lang($__language,'received_hawala__form_status_rate_divide'); ?></option>
                                                        <option <?php if($hawala['rec_hawala_calculation_type'] == 'multiply_rec_hawala'){echo "selected='selected'";}?> value="multiply_rec_hawala"><?= _lang($__language,'received_hawala__form_status_rate_multiply'); ?></option>
                                                    </select>
                                                </div>
                                            </div>

                                            <div class="col-md-3 display-none">
                                                <div class="form-group" style="width: 100%;">
                                                    <label><?= _lang($__language,'received_hawala__form_status_rate'); ?></label>
                                                    <input type="text" name="rate" value="<?= $hawala['rate']; ?>" placeholder="<?= _lang($__language,'received_hawala__form_status_rate_placeholder'); ?>" class="form-control custom-bg-input rec_hawala_rate">
                                                </div>
                                            </div>
                                            <div class="col-md-3 display-none">
                                                <div class="form-group" style="width: 100%;">
                                                    <label><?= _lang($__language,'received_hawala__form_input_currency'); ?></label>
                                                    <select class="chosen-select form-control customSelect form-custom-select rec_hawala_status_currency" name="rec_currency">
                                                        <option value=""><?= _lang($__language,'received_hawala__form_input_currency_placeholder'); ?></option>
                                                        <?php foreach($currencies as $currency):?>
                                                        <option <?php if($hawala['send_currency'] == $currency['uid']){echo "selected='selected'";}?> value="<?php echo $currency['uid']; ?>"><?php echo $currency['name']; ?></option>
                                                    <?php endforeach;?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-3 display-none">
                                                <div class="form-group" style="width: 100%;">
                                                    <label><?= _lang($__language,'received_hawala__form_input_amount'); ?></label>
                                                    <input type="text" name="rec_amount" value="<?= $hawala['send_amount']; ?>" placeholder="<?= _lang($__language,'received_hawala__form_input_amount_placeholder'); ?>" class="form-control custom-bg-input rec_hawala_send_amount">
                                                </div>
                                            </div>

                                            <div class="col-md-3 to_account_row <?php if($show_account_row == 'no'){echo 'display-none';}?>">
                                                <div class="form-group">
                                                    <label><?= _lang($__language,'received_hawala__form_input_to_account'); ?></label>
                                                    <select class="chosen-select form-control customSelect form-custom-select" name="to_account">
                                                        <option value=""><?= _lang($__language,'received_hawala__form_input_to_account_placeholder'); ?></option>
                                                        <?php foreach($customers as $customer){?>
                                                            <option <?php if($hawala['to_account'] == $customer['uid']){echo "selected='selected'";}?> value="<?php echo $customer['uid']; ?>"><?php echo $customer['account']." (".customer_name($customer['uid']).")"; ?></option>
                                                        <?php } ?>
                                                    </select>
                                                </div>
                                            </div>

                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label><?= _lang($__language,'received_hawala__form_input_nic_copy'); ?> <a href="javascript:void(0);" class="text-danger nic-search-elm">( <?= _lang($__language,'received_hawala__form_input_search_nic_copy'); ?> )</a> </label>
                                                    <input type="file" class="form-control custom-bg-input" name="nic_copy">
                                                </div>
                                            </div>

                                            <div class="col-md-3">
                                                <div class="form-group" style="width: 100%;">
                                                    <label><?= _lang($__language,'received_hawala__status_passing_com_currency'); ?></label>
                                                    <select class="chosen-select form-control customSelect form-custom-select" name="pass_commission_currency">
                                                        <option value=""><?= _lang($__language,'received_hawala__status_passing_com_currency'); ?></option>
                                                        <?php foreach($currencies as $currency):?>
                                                        <option <?php if($hawala['pass_commission_currency'] == $currency['uid']){echo "selected='selected'";}?> value="<?php echo $currency['uid']; ?>"><?php echo $currency['name']; ?></option>
                                                    <?php endforeach;?>
                                                    </select>
                                                </div>
                                            </div>

                                            <div class="col-md-3">
                                                <div class="form-group" style="width: 100%;">
                                                    <label><?= _lang($__language,'received_hawala__status_passing_com'); ?></label>
                                                    <input type="text" name="pass_commission" value="<?= $hawala['pass_commission']; ?>" class="form-control custom-bg-input">
                                                </div>
                                            </div>

                                        </div>
                                        <div class="row clearfix mt-2">
                                            <div class="col-md-12 text-right">
                                                <div class="form-group">                             
                                                    <input type="submit" class="btn btn-dark" value="<?= _lang($__language,'received_hawala__form_save_button'); ?>" />
                                                </div>
                                            </div>
                                        </div>
                                    </form>
                                    
                                </div>
                            </div>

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






<div class="modal fade" id="nicSearchPopup" tabindex="-1" role="dialog" aria-labelledby="nicSearchPopup" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
        <div class="modal-content custom-design-modal-content">
            <div class="modal-header custom-design-modal-header">
                <h4 class="title popup-header-title" id="largeModalLabel"><?= _lang($__language,'received_hawala__status_search_nic_title'); ?></h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <i aria-hidden="true" class="ki ki-close popup-close-icon"></i>
                </button>
            </div>
            <div class="modal-body custom-design-modal-body">

                <form id="nic-serach-form">
                    <?php echo csrf_field(); ?>
                    <div class="row">

                        <div class="col-md-4">
                            <div class="form-group">
                                <label><?= _lang($__language,'received_hawala__status_search_by'); ?></label>
                                <select class="chosen-select form-control customSelect form-custom-select" name="search_type">
                                    <option value="nic"><?= _lang($__language,'received_hawala__status_search_by_nic'); ?></option>
                                    <option value="mobile"><?= _lang($__language,'received_hawala__status_search_by_mobile'); ?></option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-8">
                            <div class="form-group">
                                <label><?= _lang($__language,'received_hawala__status_search_input_nmber'); ?> <span class="text-danger">*</span></label>
                                <input type="text" name="search_number" class="form-control custom-bg-input">
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12 text-right mt-2">
                            <div class="form-group">
                                <button class="btn btn-success btn-shadow font-weight-bold" type="submit">
                                    <span class="svg-icon svg-icon-white svg-icon-2x"><!--begin::Svg Icon | path:C:\wamp64\www\keenthemes\themes\metronic\theme\html\demo1\dist/../src/media/svg/icons\Code\Plus.svg--><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                        <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                            <rect x="0" y="0" width="24" height="24"/>
                                            <circle fill="#000000" opacity="0.3" cx="12" cy="12" r="10"/>
                                            <path d="M11,11 L11,7 C11,6.44771525 11.4477153,6 12,6 C12.5522847,6 13,6.44771525 13,7 L13,11 L17,11 C17.5522847,11 18,11.4477153 18,12 C18,12.5522847 17.5522847,13 17,13 L13,13 L13,17 C13,17.5522847 12.5522847,18 12,18 C11.4477153,18 11,17.5522847 11,17 L11,13 L7,13 C6.44771525,13 6,12.5522847 6,12 C6,11.4477153 6.44771525,11 7,11 L11,11 Z" fill="#000000"/>
                                        </g>
                                    </svg><!--end::Svg Icon--></span>
                                    <?= _lang($__language,'received_hawala__status_search_input_serach'); ?>
                                </button>
                            </div>
                        </div>
                    </div>
                </form>


                <div class="row search-popup-result-div">
                    
                </div>

            </div>
        </div>
    </div>
</div>