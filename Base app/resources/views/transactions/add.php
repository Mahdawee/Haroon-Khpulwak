<div class="content d-flex flex-column flex-column-fluid" id="kt_content">
    <div class="subheader py-2 py-lg-4 subheader-solid" id="kt_subheader">
        <div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
            <!--begin::Info-->
            <div class="d-flex align-items-center flex-wrap mr-2">
                <!--begin::Page Title-->
                <h5 class="text-dark font-weight-bold mt-2 mb-2 mr-5 fw-9"><a href="<?= url('/transactions'); ?>" class="breadcrum-anchor"><?= _lang($__language,'account_transactions__breadcrums_main'); ?></a></h5>
                <!--end::Page Title-->
                <!--begin::Actions-->
                <div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-4 bg-gray-200"></div>
                <span class="font-weight-bold mr-4"><?= _lang($__language,'account_transactions__breadcrums_new'); ?></span>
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
                            <!-- journal multiple form add -->
                            <div class="row">
                                <div class="col-md-12">

                                    <form id="transaction-form-multiple-entries">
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
                                                        <input type="date" name="transaction_date" placeholder="<?= _lang($__language,'account_transactions__form_input_date_placeholder'); ?>" class="form-control" value="<?php echo date("Y-m-d"); ?>">
                                                    </div>
                                                <?php } else{?>
                                                    <div class="form-group">
                                                        <label><?= _lang($__language,'account_transactions__form_input_date'); ?></label>
                                                        <input type="text" name="transaction_date" placeholder="<?= _lang($__language,'account_transactions__form_input_date_placeholder'); ?>" class="form-control persian-date" value="<?php echo display_true_date(date("Y/m/d")); ?>">
                                                    </div>
                                                <?php } ?>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label><?= _lang($__language,'account_transactions__form_input_transaction_number'); ?></label>
                                                    <input type="text" name="transaction_num" placeholder="<?= _lang($__language,'account_transactions__form_input_transaction_number_placeholder'); ?>" class="form-control" value="<?= $tra_num; ?>">
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label><?= _lang($__language,'account_transactions__form_input_debit_account_commission'); ?></label>
                                                    <input type="text" name="transaction_from_commission" placeholder="<?= _lang($__language,'account_transactions__form_input_debit_account_commission_placeholder_placeholder'); ?>" class="form-control">
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label><?= _lang($__language,'account_transactions__form_input_credit_account_commission'); ?></label>
                                                    <input type="text" name="transaction_to_commission" placeholder="<?= _lang($__language,'account_transactions__form_input_credit_account_commission_placeholder_placeholder'); ?>" class="form-control">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="simple_transaction_row">
                                            <div class="row">
                                                <div class="col-md-3">
                                                    <div class="form-group">
                                                        <label><?= _lang($__language,'account_transactions__form_input_currency'); ?></label>
                                                        <select class="chosen-select form-control customSelect" name="transaction_currency" id="transaction_currency">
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
                                                        <input type="text" name="transaction_amount" placeholder="<?= _lang($__language,'account_transactions__form_input_amount_placeholder'); ?>" class="form-control">
                                                    </div>
                                                </div>
                                                <div class="col-md-3">
                                                    <div class="form-group">
                                                        <label><?= _lang($__language,'account_transactions__form_input_debit_account'); ?></label>
                                                        <select class="chosen-select form-control customSelect" name="transaction_from_account" id="transaction_from_account">
                                                            <option value=""><?= _lang($__language,'account_transactions__form_input_debit_account_placeholder'); ?></option>
                                                            <?php foreach($customers as $customer):?>
                                                            <option value="<?php echo $customer['uid']; ?>"><?php echo $customer['account']." (".customer_name($customer['uid']).")"; ?></option>
                                                        <?php endforeach;?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-md-3">
                                                    <div class="form-group">
                                                        <label><?= _lang($__language,'account_transactions__form_input_credit_account'); ?></label>
                                                        <select class="chosen-select form-control customSelect" name="transaction_to_account" id="transaction_to_account">
                                                            <option value=""><?= _lang($__language,'account_transactions__form_input_credit_account_placeholder'); ?></option>
                                                            <?php foreach($customers as $customer):?>
                                                            <option value="<?php echo $customer['uid']; ?>"><?php echo $customer['account']." (".customer_name($customer['uid']).")"; ?></option>
                                                        <?php endforeach;?>
                                                        </select>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-4 form-group">
                                                <label><?= _lang($__language,'account_transactions__form_input_details'); ?></label>
                                                <textarea class="form-control custom-bg-input" name="description" placeholder="<?= _lang($__language,'account_transactions__form_input_details_placeholder'); ?>" rows="2"></textarea>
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
                                            <div class="col-md-12 custom-col">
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
                                                <div class="table-responsive">
                                                    <table class="table table-bordered" id="transaction-multiple-entries-table">
                                                        <thead>
                                                            <tr>
                                                                <th><?= _lang($__language,'account_transactions__form_thead_transaction_number'); ?></th>
                                                                <th><?= _lang($__language,'account_transactions__form_thead_currency'); ?></th>
                                                                <th><?= _lang($__language,'account_transactions__form_thead_debit_account'); ?></th>
                                                                <th><?= _lang($__language,'account_transactions__form_thead_debit_amount'); ?></th>
                                                                <th><?= _lang($__language,'account_transactions__form_thead_debit_commission'); ?></th>
                                                                <th><?= _lang($__language,'account_transactions__form_thead_credit_account'); ?></th>
                                                                <th><?= _lang($__language,'account_transactions__form_thead_credit_amount'); ?></th>
                                                                <th><?= _lang($__language,'account_transactions__form_thead_credit_commission'); ?></th>
                                                                <th><?= _lang($__language,'account_transactions__form_thead_action'); ?></th>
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
            <!--end::Row-->
            
            <!--end::Dashboard-->
        </div>
        <!--end::Container-->
    </div>
    <!--end::Entry-->
</div>
