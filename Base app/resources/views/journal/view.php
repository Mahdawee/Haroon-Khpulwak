<!-- begin::Content--> 
<div class="content d-flex flex-column flex-column-fluid" id="kt_content">
    <div class="subheader py-2 py-lg-4 subheader-solid" id="kt_subheader">
        <div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
            <!--begin::Info-->
            <div class="d-flex align-items-center flex-wrap mr-2">
                <!--begin::Page Title-->
                <h5 class="text-dark font-weight-bold mt-2 mb-2 mr-5 fw-9"><?= _lang($__language,'journal__breadcrums_main'); ?></h5>
                <!--end::Page Title-->
                <!--begin::Actions-->
                <div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-4 bg-gray-200"></div>
                <span class="text-muted font-weight-bold mr-4"><?= _lang($__language,'journal__breadcrums_list'); ?></span>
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
                    <div class="card-body bg-white mb-6 mt-3">
                        <form action="<?php echo url('/journal'); ?>">
                            <div class="row clearfix">

                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label><?= _lang($__language,'journal__listing_filters_keyword'); ?></label>
                                        <input type="text" name="_search" value="<?= $_search; ?>" placeholder="<?= _lang($__language,'journal__listing_filters_keyword'); ?>" class="form-control">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label><?= _lang($__language,'journal__listing_filters_currency_title'); ?></label>
                                        <select class="chosen-select form-control customSelect" name="currency">
                                            <option value=""><?= _lang($__language,'journal__listing_filters_currency_placeholder'); ?></option>
                                            <?php foreach($currencies as $currency):?>
                                            <option <?php if($currency_id == $currency['uid']){ echo 'selected="selected"'; } ?> value="<?php echo $currency['uid']; ?>"><?php echo $currency['name']; ?></option>
                                        <?php endforeach;?>
                                        </select>
                                    </div>
                                </div>

                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label><?= _lang($__language,'journal__listing_filters_type_title'); ?></label>
                                        <select class="chosen-select form-control customSelect" name="type">
                                            <option value=""><?= _lang($__language,'journal__listing_filters_type_placeholder'); ?></option>
                                            <option value="debit" <?php if($type_search == 'debit'){ echo "selected='selected'";}?>><?= _lang($__language,'journal__listing_filters_type_debit'); ?></option>
                                            <option value="credit" <?php if($type_search == 'credit'){ echo "selected='selected'";}?>><?= _lang($__language,'journal__listing_filters_type_credit'); ?></option>
                                            
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <?php
                                    if($calendar == 'english'){ ?>
                                        <div class="form-group">
                                            <label><?= _lang($__language,'journal__listing_filters_from_title'); ?></label>
                                            <input type="date" name="from" value="<?= $start_date; ?>" placeholder="<?= _lang($__language,'journal__listing_filters_from_placeholder'); ?>" class="form-control">
                                        </div>
                                    <?php } else{?>
                                        <div class="form-group">
                                            <label><?= _lang($__language,'journal__listing_filters_from_title'); ?></label>
                                            <input type="text" name="from" value="<?= $start_date; ?>" placeholder="<?= _lang($__language,'journal__listing_filters_from_placeholder'); ?>" class="form-control persian-date">
                                        </div>
                                    <?php } ?>
                                </div>
                                <div class="col-md-3">
                                    <?php
                                    if($calendar == 'english'){ ?>
                                        <div class="form-group">
                                            <label><?= _lang($__language,'journal__listing_filters_to_title'); ?></label>
                                            <input type="date" name="to" value="<?= $end_date; ?>" placeholder="<?= _lang($__language,'journal__listing_filters_to_placeholder'); ?>" class="form-control">
                                        </div>
                                    <?php } else{?>
                                        <div class="form-group">
                                            <label><?= _lang($__language,'journal__listing_filters_to_title'); ?></label>
                                            <input type="text" name="to" value="<?= $end_date; ?>" placeholder="<?= _lang($__language,'journal__listing_filters_to_placeholder'); ?>" class="form-control persian-date">
                                        </div>
                                    <?php } ?>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label><?= _lang($__language,'journal__listing_filters_type_order_by'); ?></label>
                                        <select class="chosen-select form-control customSelect" name="order_type">
                                            <option value="z_to_a" <?php if($order_type == 'z_to_a'){ echo "selected='selected'";}?>><?= _lang($__language,'journal__listing_filters_type_z_to_a'); ?></option>
                                            <option value="a_to_z" <?php if($order_type == 'a_to_z'){ echo "selected='selected'";}?>><?= _lang($__language,'journal__listing_filters_type_a_to_z'); ?></option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-2" style="margin-top: 23px;">
                                    <div class="form-group">                             
                                        <input style="min-width:99%;" type="submit" class="btn btn-success btn-shadow font-weight-bold filter_btn" value="<?= _lang($__language,'journal__listing_filters_button_search'); ?>"/>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-12">
                    <div class="card card-custom">
                        <div class="card-header flex-wrap border-0 pt-2 pb-0">
                            <div class="card-title">
                                <h2 style="font-weight: 900;"><?= _lang($__language,'journal__listing_heading'); ?></h2>
                            </div>
                            <div class="card-toolbar">
                                <!--end::Dropdown-->
                                <!--begin::Button-->
                                <?php if(user_list_type() == 'black_list'){?>
                                    <?php if(user_access('new_journals') == true){?>
                                    <a href="javascript:void(0);" class="btn btn-success btn-shadow font-weight-bold" id="journal-popup-btn">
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
                                    </span><?= _lang($__language,'journal__listing_button_new'); ?></a>
                                    <!--end::Button-->
                                <?php }} ?>
                                <button class="btn btn-primary btn-shadow font-weight-bold m-2" data-toggle="modal" data-target="#columnsPopup"><?= _lang($__language,'journal__listing_set_columns_button'); ?></button>
                            </div>
                        </div>
                        <div class="card-body pt-0">
                            <!--begin: Datatable-->


                            <div class="table-responsive hide-table-info">
                                <table class="table table-bordered table-checkable custom-datatable-long">
                                    <thead>
                                        <tr class="text-center">
                                            <?php if(in_array('serial_num', $listing_columns)){?>
                                            <th class="bg-danger journal-listing-bg-thead"><?= _lang($__language,'journal__listing_table_head_sr_num'); ?></th>
                                            <?php } ?>

                                            <?php if(in_array('journal_date', $listing_columns)){?>
                                            <th class="bg-danger journal-listing-bg-thead"><?= _lang($__language,'journal__listing_table_head_date'); ?></th>
                                            <?php } ?>

                                            <?php if(in_array('account', $listing_columns)){?>
                                            <th class="bg-danger journal-listing-bg-thead"><?= _lang($__language,'journal__listing_table_head_account'); ?></th>
                                            <?php } ?>

                                            <?php if(in_array('rate', $listing_columns)){?>
                                            <th class="bg-danger journal-listing-bg-thead"><?= _lang($__language,'journal__listing_table_head_rate'); ?></th>
                                            <?php } ?>

                                            <?php if(in_array('transaction_type', $listing_columns)){?>
                                            <th class="bg-danger journal-listing-bg-thead"><?= _lang($__language,'journal__listing_table_head_type'); ?></th>
                                            <?php } ?>

                                            <?php if(in_array('credit', $listing_columns)){?>
                                            <th class="bg-danger journal-listing-bg-thead"><?= _lang($__language,'journal__listing_table_head_credit'); ?></th>
                                            <?php } ?>

                                            <?php if(in_array('debit', $listing_columns)){?>
                                            <th class="bg-danger journal-listing-bg-thead"><?= _lang($__language,'journal__listing_table_head_debit'); ?></th>
                                            <?php } ?>

                                            <?php if(in_array('description', $listing_columns)){?>
                                            <th class="bg-danger journal-listing-bg-thead"><?= _lang($__language,'journal__listing_table_head_description'); ?></th>
                                            <?php } ?>

                                            <?php if(in_array('by', $listing_columns)){?>
                                            <th class="bg-danger journal-listing-bg-thead"><?= _lang($__language,'journal__listing_table_head_by'); ?></th>
                                            <?php } ?>

                                            <?php if(in_array('action', $listing_columns)){?>
                                            <th class="no-sorting bg-danger journal-listing-bg-thead" style="width: 80px; min-width: 80px; max-width: 80px;"><?= _lang($__language,'journal__listing_table_head_action'); ?></th>
                                        <?php } ?>
                                        </tr>
                                    </thead>
                                    <tbody id="page-records-body">
                                        <?php if(isset($records['from'])){ $sr_num = $records['from']; }else{ $sr_num = 1; }?>
                                        <?php 
                                            $rec_total=0; 
                                            $send_total = 0; 
                                            $rec_currency_totals = array();
                                            $send_currency_totals = array();
                                            foreach($pageData as $row):
                                            $rec_total += (float)$row['recieved_amount'];
                                            $send_total += (float)$row['paid_amount'];

                                            if(!empty($row['recieved_currency']))
                                            {
                                                if(!array_key_exists($row['recieved_currency'], $rec_currency_totals))
                                                {
                                                    $rec_currency_totals[$row['recieved_currency']] = array();
                                                }
                                                $rec_currency_totals[$row['recieved_currency']][] = $row['recieved_amount'];
                                            }

                                            if(!empty($row['paid_currency']))
                                            {
                                                if(!array_key_exists($row['paid_currency'], $send_currency_totals))
                                                {
                                                    $send_currency_totals[$row['paid_currency']] = array();
                                                }
                                                $send_currency_totals[$row['paid_currency']][] = $row['paid_amount'];
                                            }

                                            


                                            if($row['transaction_type'] == 'debit')
                                            {
                                                $tr_class = 'bg-debit-row';
                                            }
                                            else
                                            {
                                                $tr_class = 'bg-credit-row';
                                            }
                                        ?>
                                        <tr class="text-center <?= $tr_class; ?>">
                                            <?php if(in_array('serial_num', $listing_columns)){?>
                                            <td><?= $sr_num++; ?></td>
                                            <?php } ?>
                                            <?php if(in_array('journal_date', $listing_columns)){?>
                                            <td>
                                                <?= display_true_date($row['journal_date']); ?>
                                                <br>
                                                <span class="badge badge-warning" style="padding: 0.3em 0.3em; color: #fff; font-size: 10px;">
                                                    <?php echo date("h:i:s a",strtotime($row['sorting_date_time'])); ?>
                                                </span>
                                            </td>
                                            <?php } ?>
                                            <?php if(in_array('account', $listing_columns)){?>
                                            <td><?= customer_account($row['account'])." (".customer_name($row['account']).")"; ?></td>
                                            <?php } ?>
                                            <?php if(in_array('rate', $listing_columns)){?>
                                            <td><?= $row['rate']; ?></td>
                                            <?php } ?>
                                            <?php if(in_array('transaction_type', $listing_columns)){?>
                                            <td><?= ucfirst($row['transaction_type']); ?></td>
                                            <?php } ?>
                                            <?php if(in_array('credit', $listing_columns)){?>
                                            <td class="font-manage"><?= currency_symbol($row['recieved_currency'])." ".number_format((float)$row['recieved_amount'], 2); ?></td>
                                            <?php } ?>
                                            <?php if(in_array('debit', $listing_columns)){?>
                                            <td class="font-manage"><?= currency_symbol($row['paid_currency'])." ".number_format((float)$row['paid_amount'], 2); ?></td>
                                            <?php } ?>
                                            <?php if(in_array('description', $listing_columns)){?>
                                            <td><?= $row['description']; ?></td>
                                            <?php } ?>
                                            <?php if(in_array('by', $listing_columns)){?>
                                            <td><?= $row['user_name']; ?></td>
                                            <?php } ?>
                                            <?php if(in_array('action', $listing_columns)){?>
                                            <td class="text-center table-action-td" style="width: 105px; min-width: 105px; max-width: 105px;">
                                                <?php if(user_access('edit_journals') == true){?> 
                                                <a href="<?php echo url('/journal/edit').'/'.$row['uid']; ?>" class="btn btn-icon btn-sm btn-bg-light btn-icon-success btn-hover-success"><i class="flaticon-edit"></i></a>
                                                <?php } ?>
                                                <?php if(user_access('delete_journals') == true){?> 
                                                <a href="<?php echo url('/journal/delete').'/'.$row['uid']; ?>" class="btn btn-icon btn-sm btn-bg-light btn-icon-danger btn-hover-danger delete_btn_elm"><i style="font-size: 12px;" class="flaticon-delete"></i></a>
                                                <?php } ?>
                                                <?php if(user_access('view_journals') == true){?> 
                                                <a href="<?php echo url('/journal/voucher').'/'.$row['voucher_id']; ?>" class="btn btn-icon btn-sm btn-bg-light btn-icon-warning btn-hover-warning"><i style="font-size: 12px;" class="flaticon-eye"></i></a>
                                                <?php } ?>
                                            </td>
                                            <?php } ?>
                                        </tr>
                                    <?php endforeach; ?>
                                    <tr class="text-center">
                                        <?php if(in_array('serial_num', $listing_columns)){?>
                                        <td style="color: transparent;"><span style="display: none;"><?= $sr_num++;?></span></td>
                                        <?php } ?>
                                        <?php if(in_array('journal_date', $listing_columns)){?>
                                        <td></td>
                                        <?php } ?>
                                        <?php if(in_array('account', $listing_columns)){?>
                                        <td style="font-weight: 900; font-size: 15px;"><strong><?= _lang($__language,'journal__listing_table_body_total'); ?></strong></td>
                                        <?php } ?>
                                        <?php if(in_array('rate', $listing_columns)){?>
                                        <td></td>
                                        <?php } ?>
                                        <?php if(in_array('transaction_type', $listing_columns)){?>
                                        <td></td>
                                        <?php } ?>
                                        <?php if(in_array('credit', $listing_columns)){?>
                                        <td class="font-manage">
                                            
                                                <?php 
                                                    if(!empty($rec_currency_totals))
                                                    {
                                                        foreach($rec_currency_totals as $r_cr => $row){
                                                            echo currency_symbol($r_cr).' '.amount_number_format(array_sum($row)).'<br>';
                                                        }
                                                    }
                                                ?>
                                        </td>
                                        <?php } ?>
                                        <?php if(in_array('debit', $listing_columns)){?>
                                        <td class="font-manage">
                                            <?php 
                                                if(!empty($send_currency_totals))
                                                {
                                                    foreach($send_currency_totals as $s_cr => $row){
                                                        echo currency_symbol($s_cr).' '.amount_number_format(array_sum($row)).'<br>';
                                                    }
                                                }
                                            ?>
                                        </td>
                                        <?php } ?>
                                        <?php if(in_array('description', $listing_columns)){?>
                                        <td></td>
                                        <?php } ?>
                                        <?php if(in_array('by', $listing_columns)){?>
                                        <td></td>
                                        <?php } ?>
                                        <?php if(in_array('action', $listing_columns)){?>
                                        <td></td>
                                        <?php } ?>
                                    </tr>
                                    </tbody>
                                </table>
                            </div>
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



