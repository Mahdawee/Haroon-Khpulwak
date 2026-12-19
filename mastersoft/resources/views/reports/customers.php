<!-- begin::Content--> 
<div class="content d-flex flex-column flex-column-fluid" id="kt_content">
    <div class="subheader py-2 py-lg-4 subheader-solid" id="kt_subheader">
        <div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
            <!--begin::Info-->
            <div class="d-flex align-items-center flex-wrap mr-2">
                <!--begin::Page Title-->
                <h5 class="text-dark font-weight-bold mt-2 mb-2 mr-5 fw-9"><?= $title_show; ?></h5>
                <!--end::Page Title-->
                <!--begin::Actions-->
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
            <div class="row">
                <div class="col-md-12">
                    <div class="card-body bg-white mb-6 mt-3">
                        <form action="<?php echo $url; ?>" style="margin-bottom: 10px;">
                            <div class="row clearfix">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label><?= _lang($__language,'customers_report__filter_hakiki_hokmy'); ?></label>
                                        <select class="chosen-select form-control customSelect" name="type_h_k">
                                            <option value=""><?= _lang($__language,'customers_report__filter_hakiki_hokmy_placeholder'); ?></option>
                                            <option <?php if($type_h_k == 'hakiki'){echo "selected='selected'";}?> value="hakiki"><?= _lang($__language,'customers_report__filter_hakiki'); ?></option>
                                            <option <?php if($type_h_k == 'hokmy'){echo "selected='selected'";}?> value="hokmy"><?= _lang($__language,'customers_report__filter_hokmy'); ?></option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-2" style="margin-top: 23px;">
                                    <div class="form-group">                             
                                        <button type="submit" class="btn btn-success btn-shadow font-weight-bold"><?= _lang($__language,'customers_report__filter_search_btn'); ?></button>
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
                        <div class="card-header flex-wrap border-0 pt-6 pb-0">
                            <div class="card-title">
                                <h1 style="font-weight: 900;"><?= $title_show; ?></h1>
                                <!-- <span class="text-muted pt-2 font-size-sm d-block">Javascript array as data source</span></h3> -->
                            </div>
                            <div class="card-toolbar">
                                <!--end::Dropdown-->
                            </div>
                        </div>
                        <div class="card-body pt-0">
                            <!--begin: Datatable-->
                            
                            <div class="table-responsive">
                                <table class="table table-bordered table-head-custom table-checkable custom-datatable-long">
                                    <thead>
                                        <tr class="text-center">
                                            <th class="bg-warning customers-report-listing-bg-thead"><?= _lang($__language,'customers_report__thead_sr_num'); ?></th>
                                            <th class="bg-warning customers-report-listing-bg-thead" style="width: 50px; min-width: 50px;"><?= _lang($__language,'customers_report__thead_account'); ?></th>
                                            <th class="bg-warning customers-report-listing-bg-thead" style="width: 100px; min-width: 100px;"><?= _lang($__language,'customers_report__thead_name'); ?></th>
                                            <th class="bg-warning customers-report-listing-bg-thead" style="width: 100px; min-width: 100px;"><?= _lang($__language,'customers_report__thead_lastname'); ?></th>
                                            <th class="bg-warning customers-report-listing-bg-thead" style="width: 100px; min-width: 100px;"><?= _lang($__language,'customers_report__thead_contact'); ?></th>
                                            <th class="bg-warning customers-report-listing-bg-thead" style="width: 120px; min-width: 120px;"><?= _lang($__language,'customers_report__thead_danger_type'); ?></th>
                                            <th class="bg-warning customers-report-listing-bg-thead" style="width: 100px; min-width: 100px;"><?= _lang($__language,'customers_report__thead_kyc_expiry'); ?></th>
                                            <th class="bg-warning customers-report-listing-bg-thead" style="width: 100px; min-width: 100px;"><?= _lang($__language,'customers_report__thead_type'); ?></th>
                                            <th class="bg-warning customers-report-listing-bg-thead" style="width: 120px; min-width: 120px;"><?= _lang($__language,'customers_report__thead_type_of_card'); ?></th>
                                            <th class="bg-warning customers-report-listing-bg-thead" style="width: 100px; min-width: 100px;"><?= _lang($__language,'customers_report__thead_card'); ?></th>
                                            <th class="bg-warning customers-report-listing-bg-thead" style="width: 140px; min-width: 140px;"><?= _lang($__language,'customers_report__thead_source_of_income'); ?></th>
                                            <th class="bg-warning customers-report-listing-bg-thead" style="width: 140px; min-width: 140px;"><?= _lang($__language,'customers_report__thead_monthly_income'); ?></th>
                                            <th class="bg-warning customers-report-listing-bg-thead" style="width: 140px; min-width: 140px;"><?= _lang($__language,'customers_report__thead_goal_of_account'); ?></th>
                                            <th class="bg-warning customers-report-listing-bg-thead" style="width: 100px; min-width: 100px;"><?= _lang($__language,'customers_report__thead_address'); ?></th>
                                            <th class="bg-warning customers-report-listing-bg-thead" style="width: 100px; min-width: 100px;"><?= _lang($__language,'customers_report__thead_status'); ?></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                            <?php $sr_num = 1; foreach($pageData as $row):?>
                                            <tr class="text-center">
                                                <td><?= $sr_num++; ?></td>
                                                <td><?= $row['account']; ?></td>
                                                <td><?= $row['firstname']; ?></td>
                                                <td><?= $row['lastname']; ?></td>
                                                <td><?= $row['phone']; ?></td>
                                                <td><?= _lang($__language,'customers_report__thead_danger_'.$row['danger_grade']); ?></td>
                                                <td><?= display_true_date($row['kyc_expiry']); ?></td>
                                                <td><?= _lang($__language,'customers_report__thead_type_'.$row['type']); ?></td>
                                                <td><?= _lang($__language,'customers_report__thead_type_of_card_'.$row['card_type']); ?></td>
                                                <td><?= $row['card_number']; ?></td>
                                                <td><?= $row['source_of_income']; ?></td>
                                                <td><?= $row['monthly_income']; ?></td>
                                                <td><?= $row['goal_of_account']; ?></td>
                                                <td><?= $row['address']; ?></td>
                                                <td><?= _lang($__language,'customers_report__thead_status_'.$row['customer_type']); ?></td>
                                            </tr>
                                        <?php endforeach; ?>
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