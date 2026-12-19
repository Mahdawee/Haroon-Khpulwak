            <input type="hidden" name="system_active_page" id="system_active_page" value="<?= $active_page_value; ?>">
            <span id="delete-popup-confirm-title" class="display-none"><?= _lang($__language,'general__popup_confirm_delete_title'); ?></span>
            <span id="delete-popup-confirm-title-note" class="display-none"><?= _lang($__language,'general__popup_confirm_delete_note'); ?></span>
            <span id="delete-popup-confirm-button-cancel" class="display-none"><?= _lang($__language,'general__popup_confirm_delete_button_cancel'); ?></span>
            <span id="delete-popup-confirm-button-confirm" class="display-none"><?= _lang($__language,'general__popup_confirm_delete_button_confirm'); ?></span>
            <span id="delete-popup-confirm-success-title" class="display-none"><?= _lang($__language,'general__popup_confirm_delete_success_title'); ?></span>
            <span id="delete-popup-confirm-success-title-note" class="display-none"><?= _lang($__language,'general__popup_confirm_delete_success_note'); ?></span>
            <span id="delete-popup-confirm-success" class="display-none"><?= _lang($__language,'general__popup_confirm_delete_success'); ?></span>

            <span id="delete-popup-confirm-entries-exist" class="display-none"><?= _lang($__language,'general__popup_confirm_delete_entries_exist'); ?></span>
            <span id="delete-popup-confirm-entries-exist-note" class="display-none"><?= _lang($__language,'general__popup_confirm_delete_entries_exist_note'); ?></span>

            <span id="currencies-popup-confirm-title" class="display-none"><?= _lang($__language,'general__popup_confirm_both_currencies_should_not_same'); ?></span>
            <span id="currencies-popup-confirm-button-cancel" class="display-none"><?= _lang($__language,'general__popup_confirm_both_currencies_cancel'); ?></span>
            <span id="currencies-popup-confirm-button-confirm" class="display-none"><?= _lang($__language,'general__popup_confirm_both_currencies_confirm'); ?></span>

            <span id="accounts-popup-confirm-title" class="display-none"><?= _lang($__language,'general__popup_confirm_both_accounts_should_not_same'); ?></span>
            <span id="accounts-popup-confirm-button-cancel" class="display-none"><?= _lang($__language,'general__popup_confirm_both_accounts_cancel'); ?></span>
            <span id="accounts-popup-confirm-button-confirm" class="display-none"><?= _lang($__language,'general__popup_confirm_both_accounts_confirm'); ?></span>

            <span id="balancesheet-hide-popup-confirm-title" class="display-none"><?= _lang($__language,'general__balancesheet_hide_popup_confirm_title'); ?></span>
            <span id="balancesheet-hide-popup-confirm-title-note" class="display-none"><?= _lang($__language,'general__balancesheet_hide_popup_confirm_title_note'); ?></span>
            <span id="balancesheet-hide-popup-confirm-button-cancel" class="display-none"><?= _lang($__language,'general__balancesheet_hide_popup_confirm_button_cancel'); ?></span>
            <span id="balancesheet-hide-popup-confirm-button-confirm" class="display-none"><?= _lang($__language,'general__balancesheet_hide_popup_confirm_button_confirm'); ?></span>

            <span id="balancesheet-show-popup-confirm-title" class="display-none"><?= _lang($__language,'general__balancesheet_show_popup_confirm_title'); ?></span>
            <span id="balancesheet-show-popup-confirm-title-note" class="display-none"><?= _lang($__language,'general__balancesheet_show_popup_confirm_title_note'); ?></span>
            <span id="balancesheet-show-popup-confirm-button-cancel" class="display-none"><?= _lang($__language,'general__balancesheet_show_popup_confirm_button_cancel'); ?></span>
            <span id="balancesheet-show-popup-confirm-button-confirm" class="display-none"><?= _lang($__language,'general__balancesheet_show_popup_confirm_button_confirm'); ?></span>

            <span id="balancesheet-show-all-popup-confirm-title" class="display-none"><?= _lang($__language,'general__balancesheet_show_all_popup_confirm_title'); ?></span>
            <span id="balancesheet-show-all-popup-confirm-title-note" class="display-none"><?= _lang($__language,'general__balancesheet_show_all_popup_confirm_title_note'); ?></span>
            <span id="balancesheet-show-all-popup-confirm-button-cancel" class="display-none"><?= _lang($__language,'general__balancesheet_show_all_popup_confirm_button_cancel'); ?></span>
            <span id="balancesheet-show-all-popup-confirm-button-confirm" class="display-none"><?= _lang($__language,'general__balancesheet_show_all_popup_confirm_button_confirm'); ?></span>

            <span id="dashboad-net-profit-popup-confirm-title" class="display-none"><?= _lang($__language,'general__dashboad_net_profit_popup_confirm_title'); ?></span>
            <span id="dashboad-net-profit-popup-confirm-title-note" class="display-none"><?= _lang($__language,'general__dashboad_net_profit_popup_confirm_title_note'); ?></span>
            <span id="dashboad-net-profit-popup-confirm-button-cancel" class="display-none"><?= _lang($__language,'general__dashboad_net_profit_popup_confirm_button_cancel'); ?></span>
            <span id="dashboad-net-profit-popup-confirm-button-confirm" class="display-none"><?= _lang($__language,'general__dashboad_net_profit_popup_confirm_button_confirm'); ?></span>
            <span id="rec-hawala-transffered-span" class="display-none"><?= _lang($__language,'channel_sent_hawala__listing_thead_status_transferred'); ?></span>
            <span id="rec-hawala-passed-span" class="display-none"><?= _lang($__language,'channel_sent_hawala__listing_thead_status_passed'); ?></span>
            <span id="data-import-message" class="display-none"><?= _lang($__language,'data_import_export__title_export_no_data_exist'); ?></span>
            <span id="data-company-account" class="display-none"><?= branch_company_account(); ?></span>
            <span id="data-system-hawala-type" class="display-none"><?= env('SYSTEM_HAWALA'); ?></span>


            <!--begin::Footer-->
            <div class="footer bg-white py-4 d-flex flex-lg-column" id="kt_footer">
                <!--begin::Container-->
                <div class="container-fluid d-flex flex-column flex-md-row align-items-center justify-content-between">
                    <!--begin::Copyright-->
                    <div class="text-dark order-2 order-md-1">
                        <span class="text-muted font-weight-bold mr-2"><?= date('Y'); ?>©</span>
                    </div>
                    <!--end::Copyright-->
                    <!--begin::Nav-->
                    <div class="nav nav-dark">
                        <span><?= _lang($__language,'general__footer_company_information_text'); ?></span>
                    </div>
                    <!--end::Nav-->
                </div>
                <!--end::Container-->
            </div>
            <!--end::Footer-->
        </div>
        <!--end::Wrapper-->
    </div>
    <!--end::Page-->
</div>
<!--end::Main-->





<!------------------------------------------- supporting panels html ------------------------------------------->
<!--begin::Scrolltop-->
<div id="kt_scrolltop" class="scrolltop">
    <span class="svg-icon">
        <!--begin::Svg Icon | path:assets/media/svg/icons/Navigation/Up-2.svg-->
        <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
            <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                <polygon points="0 0 24 0 24 24 0 24" />
                <rect fill="#000000" opacity="0.3" x="11" y="10" width="2" height="10" rx="1" />
                <path d="M6.70710678,12.7071068 C6.31658249,13.0976311 5.68341751,13.0976311 5.29289322,12.7071068 C4.90236893,12.3165825 4.90236893,11.6834175 5.29289322,11.2928932 L11.2928932,5.29289322 C11.6714722,4.91431428 12.2810586,4.90106866 12.6757246,5.26284586 L18.6757246,10.7628459 C19.0828436,11.1360383 19.1103465,11.7686056 18.7371541,12.1757246 C18.3639617,12.5828436 17.7313944,12.6103465 17.3242754,12.2371541 L12.0300757,7.38413782 L6.70710678,12.7071068 Z" fill="#000000" fill-rule="nonzero" />
            </g>
        </svg>
        <!--end::Svg Icon-->
    </span>
</div>
<!--end::Scrolltop-->
<!--begin::Sticky Toolbar-->

<!--end::Sticky Toolbar-->
<!--begin::Demo Panel-->

<!--end::Demo Panel-->
<!------------------------------------------- supporting panels html ------------------------------------------->


<?php

$company_account = branch_company_account();
$currencies = fetch_table("currencies");
$categories = fetch_table("expense_categories");
$tra_num = count(fetch_table("transactions")) + 1;
// for sent hawala popup
$hawala_num = 1;
$_customer = '';
$_currency = '';



?>



