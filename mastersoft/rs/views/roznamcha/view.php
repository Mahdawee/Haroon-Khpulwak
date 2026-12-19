<style type="text/css">
    table.dataTable thead .sorting:before, table.dataTable thead .sorting_asc:before, table.dataTable thead .sorting_desc:before, table.dataTable thead .sorting_asc_disabled:before, table.dataTable thead .sorting_desc_disabled:before{display: none;}
    table.dataTable thead .sorting:after, table.dataTable thead .sorting_asc:after, table.dataTable thead .sorting_desc:after, table.dataTable thead .sorting_asc_disabled:after, table.dataTable thead .sorting_desc_disabled:after{display: none;}
    table.table-bordered.dataTable th, table.table-bordered.dataTable td{font-size: 13px !important; font-weight: 900; padding: 4px;}
    table.dataTable thead>tr>th.sorting_asc, table.dataTable thead>tr>th.sorting_desc, table.dataTable thead>tr>th.sorting, table.dataTable thead>tr>td.sorting_asc, table.dataTable thead>tr>td.sorting_desc, table.dataTable thead>tr>td.sorting{padding-right: 0px !important;}
    .btn.btn-icon, .navbar .navbar-nav>a.btn.btn-icon {
        height: 1.375rem;
        min-width: 1.375rem;
        width: 1.375rem;
        padding: 0;
        font-size: .9375rem;
        overflow: hidden;
        position: relative;
        line-height: 1.375rem;
    }
</style>
<!-- Exportable Table -->

<div class="row">
    <div class="col-md-8">
        <form>
            <div class="row clearfix">
                <div class="col-md-5">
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
                <div class="col-md-5">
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
                <input type="hidden" name="roznamcha_currency" value="<?php echo $currency; ?>">
                <div class="col-md-2">
                    <div class="form-group">                             
                        <input type="submit" class="btn btn-info filter_btn" value="پیدا کړه" />
                    </div>
                </div>
            </div>
        </form>
    </div>
    <div class="col-md-4">
        <form>
            <input type="hidden" name="from" value="<?php echo $start_date; ?>">
            <input type="hidden" name="to" value="<?php echo $end_date; ?>">
            <div class="form-group">
                <label>کرنسي</label>
                <select class="form-control show-tick" data-live-search="true" name="roznamcha_currency" onchange="this.form.submit()">
                    <?php foreach($currencies as $currncy):?>
                    <option <?php if($currency == $currncy['uid']){echo "selected='selected'";}?> value="<?php echo $currncy['uid']; ?>"><?php echo $currncy['name']; ?></option>
                <?php endforeach;?>
                </select>
            </div>
        </form>
    </div>
</div>

<div class="row clearfix">
    <div class="col-lg-12">
        <div class="card">
            <div class="header">
                <h2><strong>د شرکت</strong> روزنامچه </h2>
            </div>
            <div class="body">
                <div class="table-responsive">
                    <table class="table table-bordered table-striped table-hover dataTable js-exportable" style="width: 100%;">
                        <thead>
                            <tr>
                                <!-- <th width="5%">ID</th> -->
                                <th width="10%">تاریخ</th>
                                <th width="30%">تفصیلات</th>
                                <th width="20%">اکاونټ</th>
                                <th width="10%">رسیدگي</th>
                                <th width="10%">بردگي</th>
                                <!-- <th width="25%">Balance</th> -->
                            </tr>
                        </thead>
                        <tbody>
                        	<?php $sr_num = 1;
                            $balance = 0;
                            $totalBalance = 0;
                            foreach($entries as $row){
                                if($currency == $row['currency_id']){
                                $balance = $row['credit'] - $row['debit'];
                                $totalBalance += $balance;
                            ?>
                            <tr>
                                <!-- <td><?= $sr_num++; ?></td> -->
                                <td><?php if($row['date'] == ''){echo "";}else{echo display_true_date(date("Y-m-d", strtotime($row['date'])));}; ?></td>
                                <td>
                                    <?php
                                        if(isset($row['commission']))
                                        {
                                            echo "Com = ".$row['description'];
                                        }
                                        else
                                        {
                                            echo $row['description'];
                                        }
                                    ?>
                                </td>
                                <td><?= $row['account']." (".$row['name'].")"; ?></td>
                                <td style="font-weight: 900; font-size: 15px;"><?= $row['currency']." ".number_format((float)$row['credit'], 2, '.', ''); ?></td>
                                <td style="font-weight: 900; font-size: 15px;"><?= $row['currency']." ".number_format((float)$row['debit'], 2, '.', ''); ?></td>
                                <!-- <td class="font-bold"><?= $row['currency']." ".number_format((float)$totalBalance, 2, '.', ''); ?></td> -->
                            </tr>
                            <?php }} ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>



