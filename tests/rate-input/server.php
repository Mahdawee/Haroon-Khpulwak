<?php
// Pure save-preparation tests: no application DB or stored transactions touched.
require __DIR__.'/../../lib/exchange.php';
$checks = 0;
function check($condition, $label) {
    global $checks;
    if (!$condition) { fwrite(STDERR, "FAIL: $label\n"); exit(1); }
    $checks++;
}
$base = [
    'date'=>'2026-09-19', 'ex_type'=>'cash_exchange', 'sale_purchase'=>'purchase',
    'purchase_currency'=>'USD', 'sale_currency'=>'AFN',
    'rate'=>68, 'rate_field_default'=>68, 'daily_rate'=>68,
    'purchase_account'=>'company', 'sale_account'=>'company'
];
foreach (['multiply', 'divide'] as $formula) {
    foreach (['sale_amount', 'purchase_amount'] as $target) {
        $input = $formula === 'multiply' ? 100 : 6800;
        $output = $formula === 'multiply' ? 6800 : 100;
        $pa = $target === 'sale_amount' ? $input : $output;
        $sa = $target === 'sale_amount' ? $output : $input;
        $row = $base + ['formula'=>$formula, 'calculation_input'=>$target, 'purchase_amount'=>$pa, 'sale_amount'=>$sa];
        $saved = ex_prepare($row);
        check($saved['purchase_amount'] == $pa && $saved['sale_amount'] == $sa, "$formula/$target save matches form");
        check(ex_row_formula($saved) === $formula, "$formula/$target reopen preserves formula");
        $resaved = ex_prepare($saved);
        check($resaved['purchase_amount'] == $pa && $resaved['sale_amount'] == $sa, "$formula/$target no-action resave preserves amounts");
        $row[$target] = 0;
        $filled = ex_prepare($row);
        check($filled[$target] == $output, "$formula/$target missing side uses direct operator");
    }
}
// Old inverse-rule and rounded records must not be rewritten merely by saving an edit.
foreach ([[94.12,6400], [5.06,344], [36.76,2500]] as [$pa,$sa]) {
    $saved = ex_prepare($base + ['formula'=>'multiply', 'calculation_input'=>'purchase_amount', 'purchase_amount'=>$pa, 'sale_amount'=>$sa]);
    check($saved['purchase_amount'] == $pa && $saved['sale_amount'] == $sa, 'legacy amounts preserved');
}
// Execute the real journal fallback blocks for BOTH debit/credit endpoints.
foreach (['save_journal.php', 'journal_entry.php'] as $file) {
    $source = file_get_contents(__DIR__.'/../../api/'.$file);
    preg_match('/\$mult = .*?\n(?=\s*if \(\$paidCur)/s', $source, $match);
    check(!empty($match[0]), "$file fallback block found");
    foreach (['credit','debit'] as $type) {
        foreach (['multiply','divide'] as $formula) {
            $rate = 68;
            $r = $in = ['formula'=>$formula];
            $value = $formula === 'multiply' ? 100 : 6800;
            $expected = $formula === 'multiply' ? 6800 : 100;
            $paidAmt = $type === 'debit' ? $value : 0;
            $recAmt = $type === 'credit' ? $value : 0;
            eval($match[0]);
            check(($type === 'credit' ? $paidAmt : $recAmt) == $expected, "$file/$type/$formula fallback");
        }
    }
}
echo "$checks PHP checks passed\n";
