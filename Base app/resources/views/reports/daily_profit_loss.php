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
                        <form action="<?php echo url('/reports/daily-profit-loss');?>">
                            <div class="row clearfix">

                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label><?= _lang($__language,'daily_profit_loss_report__filters_branch'); ?></label>
                                        <select class="chosen-select form-control customSelect" data-live-search="true" name="branch">
                                            <option value=""><?= _lang($__language,'daily_profit_loss_report__filters_branch'); ?></option>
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
                                            <label><?= _lang($__language,'daily_profit_loss_report__filters_from'); ?></label>
                                            <input type="date" name="from" value="<?= $from; ?>" placeholder="<?= _lang($__language,'daily_profit_loss_report__filters_from'); ?>" class="form-control">
                                        </div>
                                    <?php } else{?>
                                        <div class="form-group">
                                            <label><?= _lang($__language,'daily_profit_loss_report__filters_from'); ?></label>
                                            <input type="text" name="from" value="<?= $from; ?>" placeholder="<?= _lang($__language,'daily_profit_loss_report__filters_from'); ?>" class="form-control persian-date">
                                        </div>
                                    <?php } ?>
                                </div>
                                <div class="col-md-3">
                                    <?php
                                    if($calendar == 'english'){ ?>
                                        <div class="form-group">
                                            <label><?= _lang($__language,'daily_profit_loss_report__filters_to'); ?></label>
                                            <input type="date" name="to" value="<?= $to; ?>" placeholder="<?= _lang($__language,'daily_profit_loss_report__filters_to'); ?>" class="form-control">
                                        </div>
                                    <?php } else{?>
                                        <div class="form-group">
                                            <label><?= _lang($__language,'daily_profit_loss_report__filters_to'); ?></label>
                                            <input type="text" name="to" value="<?= $to; ?>" placeholder="<?= _lang($__language,'daily_profit_loss_report__filters_to'); ?>" class="form-control persian-date">
                                        </div>
                                    <?php } ?>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">                             
                                        <input type="submit" style="margin-top: 22px;" class="btn btn-success btn-shadow font-weight-bold filter_btn" value="<?= _lang($__language,'daily_profit_loss_report__filters_search'); ?>" />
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

                            <h1 class="text-center"><?= _lang($__language,'daily_profit_loss_report__title'); ?></h1>

                            <div class="table-responsive" style="margin-top: 10px;">

                                <?php 
                                $previous_amount = 0;
                                foreach($pageData as $parent_row){?>
                                    <table class="table table-bordered mt-4">
                                        <tr class="text-center">
                                            <th></th>
                                            <th><?= _lang($__language,'daily_profit_loss_report__listing_thead_date'); ?></th>
                                            <?php foreach($currencies as $row){?>
                                                <th><?= $row['name']; ?></th>
                                            <?php } ?>
                                            <th><?= _lang($__language,'daily_profit_loss_report__listing_thead_profit_loss'); ?></th>
                                            <th><?= _lang($__language,'daily_profit_loss_report__listing_thead_difference'); ?></th>
                                        </tr>

                                        <tr class="text-center">
                                            <th style="background-color: #f9d6dc !important;"><?= _lang($__language,'daily_profit_loss_report__listing_thead_equity'); ?></th>
                                            <th style="background-color: #f9d6dc !important;"><?= display_true_date($parent_row['event_date']); ?></th>
                                            <?php foreach($currencies as $row){
                                                $row_amounts = $parent_row['amounts'];
                                                $row_amounts = std_obj_to_array(json_decode($row_amounts,true));
                                                $_amount_show = isset($row_amounts[$row['uid']]) ? $row_amounts[$row['uid']] : 0;
                                            ?>
                                                <th style="background-color: #f9d6dc !important;"><?= amount_number_format($_amount_show); ?></th>
                                            <?php } ?>
                                            <th rowspan="3"><?= amount_number_format($parent_row['profit_loss']); ?></th>
                                            <?php
                                                if($previous_amount < 0)
                                                {
                                                    $difference = $parent_row['profit_loss'] - $previous_amount;
                                                }
                                                else if($previous_amount > 0)
                                                {
                                                    $difference = $parent_row['profit_loss'] - $previous_amount;
                                                }
                                                else
                                                {
                                                    $difference = $previous_amount;
                                                }
                                            ?>
                                            <th rowspan="3"><?= amount_number_format($difference); ?></th>
                                        </tr>

                                        <tr class="text-center">
                                            <th style="background-color: #cdd1ef !important;"><?= _lang($__language,'daily_profit_loss_report__listing_thead_rates'); ?></th>
                                            <th style="background-color: #cdd1ef !important;"></th>
                                            <?php foreach($currencies as $row){
                                                $row_rates = $parent_row['rates'];
                                                $row_rates = std_obj_to_array(json_decode($row_rates,true));
                                                $_rate_show = isset($row_rates[$row['uid']]) ? $row_rates[$row['uid']] : 0;
                                            ?>
                                                <th style="background-color: #cdd1ef !important;"><?= $_rate_show; ?></th>
                                            <?php } ?>
                                        </tr>

                                        <tr class="text-center">
                                            <th style="background-color: #efefcd !important;"><?= _lang($__language,'daily_profit_loss_report__listing_thead_exchange'); ?></th>
                                            <th style="background-color: #efefcd !important;"></th>
                                            <?php foreach($currencies as $row){
                                                $row_amount_converted = $parent_row['amounts_converted'];
                                                $row_amount_converted = std_obj_to_array(json_decode($row_amount_converted,true));
                                                $_amount_converted_show = isset($row_amount_converted[$row['uid']]) ? $row_amount_converted[$row['uid']] : 0;
                                            ?>
                                                <th style="background-color: #efefcd !important;"><?= $_amount_converted_show; ?></th>
                                            <?php $previous_amount = $parent_row['profit_loss']; } ?>
                                        </tr>
                                    </table>
                                <?php } ?>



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
