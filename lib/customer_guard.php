<?php
declare(strict_types=1);

/** All primary financial references; status and net balance must not affect this check. */
function customer_transaction_references(): array {
  // Opening (حساب منتقل‌شده) را عمداً نمی‌دهیم — معامله نیست؛ مشتریِ فقط‌با-Opening حذفپذیر است.
  return [
    'journal_entries' => ['account_id'],
    'transactions' => ['from_account', 'to_account'],
    'sent_hawala' => ['from_account', 'to_account'],
    'rec_hawala' => ['from_account', 'to_account'],
    // A pending destination must remain available if execution is undone.
    'rec_execution_origin' => ['to_account'],
    'exchanges' => ['purchase_account', 'sale_account'],
    'cheques' => ['account_id'],
  ];
}

/** Fail closed on query errors. Never decide deletion by a zero balance. */
function customer_has_transactions(PDO $db, string $id): bool {
  foreach (customer_transaction_references() as $table => $columns) {
    foreach ($columns as $column) {
      $st = $db->prepare("SELECT 1 FROM $table WHERE $column=? LIMIT 1");
      $st->execute([$id]);
      if ($st->fetchColumn() !== false) return true;
    }
  }
  return false;
}

/** Lock the SQLite writer before checking, so check and delete are one operation. */
function delete_customer_if_unused(PDO $db, string $id): string {
  $db->exec('BEGIN IMMEDIATE');
  try {
    $st = $db->prepare('SELECT code FROM customers WHERE id=?');
    $st->execute([$id]);
    $code = $st->fetchColumn();
    if ($code === false) $result = 'not_found';
    elseif ((string)$code === '1') $result = 'company';
    elseif (customer_has_transactions($db, $id)) $result = 'used';
    else {
      $st = $db->prepare("SELECT 1 FROM settings WHERE k='expense_account' AND v=? LIMIT 1");
      $st->execute([$id]);
      if ($st->fetchColumn() !== false) $result = 'configured';
      else {
        $db->prepare('DELETE FROM customers WHERE id=?')->execute([$id]);
        // Opening balances belong to the deleted account's setup wizard, not to any
        // third party — removing them keeps balances consistent with the deletion.
        $db->prepare('DELETE FROM opening_balances WHERE customer_id=?')->execute([$id]);
        // Non-financial UI annotations are not transactions.
        $db->prepare('DELETE FROM statement_marks WHERE customer_id=?')->execute([$id]);
        $result = 'deleted';
      }
    }
    $db->exec('COMMIT');
    return $result;
  } catch (Throwable $e) {
    $db->exec('ROLLBACK');
    throw $e;
  }
}
