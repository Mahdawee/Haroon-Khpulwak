<?php
$today_date = get_true_date($date_filter);
$yesterday_date = date("Y-m-d", strtotime($today_date . ' -1 day '));
$table_currencies_span = 1;
$table_records_currencies_span = 1;
$currencies_count = count($currencies);
if($currencies_count > 0){$table_currencies_span = $currencies_count * 2; $table_records_currencies_span = $currencies_count;}
?>



<!-- daily transactions top table -->
<table class="table table-bordered">
    <!-- yesteday cash rows -->
    <tr class="text-center">
        <th colspan="<?= $table_currencies_span; ?>" style="padding: 2px !important; color: #000; border-color: #000 !important; font-size: 12px !important; font-weight: 900 !important; background: #d9d8d8 !important;"><?= _lang($__language,'roznamcha_daily_transactions__listing_cash_thead_yesterday_cash').' ('.display_true_date($yesterday_date).')'; ?></th>
    </tr>
    <tr class="text-center">
        <?php foreach($currencies as $crow){?>
            <td colspan="2" style="padding: 2px !important; color: #000; border-color: #000 !important; font-size: 12px !important; font-weight: 900 !important;"><?= $crow['name']; ?></td>
        <?php } ?>
    </tr>
    <tr class="text-center">
        <?php foreach($currencies as $crow){
            $yesterday_currency_safe = isset($safe_details['safe_yesterday'][$crow['uid']]) ? $safe_details['safe_yesterday'][$crow['uid']] : 0;
            $yesterday_currency_hawala = isset($safe_details['hawala_yesterday'][$crow['uid']]) ? $safe_details['hawala_yesterday'][$crow['uid']] : 0;
            $actual_yesterday_cash = $yesterday_currency_safe + $yesterday_currency_hawala;
        ?>
            <td colspan="2" style="padding: 2px !important; color: #000; border-color: #000 !important; font-size: 12px !important; font-weight: 900 !important;">
                <?= system_amount_number_format($actual_yesterday_cash); ?>
            </td>
        <?php } ?>
    </tr>
    <!-- yesteday cash rows -->

    <!-- today debit credits rows -->
    <tr class="text-center">
        <th colspan="<?= $table_currencies_span; ?>" style="padding: 2px !important; color: #000; border-color: #000 !important; font-size: 12px !important; font-weight: 900 !important; background: #d9d8d8 !important;"><?= _lang($__language,'roznamcha_daily_transactions__listing_cash_thead_today_debit_credits').' ('.display_true_date($today_date).')'; ?></th>
    </tr>
    <tr class="text-center">
        <?php foreach($currencies as $crow){?>
            <td style="padding: 2px !important; background: #d9ffd6 !important; color: #000; border-color: #000 !important; font-size: 12px !important; font-weight: 900 !important;"><?= _lang($__language,'roznamcha_daily_transactions__listing_table_title_credit').' '.$crow['name']; ?></td>
            <td style="padding: 2px !important; background: #ffd6d6 !important; color: #000; border-color: #000 !important; font-size: 12px !important; font-weight: 900 !important;"><?= _lang($__language,'roznamcha_daily_transactions__listing_table_title_debit').' '.$crow['name']; ?></td>
        <?php } ?>
    </tr>
    <tr class="text-center">
        <?php foreach($currencies as $crow){
            $today_safe_credits = isset($safe_details['safe_same_day'][$crow['uid']]['credit']) ? $safe_details['safe_same_day'][$crow['uid']]['credit'] : 0;
            $today_safe_debits = isset($safe_details['safe_same_day'][$crow['uid']]['debit']) ? $safe_details['safe_same_day'][$crow['uid']]['debit'] : 0;
            $today_currency_hawala = isset($safe_details['hawala_same_day'][$crow['uid']]) ? $safe_details['hawala_same_day'][$crow['uid']] : 0;
            $today_safe_credits = $today_safe_credits + $today_currency_hawala;
        ?>
            <td style="padding: 2px !important; color: #000; border-color: #000 !important; font-size: 12px !important; font-weight: 900 !important;">
                <?= system_amount_number_format($today_safe_credits); ?>
            </td>
            <td style="padding: 2px !important; color: #000; border-color: #000 !important; font-size: 12px !important; font-weight: 900 !important;">
                <?= system_amount_number_format($today_safe_debits); ?>
            </td>
        <?php } ?>
    </tr>
    <!-- today debit credits rows -->

    <!-- today cash rows -->
    <tr class="text-center">
        <th colspan="<?= $table_currencies_span; ?>" style="padding: 2px !important; color: #000; border-color: #000 !important; font-size: 12px !important; font-weight: 900 !important; background: #d9d8d8 !important;"><?= _lang($__language,'roznamcha_daily_transactions__listing_cash_thead_all_cash').' ('.display_true_date($today_date).')'; ?></th>
    </tr>
    <tr class="text-center">
        <?php foreach($currencies as $crow){?>
            <td colspan="2" style="padding: 2px !important; color: #000; border-color: #000 !important; font-size: 12px !important; font-weight: 900 !important;"><?= $crow['name']; ?></td>
        <?php } ?>
    </tr>
    <tr class="text-center">
        <?php foreach($currencies as $crow){
            $all_currency_safe = isset($safe_details['safe_overall'][$crow['uid']]) ? $safe_details['safe_overall'][$crow['uid']] : 0;
            $all_currency_hawala = isset($safe_details['hawala_overall'][$crow['uid']]) ? $safe_details['hawala_overall'][$crow['uid']] : 0;
            $actual_all_cash = $all_currency_safe + $all_currency_hawala;
        ?>
            <td colspan="2" style="padding: 2px !important; color: #000; border-color: #000 !important; font-size: 12px !important; font-weight: 900 !important;">
                <?= system_amount_number_format($actual_all_cash); ?>
            </td>
        <?php } ?>
    </tr>
    <!-- today cash rows -->
</table>
<!-- daily transactions top table -->