<style type="text/css">
    .header-fixed.subheader-fixed.subheader-enabled .wrapper {
        padding-top: 50px;
    }
    .card-custom-pd {
        padding: 0.5rem 1rem !important;
    }
    .bd-widgets-row{text-align: center;}
    th{padding-top: 0.7rem !important; padding-bottom: 0.7rem !important;}
    td{padding-top: 0.4rem !important; padding-bottom: 0.4rem !important; font-weight: 900 !important; text-align: center;}
</style>
<!-- begin::Content--> 
<div class="content d-flex flex-column flex-column-fluid" id="kt_content">
    <!--begin::Entry-->
    <div class="d-flex flex-column-fluid">
        <!--begin::Container-->
        <div class="container-fluid">
            <!--begin::Dashboard-->
            <!--begin::Row-->
            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-body card-custom-pd">

                            <div class="row">
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <form>
                                            <select class="chosen-select form-control customSelect" name="exchange_balance_currency" onchange="this.form.submit()">
                                                <?php foreach($currencies as $currency):?>
                                                <option <?php if($currency_id == $currency['uid']){echo "selected='selected'";}?> value="<?php echo $currency['uid']; ?>"><?php echo $currency['name']; ?></option>
                                            <?php endforeach;?>
                                            </select>
                                        </form>
                                    </div>
                                </div>
                                <div class="col-md-9 text-right">
                                    <a href="<?php echo url('/balance/balance_in_dollars_print').'?exchange_balance_currency='.$currency_id; ?>" class="btn btn-icon btn-sm btn-bg-light btn-icon-dark btn-hover-dark"><i class="flaticon2-print"></i></a>
                                </div>
                            </div>


                            <div class="row">


                                <div class="col-md-3">
                                <!--begin::Stats Widget 29-->
                                    <div class="card card-custom bgi-no-repeat card-stretch gutter-b bg-success" style="background-position: right top; background-size: 50% auto; background-image: url(<?= url('/assets/media/svg/shapes/abstract-1-1.svg'); ?>)">
                                    <!--begin::Body-->
                                        <div class="card-body" style="padding: 1rem 1.5rem;">
                                            <?php 
                                                if(array_key_exists($currency_id, $pageData['customer_balances']))
                                                {
                                                    $credit = array_sum($pageData['customer_balances'][$currency_id]['overall_credit']);
                                                }
                                                else
                                                {
                                                    $credit = 0;
                                                }
                                                
                                                
                                            ?>
                                            <span class="svg-icon svg-icon-white svg-icon-3x"><!--begin::Svg Icon | path:C:\wamp64\www\keenthemes\themes\metronic\theme\html\demo1\dist/../src/media/svg/icons\Code\Plus.svg--><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                                <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                    <rect x="0" y="0" width="24" height="24"/>
                                                    <circle fill="#000000" opacity="0.3" cx="12" cy="12" r="10"/>
                                                    <path d="M11,11 L11,7 C11,6.44771525 11.4477153,6 12,6 C12.5522847,6 13,6.44771525 13,7 L13,11 L17,11 C17.5522847,11 18,11.4477153 18,12 C18,12.5522847 17.5522847,13 17,13 L13,13 L13,17 C13,17.5522847 12.5522847,18 12,18 C11.4477153,18 11,17.5522847 11,17 L11,13 L7,13 C6.44771525,13 6,12.5522847 6,12 C6,11.4477153 6.44771525,11 7,11 L11,11 Z" fill="#000000"/>
                                                </g>
                                            </svg><!--end::Svg Icon--></span>
                                        <span class="card-title font-weight-bolder text-white font-size-h2 mb-0 mt-6 d-block"><?= $currency_symbol." ".number_format((float)$credit, 2); ?></span>
                                        <span class="font-weight-bold text-white font-size-h4"><?= _lang($__language,'balance_by_usd__top_box_credits'); ?></span>
                                        </div>
                                    <!--end::Body-->
                                    </div>
                                <!--end::Stats Widget 29-->
                                </div>


                                <div class="col-md-3">
                                <!--begin::Stats Widget 29-->
                                    <div class="card card-custom bgi-no-repeat card-stretch gutter-b bg-danger" style="background-position: right top; background-size: 50% auto; background-image: url(<?= url('/assets/media/svg/shapes/abstract-1-1.svg'); ?>)">
                                    <!--begin::Body-->
                                        <div class="card-body" style="padding: 1rem 1.5rem;">
                                            <?php 
                                                if(array_key_exists($currency_id, $pageData['customer_balances']))
                                                {
                                                    $debit = array_sum($pageData['customer_balances'][$currency_id]['overall_debit']);
                                                }
                                                else
                                                {
                                                    $debit = 0;
                                                }
                                                
                                                
                                            ?>
                                            <span class="svg-icon svg-icon-white svg-icon-3x"><!--begin::Svg Icon | path:C:\wamp64\www\keenthemes\themes\metronic\theme\html\demo1\dist/../src/media/svg/icons\Code\Minus.svg--><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                                <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                    <rect x="0" y="0" width="24" height="24"/>
                                                    <circle fill="#000000" opacity="0.3" cx="12" cy="12" r="10"/>
                                                    <rect fill="#000000" x="6" y="11" width="12" height="2" rx="1"/>
                                                </g>
                                            </svg><!--end::Svg Icon--></span>
                                        <span class="card-title font-weight-bolder text-white font-size-h2 mb-0 mt-6 d-block"><?= $currency_symbol." ".number_format((float)$debit, 2); ?></span>
                                        <span class="font-weight-bold text-white font-size-h4"><?= _lang($__language,'balance_by_usd__top_box_debits'); ?></span>
                                        </div>
                                    <!--end::Body-->
                                    </div>
                                <!--end::Stats Widget 29-->
                                </div>


                                <div class="col-md-3">
                                <!--begin::Stats Widget 29-->
                                    <div class="card card-custom bgi-no-repeat card-stretch gutter-b bg-dark" style="background-position: right top; background-size: 50% auto; background-image: url(<?= url('/assets/media/svg/shapes/abstract-1-1.svg'); ?>)">
                                    <!--begin::Body-->
                                        <div class="card-body" style="padding: 1rem 1.5rem;">
                                            <?php 
                                                if(array_key_exists($currency_id, $pageData['customer_balances']))
                                                {
                                                    $credit = array_sum($pageData['customer_balances'][$currency_id]['overall_credit']);
                                                }
                                                else
                                                {
                                                    $credit = 0;
                                                }

                                                if(array_key_exists($currency_id, $pageData['customer_balances']))
                                                {
                                                    $debit = array_sum($pageData['customer_balances'][$currency_id]['overall_debit']);
                                                }
                                                else
                                                {
                                                    $debit = 0;
                                                }

                                                $balance = $credit - $debit;
                                                
                                                
                                            ?>
                                            <span class="svg-icon svg-icon-white svg-icon-3x"><!--begin::Svg Icon | path:C:\wamp64\www\keenthemes\themes\metronic\theme\html\demo1\dist/../src/media/svg/icons\Layout\Layout-4-blocks.svg--><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                                <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                    <rect x="0" y="0" width="24" height="24"/>
                                                    <rect fill="#000000" x="4" y="4" width="7" height="7" rx="1.5"/>
                                                    <path d="M5.5,13 L9.5,13 C10.3284271,13 11,13.6715729 11,14.5 L11,18.5 C11,19.3284271 10.3284271,20 9.5,20 L5.5,20 C4.67157288,20 4,19.3284271 4,18.5 L4,14.5 C4,13.6715729 4.67157288,13 5.5,13 Z M14.5,4 L18.5,4 C19.3284271,4 20,4.67157288 20,5.5 L20,9.5 C20,10.3284271 19.3284271,11 18.5,11 L14.5,11 C13.6715729,11 13,10.3284271 13,9.5 L13,5.5 C13,4.67157288 13.6715729,4 14.5,4 Z M14.5,13 L18.5,13 C19.3284271,13 20,13.6715729 20,14.5 L20,18.5 C20,19.3284271 19.3284271,20 18.5,20 L14.5,20 C13.6715729,20 13,19.3284271 13,18.5 L13,14.5 C13,13.6715729 13.6715729,13 14.5,13 Z" fill="#000000" opacity="0.3"/>
                                                </g>
                                            </svg><!--end::Svg Icon--></span>
                                        <span class="card-title font-weight-bolder text-white font-size-h2 mb-0 mt-6 d-block"><?= $currency_symbol." ".number_format((float)$balance, 2); ?></span>
                                        <span class="font-weight-bold text-white font-size-h4"><?= _lang($__language,'balance_by_usd__top_box_balance'); ?></span>
                                        </div>
                                    <!--end::Body-->
                                    </div>
                                <!--end::Stats Widget 29-->
                                </div>



                                <div class="col-md-3">
                                <!--begin::Stats Widget 29-->
                                    <div class="card card-custom bgi-no-repeat card-stretch gutter-b bg-info" style="background-position: right top; background-size: 50% auto; background-image: url(<?= url('/assets/media/svg/shapes/abstract-1-1.svg'); ?>)">
                                    <!--begin::Body-->
                                        <div class="card-body" style="padding: 1rem 1.5rem;">
                                            <?php 
                                                if(array_key_exists($currency_id, $pageData['hawala']))
                                                {
                                                    $hawala = $pageData['hawala'][$currency_id];
                                                }
                                                else
                                                {
                                                    $hawala = 0;
                                                }

                                                if(array_key_exists($currency_id, $pageData['hawala_channel']))
                                                {
                                                    $hawala_channel = $pageData['hawala_channel'][$currency_id];
                                                }
                                                else
                                                {
                                                    $hawala_channel = 0;
                                                }
                                                
                                                
                                            ?>
                                            <span class="svg-icon svg-icon-white svg-icon-3x"><!--begin::Svg Icon | path:C:\wamp64\www\keenthemes\themes\metronic\theme\html\demo1\dist/../src/media/svg/icons\Code\Info-circle.svg--><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                                <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                    <rect x="0" y="0" width="24" height="24"/>
                                                    <circle fill="#000000" opacity="0.3" cx="12" cy="12" r="10"/>
                                                    <rect fill="#000000" x="11" y="10" width="2" height="7" rx="1"/>
                                                    <rect fill="#000000" x="11" y="7" width="2" height="2" rx="1"/>
                                                </g>
                                            </svg><!--end::Svg Icon--></span>
                                        <span class="card-title font-weight-bolder text-white font-size-h2 mb-0 mt-6 d-block"><?= $currency_symbol." ".number_format((float)$hawala, 2); ?></span>
                                        <span class="font-weight-bold text-white font-size-h4"><?= _lang($__language,'balance_by_usd__top_box_pending_hawala'); ?> </span>
                                        </div>
                                    <!--end::Body-->
                                    </div>
                                <!--end::Stats Widget 29-->
                                </div>



                                <div class="col-md-3">
                                <!--begin::Stats Widget 29-->
                                    <div class="card card-custom bgi-no-repeat card-stretch gutter-b bg-dark" style="background-position: right top; background-size: 50% auto; background-image: url(<?= url('/assets/media/svg/shapes/abstract-1-1.svg'); ?>)">
                                    <!--begin::Body-->
                                        <div class="card-body" style="padding: 1rem 1.5rem;">
                                            <?php 
                                                if(array_key_exists($currency_id, $pageData['cheque']))
                                                {
                                                    $cheque = $pageData['cheque'][$currency_id];
                                                }
                                                else
                                                {
                                                    $cheque = 0;
                                                }
                                                
                                                
                                            ?>
                                            <span class="svg-icon svg-icon-white svg-icon-3x"><!--begin::Svg Icon | path:C:\wamp64\www\keenthemes\themes\metronic\theme\html\demo1\dist/../src/media/svg/icons\Shopping\Sale2.svg--><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                                <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                    <rect x="0" y="0" width="24" height="24"/>
                                                    <polygon fill="#000000" opacity="0.3" points="12 20.0218549 8.47346039 21.7286168 6.86905972 18.1543453 3.07048824 17.1949849 4.13894342 13.4256452 1.84573388 10.2490577 5.08710286 8.04836581 5.3722735 4.14091196 9.2698837 4.53859595 12 1.72861679 14.7301163 4.53859595 18.6277265 4.14091196 18.9128971 8.04836581 22.1542661 10.2490577 19.8610566 13.4256452 20.9295118 17.1949849 17.1309403 18.1543453 15.5265396 21.7286168"/>
                                                    <polygon fill="#000000" points="14.0890818 8.60255815 8.36079737 14.7014391 9.70868621 16.049328 15.4369707 9.950447"/>
                                                    <path d="M10.8543431,9.1753866 C10.8543431,10.1252593 10.085524,10.8938719 9.13585777,10.8938719 C8.18793881,10.8938719 7.41737243,10.1252593 7.41737243,9.1753866 C7.41737243,8.22551387 8.18793881,7.45690126 9.13585777,7.45690126 C10.085524,7.45690126 10.8543431,8.22551387 10.8543431,9.1753866" fill="#000000" opacity="0.3"/>
                                                    <path d="M14.8641422,16.6221564 C13.9162233,16.6221564 13.1456569,15.8535438 13.1456569,14.9036711 C13.1456569,13.9520555 13.9162233,13.1851857 14.8641422,13.1851857 C15.8138085,13.1851857 16.5826276,13.9520555 16.5826276,14.9036711 C16.5826276,15.8535438 15.8138085,16.6221564 14.8641422,16.6221564 Z" fill="#000000" opacity="0.3"/>
                                                </g>
                                            </svg><!--end::Svg Icon--></span>
                                        <span class="card-title font-weight-bolder text-white font-size-h2 mb-0 mt-6 d-block"><?= $currency_symbol." ".number_format((float)$cheque, 2); ?></span>
                                        <span class="font-weight-bold text-white font-size-h4"><?= _lang($__language,'balance_by_usd__top_box_pending_cheques'); ?></span>
                                        </div>
                                    <!--end::Body-->
                                    </div>
                                <!--end::Stats Widget 29-->
                                </div>



                                <div class="col-md-3">
                                <!--begin::Stats Widget 29-->
                                    <div class="card card-custom bgi-no-repeat card-stretch gutter-b bg-primary" style="background-position: right top; background-size: 50% auto; background-image: url(<?= url('/assets/media/svg/shapes/abstract-1-1.svg'); ?>)">
                                    <!--begin::Body-->
                                        <div class="card-body" style="padding: 1rem 1.5rem;">
                                            <?php
                                            if(isset($pageData['customer_balances_overall'][$currency_id]['negative'])) 
                                            {
                                                if(array_key_exists($currency_id, $pageData['customer_balances_overall']))
                                                {
                                                    $negative = array_sum($pageData['customer_balances_overall'][$currency_id]['negative']);
                                                }
                                                else
                                                {
                                                    $negative = 0;
                                                }
                                            }
                                            else
                                            {
                                                $negative = 0;
                                            }
                                                
                                                
                                                
                                            ?>
                                            <span class="svg-icon svg-icon-white svg-icon-3x"><!--begin::Svg Icon | path:C:\wamp64\www\keenthemes\themes\metronic\theme\html\demo1\dist/../src/media/svg/icons\Code\Minus.svg--><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                                <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                    <rect x="0" y="0" width="24" height="24"/>
                                                    <circle fill="#000000" opacity="0.3" cx="12" cy="12" r="10"/>
                                                    <rect fill="#000000" x="6" y="11" width="12" height="2" rx="1"/>
                                                </g>
                                            </svg><!--end::Svg Icon--></span>
                                        <span class="card-title font-weight-bolder text-white font-size-h2 mb-0 mt-6 d-block"><?= $currency_symbol." ".number_format((float)$negative, 2); ?></span>
                                        <span class="font-weight-bold text-white font-size-h4"><?= _lang($__language,'balance_by_usd__top_box_negative_balance'); ?></span>
                                        </div>
                                    <!--end::Body-->
                                    </div>
                                <!--end::Stats Widget 29-->
                                </div>


                                <div class="col-md-3">
                                <!--begin::Stats Widget 29-->
                                    <div class="card card-custom bgi-no-repeat card-stretch gutter-b bg-success" style="background-position: right top; background-size: 50% auto; background-image: url(<?= url('/assets/media/svg/shapes/abstract-1-1.svg'); ?>)">
                                    <!--begin::Body-->
                                        <div class="card-body" style="padding: 1rem 1.5rem;">
                                            <?php 
                                            if(isset($pageData['customer_balances_overall'][$currency_id]['positive']))
                                            {
                                                if(array_key_exists($currency_id, $pageData['customer_balances_overall']))
                                                {
                                                    $positive = array_sum($pageData['customer_balances_overall'][$currency_id]['positive']);
                                                }
                                                else
                                                {
                                                    $positive = 0;
                                                }  
                                            }
                                            else
                                            {
                                                $positive = 0;
                                            }
                                                
                                                
                                                
                                            ?>
                                            <span class="svg-icon svg-icon-white svg-icon-3x"><!--begin::Svg Icon | path:C:\wamp64\www\keenthemes\themes\metronic\theme\html\demo1\dist/../src/media/svg/icons\Code\Plus.svg--><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                                <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                    <rect x="0" y="0" width="24" height="24"/>
                                                    <circle fill="#000000" opacity="0.3" cx="12" cy="12" r="10"/>
                                                    <path d="M11,11 L11,7 C11,6.44771525 11.4477153,6 12,6 C12.5522847,6 13,6.44771525 13,7 L13,11 L17,11 C17.5522847,11 18,11.4477153 18,12 C18,12.5522847 17.5522847,13 17,13 L13,13 L13,17 C13,17.5522847 12.5522847,18 12,18 C11.4477153,18 11,17.5522847 11,17 L11,13 L7,13 C6.44771525,13 6,12.5522847 6,12 C6,11.4477153 6.44771525,11 7,11 L11,11 Z" fill="#000000"/>
                                                </g>
                                            </svg><!--end::Svg Icon--></span>
                                        <span class="card-title font-weight-bolder text-white font-size-h2 mb-0 mt-6 d-block"><?= $currency_symbol." ".number_format((float)$positive, 2); ?></span>
                                        <span class="font-weight-bold text-white font-size-h4"><?= _lang($__language,'balance_by_usd__top_box_positive_balance'); ?></span>
                                        </div>
                                    <!--end::Body-->
                                    </div>
                                <!--end::Stats Widget 29-->
                                </div>



                                <div class="col-md-3">
                                <!--begin::Stats Widget 29-->
                                    <div class="card card-custom bgi-no-repeat card-stretch gutter-b bg-warning" style="background-position: right top; background-size: 50% auto; background-image: url(<?= url('/assets/media/svg/shapes/abstract-1-1.svg'); ?>)">
                                    <!--begin::Body-->
                                        <div class="card-body" style="padding: 1rem 1.5rem;">
                                            <?php 
                                                if(array_key_exists($currency_id, $pageData['safe']))
                                                {
                                                    $safe = $pageData['safe'][$currency_id];
                                                }
                                                else
                                                {
                                                    $safe = 0;
                                                }
                                                
                                                
                                            ?>
                                            <span class="svg-icon svg-icon-white svg-icon-3x"><!--begin::Svg Icon | path:C:\wamp64\www\keenthemes\themes\metronic\theme\html\demo1\dist/../src/media/svg/icons\Clothes\Briefcase.svg--><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                                <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                    <rect x="0" y="0" width="24" height="24"/>
                                                    <path d="M5.84026576,8 L18.1597342,8 C19.1999115,8 20.0664437,8.79732479 20.1528258,9.83390904 L20.8194924,17.833909 C20.9112219,18.9346631 20.0932459,19.901362 18.9924919,19.9930915 C18.9372479,19.9976952 18.8818364,20 18.8264009,20 L5.1735991,20 C4.0690296,20 3.1735991,19.1045695 3.1735991,18 C3.1735991,17.9445645 3.17590391,17.889153 3.18050758,17.833909 L3.84717425,9.83390904 C3.93355627,8.79732479 4.80008849,8 5.84026576,8 Z M10.5,10 C10.2238576,10 10,10.2238576 10,10.5 L10,11.5 C10,11.7761424 10.2238576,12 10.5,12 L13.5,12 C13.7761424,12 14,11.7761424 14,11.5 L14,10.5 C14,10.2238576 13.7761424,10 13.5,10 L10.5,10 Z" fill="#000000"/>
                                                    <path d="M10,8 L8,8 L8,7 C8,5.34314575 9.34314575,4 11,4 L13,4 C14.6568542,4 16,5.34314575 16,7 L16,8 L14,8 L14,7 C14,6.44771525 13.5522847,6 13,6 L11,6 C10.4477153,6 10,6.44771525 10,7 L10,8 Z" fill="#000000" fill-rule="nonzero" opacity="0.3"/>
                                                </g>
                                            </svg><!--end::Svg Icon--></span>
                                        <span class="card-title font-weight-bolder text-white font-size-h2 mb-0 mt-6 d-block"><?= $currency_symbol." ".number_format((float)$safe + (float)$hawala, 2); ?></span>
                                        <span class="font-weight-bold text-white font-size-h4"><?= _lang($__language,'balance_by_usd__top_box_cash_in_hand'); ?></span>
                                        </div>
                                    <!--end::Body-->
                                    </div>
                                <!--end::Stats Widget 29-->
                                </div>


                            </div>


                            <div class="row">
                                <div class="col-md-12">
                                    <h1 class="text-center"><strong><?= _lang($__language,'balance_by_usd__title'); ?></strong></h1>


                                    <div class="table-responsive">
                                        <table class="table table-bordered" border="1" style="width: 100%;">
                                            <thead>
                                                <tr style="text-align: center;">
                                                    <th colspan="4" class="align-center bg-dark" style="font-size: 24px; color: #fff;"><?= _lang($__language,'balance_by_usd__thead_title_debit'); ?></th>
                                                    <th colspan="4" class="align-center bg-dark" style="font-size: 24px; color: #fff;"><?= _lang($__language,'balance_by_usd__thead_title_credit'); ?></th>
                                                </tr>
                                                <tr class="text-center">
                                                    <th class="bg-dark" style="color: #fff; font-size: 20px; font-weight: 900;" width="100px"><?= _lang($__language,'balance_by_usd__thead_rate'); ?></th>
                                                    <th class="bg-dark" style="color: #fff; font-size: 20px; font-weight: 900;"><?= _lang($__language,'balance_by_usd__thead_currency_to_usd'); ?></th>
                                                    <th class="bg-dark" style="color: #fff; font-size: 20px; font-weight: 900;"><?= _lang($__language,'balance_by_usd__thead_balance_by_usd'); ?></th>
                                                    <th class="bg-dark" style="color: #fff; font-size: 20px; font-weight: 900;"><?= _lang($__language,'balance_by_usd__thead_credit'); ?></th>
                                                    <th class="bg-dark" style="color: #fff; font-size: 20px; font-weight: 900;"><?= _lang($__language,'balance_by_usd__thead_currency_to_usd'); ?></th>
                                                    <th class="bg-dark" style="color: #fff; font-size: 20px; font-weight: 900;"><?= _lang($__language,'balance_by_usd__thead_balance_by_usd'); ?></th>
                                                    <th class="bg-dark" style="color: #fff; font-size: 20px; font-weight: 900;"><?= _lang($__language,'balance_by_usd__thead_debit'); ?></th>
                                                    <th class="bg-dark" style="color: #fff; font-size: 20px; font-weight: 900;"><?= _lang($__language,'balance_by_usd__thead_balance'); ?></th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                    foreach($currencies as $currency){
                                                        if(array_key_exists($currency['uid'], $pageData['customer_balances']))
                                                        {
                                                            if(isset($pageData['customer_balances'][$currency['uid']]['debit']))
                                                            {
                                                                $debit = array_sum($pageData['customer_balances'][$currency['uid']]['debit']);
                                                            }
                                                            else
                                                            {
                                                                $debit = 0;
                                                            }

                                                            if(isset($pageData['customer_balances_overall'][$currency['uid']]['negative']))
                                                            {
                                                                $negative_balance = abs(array_sum($pageData['customer_balances_overall'][$currency['uid']]['negative']));
                                                            }
                                                            else
                                                            {
                                                                $negative_balance = 0;
                                                            }

                                                            if(isset($pageData['customer_balances'][$currency['uid']]['credit']))
                                                            {
                                                                $credit = array_sum($pageData['customer_balances'][$currency['uid']]['credit']);
                                                            }
                                                            else
                                                            {
                                                                $credit = 0;
                                                            }

                                                            if(isset($pageData['customer_balances_overall'][$currency['uid']]['positive']))
                                                            {
                                                                $positive_balance = array_sum($pageData['customer_balances_overall'][$currency['uid']]['positive']);
                                                            }
                                                            else
                                                            {
                                                                $positive_balance = 0;
                                                            }

                                                            if(isset($pageData['customer_balances'][$currency['uid']]['overall_credit']))
                                                            {
                                                                $overall_credit = array_sum($pageData['customer_balances'][$currency['uid']]['overall_credit']);
                                                            }
                                                            else
                                                            {
                                                                $overall_credit = 0;
                                                            }

                                                            if(isset($pageData['customer_balances'][$currency['uid']]['overall_debit']))
                                                            {
                                                                $overall_debit = array_sum($pageData['customer_balances'][$currency['uid']]['overall_debit']);
                                                            }
                                                            else
                                                            {
                                                                $overall_debit = 0;
                                                            }

                                                            if(isset($pageData['customer_balances'][$currency['uid']]['hidden_credit']))
                                                            {
                                                                $hidden_credit = array_sum($pageData['customer_balances'][$currency['uid']]['hidden_credit']);
                                                            }
                                                            else
                                                            {
                                                                $hidden_credit = 0;
                                                            }

                                                            if(isset($pageData['customer_balances'][$currency['uid']]['hidden_debit']))
                                                            {
                                                                $hidden_debit = array_sum($pageData['customer_balances'][$currency['uid']]['hidden_debit']);
                                                            }
                                                            else
                                                            {
                                                                $hidden_debit = 0;
                                                            }

                                                            $total_balance = $debit - $credit;
                                                            $total_balance_amount = $negative_balance - $positive_balance;
                                                            
                                                        }
                                                        else
                                                        {
                                                            $debit = 0;
                                                            $negative_balance = 0;
                                                            $credit = 0;
                                                            $positive_balance = 0;
                                                            $overall_credit = 0;
                                                            $overall_debit = 0;
                                                            $total_balance = 0;
                                                            $total_balance_amount = 0;
                                                            $hidden_credit = 0;
                                                            $hidden_debit = 0;
                                                        }

                                                        if(array_key_exists($currency['uid'], $pageData['hawala']))
                                                        {
                                                            $hawala = $pageData['hawala'][$currency['uid']];
                                                        }
                                                        else
                                                        {
                                                            $hawala = 0;
                                                        }

                                                        if(array_key_exists($currency['uid'], $pageData['hawala_channel']))
                                                        {
                                                            $hawala_channel = $pageData['hawala_channel'][$currency['uid']];
                                                        }
                                                        else
                                                        {
                                                            $hawala_channel = 0;
                                                        }

                                                        $hawala = $hawala;
                                                ?>
                                                    <tr class="convertedsum text-center">
                                                        <td class="exchange-rate-iput"><input type="text" class="form-control" style="height: 30px;" placeholder="<?= _lang($__language,'balance_by_usd__thead_rate_placeholder'); ?>"><span class="rate-in-print" style="display: none;"></span></td>
                                                        <td><?= "Dollar - ".$currency['name']; ?></td>
                                                        <td class="dep-total-rate font-manage"><?php echo NULL;?></td>
                                                        <td class="dep-total-amt font-manage">
                                                            <?= number_format((float)$negative_balance, 2); ?>
                                                            <input type="hidden" name="pending_ref" class="pending_ref" value="<?= number_format((float)$hawala, 2); ?>">
                                                            <input type="hidden" name="to_acc_deb" class="to_acc_deb" value="<?= number_format((float)$hidden_debit, 2); ?>">
                                                            <input type="hidden" class="to_acc_deb_com" name="">
                                                            <input type="hidden" class="pending_ref_com" name="">
                                                        </td>
                                                        <td><?= "Dollar - ".$currency['name']; ?></td>
                                                        <td class="pay-total-rate font-manage"><?php echo NULL;?></td>
                                                        <td class="pay-total-amt font-manage">
                                                            <?= number_format((float)$positive_balance, 2); ?>
                                                            <input type="hidden" name="to_acc_cre" class="to_acc_cre" value="<?= number_format((float)$hidden_credit, 2); ?>">
                                                            <input type="hidden" class="to_acc_cre_com" name="">
                                                        </td>
                                                        <td class="total_currency_balance font-manage"><?php echo number_format((float)$total_balance, 2); ?></td>
                                                        <input type="hidden" class="tcb" value="<?php echo number_format((float)$total_balance, 2);?>">
                                                    </tr>
                                                <?php } ?>
                                                <tr>
                                                    <td></td>
                                                    <td><strong><?= _lang($__language,'balance_by_usd__thead_total_credits'); ?></strong></td>
                                                    <td colspan="2" id="dep_rate"></td>
                                                    <td><strong><?= _lang($__language,'balance_by_usd__thead_total_debits'); ?></strong></td>
                                                    <td colspan="2" id="pay_rate"></td>
                                                    <td></td>
                                                </tr>
                                                <tr style="display: none;">
                                                    <td></td>
                                                    <td colspan="4" style="font-size: 22px; font-weight: 900;">موجوده ټوټل بیلانس په ډالر</td>
                                                    <td colspan="4" style="font-size: 18px; font-weight: 900;" id="total"></td>
                                                </tr>
                                                <tr>
                                                    <td></td>
                                                    <td colspan="4" style="font-size: 22px; font-weight: 900;"><?= _lang($__language,'balance_by_usd__thead_total_debits_by_usd'); ?></td>
                                                    <td colspan="4" style="font-size: 18px; font-weight: 900;" id="total1"></td>
                                                </tr>
                                                <tr>
                                                    <td></td>
                                                    <td colspan="4" style="font-size: 22px; font-weight: 900;"><?= _lang($__language,'balance_by_usd__thead_total_cash_in_hand_by_usd'); ?></td>
                                                    <td colspan="4" style="font-size: 18px; font-weight: 900;" id="total_com"></td>
                                                </tr>
                                                <tr>
                                                    <td></td>
                                                    <td colspan="4" style="font-size: 22px; font-weight: 900;"><?= _lang($__language,'balance_by_usd__thead_total_company_balance_by_usd'); ?></td>
                                                    <td colspan="4" style="font-size: 18px; font-weight: 900;" id="total_last"></td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>



                                </div>
                            </div>










                        </div>
                    </div>
                </div>
            </div>
            <!--end::Row-->
            
            <!--end::Dashboard-->
        </div>
        <!--end::Container-->
    </div>
    <!--end::Entry-->
