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
                        <form action="<?php echo url('/reports/hokmy-customers-kyc');?>">
                            <div class="row clearfix">

                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label><?= _lang($__language,'hokmy_customer_kyc_report__filters_branch'); ?></label>
                                        <select class="chosen-select form-control customSelect" data-live-search="true" name="branch">
                                            <option value=""><?= _lang($__language,'hokmy_customer_kyc_report__filters_branch'); ?></option>
                                            <?php foreach($branches as $row):?>
                                            <option <?php if($branch == $row['uid']){echo "selected='selected'";}?> value="<?php echo $row['uid']; ?>"><?php echo $row['name']; ?></option>
                                        <?php endforeach;?>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">                             
                                        <input type="submit" style="margin-top: 22px;" class="btn btn-success btn-shadow font-weight-bold filter_btn" value="<?= _lang($__language,'hokmy_customer_kyc_report__filters_search'); ?>" />
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>s
            <!--begin::Row-->
            <div class="row">
                <div class="col-md-12">
                    <div class="card card-custom">
                        <div class="card-body pt-0">

                            <h1 class="text-center"><?= _lang($__language,'hokmy_customer_kyc_report__title'); ?></h1>

                            <div class="table-responsive" style="margin-top: 10px;">
                                <table class="table table-bordered table-head-custom table-checkable custom-datatable-long">
                                    <thead>
                                        <tr class="text-center">
                                            <th class="bg-danger hokmy-customers-kyc-report-listing-bg-thead"><?= _lang($__language,'hokmy_customer_kyc_report__listing_thead_sr_num'); ?></th>
                                            <th class="bg-danger hokmy-customers-kyc-report-listing-bg-thead"><?= _lang($__language,'hokmy_customer_kyc_report__listing_thead_name'); ?></th>
                                            <th class="bg-danger hokmy-customers-kyc-report-listing-bg-thead"><?= _lang($__language,'hokmy_customer_kyc_report__listing_thead_business_license'); ?></th>
                                            <th class="bg-danger hokmy-customers-kyc-report-listing-bg-thead"><?= _lang($__language,'hokmy_customer_kyc_report__listing_thead_tin'); ?></th>
                                            <th class="bg-danger hokmy-customers-kyc-report-listing-bg-thead"><?= _lang($__language,'hokmy_customer_kyc_report__listing_thead_source_of_income'); ?></th>
                                            <th class="bg-danger hokmy-customers-kyc-report-listing-bg-thead"><?= _lang($__language,'hokmy_customer_kyc_report__listing_thead_contact'); ?></th>
                                            <th class="bg-danger hokmy-customers-kyc-report-listing-bg-thead"><?= _lang($__language,'hokmy_customer_kyc_report__listing_thead_expiry'); ?></th>
                                            <th class="bg-danger hokmy-customers-kyc-report-listing-bg-thead"><?= _lang($__language,'hokmy_customer_kyc_report__listing_thead_address'); ?></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php 
                                            $sr_num = 1;
                                            foreach($pageData as $row){ ?>
                                        <tr class="text-center">
                                            <td><?= $sr_num++; ?></td>
                                            <td><?= ucwords($row['business_name']);?></td>
                                            <td><?= $row['business_license'];?></td>
                                            <td><?= $row['tin'];?></td>
                                            <td><?= $row['source_of_income'];?></td>
                                            <td><?= $row['phone'];?></td>
                                            <td><?= display_true_date($row['kyc_expiry']);?></td>
                                            <td><?= $row['address'];?></td>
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
