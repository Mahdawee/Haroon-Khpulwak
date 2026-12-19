<style type="text/css">
    h2{text-decoration: underline; color: #000 !important;}
    strong{font-size: 18px !important; color: #000 !important;}
    .tb-head-span{font-size: 15px !important; font-weight: 400 !important; color: #000 !important;}
    h5{text-decoration: underline; color: #000 !important;}
    .td-strong{font-size: 16px !important; color: #000 !important;}
    .tr-border{border: 2px solid black !important;}
    .td-border{border: 2px solid black !important; padding: 0.3rem !important;}
    h6{color: #000 !important;}
    .address-h5{color: #000 !important; text-decoration: none !important; font-size: 15px !important;}
   

    .pt-md-27, .py-md-27 { padding-top: 2rem !important; padding-bottom: 0px !important; }
    .pb-md-20, .py-md-20 {
        padding-bottom: 1rem !important;
    }

    textarea{
      // other stuff
      -moz-appearance:none;
      outline:0px none transparent;
      color: red !important;
    }

    textarea:focus, input:focus{
        outline: 0 !important;
    }

    *:focus {
        outline: 0 !important;
    }

    @media print { .x-btn{display: none !important;}}
    
</style>
<!--begin::Entry-->
<?php 
if($app_direction == 'rtl')
{
    $rtl_infor = 'dir="rtl"';
}
else
{
    $rtl_infor = '';
}
?>
<div class="d-flex flex-column-fluid" <?= $rtl_infor; ?>>
    <!--begin::Container-->
    <div class="container">
        <!-- begin::Card-->
        <div class="card card-custom overflow-hidden">
            <div class="card-body p-0" style="padding: 0.5rem 0.5rem !important;">
                <!-- begin: Invoice-->
                <!-- begin: Invoice header-->
                <div class="row" style="margin-top: 6px;">
                    <div class="col-md-12">
                        <a href="<?= url('/journal'); ?>" class="btn btn-danger x-btn" style="display:block; float: left; width: 100px; margin: 2px; text-decoration: none; border: 1px solid #F64E60; background: #F64E60; color: #fff; display: block; width: 5%; padding: 10px 20px; text-align: center; border-radius: 5px; font-weight: 700;">Close</a>
                        <a href="javascript:void(0)" class="btn btn-warning x-btn" onclick="window.print()" style="float: left; width: 100px; margin: 2px;  text-decoration: none; border: 1px solid #efac4d; background: #efac4d; color: #fff; display: block; width: 5%; padding: 10px 20px; text-align: center; border-radius: 5px; font-weight: 700;">Print</a>
                    </div>
                    <div class="col-md-12 text-center" style="text-align: center;">
                        <img style="width: 100%;" src="<?php echo get_branch_voucher(); ?>" alt="banner" />
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12">
                        <table style="width: 100%;">
                            <tr>
                                <td><strong><?= _lang($__language,'journal__voucher_top_customer_name'); ?></strong>&nbsp;&nbsp;&nbsp;  </strong> <span class="tb-head-span"><?= ucfirst($customer['firstname'])." ".ucfirst($customer['lastname']);?> <?= $customer['account']; ?></span></td>
                                <td style="text-align: <?php if($app_direction == 'rtl'){echo "left";}else{echo "right";}?>;"><strong><?= _lang($__language,'journal__voucher_top_date'); ?></strong>&nbsp;&nbsp;&nbsp; <span class="tb-head-span"><?php echo persion_date(date("Y-m-d",strtotime($journal['created_at'])))." | ". date("Y-m-d",strtotime($journal['created_at'])); ?></span></td>
                            </tr>
                        </table>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-12 text-center" style="text-align: center;">
                        <h3 class="font-weight-boldest mb-10"><?= _lang($__language,'journal__voucher_top_title'); ?></h3>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-12">
                        <table class="table table-bordered" style="width: 100%;">
                            <tr class="tr-border" style="border: 2px solid black !important;">
                                <td class="td-border" style="border: 2px solid black !important; width: 50%;"><strong class="td-strong"><?= _lang($__language,'journal__voucher_thead_type'); ?></strong></td>
                                <?php
                                    if($journal['transaction_type'] == 'debit')
                                    {
                                        $transaction_type = _lang($__language,'journal__voucher_thead_type_debit');
                                    }
                                    else
                                    {
                                        $transaction_type = _lang($__language,'journal__voucher_thead_type_credit');
                                    }
                                ?>
                                <td class="td-border" style="border: 2px solid black !important; width: 50%;"><strong class="td-strong"><?php echo $transaction_type; ?></strong></td>
                            </tr>
                            <?php if($journal['journal_type'] == 'simple'){
                                if($journal['transaction_type'] == 'debit')
                                { 
                                    $currency_simple = currency_symbol($journal['paid_currency']);
                                    $amount_simple = currency_symbol($journal['paid_currency'])." ".$journal['paid_amount']; 
                                }
                                else
                                { 
                                    $currency_simple = currency_symbol($journal['recieved_currency']);
                                    $amount_simple = currency_symbol($journal['recieved_currency'])." ".$journal['recieved_amount'];
                                }
                            ?>
                                <tr class="tr-border" style="border: 2px solid black !important;">
                                    <td class="td-border" style="border: 2px solid black !important; width: 50%;"><strong class="td-strong"><?= _lang($__language,'journal__voucher_thead_currency'); ?></strong></td>
                                    <td class="td-border" style="border: 2px solid black !important; width: 50%;"><strong class="td-strong"><?= $currency_simple; ?></strong></td>
                                </tr>
                                <tr class="tr-border" style="border: 2px solid black !important;">
                                    <td class="td-border" style="border: 2px solid black !important; width: 50%;"><strong class="td-strong"><?= _lang($__language,'journal__voucher_thead_amount'); ?></strong></td>
                                    <td class="td-border" style="border: 2px solid black !important; width: 50%;"><strong class="td-strong"><?= $amount_simple; ?></strong></td>
                                </tr>
                                <tr class="tr-border" style="border: 2px solid black !important;">
                                    <td class="td-border" style="border: 2px solid black !important; width: 50%;"><strong class="td-strong"><?= _lang($__language,'journal__voucher_thead_details'); ?></strong></td>
                                    <td class="td-border" style="border: 2px solid black !important; width: 50%;"><strong class="td-strong"><?= $journal['description']; ?></strong></td>
                                </tr>
                            <?php } else{?>
                                <tr class="tr-border" style="border: 2px solid black !important;">
                                    <td class="td-border" style="border: 2px solid black !important; width: 50%;"><strong class="td-strong"><?= _lang($__language,'journal__voucher_thead_paid_currency'); ?></strong></td>
                                    <td class="td-border" style="border: 2px solid black !important; width: 50%;"><strong class="td-strong"><?= currency_symbol($journal['paid_currency']); ?></strong></td>
                                </tr>
                                <tr class="tr-border" style="border: 2px solid black !important;">
                                    <td class="td-border" style="border: 2px solid black !important; width: 50%;"><strong class="td-strong"><?= _lang($__language,'journal__voucher_thead_paid_amount'); ?></strong></td>
                                    <td class="td-border" style="border: 2px solid black !important; width: 50%;"><strong class="td-strong"><?= currency_symbol($journal['paid_currency'])." ".$journal['paid_amount']; ?></strong></td>
                                </tr>
                                <tr class="tr-border" style="border: 2px solid black !important;">
                                    <td class="td-border" style="border: 2px solid black !important; width: 50%;"><strong class="td-strong"><?= _lang($__language,'journal__voucher_thead_received_currency'); ?></strong></td>
                                    <td class="td-border" style="border: 2px solid black !important; width: 50%;"><strong class="td-strong"><?= currency_symbol($journal['recieved_currency']); ?></strong></td>
                                </tr>
                                <tr class="tr-border" style="border: 2px solid black !important;">
                                    <td class="td-border" style="border: 2px solid black !important; width: 50%;"><strong class="td-strong"><?= _lang($__language,'journal__voucher_thead_rate'); ?></strong></td>
                                    <td class="td-border" style="border: 2px solid black !important; width: 50%;"><strong class="td-strong"><?= $journal['rate']; ?></strong></td>
                                </tr>
                                <tr class="tr-border" style="border: 2px solid black !important;">
                                    <td class="td-border" style="border: 2px solid black !important; width: 50%;"><strong class="td-strong"><?= _lang($__language,'journal__voucher_thead_received_amount'); ?></strong></td>
                                    <td class="td-border" style="border: 2px solid black !important; width: 50%;"><strong class="td-strong"><?= currency_symbol($journal['recieved_currency'])." ".$journal['recieved_amount']; ?></strong></td>
                                </tr>
                                <tr class="tr-border" style="border: 2px solid black !important;">
                                    <td class="td-border" style="border: 2px solid black !important; width: 50%;"><strong class="td-strong"><?= _lang($__language,'journal__voucher_thead_details'); ?></strong></td>
                                    <td class="td-border" style="border: 2px solid black !important; width: 50%;"><strong class="td-strong"><?= $journal['description']; ?></strong></td>
                                </tr>                               
                            <?php } ?>
                        </table>
                    </div>
                </div>
                
                <textarea class="form-control" style="border: none; width: 100%; padding: 5px;" placeholder="<?= _lang($__language,'journal__voucher_note_placeholder'); ?>"></textarea>
                <?php
                    $branch_data = fetch_table_where('branches','uid',user_branch_id(),true);
                ?>
                
                <div class="row">
                    <div class="col-md-12 text-center" style="margin-bottom: 30px; text-align: center;">
                        <p style="text-align: center; margin-bottom: 0px; font-size: 13px;"><strong><?= $branch_data['address']; ?></strong></p>
                        <p style="text-align: center; margin-bottom: 0px; font-size: 13px;"><strong> <?= _lang($__language,'journal__voucher_mobile_numbers'); ?><?= $branch_data['phone_1']; ?> - <?= $branch_data['phone_2']; ?> - <?= $branch_data['phone_3']; ?></strong></p>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-12 mt-8">
                        <table style="width: 100%;">
                            <tr>
                                <td><strong><?= _lang($__language,'journal__voucher_customer_signature'); ?></strong>&nbsp;&nbsp;&nbsp; ____________</td>
                                <td style="text-align: <?php if($app_direction == 'rtl'){echo "left";}else{echo "right";}?>;"><strong><?= _lang($__language,'journal__voucher_company_signature'); ?></strong>&nbsp;&nbsp;&nbsp; ____________</td>
                            </tr>
                        </table>
                    </div>
                </div>
                


                <!-- end: Invoice body-->
                <!-- end: Invoice-->
            </div>
        </div>
        <!-- end::Card-->
    </div>
    <!--end::Container-->
</div>
<!--end::Entry-->

<!--begin::Global Theme Bundle(used by all pages)-->
<script src="<?= url('/'); ?>/assets/plugins/global/plugins.bundle.js"></script>
<script src="<?= url('/'); ?>/assets/plugins/custom/prismjs/prismjs.bundle.js"></script>
<script src="<?= url('/'); ?>/assets/js/scripts.bundle.js"></script>
<!--end::Global Theme Bundle-->

