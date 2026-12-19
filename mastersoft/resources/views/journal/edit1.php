<style type="text/css">
    .tbody-icon .btn.btn-icon{width: 20px !important; height: 20px !important;}
    .tbody-icon .btn.btn-icon i{font-size: 11px !important;}
    #exchangeModalForm{display: none;}
</style>
<div class="content d-flex flex-column flex-column-fluid" id="kt_content">
    <div class="subheader py-2 py-lg-4 subheader-solid" id="kt_subheader">
        <div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
            <!--begin::Info-->
            <div class="d-flex align-items-center flex-wrap mr-2">
                <!--begin::Page Title-->
                <h5 class="text-dark font-weight-bold mt-2 mb-2 mr-5 fw-9">د رسید/برد   </h5>
                <!--end::Page Title-->
                <!--begin::Actions-->
                <div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-4 bg-gray-200"></div>
                <span class="text-muted font-weight-bold mr-4">Add</span>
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
            <div class="row">
                <div class="col-md-12">
                    <div class="card card-custom">
                        <div class="card-body">
                            <!-- journal multiple form add -->
                            <div class="row">
                                <div class="col-md-12">
                                    <form id="journal-form-multiple-entries">
                                        <?php echo csrf_field(); ?>
                                        <div class="row" style="display: none;">
                                            <div class="col-md-6 text-center">
                                                <div class="radio-inline">
                                                    <label class="radio radio-dark">
                                                    <input type="radio" name="entry_type" id="single" value="single" checked>
                                                    <span></span>یوه انټري   </label>
                                                    <label class="radio radio-dark">
                                                    <input type="radio" name="entry_type" id="multiple" value="multiple">
                                                    <span></span>ډیري انټریانی   </label>
                                                </div>
                                            </div>
                                            <div class="col-md-6 text-center">
                                                <div class="radio-inline">
                                                    <label class="radio radio-dark">
                                                    <input type="radio" name="journal_type" id="simple" value="simple" checked>
                                                    <span></span>ساده   </label>
                                                    <label class="radio radio-dark">
                                                    <input type="radio" name="journal_type" id="exchange" value="exchange">
                                                    <span></span>تبادله   </label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row" style="border-bottom: 1px solid lightgray; margin-bottom: 5px;">
                                            <div class="col-md-6"><h6 style="width: 60%; color: red; float: left;">رسیدگي کرنسی بیلانس: </h6><span id="journal_from_span" style="font-weight: 600; position: relative; bottom: 4px; font-size: 16px;"></span></div>
                                            <div class="col-md-6"><h6 style="width: 50%;  color: red; float: left;">بردگي کرنسی بیلانس: </h6><span id="journal_to_span" style="font-weight: 600; position: relative; bottom: 4px; font-size: 16px;"></span></div>
                                        </div>

                                        <div class="row">
                                            <div class="col-md-4 custom-col">
                                                <?php
                                                if($calendar == 'english'){ ?>
                                                    <div class="form-group">
                                                        <label>تاریخ</label>
                                                        <input type="date" name="journal_date" placeholder="تاریخ" class="form-control" value="<?php echo date("Y-m-d"); ?>">
                                                    </div>
                                                <?php } else{?>
                                                    <div class="form-group">
                                                        <label>تاریخ</label>
                                                        <input type="text" name="journal_date" placeholder="تاریخ" class="form-control persian-date" value="<?php echo display_true_date(date("Y/m/d")); ?>">
                                                    </div>
                                                <?php } ?>
                                            </div>
                                            <div class="col-md-4 custom-col <?php if($journal_entry_type != ''){echo "pointer-none";}?>">
                                                <div class="form-group">
                                                    <label>د معاملې ډول</label>
                                                    <select class="chosen-select form-control customSelect" name="transaction_type" id="journal_transaction_type_add">
                                                        <option value="debit" <?php if($journal_entry_type == 'debit'){echo "selected='selected'";}?>>بردگي</option>
                                                        <option value="credit" <?php if($journal_entry_type == 'credit'){echo "selected='selected'";}?>>رسیدگي</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-4 custom-col">
                                                <div class="form-group">
                                                    <label>اکاونټ/حساب</label>
                                                    <select class="chosen-select form-control customSelect" name="account" id="journal_account">
                                                        <option value="">--انتخاب کړئ--</option>
                                                        <?php foreach($customers as $customer):?>
                                                        <option value="<?php echo $customer['uid']; ?>"><?php echo $customer['account']." (".customer_name($customer['uid']).")"; ?></option>
                                                    <?php endforeach;?>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="simple_type_row">
                                            <div class="row">
                                                <div class="col-md-6 custom-col">
                                                    <div class="form-group">
                                                        <label>کرنسي</label>
                                                        <select class="chosen-select form-control customSelect" name="currency" id="journal_currency">
                                                            <option value="">--انتخاب کړئ--</option>
                                                            <?php foreach($currencies as $currency):?>
                                                            <option value="<?php echo $currency['uid']; ?>"><?php echo $currency['name']; ?></option>
                                                        <?php endforeach;?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-md-6 custom-col">
                                                    <div class="form-group">
                                                        <label>مبلغ</label>
                                                        <input type="text" name="amount" placeholder="مبلغ" class="form-control">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>


                                        <div class="exchange_type_row" style="display: none;">
                                            <div class="row">
                                                <div class="col-md-3 custom-col">
                                                    <div class="user_cus_radio" style="width: 100%;">
                                                        <div class="radio user_radio">
                                                            <input type="radio" name="calculation_type" id="multiply" value="multiply">
                                                            <label for="multiply">ضرب</label>
                                                        </div>
                                                        <div class="radio user_radio">
                                                            <input type="radio" name="calculation_type" id="divide" value="divide" checked>
                                                            <label for="divide">تقسیم</label>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-2 custom-col">
                                                    <div class="form-group">
                                                        <label>نرخ</label>
                                                        <input type="text" name="rate" id="journal_rate" class="form-control" placeholder="Rate">
                                                    </div>
                                                </div>
                                                <div class="col-md-7">
                                                    <div class="row_debit_exchange">
                                                        <div class="row">
                                                            <div class="col-md-3 custom-col">
                                                                <div class="form-group">
                                                                    <label>راوړل سوې کرنسي</label>
                                                                    <select class="chosen-select form-control customSelect" name="paid_currency_debit" id="journal_paid_currency">
                                                                        <option value="">--انتخاب کړئ--</option>
                                                                        <?php foreach($currencies as $currency):?>
                                                                        <option value="<?php echo $currency['uid']; ?>"><?php echo $currency['name']; ?></option>
                                                                    <?php endforeach;?>
                                                                    </select>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-3 custom-col">
                                                                <div class="form-group">
                                                                    <label>راوړل سوی مبلغ</label>
                                                                    <input type="text" name="paid_amount_debit" class="form-control" id="paid_amount_debit" placeholder="Paid Amount">
                                                                </div>
                                                            </div>
                                                            <div class="col-md-3 custom-col">
                                                                <div class="form-group">
                                                                    <label>غوښتل سوې کرنسي</label>
                                                                    <select class="chosen-select form-control customSelect" name="recieved_currency_debit" id="journal_recieved_currency">
                                                                        <option value="">--انتخاب کړئ--</option>
                                                                        <?php foreach($currencies as $currency):?>
                                                                        <option value="<?php echo $currency['uid']; ?>"><?php echo $currency['name']; ?></option>
                                                                    <?php endforeach;?>
                                                                    </select>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-3 custom-col">
                                                                <div class="form-group">
                                                                    <label>غوښتل سوی مبلغ</label>
                                                                    <input type="text" name="recieved_amount_debit" id="recieved_amount_debit" class="form-control" placeholder="غوښتل سوی مبلغ" readonly>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="row_credit_exchange" style="display: none;">
                                                        <div class="row">
                                                            <div class="col-md-3 custom-col">
                                                                <div class="form-group">
                                                                    <label>غوښتل سوې کرنسي</label>
                                                                    <select class="chosen-select form-control customSelect" name="recieved_currency_credit" id="journal_recieved_currency_credit">
                                                                        <option value="">--انتخاب کړئ--</option>
                                                                        <?php foreach($currencies as $currency):?>
                                                                        <option value="<?php echo $currency['uid']; ?>"><?php echo $currency['name']; ?></option>
                                                                    <?php endforeach;?>
                                                                    </select>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-3 custom-col">
                                                                <div class="form-group">
                                                                    <label>غوښتل سوی مبلغ</label>
                                                                    <input type="text" name="recieved_amount_credit" id="recieved_amount_credit" class="form-control" placeholder="غوښتل سوی مبلغ">
                                                                </div>
                                                            </div>
                                                            <div class="col-md-3 custom-col">
                                                                <div class="form-group">
                                                                    <label>راوړل سوې کرنسي</label>
                                                                    <select class="chosen-select form-control customSelect" name="paid_currency_credit" id="journal_paid_currency_credit">
                                                                        <option value="">--انتخاب کړئ--</option>
                                                                        <?php foreach($currencies as $currency):?>
                                                                        <option value="<?php echo $currency['uid']; ?>"><?php echo $currency['name']; ?></option>
                                                                    <?php endforeach;?>
                                                                    </select>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-3 custom-col">
                                                                <div class="form-group">
                                                                    <label>راوړل سوی مبلغ</label>
                                                                    <input type="text" name="paid_amount_credit" class="form-control" id="paid_amount_credit" placeholder="Paid Amount" readonly>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>


                                        <div class="row">
                                            <div class="col-md-12 custom-col form-group">
                                                <label>تفصیلات</label>
                                                <textarea class="form-control" name="description" placeholder="تفصیلات" rows="1"></textarea>
                                            </div>
                                        </div>


                                        <div class="row">
                                            <div class="col-md-12 custom-col">
                                                <div class="form-group">                             
                                                    <input type="submit" style="width: 100%;" class="btn btn-dark" target="_blank" value="لیست ته داخل کړه" />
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
                                                        <th style="font-size: 13px !important;">نوع</th>
                                                        <th style="font-size: 13px !important;">حساب</th>
                                                        <th style="font-size: 13px !important;">کرنسی</th>
                                                        <th style="font-size: 13px !important;">مبلغ</th>
                                                        <th style="font-size: 13px !important;">(*)-(/)</th>
                                                        <th style="font-size: 13px !important;">نرخ</th>
                                                        <th style="font-size: 13px !important;">بردگي کرنسی</th>
                                                        <th style="font-size: 13px !important;">بردگي مبلغ</th>
                                                        <th style="font-size: 13px !important;">رسیدگي کرنسی</th>
                                                        <th style="font-size: 13px !important;">رسیدگي مبلغ</th>
                                                        <th style="font-size: 13px !important;">تبادله</th>
                                                        <th style="font-size: 13px !important;">څه کوو؟</th>
                                                    </tr>
                                                </thead>
                                                <tbody id="journal-multiple-entries-tbody" class="tbody-icon">
                                                    
                                                </tbody>
                                            </table>
                                        </div>

                                        <div class="row">
                                            <div class="col-md-12 custom-col">
                                                <div class="form-group">                             
                                                    <input type="submit" class="btn btn-dark" style="width: 100%;" value="ثبت کړه" />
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
                <h4 class="title" id="largeModalLabel">Journal Exchange Entry</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <i aria-hidden="true" class="ki ki-close"></i>
                </button>
            </div>
            <div class="modal-body">
                <form id="journal-modal-form">
                    <?php echo csrf_field(); ?>
                    <div class="row">
                        <div class="col-md-12 text-center">
                            <div class="radio-inline">
                                <label class="radio radio-dark">
                                <input type="radio" name="journal_type_convert" id="simple_convert" value="simple">
                                <span></span>ساده   </label>
                                <label class="radio radio-dark">
                                <input type="radio" name="journal_type_convert" id="exchange_convert" value="exchange">
                                <span></span>تبادله   </label>
                            </div>
                            <hr>
                        </div>
                    </div>


                    <div class="row">
                        <div class="col-md-4 custom-col">
                            <?php
                            if($calendar == 'english'){ ?>
                                <div class="form-group">
                                    <label>تاریخ</label>
                                    <input type="date" name="journal_date_convert" placeholder="تاریخ" class="form-control" value="<?php echo date("Y/m/d"); ?>">
                                </div>
                            <?php } else{?>
                                <div class="form-group">
                                    <label>تاریخ</label>
                                    <input type="text" name="journal_date_convert" placeholder="تاریخ" class="form-control persian-date" value="<?php echo display_true_date(date("Y/m/d")); ?>">
                                </div>
                            <?php } ?>
                        </div>
                        <div class="col-md-4 custom-col <?php if($journal_entry_type != ''){echo "pointer-none";}?>">
                            <div class="form-group">
                                <label>د معاملې ډول</label>
                                <select class="chosen-select form-control customSelect" name="transaction_type_convert" id="journal_transaction_type_add_convert">
                                    <option value="debit" <?php if($journal_entry_type == 'debit'){echo "selected='selected'";}?>>بردگي</option>
                                    <option value="credit" <?php if($journal_entry_type == 'credit'){echo "selected='selected'";}?>>رسیدگي</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4 custom-col">
                            <div class="form-group">
                                <label>اکاونټ/حساب</label>
                                <select class="chosen-select form-control customSelect" name="account_convert" id="journal_account_convert">
                                    <option value="">--انتخاب کړئ--</option>
                                    <?php foreach($customers as $customer):?>
                                        <option value="<?php echo $customer['uid']; ?>"><?php echo $customer['account']." (".customer_name($customer['uid']).")"; ?></option>
                                    <?php endforeach;?>
                                </select>
                            </div>
                        </div>
                    </div>


                    <div class="simple_type_row_convert">
                        <div class="row">
                            <div class="col-md-6 custom-col">
                                <div class="form-group">
                                    <label>کرنسي</label>
                                    <select class="chosen-select form-control customSelect" name="currency_convert" id="journal_currency_convert">
                                        <option value="">--انتخاب کړئ--</option>
                                        <?php foreach($currencies as $currency):?>
                                        <option value="<?php echo $currency['uid']; ?>"><?php echo $currency['name']; ?></option>
                                    <?php endforeach;?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6 custom-col">
                                <div class="form-group">
                                    <label>مبلغ</label>
                                    <input type="text" name="amount_convert" placeholder="مبلغ" class="form-control">
                                </div>
                            </div>
                        </div>
                    </div>


                    <div class="exchange_type_row_convert" style="display: none;">
                        <div class="row">
                            <div class="col-md-2 custom-col">
                                <div class="radio-inline" style="margin-top: 23px;">
                                    <label class="radio radio-dark">
                                    <input type="radio" name="calculation_type_convert" data-name="ضرب   " id="multiply_convert" value="multiply">
                                    <span></span>ضرب   </label>
                                    <label class="radio radio-dark">
                                    <input type="radio" name="calculation_type_convert" data-name="تقسیم   " id="divide_convert" value="divide" checked>
                                    <span></span>تقسیم   </label>
                                </div>
                            </div>
                            <div class="col-md-1 custom-col">
                                <div class="form-group">
                                    <label>نرخ</label>
                                    <input type="text" name="rate_convert" id="journal_rate_convert" class="form-control" placeholder="Rate">
                                </div>
                            </div>
                            <div class="col-md-9">
                                <div class="row_debit_exchange_convert">
                                    <div class="row">
                                        <div class="col-md-3 custom-col">
                                            <div class="form-group">
                                                <label>راوړل سوې کرنسي</label>
                                                <select class="chosen-select form-control customSelect" name="paid_currency_debit_convert" id="journal_paid_currency_convert">
                                                    <option value="">--انتخاب کړئ--</option>
                                                    <?php foreach($currencies as $currency):?>
                                                    <option value="<?php echo $currency['uid']; ?>"><?php echo $currency['name']; ?></option>
                                                <?php endforeach;?>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-3 custom-col">
                                            <div class="form-group">
                                                <label>راوړل سوی مبلغ</label>
                                                <input type="text" name="paid_amount_debit_convert" class="form-control" id="paid_amount_debit_convert" placeholder="Paid Amount">
                                            </div>
                                        </div>
                                        <div class="col-md-3 custom-col">
                                            <div class="form-group">
                                                <label>غوښتل سوې کرنسي</label>
                                                <select class="chosen-select form-control customSelect" name="recieved_currency_debit_convert" id="journal_recieved_currency_convert">
                                                    <option value="">--انتخاب کړئ--</option>
                                                    <?php foreach($currencies as $currency):?>
                                                    <option value="<?php echo $currency['uid']; ?>"><?php echo $currency['name']; ?></option>
                                                <?php endforeach;?>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-3 custom-col">
                                            <div class="form-group">
                                                <label>غوښتل سوی مبلغ</label>
                                                <input type="text" name="recieved_amount_debit_convert" id="recieved_amount_debit_convert" class="form-control" placeholder="غوښتل سوی مبلغ" readonly>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row_credit_exchange_convert" style="display: none;">
                                    <div class="row">
                                        <div class="col-md-3 custom-col">
                                            <div class="form-group">
                                                <label>غوښتل سوې کرنسي</label>
                                                <select class="chosen-select form-control customSelect" name="recieved_currency_credit_convert" id="journal_recieved_currency_credit_convert">
                                                    <option value="">--انتخاب کړئ--</option>
                                                    <?php foreach($currencies as $currency):?>
                                                    <option value="<?php echo $currency['uid']; ?>"><?php echo $currency['name']; ?></option>
                                                <?php endforeach;?>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-3 custom-col">
                                            <div class="form-group">
                                                <label>غوښتل سوی مبلغ</label>
                                                <input type="text" name="recieved_amount_credit_convert" id="recieved_amount_credit_convert" class="form-control" placeholder="غوښتل سوی مبلغ">
                                            </div>
                                        </div>
                                        <div class="col-md-3 custom-col">
                                            <div class="form-group">
                                                <label>راوړل سوې کرنسي</label>
                                                <select class="chosen-select form-control customSelect" name="paid_currency_credit_convert" id="journal_paid_currency_credit_convert">
                                                    <option value="">--انتخاب کړئ--</option>
                                                    <?php foreach($currencies as $currency):?>
                                                    <option value="<?php echo $currency['uid']; ?>"><?php echo $currency['name']; ?></option>
                                                <?php endforeach;?>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-3 custom-col">
                                            <div class="form-group">
                                                <label>راوړل سوی مبلغ</label>
                                                <input type="text" name="paid_amount_credit_convert" class="form-control" id="paid_amount_credit_convert" placeholder="Paid Amount" readonly>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>


                    <div class="row">
                        <div class="col-md-12 custom-col form-group">
                            <label>تفصیلات</label>
                            <textarea class="form-control" name="description_convert" id="description_convert_journal" placeholder="تفصیلات" rows="1"></textarea>
                        </div>
                    </div>


                    <div class="row">
                        <div class="col-md-12 custom-col">
                            <div class="form-group">                             
                                <input type="submit" style="width: 100%;" class="btn btn-dark" target="_blank" value="ثبت کړه" />
                            </div>
                        </div>
                    </div>


            </form>
            </div>
        </div>
    </div>
</div>
<!--end::Modal-->