<!-- exchange popup-->
<?php if(isset($hide_exchange_popup) && $hide_exchange_popup == 'no'){?>
<div class="modal fade" id="exchangeModalForm" tabindex="-1" role="dialog" aria-labelledby="exchangeModalForm" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
        <div class="modal-content custom-design-modal-content">
            <div class="modal-header custom-design-modal-header">
                <h4 class="title popup-header-title" id="largeModalLabel">
                    <?= _lang($__language,'exchange__form_page_title'); ?>
                    <a href="javascript:void(0)" class="btn btn-light-danger btn-sm mr-3 exchange-form-info-btn"><i class="flaticon2-plus icon-sm"></i><?= _lang($__language,'exchange__form_input_title_button_title'); ?></a>
                    
                </h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <i aria-hidden="true" class="ki ki-close popup-close-icon"></i>
                </button>
            </div>
            <div class="modal-body custom-design-modal-body">
                

                <form id="exchange-form" class="exchange-footer-form" action="<?php echo url('/exchange/save');?>">
                    <input type="hidden" name="company_account_ex" data-name="<?= customer_name_with_account($company_account); ?>" value="<?= $company_account; ?>">
                    <input type="hidden" name="form_entry" value="yes">
                    <input type="hidden" name="calculation_input" value="sale_amount">
                    <?php echo csrf_field(); ?>
                    <?php if(user_list_type() == 'black_list'){?>
                    <div class="row" id="exchange_customer_balane_row" style="display: none; border-bottom: 1px solid lightgray; margin-bottom: 5px;">
                        <div class="col-md-6"><h6 style="width: 60%; color: red; float: left;"><?= _lang($__language,'exchange__form_purchase_account_balance'); ?></h6><span id="exchange_purchase_account_span" style="font-weight: 600; position: relative; bottom: 4px; font-size: 16px;"></span></div>
                        <div class="col-md-6"><h6 style="width: 50%;  color: red; float: left;"><?= _lang($__language,'exchange__form_sale_account_balance'); ?></h6><span id="exchange_sale_account_span" style="font-weight: 600; position: relative; bottom: 4px; font-size: 16px;"></span></div>
                    </div>
                    <?php } ?>
                    <div class="row">

                        <div class="col-md-4 exchange-form-info-col display-none">
                            <div class="form-group">
                                <label><?= _lang($__language,'exchange__form_input_sender_info_name'); ?></label>
                                <input type="text" name="customer_info_name" class="form-control custom-bg-input">
                            </div>
                        </div>

                        <div class="col-md-4 exchange-form-info-col display-none">
                            <div class="form-group">
                                <label><?= _lang($__language,'exchange__form_input_sender_info_father_name'); ?></label>
                                <input type="text" name="customer_info_father_name" class="form-control custom-bg-input">
                            </div>
                        </div>

                        <div class="col-md-4 exchange-form-info-col display-none">
                            <div class="form-group">
                                <label><?= _lang($__language,'exchange__form_input_sender_info_mobile'); ?></label>
                                <input type="text" name="customer_info_mobile" class="form-control custom-bg-input">
                            </div>
                        </div>

                        <div class="col-md-4 exchange-form-info-col display-none">
                            <div class="form-group">
                                <label><?= _lang($__language,'exchange__form_input_sender_info_address'); ?></label>
                                <input type="text" name="customer_info_address" class="form-control custom-bg-input">
                            </div>
                        </div>

                        <div class="col-md-4 exchange-form-info-col display-none">
                            <div class="form-group">
                                <label><?= _lang($__language,'exchange__form_input_sender_info_tazkira'); ?></label>
                                <input type="text" name="customer_info_tazkira" class="form-control custom-bg-input">
                            </div>
                        </div>

                        <div class="col-md-4 exchange-form-info-col display-none">
                            <div class="form-group">
                                <label><?= _lang($__language,'exchange__form_input_sender_info_source_of_income'); ?></label>
                                <input type="text" name="source_of_income" class="form-control custom-bg-input">
                            </div>
                        </div>

                        <div class="col-md-4 exchange-form-info-col display-none">
                            <div class="form-group">
                                <label><?= _lang($__language,'exchange__form_input_sender_info_goal_of_exchange'); ?></label>
                                <input type="text" name="goal_of_exchange" class="form-control custom-bg-input">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label><?= _lang($__language,'exchange__form_exchange_type'); ?></label>  
                                <select class="chosen-select form-control customSelect form-custom-select" name="exchange_type">
                                    <option value="cash_exchange"><?= _lang($__language,'exchange__form_exchange_type_cash'); ?></option>
                                    <option value="account_exchange"><?= _lang($__language,'exchange__form_exchange_type_account'); ?></option>
                                    <option value="client_to_client"><?= _lang($__language,'exchange__form_exchange_type_client_to_client'); ?></option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="form-group">
                                <label><?= _lang($__language,'exchange__form_exchange_type_transaction'); ?></label>  
                                <select class="chosen-select form-control customSelect form-custom-select" name="sale_purchase_ex">
                                    <option value="purchase"><?= _lang($__language,'exchange__form_transaction_type_purchase'); ?></option>
                                    <option value="sale"><?= _lang($__language,'exchange__form_transaction_type_sale'); ?></option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <?php
                            if($calendar == 'english'){ ?>
                                <div class="form-group">
                                    <label><?= _lang($__language,'exchange__form_input_date'); ?></label>
                                    <input type="date" name="exchange_date" placeholder="<?= _lang($__language,'exchange__form_input_date_placeholder'); ?>" class="form-control custom-bg-input" value="<?php echo date("Y-m-d"); ?>">
                                </div>
                            <?php } else{?>
                                <div class="form-group">
                                    <label><?= _lang($__language,'exchange__form_input_date'); ?></label>
                                    <input type="text" name="exchange_date" placeholder="<?= _lang($__language,'exchange__form_input_date_placeholder'); ?>" class="form-control custom-bg-input persian-date" value="<?php echo display_true_date(date("Y/m/d")); ?>">
                                </div>
                            <?php } ?>
                        </div>

                        <div class="col-md-4">
                            <div class="form-group">
                                <label><?= _lang($__language,'exchange__form_input_purchase_currency'); ?></label>
                                <select class="chosen-select form-control customSelect form-custom-select" name="purchase_currency" id="exchange_purchase_currency">
                                    
                                </select>
                            </div>
                        </div>


                        <div class="col-md-4">
                            <div class="form-group">
                                <label><?= _lang($__language,'exchange__form_input_purchase_amount'); ?></label>
                                <input type="text" name="purchase_amount" placeholder="<?= _lang($__language,'exchange__form_input_purchase_amount_placeholder'); ?>" class="form-control custom-bg-input exchange_purchase_amount amount_from_calculate">
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="form-group">
                                <label><?= _lang($__language,'exchange__form_input_sale_currency'); ?></label>
                                <select class="chosen-select form-control customSelect form-custom-select" name="sale_currency" id="exchange_sale_currency">
                                    
                                </select>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="form-group">
                                <label><?= _lang($__language,'exchange__form_input_rate'); ?></label>
                                <input type="text" name="rate" placeholder="<?= _lang($__language,'exchange__form_input_rate_placeholder'); ?>" class="form-control custom-bg-input exchange_rate_field">
                                <input type="hidden" name="rate_field_default" class="form-control custom-bg-input exchange_rate_field_default">
                            </div>
                        </div>                        


                        <div class="col-md-4">
                            <div class="form-group">
                                <label><?= _lang($__language,'exchange__form_input_rate_calculation'); ?></label>  
                                <select class="chosen-select form-control customSelect form-custom-select" name="exchange_calculation_type">
                                    <option value="multiply_exchange"><?= _lang($__language,'exchange__form_input_rate_multiply'); ?></option>
                                    <option value="divide_exchange"><?= _lang($__language,'exchange__form_input_rate_divide'); ?></option>
                                </select>
                            </div>
                        </div>                                              

                        
                        <div class="col-md-4">
                            <div class="form-group">
                                <label><?= _lang($__language,'exchange__form_input_sale_amount'); ?></label>
                                <input type="text" name="sale_amount" placeholder="<?= _lang($__language,'exchange__form_input_sale_amount_placeholder'); ?>" class="form-control custom-bg-input exchange_sale_amount amount_to_calculate">
                                <input type="hidden" name="sale_amount_default" placeholder="<?= _lang($__language,'exchange__form_input_sale_amount_placeholder'); ?>" class="form-control custom-bg-input exchange_sale_amount_default">
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="form-group">
                                <label><?= _lang($__language,'exchange__form_input_profit_loss'); ?><span class="profit-loss-label"></span></label>
                                <input type="text" name="profit_loss" class="form-control custom-bg-input exchange_profit_loss_amount">
                                <input type="hidden" name="profit_status" class="form-control custom-bg-input exchange_profit_status" readonly>
                            </div>
                        </div>

                        <div class="col-md-4 exchange_purchase_account_col exchange_account_row" style="display: none;">
                            <div class="form-group">
                                <label style="display: block;"><?= _lang($__language,'exchange__form_input_purchase_account'); ?></label>
                                <select class="chosen-select form-control customSelect form-custom-select" name="purchase_account" id="exchange_purchase_account">

                                </select>
                            </div>
                        </div>
                        <div class="col-md-4 exchange_sale_account_col exchange_account_row" style="display: none;">
                            <div class="form-group">
                                <label style="display: block;"><?= _lang($__language,'exchange__form_input_sale_account'); ?></label>
                                <select class="chosen-select form-control customSelect form-custom-select" name="sale_account" id="exchange_sale_account">
                                    
                                </select>
                            </div>
                        </div>

                        <div class="col-md-4 form-group">
                            <label><?= _lang($__language,'exchange__form_input_details'); ?></label>
                            <input class="form-control custom-bg-input" name="description" placeholder="<?= _lang($__language,'exchange__form_input_details_placeholder'); ?>">
                        </div>
                        <div class="col-md-4 hawala_doc_col">
                            <div class="form-group">
                                <label><?= _lang($__language,'exchange__form_input_document'); ?></label>
                                <div class="body">
                                    <input type="file" class="dropify" name="exchange_doc">
                                </div>
                            </div>
                        </div>

                    </div>

                    <div class="row alert alert-custom alert-light-warning fade show p-3 m-0">

                        <div class="col-md-12">
                            <div class="alert-icon">
                                <i class="flaticon-warning"></i>
                                <span class="text-warning"><?= _lang($__language,'exchange__form_alert_info_title'); ?></span>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-12 text-right mt-2">
                            <button type="button" class="btn btn-danger btn-shadow font-weight-bold" data-dismiss="modal"><?= _lang($__language,'general__popup_close_button'); ?></button>
                            <button class="btn btn-success btn-shadow font-weight-bold" type="submit">
                                <span class="svg-icon svg-icon-white svg-icon-2x"><!--begin::Svg Icon | path:C:\wamp64\www\keenthemes\themes\metronic\theme\html\demo1\dist/../src/media/svg/icons\Code\Plus.svg--><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                    <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                        <rect x="0" y="0" width="24" height="24"/>
                                        <circle fill="#000000" opacity="0.3" cx="12" cy="12" r="10"/>
                                        <path d="M11,11 L11,7 C11,6.44771525 11.4477153,6 12,6 C12.5522847,6 13,6.44771525 13,7 L13,11 L17,11 C17.5522847,11 18,11.4477153 18,12 C18,12.5522847 17.5522847,13 17,13 L13,13 L13,17 C13,17.5522847 12.5522847,18 12,18 C11.4477153,18 11,17.5522847 11,17 L11,13 L7,13 C6.44771525,13 6,12.5522847 6,12 C6,11.4477153 6.44771525,11 7,11 L11,11 Z" fill="#000000"/>
                                    </g>
                                </svg><!--end::Svg Icon--></span>
                                <?= _lang($__language,'exchange__form_input_save_button'); ?>
                            </button>
                        </div>
                    </div>


                </form>






            </div>
        </div>
    </div>
</div>
<?php } ?>

<!-- exchange popup-->




<!-- cheque popup-->
<?php if(isset($hide_cheque_popup) && $hide_cheque_popup == 'no'){?>
    <!-- <input type="hidden" name="form_entry" value="yes"> -->
<div class="modal fade" id="chequeModalForm" tabindex="-1" role="dialog" aria-labelledby="chequeModalForm" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
        <div class="modal-content custom-design-modal-content">
            <div class="modal-header custom-design-modal-header">
                <h4 class="title popup-header-title" id="largeModalLabel"><?= _lang($__language,'cheques__form_page_title'); ?></h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <i aria-hidden="true" class="ki ki-close popup-close-icon"></i>
                </button>
            </div>
            <div class="modal-body custom-design-modal-body">

                <form id="cheque-form" class="cheque-footer-form" action="<?php echo url('/cheques/save');?>">
                    <input type="hidden" name="form_entry" value="yes">
                    <?php echo csrf_field(); ?>
                    <div class="row" style="display: none;">
                        <div class="col-md-12 text-center pd-1">
                            <div class="radio-inline">
                                <label class="radio radio-accent radio-success">
                                <input type="radio" name="entry_type" id="single" value="single" checked>
                                <span></span><?= _lang($__language,'cheques__form_entry_type_single'); ?> </label>
                                <label class="radio radio-accent radio-danger">
                                <input type="radio" name="entry_type" id="multiple" value="multiple">
                                <span></span><?= _lang($__language,'cheques__form_entry_type_multiple'); ?> </label>
                            </div>
                        </div>
                    </div>


                    <div class="row">
                        <div class="col-md-4">
                            <?php
                            if($calendar == 'english'){ ?>
                                <div class="form-group">
                                    <label><?= _lang($__language,'cheques__form_input_date'); ?></label>
                                    <input type="date" name="cheque_date" value="<?php echo date("Y-m-d"); ?>" placeholder="<?= _lang($__language,'cheques__form_input_date_placeholder'); ?>" class="form-control custom-bg-input">
                                </div>
                            <?php } else{?>
                                <div class="form-group">
                                    <label><?= _lang($__language,'cheques__form_input_date'); ?></label>
                                    <input type="text" name="cheque_date" value="<?php echo display_true_date(date("Y/m/d")); ?>" placeholder="<?= _lang($__language,'cheques__form_input_date_placeholder'); ?>" class="form-control custom-bg-input persian-date">
                                </div>
                            <?php } ?>
                        </div>

                        <div class="col-md-4">
                            <div class="form-group">
                                <label><?= _lang($__language,'cheques__form_input_cheques_number'); ?></label>
                                <input type="text" name="cheque_num"  placeholder="<?= _lang($__language,'cheques__form_input_cheques_number_placeholder'); ?>" class="form-control custom-bg-input">
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="form-group">
                                <label><?= _lang($__language,'cheques__form_input_account'); ?> <span id="cheques_account_balance" style="font-weight: 600; margin: 0px 14px; color: red !important; position: relative; bottom: 4px; font-size: 16px;"></span></label>
                                <select class="chosen-select form-control customSelect form-custom-select" name="cheque_account" id="cheque_account">
                                    
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label><?= _lang($__language,'cheques__form_input_currency'); ?></label>
                                <select class="chosen-select form-control customSelect form-custom-select" name="cheque_currency" id="cheque_currency">
                                    
                                </select>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="form-group">
                                <label><?= _lang($__language,'cheques__form_input_amount'); ?></label>
                                <input type="text" name="cheque_amount" placeholder="<?= _lang($__language,'cheques__form_input_amount_placeholder'); ?>" class="form-control custom-bg-input">
                            </div>
                        </div>

                        <div class="col-md-4 form-group">
                            <label><?= _lang($__language,'cheques__form_input_details'); ?></label>
                            <input class="form-control custom-bg-input" type="text" name="description" placeholder="<?= _lang($__language,'cheques__form_input_details_placeholder'); ?>">
                        </div>
                        <div class="col-md-4 hawala_doc_col">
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

                    <div class="row">
                        <div class="col-md-12 text-right mt-2">
                            <button type="button" class="btn btn-danger btn-shadow font-weight-bold" data-dismiss="modal"><?= _lang($__language,'general__popup_close_button'); ?></button>
                            <button class="btn btn-success btn-shadow font-weight-bold" type="submit">
                                <span class="svg-icon svg-icon-white svg-icon-2x"><!--begin::Svg Icon | path:C:\wamp64\www\keenthemes\themes\metronic\theme\html\demo1\dist/../src/media/svg/icons\Code\Plus.svg--><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                    <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                        <rect x="0" y="0" width="24" height="24"/>
                                        <circle fill="#000000" opacity="0.3" cx="12" cy="12" r="10"/>
                                        <path d="M11,11 L11,7 C11,6.44771525 11.4477153,6 12,6 C12.5522847,6 13,6.44771525 13,7 L13,11 L17,11 C17.5522847,11 18,11.4477153 18,12 C18,12.5522847 17.5522847,13 17,13 L13,13 L13,17 C13,17.5522847 12.5522847,18 12,18 C11.4477153,18 11,17.5522847 11,17 L11,13 L7,13 C6.44771525,13 6,12.5522847 6,12 C6,11.4477153 6.44771525,11 7,11 L11,11 Z" fill="#000000"/>
                                    </g>
                                </svg><!--end::Svg Icon--></span>
                                <?= _lang($__language,'cheques__form_input_save_button'); ?>
                            </button>
                        </div>
                    </div>


                </form>

            </div>
        </div>
    </div>
</div>
<?php } ?>

