<form>
    <div class="row clearfix">
        <div class="col-md-10">
            <div class="row clearfix">
                <div class="col-md-3">
                    <label>Type</label>
                    <select class="form-control show-tick" data-live-search="true" name="type">
                        <option value="">--Select Type--</option>
                        <option <?php if($type == 'sp_cash_exchange'){echo "selected='selected'";}?> value="sp_cash_exchange">Cash</option>
                        <option <?php if($type == 'sp_account_exchange'){echo "selected='selected'";}?> value="sp_account_exchange">Account</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <div class="form-group">
                        <label>Account</label>
                        <select class="form-control show-tick" data-live-search="true" name="account">
                            <option value="">--Select Account--</option>
                            <?php foreach($customers as $customer):?>
                            <option value="<?php echo $customer['uid']; ?>" <?php if($account == $customer['uid']){ echo 'selected="selected"'; } ?>><?php echo $customer['account']." (".customer_name($customer['uid']).")"; ?></option>
                        <?php endforeach;?>
                        </select>
                    </div>
                </div>
                <div class="col-md-3">
                    <?php
                    if($calendar == 'english'){ ?>
                        <div class="form-group">
                            <label>From Date</label>
                            <input type="date" name="from" value="<?= $start_date; ?>" placeholder="Date" class="form-control">
                        </div>
                    <?php } else{?>
                        <div class="form-group">
                            <label>From Date</label>
                            <input type="text" name="from" value="<?= $start_date; ?>" placeholder="Date" class="form-control persian-date">
                        </div>
                    <?php } ?>
                </div>
                <div class="col-md-3">
                    <?php
                    if($calendar == 'english'){ ?>
                        <div class="form-group">
                            <label>To Date</label>
                            <input type="date" name="to" value="<?= $end_date; ?>" placeholder="Date" class="form-control">
                        </div>
                    <?php } else{?>
                        <div class="form-group">
                            <label>To Date</label>
                            <input type="text" name="to" value="<?= $end_date; ?>" placeholder="Date" class="form-control persian-date">
                        </div>
                    <?php } ?>
                </div>
            </div>
        </div>
        <div class="col-md-2">
            <div class="form-group">                             
                <input type="submit" class="btn btn-info filter_btn" value="Search" />
            </div>
        </div>
    </div>
</form>
<div class="row clearfix">
    <div class="col-lg-6">
        <div class="card">
            <div class="header">
                <h2><strong>Purchase</strong> List </h2>
                <?php if(user_access('sale_purchase_add') == true){?>
                <ul class="header-dropdown">
                    <li class="remove">
                        <a href="<?php echo url('/sale_purchase/add/').'/'.'purchase';?>" class="btn btn-primary add_btn">Add New</a>
                    </li>
                </ul>
                <?php } ?>
            </div>
            <div class="body">
                <div class="table-responsive">
                    <table class="table table-bordered table-striped table-hover">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Date</th>
                                <th>Purchase</th>
                                <th>Rate</th>
                                <th>Sale</th>
                                <th>Description</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                        	<?php $sr_num = 1; foreach($purchases as $purchase):?>
                            <tr>
                                <td><?= $sr_num++;?></td>
                                <td><?= display_true_date($purchase['created_at']);?></td>
                                <td class="font-manage"><?= currency_symbol($purchase['sp_purchase_currency'])." ".number_format((float)$purchase['sp_purchase_amount'], 2);?></td>
                                <td class="font-manage"><?= $purchase['sp_rate'];?></td>
                                <td class="font-manage"><?= currency_symbol($purchase['sp_sale_currency'])." ".number_format((float)$purchase['sp_sale_amount'], 2);?></td>
                                <td><?= $purchase['description'];?></td>
                                <td>
                                    <?php if(user_access('sale_purchase_edit') == true){?>
                                     <a href="<?php echo url('/sale_purchase/edit').'/'.$purchase['uid']; ?>" class="btn btn-info btn-icon"><i class="zmdi zmdi-edit"></i></a>
                                     <?php } ?>
                                     <?php if(user_access('sale_purchase_delete') == true){?>
                                    <a href="<?php echo url('/sale_purchase/delete').'/'.$purchase['uid']; ?>" class="btn btn-danger btn-icon delete_btn_elm"><i class="zmdi zmdi-delete"></i></a>
                                    <?php } ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card">
            <div class="header">
                <h2><strong>Sale</strong> List </h2>
                <?php if(user_access('sale_purchase_add') == true){?>
                <ul class="header-dropdown">
                    <li class="remove">
                        <a href="<?php echo url('/sale_purchase/add/').'/'.'sale';?>" class="btn btn-primary add_btn">Add New</a>
                    </li>
                </ul>
                <?php } ?>
            </div>
            <div class="body">
                <div class="table-responsive">
                    <table class="table table-bordered table-striped table-hover">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Date</th>
                                <th>Purchase</th>
                                <th>Rate</th>
                                <th>Sale</th>
                                <th>Description</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $sr_num = 1; foreach($sales as $sale):?>
                            <tr>
                                <td><?= $sr_num++;?></td>
                                <td><?= display_true_date($sale['created_at']);?></td>
                                <td><?= currency_symbol($sale['sp_purchase_currency'])." ".number_format((float)$sale['sp_purchase_amount'], 2);?></td>
                                <td><?= $sale['sp_rate'];?></td>
                                <td><?= currency_symbol($sale['sp_sale_currency'])." ".number_format((float)$sale['sp_sale_amount'], 2);?></td>
                                <td><?= $sale['description'];?></td>
                                <td>
                                    <?php if(user_access('sale_purchase_edit') == true){?>
                                    <a href="<?php echo url('/sale_purchase/edit').'/'.$sale['uid']; ?>" class="btn btn-info btn-icon"><i class="zmdi zmdi-edit"></i></a>
                                    <?php } ?>
                                    <?php if(user_access('sale_purchase_delete') == true){?>
                                    <a href="<?php echo url('/sale_purchase/delete').'/'.$sale['uid']; ?>" class="btn btn-danger btn-icon delete_btn_elm"><i class="zmdi zmdi-delete"></i></a>
                                    <?php } ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>



