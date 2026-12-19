<style type="text/css">
    #kt_header{display: none;}
    #kt_wrapper{width: 100%; margin: 0 auto; padding: 0; background: #fff; }
    #kt_aside{display: none !important;}
    #kt_header_mobile{display: none !important;}
    #kt_footer{display: none !important;}
    #kt_scrolltop{display: none;}
    .table thead th, .table thead td{padding: 0.5rem 0.5rem !important;}
    @media print { 
        #sale-purchases-search-form{display: none !important;}
    }
</style>

<h1 class="text-center mt-5"><?= _lang($__language,'sale_purchase_report__listing_title'); ?></h1>
<hr>
<form id="sale-purchases-search-form" action="<?php echo url('/purchases/sale-purchase');?>" style="padding: 5px;">
    <div class="row clearfix" style="margin: 0; padding: 5px;">
        <div class="col-md-10">
            <div class="row clearfix">
                <div class="col-md-4 custom-col">
                    <div class="form-group">
                        <label><?= _lang($__language,'sale_purchase_report__filters_cusomter'); ?></label>
                        <select class="form-control show-tick" data-live-search="true" name="customer_search">
                            <option value=""><?= _lang($__language,'sale_purchase_report__filters_cusomter_placeholder'); ?></option>
                            <?php foreach($customers as $customer):?>
                            <option <?php if($customer_search == $customer['uid']){ echo 'selected="selected"'; } ?> value="<?php echo $customer['uid']; ?>"><?php echo $customer['account']." (".customer_name($customer['uid']).")"; ?></option>
                        <?php endforeach;?>
                        </select>
                    </div>
                </div>
                <div class="col-md-4 custom-col">
                    <?php
                    if($calendar == 'english'){ ?>
                        <div class="form-group">
                            <label><?= _lang($__language,'sale_purchase_report__filters_from'); ?></label>
                            <input type="date" name="from" value="<?= $start_date; ?>" placeholder="<?= _lang($__language,'sale_purchase_report__filters_from_placeholder'); ?>" class="form-control">
                        </div>
                    <?php } else{?>
                        <div class="form-group">
                            <label><?= _lang($__language,'sale_purchase_report__filters_from'); ?></label>
                            <input type="text" name="from" value="<?= $start_date; ?>" placeholder="<?= _lang($__language,'sale_purchase_report__filters_from_placeholder'); ?>" class="form-control persian-date">
                        </div>
                    <?php } ?>
                </div>
                <div class="col-md-4 custom-col">
                    <?php
                    if($calendar == 'english'){ ?>
                        <div class="form-group">
                            <label><?= _lang($__language,'sale_purchase_report__filters_to'); ?></label>
                            <input type="date" name="to" value="<?= $end_date; ?>" placeholder="<?= _lang($__language,'sale_purchase_report__filters_to_placeholder'); ?>" class="form-control">
                        </div>
                    <?php } else{?>
                        <div class="form-group">
                            <label><?= _lang($__language,'sale_purchase_report__filters_to'); ?></label>
                            <input type="text" name="to" value="<?= $end_date; ?>" placeholder="<?= _lang($__language,'sale_purchase_report__filters_to_placeholder'); ?>" class="form-control persian-date">
                        </div>
                    <?php } ?>
                </div>
            </div>
        </div>
        <div class="col-md-2" style="margin-top: 23px;">
            <div class="form-group">                             
                <input type="submit" class="btn btn-dark filter_btn" value="<?= _lang($__language,'sale_purchase_report__filters_search_btn'); ?>" />
            </div>
        </div>
    </div>