<!-- cheque popup-->


<!-- Expenses popup-->
<?php if(isset($hide_Expenses_popup) && $hide_Expenses_popup == 'no'){?>
    <!-- <input type="hidden" name="form_entry" value="yes"> -->
<div class="modal fade" id="expenseModalForm" tabindex="-1" role="dialog" aria-labelledby="expenseModalForm" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
        <div class="modal-content custom-design-modal-content">
            <div class="modal-header custom-design-modal-header">
                <h4 class="title popup-header-title" id="largeModalLabel"><?= _lang($__language,'expenses__form_page_title'); ?></h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <i aria-hidden="true" class="ki ki-close popup-close-icon"></i>
                </button>
            </div>
            <div class="modal-body custom-design-modal-body">

                <form id="expense-form" action="<?php echo url('/expenses/save');?>">
                    <?php echo csrf_field(); ?>
                    <input type="hidden" name="form_entry" value="yes">
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label><?= _lang($__language,'expenses__form_type'); ?></label>  
                                <select class="chosen-select form-control customSelect form-custom-select" name="expense_type">
                                    <option value="simple_expense"><?= _lang($__language,'expenses__form_type_simple'); ?></option>
                                    <option value="exchange_expense"><?= _lang($__language,'expenses__form_type_exchange'); ?></option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <?php
                            if($calendar == 'english'){ ?>
                                <div class="form-group">
                                    <label><?= _lang($__language,'expenses__form_input_date'); ?></label>
                                    <input type="date" name="expense_date" value="<?php echo date("Y-m-d"); ?>" placeholder="<?= _lang($__language,'expenses__form_input_date_placeholder'); ?>" class="form-control custom-bg-input">
                                </div>
                            <?php } else{?>
                                <div class="form-group">
                                    <label><?= _lang($__language,'expenses__form_input_date'); ?></label>
                                    <input type="text" name="expense_date" value="<?php echo display_true_date(date("Y/m/d")); ?>" placeholder="<?= _lang($__language,'expenses__form_input_date_placeholder'); ?>" class="form-control custom-bg-input persian-date">
                                </div>
                            <?php } ?>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label><?= _lang($__language,'expenses__form_input_name'); ?></label>
                                <input type="text" name="expense_title" placeholder="<?= _lang($__language,'expenses__form_input_name_placeholder'); ?>" class="form-control custom-bg-input">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label><?= _lang($__language,'expenses__form_input_category'); ?></label>
                                <select class="chosen-select form-control customSelect form-custom-select" name="expense_category">
                                    <option value=""><?= _lang($__language,'expenses__form_input_category_placeholder'); ?></option>
                                    <?php foreach($categories as $category):?>
                                    <option value="<?php echo $category['uid']; ?>"><?php echo $category['name']; ?></option>
                                <?php endforeach;?>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label><?= _lang($__language,'expenses__form_input_currency'); ?></label>
                                <select class="chosen-select form-control customSelect form-custom-select" name="expense_currency_1">
                                    <option value=""><?= _lang($__language,'expenses__form_input_currency_placeholder'); ?></option>
                                    <?php foreach($currencies as $currency):?>
                                    <option value="<?php echo $currency['uid']; ?>"><?php echo $currency['name']; ?></option>
                                <?php endforeach;?>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label><?= _lang($__language,'expenses__form_input_amount'); ?></label>
                                <input type="text" name="expense_amount_1" placeholder="<?= _lang($__language,'expenses__form_input_amount_placeholder'); ?>" class="form-control custom-bg-input">
                            </div>
                        </div>

                        <div class="col-md-4 expense_exchange_row" style="display: none;">
                            <div class="form-group">
                                <label><?= _lang($__language,'expenses__form_input_exchange_currency'); ?></label>
                                <select class="chosen-select form-control customSelect form-custom-select" name="expense_currency_2">
                                    <option value=""><?= _lang($__language,'expenses__form_input_exchange_currency_placeholder'); ?></option>
                                    <?php foreach($currencies as $currency):?>
                                    <option value="<?php echo $currency['uid']; ?>"><?php echo $currency['name']; ?></option>
                                <?php endforeach;?>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4 expense_exchange_row" style="display: none;">
                            <div class="form-group">
                                <label><?= _lang($__language,'expenses__form_input_exchange_amount'); ?></label>
                                <input type="text" name="expense_amount_2" placeholder="<?= _lang($__language,'expenses__form_input_exchange_amount_placeholder'); ?>" class="form-control custom-bg-input">
                            </div>
                        </div>

                        <div class="col-md-4">
                            <label><?= _lang($__language,'expenses__form_input_details'); ?></label>
                            <input class="form-control custom-bg-input" type="text" name="description" placeholder="<?= _lang($__language,'expenses__form_input_details_placeholder'); ?>">
                        </div>

                        <div class="col-md-12">
                            <div class="row alert alert-custom alert-light-warning fade show p-3 m-0 mt-6">

                                <div class="col-md-12">
                                    <div class="alert-icon">
                                        <i class="flaticon-warning"></i>&nbsp;&nbsp;
                                        <span class="text-warning"><?= _lang($__language,'expenses__form_alert_info_title'); ?></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12 text-right mt-2">
                            <div class="form-group">                    
                                <button type="button" class="btn btn-danger btn-shadow font-weight-bold" data-dismiss="modal"><?= _lang($__language,'general__popup_close_button'); ?></button>         
                                <button class="btn btn-success btn-shadow font-weight-bold" type="submit">
                                    <span class="svg-icon svg-icon-white svg-icon-2x"><!--begin::Svg Icon | path:C:\wamp64\www\keenthemes\themes\metronic\theme\html\demo1\dist/../src/media/svg/icons\Code\Plus.svg--><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                        <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                            <rect x="0" y="0" width="24" height="24"/>
                                            <circle fill="#000000" opacity="0.3" cx="12" cy="12" r="10"/>
                                            <path d="M11,11 L11,7 C11,6.44771525 11.4477153,6 12,6 C12.5522847,6 13,6.44771525 13,7 L13,11 L17,11 C17.5522847,11 18,11.4477153 18,12 C18,12.5522847 17.5522847,13 17,13 L13,13 L13,17 C13,17.5522847 12.5522847,18 12,18 C11.4477153,18 11,17.5522847 11,17 L11,13 L7,13 C6.44771525,13 6,12.5522847 6,12 C6,11.4477153 6.44771525,11 7,11 L11,11 Z" fill="#000000"/>
                                        </g>
                                    </svg><!--end::Svg Icon--></span>
                                    <?= _lang($__language,'expenses__form_input_save_button'); ?>
                                </button>
                            </div>
                        </div>
                    </div>
                </form>

            </div>
        </div>
    </div>
</div>
<?php } ?>

<!-- Expenses popup-->