<!--begin::Modal-->
<div class="modal fade" id="columnsPopup" tabindex="-1" role="dialog" aria-labelledby="columnsPopup" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel"><?= _lang($__language,'journal__listing_columns_filter_popup_title'); ?></h5>
                <label class="option">
                    <span class="option-control">
                        <span class="checkbox checkbox-success">
                            <input class="-st-columns-checkbox-all" type="checkbox">
                            <span></span>
                        </span>
                    </span>
                    <span class="option-label">
                        <span class="option-head">
                            <span class="option-title font-weight-bolder"><?= _lang($__language,'journal__listing_columns_filter_popup_input_check_all'); ?></span>
                        </span>
                    </span>
                </label>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <i aria-hidden="true" class="ki ki-close"></i>
                </button>
            </div>
            <form id="journal-columns-form" action="<?php echo url('/journal/save-columns');?>">
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-3">
                            <label class="option">
                                <span class="option-control">
                                    <span class="checkbox checkbox-success">
                                        <input class="-st-columns-checkbox" type="checkbox" name="columns[]" value="serial_num" <?php if(in_array('serial_num', $listing_columns)){echo "checked";}?>>
                                        <span></span>
                                    </span>
                                </span>
                                <span class="option-label">
                                    <span class="option-head">
                                        <span class="option-title font-weight-bolder"><?= _lang($__language,'journal__listing_columns_filter_popup_input_serail_num'); ?></span>
                                    </span>
                                </span>
                            </label>
                        </div>

                        <div class="col-md-3">
                            <label class="option">
                                <span class="option-control">
                                    <span class="checkbox checkbox-success">
                                        <input class="-st-columns-checkbox" type="checkbox" name="columns[]" value="journal_date" <?php if(in_array('journal_date', $listing_columns)){echo "checked";}?>>
                                        <span></span>
                                    </span>
                                </span>
                                <span class="option-label">
                                    <span class="option-head">
                                        <span class="option-title font-weight-bolder"><?= _lang($__language,'journal__listing_columns_filter_popup_input_date'); ?></span>
                                    </span>
                                </span>
                            </label>
                        </div>

                        <div class="col-md-3">
                            <label class="option">
                                <span class="option-control">
                                    <span class="checkbox checkbox-success">
                                        <input class="-st-columns-checkbox" type="checkbox" name="columns[]" value="account" <?php if(in_array('account', $listing_columns)){echo "checked";}?>>
                                        <span></span>
                                    </span>
                                </span>
                                <span class="option-label">
                                    <span class="option-head">
                                        <span class="option-title font-weight-bolder"><?= _lang($__language,'journal__listing_columns_filter_popup_input_account'); ?></span>
                                    </span>
                                </span>
                            </label>
                        </div>

                        <div class="col-md-3">
                            <label class="option">
                                <span class="option-control">
                                    <span class="checkbox checkbox-success">
                                        <input class="-st-columns-checkbox" type="checkbox" name="columns[]" value="rate" <?php if(in_array('rate', $listing_columns)){echo "checked";}?>>
                                        <span></span>
                                    </span>
                                </span>
                                <span class="option-label">
                                    <span class="option-head">
                                        <span class="option-title font-weight-bolder"><?= _lang($__language,'journal__listing_columns_filter_popup_input_rate'); ?></span>
                                    </span>
                                </span>
                            </label>
                        </div>

                        <div class="col-md-3">
                            <label class="option">
                                <span class="option-control">
                                    <span class="checkbox checkbox-success">
                                        <input class="-st-columns-checkbox" type="checkbox" name="columns[]" value="transaction_type" <?php if(in_array('transaction_type', $listing_columns)){echo "checked";}?>>
                                        <span></span>
                                    </span>
                                </span>
                                <span class="option-label">
                                    <span class="option-head">
                                        <span class="option-title font-weight-bolder"><?= _lang($__language,'journal__listing_columns_filter_popup_input_type'); ?></span>
                                    </span>
                                </span>
                            </label>
                        </div>

                        <div class="col-md-3">
                            <label class="option">
                                <span class="option-control">
                                    <span class="checkbox checkbox-success">
                                        <input class="-st-columns-checkbox" type="checkbox" name="columns[]" value="credit" <?php if(in_array('credit', $listing_columns)){echo "checked";}?>>
                                        <span></span>
                                    </span>
                                </span>
                                <span class="option-label">
                                    <span class="option-head">
                                        <span class="option-title font-weight-bolder"><?= _lang($__language,'journal__listing_columns_filter_popup_input_credit'); ?></span>
                                    </span>
                                </span>
                            </label>
                        </div>

                        <div class="col-md-3">
                            <label class="option">
                                <span class="option-control">
                                    <span class="checkbox checkbox-success">
                                        <input class="-st-columns-checkbox" type="checkbox" name="columns[]" value="debit" <?php if(in_array('debit', $listing_columns)){echo "checked";}?>>
                                        <span></span>
                                    </span>
                                </span>
                                <span class="option-label">
                                    <span class="option-head">
                                        <span class="option-title font-weight-bolder"><?= _lang($__language,'journal__listing_columns_filter_popup_input_debit'); ?></span>
                                    </span>
                                </span>
                            </label>
                        </div>

                        <div class="col-md-3">
                            <label class="option">
                                <span class="option-control">
                                    <span class="checkbox checkbox-success">
                                        <input class="-st-columns-checkbox" type="checkbox" name="columns[]" value="description" <?php if(in_array('description', $listing_columns)){echo "checked";}?>>
                                        <span></span>
                                    </span>
                                </span>
                                <span class="option-label">
                                    <span class="option-head">
                                        <span class="option-title font-weight-bolder"><?= _lang($__language,'journal__listing_columns_filter_popup_input_description'); ?></span>
                                    </span>
                                </span>
                            </label>
                        </div>

                        <div class="col-md-3">
                            <label class="option">
                                <span class="option-control">
                                    <span class="checkbox checkbox-success">
                                        <input class="-st-columns-checkbox" type="checkbox" name="columns[]" value="by" <?php if(in_array('by', $listing_columns)){echo "checked";}?>>
                                        <span></span>
                                    </span>
                                </span>
                                <span class="option-label">
                                    <span class="option-head">
                                        <span class="option-title font-weight-bolder"><?= _lang($__language,'journal__listing_columns_filter_popup_input_by'); ?></span>
                                    </span>
                                </span>
                            </label>
                        </div>

                        <div class="col-md-3">
                            <label class="option">
                                <span class="option-control">
                                    <span class="checkbox checkbox-success">
                                        <input class="-st-columns-checkbox" type="checkbox" name="columns[]" value="action" <?php if(in_array('action', $listing_columns)){echo "checked";}?>>
                                        <span></span>
                                    </span>
                                </span>
                                <span class="option-label">
                                    <span class="option-head">
                                        <span class="option-title font-weight-bolder"><?= _lang($__language,'journal__listing_columns_filter_popup_input_action'); ?></span>
                                    </span>
                                </span>
                            </label>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light-danger font-weight-bold" data-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-success font-weight-bold">Save changes</button>
                </div>
            </form>
        </div>
    </div>
</div>
<!--end::Modal-->