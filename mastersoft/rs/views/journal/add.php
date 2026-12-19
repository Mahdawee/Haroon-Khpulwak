<style type="text/css">
    /*.tbody-icon .btn.btn-icon{width: 20px !important; height: 20px !important;}*/
    /*.tbody-icon .btn.btn-icon i{font-size: 11px !important;}*/
    #exchangeModalForm{display: none;}
</style>
<div class="content d-flex flex-column flex-column-fluid" id="kt_content">
    <div class="subheader py-2 py-lg-4 subheader-solid" id="kt_subheader">
        <div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
            <!--begin::Info-->
            <div class="d-flex align-items-center flex-wrap mr-2">
                <!--begin::Page Title-->
                <h5 class="text-dark font-weight-bold mt-2 mb-2 mr-5 fw-9"><a href="<?= url('/journal'); ?>" class="breadcrum-anchor"><?= _lang($__language,'journal__breadcrums_main'); ?></a></h5>
                <!--end::Page Title-->
                <!--begin::Actions-->
                <div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-4 bg-gray-200"></div>
                <span class="text-muted font-weight-bold mr-4"><?= _lang($__language,'journal__breadcrums_new'); ?></span>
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
                            <!-- journal multiple form add -->
                            <div class="row">
                                <div class="col-md-12">
                                    <form id="journal-form-multiple-entries">
                                        <input type="hidden" name="journal_type" value="simple">
                                        <?php echo csrf_field(); ?>

                                        <div class="row">
                                            <div class="col-md-4"><h6 style="width: 60%; color: red; float: left;"><?= _lang($__language,'journal__form_credit_account_balance'); ?></h6><span id="journal_from_span" style="font-weight: 600; position: relative; bottom: 4px; font-size: 16px;"></span></div>
                                            <div class="col-md-5"><h6 style="width: 50%;  color: red; float: left;"><?= _lang($__language,'journal__form_debit_account_balance'); ?></h6><span id="journal_to_span" style="font-weight: 600; position: relative; bottom: 4px; font-size: 16px;"></span></div>

                                            <div class="col-md-3 text-right">
                                                <a href="javascript:void(0);" data-toggle="modal" data-target="#newCustomerPopup" class="btn btn-transparent-success font-weight-bold mr-2">
                                                <span class="svg-icon svg-icon-md">
                                                    <!--begin::Svg Icon | path:assets/media/svg/icons/Design/Flatten.svg-->
                                                    <span class="svg-icon svg-icon-warning svg-icon-2x"><!--begin::Svg Icon | path:C:\wamp64\www\keenthemes\themes\metronic\theme\html\demo1\dist/../src/media/svg/icons\Code\Plus.svg--><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                                        <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                            <rect x="0" y="0" width="24" height="24"/>
                                                            <circle fill="#000000" opacity="0.3" cx="12" cy="12" r="10"/>
                                                            <path d="M11,11 L11,7 C11,6.44771525 11.4477153,6 12,6 C12.5522847,6 13,6.44771525 13,7 L13,11 L17,11 C17.5522847,11 18,11.4477153 18,12 C18,12.5522847 17.5522847,13 17,13 L13,13 L13,17 C13,17.5522847 12.5522847,18 12,18 C11.4477153,18 11,17.5522847 11,17 L11,13 L7,13 C6.44771525,13 6,12.5522847 6,12 C6,11.4477153 6.44771525,11 7,11 L11,11 Z" fill="#000000"/>
                                                        </g>
                                                    </svg><!--end::Svg Icon--></span>
                                                    <!--end::Svg Icon-->
                                                </span><?= _lang($__language,'customers__form_page_new_customer_btn'); ?></a>
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-md-4">
                                                <?php
                                                if($calendar == 'english'){ ?>
                                                    <div class="form-group">
                                                        <label><?= _lang($__language,'journal__form_date_title'); ?></label>
                                                        <input type="date" name="journal_date" placeholder="<?= _lang($__language,'journal__form_date_placeholder'); ?>" class="form-control custom-bg-input" value="<?php echo date("Y-m-d"); ?>">
                                                    </div>
                                                <?php } else{?>
                                                    <div class="form-group">
                                                        <label><?= _lang($__language,'journal__form_date_title'); ?></label>
                                                        <input type="text" name="journal_date" placeholder="<?= _lang($__language,'journal__form_date_placeholder'); ?>" class="form-control custom-bg-input persian-date" value="<?php echo display_true_date(date("Y/m/d")); ?>">
                                                    </div>
                                                <?php } ?>
                                            </div>
                                            <div class="col-md-4 <?php if($journal_entry_type != ''){echo "pointer-none";}?>">
                                                <div class="form-group">
                                                    <label><?= _lang($__language,'journal__form_transaction_type_title'); ?></label>
                                                    <select class="chosen-select form-control customSelect" name="transaction_type" id="journal_transaction_type_add">
                                                        <option value="debit" <?php if($journal_entry_type == 'debit'){echo "selected='selected'";}?>><?= _lang($__language,'journal__form_transaction_type_debit'); ?></option>
                                                        <option value="credit" <?php if($journal_entry_type == 'credit'){echo "selected='selected'";}?>><?= _lang($__language,'journal__form_transaction_type_credit'); ?></option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label><?= _lang($__language,'journal__form_account_title'); ?></label>
                                                    <select class="chosen-select form-control customSelect journal_account" name="account">
                                                        <option value=""><?= _lang($__language,'journal__form_account_placeholder'); ?></option>
                                                        <?php foreach($customers as $customer){?>
                                                            <option value="<?php echo $customer['uid']; ?>"><?php echo $customer['account']." (".customer_name($customer['uid']).")"; ?></option>
                                                        <?php } ?>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="simple_type_row">
                                            <div class="row">
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label><?= _lang($__language,'journal__form_currency_title'); ?></label>
                                                        <select class="chosen-select form-control customSelect" name="currency" id="journal_currency">
                                                            <option value=""><?= _lang($__language,'journal__form_currency_placeholder'); ?></option>
                                                            <?php foreach($currencies as $currency):?>
                                                            <option value="<?php echo $currency['uid']; ?>"><?php echo $currency['name']; ?></option>
                                                        <?php endforeach;?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label><?= _lang($__language,'journal__form_amount_title'); ?></label>
                                                        <input type="text" name="amount" placeholder="<?= _lang($__language,'journal__form_amount_placeholder'); ?>" class="form-control custom-bg-input">
                                                    </div>
                                                </div>

                                                <div class="col-md-4 form-group">
                                                    <label><?= _lang($__language,'journal__form_description_title'); ?></label>
                                                    <textarea class="form-control custom-bg-input" name="description" placeholder="<?= _lang($__language,'journal__form_description_placeholder'); ?>" rows="1"></textarea>
                                                </div>

                                            </div>
                                        </div>

                                        <div class="row alert alert-custom alert-light-danger fade show p-3 m-0">
                                            <div class="col-md-6">
                                                <div class="checkbox-inline">
                                                    <label class="checkbox checkbox-danger text-danger">
                                                    <input type="checkbox" name="mashkok">
                                                    <span class="checkbox-border-danger"></span><?= _lang($__language,'journal__form_mashkok_title'); ?></label>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="checkbox-inline">
                                                    <label class="checkbox checkbox-danger text-danger">
                                                    <input type="checkbox" name="comm">
                                                    <span class="checkbox-border-danger"></span><?= _lang($__language,'journal__form_comm_title'); ?></label>
                                                </div>
                                            </div>

                                            <div class="col-md-12">
                                                <div class="alert-icon">
                                                    <i class="flaticon-warning"></i>
                                                    <span class="text-danger"><?= _lang($__language,'journal__form_alert_info_title'); ?></span>
                                                </div>
                                            </div>
                                        </div>


                                        <div class="row">
                                            <div class="col-md-12">
                                                <div class="form-group">                             
                                                    <input type="submit" style="width: 100%;" class="btn btn-success custom-design-btn" target="_blank" value="<?= _lang($__language,'journal__new_button_add_to_list'); ?>" />
                                                </div>
                                            </div>
                                        </div>


                                    </form>
                                </div>
                            </div>
                            <!-- journal multiple form add -->

                            <!-- journal entries save form -->

                            <div class="row">
                                <div class="col-md-12">
                                    <form id="jouranl-add-multiple-form" action="<?php echo url('/journal/save-multiple-form');?>">
                                        <?php echo csrf_field(); ?>
                                        <div class="table-responsive">
                                            <table class="table table-bordered" id="journal-multiple-entries-table">
                                                <thead>
                                                    <tr class="text-center">
                                                        <th style="font-size: 13px !important;"><?= _lang($__language,'journal__new_table_head_type'); ?></th>
                                                        <th style="font-size: 13px !important;"><?= _lang($__language,'journal__new_table_head_account'); ?></th>
                                                        <th style="font-size: 13px !important;"><?= _lang($__language,'journal__new_table_head_currency'); ?></th>
                                                        <th style="font-size: 13px !important;"><?= _lang($__language,'journal__new_table_head_amount'); ?></th>
                                                        <th style="font-size: 13px !important;"><?= _lang($__language,'journal__new_table_head_calculation_type'); ?></th>
                                                        <th style="font-size: 13px !important;"><?= _lang($__language,'journal__new_table_head_rate'); ?></th>
                                                        <th style="font-size: 13px !important;"><?= _lang($__language,'journal__new_table_head_debit_currency'); ?></th>
                                                        <th style="font-size: 13px !important;"><?= _lang($__language,'journal__new_table_head_debit_amount'); ?></th>
                                                        <th style="font-size: 13px !important;"><?= _lang($__language,'journal__new_table_head_credit_currency'); ?></th>
                                                        <th style="font-size: 13px !important;"><?= _lang($__language,'journal__new_table_head_credit_amount'); ?></th>
                                                        <th style="font-size: 13px !important;"><?= _lang($__language,'journal__new_table_head_exchange'); ?></th>
                                                        <th style="font-size: 13px !important;"><?= _lang($__language,'journal__new_table_head_action'); ?></th>
                                                    </tr>
                                                </thead>
                                                <tbody id="journal-multiple-entries-tbody" class="tbody-icon">
                                                    
                                                </tbody>
                                            </table>
                                        </div>

                                        <div class="row">
                                            <div class="col-md-12">
                                                <div class="form-group">                             
                                                    <input type="submit" class="btn btn-success custom-design-btn" style="width: 100%;" value="<?= _lang($__language,'journal__new_button_save'); ?>" />
                                                </div>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                            <!-- journal entries save form -->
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