<!-- SENT HAWALA popup-->
<?php if(isset($hide_sent_hawala_popup) && $hide_sent_hawala_popup == 'no'){?>
    <!-- <input type="hidden" name="form_entry" value="yes"> -->
<div class="modal fade" id="sentHawalaModalForm" tabindex="-1" role="dialog" aria-labelledby="sentHawalaModalForm" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl" role="document">
        <div class="modal-content custom-design-modal-content">
            <div class="modal-header custom-design-modal-header">
                <h4 class="title popup-header-title" id="largeModalLabel"><?= _lang($__language,'sent_hawala__form_page_title'); ?></h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <i aria-hidden="true" class="ki ki-close popup-close-icon"></i>
                </button>
            </div>
            <div class="modal-body custom-design-modal-body">

                <form id="sent-hawala-mulitple-entries-form" class="sent-hawala-footer-form" action="<?php echo url('/sent_hawala/save');?>" style="z-index: 1;">
                    <input type="hidden" name="form_entry" value="yes">
                    <input type="hidden" id="company_account" value="<?php echo branch_company_account(); ?>">
                    <input type="hidden" id="company_account_name" value="<?php echo customer_account(branch_company_account()); ?>">


                    <div class="row">
                        <div class="col-md-6">
                            

                            <div class="row">

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label><?= _lang($__language,'sent_hawala__form_transaction_type'); ?></label>  
                                        <select class="chosen-select form-control customSelect form-custom-select" name="hawala_is_rate">
                                            <option value="simple"><?= _lang($__language,'sent_hawala__form_transaction_type_simple'); ?></option>
                                            <option value="exchange"><?= _lang($__language,'sent_hawala__form_transaction_type_exchange'); ?></option>
                                        </select>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label><?= _lang($__language,'sent_hawala__form_hawala_type'); ?></label>  
                                        <select class="chosen-select form-control customSelect form-custom-select" name="sent_hawala_type">
                                            <option value="sent_hawala_cash"><?= _lang($__language,'sent_hawala__form_hawala_type_cash'); ?></option>
                                            <option value="sent_hawala_account"><?= _lang($__language,'sent_hawala__form_hawala_type_account'); ?></option>
                                        </select>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <?php
                                    if($calendar == 'english'){ ?>
                                        <div class="form-group">
                                            <label><?= _lang($__language,'sent_hawala__form_input_date'); ?></label>
                                            <input type="date" name="sent_hawala_date" placeholder="<?= _lang($__language,'sent_hawala__form_input_date_placeholder'); ?>" class="form-control custom-bg-input cv-required" value="<?php echo date("Y-m-d"); ?>">
                                        </div>
                                    <?php } else{?>
                                        <div class="form-group">
                                            <label><?= _lang($__language,'sent_hawala__form_input_date'); ?></label>
                                            <input type="text" name="sent_hawala_date" placeholder="<?= _lang($__language,'sent_hawala__form_input_date_placeholder'); ?>" class="form-control custom-bg-input persian-date cv-required" value="<?php echo display_true_date(date("Y/m/d")); ?>">
                                        </div>
                                    <?php } ?>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label><?= _lang($__language,'sent_hawala__form_input_hawala_number'); ?></label>
                                        <input type="text" name="hawala_num" placeholder="<?= _lang($__language,'sent_hawala__form_input_hawala_number_placeholder'); ?>" class="form-control custom-bg-input sent_hawala_elm_input cv-required" value="<?= $hawala_num; ?>">
                                    </div>
                                </div>

                            </div>

                            <div class="row" style="border: 4px solid #000; width: 100%; margin: 8px auto;">
                                <div class="col-md-12">
                                    <h3 class="text-center" style="border: 1px solid gray; margin-top: 5px; padding: 3px;"><?= _lang($__language,'sent_hawala__form_input_send_section_title'); ?></h3>
                                </div>

                                <div class="col-md-6" style="z-index: 2">
                                    <div class="form-group">
                                        <label><?= _lang($__language,'sent_hawala__form_input_send_currency'); ?></label>
                                        <select class="chosen-select form-control customSelect form-custom-select s-hawala-sl" name="send_currency">
                                            <option value=""><?= _lang($__language,'sent_hawala__form_input_send_currency_placeholder'); ?></option>
                                            <?php foreach($currencies as $currency):?>
                                            <option value="<?php echo $currency['uid']; ?>"><?php echo $currency['name']; ?></option>
                                        <?php endforeach;?>
                                        </select>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label><?= _lang($__language,'sent_hawala__form_input_send_amount'); ?></label>
                                        <input type="text" name="send_amount" placeholder="<?= _lang($__language,'sent_hawala__form_input_send_amount_placeholder'); ?>" class="form-control custom-bg-input sent_hawala_send_amount cv-required">
                                    </div>
                                </div>

                                <div class="col-md-12">
                                    <div class="sent-hawala-exchange-columns display-none" style="height: 70px;"></div>
                                </div>

                            </div>

                                
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group" id="sent_hawala_account_row">
                                        <label><?= _lang($__language,'sent_hawala__form_input_from_account'); ?></label>
                                        <div class="custom-from-sent pointer-none">
                                            <select class="chosen-select form-control customSelect form-custom-select" name="from_account">
                                                
                                            </select>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label><?= _lang($__language,'sent_hawala__form_input_credit_comm_currency'); ?></label>
                                        <select class="chosen-select form-control customSelect form-custom-select s-hawala-sl" name="credit_commission_currency" id="credit_commission_currency">
                                            <option value=""><?= _lang($__language,'sent_hawala__form_input_credit_comm_currency_placeholder'); ?></option>
                                            <?php foreach($currencies as $currency):?>
                                            <option value="<?php echo $currency['uid']; ?>"><?php echo $currency['name']; ?></option>
                                        <?php endforeach;?>
                                        </select>
                                    </div>
                                </div>


                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label><?= _lang($__language,'sent_hawala__form_input_credit_comm_amount'); ?></label>
                                        <input type="text" name="credit_commission" placeholder="<?= _lang($__language,'sent_hawala__form_input_credit_comm_amount_placeholder'); ?>" class="form-control custom-bg-input">
                                    </div>
                                </div>

                            </div>
                        </div>


                        <div class="col-md-6">
                            
                            <div class="row">
                                <div class="col-md-6 form-group display-none">
                                    <label><?= _lang($__language,'sent_hawala__form_from_account_balance'); ?></label>
                                    <input type="text" id="sent_hawala_purchase_account_span" class="form-control custom-bg-input" readonly>
                                </div>
                                <div class="col-md-6 form-group display-none">
                                    <label><?= _lang($__language,'sent_hawala__form_to_account_balance'); ?></label>
                                    <input type="text" id="sent_hawala_sale_account_span" class="form-control custom-bg-input" readonly>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label><?= _lang($__language,'sent_hawala__form_input_province'); ?></label>
                                        <input type="text" name="province" placeholder="<?= _lang($__language,'sent_hawala__form_input_province'); ?>" class="form-control custom-bg-input">
                                    </div>
                                </div>

                                <div class="col-md-6 form-group">
                                    <label><?= _lang($__language,'sent_hawala__form_input_details'); ?></label>
                                    <input type="text" class="form-control custom-bg-input" name="description" placeholder="<?= _lang($__language,'sent_hawala__form_input_details_placeholder'); ?>">
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>
                                            <?= _lang($__language,'sent_hawala__form_input_sender'); ?>
                                        </label>
                                        <input type="text" name="sender_name" placeholder="<?= _lang($__language,'sent_hawala__form_input_sender_placeholder'); ?>" class="form-control custom-bg-input">
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label><?= _lang($__language,'sent_hawala__form_input_receiver'); ?>
                                        </label>
                                        <input type="text" name="reciever_name" placeholder="<?= _lang($__language,'sent_hawala__form_input_receiver_placeholder'); ?>" class="form-control custom-bg-input">
                                    </div>
                                </div>
                            </div>
                            
                            <div class="row" style="border: 4px solid #000; width: 100%; margin: 8px auto;">
                                <div class="col-md-12">
                                    <h3 class="text-center" style="border: 1px solid gray; margin-top: 5px; padding: 3px;"><?= _lang($__language,'sent_hawala__form_input_received_section_title'); ?></h3>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label><?= _lang($__language,'sent_hawala__form_input_received_currency'); ?> <span class="text-danger">*</span></label>
                                        <select class="chosen-select form-control customSelect form-custom-select s-hawala-sl" name="recieved_currency">
                                            <option value=""><?= _lang($__language,'sent_hawala__form_input_received_currency_placeholder'); ?></option>
                                            <?php foreach($currencies as $currency):?>
                                            <option value="<?php echo $currency['uid']; ?>"><?php echo $currency['name']; ?></option>
                                        <?php endforeach;?>
                                        </select>
                                    </div>
                                </div>

                                <div class="col-md-6 pointer-none">
                                    <div class="form-group">
                                        <label><?= _lang($__language,'sent_hawala__form_input_received_amount'); ?></label>
                                        <input type="text" name="recieved_amount" placeholder="<?= _lang($__language,'sent_hawala__form_input_received_amount_placeholder'); ?>" class="form-control custom-bg-input">
                                    </div>
                                </div>

                                <div class="col-md-6 sent-hawala-exchange-columns display-none">
                                    <div class="form-group">
                                        <label><?= _lang($__language,'exchange__form_input_rate'); ?> <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control custom-bg-input" name="rate" placeholder="0.00" aria-label="Amount (to the nearest dollar)">
                                    </div>
                                </div>

                                <div class="col-md-6 sent-hawala-exchange-columns display-none">
                                    <div class="form-group">
                                        <label><?= _lang($__language,'sent_hawala__form_input_calculation_type'); ?> <span class="text-danger">*</span></label>
                                        <select class="chosen-select form-control customSelect form-custom-select" name="sent_hawala_calculation_type">
                                            <option value="multiply"><?= _lang($__language,'sent_hawala__form_input_calculation_type_multiply'); ?></option>
                                            <option value="divide"><?= _lang($__language,'sent_hawala__form_input_calculation_type_divide'); ?></option>
                                        </select>
                                    </div>
                                </div>
                                

                            </div>

                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group" id="sent_hawala_account_row_to">
                                        <label><?= _lang($__language,'sent_hawala__form_input_to_account'); ?></label>
                                        <select class="chosen-select form-control customSelect form-custom-select s-hawala-sl" name="to_account">
                                            
                                        </select>
                                    </div>
                                </div>

                                <div class="col-md-5">
                                    <div class="form-group">
                                        <label><?= _lang($__language,'sent_hawala__form_input_debit_comm_currency'); ?></label>
                                        <select class="chosen-select form-control customSelect form-custom-select s-hawala-sl" name="debit_commission_currency" id="debit_commission_currency">
                                            <option value=""><?= _lang($__language,'sent_hawala__form_input_debit_comm_currency_placeholder'); ?></option>
                                            <?php foreach($currencies as $currency):?>
                                            <option value="<?php echo $currency['uid']; ?>"><?php echo $currency['name']; ?></option>
                                        <?php endforeach;?>
                                        </select>
                                    </div>
                                </div>

                                <div class="col-md-5">
                                    <div class="form-group">
                                        <label><?= _lang($__language,'sent_hawala__form_input_debit_comm_amount'); ?></label>
                                        <input type="text" name="debit_commission" placeholder="<?= _lang($__language,'sent_hawala__form_input_debit_comm_amount_placeholder'); ?>" class="form-control custom-bg-input">
                                    </div>
                                </div>

                                <div class="col-md-2 mt-8">
                                    <div class="form-group">                  
                                        <button class="btn btn-success btn-shadow font-weight-bold" type="submit">
                                            <?= _lang($__language,'sent_hawala__form_input_add_button'); ?>
                                        </button>
                                    </div>
                                </div>

                            </div>

                        </div>
                    </div>
                    
                </form>


                <form id="sent-hawala-mulitple-form" action="<?php echo url('/sent_hawala/save-multiple');?>" style="z-index: 1;">
                    <?php echo csrf_field(); ?>
                    <div class="row">
                        <div class="col-md-12">
                            
                            <div class="table-responsive">
                                <table class="table table-bordered">
                                    <thead>
                                        <tr>
                                            <th><?= _lang($__language,'sent_hawala__form_thead_date'); ?></th>
                                            <th><?= _lang($__language,'sent_hawala__form_thead_hawala'); ?></th>
                                            <th><?= _lang($__language,'sent_hawala__form_thead_sender'); ?></th>
                                            <th><?= _lang($__language,'sent_hawala__form_thead_receiver'); ?></th>
                                            <th><?= _lang($__language,'sent_hawala__form_thead_send_amount'); ?></th>
                                            <th><?= _lang($__language,'sent_hawala__form_thead_rate'); ?></th>
                                            <th><?= _lang($__language,'sent_hawala__form_thead_received_amount'); ?></th>
                                            <th><?= _lang($__language,'sent_hawala__form_thead_from_account'); ?></th>
                                            <th><?= _lang($__language,'sent_hawala__form_thead_to_account'); ?></th>
                                            <th><?= _lang($__language,'sent_hawala__form_thead_debit_commission'); ?></th>
                                            <th><?= _lang($__language,'sent_hawala__form_thead_credit_commission'); ?></th>
                                            <th><?= _lang($__language,'sent_hawala__form_thead_document'); ?></th>
                                            <th><?= _lang($__language,'sent_hawala__form_thead_action'); ?></th>
                                        </tr>
                                    </thead>

                                    <tbody id="sent-hawala-append-tbody">
                                        
                                    </tbody>
                                </table>
                            </div>

                        </div>

                        <div class="col-md-12 mt-8 text-right">
                            <div class="form-group">                  
                                <button class="btn btn-success btn-shadow font-weight-bold" type="submit">
                                    <?= _lang($__language,'sent_hawala__form_input_save_button'); ?>
                                </button>
                            </div>
                        </div>
                    </div>
                </form>

            </div>
        </div>
    </div>
</div>
<?php } ?>

<!-- SENT HAWALA popup-->



