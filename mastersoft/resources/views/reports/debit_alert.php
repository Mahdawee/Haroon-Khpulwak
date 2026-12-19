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
            <!--begin::Row-->
            <div class="row">
                <div class="col-md-12">
                    <div class="card card-custom">
                        <div class="card-body">

                            <h1 class="text-center"><?= _lang($__language,'debit_alert_report__title'); ?></h1>


                            <div class="table-responsive" style="margin-top: 10px;">
                                <table class="table table-bordered table-head-custom table-checkable custom-datatable-long">
                                    <thead>
                                        <tr class="text-center">
                                            <th class="bg-warning debit-alert-report-listing-bg-thead"><?= _lang($__language,'debit_alert_report__thead_serail_number'); ?></th>
                                            <th class="bg-warning debit-alert-report-listing-bg-thead"><?= _lang($__language,'debit_alert_report__thead_name'); ?></th>
                                            <th class="bg-warning debit-alert-report-listing-bg-thead"><?= _lang($__language,'debit_alert_report__thead_lastname'); ?></th>
                                            <th class="bg-warning debit-alert-report-listing-bg-thead"><?= _lang($__language,'debit_alert_report__thead_mobile'); ?></th>
                                            <th class="bg-warning debit-alert-report-listing-bg-thead"><?= _lang($__language,'debit_alert_report__thead_address'); ?></th>
                                            <th class="bg-warning debit-alert-report-listing-bg-thead"><?= _lang($__language,'debit_alert_report__thead_last_debit_date'); ?></th>
                                            <th class="bg-warning debit-alert-report-listing-bg-thead"><?= _lang($__language,'debit_alert_report__thead_last_credit_date'); ?></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php 
                                            $sr_num = 1;
                                            foreach($pageDate as $row){
                                                if($row['last_debit_date'] == 'not_found')
                                                {
                                                    $last_debit_date = _lang($__language,'debit_alert_report__thead_not_found_text');
                                                }
                                                else
                                                {
                                                    $last_debit_date = display_true_date($row['last_debit_date']);
                                                }

                                                if($row['last_credit_date'] == 'not_found')
                                                {
                                                    $last_credit_date = _lang($__language,'debit_alert_report__thead_not_found_text');
                                                }
                                                else
                                                {
                                                    $last_credit_date = display_true_date($row['last_credit_date']);
                                                }
                                            ?>
                                        <tr class="text-center">
                                            <td><?= $sr_num++; ?></td>
                                            <td><?= $row['firstname'];?></td>
                                            <td><?= $row['lastname'];?></td>
                                            <td><?= $row['phone'];?></td>
                                            <td><?= $row['address'];?></td>
                                            <td><?= $last_debit_date;?></td>
                                            <td><?= $last_credit_date;?></td>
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
