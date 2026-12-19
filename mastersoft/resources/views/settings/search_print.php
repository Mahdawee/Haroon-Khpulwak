<style type="text/css">
    #kt_header{display: none;}
    #kt_wrapper{width: 100%; margin: 0 auto; padding: 0; background: #fff; }
    #kt_aside{display: none !important;}
    #kt_header_mobile{display: none !important;}
    #kt_footer{display: none !important;}
    #kt_scrolltop{display: none;}
    th,td{text-align: center;}
    th{padding-top: 0.4rem !important; padding-bottom: 0.4rem !important;}
    td{padding-top: 0.2rem !important; padding-bottom: 0.2rem !important;}
    @media print { 
        ::-webkit-scrollbar { display: none; }
        th{font-size: 22px !important; padding-top: 0.4rem !important; padding-bottom: 0.4rem !important;}
        td{font-size: 19px !important; padding-top: 0.2rem !important; padding-bottom: 0.2rem !important;}
        a{text-decoration: none !important;}
    }
    
</style>

<div class="row" style="margin: 0; margin-top: 6px; margin-top: 6px;">
    <div class="col-md-12 text-center" style="text-align: center;">
        <img style="width: 100%;" src="<?php echo get_branch_voucher(); ?>" alt="banner" />
    </div>
</div>

<div class="row mb-4" style="margin: 0; margin-top: 6px;"><div class="col-md-12"><h2><?= $name; ?></h2></div></div>
<div class="table-responsive">
    <table class="table table-bordered">
        <thead>
            <tr>
                <th style="padding: 6px; font-weight: 800 !important; background: #fff; font-size: 16px;"><?= _lang($__language,'dashboard__search_popup_thead_currency'); ?></th>
                <th style="padding: 6px; font-weight: 800 !important; background: #fff; font-size: 16px;"><?= _lang($__language,'dashboard__search_popup_thead_currency_balance'); ?></th>
                <th style="padding: 6px; font-weight: 800 !important; background: #fff; font-size: 16px;"><?= _lang($__language,'dashboard__search_popup_thead_currency_rate'); ?></th>
                <th style="padding: 6px; font-weight: 800 !important; background: #fff; font-size: 16px;"><?= _lang($__language,'dashboard__search_popup_thead_currency_ex_balance'); ?></th>
            </tr>
        </thead>
        <tbody class="search-result-div">
            <?= $pageDate; ?>            
        </tbody>
    </table>
</div>
<script type="text/javascript">
    $(document).ready(function()
    {
        window.print();
    });

    window.onafterprint = function(){
       window.close();
    }
</script>