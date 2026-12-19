
// embed csrf token in every ajax request as header
$.ajaxSetup({ headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') } });


// refresh csrf token after every 5 minutes
window.setInterval(function()
{
  $.ajax(
  	{
  		url: app_url()+'/refresh-token',
  		success: function(data)
  		{
  			response = JSON.parse(data);
  			if(response.status == 'success')
  			{
  				$('meta[name="csrf-token"]').attr('content',response.token);
  			}
  		}
  	});
}, 300000);


// function to make image preview on select
$(document).on("change", ".file-upload-iput", function(event)
{
	elem_obj = $(this);
    if(this.files)
    {
        var reader = new FileReader();
        reader.onload = function (e){ elem_obj.siblings('img').attr('src',reader.result); }
        reader.readAsDataURL(event.target.files[0]);
    }
});




$("#branch-form").validate({
	debug: true,
	rules: {
		name: { required: true},
	}
});
$("#user-form").validate({
	debug: true,
	rules: {
		name: { required: true},
		username: { required: true, minlength: 5},
		password: { required: true},
	}
});

$("#currency-form").validate({
	debug: true,
	rules: {
		name: { required: true},
		symbol: { required: true},
		max_limit: { required: true, digits: true},
	}
});

$("#customer-form").validate({
	debug: true,
	rules: {
		firstname: { required: true},
		lastname: { required: true},
		account: { required: true},
	}
});

$("#journal-form").validate({
	debug: true,
	rules: {

		currency: { required: function(element) { return $("#simple").is(":checked"); } },
		amount: { required: function(element) { return $("#simple").is(":checked"); }, digits: function(element) { return $("#simple").is(":checked"); } },
		journal_date: { required: true},
		account: { required: true},

		rate: { required: function(element) { return $("#exchange").is(":checked"); } },

		paid_currency_debit: { required: function(element){return exchange_type_validator('debit');}},
		paid_amount_debit: { required: function(element){return exchange_type_validator('debit');}, digits: function(element){return exchange_type_validator('debit');}},
		recieved_currency_debit: { required: function(element){return exchange_type_validator('debit');}},

		recieved_currency_credit: { required: function(element){return exchange_type_validator('credit');}},
		recieved_amount_credit: { required: function(element){return exchange_type_validator('credit');}, digits: function(element){return exchange_type_validator('credit');}},
		paid_currency_credit: { required: function(element){return exchange_type_validator('credit');}},
	}
});

$("#journal-debit-form").validate({
	debug: true,
	rules: {

		currency: { required: function(element) { return $("#simple").is(":checked"); } },
		amount: { required: function(element) { return $("#simple").is(":checked"); }, digits: function(element) { return $("#simple").is(":checked"); } },
		journal_date: { required: true},
		account: { required: true},

		rate: { required: function(element) { return $("#exchange").is(":checked"); }},

		paid_currency_debit: { required: function(element){return exchange_type_validator('debit');}},
		paid_amount_debit: { required: function(element){return exchange_type_validator('debit');}, digits: function(element){return exchange_type_validator('debit');}},
		recieved_currency_debit: { required: function(element){return exchange_type_validator('debit');}},

		recieved_currency_credit: { required: function(element){return exchange_type_validator('credit');}},
		recieved_amount_credit: { required: function(element){return exchange_type_validator('credit');}, digits: function(element){return exchange_type_validator('credit');}},
		paid_currency_credit: { required: function(element){return exchange_type_validator('credit');}},
	}
});

$("#journal-form-multiple-entries").validate({
	debug: true,
	rules: {

		currency: { required: function(element) { return $("#simple").is(":checked"); } },
		amount: { required: function(element) { return $("#simple").is(":checked"); }, digits: function(element) { return $("#simple").is(":checked"); } },
		journal_date: { required: true},
		account: { required: true},

		rate: { required: function(element) { return $("#exchange").is(":checked"); }},

		paid_currency_debit: { required: function(element){return exchange_type_validator('debit');}},
		paid_amount_debit: { required: function(element){return exchange_type_validator('debit');}, digits: function(element){return exchange_type_validator('debit');}},
		recieved_currency_debit: { required: function(element){return exchange_type_validator('debit');}},

		recieved_currency_credit: { required: function(element){return exchange_type_validator('credit');}},
		recieved_amount_credit: { required: function(element){return exchange_type_validator('credit');}, digits: function(element){return exchange_type_validator('credit');}},
		paid_currency_credit: { required: function(element){return exchange_type_validator('credit');}},
	}
});

$("#journal-modal-form").validate({
	debug: true,
	rules: {

		currency_convert: { required: function(element) { return $("#simple_convert").is(":checked"); } },
		amount_convert: { required: function(element) { return $("#simple_convert").is(":checked"); }, digits: function(element) { return $("#simple_convert").is(":checked"); } },
		journal_date_convert: { required: true},
		account_convert: { required: true},

		rate_convert: { required: function(element) { return $("#exchange_convert").is(":checked"); }},

		paid_currency_debit_convert: { required: function(element){return exchange_type_validator_convert('debit');}},
		paid_amount_debit_convert: { required: function(element){return exchange_type_validator_convert('debit');}, digits: function(element){return exchange_type_validator_convert('debit');}},
		recieved_currency_debit_convert: { required: function(element){return exchange_type_validator_convert('debit');}},

		recieved_currency_credit_convert: { required: function(element){return exchange_type_validator_convert('credit');}},
		recieved_amount_credit_convert: { required: function(element){return exchange_type_validator_convert('credit');}, digits: function(element){return exchange_type_validator_convert('credit');}},
		paid_currency_credit_convert: { required: function(element){return exchange_type_validator_convert('credit');}},
	}
});


$("#exchange-form").validate({
	debug: true,
	rules: {
		exchange_date: { required: true},
		rate: { required: true},
		purchase_currency: { required: true},
		sale_currency: { required: true},
		purchase_amount: { required: true, digits: true},
		purchase_account: { required: function(element) { return $("#account_exchange").is(":checked"); } },
		sale_account: { required: function(element) { return $("#account_exchange").is(":checked"); } },
	}
});
$("#transaction-form").validate({
	debug: true,
	rules: {
		transaction_date: { required: true},
		// Validation If transaction type is simple
		transaction_currency: { required: function(element) { return $("#simple_transaction").is(":checked"); } },
		transaction_amount: { required: function(element) { return $("#simple_transaction").is(":checked"); }, digits: function(element) { return $("#simple_transaction").is(":checked"); } },
		transaction_from_account: { required: function(element) { return $("#simple_transaction").is(":checked"); } },
		transaction_to_account: { required: function(element) { return $("#simple_transaction").is(":checked"); } },
		transaction_from_commission: { digits: true},
		transaction_to_commission: { digits: true},
		// Validation if transaction type is exchange
		transaction_debit_account: { required: function(element) { return $("#exchange_transaction").is(":checked"); } },
		transaction_debit_currency: { required: function(element) { return $("#exchange_transaction").is(":checked"); } },
		transaction_debit_amount: { required: function(element) { return $("#exchange_transaction").is(":checked"); }, digits: function(element) { return $("#exchange_transaction").is(":checked"); } },
		transaction_credit_account: { required: function(element) { return $("#exchange_transaction").is(":checked"); } },
		transaction_credit_currency: { required: function(element) { return $("#exchange_transaction").is(":checked"); } },
		transaction_credit_amount: { required: function(element) { return $("#exchange_transaction").is(":checked"); }, digits: function(element) { return $("#exchange_transaction").is(":checked"); } },
	}
});

$("#transaction-form-multiple-entries").validate({
	debug: true,
	rules: {
		transaction_date: { required: true},
		transaction_currency: { required: true},
		transaction_amount: { required: true, digits: true},
		transaction_from_account: { required: true},
		transaction_to_account: { required: true},
		transaction_from_commission: { digits: true},
		transaction_to_commission: { digits: true},
	}
});

$("#cheque-form").validate({
	debug: true,
	rules: {
		cheque_date: { required: true},
		cheque_num: { required: true},
		cheque_account: { required: true},
		cheque_currency: { required: true},
		cheque_amount: { required: true, digits: true},
	}
});
$("#expense-categories-form").validate({
	debug: true,
	rules: {
		name: { required: true},
	}
});

$("#expense-form").validate({
	debug: true,
	rules: {
		expense_date: { required: true},
		expense_title: { required: true},
		expense_category: { required: true},
		expense_currency_1: { required: true},
		expense_amount_1: { required: true, digits: true},
		expense_currency_2: { required: function(element) { return $("#exchange_expense").is(":checked"); } },
		expense_amount_2: { required: function(element) { return $("#exchange_expense").is(":checked"); }, digits: function(element) { return $("#exchange_expense").is(":checked"); } },
	}
});

$("#sent-hawala-form").validate({
	debug: true,
	rules: {
		sent_hawala_date: { required: true},
		hawala_num: { required: true},
		sender_name: { required: true},
		reciever_name: { required: true},
		send_currency: { required: true},
		send_amount: { required: true, digits: true},
		recieved_currency: { required: true},
		recieved_amount: { required: true},
		from_account: { required: true},
		to_account: { required: true},
	}
});

$("#recieved-hawala-form").validate({
	debug: true,
	rules: {
		rec_hawala_date: { required: true},
		rec_hawala_num: { required: true},
		from_account: { required: true},
		to_account: { required: function(element) { return $("#rec_hawala_with_account").is(":checked"); } },
		rec_currency: { required: true},
		rec_amount: { required: true, digits: true},
		sender_name: { required: true},
		reciever_name: { required: true},
	}
});

$("#recieved-hawala-status-form").validate({
	debug: true,
	rules: {
		send_currency: { required: true},
		send_amount: { required: true},
		to_account: { required: function(element) { return $("#hawala_status_account").is(":checked"); } },
	}
});

$("#sp-form").validate({
	debug: true,
	rules: {
		sp_rate: { required: true},
		sp_purchase_currency: { required: true},
		sp_sale_currency: { required: true},
		sp_purchase_amount: { required: true, digits: true},
		sp_sale_amount: { required: true, digits: true},
		sp_purchase_account: { required: function(element) { return $("#sp_account_exchange").is(":checked"); } },
		sp_sale_account: { required: function(element) { return $("#sp_account_exchange").is(":checked"); } },
	}
});

$("#partners-form").validate({
	debug: true,
	rules: {
		name: { required: true},
	}
});
$("#agents-form").validate({
	debug: true,
	rules: {
		name: { required: true},
	}
});
$("#sales-form").validate({
	debug: true,
	rules: {
		// currency: { required: true},
		customer: { required: true},
		agent: { required: true},
		sold_to: { required: true},
		// account: { required: true},
		amount_toman: { required: true, digits: true},
		rate: { required: true},
	}
});
$("#purchases-form").validate({
	debug: true,
	rules: {
		// currency: { required: true},
		customer: { required: true},
		agent: { required: true},
		purchase_from: { required: true},
		// account: { required: true},
		amount_toman: { required: true, digits: true},
		rate: { required: true},
	}
});
$("#usd-status-form").validate({
	debug: true,
	rules: {
		statement_customer: { required: true},
		statement_currency: { required: true},
	}
});

$("#expense-account-form").validate({
	debug: true,
	rules: {
		account: { required: true},
	}
});

function exchange_type_validator(t_type)
{
	journal_type = $("[name=journal_type]:checked").val();
	transaction_type = $("[name=transaction_type]").val();

	if(journal_type == 'exchange' && transaction_type == t_type)
	{
		return true;
	}
	else
	{
		return false;
	}
}

function exchange_type_validator_convert(t_type)
{
	journal_type = $("[name=journal_type_convert]:checked").val();
	transaction_type = $("[name=transaction_type_convert]").val();

	if(journal_type == 'exchange' && transaction_type == t_type)
	{
		return true;
	}
	else
	{
		return false;
	}
}





// function to submit forms data
$(document).on('submit','#expense-account-form, #direction-form, #transaction-add-multiple-form, #jouranl-add-multiple-form, #jouranl-multiple-form, #usd-status-form, #purchases-form, #sales-form, #branch-form , #user-form, #currency-form, #customer-form ,#calendar-form, #journal-form, #exchange-form, #transaction-form, #cheque-form, #expense-categories-form, #expense-form, #sent-hawala-form, #agents-form, #partners-form, #recieved-hawala-form, #recieved-hawala-status-form, #sp-form, #search-form',function(e)
{
	e.preventDefault();
	if($('body').hasClass('inprocess')){ return false; }
	formDomObject = $(this);
	formUnderProcess = $(this).attr('id');
	url = $(this).attr('action');
	$('body').addClass('inprocess');
	apply_loader();

	if(formUnderProcess == 'jouranl-multiple-form')
	{
		if($('#journal-entries-tbody .journal-entry-row').length == 0)
		{
			remove_loader();
			toastr.options = { closeButton: true, progressBar: true, showMethod: 'slideDown', timeOut: 5000 };
			toastr.error('No record found. Please add some records', 'Error');
			return false;
		}
	}
	if(formUnderProcess == 'transaction-add-multiple-form')
	{
		if($("#transaction-multiple-entries-table tbody").length == 0)
		{
			remove_loader();
			toastr.options = { closeButton: true, progressBar: true, showMethod: 'slideDown', timeOut: 5000 };
			toastr.error('No record found. Please add some records', 'Error');
			$('body').removeClass('inprocess');
			return false;
		}
	}

	if(formUnderProcess == 'jouranl-multiple-form')
	{
		apply_loader();
	}

	$.ajax(
	{
		url: url,
		type: 'POST',
		data: new FormData(this),
		contentType: false,
		processData: false,
		cache: false,
		success: function(data)
		{
			$('body').removeClass('inprocess');
			remove_loader();
			response = JSON.parse(data);

			if(response.status == "success")
			{
				toastr.options = { closeButton: true, progressBar: true, showMethod: 'slideDown', timeOut: 5000 };
				toastr.success(response.message, 'Success');
				if(response.form_entry == 'yes'){location.reload();}

				if(response.mood == "new")
				{
					if(response.entry_type == 'single')
					{
						$('#'+formUnderProcess).trigger("reset");
						$(".customSelect").val('').trigger('change.select2');
					}
				}
				if(formUnderProcess == 'direction-form')
				{
					location.reload();
				}

				if(response.mood == "new" && formUnderProcess != 'customer-form' && response.entry_type == 'single')
				{
					$('#'+formUnderProcess).trigger("reset");
				}

				if(response.mood == "new" && formUnderProcess == 'journal-form')
				{
					if(response.entry_type == 'single')
					{
						$('#'+formUnderProcess).trigger("reset");
						$(".exchange_type_row").css("display","none");
						$("#exchange_customer_balane_row").css("display","none");
						$(".simple_type_row").css("display","block");
					}
					// url = app_url()+'/journal';
				}

				if(formUnderProcess == 'jouranl-multiple-form')
				{
					$('#journal-debit-form').trigger("reset");
					$(".exchange_type_row").css("display","none");
					$("#exchange_customer_balane_row").css("display","none");
					$(".simple_type_row").css("display","block");
					$('#journal-entries-tbody').html('');
					remove_loader();
				}
				if(formUnderProcess == 'jouranl-add-multiple-form')
				{
					$('#journal-form-multiple-entries').trigger("reset");
					$(".exchange_type_row_convert").css("display","none");
					$("#exchange_customer_balane_row").css("display","none");
					$(".simple_type_row_convert").css("display","block");
					$('#journal-multiple-entries-tbody').html('');
					$("#journal-form-multiple-entries select[name=transaction_type]").val('debit').trigger('change.select2');
					$("#journal-form-multiple-entries select[name=account]").val('').trigger('change.select2');
					$("#journal-form-multiple-entries select[name=currency]").val('').trigger('change.select2');

					$("#journal-form-multiple-entries select[name=paid_currency_debit]").val('').trigger('change.select2');
					$("#journal-form-multiple-entries select[name=recieved_currency_debit]").val('').trigger('change.select2');

					$("#journal-form-multiple-entries select[name=recieved_currency_credit]").val('').trigger('change.select2');
					$("#journal-form-multiple-entries select[name=paid_currency_credit]").val('').trigger('change.select2');
					remove_loader();
				}

				if(response.mood == "new" && formUnderProcess == 'transaction-add-multiple-form')
				{
					$(".transactions-mulitple-tbody").remove();
				}

				if(response.mood == "new" && formUnderProcess == 'cheque-form')
				{
					url = app_url()+'/cheques';
					// window.open(app_url()+'/cheques/voucher/'+response.uid, '_blank');
				}
				if(response.mood == "new" && formUnderProcess == 'customer-form')
				{
					$("#customer-form input[name=account]").val(response.account);
				}

				if(response.mood == "new" && formUnderProcess == 'exchange-form')
				{
					if(response.entry_type == 'single')
					{
						$('#'+formUnderProcess).trigger("reset");
						$(".exchange_account_row").css("display","none");
					}
					url = app_url()+'/exchange';
					// window.open(app_url()+'/exchange/voucher/'+response.uid, '_blank');
				}
				if(response.mood == "new" && formUnderProcess == 'sent-hawala-form')
				{
					if(response.entry_type == 'single')
					{
						$('#'+formUnderProcess).trigger("reset");
						$(".s-hawala-sl").val('').trigger('change.select2');
					}
					url = app_url()+'/sent_hawala';
					// window.open(app_url()+'/sent_hawala/voucher/'+response.uid, '_blank');
				}
				if(response.mood == "new" && formUnderProcess == 'expense-form')
				{
					$('#'+formUnderProcess).trigger("reset");
					$(".expense_exchange_row").css("display","none");
					url = app_url()+'/expenses';
				}

				if(response.mood == "new" && formUnderProcess == 'usd-status-form')
				{
					$('#'+formUnderProcess).trigger("reset");
					$("#usd-status-modal").modal("hide");
					window.location.href = response.url;
				}

				if(response.mood == "new" && formUnderProcess == 'transaction-form')
				{
					if(response.entry_type == 'single')
					{
						$('#'+formUnderProcess).trigger("reset");
						$(".simple_transaction_row").css("display","block");
						$(".exchange_transaction_row").css("display","none");
					}
					url = app_url()+'/transactions';
				}

				if(response.mood == "new" && formUnderProcess == 'recieved-hawala-form')
				{
					if(response.entry_type == 'single')
					{
						$('#'+formUnderProcess).trigger("reset");
						$(".rec_hawala_with_account_row").css("display","none");
					}
					// window.open(app_url()+'/recieved_hawala/voucher/'+response.uid, '_blank');
				}

				// if(response.mood == "new" && response.voucher == "voucher" && formUnderProcess == 'recieved-hawala-form')
				// {
				// 	$('#'+formUnderProcess).trigger("reset");
				// 	$(".rec_hawala_with_account_row").css("display","none");
				// 	window.location.href = app_url()+'/recieved_hawala';
				// }

				if(response.mood == "update_status" && formUnderProcess == 'recieved-hawala-status-form')
				{
					// window.open(app_url()+'/recieved_hawala/voucher/'+response.uid, '_blank');
					window.location.href = app_url()+'/balance/branch_debit_credit';

				}
				if(response.mood == "new" && formUnderProcess == 'sp-form')
				{
					$('#'+formUnderProcess).trigger("reset");
					$(".sp_account_row").css("display","none");
				}

				if(response.mood == "redirect" && formUnderProcess == 'search-form')
				{
					window.location.href = app_url()+'/customers/profile/'+response.id;
				}
			}

			if(response.status == "error")
			{
				toastr.options = { closeButton: true, progressBar: true, showMethod: 'slideDown', timeOut: 5000 };
				toastr.error(response.message, 'Error');
			}
		},
		error: function(data)
		{
			$('body').removeClass('inprocess');
			remove_loader();
			displayLaravelResponseErrors(data.responseJSON.errors);
			toastr.options = { closeButton: true, progressBar: true, showMethod: 'slideDown', timeOut: 5000 };
			toastr.error('System found unprocessable data.', 'Error');

		}
	});
});

// function to display errors sent by laravel validator
function displayLaravelResponseErrors(errors)
{
	$.each(errors, function (key, data)
	{
	    field_name = '[name='+key+']';
	    error_message = '<label id="first_name-error" class="error" for="first_name">'+data+'</label>';
	    $(field_name).addClass('error');
	    $(field_name).attr('aria-required','true');
	    $(field_name).attr('aria-invalid','true');
	    if($(field_name).siblings('label.error').length > 0)
	    {
	    	$(field_name).siblings('label.error').css('display','block').text(data);
	    }
	    else
	    {
	    	$(error_message).insertAfter($(field_name));
	    }
	});
}
$(document).on("click",".delete_btn_elm", function(e)
{
	e.preventDefault();
	pointer_obj = $(this);
	url = $(this).attr('href');

	Swal.fire({
	    title: "Are you sure?",
	    text: "You won't be able to revert this!",
	    icon: "warning",
	    showCancelButton: true,
	    confirmButtonText: "Yes, delete it!"
	}).then(function(result) {
	    if (result.value) {

	    	$('body').addClass('inprocess');
	    	$.ajax(
	    	{
	    		url:url,
	    		success:function(response)
	    		{
	    			$('body').removeClass('inprocess');

	    			pointer_obj.closest('tr').remove();
	    			Swal.fire(
	    			    "Deleted!",
	    			    "Your file has been deleted.",
	    			    "success"
	    			)
	    		},
	    		error: function(data)
	    		{
	    			$('body').removeClass('inprocess');
	    		}
	    	});
	    }
	});
});
$(document).on("change","#currency_op_bal",function(){$("#error_op_bal").text("");});
$(document).on("click","#cus_bal_trigger", function(e)
{
	e.preventDefault();
	currency_matched = false;
	url = $(this).attr("href");
	currency = $("#currency_op_bal").val();
	symbol = $("#currency_op_bal option:selected").attr("data-symbol");
	credit = $("#credit_op_bal").val();
	debit = $("#debit_op_bal").val();

	if(currency == "")
	{
		$("#error_op_bal").text("Please select currency");
		return false;
	}

	$("#balance_to_append").find(".currency-iput").each(function(e)
	{
		iput_currency = $(this).val();
		if(iput_currency == currency)
		{
			currency_matched = true;
		}
	});

	if(currency_matched == false)
	{
		balance_html = '<div class="row clearfix">';
		balance_html += '     <div class="col-md-3">';
		balance_html += '         <div class="form-group">';
		balance_html += '             <input type="text" class="form-control" value="'+symbol+'" readonly>';
		balance_html += '             <input type="hidden" class="currency-iput" name="currency[]" value="'+currency+'">';
		balance_html += '         </div>';
		balance_html += '     </div>';
		balance_html += '     <div class="col-md-3">';
		balance_html += '         <div class="form-group">';
		balance_html += '             <input type="text" name="credit[]" placeholder="Credit Amount" class="form-control" value="'+credit+'">';
		balance_html += '         </div>';
		balance_html += '     </div>';
		balance_html += '     <div class="col-md-3">';
		balance_html += '         <div class="form-group">';
		balance_html += '             <input type="text" name="debit[]" placeholder="Debit Amount" class="form-control" value="'+debit+'">';
		balance_html += '         </div>';
		balance_html += '     </div>';
		balance_html += '     <div class="col-md-2">';
		balance_html += '         <div class="form-group">';
		balance_html += '             <a href="javascript:void(0)" class="btn btn-icon btn-danger del_bal_trigger" style="width: 38px; height: 38px;"><i style="font-size: 15px;" class="flaticon-delete"></i></a>';
		balance_html += '         </div>';
		balance_html += '     </div>';
		balance_html += ' </div>';
		
		$("#currency_op_bal").closest('.form-group').find('.bootstrap-select').find('.filter-option').text('Select Currency');
		$("#currency_op_bal").val('').trigger('change.select2');
		$("#credit_op_bal").val('');
		$("#debit_op_bal").val('');
		$("#balance_to_append").append(balance_html);
	}
	else
	{
		$("#currency_op_bal").closest('.form-group').find('.bootstrap-select').find('.filter-option').text('Select Currency');
		$("#currency_op_bal").val('').trigger('change.select2');
		$("#credit_op_bal").val('');
		$("#debit_op_bal").val('');
		// notify_error("This currency already exist");
		toastr.options = { closeButton: true, progressBar: true, showMethod: 'slideDown', timeOut: 5000 };
		toastr.error('This currency already exist', 'Error');
	}
	
});

$(document).on("click",".del_bal_trigger",function()
{	

	if($(this).hasClass("currency_update"))
	{
		id = $(this).attr("data-id");
		url = app_url()+'/customers/delete-balance/'+id;
		$.ajax
		({
			url:url,
		});
	}
	$(this).closest('.row').remove();
});
$(function(){
  $(".persian-date").persianDatepicker();
});

$(document).on("change","input[name=journal_type]",function()
{
	value = $(this).val();
	if(value == 'exchange')
	{
		$(".simple_type_row").css("display","none");
		$("#exchange_customer_balane_row").css("display","flex");
		$(".exchange_type_row").css("display","block");
		journal_customer_balance();
		transaction_type_row();
	}
	else
	{
		$(".exchange_type_row").css("display","none");
		$("#exchange_customer_balane_row").css("display","none");
		$(".simple_type_row").css("display","block");
		journal_customer_balance();
		transaction_type_row();
	}
});

$(document).on("change","input[name=calculation_type]",function()
{
	calculate_journal_amount();
});
$(document).on("keyup","#journal_rate,#paid_amount_debit,#recieved_amount_credit",function()
{
	calculate_journal_amount();
});

$(document).on("change","select[name=transaction_type]",function()
{
	// value = $(this).val();
	// if(value == 'debit')
	// {
	// 	$(".row_debit_exchange").css("display","block");
	// 	$(".row_credit_exchange").css("display","none");
	// }
	// else
	// {
	// 	$(".row_debit_exchange").css("display","none");
	// 	$(".row_credit_exchange").css("display","block");
	// }
	transaction_type_row();
});

function transaction_type_row()
{
	value = $("select[name=transaction_type] option:selected").val();
	if(value == 'debit')
	{
		recieved_currency = $("#journal-form-multiple-entries [name=recieved_currency_credit]").val();
		recieved_amount = $("#journal-form-multiple-entries [name=recieved_amount_credit]").val();
		paid_currency = $("#journal-form-multiple-entries [name=paid_currency_credit]").val();
		paid_amount = $("#journal-form-multiple-entries [name=paid_amount_credit]").val();

		$("#journal-form-multiple-entries select[name=paid_currency_debit]").val(recieved_currency).trigger('change.select2');
		$("#journal-form-multiple-entries [name=paid_amount_debit]").val(recieved_amount);
		$("#journal-form-multiple-entries select[name=recieved_currency_debit]").val(paid_currency).trigger('change.select2');
		$("#journal-form-multiple-entries [name=recieved_amount_debit]").val(paid_amount);

		$(".row_debit_exchange").css("display","block");
		$(".row_credit_exchange").css("display","none");
	}
	else
	{
		paid_currency = $("#journal-form-multiple-entries [name=paid_currency_debit]").val();
		paid_amount = $("#journal-form-multiple-entries [name=paid_amount_debit]").val();
		recieved_currency = $("#journal-form-multiple-entries [name=recieved_currency_debit]").val();
		recieved_amount = $("#journal-form-multiple-entries [name=recieved_amount_debit]").val();

		$("#journal-form-multiple-entries select[name=recieved_currency_credit]").val(paid_currency).trigger('change.select2');
		$("#journal-form-multiple-entries [name=recieved_amount_credit]").val(paid_amount);
		$("#journal-form-multiple-entries select[name=paid_currency_credit]").val(recieved_currency).trigger('change.select2');
		$("#journal-form-multiple-entries [name=paid_amount_credit]").val(recieved_amount);

		$(".row_debit_exchange").css("display","none");
		$(".row_credit_exchange").css("display","block");
	}
}
function calculate_journal_amount()
{
	type = $('select[name=transaction_type]').val();
	formula = $("input[name=calculation_type]:checked").val();
	rate = $("#journal_rate").val();
	total = 0;
	if(type == 'debit')
	{
		amount = $("#paid_amount_debit").val();
		if(formula == 'divide')
		{
			total = amount / rate;
		}
		else
		{
			total = amount * rate;
		}
		$("#recieved_amount_debit").val(round_decimels_no_format(total));
	}
	if(type == 'credit')
	{
		amount = $("#recieved_amount_credit").val();
		if(formula == 'divide')
		{
			total = amount / rate;
		}
		else
		{
			total = amount * rate;
		}
		$("#paid_amount_credit").val(round_decimels_no_format(total));
	}
}

$(document).on("change","input[name=exchange_type]",function()
{
	value = $("input[name=exchange_type]:checked").val();
	company = $("input[name=company_account_ex]").val();
	sale_purchase_ex = $('input[name=sale_purchase_ex]:checked').val();
	if(value == 'cash_exchange')
	{
		$(".exchange_account_row").css("display","none");
		$("#exchange_customer_balane_row").css("display","none");
	}
	else
	{
		if(sale_purchase_ex == 'purchase')
		{
			// purchase account not selectable and company account selected
			$("#exchange_purchase_account").val(company).trigger('change.select2');
			$("#exchange_purchase_account_edit").val(company).trigger('change.select2');
			$(".exchange_purchase_account_col").addClass("pointer-none");

			// sale account  selectable and company account not selected
			$("#exchange_sale_account").val('').trigger('change.select2');
			$("#exchange_sale_account_edit").val('').trigger('change.select2');
			$(".exchange_sale_account_col").removeClass("pointer-none");

		}
		else
		{
			// sale account not selectable and company account selected
			$("#exchange_sale_account").val(company).trigger('change.select2');
			$("#exchange_sale_account_edit").val(company).trigger('change.select2');
			$(".exchange_sale_account_col").addClass("pointer-none");

			// purchase account  selectable and company account not selected
			$("#exchange_purchase_account").val('').trigger('change.select2');
			$("#exchange_purchase_account_edit").val('').trigger('change.select2');
			$(".exchange_purchase_account_col").removeClass("pointer-none");
		}

		$(".exchange_account_row").css("display","block");
		$("#exchange_customer_balane_row").css("display","flex");
		exchange_customer_balance();
	}
});

$(document).on("change","input[name=sale_purchase_ex]",function()
{
	value = $("input[name=exchange_type]:checked").val();
	sale_purchase_ex = $('input[name=sale_purchase_ex]:checked').val();
	company = $("input[name=company_account_ex]").val();
	if(value == 'account_exchange')
	{
		if(sale_purchase_ex == 'purchase')
		{
			// purchase account not selectable and company account selected
			$("#exchange_purchase_account").val(company).trigger('change.select2');
			$("#exchange_purchase_account_edit").val(company).trigger('change.select2');
			$(".exchange_purchase_account_col").addClass("pointer-none");

			// sale account  selectable and company account not selected
			$("#exchange_sale_account").val('').trigger('change.select2');
			$("#exchange_sale_account_edit").val('').trigger('change.select2');
			$(".exchange_sale_account_col").removeClass("pointer-none");

		}
		else
		{
			// sale account not selectable and company account selected
			$("#exchange_sale_account").val(company).trigger('change.select2');
			$("#exchange_sale_account_edit").val(company).trigger('change.select2');
			$(".exchange_sale_account_col").addClass("pointer-none");

			// purchase account  selectable and company account not selected
			$("#exchange_purchase_account").val('').trigger('change.select2');
			$("#exchange_purchase_account_edit").val('').trigger('change.select2');
			$(".exchange_purchase_account_col").removeClass("pointer-none");
		}

		exchange_customer_balance();
	}
});

$(document).on("change","input[name=exchange_calculation_type]",function()
{
	calculate_exchange_amount();
});
$(document).on("keyup",".exchange_rate, .exchange_purchase_amount", function()
{
	calculate_exchange_amount();
});

function calculate_exchange_amount()
{
	formula = $("input[name=exchange_calculation_type]:checked").val();
	rate = $(".exchange_rate").val();
	amount = $(".exchange_purchase_amount").val();
	total = 0;

	if(formula == 'divide_exchange')
	{
		total = amount / rate;
	}
	else
	{
		total = amount * rate;
	}
	$(".exchange_sale_amount").val(round_decimels_no_format(total));
}
$(document).on("click",".transaction_status_elm",function(e)
{
	e.preventDefault();
	url = $(this).attr("href");
	$.ajax({url:url,});
	$(this).closest('td').html('<span style="margin-top: 10px; padding: 8px;" class="badge badge-success">Passed</span>');
});

$(document).on("change","input[name=expense_type]",function()
{
	value = $("input[name=expense_type]:checked").val();
	if(value == 'simple_expense')
	{
		$(".expense_exchange_row").css("display","none");
	}
	else
	{
		$(".expense_exchange_row").css("display","block");
	}
});

$(document).on("change","input[name=rec_hawala_type]",function()
{
	value = $("input[name=rec_hawala_type]:checked").val();
	if(value == 'rec_hawala_without_account')
	{
		$(".rec_hawala_with_account_row").css("display","none");
	}
	else
	{
		$(".rec_hawala_with_account_row").css("display","block");
	}
});

$(document).on("change","input[name=hawala_status_type]",function()
{
	value = $("input[name=hawala_status_type]:checked").val();
	if(value == 'hawala_status_cash')
	{
		$(".to_account_row").css("display","none");
	}
	else
	{
		$(".to_account_row").css("display","block");
	}
});


$(document).on("change","input[name=sp_transaction_type]",function()
{
	value = $("input[name=sp_transaction_type]:checked").val();
	if(value == 'sp_cash_exchange')
	{
		$(".sp_account_row").css("display","none");
	}
	else
	{
		$(".sp_account_row").css("display","block");
	}
});


$(document).on("change","input[name=sp_formula]",function()
{
	calculate_sp_amount();
});
$(document).on("keyup",".sp_rate, .sp_purchase_amount", function()
{
	calculate_sp_amount();
});


function calculate_sp_amount()
{
	formula = $("input[name=sp_formula]:checked").val();
	rate = $(".sp_rate").val();
	amount = $(".sp_purchase_amount").val();
	total = 0;

	if(formula == 'sp_divide_exchange')
	{
		total = amount / rate;
	}
	else
	{
		total = amount * rate;
	}
	$(".sp_sale_amount").val(total);
}

function update_theme_settings(value, column)
{
	if(value == 'no')
	{
		$('.table.table-bordered.dataTable th, table.table-bordered.dataTable td').css("color","#212529");
	}
	if(value == 'yes')
	{
		$('.table.table-bordered.dataTable th, table.table-bordered.dataTable td').css("color","#c5c0c0");
	}
	url = app_url()+'/settings/update_theme_settings?value='+value+'&column='+column;
	$.ajax({
		url:url
	});
}

$(document).on("change","#exchange_purchase_currency, #exchange_sale_currency, #exchange_purchase_account, #exchange_sale_account",  function()
{
	exchange_customer_balance();
});
$(document).on("keyup","#exchange_purchase_currency, #exchange_sale_currency, #exchange_purchase_account, #exchange_sale_account",  function()
{
	exchange_customer_balance();
});
function exchange_customer_balance()
{
	type = $("input[name=exchange_type]:checked").val();
	purchase_currency = $("#exchange_purchase_currency").val();
	sale_currency = $("#exchange_sale_currency").val();
	purchase_account = $("#exchange_purchase_account").val();
	sale_account = $("#exchange_sale_account").val();

	if(type == 'account_exchange')
	{
		$.ajax(
			{
				url: app_url()+'/settings/custome_balance?purchase_account='+purchase_account+'&purchase_currency='+purchase_currency+'&sale_account='+sale_account+'&sale_currency='+sale_currency,
				success: function(data)
				{
					response = JSON.parse(data);
					$("#exchange_purchase_account_span").html(response.purchase_balance);
					$("#exchange_sale_account_span").html(response.sale_balance);
				}
			});
	}
}

$(document).on("change","#sent_hawala_send_currency",  function()
{
	// set_sent_hawala_number();
	sent_hawala_customer_balance();
	sent_hawala_currency_amounts();
	check_sent_hawala_currencies();
});
$(document).on("keyup","#sent_hawala_send_currency",  function()
{
	// set_sent_hawala_number();
	sent_hawala_customer_balance();
	sent_hawala_currency_amounts();
	check_sent_hawala_currencies();
});
$(document).on("keyup","#sent-hawala-form input[name=send_amount]",  function()
{
	sent_hawala_currency_amounts();
});

$(document).on("change","#sent_hwala_from_account, #sent_hawala_to_account",  function()
{
	sent_hawala_customer_balance();
	set_sent_hawala_number();
	check_sent_hawala_account_duplicate($(this));
});

$(document).on("change","#sent_hawala_recieved_currency",  function()
{
	set_sent_hawala_number();
	sent_hawala_customer_balance();
	sent_hawala_currency_amounts();
	check_sent_hawala_currencies();
});

$(document).on("keyup","#sent_hawala_recieved_currency",  function()
{
	set_sent_hawala_number();
	sent_hawala_customer_balance();
	sent_hawala_currency_amounts();
	check_sent_hawala_currencies();
});
$(document).on("keyup","#sent_hwala_from_account, #sent_hawala_to_account",  function()
{
	sent_hawala_customer_balance();
	set_sent_hawala_number();
	check_sent_hawala_account_duplicate($(this));
});

function sent_hawala_customer_balance()
{
	purchase_currency = $("#sent_hawala_send_currency option:selected").val();
	sale_currency = $("#sent_hawala_recieved_currency option:selected").val();
	purchase_account = $("#sent_hwala_from_account option:selected").val();
	sale_account = $("#sent_hawala_to_account option:selected").val();

	$.ajax(
	{
		url: app_url()+'/settings/custome_balance?purchase_account='+purchase_account+'&purchase_currency='+purchase_currency+'&sale_account='+sale_account+'&sale_currency='+sale_currency,
		success: function(data)
		{
			response = JSON.parse(data);
			$("#sent_hawala_purchase_account_span").html(response.purchase_balance);
			$("#sent_hawala_sale_account_span").html(response.sale_balance);
		}
	});
}

function sent_hawala_currency_amounts()
{
	purchase_currency = $("#sent_hawala_send_currency option:selected").val();
	sale_currency = $("#sent_hawala_recieved_currency option:selected").val();
	if(purchase_currency == sale_currency)
	{
		sale_amount = $("#sent-hawala-form input[name=send_amount]").val();
		$("#sent-hawala-form input[name=recieved_amount]").val(round_decimels_no_format(sale_amount));
	}
	else
	{
		sale_amount = $("#sent-hawala-form input[name=send_amount]").val();
		$("#sent-hawala-form input[name=recieved_amount]").val(round_decimels_no_format(sale_amount));
	}
}

$(document).on("change",".exchange_account_row select[name=purchase_account], .exchange_account_row select[name=sale_account]", function(e)
{
	check_exchange_account_duplicate($(this));
});

function check_exchange_account_duplicate(pointer)
{
	purchase_account = $(".exchange_account_row select[name=purchase_account] option:selected").val();
	sale_account = $(".exchange_account_row select[name=sale_account] option:selected").val();
	type = $("input[name=exchange_type]:checked").val();
	if(type == 'account_exchange')
	{
		if(purchase_account == sale_account)
		{
			Swal.fire({
			    title: "Error",
			    text: "Sale & Purchase Accounts should not same!",
			    icon: "warning",
			    showCancelButton: true
			});
			$(pointer).val('').trigger('change.select2');
		}
	}
}


$(document).on("change","select[name=transaction_to_account], select[name=transaction_from_account]", function(e)
{
	check_transaction_account_duplicate($(this));
});

function check_transaction_account_duplicate(pointer)
{
	transaction_to_account = $("select[name=transaction_to_account] option:selected").val();
	transaction_from_account = $("select[name=transaction_from_account] option:selected").val();
	if(transaction_to_account == transaction_from_account)
	{
		Swal.fire({
		    title: "Error",
		    text: "Both Accounts should not same!",
		    icon: "warning",
		    showCancelButton: true
		});
		$(pointer).val('').trigger('change.select2');
	}
}

$(document).on("change","#sent_hwala_from_account, #sent_hawala_to_account", function()
{
	check_sent_hawala_account_duplicate($(this));
});

function check_sent_hawala_account_duplicate(pointer)
{
	sent_hwala_from_account = $("#sent_hwala_from_account option:selected").val();
	sent_hawala_to_account = $("#sent_hawala_to_account option:selected").val();
	if(sent_hwala_from_account == sent_hawala_to_account)
	{
		Swal.fire({
		    title: "Error",
		    text: "Both Accounts should not same!",
		    icon: "warning",
		    showCancelButton: true
		});
		$(pointer).val('').trigger('change.select2');
	}
}

$(document).on("change","#recieved_hawala_from_account, #recieved_hawala_to_account", function()
{
	check_rec_hawala_account_duplicate($(this));
});

function check_rec_hawala_account_duplicate(pointer)
{
	recieved_hawala_from_account = $("#recieved_hawala_from_account option:selected").val();
	recieved_hawala_to_account = $("#recieved_hawala_to_account option:selected").val();
	if(recieved_hawala_from_account == recieved_hawala_to_account)
	{
		Swal.fire({
		    title: "Error",
		    text: "Both Accounts should not same!",
		    icon: "warning",
		    showCancelButton: true
		});
		$(pointer).val('').trigger('change.select2');
	}
}

function check_sent_hawala_currencies()
{
	purchase_currency = $("#sent_hawala_send_currency option:selected").val();
	sale_currency = $("#sent_hawala_recieved_currency option:selected").val();
	if(purchase_currency != ''){ value = purchase_currency;}else{ value = sale_currency; }
	type = $("input[name=hawala_is_rate]:checked").val();
	if(type == 'exchange')
	{
		if(purchase_currency == sale_currency)
		{
			Swal.fire({
			    title: "Error",
			    text: "Both Currencies should not same!",
			    icon: "warning",
			    showCancelButton: true
			});
			$('#sent_hawala_recieved_currency').val('').trigger('change.select2');
			// set_sent_hawala_number();
			// sent_hawala_customer_balance();
		}
	}
	else
	{
		$('#sent_hawala_send_currency').val(value).trigger('change.select2');
		$('#sent_hawala_recieved_currency').val(value).trigger('change.select2');
	}
	set_sent_hawala_number();
	sent_hawala_customer_balance();
}

function set_sent_hawala_number()
{
	account = $("#sent_hawala_to_account option:selected").val();
	// currency = $("#sent_hawala_send_currency option:selected").val();
	currency = $("#sent_hawala_recieved_currency option:selected").val();
	$.ajax(
	{
		url: app_url()+'/settings/set_sent_hawala_number?account='+account+'&currency='+currency,
		success: function(data)
		{
			response = JSON.parse(data);
			$(".sent_hawala_elm_input").val(response.hawala_num);
		}
	});
}

$(document).on("change",".rec_hawala_status_currency", function()
{
	rec_hawala_currency_amounts();
	rec_hawala_status_currency_check();
});

function rec_hawala_currency_amounts()
{
	purchase_currency = $("#recieved-hawala-status-form input[name=status_rec_currency]").val();
	sale_currency = $(".rec_hawala_status_currency option:selected").val();
	amount = $("#recieved-hawala-status-form input[name=rec_amount]").val();
	if(purchase_currency == sale_currency)
	{
		$("#recieved-hawala-status-form input[name=send_amount]").val(round_decimels_no_format(amount));
	}
	else
	{
		$("#recieved-hawala-status-form input[name=send_amount]").val('');
	}
}

function rec_hawala_status_currency_check()
{
	purchase_currency = $("#recieved-hawala-status-form input[name=status_rec_currency]").val();
	sale_currency = $(".rec_hawala_status_currency option:selected").val();
	type = $("input[name=rec_hawala_is_rate]:checked").val();

	if(type == 'exchange')
	{
		if(purchase_currency == sale_currency)
		{
			if(purchase_currency == sale_currency)
			{
				Swal.fire({
				    title: "Error",
				    text: "Both Currencies should not same!",
				    icon: "warning",
				    showCancelButton: true
				});
				$('.rec_hawala_status_currency').val('').trigger('change.select2');
			}
		}
	}
}

$(document).on("change","#recieved_hawala_currency, #recieved_hawala_from_account, #recieved_hawala_to_account",  function()
{
	recieved_hawala_customer_balance();
	set_rec_hawala_number();
});

$(document).on("change","#recieved_hawala_from_account, #recieved_hawala_to_account",  function()
{
	check_rec_hawala_account_duplicate($(this));
});

$(document).on("keyup","#recieved_hawala_currency, #recieved_hawala_from_account, #recieved_hawala_to_account",  function()
{
	recieved_hawala_customer_balance();
	set_rec_hawala_number();
});

function set_rec_hawala_number()
{
	account = $("#recieved_hawala_from_account option:selected").val();
	currency = $("#recieved_hawala_currency option:selected").val();
	$.ajax(
	{
		url: app_url()+'/settings/set_rec_hawala_number?account='+account+'&currency='+currency,
		success: function(data)
		{
			response = JSON.parse(data);
			$(".rec_hawala_elm_input").val(response.hawala_num);
		}
	});
}

function recieved_hawala_customer_balance()
{
	purchase_currency = $("#recieved_hawala_currency").val();
	sale_currency = $("#recieved_hawala_currency").val();
	purchase_account = $("#recieved_hawala_from_account").val();
	sale_account = $("#recieved_hawala_to_account").val();

	$.ajax(
	{
		url: app_url()+'/settings/custome_balance?purchase_account='+purchase_account+'&purchase_currency='+purchase_currency+'&sale_account='+sale_account+'&sale_currency='+sale_currency,
		success: function(data)
		{
			response = JSON.parse(data);
			$("#recieved_hawala_purchase_account_span").html(response.purchase_balance);
			$("#recieved_hawala_sale_account_span").html(response.sale_balance);
		}
	});
}

$(document).on("change","#cheque_currency, #cheque_account",  function()
{
	cheque_customer_balance();
});
$(document).on("keyup","#cheque_currency, #cheque_account",  function()
{
	cheque_customer_balance();
});
function cheque_customer_balance()
{
	purchase_currency = $("#cheque_currency").val();
	sale_currency = $("#cheque_currency").val();
	purchase_account = $("#cheque_account").val();
	sale_account = $("#cheque_account").val();

	$.ajax(
	{
		url: app_url()+'/settings/custome_balance?purchase_account='+purchase_account+'&purchase_currency='+purchase_currency+'&sale_account='+sale_account+'&sale_currency='+sale_currency,
		success: function(data)
		{
			response = JSON.parse(data);
			$("#cheques_account_balance").html(response.purchase_balance);
		}
	});
}

$(document).on("change","#transaction_currency, #transaction_from_account, #transaction_to_account",  function()
{
	transaction_customer_balance();
});
$(document).on("keyup","#transaction_currency, #transaction_from_account, #transaction_to_account",  function()
{
	transaction_customer_balance();
});

$(document).on("change","#transaction_debit_currency, #transaction_credit_currency, #transaction_debit_account, #transaction_credit_account",  function()
{
	transaction_exchange_customer_balance();
});
$(document).on("keyup","#transaction_debit_currency, #transaction_credit_currency, #transaction_debit_account, #transaction_credit_account",  function()
{
	transaction_exchange_customer_balance();
});
function transaction_customer_balance()
{
	purchase_currency = $("#transaction_currency").val();
	sale_currency = $("#transaction_currency").val();
	purchase_account = $("#transaction_from_account").val();
	sale_account = $("#transaction_to_account").val();

	$.ajax(
	{
		url: app_url()+'/settings/custome_balance?purchase_account='+purchase_account+'&purchase_currency='+purchase_currency+'&sale_account='+sale_account+'&sale_currency='+sale_currency,
		success: function(data)
		{
			response = JSON.parse(data);
			$("#transaction_from_account_span").html(response.purchase_balance);
			$("#transaction_to_account_span").html(response.sale_balance);
		}
	});
}

function transaction_exchange_customer_balance()
{
	purchase_currency = $("#transaction_debit_currency").val();
	sale_currency = $("#transaction_credit_currency").val();
	purchase_account = $("#transaction_debit_account").val();
	sale_account = $("#transaction_credit_account").val();

	$.ajax(
	{
		url: app_url()+'/settings/custome_balance?purchase_account='+purchase_account+'&purchase_currency='+purchase_currency+'&sale_account='+sale_account+'&sale_currency='+sale_currency,
		success: function(data)
		{
			response = JSON.parse(data);
			$("#transaction_from_account_span").html(response.purchase_balance);
			$("#transaction_to_account_span").html(response.sale_balance);
		}
	});
}

$(document).on("change","#journal_currency, #journal_paid_currency, #journal_recieved_currency, #journal_account",  function()
{
	journal_customer_balance();
});

$(document).on("change","#journal_paid_currency,#journal_recieved_currency", function(e)
{
	type = $("input[name=journal_type]:checked").val();
	if(type == 'exchange')
	{
		paid_currency = $("#journal_paid_currency").val();
		rec_currency = $("#journal_recieved_currency").val();
		if(paid_currency != '' || rec_currency != '')
		{
			if(paid_currency == rec_currency)
			{
				Swal.fire({
				    title: "Error",
				    text: "Paid & Recieved Currencies should not same!",
				    icon: "warning"
				});
				$(this).val('').trigger('change.select2');
			}
		}
	}
});

$(document).on("change","#journal_paid_currency_edit,#journal_recieved_currency_edit", function(e)
{
	type = $("input[name=journal_type]:checked").val();
	if(type == 'exchange')
	{
		paid_currency = $("#journal_paid_currency_edit").val();
		rec_currency = $("#journal_recieved_currency_edit").val();
		if(paid_currency != '' || rec_currency != '')
		{
			if(paid_currency == rec_currency)
			{
				Swal.fire({
				    title: "Error",
				    text: "Paid & Recieved Currencies should not same!",
				    icon: "warning"
				});
				$(this).val('').trigger('change.select2');
			}
		}
	}
});

$(document).on("change","#journal_recieved_currency_credit,#journal_paid_currency_credit", function(e)
{
	type = $("input[name=journal_type]:checked").val();
	if(type == 'exchange')
	{
		paid_currency = $("#journal_recieved_currency_credit").val();
		rec_currency = $("#journal_paid_currency_credit").val();
		if(paid_currency != '' || rec_currency != '')
		{
			if(paid_currency == rec_currency)
			{
				Swal.fire({
				    title: "Error",
				    text: "Paid & Recieved Currencies should not same!",
				    icon: "warning"
				});
				$(this).val('').trigger('change.select2');
			}
		}
	}
});

$(document).on("change","#journal_recieved_currency_credit_edit,#journal_paid_currency_credit_edit", function(e)
{
	type = $("input[name=journal_type]:checked").val();
	if(type == 'exchange')
	{
		paid_currency = $("#journal_recieved_currency_credit_edit").val();
		rec_currency = $("#journal_paid_currency_credit_edit").val();
		if(paid_currency != '' || rec_currency != '')
		{
			if(paid_currency == rec_currency)
			{
				Swal.fire({
				    title: "Error",
				    text: "Paid & Recieved Currencies should not same!",
				    icon: "warning"
				});
				$(this).val('').trigger('change.select2');
			}
		}
	}
});

$(document).on("change","#exchange_purchase_currency,#exchange_sale_currency", function(e)
{
	paid_currency = $("#exchange_purchase_currency").val();
	rec_currency = $("#exchange_sale_currency").val();
	if(paid_currency != '' || rec_currency != '')
	{
		if(paid_currency == rec_currency)
		{
			Swal.fire({
			    title: "Error",
			    text: "Sale & Purchase Currencies should not same!",
			    icon: "warning"
			});
			// $(this)[0].selectedIndex = 0;
			$(this).val('').trigger('change.select2');
		}
	}
});

$(document).on("change","#exchange_purchase_currency_edit,#exchange_sale_currency_edit", function(e)
{
	paid_currency = $("#exchange_purchase_currency_edit").val();
	rec_currency = $("#exchange_sale_currency_edit").val();
	if(paid_currency != '' || rec_currency != '')
	{
		if(paid_currency == rec_currency)
		{
			Swal.fire({
			    title: "Error",
			    text: "Sale & Purchase Currencies should not same!",
			    icon: "warning"
			});
			$(this).val('').trigger('change.select2');
		}
	}
});

$(document).on("change","#exchange_purchase_account,#exchange_sale_account", function(e)
{
	purchase_account = $("#exchange_purchase_account").val();
	sale_account = $("#exchange_sale_account").val();
	if(purchase_account != '' || sale_account != '')
	{
		if(purchase_account == sale_account)
		{
			Swal.fire({
			    title: "Error",
			    text: "Sale & Purchase Accounts should not same!",
			    icon: "warning"
			});
			$(this).val('').trigger('change.select2');
		}
	}
});

$(document).on("change","#exchange_purchase_account_edit,#exchange_sale_account_edit", function(e)
{
	purchase_account = $("#exchange_purchase_account_edit").val();
	sale_account = $("#exchange_sale_account_edit").val();
	if(purchase_account != '' || sale_account != '')
	{
		if(purchase_account == sale_account)
		{
			Swal.fire({
			    title: "Error",
			    text: "Sale & Purchase Accounts should not same!",
			    icon: "warning"
			});
			$(this).val('').trigger('change.select2');
		}
	}
});

$(document).on("keyup","#journal_currency, #journal_paid_currency, #journal_recieved_currency, #journal_account",  function()
{
	journal_customer_balance();
});
function journal_customer_balance()
{
	type = $("input[name=journal_type]:checked").val();
	if(type == 'simple')
	{
		purchase_currency = $("#journal_currency").val();
	}
	else
	{
		purchase_currency = $("#journal_paid_currency").val();
	}
	sale_currency = $("#journal_recieved_currency").val();
	purchase_account = $("#journal_account").val();
	sale_account = $("#journal_account").val();

	$.ajax(
	{
		url: app_url()+'/settings/custome_balance?purchase_account='+purchase_account+'&purchase_currency='+purchase_currency+'&sale_account='+sale_account+'&sale_currency='+sale_currency,
		success: function(data)
		{
			response = JSON.parse(data);
			$("#journal_from_span").html(response.purchase_balance);
			$("#journal_to_span").html(response.sale_balance);
		}
	});
}
function printDiv(div) 
{
  var divToPrint=document.getElementById(div);
  
  var newWin=window.open('','Print-Window');

  newWin.document.open();

  newWin.document.write('<html><body onload="window.print()">'+divToPrint.innerHTML+'</body></html>');

  newWin.document.close();

  setTimeout(function(){newWin.close();},10);

}

$(document).on("change","input[name=sent_hawala_calculation_type], #sent-hawala-form input[name=hawala_is_rate]",function()
{
	calculate_sent_hawala_amount();
	check_sent_hawala_currencies();
});
$(document).on("keyup",".sent_hawala_rate, .sent_hawala_send_amount", function()
{
	calculate_sent_hawala_amount();
});

function calculate_sent_hawala_amount()
{
	formula = $("input[name=sent_hawala_calculation_type]:checked").val();
	type = $("input[name=hawala_is_rate]:checked").val();
	rate = $(".sent_hawala_rate").val();
	amount = $(".sent_hawala_send_amount").val();
	total = 0;
	if(type == 'exchange')
	{
		if(formula == 'divide_sent_hawala')
		{
			total = amount / rate;
		}
		else
		{
			total = amount * rate;
		}
		$(".sent_hawala_rec_amount").val(round_decimels_no_format(total));
	}
	else
	{
		sent_hawala_currency_amounts();
	}
}

$(document).on("change","input[name=rec_hawala_calculation_type]",function()
{
	calculate_rec_hawala_amount();
});
$(document).on("keyup",".rec_hawala_rate, .rec_hawala_rec_amount", function()
{
	calculate_rec_hawala_amount();
});

function calculate_rec_hawala_amount()
{
	formula = $("input[name=rec_hawala_calculation_type]:checked").val();
	type = $("input[name=rec_hawala_is_rate]:checked").val();
	rate = $(".rec_hawala_rate").val();
	amount = $(".rec_hawala_rec_amount").val();
	total = 0;

	if(type == 'exchange')
	{
		if(formula == 'divide_rec_hawala')
		{
			total = amount / rate;
		}
		else
		{
			total = amount * rate;
		}
		$(".rec_hawala_send_amount").val(round_decimels_no_format(total));
	}
	else
	{
		rec_hawala_currency_amounts();
	}
}

$(document).on("change", "input[name=sent_hawala_type]",function()
{
	// value = $(this).val();
	value = $("[name=sent_hawala_type]:checked").val();
	url = app_url()+'/sent_hawala/options/'+value;
	if(value == 'sent_hawala_cash'){ $('.custom-from-sent').addClass('pointer-none'); }
	if(value == 'sent_hawala_account'){ $('.custom-from-sent').removeClass('pointer-none'); }
	apply_loader();

	$.ajax(
	{
		url: url,
		success: function(data)
		{
			response = JSON.parse(data);
			if(response.status == 'success')
			{
				$('#sent_hwala_from_account').html(response.html);
				$('#sent_hwala_from_account').trigger('change.select2');
				remove_loader();
			}
		}
	});

});

$(document).on("change","input[name=hawala_is_rate]",function()
{
	value = $(this).val();
	if(value == 'exchange')
	{
		$(".hawala_simple_type_row").css("display","none");
		$(".hawala_exchange_type_row").css("display","flex");
		$(".sent_hawala_rec_amount").prop("readonly", true);
		// $(".sent_hawala_rec_amount").val("");
	}
	else
	{
		$(".hawala_exchange_type_row").css("display","none");
		$(".hawala_simple_type_row").css("display","flex");
		$(".sent_hawala_rec_amount").prop("readonly", true);
		// $(".sent_hawala_rec_amount").val("");
	}
});

$(document).on("change","input[name=rec_hawala_is_rate]",function()
{
	value = $(this).val();
	if(value == 'exchange')
	{
		$(".rec_hawala_rate_row").css("display","flex");
		$(".rec_hawala_send_amount").prop("readonly", true);
		$(".rec_hawala_send_amount").val("");
		rec_hawala_status_currency_check();
	}
	else
	{
		$(".rec_hawala_rate_row").css("display","none");
		$(".rec_hawala_send_amount").prop("readonly", false);
		$(".rec_hawala_send_amount").val("");
		rec_hawala_currency_amounts();
	}
});

$(document).ready(function()
{
	// company_account = $("#company_account").val();
	// company_account_name = $("#company_account_name").val();
	// $('#sent_hwala_from_account option[value="'+company_account+'"]').attr('selected','selected');
	// $('#sent_hawala_account_row .filter-option.pull-left').text(company_account_name);
	// $('#sent_hawala_account_row button').prop("disabled",true);
});

function cross_check(uid)
{
	$.ajax(
	{
		url: app_url()+'/settings/cross_check?id='+uid,
		success: function(data)
		{
			response = JSON.parse(data);
			if(response.status == "success")
			{
				if(response.mood == 'delete')
				{
					toastr.options = { closeButton: true, progressBar: true, showMethod: 'slideDown', timeOut: 5000 };
					toastr.error(response.message, 'Error');
				}

				if(response.mood == 'new')
				{
					toastr.options = { closeButton: true, progressBar: true, showMethod: 'slideDown', timeOut: 5000 };
					toastr.success(response.message, 'Success');
				}
			}
		}
	});
}
function dashboard_cross_check(uid)
{
	$.ajax(
	{
		url: app_url()+'/settings/dashboard_cross_check?id='+uid,
		success: function(data)
		{
			response = JSON.parse(data);
			if(response.status == "success")
			{
				if(response.mood == 'delete')
				{
					toastr.options = { closeButton: true, progressBar: true, showMethod: 'slideDown', timeOut: 5000 };
					toastr.error(response.message, 'Error');
				}

				if(response.mood == 'new')
				{
					toastr.options = { closeButton: true, progressBar: true, showMethod: 'slideDown', timeOut: 5000 };
					toastr.success(response.message, 'Success');
				}
			}
		}
	});
}

$(document).on("click",".currency-column-balance-hide-tr-elm",function(e)
{
	e.preventDefault();
	pointer_obj = $(this);
	id = pointer_obj.attr("data-id");
	console.log(id);

	Swal.fire({
	    title: "Are you sure?",
	    text: "This row will be hide from balancesheet!",
	    icon: "warning",
	    showCancelButton: true,
	    confirmButtonText: "Yes, hide it!"
	}).then(function(result) {
	    if (result.value) {

	    	$('body').addClass('inprocess');
	    	apply_loader();
	    	$.ajax(
	    	{
	    		url: app_url()+'/settings/currency_column_row_hide?id='+id,
	    		success: function(data)
	    		{
	    			remove_loader();
	    			response = JSON.parse(data);
	    			if(response.status == "success")
	    			{
	    				pointer_obj.closest('tr').remove();
	    			}
	    		}
	    	});
	    }
	});
});

$(document).on("click",".currency-column-balance-show-tr-elm",function(e)
{
	e.preventDefault();
	pointer_obj = $(this);
	id = pointer_obj.attr("data-id");
	console.log(id);

	Swal.fire({
	    title: "Are you sure?",
	    text: "This row will show in balancesheet!",
	    icon: "warning",
	    showCancelButton: true,
	    confirmButtonText: "Yes, show it!"
	}).then(function(result) {
	    if (result.value) {

	    	$('body').addClass('inprocess');
	    	apply_loader();
	    	$.ajax(
	    	{
	    		url: app_url()+'/settings/currency_column_row_hide?id='+id,
	    		success: function(data)
	    		{
	    			remove_loader();
	    			response = JSON.parse(data);
	    			if(response.status == "success")
	    			{
	    				// html = '<a href="javascript:void(0);" data-id="'+id+'" title="Hide" class="btn btn-icon btn-sm btn-bg-light btn-icon-warning btn-hover-warning" style="margin: 0px;"><i class="flaticon2-cross"></i></a>'
	    				// pointer_obj.html(html);
	    				pointer_obj.closest('tr').remove();
	    			}
	    		}
	    	});
	    }
	});
});

$(document).on("click",".show-all-hidden-rows-elm",function(e)
{
	e.preventDefault();

	Swal.fire({
	    title: "Are you sure?",
	    text: "All rows will show in balancesheet!",
	    icon: "warning",
	    showCancelButton: true,
	    confirmButtonText: "Yes, show it!"
	}).then(function(result) {
	    if (result.value) {

	    	$('body').addClass('inprocess');
	    	apply_loader();
	    	$.ajax(
	    	{
	    		url: app_url()+'/settings/currency_column_row_show_all',
	    		success: function(data)
	    		{
	    			response = JSON.parse(data);
	    			if(response.status == "success")
	    			{
	    				$("#currency-column-hidden-tbody").html('');
	    				remove_loader();
	    			}
	    		}
	    	});
	    }
	});
	
});

$(document).on("change","input[name=dashboard_date_filter]",function()
{
	value = $("input[name=dashboard_date_filter]:checked").val();
	if(value == 'exact_date')
	{
		$("#exact_date_row").css("display","flex");
		$("#date_to_date_row").css("display","none");
	}
	else
	{
		$("#exact_date_row").css("display","none");
		$("#date_to_date_row").css("display","flex");
	}
});
$(document).on("change","input[name=transaction_entry_type]",function()
{
	value = $("input[name=transaction_entry_type]:checked").val();
	$("#transaction_from_account_span").text('');
	$("#transaction_to_account_span").text('');
	if(value == 'simple_transaction')
	{
		$(".simple_transaction_row").css("display","block");
		$(".exchange_transaction_row").css("display","none");
	}
	else
	{
		$(".simple_transaction_row").css("display","none");
		$(".exchange_transaction_row").css("display","block");
	}
});
function entry_voucher(url)
{
	window.open(
	  url,
	  '_blank' // <- This is what makes it open in a new window.
	);
}

$(document).on("click",".rec_hawala_notification",function(e)
{
	e.preventDefault();
	url = $(this).attr("data-url");
	$.ajax({url: url});
	window.location.href = app_url()+'/recieved_hawala';
});


$(document).on("click","#sent_hawala_btn_filter",function(e){
	e.preventDefault();
	$(".sent_hawala_all_columns, .sent_hawala_hide_columns").toggleClass("filter_class_none");
	toastr.options = { closeButton: true, progressBar: true, showMethod: 'slideDown', timeOut: 5000 };
	toastr.success('Data updated Successfully', 'Success');
});

$(document).on("click","#recieved_hawala_btn_filter",function(e){
	e.preventDefault();
	$(".recieved_hawala_all_columns, .recieved_hawala_hide_columns").toggleClass("filter_class_none");
	toastr.options = { closeButton: true, progressBar: true, showMethod: 'slideDown', timeOut: 5000 };
	toastr.success('Data updated Successfully', 'Success');
});

$(document).on("click",".sync-trigger",function(e)
{
	e.preventDefault();
	apply_loader();
	url = $(this).attr("href");
	$.ajax(
	{
		url: url,
		success: function(response)
		{
			console.log(response);
			remove_loader();
			if(response == 'SYNCHRONIZATION_SUCCESSFUL')
			{
				toastr.options = { closeButton: true, progressBar: true, showMethod: 'slideDown', timeOut: 5000 };
				toastr.success('Synchronization Successfully Completed!', 'Success');
			}
			if(response == 'UNKNOWN_ERROR')
			{
				toastr.options = { closeButton: true, progressBar: true, showMethod: 'slideDown', timeOut: 5000 };
				toastr.error('Unknow Error! Please try again later!', 'Error');
			}
			if(response == 'NO_INTERNET_ACCESS')
			{
				toastr.options = { closeButton: true, progressBar: true, showMethod: 'slideDown', timeOut: 5000 };
				toastr.error('No Internet Connection!', 'Error');
			}
			if(response == 'NO_DATA_TO_SYNC')
			{
				toastr.options = { closeButton: true, progressBar: true, showMethod: 'slideDown', timeOut: 5000 };
				toastr.error('Synchronization Not Found!', 'Error');
			}
			if(response == 'FAILED')
			{
				toastr.options = { closeButton: true, progressBar: true, showMethod: 'slideDown', timeOut: 5000 };
				toastr.error('FAILED', 'Error');
			}
		}
	});
});

function printRoznamcha()
{
	$("#roznamcha-print-table-form").css("display","none");
	window.print();
	$("#roznamcha-print-table-form").css("display","block");

}
$(document).on("chane, keyup, input","#sales-form [name=amount_toman],#sales-form [name=rate],#sales-form [name=toman_com]",function()
{
	calculate_sales_fields_amounts();
});
// SALES FORM FUNCTIONALITY
function calculate_sales_fields_amounts()
{
	amount_toman = $("#sales-form [name=amount_toman]").val();
	rate = $("#sales-form [name=rate]").val();
	toman_com = $("#sales-form [name=toman_com]").val();

	if(amount_toman <= 0 || $.trim(amount_toman).length == 0){amount_toman = 1;}
	if(rate <= 0 || $.trim(rate).length == 0){rate = 1;}
	if(toman_com <= 0 || $.trim(toman_com).length == 0){toman_com = 0;}

	amount_toman = parseFloat(amount_toman);
	rate = parseFloat(rate);
	toman_com = parseFloat(toman_com);

	amount_usd = amount_toman / rate;
	com_toman = toman_com / rate;

	com_toman = parseFloat(com_toman);
	if(com_toman <= 0){com_toman = 0;}
	total_com_by_usd = amount_usd * com_toman;

	$("#sales-form [name=amount_usd]").val(amount_usd);
	$("#sales-form [name=usd_com]").val(total_com_by_usd);

}

$(document).on("chane, keyup, input","#purchases-form [name=amount_toman],#purchases-form [name=rate],#purchases-form [name=toman_com]",function()
{
	calculate_purchase_fields_amounts();
});
// PURCHASES FORM FUNCTIONALITY
function calculate_purchase_fields_amounts()
{
	amount_toman = $("#purchases-form [name=amount_toman]").val();
	rate = $("#purchases-form [name=rate]").val();
	toman_com = $("#purchases-form [name=toman_com]").val();

	if(amount_toman <= 0 || $.trim(amount_toman).length == 0){amount_toman = 1;}
	if(rate <= 0 || $.trim(rate).length == 0){rate = 1;}
	if(toman_com <= 0 || $.trim(toman_com).length == 0){toman_com = 0;}

	amount_toman = parseFloat(amount_toman);
	rate = parseFloat(rate);
	toman_com = parseFloat(toman_com);

	amount_usd = amount_toman / rate;
	com_toman = toman_com / rate;

	com_toman = parseFloat(com_toman);
	if(com_toman <= 0){com_toman = 0;}
	total_com_by_usd = amount_usd * com_toman;

	$("#purchases-form [name=amount_usd]").val(amount_usd);
	$("#purchases-form [name=usd_com]").val(total_com_by_usd);

}

function purchasesUsdStatus(uid,customer,customer_name)
{
	// $('#purchase-customer-drpdwn option[value="'+customer+'"]').attr('selected','selected');
	$('#purchase_customer_name').val(customer_name);
	$('#purchase_customer_account').val(customer);
	$("#purchases_id").val(uid);
	$("#usd-status-modal").modal("show");
}
function salesUsdStatus(uid,customer,customer_name)
{
	$('#sale_customer_name').val(customer_name);
	$('#sale_customer_account').val(customer);
	$("#purchases_id").val(uid);
	$("#usd-status-modal").modal("show");
}

// search handling functions
function get_query_string(url,iputs_array)
{
	var query_vars = [];
	iputs_array.forEach(function(name)
	{
	    value = $('[name='+name+']').val();
	    if($.trim(value).length > 0){ query_vars.push(name+'='+value); }
	});

	if(query_vars.length > 0)
	{
		query_string = query_vars.join('&');
		url = url+'?'+query_string;
	}

	return url;
}

$(document).on('submit','#purchases-search-form',function(e)
{
	e.preventDefault();
	url = $(this).attr('action');
	url = get_query_string(url,['customer_search', 'agent_search', 'status_search','from','to']);
	window.location.href = url;
});
$(document).on('submit','#sales-search-form',function(e)
{
	e.preventDefault();
	url = $(this).attr('action');
	url = get_query_string(url,['customer_search', 'agent_search','status_search','from','to']);
	window.location.href = url;
});
$(document).on('submit','#sale-purchases-search-form',function(e)
{
	e.preventDefault();
	url = $(this).attr('action');
	url = get_query_string(url,['customer_search','from','to']);
	window.location.href = url;
});



// --------------------------------------------------------------------------------
// live search with enter

$(document).ready(function(e)
{
	var __ls_ajax;

	$(document).on('keyup','[name=_hp_live_search]',function(e)
	{
		// if enter pressed
		if(e.keyCode === 13)
		{
			// abort prev ajax
			if(__ls_ajax != null)
			{
				__ls_ajax.abort();
				console.warn('Ajax Aborted...');
			}

			// process ajax
			_run_search_procedure();
			// if($.trim($(this).val()).length > 0)
			// {
			// 	_run_search_procedure();
			// }
		}
	});

	function _get_url_parameter(name)
	{
	    name = name.replace(/[\[]/, '\\[').replace(/[\]]/, '\\]');
	    var regex = new RegExp('[\\?&]' + name + '=([^&#]*)');
	    var results = regex.exec(location.search);
	    final_result =  results === null ? '' : decodeURIComponent(results[1].replace(/\+/g, ' '));
	    if($.trim(final_result).length == 0){ final_result = false; }
	    return final_result;
	}

	function _get_query_string(search_parammeters)
	{
		if($.trim(search_parammeters).length > 0)
		{
			search_parammeters = search_parammeters.split(',');
		}
		else
		{
			search_parammeters = [];
		}

		var query_vars = [];
		search_parammeters.forEach(function(name)
		{
		    value = _get_url_parameter(name);
		    if(value != false){ query_vars.push(name+'='+value); }
		});

		if(query_vars.length > 0)
		{
			return query_vars.join('&');
		}
		else
		{
			return false;
		}
	}

	function _run_search_procedure()
	{
		search_value = $('[name=_hp_live_search]').val();
		search_params = $('[name=_hp_live_search]').attr('data-params');
		search_url = $('[name=_hp_live_search]').attr('data-action');
		search_query_string = _get_query_string(search_params);
		ajax_url = search_url+'?_search='+search_value+'&search_type=live_search';
		if(search_query_string != false)
		{
			ajax_url = ajax_url+'&'+search_query_string;
		}

		__ls_ajax = $.ajax(
		{
			url: ajax_url,
			success: function(response)
			{
				__ls_ajax = null;
				response = JSON.parse(response);
				$('#page-records-body').html(response.records);
				$('#pagination-stats').html(response.stats);
				$('#pagination-pages').html(response.pagination);
			}
		});
	}

});

function today_roznamcha(today_date)
{
	$(this).closest('form').find('[name=from]').val(today_date);
	$(this).closest('form').find('[name=to]').val(today_date);
	$(this).closest('form').submit();
}


// multiple journal entries

$(document).on("submit","#journal-debit-form",function(e)
{
	e.preventDefault();
	rowCount = $('#journal-table-entries tr').length;
	journal_type = $("[name=journal_type]:checked").val();
	journal_date = $('[name=journal_date]').val();
	transaction_type = $('[name=transaction_type]').val();
	transaction_type_name = $("[name=transaction_type] option:selected").text();
	account = $('[name=account]').val();
	account_name = $('[name=account] option:selected').text();
	description = $('textarea[name="description"]').val();
	
	// if transaction type is simple
	if(journal_type == 'simple')
	{
		currency = $('[name=currency]').val();
		currency_name = $('[name=currency] option:selected').text();
		amount = $('[name=amount]').val();

		// populate data
		html_snippet = '<tr class="journal-entry-row">';
		    html_snippet += '<td>'+rowCount+'</td>';
		    html_snippet += '<td>';
		        html_snippet += transaction_type_name;
		        html_snippet += '<input type="hidden" name="transaction_type[]" value="'+transaction_type+'">';
		        html_snippet += '<input type="hidden" name="journal_type[]" value="'+journal_type+'">';
		        html_snippet += '<input type="hidden" name="journal_date[]" value="'+journal_date+'">';
		        html_snippet += '<input type="hidden" name="rate[]" value="">';
		        html_snippet += '<input type="hidden" name="calculation_type[]" value="">';
		    html_snippet += '</td>';
		    html_snippet += '<td>';
		        html_snippet += account_name;
		        html_snippet += '<input type="hidden" name="account[]" value="'+account+'">';
		    html_snippet += '</td>';
		    html_snippet += '<td>';
		        html_snippet += currency_name;
		        html_snippet += '<input type="hidden" name="currency[]" value="'+currency+'">';
		    html_snippet += '</td>';
		    html_snippet += '<td class="total-amount-col"><span>'+amount+'</span> <input type="hidden" name="amount[]" value="'+amount+'"></td>';
		    html_snippet += '<td>';
		        html_snippet += '<input type="hidden" name="paid_currency_debit[]" value="">';
		    html_snippet += '</td>';
		    html_snippet += '<td>';
		        html_snippet += '<input type="hidden" name="paid_amount_debit[]" value="">';
		    html_snippet += '</td>';
		    html_snippet += '<td>';
		        html_snippet += '<input type="hidden" name="recieved_currency_debit[]" value="">';
		    html_snippet += '</td>';
		    html_snippet += '<td>';
		        html_snippet += '<input type="hidden" name="recieved_amount_debit[]" value="">';
		    html_snippet += '</td>';
		    html_snippet += '<td class="total-amount-col"><span>'+description+'</span> <input type="hidden" name="description[]" value="'+description+'"></td>';
		    html_snippet += '<td style="width: 40px;"><a class="btn btn-outline bg-danger border-danger text-danger-800 btn-icon journal-item-del-trigger" href="javascript:void(0);"><i class="zmdi zmdi-hc-fw"></i></a></td>';
		html_snippet += '</tr>';
	}

	// if transaction type is exchange
	if(journal_type == 'exchange')
	{
		calculation_type = $("[name=calculation_type]:checked").val();
		rate = $('[name=rate]').val();

		// if transaction type is debit
		if(transaction_type == 'debit')
		{
			paid_currency_debit = $('[name=paid_currency_debit]').val();
			paid_currency_debit_name = $('[name=paid_currency_debit] option:selected').text();
			paid_amount_debit = $('[name=paid_amount_debit]').val();
			recieved_currency_debit = $('[name=recieved_currency_debit]').val();
			recieved_currency_debit_name = $('[name=recieved_currency_debit] option:selected').text();
			recieved_amount_debit = $('[name=recieved_amount_debit]').val();

			// populate data
			html_snippet = '<tr class="journal-entry-row">';
			    html_snippet += '<td>'+rowCount+'</td>';
			    html_snippet += '<td>';
			        html_snippet += transaction_type_name;
			        html_snippet += '<input type="hidden" name="transaction_type[]" value="'+transaction_type+'">';
			        html_snippet += '<input type="hidden" name="journal_type[]" value="'+journal_type+'">';
			        html_snippet += '<input type="hidden" name="journal_date[]" value="'+journal_date+'">';
			        html_snippet += '<input type="hidden" name="rate[]" value="'+rate+'">';
			        html_snippet += '<input type="hidden" name="calculation_type[]" value="'+calculation_type+'">';
			    html_snippet += '</td>';
			    html_snippet += '<td>';
			        html_snippet += account_name;
			        html_snippet += '<input type="hidden" name="account[]" value="'+account+'">';
			    html_snippet += '</td>';
			    html_snippet += '<td>';
			        html_snippet += '<input type="hidden" name="currency[]" value="">';
			    html_snippet += '</td>';
			    html_snippet += '<td class="total-amount-col"><input type="hidden" name="amount[]" value=""></td>';
			    html_snippet += '<td>';
			        html_snippet += paid_currency_debit_name;
			        html_snippet += '<input type="hidden" name="paid_currency_debit[]" value="'+paid_currency_debit+'">';
			    html_snippet += '</td>';
			    html_snippet += '<td>';
			        html_snippet += paid_amount_debit;
			        html_snippet += '<input type="hidden" name="paid_amount_debit[]" value="'+paid_amount_debit+'">';
			    html_snippet += '</td>';
			    html_snippet += '<td>';
			        html_snippet += recieved_currency_debit_name;
			        html_snippet += '<input type="hidden" name="recieved_currency_debit[]" value="'+recieved_currency_debit+'">';
			    html_snippet += '</td>';
			    html_snippet += '<td>';
			        html_snippet += recieved_amount_debit;
			        html_snippet += '<input type="hidden" name="recieved_amount_debit[]" value="'+recieved_amount_debit+'">';
			    html_snippet += '</td>';
			    html_snippet += '<td class="total-amount-col"><span>'+description+'</span> <input type="hidden" name="description[]" value="'+description+'"></td>';
			    html_snippet += '<td style="width: 40px;"><a class="btn btn-outline bg-danger border-danger text-danger-800 btn-icon journal-item-del-trigger" href="javascript:void(0);"><i class="zmdi zmdi-hc-fw"></i></a></td>';
			html_snippet += '</tr>';
		}

		// if transaction type is credit
		if(transaction_type == 'credit')
		{
			paid_currency_credit = $('[name=paid_currency_credit]').val();
			paid_currency_credit_name = $('[name=paid_currency_credit] option:selected').text();
			paid_amount_credit = $('[name=paid_amount_credit]').val();
			recieved_currency_credit = $('[name=recieved_currency_credit]').val();
			recieved_currency_credit_name = $('[name=recieved_currency_credit] option:selected').text();
			recieved_amount_credit = $('[name=recieved_amount_credit]').val();

			// populate data
			html_snippet = '<tr class="journal-entry-row">';
			    html_snippet += '<td>'+rowCount+'</td>';
			    html_snippet += '<td>';
			        html_snippet += transaction_type_name;
			        html_snippet += '<input type="hidden" name="transaction_type[]" value="'+transaction_type+'">';
			        html_snippet += '<input type="hidden" name="journal_type[]" value="'+journal_type+'">';
			        html_snippet += '<input type="hidden" name="journal_date[]" value="'+journal_date+'">';
			        html_snippet += '<input type="hidden" name="rate[]" value="'+rate+'">';
			        html_snippet += '<input type="hidden" name="calculation_type[]" value="'+calculation_type+'">';
			    html_snippet += '</td>';
			    html_snippet += '<td>';
			        html_snippet += account_name;
			        html_snippet += '<input type="hidden" name="account[]" value="'+account+'">';
			    html_snippet += '</td>';
			    html_snippet += '<td>';
			        html_snippet += '<input type="hidden" name="currency[]" value="">';
			    html_snippet += '</td>';
			    html_snippet += '<td class="total-amount-col"><input type="hidden" name="amount[]" value=""></td>';
			    html_snippet += '<td>';
			        html_snippet += paid_currency_credit_name;
			        html_snippet += '<input type="hidden" name="paid_currency_credit[]" value="'+paid_currency_credit+'">';
			    html_snippet += '</td>';
			    html_snippet += '<td>';
			        html_snippet += paid_amount_credit;
			        html_snippet += '<input type="hidden" name="paid_amount_credit[]" value="'+paid_amount_credit+'">';
			    html_snippet += '</td>';
			    html_snippet += '<td>';
			        html_snippet += recieved_currency_credit_name;
			        html_snippet += '<input type="hidden" name="recieved_currency_credit[]" value="'+recieved_currency_credit+'">';
			    html_snippet += '</td>';
			    html_snippet += '<td>';
			        html_snippet += recieved_amount_credit;
			        html_snippet += '<input type="hidden" name="recieved_amount_credit[]" value="'+recieved_amount_credit+'">';
			    html_snippet += '</td>';
			    html_snippet += '<td class="total-amount-col"><span>'+description+'</span> <input type="hidden" name="description[]" value="'+description+'"></td>';
			    html_snippet += '<td style="width: 40px;"><a class="btn btn-outline bg-danger border-danger text-danger-800 btn-icon journal-item-del-trigger" href="javascript:void(0);"><i class="zmdi zmdi-hc-fw"></i></a></td>';
			html_snippet += '</tr>';
		}
		
	}

	$('#journal-entries-tbody').append(html_snippet);
});


// delete purchase item
$(document).on('click','.journal-item-del-trigger',function(e)
{
	e.preventDefault();
	$(this).closest('.journal-entry-row').remove();
});
// --------------------------------------------------------------------------------

// Sales status passed

$(document).on("click",".sales-tmn-status-passed",function(e)
{
	e.preventDefault();
	pointer_obj = $(this);
	pointer_obj_parent = $(this).closest('tr');
	id = pointer_obj.attr("data-uid");
	customer = pointer_obj.attr("data-customer");
	url = app_url()+'/sales/status/'+id;
	apply_loader();

	$.ajax(
	{
		url: url,
		success: function(data)
		{
			response = JSON.parse(data);
			if(response.status == 'success')
			{
				html = '<a href="javascript:void(0);" class="btn btn-icon btn-success btn-circle btn-sm" title="passed"><i class="flaticon2-check-mark"></i></a>';
				html_usd = '<a href="javascript:void(0)" data-uid="'+id+'" data-customer="'+customer+'" class="btn btn-icon btn-danger btn-circle btn-sm sales-usd-status-passed" title="pending"><i class="flaticon-cancel"></i></a>';
				pointer_obj.closest('.tmn-status-change-elm').html(html);
				pointer_obj_parent.find('.usd-status-change-elm').html(html_usd);
				pointer_obj_parent.removeClass("sales-table-tr-row-toman-pending");
				pointer_obj_parent.addClass("sales-table-tr-row-usd-pending");
				remove_loader();
				toastr.options = { closeButton: true, progressBar: true, showMethod: 'slideDown', timeOut: 5000 };
				toastr.success(response.message, 'Success');
			}
		}
	});
});


$(document).on("click",".sales-usd-status-passed",function(e)
{
	e.preventDefault();
	pointer_obj = $(this);
	pointer_obj_parent = $(this).closest('tr');
	id = pointer_obj.attr("data-uid");
	customer = pointer_obj.attr("data-customer");
	apply_loader();

	$.ajax(
	{
		url:app_url()+'/sales/usd-status',
		type: 'POST',
		data: {id:id, customer:customer},
		success:function(data)
		{
			response = JSON.parse(data);
			if(response.status == 'success')
			{
				html = '<span class="btn btn-icon btn-success btn-circle btn-sm" title="passed"><i class="flaticon2-check-mark"></i></span>';
				pointer_obj.closest('.usd-status-change-elm').html(html);
				pointer_obj_parent.removeClass("sales-table-tr-row-usd-pending");
				pointer_obj_parent.addClass("sales-table-tr-row");
				remove_loader();
				toastr.options = { closeButton: true, progressBar: true, showMethod: 'slideDown', timeOut: 5000 };
				toastr.success(response.message, 'Success');
			}

		},
		error: function(data)
		{
			remove_loader();
			toastr.options = { closeButton: true, progressBar: true, showMethod: 'slideDown', timeOut: 5000 };
			toastr.error('Something went wrong... Try Again', 'Error');
		}
	});
});

// complete all toman pending status
$(document).on("click",".toman-all-status-elm",function(e)
{
	e.preventDefault();

	if($('#sales-table-data .sales-table-tr-row-toman-pending').length > 0)
	{
		url = app_url()+'/sales/tmn-status-all';
		apply_loader();

		uids = [];
		$('#sales-table-data .sales-table-tr-row-toman-pending').each(function(e)
		{
			uid = $(this).find('.sales-tmn-status-passed').attr("data-uid");
			customer = $(this).find('.sales-tmn-status-passed').attr("data-customer");

			// push uids in array
			uids.push(uid);

			// Change toman status html
			html = '<span class="btn btn-icon btn-success btn-circle btn-sm" title="passed"><i class="flaticon2-check-mark"></i></span>';
			$(this).find('.tmn-status-change-elm').html(html);

			// change usd status html
			html_usd = '<a href="javascript:void(0)" data-uid="'+uid+'" data-customer="'+customer+'" class="btn btn-icon btn-danger btn-circle btn-sm sales-usd-status-passed" title="pending"><i class="flaticon-cancel"></i></a>';
			$(this).find('.usd-status-change-elm').html(html_usd);

			$(this).removeClass("sales-table-tr-row-toman-pending");
			$(this).addClass("sales-table-tr-row-usd-pending");
		});

		$.ajax(
		{
			url:url,
			type: 'POST',
			data: {uids:uids.join(',')},
			success:function(data)
			{
				response = JSON.parse(data);
				if(response.status == 'success')
				{
					remove_loader();
					toastr.options = { closeButton: true, progressBar: true, showMethod: 'slideDown', timeOut: 5000 };
					toastr.success(response.message, 'Success');
				}

			},
			error: function(data)
			{
				remove_loader();
				toastr.options = { closeButton: true, progressBar: true, showMethod: 'slideDown', timeOut: 5000 };
				toastr.error('Something went wrong... Try Again', 'Error');
			}
		});
	}
	else
	{
		toastr.options = { closeButton: true, progressBar: true, showMethod: 'slideDown', timeOut: 5000 };
		toastr.error('No records found to complete status', 'Error');
		return false;
	}
});


// complete all usd pending status
$(document).on("click",".usd-all-status-elm",function(e)
{
	e.preventDefault();

	if($('#sales-table-data .sales-table-tr-row-usd-pending').length > 0)
	{
		url = app_url()+'/sales/usd-status-all';
		apply_loader();

		uids = [];
		customers = [];
		$('#sales-table-data .sales-table-tr-row-usd-pending').each(function(e)
		{
			uid = $(this).find('.sales-usd-status-passed').attr("data-uid");
			customer = $(this).find('.sales-usd-status-passed').attr("data-customer");

			// push uids in array
			uids.push(uid);
			customers.push(customer);

			// Change usd status html
			html = '<span class="btn btn-icon btn-success btn-circle btn-sm" title="passed"><i class="flaticon2-check-mark"></i></span>';
			$(this).find('.usd-status-change-elm').html(html);

			$(this).removeClass("sales-table-tr-row-usd-pending");
			$(this).addClass("sales-table-tr-row");
		});

		$.ajax(
		{
			url:url,
			type: 'POST',
			data: {uids:uids.join(','),customers:customers.join(',')},
			success:function(data)
			{
				response = JSON.parse(data);
				if(response.status == 'success')
				{
					remove_loader();
					notify_success(response.message);
				}

			},
			error: function(data)
			{
				remove_loader();
				toastr.options = { closeButton: true, progressBar: true, showMethod: 'slideDown', timeOut: 5000 };
				toastr.error('Something went wrong... Try Again', 'Error');
			}
		});
	}
	else
	{
		toastr.options = { closeButton: true, progressBar: true, showMethod: 'slideDown', timeOut: 5000 };
		toastr.error('No records found to complete status', 'Error');
		return false;
	}
});

// handle sales safe equalance function
$(document).on("click",".safe-status-pending-elm",function(e)
{
	e.preventDefault();
	pointer_obj = $(this);
	pointer_obj_parent = $(this).closest('tr');
	id = pointer_obj.attr("data-uid");
	customer = pointer_obj.attr("data-customer");
	apply_loader();

	$.ajax(
	{
		url:app_url()+'/sales/safe-status',
		type: 'POST',
		data: {id:id, customer:customer},
		success:function(data)
		{
			response = JSON.parse(data);
			if(response.status == 'success')
			{
				html_snippet = '<a href="javascript:void(0);" data-uid="'+id+'" data-customer="'+customer+'" class="btn btn-icon btn-success btn-circle btn-sm safe-status-passed-elm" title="pending"><i class="flaticon2-check-mark"></i></a>'
				html = '<a href="javascript:void(0);" class="btn btn-icon btn-success btn-circle btn-sm" title="passed"><i class="flaticon2-check-mark"></i></a>';
				pointer_obj.closest('.safe-status-change-elm').html(html_snippet);
				pointer_obj_parent.find('.tmn-status-change-elm').html(html);
				pointer_obj_parent.find('.usd-status-change-elm').html(html);
				pointer_obj_parent.removeClass("sales-table-tr-row-toman-pending");
				pointer_obj_parent.removeClass("sales-table-tr-row-usd-pending");
				pointer_obj_parent.addClass("sales-table-tr-row");
				remove_loader();
				notify_success(response.message);
			}

		},
		error: function(data)
		{
			remove_loader();
			toastr.options = { closeButton: true, progressBar: true, showMethod: 'slideDown', timeOut: 5000 };
			toastr.error('Something went wrong... Try Again', 'Error');
		}
	});
});

// handle sales safe equalance function remove
$(document).on("click",".safe-status-passed-elm",function(e)
{
	e.preventDefault();
	pointer_obj = $(this);
	pointer_obj_parent = $(this).closest('tr');
	id = pointer_obj.attr("data-uid");
	customer = pointer_obj.attr("data-customer");
	apply_loader();

	$.ajax(
	{
		url:app_url()+'/sales/safe-status-pending',
		type: 'POST',
		data: {id:id, customer:customer},
		success:function(data)
		{
			response = JSON.parse(data);
			if(response.status == 'success')
			{
				html_snippet = '<a href="javascript:void(0);" data-uid="'+id+'" data-customer="'+customer+'" class="btn btn-icon btn-danger btn-circle btn-sm safe-status-pending-elm" title="pending"><i class="flaticon-cancel"></i></a>'
				html = '<a href="javascript:void(0);" class="btn btn-icon btn-danger btn-circle btn-sm sales-tmn-status-passed" data-uid="'+id+'" data-customer="'+customer+'" title="pending"><i class="flaticon-cancel"></i></a>';
				html_usd = '<a href="javascript:void(0)" class="btn btn-icon btn-warning btn-circle btn-sm" title="unknown"><i style="font-size: 17px !important; position: relative;top: 1px;" class="flaticon-questions-circular-button"></i></a>';
				pointer_obj.closest('.safe-status-change-elm').html(html_snippet);
				pointer_obj_parent.find('.tmn-status-change-elm').html(html);
				pointer_obj_parent.find('.usd-status-change-elm').html(html_usd);
				pointer_obj_parent.removeClass("sales-table-tr-row");
				pointer_obj_parent.addClass("sales-table-tr-row-toman-pending");
				remove_loader();
				toastr.options = { closeButton: true, progressBar: true, showMethod: 'slideDown', timeOut: 5000 };
				toastr.success(response.message, 'Success');
			}

		},
		error: function(data)
		{
			remove_loader();
			toastr.options = { closeButton: true, progressBar: true, showMethod: 'slideDown', timeOut: 5000 };
			toastr.error('Something went wrong... Try Again', 'Error');
		}
	});
});
// ---------------------------------------------------------------------------------------------------

// purchases status passed

$(document).on("click",".purchase-tmn-status-passed",function(e)
{
	e.preventDefault();
	pointer_obj = $(this);
	pointer_obj_parent = $(this).closest('tr');
	id = pointer_obj.attr("data-uid");
	customer = pointer_obj.attr("data-customer");
	url = app_url()+'/purchases/status/'+id;
	apply_loader();

	$.ajax(
		{
			url: url,
			success: function(data)
			{
				response = JSON.parse(data);
				if(response.status == 'success')
				{
					html = '<a href="javascript:void(0);" class="btn btn-icon btn-success btn-circle btn-sm" title="passed"><i class="flaticon2-check-mark"></i></a>';
					html_usd = '<a href="javascript:void(0)" data-uid="'+id+'" data-customer="'+customer+'" class="btn btn-icon btn-danger btn-circle btn-sm purchase-usd-status-passed" title="pending"><i class="flaticon-cancel"></i></a>';
					pointer_obj.closest('.p-tmn-status-change-elm').html(html);
					pointer_obj_parent.find('.p-usd-status-change-elm').html(html_usd);

					pointer_obj_parent.removeClass("purchase-table-tr-row-toman-pending");
					pointer_obj_parent.addClass("purchase-table-tr-row-usd-pending");
					remove_loader();
					toastr.options = { closeButton: true, progressBar: true, showMethod: 'slideDown', timeOut: 5000 };
					toastr.success(response.message, 'Success');
				}
			}
		});
});


$(document).on("click",".purchase-usd-status-passed",function(e)
{
	e.preventDefault();
	pointer_obj = $(this);
	pointer_obj_parent = $(this).closest('tr');
	id = pointer_obj.attr("data-uid");
	customer = pointer_obj.attr("data-customer");
	apply_loader();

	$.ajax(
	{
		url:app_url()+'/purchases/usd-status',
		type: 'POST',
		data: {id:id, customer:customer},
		success:function(data)
		{
			response = JSON.parse(data);
			if(response.status == 'success')
			{
				html = '<span class="btn btn-icon btn-success btn-circle btn-sm" title="passed"><i class="flaticon2-check-mark"></i></span>';
				pointer_obj.closest('.p-usd-status-change-elm').html(html);

				pointer_obj_parent.removeClass("purchase-table-tr-row-usd-pending");
				pointer_obj_parent.addClass("purchase-table-tr-row");
				remove_loader();
				toastr.options = { closeButton: true, progressBar: true, showMethod: 'slideDown', timeOut: 5000 };
				toastr.success(response.message, 'Success');
			}

		},
		error: function(data)
		{
			remove_loader();
			toastr.options = { closeButton: true, progressBar: true, showMethod: 'slideDown', timeOut: 5000 };
			toastr.error('Something went wrong... Try Again', 'Error');
		}
	});
});

// complete all toman pending status
$(document).on("click",".p-toman-all-status-elm",function(e)
{
	e.preventDefault();

	if($('#purchase-table-data .purchase-table-tr-row-toman-pending').length > 0)
	{
		url = app_url()+'/purchases/tmn-status-all';
		apply_loader();

		uids = [];
		$('#purchase-table-data .purchase-table-tr-row-toman-pending').each(function(e)
		{
			uid = $(this).find('.purchase-tmn-status-passed').attr("data-uid");
			customer = $(this).find('.purchase-tmn-status-passed').attr("data-customer");

			// push uids in array
			uids.push(uid);

			// Change toman status html
			html = '<span class="btn btn-icon btn-success btn-circle btn-sm" title="passed"><i class="flaticon2-check-mark"></i></span>';
			$(this).find('.p-tmn-status-change-elm').html(html);

			// change usd status html
			html_usd = '<a href="javascript:void(0)" data-uid="'+uid+'" data-customer="'+customer+'" class="btn btn-icon btn-danger btn-circle btn-sm purchase-usd-status-passed" title="pending"><i class="flaticon-cancel"></i></a>';
			$(this).find('.p-usd-status-change-elm').html(html_usd);

			$(this).removeClass("purchase-table-tr-row-toman-pending");
			$(this).addClass("purchase-table-tr-row-usd-pending");
		});

		$.ajax(
		{
			url:url,
			type: 'POST',
			data: {uids:uids.join(',')},
			success:function(data)
			{
				response = JSON.parse(data);
				if(response.status == 'success')
				{
					remove_loader();
					toastr.options = { closeButton: true, progressBar: true, showMethod: 'slideDown', timeOut: 5000 };
					toastr.success(response.message, 'Success');
				}

			},
			error: function(data)
			{
				remove_loader();
				toastr.options = { closeButton: true, progressBar: true, showMethod: 'slideDown', timeOut: 5000 };
				toastr.error('Something went wrong... Try Again', 'Error');
			}
		});
	}
	else
	{
		toastr.options = { closeButton: true, progressBar: true, showMethod: 'slideDown', timeOut: 5000 };
		toastr.error('No records found to complete status', 'Error');
		return false;
	}
});


// complete all usd pending status
$(document).on("click",".p-usd-all-status-elm",function(e)
{
	e.preventDefault();

	if($('#purchase-table-data .purchase-table-tr-row-usd-pending').length > 0)
	{
		url = app_url()+'/purchases/usd-status-all';
		apply_loader();

		uids = [];
		customers = [];
		$('#purchase-table-data .purchase-table-tr-row-usd-pending').each(function(e)
		{
			uid = $(this).find('.purchase-usd-status-passed').attr("data-uid");
			customer = $(this).find('.purchase-usd-status-passed').attr("data-customer");

			// push uids in array
			uids.push(uid);
			customers.push(customer);

			// Change usd status html
			html = '<span class="btn btn-icon btn-success btn-circle btn-sm" title="passed"><i class="flaticon2-check-mark"></i></span>';
			$(this).find('.p-usd-status-change-elm').html(html);

			$(this).removeClass("purchase-table-tr-row-usd-pending");
			$(this).addClass("purchase-table-tr-row");
		});

		$.ajax(
		{
			url:url,
			type: 'POST',
			data: {uids:uids.join(','),customers:customers.join(',')},
			success:function(data)
			{
				response = JSON.parse(data);
				if(response.status == 'success')
				{
					remove_loader();
					toastr.options = { closeButton: true, progressBar: true, showMethod: 'slideDown', timeOut: 5000 };
					toastr.success(response.message, 'Success');
				}

			},
			error: function(data)
			{
				remove_loader();
				toastr.options = { closeButton: true, progressBar: true, showMethod: 'slideDown', timeOut: 5000 };
				toastr.error('Something went wrong... Try Again', 'Error');
			}
		});
	}
	else
	{
		toastr.options = { closeButton: true, progressBar: true, showMethod: 'slideDown', timeOut: 5000 };
		toastr.error('No records found to complete status', 'Error');
		return false;
	}
});

// handle sales safe equalance function
$(document).on("click",".p-safe-status-pending-elm",function(e)
{
	e.preventDefault();
	pointer_obj = $(this);
	pointer_obj_parent = $(this).closest('tr');
	id = pointer_obj.attr("data-uid");
	customer = pointer_obj.attr("data-customer");
	apply_loader();

	$.ajax(
	{
		url:app_url()+'/purchases/safe-status',
		type: 'POST',
		data: {id:id, customer:customer},
		success:function(data)
		{
			response = JSON.parse(data);
			if(response.status == 'success')
			{
				html_snippet = '<a href="javascript:void(0);" data-uid="'+id+'" data-customer="'+customer+'" class="btn btn-icon btn-success btn-circle btn-sm p-safe-status-passed-elm" title="pending"><i class="flaticon2-check-mark"></i></a>'
				html = '<a href="javascript:void(0);" class="btn btn-icon btn-success btn-circle btn-sm" title="passed"><i class="flaticon2-check-mark"></i></a>';
				pointer_obj.closest('.p-safe-status-change-elm').html(html_snippet);
				pointer_obj_parent.find('.p-tmn-status-change-elm').html(html);
				pointer_obj_parent.find('.p-usd-status-change-elm').html(html);
				pointer_obj_parent.removeClass("purchase-table-tr-row-toman-pending");
				pointer_obj_parent.removeClass("purchase-table-tr-row-usd-pending");
				pointer_obj_parent.addClass("purchase-table-tr-row");
				remove_loader();
				toastr.options = { closeButton: true, progressBar: true, showMethod: 'slideDown', timeOut: 5000 };
				toastr.success(response.message, 'Success');
			}

		},
		error: function(data)
		{
			remove_loader();
			toastr.options = { closeButton: true, progressBar: true, showMethod: 'slideDown', timeOut: 5000 };
			toastr.error('Something went wrong... Try Again', 'Error');
		}
	});
});

// handle sales safe equalance function remove
$(document).on("click",".p-safe-status-passed-elm",function(e)
{
	e.preventDefault();
	pointer_obj = $(this);
	pointer_obj_parent = $(this).closest('tr');
	id = pointer_obj.attr("data-uid");
	customer = pointer_obj.attr("data-customer");
	apply_loader();

	$.ajax(
	{
		url:app_url()+'/purchases/safe-status-pending',
		type: 'POST',
		data: {id:id, customer:customer},
		success:function(data)
		{
			response = JSON.parse(data);
			if(response.status == 'success')
			{
				html_snippet = '<a href="javascript:void(0);" data-uid="'+id+'" data-customer="'+customer+'" class="btn btn-icon btn-danger btn-circle btn-sm p-safe-status-pending-elm" title="pending"><i class="flaticon-cancel"></i></a>'
				html = '<a href="javascript:void(0);" class="btn btn-icon btn-danger btn-circle btn-sm purchase-tmn-status-passed" data-uid="'+id+'" data-customer="'+customer+'" title="pending"><i class="flaticon-cancel"></i></a>';
				html_usd = '<a href="javascript:void(0)" class="btn btn-icon btn-warning btn-circle btn-sm" title="unknown"><i style="font-size: 17px !important; position: relative;top: 1px;" class="flaticon-questions-circular-button"></i></a>';
				pointer_obj.closest('.p-safe-status-change-elm').html(html_snippet);
				pointer_obj_parent.find('.p-tmn-status-change-elm').html(html);
				pointer_obj_parent.find('.p-usd-status-change-elm').html(html_usd);
				pointer_obj_parent.removeClass("purchase-table-tr-row");
				pointer_obj_parent.addClass("purchase-table-tr-row-toman-pending");
				remove_loader();
				toastr.options = { closeButton: true, progressBar: true, showMethod: 'slideDown', timeOut: 5000 };
				toastr.success(response.message, 'Success');
			}

		},
		error: function(data)
		{
			remove_loader();
			toastr.options = { closeButton: true, progressBar: true, showMethod: 'slideDown', timeOut: 5000 };
			toastr.error('Something went wrong... Try Again', 'Error');
		}
	});
});
// ==================================================================================================

// JOURNAL MULTIPLE ENTRIES
$(document).on("submit","#journal-form-multiple-entries",function(e)
{
	e.preventDefault();
	rowCount = $('#journal-multiple-entries-table tr').length;
	journal_type = $("#journal-form-multiple-entries [name=journal_type]:checked").val();
	journal_date = $('#journal-form-multiple-entries [name=journal_date]').val();
	transaction_type = $('#journal-form-multiple-entries [name=transaction_type]').val();
	transaction_type_name = $("#journal-form-multiple-entries [name=transaction_type] option:selected").text();
	account = $('#journal-form-multiple-entries [name=account]').val();
	account_name = $('#journal-form-multiple-entries [name=account] option:selected').text();
	description = $('#journal-form-multiple-entries textarea[name="description"]').val();
	
	// if transaction type is simple
	if(journal_type == 'simple')
	{
		currency = $('#journal-form-multiple-entries [name=currency]').val();
		currency_name = $('#journal-form-multiple-entries [name=currency] option:selected').text();
		amount = $('#journal-form-multiple-entries [name=amount]').val();


		// populate data
		html_snippet = '<tr class="journal-multiple-entry-row">';
		    html_snippet += '<td>';
		        html_snippet += transaction_type_name;
		        html_snippet += '<input type="hidden" class="journal-multiple-transaction-type-input" name="transaction_type[]" value="'+transaction_type+'">';
		        html_snippet += '<input type="hidden" class="journal-multiple-journal-type-input" name="journal_type[]" value="'+journal_type+'">';
		        html_snippet += '<input type="hidden" class="journal-multiple-journal-date-input" name="journal_date[]" value="'+journal_date+'">';
		        html_snippet += '<input type="hidden" class="journal-multiple-journal-description-input" name="description[]" value="'+description+'">';
		        html_snippet += '<input type="hidden" name="paid_currency_debit[]" >';
		        html_snippet += '<input type="hidden" name="paid_amount_debit[]" >';
		        html_snippet += '<input type="hidden" name="recieved_currency_debit[]" >';
		        html_snippet += '<input type="hidden" name="recieved_amount_debit[]" >';
		        html_snippet += '<input type="hidden" name="recieved_currency_credit[]" >';
		        html_snippet += '<input type="hidden" name="recieved_amount_credit[]" >';
		        html_snippet += '<input type="hidden" name="paid_currency_credit[]" >';
		        html_snippet += '<input type="hidden" name="paid_amount_credit[]" >';
		    html_snippet += '</td>';
		    html_snippet += '<td>';
		        html_snippet += account_name;
		        html_snippet += '<input type="hidden" class="journal-multiple-account-input" name="account[]" value="'+account+'">';
		    html_snippet += '</td>';
		    html_snippet += '<td>';
		        html_snippet += currency_name;
		        html_snippet += '<input type="hidden" class="journal-multiple-currency-input" name="currency[]" value="'+currency+'">';
		    html_snippet += '</td>';
		    html_snippet += '<td><span class="journal-multiple-amount-span">'+amount+'</span> <input type="hidden" class="journal-multiple-amount-input" name="amount[]" value="'+amount+'"></td>';
		    html_snippet += '<td><input type="hidden" class="journal-multiple-calcuation-type-input" name="calculation_type[]" value=""></td>';
		    html_snippet += '<td><input type="hidden" class="journal-multiple-rate-input" name="rate[]" value=""></td>';
		    html_snippet += '<td></td>';
		    html_snippet += '<td></td>';
		    html_snippet += '<td></td>';
		    html_snippet += '<td></td>';
		    html_snippet += '<td style="text-align: center;" class="table-action-td">';
		        html_snippet += '<a href="javascript:void(0)" class="btn btn-icon btn-sm btn-bg-light btn-icon-info btn-hover-info mr-2 journal-multiple-entry-convert-elm"><i class="flaticon-arrows"></i></a>';
		    html_snippet += '</td>';
		    html_snippet += '<td class="table-action-td" style="width: 85px; text-align: center;"><a class="btn btn-icon btn-sm btn-bg-light btn-icon-danger btn-hover-danger mr-2 journal-multiple-item-del-trigger" href="javascript:void(0);"><i class="flaticon-delete"></i></a><a class="btn btn-icon btn-sm btn-bg-light btn-icon-success btn-hover-success mr-2 journal-multiple-item-edit-trigger" href="javascript:void(0);"><i class="flaticon-edit"></i></a></td>';
		html_snippet += '</tr>';
	}

	// if transaction type is exchange
	if(journal_type == 'exchange')
	{
		calculation_type = $("#journal-form-multiple-entries [name=calculation_type]:checked").val();
		calculation_type_name = $("#journal-form-multiple-entries [name=calculation_type]:checked").next('label').html();
		rate = $('[name=rate]').val();

		// if transaction type is debit
		if(transaction_type == 'debit')
		{
			paid_currency_debit = $('#journal-form-multiple-entries [name=paid_currency_debit]').val();
			paid_currency_debit_name = $('#journal-form-multiple-entries [name=paid_currency_debit] option:selected').text();
			paid_amount_debit = $('#journal-form-multiple-entries [name=paid_amount_debit]').val();
			recieved_currency_debit = $('#journal-form-multiple-entries [name=recieved_currency_debit]').val();
			recieved_currency_debit_name = $('#journal-form-multiple-entries [name=recieved_currency_debit] option:selected').text();
			recieved_amount_debit = $('#journal-form-multiple-entries [name=recieved_amount_debit]').val();

			// populate data
			html_snippet = '<tr class="journal-multiple-entry-row">';
			    html_snippet += '<td>';
			        html_snippet += transaction_type_name;
			        html_snippet += '<input type="hidden" class="journal-multiple-transaction-type-input" name="transaction_type[]" value="'+transaction_type+'">';
			        html_snippet += '<input type="hidden" class="journal-multiple-journal-type-input" name="journal_type[]" value="'+journal_type+'">';
			        html_snippet += '<input type="hidden" class="journal-multiple-journal-date-input" name="journal_date[]" value="'+journal_date+'">';
			        html_snippet += '<input type="hidden" class="journal-multiple-journal-description-input" name="description[]" value="'+description+'">';
			        html_snippet += '<input type="hidden" name="recieved_currency_credit[]" >';
			        html_snippet += '<input type="hidden" name="recieved_amount_credit[]" >';
			        html_snippet += '<input type="hidden" name="paid_currency_credit[]" >';
			        html_snippet += '<input type="hidden" name="paid_amount_credit[]" >';
			    html_snippet += '</td>';
			    html_snippet += '<td>';
			        html_snippet += account_name;
			        html_snippet += '<input type="hidden" class="journal-multiple-account-input" name="account[]" value="'+account+'">';
			    html_snippet += '</td>';
			    html_snippet += '<td>';
			        html_snippet += '<input type="hidden" class="journal-multiple-currency-input" name="currency[]" value="">';
			    html_snippet += '</td>';
			    html_snippet += '<td><input type="hidden" class="journal-multiple-amount-input" name="amount[]" value=""></td>';
			    html_snippet += '<td>';
			        html_snippet += calculation_type_name;
			        html_snippet += '<input type="hidden" class="journal-multiple-calcuation-type-input" name="calculation_type[]" value="'+calculation_type+'">';
			    html_snippet += '</td>';
			    html_snippet += '<td>'+rate+'<input style="width: 40px; text-align: center;" class="journal-multiple-rate-input" type="hidden" name="rate[]" value="'+rate+'"></td>';
			    html_snippet += '<td>';
			        html_snippet += paid_currency_debit_name;
			        html_snippet += '<input type="hidden" class="journal-multiple-paid-currency-debit-input" name="paid_currency_debit[]" value="'+paid_currency_debit+'">';
			    html_snippet += '</td>';
			    html_snippet += '<td>';
			        html_snippet += paid_amount_debit;
			        html_snippet += '<input type="hidden" class="journal-multiple-paid-amount-debit-input" name="paid_amount_debit[]" value="'+paid_amount_debit+'">';
			    html_snippet += '</td>';
			    html_snippet += '<td>';
			        html_snippet += recieved_currency_debit_name;
			        html_snippet += '<input type="hidden" class="journal-multiple-recieved-currency-debit-input" name="recieved_currency_debit[]" value="'+recieved_currency_debit+'">';
			    html_snippet += '</td>';
			    html_snippet += '<td>';
			        html_snippet += recieved_amount_debit;
			        html_snippet += '<input type="hidden" class="journal-multiple-recieved-amount-debit-input" name="recieved_amount_debit[]" value="'+recieved_amount_debit+'">';
			    html_snippet += '</td>';
			    html_snippet += '<td style="text-align: center;" class="table-action-td">';
			        html_snippet += '<a href="javascript:void(0)" class="btn btn-icon btn-sm btn-bg-light btn-icon-info btn-hover-info mr-2 journal-multiple-entry-convert-elm"><i class="flaticon-arrows"></i></a>';
			    html_snippet += '</td>';
			    html_snippet += '<td class="table-action-td" style="width: 85px; text-align: center;"><a class="btn btn-icon btn-sm btn-bg-light btn-icon-danger btn-hover-danger mr-2 journal-multiple-item-del-trigger" href="javascript:void(0);"><i class="flaticon-delete"></i></a><a class="btn btn-icon btn-sm btn-bg-light btn-icon-success btn-hover-success mr-2 journal-multiple-item-edit-trigger" href="javascript:void(0);"><i class="flaticon-edit"></i></a></td>';
			html_snippet += '</tr>';
		}

		// if transaction type is credit
		if(transaction_type == 'credit')
		{
			paid_currency_credit = $('#journal-form-multiple-entries [name=paid_currency_credit]').val();
			paid_currency_credit_name = $('#journal-form-multiple-entries [name=paid_currency_credit] option:selected').text();
			paid_amount_credit = $('#journal-form-multiple-entries [name=paid_amount_credit]').val();
			recieved_currency_credit = $('#journal-form-multiple-entries [name=recieved_currency_credit]').val();
			recieved_currency_credit_name = $('#journal-form-multiple-entries [name=recieved_currency_credit] option:selected').text();
			recieved_amount_credit = $('#journal-form-multiple-entries [name=recieved_amount_credit]').val();

			// populate data
			html_snippet = '<tr class="journal-multiple-entry-row">';
			    html_snippet += '<td>';
			        html_snippet += transaction_type_name;
			        html_snippet += '<input type="hidden" class="journal-multiple-transaction-type-input" name="transaction_type[]" value="'+transaction_type+'">';
			        html_snippet += '<input type="hidden" class="journal-multiple-journal-type-input" name="journal_type[]" value="'+journal_type+'">';
			        html_snippet += '<input type="hidden" class="journal-multiple-journal-date-input" name="journal_date[]" value="'+journal_date+'">';
			        html_snippet += '<input type="hidden" class="journal-multiple-journal-description-input" name="description[]" value="'+description+'">';
			        html_snippet += '<input type="hidden" name="paid_currency_debit[]" >';
			        html_snippet += '<input type="hidden" name="paid_amount_debit[]" >';
			        html_snippet += '<input type="hidden" name="recieved_currency_debit[]" >';
			        html_snippet += '<input type="hidden" name="recieved_amount_debit[]" >';
			    html_snippet += '</td>';
			    html_snippet += '<td>';
			        html_snippet += account_name;
			        html_snippet += '<input type="hidden" class="journal-multiple-account-input" name="account[]" value="'+account+'">';
			    html_snippet += '</td>';
			    html_snippet += '<td>';
			        html_snippet += '<input type="hidden" class="journal-multiple-currency-input" name="currency[]" value="">';
			    html_snippet += '</td>';
			    html_snippet += '<td><input type="hidden" class="journal-multiple-amount-input" name="amount[]" value=""></td>';
			    html_snippet += '<td>';
			        html_snippet += calculation_type_name;
			        html_snippet += '<input type="hidden" class="journal-multiple-calcuation-type-input" name="calculation_type[]" value="'+calculation_type+'">';
			    html_snippet += '</td>';
			    html_snippet += '<td>'+rate+'<input style="width: 40px; text-align: center;" type="hidden" class="journal-multiple-rate-input" name="rate[]" value="'+rate+'"></td>';
				html_snippet += '<td>';			        
			        html_snippet += recieved_currency_credit_name;
			        html_snippet += '<input type="hidden" class="journal-multiple-recieved-currency-credit-input" name="recieved_currency_credit[]" value="'+recieved_currency_credit+'">';
			    html_snippet += '</td>';
			    html_snippet += '<td>';
			        html_snippet += recieved_amount_credit;
			        html_snippet += '<input type="hidden" class="journal-multiple-recieved-amount-credit-input" name="recieved_amount_credit[]" value="'+recieved_amount_credit+'">';
			    html_snippet += '</td>';
			    html_snippet += '<td>';
			        html_snippet += paid_currency_credit_name;
			        html_snippet += '<input type="hidden" class="journal-multiple-paid-currency-credit-input" name="paid_currency_credit[]" value="'+paid_currency_credit+'">';
			    html_snippet += '</td>';
			    html_snippet += '<td>';
			        html_snippet += paid_amount_credit;
			        html_snippet += '<input type="hidden" class="journal-multiple-paid-amount-credit-input" name="paid_amount_credit[]" value="'+paid_amount_credit+'">';
			    html_snippet += '</td>';
			    html_snippet += '<td style="text-align: center;" class="table-action-td">';
			        html_snippet += '<a href="javascript:void(0)" class="btn btn-icon btn-sm btn-bg-light btn-icon-info btn-hover-info mr-2 journal-multiple-entry-convert-elm"><i class="flaticon-arrows"></i></a>';
			    html_snippet += '</td>';
			    html_snippet += '<td class="table-action-td" style="width: 85px; text-align: center;"><a class="btn btn-icon btn-sm btn-bg-light btn-icon-danger btn-hover-danger mr-2 text-danger-800 btn-icon journal-multiple-item-del-trigger" href="javascript:void(0);"><i class="flaticon-delete"></i></a><a class="btn btn-icon btn-sm btn-bg-light btn-icon-success btn-hover-success mr-2 journal-multiple-item-edit-trigger" href="javascript:void(0);"><i class="flaticon-edit"></i></a></td>';
			html_snippet += '</tr>';
		}
		
	}

	$('#journal-multiple-entries-tbody').append(html_snippet);
});

// delete journal item
$(document).on('click','.journal-multiple-item-del-trigger',function(e)
{
	e.preventDefault();
	$(this).closest('.journal-multiple-entry-row').remove();
});

// CONVERT FUNCTIONS FOR MULTIPLE ENTRIES
$(document).on("click",".journal-multiple-entry-convert-elm",function(e)
{
	e.preventDefault();
	pointer_obj = $(this);
	pointer_obj_parent = pointer_obj.closest(".journal-multiple-entry-row");
	pointer_obj_parent.addClass("under-process-row");
	transaction_type = pointer_obj_parent.find(".journal-multiple-transaction-type-input").val();
	account = pointer_obj_parent.find(".journal-multiple-account-input").val();
	journal_type = pointer_obj_parent.find(".journal-multiple-journal-type-input").val();
	journal_date = pointer_obj_parent.find(".journal-multiple-journal-date-input").val();
	journal_description = pointer_obj_parent.find(".journal-multiple-journal-description-input").val();

	// IF JOURNAL TYPE IS SIMPLE THAN SET OPTIONS FOR EXCHANGE IN MODAL
	if(journal_type == 'simple')
	{
		currency = pointer_obj_parent.find(".journal-multiple-currency-input").val();
		amount = pointer_obj_parent.find(".journal-multiple-amount-input").val();

		// IF TRANSACTION TYPE DEBIT THAN SET OPTIONS ACCORDING TO DEBIT EXCHANGE
		if(transaction_type == 'debit')
		{
			// HIDE SIMPLE ROW IN MODAL
			$(".simple_type_row_convert").css("display","none");
			$(".exchange_type_row_convert").css("display","block");

			// HIDE CREDIT ROW IN MODAL
			$(".row_debit_exchange_convert").css("display","block");
			$(".row_credit_exchange_convert").css("display","none");

			// SET VALUES SELECTED
			$("#journal-modal-form input[name=journal_type_convert][value=exchange]").prop('checked', true);
			$("#journal-modal-form [name=journal_date_convert]").val(journal_date);
			$('#journal-modal-form select[name=transaction_type_convert]').val(transaction_type).trigger('change.select2');
			$('#journal-modal-form select[name=account_convert]').val(account).trigger('change.select2');
			$('#journal-modal-form select[name=paid_currency_debit_convert]').val(currency).trigger('change.select2');
			$("#journal-modal-form [name=paid_amount_debit_convert]").val(amount);
			$("#description_convert_journal").val(journal_description);
			
		}

		// IF TRANSACTION TYPE CREDIT THAN SET OPTIONS ACCORDING TO DEBIT EXCHANGE
		if(transaction_type == 'credit')
		{
			// HIDE SIMPLE ROW IN MODAL
			$(".simple_type_row_convert").css("display","none");
			$(".exchange_type_row_convert").css("display","block");

			// HIDE DEBIT ROW IN MODAL
			$(".row_debit_exchange_convert").css("display","none");
			$(".row_credit_exchange_convert").css("display","block");

			// SET VALUES SELECTED
			$("#journal-modal-form input[name=journal_type_convert][value=exchange]").prop('checked', true);
			$("#journal-modal-form [name=journal_date_convert]").val(journal_date);
			$('#journal-modal-form select[name=transaction_type_convert]').val(transaction_type).trigger('change.select2');
			$('#journal-modal-form select[name=account_convert]').val(account).trigger('change.select2');
			$('#journal-modal-form select[name=recieved_currency_credit_convert]').val(currency).trigger('change.select2');
			$("#journal-modal-form [name=recieved_amount_credit_convert]").val(amount);
			$("#description_convert_journal").val(journal_description);
			
		}
	}

	// IF JOURNAL TYPE IS EXCHANGE THAN SET OPTIONS FOR SIMPLE IN MODAL
	if(journal_type == 'exchange')
	{
		// HIDE EXCHANGE ROW AND SHOW SIMPLE
		$(".exchange_type_row_convert").css("display","none");
		$(".simple_type_row_convert").css("display","block");

		if(transaction_type == 'credit')
		{
			currency = pointer_obj_parent.find(".journal-multiple-recieved-currency-credit-input").val();
			amount = pointer_obj_parent.find(".journal-multiple-recieved-amount-credit-input").val();
		}

		if(transaction_type == 'debit')
		{
			currency = pointer_obj_parent.find(".journal-multiple-paid-currency-debit-input").val();
			amount = pointer_obj_parent.find(".journal-multiple-paid-amount-debit-input").val();
		}
		$("#journal-modal-form input[name=journal_type_convert][value=simple]").prop('checked', true);
		$("#journal-modal-form [name=journal_date_convert]").val(journal_date);
		$('#journal-modal-form select[name=transaction_type_convert]').val(transaction_type).trigger('change.select2');
		$('#journal-modal-form select[name=account_convert]').val(account).trigger('change.select2');
		$('#journal-modal-form select[name=currency_convert]').val(currency).trigger('change.select2');
		$('#journal-modal-form [name=amount_convert]').val(amount);
		$("#description_convert_journal").val(journal_description);
	}

	$("#convertModal").modal("show");
});

$('#convertModal').on('hidden.bs.modal', function () {
$("#journal-multiple-entries-tbody").find(".under-process-row").removeClass("under-process-row");

$('#journal-modal-form').trigger("reset");
$(".exchange_type_row_convert").css("display","none");
$("#exchange_customer_balane_row").css("display","none");
$(".simple_type_row_convert").css("display","block");
$("#journal-modal-form select[name=transaction_type_convert]").val('debit').trigger('change.select2');
$("#journal-modal-form select[name=account_convert]").val('').trigger('change.select2');
$("#journal-modal-form select[name=currency_convert]").val('').trigger('change.select2');

$("#journal-modal-form select[name=paid_currency_debit_convert]").val('').trigger('change.select2');
$("#journal-modal-form select[name=recieved_currency_debit_convert]").val('').trigger('change.select2');

$("#journal-modal-form select[name=recieved_currency_credit_convert]").val('').trigger('change.select2');
$("#journal-modal-form select[name=paid_currency_credit_convert]").val('').trigger('change.select2');
});

// EDIT FUNCTIONS FOR MULTIPLE ENTRIES
$(document).on("click",".journal-multiple-item-edit-trigger",function(e)
{
	e.preventDefault();
	pointer_obj = $(this);
	pointer_obj_parent = pointer_obj.closest(".journal-multiple-entry-row");
	pointer_obj_parent.addClass("under-process-row");
	transaction_type = pointer_obj_parent.find(".journal-multiple-transaction-type-input").val();
	account = pointer_obj_parent.find(".journal-multiple-account-input").val();
	journal_type = pointer_obj_parent.find(".journal-multiple-journal-type-input").val();
	journal_date = pointer_obj_parent.find(".journal-multiple-journal-date-input").val();
	journal_description = pointer_obj_parent.find(".journal-multiple-journal-description-input").val();

	// IF JOURNAL TYPE IS SIMPLE THAN SET OPTIONS FOR EXCHANGE IN MODAL
	if(journal_type == 'simple')
	{
		currency = pointer_obj_parent.find(".journal-multiple-currency-input").val();
		amount = pointer_obj_parent.find(".journal-multiple-amount-input").val();

		// HIDE SIMPLE ROW IN MODAL
		$(".simple_type_row_convert").css("display","block");
		$(".exchange_type_row_convert").css("display","none");

		// HIDE CREDIT ROW IN MODAL
		$(".row_debit_exchange_convert").css("display","none");
		$(".row_credit_exchange_convert").css("display","none");

		// SET VALUES SELECTED
		$("#journal-modal-form input[name=journal_type_convert][value=simple]").prop('checked', true);
		$("#journal-modal-form [name=journal_date_convert]").val(journal_date);
		$('#journal-modal-form select[name=transaction_type_convert]').val(transaction_type).trigger('change.select2');
		$('#journal-modal-form select[name=account_convert]').val(account).trigger('change.select2');
		$('#journal-modal-form select[name=currency_convert]').val(currency).trigger('change.select2');
		$("#journal-modal-form [name=amount_convert]").val(amount);
		$("#description_convert_journal").val(journal_description);
	}

	// IF JOURNAL TYPE IS EXCHANGE THAN SET OPTIONS FOR SIMPLE IN MODAL
	if(journal_type == 'exchange')
	{
		calculation_type = pointer_obj_parent.find(".journal-multiple-calcuation-type-input").val();
		rate = pointer_obj_parent.find(".journal-multiple-rate-input").val();

		// HIDE EXCHANGE ROW AND SHOW SIMPLE
		$(".exchange_type_row_convert").css("display","block");
		$(".simple_type_row_convert").css("display","none");

		$('#journal-modal-form select[name=account_convert]').val(account).trigger('change.select2');
		$("#journal-modal-form input[name=journal_type_convert][value=exchange]").prop('checked', true);
		$("#journal-modal-form [name=journal_date_convert]").val(journal_date);
		$('#journal-modal-form select[name=transaction_type_convert]').val(transaction_type).trigger('change.select2');
		$("#description_convert_journal").val(journal_description);

		if(transaction_type == 'credit')
		{
			recieved_currency_credit = pointer_obj_parent.find(".journal-multiple-recieved-currency-credit-input").val();
			recieved_amount_credit = pointer_obj_parent.find(".journal-multiple-recieved-amount-credit-input").val();

			paid_currency_credit = pointer_obj_parent.find(".journal-multiple-paid-currency-credit-input").val();
			paid_amount_credit = pointer_obj_parent.find(".journal-multiple-paid-amount-credit-input").val();

			$(".row_debit_exchange_convert").css("display","none");
			$(".row_credit_exchange_convert").css("display","block");
			$("#journal-modal-form input[name=calculation_type_convert][value='"+calculation_type+"']").prop('checked', true);
			$("#journal-modal-form [name=rate_convert]").val(rate);
			$('#journal-modal-form select[name=recieved_currency_credit_convert]').val(recieved_currency_credit).trigger('change.select2');
			$("#journal-modal-form [name=recieved_amount_credit_convert]").val(recieved_amount_credit);
			$('#journal-modal-form select[name=paid_currency_credit_convert]').val(paid_currency_credit).trigger('change.select2');
			$("#journal-modal-form [name=paid_amount_credit_convert]").val(paid_amount_credit);
		}

		if(transaction_type == 'debit')
		{
			paid_currency_debit = pointer_obj_parent.find(".journal-multiple-paid-currency-debit-input").val();
			paid_amount_debit = pointer_obj_parent.find(".journal-multiple-paid-amount-debit-input").val();

			recieved_currency_debit = pointer_obj_parent.find(".journal-multiple-recieved-currency-debit-input").val();
			recieved_amount_debit = pointer_obj_parent.find(".journal-multiple-recieved-amount-debit-input").val();

			$(".row_debit_exchange_convert").css("display","block");
			$(".row_credit_exchange_convert").css("display","none");
			$("#journal-modal-form input[name=calculation_type_convert][value='"+calculation_type+"']").prop('checked', true);
			$("#journal-modal-form [name=rate_convert]").val(rate);
			$('#journal-modal-form select[name=paid_currency_debit_convert]').val(paid_currency_debit).trigger('change.select2');
			$("#journal-modal-form [name=paid_amount_debit_convert]").val(paid_amount_debit);

			$('#journal-modal-form select[name=recieved_currency_debit_convert]').val(recieved_currency_debit).trigger('change.select2');
			$("#journal-modal-form [name=recieved_amount_debit_convert]").val(recieved_amount_debit);
		}
	}

	$("#convertModal").modal("show");
});

// =============================================
// JOURNAL EXCHANGE MODAL FUNCTIONS
$(document).on("change","input[name=journal_type_convert]",function()
{	
	value = $(this).val();
	if(value == 'exchange')
	{
		$(".simple_type_row_convert").css("display","none");
		$(".exchange_type_row_convert").css("display","block");
		transaction_type_row_convert();
	}
	else
	{
		$(".exchange_type_row_convert").css("display","none");
		$(".simple_type_row_convert").css("display","block");
		transaction_type_row_convert();
	}
});

$(document).on("change","input[name=calculation_type_convert]",function()
{
	calculate_journal_amount_convert();
});
$(document).on("keyup","#journal_rate_convert,#paid_amount_debit_convert,#recieved_amount_credit_convert",function()
{
	calculate_journal_amount_convert();
});

$(document).on("change","select[name=transaction_type_convert]",function()
{
	transaction_type_row_convert();
});

function transaction_type_row_convert()
{
	value = $("select[name=transaction_type_convert] option:selected").val();
	if(value == 'debit')
	{
		recieved_currency = $("#journal-modal-form [name=recieved_currency_credit_convert]").val();
		recieved_amount = $("#journal-modal-form [name=recieved_amount_credit_convert]").val();
		paid_currency = $("#journal-modal-form [name=paid_currency_credit_convert]").val();
		paid_amount = $("#journal-modal-form [name=paid_amount_credit_convert]").val();

		$("#journal-modal-form select[name=paid_currency_debit_convert]").val(recieved_currency).trigger('change.select2');
		$("#journal-modal-form [name=paid_amount_debit_convert]").val(recieved_amount);
		$("#journal-modal-form select[name=recieved_currency_debit_convert]").val(paid_currency).trigger('change.select2');
		$("#journal-modal-form [name=recieved_amount_debit_convert]").val(paid_amount);

		$(".row_debit_exchange_convert").css("display","block");
		$(".row_credit_exchange_convert").css("display","none");
	}
	else
	{
		paid_currency = $("#journal-modal-form [name=paid_currency_debit_convert]").val();
		paid_amount = $("#journal-modal-form [name=paid_amount_debit_convert]").val();
		recieved_currency = $("#journal-modal-form [name=recieved_currency_debit_convert]").val();
		recieved_amount = $("#journal-modal-form [name=recieved_amount_debit_convert]").val();

		$("#journal-modal-form select[name=recieved_currency_credit_convert]").val(paid_currency).trigger('change.select2');
		$("#journal-modal-form [name=recieved_amount_credit_convert]").val(paid_amount);
		$("#journal-modal-form select[name=paid_currency_credit_convert]").val(recieved_currency).trigger('change.select2');
		$("#journal-modal-form [name=paid_amount_credit_convert]").val(recieved_amount);

		$(".row_debit_exchange_convert").css("display","none");
		$(".row_credit_exchange_convert").css("display","block");
	}
}
function calculate_journal_amount_convert()
{
	type = $('select[name=transaction_type_convert]').val();
	formula = $("input[name=calculation_type_convert]:checked").val();
	rate = $("#journal_rate_convert").val();
	total = 0;
	if(type == 'debit')
	{
		amount = $("#paid_amount_debit_convert").val();
		if(formula == 'divide')
		{
			total = amount / rate;
		}
		else
		{
			total = amount * rate;
		}
		$("#recieved_amount_debit_convert").val(total);
	}
	if(type == 'credit')
	{
		amount = $("#recieved_amount_credit_convert").val();
		if(formula == 'divide')
		{
			total = amount / rate;
		}
		else
		{
			total = amount * rate;
		}
		$("#paid_amount_credit_convert").val(total);
	}
}

$(document).on("change","#journal_paid_currency_convert,#journal_recieved_currency_convert", function(e)
{
	type = $("input[name=journal_type_convert]:checked").val();
	if(type == 'exchange')
	{
		paid_currency = $("#journal_paid_currency_convert").val();
		rec_currency = $("#journal_recieved_currency_convert").val();
		if(paid_currency != '' || rec_currency != '')
		{
			if(paid_currency == rec_currency)
			{
				Swal.fire({
				    title: "Error",
				    text: "Paid & Recieved Currencies should not same",
				    icon: "warning",
				    showCancelButton: true
				});
				$(this).val('').trigger('change.select2');
			}
		}
	}
});
// JOURNAL EXCHANGE MODAL FUNCTIONS

$(document).on("submit","#journal-modal-form",function(e)
{
	e.preventDefault();
	journal_type_convert = $("#journal-modal-form [name=journal_type_convert]:checked").val();
	journal_date = $('#journal-modal-form [name=journal_date_convert]').val();
	transaction_type = $('#journal-modal-form [name=transaction_type_convert]').val();
	transaction_type_name = $("#journal-modal-form [name=transaction_type_convert] option:selected").text();
	account = $('#journal-modal-form [name=account_convert]').val();
	account_name = $('#journal-modal-form [name=account_convert] option:selected').text();
	description = $('#journal-modal-form textarea[name="description_convert"]').val();
	// if transaction type is simple
	if(journal_type_convert == 'simple')
	{
		currency = $('#journal-modal-form [name=currency_convert]').val();
		currency_name = $('#journal-modal-form [name=currency_convert] option:selected').text();
		amount = $('#journal-modal-form [name=amount_convert]').val();


		// populate data
		html_snippet_convert = '<tr class="journal-multiple-entry-row">';
	    html_snippet_convert += '<td>';
	        html_snippet_convert += transaction_type_name;
	        html_snippet_convert += '<input type="hidden" class="journal-multiple-transaction-type-input" name="transaction_type[]" value="'+transaction_type+'">';
	        html_snippet_convert += '<input type="hidden" class="journal-multiple-journal-type-input" name="journal_type[]" value="'+journal_type_convert+'">';
	        html_snippet_convert += '<input type="hidden" class="journal-multiple-journal-date-input" name="journal_date[]" value="'+journal_date+'">';
	        html_snippet_convert += '<input type="hidden" class="journal-multiple-journal-description-input" name="description[]" value="'+description+'">';
	        html_snippet_convert += '<input type="hidden" name="paid_currency_debit[]" >';
	        html_snippet_convert += '<input type="hidden" name="paid_amount_debit[]" >';
	        html_snippet_convert += '<input type="hidden" name="recieved_currency_debit[]" >';
	        html_snippet_convert += '<input type="hidden" name="recieved_amount_debit[]" >';
	        html_snippet_convert += '<input type="hidden" name="recieved_currency_credit[]" >';
	        html_snippet_convert += '<input type="hidden" name="recieved_amount_credit[]" >';
	        html_snippet_convert += '<input type="hidden" name="paid_currency_credit[]" >';
	        html_snippet_convert += '<input type="hidden" name="paid_amount_credit[]" >';
	    html_snippet_convert += '</td>';
	    html_snippet_convert += '<td>';
	        html_snippet_convert += account_name;
	        html_snippet_convert += '<input type="hidden" class="journal-multiple-account-input" name="account[]" value="'+account+'">';
	    html_snippet_convert += '</td>';
	    html_snippet_convert += '<td>';
	        html_snippet_convert += currency_name;
	        html_snippet_convert += '<input type="hidden" class="journal-multiple-currency-input" name="currency[]" value="'+currency+'">';
	    html_snippet_convert += '</td>';
	    html_snippet_convert += '<td><span class="journal-multiple-amount-span">'+amount+'</span> <input type="hidden" class="journal-multiple-amount-input" name="amount[]" value="'+amount+'"></td>';
	    html_snippet_convert += '<td><input type="hidden" class="journal-multiple-calcuation-type-input" name="calculation_type[]" value=""></td>';
	    html_snippet_convert += '<td><input type="hidden" class="journal-multiple-rate-input" name="rate[]" value=""></td>';
	    html_snippet_convert += '<td></td>';
	    html_snippet_convert += '<td></td>';
	    html_snippet_convert += '<td></td>';
	    html_snippet_convert += '<td></td>';
	    html_snippet_convert += '<td style="text-align: center;" class="table-action-td">';
	        html_snippet_convert += '<a href="javascript:void(0)" class="btn btn-icon btn-sm btn-bg-light btn-icon-info btn-hover-info mr-2 journal-multiple-entry-convert-elm"><i class="flaticon-arrows"></i></a>';
	    html_snippet_convert += '</td>';
	    html_snippet_convert += '<td class="table-action-td" style="width: 85px; text-align: center;"><a class="btn btn-icon btn-sm btn-bg-light btn-icon-danger btn-hover-danger mr-2 journal-multiple-item-del-trigger" href="javascript:void(0);"><i class="flaticon-delete"></i></a><a class="btn btn-icon btn-sm btn-bg-light btn-icon-success btn-hover-success mr-2 journal-multiple-item-edit-trigger" href="javascript:void(0);"><i class="flaticon-edit"></i></a></td>';
	    html_snippet_convert += '</tr>';
	}

	// if transaction type is exchange
	if(journal_type_convert == 'exchange')
	{
		calculation_type = $("#journal-modal-form [name=calculation_type_convert]:checked").val();
		calculation_type_name = $("#journal-modal-form [name=calculation_type_convert]:checked").attr("data-name");
		rate = $('[name=rate_convert]').val();

		// if transaction type is debit
		if(transaction_type == 'debit')
		{
			paid_currency_debit = $('#journal-modal-form [name=paid_currency_debit_convert]').val();
			paid_currency_debit_name = $('#journal-modal-form [name=paid_currency_debit_convert] option:selected').text();
			paid_amount_debit = $('#journal-modal-form [name=paid_amount_debit_convert]').val();
			recieved_currency_debit = $('#journal-modal-form [name=recieved_currency_debit_convert]').val();
			recieved_currency_debit_name = $('#journal-modal-form [name=recieved_currency_debit_convert] option:selected').text();
			recieved_amount_debit = $('#journal-modal-form [name=recieved_amount_debit_convert]').val();

			// populate data
			html_snippet_convert = '<tr class="journal-multiple-entry-row text-center">';
		    html_snippet_convert += '<td>';
		        html_snippet_convert += transaction_type_name;
		        html_snippet_convert += '<input type="hidden" class="journal-multiple-transaction-type-input" name="transaction_type[]" value="'+transaction_type+'">';
		        html_snippet_convert += '<input type="hidden" class="journal-multiple-journal-type-input" name="journal_type[]" value="'+journal_type_convert+'">';
		        html_snippet_convert += '<input type="hidden" class="journal-multiple-journal-date-input" name="journal_date[]" value="'+journal_date+'">';
		        html_snippet_convert += '<input type="hidden" class="journal-multiple-journal-description-input" name="description[]" value="'+description+'">';
		        html_snippet_convert += '<input type="hidden" name="recieved_currency_credit[]" >';
		        html_snippet_convert += '<input type="hidden" name="recieved_amount_credit[]" >';
		        html_snippet_convert += '<input type="hidden" name="paid_currency_credit[]" >';
		        html_snippet_convert += '<input type="hidden" name="paid_amount_credit[]" >';
		    html_snippet_convert += '</td>';
		    html_snippet_convert += '<td>';
		        html_snippet_convert += account_name;
		        html_snippet_convert += '<input type="hidden" class="journal-multiple-account-input" name="account[]" value="'+account+'">';
		    html_snippet_convert += '</td>';
		    html_snippet_convert += '<td>';
		        html_snippet_convert += '<input type="hidden" class="journal-multiple-currency-input" name="currency[]" value="">';
		    html_snippet_convert += '</td>';
		    html_snippet_convert += '<td><input type="hidden" class="journal-multiple-amount-input" name="amount[]" value=""></td>';
		    html_snippet_convert += '<td>';
		        html_snippet_convert += calculation_type_name;
		        html_snippet_convert += '<input type="hidden" class="journal-multiple-calcuation-type-input" name="calculation_type[]" value="'+calculation_type+'">';
		    html_snippet_convert += '</td>';
		    html_snippet_convert += '<td>'+rate+'<input style="width: 40px; text-align: center;" class="journal-multiple-rate-input" type="hidden" name="rate[]" value="'+rate+'"></td>';
		    html_snippet_convert += '<td>';
		        html_snippet_convert += paid_currency_debit_name;
		        html_snippet_convert += '<input type="hidden" class="journal-multiple-paid-currency-debit-input" name="paid_currency_debit[]" value="'+paid_currency_debit+'">';
		    html_snippet_convert += '</td>';
		    html_snippet_convert += '<td>';
		        html_snippet_convert += paid_amount_debit;
		        html_snippet_convert += '<input type="hidden" class="journal-multiple-paid-amount-debit-input" name="paid_amount_debit[]" value="'+paid_amount_debit+'">';
		    html_snippet_convert += '</td>';
		    html_snippet_convert += '<td>';
		        html_snippet_convert += recieved_currency_debit_name;
		        html_snippet_convert += '<input type="hidden" class="journal-multiple-recieved-currency-debit-input" name="recieved_currency_debit[]" value="'+recieved_currency_debit+'">';
		    html_snippet_convert += '</td>';
		    html_snippet_convert += '<td>';
		        html_snippet_convert += recieved_amount_debit;
		        html_snippet_convert += '<input type="hidden" class="journal-multiple-recieved-amount-debit-input" name="recieved_amount_debit[]" value="'+recieved_amount_debit+'">';
		    html_snippet_convert += '</td>';
		    html_snippet_convert += '<td style="text-align: center;" class="table-action-td">';
		        html_snippet_convert += '<a href="javascript:void(0)" class="btn btn-icon btn-sm btn-bg-light btn-icon-info btn-hover-info mr-2 journal-multiple-entry-convert-elm"><i class="flaticon-arrows"></i></a>';
		    html_snippet_convert += '</td>';
		    html_snippet_convert += '<td class="table-action-td" style="width: 85px; text-align: center;"><a class="btn btn-icon btn-sm btn-bg-light btn-icon-danger btn-hover-danger mr-2 journal-multiple-item-del-trigger" href="javascript:void(0);"><i class="flaticon-delete"></i></a><a class="btn btn-icon btn-sm btn-bg-light btn-icon-success btn-hover-success mr-2 journal-multiple-item-edit-trigger" href="javascript:void(0);"><i class="flaticon-edit"></i></a></td>';
		    html_snippet_convert += '</tr>';
		}

		// if transaction type is credit
		if(transaction_type == 'credit')
		{
			paid_currency_credit = $('#journal-modal-form [name=paid_currency_credit_convert]').val();
			paid_currency_credit_name = $('#journal-modal-form [name=paid_currency_credit_convert] option:selected').text();
			paid_amount_credit = $('#journal-modal-form [name=paid_amount_credit_convert]').val();
			recieved_currency_credit = $('#journal-modal-form [name=recieved_currency_credit_convert]').val();
			recieved_currency_credit_name = $('#journal-modal-form [name=recieved_currency_credit_convert] option:selected').text();
			recieved_amount_credit = $('#journal-modal-form [name=recieved_amount_credit_convert]').val();

			// populate data
			html_snippet_convert = '<tr class="journal-multiple-entry-row">';
		    html_snippet_convert += '<td>';
		        html_snippet_convert += transaction_type_name;
		        html_snippet_convert += '<input type="hidden" class="journal-multiple-transaction-type-input" name="transaction_type[]" value="'+transaction_type+'">';
		        html_snippet_convert += '<input type="hidden" class="journal-multiple-journal-type-input" name="journal_type[]" value="'+journal_type_convert+'">';
		        html_snippet_convert += '<input type="hidden" class="journal-multiple-journal-date-input" name="journal_date[]" value="'+journal_date+'">';
		        html_snippet_convert += '<input type="hidden" class="journal-multiple-journal-description-input" name="description[]" value="'+description+'">';
		        html_snippet_convert += '<input type="hidden" name="paid_currency_debit[]" >';
		        html_snippet_convert += '<input type="hidden" name="paid_amount_debit[]" >';
		        html_snippet_convert += '<input type="hidden" name="recieved_currency_debit[]" >';
		        html_snippet_convert += '<input type="hidden" name="recieved_amount_debit[]" >';
		    html_snippet_convert += '</td>';
		    html_snippet_convert += '<td>';
		        html_snippet_convert += account_name;
		        html_snippet_convert += '<input type="hidden" class="journal-multiple-account-input" name="account[]" value="'+account+'">';
		    html_snippet_convert += '</td>';
		    html_snippet_convert += '<td>';
		        html_snippet_convert += '<input type="hidden" class="journal-multiple-currency-input" name="currency[]" value="">';
		    html_snippet_convert += '</td>';
		    html_snippet_convert += '<td><input type="hidden" class="journal-multiple-amount-input" name="amount[]" value=""></td>';
		    html_snippet_convert += '<td>';
		        html_snippet_convert += calculation_type_name;
		        html_snippet_convert += '<input type="hidden" class="journal-multiple-calcuation-type-input" name="calculation_type[]" value="'+calculation_type+'">';
		    html_snippet_convert += '</td>';
		    html_snippet_convert += '<td>'+rate+'<input style="width: 40px; text-align: center;" type="hidden" class="journal-multiple-rate-input" name="rate[]" value="'+rate+'"></td>';
			html_snippet_convert += '<td>';			        
		        html_snippet_convert += recieved_currency_credit_name;
		        html_snippet_convert += '<input type="hidden" class="journal-multiple-recieved-currency-credit-input" name="recieved_currency_credit[]" value="'+recieved_currency_credit+'">';
		    html_snippet_convert += '</td>';
		    html_snippet_convert += '<td>';
		        html_snippet_convert += recieved_amount_credit;
		        html_snippet_convert += '<input type="hidden" class="journal-multiple-recieved-amount-credit-input" name="recieved_amount_credit[]" value="'+recieved_amount_credit+'">';
		    html_snippet_convert += '</td>';
		    html_snippet_convert += '<td>';
		        html_snippet_convert += paid_currency_credit_name;
		        html_snippet_convert += '<input type="hidden" class="journal-multiple-paid-currency-credit-input" name="paid_currency_credit[]" value="'+paid_currency_credit+'">';
		    html_snippet_convert += '</td>';
		    html_snippet_convert += '<td>';
		        html_snippet_convert += paid_amount_credit;
		        html_snippet_convert += '<input type="hidden" class="journal-multiple-paid-amount-credit-input" name="paid_amount_credit[]" value="'+paid_amount_credit+'">';
		    html_snippet_convert += '</td>';
		    html_snippet_convert += '<td style="text-align: center;" class="table-action-td">';
		        html_snippet_convert += '<a href="javascript:void(0)" class="btn btn-icon btn-sm btn-bg-light btn-icon-info btn-hover-info mr-2 journal-multiple-entry-convert-elm"><i class="flaticon-arrows"></i></a>';
		    html_snippet_convert += '</td>';
		    html_snippet_convert += '<td class="table-action-td" style="width: 85px; text-align: center;"><a class="btn btn-icon btn-sm btn-bg-light btn-icon-danger btn-hover-danger mr-2 journal-multiple-item-del-trigger" href="javascript:void(0);"><i class="flaticon-delete"></i></a><a class="btn btn-icon btn-sm btn-bg-light btn-icon-success btn-hover-success mr-2 journal-multiple-item-edit-trigger" href="javascript:void(0);"><i class="flaticon-edit"></i></a></td>';
		    html_snippet_convert += '</tr>';
		}
		
	}
	$("#journal-multiple-entries-tbody").find(".under-process-row").replaceWith(html_snippet_convert);
	$("#convertModal").modal("hide");
});
function round_decimels_no_format(amount)
{
	return parseFloat(amount).toFixed(1);
}
function round_decimels(amount)
{
	const formatter = new Intl.NumberFormat('en-US', { minimumFractionDigits: 0, maximumFractionDigits: 0, });
	return formatter.format(amount);
}
function round_decimels_2(amount)
{
	const formatter = new Intl.NumberFormat('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2, });
	return formatter.format(amount);
}

function refine_number(amount)
{
	if($.trim(amount).length == 0){ amount = 0; }
	return parseFloat(amount);
}

$(document).on("click","input[name=sent_amount_checkbox]",function()
{
	sent_old = $("#sent-total-input").val();
	rec_total = $("#rec-total-input").val();
	if($(this).is(':checked'))
	{
		amount = $(this).attr("data-val");
		total_amount = refine_number(sent_old) + refine_number(amount);
	}
	else
	{
		amount = $(this).attr("data-val");
		total_amount = refine_number(sent_old) - refine_number(amount);
	}
	balance = total_amount - refine_number(rec_total);
	$("#sent-total-input").val(total_amount);
	$("#sent-total-span").text(round_decimels(total_amount));
	$("#balance-total-span").text(round_decimels(balance));
});

$(document).on("click","input[name=rec_amount_checkbox]",function()
{
	rec_old = $("#rec-total-input").val();
	sent_total = $("#sent-total-input").val();
	if($(this).is(':checked'))
	{
		amount = $(this).attr("data-val");
		total_amount = refine_number(rec_old) + refine_number(amount);
	}
	else
	{
		amount = $(this).attr("data-val");
		total_amount = refine_number(rec_old) - refine_number(amount);
	}

	balance = refine_number(sent_total) - total_amount;

	$("#rec-total-input").val(total_amount);
	$("#rec-total-span").text(round_decimels(total_amount));
	$("#balance-total-span").text(round_decimels(balance));
});

$(document).on("click","input[name=statement_credit_checkbox]",function()
{ 
	credit_old = $("#statement-credit-total-input").val();
	debit_total = $("#statement-debit-input").val();
	if($(this).is(':checked'))
	{
		amount = $(this).attr("data-val");
		total_amount = refine_number(credit_old) + refine_number(amount);
	}
	else
	{
		amount = $(this).attr("data-val");
		total_amount = refine_number(credit_old) - refine_number(amount);
	}
	balance = total_amount - refine_number(debit_total);
	$("#statement-credit-total-input").val(total_amount);
	$("#statement-credit-total-span").text(round_decimels(total_amount));
	$("#statement-balance-total-span").text(round_decimels(balance));
});

$(document).on("click","input[name=statement_debit_checkbox]",function()
{ 
	debit_old = $("#statement-debit-input").val();
	credit_total = $("#statement-credit-total-input").val();
	if($(this).is(':checked'))
	{
		amount = $(this).attr("data-val");
		total_amount = refine_number(debit_old) + refine_number(amount);
	}
	else
	{
		amount = $(this).attr("data-val");
		total_amount = refine_number(debit_old) - refine_number(amount);
	}

	balance = refine_number(credit_total) - total_amount;

	$("#statement-debit-input").val(total_amount);
	$("#statement-debit-span").text(round_decimels(total_amount));
	$("#statement-balance-total-span").text(round_decimels(balance));
});

$(document).on("click","input[name=roz_credit_checkbox]",function()
{ 
	credit_old = $("#roz-credit-total-input").val();
	debit_total = $("#roz-debit-input").val();
	if($(this).is(':checked'))
	{
		amount = $(this).attr("data-val");
		total_amount = refine_number(credit_old) + refine_number(amount);
	}
	else
	{
		amount = $(this).attr("data-val");
		total_amount = refine_number(credit_old) - refine_number(amount);
	}
	balance = total_amount - refine_number(debit_total);
	$("#roz-credit-total-input").val(total_amount);
	$("#roz-credit-total-span").text(round_decimels(total_amount));
	$("#roz-balance-total-span").text(round_decimels(balance));
});

$(document).on("click","input[name=roz_debit_checkbox]",function()
{ 
	debit_old = $("#roz-debit-input").val();
	credit_total = $("#roz-credit-total-input").val();
	if($(this).is(':checked'))
	{
		amount = $(this).attr("data-val");
		total_amount = refine_number(debit_old) + refine_number(amount);
	}
	else
	{
		amount = $(this).attr("data-val");
		total_amount = refine_number(debit_old) - refine_number(amount);
	}

	balance = refine_number(credit_total) - total_amount;

	$("#roz-debit-input").val(total_amount);
	$("#roz-debit-span").text(round_decimels(total_amount));
	$("#roz-balance-total-span").text(round_decimels(balance));
});


// TRANSACTION MULTIPLE FORM ENTRIES
$(document).on("submit","#transaction-form-multiple-entries",function(e)
{
	e.preventDefault();

	tran_date = $('#transaction-form-multiple-entries [name=transaction_date]').val();
	tran_num = $('#transaction-form-multiple-entries [name=transaction_num]').val();
	tran_currency = $('#transaction-form-multiple-entries [name=transaction_currency]').val();
	tran_currency_name = $("#transaction-form-multiple-entries [name=transaction_currency] option:selected").text();
	tran_debit_account = $('#transaction-form-multiple-entries [name=transaction_from_account]').val();
	tran_debit_account_name = $("#transaction-form-multiple-entries [name=transaction_from_account] option:selected").text();
	tran_credit_account = $('#transaction-form-multiple-entries [name=transaction_to_account]').val();
	tran_credit_account_name = $("#transaction-form-multiple-entries [name=transaction_to_account] option:selected").text();
	tran_debit_amount= $('#transaction-form-multiple-entries [name=transaction_amount]').val();
	tran_credit_amount= $('#transaction-form-multiple-entries [name=transaction_amount]').val();
	tran_debit_com= $('#transaction-form-multiple-entries [name=transaction_from_commission]').val();
	tran_credit_com= $('#transaction-form-multiple-entries [name=transaction_to_commission]').val();
	description = $('#transaction-form-multiple-entries textarea[name="description"]').val();

	tran_debit_amount = refine_number(tran_debit_amount);
	tran_credit_amount = refine_number(tran_credit_amount);
	tran_debit_com = refine_number(tran_debit_com);
	tran_credit_com = refine_number(tran_credit_com);

	tran_debit_total = parseFloat(tran_debit_amount) + parseFloat(tran_debit_com);
	tran_credit_total = parseFloat(tran_credit_amount) + parseFloat(tran_credit_com);

	parent_tbody_id = tran_currency+'_'+tran_debit_account+'_'+tran_credit_account;
	if($("#"+parent_tbody_id).length == 0)
	{
		// IF TBODY WITH DETAILS NOT FOUND THEN APPEND NEW TBODY
		console.log("not found");
		html_snippet = '<tbody id="'+parent_tbody_id+'" class="transactions-mulitple-tbody">';
			html_snippet += '<tr class="'+parent_tbody_id+'_tr">';
				html_snippet += '<td>';
					html_snippet += '<input type="hidden" name=transaction_entry_type[] value="simple_transaction">';
					html_snippet += '<input type="hidden" name=transaction_date[] value="'+tran_date+'">';
					html_snippet += '<input type="hidden" name=transaction_description[] value="'+description+'">';
					html_snippet += '<span>'+tran_num+'</span><input type="hidden" name=transaction_num[] value="'+tran_num+'">';
				html_snippet += '</td>';
				html_snippet += '<td>';
					html_snippet += '<span>'+tran_currency_name+'</span><input type="hidden" name=transaction_currency[] value="'+tran_currency+'">';
				html_snippet += '</td>';
				html_snippet += '<td>';
					html_snippet += '<span>'+tran_debit_account_name+'</span><input type="hidden" name=transaction_from_account[] value="'+tran_debit_account+'">';
				html_snippet += '</td>';
				html_snippet += '<td>';
					html_snippet += '<span>'+round_decimels(tran_debit_amount)+'</span><input type="hidden" class="tran_debit_amount" name=transaction_debit_amount[] value="'+tran_debit_amount+'">';
				html_snippet += '</td>';
				html_snippet += '<td>';
					html_snippet += '<span>'+round_decimels(tran_debit_com)+'</span><input type="hidden" class="tran_debit_com" name=transaction_debit_com[] value="'+tran_debit_com+'">';
				html_snippet += '</td>';
				html_snippet += '<td>';
					html_snippet += '<span>'+tran_credit_account_name+'</span><input type="hidden" name=transaction_to_account[] value="'+tran_credit_account+'">';
				html_snippet += '</td>';
				html_snippet += '<td>';
					html_snippet += '<span>'+round_decimels(tran_credit_amount)+'</span><input type="hidden" class="tran_credit_amount" name=transaction_credit_amount[] value="'+tran_credit_amount+'">';
				html_snippet += '</td>';
				html_snippet += '<td>';
					html_snippet += '<span>'+round_decimels(tran_credit_com)+'</span><input type="hidden" class="tran_credit_com" name=transaction_credit_com[] value="'+tran_credit_com+'">';
				html_snippet += '</td>';
				html_snippet += '<td class="table-action-td">';
					html_snippet += '<a class="btn btn-icon btn-sm btn-bg-light btn-icon-danger btn-hover-danger transaction-multiple-item-del-trigger" data-parent="'+parent_tbody_id+'" href="javascript:void(0);"><i class="flaticon-delete"></i></a>';
				html_snippet += '</td>';
			html_snippet += '</tr>';
			html_snippet += '<tr id="'+parent_tbody_id+'_tr_total">';
				html_snippet += '<td colspan="2">';
					html_snippet += '<strong>Totals</strong>';
				html_snippet += '</td>';
				html_snippet += '<td>';
				html_snippet += '</td>';
				html_snippet += '<td colspan="2">';
					html_snippet += '<a href="javascript:void(0);" data-currency="'+tran_currency+'" data-account="'+tran_debit_account+'" data-tran-type="debit" class="tran-debit-total">'+tran_debit_total+'</a>';
				html_snippet += '</td>';
				html_snippet += '<td>';
				html_snippet += '</td>';
				html_snippet += '<td colspan="2">';
					html_snippet += '<a href="javascript:void(0);" data-currency="'+tran_currency+'" data-account="'+tran_credit_account+'" data-tran-type="credit" class="tran-credit-total">'+tran_credit_total+'</a>';
				html_snippet += '</td>';
				html_snippet += '<td>';
					html_snippet += '<span></span>';
				html_snippet += '</td>';
			html_snippet += '</tr>';
		html_snippet += '</tbody>';

		$("#transaction-multiple-entries-table").append(html_snippet);
		calculate_transactions_all_total();
	}
	else
	{
		// IF TBODY WITH DETAILS FOUND THEN APPEND NEW TR AND CALCULATE TOTAL
		console.log("found");
		html_snippet = '<tr class="'+parent_tbody_id+'_tr">';
			html_snippet += '<td>';
				html_snippet += '<input type="hidden" name=transaction_entry_type[] value="simple_transaction">';
				html_snippet += '<input type="hidden" name=transaction_date[] value="'+tran_date+'">';
				html_snippet += '<input type="hidden" name=transaction_description[] value="'+description+'">';
				html_snippet += '<span>'+tran_num+'</span><input type="hidden" name=transaction_num[] value="'+tran_num+'">';
			html_snippet += '</td>';
			html_snippet += '<td>';
				html_snippet += '<span>'+tran_currency_name+'</span><input type="hidden" name=transaction_currency[] value="'+tran_currency+'">';
			html_snippet += '</td>';
			html_snippet += '<td>';
				html_snippet += '<span>'+tran_debit_account_name+'</span><input type="hidden" name=transaction_from_account[] value="'+tran_debit_account+'">';
			html_snippet += '</td>';
			html_snippet += '<td>';
				html_snippet += '<span>'+round_decimels(tran_debit_amount)+'</span><input type="hidden" class="tran_debit_amount" name=transaction_debit_amount[] value="'+tran_debit_amount+'">';
			html_snippet += '</td>';
			html_snippet += '<td>';
				html_snippet += '<span>'+round_decimels(tran_debit_com)+'</span><input type="hidden" class="tran_debit_com" name=transaction_debit_com[] value="'+tran_debit_com+'">';
			html_snippet += '</td>';
			html_snippet += '<td>';
				html_snippet += '<span>'+tran_credit_account_name+'</span><input type="hidden" name=transaction_to_account[] value="'+tran_credit_account+'">';
			html_snippet += '</td>';
			html_snippet += '<td>';
				html_snippet += '<span>'+round_decimels(tran_credit_amount)+'</span><input type="hidden" class="tran_credit_amount" name=transaction_credit_amount[] value="'+tran_credit_amount+'">';
			html_snippet += '</td>';
			html_snippet += '<td>';
				html_snippet += '<span>'+round_decimels(tran_credit_com)+'</span><input type="hidden" class="tran_credit_com" name=transaction_credit_com[] value="'+tran_credit_com+'">';
			html_snippet += '</td>';
			html_snippet += '<td class="table-action-td">';
				html_snippet += '<a class="btn btn-icon btn-sm btn-bg-light btn-icon-danger btn-hover-danger transaction-multiple-item-del-trigger" data-parent="'+parent_tbody_id+'" href="javascript:void(0);"><i class="flaticon-delete"></i></a>';
			html_snippet += '</td>';
		html_snippet += '</tr>';

		$("#"+parent_tbody_id).prepend(html_snippet);
		transaction_calculate_tbody_total(parent_tbody_id);
		calculate_transactions_all_total();
	}

	tran_num_inc = parseFloat(tran_num) + 1;
	$('#transaction-form-multiple-entries [name=transaction_num]').val(tran_num_inc);

});

function transaction_calculate_tbody_total(tbody_id)
{
	total_debit = 0;
	total_credit = 0;
	if($('#'+tbody_id+' .'+tbody_id+'_tr').length != 0)
	{
		$('#'+tbody_id+' .'+tbody_id+'_tr').each(function(e)
		{
			tran_debit_amount = $(this).find('.tran_debit_amount').val();
			tran_debit_com = $(this).find('.tran_debit_com').val();
			tran_credit_amount = $(this).find('.tran_credit_amount').val();
			tran_credit_com = $(this).find('.tran_credit_com').val();

			total_debit += refine_number(tran_debit_amount) + refine_number(tran_debit_com);
			total_credit += refine_number(tran_credit_amount) + refine_number(tran_credit_com);
		});
	}

	$('#'+tbody_id+'_tr_total').find('.tran-debit-total').text(total_debit);
	$('#'+tbody_id+'_tr_total').find('.tran-credit-total').text(total_credit);
}

$(document).on("click",".transaction-multiple-item-del-trigger",function(e)
{
	e.preventDefault();
	tbody_id = $(this).attr("data-parent");
	$(this).closest('.'+tbody_id+'_tr').remove();
	
	if($("#"+tbody_id+' .'+tbody_id+'_tr').length == 0)
	{
		$("#"+tbody_id).remove();
		calculate_transactions_all_total();
	}
	else
	{
		transaction_calculate_tbody_total(tbody_id);
		calculate_transactions_all_total();
	}
});

$(document).on("click",".tran-debit-total, .tran-credit-total",function()
{
	currency = $(this).attr("data-currency");
	account = $(this).attr("data-account");
	type = $(this).attr("data-tran-type");
	amount = $(this).text();

	console.log(currency+"=="+account+"=="+type+"=="+amount);
	url = app_url()+'/exchange/transaction-exchange?currency='+currency+'&account='+account+'&type='+type+'&amount='+amount;
	entry_voucher(url);
});


function calculate_transactions_all_total()
{
	total_debit = 0;
	total_credit = 0;
	$('.tran-debit-total').each(function(e)
	{
		debit_amount = $(this).text();

		total_debit += parseFloat(refine_number(debit_amount));
	});

	$('.tran-credit-total').each(function(e)
	{
		credit_amount = $(this).text();

		total_credit += parseFloat(refine_number(credit_amount));
	});

	$(".transactions-debit-total-span").html(total_debit);
	$(".transactions-credit-total-span").html(total_credit);
}

$(document).on("click",".right-bar-shortcuts",function(e)
{
	e.preventDefault();
	url = $(this).attr("href");
	window.open(url, 'newwindow', 'width=800, height=600, left=400');
});

$(document).on("click",".roznamcha-show-hide-btn",function()
{
	$(".show_hide_class").slideToggle("show_none");
});

$(document).on("click",".customer-statement-show-hide",function()
{
	$(".cus_show_hide_class").slideToggle("show_none");
});

$(document).on("click",".customer-all-statement-show-hide",function()
{
	$(".cus_all_show_hide_class").slideToggle("show_none");
});

$(document).on("click",".customer-overall-statement-show-hide",function()
{
	$(".cus_overall_show_hide_class").slideToggle("show_none");
});

$(document).on("click",".commission-overall-statement-show-hide",function()
{
	$(".com_overall_show_hide_class").slideToggle("show_none");
});

$(document).on("click",".currency-balance-show-hide",function()
{
	$(".balance_show_hide").slideToggle("show_none");
});

$(document).on("click",".statement-user-show-hide",function()
{
	$(".statment_user_show_hide").slideToggle("show_none");
});

$(document).on("click",".statement-user-all-show-hide",function()
{
	$(".statment_user_all_show_hide").slideToggle("show_none");
});

$(document).on("keyup",".p_l_currency_rate",function()
{
	pointer_obj = $(this);
	pointer_obj_parent = $(this).closest('.profit-loss-top-box');
	rate = $(this).val();
	amount_currency = $(this).attr('data-currency-total');
	amount_usd = $(this).attr('data-usd-total');
	is_high = $(this).attr('data-is-high');

	if(is_high == 'yes')
	{
		if(rate == 0)
		{
			currency_usd_amount = 0;
		}
		else
		{
			currency_usd_amount = amount_currency * rate;
		}
		
	}
	else
	{
		if(rate == 0)
		{
			currency_usd_amount = 0;
		}
		else
		{
			currency_usd_amount = amount_currency / rate;
		}
	}

	pointer_obj_parent = $(this).closest('.profit-loss-top-box').find('.profit_loss_usd_amount').text(round_decimels(currency_usd_amount));
	pointer_obj.attr("data-usd-total",currency_usd_amount);
	calculate_profit_loss_total();
});

function calculate_profit_loss_total()
{
	currency_total = 0;
	$(".profit-loss-top-box").find(".p_l_currency_rate").each(function(e)
	{
		amount = $(this).attr("data-usd-total");
		currency_total += refine_number(amount);
	});
	$(".total-usd-td").text(round_decimels(currency_total));
}




function apply_loader()
{
	KTApp.blockPage({
	 overlayColor: '#000000',
	 state: 'danger',
	 message: 'Please wait...'
	});
}

function remove_loader()
{
	KTApp.unblockPage();
}


// dealing with dashboard

$(document).on("keyup",".db-rate-input",function()
{
	positive_amount = $(this).closest('tr').find('.positive_tr_row').attr("data-value");
	negative_amount = $(this).closest('tr').find('.negative_tr_row').attr("data-value");

	// safe_amount = $(this).closest('tr').find('.safe_tr_balance').attr("data-value");
	exp_amount = $(this).closest('tr').find('.expenses_tr_balance').attr("data-value");
	com_amount = $(this).closest('tr').find('.com_tr_balance').attr("data-value");
	com_amount_all = $(this).closest('tr').find('.com_tr_balance_all').attr("data-value");

	rate = $(this).val();
	is_high = $(this).attr("data-high");
	currency = $(this).attr("data-uid");
	url = app_url()+'/currencies/update-db-rate/'+currency+'?rate='+rate;
	$.ajax
	({
		url:url,
	});

	positive_amount = refine_number(positive_amount);
	negative_amount = refine_number(negative_amount);
	// safe_amount = refine_number(safe_amount);
	exp_amount = refine_number(exp_amount);
	com_amount = refine_number(com_amount);
	com_amount_all = refine_number(com_amount_all);

	rate = refine_number(rate);

	if(rate > 0)
	{
		if(is_high == 'no')
		{
			positive_amount_usd = positive_amount / rate;
			negative_amount_usd = negative_amount / rate;
			// safe_amount_usd = safe_amount / rate;
			exp_amount_usd = exp_amount / rate;
			com_amount_usd = com_amount / rate;
			com_amount_usd_all = com_amount_all / rate;
		}
		else
		{
			positive_amount_usd = positive_amount * rate;
			negative_amount_usd = negative_amount * rate;
			// safe_amount_usd = safe_amount * rate;
			exp_amount_usd = exp_amount * rate;
			com_amount_usd = com_amount * rate;
			com_amount_usd_all = com_amount_all * rate;
		}
		
	}
	else
	{
		positive_amount_usd = positive_amount;
		negative_amount_usd = negative_amount;
		// safe_amount_usd = safe_amount;
		exp_amount_usd = exp_amount;
		com_amount_usd = com_amount;
		com_amount_usd_all = com_amount_all;
	}	

	$(this).closest('tr').find('.db-equal-positive-usd-td').text(round_decimels_no_format(positive_amount_usd));
	$(this).closest('tr').find('.db-equal-negative-usd-td').text(round_decimels_no_format(negative_amount_usd));

	$(this).closest('tr').find('.positive_tr_row').val(round_decimels_no_format(positive_amount));
	$(this).closest('tr').find('.negative_tr_row').val(round_decimels_no_format(negative_amount));
	// $(this).closest('tr').find('.safe_tr_balance').val(round_decimels_no_format(safe_amount_usd));
	$(this).closest('tr').find('.expenses_tr_balance').val(round_decimels_no_format(exp_amount_usd));
	$(this).closest('tr').find('.com_tr_balance').val(round_decimels_no_format(com_amount_usd));
	$(this).closest('tr').find('.com_tr_balance_all').val(round_decimels_no_format(com_amount_usd_all));

	calculate_db_equity();
});


function calculate_db_equity()
{
	positive = 0;
	negative = 0;
	commissions = 0;
	commissions_all = 0;
	safe = 0;
	expense = 0;
	equity = 0;
	$("#db-equal-balance-tbody").find(".db-equal-balance-row").each(function(e)
	{
		pointer_row = $(this);
		positive += refine_number(pointer_row.find(".db-equal-positive-usd-td").text());
		negative += refine_number(pointer_row.find(".db-equal-negative-usd-td").text());
		commissions += refine_number(pointer_row.find('.com_tr_balance').val());
		commissions_all += refine_number(pointer_row.find('.com_tr_balance_all').val());
		// safe += refine_number(pointer_row.find('.safe_tr_balance').val());
		expense += refine_number(pointer_row.find('.expenses_tr_balance').val());
	});

	// $(".safe-total-usd").text(round_decimels_no_format(safe));
	$(".expenses-total-usd").text(round_decimels_no_format(expense));
	$(".net-balance-tr-expense").text(round_decimels_no_format(expense));

	if(commissions >= 0)
	{
		com_r = (commissions < 0) ? commissions * -1 : commissions;
		$(".receivable-com-total-usd").text(round_decimels_no_format(com_r));
	}
	else
	{
		com_p = (commissions < 0) ? commissions * -1 : commissions;
		$(".payable-com-total-usd").text(round_decimels_no_format(com_p));
	}

	if(commissions_all >= 0)
	{
		com_r_all = (commissions_all < 0) ? commissions_all * -1 : commissions_all;
		$(".net-balance-tr-com-rec").text(round_decimels_no_format(com_r_all));
	}
	else
	{
		com_p_all = (commissions_all < 0) ? commissions_all * -1 : commissions_all;
		$(".net-balance-tr-com-pay").text(round_decimels_no_format(com_p_all));
	}


	// safe_amount = refine_number($(".safe-total-usd").text());
	expense_amount = refine_number($(".expenses-total-usd").text());
	profit_amount = refine_number($(".profit-total-usd").text());
	loss_amount = refine_number($(".loss-total-usd").text());
	com_p = refine_number($(".payable-com-total-usd").text());
	com_r = refine_number($(".receivable-com-total-usd").text());
	com_p_all = refine_number($(".net-balance-tr-com-pay").text());
	com_r_all = refine_number($(".net-balance-tr-com-rec").text());

	positive_amount = positive + profit_amount + com_p;
	// negative_amount = negative + safe_amount + expense_amount + loss_amount + com_r;
	negative_amount = negative + expense_amount + loss_amount + com_r;
	equity = round_decimels_no_format(positive_amount) - round_decimels_no_format(negative_amount);

	net_balance_loss_total = expense_amount + loss_amount + com_r_all;
	net_balance_profit_total = com_p_all + profit_amount;
	net_balance = net_balance_profit_total - net_balance_loss_total;

	color = 'black !important';
	if(net_balance < 0)
	{
		color = 'red !important';
	}

	$(".total-payable-usd-span").html(round_decimels_no_format(positive_amount));
	$(".equity-span").html(round_decimels_no_format(equity));
	$(".total-receivable-usd-span").html(round_decimels_no_format(negative_amount));

	$(".net-balance-tr-total-loss").text(round_decimels_no_format(net_balance_loss_total));
	$(".net-balance-tr-totals").text(round_decimels_no_format(net_balance));
	$(".net-balance-tr-totals").css("color",color);
	$(".net-balance-tr-total-profit").text(round_decimels_no_format(net_balance_profit_total));
	dashboard_net_profit_calculations_custom();
}

$(document).on("click",".net-balance-sv-trigger", function()
{
	loss = $(".net-balance-tr-total-loss").text();
	profit = $(".net-balance-tr-total-profit").text();
	console.log(loss);

	Swal.fire({
	    title: "Are you sure?",
	    text: "You won't be able to revert this!",
	    icon: "info",
	    showCancelButton: true,
	    confirmButtonText: "Yes, save it!"
	}).then(function(result) {
	    if (result.value) {

	    	apply_loader();
	    	url = app_url()+'/save-profit-loss/?loss='+loss+'&profit='+profit;
	    	$.ajax
	    	({
	    		url:url,
	    	});
	    	remove_loader();
	    	toastr.options = { closeButton: true, progressBar: true, showMethod: 'slideDown', timeOut: 5000 };
	    	toastr.success('Data saved Successfully', 'Success');
	    	
	    }
	});

	
});

$(document).ready(function()
{
	height = $("#db-9-col").height();
	height = height - 120;
	$("#db-3-act-col").css("height", height+'px');
});

$(document).on("keyup",".db-text-note",function()
{
	value = $(this).val();
	console.log(value);
	url = app_url()+'/save-db-note/?value='+value;
	$.ajax
	({
		url:url,
	});
});

$(document).on('input','input[name=net_balance_loss], input[name=net_balance_profit]', function(){ dashboard_net_profit_calculations_custom(); });
$(document).on('keyup','input[name=net_balance_loss], input[name=net_balance_profit]', function(){ dashboard_net_profit_calculations_custom(); });

function dashboard_net_profit_calculations_custom()
{
	loss = $("input[name=net_balance_loss]").val();
	profit = $("input[name=net_balance_profit]").val();
	loss_commission = $(".net-balance-tr-com-rec").text();
	profit_commission = $(".net-balance-tr-com-pay").text();
	expenses = $(".net-balance-tr-expense").text();

	loss = refine_number(loss);
	profit = refine_number(profit);
	loss_commission = refine_number(loss_commission);
	profit_commission = refine_number(profit_commission);
	expenses = refine_number(expenses);

	total_loss = loss + loss_commission + expenses;
	total_profit = profit + profit_commission;
	net_profit = total_profit - total_loss;

	$(".net-balance-tr-total-loss").text(round_decimels_no_format(total_loss));
	$(".net-balance-tr-total-profit").text(round_decimels_no_format(total_profit));
	$(".net-balance-tr-totals").text(round_decimels_no_format(net_profit));

	url = app_url()+'/save-db-exchange-data/?profit='+profit+'&loss='+loss;
	$.ajax
	({
		url:url,
	});
}


function dashboard_net_profit_calculations_custom_print()
{
	loss = $(".net-balance-tr-loss").text();
	profit = $(".net-balance-tr-profit").text();
	loss_commission = $(".net-balance-tr-com-rec").text();
	profit_commission = $(".net-balance-tr-com-pay").text();
	expenses = $(".net-balance-tr-expense").text();

	loss = refine_number(loss);
	profit = refine_number(profit);
	loss_commission = refine_number(loss_commission);
	profit_commission = refine_number(profit_commission);
	expenses = refine_number(expenses);

	total_loss = loss + loss_commission + expenses;
	total_profit = profit + profit_commission;
	net_profit = total_profit - total_loss;

	$(".net-balance-tr-total-loss").text(round_decimels_no_format(total_loss));
	$(".net-balance-tr-total-profit").text(round_decimels_no_format(total_profit));
	$(".net-balance-tr-totals").text(round_decimels_no_format(net_profit));
}







$(document).on("click","#journal-popup-btn",function(e)
{
	e.preventDefault();

	$.ajax(
		{
			url: app_url()+'/settings/customer-options',
			success: function(data)
			{
				response = JSON.parse(data);
				$(".journal-footer-form select[name=account]").html(response.customers_opt);
				$(".journal-footer-convert-form select[name=account_convert]").html(response.customers_opt);
				$("#journalModalForm").modal("show");
			}
		});
});

$(document).on("click","#exchange-popup-btn",function(e)
{
	e.preventDefault();
	apply_loader();
	$.ajax(
		{
			url: app_url()+'/settings/customer-options',
			success: function(data)
			{
				response = JSON.parse(data);
				console.log(response.customers_opt);
				$(".exchange-footer-form select[name=purchase_account]").html(response.customers_opt);
				$(".exchange-footer-form select[name=sale_account]").html(response.customers_opt);
				$(".exchange-footer-form select[name=purchase_currency]").html(response.currencies_opt);
				$(".exchange-footer-form select[name=sale_currency]").html(response.currencies_opt);
				$("#exchangeModalForm").modal("show");
				remove_loader();
			}
		});
});


$(document).on("click","#cheque-popup-btn",function(e)
{
	e.preventDefault();
	apply_loader();
	$.ajax(
		{
			url: app_url()+'/settings/customer-options',
			success: function(data)
			{
				response = JSON.parse(data);
				console.log('response');
				$(".cheque-footer-form select[name=cheque_account]").html(response.customers_opt);
				$(".cheque-footer-form select[name=cheque_currency]").html(response.currencies_opt);
				$("#chequeModalForm").modal("show");
				remove_loader();
			}
		});
});


$(document).on("click","#sent-hawala-popup-btn",function(e)
{
	e.preventDefault();
	apply_loader();
	$.ajax(
		{
			url: app_url()+'/settings/sent-hawala-customer-options',
			success: function(data)
			{
				response = JSON.parse(data);
				console.log('response');
				$(".sent-hawala-footer-form select[name=from_account]").html(response.from_account_opt);
				$(".sent-hawala-footer-form select[name=to_account]").html(response.to_account_opt);
				$("#sentHawalaModalForm").modal("show");
				remove_loader();
			}
		});
});


$(document).on("click","#rec-hawala-popup-btn",function(e)
{
	e.preventDefault();
	apply_loader();
	$.ajax(
		{
			url: app_url()+'/settings/rec-hawala-customer-options',
			success: function(data)
			{
				response = JSON.parse(data);
				console.log('response');
				$(".rec-hawala-footer-from select[name=from_account]").html(response.from_account_opt);
				$(".rec-hawala-footer-from select[name=to_account]").html(response.to_account_opt);
				$("#recHawalaModalForm").modal("show");
				remove_loader();
			}
		});
});

$(document).on("click","#transaction-popup-btn",function(e)
{
	e.preventDefault();
	apply_loader();
	$.ajax(
		{
			url: app_url()+'/settings/transaction-customer-options',
			success: function(data)
			{
				response = JSON.parse(data);
				console.log('response');
				$(".transaction-footer-from select[name=transaction_from_account]").html(response.customers_opt);
				$(".transaction-footer-from select[name=transaction_to_account]").html(response.customers_opt);
				$(".transaction-footer-from select[name=transaction_debit_account]").html(response.customers_opt);
				$(".transaction-footer-from select[name=transaction_credit_account]").html(response.customersac_opt);
				$("#transactionModalForm").modal("show");
				remove_loader();
			}
		});
});