<div class="row clearfix">
    <div class="col-lg-12 col-md-12 col-sm-12">
        <div class="card">
            <div class="body">
                <form id="sp-form" action="<?php echo url('/sale_purchase/update/').'/'.$record['uid']; ?>">
                    <?php echo csrf_field(); ?>
                    <input type="hidden" name="sp_type" value="<?= $record['sp_type']; ?>">
                    <div class="row clearfix">
                        <div class="col-md-12 text-center">
                            <div class="user_cus_radio">
                                <div class="radio user_radio" style="margin-top: 0px;">
                                    <input type="radio" name="sp_transaction_type" id="sp_cash_exchange" value="sp_cash_exchange" <?php if($record['sp_transaction_type'] == 'sp_cash_exchange'){echo "checked";}?>>
                                    <label for="sp_cash_exchange">Cash</label>
                                </div>
                                <div class="radio user_radio" style="margin-top: 0px;">
                                    <input type="radio" name="sp_transaction_type" id="sp_account_exchange" value="sp_account_exchange" <?php if($record['sp_transaction_type'] == 'sp_account_exchange'){echo "checked";}?>>
                                    <label for="sp_account_exchange">Account</label>
                                </div>
                            </div>
                        </div>
                    </div>
                    <hr>
                    <div class="row clearfix">
                        <div class="col-md-3 custom-col text-center">
                            <div class="user_cus_radio" style="width: 100%;">
                                <div class="radio user_radio">
                                    <input type="radio" name="sp_formula" id="sp_multiply_exchange" value="sp_multiply_exchange" <?php if($record['sp_formula'] == 'sp_multiply_exchange'){echo "checked";}?>>
                                    <label for="sp_multiply_exchange">Multiply</label>
                                </div>
                                <div class="radio user_radio">
                                    <input type="radio" name="sp_formula" id="sp_divide_exchange" value="sp_divide_exchange" <?php if($record['sp_formula'] == 'sp_divide_exchange'){echo "checked";}?>>
                                    <label for="sp_divide_exchange">Divide</label>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-2 custom-col">
                            <div class="form-group">
                                <label>Rate</label>
                                <input type="text" name="sp_rate" placeholder="Rate" class="form-control sp_rate" value="<?= $record['sp_rate']; ?>">
                            </div>
                        </div>
                        <div class="col-md-7">
                            <div class="row clearfix">
                                <div class="col-md-3 custom-col">
                                    <div class="form-group">
                                        <label>Purchase Currency</label>
                                        <select class="form-control show-tick" data-live-search="true" name="sp_purchase_currency">
                                            <option value="">--Select Currency--</option>
                                            <?php foreach($currencies as $currency):?>
                                            <option <?php if($record['sp_purchase_currency'] == $currency['uid']){echo "selected='selected'";}?> value="<?php echo $currency['uid']; ?>"><?php echo $currency['name']; ?></option>
                                        <?php endforeach;?>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-3 custom-col">
                                    <div class="form-group">
                                        <label>Sale Currency</label>
                                        <select class="form-control show-tick" data-live-search="true" name="sp_sale_currency">
                                            <option value="">--Select Currency--</option>
                                            <?php foreach($currencies as $currency):?>
                                            <option <?php if($record['sp_sale_currency'] == $currency['uid']){echo "selected='selected'";}?> value="<?php echo $currency['uid']; ?>"><?php echo $currency['name']; ?></option>
                                        <?php endforeach;?>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-3 custom-col">
                                    <div class="form-group">
                                        <label>Purchase Amount</label>
                                        <input type="text" name="sp_purchase_amount" placeholder="Purchase Amount" class="form-control sp_purchase_amount" value="<?= $record['sp_purchase_amount']; ?>">
                                    </div>
                                </div>
                                <div class="col-md-3 custom-col">
                                    <div class="form-group">
                                        <label>Sale Amount</label>
                                        <input type="text" name="sp_sale_amount" placeholder="Sale Amount" class="form-control sp_sale_amount" value="<?= $record['sp_sale_amount']; ?>" readonly>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- <div class="row clearfix">
                        <div class="col-md-3">
                            <div class="form-group">
                                <label>Purchase Currency</label>
                                <select class="form-control show-tick" data-live-search="true" name="sp_purchase_currency">
                                    <option value="">--Select Currency--</option>
                                    <?php foreach($currencies as $currency):?>
                                    <option <?php if($record['sp_purchase_currency'] == $currency['uid']){echo "selected='selected'";}?> value="<?php echo $currency['uid']; ?>"><?php echo $currency['name']; ?></option>
                                <?php endforeach;?>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label>Sale Currency</label>
                                <select class="form-control show-tick" data-live-search="true" name="sp_sale_currency">
                                    <option value="">--Select Currency--</option>
                                    <?php foreach($currencies as $currency):?>
                                    <option <?php if($record['sp_sale_currency'] == $currency['uid']){echo "selected='selected'";}?> value="<?php echo $currency['uid']; ?>"><?php echo $currency['name']; ?></option>
                                <?php endforeach;?>
                                </select>
                            </div>
                        </div>
                    </div> -->
                    <!-- <div class="row clearfix">
                        <div class="col-md-3">
                            <div class="form-group">
                                <label>Purchase Amount</label>
                                <input type="text" name="sp_purchase_amount" placeholder="Purchase Amount" class="form-control sp_purchase_amount" value="<?= $record['sp_purchase_amount']; ?>">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label>Sale Amount</label>
                                <input type="text" name="sp_sale_amount" placeholder="Sale Amount" class="form-control sp_sale_amount" value="<?= $record['sp_sale_amount']; ?>" readonly>
                            </div>
                        </div>
                    </div> -->
                    <div class="sp_account_row" style="<?php if($record['sp_transaction_type'] == 'sp_cash_exchange'){echo "display: none";}else{echo "display: block";}?>">
                        <div class="row clearfix">
                            <div class="col-md-6 custom-col">
                                <div class="form-group">
                                    <label>Purchase Account</label>
                                    <select class="form-control show-tick" data-live-search="true" name="sp_purchase_account">
                                        <option value="">--Select Account--</option>
                                        <?php foreach($customers as $customer):?>
                                        <option <?php if($record['sp_purchase_account'] == $customer['uid']){echo "selected='selected'";}?> value="<?php echo $customer['uid']; ?>"><?php echo $customer['account']." (".customer_name($customer['uid']).")"; ?></option>
                                    <?php endforeach;?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6 custom-col">
                                <div class="form-group">
                                    <label>Sale Account</label>
                                    <select class="form-control show-tick" data-live-search="true" name="sp_sale_account">
                                        <option value="">--Select Account--</option>
                                        <?php foreach($customers as $customer):?>
                                        <option <?php if($record['sp_sale_account'] == $customer['uid']){echo "selected='selected'";}?> value="<?php echo $customer['uid']; ?>"><?php echo $customer['account']." (".customer_name($customer['uid']).")"; ?></option>
                                    <?php endforeach;?>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row clearfix">
                        <div class="col-md-12 custom-col">
                            <label>Description</label>
                            <textarea class="form-control" name="description" placeholder="Description" rows="3"><?= $record['description']; ?></textarea>
                        </div>
                    </div>
                    <div class="row clearfix">
                        <div class="col-md-12">
                            <div class="form-group">                             
                                <input type="submit" class="btn btn-info" value="Submit" />
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>