</div>
<!--end::Content-->



<script type="text/javascript">

    function numberFormat(number)
    { 
        if($.trim(number).length > 0)
        {
            return number.replace(/(\d)(?=(\d\d\d)+(?!\d))/g, "$1,");
        }
        else
        {
            return '0.00';
        }
    }
    $(document).on('keyup','.exchange-rate-iput input',function()
    {
        rate = $(this).val();
        if($.trim(rate).length == 0)
        {
            console.log('in if');
            tcb = $(this).closest('tr').find('.tcb').val();
            tcb = numberFormat(tcb);
            $(this).closest('tr').find('.dep-total-rate').html('');
            $(this).closest('tr').find('.pay-total-rate').html('');
            $(this).closest('tr').find('.rate-in-print').html('');
            $(this).closest('tr').find('.total_currency_balance').html(tcb);
        }
        else
        {
            console.log('not');
            deposit_total_amount = $(this).closest('tr').find('.dep-total-amt').text().replace(/,/g, '');
            payment_total_amount = $(this).closest('tr').find('.pay-total-amt').text().replace(/,/g, '');
            deposit_total_amount_com = $(this).closest('tr').find('.to_acc_deb').val().replace(/,/g, '');
            payment_total_amount_com = $(this).closest('tr').find('.to_acc_cre').val().replace(/,/g, '');
            pending_ref = $(this).closest('tr').find('.pending_ref').val().replace(/,/g, '');

            payment_total_amount_converted = payment_total_amount / rate;
            deposit_total_amount_converted = deposit_total_amount / rate;

            total_currency_balance = deposit_total_amount_converted - payment_total_amount_converted;
            total_currency_balance = total_currency_balance.toFixed(2);
            total_currency_balance = numberFormat(total_currency_balance);


            deposit_total_amount_converted = deposit_total_amount_converted.toFixed(2);
            deposit_total_amount_converted = numberFormat(deposit_total_amount_converted);


            payment_total_amount_converted = payment_total_amount_converted.toFixed(2);
            payment_total_amount_converted = numberFormat(payment_total_amount_converted);


            deposit_total_amount_converted_com = deposit_total_amount_com / rate;
            deposit_total_amount_converted_com = deposit_total_amount_converted_com.toFixed(2);
            deposit_total_amount_converted_com = numberFormat(deposit_total_amount_converted_com);



            payment_total_amount_converted_com = payment_total_amount_com / rate;
            payment_total_amount_converted_com = payment_total_amount_converted_com.toFixed(2);
            payment_total_amount_converted_com = numberFormat(payment_total_amount_converted_com);


            pending_ref_amount_converted_com = pending_ref / rate;
            pending_ref_amount_converted_com = pending_ref_amount_converted_com.toFixed(2);
            pending_ref_amount_converted_com = numberFormat(pending_ref_amount_converted_com);


            $(this).closest('tr').find('.to_acc_deb_com').val(deposit_total_amount_converted_com);
            $(this).closest('tr').find('.to_acc_cre_com').val(payment_total_amount_converted_com);
            $(this).closest('tr').find('.pending_ref_com').val(pending_ref_amount_converted_com);

            $(this).closest('tr').find('.dep-total-rate').html(deposit_total_amount_converted);
            $(this).closest('tr').find('.pay-total-rate').html(payment_total_amount_converted);
            $(this).closest('tr').find('.rate-in-print').html(rate);
            $(this).closest('tr').find('.total_currency_balance').html(total_currency_balance);
        }

        sumCalculateConverted();
    });


    function sumCalculateConverted()
    {
        dep_rate = 0;
        pay_rate = 0;
        dep_rate_com = 0;
        pay_rate_com = 0;
        pending_rate  = 0;
        p_rate = 0;
        $('.convertedsum').each(function(e)
        {
            dep_rate_run = $(this).find('.dep-total-rate').text().replace(/,/g, '');
            dep_rate_run_com = $(this).find('.to_acc_deb_com').val().replace(/,/g, '');
            p_ref = $(this).find('.pending_ref').val().replace(/,/g, '');

            if($.trim(dep_rate_run).length > 0)
            {
                dep_rate_run = parseFloat(dep_rate_run);
                dep_rate_run_com = parseFloat(dep_rate_run_com);
                dep_rate += dep_rate_run;   
                dep_rate_com += dep_rate_run_com;   
            }

            pay_rate_run = $(this).find('.pay-total-rate').text().replace(/,/g, '');
            pay_rate_run_com = $(this).find('.to_acc_cre_com').val().replace(/,/g, '');
            if($.trim(pay_rate_run).length > 0)
            {
                pay_rate_run = parseFloat(pay_rate_run);
                pay_rate_run_com = parseFloat(pay_rate_run_com);
                pay_rate += pay_rate_run;
                pay_rate_com += pay_rate_run_com;
            }
            p_ref = parseFloat(p_ref);
            p_rate += p_ref;
        });

        var total = parseFloat(pay_rate) - parseFloat(dep_rate);
        var total1 = parseFloat(dep_rate) - parseFloat(pay_rate);
        var total_com = parseFloat(pay_rate_com) - parseFloat(dep_rate_com);
        var total_com = parseFloat(pay_rate_com) - parseFloat(dep_rate_com);
        var ppp = parseFloat(p_rate);
        //alert(ppp);

        if(total_com == 0)
        {
            total_com_p = total_com
        }
        else
        {
            total_com_p = total_com + ppp;
        }

        var total_last = total1 + total_com_p - ppp;

        if(total1 >= 0)
        {
            $("#total1").css('color','green');
        }
        if(total_com_p >= 0)
        {
            $("#total_com").css('color','green');
        }
        if(total_last >= 0)
        {
            $("#total_last").css('color','green');
        }


        if(total1 < 0)
        {
            $("#total1").css('color','red');
        }
        if(total_com_p < 0)
        {
            $("#total_com").css('color','red');
        }
        if(total_last < 0)
        {
            $("#total_last").css('color','red');
        }
        dep_rate = dep_rate.toFixed(2);
        dep_rate = numberFormat(dep_rate);

        pay_rate = pay_rate.toFixed(2);
        pay_rate = numberFormat(pay_rate);

        total = total.toFixed(2);
        total = numberFormat(total);

        total1 = total1.toFixed(2);
        total1 = numberFormat(total1);

        total_com_p = total_com_p.toFixed(2);
        total_com_p = numberFormat(total_com_p);

        total_last = total_last.toFixed(2);
        total_last = numberFormat(total_last);


        $("#dep_rate").html(dep_rate);
        $("#pay_rate").html(pay_rate);
        $("#total").html(total);
        $("#total1").html(total1);
        $("#total_com").html(total_com_p);
        $("#total_last").html(total_last);


    }

    function printData()
    {
        $('.exchange-rate-iput input').css("display","none");
        $('.exchange-rate-iput .rate-in-print').css("display","block");
        var divToPrint = document.getElementById("balance_in_dollars_print");
        newWin = window.open("");
        newWin.document.write(divToPrint.outerHTML);
        newWin.window.print();
        // newWin.close();
        $('.exchange-rate-iput input').css("display","block");
        $('.exchange-rate-iput .rate-in-print').css("display","none");
    }
</script>

