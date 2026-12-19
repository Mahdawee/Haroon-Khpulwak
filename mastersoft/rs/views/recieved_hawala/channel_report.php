<style type="text/css">
    .records-stats{display: none;}
    .dt-buttons{display: none;}
    th{border-color: black !important; color: black !important; font-weight: 700 !important; font-size: 16px !important; padding: 5px !important;}
    td{border-color: black !important; color: black !important; font-weight: 600 !important; font-size: 13px !important; padding: 5px !important;}


    @media print { 
        @page { size: landscape; }
        ::-webkit-scrollbar { display: none; }
        #kt_header{display: none;}
        #kt_wrapper{width: 100%; margin: 0 auto; padding: 0; background: #fff; }
        #kt_aside{display: none !important;}
        #kt_header_mobile{display: none !important;}
        #kt_footer{display: none !important;}
        #kt_scrolltop{display: none;}
        #heading_none{display: none;}
        #channel-report-filter-form{display: none !important;}
        #pagination-pages{display: none !important;}
        th{border-color: black !important; color: black !important; font-weight: 700 !important; font-size: 17px !important;}
        td{border-color: black !important; color: black !important; font-weight: 600 !important; font-size: 15px !important;}
        strong{font-size: 16px !important;}
        .h1{font-size: 25px !important;}
    }



</style>

<?php 
    $fax_array = [];
    $number_of_pages = $records['last_page'];
    for ($i=1; $i <= $number_of_pages; $i++) { 
        $fax_array[$i] = $i;
    }

?>



