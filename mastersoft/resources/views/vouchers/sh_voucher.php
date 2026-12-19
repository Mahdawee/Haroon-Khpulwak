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
    <div class="container-fluid">
        <!-- begin::Card-->
        <div class="card card-custom overflow-hidden">
            <div class="card-body p-0" style="padding: 0.5rem 0.5rem !important;">
                <!-- begin: Invoice-->
                <!-- begin: Invoice header-->
                <div class="col-md-12">
                    <a href="<?= url('/sent_hawala'); ?>" class="btn btn-danger x-btn" style="float: left; width: 100px; margin: 2px; text-decoration: none; border: 1px solid #F64E60; background: #F64E60; color: #fff; display: block; width: 5%; padding: 10px 20px; text-align: center; border-radius: 5px; font-weight: 700;">Close</a>
                    <a href="javascript:void(0)" class="btn btn-warning x-btn" onclick="window.print()" style="float: left; width: 100px; margin: 2px;  text-decoration: none; border: 1px solid #efac4d; background: #efac4d; color: #fff; display: block; width: 5%; padding: 10px 20px; text-align: center; border-radius: 5px; font-weight: 700;">Print</a>
                </div>
                <div class="row" style="margin-top: 6px;">
                    <div class="col-md-12 text-center" style="text-align: center;">
                        <img style="width: 100%;" src="<?php echo get_branch_voucher(); ?>" alt="banner" />
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12">
                        <table style="width: 100%;">
                            <tr>
                                <td><strong><?= _lang($__language,'sent_hawala__voucher_customer_name'); ?>:</strong>&nbsp;&nbsp;&nbsp; <span class="tb-head-span"><?= ucfirst($customer['firstname'])." ".ucfirst($customer['lastname']);?> <?= $customer['account']; ?></span></td>
                                <td style="text-align: <?php if($app_direction == 'rtl'){echo "left";}else{echo "right";}?>;"><strong><?= _lang($__language,'sent_hawala__voucher_date'); ?>:</strong>&nbsp;&nbsp;&nbsp; <span class="tb-head-span"><?php echo persion_date(date("Y-m-d",strtotime($sent_hawala['created_at'])))." | ". date("Y-m-d",strtotime($sent_hawala['created_at'])).' '.date('h:i:s a'); ?></span></td>
                            </tr>
                        </table>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-12 text-center" style="text-align: center;">
                        <h3 class="font-weight-boldest mb-10"><?= _lang($__language,'sent_hawala__voucher_title'); ?></h3>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-12">
                        <table class="table table-bordered" style="width: 100%;">
                            <?php if($sent_hawala['hawala_is_rate'] == 'simple'){?>
                                <tr class="tr-border" style="border: 2px solid black !important;">
                                    <td style="border: 2px solid black !important; width: 50%;"><strong><?= _lang($__language,'sent_hawala__voucher_thead_hawala_number'); ?></strong></td>
                                    <td style="border: 2px solid black !important; width: 50%;"><strong><?php echo $sent_hawala['hawala_num']; ?></strong></td>
                                </tr>
                                <tr class="tr-border" style="border: 2px solid black !important;">
                                    <td style="border: 2px solid black !important; width: 50%;"><strong><?= _lang($__language,'sent_hawala__voucher_thead_sender'); ?></strong></td>
                                    <td style="border: 2px solid black !important; width: 50%;"><strong><?= $sent_hawala['sender_name']; ?></strong></td>
                                </tr>
                                <tr class="tr-border" style="border: 2px solid black !important;">
                                    <td style="border: 2px solid black !important; width: 50%;"><strong><?= _lang($__language,'sent_hawala__voucher_thead_receiver'); ?></strong></td>
                                    <td style="border: 2px solid black !important; width: 50%;"><strong><?= $sent_hawala['reciever_name']; ?></strong></td>
                                </tr>
                                <tr class="tr-border" style="border: 2px solid black !important;">
                                    <td style="border: 2px solid black !important; width: 50%;"><strong><?= _lang($__language,'sent_hawala__voucher_thead_currency'); ?></strong></td>
                                    <td style="border: 2px solid black !important; width: 50%;"><strong><?= currency_symbol($sent_hawala['send_currency']); ?></strong></td>
                                </tr>
                                <tr class="tr-border" style="border: 2px solid black !important;">
                                    <td style="border: 2px solid black !important; width: 50%;"><strong><?= _lang($__language,'sent_hawala__voucher_thead_amount'); ?></strong></td>
                                    <td style="border: 2px solid black !important; width: 50%;"><strong><?= currency_symbol($sent_hawala['send_currency']).' '.$sent_hawala['send_amount']; ?></strong></td>
                                </tr>
                                <tr class="tr-border" style="border: 2px solid black !important;">
                                    <td style="border: 2px solid black !important; width: 50%;"><strong><?= _lang($__language,'sent_hawala__voucher_thead_commission'); ?></strong></td>
                                    <td style="border: 2px solid black !important; width: 50%;"><strong><?= currency_symbol($sent_hawala['credit_commission_currency'])." ".$sent_hawala['credit_commission']; ?></strong></td>
                                </tr>
                                <?php
                                    $to_account_name = null;
                                    $phone = null;
                                    $address = null;
                                    if(!empty($sent_hawala['to_account']))
                                    {
                                        $to_account_data = fetch_table_where('customers','uid',$sent_hawala['to_account'],true);
                                        $to_account_firstname = isset($to_account_data['firstname']) ? $to_account_data['firstname'] : null;
                                        $to_account_lastname = isset($to_account_data['lastname']) ? $to_account_data['lastname'] : null;
                                        $to_account_account = isset($to_account_data['account']) ? $to_account_data['account'] : null;
                                        $phone = isset($to_account_data['phone']) ? $to_account_data['phone'] : null;
                                        $address = isset($to_account_data['address']) ? $to_account_data['address'] : null;
                                        $to_account_name = $to_account_firstname.' '.$to_account_lastname.' '.$to_account_account;
                                    }
                                ?>

                                <tr class="tr-border" style="border: 2px solid black !important;">
                                    <td style="border: 2px solid black !important; width: 50%;"><strong><?= _lang($__language,'sent_hawala__voucher_thead_to_account'); ?></strong></td>
                                    <td style="border: 2px solid black !important; width: 50%;"><strong><?= $to_account_name; ?></strong></td>
                                </tr>

                                <tr class="tr-border" style="border: 2px solid black !important;">
                                    <td style="border: 2px solid black !important; width: 50%;"><strong><?= _lang($__language,'sent_hawala__voucher_thead_phone'); ?></strong></td>
                                    <td style="border: 2px solid black !important; width: 50%;"><strong><?= $phone; ?></strong></td>
                                </tr>

                                <tr class="tr-border" style="border: 2px solid black !important;">
                                    <td style="border: 2px solid black !important; width: 50%;"><strong><?= _lang($__language,'sent_hawala__voucher_thead_address'); ?></strong></td>
                                    <td style="border: 2px solid black !important; width: 50%;"><strong><?= $address; ?></strong></td>
                                </tr>
                                <tr class="tr-border" style="border: 2px solid black !important;">
                                    <td style="border: 2px solid black !important; width: 50%;"><strong><?= _lang($__language,'sent_hawala__voucher_thead_details'); ?></strong></td>
                                    <td style="border: 2px solid black !important; width: 50%;"><strong><?= $sent_hawala['description']; ?></strong></td>
                                </tr>
                            <?php }else{?>
                                <tr class="tr-border" style="border: 2px solid black !important;">
                                    <td style="border: 2px solid black !important; width: 50%;"><strong><?= _lang($__language,'sent_hawala__voucher_thead_hawala_number'); ?></strong></td>
                                    <td style="border: 2px solid black !important; width: 50%;"><strong><?php echo $sent_hawala['hawala_num']; ?></strong></td>
                                </tr>
                                <tr class="tr-border" style="border: 2px solid black !important;">
                                    <td style="border: 2px solid black !important; width: 50%;"><strong><?= _lang($__language,'sent_hawala__voucher_thead_sender'); ?></strong></td>
                                    <td style="border: 2px solid black !important; width: 50%;"><strong><?= $sent_hawala['sender_name']; ?></strong></td>
                                </tr>
                                <tr class="tr-border" style="border: 2px solid black !important;">
                                    <td style="border: 2px solid black !important; width: 50%;"><strong><?= _lang($__language,'sent_hawala__voucher_thead_receiver'); ?></strong></td>
                                    <td style="border: 2px solid black !important; width: 50%;"><strong><?= $sent_hawala['reciever_name']; ?></strong></td>
                                </tr>
                                <tr class="tr-border" style="border: 2px solid black !important; display: none;">
                                    <td style="border: 2px solid black !important; width: 50%;"><strong><?= _lang($__language,'sent_hawala__voucher_thead_send_currency'); ?></strong></td>
                                    <td style="border: 2px solid black !important; width: 50%;"><strong><?= currency_symbol($sent_hawala['send_currency']); ?></strong></td>
                                </tr>
                                <tr class="tr-border" style="border: 2px solid black !important;">
                                    <td style="border: 2px solid black !important; width: 50%;"><strong><?= _lang($__language,'sent_hawala__voucher_thead_send_amount'); ?></strong></td>
                                    <td style="border: 2px solid black !important; width: 50%;">
                                        <?php
                                            $currency_details = [];
                                            if(!empty($sent_hawala['currency_details']))
                                            {
                                                $currency_details = json_decode($sent_hawala['currency_details'],true);
                                            }
                                            if(!empty($currency_details)){
                                                foreach($currency_details as $row){
                                                    if($row['formula'] == 'multiply'){$cal_sign = '*';}else{ $cal_sign = '/'; }
                                        ?>
                                            <strong style="background: #e0e0e0  !important; padding: 0px 4px;"><?= currency_symbol($row['send_currency']).''.$row['send_amount'].''.$cal_sign.''.$row['rate']; ?></strong>
                                        <?php }} ?>
                                    </td>
                                </tr>
                                <tr class="tr-border" style="border: 2px solid black !important; display: none;">
                                    <td style="border: 2px solid black !important; width: 50%;"><strong><?= _lang($__language,'sent_hawala__voucher_thead_received_currency'); ?></strong></td>
                                    <td style="border: 2px solid black !important; width: 50%;"><strong><?= currency_symbol($sent_hawala['recieved_currency']); ?></strong></td>
                                </tr>
                                <tr class="tr-border" style="border: 2px solid black !important;">
                                    <td style="border: 2px solid black !important; width: 50%;"><strong><?= _lang($__language,'sent_hawala__voucher_thead_rate'); ?></strong></td>
                                    <td style="border: 2px solid black !important; width: 50%;">
                                        <?php
                                            $currency_details = [];
                                            if(!empty($sent_hawala['currency_details']))
                                            {
                                                $currency_details = json_decode($sent_hawala['currency_details'],true);
                                            }
                                            if(!empty($currency_details)){
                                                foreach($currency_details as $row){
                                                    if($row['formula'] == 'multiply'){$cal_sign = '*';}else{ $cal_sign = '/'; }
                                        ?>
                                            <strong style="background: #e0e0e0  !important; padding: 0px 4px;"><?= $row['rate']; ?></strong>
                                        <?php }} ?>
                                    </td>
                                </tr>
                                <tr class="tr-border" style="border: 2px solid black !important;">
                                    <td style="border: 2px solid black !important; width: 50%;"><strong><?= _lang($__language,'sent_hawala__voucher_thead_received_amount'); ?></strong></td>
                                    <td style="border: 2px solid black !important; width: 50%;"><strong><?= currency_symbol($sent_hawala['recieved_currency']).' '.$sent_hawala['recieved_amount']; ?></strong></td>
                                </tr>
                                <tr class="tr-border" style="border: 2px solid black !important;">
                                    <td style="border: 2px solid black !important; width: 50%;"><strong><?= _lang($__language,'sent_hawala__voucher_thead_commission'); ?></strong></td>
                                    <td style="border: 2px solid black !important; width: 50%;"><strong><?= currency_symbol($sent_hawala['credit_commission_currency'])." ".$sent_hawala['credit_commission']; ?></strong></td>
                                </tr>

                                <?php
                                    $to_account_name = null;
                                    $phone = null;
                                    $address = null;
                                    if(!empty($sent_hawala['to_account']))
                                    {
                                        $to_account_data = fetch_table_where('customers','uid',$sent_hawala['to_account'],true);
                                        $to_account_firstname = isset($to_account_data['firstname']) ? $to_account_data['firstname'] : null;
                                        $to_account_lastname = isset($to_account_data['lastname']) ? $to_account_data['lastname'] : null;
                                        $to_account_account = isset($to_account_data['account']) ? $to_account_data['account'] : null;
                                        $phone = isset($to_account_data['phone']) ? $to_account_data['phone'] : null;
                                        $address = isset($to_account_data['address']) ? $to_account_data['address'] : null;
                                        $to_account_name = $to_account_firstname.' '.$to_account_lastname.' '.$to_account_account;
                                    }
                                ?>

                                <tr class="tr-border" style="border: 2px solid black !important;">
                                    <td style="border: 2px solid black !important; width: 50%;"><strong><?= _lang($__language,'sent_hawala__voucher_thead_to_account'); ?></strong></td>
                                    <td style="border: 2px solid black !important; width: 50%;"><strong><?= $to_account_name; ?></strong></td>
                                </tr>

                                <tr class="tr-border" style="border: 2px solid black !important;">
                                    <td style="border: 2px solid black !important; width: 50%;"><strong><?= _lang($__language,'sent_hawala__voucher_thead_phone'); ?></strong></td>
                                    <td style="border: 2px solid black !important; width: 50%;"><strong><?= $phone; ?></strong></td>
                                </tr>

                                <tr class="tr-border" style="border: 2px solid black !important;">
                                    <td style="border: 2px solid black !important; width: 50%;"><strong><?= _lang($__language,'sent_hawala__voucher_thead_address'); ?></strong></td>
                                    <td style="border: 2px solid black !important; width: 50%;"><strong><?= $address; ?></strong></td>
                                </tr>

                                <tr class="tr-border" style="border: 2px solid black !important;">
                                    <td style="border: 2px solid black !important; width: 50%;"><strong><?= _lang($__language,'sent_hawala__voucher_thead_details'); ?></strong></td>
                                    <td style="border: 2px solid black !important; width: 50%;"><strong><?= $sent_hawala['description']; ?></strong></td>
                                </tr>
                            <?php } ?>
                        </table>
                    </div>
                </div>
                
                <textarea class="form-control" style="border: none; width: 100%; padding: 5px;" placeholder="<?= _lang($__language,'sent_hawala__voucher_write_note_placeholder'); ?>"></textarea>
                
                <?php
                    $branch_data = fetch_table_where('branches','uid',user_branch_id(),true);
                ?>
                
                
                <div class="row">
                    <div class="col-md-12 text-center" style="margin-bottom: 30px; text-align: center;">
                        <p style="text-align: center; margin-bottom: 0px; font-size: 13px;"><strong><?= $branch_data['address']; ?></strong></p>
                        <p style="text-align: center; margin-bottom: 0px; font-size: 13px;"><strong> <?= _lang($__language,'sent_hawala__voucher_phone_numbers'); ?> <?= $branch_data['phone_1']; ?> - <?= $branch_data['phone_2']; ?> - <?= $branch_data['phone_3']; ?></strong></p>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-12 mt-8">
                        <table style="width: 100%;">
                            <tr>
                                <td><strong><?= _lang($__language,'sent_hawala__voucher_customer_signature'); ?></strong>&nbsp;&nbsp;&nbsp; ____________</td>
                                <td style="text-align: <?php if($app_direction == 'rtl'){echo "left";}else{echo "right";}?>;"><strong><?= _lang($__language,'sent_hawala__voucher_company_signature'); ?></strong>&nbsp;&nbsp;&nbsp; ____________</td>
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
