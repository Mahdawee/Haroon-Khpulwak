<style type="text/css">
    .tbody-icon .btn.btn-icon{width: 20px !important; height: 20px !important;}
    .tbody-icon .btn.btn-icon i{font-size: 11px !important;}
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
                <span class="text-muted font-weight-bold mr-4"><?= _lang($__language,'journal__breadcrums_edit'); ?></span>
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
                                    <form id="journal-form" action="<?php echo url('/journal/update/').'/'.$journal['uid'];?>">
                                        <?php echo csrf_field(); ?>

                                        <div class="row">
                                            <div class="col-md-4">
                                                <?php
                                                if($calendar == 'english'){ ?>
                                                    <div class="form-group">
                                                        <label><?= _lang($__language,'journal__new_popup_exchange_form_date'); ?></label>
                                                        <input type="date" name="journal_date" value="<?php echo $journal['journal_date']; ?>" placeholder="<?= _lang($__language,'journal__new_popup_exchange_form_date_placeholder'); ?>" class="form-control custom-bg-input" value="<?php echo date("Y/m/d"); ?>">
                                                    </div>
                                                <?php } else{?>
                                                    <div class="form-group">
                                                        <label><?= _lang($__language,'journal__new_popup_exchange_form_date'); ?></label>
                                                        <input type="text" name="journal_date" value="<?php echo display_true_date($journal['journal_date']); ?>" placeholder="<?= _lang($__language,'journal__new_popup_exchange_form_date_placeholder'); ?>" class="form-control custom-bg-input persian-date" value="<?php echo display_true_date(date("Y/m/d")); ?>">
                                                    </div>
                                                <?php } ?>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label><?= _lang($__language,'journal__new_popup_exchange_form_entry_type'); ?></label>  
                                                    <select class="chosen-select form-control customSelect form-custom-select" name="transaction_type" id="journal_transaction_type_add">
                                                        <option <?php if($journal['transaction_type'] == 'debit'){echo "selected='selected'";}?> value="debit"><?= _lang($__language,'journal__new_popup_exchange_form_entry_type_debit'); ?></option>
                                                        <option <?php if($journal['transaction_type'] == 'credit'){echo "selected='selected'";}?> value="credit"><?= _lang($__language,'journal__new_popup_exchange_form_entry_type_credit'); ?></option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label><?= _lang($__language,'journal__new_popup_exchange_form_account'); ?></label>
                                                    <select class="chosen-select form-control customSelect form-custom-select" name="account" id="journal_account">
                                                        <option value=""><?= _lang($__language,'journal__new_popup_exchange_form_account_placeholder'); ?></option>
                                                        <?php foreach($customers as $customer):?>
                                                            <option <?php if($journal['account'] == $customer['uid']){echo "selected='selected'";}?> value="<?php echo $customer['uid']; ?>"><?php echo $customer['account']." (".customer_name($customer['uid']).")"; ?></option>
                                                        <?php endforeach;?>
                                                    </select>
                                                </div>
                                            </div>

                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label><?= _lang($__language,'journal__new_popup_exchange_form_entry_type'); ?></label>  
                                                    <select class="chosen-select form-control customSelect form-custom-select" name="journal_type">
                                                        <option <?php if($journal['journal_type'] == 'simple'){echo "selected='selected'";}?> value="simple"><?= _lang($__language,'journal__new_popup_exchange_form_type_simple'); ?></option>
                                                        <option <?php if($journal['journal_type'] == 'exchange'){echo "selected='selected'";}?> value="exchange"><?= _lang($__language,'journal__new_popup_exchange_form_type_exchange'); ?></option>
                                                    </select>
                                                </div>
                                            </div>

                                            <div class="col-md-8 form-group">
                                                <label><?= _lang($__language,'journal__new_popup_exchange_form_details'); ?></label>
                                                <textarea class="form-control custom-bg-input" name="description" id="description_journal" placeholder="<?= _lang($__language,'journal__new_popup_exchange_form_details_placeholder'); ?>" rows="1"><?= $journal['description']; ?></textarea>
                                            </div>
                                        </div>

                                        <div class="simple_type_row" style="<?php if($journal['journal_type'] == 'exchange'){echo "display: none";}else{echo "display: block";}?>">
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label><?= _lang($__language,'journal__new_popup_exchange_form_currency'); ?></label>
                                                        <select class="chosen-select form-control customSelect form-custom-select" name="currency" id="journal_currency">
                                                            <option value=""><?= _lang($__language,'journal__new_popup_exchange_form_currency_placeholder'); ?></option>
                                                            <?php foreach($currencies as $currency):?>
                                                            <option <?php if($journal['paid_currency'] == $currency['uid']){echo "selected='selected'";}?> value="<?php echo $currency['uid']; ?>"><?php echo $currency['name']; ?></option>
                                                        <?php endforeach;?>
                                                        </select>
                                                    </div>
                                                </div>

                                                <?php 
                                                    $amount = NULL;
                                                    if($journal['journal_type'] == 'simple')
                                                    {
                                                        if($journal['transaction_type'] == 'debit'){$amount = $journal['paid_amount'];}else{ $amount = $journal['recieved_amount']; }
                                                    }
                                                ?>

                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label><?= _lang($__language,'journal__new_popup_exchange_form_amount'); ?></label>
                                                        <input type="text" name="amount" value="<?php echo $amount; ?>" placeholder="<?= _lang($__language,'journal__new_popup_exchange_form_amount_placeholder'); ?>" class="form-control custom-bg-input">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>


                                        <div class="exchange_type_row" style="<?php if($journal['journal_type'] == 'exchange'){echo "display: block";}else{echo "display: none";}?>">
                                            <div class="row">
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label><?= _lang($__language,'journal__new_popup_exchange_form_entry_type'); ?></label>  
                                                        <select class="chosen-select form-control customSelect form-custom-select" name="calculation_type">
                                                            <option <?php if($journal['calculation_type'] == 'multiply'){echo "selected='selected'";}?> value="multiply"><?= _lang($__language,'journal__new_popup_exchange_form_rate_multiple'); ?></option>
                                                            <option <?php if($journal['calculation_type'] == 'divide'){echo "selected='selected'";}?> value="divide"><?= _lang($__language,'journal__new_popup_exchange_form_rate_divide'); ?></option>
                                                        </select>
                                                    </div>
                                                </div>

                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label><?= _lang($__language,'journal__edit_form_rate'); ?></label>
                                                        <input type="text" name="rate" id="journal_rate" value="<?php echo $journal['rate']; ?>" class="form-control custom-bg-input" placeholder="<?= _lang($__language,'journal__edit_form_rate_placeholder'); ?>">
                                                    </div>
                                                </div>

                                                <div class="col-md-4 row_debit_exchange" style="<?php if($journal['journal_type'] == 'exchange' && $journal['transaction_type'] == 'credit'){echo "display: none";}?>">
                                                    <div class="form-group">
                                                        <label><?= _lang($__language,'journal__edit_form_paid_currency'); ?></label>
                                                        <select class="chosen-select form-control customSelect form-custom-select" name="paid_currency_debit" id="journal_paid_currency_edit">
                                                            <option value=""><?= _lang($__language,'journal__edit_form_paid_currency_placeholder'); ?></option>
                                                            <?php foreach($currencies as $currency):?>
                                                            <option <?php if($journal['journal_type'] == 'exchange' && $journal['transaction_type'] == 'debit' && $journal['paid_currency'] == $currency['uid']){echo "selected='selected'";}?> value="<?php echo $currency['uid']; ?>"><?php echo $currency['name']; ?></option>
                                                        <?php endforeach;?>
                                                        </select>
                                                    </div>
                                                </div>

                                                <div class="col-md-4 row_debit_exchange" style="<?php if($journal['journal_type'] == 'exchange' && $journal['transaction_type'] == 'credit'){echo "display: none";}?>">
                                                    <div class="form-group">
                                                        <label><?= _lang($__language,'journal__new_popup_exchange_form_paid_amount'); ?></label>
                                                        <input type="text" name="paid_amount_debit" value="<?php if($journal['journal_type'] == 'exchange' && $journal['transaction_type'] == 'debit'){echo $journal['paid_amount']; }?>" class="form-control custom-bg-input" id="paid_amount_debit" placeholder="<?= _lang($__language,'journal__new_popup_exchange_form_paid_amount_placeholder'); ?>">
                                                    </div>
                                                </div>

                                                <div class="col-md-4 row_debit_exchange" style="<?php if($journal['journal_type'] == 'exchange' && $journal['transaction_type'] == 'credit'){echo "display: none";}?>">
                                                    <div class="form-group">
                                                        <label><?= _lang($__language,'journal__new_popup_exchange_form_received_currency'); ?></label>
                                                        <select class="chosen-select form-control customSelect form-custom-select" name="recieved_currency_debit" id="journal_recieved_currency_edit">
                                                            <option value=""><?= _lang($__language,'journal__new_popup_exchange_form_received_currency_placeholder'); ?></option>
                                                            <?php foreach($currencies as $currency):?>
                                                            <option <?php if($journal['journal_type'] == 'exchange' && $journal['transaction_type'] == 'debit' && $journal['recieved_currency'] == $currency['uid']){echo "selected='selected'";}?> value="<?php echo $currency['uid']; ?>"><?php echo $currency['name']; ?></option>
                                                        <?php endforeach;?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-md-4 row_debit_exchange" style="<?php if($journal['journal_type'] == 'exchange' && $journal['transaction_type'] == 'credit'){echo "display: none";}?>">
                                                    <div class="form-group">
                                                        <label><?= _lang($__language,'journal__new_popup_exchange_form_received_amount'); ?></label>
                                                        <input type="text" name="recieved_amount_debit" value="<?php if($journal['journal_type'] == 'exchange' && $journal['transaction_type'] == 'debit'){echo $journal['recieved_amount']; }?>" id="recieved_amount_debit" class="form-control custom-bg-input" placeholder="<?= _lang($__language,'journal__new_popup_exchange_form_received_amount_placeholder'); ?>" readonly>
                                                    </div>
                                                </div>

                                                <div class="col-md-4 row_credit_exchange" style="<?php if($journal['journal_type'] == 'exchange' && $journal['transaction_type'] == 'credit'){echo "display: block";}else{echo "display: none";}?>">
                                                    <div class="form-group">
                                                        <label><?= _lang($__language,'journal__new_popup_exchange_form_received_currency'); ?></label>
                                                        <select class="chosen-select form-control customSelect form-custom-select" name="recieved_currency_credit" id="journal_recieved_currency_credit_edit">
                                                            <option value=""><?= _lang($__language,'journal__new_popup_exchange_form_received_currency_placeholder'); ?></option>
                                                            <?php foreach($currencies as $currency):?>
                                                            <option <?php if($journal['journal_type'] == 'exchange' && $journal['transaction_type'] == 'credit' && $journal['recieved_currency'] == $currency['uid']){echo "selected='selected'";}?> value="<?php echo $currency['uid']; ?>"><?php echo $currency['name']; ?></option>
                                                        <?php endforeach;?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-md-4 row_credit_exchange" style="<?php if($journal['journal_type'] == 'exchange' && $journal['transaction_type'] == 'credit'){echo "display: block";}else{echo "display: none";}?>">
                                                    <div class="form-group">
                                                        <label><?= _lang($__language,'journal__new_popup_exchange_form_received_amount'); ?></label>
                                                        <input type="text" name="recieved_amount_credit" value="<?php if($journal['journal_type'] == 'exchange' && $journal['transaction_type'] == 'credit'){echo $journal['recieved_amount']; }?>" id="recieved_amount_credit" class="form-control custom-bg-input" placeholder="<?= _lang($__language,'journal__new_popup_exchange_form_received_amount_placeholder'); ?>">
                                                    </div>
                                                </div>
                                                <div class="col-md-4 row_credit_exchange" style="<?php if($journal['journal_type'] == 'exchange' && $journal['transaction_type'] == 'credit'){echo "display: block";}else{echo "display: none";}?>">
                                                    <div class="form-group">
                                                        <label><?= _lang($__language,'journal__new_popup_exchange_form_paid_currency'); ?></label>
                                                        <select class="chosen-select form-control customSelect form-custom-select" name="paid_currency_credit" id="journal_paid_currency_credit_edit">
                                                            <option value=""><?= _lang($__language,'journal__new_popup_exchange_form_paid_currency_placeholder'); ?></option>
                                                            <?php foreach($currencies as $currency):?>
                                                            <option <?php if($journal['journal_type'] == 'exchange' && $journal['transaction_type'] == 'credit' && $journal['paid_currency'] == $currency['uid']){echo "selected='selected'";}?> value="<?php echo $currency['uid']; ?>"><?php echo $currency['name']; ?></option>
                                                        <?php endforeach;?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-md-4 row_credit_exchange" style="<?php if($journal['journal_type'] == 'exchange' && $journal['transaction_type'] == 'credit'){echo "display: block";}else{echo "display: none";}?>">
                                                    <div class="form-group">
                                                        <label><?= _lang($__language,'journal__new_popup_exchange_form_paid_amount'); ?></label>
                                                        <input type="text" name="paid_amount_credit" value="<?php if($journal['journal_type'] == 'exchange' && $journal['transaction_type'] == 'credit'){echo $journal['paid_amount']; }?>" class="form-control custom-bg-input" id="paid_amount_credit" placeholder="<?= _lang($__language,'journal__new_popup_exchange_form_paid_amount_placeholder'); ?>" readonly>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row alert alert-custom alert-light-danger fade show p-3 m-0">
                                            <div class="col-md-6">
                                                <div class="checkbox-inline">
                                                    <label class="checkbox checkbox-danger text-danger">
                                                    <input type="checkbox" class="mashkok_checkbox_button" name="mashkok" <?php if($journal['mashkok'] == 'yes'){echo "checked";}?>>
                                                    <span></span><?= _lang($__language,'journal__form_mashkok_title'); ?></label>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="checkbox-inline">
                                                    <label class="checkbox checkbox-danger text-danger">
                                                    <input type="checkbox" class="comm_checkbox_button" name="comm" <?php if($journal['comm'] == 'yes'){echo "checked";}?>>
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


                                        <div class="row mt-2">
                                            <div class="col-md-12">
                                                <div class="form-group">                             
                                                    <input type="submit" class="btn btn-success" value="<?= _lang($__language,'journal__edit_button_update'); ?>" />
                                                </div>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                            <!-- journal multiple form add -->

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


<script type="text/javascript">
    $(document).ready(function()
    {
        update_mashkok_value();
    });

    $(document).on('change','.mashkok_edit',function()
    {
        update_mashkok_value();
    });

    function update_mashkok_value()
    {
        if($('.mashkok_edit').is(":checked"))
        {
            mashkok = 'yes';
        }
        else
        {
            mashkok = 'no';
        }

        $('.mashkok_update').val(mashkok);
    }
</script>