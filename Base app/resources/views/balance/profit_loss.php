<style type="text/css">

    .header-fixed.subheader-fixed.subheader-enabled .wrapper {
        padding-top: 50px;
    }
    .card.card-custom > .card-body {
        padding: 0.5rem 1rem !important;
    }
    th{padding-top: 0.6rem !important; padding-bottom: 0.6rem !important;}
    td{padding-top: 0.4rem !important; padding-bottom: 0.4rem !important;}
    .pr-table td{text-align: center; font-weight: 900;}

    @media print { 
        ::-webkit-scrollbar { display: none; }
        #kt_header{display: none;}
        #kt_wrapper{width: 100%; margin: 0 auto; padding: 0; background: #fff; }
        #kt_aside{display: none !important;}
        #kt_header_mobile{display: none !important;}
        #kt_footer{display: none !important;}
        #kt_scrolltop{display: none;}
        .print-btn{display: none !important;}
        .voucher_banner{display: block !important;}
    }
</style>

<!-- begin::Content--> 
<div class="content d-flex flex-column flex-column-fluid" id="kt_content">
    <!--begin::Entry-->
    <div class="d-flex flex-column-fluid">
        <!--begin::Container-->
        <div class="container-fluid">
            <!--begin::Dashboard-->
            <!--begin::Row-->
                    
                    <div class="row voucher_banner" style="display: none; margin-bottom: 10px; margin-top: 6px;">
                        <div class="col-md-12 text-center" style="text-align: center;">
                            <img style="width: 100%;" src="<?php echo get_branch_voucher(); ?>" alt="banner" />
                        </div>
                    </div>

                    <h1 class="text-center" style="padding: 20px; background: #fff;"><?= _lang($__language,'profit_loss_statement__title'); ?></h1>
                    <form id="profit-loss-filter-form" action="<?= url('/balance/profit_loss'); ?>" class="print-btn">
                        <div class="row" style="margin: 0px; margin-bottom: 10px;">
                            <div class="col-md-5">
                                <?php
                                if($calendar == 'english'){ ?>
                                    <div class="form-group">
                                        <label><?= _lang($__language,'profit_loss_statement__filter_from'); ?></label>
                                        <input type="date" name="from" value="<?= $start_date; ?>" placeholder="<?= _lang($__language,'profit_loss_statement__filter_from_placeholder'); ?>" class="form-control">
                                    </div>
                                <?php } else{?>
                                    <div class="form-group">
                                        <label><?= _lang($__language,'profit_loss_statement__filter_from'); ?></label>
                                        <input type="text" name="from" value="<?= $start_date; ?>" placeholder="<?= _lang($__language,'profit_loss_statement__filter_from_placeholder'); ?>" class="form-control persian-date">
                                    </div>
                                <?php } ?>
                            </div>
                            <div class="col-md-5">
                                <?php
                                if($calendar == 'english'){ ?>
                                    <div class="form-group">
                                        <label><?= _lang($__language,'profit_loss_statement__filter_to'); ?></label>
                                        <input type="date" name="to" value="<?= $end_date; ?>" placeholder="<?= _lang($__language,'profit_loss_statement__filter_to'); ?>" class="form-control">
                                    </div>
                                <?php } else{?>
                                    <div class="form-group">
                                        <label><?= _lang($__language,'profit_loss_statement__filter_to'); ?></label>
                                        <input type="text" name="to" value="<?= $end_date; ?>" placeholder="<?= _lang($__language,'profit_loss_statement__filter_to'); ?>" class="form-control persian-date">
                                    </div>
                                <?php } ?>
                            </div>
                            <div class="col-md-2" style="margin-top: 23px;">
                                <input type="submit" class="btn btn-dark filter_btn" value="<?= _lang($__language,'profit_loss_statement__filter_search_button'); ?>" />
                                <a class="btn btn-icon btn-sm btn-bg-light btn-icon-dark btn-hover-dark print-btn" href="javascript:void(0);" onclick="window.print();"><i class="flaticon2-print"></i></a>
                            </div>
                        </div>
                    </form>




                    <table style="width: 100%; float: <?php if(theme_settings('rtl') == 'yes'){echo 'right';}else{echo "left";}?>; border: none; margin-bottom: .1rem !important;" class="table table-bordered custom-safe-table">
                        <tr>
                            <td style="width: 70%; border: none; padding: 0rem !important; font-weight: 600 !important;">
                                <?php foreach($pageDate['currency_totals_balances'] as $total_box){?>
                                    <table style="width: 25%; float: <?php if(theme_settings('rtl') == 'yes'){echo 'right';}else{echo "left";}?>; margin-bottom: .1rem !important;" class="table table-bordered custom-safe-table profit-loss-top-box <?php if($total_box['built_in'] == 'yes'){echo 'pointer-none';}?>">
                                        <input type="hidden" name="currency_is_hide" value="<?= $total_box['is_high']; ?>">
                                        <tr>
                                            <td class="profit_loss_usd_amount" style="background: #eadeba !important; border: 2px solid black; color: <?= text_color_code($total_box['currency_converted_usd_balance']); ?>" colspan="2"><?= number_format($total_box['currency_converted_usd_balance'],2); ?></td>
                                        </tr>
                                        <tr>
                                            <td style="background: #fff !important; border: 2px solid black;" colspan="2"><?= $total_box['name']; ?></td>
                                        </tr>
                                        <tr>
                                            <td style="width: 50%; background: #b3eaef !important; border: 2px solid black;">
                                                <input type="text" name="p_l_currency_rate" class="p_l_currency_rate" data-currency-total="<?= $total_box['currency_converted_overall_balance']; ?>" data-is-high="<?= $total_box['is_high']; ?>" data-usd-total="<?= $total_box['currency_converted_usd_balance']; ?>" style="width: 100%;" value="<?= number_format($total_box['rate'],4); ?>">
                                            </td>
                                            <td class="profit_loss_currency_amount" style="width: 50%; background: #b3eaef !important; border: 2px solid black; color: <?= text_color_code($total_box['currency_converted_overall_balance']); ?>"><?= number_format($total_box['currency_converted_overall_balance'],2); ?></td>
                                        </tr>
                                    </table>
                                <?php } ?>
                            </td>
                            <td style="width: 30%; border: none; padding: 0rem !important; font-weight: 600 !important;">
                                <table style="width: 100%; float: <?php if(theme_settings('rtl') == 'yes'){echo 'right';}else{echo "left";}?>; margin-bottom: .1rem !important;" class="table table-bordered custom-safe-table">
                                    <tr>
                                        <td style="background: #ffdc71 !important; border: 2px solid black;"><?= _lang($__language,'profit_loss_statement__top_box_total_usd'); ?></td>
                                        <td class="total-usd-td" style="background: #e6dfdf !important; border: 2px solid black; color: <?= text_color_code($pageDate['currency_totals_usd']['usd_box_totals']); ?>"><?= number_format($pageDate['currency_totals_usd']['usd_box_totals'], 2); ?></td>
                                    </tr>
                                    <tr style="min-height: 30px; height: 20px;">
                                        <td style="border: 2px solid black;"></td>
                                        <td style="border: 2px solid black;"></td>
                                    </tr>
                                    <tr>
                                        <td style="width: 50%; background: #ffdc71 !important; border: 2px solid black;"><?= _lang($__language,'profit_loss_statement__top_box_total_tables'); ?></td>
                                        <td id="all_balance" style="width: 50%; background: #e6dfdf !important; border: 2px solid black; color: <?= text_color_code($pageDate['currency_totals_usd']['usd_section_totals']); ?>"><?= number_format($pageDate['currency_totals_usd']['usd_section_totals'], 2); ?></td>
                                    </tr>
                                </table>
                            </td>
                        </tr>
                    </table>

                    <?php $i = 1; foreach($pageDate['records'] as $row){?>
                    <table style="width: 100%; margin-bottom: 0 !important; border-bottom: 18px solid black !important; float: <?php if(theme_settings('rtl') == 'yes'){echo 'right';}else{echo "left";}?>;" class="table table-bordered pr-table currency-table-row-<?= $i; ?>">
                        <tr>
                            <td style="border: 2px solid black; font-weight: 900; color: black; background: #bec2f5 !important; font-size: 18px !important;" colspan="4"><strong style="font-weight: 900; color: black;"><?= _lang($__language,'profit_loss_statement__thead_title_purchase'); ?>&nbsp;<?= $row['info']['name']; ?></strong></td>
                            <td style="border: 2px solid black; font-weight: 900; color: black; background: #ffe76f !important; font-size: 18px !important;" colspan="3"><strong style="font-weight: 900; color: black;"><?= _lang($__language,'profit_loss_statement__thead_title_sale'); ?>&nbsp; <?= $row['info']['name']; ?></strong></td>
                            <td style="border: 2px solid black; font-weight: 900; color: black; background: #ffa45b !important;" rowspan="2"><strong style="font-weight: 900; color: black;"><?= _lang($__language,'profit_loss_statement__thead_title_all_currency_balance'); ?></strong></td>
                            <td style="border: 2px solid black; font-weight: 900; color: black; background: #ffa45b !important;" rowspan="2"><strong style="font-weight: 900; color: black;"><?= _lang($__language,'profit_loss_statement__thead_title_average_rate'); ?></strong></td>
                            <td style="border: 2px solid black; font-weight: 900; color: black; background: #ffa45b !important;" rowspan="2"><strong style="font-weight: 900; color: black;"><?= $row['info']['name']; ?>&nbsp; <?= _lang($__language,'profit_loss_statement__thead_title_usd_balance'); ?></strong></td>
                            <td style="border: 2px solid black; font-weight: 900; color: black; background: #ffa45b !important;" rowspan="2"><strong style="font-weight: 900; color: black;"><?= _lang($__language,'profit_loss_statement__thead_title_profit_loss'); ?></strong></td>
                        </tr>
                        <tr>
                            <td style="border: 2px solid black; background: #ffa45b !important;"><strong><?= _lang($__language,'profit_loss_statement__thead_purchase_currency'); ?></strong></td>
                            <td style="border: 2px solid black; background: #ffa45b !important;"><strong><?= _lang($__language,'profit_loss_statement__thead_purchase_amount'); ?></strong></td>
                            <td style="border: 2px solid black; background: #ffa45b !important;"><strong><?= _lang($__language,'profit_loss_statement__thead_rate'); ?></strong></td>
                            <td style="border: 2px solid black; background: #ffa45b !important;"><strong><?= _lang($__language,'profit_loss_statement__thead_purchase_box_sale'); ?></strong></td>
                            <td style="border: 2px solid black; background: #ffa45b !important;"><strong><?= _lang($__language,'profit_loss_statement__thead_sale_box_sale'); ?></strong></td>
                            <td style="border: 2px solid black; background: #ffa45b !important;"><strong><?= _lang($__language,'profit_loss_statement__thead_rate'); ?></strong></td>
                            <td style="border: 2px solid black; background: #ffa45b !important;"><strong><?= _lang($__language,'profit_loss_statement__thead_sale_box_purchase'); ?></strong></td>
                        </tr>
                        <?php foreach($row['compared'] as $inner_row){
                            if(!empty($inner_row)){
                                if(empty($inner_row['inner_info']['profit_loss']))
                                {
                                    $inner_row['inner_info']['profit_loss'] = 0;
                                }
                                $purchase_url = $inner_row['inner_info']['purchase_url'];
                                $sale_url = $inner_row['inner_info']['sale_url'];
                        ?>
                            <tr style="min-height: 20px; height: 20px;">
                                <td style="font-size: 12px !important; border: 2px solid black; width: 9.1%;"><?= $inner_row['inner_info']['name']; ?></td>
                                <td class="cs-purchase" style="font-size: 12px !important; border: 2px solid black; width: 9.1%;"><a style="font-weight: 900 !important; text-decoration: none !important; color: <?= text_color_code($inner_row['inner_info']['p_box_currency_purchases']); ?>" target="_blank" href="<?= $purchase_url; ?>"><?= number_format($inner_row['inner_info']['p_box_currency_purchases'],2); ?></a></td>
                                <td style="font-size: 12px !important; border: 2px solid black; width: 9.1%; color: <?= text_color_code($inner_row['inner_info']['p_box_currency_rate']); ?>"><a style="color: black !important; text-decoration: none !important;" target="_blank" href="<?= $purchase_url; ?>"><?= number_format($inner_row['inner_info']['p_box_currency_rate'],2); ?></a></td>
                                <td style="font-size: 12px !important; border: 2px solid black; width: 9.1%; color: <?= text_color_code($inner_row['inner_info']['p_box_currency_sales']); ?>"><a style="font-weight: 900 !important; text-decoration: none !important; color: <?= text_color_code($inner_row['inner_info']['p_box_currency_sales']); ?>" target="_blank" href="<?= $purchase_url; ?>"><?= number_format($inner_row['inner_info']['p_box_currency_sales'],2); ?></a></td>
                                <td class="cs-sale" style="font-size: 12px !important; border: 2px solid black; width: 9.1%; color: <?= text_color_code($inner_row['inner_info']['s_box_currency_sales']); ?>"><a style="font-weight: 900 !important; text-decoration: none !important; color: <?= text_color_code($inner_row['inner_info']['s_box_currency_sales']); ?>" target="_blank" href="<?= $sale_url; ?>"><?= number_format($inner_row['inner_info']['s_box_currency_sales'],2); ?></a></td>
                                <td style="font-size: 12px !important; border: 2px solid black; width: 9.1%;"><a style="color: black !important; text-decoration: none !important;" target="_blank" href="<?= $sale_url; ?>"><?= number_format($inner_row['inner_info']['s_box_currency_rate'],2); ?></a></td>
                                <td style="font-size: 12px !important; border: 2px solid black; width: 9.1%;"><a style="font-weight: 900 !important; text-decoration: none !important; color: <?= text_color_code($inner_row['inner_info']['s_box_currency_purchases']); ?>" target="_blank" href="<?= $sale_url; ?>"><?= number_format($inner_row['inner_info']['s_box_currency_purchases'],2); ?></a></td>
                                <td class="cs-cr-balance" style="font-size: 12px !important; border: 2px solid black; width: 9.1%; color: <?= text_color_code($inner_row['inner_info']['currency_all_balance']); ?>"><?= number_format($inner_row['inner_info']['currency_all_balance'],2); ?></td>
                                <td class="cs-avg-rate" style="font-size: 12px !important; border: 2px solid black; width: 9.1%;"><input type="text" value="<?= number_format($inner_row['inner_info']['balance_box_currency_rate'],4); ?>" style="border:none; background:transparent; width:100px; text-align:center; outline:none;"></td>
                                <td class="cs-usd-balance" style="font-size: 12px !important; border: 2px solid black; width: 9.1%; color: <?= text_color_code($inner_row['inner_info']['balance_of_usd']); ?>"><?= number_format($inner_row['inner_info']['balance_of_usd'],2); ?></td>
                                <td class="cs-tawan" style="font-size: 12px !important; border: 2px solid black; width: 9%; color: <?= text_color_code($inner_row['inner_info']['profit_loss']); ?>"><?= number_format($inner_row['inner_info']['profit_loss'],2); ?></td>
                            </tr>
                        <?php }} ?>

                        <tr>
                            <td style="border: 2px solid black;"><strong></strong></td>
                            <td style="border: 2px solid black; background: #fff0c3 !important; color: <?= text_color_code($row['totals']['total_currency_purchases']); ?>"><strong><?= number_format($row['totals']['total_currency_purchases'],2); ?></strong></td>
                            <td style="border: 2px solid black;"><strong></strong></td>
                            <td style="border: 2px solid black;"><strong></strong></td>
                            <td style="border: 2px solid black; background: #fff0c3 !important; color: <?= text_color_code($row['totals']['total_currency_sales']); ?>"><strong><?= number_format($row['totals']['total_currency_sales'],2); ?></strong></td>
                            <td style="border: 2px solid black;"><strong></strong></td>
                            <td style="border: 2px solid black;"><strong></strong></td>
                            <td style="border: 2px solid black;"><strong></strong></td>
                            <td style="border: 2px solid black;"><strong></strong></td>
                            <td class="cs-cr-usd-total" style="border: 2px solid black; background: #fff0c3 !important; color: <?= text_color_code($row['totals']['total_currency_balance_usd']); ?>"><strong><?= number_format($row['totals']['total_currency_balance_usd'],2); ?></strong></td>
                            <td class="cs-cr-tawan-total" style="border: 2px solid black; background: #fff0c3 !important; color: <?= text_color_code($row['totals']['total_currency_profit_loss']); ?>"><strong><?= number_format($row['totals']['total_currency_profit_loss'],2); ?></strong></td>
                        </tr>
                    </table>
                    <?php $i++; } ?>





                
            <!--end::Row-->
            
            <!--end::Dashboard-->
        </div>
        <!--end::Container-->
    </div>
    <!--end::Entry-->
</div>
<!--end::Content-->