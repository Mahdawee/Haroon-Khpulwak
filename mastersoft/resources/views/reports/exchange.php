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
                        <form action="<?php echo url('/reports/exchange');?>">
                            <div class="row clearfix">

                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label><?= _lang($__language,'exchange_report__filters_branch'); ?></label>
                                        <select class="chosen-select form-control customSelect" data-live-search="true" name="branch">
                                            <option value=""><?= _lang($__language,'exchange_report__filters_branch'); ?></option>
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
                                            <label><?= _lang($__language,'exchange_report__filters_from'); ?></label>
                                            <input type="date" name="from" value="<?= $from; ?>" placeholder="<?= _lang($__language,'exchange_report__filters_from'); ?>" class="form-control">
                                        </div>
                                    <?php } else{?>
                                        <div class="form-group">
                                            <label><?= _lang($__language,'exchange_report__filters_from'); ?></label>
                                            <input type="text" name="from" value="<?= $from; ?>" placeholder="<?= _lang($__language,'exchange_report__filters_from'); ?>" class="form-control persian-date">
                                        </div>
                                    <?php } ?>
                                </div>
                                <div class="col-md-3">
                                    <?php
                                    if($calendar == 'english'){ ?>
                                        <div class="form-group">
                                            <label><?= _lang($__language,'exchange_report__filters_to'); ?></label>
                                            <input type="date" name="to" value="<?= $to; ?>" placeholder="<?= _lang($__language,'exchange_report__filters_to'); ?>" class="form-control">
                                        </div>
                                    <?php } else{?>
                                        <div class="form-group">
                                            <label><?= _lang($__language,'exchange_report__filters_to'); ?></label>
                                            <input type="text" name="to" value="<?= $to; ?>" placeholder="<?= _lang($__language,'exchange_report__filters_to'); ?>" class="form-control persian-date">
                                        </div>
                                    <?php } ?>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">                             
                                        <input type="submit" style="margin-top: 22px;" class="btn btn-success btn-shadow font-weight-bold filter_btn" value="<?= _lang($__language,'exchange_report__filters_search'); ?>" />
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
                        <div class="card-body pt-0">

                            <h1 class="text-center"><?= _lang($__language,'exchange_report__title'); ?></h1>

                            <div class="table-responsive" style="margin-top: 10px;">
                                <table class="table table-bordered table-head-custom table-checkable custom-datatable-long">
                                    <thead>
                                        <tr class="text-center">
                                            <th class="bg-danger exchange-report-listing-bg-thead"><?= _lang($__language,'exchange_report__listing_thead_serial_number'); ?></th>
                                            <th class="bg-danger exchange-report-listing-bg-thead"><?= _lang($__language,'exchange_report__listing_thead_date'); ?></th>
                                            <th class="no-sorting bg-danger exchange-report-listing-bg-thead"><?= _lang($__language,'exchange_report__listing_thead_name'); ?></th>
                                            <th class="no-sorting bg-danger exchange-report-listing-bg-thead"><?= _lang($__language,'exchange_report__listing_thead_father_name'); ?></th>
                                            <th class="no-sorting bg-danger exchange-report-listing-bg-thead"><?= _lang($__language,'exchange_report__listing_thead_mobile'); ?></th>
                                            <th class="no-sorting bg-danger exchange-report-listing-bg-thead"><?= _lang($__language,'exchange_report__listing_thead_address'); ?></th>
                                            <th class="no-sorting bg-danger exchange-report-listing-bg-thead"><?= _lang($__language,'exchange_report__listing_thead_tazkira'); ?></th>
                                            <th class="no-sorting bg-danger exchange-report-listing-bg-thead"><?= _lang($__language,'exchange_report__listing_thead_source_of_income'); ?></th>
                                            <th class="no-sorting bg-danger exchange-report-listing-bg-thead"><?= _lang($__language,'exchange_report__listing_thead_goal_of_exchange'); ?></th>
                                            <th class="no-sorting bg-danger exchange-report-listing-bg-thead"><?= _lang($__language,'exchange_report__listing_thead_type'); ?></th>
                                            <th class="no-sorting bg-danger exchange-report-listing-bg-thead"><?= _lang($__language,'exchange_report__listing_thead_rate'); ?></th>
                                            <th class="no-sorting bg-danger exchange-report-listing-bg-thead"><?= _lang($__language,'exchange_report__listing_thead_purchase_account'); ?></th>
                                            <th class="no-sorting bg-danger exchange-report-listing-bg-thead"><?= _lang($__language,'exchange_report__listing_thead_purchase_amount'); ?></th>
                                            <th class="no-sorting bg-danger exchange-report-listing-bg-thead"><?= _lang($__language,'exchange_report__listing_thead_sale_account'); ?></th>
                                            <th class="no-sorting bg-danger exchange-report-listing-bg-thead"><?= _lang($__language,'exchange_report__listing_thead_sale_amount'); ?></th>
                                            <th class="no-sorting bg-danger exchange-report-listing-bg-thead"><?= _lang($__language,'exchange_report__listing_thead_document'); ?></th>
                                            <th class="no-sorting bg-danger exchange-report-listing-bg-thead"><?= _lang($__language,'exchange_report__listing_thead_details'); ?></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                            <?php 
                                                $sr_num = 1;
                                                $ptotal = 0; 
                                                $stotal = 0; 
                                                $rateAv = 0; 
                                                $purchase_currency_totals = [];
                                                $sale_currency_totals = [];
                                                foreach($pageData as $row){

                                                    $ptotal += $row['purchase_amount'];
                                                    $stotal += $row['sale_amount'];
                                                    $rateAv += $row['rate'];

                                                    if(!empty($row['purchase_currency']))
                                                    {
                                                        if(!array_key_exists($row['purchase_currency'], $purchase_currency_totals))
                                                        {
                                                            $purchase_currency_totals[$row['purchase_currency']] = array();
                                                        }
                                                        $purchase_currency_totals[$row['purchase_currency']][] = $row['purchase_amount'];
                                                    }

                                                    if(!empty($row['sale_currency']))
                                                    {
                                                        if(!array_key_exists($row['sale_currency'], $sale_currency_totals))
                                                        {
                                                            $sale_currency_totals[$row['sale_currency']] = array();
                                                        }
                                                        $sale_currency_totals[$row['sale_currency']][] = $row['sale_amount'];
                                                    }

                                                        
                                            ?>
                                            <tr class="text-center">
                                                <td><?= $sr_num++; ?></td>
                                                <td>
                                                    <?php echo display_true_date($row['created_at']); ?>
                                                    <br>
                                                    <span class="badge badge-warning" style="padding: 0.3em 0.3em; color: #fff; font-size: 10px;">
                                                        <?php echo date("h:i:s a",strtotime($row['sorting_date_time'])); ?>
                                                    </span> 
                                                </td>

                                                <td><?= $row['customer_info_name']; ?></td>
                                                <td><?= $row['customer_info_father_name']; ?></td>
                                                <td><?= $row['customer_info_mobile']; ?></td>
                                                <td><?= $row['customer_info_address']; ?></td>
                                                <td><?= $row['customer_info_tazkira']; ?></td>
                                                <td><?= $row['source_of_income']; ?></td>
                                                <td><?= $row['goal_of_exchange']; ?></td>
                                                
                                                <td><?php if($row['exchange_type'] == 'cash_exchange'){echo  _lang($__language,'exchange_report__listing_thead_type_cash');}else{echo  _lang($__language,'exchange_report__listing_thead_type_account');} ?></td>
                                                <td><?= $row['rate']; ?></td>
                                                <td>
                                                    <?php
                                                        if($row['exchange_type'] == 'cash_exchange')
                                                        {
                                                            if($row['is_journal'] == 'yes')
                                                            {
                                                                echo customer_account($row['journal_account'])." (".customer_name($row['journal_account']).")";
                                                            }
                                                            else
                                                            {
                                                                echo customer_account($branch_company_account)." (".customer_name($branch_company_account).")";
                                                            }
                                                        }
                                                        else
                                                        {
                                                            echo customer_account($row['purchase_account'])." (".customer_name($row['purchase_account']).")";
                                                        }
                                                    ?>
                                                    </td>
                                                <td style="font-weight: 900; font-size: 13px;"><?= currency_symbol($row['purchase_currency'])." ".number_format((float)$row['purchase_amount'], 2);?></td>
                                                <td>
                                                    <?php
                                                        if($row['exchange_type'] == 'cash_exchange')
                                                        {
                                                            echo _lang($__language,'exchange_report__listing_thead_type_cash');
                                                        }
                                                        else
                                                        {
                                                            echo customer_account($row['sale_account'])." (".customer_name($row['sale_account']).")";
                                                        }
                                                    ?>
                                                </td>
                                                <td style="font-weight: 900; font-size: 13px;"><?= currency_symbol($row['sale_currency'])."".number_format((float)$row['sale_amount'], 2);?></td>
                                                
                                                <td class="table-action-td">
                                                    <?php if(!empty($row['exchange_doc'])){?>
                                                    <a href="<?php echo url('/').'/assets/exchange/'.$row['exchange_doc']; ?>" target="_blank" class="btn btn-icon btn-sm btn-bg-light btn-icon-warning btn-hover-warning"><i class="flaticon-eye"></i></a>
                                                    <a href="<?php echo url('/').'/assets/exchange/'.$row['exchange_doc']; ?>" download class="btn btn-icon btn-sm btn-bg-light btn-icon-info btn-hover-info"><i class="flaticon-download"></i></a>
                                                    <?php }else{?>
                                                        <span style="width: auto !important; margin-top: 4px; padding: 4px; color: #fff;" class="badge badge-warning"><?= _lang($__language,'exchange_report__listing_thead_document_missing'); ?></span>
                                                    <?php } ?>
                                                </td>
                                                <td><?= $row['description'];?></td>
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
