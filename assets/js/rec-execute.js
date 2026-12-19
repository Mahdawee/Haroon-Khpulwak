/* Single-view execution/amendment form. Bulk checkbox pass is unchanged. */
(function(){
  'use strict';
  var form=document.getElementById('recExecutionForm');if(!form)return;
  document.body.classList.add('rec-exec-compact');
  var mode=form.querySelector('[name=mode]'),account=form.querySelector('[name=to_account]'),button=document.getElementById('rxSubmit'),error=document.getElementById('rxError');
  var busy=false,sending=false,editing=form.dataset.editing==='1',initialLabel=button.textContent;
  function field(name){return form.elements.namedItem(name);}
  function toggle(){var cash=mode.value==='cash';document.getElementById('rxAccountWrap').hidden=cash;document.getElementById('rxCashHint').hidden=!cash;account.disabled=cash;account.required=!cash;}
  mode.addEventListener('change',toggle);toggle();
  function validate(){
    for(var input of form.querySelectorAll('input,select,textarea')){
      if(!input.disabled&&!input.checkValidity()){input.reportValidity();return false;}
    }return true;
  }
  function fail(message){error.textContent=message;error.hidden=false;}
  form.addEventListener('submit',async function(e){
    e.preventDefault();if(busy)return;
    if(!validate())return;
    error.hidden=true;var total=0;
    for(var input of form.querySelectorAll('input[type=file]'))for(var file of input.files){total+=file.size;if(file.size>2*1024*1024){fail('هر فایل حداکثر ۲ مگابایت است.');return;}}
    if(total>10*1024*1024){fail('مجموع اسناد حداکثر ۱۰ مگابایت است.');return;}
    busy=true;button.disabled=true;
    var payload=new FormData(form);
    try{
      var destination=mode.value==='cash'?'نقد از کیش شرکت':account.options[account.selectedIndex].textContent;
      var result=await Swal.fire({titleText:editing?'ذخیرهٔ اصلاحات اجرای حواله؟':'اجرای حواله '+form.dataset.number+'؟',text:form.dataset.amount+' — '+destination+' — تحویل به '+payload.get('recipient_name')+' — تاریخ اجرا: '+field('execution_date').value+(editing?' — پرداخت تازه ثبت نمی‌شود؛ تغییر نوع/مقصد، اثر مالی فعلی را اصلاح می‌کند.':''),icon:'question',showCancelButton:true,confirmButtonText:editing?'ذخیرهٔ اصلاحات':'تأیید و اجرا',cancelButtonText:'برگشت به فورم',focusCancel:true});
      if(!result.isConfirmed)return;
      button.textContent='در حال ذخیره…';sending=true;
      var endpoint=editing?'api/update_rec_execution.php':'api/execute_rec.php';
      var res=await fetch(endpoint,{method:'POST',credentials:'same-origin',body:payload});var data=await res.json();
      if(!res.ok||!data.ok){fail(data.message||'ثبت انجام نشد؛ مشخصات و حجم فایل‌ها را بررسی کنید.');return;}
      busy=false;sending=false;window.location.assign('index.php?page=rec_execute&id='+encodeURIComponent(payload.get('id'))+'&saved=1');
    }catch(_){fail('نتیجهٔ درخواست دریافت نشد؛ قبل از کوشش دوباره، وضعیت حواله را در لیست بررسی کنید.');}
    finally{busy=false;sending=false;button.disabled=false;button.textContent=initialLabel;}
  });
  window.addEventListener('beforeunload',function(e){if(sending){e.preventDefault();e.returnValue='';}});
})();
