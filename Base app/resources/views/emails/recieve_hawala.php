<h3 style="color:#666;">WELCOME TO <?= ucwords($branch); ?></h3>
<p style="margin: 0px;">I HOPE YOU ARE FINE AND DOING WELL.</p>
<p style="margin: 0px;">DEAR CUSTOMER Mr. <?= $name; ?></p>


<?php if($type == 'type_cash'){?>
	<p style="margin-top: 10px; margin-bottom: 10px; font-weight: bold;">A HAWALA JUST SENT FROM YOUR (ACCOUNT <?= $account; ?>)</p>
	<p><strong>Sender Name:</strong> <?= $sender; ?></p>
	<p><strong>Reciever Name:</strong> <?= $reciever; ?></p>
	<p><strong>Sent Amount:</strong> from your account <?= $account; ?> (<?= $paid_amount." ".$paid_currency; ?>) </p>
	<?php if($commission != ''){?>
	<p><strong>Commission:</strong> detected from sender account <?= $account; ?> (<?= $commission." ".$paid_currency; ?>) </p>
	<?php } ?>
<?php }else{?>
	<?php if($type == 'to_account'){?>
	<p style="margin-top: 10px; margin-bottom: 10px; font-weight: bold;">YOUR (Account <?= $account; ?>) JUST RECIEVED A HAWALA WITH HAWALA NUMBER <?= $hawala; ?> FROM (ACCOUNT <?= $other_account; ?>)</p>
	<?php } ?>
	<?php if($type == 'from_account'){?>
	<p style="margin-top: 10px; margin-bottom: 10px; font-weight: bold;">A HAWALA JUST SENT FROM YOUR (ACCOUNT <?= $account; ?>) TO (ACCOUNT <?= $other_account; ?>)</p>
	<?php } ?>
	<p><strong>Sender Name:</strong> <?= $sender; ?></p>
	<p><strong>Reciever Name:</strong> <?= $reciever; ?></p>
	<?php if($type == 'to_account'){?>
	<p><strong>Sent Amount:</strong> from sender account <?= $other_account; ?> was (<?= $paid_amount." ".$paid_currency; ?>) </p>
	<p><strong>Recieved Amount:</strong> to your account <?= $account; ?> is (<?= $rec_amount." ".$rec_currency; ?>) </p>
	<?php if($commission != ''){?>
	<p><strong>Commission:</strong> detected from sender account <?= $other_account; ?> (<?= $commission." ".$paid_currency; ?>) </p>
	<?php } ?>
	<?php } ?>
	<?php if($type == 'from_account'){?>
	<p><strong>Sent Amount:</strong> from your account <?= $account; ?> (<?= $paid_amount." ".$paid_currency; ?>) </p>
	<p><strong>Recieved Amount:</strong> to reciever account <?= $other_account; ?> will be (<?= $rec_amount." ".$rec_currency; ?>) </p>
	<?php if($commission != ''){?>
	<p><strong>Commission:</strong> detected from sender account <?= $account; ?> (<?= $commission." ".$paid_currency; ?>) </p>
	<?php } ?>
	<?php } ?>
<?php } ?>

<p style="font-weight: bold;">THANK YOU FOR DOING BUSINESS WITH US!</p>
<p style="margin: 20px 0;"><strong>Contact Information:</strong></p>
<p><strong>Mob:</strong> +9032507423</p>
<p><strong>Tel:</strong> +9032507423</p>
<p><strong>Whatsapp:</strong> +9032507423</p>
<p><strong>E-mail:</strong> sarafy@gmail.com</p>
<p><strong>Website:</strong> www.sarafy.com</p>
<p><strong>Address:</strong> kandahar, Afghanistan</p>