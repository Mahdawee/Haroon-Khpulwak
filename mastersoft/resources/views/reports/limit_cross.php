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
                        <form action="<?php echo url('/reports/limit-cross');?>">
                            <div class="row clearfix">

                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label><?= _lang($__language,'limit_cross_48_hours_report__filter_branch'); ?></label>
                                        <select class="chosen-select form-control customSelect" data-live-search="true" name="branch">
                                            <option value=""><?= _lang($__language,'limit_cross_48_hours_report__filter_branch'); ?></option>
                                            <?php foreach($branches as $row):?>
                                            <option <?php if($branch == $row['uid']){echo "selected='selected'";}?> value="<?php echo $row['uid']; ?>"><?php echo $row['name']; ?></option>
                                        <?php endforeach;?>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">                             
                                        <input type="submit" style="margin-top: 22px;" class="btn btn-success btn-shadow font-weight-bold filter_btn" value="<?= _lang($__language,'limit_cross_48_hours_report__filter_search'); ?>" />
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

                            <h1 class="text-center"><?= _lang($__language,'limit_cross_48_hours_report__title'); ?></h1>
                            <div class="table-responsive" style="margin-top: 10px;">
                                <table class="table table-bordered table-head-custom table-checkable custom-datatable-long">
                                    <thead>
                                        <tr class="text-center">
                                            <th class="bg-primary limit-cross-report-listing-bg-thead"><?= _lang($__language,'limit_cross_48_hours_report__thead_serail_number'); ?></th>
                                            <th class="bg-primary limit-cross-report-listing-bg-thead"><?= _lang($__language,'limit_cross_48_hours_report__thead_from'); ?></th>
                                            <th class="bg-primary limit-cross-report-listing-bg-thead"><?= _lang($__language,'limit_cross_48_hours_report__thead_to'); ?></th>
                                            <th class="bg-primary limit-cross-report-listing-bg-thead"><?= _lang($__language,'limit_cross_48_hours_report__thead_customer'); ?></th>
                                            <th class="bg-primary limit-cross-report-listing-bg-thead"><?= _lang($__language,'limit_cross_48_hours_report__thead_amount'); ?></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php 
                                            $sr_num = 1;
                                            $module_name = null;
                                            foreach($pageDate as $row){ ?>
                                        <tr class="text-center">
                                            <td><?= $sr_num++; ?></td>
                                            <td>
                                                <?= display_true_date($row['start']);?>&nbsp;&nbsp;
                                                <?= date('h:i:s a',strtotime($row['start']));?>                                                    
                                            </td>
                                            <td>
                                                <?= display_true_date($row['end']);?>&nbsp;&nbsp;
                                                <?= date('h:i:s a',strtotime($row['end']));?>                                                    
                                            </td>
                                            <td><?= ucwords($row['customer_name']);?></td>
                                            <td><?= $row['currency_symbol'].' '.amount_number_format($row['credit']);?></td>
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