<div class="content d-flex flex-column flex-column-fluid" id="kt_content">
    <div class="subheader py-2 py-lg-4 subheader-solid" id="kt_subheader">
        <div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
            <!--begin::Info-->
            <div class="d-flex align-items-center flex-wrap mr-2">
                <!--begin::Page Title-->
                <h5 class="text-dark font-weight-bold mt-2 mb-2 mr-5 fw-9"><?= _lang($__language,'received_hawala__breadcrums_main'); ?></h5>
                <!--end::Page Title-->
                <!--begin::Actions-->
                <div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-4 bg-gray-200"></div>
                <span class="font-weight-bold mr-4"><?= _lang($__language,'received_hawala__breadcrums_list'); ?></span>
                <!-- <a href="#" class="btn btn-light-warning font-weight-bolder btn-sm">Add New</a> -->
                <!--end::Actions-->
            </div>
            <!--end::Info-->
        </div>
    </div>
    <!--begin::Entry-->
    <div class="d-flex flex-column-fluid">
        <!--begin::Container-->
        <div class="container-fluid">
            <!--begin::Dashboard-->
            <!--begin::Row-->
            <div class="row">
                <div class="col-md-12">
                    <div class="card card-custom">
                        <div class="card-header flex-wrap border-0 pt-0 pb-0" id="heading_none">
                            <div class="card-title m-0">
                                <h1 class="card-label m-0"  style="font-weight: 900; font-size: 20px !important;"><?= _lang($__language,'channel_received_hawala_mo_report__title'); ?> </h1>
                            </div>
                            <div class="card-toolbar">
                                <!--end::Dropdown-->
                                <!--begin::Button-->
                            </div>
                        </div>
                        <div class="card-body p-2">
                            <!--begin: Datatable-->
                            <form id="channel-report-filter-form" action="<?php echo url('/channel-received-hawala-report');?>">
                                <div class="row mb-4">
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label><?= _lang($__language,'channel_received_hawala_mo_report__filer_channel'); ?></label>
                                            <select class="chosen-select form-control customSelect" name="channel">
                                                <option value=""><?= _lang($__language,'channel_received_hawala_mo_report__filer_channel_placeholder'); ?></option>
                                                <?php foreach($channels as $row):?>
                                                    <option value="<?php echo $row['account']; ?>" <?php if($channel == $row['account']){ echo 'selected="selected"'; } ?>><?php echo $row['name']." (".$row['account_name'].")"; ?></option>
                                                <?php endforeach;?>
                                                <?php foreach($branches_company_accounts as $row):?>
                                                    <option value="<?php echo $row['uid']; ?>" <?php if($channel == $row['uid']){ echo 'selected="selected"'; } ?>><?php echo $row['account']." (".customer_name($row['uid']).")"; ?></option>
                                                <?php endforeach;?>
                                                <?php foreach($branches_accounts as $row){
                                                    if(array_key_exists($row['uid'], $channels)){continue;}
                                                ?>
                                                    <option value="<?php echo $row['uid']; ?>" <?php if($channel == $row['uid']){ echo 'selected="selected"'; } ?>><?php echo $row['account']." (".customer_name($row['uid']).")"; ?></option>
                                                <?php } ?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <?php
                                        if($calendar == 'english'){ ?>
                                            <div class="form-group">
                                                <label><?= _lang($__language,'channel_received_hawala_mo_report__filer_date'); ?></label>
                                                <input type="date" name="filter_date" value="<?= $filter_date; ?>" placeholder="<?= _lang($__language,'channel_received_hawala_mo_report__filer_date_placeholder'); ?>" class="form-control">
                                            </div>
                                        <?php } else{?>
                                            <div class="form-group">
                                                <label><?= _lang($__language,'channel_received_hawala_mo_report__filer_date'); ?></label>
                                                <input type="text" name="filter_date" value="<?= $filter_date; ?>" placeholder="<?= _lang($__language,'channel_received_hawala_mo_report__filer_date_placeholder'); ?>" class="form-control persian-date">
                                            </div>
                                        <?php } ?>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label><?= _lang($__language,'channel_received_hawala_mo_report__filer_fax_number'); ?></label>
                                            <select class="chosen-select form-control customSelect" name="page">
                                                <?php foreach($fax_array as $row):?>
                                                <option value="<?php echo $row; ?>" <?php if($fax_number == $row){ echo 'selected="selected"'; } ?>><?php echo $row; ?></option>
                                            <?php endforeach;?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-2" style="margin-top: 23px;">
                                        <div class="form-group">                             
                                            <input type="submit" class="btn btn-success btn-shadow filter_btn" value="<?= _lang($__language,'channel_received_hawala_mo_report__filer_btn_search'); ?>" />
                                        </div>
                                    </div>
                                    <div class="col-md-2" style="margin-top: 23px;">
                                        <div class="form-group">                             
                                            <input onclick="window.print()" type="button" class="btn btn-info btn-shadow" value="<?= _lang($__language,'channel_received_hawala_mo_report__filer_btn_print'); ?>" />
                                        </div>
                                    </div>
                                </div>
                            </form>
                            
                            <!-- show all columns -->
                            <div class="table-responsive">
                                <table class="table table-bordered hawala-report-table mb-0" style="width: 100%;">
                                    <thead>
                                        <tr class="text-center">
                                            <th colspan="3" class="text-center"><?= user_branch_name(user_branch_id()); ?></th>
                                            <th style="background: black !important; color: white !important;"><?= _lang($__language,'channel_received_hawala_mo_report__title_fax_number'); ?></th>
                                            <th style="background: yellow !important; color: black !important;"><?= $fax_number; ?></th>
                                            <th style="background: black !important; color: white !important;"><?= _lang($__language,'channel_received_hawala_mo_report__title_date'); ?></th>
                                            <th style="background: #edbcc4ab !important; "><?= $filter_date; ?></th>
                                            <th style="background: #edbcc4ab !important; " colspan="3"><?php if(!empty($channel_data)){ echo $channel_data['name'].' ('.$channel_data['account_name'].')'; } ?></th>
                                        </tr>
                                        <tr class="text-center">
                                            <th class="min-w-50px w-50px"><?= _lang($__language,'channel_received_hawala_mo_report__title_thead_rec_hawala_num'); ?></th>
                                            <th class="min-w-80px w-80px"><?= _lang($__language,'channel_received_hawala_mo_report__title_thead_sender'); ?></th>
                                            <th class="min-w-80px w-80px"><?= _lang($__language,'channel_received_hawala_mo_report__title_thead_receiver'); ?></th>
                                            <th class="min-w-80px w-80px"><?= _lang($__language,'channel_received_hawala_mo_report__title_thead_province'); ?></th>
                                            <th class="min-w-120px w-120px"><?= _lang($__language,'channel_received_hawala_mo_report__title_thead_amount'); ?></th>
                                            <th class="min-w-80px w-80px"><?= _lang($__language,'channel_received_hawala_mo_report__title_thead_rate'); ?></th>
                                            <th class="min-w-120px w-120px"><?= _lang($__language,'channel_received_hawala_mo_report__title_thead_ex_amount'); ?></th>
                                            <th class="min-w-80px w-80px"><?= _lang($__language,'channel_received_hawala_mo_report__title_thead_nic'); ?></th>
                                            <th class="min-w-80px w-80px"><?= _lang($__language,'channel_received_hawala_mo_report__title_thead_mobile'); ?></th>
                                            <th class="min-w-200px w-200px"><?= _lang($__language,'channel_received_hawala_mo_report__title_thead_signature'); ?></th>
                                        </tr>
                                    </thead>

                                    <tbody id="page-records-body">
                                        <?php 
                                        $rec_currency_totals = array();
                                        $send_currency_totals = array();

                                        foreach($pageData as $row){
                                            if(!array_key_exists($row['rec_currency'], $rec_currency_totals))
                                            {
                                                $rec_currency_totals[$row['rec_currency']] = array();
                                            }
                                            $rec_currency_totals[$row['rec_currency']][] = $row['rec_amount'];

                                            if(!array_key_exists($row['send_currency'], $send_currency_totals))
                                            {
                                                $send_currency_totals[$row['send_currency']] = array();
                                            }
                                            $send_currency_totals[$row['send_currency']][] = $row['send_amount'];
                                        ?>
                                            <tr class="text-center">
                                                <td style="padding-top: 20px !important; padding-bottom: 20px !important;"><?= $row['rec_hawala_num'].'<br>'.$row['hawala_num_manual']; ?></td>
                                                <td style="padding-top: 20px !important; padding-bottom: 20px !important;"><?= $row['sender_name']; ?></td>
                                                <td style="padding-top: 20px !important; padding-bottom: 20px !important;"><?= $row['reciever_name']; ?></td>
                                                <td style="padding-top: 20px !important; padding-bottom: 20px !important;"><?= $row['province']; ?></td>
                                                <td class="font-manage" style=" padding-top: 20px !important; padding-bottom: 20px !important;"><?= currency_symbol($row['rec_currency'])." ".number_format((float)$row['rec_amount'], 2);?></td>
                                                <td style="padding-top: 20px !important; padding-bottom: 20px !important;"><?= $row['rate']; ?></td>
                                                <td class="font-manage" style=" padding-top: 20px !important; padding-bottom: 20px !important;"><?= currency_symbol($row['send_currency'])." ".number_format((float)$row['send_amount'], 2);?></td>
                                                <td style="padding-top: 20px !important; padding-bottom: 20px !important;"><?= $row['nic']; ?></td>
                                                <td style="padding-top: 20px !important; padding-bottom: 20px !important;"><?= $row['mobile']; ?></td>
                                                <td ><?= $row['transfer_details'].'<br>'.$row['description']; ?></td>
                                            </tr>
                                        <?php } ?>
                                        <?php for ($i=1; $i <= $empty_rows ; $i++){ ?>
                                                <tr class="text-center">
                                                    <td style="padding-top: 30px !important; padding-bottom: 30px !important;"></td>
                                                    <td style="padding-top: 30px !important; padding-bottom: 30px !important;"></td>
                                                    <td style="padding-top: 30px !important; padding-bottom: 30px !important;"></td>
                                                    <td style="padding-top: 30px !important; padding-bottom: 30px !important;"></td>
                                                    <td class="font-manage" style=" padding-top: 30px !important; padding-bottom: 30px !important;"></td>
                                                    <td style="padding-top: 30px !important; padding-bottom: 30px !important;"></td>
                                                    <td class="font-manage" style=" padding-top: 30px !important; padding-bottom: 30px !important;"></td>
                                                    <td style="padding-top: 30px !important; padding-bottom: 30px !important;"></td>
                                                    <td style="padding-top: 30px !important; padding-bottom: 30px !important;"></td>
                                                    <td ></td>
                                                </tr>
                                        <?php } ?>
                                    </tbody>
                                </table>

                                <table style="width: 100%;">
                                    <tr>
                                        <td>
                                            <table class="table table-bordered" style="width: 100%;">
                                                <tr>
                                                    <td style="background: yellow !important; color: black !important; font-weight: 700 !important; font-size: 16px !important;"><?= _lang($__language,'channel_received_hawala_mo_report__title_thead_total'); ?></td>
                                                    <?php if(!empty($rec_currency_totals)){
                                                    foreach($rec_currency_totals as $r_cr => $row){
                                                ?>
                                                    <div class="col-md-3">
                                                        <td style="background: #edbcc4ab !important;">
                                                            <strong style="font-size: 14px; color: black !important; font-weight: 800;"><?php echo currency_symbol($r_cr); ?></strong>
                                                            <strong style="font-size: 14px; color: black !important; font-weight: 800;"><?= amount_number_format(array_sum($row)); ?></strong>
                                                        </td>
                                                    </div>
                                                <?php } }?>
                                                </tr>
                                            </table>
                                        </td>
                                        <td>
                                            <table class="table table-bordered" style="width: 100%;">
                                                <tr>
                                                    <td style="background: yellow !important; color: black !important; font-weight: 700 !important; font-size: 16px !important;"><?= _lang($__language,'channel_received_hawala_mo_report__title_thead_ex_total'); ?></td>
                                                    <?php if(!empty($send_currency_totals)){
                                                    foreach($send_currency_totals as $s_cr => $row){
                                                ?>
                                                    <div class="col-md-3">
                                                        <td style="background: #edbcc4ab !important;">
                                                            <strong style="font-size: 14px; color: black !important; font-weight: 800;"><?php echo currency_symbol($s_cr); ?></strong>
                                                            <strong style="font-size: 14px; color: black !important; font-weight: 800;"><?= amount_number_format(array_sum($row)); ?></strong>
                                                        </td>
                                                    </div>
                                                <?php } }?>
                                                </tr>
                                            </table>
                                        </td>
                                    </tr>
                                </table>
                            </div>
                            <!-- show all columns -->
                            

                            <!--end: Datatable-->
                            <div class="pagination-wrap hide-table-info">
                                <div class="row">
                                    <div class="col-md-6" id="pagination-stats">
                                        <span class="records-stats">Showing <?= (float)$records['from']; ?> - <?= (float)$records['to']; ?> of <?= $records['total']; ?></span>
                                    </div>
                                    <div class="col-md-6 text-right" id="pagination-pages">
                                        <?= $pagination; ?>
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