<h3 style="color:#666;">WELCOME TO <?= ucwords($branch); ?></h3>
<p style="margin: 0px;">I HOPE YOU ARE FINE AND DOING WELL.</p>
<p style="margin: 0px;">DEAR CUSTOMER Mr. <?= $name; ?></p>
<?php if($type == 'DEBITED'){?>
<p style="margin-top: 10px; margin-bottom: 10px; font-weight: bold;">YOUR (Account <?= $account; ?>) JUST DEBITED <?= $amount." ".$currency; ?> FROM (ACCOUNT <?= $other_account; ?>)</p>
<?php } ?>
<?php if($type == 'CREDITED'){?>
<p style="margin-top: 10px; margin-bottom: 10px; font-weight: bold;">YOUR (Account <?= $account; ?>) JUST CREDITED <?= $amount." ".$currency; ?> TO (ACCOUNT <?= $other_account; ?>)</p>
<?php } ?>
<p style="font-weight: bold;">THANK YOU FOR DOING BUSINESS WITH US!</p>
<p style="margin: 20px 0;"><strong>Contact Information:</strong></p>
<p><strong>Mob:</strong> +9032507423</p>
<p><strong>Tel:</strong> +9032507423</p>
<p><strong>Whatsapp:</strong> +9032507423</p>
<p><strong>E-mail:</strong> sarafy@gmail.com</p>
<p><strong>Website:</strong> www.sarafy.com</p>
<p><strong>Address:</strong> kandahar, Afghanistan</p>