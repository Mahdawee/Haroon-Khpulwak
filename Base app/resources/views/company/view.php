<?php if(isset($live_search_data) AND $live_search_data == 'yes'){ ?>
    <?php if(isset($records['from'])){ $sr_num = $records['from']; }else{ $sr_num = 1; }?>


        <?php 
        $balance = 0;
        $totalBalance = 0;
        foreach($pageData as $row){
            $balance = $row['credit'] - $row['debit'];
            $totalBalance += $balance;
        ?>
        <tr class="text-center">
            <!-- <td><?= $sr_num++; ?></td> -->
            <td><?= display_true_date($row['statement_date']); ?></td>
            <td><?= $row['description']; ?></td>
            <td class="font-manage"><?= currency_symbol($row['currency'])." ".number_format((float)$row['credit'], 2); ?></td>
            <td class="font-manage"><?= currency_symbol($row['currency'])." ".number_format((float)$row['debit'], 2); ?></td>
            <td class="font-manage"><?= currency_symbol($row['currency'])." ".number_format((float)$balance, 2); ?></td>
        </tr>
        <?php } ?>


<?php }else{?>


<div class="content d-flex flex-column flex-column-fluid" id="kt_content">
    <div class="subheader py-2 py-lg-4 subheader-solid" id="kt_subheader">
        <div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
            <!--begin::Info-->
            <div class="d-flex align-items-center flex-wrap mr-2">
                <!--begin::Page Title-->
                <h5 class="text-dark font-weight-bold mt-2 mb-2 mr-5 fw-9"><?= _lang($__language,'company_balance__breadcrums_main'); ?></h5>
                <!--end::Page Title-->
                <!--begin::Actions-->
                <div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-4 bg-gray-200"></div>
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
                        <div class="card-header flex-wrap border-0 pt-6 pb-0">
                            <div class="card-title">
                                <h1 class="card-label" style="font-weight: 900; font-size: 30px;"><?= _lang($__language,'company_balance__title'); ?> </h1>
                                <!-- <span class="text-muted pt-2 font-size-sm d-block">Javascript array as data source</span></h3> -->
                            </div>
                            
                        </div>
                        <div class="card-body">
                            <!--begin: Datatable-->
                            <div class="row">
                                <div class="col-md-12">
                                    <form action="<?php echo url('/company'); ?>">
                                        <div class="row">
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label><?= _lang($__language,'company_balance__filter_currency'); ?></label>
                                                    <select class="chosen-select form-control customSelect" name="currency">
                                                        <option value=""><?= _lang($__language,'company_balance__filter_currency_placeholder'); ?></option>
                                                        <?php foreach($currencies as $currncy):?>
                                                        <option <?php if($currency_id == $currncy['uid']){echo "selected='selected'";}?> value="<?php echo $currncy['uid']; ?>"><?php echo $currncy['name']; ?></option>
                                                    <?php endforeach;?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <?php
                                                if($calendar == 'english'){ ?>
                                                    <div class="form-group">
                                                        <label><?= _lang($__language,'company_balance__filter_from'); ?></label>
                                                        <input type="date" name="from" value="<?= $start_date; ?>" placeholder="<?= _lang($__language,'company_balance__filter_from_placeholder'); ?>" class="form-control">
                                                    </div>
                                                <?php } else{?>
                                                    <div class="form-group">
                                                        <label><?= _lang($__language,'company_balance__filter_from'); ?></label>
                                                        <input type="text" name="from" value="<?= $start_date; ?>" placeholder="<?= _lang($__language,'company_balance__filter_from_placeholder'); ?>" class="form-control persian-date">
                                                    </div>
                                                <?php } ?>
                                            </div>
                                            <div class="col-md-3">
                                                <?php
                                                if($calendar == 'english'){ ?>
                                                    <div class="form-group">
                                                        <label><?= _lang($__language,'company_balance__filter_to'); ?></label>
                                                        <input type="date" name="to" value="<?= $end_date; ?>" placeholder="<?= _lang($__language,'company_balance__filter_to_placeholder'); ?>" class="form-control">
                                                    </div>
                                                <?php } else{?>
                                                    <div class="form-group">
                                                        <label><?= _lang($__language,'company_balance__filter_to'); ?></label>
                                                        <input type="text" name="to" value="<?= $end_date; ?>" placeholder="<?= _lang($__language,'company_balance__filter_to_placeholder'); ?>" class="form-control persian-date">
                                                    </div>
                                                <?php } ?>
                                            </div>
                                            <div class="col-md-3" style="margin-top: 23px;">
                                                <div class="form-group">                             
                                                    <input type="submit" class="btn btn-info filter_btn" value="<?= _lang($__language,'company_balance__filter_search_button'); ?>" />
                                                </div>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                            <div class="table-responsive hide-table-info">
                                <div class="custom-search-input" style="width: 40%; position: relative; top: 40px; z-index: 1;">
                                    <input type="text" placeholder="Search" name="_hp_live_search" value="<?= $_search; ?>" class="form-control" data-params="currency, from, to" data-action="<?= url('/company'); ?>">
                                </div>
                                <table class="table table-bordered table-checkable custom-datatable-long">
                                    <thead>
                                        <tr class="text-center">
                                            <th><?= _lang($__language,'company_balance__thead_date'); ?></th>
                                            <th><?= _lang($__language,'company_balance__thead_details'); ?></th>
                                            <th><?= _lang($__language,'company_balance__thead_credit'); ?></th>
                                            <th><?= _lang($__language,'company_balance__thead_debit'); ?></th>
                                            <th><?= _lang($__language,'company_balance__thead_balance'); ?></th>
                                        </tr>
                                    </thead>
                                    <tbody id="page-records-body">
                                        <?php if(isset($records['from'])){ $sr_num = $records['from']; }else{ $sr_num = 1; }?>
                                        <?php 
                                        $balance = 0;
                                        $totalBalance = 0;
                                        foreach($pageData as $row){
                                            $balance = $row['credit'] - $row['debit'];
                                            $totalBalance += $balance;
                                        ?>
                                        <tr class="text-center">
                                            <td><?= display_true_date($row['statement_date']); ?></td>
                                            <td><?= $row['description']; ?></td>
                                            <td class="font-manage"><?= currency_symbol($row['currency'])." ".number_format((float)$row['credit'], 2); ?></td>
                                            <td class="font-manage"><?= currency_symbol($row['currency'])." ".number_format((float)$row['debit'], 2); ?></td>
                                            <td class="font-manage"><?= currency_symbol($row['currency'])." ".number_format((float)$balance, 2); ?></td>
                                        </tr>
                                        <?php } ?>
                                    </tbody>
                                </table>
                            </div>
                            <!--end: Datatable-->
                            <div class="pagination-wrap hide-table-info">
                                <div class="row">
                                    <div class="col-md-6" id="pagination-stats">
                                        <span class="records-stats">Showing <?= (float)$records['from']; ?> - <?= (float)$records['to']; ?> of <?= $records['total']; ?></span>
                                    </div>
                                    <div class="col-md-6 text-right" id="pagination-pages">
                                        <?= $pagination; ?>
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

<?php } ?>