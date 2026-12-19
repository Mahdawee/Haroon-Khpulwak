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
                            <h1 class="text-center"><?= _lang($__language,'micro_balance_sheet__title'); ?></h1>
                            <div class="table-responsive" style="margin-top: 10px;">
                                <input type="hidden" class="balance-profit-text" value="<?= _lang($__language,'micro_balance_sheet__thead_title_you_are_in_profit'); ?>">
                                <input type="hidden" class="balance-loss-text" value="<?= _lang($__language,'micro_balance_sheet__thead_title_you_are_in_loss'); ?>">
                                <table class="table table-bordered">
                                    <thead>
                                        <tr class="text-center">
                                            <th colspan="5" style="background: #ededed !important; font-size: 18px;"><?= _lang($__language,'micro_balance_sheet__thead_title_debits'); ?></th>
                                            <th colspan="3" style="background: #ededed !important; font-size: 18px;"><?= _lang($__language,'micro_balance_sheet__thead_title_credits'); ?></th>
                                        </tr>
                                        <tr class="text-center">
                                            <th style="background: #f4f45d !important; font-size: 15px !important;"><?= _lang($__language,'micro_balance_sheet__thead_title_formula'); ?></th>
                                            <th style="background: #f4f45d !important; font-size: 15px !important;"><?= _lang($__language,'micro_balance_sheet__thead_title_rate'); ?></th>
                                            <th style="background: #f4f45d !important; font-size: 15px !important;"><?= _lang($__language,'micro_balance_sheet__thead_title_currency'); ?></th>
                                            <th style="background: #f4f45d !important; font-size: 15px !important;"><?= _lang($__language,'micro_balance_sheet__thead_title_amount'); ?></th>
                                            <th style="background: #f4f45d !important; font-size: 15px !important;"><?= _lang($__language,'micro_balance_sheet__thead_title_exchanged'); ?></th>
                                            <th style="background: #f4f45d !important; font-size: 15px !important;"><?= _lang($__language,'micro_balance_sheet__thead_title_currency'); ?></th>
                                            <th style="background: #f4f45d !important; font-size: 15px !important;"><?= _lang($__language,'micro_balance_sheet__thead_title_amount'); ?></th>
                                            <th style="background: #f4f45d !important; font-size: 15px !important;"><?= _lang($__language,'micro_balance_sheet__thead_title_exchanged'); ?></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach($currencies as $row){
                                            $_customer_debits = isset($pageDate['customer_balances'][$row['uid']]['debits']) ? array_sum($pageDate['customer_balances'][$row['uid']]['debits']) : 0;
                                            $_customer_credits = isset($pageDate['customer_balances'][$row['uid']]['credits']) ? array_sum($pageDate['customer_balances'][$row['uid']]['credits']) : 0;
                                            // $_cash = isset($pageDate['safe'][$row['uid']]) ? $pageDate['safe'][$row['uid']] : 0;
                                            // $_hawala = isset($pageDate['hawala'][$row['uid']]) ? $pageDate['hawala'][$row['uid']] : 0;
                                        ?>
                                            <tr class="text-center micro-balance-self-tr">
                                                <td style="background: #e5ced6de !important; font-weight: 900;">
                                                    <div class="radio-inline">
                                                        <label class="radio radio-success">
                                                        <input type="radio" name="formula_type_accounts_<?php echo $row['uid'];?>" id="formula_type_accounts_multiply_<?php echo $row['uid']; ?>" data-type="micro_accounts_formula" data-currency="<?php echo $row['uid'];?>" class="accounts_row_formula" value="multiply" <?php if($row['micro_accounts_formula'] == 'multiply'){echo "checked";}?>>
                                                        <span></span>(*)</label>
                                                        <label class="radio radio-danger">
                                                        <input type="radio" name="formula_type_accounts_<?php echo $row['uid'];?>" id="formula_type_accounts_divide_<?php echo $row['uid']; ?>" data-type="micro_accounts_formula" data-currency="<?php echo $row['uid'];?>" class="accounts_row_formula" value="divide" <?php if($row['micro_accounts_formula'] == 'divide'){echo "checked";}?>>
                                                        <span></span>(/)</label>
                                                    </div>
                                                </td>
                                                <td style="background: #e5ced6de !important; font-weight: 900;">
                                                    <input type="text" name="accounts_row_input" style="width: 80px;" value="<?= $row['micro_accounts_rate']; ?>" data-type-name="micro_accounts_rate" data-currency="<?php echo $row['uid']; ?>" data-debits="<?= $_customer_debits; ?>" data-credits="<?= $_customer_credits; ?>"  data-exchange-debits="" data-exchange-credits="">
                                                </td>
                                                <td style="background: #e5ced6de !important; font-weight: 900;"><?= _lang($__language,'micro_balance_sheet__thead_title_account').' - '.$row['name']; ?></td>
                                                <td style="background: #e5ced6de !important; font-weight: 900;"><?= amount_number_format($_customer_debits); ?></td>
                                                <td style="background: #e5ced6de !important; font-weight: 900;" class="exchange_debits"></td>
                                                <td style="background: #e5ced6de !important; font-weight: 900;"><?= _lang($__language,'micro_balance_sheet__thead_title_account').' - '.$row['name']; ?></td>
                                                <td style="background: #e5ced6de !important; font-weight: 900;"><?= amount_number_format($_customer_credits); ?></td>
                                                <td style="background: #e5ced6de !important; font-weight: 900;" class="exchange_credits"></td>
                                            </tr>
                                        <?php } ?>

                                        <?php foreach($currencies as $row){
                                            $_cash = isset($pageDate['safe'][$row['uid']]) ? $pageDate['safe'][$row['uid']] : 0;
                                            $_hawala = isset($pageDate['hawala'][$row['uid']]) ? $pageDate['hawala'][$row['uid']] : 0;
                                            $_hawala_channel = isset($pageDate['hawala_channel'][$row['uid']]) ? $pageDate['hawala_channel'][$row['uid']] : 0;
                                            $_cash = $_cash + $_hawala;
                                        ?>
                                            <tr class="text-center micro-balance-self-tr">
                                                <td style="background: #cbe5ac !important; font-weight: 900;">
                                                    <div class="radio-inline">
                                                        <label class="radio radio-success">
                                                        <input type="radio" name="formula_type_cash_<?php echo $row['uid'];?>" id="formula_type_cash_multiply_<?php echo $row['uid']; ?>" data-type="micro_cash_formula" data-currency="<?php echo $row['uid'];?>" class="accounts_row_formula" value="multiply" <?php if($row['micro_cash_formula'] == 'multiply'){echo "checked";}?>>
                                                        <span></span>(*)</label>
                                                        <label class="radio radio-danger">
                                                        <input type="radio" name="formula_type_cash_<?php echo $row['uid'];?>" id="formula_type_cash_divide_<?php echo $row['uid']; ?>" data-type="micro_cash_formula" data-currency="<?php echo $row['uid'];?>" class="accounts_row_formula" value="divide" <?php if($row['micro_cash_formula'] == 'divide'){echo "checked";}?>>
                                                        <span></span>(/)</label>
                                                    </div>
                                                </td>
                                                <td style="background: #cbe5ac !important; font-weight: 900;">
                                                    <input type="text" name="accounts_row_input" style="width: 80px;" data-type-name="micro_cash_rate" value="<?= $row['micro_cash_rate']; ?>" data-currency="<?php echo $row['uid']; ?>" data-debits="<?= $_cash; ?>" data-credits="<?= $_hawala; ?>" data-exchange-debits="" data-exchange-credits="">
                                                </td>
                                                <td style="background: #cbe5ac !important; font-weight: 900;"><?= _lang($__language,'micro_balance_sheet__thead_title_cash').' - '.$row['name']; ?></td>
                                                <td style="background: #cbe5ac !important; font-weight: 900;"><?= amount_number_format($_cash); ?></td>
                                                <td style="background: #cbe5ac !important; font-weight: 900;" class="exchange_debits"></td>
                                                <td style="background: #cbe5ac !important; font-weight: 900;"><?= _lang($__language,'micro_balance_sheet__thead_title_hawala').' - '.$row['name']; ?></td>
                                                <td style="background: #cbe5ac !important; font-weight: 900;"><?= amount_number_format($_hawala); ?></td>
                                                <td style="background: #cbe5ac !important; font-weight: 900;" class="exchange_credits"></td>
                                            </tr>
                                        <?php } ?>
                                        <tr>
                                            <td  style="background: #ededed !important; font-weight: 900; font-size: 15px;" colspan="2"><?= _lang($__language,'micro_balance_sheet__thead_title_total_debits'); ?></td>
                                            <td style="background: #ededed !important; font-weight: 900; font-size: 15px;"  colspan="3" class="total_debits_td"></td>
                                            <td style="background: #ededed !important; font-weight: 900; font-size: 15px;"  ><?= _lang($__language,'micro_balance_sheet__thead_title_total_credits'); ?></td>
                                            <td style="background: #ededed !important; font-weight: 900; font-size: 15px;"  colspan="2" class="total_credits_td"></td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                            <div class="row mt-5">
                                <div class="col-md-12 text-center">
                                    <div class="balance-col p-2" style="width: 50%; margin: 0 auto;">
                                        <span class="profit-loss-text" style="font-size: 20px; color: #fff; font-weight: 900;"></span>&nbsp;&nbsp;<span class="balance" style="font-size: 20px; color: #fff; font-weight: 700;"></span>
                                    </div>
                                </div>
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

<script type="text/javascript">
    $(document).ready(function()
    {
        calculate_micro_balance_sheet_amounts();
    });
</script>