<?php
declare(strict_types=1);

// Display-only narratives. Never store generated text in the user's description,
// recalculate amounts, or infer the selected formula from a currency pair.
function detail_label(string $text): string {
  static $labels = []; // t() consults settings; translate each fragment once per request.
  return $labels[$text] ??= t($text);
}
function detail_money($amount, $currency): string {
  return fa_num($amount ?? 0).' '.trim((string)$currency);
}
function detail_rate(array $r): string {
  $rate = (float)($r['rate'] ?? 0);
  $text = $rate > 0 ? rtrim(rtrim(number_format($rate, 8, '.', ''), '0'), '.') : detail_label('ثبت نشده');
  return detail_label('نرخ').' '.$text;
}
function detail_account($id): string {
  $id = trim((string)$id);
  if ($id === '') return detail_label('بدون حساب');
  static $names = [];
  if (!array_key_exists($id, $names)) {
    $st = db()->prepare('SELECT firstname,lastname FROM customers WHERE id=?');
    $st->execute([$id]);
    $row = $st->fetch(PDO::FETCH_ASSOC);
    $name = $row ? trim((string)$row['firstname'].' '.(string)$row['lastname']) : '';
    $names[$id] = $name !== '' ? preg_replace('/\s+/u', ' ', $name) : detail_label('مشتری نامشخص');
  }
  return $names[$id];
}
// Concise display text only for cash journal and customer account statements.
function transaction_detail(string $kind, array $r): string {
  $parts = [];
  if ($kind === 'journal') {
    $credit = ($r['trans_type'] ?? '') === 'credit';
    $parts[] = detail_label($credit ? 'رسید از' : 'پرداخت به').' '.detail_account($r['account_id'] ?? '');
    if (($r['journal_type'] ?? '') === 'exchange') {
      $base = $credit ? 'recieved' : 'paid';
      $other = $credit ? 'paid' : 'recieved';
      $parts[] = detail_money($r[$base.'_amount'] ?? 0, $r[$base.'_currency'] ?? '').'، '.detail_label('معادل').' '.detail_money($r[$other.'_amount'] ?? 0, $r[$other.'_currency'] ?? '');
      $parts[] = detail_rate($r);
    }
  } elseif ($kind === 'exchange') {
    $parts[] = detail_label('تبادله').' '.detail_money($r['purchase_amount'] ?? 0, $r['purchase_currency'] ?? '').'، '.detail_label('معادل').' '.detail_money($r['sale_amount'] ?? 0, $r['sale_currency'] ?? '');
    $parts[] = detail_rate($r);
  } elseif ($kind === 'transaction' || $kind === 'trans') {
    $parts[] = detail_label('انتقال از').' '.detail_account($r['from_account'] ?? '').' '.detail_label('به').' '.detail_account($r['to_account'] ?? '');
    $num = trim((string)($r['trans_num'] ?? ''));
    if ($num !== '') $parts[] = detail_label('معامله').' #'.$num;
    if ((float)($r['from_comm'] ?? 0) != 0) $parts[] = detail_label('کمیشن برد').' '.fa_num($r['from_comm']);
    if ((float)($r['to_comm'] ?? 0) != 0) $parts[] = detail_label('کمیشن رسید').' '.fa_num($r['to_comm']);
  } elseif ($kind === 'trans_dr_comm') { // قاعده: نمبر معامله در تفصیل کمیشن‌ها ذکر می‌شود
    $parts[] = detail_label('کمیشن برد انتقال').' #'.trim((string)($r['trans_num'] ?? '')).' — '.detail_label('بنام').' '.detail_account($r['from_account'] ?? '');
  } elseif ($kind === 'trans_cr_comm') {
    $parts[] = detail_label('کمیشن رسید انتقال').' #'.trim((string)($r['trans_num'] ?? '')).' — '.detail_label('جمع').' '.detail_account($r['to_account'] ?? '');
  } elseif ($kind === 'sent' || $kind === 'rec') {
    // No status, direction, commissions, amounts or additional note in a hawala narrative.
    return detail_label('حواله').' #'.($r['hawala_num'] ?? $r['id'] ?? '')
      .' — '.detail_label('فرستنده').': '.(trim((string)($r['sender'] ?? '')) ?: '—')
      .' — '.detail_label('گیرنده').': '.(trim((string)($r['receiver'] ?? '')) ?: '—');
  } elseif ($kind === 'cheque') {
    $parts[] = detail_label('چک').' #'.($r['cheque_num'] ?? $r['id'] ?? '');
  } elseif ($kind === 'expense') {
    $parts[] = detail_label('مصرف').': '.(trim((string)($r['title'] ?? '')) ?: '—');
  } elseif ($kind === 'opening') {
    $parts[] = detail_label('موجودی قبلی');
  }
  $note = trim((string)($r['description'] ?? ''));
  if ($note !== '') $parts[] = detail_label('از درک').' «'.$note.'»';
  return implode(' — ', array_values(array_filter($parts, static fn($p) => $p !== '')));
}
