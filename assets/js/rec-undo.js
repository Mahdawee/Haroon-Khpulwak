/* Destructive received-execution undo: never a GET or a bulk-pass submission. */
(function(){
  'use strict';
  var busy=false;
  document.addEventListener('click',async function(event){
    var button=event.target.closest('[data-rec-undo]');if(!button)return;
    event.preventDefault();if(busy)return;busy=true;button.setAttribute('aria-disabled','true');
    var number=button.dataset.number,legacy=button.dataset.originKnown!=='1';
    try{
      var warning='حواله '+number+' — '+button.dataset.amount+'\nبا این کار اثر مالی اجرا برداشته می‌شود و حواله به نااجرا برمی‌گردد. تمام نام و مشخصات تحویل‌گیرنده، تاریخ اجرا، اسناد، عکس‌ها و نسخه‌های قبلی اجرای همین حواله از برنامه پاک می‌شوند. این حذف از داخل برنامه قابل برگشت نیست. اطلاعات اصلی حواله و قرض نمایندگی حفظ می‌شوند. فقط رد عملیات برگشت باقی می‌ماند؛ بکپ‌های قبلی تغییر نمی‌کنند.';
      if(legacy)warning+='\nهشدار اجرای قدیمی: نوع و حساب زمان ثبت ذخیره نشده است؛ این دو مشخصهٔ فعلی حفظ خواهند شد و باید پس از برگشت آن‌ها را بررسی کنید.';
      var result=await Swal.fire({titleText:'اخطار جدی: لغو اجرا (Undo)',text:warning,icon:'warning',input:'text',inputLabel:'برای تأیید حذف، نمبر '+number+' را بنویسید',inputAttributes:{autocomplete:'off'},inputValidator:function(value){if(value.trim()!==number.trim())return 'نمبر حواله را دقیق وارد کنید.';},showCancelButton:true,confirmButtonText:'پاک‌کردن اسناد و برگشت اجرا',cancelButtonText:'نه، حفظ اجرا',confirmButtonColor:'#b42318',focusCancel:true});
      if(!result.isConfirmed)return;
      var payload=new URLSearchParams({id:button.dataset.recUndo,csrf:button.dataset.csrf,version:button.dataset.version,confirmed:'1',legacy_confirmed:legacy?'1':'0'});
      var response=await fetch('api/undo_rec_execution.php',{method:'POST',credentials:'same-origin',body:payload});
      var data=await response.json();
      if(!response.ok||!data.ok){await Swal.fire({icon:'error',titleText:'برگشت اجرا انجام نشد',text:data.message||'لیست را تازه و وضعیت را بررسی کنید.'});return;}
      await Swal.fire({icon:'success',titleText:'حواله نااجرا شد',text:data.message});
      window.location.assign('index.php?page=recieved_hawala&fstatus=pending');
    }catch(_){await Swal.fire({icon:'error',titleText:'نتیجه دریافت نشد',text:'قبل از کوشش دوباره، لیست را تازه و وضعیت حواله را بررسی کنید.'});}
    finally{busy=false;button.removeAttribute('aria-disabled');}
  });
})();
