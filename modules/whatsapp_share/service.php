<?php
declare(strict_types=1);

function wa_share_ids($ids, int $limit = 50): array {
  if (!is_array($ids) || !$ids || count($ids) > $limit) throw new InvalidArgumentException('از ۱ تا '.$limit.' حواله انتخاب کنید.');
  $out = [];
  foreach ($ids as $id) {
    if ((!is_int($id) && !is_string($id)) || !preg_match('/^[1-9][0-9]{0,9}$/', (string)$id)) throw new InvalidArgumentException('انتخاب حواله نامعتبر است.');
    $out[] = (int)$id;
  }
  return array_values(array_unique($out));
}
function wa_share_line($value): string {
  // Plain public message fields only: strip controls, preserve legitimate names.
  return trim(preg_replace('/[\x00-\x1F\x7F]+/u', ' ', (string)$value) ?? '');
}
function wa_share_message(array $r, bool $withNote = false): string {
  $money = static fn($a,$c) => number_format((float)$a,2,'.',',').' '.wa_share_line($c);
  $lines = [
    'حواله ارسالی',
    'نمبر حواله: '.wa_share_line($r['hawala_num']),
    'تاریخ: '.wa_share_line($r['date']),
    'فرستنده: '.wa_share_line($r['sender']),
    'گیرنده: '.wa_share_line($r['receiver']),
    'مبلغ ارسالی: '.$money($r['send_amount'],$r['send_currency']),
  ];
  if (($r['hawala_is_rate'] ?? '') === 'exchange') {
    $lines[] = 'مبلغ دریافتی: '.$money($r['rec_amount'],$r['rec_currency']);
    if ((float)($r['rate'] ?? 0) > 0) $lines[] = 'نرخ: '.rtrim(rtrim(number_format((float)$r['rate'],8,'.',''),'0'),'.');
  }
  if (wa_share_line($r['province'] ?? '') !== '') $lines[] = 'محل: '.wa_share_line($r['province']);
  if ($withNote && wa_share_line($r['description'] ?? '') !== '') $lines[] = 'توضیح: '.wa_share_line($r['description']);
  return implode("\n",$lines);
}
function wa_share_preview(PDO $db, array $ids, bool $withNote = false): array {
  $st = $db->prepare('SELECT id,date,hawala_num,sender,receiver,send_currency,send_amount,rec_currency,rec_amount,rate,hawala_is_rate,province,description,status FROM sent_hawala WHERE id IN ('.implode(',',array_fill(0,count($ids),'?')).')');
  $st->execute($ids); $byId = [];
  foreach ($st->fetchAll(PDO::FETCH_ASSOC) as $row) $byId[(int)$row['id']] = $row;
  if (count($byId) !== count($ids)) throw new InvalidArgumentException('یکی از حواله‌ها پیدا نشد؛ لیست را تازه کنید.');
  $items = [];
  foreach ($ids as $id) {
    $row = $byId[$id];
    if (($row['status'] ?? '') === 'cancelled') throw new InvalidArgumentException('حوالهٔ لغوشده قابل اشتراک نیست؛ آن را از انتخاب‌ها بردارید.');
    $items[] = ['id'=>$id, 'number'=>(string)$row['hawala_num'], 'text'=>wa_share_message($row,$withNote)];
  }
  return ['items'=>$items]; // One hawala per message; never concatenate a batch.
}
