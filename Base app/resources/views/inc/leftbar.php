<style type="text/css">
    .aside-menu .menu-nav > .menu-item > .menu-heading .menu-text, .aside-menu .menu-nav > .menu-item > .menu-link .menu-text {
        color: #a2a3b7;
        font-weight: 900;
        font-size: 18px;
    }

    .aside-menu .menu-nav > .menu-item .menu-submenu .menu-item > .menu-heading .menu-text, .aside-menu .menu-nav > .menu-item .menu-submenu .menu-item > .menu-link .menu-text {
        color: #9899ac;
        font-weight: 900;
        font-size: 15px;
    }
</style>
<!--begin::Aside-->
<div class="aside aside-left aside-fixed d-flex flex-column flex-row-auto" id="kt_aside">
    <!--begin::Brand-->
    <div class="brand flex-column-auto" id="kt_brand">
        <!--begin::Logo-->
        <a href="<?= url('/dashboard'); ?>" class="brand-logo">
            <img src="<?php echo url('/');?>/assets/images/nlogo.png" width="160" alt="Aero" style="width: 100%;">
        </a>
        <!--end::Logo-->
        <!--begin::Toggle-->
        <button class="brand-toggle btn btn-sm px-0 display-none" id="kt_aside_toggle">
            <span class="svg-icon svg-icon svg-icon-xl">
                <!--begin::Svg Icon | path:assets/media/svg/icons/Navigation/Angle-double-left.svg-->
                <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                    <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                        <polygon points="0 0 24 0 24 24 0 24" />
                        <path d="M5.29288961,6.70710318 C4.90236532,6.31657888 4.90236532,5.68341391 5.29288961,5.29288961 C5.68341391,4.90236532 6.31657888,4.90236532 6.70710318,5.29288961 L12.7071032,11.2928896 C13.0856821,11.6714686 13.0989277,12.281055 12.7371505,12.675721 L7.23715054,18.675721 C6.86395813,19.08284 6.23139076,19.1103429 5.82427177,18.7371505 C5.41715278,18.3639581 5.38964985,17.7313908 5.76284226,17.3242718 L10.6158586,12.0300721 L5.29288961,6.70710318 Z" fill="#000000" fill-rule="nonzero" transform="translate(8.999997, 11.999999) scale(-1, 1) translate(-8.999997, -11.999999)" />
                        <path d="M10.7071009,15.7071068 C10.3165766,16.0976311 9.68341162,16.0976311 9.29288733,15.7071068 C8.90236304,15.3165825 8.90236304,14.6834175 9.29288733,14.2928932 L15.2928873,8.29289322 C15.6714663,7.91431428 16.2810527,7.90106866 16.6757187,8.26284586 L22.6757187,13.7628459 C23.0828377,14.1360383 23.1103407,14.7686056 22.7371482,15.1757246 C22.3639558,15.5828436 21.7313885,15.6103465 21.3242695,15.2371541 L16.0300699,10.3841378 L10.7071009,15.7071068 Z" fill="#000000" fill-rule="nonzero" opacity="0.3" transform="translate(15.999997, 11.999999) scale(-1, 1) rotate(-270.000000) translate(-15.999997, -11.999999)" />
                    </g>
                </svg>
                <!--end::Svg Icon-->
            </span>
        </button>
        <!--end::Toolbar-->
    </div>
    <!--end::Brand-->
    

    <!--begin::Aside Menu-->
    <div class="aside-menu-wrapper flex-column-fluid" id="kt_aside_menu_wrapper">
        <!--begin::Menu Container-->
        <div id="kt_aside_menu" class="aside-menu" data-menu-vertical="1" data-menu-scroll="1" data-menu-dropdown-timeout="500">
            <?php
                $customers_data_leftbar = active_branch_customers();
                $other_branches_accounts = all_branch_company_accounts();
            ?>
            <?php if(is_customer_user() === false AND is_channel_user() === false){ ?>
                <div class="form-group mt-2" style="width: 100%;">
                    <select class="chosen-select form-control customSelect quick-search-elm">
                        <option value=""><?= _lang($__language,'sidebar__search_placeholder'); ?></option>
                        <?php foreach($customers_data_leftbar as $customer_db_d):?>
                        <option value="<?php echo $customer_db_d['uid']; ?>"><?php echo $customer_db_d['account']." (".customer_name($customer_db_d['uid']).")"; ?></option>
                    <?php endforeach;?>
                    <?php foreach($other_branches_accounts as $customer_other_db_d):?>
                        <option value="<?php echo $customer_other_db_d['uid']; ?>"><?php echo $customer_other_db_d['account']." (".customer_name($customer_other_db_d['uid']).")"; ?></option>
                    <?php endforeach;?>
                    </select>
                </div>
            <?php } ?>

            <!--begin::Menu Nav-->
            <ul class="menu-nav" style="padding-top: 0;">
                <li class="menu-item <?php if($activeLink == 'dashboard'){echo 'menu-item-active';}?>" aria-haspopup="true">
                    <a href="<?= url('/dashboard'); ?>" class="menu-link">
                        <span class="svg-icon menu-icon">
                            <i class="fa fa-tachometer-alt"></i>
                        </span>
                        <span class="menu-text custom-menu-text-style-class"><?= _lang($__language,'sidebar__menu_dashboard'); ?></span>
                    </a>
                </li>

                <?php if(is_channel_user() === true){ ?>
                    <?php if(channel_user_access('channel_profile_view') == true){?>
                        <li class="menu-item <?php if($activeLink == 'channel_profile'){echo 'menu-item-active';}?>" aria-haspopup="true">
                            <a href="<?= url('/channel-profile'); ?>" class="menu-link">
                                <span class="svg-icon menu-icon">
                                    <i class="fa fa-comment-alt"></i>
                                </span>
                                <span class="menu-text custom-menu-text-style-class"><?= _lang($__language,'sidebar__menu_channel_profile'); ?></span>
                            </a>
                        </li>
                    <?php } ?>
                    
                    <?php if(channel_user_access('channel_sent_hawala_view') == true){?>
                    <li class="menu-item <?php if($activeLink == 'sent_hawala'){echo 'menu-item-active';}?>" aria-haspopup="true">
                        <a href="<?= url('/channel-sent-hawala'); ?>" class="menu-link">
                            <span class="svg-icon menu-icon">
                                <i class="fa fa-comment-alt"></i>
                            </span>
                            <span class="menu-text custom-menu-text-style-class"><?= _lang($__language,'sidebar__menu_channel_sent_hawala'); ?></span>
                        </a>
                    </li>
                    <?php } ?>

                    <?php if(channel_user_access('channel_received_hawala_view') == true){?>
                    <li class="menu-item <?php if($activeLink == 'recieved_hawala'){echo 'menu-item-active';}?>" aria-haspopup="true">
                        <a href="<?= url('/channel-received-hawala'); ?>" class="menu-link">
                            <span class="svg-icon menu-icon">
                                <i class="fa fa-comment-alt"></i>
                            </span>
                            <span class="menu-text custom-menu-text-style-class"><?= _lang($__language,'sidebar__menu_channel_received_hawala'); ?></span>
                        </a>
                    </li>
                    <?php } ?>

                    <?php if(channel_user_access('view_channels_transaction') == true){?> 
                    <li class="menu-item <?php if($activeLink == 'transactions'){echo 'menu-item-active';}?>" aria-haspopup="true">
                        <a href="<?= url('/channel-transactions'); ?>" class="menu-link">
                            <span class="svg-icon menu-icon">
                                <i class="fa fa-comment-alt"></i>
                            </span>
                            <span class="menu-text custom-menu-text-style-class"><?= _lang($__language,'sidebar__menu_channel_transactions'); ?></span>
                        </a>
                    </li>
                    <?php } ?>

                    <?php if(channel_user_access('channel_my_ledger_view') == true){?>
                    <li class="menu-item <?php if($activeLink == 'channel_statement'){echo 'menu-item-active';}?>" aria-haspopup="true">
                        <a href="<?= url('/channel-statement'); ?>" class="menu-link">
                            <span class="svg-icon menu-icon">
                                <i class="fa fa-comment-alt"></i>
                            </span>
                            <span class="menu-text custom-menu-text-style-class"><?= _lang($__language,'sidebar__menu_channel_ledger'); ?></span>
                        </a>
                    </li>
                    <?php } ?>

                    <?php if(channel_user_access('channel_hawala_statement_view') == true){?>
                    <li class="menu-item <?php if($activeLink == 'branch_debit_credit'){echo 'menu-item-active';}?>" aria-haspopup="true">
                        <a href="<?= url('/channel-hawala-statement'); ?>" class="menu-link">
                            <span class="svg-icon menu-icon">
                                <i class="fa fa-comment-alt"></i>
                            </span>
                            <span class="menu-text custom-menu-text-style-class"><?= _lang($__language,'sidebar__menu_channel_hawala_statement'); ?></span>
                        </a>
                    </li>
                    <?php } ?>

                    <?php if(channel_user_access('channel_hawala_report_view') == true){?>
                    <li class="menu-item <?php if($activeLink == 'channel_received_hawala_report'){echo 'menu-item-active';}?>" aria-haspopup="true">
                        <a href="<?= url('/channel-received-hawala-report'); ?>" class="menu-link">
                            <span class="svg-icon menu-icon">
                                <i class="fa fa-comment-alt"></i>
                            </span>
                            <span class="menu-text custom-menu-text-style-class"><?= _lang($__language,'sidebar__menu_channel_hawala_report'); ?></span>
                        </a>
                    </li>
                    <?php } ?>

                    <?php if(channel_user_access('view_channels_users') == true){?>
                    <li class="menu-item <?php if($activeLink == 'users'){echo 'menu-item-active';}?>" aria-haspopup="true">
                        <a href="<?= url('/channel-users'); ?>" class="menu-link">
                            <span class="svg-icon menu-icon">
                                <i class="fa fa-comment-alt"></i>
                            </span>
                            <span class="menu-text custom-menu-text-style-class"><?= _lang($__language,'sidebar__menu_channel_users'); ?></span>
                        </a>
                    </li>
                    <?php } ?>
                <?php } ?>
                <!-- is customer condition -->

                <?php if(is_customer_user() === false AND is_channel_user() === false){ ?>
                    
                    <?php if(user_list_type() == 'black_list'){?>
                    <?php if(user_access('view_journals') == true){?>
                    <li class="menu-item <?php if($activeLink == 'journal'){echo 'menu-item-active';}?>" aria-haspopup="true">
                        <a href="<?= url('/journal'); ?>" class="menu-link">
                            <span class="svg-icon menu-icon">
                                <i class="fa fa-expand-alt"></i>
                            </span>
                            <span class="menu-text custom-menu-text-style-class"><?= _lang($__language,'sidebar__menu_journal'); ?></span>
                        </a>
                    </li>
                    <?php }} ?>

                    <?php if(user_access('view_roznamcha') == true){?>
                        <li class="menu-item menu-item-submenu <?php if($activeLink == 'dashboard_roznamcha' || $activeLink == 'dashboard_roznamcha_single'){echo 'menu-item-open';}?>" aria-haspopup="true" data-menu-toggle="hover">
                            <a href="javascript:;" class="menu-link menu-toggle">
                                <span class="svg-icon menu-icon">
                                    <i class="fa fa-book"></i>
                                </span>
                                <span class="menu-text custom-menu-text-style-class"><?= _lang($__language,'sidebar__menu_roznamcha'); ?></span>
                                <i class="menu-arrow"></i>
                            </a>
                            <div class="menu-submenu">
                                <i class="menu-arrow"></i>
                                <ul class="menu-subnav">
                                    <li class="menu-item menu-item-parent" aria-haspopup="true">
                                        <span class="menu-link">
                                            <span class="menu-text custom-menu-text-style-class"><?= _lang($__language,'sidebar__menu_roznamcha'); ?></span>
                                        </span>
                                    </li>

                                    <li class="menu-item <?php if($activeLink == 'dashboard_roznamcha'){echo 'menu-item-submenu menu-item-open';}?>" aria-haspopup="true">
                                        <a href="<?= url('/dashboard-roznamcha'); ?>" class="menu-link">
                                            <i class="menu-bullet menu-bullet-dot">
                                                <span></span>
                                            </i>
                                            <span class="menu-text custom-menu-text-style-class"><?= _lang($__language,'sidebar__menu_roznamcha_view_all_currency'); ?></span>
                                        </a>
                                    </li>

                                    <li class="menu-item <?php if($activeLink == 'dashboard_roznamcha_single'){echo 'menu-item-submenu menu-item-open';}?>" aria-haspopup="true">
                                        <a href="<?= url('/dashboard-roznamcha-single'); ?>" class="menu-link">
                                            <i class="menu-bullet menu-bullet-dot">
                                                <span></span>
                                            </i>
                                            <span class="menu-text custom-menu-text-style-class"><?= _lang($__language,'sidebar__menu_roznamcha_view_single_currency'); ?></span>
                                        </a>
                                    </li>

                                    <li class="menu-item <?php if($activeLink == 'daily_transactions'){echo 'menu-item-submenu menu-item-open';}?>" aria-haspopup="true">
                                        <a href="<?= url('/daily-transactions'); ?>" class="menu-link">
                                            <i class="menu-bullet menu-bullet-dot">
                                                <span></span>
                                            </i>
                                            <span class="menu-text custom-menu-text-style-class"><?= _lang($__language,'sidebar__menu_roznamcha_daily_transactions'); ?></span>
                                        </a>
                                    </li>

                                </ul>
                            </div>
                        </li>
                    <?php } ?>

                  

                    <?php if(user_access('view_sent_hawala') == true || user_access('view_received_hawala') || user_access('hawala_statement' || user_access('hawala_report'))){?>
                        <li class="menu-item menu-item-submenu <?php if($activeLink == 'channel_received_hawala_report' || $activeLink == 'sent_hawala' || $activeLink == 'recieved_hawala' || $activeLink == 'recieved_hawala_cancelled' || $activeLink == 'branch_debit_credit'){echo 'menu-item-open';}?>" aria-haspopup="true" data-menu-toggle="hover">
                            <a href="javascript:;" class="menu-link menu-toggle">
                                <span class="svg-icon menu-icon">
                                    <i class="fa fa-share-alt"></i>
                                </span>
                                <span class="menu-text custom-menu-text-style-class"><?= _lang($__language,'sidebar__menu_hawala_management'); ?></span>
                                <i class="menu-arrow"></i>
                            </a>
                            <div class="menu-submenu">
                                <i class="menu-arrow"></i>
                                <ul class="menu-subnav">
                                    <li class="menu-item menu-item-parent" aria-haspopup="true">
                                        <span class="menu-link">
                                            <span class="menu-text custom-menu-text-style-class"><?= _lang($__language,'sidebar__menu_hawala_management'); ?></span>
                                        </span>
                                    </li>
                                    <?php if(user_access('view_sent_hawala') == true){?>   
                                        <li class="menu-item <?php if($activeLink == 'sent_hawala'){echo 'menu-item-submenu menu-item-open';}?>" aria-haspopup="true">
                                            <a href="<?= url('/sent_hawala'); ?>" class="menu-link">
                                                <i class="menu-bullet menu-bullet-dot">
                                                    <span></span>
                                                </i>
                                                <span class="menu-text custom-menu-text-style-class"><?= _lang($__language,'sidebar__menu_sent_hawala'); ?></span>
                                            </a>
                                        </li>
                                    <?php } ?>


                                    <?php if(user_access('view_received_hawala') == true){?>   
                                        <li class="menu-item <?php if($activeLink == 'recieved_hawala'){echo 'menu-item-submenu menu-item-open';}?>" aria-haspopup="true">
                                            <a href="<?= url('/recieved_hawala'); ?>" class="menu-link">
                                                <i class="menu-bullet menu-bullet-dot">
                                                    <span></span>
                                                </i>
                                                <span class="menu-text custom-menu-text-style-class"><?= _lang($__language,'sidebar__menu_received_hawala'); ?></span>
                                            </a>
                                        </li>
                                    <?php } ?>

                                    <?php if(user_access('view_received_hawala') == true){?>   
                                        <li class="menu-item <?php if($activeLink == 'recieved_hawala_cancelled'){echo 'menu-item-submenu menu-item-open';}?>" aria-haspopup="true">
                                            <a href="<?= url('/recieved_hawala/cancelled'); ?>" class="menu-link">
                                                <i class="menu-bullet menu-bullet-dot">
                                                    <span></span>
                                                </i>
                                                <span class="menu-text custom-menu-text-style-class"><?= _lang($__language,'sidebar__menu_received_hawala_cancelled'); ?></span>
                                            </a>
                                        </li>
                                    <?php } ?>

                                    <?php if(user_access('hawala_statement') == true){?> 
                                    <li class="menu-item <?php if($activeLink == 'branch_debit_credit'){echo 'menu-item-submenu menu-item-open';}?>" aria-haspopup="true">
                                        <a href="<?= url('/balance/branch_debit_credit'); ?>" class="menu-link">
                                            <i class="menu-bullet menu-bullet-dot">
                                                <span></span>
                                            </i>
                                            <span class="menu-text custom-menu-text-style-class"><?= _lang($__language,'sidebar__menu_hawala_statement'); ?></span>
                                        </a>
                                    </li>
                                    <?php } ?>

                                    <?php if(user_access('hawala_report') == true){?> 
                                    <li class="menu-item <?php if($activeLink == 'channel_received_hawala_report'){echo 'menu-item-submenu menu-item-open';}?>" aria-haspopup="true">
                                        <a href="<?= url('/channel-received-hawala-report'); ?>" class="menu-link">
                                            <i class="menu-bullet menu-bullet-dot">
                                                <span></span>
                                            </i>
                                            <span class="menu-text custom-menu-text-style-class"><?= _lang($__language,'sidebar__menu_channel_received_hawala_report'); ?></span>
                                        </a>
                                    </li>
                                    <?php } ?>
                                </ul>
                            </div>
                        </li>
                    <?php } ?>

                    <?php if(user_access('view_exchanges') == true){?> 
                    <li class="menu-item <?php if($activeLink == 'exchange'){echo 'menu-item-active';}?>" aria-haspopup="true">
                        <a href="<?= url('/exchange'); ?>" class="menu-link">
                            <span class="svg-icon menu-icon">
                                <i class="fa fa-exchange-alt"></i>
                            </span>
                            <span class="menu-text custom-menu-text-style-class"><?= _lang($__language,'sidebar__menu_money_exchange'); ?></span>
                        </a>
                    </li>
                    <?php } ?>

                    <?php if(user_list_type() == 'black_list'){?>
                    <?php if(user_access('view_customers') == true){?> 
                        <li class="menu-item menu-item-submenu <?php if($activeLink == 'customers'){echo 'menu-item-open';}?>" aria-haspopup="true" data-menu-toggle="hover">
                            <a href="javascript:;" class="menu-link menu-toggle">
                                <span class="svg-icon menu-icon">
                                    <i class="fa fa-address-book"></i>
                                </span>
                                <span class="menu-text custom-menu-text-style-class"><?= _lang($__language,'sidebar__menu_main_customers'); ?></span>
                                <i class="menu-arrow"></i>
                            </a>
                            <div class="menu-submenu">
                                <i class="menu-arrow"></i>
                                <ul class="menu-subnav">
                                    <li class="menu-item menu-item-parent" aria-haspopup="true">
                                        <span class="menu-link">
                                            <span class="menu-text custom-menu-text-style-class"><?= _lang($__language,'sidebar__menu_main_customers'); ?></span>
                                        </span>
                                    </li>

                                    <li class="menu-item" aria-haspopup="true">
                                        <a href="<?= url('/customers/add'); ?>" class="menu-link">
                                            <i class="menu-bullet menu-bullet-dot">
                                                <span></span>
                                            </i>
                                            <span class="menu-text custom-menu-text-style-class"><?= _lang($__language,'sidebar__menu_main_customers_new'); ?></span>
                                        </a>
                                    </li>

                                    <li class="menu-item" aria-haspopup="true">
                                        <a href="<?= url('/customers'); ?>" class="menu-link">
                                            <i class="menu-bullet menu-bullet-dot">
                                                <span></span>
                                            </i>
                                            <span class="menu-text custom-menu-text-style-class"><?= _lang($__language,'sidebar__menu_main_customers_listing'); ?></span>
                                        </a>
                                    </li>

                                    

                                    <li class="menu-item" aria-haspopup="true">
                                        <a href="<?= url('/customers/mawqat'); ?>" class="menu-link">
                                            <i class="menu-bullet menu-bullet-dot">
                                                <span></span>
                                            </i>
                                            <span class="menu-text custom-menu-text-style-class"><?= _lang($__language,'sidebar__menu_main_customers_mawqat'); ?></span>
                                        </a>
                                    </li>

                                    <li class="menu-item" aria-haspopup="true">
                                        <a href="<?= url('/customers/bank'); ?>" class="menu-link">
                                            <i class="menu-bullet menu-bullet-dot">
                                                <span></span>
                                            </i>
                                            <span class="menu-text custom-menu-text-style-class"><?= _lang($__language,'sidebar__menu_main_customers_bank'); ?></span>
                                        </a>
                                    </li>

                                    <li class="menu-item" aria-haspopup="true">
                                        <a href="<?= url('/customers/sarafy'); ?>" class="menu-link">
                                            <i class="menu-bullet menu-bullet-dot">
                                                <span></span>
                                            </i>
                                            <span class="menu-text custom-menu-text-style-class"><?= _lang($__language,'sidebar__menu_main_customers_sarafy'); ?></span>
                                        </a>
                                    </li>

                                </ul>
                            </div>
                        </li>
                    <?php } } ?>
                    
                    
                    <?php if(user_list_type() == 'black_list'){?>
                    <?php if(user_access('view_cheques') == true){?> 
                    <li class="menu-item <?php if($activeLink == 'cheques'){echo 'menu-item-active';}?>" aria-haspopup="true">
                        <a href="<?= url('/cheques'); ?>" class="menu-link">
                            <span class="svg-icon menu-icon">
                                <i class="fa fa-credit-card"></i>
                            </span>
                            <span class="menu-text custom-menu-text-style-class"><?= _lang($__language,'sidebar__menu_cheques'); ?></span>
                        </a>
                    </li>
                    <?php } } ?>

                    <?php if(user_list_type() == 'black_list'){?>
                    <?php if(user_access('view_transactions') == true){?> 
                    <li class="menu-item <?php if($activeLink == 'transactions'){echo 'menu-item-active';}?>" aria-haspopup="true">
                        <a href="<?= url('/transactions'); ?>" class="menu-link">
                            <span class="svg-icon menu-icon">
                                <i class="fa fa-random"></i>
                            </span>
                            <span class="menu-text custom-menu-text-style-class"><?= _lang($__language,'sidebar__menu_transactions'); ?></span>
                        </a>
                    </li>
                    <?php } } ?>
                    
                    
                    <?php if(user_access('view_employees') == true OR user_access('view_share_holders') == true){?>
                        <li class="menu-item menu-item-submenu <?php if($activeLink == 'hrm'){echo 'menu-item-open';}?>" aria-haspopup="true" data-menu-toggle="hover">
                            <a href="javascript:;" class="menu-link menu-toggle">
                                <span class="svg-icon menu-icon">
                                    <i class="far fa-user"></i>
                                </span>
                                <span class="menu-text custom-menu-text-style-class"><?= _lang($__language,'sidebar__menu_main_hrm'); ?></span>
                                <i class="menu-arrow"></i>
                            </a>
                            <div class="menu-submenu">
                                <i class="menu-arrow"></i>
                                <ul class="menu-subnav">
                                    <li class="menu-item menu-item-parent" aria-haspopup="true">
                                        <span class="menu-link">
                                            <span class="menu-text custom-menu-text-style-class"><?= _lang($__language,'sidebar__menu_main_hrm'); ?></span>
                                        </span>
                                    </li>

                                    <?php if(user_access('view_employees') == true){?>   
                                        <li class="menu-item <?php if($activeLink == 'employees'){echo 'menu-item-submenu menu-item-open';}?>" aria-haspopup="true">
                                            <a href="<?= url('/employees'); ?>" class="menu-link">
                                                <i class="menu-bullet menu-bullet-dot">
                                                    <span></span>
                                                </i>
                                                <span class="menu-text custom-menu-text-style-class"><?= _lang($__language,'sidebar__menu_employees'); ?></span>
                                            </a>
                                        </li>
                                    <?php } ?>
                                    <?php if(user_access('view_share_holders') == true){?>   
                                        <li class="menu-item <?php if($activeLink == 'share_holders'){echo 'menu-item-submenu menu-item-open';}?>" aria-haspopup="true">
                                            <a href="<?= url('/share-holders'); ?>" class="menu-link">
                                                <i class="menu-bullet menu-bullet-dot">
                                                    <span></span>
                                                </i>
                                                <span class="menu-text custom-menu-text-style-class"><?= _lang($__language,'sidebar__menu_share_holders'); ?></span>
                                            </a>
                                        </li>
                                    <?php } ?>

                                </ul>
                            </div>
                        </li>
                    <?php } ?>

                    


                    <?php if(user_list_type() == 'black_list'){?>
                    <?php if(user_access('balance_sheet') == true || user_access('balance_sheet_dab') || user_access('all_branches_balance_sheet') || user_access('dollars_balance') || user_access('debit_credit_balance') || user_access('profit_loss_statement') || user_access('micro_balance_sheet') || user_access('regular_customers_statement') || user_access('temporary_customers_statement') || user_access('hakiki_customers_statement')){?>
                        <li class="menu-item menu-item-submenu <?php if($activeLink == 'reports_dab' || $activeLink == 'currency_column_balance' || $activeLink == 'currency_balance' || $activeLink == 'grand_balance' || $activeLink == 'balance_in_dollars' || $activeLink == 'profit_loss' || $activeLink == 'micro_balance_sheet'){echo 'menu-item-open';}?>" aria-haspopup="true" data-menu-toggle="hover">
                            <a href="javascript:;" class="menu-link menu-toggle">
                                <span class="svg-icon menu-icon">
                                    <i class="fa fa-balance-scale" aria-hidden="true"></i>
                                </span>
                                <span class="menu-text custom-menu-text-style-class"><?= _lang($__language,'sidebar__menu_balance_sheets'); ?></span>
                                <i class="menu-arrow"></i>
                            </a>
                            <div class="menu-submenu">
                                <i class="menu-arrow"></i>
                                <ul class="menu-subnav">
                                    <li class="menu-item menu-item-parent" aria-haspopup="true">
                                        <span class="menu-link">
                                            <span class="menu-text custom-menu-text-style-class"><?= _lang($__language,'sidebar__menu_balance_sheets'); ?></span>
                                        </span>
                                    </li>
                                    
                              
                               

                                    <?php if(user_access('balance_sheet') == true){?>   
                                        <li class="menu-item <?php if($activeLink == 'currency_column_balance'){echo 'menu-item-submenu menu-item-open';}?>" aria-haspopup="true">
                                            <a href="<?= url('/balance/currency_column_balance'); ?>" class="menu-link">
                                                <i class="menu-bullet menu-bullet-dot">
                                                    <span></span>
                                                </i>
                                                <span class="menu-text custom-menu-text-style-class"><?= _lang($__language,'sidebar__menu_general_balance_sheet'); ?></span>
                                            </a>
                                        </li>
                                    <?php } ?>


                                    <?php if(user_access('dollars_balance') == true){?>   
                                        <li class="menu-item <?php if($activeLink == 'balance_in_dollars'){echo 'menu-item-submenu menu-item-open';}?>" aria-haspopup="true">
                                            <a href="<?= url('/balance/balance_in_dollars'); ?>" class="menu-link">
                                                <i class="menu-bullet menu-bullet-dot">
                                                    <span></span>
                                                </i>
                                                <span class="menu-text custom-menu-text-style-class"><?= _lang($__language,'sidebar__menu_balance_by_usd'); ?></span>
                                            </a>
                                        </li>
                                    <?php } ?>


                                    <?php if(user_access('debit_credit_balance') == true){?> 
                                    <li class="menu-item <?php if($activeLink == 'currency_balance'){echo 'menu-item-submenu menu-item-open';}?>" aria-haspopup="true">
                                        <a href="<?= url('/balance/currency_balance'); ?>" class="menu-link">
                                            <i class="menu-bullet menu-bullet-dot">
                                                <span></span>
                                            </i>
                                            <span class="menu-text custom-menu-text-style-class"><?= _lang($__language,'sidebar__menu_credit_debit_balance_sheet'); ?></span>
                                        </a>
                                    </li>
                                    <?php } ?>


                                    <?php if(user_access('all_branches_balance_sheet') == true){?> 
                                    <li class="menu-item <?php if($activeLink == 'grand_balance'){echo 'menu-item-submenu menu-item-open';}?>" aria-haspopup="true">
                                        <a href="<?= url('/balance/grand_balance'); ?>" class="menu-link">
                                            <i class="menu-bullet menu-bullet-dot">
                                                <span></span>
                                            </i>
                                            <span class="menu-text custom-menu-text-style-class"><?= _lang($__language,'sidebar__menu_branches_balance_sheet'); ?></span>
                                        </a>
                                    </li>
                                    <?php } ?>

                                    <?php if(user_access('profit_loss_statement') == true){?>
                                    <li class="menu-item <?php if($activeLink == 'profit_loss'){echo 'menu-item-submenu menu-item-open';}?>" aria-haspopup="true">
                                        <a href="<?= url('/balance/profit_loss'); ?>" class="menu-link">
                                            <i class="menu-bullet menu-bullet-dot">
                                                <span></span>
                                            </i>
                                            <span class="menu-text custom-menu-text-style-class"><?= _lang($__language,'sidebar__menu_profit_and_loss_statement'); ?></span>
                                        </a>
                                    </li>
                                <?php } ?>
                                <?php if(user_access('micro_balance_sheet') == true){?>
                                    <li class="menu-item <?php if($activeLink == 'micro_balance_sheet'){echo 'menu-item-submenu menu-item-open';}?>" aria-haspopup="true">
                                        <a href="<?= url('/balance/micro_balance_sheet'); ?>" class="menu-link">
                                            <i class="menu-bullet menu-bullet-dot">
                                                <span></span>
                                            </i>
                                            <span class="menu-text custom-menu-text-style-class"><?= _lang($__language,'sidebar__menu_micro_balance_sheet'); ?></span>
                                        </a>
                                    </li>
                                <?php } ?>
                                </ul>
                            </div>
                        </li>
                    <?php }} ?>

                    <?php if(user_access('debit_alert') == true OR user_access('neymar') == true OR user_access('teht_neymar') == true OR user_access('48_limit_cross') == true OR user_access('income_statement') == true OR user_access('customers_report') == true OR user_access('temporary_customers') == true OR user_access('regular_customers') == true OR user_access('exchange') == true OR user_access('sent_hawala') == true OR user_access('received_hawala') == true OR user_access('commission') == true OR user_access('customers_kyc_report') == true OR user_access('hokmy_kyc_report') == true OR user_access('activities') == true OR user_access('mashkok') == true OR user_access('customers_statement_report') == true OR user_access('commission_statement_report') == true){?>
                    <li class="menu-item menu-item-submenu <?php if($activeLink == 'reports'){echo 'menu-item-open';}?>" aria-haspopup="true" data-menu-toggle="hover">
                        <a href="javascript:;" class="menu-link menu-toggle">
                            <span class="svg-icon menu-icon">
                               
							   <i class="far fa-chart-bar"></i>
								
                            </span>
                            <span class="menu-text custom-menu-text-style-class"><?= _lang($__language,'sidebar__menu_main_reports'); ?></span>
                            <i class="menu-arrow"></i>
                        </a>
                        <div class="menu-submenu">
                            <i class="menu-arrow"></i>
                            <ul class="menu-subnav">
                                <li class="menu-item menu-item-parent" aria-haspopup="true">
                                    <span class="menu-link">
                                        <span class="menu-text custom-menu-text-style-class"><?= _lang($__language,'sidebar__menu_main_reports'); ?></span>
                                    </span>
                                </li>
                                
                               
                         

                            <?php if(user_access('customers_report') == true){?>
                                <li class="menu-item <?php if($activeLink == 'customers_report'){echo 'menu-item-submenu menu-item-open';}?>" aria-haspopup="true">
                                    <a href="<?= url('/reports/customers'); ?>" class="menu-link">
                                        <i class="menu-bullet menu-bullet-dot">
                                            <span></span>
                                        </i>
                                        <span class="menu-text custom-menu-text-style-class"><?= _lang($__language,'sidebar__menu_reports_customer'); ?></span>
                                    </a>
                                </li>
                            <?php } ?>
                          
                            
                           
                            <?php if(user_access('commission') == true){?>
                                <li class="menu-item <?php if($activeLink == 'commission_report'){echo 'menu-item-submenu menu-item-open';}?>" aria-haspopup="true">
                                    <a href="<?= url('/reports/commissions'); ?>" class="menu-link">
                                        <i class="menu-bullet menu-bullet-dot">
                                            <span></span>
                                        </i>
                                        <span class="menu-text custom-menu-text-style-class"><?= _lang($__language,'sidebar__menu_reports_commission'); ?></span>
                                    </a>
                                </li>
                            <?php } ?>
                           
                            
                            <?php if(user_access('activities') == true){?>
                                <li class="menu-item <?php if($activeLink == 'activities_report'){echo 'menu-item-submenu menu-item-open';}?>" aria-haspopup="true">
                                    <a href="<?= url('/reports/activities'); ?>" class="menu-link">
                                        <i class="menu-bullet menu-bullet-dot">
                                            <span></span>
                                        </i>
                                        <span class="menu-text custom-menu-text-style-class"><?= _lang($__language,'sidebar__menu_reports_activities'); ?></span>
                                    </a>
                                </li>
                            <?php } ?>
                            <?php if(user_access('mashkok') == true){?>
                                <li class="menu-item <?php if($activeLink == 'mashkok_report'){echo 'menu-item-submenu menu-item-open';}?>" aria-haspopup="true">
                                    <a href="<?= url('/reports/mashkok'); ?>" class="menu-link">
                                        <i class="menu-bullet menu-bullet-dot">
                                            <span></span>
                                        </i>
                                        <span class="menu-text custom-menu-text-style-class"><?= _lang($__language,'sidebar__menu_reports_mashkok'); ?></span>
                                    </a>
                                </li>
                            <?php } ?>
                            <?php if(user_access('customers_statement_report') == true){?>
                                <li class="menu-item <?php if($activeLink == 'activities_reportsdf'){echo 'menu-item-submenu menu-item-open';}?>" aria-haspopup="true">
                                    <a href="<?= url('/customers/statement-all-customers'); ?>" class="menu-link">
                                        <i class="menu-bullet menu-bullet-dot">
                                            <span></span>
                                        </i>
                                        <span class="menu-text custom-menu-text-style-class"><?= _lang($__language,'sidebar__menu_customers_statement'); ?></span>
                                    </a>
                                </li>
                            <?php } ?>
                            <?php if(user_access('commission_statement_report') == true){?>
                                <li class="menu-item <?php if($activeLink == 'activities_reportsdsff'){echo 'menu-item-submenu menu-item-open';}?>" aria-haspopup="true">
                                    <a href="<?= url('/customers/statement-all-commissions'); ?>" class="menu-link">
                                        <i class="menu-bullet menu-bullet-dot">
                                            <span></span>
                                        </i>
                                        <span class="menu-text custom-menu-text-style-class"><?= _lang($__language,'sidebar__menu_commissions_statement'); ?></span>
                                    </a>
                                </li>
                            <?php } ?>

                            <?php if(user_access('daily_profit_loss') == true){?>
                                <li class="menu-item <?php if($activeLink == 'activities_repsdortsdsff'){echo 'menu-item-submenu menu-item-open';}?>" aria-haspopup="true">
                                    <a href="<?= url('/reports/daily-profit-loss'); ?>" class="menu-link">
                                        <i class="menu-bullet menu-bullet-dot">
                                            <span></span>
                                        </i>
                                        <span class="menu-text custom-menu-text-style-class"><?= _lang($__language,'sidebar__menu_daily_profit_loss'); ?></span>
                                    </a>
                                </li>
                            <?php } ?>

                            <?php if(user_access('income_statement') == true){?>
                                <li class="menu-item <?php if($activeLink == 'activities_repsdortsdsff'){echo 'menu-item-submenu menu-item-open';}?>" aria-haspopup="true">
                                    <a href="<?= url('/reports/income-statement'); ?>" class="menu-link">
                                        <i class="menu-bullet menu-bullet-dot">
                                            <span></span>
                                        </i>
                                        <span class="menu-text custom-menu-text-style-class"><?= _lang($__language,'sidebar__menu_reports_income_statement'); ?></span>
                                    </a>
                                </li>
                            <?php } ?>

                            </ul>
                        </div>
                    </li>
                <?php } ?>
                    
                

                    <?php if(user_access('view_expense_types') == true || user_access('view_expenses')){?>
                        <li class="menu-item menu-item-submenu <?php if($activeLink == 'expenses' || $activeLink == 'expense_categories'){echo 'menu-item-open';}?>" aria-haspopup="true" data-menu-toggle="hover">
                            <a href="javascript:;" class="menu-link menu-toggle">
                                <span class="svg-icon menu-icon">
                                    <i class="fa fa-comment-alt"></i>
                                </span>
                                <span class="menu-text custom-menu-text-style-class"><?= _lang($__language,'sidebar__menu_main_expenses'); ?></span>
                                <i class="menu-arrow"></i>
                            </a>
                            <div class="menu-submenu">
                                <i class="menu-arrow"></i>
                                <ul class="menu-subnav">
                                    <li class="menu-item menu-item-parent" aria-haspopup="true">
                                        <span class="menu-link">
                                            <span class="menu-text custom-menu-text-style-class"><?= _lang($__language,'sidebar__menu_main_expenses'); ?></span>
                                        </span>
                                    </li>

                                    <?php if(user_access('view_expenses') == true){?>   
                                        <li class="menu-item <?php if($activeLink == 'expenses'){echo 'menu-item-submenu menu-item-open';}?>" aria-haspopup="true">
                                            <a href="<?= url('/expenses'); ?>" class="menu-link">
                                                <i class="menu-bullet menu-bullet-dot">
                                                    <span></span>
                                                </i>
                                                <span class="menu-text custom-menu-text-style-class"><?= _lang($__language,'sidebar__menu_expenses'); ?></span>
                                            </a>
                                        </li>
                                    <?php } ?>

                                    
                                    <?php if(user_access('view_expense_types') == true){?>   
                                        <li class="menu-item <?php if($activeLink == 'expense_categories'){echo 'menu-item-submenu menu-item-open';}?>" aria-haspopup="true">
                                            <a href="<?= url('/expenses/categories'); ?>" class="menu-link">
                                                <i class="menu-bullet menu-bullet-dot">
                                                    <span></span>
                                                </i>
                                                <span class="menu-text custom-menu-text-style-class"><?= _lang($__language,'sidebar__menu_expenses_categories'); ?></span>
                                            </a>
                                        </li>
                                    <?php } ?>

                                </ul>
                            </div>
                        </li>
                    <?php } ?>

                    

                  

                        <?php if(user_access('view_language') == true OR user_access('view_channels') == true OR user_access('view_branches') == true OR user_access('synchronization') == true OR user_access('view_currencies') == true OR user_access('view_users') == true OR user_access('calander') == true OR user_access('view_partners') == true OR user_access('view_agents') == true OR user_access('backup') == true){?>
                        <li class="menu-item menu-item-submenu <?php if($activeLink == 'data_import_export' || $activeLink == 'database_import_export' || $activeLink == 'database_import_export' || $activeLink == 'channels' || $activeLink == '#' || $activeLink == '#' || $activeLink == 'settings' || $activeLink == 'partners' || $activeLink == 'agents' || $activeLink == 'branches' || $activeLink == 'currencies' || $activeLink == 'currencies_rates' || $activeLink == 'users'){echo 'menu-item-open';}?>" aria-haspopup="true" data-menu-toggle="hover">
                            <a href="javascript:;" class="menu-link menu-toggle">
                                <span class="svg-icon menu-icon">
                                    <i class="fa fa-cog"></i>
                                </span>
                                <span class="menu-text custom-menu-text-style-class"><?= _lang($__language,'sidebar__menu_system_settings'); ?></span>
                                <i class="menu-arrow"></i>
                            </a>
                            <div class="menu-submenu">
                                <i class="menu-arrow"></i>
                                <ul class="menu-subnav">
                                    <li class="menu-item menu-item-parent" aria-haspopup="true">
                                        <span class="menu-link">
                                            <span class="menu-text custom-menu-text-style-class"><?= _lang($__language,'sidebar__menu_system_settings'); ?></span>
                                        </span>
                                    </li>

                                    <?php if(user_access('view_data_import_export') == true){?>   
                                        <li class="menu-item <?php if($activeLink == 'data_import_export'){echo 'menu-item-submenu menu-item-open';}?>" aria-haspopup="true">
                                            <a href="<?= url('/data-import-export'); ?>" class="menu-link">
                                                <i class="menu-bullet menu-bullet-dot">
                                                    <span></span>
                                                </i>
                                                <span class="menu-text custom-menu-text-style-class"><?= _lang($__language,'sidebar__menu_data_import_export'); ?></span>
                                            </a>
                                        </li>
                                    <?php } ?>

                                    <?php if(user_access('view_database_import_export') == true){?>   
                                        <li class="menu-item <?php if($activeLink == 'database_import_export'){echo 'menu-item-submenu menu-item-open';}?>" aria-haspopup="true">
                                            <a href="<?= url('/database-import-export'); ?>" class="menu-link">
                                                <i class="menu-bullet menu-bullet-dot">
                                                    <span></span>
                                                </i>
                                                <span class="menu-text custom-menu-text-style-class"><?= _lang($__language,'sidebar__menu_database_import_export'); ?></span>
                                            </a>
                                        </li>
                                    <?php } ?>

                                    <?php if(user_access('view_language') == true){?>   
                                        <li class="menu-item <?php if($activeLink == 'languages'){echo 'menu-item-submenu menu-item-open';}?>" aria-haspopup="true">
                                            <a href="<?= url('/languages'); ?>" class="menu-link">
                                                <i class="menu-bullet menu-bullet-dot">
                                                    <span></span>
                                                </i>
                                                <span class="menu-text custom-menu-text-style-class"><?= _lang($__language,'sidebar__menu_languages'); ?></span>
                                            </a>
                                        </li>
                                    <?php } ?>

                                    <?php if(user_access('view_font_styling') == true){?>   
                                        <li class="menu-item <?php if($activeLink == 'font_styling'){echo 'menu-item-submenu menu-item-open';}?>" aria-haspopup="true">
                                            <a href="<?= url('/font-styling'); ?>" class="menu-link">
                                                <i class="menu-bullet menu-bullet-dot">
                                                    <span></span>
                                                </i>
                                                <span class="menu-text custom-menu-text-style-class"><?= _lang($__language,'sidebar__menu_font_styling'); ?></span>
                                            </a>
                                        </li>
                                    <?php } ?>

                                    <?php if(user_access('view_channels') == true){?>  
                                    <li class="menu-item <?php if($activeLink == 'channels'){echo 'menu-item-submenu menu-item-open';}?>" aria-haspopup="true">
                                        <a href="<?= url('/channels'); ?>" class="menu-link">
                                            <i class="menu-bullet menu-bullet-dot">
                                                <span></span>
                                            </i>
                                            <span class="menu-text custom-menu-text-style-class"><?= _lang($__language,'sidebar__menu_channels'); ?></span>
                                        </a>
                                    </li>
                                    <?php } ?>

                                    <li class="menu-item <?php if($activeLink == 'expense_account'){echo 'menu-item-submenu menu-item-open';}?>" aria-haspopup="true">
                                        <a href="<?= url('/settings/expense-account'); ?>" class="menu-link">
                                            <i class="menu-bullet menu-bullet-dot">
                                                <span></span>
                                            </i>
                                            <span class="menu-text custom-menu-text-style-class"><?= _lang($__language,'sidebar__menu_expense_account'); ?></span>
                                        </a>
                                    </li>

                                    <?php if(user_list_type() == 'black_list'){?>

                                    <?php if(user_access('view_branches') == true){?>   
                                        <li class="menu-item <?php if($activeLink == 'branches'){echo 'menu-item-submenu menu-item-open';}?>" aria-haspopup="true">
                                            <a href="<?= url('/branches'); ?>" class="menu-link">
                                                <i class="menu-bullet menu-bullet-dot">
                                                    <span></span>
                                                </i>
                                                <span class="menu-text custom-menu-text-style-class"><?= _lang($__language,'sidebar__menu_branches'); ?></span>
                                            </a>
                                        </li>
                                    <?php } ?>


                                    <?php if($sync_host == 'local'){?>
                                    <?php if(user_access('synchronization') == true){?>   
                                        <li class="menu-item <?php if($activeLink == 'synchronization'){echo 'menu-item-submenu menu-item-open';}?>" aria-haspopup="true">
                                            <a href="<?= url('/synchronization'); ?>" class="menu-link">
                                                <i class="menu-bullet menu-bullet-dot">
                                                    <span></span>
                                                </i>
                                                <span class="menu-text custom-menu-text-style-class"><?= _lang($__language,'sidebar__menu_synchronization'); ?></span>
                                            </a>
                                        </li>
                                    <?php } ?>
                                    <?php } ?>

                                    <?php if(user_access('view_currencies') == true){?>   
                                        <li class="menu-item <?php if($activeLink == 'currencies'){echo 'menu-item-submenu menu-item-open';}?>" aria-haspopup="true">
                                            <a href="<?= url('/currencies'); ?>" class="menu-link">
                                                <i class="menu-bullet menu-bullet-dot">
                                                    <span></span>
                                                </i>
                                                <span class="menu-text custom-menu-text-style-class"><?= _lang($__language,'sidebar__menu_currencies'); ?></span>
                                            </a>
                                        </li>

                                        <li class="menu-item <?php if($activeLink == 'currencies_rates'){echo 'menu-item-submenu menu-item-open';}?>" aria-haspopup="true">
                                            <a href="<?= url('/currency-rates'); ?>" class="menu-link">
                                                <i class="menu-bullet menu-bullet-dot">
                                                    <span></span>
                                                </i>
                                                <span class="menu-text custom-menu-text-style-class"><?= _lang($__language,'sidebar__menu_currencies_rates'); ?></span>
                                            </a>
                                        </li>
                                    <?php } ?>

                                    <?php if(user_access('view_users') == true){?>   
                                        <li class="menu-item <?php if($activeLink == 'users'){echo 'menu-item-submenu menu-item-open';}?>" aria-haspopup="true">
                                            <a href="<?= url('/users'); ?>" class="menu-link">
                                                <i class="menu-bullet menu-bullet-dot">
                                                    <span></span>
                                                </i>
                                                <span class="menu-text custom-menu-text-style-class"><?= _lang($__language,'sidebar__menu_users'); ?></span>
                                            </a>
                                        </li>
                                    <?php } ?>


                                    <?php } ?>

                                    <?php if(user_access('calander') == true){?>   
                                        <li class="menu-item <?php if($activeLink == 'settings'){echo 'menu-item-submenu menu-item-open';}?>" aria-haspopup="true">
                                            <a href="<?= url('/settings'); ?>" class="menu-link">
                                                <i class="menu-bullet menu-bullet-dot">
                                                    <span></span>
                                                </i>
                                                <span class="menu-text custom-menu-text-style-class"><?= _lang($__language,'sidebar__menu_calander'); ?></span>
                                            </a>
                                        </li>
                                    <?php } ?>


                                    <?php if(user_access('view_partners') == true){?>   
                                        <li class="menu-item <?php if($activeLink == 'partners'){echo 'menu-item-submenu menu-item-open';}?>" aria-haspopup="true">
                                            <a href="<?= url('/partners'); ?>" class="menu-link">
                                                <i class="menu-bullet menu-bullet-dot">
                                                    <span></span>
                                                </i>
                                                <span class="menu-text custom-menu-text-style-class"><?= _lang($__language,'sidebar__menu_partners'); ?></span>
                                            </a>
                                        </li>
                                    <?php } ?>

                                    <?php if(user_access('view_agents') == true){?>   
                                        <li class="menu-item <?php if($activeLink == 'agents'){echo 'menu-item-submenu menu-item-open';}?>" aria-haspopup="true">
                                            <a href="<?= url('/agents'); ?>" class="menu-link">
                                                <i class="menu-bullet menu-bullet-dot">
                                                    <span></span>
                                                </i>
                                                <span class="menu-text custom-menu-text-style-class"><?= _lang($__language,'sidebar__menu_agents'); ?></span>
                                            </a>
                                        </li>
                                    <?php } ?>


                                    <?php if(user_access('backup') == true){?>   
                                        <li class="menu-item <?php if($activeLink == 'partners'){echo 'menu-item-submenu menu-item-open';}?>" aria-haspopup="true">
                                            <a href="<?= url('/settings/database_backup'); ?>" class="menu-link">
                                                <i class="menu-bullet menu-bullet-dot">
                                                    <span></span>
                                                </i>
                                                <span class="menu-text custom-menu-text-style-class"><?= _lang($__language,'sidebar__menu_database_backup'); ?></span>
                                            </a>
                                        </li>
                                    <?php } ?>

                                </ul>
                            </div>
                        </li>
                    <?php } ?>


                  

                <?php } ?>
                <!-- is customer condition -->
            </ul>
            <!--end::Menu Nav-->
        </div>
        <!--end::Menu Container-->
    </div>
    <!--end::Aside Menu-->
</div>
<!--end::Aside-->

<?php 
if(check_branch_exist() == 'not_found'){ ?>
    <div class="row" style="margin: 0; margin-top: 30px;">
        <div class="col-md-12">
            <div class="alert alert-danger" style="<?php if(theme_settings('rtl') == 'yes'){echo 'text-align: right !important;';}?>">
                <?= _lang($__language,'sidebar__branch_missing_note'); ?>
            </div>
        </div>
    </div>
<?php } ?>