<!-- REC HAWALA popup-->
<?php if(isset($hide_rec_hawala_popup) && $hide_rec_hawala_popup == 'no'){?>
    <!-- <input type="hidden" name="form_entry" value="yes"> -->
<div class="modal fade" id="recHawalaModalForm" tabindex="-1" role="dialog" aria-labelledby="recHawalaModalForm" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl" role="document">
        <div class="modal-content custom-design-modal-content">
            <div class="modal-header custom-design-modal-header">
                <h4 class="title popup-header-title" id="largeModalLabel"><?= _lang($__language,'received_hawala__form_page_title'); ?></h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <i aria-hidden="true" class="ki ki-close popup-close-icon"></i>
                </button>
            </div>
            <div class="modal-body custom-design-modal-body">

                <form id="recieved-hawala-entries-trigger-form" class="rec-hawala-footer-from" action="<?php echo url('/recieved_hawala/save');?>">
                    <input type="hidden" name="form_entry" value="yes">

                    <div class="row">
                        <div class="col-md-6">

                            <div class="row">
                                

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label><?= _lang($__language,'received_hawala__form_transaction_type'); ?></label>  
                                        <select class="chosen-select form-control customSelect form-custom-select" name="hawala_is_rate">
                                            <option value="simple"><?= _lang($__language,'received_hawala__form_is_rate_simple'); ?></option>
                                            <option value="exchange"><?= _lang($__language,'received_hawala__form_is_rate_exchange'); ?></option>
                                        </select>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label><?= _lang($__language,'received_hawala__form_transaction_type'); ?></label>  
                                        <select class="chosen-select form-control customSelect form-custom-select" name="rec_hawala_type">
                                            <option value="rec_hawala_without_account"><?= _lang($__language,'received_hawala__form_transaction_type_cash'); ?></option>
                                            <option value="rec_hawala_with_account"><?= _lang($__language,'received_hawala__form_transaction_type_account'); ?></option>
                                        </select>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label><?= _lang($__language,'received_hawala__form_input_hawala_number'); ?></label>
                                        <input type="text" name="rec_hawala_num" placeholder="<?= _lang($__language,'received_hawala__form_input_hawala_number_placeholder'); ?>" class="form-control custom-bg-input rec_hawala_elm_input" value="<?= $hawala_num; ?>">
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <?php
                                    if($calendar == 'english'){ ?>
                                        <div class="form-group">
                                            <label><?= _lang($__language,'received_hawala__form_input_date'); ?></label>
                                            <input type="date" name="rec_hawala_date" placeholder="<?= _lang($__language,'received_hawala__form_input_date_placeholder'); ?>" class="form-control custom-bg-input" value="<?php echo date("Y-m-d"); ?>">
                                        </div>
                                    <?php } else{?>
                                        <div class="form-group">
                                            <label><?= _lang($__language,'received_hawala__form_input_date'); ?></label>
                                            <input type="text" name="rec_hawala_date" placeholder="<?= _lang($__language,'received_hawala__form_input_date_placeholder'); ?>" class="form-control custom-bg-input persian-date" value="<?php echo display_true_date(date("Y/m/d")); ?>">
                                        </div>
                                    <?php } ?>
                                </div>


                            </div>


                            <div class="row" style="border: 4px solid #000; width: 100%; margin: 8px auto;">
                                <div class="col-md-12">
                                    <h3 class="text-center" style="border: 1px solid gray; margin-top: 5px; padding: 3px;"><?= _lang($__language,'received_hawala__form_input_send_section_title'); ?></h3>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label><?= _lang($__language,'received_hawala__form_input_send_currency'); ?></label>
                                        <select class="chosen-select form-control customSelect form-custom-select" name="send_currency" id="rec_hawala_send_currency_multiple">
                                            <option value=""><?= _lang($__language,'received_hawala__form_input_send_currency_placeholder'); ?></option>
                                            <?php foreach($currencies as $currency):?>
                                            <option value="<?php echo $currency['uid']; ?>"><?php echo $currency['name']; ?></option>
                                        <?php endforeach;?>
                                        </select>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label><?= _lang($__language,'received_hawala__form_input_send_amount'); ?></label>
                                        <input type="text" name="send_amount" placeholder="<?= _lang($__language,'received_hawala__form_input_send_amount_placeholder'); ?>" class="form-control custom-bg-input">
                                    </div>
                                </div>

                                <div class="col-md-12">
                                    <div class="rec-hawala-rate-row display-none" style="height: 70px;"></div>
                                </div>

                            </div>


                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label><?= _lang($__language,'received_hawala__form_input_from_account'); ?>&nbsp;<span id="recieved_hawala_purchase_account_span"></span></label>
                                        <select class="chosen-select form-control customSelect form-custom-select" name="from_account" id="recieved_hawala_from_account">
                                            
                                        </select>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label><?= _lang($__language,'received_hawala__form_input_credit_com_currency'); ?></label>
                                        <select class="chosen-select form-control customSelect form-custom-select s-hawala-sl" name="credit_commission_currency" id="credit_commission_currency">
                                            <option value=""><?= _lang($__language,'received_hawala__form_input_credit_com_currency_placeholder'); ?></option>
                                            <?php foreach($currencies as $currency):?>
                                            <option value="<?php echo $currency['uid']; ?>"><?php echo $currency['name']; ?></option>
                                        <?php endforeach;?>
                                        </select>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label><?= _lang($__language,'received_hawala__form_input_credit_com_amount'); ?></label>
                                        <input type="text" name="credit_commission" placeholder="<?= _lang($__language,'received_hawala__form_input_credit_com_amount_placeholder'); ?>" class="form-control custom-bg-input">
                                    </div>
                                </div>
                            </div>



                        </div>


                        <div class="col-md-6">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label><?= _lang($__language,'received_hawala__form_input_province'); ?></label>
                                        <input type="text" name="province" placeholder="<?= _lang($__language,'received_hawala__form_input_province_placeholder'); ?>" class="form-control custom-bg-input">
                                    </div>
                                </div>                                

                                <div class="col-md-6 form-group">
                                    <label><?= _lang($__language,'received_hawala__form_input_details'); ?></label>
                                    <input type="text" class="form-control custom-bg-input" name="description" placeholder="<?= _lang($__language,'received_hawala__form_input_details_placeholder'); ?>">
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label><?= _lang($__language,'received_hawala__form_input_sender'); ?>
                                        </label>
                                        <input type="text" name="sender_name" placeholder="<?= _lang($__language,'received_hawala__form_input_sender_placeholder'); ?>" class="form-control custom-bg-input">
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label><?= _lang($__language,'received_hawala__form_input_receiver'); ?>
                                        </label>
                                        <input type="text" name="reciever_name" placeholder="<?= _lang($__language,'received_hawala__form_input_receiver_placeholder'); ?>" class="form-control custom-bg-input">
                                    </div>
                                </div>


                            </div>


                            <div class="row" style="border: 4px solid #000; width: 100%; margin: 8px auto;">
                                <div class="col-md-12">
                                    <h3 class="text-center" style="border: 1px solid gray; margin-top: 5px; padding: 3px;"><?= _lang($__language,'received_hawala__form_input_received_section_title'); ?></h3>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label><?= _lang($__language,'received_hawala__form_input_rec_currency'); ?></label>
                                        <select class="chosen-select form-control customSelect form-custom-select" name="rec_currency" id="rec_hawala_recieved_currency_multiple">
                                            <option value=""><?= _lang($__language,'received_hawala__form_input_rec_currency_placeholder'); ?></option>
                                            <?php foreach($currencies as $currency):?>
                                            <option value="<?php echo $currency['uid']; ?>"><?php echo $currency['name']; ?></option>
                                        <?php endforeach;?>
                                        </select>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label><?= _lang($__language,'received_hawala__form_input_rec_amount'); ?></label>
                                        <input type="text" name="rec_amount" placeholder="<?= _lang($__language,'received_hawala__form_input_rec_amount_placeholder'); ?>" class="form-control custom-bg-input">
                                    </div>
                                </div>

                                <div class="col-md-6 rec-hawala-rate-row display-none">
                                    <div class="form-group">
                                        <label><?= _lang($__language,'received_hawala__form_caluclation_type'); ?></label>  
                                        <select class="chosen-select form-control customSelect form-custom-select" name="rec_hawala_calculation_type">
                                            <option value="divide_rec_hawala"><?= _lang($__language,'received_hawala__form_caluclation_type_divide'); ?></option>
                                            <option value="multiply_rec_hawala"><?= _lang($__language,'received_hawala__form_caluclation_type_multiply'); ?></option>
                                        </select>
                                    </div>
                                </div>

                                <div class="col-md-6 rec-hawala-rate-row display-none">
                                    <div class="form-group">
                                        <label><?= _lang($__language,'received_hawala__form_input_rate'); ?></label>
                                        <input type="text" name="rate" placeholder="<?= _lang($__language,'received_hawala__form_input_rate_placeholder'); ?>" class="form-control custom-bg-input">
                                    </div>
                                </div>
                                
                            </div>


                            <div class="row">

                                <div class="col-md-12 to_account_row">
                                    <div class="form-group">
                                        <label><?= _lang($__language,'received_hawala__form_input_to_account'); ?>&nbsp;<span id="recieved_hawala_sale_account_span"></span></label>
                                        <select class="chosen-select form-control customSelect form-custom-select" name="to_account" id="recieved_hawala_to_account">
                                            <option value=""><?= _lang($__language,'received_hawala__form_input_to_account_placeholder'); ?></option>
                                                <?php foreach(active_branch_customers_without_commission() as $customer){?>
                                                    <?php if($customer['is_customer'] == 'no'){?>
                                                <option value="<?php echo $customer['uid']; ?>"><?php echo $customer['account']." (".customer_name($customer['uid']).")"; ?></option>
                                            <?php }} ?>
                                        </select>
                                    </div>
                                </div>

                                <div class="col-md-5">
                                    <div class="form-group">
                                        <label><?= _lang($__language,'received_hawala__form_input_debit_com_currency'); ?></label>
                                        <select class="chosen-select form-control customSelect form-custom-select s-hawala-sl" name="debit_commission_currency" id="debit_commission_currency">
                                            <option value=""><?= _lang($__language,'received_hawala__form_input_debit_com_currency_placeholder'); ?></option>
                                            <?php foreach($currencies as $currency):?>
                                            <option value="<?php echo $currency['uid']; ?>"><?php echo $currency['name']; ?></option>
                                        <?php endforeach;?>
                                        </select>
                                    </div>
                                </div>

                                <div class="col-md-5">
                                    <div class="form-group">
                                        <label><?= _lang($__language,'received_hawala__form_input_debit_com_amount'); ?></label>
                                        <input type="text" name="debit_commission" placeholder="<?= _lang($__language,'received_hawala__form_input_debit_com_amount_placeholder'); ?>" class="form-control custom-bg-input">
                                    </div>
                                </div>

                                <div class="col-md-2 mt-8">
                                    <div class="form-group">
                                        <button class="btn btn-success btn-shadow font-weight-bold" type="submit" style="width: 100%;">
                                            <?= _lang($__language,'received_hawala__form_add_button'); ?>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                </form>


                <form id="recieved-hawala-multiple-form" action="<?php echo url('/recieved_hawala/save-multiple');?>">
                    <?php echo csrf_field(); ?>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="table-responsive">
                                <table class="table table-bordered">
                                    <thead>
                                        <tr>
                                            <th><?= _lang($__language,'received_hawala__form_thead_date'); ?></th>
                                            <th><?= _lang($__language,'received_hawala__form_thead_hawala'); ?></th>
                                            <th><?= _lang($__language,'received_hawala__form_thead_sender'); ?></th>
                                            <th><?= _lang($__language,'received_hawala__form_thead_receiver'); ?></th>
                                            <th><?= _lang($__language,'received_hawala__form_thead_send_amount'); ?></th>
                                            <th><?= _lang($__language,'received_hawala__form_thead_rate'); ?></th>
                                            <th><?= _lang($__language,'received_hawala__form_thead_received_amount'); ?></th>
                                            <th><?= _lang($__language,'received_hawala__form_thead_from_account'); ?></th>
                                            <th><?= _lang($__language,'received_hawala__form_thead_to_account'); ?></th>
                                            <th><?= _lang($__language,'received_hawala__form_thead_debit_commission'); ?></th>
                                            <th><?= _lang($__language,'received_hawala__form_thead_credit_commission'); ?></th>
                                            <th><?= _lang($__language,'received_hawala__form_thead_doc'); ?></th>
                                            <th><?= _lang($__language,'received_hawala__form_thead_action'); ?></th>
                                        </tr>
                                    </thead>

                                    <tbody id="received-hawala-appended-tbody"></tbody>
                                </table>
                            </div>
                        </div>

                        <div class="col-md-12 mt-8 text-right">
                            <div class="form-group">
                                <button class="btn btn-success btn-shadow font-weight-bold" type="submit">
                                    <?= _lang($__language,'received_hawala__form_save_button'); ?>
                                </button>
                            </div>
                        </div>
                    </div>
                </form>

            </div>
        </div>
    </div>
</div>
<?php } ?>

<!-- REC HAWALA popup-->




