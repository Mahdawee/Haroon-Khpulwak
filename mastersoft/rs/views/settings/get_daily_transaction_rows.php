<?php $sr = $daily_transactions_count + 1; foreach($_entries as $row){?>
    <tr class="text-center">
        <td style="padding: 2px !important; color: #000; border-color: #000 !important; font-size: 12px !important; font-weight: 900 !important;"><?= $sr++; ?></td>
        <td style="padding: 2px !important; color: #000; border-color: #000 !important; font-size: 12px !important; font-weight: 900 !important;"><?= $row['customer_name']; ?></td>
        <td style="padding: 2px !important; color: #000; border-color: #000 !important; font-size: 12px !important; font-weight: 900 !important;"><?= $row['description']; ?></td>
        <td style="padding: 2px !important; color: #000; border-color: #000 !important; font-size: 12px !important; font-weight: 900 !important;"><?= $row['rate']; ?></td>
        <?php foreach($currencies as $crow){ if($crow['uid'] == $row['currency']){$credit_amount = (float)$row['credit'];}else{$credit_amount = 0;} ?>
            <td style="padding: 2px !important; background: #eaffe8 !important; color: #000; border-color: #000 !important; font-size: 12px !important; font-weight: 900 !important;">
                <?php if($credit_amount != 0){ echo system_amount_number_format($credit_amount);} ?>
            </td>
        <?php } ?>

        <?php foreach($currencies as $crow){ if($crow['uid'] == $row['currency']){$debit_amount = (float)$row['debit'];}else{$debit_amount = 0;} ?>
            <td style="padding: 2px !important; background: #ffe8e8 !important; color: #000; border-color: #000 !important; font-size: 12px !important; font-weight: 900 !important;">
                <?php if($debit_amount != 0){ echo system_amount_number_format($debit_amount);} ?>
            </td>
        <?php } ?>
    </tr>
<?php } ?>