</form>
<hr style="margin-top: 0.1rem; margin-bottom: 0.4rem;">
<div class="table-responsive" style="padding: 5px;">
    <table style="width: 100%;" id="roznamcha-print-table-form">
        <tr>
            <td style="color: red; font-weight: 800;" title="Pending Toman Purchases"><strong><?= _lang($__language,'sale_purchase_report__listing_top_totals_toman_purchase_negative'); ?></strong></td>
            <td style="color: green; font-weight: 800;" title="Passed Toman Purchases"><strong><?= _lang($__language,'sale_purchase_report__listing_top_totals_toman_purchase_positive'); ?></strong></td>
            <td style="color: red; font-weight: 800;" title="Pending USD Purchases"><strong><?= _lang($__language,'sale_purchase_report__listing_top_totals_usd_purchase_negative'); ?></strong></td>
            <td style="color: green; font-weight: 800;" title="Passed USD Purchases"><strong><?= _lang($__language,'sale_purchase_report__listing_top_totals_usd_purchase_positive'); ?></strong></td>
            <td style="color: red; font-weight: 800;" title="Pending Toman Sales"><strong><?= _lang($__language,'sale_purchase_report__listing_top_totals_toman_sale_negative'); ?></strong></td>
            <td style="color: green; font-weight: 800;" title="Passed Toman Sales"><strong><?= _lang($__language,'sale_purchase_report__listing_top_totals_toman_sale_positive'); ?></strong></td>
            <td style="color: red; font-weight: 800;" title="Pending USD Sales"><strong><?= _lang($__language,'sale_purchase_report__listing_top_totals_usd_sale_negative'); ?></strong></td>
            <td style="color: green; font-weight: 800;" title="Passed USD Sales"><strong><?= _lang($__language,'sale_purchase_report__listing_top_totals_usd_sale_positive'); ?></strong></td>
            <td style="font-weight: 800;"><strong><?= _lang($__language,'sale_purchase_report__listing_top_totals_purchases'); ?></strong></td>
            <td style="font-weight: 800;"><strong><?= _lang($__language,'sale_purchase_report__listing_top_totals_sales'); ?></strong></td>
            <td style="font-weight: 800;"><strong><?= _lang($__language,'sale_purchase_report__listing_top_totals_debit_credit'); ?></strong></td>
            <td style="font-weight: 800;"><strong><?= _lang($__language,'sale_purchase_report__listing_top_totals_profit'); ?></strong></td>
        </tr>
        <?php if($profits['profit'] < 0){$color = "red";}else{$color = "green";}?>
        <?php if($profits['profit_usd'] > 0){$color_usd = "red";}else{$color_usd = "green";}?>
        <tr>
            <td style="color: red; font-weight: 800;" title="Pending Toman Purchases"><?= number_format((float)$purchase_total['pending_toman'], 0); ?></td>
            <td style="color: green; font-weight: 800;" title="Passed Toman Purchases"><?= number_format((float)$purchase_total['passed_toman'], 0); ?></td>
            <td style="color: red; font-weight: 800;" title="Pending USD Purchases"><?= number_format((float)$purchase_total['pending_total_usd'], 0); ?></td>
            <td style="color: green; font-weight: 800;" title="Passed USD Purchases"><?= number_format((float)$purchase_total['passed_total_usd'], 0); ?></td>
            <td style="color: red; font-weight: 800;" title="Pending Toman Sales"><?= number_format((float)$sales_total['pending_toman'], 0); ?></td>
            <td style="color: green; font-weight: 800;" title="Passed Toman Sales"><?= number_format((float)$sales_total['passed_toman'], 0); ?></td>
            <td style="color: red; font-weight: 800;" title="Pending USD Sales"><?= number_format((float)$sales_total['pending_total_usd'], 0); ?></td>
            <td style="color: green; font-weight: 800;" title="Passed USD Sales"><?= number_format((float)$sales_total['passed_total_usd'], 0); ?></td>
            <td style="font-weight: 800;"><?= number_format((float)$profits['purchases'], 0); ?></td>
            <td style="font-weight: 800;"><?= number_format((float)$profits['sales'], 0); ?></td>
            <td style="color: <?= $color; ?>"><?= number_format((float)$profits['profit'], 0); ?></td>
            <td style="color: <?= $color_usd; ?>; font-weight: 800;"><?= number_format((float)$profits['total_profit_usd_com'], 0); ?></td>
        </tr>
    </table>
