<style type="text/css">
    .dataTables_info{display: block !important;}
    .dataTables_paginate{display: block !important;}
    .dataTables_filter{display: block !important;}
    .pagination li a{color: #fff;}
    .pagination li{width: 100%; font-size: 15px; margin: 0px; text-align: center; background: #fff; color: #fff; padding: 0px;}
    .pagination{float: right;}
    .pagination li.active{background: #f2f0f0; color: #888888;}
</style>
<div class="row clearfix">
    <div class="col-lg-12">
        <div class="card">
            <div class="header">
                <h2><strong>د کمېشنونو</strong> لیست </h2>
            </div>
            <div class="body">

                <form>
                    <div class="card" style="margin-bottom: 10px;">
                        <div class="body" style="padding: 15px 20px 4px 20px;">
                            <div class="row">
                                <div class="col-md-10">
                                    <div class="row">
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label>Currency</label>
                                                <select class="form-control show-tick" data-live-search="true" name="currency">
                                                    <option value="">--Select--</option>
                                                    <?php foreach($currencies as $currncy):?>
                                                    <option <?php if($currency_id == $currncy['uid']){echo "selected='selected'";}?> value="<?php echo $currncy['uid']; ?>"><?php echo $currncy['name']; ?></option>
                                                <?php endforeach;?>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label>Partner</label>
                                                <select class="form-control show-tick" data-live-search="true" name="partner">
                                                    <option value="">--Select--</option>
                                                    <?php foreach($partners as $partner):?>
                                                    <option <?php if($partner_id == $partner['uid']){echo "selected='selected'";}?> value="<?php echo $partner['uid']; ?>"><?php echo $partner['name']; ?></option>
                                                <?php endforeach;?>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <?php
                                            if($calendar == 'english'){ ?>
                                                <div class="form-group">
                                                    <label>له تاریخ څخه</label>
                                                    <input type="date" name="from" value="<?= $start_date; ?>" placeholder="تاریخ" class="form-control">
                                                </div>
                                            <?php } else{?>
                                                <div class="form-group">
                                                    <label>له تاریخ څخه</label>
                                                    <input type="text" name="from" value="<?= $start_date; ?>" placeholder="تاریخ" class="form-control persian-date">
                                                </div>
                                            <?php } ?>
                                        </div>
                                        <div class="col-md-3">
                                            <?php
                                            if($calendar == 'english'){ ?>
                                                <div class="form-group">
                                                    <label>تر تاریخ پوري</label>
                                                    <input type="date" name="to" value="<?= $end_date; ?>" placeholder="تاریخ" class="form-control">
                                                </div>
                                            <?php } else{?>
                                                <div class="form-group">
                                                    <label>تر تاریخ پوري</label>
                                                    <input type="text" name="to" value="<?= $end_date; ?>" placeholder="تاریخ" class="form-control persian-date">
                                                </div>
                                            <?php } ?>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="form-group">                             
                                                <input type="submit" class="btn btn-info filter_btn" value="پیدا کړه" />
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>

                <div class="table-responsive">
                    <table class="table table-bordered table-striped table-hover dataTable custome-id-order" style="width: 100%;">
                        <thead>
                            <tr>
                                <th width="15%">تاریخ</th>
                                <th width="25%">تفصیلات</th>
                                <th width="25%">اکاونټ/حساب</th>
                                <th width="15%">کمېشن</th>
                                <th width="15%">شریک</th>
                            </tr>
                        </thead>
                        <tbody>
                        	<?php $sr_num = 1;
                                $total_amount=0;
                            foreach($commissions['entries'] as $row){
                                    $total_amount += $row['amount'];
                            ?>
                            <tr>
                                <td><?php if($row['date'] == ''){echo "";}else{echo display_true_date(date("Y-m-d", strtotime($row['date'])));}; ?></td>
                                <td><?= $row['description']; ?></td>
                                <td><?= customer_account($row['account'])."(".customer_name($row['account']).")"; ?></td>
                                <td><?= currency_symbol($row['currency'])." ".$row['amount']; ?></td>
                                <td><?= partner_name($row['partner']); ?></td>
                            </tr>
                            <?php } ?>
                            <tr>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td class="font-manage"><?php echo $total_amount; ?></td>
                                <td></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>



