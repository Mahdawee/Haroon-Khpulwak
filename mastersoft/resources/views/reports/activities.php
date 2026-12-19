<style type="text/css">

    .header-fixed.subheader-fixed.subheader-enabled .wrapper {
        padding-top: 50px;
    }
    .card.card-custom > .card-body {
        padding: 0.5rem 1rem !important;
    }
    th{padding-top: 0.6rem !important; padding-bottom: 0.6rem !important;}
    td{padding-top: 0.4rem !important; padding-bottom: 0.4rem !important;}
</style>

<!-- begin::Content--> 
<div class="content d-flex flex-column flex-column-fluid" id="kt_content">
    <!--begin::Entry-->
    <div class="d-flex flex-column-fluid">
        <!--begin::Container-->
        <div class="container-fluid">
            <!--begin::Dashboard-->
            <div class="row">
                <div class="col-md-12">
                    <div class="card-body bg-white mb-6 mt-3">
                        <form action="<?php echo url('/reports/activities');?>">
                            <div class="row clearfix">

                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label><?= _lang($__language,'activities_report__filters_branch'); ?></label>
                                        <select class="chosen-select form-control customSelect" data-live-search="true" name="branch">
                                            <option value=""><?= _lang($__language,'activities_report__filters_branch'); ?></option>
                                            <?php foreach($branches as $row):?>
                                            <option <?php if($branch == $row['uid']){echo "selected='selected'";}?> value="<?php echo $row['uid']; ?>"><?php echo $row['name']; ?></option>
                                        <?php endforeach;?>
                                        </select>
                                    </div>
                                </div>

                                <div class="col-md-3">
                                    <div class="form-group" style="display: block; width: 100%;">
                                        <label><?= _lang($__language,'activities_report__listing_thead_module'); ?></label>
                                        <select class="chosen-select form-control customSelectDB" name="module">
                                            <option <?php if($module == 'all'){ echo 'selected="selected"'; } ?> value="all"><?= _lang($__language,'activities_report___module_dropdown_option_all'); ?></option>
                                            <option <?php if($module == 'journal'){ echo 'selected="selected"'; } ?> value="journal"><?= _lang($__language,'activities_report___module_dropdown_option_journal'); ?></option>
                                            <option <?php if($module == 'exchange'){ echo 'selected="selected"'; } ?> value="exchange"><?= _lang($__language,'activities_report___module_dropdown_option_exchange'); ?></option>
                                            <option <?php if($module == 'sent_Hawala'){ echo 'selected="selected"'; } ?> value="sent_Hawala"><?= _lang($__language,'activities_report___module_dropdown_option_sent_hawala'); ?></option>
                                            <option <?php if($module == 'received_hawala'){ echo 'selected="selected"'; } ?> value="received_hawala"><?= _lang($__language,'activities_report___module_dropdown_option_received_hawala'); ?></option>
                                            <option <?php if($module == 'transaction'){ echo 'selected="selected"'; } ?> value="transaction"><?= _lang($__language,'activities_report___module_dropdown_option_transaction'); ?></option>
                                            <option <?php if($module == 'expenses'){ echo 'selected="selected"'; } ?> value="expenses"><?= _lang($__language,'activities_report___module_dropdown_option_expenses'); ?></option>
                                            <option <?php if($module == 'cheques'){ echo 'selected="selected"'; } ?> value="cheques"><?= _lang($__language,'activities_report___module_dropdown_option_cheques'); ?></option>
                                            <
                                        </select>
                                    </div>
                                </div>

                                <div class="col-md-2">
                                    <?php
                                    if($calendar == 'english'){ ?>
                                        <div class="form-group">
                                            <label><?= _lang($__language,'activities_report__filters_from'); ?></label>
                                            <input type="date" name="from" value="<?= $from; ?>" placeholder="<?= _lang($__language,'activities_report__filters_from'); ?>" class="form-control">
                                        </div>
                                    <?php } else{?>
                                        <div class="form-group">
                                            <label><?= _lang($__language,'activities_report__filters_from'); ?></label>
                                            <input type="text" name="from" value="<?= $from; ?>" placeholder="<?= _lang($__language,'activities_report__filters_from'); ?>" class="form-control persian-date">
                                        </div>
                                    <?php } ?>
                                </div>
                                <div class="col-md-2">
                                    <?php
                                    if($calendar == 'english'){ ?>
                                        <div class="form-group">
                                            <label><?= _lang($__language,'activities_report__filters_to'); ?></label>
                                            <input type="date" name="to" value="<?= $to; ?>" placeholder="<?= _lang($__language,'activities_report__filters_to'); ?>" class="form-control">
                                        </div>
                                    <?php } else{?>
                                        <div class="form-group">
                                            <label><?= _lang($__language,'activities_report__filters_to'); ?></label>
                                            <input type="text" name="to" value="<?= $to; ?>" placeholder="<?= _lang($__language,'activities_report__filters_to'); ?>" class="form-control persian-date">
                                        </div>
                                    <?php } ?>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">                             
                                        <input type="submit" style="margin-top: 22px;" class="btn btn-success btn-shadow font-weight-bold filter_btn" value="<?= _lang($__language,'activities_report__filters_search'); ?>" />
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <!--begin::Row-->
            <div class="row">
                <div class="col-md-12">
                    <div class="card card-custom">
                        <div class="card-body">

                            <h1 class="text-center"><?= _lang($__language,'activities_report__title'); ?></h1>

                            <div class="table-responsive" style="margin-top: 10px;">
                                <table class="table table-bordered table-head-custom table-checkable custom-datatable-long">
                                    <thead>
                                        <tr class="text-center">
                                            <th class="bg-warning"><?= _lang($__language,'activities_report__listing_thead_sr_num'); ?></th>
                                            <th class="bg-warning"><?= _lang($__language,'activities_report__listing_thead_date'); ?></th>
                                            <th class="no-sorting bg-warning"><?= _lang($__language,'activities_report__listing_thead_module'); ?></th>
                                            <th class="no-sorting bg-warning"><?= _lang($__language,'activities_report__listing_thead_activity'); ?></th>
                                            <th class="no-sorting bg-warning"><?= _lang($__language,'activities_report__listing_thead_details'); ?></th>
                                            <th class="no-sorting bg-warning"><?= _lang($__language,'activities_report__listing_thead_by'); ?></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                            <?php 
                                                $sr_num = 1;
                                                foreach($pageData as $row){ ?>
                                            <tr class="text-center">
                                                <td><?= $sr_num++; ?></td>
                                                <td>
                                                    <?php echo display_true_date($row['activity_time']); ?>
                                                    <br>
                                                    <span class="badge badge-warning" style="padding: 0.3em 0.3em; color: #fff; font-size: 10px;">
                                                        <?php echo date("h:i:s a",strtotime($row['activity_time'])); ?>
                                                    </span> 
                                                </td>

                                                <td><?= _lang($__language,'activities_report___module_dropdown_option_'.$row['module']); ?></td>
                                                <td><?= _lang($__language,'activities_report__listing_thead_activity_'.$row['activity']); ?></td>
                                                <?php
                                                    if(!empty($row['url'])){$url = url('/').$row['url']; $target = '_blank';}else{$url = 'javascript:void(0)'; $target = '_self';}
                                                ?>
                                                <td>
                                                    <!-- <a href="<?= $url; ?>" target="<?= $target; ?>" class="font-weight-bolder"><?= $row['details']; ?></a> -->
                                                    <?= $row['details']; ?>
                                                </td>
                                                <td><?= $row['user_name']; ?></td>
                                            </tr>
                                        <?php } ?>
                                    </tbody>
                                </table>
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
