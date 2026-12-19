<style type="text/css">

    .header-fixed.subheader-fixed.subheader-enabled .wrapper {
        padding-top: 50px;
    }
    .card.card-custom > .card-body {
        padding: 0.5rem 1rem !important;
    }
    th{padding-top: 0.6rem !important; padding-bottom: 0.6rem !important;}
    td{padding-top: 0.4rem !important; padding-bottom: 0.4rem !important;}
</style>

<!-- begin::Content--> 
<div class="content d-flex flex-column flex-column-fluid" id="kt_content">
    <!--begin::Entry-->
    <div class="d-flex flex-column-fluid">
        <!--begin::Container-->
        <div class="container-fluid">
            <!--begin::Dashboard-->
            <div class="row">
                <div class="col-md-12">
                    <div class="card-body bg-white mb-6 mt-3">
                        <form action="<?php echo url('/reports/mashkkok');?>">
                            <div class="row clearfix">

                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label><?= _lang($__language,'mashkok_report__filters_branch'); ?></label>
                                        <select class="chosen-select form-control customSelect" data-live-search="true" name="branch">
                                            <option value=""><?= _lang($__language,'mashkok_report__filters_branch'); ?></option>
                                            <?php foreach($branches as $row):?>
                                            <option <?php if($branch == $row['uid']){echo "selected='selected'";}?> value="<?php echo $row['uid']; ?>"><?php echo $row['name']; ?></option>
                                        <?php endforeach;?>
                                        </select>
                                    </div>
                                </div>

                                <div class="col-md-3">
                                    <?php
                                    if($calendar == 'english'){ ?>
                                        <div class="form-group">
                                            <label><?= _lang($__language,'mashkok_report__filters_from'); ?></label>
                                            <input type="date" name="from" value="<?= $from; ?>" placeholder="<?= _lang($__language,'mashkok_report__filters_from'); ?>" class="form-control">
                                        </div>
                                    <?php } else{?>
                                        <div class="form-group">
                                            <label><?= _lang($__language,'mashkok_report__filters_from'); ?></label>
                                            <input type="text" name="from" value="<?= $from; ?>" placeholder="<?= _lang($__language,'mashkok_report__filters_from'); ?>" class="form-control persian-date">
                                        </div>
                                    <?php } ?>
                                </div>
                                <div class="col-md-3">
                                    <?php
                                    if($calendar == 'english'){ ?>
                                        <div class="form-group">
                                            <label><?= _lang($__language,'mashkok_report__filters_to'); ?></label>
                                            <input type="date" name="to" value="<?= $to; ?>" placeholder="<?= _lang($__language,'mashkok_report__filters_to'); ?>" class="form-control">
                                        </div>
                                    <?php } else{?>
                                        <div class="form-group">
                                            <label><?= _lang($__language,'mashkok_report__filters_to'); ?></label>
                                            <input type="text" name="to" value="<?= $to; ?>" placeholder="<?= _lang($__language,'mashkok_report__filters_to'); ?>" class="form-control persian-date">
                                        </div>
                                    <?php } ?>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">                             
                                        <input type="submit" style="margin-top: 22px;" class="btn btn-success btn-shadow font-weight-bold filter_btn" value="<?= _lang($__language,'mashkok_report__filters_search'); ?>" />
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <!--begin::Row-->
            <div class="row">
                <div class="col-md-12">
                    <div class="card card-custom">
                        <div class="card-body">

                            <h1 class="text-center"><?= _lang($__language,'mashkok_report__title'); ?></h1>

                            <div class="table-responsive" style="margin-top: 10px;">
                                <table class="table table-bordered table-head-custom table-checkable custom-datatable-long">
                                    <thead>
                                        <tr class="text-center">
                                            <th class="bg-warning"><?= _lang($__language,'mashkok_report__listing_thead_sr'); ?></th>
                                            <th class="bg-warning"><?= _lang($__language,'mashkok_report__listing_thead_date'); ?></th>
                                            <th class="no-sorting bg-warning"><?= _lang($__language,'mashkok_report__listing_thead_module_name'); ?></th>
                                            <th class="no-sorting bg-warning"><?= _lang($__language,'mashkok_report__listing_thead_details'); ?></th>
                                            <th class="no-sorting bg-warning"><?= _lang($__language,'mashkok_report__listing_thead_customer'); ?></th>
                                            <th class="no-sorting bg-warning"><?= _lang($__language,'mashkok_report__listing_thead_debit'); ?></th>
                                            <th class="no-sorting bg-warning"><?= _lang($__language,'mashkok_report__listing_thead_credit'); ?></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                            <?php 
                                                $sr_num = 1;
                                                $module_name_show = null;
                                                foreach($pageData as $row){
                                                    if($row['module_name'] == 'Journal'){ $module_name_show = 'journal'; }
                                                    if($row['module_name'] == 'Exchange'){ $module_name_show = 'exchange'; }
                                                    if($row['module_name'] == 'Transaction'){ $module_name_show = 'transaction'; }
                                                    if($row['module_name'] == 'Sent Hawala'){ $module_name_show = 'sent_hawala'; }
                                                    if($row['module_name'] == 'Rec Hawala'){ $module_name_show = 'recieved_hawala'; }
                                                    if($row['module_name'] == 'Expenses'){ $module_name_show = 'expenses'; }
                                                    if($row['module_name'] == 'Sales'){ $module_name_show = 'sales'; }
                                                    if($row['module_name'] == 'Purchases'){ $module_name_show = 'purchases'; }
                                                    if($row['module_name'] == 'Cheque'){ $module_name_show = 'cheques'; }

                                                    $module_name_to_show = _lang($__language,'mashkok_report___module_name_'.$module_name_show);
                                                ?>
                                            <tr class="text-center">
                                                <td><?= $sr_num++; ?></td>
                                                <td>
                                                    <?php echo display_true_date($row['sorting_date_time']); ?>
                                                    <br>
                                                    <span class="badge badge-warning" style="padding: 0.3em 0.3em; color: #fff; font-size: 10px;">
                                                        <?php echo date("h:i:s a",strtotime($row['sorting_date_time'])); ?>
                                                    </span> 
                                                </td>

                                                <td><?= $module_name_to_show; ?></td>
                                                <td><?= $row['description']; ?></td>
                                                <td><?= $row['customer_name']; ?></td>
                                                <td><?= amount_number_format($row['debit']); ?></td>
                                                <td><?= amount_number_format($row['credit']); ?></td>
                                            </tr>
                                        <?php } ?>
                                    </tbody>
                                </table>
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
<!--end::Content-->
