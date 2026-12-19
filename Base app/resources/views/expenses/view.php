
<!-- begin::Content--> 
<div class="content d-flex flex-column flex-column-fluid" id="kt_content">
    <div class="subheader py-2 py-lg-4 subheader-solid" id="kt_subheader">
        <div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
            <!--begin::Info-->
            <div class="d-flex align-items-center flex-wrap mr-2">
                <!--begin::Page Title-->
                <h5 class="text-dark font-weight-bold mt-2 mb-2 mr-5 fw-9"><?= _lang($__language,'expenses__breadcrums_main'); ?></h5>
                <!--end::Page Title-->
                <!--begin::Actions-->
                <div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-4 bg-gray-200"></div>
                <span class="font-weight-bold mr-4"><?= _lang($__language,'expenses__breadcrums_list'); ?></span>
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
            <div class="row">
                <div class="col-md-12">
                    <div class="card-body bg-white mb-6 mt-3">
                        <form action="<?= url('/expenses'); ?>">
                            <div class="row clearfix">
                                <div class="col-md-10">
                                    <div class="row clearfix">
                                        <div class="col-md-3 ">
                                            <div class="form-group">
                                                <label><?= _lang($__language,'expenses__filters_category'); ?></label>
                                                <select class="chosen-select form-control customSelect" name="category">
                                                    <option value=""><?= _lang($__language,'expenses__filters_category_placeholder'); ?></option>
                                                    <?php foreach($categories as $category):?>
                                                    <option value="<?php echo $category['uid']; ?>" <?php if($category_id == $category['uid']){ echo 'selected="selected"'; } ?>><?php echo $category['name']; ?></option>
                                                <?php endforeach;?>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-3 ">
                                            <div class="form-group">
                                                <label><?= _lang($__language,'expenses__filters_currency'); ?></label>
                                                <select class="chosen-select form-control customSelect" name="currecny">
                                                    <option value=""><?= _lang($__language,'expenses__filters_currency_placeholder'); ?></option>
                                                    <?php foreach($currencies as $currency):?>
                                                    <option value="<?php echo $currency['uid']; ?>" <?php if($currency_id == $currency['uid']){ echo 'selected="selected"'; } ?>><?php echo $currency['name']; ?></option>
                                                <?php endforeach;?>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-3 ">
                                            <?php
                                            if($calendar == 'english'){ ?>
                                                <div class="form-group">
                                                    <label><?= _lang($__language,'expenses__filters_from'); ?></label>
                                                    <input type="date" name="from" value="<?= $start_date; ?>" placeholder="<?= _lang($__language,'expenses__filters_from_placeholder'); ?>" class="form-control">
                                                </div>
                                            <?php } else{?>
                                                <div class="form-group">
                                                    <label><?= _lang($__language,'expenses__filters_from'); ?></label>
                                                    <input type="text" name="from" value="<?= $start_date; ?>" placeholder="<?= _lang($__language,'expenses__filters_from_placeholder'); ?>" class="form-control persian-date">
                                                </div>
                                            <?php } ?>
                                        </div>
                                        <div class="col-md-3 ">
                                            <?php
                                            if($calendar == 'english'){ ?>
                                                <div class="form-group">
                                                    <label><?= _lang($__language,'expenses__filters_to'); ?></label>
                                                    <input type="date" name="to" value="<?= $end_date; ?>" placeholder="<?= _lang($__language,'expenses__filters_to_placeholder'); ?>" class="form-control">
                                                </div>
                                            <?php } else{?>
                                                <div class="form-group">
                                                    <label><?= _lang($__language,'expenses__filters_to'); ?></label>
                                                    <input type="text" name="to" value="<?= $end_date; ?>" placeholder="<?= _lang($__language,'expenses__filters_to_placeholder'); ?>" class="form-control persian-date">
                                                </div>
                                            <?php } ?>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group" style="margin-top: 24px;">                             
                                        <input type="submit" class="btn btn-success btn-shadow font-weight-bold filter_btn" value="<?= _lang($__language,'expenses__filters_search_btn'); ?>" />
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
                        <div class="card-header flex-wrap border-0 pt-6 pb-0">
                            <div class="card-title">
                                <h1 style="font-weight: 900;"><?= _lang($__language,'expenses__listing_top_title'); ?> </h1>
                                <!-- <span class="text-muted pt-2 font-size-sm d-block">Javascript array as data source</span></h3> -->
                            </div>
                            <div class="card-toolbar">
                                <!--end::Dropdown-->
                                <!--begin::Button-->
                                <?php if(user_access('new_expenses') == true){?>
                                    <a href="<?= url('/expenses/add'); ?>" class="btn btn-success btn-shadow font-weight-bold">
                                    <span class="svg-icon svg-icon-md">
                                        <!--begin::Svg Icon | path:assets/media/svg/icons/Design/Flatten.svg-->
                                        <span class="svg-icon svg-icon-white svg-icon-2x"><!--begin::Svg Icon | path:C:\wamp64\www\keenthemes\themes\metronic\theme\html\demo1\dist/../src/media/svg/icons\Code\Plus.svg--><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                            <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                <rect x="0" y="0" width="24" height="24"/>
                                                <circle fill="#000000" opacity="0.3" cx="12" cy="12" r="10"/>
                                                <path d="M11,11 L11,7 C11,6.44771525 11.4477153,6 12,6 C12.5522847,6 13,6.44771525 13,7 L13,11 L17,11 C17.5522847,11 18,11.4477153 18,12 C18,12.5522847 17.5522847,13 17,13 L13,13 L13,17 C13,17.5522847 12.5522847,18 12,18 C11.4477153,18 11,17.5522847 11,17 L11,13 L7,13 C6.44771525,13 6,12.5522847 6,12 C6,11.4477153 6.44771525,11 7,11 L11,11 Z" fill="#000000"/>
                                            </g>
                                        </svg><!--end::Svg Icon--></span>
                                        <!--end::Svg Icon-->
                                    </span><?= _lang($__language,'expenses__listing_add_new_button'); ?>  </a>
                                <?php } ?>
                                <!--end::Button-->
                            </div>
                        </div>
                        <div class="card-body pt-0">

                            <!--begin: Datatable-->
                            <div class="table-responsive">
                                <table class="table table-bordered table-checkable custom-datatable-long1">
                                    <thead>
                                        <tr>
                                            <th class="bg-danger expenses-hawala-listing-bg-thead" style="width: 10%;"><?= _lang($__language,'expenses__listing_thead_serial_number'); ?></th>
                                            <th class="bg-danger expenses-hawala-listing-bg-thead" style="width: 10%;"><?= _lang($__language,'expenses__listing_thead_date'); ?></th>
                                            <th class="bg-danger expenses-hawala-listing-bg-thead" style="width: 15%;"><?= _lang($__language,'expenses__listing_thead_name'); ?></th>
                                            <th class="bg-danger expenses-hawala-listing-bg-thead" style="width: 10%;"><?= _lang($__language,'expenses__listing_thead_amount'); ?></th>
                                            <th class="bg-danger expenses-hawala-listing-bg-thead" style="width: 10%;"><?= _lang($__language,'expenses__listing_thead_category'); ?></th>
                                            <th class="bg-danger expenses-hawala-listing-bg-thead" style="width: 30%;"><?= _lang($__language,'expenses__listing_thead_details'); ?></th>
                                            <th class="bg-danger expenses-hawala-listing-bg-thead" style="width: 30%;"><?= _lang($__language,'expenses__listing_thead_by'); ?></th>
                                            <th class="no-sorting text-center bg-danger expenses-hawala-listing-bg-thead" style="width: 120px; min-width: 120px; max-width: 120px;"><?= _lang($__language,'expenses__listing_thead_action'); ?></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php 
                                        $sr_num = 1; 
                                        $total = 0.00;
                                        $total1 = 0.00;
                                        $currencies_totals = [];
                                            foreach($expenses as $row){
                                                if($row['expense_type'] == 'simple_expense')
                                                {
                                                    if(!array_key_exists($row['expense_currency_1'], $currencies_totals))
                                                    {
                                                        $currencies_totals[$row['expense_currency_1']] = [];
                                                    }
                                                    $currencies_totals[$row['expense_currency_1']][] = $row['expense_amount_1'];
                                                    $total += $row['expense_amount_1'];
                                                }
                                                else
                                                {
                                                    if(!array_key_exists($row['expense_currency_2'], $currencies_totals))
                                                    {
                                                        $currencies_totals[$row['expense_currency_2']] = [];
                                                    }
                                                    $currencies_totals[$row['expense_currency_2']][] = $row['expense_amount_2'];
                                                    $total += $row['expense_amount_2'];
                                                }
                                        ?>
                                        <tr>
                                            <td><?= $sr_num++; ?></td>
                                            <td>
                                                <?= display_true_date($row['expense_date']); ?>
                                                <br>
                                                <span class="badge badge-warning" style="padding: 0.3em 0.3em; color: #fff; font-size: 10px;">
                                                    <?php echo date("h:i:s a",strtotime($row['sorting_date_time'])); ?>
                                                </span> 
                                            </td>
                                            <td><?= $row['expense_title']; ?></td>
                                            <td class="font-manage">
                                                <?php
                                                    if(!empty($currency_id))
                                                    {
                                                        if($row['expense_currency_1'] == $currency_id)
                                                        {
                                                            echo currency_symbol($row['expense_currency_1'])." ".number_format((float)$row['expense_amount_1'], 2);
                                                            $total1 += $row['expense_amount_1'];
                                                        }
                                                        if($row['expense_currency_2'] == $currency_id)
                                                        {
                                                            echo currency_symbol($row['expense_currency_2'])." ".number_format((float)$row['expense_amount_2'], 2);
                                                            $total1 += $row['expense_amount_2'];
                                                        }
                                                    }
                                                    else
                                                    {
                                                        if($row['expense_type'] == 'simple_expense'){echo currency_symbol($row['expense_currency_1']); }else{echo currency_symbol($row['expense_currency_2']); }
                                                        if($row['expense_type'] == 'simple_expense'){echo number_format((float)$row['expense_amount_1'], 2); }else{echo number_format((float)$row['expense_amount_2'], 2); }
                                                    }
                                                ?>
                                            </td>
                                            <td><?= category_name($row['expense_category']); ?></td>
                                            <td><?= $row['description']; ?></td>
                                            <td><?= $row['user_name']; ?></td>
                                            <td class="text-center table-action-td">
                                                <?php if(user_access('edit_expenses') == true){?>
                                                    <a href="<?php echo url('/expenses/edit').'/'.$row['uid']; ?>" class="btn btn-icon btn-sm btn-bg-light btn-icon-success btn-hover-success mr-2"><i class="flaticon-edit"></i></a>
                                                <?php } ?>

                                                <?php if(user_access('delete_expenses') == true){?>
                                                    <a href="<?php echo url('/expenses/delete').'/'.$row['uid']; ?>" class="btn btn-icon btn-sm btn-bg-light btn-icon-danger btn-hover-danger mr-2 delete_btn_elm"><i class="flaticon-delete"></i></a>
                                                <?php } ?>
                                                <?php if(user_access('view_expenses') == true){?>
                                                    <a href="<?php echo url('/expenses/voucher').'/'.$row['uid']; ?>" class="btn btn-icon btn-sm btn-bg-light btn-icon-warning btn-hover-warning mr-2"><i class="flaticon-eye"></i></a>
                                                <?php } ?>
                                            </td>
                                        </tr>
                                    <?php } ?>
                                    <tr>
                                        <td><strong><?= _lang($__language,'expenses__listing_thead_total'); ?></strong></td>
                                        <td></td>
                                        <td></td>
                                        <td><strong>
                                            <?php 
                                            // print_rr($currencies_totals);
                                                if(!empty($currencies_totals))
                                                {
                                                    foreach($currencies_totals as $key => $currency_amounts)
                                                    {
                                                        echo currency_symbol($key).number_format((float)array_sum($currency_amounts), 2).'<br>';
                                                    }
                                                }
                                            ?>
                                        </strong></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                    </tr>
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