<!-- TRANSACTIONS popup-->
<?php if(isset($hide_transaction_popup) && $hide_transaction_popup == 'no'){?>
    <!-- <input type="hidden" name="form_entry" value="yes"> -->
<div class="modal fade" id="transactionModalForm" tabindex="-1" role="dialog" aria-labelledby="transactionModalForm" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl" role="document">
        <div class="modal-content custom-design-modal-content">
            <div class="modal-header custom-design-modal-header">
                <h4 class="title popup-header-title" id="largeModalLabel"><?= _lang($__language,'account_transactions__form_page_title'); ?></h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <i aria-hidden="true" class="ki ki-close popup-close-icon"></i>
                </button>
            </div>
            <div class="modal-body custom-design-modal-body">

                <div class="row">
                    <div class="col-md-12">

                        <form id="transaction-form-multiple-entries" class="transaction-footer-from">
                            <div class="row" style="display: none;">
                                <div class="col-md-6 text-center">
                                    <div class="radio-inline">
                                        <label class="radio radio-accent radio-success">
                                        <input type="radio" name="entry_type" id="single" value="single" checked>
                                        <span></span><?= _lang($__language,'account_transactions__form_entry_type_single'); ?>  </label>
                                        <label class="radio radio-accent radio-danger">
                                        <input type="radio" name="entry_type" id="multiple" value="multiple">
                                        <span></span><?= _lang($__language,'account_transactions__form_entry_type_multiple'); ?> </label>
                                    </div>
                                </div>
                                <div class="col-md-6 text-center">
                                    <div class="radio-inline">
                                        <label class="radio radio-accent radio-success">
                                        <input type="radio" name="transaction_entry_type" id="simple_transaction" value="simple_transaction" checked>
                                        <span></span><?= _lang($__language,'account_transactions__form_transaction_type_simple'); ?>  </label>
                                        <label class="radio radio-accent radio-danger pointer-none">
                                        <input type="radio" name="transaction_entry_type" id="exchange_transaction" value="exchange_transaction">
                                        <span></span><?= _lang($__language,'account_transactions__form_transaction_type_exchange'); ?> </label>
                                    </div>
                                </div>
                            </div>
                            <div class="row" style="border-bottom: 1px solid lightgray; margin-bottom: 5px;">
                                <div class="col-md-6"><h6 style="width: 60%; color: red; float: left;"><?= _lang($__language,'account_transactions__form_debit_account_balance'); ?> </h6><span id="transaction_from_account_span" style="font-weight: 600; position: relative; bottom: 4px; font-size: 16px;"></span></div>
                                <div class="col-md-6"><h6 style="width: 50%;  color: red; float: left;"><?= _lang($__language,'account_transactions__form_credit_account_balance'); ?> </h6><span id="transaction_to_account_span" style="font-weight: 600; position: relative; bottom: 4px; font-size: 16px;"></span></div>
                            </div>
                            <div class="row">
                                <div class="col-md-3">
                                    <?php
                                    if($calendar == 'english'){ ?>
                                        <div class="form-group">
                                            <label><?= _lang($__language,'account_transactions__form_input_date'); ?></label>
                                            <input type="date" name="transaction_date" placeholder="<?= _lang($__language,'account_transactions__form_input_date_placeholder'); ?>" class="form-control custom-bg-input" value="<?php echo date("Y-m-d"); ?>">
                                        </div>
                                    <?php } else{?>
                                        <div class="form-group">
                                            <label><?= _lang($__language,'account_transactions__form_input_date'); ?></label>
                                            <input type="text" name="transaction_date" placeholder="<?= _lang($__language,'account_transactions__form_input_date_placeholder'); ?>" class="form-control custom-bg-input persian-date" value="<?php echo display_true_date(date("Y/m/d")); ?>">
                                        </div>
                                    <?php } ?>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label><?= _lang($__language,'account_transactions__form_input_transaction_number'); ?></label>
                                        <input type="text" name="transaction_num" placeholder="<?= _lang($__language,'account_transactions__form_input_transaction_number_placeholder'); ?>" class="form-control custom-bg-input" value="<?= $tra_num; ?>">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label><?= _lang($__language,'account_transactions__form_input_debit_account_commission'); ?></label>
                                        <input type="text" name="transaction_from_commission" placeholder="<?= _lang($__language,'account_transactions__form_input_debit_account_commission_placeholder'); ?>" class="form-control custom-bg-input">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label><?= _lang($__language,'account_transactions__form_input_credit_account_commission'); ?></label>
                                        <input type="text" name="transaction_to_commission" placeholder="<?= _lang($__language,'account_transactions__form_input_credit_account_commission_placeholder'); ?>" class="form-control custom-bg-input">
                                    </div>
                                </div>
                            </div>
                            <div class="simple_transaction_row">
                                <div class="row">
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label><?= _lang($__language,'account_transactions__form_input_currency'); ?></label>
                                            <select class="chosen-select form-control customSelect form-custom-select" name="transaction_currency" id="transaction_currency">
                                                <option value=""><?= _lang($__language,'account_transactions__form_input_currency_placeholder'); ?></option>
                                                <?php foreach($currencies as $currency):?>
                                                <option value="<?php echo $currency['uid']; ?>"><?php echo $currency['name']; ?></option>
                                            <?php endforeach;?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label><?= _lang($__language,'account_transactions__form_input_amount'); ?></label>
                                            <input type="text" name="transaction_amount" placeholder="<?= _lang($__language,'account_transactions__form_input_amount_placeholder'); ?>" class="form-control custom-bg-input">
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label><?= _lang($__language,'account_transactions__form_input_debit_account'); ?></label>
                                            <select class="chosen-select form-control customSelect form-custom-select" name="transaction_from_account" id="transaction_from_account">
                                                
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label><?= _lang($__language,'account_transactions__form_input_credit_account'); ?></label>
                                            <select class="chosen-select form-control customSelect form-custom-select" name="transaction_to_account" id="transaction_to_account">
                                                
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="exchange_transaction_row" style="display: none;">
                                <div class="row">
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label><?= _lang($__language,'account_transactions__form_input_debit_account'); ?></label>
                                            <select class="chosen-select form-control customSelect form-custom-select" name="transaction_debit_account" id="transaction_debit_account">
                                                
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label><?= _lang($__language,'account_transactions__form_input_debit_currency'); ?></label>
                                            <select class="chosen-select form-control customSelect form-custom-select" name="transaction_debit_currency" id="transaction_debit_currency">
                                                <option value=""><?= _lang($__language,'account_transactions__form_input_debit_currency_placeholder'); ?></option>
                                                <?php foreach($currencies as $currency):?>
                                                <option value="<?php echo $currency['uid']; ?>"><?php echo $currency['name']; ?></option>
                                            <?php endforeach;?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label><?= _lang($__language,'account_transactions__form_input_debit_amount'); ?></label>
                                            <input type="text" name="transaction_debit_amount" placeholder="<?= _lang($__language,'account_transactions__form_input_debit_amount_placeholder'); ?>" class="form-control custom-bg-input">
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label><?= _lang($__language,'account_transactions__form_input_credit_account'); ?></label>
                                            <select class="chosen-select form-control customSelect form-custom-select" name="transaction_credit_account" id="transaction_credit_account">
                                                
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label><?= _lang($__language,'account_transactions__form_input_credit_currency'); ?></label>
                                            <select class="chosen-select form-control customSelect form-custom-select" name="transaction_credit_currency" id="transaction_credit_currency">
                                                <option value=""><?= _lang($__language,'account_transactions__form_input_credit_currency_placeholder'); ?></option>
                                                <?php foreach($currencies as $currency):?>
                                                <option value="<?php echo $currency['uid']; ?>"><?php echo $currency['name']; ?></option>
                                            <?php endforeach;?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label><?= _lang($__language,'account_transactions__form_input_credit_amount'); ?></label>
                                            <input type="text" name="transaction_credit_amount" placeholder="<?= _lang($__language,'account_transactions__form_input_credit_amount_placeholder'); ?>" class="form-control custom-bg-input">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-4 form-group">
                                    <label><?= _lang($__language,'account_transactions__form_input_details'); ?></label>
                                    <textarea class="form-control custom-bg-input" name="description" placeholder="<?= _lang($__language,'account_transactions__form_input_details_placeholder'); ?>"></textarea>
                                </div>
                                <div class="col-md-8">
                                    <div class="row alert alert-custom alert-light-warning fade show p-3 m-0">
                                        <div class="col-md-12">
                                            <div class="checkbox-inline">
                                                <label class="checkbox checkbox-warning text-warning">
                                                <input type="checkbox" name="mashkok">
                                                <span class="checkbox-border-warning"></span><?= _lang($__language,'account_transactions__form_mashkok_title'); ?></label>
                                            </div>
                                        </div>

                                        <div class="col-md-12">
                                            <div class="alert-icon">
                                                <i class="flaticon-warning"></i>
                                                <span class="text-warning"><?= _lang($__language,'account_transactions__form_alert_info_title'); ?></span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row mt-2">
                                <div class="col-md-12">
                                    <div class="form-group">                             
                                        <input type="submit" style="width: 100%;" class="btn btn-success custom-design-btn" value="<?= _lang($__language,'account_transactions__form_input_add_to_list_button'); ?>" />
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>



                <div class="row clearfix">
                    <div class="col-lg-12 col-md-12 col-sm-12 custom-col">
                        <div class="card">
                            <div class="body" style="padding-top: 0px;">
                                <form id="transaction-add-multiple-form" action="<?php echo url('/transactions/save-muliplte-form'); ?>">
                                    <?php echo csrf_field(); ?>
                                    <input type="hidden" name="form_entry" value="yes">
                                    <div class="table-responsive">
                                        <table class="table table-bordered" id="transaction-multiple-entries-table">
                                            <thead>
                                                <tr>
                                                    <th style="color: #000;"><?= _lang($__language,'account_transactions__form_thead_transaction_number'); ?></th>
                                                    <th style="color: #000;"><?= _lang($__language,'account_transactions__form_thead_currency'); ?></th>
                                                    <th style="color: #000;"><?= _lang($__language,'account_transactions__form_thead_debit_account'); ?></th>
                                                    <th style="color: #000;"><?= _lang($__language,'account_transactions__form_thead_debit_amount'); ?></th>
                                                    <th style="color: #000;"><?= _lang($__language,'account_transactions__form_thead_debit_commission'); ?></th>
                                                    <th style="color: #000;"><?= _lang($__language,'account_transactions__form_thead_credit_account'); ?></th>
                                                    <th style="color: #000;"><?= _lang($__language,'account_transactions__form_thead_credit_amount'); ?></th>
                                                    <th style="color: #000;"><?= _lang($__language,'account_transactions__form_thead_credit_commission'); ?></th>
                                                    <th style="color: #000;"><?= _lang($__language,'account_transactions__form_thead_action'); ?></th>
                                                </tr>
                                            </thead>
                                        </table>
                                    </div>

                                    <div class="row clearfix">
                                        <div class="col-md-6 text-center">
                                            <strong><?= _lang($__language,'account_transactions__form_thead_debit_total'); ?>: <span class="transactions-debit-total-span"></span></strong>
                                        </div>
                                        <div class="col-md-6 text-center">
                                            <strong><?= _lang($__language,'account_transactions__form_thead_credit_total'); ?>: <span class="transactions-credit-total-span"></span></strong>
                                        </div>
                                    </div>
                                    <div class="row clearfix">
                                        <div class="col-md-12">
                                            <div class="form-group">                             
                                                <input type="submit" class="btn btn-success custom-design-btn" style="width: 100%;" value="<?= _lang($__language,'account_transactions__form_input_save_button'); ?>" />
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
    </div>
</div>
<?php } ?>

<!-- TRANSACTIONS popup-->




