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
                <span class="font-weight-bold mr-4"><?= _lang($__language,'account_transactions__titles_top_edit'); ?></span>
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


                                    <form id="channel-transaction-form" action="<?php echo url('/channel-transactions/update/').'/'.$transaction['uid']; ?>">
                                        <?php echo csrf_field(); ?>
                                        <div class="row">
                                            <div class="col-md-3">
                                                <?php
                                                if($calendar == 'english'){ ?>
                                                    <div class="form-group">
                                                        <label><?= _lang($__language,'account_transactions__form_input_date'); ?></label>
                                                        <input type="date" name="transaction_date" placeholder="<?= _lang($__language,'account_transactions__form_input_date_placeholder'); ?>" class="form-control" value="<?php echo $transaction['transaction_date']; ?>">
                                                    </div>
                                                <?php } else{?>
                                                    <div class="form-group">
                                                        <label><?= _lang($__language,'account_transactions__form_input_date'); ?></label>
                                                        <input type="text" name="transaction_date" placeholder="<?= _lang($__language,'account_transactions__form_input_date_placeholder'); ?>" class="form-control persian-date" value="<?php echo display_true_date($transaction['transaction_date']); ?>">
                                                    </div>
                                                <?php } ?>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label><?= _lang($__language,'account_transactions__form_input_transaction_number'); ?></label>
                                                    <input type="text" name="transaction_num" placeholder="<?= _lang($__language,'account_transactions__form_input_transaction_number_placeholder'); ?>" class="form-control" value="<?= $transaction['transaction_num']; ?>" readonly>
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label><?= _lang($__language,'account_transactions__form_input_currency'); ?></label>
                                                    <select class="chosen-select form-control customSelect" name="transaction_currency" id="transaction_currency">
                                                        <option value=""><?= _lang($__language,'account_transactions__form_input_currency_placeholder'); ?></option>
                                                        <?php foreach($currencies as $currency):?>
                                                        <option <?php if($transaction['transaction_currency'] == $currency['uid']){echo "selected='selected'";}?> value="<?php echo $currency['uid']; ?>"><?php echo $currency['name']; ?></option>
                                                    <?php endforeach;?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label><?= _lang($__language,'account_transactions__form_input_amount'); ?></label>
                                                    <input type="text" name="transaction_amount" value="<?= $transaction['transaction_amount']; ?>" placeholder="<?= _lang($__language,'account_transactions__form_input_amount_placeholder'); ?>" class="form-control">
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-group pointer-none">
                                                    <label><?= _lang($__language,'account_transactions__form_input_debit_account'); ?></label>
                                                    <select class="chosen-select form-control customSelect" name="transaction_from_account" id="transaction_from_account">
                                                        <option value=""><?= _lang($__language,'account_transactions__form_input_debit_account_placeholder'); ?></option>
                                                        <?php foreach($customers as $customer):?>
                                                        <option <?php if(channel_account() == $customer['uid']){echo "selected='selected'";}?> value="<?php echo $customer['uid']; ?>"><?php echo $customer['account']." (".customer_name($customer['uid']).")"; ?></option>
                                                    <?php endforeach;?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-group pointer-none">
                                                    <label><?= _lang($__language,'account_transactions__form_input_credit_account'); ?></label>
                                                    <select class="chosen-select form-control customSelect" name="transaction_to_account" id="transaction_to_account">
                                                        <option value=""><?= _lang($__language,'account_transactions__form_input_credit_account_placeholder'); ?></option>
                                                        <?php foreach($customers as $customer):?>
                                                        <option <?php if(branch_company_account() == $customer['uid']){echo "selected='selected'";}?> value="<?php echo $customer['uid']; ?>"><?php echo $customer['account']." (".customer_name($customer['uid']).")"; ?></option>
                                                    <?php endforeach;?>
                                                    </select>
                                                </div>
                                            </div>

                                            <div class="col-md-3 form-group">
                                                <label><?= _lang($__language,'account_transactions__form_input_details'); ?></label>
                                                <input class="form-control" name="description" placeholder="<?= _lang($__language,'account_transactions__form_input_details_placeholder'); ?>" value="<?= $transaction['description']; ?>">
                                            </div>
                                        </div>

                                        <div class="row clearfix">
                                            <div class="col-md-12 text-right">
                                                <div class="form-group">                             
                                                    <button class="btn btn-dark custom-design-btn" type="submit">
                                                        <span class="svg-icon">
                                                            <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                                                <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                                    <rect x="0" y="0" width="24" height="24"/>
                                                                    <path d="M3,13.5 L19,12 L3,10.5 L3,3.7732928 C3,3.70255344 3.01501031,3.63261921 3.04403925,3.56811047 C3.15735832,3.3162903 3.45336217,3.20401298 3.70518234,3.31733205 L21.9867539,11.5440392 C22.098181,11.5941815 22.1873901,11.6833905 22.2375323,11.7948177 C22.3508514,12.0466378 22.2385741,12.3426417 21.9867539,12.4559608 L3.70518234,20.6826679 C3.64067359,20.7116969 3.57073936,20.7267072 3.5,20.7267072 C3.22385763,20.7267072 3,20.5028496 3,20.2267072 L3,13.5 Z" fill="#000000"/>
                                                                </g>
                                                            </svg>
                                                        </span>
                                                        <?= _lang($__language,'account_transactions__form_input_update_button'); ?>
                                                    </button>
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
