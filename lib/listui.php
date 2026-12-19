<?php
// ابزار مشترک لیست‌ها (استایل اسکرین‌شات اصلی)
function crumbs(string $a, string $b): void {
  echo '<div class="crumbs">'.e($a).' | <b>'.e($b).'</b></div>';
}
function export_pills(string $csvUrl, string $copyId): void {
  echo '<div class="export-pills mb-2 no-print">'
    .'<button type="button" class="pill" data-sarafi-print data-print-title="print">Print</button>'
    .'<button type="button" class="pill" id="'.e($copyId).'">Copy</button>'
    .'<a class="pill text-decoration-none" href="'.e($csvUrl).'">Excel</a>'
    .'<a class="pill text-decoration-none" href="'.e($csvUrl).'">CSV</a>'
    .'<button type="button" class="pill" data-sarafi-print data-print-title="print">PDF</button>'
    .'</div>';
}
function cols_panel(array $cols, string $panelId): void {
  // پنل انتخاب ستون‌ها — داخل کادر کارت، ماندگار (localStorage) و مناسب موبایل
  echo '<div class="cols-panel no-print" id="'.e($panelId).'" style="display:none">';
  echo '<div class="cols-panel-head"><span>'.t('انتخاب ستون‌ها').'</span>'
     . '<span class="cols-panel-actions">'
     . '<button type="button" class="pill cols-act" data-cols-action="all">'.t('همه').'</button>'
     . '<button type="button" class="pill cols-act" data-cols-action="reset">'.t('پیش‌فرض').'</button>'
     . '<button type="button" class="pill cols-act" data-cols-action="close" title="'.t('بسته کنید').'">✕</button>'
     . '</span></div>';
  echo '<div class="cols-panel-body">';
  foreach ($cols as $i=>$c) {
    echo "<label class='cols-item'><input type='checkbox' checked data-col='$i'> <span>".e($c)."</span></label>";
  }
  echo '</div></div>';
}
function list_init_js(string $tableId, string $panelId, string $btnId, string $copyId, int $ncols): void {
  $t=e($tableId); $p=e($panelId); $b=e($btnId); $c=e($copyId); $n=(int)$ncols;
  echo "<script>\$(function(){"
    ."try{var _cs=['#$t','$p','$b'];if(window.initColToggle){window.initColToggle(_cs[0],_cs[1],_cs[2]);}else{(window.__colsQueue=window.__colsQueue||[]).push(_cs);}}catch(e){}"
    ."try{const tbl=listTable('#$t');"
    ."const _c=document.getElementById('$c');if(_c){_c.onclick=()=>{let t='';tbl.rows({search:'applied'}).every(function(){t+=Array.from(this.data()).slice(0,$n).map(x=>String(x).replace(/<[^>]*>/g,'').trim()).join('\\t')+'\\n';});"
    ."navigator.clipboard.writeText(t).then(()=>toast('".t('کپی شد')."'));};}"
    ."}catch(e){}});</script>";
}
function time_badge(?string $ts): string {
  if(!$ts) return '';
  return "<br><span class='time-badge'>🕐 ".date('h:i:s A',strtotime($ts))."</span>";
}
function fdate(?string $d): string {
  $d = (string)$d;
  if (strpos($d, '-') === false) return $d;
  // نمایش تاریخ طبق تقویم سیستم (شمسی/قمری/میلادی)
  if (function_exists('sys_date')) { try { return sys_date($d); } catch (Throwable $t) {} }
  return str_replace('-', '/', $d);
}