<!--  JOURNAL popup-->
<?php if(isset($hide_journal_popup) && $hide_journal_popup == 'no'){?>
    <!-- <input type="hidden" name="form_entry" value="yes"> -->
<div class="modal fade" id="journalModalForm" tabindex="-1" role="dialog" aria-labelledby="journalModalForm" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl" role="document">
        <div class="modal-content custom-design-modal-content">
            <div class="modal-header custom-design-modal-header">
                <h4 class="title popup-header-title" id="largeModalLabel"><?= _lang($__language,'journal__new_title_popup_main'); ?></h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <i aria-hidden="true" class="ki ki-close popup-close-icon"></i>
                </button>
            </div>
            <div class="modal-body custom-design-modal-body">

                <!-- journal multiple form add -->
                <div class="row">
                    <div class="col-md-12">
                        <form id="journal-form-multiple-entries" class="journal-footer-form">
                            <input type="hidden" name="journal_type" value="simple">
                            <?php echo csrf_field(); ?>

                            <div class="row" style="">
                                <div class="col-md-5 p-0"><h6 style="width: 60%; color: red; float: left;"><?= _lang($__language,'journal__form_credit_account_balance'); ?></h6><span id="journal_from_span" style="font-weight: 600; position: relative; bottom: 4px; font-size: 16px;"></span></div>
                                <div class="col-md-5 p-0"><h6 style="width: 50%;  color: red; float: left;"><?= _lang($__language,'journal__form_debit_account_balance'); ?></h6><span id="journal_to_span" style="font-weight: 600; position: relative; bottom: 4px; font-size: 16px;"></span></div>
                                <!-- <div class="col-md-2 p-0">
                                    <a href="javascript:void(0)" class="btn btn-success journal-finger-scan-btn">Scan Finger</a>
                                </div> -->
                                <div class="col-md-2 p-0">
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
                                <div class="col-md-4 journal-pointer-none">
                                    <div class="form-group">
                                        <label><?= _lang($__language,'journal__form_transaction_type_title'); ?></label>
                                        <select class="chosen-select form-control customSelect form-custom-select " name="transaction_type" id="journal_transaction_type_add">
                                            <option value="debit"><?= _lang($__language,'journal__form_transaction_type_debit'); ?></option>
                                            <option value="credit"><?= _lang($__language,'journal__form_transaction_type_credit'); ?></option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-4 journal-pointer-none">
                                    <div class="form-group">
                                        <label><?= _lang($__language,'journal__form_account_title'); ?></label>
                                        <select class="chosen-select form-control customSelect form-custom-select journal_account " name="account">
                                            
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <div class="simple_type_row">
                                <div class="row mb-0">
                                    <div class="col-md-4 journal-pointer-none">
                                        <div class="form-group">
                                            <label><?= _lang($__language,'journal__form_currency_title'); ?></label>
                                            <select class="chosen-select form-control customSelect form-custom-select " name="currency" id="journal_currency">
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
                            <div class="row alert alert-custom alert-light-danger fade show p-3 m-0 mt-0 pt-0">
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

                                <div class="col-md-12 display-none">
                                    <div class="alert-icon">
                                        <i class="flaticon-warning"></i>
                                        <span class="text-danger"><?= _lang($__language,'journal__form_alert_info_title'); ?></span>
                                    </div>
                                </div>
                            </div>

<br>
                            <div class="row">
                                <div class="col-md-12 custom-col">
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
                            <input type="hidden" name="form_entry" value="yes">
                            <div class="table-responsive">
                                <table class="table table-bordered" id="journal-multiple-entries-table">
                                    <thead>
                                        <tr class="text-center">
                                            <th style="font-size: 13px !important;"><?= _lang($__language,'journal__new_table_head_type'); ?></th>
                                            <th style="font-size: 13px !important;"><?= _lang($__language,'journal__new_table_head_account'); ?></th>
                                            <th style="font-size: 13px !important;"><?= _lang($__language,'journal__new_table_head_currency'); ?></th>
                                            <th style="font-size: 13px !important;"><?= _lang($__language,'journal__new_table_head_amount'); ?></th>
                                            <th style="font-size: 13px !important; min-width: 70px;"><?= _lang($__language,'journal__new_table_head_calculation_type'); ?></th>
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
                                <div class="col-md-12 custom-col">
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





<div class="modal fade" id="convertModal" tabindex="-1" role="dialog" aria-labelledby="convertModal" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl" role="document">
        <div class="modal-content custom-design-modal-content">
            <div class="modal-header custom-design-modal-header">
                <h4 class="title popup-header-title" id="largeModalLabel"><?= _lang($__language,'journal__new_title_popup'); ?></h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <i aria-hidden="true" class="ki ki-close popup-close-icon"></i>
                </button>
            </div>
            <div class="modal-body custom-design-modal-body">
                <form id="journal-modal-form" class="journal-footer-convert-form">
                    <?php echo csrf_field(); ?>

                    <div class="row">
                        <div class="col-md-4">
                            <?php
                            if($calendar == 'english'){ ?>
                                <div class="form-group">
                                    <label><?= _lang($__language,'journal__new_popup_exchange_form_date'); ?></label>
                                    <input type="date" name="journal_date_convert" placeholder="<?= _lang($__language,'journal__new_popup_exchange_form_date_placeholder'); ?>" class="form-control custom-bg-input" value="<?php echo date("Y/m/d"); ?>">
                                </div>
                            <?php } else{?>
                                <div class="form-group">
                                    <label><?= _lang($__language,'journal__new_popup_exchange_form_date'); ?></label>
                                    <input type="text" name="journal_date_convert" placeholder="<?= _lang($__language,'journal__new_popup_exchange_form_date_placeholder'); ?>" class="form-control custom-bg-input persian-date" value="<?php echo display_true_date(date("Y/m/d")); ?>">
                                </div>
                            <?php } ?>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label><?= _lang($__language,'journal__new_popup_exchange_form_entry_type'); ?></label>  
                                <select class="chosen-select form-control customSelect form-custom-select" name="transaction_type_convert" id="journal_transaction_type_add_convert">
                                    <option value="debit"><?= _lang($__language,'journal__new_popup_exchange_form_entry_type_debit'); ?></option>
                                    <option value="credit"><?= _lang($__language,'journal__new_popup_exchange_form_entry_type_credit'); ?></option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label><?= _lang($__language,'journal__new_popup_exchange_form_account'); ?></label>
                                <select class="chosen-select form-control customSelect form-custom-select" name="account_convert" id="journal_account_convert">
                                    
                                </select>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="form-group">
                                <label><?= _lang($__language,'journal__new_popup_exchange_form_entry_type'); ?></label>  
                                <select class="chosen-select form-control customSelect form-custom-select" name="journal_type_convert">
                                    <option value="simple"><?= _lang($__language,'journal__new_popup_exchange_form_type_simple'); ?></option>
                                    <option value="exchange"><?= _lang($__language,'journal__new_popup_exchange_form_type_exchange'); ?></option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-8 form-group">
                            <label><?= _lang($__language,'journal__new_popup_exchange_form_details'); ?></label>
                            <textarea class="form-control custom-bg-input" name="description_convert" id="description_convert_journal" placeholder="<?= _lang($__language,'journal__new_popup_exchange_form_details_placeholder'); ?>" rows="1"></textarea>
                        </div>
                    </div>


                    <div class="simple_type_row_convert">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label><?= _lang($__language,'journal__new_popup_exchange_form_currency'); ?></label>
                                    <select class="chosen-select form-control customSelect form-custom-select" name="currency_convert" id="journal_currency_convert">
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
                                    <input type="text" name="amount_convert" placeholder="<?= _lang($__language,'journal__new_popup_exchange_form_amount_placeholder'); ?>" class="form-control custom-bg-input">
                                </div>
                            </div>
                        </div>
                    </div>


                    <div class="exchange_type_row_convert" style="display: none;">
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label><?= _lang($__language,'journal__new_popup_exchange_form_entry_type'); ?></label>  
                                    <select class="chosen-select form-control customSelect form-custom-select" name="calculation_type_convert">
                                        <option value="multiply"><?= _lang($__language,'journal__new_popup_exchange_form_rate_multiple'); ?></option>
                                        <option value="divide"><?= _lang($__language,'journal__new_popup_exchange_form_rate_divide'); ?></option>
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-group">
                                    <label><?= _lang($__language,'journal__new_popup_exchange_form_rate'); ?></label>
                                    <input type="text" name="rate_convert" id="journal_rate_convert" class="form-control custom-bg-input" placeholder="<?= _lang($__language,'journal__new_popup_exchange_form_rate_placeholder'); ?>">
                                </div>
                            </div>

                            <div class="col-md-4 row_debit_exchange_convert">
                                <div class="form-group">
                                    <label><?= _lang($__language,'journal__new_popup_exchange_form_paid_currency'); ?></label>
                                    <select class="chosen-select form-control customSelect form-custom-select" name="paid_currency_debit_convert" id="journal_paid_currency_convert">
                                        <option value=""><?= _lang($__language,'journal__new_popup_exchange_form_paid_currency_placeholder'); ?></option>
                                        <?php foreach($currencies as $currency):?>
                                        <option value="<?php echo $currency['uid']; ?>"><?php echo $currency['name']; ?></option>
                                    <?php endforeach;?>
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-4 row_debit_exchange_convert">
                                <div class="form-group">
                                    <label><?= _lang($__language,'journal__new_popup_exchange_form_paid_amount'); ?></label>
                                    <input type="text" name="paid_amount_debit_convert" class="form-control custom-bg-input" id="paid_amount_debit_convert" placeholder="<?= _lang($__language,'journal__new_popup_exchange_form_paid_amount_placeholder'); ?>">
                                </div>
                            </div>

                            <div class="col-md-4 row_debit_exchange_convert">
                                <div class="form-group">
                                    <label><?= _lang($__language,'journal__new_popup_exchange_form_received_currency'); ?></label>
                                    <select class="chosen-select form-control customSelect form-custom-select" name="recieved_currency_debit_convert" id="journal_recieved_currency_convert">
                                        <option value=""><?= _lang($__language,'journal__new_popup_exchange_form_received_currency_placeholder'); ?></option>
                                        <?php foreach($currencies as $currency):?>
                                        <option value="<?php echo $currency['uid']; ?>"><?php echo $currency['name']; ?></option>
                                    <?php endforeach;?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4 row_debit_exchange_convert">
                                <div class="form-group">
                                    <label><?= _lang($__language,'journal__new_popup_exchange_form_received_amount'); ?></label>
                                    <input type="text" name="recieved_amount_debit_convert" id="recieved_amount_debit_convert" class="form-control custom-bg-input" placeholder="<?= _lang($__language,'journal__new_popup_exchange_form_received_amount_placeholder'); ?>" readonly>
                                </div>
                            </div>

                            <div class="col-md-4 row_credit_exchange_convert" style="display: none;">
                                <div class="form-group">
                                    <label><?= _lang($__language,'journal__new_popup_exchange_form_received_currency'); ?></label>
                                    <select class="chosen-select form-control customSelect form-custom-select" name="recieved_currency_credit_convert" id="journal_recieved_currency_credit_convert">
                                        <option value=""><?= _lang($__language,'journal__new_popup_exchange_form_received_currency_placeholder'); ?></option>
                                        <?php foreach($currencies as $currency):?>
                                        <option value="<?php echo $currency['uid']; ?>"><?php echo $currency['name']; ?></option>
                                    <?php endforeach;?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4 row_credit_exchange_convert" style="display: none;">
                                <div class="form-group">
                                    <label><?= _lang($__language,'journal__new_popup_exchange_form_received_amount'); ?></label>
                                    <input type="text" name="recieved_amount_credit_convert" id="recieved_amount_credit_convert" class="form-control custom-bg-input" placeholder="<?= _lang($__language,'journal__new_popup_exchange_form_received_amount_placeholder'); ?>">
                                </div>
                            </div>
                            <div class="col-md-4 row_credit_exchange_convert" style="display: none;">
                                <div class="form-group">
                                    <label><?= _lang($__language,'journal__new_popup_exchange_form_paid_currency'); ?></label>
                                    <select class="chosen-select form-control customSelect form-custom-select" name="paid_currency_credit_convert" id="journal_paid_currency_credit_convert">
                                        <option value=""><?= _lang($__language,'journal__new_popup_exchange_form_paid_currency_placeholder'); ?></option>
                                        <?php foreach($currencies as $currency):?>
                                        <option value="<?php echo $currency['uid']; ?>"><?php echo $currency['name']; ?></option>
                                    <?php endforeach;?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4 row_credit_exchange_convert" style="display: none;">
                                <div class="form-group">
                                    <label><?= _lang($__language,'journal__new_popup_exchange_form_paid_amount'); ?></label>
                                    <input type="text" name="paid_amount_credit_convert" class="form-control custom-bg-input" id="paid_amount_credit_convert" placeholder="<?= _lang($__language,'journal__new_popup_exchange_form_paid_amount_placeholder'); ?>" readonly>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row alert alert-custom alert-light-danger fade show p-3 m-0">
                        <div class="col-md-6">
                            <div class="checkbox-inline">
                                <label class="checkbox checkbox-danger text-danger">
                                <input type="checkbox" class="mashkok_checkbox_button" name="mashkok">
                                <span class="checkbox-border-danger"></span><?= _lang($__language,'journal__form_mashkok_title'); ?></label>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="checkbox-inline">
                                <label class="checkbox checkbox-danger text-danger">
                                <input type="checkbox" class="comm_checkbox_button" name="comm">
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
                        <div class="col-md-12 custom-col">
                            <div class="form-group">                             
                                <button class="btn btn-success btn-shadow font-weight-bold" type="submit" target="_blank" style="width: 100%;">
                                    <span class="svg-icon svg-icon-white svg-icon-2x"><!--begin::Svg Icon | path:C:\wamp64\www\keenthemes\themes\metronic\theme\html\demo1\dist/../src/media/svg/icons\Code\Plus.svg--><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                        <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                            <rect x="0" y="0" width="24" height="24"/>
                                            <circle fill="#000000" opacity="0.3" cx="12" cy="12" r="10"/>
                                            <path d="M11,11 L11,7 C11,6.44771525 11.4477153,6 12,6 C12.5522847,6 13,6.44771525 13,7 L13,11 L17,11 C17.5522847,11 18,11.4477153 18,12 C18,12.5522847 17.5522847,13 17,13 L13,13 L13,17 C13,17.5522847 12.5522847,18 12,18 C11.4477153,18 11,17.5522847 11,17 L11,13 L7,13 C6.44771525,13 6,12.5522847 6,12 C6,11.4477153 6.44771525,11 7,11 L11,11 Z" fill="#000000"/>
                                        </g>
                                    </svg><!--end::Svg Icon--></span>
                                    <?= _lang($__language,'journal__new_popup_exchange_button_update'); ?>
                                </button>
                            </div>
                        </div>
                    </div>


            </form>
            </div>
        </div>
    </div>
</div>
<!--end::Modal-->


<?php } ?>

<!-- JOURNAL popup-->


<!-- quick search result modal -->
<div class="modal fade" id="search-result-popup" tabindex="-1" role="dialog" aria-labelledby="search-result-popup" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel"><?= _lang($__language,'dashboard__search_popup_title'); ?></h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <i aria-hidden="true" class="ki ki-close"></i>
                </button>
            </div>
            <div class="modal-body">
                <div class="row mb-4"><div class="col-md-12"><h4 class="search-result-name"></h4></div></div>
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th style="padding: 6px; font-weight: 800 !important; background: #fff; font-size: 16px;"><?= _lang($__language,'dashboard__search_popup_thead_currency'); ?></th>
                                <th style="padding: 6px; font-weight: 800 !important; background: #fff; font-size: 16px;"><?= _lang($__language,'dashboard__search_popup_thead_currency_balance'); ?></th>
                                <th style="padding: 6px; font-weight: 800 !important; background: #fff; font-size: 16px;"><?= _lang($__language,'dashboard__search_popup_thead_currency_rate'); ?></th>
                                <th style="padding: 6px; font-weight: 800 !important; background: #fff; font-size: 16px;"><?= _lang($__language,'dashboard__search_popup_thead_currency_ex_balance'); ?></th>
                            </tr>
                        </thead>
                        <tbody class="search-result-div">
                            
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="modal-footer">
                <a target="_blank" type="button" class="btn btn-light-warning font-weight-bold search-result-popup-print-elm"><?= _lang($__language,'dashboard__search_popup_thead_print'); ?></a>
                <button type="button" class="btn btn-light-primary font-weight-bold" data-dismiss="modal"><?= _lang($__language,'dashboard__search_popup_thead_close'); ?></button>
            </div>
        </div>
    </div>