</div>
<div class="table-responsive" style="padding: 5px;">
    <!-- DATA ROW TABLE -->
    <table style="width: 100%; margin-top: 30px;" class="table table-bordered">
        <tr>
            <td style="width: 50%; text-align: center; padding-left: 0px !important; padding-right: 0px !important;">
                <strong style="font-size: 30px;"><?= _lang($__language,'sale_purchase_report__listing_thead_purchases'); ?></strong>
                <table style="width: 100%;">
                    <thead>
                        <tr>
                            <th style="font-size: 13px !important; background: #181c32 !important; color: #fff !important;"><?= _lang($__language,'sale_purchase_report__listing_thead_serial_number'); ?></th>
                            <th style="font-size: 13px !important; background: #181c32 !important; color: #fff !important;"><?= _lang($__language,'sale_purchase_report__listing_thead_date'); ?></th>
                            <th style="font-size: 13px !important; background: #181c32 !important; color: #fff !important;"><?= _lang($__language,'sale_purchase_report__listing_thead_purchase_from'); ?></th>
                            <th style="font-size: 13px !important; background: #181c32 !important; color: #fff !important;"><?= _lang($__language,'sale_purchase_report__listing_thead_amount'); ?></th>
                            <th style="font-size: 13px !important; background: #181c32 !important; color: #fff !important;"><?= _lang($__language,'sale_purchase_report__listing_thead_rate'); ?></th>
                            <th style="font-size: 13px !important; background: #181c32 !important; color: #fff !important;"><?= _lang($__language,'sale_purchase_report__listing_thead_usd'); ?></th>
                            <th style="font-size: 13px !important; background: #181c32 !important; color: #fff !important;"><?= _lang($__language,'sale_purchase_report__listing_thead_commission'); ?></th>
                            <th style="font-size: 13px !important; background: #181c32 !important; color: #fff !important;"><?= _lang($__language,'sale_purchase_report__listing_thead_net_usd'); ?></th>
                        </tr>

                        <tbody>
                            <?php
                                $sr_num = 1;
                                $total_usd_purchase = array();
                                $total_usd_net_purchase = array();
                                $total_toman_purchase = array();
                                $total_usd_com = array();
                                foreach($purchases as $row){
                            ?>
                            <tr>
                                <td><?php echo $sr_num++; ?></td>
                                <td><?= display_true_date($row['purchase_date']); ?></td>
                                <td><?= $row['purchase_from']; ?></td>
                                <td><?= number_format((float)$row['amount_toman'], 0); $total_toman_purchase[] = $row['amount_toman']; ?></td>
                                <td><?= number_format((float)$row['rate'], 0); ?></td>
                                <td><?= number_format((float)$row['amount_usd'], 0); $total_usd_purchase[] = $row['amount_usd']; ?></td>
                                <td><?= number_format((float)$row['usd_com'], 0); $total_usd_com[] = $row['usd_com']; ?></td>
                                <td><?= number_format((float)$row['amount_usd'] + $row['usd_com'], 0); $total_usd_net_purchase[] = $row['amount_usd'] + $row['usd_com']; ?></td>
                            </tr>
                            <?php } ?>
                            <tr>
                                <td></td>
                                <td><strong><?= _lang($__language,'sale_purchase_report__listing_thead_total'); ?></strong></td>
                                <td></td>
                                <td><strong><?= number_format((float)array_sum($total_toman_purchase), 0); ?></strong></td>
                                <td><strong><?= number_format((float)$purchase_total['average_rate'], 0); ?></strong></td>
                                <td><strong><?= number_format((float)array_sum($total_usd_purchase), 0); ?></strong></td>
                                <td><strong><?= number_format((float)array_sum($total_usd_com), 0); ?></strong></td>
                                <td><strong><?= number_format((float)array_sum($total_usd_net_purchase), 0); ?></strong></td>
                            </tr>
                        </tbody>
                    </thead>
                </table>
            </td>
            <td style="width: 50%; text-align: center;padding-left: 0px !important; padding-right: 0px !important;">
                <strong style="font-size: 30px;"><?= _lang($__language,'sale_purchase_report__listing_thead_sales'); ?></strong>
                <table style="width: 100%;">
                    <thead>
                        <tr>
                            <th style="font-size: 13px !important; background: #181c32 !important; color: #fff !important;"><?= _lang($__language,'sale_purchase_report__listing_thead_serial_number'); ?></th>
                            <th style="font-size: 13px !important; background: #181c32 !important; color: #fff !important;"><?= _lang($__language,'sale_purchase_report__listing_thead_date'); ?></th>
                            <th style="font-size: 13px !important; background: #181c32 !important; color: #fff !important;"><?= _lang($__language,'sale_purchase_report__listing_thead_sold_to'); ?></th>
                            <th style="font-size: 13px !important; background: #181c32 !important; color: #fff !important;"><?= _lang($__language,'sale_purchase_report__listing_thead_amount'); ?></th>
                            <th style="font-size: 13px !important; background: #181c32 !important; color: #fff !important;"><?= _lang($__language,'sale_purchase_report__listing_thead_rate'); ?></th>
                            <th style="font-size: 13px !important; background: #181c32 !important; color: #fff !important;"><?= _lang($__language,'sale_purchase_report__listing_thead_usd'); ?></th>
                            <th style="font-size: 13px !important; background: #181c32 !important; color: #fff !important;"><?= _lang($__language,'sale_purchase_report__listing_thead_commission'); ?></th>
                            <th style="font-size: 13px !important; background: #181c32 !important; color: #fff !important;"><?= _lang($__language,'sale_purchase_report__listing_thead_net_usd'); ?></th>
                        </tr>

                        <tbody>
                            <?php
                                $sr_num_sale = 1;
                                $total_usd_sales = array();
                                $total_usd_net_sales = array();
                                $total_toman_sales = array();
                                $total_usd_com_sale = array();
                                foreach($sales as $row){
                            ?>
                            <tr>
                                <td><?php echo $sr_num_sale++; ?></td>
                                <td><?= display_true_date($row['sale_date']); ?></td>
                                <td><?= $row['sold_to']; ?></td>
                                <td><?= number_format((float)$row['amount_toman'], 0); $total_toman_sales[] = $row['amount_toman']; ?></td>
                                <td><?= number_format((float)$row['rate'], 0); ?></td>
                                <td><?= number_format((float)$row['amount_usd'], 0); $total_usd_sales[] = $row['amount_usd']; ?></td>
                                <td><?= number_format((float)$row['usd_com'], 0); $total_usd_com_sale[] = $row['usd_com']; ?></td>
                                <td><?= number_format((float)$row['amount_usd'] - $row['usd_com'], 0); $total_usd_net_sales[] = $row['amount_usd'] - $row['usd_com']; ?></td>
                            </tr>
                            <?php } ?>
                            <tr>
                                <td></td>
                                <td><strong><?= _lang($__language,'sale_purchase_report__listing_thead_total'); ?></strong></td>
                                <td></td>
                                <td><strong><?= number_format((float)array_sum($total_toman_sales), 0); ?></strong></td>
                                <td><strong><?= number_format((float)$sales_total['average_rate'], 0); ?></strong></td>
                                <td><strong><?= number_format((float)array_sum($total_usd_sales), 0); ?></strong></td>
                                <td><strong><?= number_format((float)array_sum($total_usd_com_sale), 0); ?></strong></td>
                                <td><strong><?= number_format((float)array_sum($total_usd_net_sales), 0); ?></strong></td>
                            </tr>
                        </tbody>
                    </thead>
                </table>
            </td>
        </tr>    
    </table>
</div>