<div class="row clearfix">
    <div class="col-lg-12 col-md-12 col-sm-12">
        <div class="card">
            <div class="body" style="padding-bottom: 0px;">
                <form id="journal-debit-form">
                    <?php echo csrf_field(); ?>
                    <div class="row clearfix">
                        <div class="col-md-6 text-center">
                            <div class="user_cus_radio">
                                <div class="radio user_radio entry_type_radio">
                                    <input type="radio" name="entry_type" id="single" value="single" checked>
                                    <label for="single">یوه انټري</label>
                                </div>
                                <div class="radio user_radio entry_type_radio">
                                    <input type="radio" name="entry_type" id="multiple" value="multiple">
                                    <label for="multiple">ډیري انټریانی</label>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 text-center">
                            <div class="user_cus_radio">
                                <div class="radio user_radio" style="margin-top: 0px;">
                                    <input type="radio" name="journal_type" id="simple" value="simple" checked>
                                    <label for="simple">ساده</label>
                                </div>
                                <div class="radio user_radio" style="margin-top: 0px;">
                                    <input type="radio" name="journal_type" id="exchange" value="exchange">
                                    <label for="exchange">تبادله</label>
                                </div>
                            </div>
                        </div>
                    </div>
                    <hr class="entry_type_hr">
                    <div class="row clearfix" style="border-bottom: 1px solid lightgray; margin-bottom: 5px;">
                        <div class="col-md-6"><h6 style="width: 60%; color: red; float: left;">راوړل سوي کرنسي بیلانس:: </h6><span id="journal_from_span" style="font-weight: 600; position: relative; bottom: 4px; font-size: 16px;"></span></div>
                        <div class="col-md-6"><h6 style="width: 50%;  color: red; float: left;">غوښتل سوي کرنسي بیلانس: </h6><span id="journal_to_span" style="font-weight: 600; position: relative; bottom: 4px; font-size: 16px;"></span></div>
                    </div>
                    <div class="row clearfix">
                        <div class="col-md-4 custom-col">
                            <?php
                            if($calendar == 'english'){ ?>
                                <div class="form-group">
                                    <label>تاریخ</label>
                                    <input type="date" name="journal_date" value="<?php echo date("Y-m-d"); ?>" placeholder="تاریخ" class="form-control">
                                </div>
                            <?php } else{?>
                                <div class="form-group">
                                    <label>تاریخ</label>
                                    <input type="text" name="journal_date" value="<?php echo display_true_date(date("Y/m/d")); ?>" placeholder="تاریخ" class="form-control persian-date">
                                </div>
                            <?php } ?>
                        </div>
                        <div class="col-md-4 custom-col <?php if($journal_entry_type != ''){echo "pointer-none";}?>">
                            <div class="form-group">
                                <label>د معاملې ډول</label>
                                <select class="form-control show-tick" data-live-search="true" name="transaction_type" id="journal_transaction_type_add">
                                    <option value="debit" <?php if($journal_entry_type == 'debit'){echo "selected='selected'";}?>>بردگي</option>
                                    <option value="credit" <?php if($journal_entry_type == 'credit'){echo "selected='selected'";}?>>رسیدگي</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4 custom-col">
                            <div class="form-group">
                                <label>اکاونټ/حساب</label>
                                <select class="form-control show-tick" data-live-search="true" name="account" id="journal_account">
                                    <option value="">--انتخاب کړئ--</option>
                                    <?php foreach($customers as $customer):?>
                                    <option value="<?php echo $customer['uid']; ?>"><?php echo $customer['account']." (".customer_name($customer['uid']).")"; ?></option>
                                <?php endforeach;?>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="simple_type_row">
                        <div class="row clearfix">
                            <div class="col-md-6 custom-col">
                                <div class="form-group">
                                    <label>کرنسي</label>
                                    <select class="form-control show-tick" data-live-search="true" name="currency" id="journal_currency">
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
                        <div class="row clearfix">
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
                                    <div class="row clearfix">
                                        <div class="col-md-3 custom-col">
                                            <div class="form-group">
                                                <label>راوړل سوې کرنسي</label>
                                                <select class="form-control show-tick" data-live-search="true" name="paid_currency_debit" id="journal_paid_currency">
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
                                                <select class="form-control show-tick" data-live-search="true" name="recieved_currency_debit" id="journal_recieved_currency">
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
                                    <div class="row clearfix">
                                        <div class="col-md-3 custom-col">
                                            <div class="form-group">
                                                <label>غوښتل سوې کرنسي</label>
                                                <select class="form-control show-tick" data-live-search="true" name="recieved_currency_credit" id="journal_recieved_currency_credit">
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
                                                <select class="form-control show-tick" data-live-search="true" name="paid_currency_credit" id="journal_paid_currency_credit">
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
                    <div class="row clearfix">
                        <div class="col-md-12 custom-col form-group">
                            <label>تفصیلات</label>
                            <textarea class="form-control" name="description" placeholder="تفصیلات" rows="3"></textarea>
                        </div>
                    </div>
                    <div class="row clearfix">
                        <div class="col-md-12 custom-col">
                            <div class="form-group">                             
                                <input type="submit" class="btn btn-info" style="width: 100%;" target="_blank" value="Add to List" />
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="row clearfix">
    <div class="col-lg-12 col-md-12 col-sm-12">
        <div class="card">
            <div class="body" style="padding-top: 0px;">
                <form id="jouranl-multiple-form" action="<?php echo url('/journal/save-multiple');?>">
                    <?php echo csrf_field(); ?>
                    <div class="table-responsive">
                        <table class="table table-bordered" id="journal-table-entries">
                            <thead>
                                <tr>
                                    <th style="font-size: 13px !important;">Sr #</th>
                                    <th style="font-size: 13px !important;">Type</th>
                                    <th style="font-size: 13px !important;">Account</th>
                                    <th style="font-size: 13px !important;">Currency</th>
                                    <th style="font-size: 13px !important;">Amount</th>
                                    <th style="font-size: 13px !important;">Paid Currency</th>
                                    <th style="font-size: 13px !important;">Paid Amount</th>
                                    <th style="font-size: 13px !important;">Rec Currency</th>
                                    <th style="font-size: 13px !important;">Rec Amount</th>
                                    <th style="font-size: 13px !important;">Description</th>
                                    <th style="font-size: 13px !important;">Action</th>
                                </tr>
                            </thead>
                            <tbody id="journal-entries-tbody">
                                
                            </tbody>
                        </table>
                    </div>
                    <div class="row clearfix">
                        <div class="col-md-12 custom-col">
                            <div class="form-group">                             
                                <input type="submit" class="btn btn-info" style="width: 100%;" target="_blank" value="Save" />
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>