</div>
<!-- quick search result modal -->


<!-- new customer popup -->
<div class="modal fade" id="newCustomerPopup" tabindex="-1" role="dialog" aria-labelledby="newCustomerPopup" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl" role="document">
        <div class="modal-content custom-design-modal-content">
            <div class="modal-header custom-design-modal-header">
                <h4 class="title popup-header-title" id="largeModalLabel"><?= _lang($__language,'customers__form_page_title'); ?></h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <i aria-hidden="true" class="ki ki-close popup-close-icon"></i>
                </button>
            </div>
            <div class="modal-body custom-design-modal-body">

                <form id="customer-form" action="<?php echo url('/customers/save');?>" autocomplete="off">
                    <input type="hidden" name="is_temporary" value="yes">
                    <?php echo csrf_field(); ?>
                    <div class="row">
                        <div class="col-md-2 custom-col">
                            <div class="form-group">
                                <label><?= _lang($__language,'customers__form_input_name'); ?></label>                                
                                <input type="text" class="form-control custom-bg-input" placeholder="<?= _lang($__language,'customers__form_input_name_placeholder'); ?>" name="firstname" />
                            </div>
                        </div>
                        <div class="col-md-2 custom-col">
                            <div class="form-group">
                                <label><?= _lang($__language,'customers__form_input_last_name'); ?></label>                                
                                <input type="text" class="form-control custom-bg-input" placeholder="<?= _lang($__language,'customers__form_input_last_name_placeholder'); ?>" name="lastname" />
                            </div>
                        </div>
                        <div class="col-md-2 custom-col">
                            <div class="form-group">
                                <label><?= _lang($__language,'customers__form_input_mobile'); ?></label>                                
                                <input type="text" class="form-control custom-bg-input" placeholder="<?= _lang($__language,'customers__form_input_mobile_placeholder'); ?>" name="phone" />
                            </div>
                        </div>
                        <div class="col-md-2 custom-col">
                            <div class="form-group">
                                <label><?= _lang($__language,'customers__form_input_email'); ?></label>                                
                                <input type="text" class="form-control custom-bg-input" placeholder="<?= _lang($__language,'customers__form_input_email_placeholder'); ?>" name="email" />
                            </div>
                        </div>

                        <?php

                        $account_customer = 0;
                        $account_data = std_obj_to_array(DB::table('customers')->where('branch_id',user_branch_id())->orderBy('id', 'DESC')->get()->first());
                        if(!empty($account_data))
                        {
                            $account_customer = $account_data['account'] + 1;
                        }
                        else
                        {
                            $account_customer = 11111;
                        }

                        ?>
                        <div class="col-md-2 custom-col">
                            <div class="form-group">
                                <label><?= _lang($__language,'customers__form_input_account'); ?></label>                                
                                <input type="text" class="form-control custom-bg-input" placeholder="<?= _lang($__language,'customers__form_input_account_placeholder'); ?>" name="account" value="<?= $account_customer; ?>" />
                            </div>
                        </div>
                        <div class="col-md-2 custom-col">
                            <div class="form-group">
                                <label><?= _lang($__language,'customers__form_input_address'); ?></label>
                                <input type="text" class="form-control custom-bg-input" placeholder="<?= _lang($__language,'customers__form_input_address_placeholder'); ?>" name="address" />
                            </div>
                        </div>
                    </div>
                    <hr>
                    <div class="row">
                        <div class="col-md-12">
                            <h2 style="margin-bottom: 0px;"><?= _lang($__language,'customers__form_input_opening_balance'); ?></h2>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-3">
                            <div class="form-group">
                                <label><?= _lang($__language,'customers__form_input_opening_balance_currency'); ?></label>
                                <select class="chosen-select form-control customSelect form-custom-select" name="currency[]" id="currency_op_bal">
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
                                <input type="text" name="credit[]" placeholder="<?= _lang($__language,'customers__form_input_opening_balance_credit_placeholder'); ?>" class="form-control custom-bg-input" id="credit_op_bal">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label><?= _lang($__language,'customers__form_input_opening_balance_debit'); ?></label>
                                <input type="text" name="debit[]" placeholder="<?= _lang($__language,'customers__form_input_opening_balance_debit_placeholder'); ?>" class="form-control custom-bg-input" id="debit_op_bal">
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group">
                                <a href="javascript:void(0);" id="cus_bal_trigger" style="margin-top: 22px;" class="btn btn-icon btn-success plus_btn"><i class="flaticon-plus"></i></a>
                            </div>
                        </div>
                    </div>
                    <div id="balance_to_append"></div>

                    <div class="row">
                        <div class="col-md-12 text-right">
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
<!-- new customer poput -->



<!--begin::Quick Panel-->
<div id="kt_quick_panel" class="offcanvas offcanvas-right pt-5 pb-10 bg-dark" style="width: 280px;">
    <!--begin::Content-->
    <div class="offcanvas-content px-10">
        <div class="tab-content">
            <!--begin::Tabpane-->
            <div class="tab-pane fade show pt-3 pr-5 mr-n5 active" id="kt_quick_panel_logs" role="tabpanel">
                <!--begin::Section-->
                <div class="mb-15">
                    <h5 class="font-weight-bold mb-5 text-white"><?= _lang($__language,'top_bar__shortcut_buttons_title'); ?></h5>
                    <!--begin: Item-->
                        <?php if(user_access('new_journals') == true){?>
                        <div class="d-flex align-items-center flex-wrap mb-5 p-1">
                            <a href="javascript:void(0);" class="btn btn-transparent-success border-success font-weight-bold" id="journal-popup-btn" style="width: 100%;">
                                <i class="flaticon-plus mt-1"></i> <?= _lang($__language,'top_bar__button_new_journal'); ?>
                            </a>
                        </div>
                    <?php } ?>
                    <!--end: Item-->

                    <!--begin: Item-->
                        <?php if(user_access('new_exchanges') == true){?>
                        <div class="d-flex align-items-center flex-wrap mb-5 p-1">
                            <a href="javascript:void(0);" class="btn btn-transparent-primary border-primary font-weight-bold" id="exchange-popup-btn" style="width: 100%;">
                                <i class="flaticon-plus mt-1"></i> <?= _lang($__language,'top_bar__button_new_exchange'); ?>
                            </a>
                        </div>
                    <?php } ?>
                    <!--end: Item-->

                    <!--begin: Item-->
                        <?php if(user_access('new_transactions') == true){?>
                        <div class="d-flex align-items-center flex-wrap mb-5 p-1">
                            <a href="javascript:void(0);" class="btn btn-transparent-danger border-danger font-weight-bold" id="transaction-popup-btn" style="width: 100%;">
                                <i class="flaticon-plus mt-1"></i> <?= _lang($__language,'top_bar__button_new_transaction'); ?>
                            </a>
                        </div>
                    <?php } ?>
                    <!--end: Item-->

                    <!--begin: Item-->
                        <?php if(user_access('new_cheques') == true){?>
                        <div class="d-flex align-items-center flex-wrap mb-5 p-1">
                            <a href="javascript:void(0);" class="btn btn-transparent-info border-info font-weight-bold" id="cheque-popup-btn" style="width: 100%;">
                                <i class="flaticon-plus mt-1"></i> <?= _lang($__language,'top_bar__button_new_cheque'); ?>
                            </a>
                        </div>
                    <?php } ?>
                    <!--end: Item-->

                    <!--begin: Item-->
                        <?php if(user_access('new_expenses') == true){?>
                        <div class="d-flex align-items-center flex-wrap mb-5 p-1">
                            <a href="javascript:void(0);" class="btn btn-transparent-success border-success font-weight-bold" data-toggle="modal" data-target="#expenseModalForm" style="width: 100%;">
                                <i class="flaticon-plus mt-1"></i> <?= _lang($__language,'top_bar__button_new_expense'); ?>
                            </a>
                        </div>
                    <?php } ?>
                    <!--end: Item-->

                    <!--begin: Item-->
                        <?php if(user_access('new_sent_hawala') == true){?>
                        <div class="d-flex align-items-center flex-wrap mb-5 p-1">
                            <a href="javascript:void(0);" class="btn btn-transparent-primary border-primary font-weight-bold" id="sent-hawala-popup-btn" style="width: 100%;">
                                <i class="flaticon-plus mt-1"></i> <?= _lang($__language,'top_bar__button_new_sent_hawala'); ?>
                            </a>
                        </div>
                    <?php } ?>
                    <!--end: Item-->

                    <!--begin: Item-->
                        <?php if(user_access('new_received_hawala') == true){?>
                        <div class="d-flex align-items-center flex-wrap mb-5 p-1">
                            <a href="javascript:void(0);" class="btn btn-transparent-danger border-danger font-weight-bold" id="rec-hawala-popup-btn" style="width: 100%;">
                                <i class="flaticon-plus mt-1"></i> <?= _lang($__language,'top_bar__button_new_received_hawala'); ?>
                            </a>
                        </div>
                    <?php } ?>
                    <!--end: Item-->

                </div>
                <!--end::Section-->
            </div>
            <!--end::Tabpane-->
        </div>
    </div>
    <!--end::Content-->
</div>
<!--end::Quick Panel-->







<!-- popups -->








































        
        <script>var HOST_URL = "https://preview.keenthemes.com/metronic/theme/html/tools/preview";</script>
        <!--begin::Global Config(global config for global JS scripts)-->
        <script>var KTAppSettings = { "breakpoints": { "sm": 576, "md": 768, "lg": 992, "xl": 1200, "xxl": 1400 }, "colors": { "theme": { "base": { "white": "#ffffff", "primary": "#3699FF", "secondary": "#E5EAEE", "success": "#1BC5BD", "info": "#8950FC", "warning": "#FFA800", "danger": "#F64E60", "light": "#E4E6EF", "dark": "#181C32" }, "light": { "white": "#ffffff", "primary": "#E1F0FF", "secondary": "#EBEDF3", "success": "#C9F7F5", "info": "#EEE5FF", "warning": "#FFF4DE", "danger": "#FFE2E5", "light": "#F3F6F9", "dark": "#D6D6E0" }, "inverse": { "white": "#ffffff", "primary": "#ffffff", "secondary": "#3F4254", "success": "#ffffff", "info": "#ffffff", "warning": "#ffffff", "danger": "#ffffff", "light": "#464E5F", "dark": "#ffffff" } }, "gray": { "gray-100": "#F3F6F9", "gray-200": "#EBEDF3", "gray-300": "#E4E6EF", "gray-400": "#D1D3E0", "gray-500": "#B5B5C3", "gray-600": "#7E8299", "gray-700": "#5E6278", "gray-800": "#3F4254", "gray-900": "#181C32" } }, "font-family": "Poppins" };</script>
        <!--end::Global Config-->
        
        <!--begin::Page Vendors(used by this page)-->
        <script src="<?= url('/'); ?>/assets/plugins/custom/fullcalendar/fullcalendar.bundle.js"></script>
        <!--end::Page Vendors-->
        <!--begin::Page Scripts(used by this page)-->
        <script src="<?= url('/'); ?>/assets/js/pages/widgets.js"></script>

        <script src="<?= url('/'); ?>/assets/plugins/custom/datatables/datatables.bundle.js"></script>
        <!--end::Page Vendors-->
        <!--begin::Page Scripts(used by this page)-->
        <script src="<?= url('/'); ?>/assets/js/pages/crud/datatables/extensions/buttons.js"></script>
        <!--end::Page Scripts-->
        <script src="<?= url('/'); ?>/assets/js/pages/crud/forms/widgets/select2.js"></script>

        <!-- custom js file -->
        <script src="<?php echo url('/'); ?>/assets/js/jquery.validate.js"></script>
        <script src="<?php echo url('/'); ?>/assets/js/jquery.timer.js"></script>
        <script src="<?= url('/'); ?>/assets/js/pages/features/miscellaneous/sweetalert2.js"></script>
        <!-- persianDatepicker -->
        <script src="<?php echo url('/'); ?>/assets/persianDatepicker-master/js/persianDatepicker.min.js"></script>
        <script src="<?php echo url('/'); ?>/assets/js/pages/features/charts/apexcharts.js"></script>
        <script> function app_url(){ return '<?php echo url('/'); ?>'; } </script>
        <script src="<?= url('/'); ?>/assets/js/custom.js"></script>
        <!--end::Page Scripts-->
        <script type="text/javascript">

            $(document).ready(function()
            {
                $(".persian-date").persianDatepicker();
            });
            
        </script>

    </body>
    <!--end::Body-->
</html>