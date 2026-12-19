<style type="text/css">
    h2{text-decoration: underline; color: #000 !important;}
    strong{font-size: 18px !important; color: #000 !important;}
    .tb-head-span{font-size: 15px !important; font-weight: 400 !important; color: #000 !important;}
    h5{text-decoration: underline; color: #000 !important;}
    .td-strong{font-size: 16px !important; color: #000 !important;}
    .tr-border{border: 2px solid black !important;}
    .td-border{border: 2px solid black !important; padding: 0.5rem !important;}
    h6{color: #000 !important;}
    .address-h5{color: #000 !important; text-decoration: none !important; font-size: 15px !important;}
    @media print { 
        .pt-md-27, .py-md-27 { padding-top: 2rem !important; }
        #kt_header_mobile{display: none !important;}
        #kt_scrolltop{display: none;}
        #kt_header{display: none;}
        #kt_wrapper{width: 100%; margin: 0 auto; padding: 0; background: #fff; }
        #kt_aside{display: none !important;}
        #kt_footer{display: none !important;}
        .pb-md-20, .py-md-20 {
            padding-bottom: 1rem !important;
        }
        
        td{font-size: 20px !important;}
        h2{text-decoration: underline; color: #000 !important;}
        strong{font-size: 23px !important; color: #000 !important;}
        .tb-head-span{font-size: 20px !important; font-weight: 400 !important; color: #000 !important;}
        h5{text-decoration: underline; font-size: 26px !important; margin-top: 12px !important; color: #000 !important;}
        .td-strong{font-size: 20px !important; color: #000 !important;}
        .tr-border{border: 2px solid black !important;}
        .td-border{border: 2px solid black !important; padding: 0.5rem !important;}
        h6{color: #000 !important; font-size: 18px !important;}
        .address-h5{color: #000 !important; text-decoration: none !important; font-size: 18px !important;}
        .print-btn{display: none !important;}
    }

    .pt-md-27, .py-md-27 { padding-top: 2rem !important; padding-bottom: 0px !important; }
    .pb-md-20, .py-md-20 {
        padding-bottom: 1rem !important;
    }
    
</style>
<!--begin::Entry-->
<div class="d-flex flex-column-fluid">
    <!--begin::Container-->
    <div class="container">
        <!-- begin::Card-->
        <div class="card card-custom overflow-hidden">
            <div class="card-body p-0" style="padding: 0.5rem 0.5rem !important;">
                <!-- begin: Invoice-->
                <!-- begin: Invoice header-->
                <div class="row" style="margin-top: 6px;">
                    <div class="col-md-12">
                        <a class="btn btn-icon btn-sm btn-bg-light btn-icon-dark btn-hover-dark print-btn" href="javascript:void(0);" onclick="window.print();"><i class="flaticon2-print"></i></a>
                    </div>
                    <div class="col-md-12 text-center">
                        <?php 
                            $branch_id = user_branch_id();
                            $branch_name = user_branch_name($branch_id);
                        ?>
                        <a href="#" class="mb-5">
                            <img style="width: 150px;" src="<?php echo url('/'); ?>/assets/images/client-logo.png" alt="" />
                        </a>
                        <h2 class="display-4 font-weight-boldest mb-10 mt-6"><?php echo $branch_name; ?></h2>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12">
                        <table style="width: 100%;">
                            <tr>
                                <td><strong>Client Name:</strong>&nbsp;&nbsp;&nbsp;  </strong> <span class="tb-head-span"><?= ucfirst($customer['firstname'])." ".ucfirst($customer['lastname']);?> <?= $customer['account']; ?></span></td>
                                <td style="text-align: right;"><strong>Date:</strong>&nbsp;&nbsp;&nbsp; <span class="tb-head-span"><?php echo persion_date(date("Y-m-d",strtotime($journal['created_at'])))." | ". date("Y-m-d",strtotime($journal['created_at'])); ?></span></td>
                            </tr>
                        </table>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-12 text-center">
                        <h5 class="font-weight-boldest mb-10">Cash Transaction Receipt</h5>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-12">
                        <table class="table table-bordered" style="width: 100%;">
                            <tr class="tr-border" style="border: 2px solid black !important;">
                                <td class="td-border" style="border: 2px solid black !important; width: 50%;"><strong class="td-strong">Transaction Type</strong></td>
                                <?php
                                    if($journal['transaction_type'] == 'debit')
                                    {
                                        $transaction_type = 'Debit';
                                    }
                                    else
                                    {
                                        $transaction_type = 'Credit';
                                    }
                                ?>
                                <td class="td-border" style="border: 2px solid black !important; width: 50%;"><strong class="td-strong"><?php echo $transaction_type; ?></strong></td>
                            </tr>
                            <?php if($journal['journal_type'] == 'simple'){
                                if($transaction_type == 'Debit')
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
                                    <td class="td-border" style="border: 2px solid black !important; width: 50%;"><strong class="td-strong">Currency</strong></td>
                                    <td class="td-border" style="border: 2px solid black !important; width: 50%;"><strong class="td-strong"><?= $currency_simple; ?></strong></td>
                                </tr>
                                <tr class="tr-border" style="border: 2px solid black !important;">
                                    <td class="td-border" style="border: 2px solid black !important; width: 50%;"><strong class="td-strong">Amount</strong></td>
                                    <td class="td-border" style="border: 2px solid black !important; width: 50%;"><strong class="td-strong"><?= $amount_simple; ?></strong></td>
                                </tr>
                                <tr class="tr-border" style="border: 2px solid black !important;">
                                    <td class="td-border" style="border: 2px solid black !important; width: 50%;"><strong class="td-strong">Description</strong></td>
                                    <td class="td-border" style="border: 2px solid black !important; width: 50%;"><strong class="td-strong"><?= $journal['description']; ?></strong></td>
                                </tr>
                            <?php } else{?>
                                <tr class="tr-border" style="border: 2px solid black !important;">
                                    <td class="td-border" style="border: 2px solid black !important; width: 50%;"><strong class="td-strong">Currency</strong></td>
                                    <td class="td-border" style="border: 2px solid black !important; width: 50%;"><strong class="td-strong"><?= currency_symbol($journal['paid_currency']); ?></strong></td>
                                </tr>
                                <tr class="tr-border" style="border: 2px solid black !important;">
                                    <td class="td-border" style="border: 2px solid black !important; width: 50%;"><strong class="td-strong">Amount</strong></td>
                                    <td class="td-border" style="border: 2px solid black !important; width: 50%;"><strong class="td-strong"><?= currency_symbol($journal['paid_currency'])." ".$journal['paid_amount']; ?></strong></td>
                                </tr>
                                <tr class="tr-border" style="border: 2px solid black !important;">
                                    <td class="td-border" style="border: 2px solid black !important; width: 50%;"><strong class="td-strong">Exchange To</strong></td>
                                    <td class="td-border" style="border: 2px solid black !important; width: 50%;"><strong class="td-strong"><?= currency_symbol($journal['recieved_currency']); ?></strong></td>
                                </tr>
                                <tr class="tr-border" style="border: 2px solid black !important;">
                                    <td class="td-border" style="border: 2px solid black !important; width: 50%;"><strong class="td-strong">Exchange Rate</strong></td>
                                    <td class="td-border" style="border: 2px solid black !important; width: 50%;"><strong class="td-strong"><?= $journal['rate']; ?></strong></td>
                                </tr>
                                <tr class="tr-border" style="border: 2px solid black !important;">
                                    <td class="td-border" style="border: 2px solid black !important; width: 50%;"><strong class="td-strong">Exchange Amount</strong></td>
                                    <td class="td-border" style="border: 2px solid black !important; width: 50%;"><strong class="td-strong"><?= currency_symbol($journal['recieved_currency'])." ".$journal['recieved_amount']; ?></strong></td>
                                </tr>
                                <tr class="tr-border" style="border: 2px solid black !important;">
                                    <td class="td-border" style="border: 2px solid black !important; width: 50%;"><strong class="td-strong">Description</strong></td>
                                    <td class="td-border" style="border: 2px solid black !important; width: 50%;"><strong class="td-strong"><?= $journal['description']; ?></strong></td>
                                </tr>                               
                            <?php } ?>
                        </table>
                    </div>
                </div>

                <div class="row" style="margin-top: 15px;">
                    <div class="col-md-12 text-center">
                        <h6 class="font-weight-boldest">Mobile: 000059950 - 395803580935 - 34530945</h6>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12 text-center">
                        <h5 class="font-weight-boldest address-h5 mb-2">Email: email@email.com</h5>
                    </div>
                </div>
                <div class="row" style="margin-bottom: 30px;">
                    <div class="col-md-12 text-center">
                        <h5 class="font-weight-boldest address-h5">Address: Office # 1, Kandahar Afghanistan</h5>
                        <h5 class="font-weight-boldest address-h5">Address: Office # 2, Kandahar Afghanistan</h5>
                        <h5 class="font-weight-boldest address-h5">Address: Office # 3, Kandahar Afghanistan</h5>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-12 mt-8">
                        <table style="width: 100%;">
                            <tr>
                                <td><strong>Client Signature</strong>&nbsp;&nbsp;&nbsp; ____________________________</td>
                                <td style="text-align: right;"><strong>Sarafy Signature:</strong>&nbsp;&nbsp;&nbsp; ____________________________</td>
                            </tr>
                        </table>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12 text-center" style="margin-top: 25px; color: #000;">
                        <p class="font-weight-bold mb-2">SarafSoft Sarafy Software - 0787692100</p>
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