<div class="modal fade" id="convertModal" tabindex="-1" role="dialog" aria-labelledby="convertModal" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document" style="min-width: 1100px;">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="title" id="largeModalLabel"><?= _lang($__language,'journal__new_title_popup'); ?></h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <i aria-hidden="true" class="ki ki-close"></i>
                </button>
            </div>
            <div class="modal-body">
                <form id="journal-modal-form">
                    <?php echo csrf_field(); ?>
                    

                    <div class="row">
                        <div class="col-md-4">
                            <?php
                            if($calendar == 'english'){ ?>
                                <div class="form-group">
                                    <label><?= _lang($__language,'journal__new_popup_exchange_form_date'); ?></label>
                                    <input type="date" name="journal_date" placeholder="<?= _lang($__language,'journal__new_popup_exchange_form_date_placeholder'); ?>" class="form-control custom-bg-input" value="<?php echo date("Y/m/d"); ?>">
                                </div>
                            <?php } else{?>
                                <div class="form-group">
                                    <label><?= _lang($__language,'journal__new_popup_exchange_form_date'); ?></label>
                                    <input type="text" name="journal_date" placeholder="<?= _lang($__language,'journal__new_popup_exchange_form_date_placeholder'); ?>" class="form-control custom-bg-input persian-date" value="<?php echo display_true_date(date("Y/m/d")); ?>">
                                </div>
                            <?php } ?>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label><?= _lang($__language,'journal__new_popup_exchange_form_entry_type'); ?></label>  
                                <select class="chosen-select form-control customSelect form-custom-select" name="transaction_type" id="journal_transaction_type_add">
                                    <option value="debit"><?= _lang($__language,'journal__new_popup_exchange_form_entry_type_debit'); ?></option>
                                    <option value="credit"><?= _lang($__language,'journal__new_popup_exchange_form_entry_type_credit'); ?></option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label><?= _lang($__language,'journal__new_popup_exchange_form_account'); ?></label>
                                <select class="chosen-select form-control customSelect form-custom-select journal_account" name="account">
                                    <option value=""><?= _lang($__language,'journal__new_popup_exchange_form_account_placeholder'); ?></option>
                                    <?php foreach($customers as $customer):?>
                                        <option value="<?php echo $customer['uid']; ?>"><?php echo $customer['account']." (".customer_name($customer['uid']).")"; ?></option>
                                    <?php endforeach;?>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="form-group">
                                <label><?= _lang($__language,'journal__new_popup_exchange_form_entry_type'); ?></label>  
                                <select class="chosen-select form-control customSelect form-custom-select" name="journal_type">
                                    <option value="simple"><?= _lang($__language,'journal__new_popup_exchange_form_type_simple'); ?></option>
                                    <option value="exchange"><?= _lang($__language,'journal__new_popup_exchange_form_type_exchange'); ?></option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-8 form-group">
                            <label><?= _lang($__language,'journal__new_popup_exchange_form_details'); ?></label>
                            <textarea class="form-control custom-bg-input" name="description" id="description_journal" placeholder="<?= _lang($__language,'journal__new_popup_exchange_form_details_placeholder'); ?>" rows="1"></textarea>
                        </div>
                    </div>


                    <div class="simple_type_row">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label><?= _lang($__language,'journal__new_popup_exchange_form_currency'); ?></label>
                                    <select class="chosen-select form-control customSelect form-custom-select" name="currency" id="journal_currency">
                                        <option value=""><?= _lang($__language,'journal__new_popup_exchange_form_currency_placeholder'); ?></option>
                                        <?php foreach($currencies as $currency):?>
                                        <option value="<?php echo $currency['uid']; ?>"><?php echo $currency['name']; ?></option>
                                    <?php endforeach;?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label><?= _lang($__language,'journal__new_popup_exchange_form_amount'); ?></label>
                                    <input type="text" name="amount" placeholder="<?= _lang($__language,'journal__new_popup_exchange_form_amount_placeholder'); ?>" class="form-control custom-bg-input">
                                </div>
                            </div>
                        </div>
                    </div>


                    <div class="exchange_type_row" style="display: none;">
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label><?= _lang($__language,'journal__new_popup_exchange_form_entry_type'); ?></label>  
                                    <select class="chosen-select form-control customSelect form-custom-select" name="calculation_type">
                                        <option value="multiply"><?= _lang($__language,'journal__new_popup_exchange_form_rate_multiple'); ?></option>
                                        <option value="divide"><?= _lang($__language,'journal__new_popup_exchange_form_rate_divide'); ?></option>
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-group">
                                    <label><?= _lang($__language,'journal__new_popup_exchange_form_rate'); ?></label>
                                    <input type="text" name="rate" id="journal_rate" class="form-control custom-bg-input" placeholder="<?= _lang($__language,'journal__new_popup_exchange_form_rate_placeholder'); ?>">
                                </div>
                            </div>

                            <div class="col-md-4 row_debit_exchange">
                                <div class="form-group">
                                    <label><?= _lang($__language,'journal__new_popup_exchange_form_paid_currency'); ?></label>
                                    <select class="chosen-select form-control customSelect form-custom-select" name="paid_currency_debit" id="journal_paid_currency">
                                        <option value=""><?= _lang($__language,'journal__new_popup_exchange_form_paid_currency_placeholder'); ?></option>
                                        <?php foreach($currencies as $currency):?>
                                        <option value="<?php echo $currency['uid']; ?>"><?php echo $currency['name']; ?></option>
                                    <?php endforeach;?>
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-4 row_debit_exchange">
                                <div class="form-group">
                                    <label><?= _lang($__language,'journal__new_popup_exchange_form_paid_amount'); ?></label>
                                    <input type="text" name="paid_amount_debit" class="form-control custom-bg-input" id="paid_amount_debit" placeholder="<?= _lang($__language,'journal__new_popup_exchange_form_paid_amount_placeholder'); ?>">
                                </div>
                            </div>

                            <div class="col-md-4 row_debit_exchange">
                                <div class="form-group">
                                    <label><?= _lang($__language,'journal__new_popup_exchange_form_received_currency'); ?></label>
                                    <select class="chosen-select form-control customSelect form-custom-select" name="recieved_currency_debit" id="journal_recieved_currency">
                                        <option value=""><?= _lang($__language,'journal__new_popup_exchange_form_received_currency_placeholder'); ?></option>
                                        <?php foreach($currencies as $currency):?>
                                        <option value="<?php echo $currency['uid']; ?>"><?php echo $currency['name']; ?></option>
                                    <?php endforeach;?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4 row_debit_exchange">
                                <div class="form-group">
                                    <label><?= _lang($__language,'journal__new_popup_exchange_form_received_amount'); ?></label>
                                    <input type="text" name="recieved_amount_debit" id="recieved_amount_debit" class="form-control custom-bg-input" placeholder="<?= _lang($__language,'journal__new_popup_exchange_form_received_amount_placeholder'); ?>" readonly>
                                </div>
                            </div>

                            <div class="col-md-4 row_credit_exchange" style="display: none;">
                                <div class="form-group">
                                    <label><?= _lang($__language,'journal__new_popup_exchange_form_received_currency'); ?></label>
                                    <select class="chosen-select form-control customSelect form-custom-select" name="recieved_currency_credit" id="journal_recieved_currency_credit">
                                        <option value=""><?= _lang($__language,'journal__new_popup_exchange_form_received_currency_placeholder'); ?></option>
                                        <?php foreach($currencies as $currency):?>
                                        <option value="<?php echo $currency['uid']; ?>"><?php echo $currency['name']; ?></option>
                                    <?php endforeach;?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4 row_credit_exchange" style="display: none;">
                                <div class="form-group">
                                    <label><?= _lang($__language,'journal__new_popup_exchange_form_received_amount'); ?></label>
                                    <input type="text" name="recieved_amount_credit" id="recieved_amount_credit" class="form-control custom-bg-input" placeholder="<?= _lang($__language,'journal__new_popup_exchange_form_received_amount_placeholder'); ?>">
                                </div>
                            </div>
                            <div class="col-md-4 row_credit_exchange" style="display: none;">
                                <div class="form-group">
                                    <label><?= _lang($__language,'journal__new_popup_exchange_form_paid_currency'); ?></label>
                                    <select class="chosen-select form-control customSelect form-custom-select" name="paid_currency_credit" id="journal_paid_currency_credit">
                                        <option value=""><?= _lang($__language,'journal__new_popup_exchange_form_paid_currency_placeholder'); ?></option>
                                        <?php foreach($currencies as $currency):?>
                                        <option value="<?php echo $currency['uid']; ?>"><?php echo $currency['name']; ?></option>
                                    <?php endforeach;?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4 row_credit_exchange" style="display: none;">
                                <div class="form-group">
                                    <label><?= _lang($__language,'journal__new_popup_exchange_form_paid_amount'); ?></label>
                                    <input type="text" name="paid_amount_credit" class="form-control custom-bg-input" id="paid_amount_credit" placeholder="<?= _lang($__language,'journal__new_popup_exchange_form_paid_amount_placeholder'); ?>" readonly>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row alert alert-custom alert-light-danger fade show p-3 m-0">
                        <div class="col-md-6">
                            <div class="checkbox-inline">
                                <label class="checkbox checkbox-danger text-danger">
                                <input type="checkbox" class="mashkok_checkbox_button" name="mashkok">
                                <span></span><?= _lang($__language,'journal__form_mashkok_title'); ?></label>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="checkbox-inline">
                                <label class="checkbox checkbox-danger text-danger">
                                <input type="checkbox" class="comm_checkbox_button" name="comm">
                                <span></span><?= _lang($__language,'journal__form_comm_title'); ?></label>
                            </div>
                        </div>

                        <div class="col-md-12">
                            <div class="alert-icon">
                                <i class="flaticon-warning"></i>
                                <span class="text-danger"><?= _lang($__language,'journal__form_alert_info_title'); ?></span>
                            </div>
                        </div>
                    </div>


                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">                             
                                <input type="submit" style="width: 100%;" class="btn btn-success" value="<?= _lang($__language,'journal__new_popup_exchange_button_update'); ?>"/>
                            </div>
                        </div>
                    </div>


            </form>
            </div>
        </div>
    </div>
</div>
<!--end::Modal-->