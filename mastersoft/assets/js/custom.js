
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

$("#channel-user-form").validate({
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
		max_limit: { required: true},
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
		amount: { required: function(element) { return $("#simple").is(":checked"); }},
		journal_date: { required: true},
		account: { required: true},

		rate: { required: function(element) { return $("#exchange").is(":checked"); } },

		paid_currency_debit: { required: function(element){return exchange_type_validator('debit');}},
		paid_amount_debit: { required: function(element){return exchange_type_validator('debit');}},
		recieved_currency_debit: { required: function(element){return exchange_type_validator('debit');}},

		recieved_currency_credit: { required: function(element){return exchange_type_validator('credit');}},
		recieved_amount_credit: { required: function(element){return exchange_type_validator('credit');}},
		paid_currency_credit: { required: function(element){return exchange_type_validator('credit');}},
	}
});

$("#journal-debit-form").validate({
	debug: true,
	rules: {

		currency: { required: function(element) { return $("#simple").is(":checked"); } },
		amount: { required: function(element) { return $("#simple").is(":checked"); }},
		journal_date: { required: true},
		account: { required: true},

		rate: { required: function(element) { return $("#exchange").is(":checked"); }},

		paid_currency_debit: { required: function(element){return exchange_type_validator('debit');}},
		paid_amount_debit: { required: function(element){return exchange_type_validator('debit');}},
		recieved_currency_debit: { required: function(element){return exchange_type_validator('debit');}},

		recieved_currency_credit: { required: function(element){return exchange_type_validator('credit');}},
		recieved_amount_credit: { required: function(element){return exchange_type_validator('credit');}},
		paid_currency_credit: { required: function(element){return exchange_type_validator('credit');}},
	}
});

$("#journal-form-multiple-entries").validate({
	debug: true,
	rules: {

		currency: { required: function(element) { return $("#simple").is(":checked"); } },
		amount: { required: function(element) { return $("#simple").is(":checked"); }},
		journal_date: { required: true},
		account: { required: true},
		currency: { required: true},

		rate: { required: function(element) { return $("#exchange").is(":checked"); }},

		paid_currency_debit: { required: function(element){return exchange_type_validator('debit');}},
		paid_amount_debit: { required: function(element){return exchange_type_validator('debit');}},
		recieved_currency_debit: { required: function(element){return exchange_type_validator('debit');}},

		recieved_currency_credit: { required: function(element){return exchange_type_validator('credit');}},
		recieved_amount_credit: { required: function(element){return exchange_type_validator('credit');}},
		paid_currency_credit: { required: function(element){return exchange_type_validator('credit');}},
	}
});

$("#journal-modal-form").validate({
	debug: true,
	rules: {

		currency_convert: { required: function(element) { return $("#simple_convert").is(":checked"); } },
		amount_convert: { required: function(element) { return $("#simple_convert").is(":checked"); }},
		journal_date_convert: { required: true},
		account_convert: { required: true},

		rate_convert: { required: function(element) { return $("#exchange_convert").is(":checked"); }},

		paid_currency_debit_convert: { required: function(element){return exchange_type_validator_convert('debit');}},
		paid_amount_debit_convert: { required: function(element){return exchange_type_validator_convert('debit');}},
		recieved_currency_debit_convert: { required: function(element){return exchange_type_validator_convert('debit');}},

		recieved_currency_credit_convert: { required: function(element){return exchange_type_validator_convert('credit');}},
		recieved_amount_credit_convert: { required: function(element){return exchange_type_validator_convert('credit');}},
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
		purchase_amount: { required: true},
		// purchase_account: { required: function(element) { return $("#account_exchange").is(":checked"); } },
		// sale_account: { required: function(element) { return $("#account_exchange").is(":checked"); } },
	}
});
$("#transaction-form").validate({
	debug: true,
	rules: {
		transaction_date: { required: true},
		// Validation If transaction type is simple
		transaction_currency: { required: function(element) { return $("#simple_transaction").is(":checked"); } },
		transaction_amount: { required: function(element) { return $("#simple_transaction").is(":checked"); }},
		transaction_from_account: { required: function(element) { return $("#simple_transaction").is(":checked"); } },
		transaction_to_account: { required: function(element) { return $("#simple_transaction").is(":checked"); } },
		transaction_from_commission: { digits: true},
		transaction_to_commission: { digits: true},
		// Validation if transaction type is exchange
		transaction_debit_account: { required: function(element) { return $("#exchange_transaction").is(":checked"); } },
		transaction_debit_currency: { required: function(element) { return $("#exchange_transaction").is(":checked"); } },
		transaction_debit_amount: { required: function(element) { return $("#exchange_transaction").is(":checked"); }},
		transaction_credit_account: { required: function(element) { return $("#exchange_transaction").is(":checked"); } },
		transaction_credit_currency: { required: function(element) { return $("#exchange_transaction").is(":checked"); } },
		transaction_credit_amount: { required: function(element) { return $("#exchange_transaction").is(":checked"); }},
	}
});

$("#transaction-form-multiple-entries").validate({
	debug: true,
	rules: {
		transaction_date: { required: true},
		transaction_currency: { required: true},
		transaction_amount: { required: true},
		transaction_from_account: { required: true},
		transaction_to_account: { required: true},
	}
});

$("#channel-transaction-form").validate({
	debug: true,
	rules: {
		transaction_date: { required: true},
		transaction_num: { required: true},
		transaction_currency: { required: true},
		transaction_amount: { required: true},
		transaction_from_account: { required: true},
		transaction_to_account: { required: true},
	}
});

$("#cheque-form").validate({
	debug: true,
	rules: {
		cheque_date: { required: true},
		cheque_num: { required: true},
		cheque_account: { required: true},
		cheque_currency: { required: true},
		cheque_amount: { required: true},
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
		expense_amount_1: { required: true},
		expense_currency_2: { required: function(element) { return $("#exchange_expense").is(":checked"); } },
		expense_amount_2: { required: function(element) { return $("#exchange_expense").is(":checked"); }},
	}
});

$("#channels-form").validate({
	debug: true,
	rules: {
		name: { required: true},
		account: { required: true},
		username: { required: true},
		password: { required: true},
	}
});

$("#channel-sent-hawala-form").validate({
	debug: true,
	rules: {
		hawala_date: { required: true},
		hawala_num: { required: true},
		sender_name: { required: true},
		reciever_name: { required: true},
		send_currency: { required: true},
		send_amount: { required: true},
		// recieved_currency: { required: true},
		// recieved_amount: { required: true},
		from_account: { required: true},
		to_account: { required: true},
		recieved_currency: { 
			required: function(element)
				{ 
					type_selected = $('#channel-sent-hawala-form [name=channel_hawala_is_rate]:checked').val();
					if(type_selected == 'exchange')
					{
						return true;
					}
				} 
			},
		recieved_amount: { 
			required: function(element)
				{ 
					type_selected = $('#channel-sent-hawala-form [name=channel_hawala_is_rate]:checked').val();
					if(type_selected == 'exchange')
					{
						return true;
					}
				} 
			},
	}
});

// $("#sent-hawala-form").validate({
// 	debug: true,
// 	rules: {
// 		sent_hawala_date: { required: true},
// 		hawala_num: { required: true},
// 		sender_name: { required: true},
// 		reciever_name: { required: true},
// 		send_currency: { required: true},
// 		send_amount: { required: true},
// 		// recieved_currency: { required: true},
// 		recieved_currency: { 
// 			required: function(element)
// 				{ 
// 					type_selected = $('#sent-hawala-form select[name=hawala_is_rate] option:selected').val();
// 					if(type_selected == 'exchange')
// 					{
// 						return true;
// 					}
// 				} 
// 			},
// 		recieved_amount: { 
// 			required: function(element)
// 				{ 
// 					type_selected = $('#sent-hawala-form select[name=hawala_is_rate] option:selected').val();
// 					if(type_selected == 'exchange')
// 					{
// 						return true;
// 					}
// 				} 
// 			},
// 		// recieved_amount: { required: true},
// 		from_account: { required: true},
// 		to_account: { required: true},
// 	}
// });

/*
| ---------------------------------
| custom validation for forms
| ---------------------------------
*/
function custom_validation_simple(form_id)
{
	validation = true;
	error_message = '<label class="error">This field is required</label>';
	
	if($('#'+form_id+' .cv-required').length > 0)
	{
		$('#'+form_id+' .cv-required').each(function(e)
		{
			if($(this).is('input,select,textarea'))
			{
				if($(this).val() == '')
				{
					validation = false;
					if($(this).parent().find('label.error').length == 0)
					{
						$(this).parent().append(error_message);
					}
				}
				else
				{
					$(this).parent().find('label.error').remove();
				}
			}
		});
	}

	return validation;
}

function custom_validation_exchange(form_id)
{
	validation = true;
	error_message = '<label class="error">This field is required</label>';
	
	if($('#'+form_id+' .ex-required').length > 0)
	{
		$('#'+form_id+' .ex-required').each(function(e)
		{
			if($(this).is('input,select,textarea'))
			{
				if($(this).val() == '')
				{
					validation = false;
					if($(this).parent().find('label.error').length == 0)
					{
						$(this).parent().append(error_message);
					}
				}
				else
				{
					$(this).parent().find('label.error').remove();
				}
			}
		});
	}

	return validation;
}


function custom_validation_daily_transactions(form_id)
{
	validation = true;
	error_message = '<label class="error">Required</label>';
	
	if($('#'+form_id+' .cv-required').length > 0)
	{
		$('#'+form_id+' .cv-required').each(function(e)
		{
			if($(this).is('input,select,textarea'))
			{
				if($(this).val() == '')
				{
					validation = false;
					if($(this).parent().find('label.error').length == 0)
					{
						$(this).parent().append(error_message);
					}
				}
				else
				{
					$(this).parent().find('label.error').remove();
				}
			}
		});
	}

	return validation;
}

$(document).on('input change','input.cv-required, select.cv-required, textarea.cv-required',function(e)
{
	error_message = '<label class="error">This field is required</label>';
	if($(this).val() == '')
	{
		if($(this).parent().find('label.error').length == 0)
		{
			$(this).parent().append(error_message);
		}
	}
	else
	{
		$(this).parent().find('label.error').remove();
	}
});


$("#sent-hawala-form").validate({
	debug: true,
	rules: {
		sent_hawala_date: { required: true},
		hawala_num: { required: true},
		send_currency: { required: true},
		send_amount: { required: true},
		sender_name: { required: true},
		reciever_name: { required: true},
		from_account: { required: true},
		to_account: { required: true},
		recieved_amount: { 
		required: function(element)
			{ 
				type_selected = $('#sent-hawala-form select[name=hawala_is_rate] option:selected').val();
				if(type_selected == 'exchange')
				{
					return true;
				}
			} 
		},
		recieved_currency: { 
		required: function(element)
			{ 
				type_selected = $('#sent-hawala-form select[name=hawala_is_rate] option:selected').val();
				if(type_selected == 'exchange')
				{
					return true;
				}
			} 
		},

		rate: { 
		required: function(element)
			{ 
				type_selected = $('#sent-hawala-form select[name=hawala_is_rate] option:selected').val();
				if(type_selected == 'exchange')
				{
					return true;
				}
			} 
		},
	}
});

$("#sent-hawala-mulitple-entries-form").validate({
	debug: true,
	rules: {
		sent_hawala_date: { required: true},
		hawala_num: { required: true},
		send_currency: { required: true},
		send_amount: { required: true},
		sender_name: { required: true},
		reciever_name: { required: true},
		from_account: { required: true},
		to_account: { required: true},
		recieved_amount: { 
		required: function(element)
			{ 
				type_selected = $('#sent-hawala-mulitple-entries-form select[name=hawala_is_rate] option:selected').val();
				if(type_selected == 'exchange')
				{
					return true;
				}
			} 
		},
		recieved_currency: { 
		required: function(element)
			{ 
				type_selected = $('#sent-hawala-mulitple-entries-form select[name=hawala_is_rate] option:selected').val();
				if(type_selected == 'exchange')
				{
					return true;
				}
			} 
		},

		rate: { 
		required: function(element)
			{ 
				type_selected = $('#sent-hawala-mulitple-entries-form select[name=hawala_is_rate] option:selected').val();
				if(type_selected == 'exchange')
				{
					return true;
				}
			} 
		},
	}
});

$("#recieved-hawala-form").validate({
	debug: true,
	rules: {
		rec_hawala_date: { required: true},
		rec_hawala_num: { required: true},
		sender_name: { required: true},
		reciever_name: { required: true},
		send_currency: { required: true},
		send_amount: { required: true},
		// rec_currency: { required: true},
		rec_currency: { 
			required: function(element)
				{ 
					type_selected = $('#recieved-hawala-form select[name=hawala_is_rate] option:selected').val();
					if(type_selected == 'exchange')
					{
						return true;
					}
				} 
			},
		rec_amount: { 
			required: function(element)
				{ 
					type_selected = $('#recieved-hawala-form select[name=hawala_is_rate] option:selected').val();
					if(type_selected == 'exchange')
					{
						return true;
					}
				} 
			},
		// rec_amount: { required: true},
		from_account: { required: true},
		to_account: { required: function(element) { return $("#rec_hawala_with_account").is(":checked"); } },
	}
});


$("#recieved-hawala-entries-trigger-form").validate({
	debug: true,
	rules: {
		rec_hawala_date: { required: true},
		rec_hawala_num: { required: true},
		sender_name: { required: true},
		reciever_name: { required: true},
		send_currency: { required: true},
		send_amount: { required: true},
		// rec_currency: { required: true},
		rec_currency: { 
			required: function(element)
				{ 
					type_selected = $('#recieved-hawala-entries-trigger-form select[name=hawala_is_rate] option:selected').val();
					if(type_selected == 'exchange')
					{
						return true;
					}
				} 
			},
		rec_amount: { 
			required: function(element)
				{ 
					type_selected = $('#recieved-hawala-entries-trigger-form select[name=hawala_is_rate] option:selected').val();
					if(type_selected == 'exchange')
					{
						return true;
					}
				} 
			},
		// rec_amount: { required: true},
		from_account: { required: true},
		to_account: { required: function(element) { return $("#rec_hawala_with_account").is(":checked"); } },
	}
});

$("#recieved-hawala-status-form").validate({
	debug: true,
	rules: {
		send_currency: { required: true},
		send_amount: { required: true},
		nic: { required: true},
		mobile: { required: true},
		to_account: { required: function(element) { return $("#hawala_status_account").is(":checked"); } },
	}
});

$("#nic-serach-form").validate({
	debug: true,
	rules: {
		search_number: { required: true},
	}
});

$("#sp-form").validate({
	debug: true,
	rules: {
		sp_rate: { required: true},
		sp_purchase_currency: { required: true},
		sp_sale_currency: { required: true},
		sp_purchase_amount: { required: true},
		sp_sale_amount: { required: true},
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
		amount_toman: { required: true},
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
		amount_toman: { required: true},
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

$("#hawala-branch-transfer-form").validate({
	debug: true,
	rules: {
		branch: { required: true},
		hawala_num: { required: true},
	}
});

function exchange_type_validator(t_type)
{
	// journal_type = $("[name=journal_type]:checked").val();
	journal_type = $('[name=journal_type] option:selected').val();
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
	// journal_type = $("[name=journal_type_convert]:checked").val();
	journal_type = $("[name=journal_type_convert] option:selected").val();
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


$("#language-form").validate({
	debug: true,
	rules: {
		name: { required: true},
		direction: { required: true},
	}
});

$("#employees-form").validate({
	debug: true,
	rules: {
		name: { required: true},
		last_name: { required: true},
	}
});

$("#share-holders-form").validate({
	debug: true,
	rules: {
		name: { required: true},
		last_name: { required: true},
	}
});

$("#purchase-dollars-bank-form").validate({
	debug: true,
	rules: {
		event_date: { required: true},
		dollar_amount: { required: true},
		afghani_amount: { required: true},
		rate: { required: true},
	}
});

$("#liabilities-categories-form").validate({
	debug: true,
	rules: {
		name: { required: true},
	}
});

$("#liabilities-form").validate({
	debug: true,
	rules: {
		event_date: { required: true},
		category: { required: true},
		currency: { required: true},
		amount: { required: true},
	}
});

$("#capital-categories-form").validate({
	debug: true,
	rules: {
		name: { required: true},
	}
});

$("#capital-form").validate({
	debug: true,
	rules: {
		event_date: { required: true},
		category: { required: true},
		currency: { required: true},
		amount: { required: true},
	}
});

$("#taxes-categories-form").validate({
	debug: true,
	rules: {
		name: { required: true},
	}
});

$("#taxes-form").validate({
	debug: true,
	rules: {
		event_date: { required: true},
		category: { required: true},
		currency: { required: true},
		amount: { required: true},
	}
});

$("#assets-form").validate({
	debug: true,
	rules: {
		event_date: { required: true},
		name: { required: true},
		type: { required: true},
		category: { required: true},
		currency: { required: true},
		rate: { required: true},
	}
});

$("#font-styling-form").validate({
	debug: true,
	rules: {
		sidebar_font_size: { required: true},
		sidebar_font_weight: { required: true},
		table_head_font_size: { required: true},
		table_head_font_weight: { required: true},
		table_body_font_size: { required: true},
		table_body_font_weight: { required: true},
	}
});

$("#import-file-form").validate({
	debug: true,
	rules: {
		import_file: { required: true},
	}
});

$("#import-file-form").validate({
	debug: true,
	rules: {
		import_file: { required: true},
	}
});


// function to submit forms data
$(document).on('submit','#daily-transactions-journal-form, #daily-transactions-exchange-form, #sent-hawala-mulitple-form, #recieved-hawala-multiple-form, #hawala-branch-transfer-form, #database-import-file-form, #import-file-form, #currency-rates-form, #font-styling-form, #income-statement-rates-form, #assets-form, #taxes-form, #taxes-categories-form, #capital-form, #capital-categories-form, #liabilities-form, #liabilities-categories-form, #purchase-dollars-bank-form, #share-holders-form, #employees-form, #journal-columns-form, #sent-hawala-columns-form, #hawala-statement-columns-form, #recieved-hawala-columns-form, #channel-transaction-form, #channel-user-form, #channel-sent-hawala-form, #channels-form, #language-phrase-form, #language-form, #expense-account-form, #direction-form, #transaction-add-multiple-form, #jouranl-add-multiple-form, #jouranl-multiple-form, #usd-status-form, #purchases-form, #sales-form, #branch-form , #user-form, #currency-form, #customer-form ,#calendar-form, #journal-form, #exchange-form, #transaction-form, #cheque-form, #expense-categories-form, #expense-form, #sent-hawala-form, #agents-form, #partners-form, #recieved-hawala-form, #recieved-hawala-status-form, #sp-form, #search-form',function(e)
{
	e.preventDefault();
	if($('body').hasClass('inprocess')){ return false; }
	formDomObject = $(this);
	formUnderProcess = $(this).attr('id');

	if(formUnderProcess == 'daily-transactions-exchange-form')
	{
		if(custom_validation_daily_transactions('daily-transactions-exchange-form') == false){ console.warn('Validation Failed!'); return false; }
	}

	if(formUnderProcess == 'daily-transactions-journal-form')
	{
		if(custom_validation_daily_transactions('daily-transactions-journal-form') == false){ console.warn('Validation Failed!'); return false; }
	}
	

	// if(formUnderProcess == 'sent-hawala-form')
	// {
	// 	if($('#sent-hawala-form select[name=hawala_is_rate]').val() == 'simple')
	// 	{
	// 		if(custom_validation_simple('sent-hawala-form') == false){ console.warn('Validation Failed!'); return false; }
	// 	}

	// 	if($('#sent-hawala-form select[name=hawala_is_rate]').val() == 'exchange')
	// 	{
	// 		if(custom_validation_exchange('sent-hawala-form') == false){ console.warn('Validation Failed!'); return false; }
	// 	}
	// }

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

	if(formUnderProcess == 'recieved-hawala-multiple-form')
	{
		if($('#received-hawala-appended-tbody .received-hawala-appended-row').length == 0)
		{
			remove_loader();
			toastr.options = { closeButton: true, progressBar: true, showMethod: 'slideDown', timeOut: 5000 };
			toastr.error('No record found. Please add some records', 'Error');
			return false;
		}
	}

	if(formUnderProcess == 'sent-hawala-mulitple-form')
	{
		if($('#sent-hawala-append-tbody .sent-hawala-appended-row').length == 0)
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

				if(formUnderProcess == 'font-styling-form')
				{
					location.reload();
				}

				if(formUnderProcess == 'hawala-branch-transfer-form')
				{
					$('.branch-tbtn-'+response.uid).remove();
					$('#hawala-branch-transfer-popup').modal('hide');
				}
				if(response.mood == "new" && formUnderProcess == 'database-import-file-form')
				{
					url = app_url()+'/logout';
					window.open(url, '_self');
				}

				if(response.mood == "new")
				{
					$('#'+formUnderProcess).trigger("reset");
					$(".customSelect").val('').trigger('change.select2');
					$("#journal_transaction_type_add").val('debit').trigger('change.select2');

					// reload page if active page is roznamcha
					active_page_value = $('#system_active_page').val();
					if(active_page_value == 'roznamcha')
					{
						location.reload();
					}
					// reload page if active page is roznamcha

					if(formUnderProcess == 'employees-form')
					{
						location.reload();
					}
				}
				if(response.mood == "update" && formUnderProcess == 'user-form')
				{
					location.reload();
				}

				if(formUnderProcess == 'direction-form' || formUnderProcess == 'channel-sent-hawala-form' || formUnderProcess == 'recieved-hawala-columns-form' || formUnderProcess == 'journal-columns-form' || formUnderProcess == 'sent-hawala-columns-form' || formUnderProcess == 'hawala-statement-columns-form')
				{
					location.reload();
				}

				if(formUnderProcess == 'income-statement-rates-form')
				{
					$('.income-statment-date-filter-row').addClass('display-none');
					$('.income-statment-currency-rates-row').addClass('display-none');
					location.reload();
				}

				if(response.mood == "new" && response.entry_type == 'single')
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
					window.open(response.invoice_url, '_blank');
				}

				if(response.mood == "new" && formUnderProcess == 'assets-form')
				{
					category_option = $('#assets-category').text();
					option_html = '<option value="">'+category_option+'</option>';
					$('#assets-form [name=category]').html(option_html);
				}

				if(formUnderProcess == 'jouranl-multiple-form')
				{
					$('#journal-debit-form').trigger("reset");
					$(".exchange_type_row").css("display","none");
					$("#exchange_customer_balane_row").css("display","none");
					$(".simple_type_row").css("display","block");
					$('#journal-entries-tbody').html('');
					remove_loader();
					window.open(response.invoice_url, '_blank');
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
					// $('.journal-pointer-none').removeClass('pointer-none');
					remove_loader();
					window.open(app_url()+'/journal/voucher/'+response.uid, '_blank');
				}

				if(response.mood == "new" && formUnderProcess == 'transaction-add-multiple-form')
				{
					$(".transactions-mulitple-tbody").remove();
					window.open(response.invoice_url, '_blank');
				}

				if(response.mood == "new" && formUnderProcess == 'channel-transaction-form')
				{
					$(".transactions-mulitple-tbody").remove();
					window.open(response.invoice_url, '_blank');
				}

				if(response.mood == "new" && formUnderProcess == 'cheque-form')
				{
					url = app_url()+'/cheques';
					window.open(response.invoice_url, '_blank');
				}
				if(response.mood == "new" && formUnderProcess == 'customer-form')
				{
					$("#customer-form input[name=account]").val(response.account);
					$("#balance_to_append").html('');
					if(response.form_entry_customer == 'yes')
					{
						$(".journal_account").append(new Option(response.customer_name, response.uid));
						$(".journal_account").val(response.uid).trigger('change.select2');
					}
					$("#newCustomerPopup").modal('hide');
				}

				if(response.mood == "new" && formUnderProcess == 'exchange-form')
				{
					if(response.entry_type == 'single')
					{
						$('#'+formUnderProcess).trigger("reset");
						$(".exchange_account_row").css("display","none");
					}
					url = app_url()+'/exchange';
					window.open(response.invoice_url, '_blank');
				}
				if(response.mood == "new" && formUnderProcess == 'sent-hawala-form')
				{
					if(response.entry_type == 'single')
					{
						$('#'+formUnderProcess).trigger("reset");
						$(".s-hawala-sl").val('').trigger('change.select2');
					}
					company_account = $('#data-company-account').text();
					$('select[name=from_account]').val(company_account).trigger('change.select2');
					$('select[name=sent_hawala_type]').val('sent_hawala_cash').trigger('change.select2');
					$('select[name=hawala_is_rate]').val('simple').trigger('change.select2');
					$('select[name=sent_hawala_calculation_type]').val('multiply_sent_hawala').trigger('change.select2');
					$('.hawala_exchange_type_row').css('display','none');
					url = app_url()+'/sent_hawala';
					window.open(response.invoice_url, '_blank');
					if(response.exchange_vouher == 'yes')
					{
						window.open(response.exchange_vouher_url, '_blank');
					}
				}
				if(response.mood == "new" && formUnderProcess == 'expense-form')
				{
					$('#'+formUnderProcess).trigger("reset");
					$(".expense_exchange_row").css("display","none");
					url = app_url()+'/expenses';
					window.open(response.invoice_url, '_blank');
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
					window.open(response.invoice_url, '_blank');
				}

				if(response.mood == "new" && formUnderProcess == 'recieved-hawala-form')
				{
					if(response.entry_type == 'single')
					{
						$('#'+formUnderProcess).trigger("reset");
						$(".rec_hawala_with_account_row").css("display","none");
						$('#recieved-hawala-form select[name=hawala_is_rate]').val('simple').trigger('change.select2');
						$('#recieved-hawala-form select[name=rec_hawala_type]').val('rec_hawala_without_account').trigger('change.select2');
					}
					$('#'+formUnderProcess).trigger("reset");
					$(".rec_hawala_with_account_row").css("display","none");
					$(".rec-hawala-rate-row").css("display","none");
					$('#recieved-hawala-form select[name=hawala_is_rate]').val('simple').trigger('change.select2');
					$('#recieved-hawala-form select[name=rec_hawala_type]').val('rec_hawala_without_account').trigger('change.select2');
					$('#recieved-hawala-form select[name=rec_hawala_calculation_type]').val('divide_rec_hawala').trigger('change.select2');
					// window.open(response.invoice_url, '_blank');
				}

				if(response.mood == "update_status" && formUnderProcess == 'recieved-hawala-status-form')
				{
					// window.location.href = app_url()+'/balance/branch_debit_credit';
					window.open(response.invoice_url, '_self');
					if(response.exchange_vouher == 'yes')
					{
						window.open(response.exchange_vouher_url, '_blank');
					}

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

				if(formUnderProcess == 'recieved-hawala-multiple-form' || formUnderProcess == 'sent-hawala-mulitple-form')
				{
					location.reload();
				}

				if(response.mood == "new" && formUnderProcess == 'daily-transactions-exchange-form')
				{
					$("#daily-transactions-exchange-form select[name=exchange_calculation_type]").val('multiply_exchange').trigger('change.select2');
					$('#daily-transactions-tbody').append(response.daily_transactions_rows_to_append);
					$('#daily-transactions-top-table-row').html(response.daily_transaction_top_table_html);
					$("#daily-transactions-search-form input[name=date_filter]").val(response.date_filter);
					$(".daily-transactions-exchange-form-row").addClass('display-none');
					$("#daily-transactions-journal-form select[name=type]").val('debit').trigger('change.select2');
				}

				if(response.mood == "new" && formUnderProcess == 'daily-transactions-journal-form')
				{
					$("#daily-transactions-exchange-form select[name=exchange_calculation_type]").val('multiply_exchange').trigger('change.select2');
					$('#daily-transactions-tbody').append(response.daily_transactions_rows_to_append);
					$('#daily-transactions-top-table-row').html(response.daily_transaction_top_table_html);
					$("#daily-transactions-search-form input[name=date_filter]").val(response.date_filter);
					$(".daily-transactions-journal-form-row").addClass('display-none');
					$("#daily-transactions-journal-form select[name=type]").val('debit').trigger('change.select2');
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
	title = $('#delete-popup-confirm-title').text();
	text = $('#delete-popup-confirm-title-note').text();
	cancelButtonText = $('#delete-popup-confirm-button-cancel').text();
	confirmButtonText = $('#delete-popup-confirm-button-confirm').text();

	success_title = $('#delete-popup-confirm-success-title').text();
	success_note = $('#delete-popup-confirm-success-title-note').text();
	success_n = $('#delete-popup-confirm-success').text();

	Swal.fire({
	    title: title,
	    text: text,
	    icon: "warning",
	    showCancelButton: true,
	    confirmButtonText: confirmButtonText,
	    cancelButtonText: cancelButtonText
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
	    			    success_title,
	    			    success_note,
	    			    success_n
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

$(document).on("click",".cancel_btn_elm", function(e)
{
	e.preventDefault();
	pointer_obj = $(this);
	url = $(this).attr('href');
	title = $('#delete-popup-confirm-title').text();
	text = $('#delete-popup-confirm-title-note').text();
	cancelButtonText = $('#delete-popup-confirm-button-cancel').text();
	confirmButtonText = $('#delete-popup-confirm-button-confirm').text();

	success_title = $('#delete-popup-confirm-success-title').text();
	success_note = $('#delete-popup-confirm-success-title-note').text();
	success_n = $('#delete-popup-confirm-success').text();

	Swal.fire({
	    title: title,
	    text: text,
	    icon: "warning",
	    showCancelButton: true,
	    confirmButtonText: confirmButtonText,
	    cancelButtonText: cancelButtonText
	}).then(function(result) {
	    if (result.value) {

	    	$('body').addClass('inprocess');
	    	$.ajax(
	    	{
	    		url:url,
	    		success:function(response)
	    		{
	    			$('body').removeClass('inprocess');

	    			// pointer_obj.closest('tr').remove();
	    			pointer_obj.closest('tr').css('background-color','#ff0721');
	    			pointer_obj.closest('tr').children('td,th').css('background-color','#ff0721');
	    			pointer_obj.closest('tr').find('.cancelled-hide-elm').css('display','none');
	    			text_cancelled = $('#rec-hawala-text-cancel').text();
	    			html_code = '<span style="width: 100% !important; height: 100% !important;" class="btn btn-danger btn-shadow font-weight-bold btn-sm" title="passed">'+text_cancelled+'</span>';
	    			pointer_obj.closest('tr').find('.rec-hawala-cncl-status-td').html(html_code);
	    			Swal.fire(
	    			    success_title,
	    			    success_note,
	    			    success_n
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


$(document).on("click",".delete_btn_elm_customers", function(e)
{
	e.preventDefault();
	pointer_obj = $(this);
	url = $(this).attr('href');
	title = $('#delete-popup-confirm-title').text();
	text = $('#delete-popup-confirm-title-note').text();
	cancelButtonText = $('#delete-popup-confirm-button-cancel').text();
	confirmButtonText = $('#delete-popup-confirm-button-confirm').text();

	success_title = $('#delete-popup-confirm-success-title').text();
	success_note = $('#delete-popup-confirm-success-title-note').text();
	success_n = $('#delete-popup-confirm-success').text();

	success_title_extries_exist = $('#delete-popup-confirm-entries-exist').text();
	success_title_extries_exist_note = $('#delete-popup-confirm-entries-exist-note').text();

	Swal.fire({
	    title: title,
	    text: text,
	    icon: "warning",
	    showCancelButton: true,
	    confirmButtonText: confirmButtonText,
	    cancelButtonText: cancelButtonText
	}).then(function(result) {
	    if (result.value) {

	    	$('body').addClass('inprocess');
	    	$.ajax(
	    	{
	    		url:url,
	    		success:function(response)
	    		{
	    			response = JSON.parse(response);
	    			console.log(response.message);
	    			$('body').removeClass('inprocess');
	    			if(response.status == 'success')
	    			{
	    				if(response.message == 'entries_exist')
	    				{

	    					Swal.fire(
	    					    success_title_extries_exist,
	    					    success_title_extries_exist_note,
	    					    success_n
	    					)
	    				}

	    				if(response.message == 'entries_not_exist')
	    				{
	    					pointer_obj.closest('tr').remove();
	    					Swal.fire(
	    					    success_title,
	    					    success_note,
	    					    success_n
	    					)
	    				}
	    			}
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

$(document).on("change","[name=journal_type]",function()
{
	// value = $(this).val();
	value = $('[name=journal_type] option:selected').val();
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

$(document).on("change","select[name=calculation_type]",function()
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
	formula = $("select[name=calculation_type] option:selected").val();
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

$(document).on("change","select[name=exchange_type]",function()
{
	value = $("select[name=exchange_type] option:selected").val();
	company = $("input[name=company_account_ex]").val();
	sale_purchase_ex = $('select[name=sale_purchase_ex] option:selected').val();
	if(value == 'cash_exchange')
	{
		$(".exchange_account_row").css("display","none");
		$("#exchange_customer_balane_row").css("display","none");
	}
	else
	{
		if(value == 'account_exchange')
		{
			apply_loader();
			$.ajax(
			{
				url: app_url()+'/settings/exchange-options-accounts',
				success: function(data)
				{
					response = JSON.parse(data);

					$("#exchange_purchase_account").html(response.customers_opt);
					$("#exchange_sale_account").html(response.customers_opt);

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
					remove_loader();
				}
			});
		}
		else
		{
			$.ajax(
			{
				url: app_url()+'/settings/exchange-options-client-to-client',
				success: function(data)
				{
					response = JSON.parse(data);

					$("#exchange_purchase_account").html(response.customers_opt);
					$("#exchange_sale_account").html(response.customers_opt);

					$(".exchange_sale_account_col").removeClass("pointer-none");
					$(".exchange_purchase_account_col").removeClass("pointer-none");
					remove_loader();
				}
			});
		}
		

		$(".exchange_account_row").css("display","block");
		$("#exchange_customer_balane_row").css("display","flex");
		exchange_customer_balance();
	}
});

$(document).on("change","select[name=sale_purchase_ex]",function()
{
	value = $("select[name=exchange_type] option:selected").val();
	sale_purchase_ex = $('select[name=sale_purchase_ex] option:selected').val();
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


function round_decimels_no_format(amount)
{
	return parseFloat(amount).toFixed(1);
}

function round_decimels_no_format2(amount)
{
	return parseFloat(amount).toFixed(2);
}

function round_decimels_no_format_3(amount)
{
	return parseFloat(amount).toFixed(3);
}



$(document).on("change","#exchange-form select[name=exchange_calculation_type]",function()
{
	exchange_sale_amount_calculate();
});
$(document).on("keyup",".exchange_rate", function()
{
	exchange_sale_amount_calculate();
});

$(document).on("keyup",".sale_currency_rate, .purchase_currency_rate", function()
{
	exchange_sale_amount_calculate();
});

$(document).on("change","#exchange_purchase_currency, #exchange_sale_currency, #exchange_purchase_account, #exchange_sale_account",  function()
{
	exchange_customer_balance();
	exchange_profit_loss_currency_rate();
});
$(document).on("keyup","#exchange_purchase_currency, #exchange_sale_currency, #exchange_purchase_account, #exchange_sale_account",  function()
{
	exchange_customer_balance();
	exchange_profit_loss_currency_rate();
});

$(document).on('change','#exchange-form [name=purchase_currency], #exchange-form [name=sale_currency]',function()
{
	exchange_profit_loss_currency_rate();
});

function exchange_profit_loss_currency_rate()
{
	purchase_currency_rate = refine_number($("#exchange-form select[name=purchase_currency] option:selected").attr('data-rate'));
	sale_currency_rate = refine_number($("#exchange-form select[name=sale_currency] option:selected").attr('data-rate'));

	if(purchase_currency_rate == '' || purchase_currency_rate == 0){purchase_currency_rate = 1;}
	if(sale_currency_rate == '' || sale_currency_rate == 0){sale_currency_rate = 1;}
	exchange_rate_divide = sale_currency_rate / purchase_currency_rate;
	exchange_rate_divide = exchange_rate_divide;

	exchange_rate_multiply = purchase_currency_rate  / sale_currency_rate;
	exchange_rate_multiply = exchange_rate_multiply;

	if(exchange_rate_multiply > exchange_rate_divide)
	{
		exchange_rate = exchange_rate_multiply;
	}
	else
	{
		exchange_rate = exchange_rate_divide;
	}

	$('.exchange_rate_field').val(exchange_rate);
	$('.exchange_rate_field_default').val(exchange_rate);
	exchange_sale_amount_calculate();
}

$(document).on('keyup','#exchange-form [name=rate]', function()
{
	exchange_sale_amount_calculate();
});

$(document).on('click','#exchange-form [name=formula_exchange_rate]', function()
{
	exchange_sale_amount_calculate();
});

$(document).on('keyup','#exchange-form [name=purchase_amount]', function()
{
	$('#exchange-form [name=purchase_amount]').addClass('amount_from_calculate');
	$('#exchange-form [name=purchase_amount]').removeClass('amount_to_calculate');
	$('#exchange-form [name=sale_amount]').removeClass('amount_from_calculate');
	$('#exchange-form [name=sale_amount]').addClass('amount_to_calculate');
	$('#exchange-form [name=calculation_input]').val('sale_amount');
	exchange_sale_amount_calculate();
});

$(document).on('keyup','#exchange-form [name=sale_amount]', function()
{
	$('#exchange-form [name=sale_amount]').addClass('amount_from_calculate');
	$('#exchange-form [name=sale_amount]').removeClass('amount_to_calculate');
	$('#exchange-form [name=purchase_amount]').removeClass('amount_from_calculate');
	$('#exchange-form [name=purchase_amount]').addClass('amount_to_calculate');
	$('#exchange-form [name=calculation_input]').val('purchase_amount');
	exchange_sale_amount_calculate();
});


function exchange_sale_amount_calculate()
{
	purchase_amount = refine_number($('#exchange-form [name=purchase_amount]').val());


	symbol = $("#exchange-form select[name=sale_currency] option:selected").text();
	rate = refine_number($('#exchange-form [name=rate]').val());
	rate_default = refine_number($('#exchange-form [name=rate_field_default]').val());
	formula_value = $('#exchange-form [name=exchange_calculation_type] option:selected').val();

	amount_from_calculate = refine_number($('.amount_from_calculate').val());
	amount_to_calculate = refine_number($('.amount_to_calculate').val());
	calculation_input = $('#exchange-form input[name=calculation_input]').val();

	if(formula_value == 'multiply_exchange')
	{
		calculated_amount = amount_from_calculate * rate;
		if(calculation_input == 'sale_amount')
		{
			calculated_amount_default = purchase_amount * rate_default;
		}
		else
		{
			calculated_amount_default = calculated_amount / rate_default;
		}
	}
	else
	{
		calculated_amount = amount_from_calculate / rate;
		if(calculation_input == 'sale_amount')
		{
			calculated_amount_default = purchase_amount / rate_default;
		}
		else
		{
			calculated_amount_default = calculated_amount * rate_default;
		}
	}

	$('.amount_to_calculate').val(round_decimels_no_format2(calculated_amount));
	$('#exchange-form [name=sale_amount_default]').val(round_decimels_no_format2(calculated_amount_default));

	sale_amount_for_profit = refine_number($('#exchange-form [name=sale_amount]').val());

	profit_loss = 0;
	profit_status = 'neutral';
	color_text = '#0000b4';

	if(sale_amount_for_profit == calculated_amount_default)
	{
		profit_loss = 0;
		color_text = '#0000b4';
		profit_status = 'neutral';
	}

	if(calculation_input == 'sale_amount')
	{
		if(sale_amount_for_profit < calculated_amount_default)
		{
			profit_loss = calculated_amount_default - sale_amount_for_profit;
			color_text = 'green';
			profit_status = 'profit';
		}

		if(sale_amount_for_profit > calculated_amount_default)
		{
			profit_loss = sale_amount_for_profit - calculated_amount_default;
			color_text = 'red';
			profit_status = 'loss';
		}
	}
	else
	{
		if(sale_amount_for_profit < calculated_amount_default)
		{
			profit_loss = calculated_amount_default - sale_amount_for_profit;
			color_text = 'red';
			profit_status = 'loss';
		}

		if(sale_amount_for_profit > calculated_amount_default)
		{
			profit_loss = sale_amount_for_profit - calculated_amount_default;
			color_text = 'green';
			profit_status = 'profit';
		}
	}
	
	if(rate == rate_default)
	{
		profit_loss = 0;
		profit_status = 'neutral';
		color_text = '#0000b4';
	}

	$('.exchange_profit_loss_amount').val(profit_loss);
	$('.exchange_profit_status').val(profit_status);
	$('.profit-loss-label').text(symbol);
	$('.exchange_profit_loss_amount').css('color',color_text);
}

function exchange_amount_conversion()
{
	purchase_currency = $('#exchange-form select[name=purchase_currency] option:selected').val();
	sale_currency = $('#exchange-form select[name=sale_currency] option:selected').val();

	purchase_currency_rate = refine_number($('.purchase_currency_rate').val());
	sale_currency_rate = refine_number($('.sale_currency_rate').val());


	amount = refine_number($('.exchange_purchase_amount').val());

	converted_amount = amount_conversion(amount, purchase_currency_rate, sale_currency_rate);
	$(".exchange_sale_amount").val(round_decimels_no_format(converted_amount));
}



$(document).on("click",".transaction_status_elm",function(e)
{
	e.preventDefault();
	url = $(this).attr("href");
	$.ajax({url:url,});
	$(this).closest('td').html('<span style="margin-top: 10px; padding: 8px;" class="badge badge-success">Passed</span>');
});

$(document).on("change","select[name=expense_type]",function()
{
	value = $("select[name=expense_type] option:selected").val();
	if(value == 'simple_expense')
	{
		$(".expense_exchange_row").css("display","none");
	}
	else
	{
		$(".expense_exchange_row").css("display","block");
	}
});

$(document).on("change","select[name=rec_hawala_type]",function()
{
	value = $("select[name=rec_hawala_type] option:selected").val();
	if(value == 'rec_hawala_without_account')
	{
		$(".rec_hawala_with_account_row").css("display","none");
	}
	else
	{
		$(".rec_hawala_with_account_row").css("display","block");
	}

	handle_debit_commission_row();
});

function handle_debit_commission_row()
{
	value = $("#recieved-hawala-form select[name=rec_hawala_type] option:selected").val();
	if(value == 'rec_hawala_without_account')
	{
		$('#recieved-hawala-form select[name=debit_commission_currency]').val('').trigger('change.select2');
		$('#recieved-hawala-form input[name=debit_commission]').val('');
		$('.rec-hawala-debit-commission-currency-col').addClass('display-none');
		$('.rec-hawala-debit-commission-col').addClass('display-none');
	}
	else
	{
		$('.rec-hawala-debit-commission-currency-col').removeClass('display-none');
		$('.rec-hawala-debit-commission-col').removeClass('display-none');
	}
}


$(document).on('change','#recieved-hawala-form select[name=hawala_is_rate]',function()
{
	value = $("#recieved-hawala-form select[name=hawala_is_rate] option:selected").val();
	if(value == 'exchange')
	{
		$('.rec-hawala-rate-row').removeClass('display-none');
	}
	else
	{
		$('.rec-hawala-rate-row').addClass('display-none');
	}

	calculate_rec_hawala_amounts();
	check_rec_hawala_currencies();
});

$(document).on('keyup', '#recieved-hawala-form input[name=rec_amount], #recieved-hawala-form input[name=rate]',function()
{
	calculate_rec_hawala_amounts();
});

$(document).on('input', '#recieved-hawala-form input[name=rec_amount], #recieved-hawala-form input[name=rate]',function()
{
	calculate_rec_hawala_amounts();
});

$(document).on('change', '#recieved-hawala-form [name=rec_hawala_calculation_type]',function()
{
	calculate_rec_hawala_amounts();
});


$(document).on('keyup', '#recieved-hawala-entries-trigger-form input[name=rec_amount], #recieved-hawala-entries-trigger-form input[name=rate]',function()
{
	calculate_rec_hawala_amounts_multiple();
});

$(document).on('input', '#recieved-hawala-entries-trigger-form input[name=rec_amount], #recieved-hawala-entries-trigger-form input[name=rate]',function()
{
	calculate_rec_hawala_amounts_multiple();
});

$(document).on('change', '#recieved-hawala-entries-trigger-form [name=rec_hawala_calculation_type]',function()
{
	calculate_rec_hawala_amounts_multiple();
});

function calculate_rec_hawala_amounts()
{
	is_exchanged = $("#recieved-hawala-form select[name=hawala_is_rate] option:selected").val();
	rec_amount = $("#recieved-hawala-form input[name=rec_amount]").val();
	rec_amount = refine_number(rec_amount);

	if(is_exchanged == 'exchange')
	{
		rate_type = $("#recieved-hawala-form select[name=rec_hawala_calculation_type] option:selected").val();
		rate = $("#recieved-hawala-form input[name=rate]").val();
		rate = refine_number(rate);
		if(rate == 0){rate = 1;}

		if(rate_type == 'divide_rec_hawala')
		{
			send_amount = rec_amount / rate;
		}
		else
		{
			send_amount = rec_amount * rate;
		}
		$("input[name=send_amount]").val(send_amount);
	}
	else
	{
		$("input[name=send_amount]").val(rec_amount);
	}
}


$(document).on('change', '#rec_hawala_send_currency, #rec_hawala_recieved_currency',function()
{
	check_rec_hawala_currencies();
});

$(document).on('change', '#recieved_hawala_from_account, #recieved_hawala_to_account',function()
{
	recieved_hawala_customer_balance_amounts();
});
$(document).on('change', '#recieved_hawala_from_account',function()
{
	set_rec_hawala_from_account_verify_url();
});
$(document).on('change', '#recieved_hawala_to_account',function()
{
	set_rec_hawala_to_account_verify_url();
});

function set_rec_hawala_from_account_verify_url()
{
	uid = $("#recieved_hawala_from_account option:selected").val();
	if(uid != '')
	{
		url = app_url()+'/fingerscript/verification.php?user_id='+uid;
		base_url = btoa(url);
		base_url = 'finspot:FingerspotVer;'+base_url;
		$(".rec-hawala-from-finger-scan-btn").attr('href',base_url);
	}
	else
	{
		$(".rec-hawala-from-finger-scan-btn").attr('href','javascript:void(0)');
	}
}

function set_rec_hawala_to_account_verify_url()
{
	uid = $("#recieved_hawala_to_account option:selected").val();
	if(uid != '')
	{
		url = app_url()+'/fingerscript/verification.php?user_id='+uid;
		base_url = btoa(url);
		base_url = 'finspot:FingerspotVer;'+base_url;
		$(".rec-hawala-to-finger-scan-btn").attr('href',base_url);
	}
	else
	{
		$(".rec-hawala-to-finger-scan-btn").attr('href','javascript:void(0)');
	}
}


function check_rec_hawala_currencies()
{
	send_currency = $("#rec_hawala_send_currency option:selected").val();
	rec_currency = $("#rec_hawala_recieved_currency option:selected").val();
	if(send_currency != ''){ value = send_currency;}else{ value = rec_currency; }
	type = $("#recieved-hawala-form select[name=hawala_is_rate] option:selected").val();

	text_show = $('#currencies-popup-confirm-title').text();
	cancelButtonText = $('#currencies-popup-confirm-button-cancel').text();
	confirmButtonText = $('#currencies-popup-confirm-button-confirm').text();


	if(type == 'exchange')
	{
		if(send_currency == rec_currency)
		{
			Swal.fire({
			    title: "Error",
			    text: text_show,
			    icon: "warning",
			    showCancelButton: true,
			    confirmButtonText: confirmButtonText,
			    cancelButtonText: cancelButtonText
			});
			$('#rec_hawala_recieved_currency').val('').trigger('change.select2');
		}
	}
	else
	{
		$('#rec_hawala_send_currency').val(value).trigger('change.select2');
		$('#rec_hawala_recieved_currency').val(value).trigger('change.select2');
	}

	recieved_hawala_customer_balance_amounts();
}


function recieved_hawala_customer_balance_amounts()
{
	purchase_currency = $("#rec_hawala_send_currency option:selected").val();
	sale_currency = $("#rec_hawala_recieved_currency option:selected").val();
	purchase_account = $("#recieved_hawala_from_account option:selected").val();
	sale_account = $("#recieved_hawala_to_account option:selected").val();

	$.ajax(
	{
		url: app_url()+'/settings/custome_balance?purchase_account='+purchase_account+'&purchase_currency='+purchase_currency+'&sale_account='+sale_account+'&sale_currency='+sale_currency,
		success: function(data)
		{
			response = JSON.parse(data);
			$("#recieved_hawala_purchase_account_span").html(response.purchase_balance_text);
			// $("#recieved_hawala_purchase_account_span").val(response.purchase_balance_text);
			if(parseFloat(response.purchase_balance_text) < 0)
			{
				$('#recieved_hawala_purchase_account_span').css('color','red');
			}
			else
			{
				$('#recieved_hawala_purchase_account_span').css('color','black');
			}
			// $("#recieved_hawala_sale_account_span").val(response.sale_balance_text);
			$("#recieved_hawala_sale_account_span").html(response.sale_balance_text);
			if(parseFloat(response.sale_balance_text) < 0)
			{
				$('#recieved_hawala_sale_account_span').css('color','red');
			}
			else
			{
				$('#recieved_hawala_sale_account_span').css('color','black');
			}
		}
	});
}

$(document).on('submit','#recieved-hawala-entries-trigger-form',function(e)
{
	e.preventDefault();

	hawala_date = $('#recieved-hawala-entries-trigger-form [name=rec_hawala_date]').val();
	hawala_rate_type = $('#recieved-hawala-entries-trigger-form select[name=hawala_is_rate] option:selected').val();
	hawala_rate_type_name = $('#recieved-hawala-entries-trigger-form select[name=hawala_is_rate] option:selected').text();
	hawala_type = $('#recieved-hawala-entries-trigger-form select[name=rec_hawala_type] option:selected').val();
	hawala_type_name = $('#recieved-hawala-entries-trigger-form select[name=rec_hawala_type] option:selected').text();
	hawala_number = $('#recieved-hawala-entries-trigger-form [name=rec_hawala_num]').val();
	send_currency = $('#recieved-hawala-entries-trigger-form select[name=send_currency] option:selected').val();
	send_currency_name = $('#recieved-hawala-entries-trigger-form select[name=send_currency] option:selected').text();
	send_amount = $('#recieved-hawala-entries-trigger-form [name=send_amount]').val();
	from_account = $('#recieved-hawala-entries-trigger-form select[name=from_account] option:selected').val();
	from_account_name = $('#recieved-hawala-entries-trigger-form select[name=from_account] option:selected').text();
	credit_commission_currency = $('#recieved-hawala-entries-trigger-form select[name=credit_commission_currency] option:selected').val();
	credit_commission_currency_name = $('#recieved-hawala-entries-trigger-form select[name=credit_commission_currency] option:selected').text();
	credit_commission = $('#recieved-hawala-entries-trigger-form [name=credit_commission]').val();
	province = $('#recieved-hawala-entries-trigger-form [name=province]').val();
	description = $('#recieved-hawala-entries-trigger-form [name=description]').val();
	sender_name = $('#recieved-hawala-entries-trigger-form [name=sender_name]').val();
	reciever_name = $('#recieved-hawala-entries-trigger-form [name=reciever_name]').val();
	rec_currency = $('#recieved-hawala-entries-trigger-form select[name=rec_currency] option:selected').val();
	rec_currency_name = $('#recieved-hawala-entries-trigger-form select[name=rec_currency] option:selected').text();
	rec_amount = $('#recieved-hawala-entries-trigger-form [name=rec_amount]').val();
	rec_hawala_calculation_type = $('#recieved-hawala-entries-trigger-form select[name=rec_hawala_calculation_type] option:selected').val();
	rec_hawala_calculation_type_name = $('#recieved-hawala-entries-trigger-form select[name=rec_hawala_calculation_type] option:selected').text();
	rate = $('#recieved-hawala-entries-trigger-form [name=rate]').val();
	to_account = $('#recieved-hawala-entries-trigger-form select[name=to_account] option:selected').val();
	to_account_name = $('#recieved-hawala-entries-trigger-form select[name=to_account] option:selected').text();
	debit_commission_currency = $('#recieved-hawala-entries-trigger-form select[name=debit_commission_currency] option:selected').val();
	debit_commission_currency_name = $('#recieved-hawala-entries-trigger-form select[name=debit_commission_currency] option:selected').text();
	debit_commission = $('#recieved-hawala-entries-trigger-form [name=debit_commission]').val();

	if(hawala_rate_type == 'simple')
	{
		rate = 1;
	}
	if(debit_commission_currency == ''){debit_commission_currency_name = '';}
	if(credit_commission_currency == ''){credit_commission_currency_name = '';}

	html_snippet = '<tr class="received-hawala-appended-row">';
		
		html_snippet += '<td>';
			html_snippet += '<span>'+hawala_date+'</span>';
			html_snippet += '<input type="hidden" name="rec_hawala_date[]" value="'+hawala_date+'">';
			html_snippet += '<input type="hidden" name="hawala_is_rate[]" value="'+hawala_rate_type+'">';
			html_snippet += '<input type="hidden" name="rec_hawala_type[]" value="'+hawala_type+'">';
			html_snippet += '<input type="hidden" name="province[]" value="'+province+'">';
			html_snippet += '<input type="hidden" name="description[]" value="'+description+'">';
		html_snippet += '</td>';

		html_snippet += '<td>';
			html_snippet += '<input type="text" style="width: 60px;" name="rec_hawala_num[]" value="'+hawala_number+'">';
		html_snippet += '</td>';

		html_snippet += '<td>';
			html_snippet += '<input type="text" style="width: 100px;" name="sender_name[]" value="'+sender_name+'">';
		html_snippet += '</td>';

		html_snippet += '<td>';
			html_snippet += '<input type="text" style="width: 100px;" name="reciever_name[]" value="'+reciever_name+'">';
		html_snippet += '</td>';

		html_snippet += '<td>';
			html_snippet += '<span>'+send_currency_name+' '+send_amount+'</span>';
			html_snippet += '<input type="hidden" name="send_currency[]" value="'+send_currency+'">';
			html_snippet += '<input type="hidden" name="send_amount[]" value="'+send_amount+'">';
		html_snippet += '</td>';

		html_snippet += '<td>';
			html_snippet += '<span>'+rate+'</span>';
			html_snippet += '<input type="hidden" name="rate[]" value="'+rate+'">';
			html_snippet += '<input type="hidden" name="rec_hawala_calculation_type[]" value="'+rec_hawala_calculation_type+'">';
		html_snippet += '</td>';

		html_snippet += '<td>';
			html_snippet += '<span>'+rec_currency_name+' '+rec_amount+'</span>';
			html_snippet += '<input type="hidden" name="rec_currency[]" value="'+rec_currency+'">';
			html_snippet += '<input type="hidden" name="rec_amount[]" value="'+rec_amount+'">';
		html_snippet += '</td>';

		html_snippet += '<td>';
			html_snippet += '<span>'+from_account_name+'</span>';
			html_snippet += '<input type="hidden" name="from_account[]" value="'+from_account+'">';
		html_snippet += '</td>';

		html_snippet += '<td>';
			html_snippet += '<span>'+to_account_name+'</span>';
			html_snippet += '<input type="hidden" name="to_account[]" value="'+to_account+'">';
		html_snippet += '</td>';

		html_snippet += '<td>';
			html_snippet += '<span>'+debit_commission_currency_name+' '+debit_commission+'</span>';
			html_snippet += '<input type="hidden" name="debit_commission_currency[]" value="'+debit_commission_currency+'">';
			html_snippet += '<input type="hidden" name="debit_commission[]" value="'+debit_commission+'">';
		html_snippet += '</td>';

		html_snippet += '<td>';
			html_snippet += '<span>'+credit_commission_currency_name+' '+credit_commission+'</span>';
			html_snippet += '<input type="hidden" name="credit_commission_currency[]" value="'+credit_commission_currency+'">';
			html_snippet += '<input type="hidden" name="credit_commission[]" value="'+credit_commission+'">';
		html_snippet += '</td>';

		html_snippet += '<td>';
			html_snippet += '<input type="file" style="width: 100px;" name="hawala_doc[]">';
		html_snippet += '</td>';

		html_snippet += '<td style="width: 40px;" class="table-action-td"><a class="btn btn-outline bg-danger border-danger text-danger-800 btn-icon received-hawala-appended-row-del-trigger" href="javascript:void(0);"><i style="color: #fff !important;" class="fa fa-trash"></i></a></td>';

	html_snippet += '</tr>';

	$('#received-hawala-appended-tbody').append(html_snippet);
	$('#recieved-hawala-entries-trigger-form').trigger("reset");
	$(".rec_hawala_with_account_row").addClass("display-none");
	$(".rec-hawala-rate-row").addClass("display-none");
	$('#recieved-hawala-entries-trigger-form select[name=hawala_is_rate]').val('simple').trigger('change.select2');
	$('#recieved-hawala-entries-trigger-form select[name=rec_hawala_type]').val('rec_hawala_without_account').trigger('change.select2');
	$('#recieved-hawala-entries-trigger-form select[name=rec_hawala_calculation_type]').val('divide_rec_hawala').trigger('change.select2');
	$('#recieved-hawala-entries-trigger-form select[name=send_currency]').val('').trigger('change.select2');
	$('#recieved-hawala-entries-trigger-form select[name=rec_currency]').val('').trigger('change.select2');
	$('#recieved-hawala-entries-trigger-form select[name=from_account]').val('').trigger('change.select2');
	$('#recieved-hawala-entries-trigger-form select[name=to_account]').val('').trigger('change.select2');
	$('#recieved-hawala-entries-trigger-form select[name=debit_commission_currency]').val('').trigger('change.select2');
	$('#recieved-hawala-entries-trigger-form select[name=credit_commission_currency]').val('').trigger('change.select2');
});

$(document).on('click','.received-hawala-appended-row-del-trigger',function()
{
	$(this).closest('tr').remove();
});

$(document).on('change','#recieved-hawala-entries-trigger-form select[name=hawala_is_rate]', function()
{
	value = $("#recieved-hawala-entries-trigger-form select[name=hawala_is_rate] option:selected").val();
	if(value == 'exchange')
	{
		$('.rec-hawala-rate-row').removeClass('display-none');
	}
	else
	{
		$('.rec-hawala-rate-row').addClass('display-none');
	}

	calculate_rec_hawala_amounts_multiple();
	check_rec_hawala_currencies_multiple();
});

$(document).on('change', '#rec_hawala_send_currency_multiple, #rec_hawala_recieved_currency_multiple',function()
{
	check_rec_hawala_currencies_multiple();
});


function calculate_rec_hawala_amounts_multiple()
{
	is_exchanged = $("#recieved-hawala-entries-trigger-form select[name=hawala_is_rate] option:selected").val();
	rec_amount = $("#recieved-hawala-entries-trigger-form input[name=rec_amount]").val();
	rec_amount = refine_number(rec_amount);

	if(is_exchanged == 'exchange')
	{
		rate_type = $("#recieved-hawala-entries-trigger-form select[name=rec_hawala_calculation_type] option:selected").val();
		rate = $("#recieved-hawala-entries-trigger-form input[name=rate]").val();
		rate = refine_number(rate);
		if(rate == 0){rate = 1;}

		if(rate_type == 'divide_rec_hawala')
		{
			send_amount = rec_amount / rate;
		}
		else
		{
			send_amount = rec_amount * rate;
		}
		$("input[name=send_amount]").val(send_amount);
	}
	else
	{
		$("input[name=send_amount]").val(rec_amount);
	}
}


function check_rec_hawala_currencies_multiple()
{
	send_currency = $("#rec_hawala_send_currency_multiple option:selected").val();
	rec_currency = $("#rec_hawala_recieved_currency_multiple option:selected").val();
	if(send_currency != ''){ value = send_currency;}else{ value = rec_currency; }
	type = $("#recieved-hawala-entries-trigger-form select[name=hawala_is_rate] option:selected").val();

	text_show = $('#currencies-popup-confirm-title').text();
	cancelButtonText = $('#currencies-popup-confirm-button-cancel').text();
	confirmButtonText = $('#currencies-popup-confirm-button-confirm').text();


	if(type == 'exchange')
	{
		if(send_currency == rec_currency)
		{
			Swal.fire({
			    title: "Error",
			    text: text_show,
			    icon: "warning",
			    showCancelButton: true,
			    confirmButtonText: confirmButtonText,
			    cancelButtonText: cancelButtonText
			});
			$('#rec_hawala_recieved_currency_multiple').val('').trigger('change.select2');
		}
	}
	else
	{
		$('#rec_hawala_send_currency_multiple').val(value).trigger('change.select2');
		$('#rec_hawala_recieved_currency_multiple').val(value).trigger('change.select2');
	}

	recieved_hawala_customer_balance_amounts();
}


$(document).on('click','.received-hawala-multiple-pass-elm',function(e)
{
	e.preventDefault();
	uids = [];
	url = app_url()+'/recieved_hawala/status-multiple';
	account = $('.hawala-passing-account option:selected').val();

	$('.received-hawala-rows').find('input[type=checkbox]:checked').each(function(e)
	{
		uid = $(this).attr("data-uid");
		uids.push(uid);
	});

	if (uids.length === 0) {
	    toastr.options = { closeButton: true, progressBar: true, showMethod: 'slideDown', timeOut: 5000 };
	    toastr.error('Please select some entries to proceed', 'Error');
	    return false;
	}

	title = $('#delete-popup-confirm-title').text();
	text = $('#delete-popup-confirm-title-note').text();
	cancelButtonText = $('#delete-popup-confirm-button-cancel').text();
	confirmButtonText = $('#delete-popup-confirm-button-confirm').text();

	success_title = $('#delete-popup-confirm-success-title').text();
	success_note = $('#delete-popup-confirm-success-title-note').text();
	success_n = $('#delete-popup-confirm-success').text();

	Swal.fire({
	    title: title,
	    text: text,
	    icon: "warning",
	    showCancelButton: true,
	    confirmButtonText: confirmButtonText,
	    cancelButtonText: cancelButtonText
	}).then(function(result) {
	    if (result.value) {

	    	$('body').addClass('inprocess');
	    	apply_loader();
	    	$.ajax(
	    	{
	    		url: url+'?uids='+uids+'&account='+account,
	    		success: function(data)
	    		{
	    			response = JSON.parse(data);
	    			remove_loader();
	    			location.reload();
	    			
	    		},
	    		error: function(data)
	    		{
	    			$('body').removeClass('inprocess');
	    			remove_loader();
	    		}
	    	});
	    }
	});

	console.log(uids);
});





$(document).on("change","select[name=hawala_status_type]",function()
{
	value = $("select[name=hawala_status_type] option:selected").val();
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
	type = $("select[name=exchange_type] option:selected").val();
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


$(document).on('click','.transit-hwala-transfer-btn',function(e)
{
	e.preventDefault();
	uid = $(this).attr('data-uid');
	url = app_url()+'/recieved_hawala/transit_to_account_hawala_number/'+uid;
	apply_loader();

	$.ajax(
	{
		url: url,
		success: function(data)
		{
			response = JSON.parse(data);
			if(response.status == 'success')
			{
				$('input[name=hawala_uid]').val(uid);
				$('input[name=channel_hawala_number]').val(response.hawala_number);
				$('#channel_hawala_info_div').html(response.info_html);
				remove_loader();
				$('#transit-transfer-popup').modal('show');
			}
		}
	});
});

$(document).on('click','.branch-hwala-transfer-btn',function(e)
{
	e.preventDefault();
	uid = $(this).attr('data-uid');
	$('input[name=t_uid]').val(uid);
	$('#hawala-branch-transfer-popup').modal('show');
});

$(document).on('change','.hawala-branch-transfer-account',function(e)
{
	uid = $('#hawala-branch-transfer-form select[name=branch] option:selected').val();
	if(uid != '' && uid != null)
	{
		url = app_url()+'/sent_hawala/branch-transfer-hawala-number/'+uid;
		apply_loader();
		$.ajax(
		{
			url: url,
			success: function(data)
			{
				response = JSON.parse(data);
				if(response.status == 'success')
				{
					$('.hawala-branch-transfer-number').val(response.hawala);
					remove_loader();
				}
			}
		});
	}
	else
	{
		$('.hawala-branch-transfer-number').val('');
	}

});



$(document).on('click','.sent-hawala-info-btn',function(e)
{
	e.preventDefault();
	uid = $(this).attr('data-uid');

	url = app_url()+'/sent_hawala/channel_hawala_info/'+uid;
	apply_loader();

	$.ajax(
	{
		url: url,
		success: function(data)
		{
			response = JSON.parse(data);
			if(response.status == 'success')
			{
				$('#channel_sent_hawala_info_div').html(response.info_html);
				remove_loader();
				$('#sent-hawala-info-popup').modal('show');
			}
		}
	});


	console.log(uid);
});



// sent hawala mulitple script

$(document).on("change","#sent-hawala-mulitple-entries-form select[name=hawala_is_rate]",function()
{
	// value = $(this).val();
	value = $('#sent-hawala-mulitple-entries-form select[name=hawala_is_rate] option:selected').val();
	if(value == 'exchange')
	{
		$('.sent-hawala-exchange-columns').removeClass('display-none');
	}
	else
	{
		$('.sent-hawala-exchange-columns').addClass('display-none');
	}
});


$(document).on("change", "#sent-hawala-mulitple-entries-form select[name=sent_hawala_type]",function()
{
	// value = $(this).val();
	value = $("#sent-hawala-mulitple-entries-form [name=sent_hawala_type] option:selected").val();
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
				$('#sent-hawala-mulitple-entries-form select[name=from_account]').html(response.html);
				$('#sent-hawala-mulitple-entries-form select[name=from_account]').trigger('change.select2');
				remove_loader();
			}
		}
	});

});


$(document).on('change','#sent-hawala-mulitple-entries-form select[name=sent_hawala_calculation_type]',function()
{
	calculate_sent_hawala_received_amount_multiple();
});


function calculate_sent_hawala_received_amount_multiple()
{
	amount = refine_number($('#sent-hawala-mulitple-entries-form input[name=send_amount]').val());
	rate = refine_number($('#sent-hawala-mulitple-entries-form input[name=rate]').val());
	formula = $('#sent-hawala-mulitple-entries-form select[name=sent_hawala_calculation_type] option:selected').val();
	type = $('#sent-hawala-mulitple-entries-form select[name=hawala_is_rate] option:selected').val();
	if(type == 'simple')
	{
		received_amount = amount;
	}
	else
	{
		if(formula == 'multiply')
		{
			received_amount = amount * rate;
		}
		else
		{
			if(rate == 0){rate = 1;}
			received_amount = amount / rate;
		}
	}
	

	$('#sent-hawala-mulitple-entries-form input[name=recieved_amount]').val(received_amount);
}

$(document).on('change','#sent-hawala-mulitple-entries-form select[name=send_currency], #sent-hawala-mulitple-entries-form select[name=recieved_currency]',function()
{
	sent_hawala_currencies_checker_multiple($(this));
});

$(document).on('change','#sent-hawala-mulitple-entries-form select[name=hawala_is_rate]',function()
{
	sent_hawala_currencies_checker_multiple($("#sent-hawala-mulitple-entries-form select[name=recieved_currency]"));
	calculate_sent_hawala_received_amount_multiple();
});

function sent_hawala_currencies_checker_multiple(pointer_obj)
{
	send_currency = $("#sent-hawala-mulitple-entries-form select[name=send_currency] option:selected").val();
	recieved_currency = $("#sent-hawala-mulitple-entries-form select[name=recieved_currency] option:selected").val();
	type = $("#sent-hawala-mulitple-entries-form select[name=hawala_is_rate] option:selected").val();

	text_show = $('#currencies-popup-confirm-title').text();
	cancelButtonText = $('#currencies-popup-confirm-button-cancel').text();
	confirmButtonText = $('#currencies-popup-confirm-button-confirm').text();

	if(type == 'exchange')
	{
		if(recieved_currency != '' && send_currency != '')
		{
			if(recieved_currency == send_currency)
			{
				Swal.fire({
				    title: "Error",
				    text: text_show,
				    icon: "warning",
				    showCancelButton: true,
				    confirmButtonText: confirmButtonText,
				    cancelButtonText: cancelButtonText
				});

				// $(".sent-hwala-currency-send").val('').trigger('change.select2');
				pointer_obj.val('').trigger('change.select2');
			}
		}
	}
	else
	{
		$("#sent-hawala-mulitple-entries-form select[name=recieved_currency]").val(send_currency).trigger('change.select2');
	}
}


$(document).on('keyup','#sent-hawala-mulitple-entries-form input[name=rate]',function()
{
	calculate_sent_hawala_received_amount_multiple();
});

$(document).on('keyup','#sent-hawala-mulitple-entries-form input[name=send_amount]',function()
{
	calculate_sent_hawala_received_amount_multiple();
});

$(document).on('change','#sent-hawala-mulitple-entries-form select[name=sent_hawala_calculation_type]',function()
{
	calculate_sent_hawala_received_amount_multiple();
});


function calculate_sent_hawala_received_amount_multiple()
{
	amount = refine_number($('#sent-hawala-mulitple-entries-form input[name=send_amount]').val());
	rate = refine_number($('#sent-hawala-mulitple-entries-form input[name=rate]').val());
	formula = $('#sent-hawala-mulitple-entries-form select[name=sent_hawala_calculation_type] option:selected').val();
	type = $('#sent-hawala-mulitple-entries-form select[name=hawala_is_rate] option:selected').val();
	if(type == 'simple')
	{
		received_amount = amount;
	}
	else
	{
		if(formula == 'multiply')
		{
			received_amount = amount * rate;
		}
		else
		{
			if(rate == 0){rate = 1;}
			received_amount = amount / rate;
		}
	}
	

	$('#sent-hawala-mulitple-entries-form input[name=recieved_amount]').val(received_amount);
}


$(document).on('submit','#sent-hawala-mulitple-entries-form',function(e)
{
	e.preventDefault();

	hawala_is_rate = $('#sent-hawala-mulitple-entries-form select[name=hawala_is_rate] option:selected').val();
	sent_hawala_type = $('#sent-hawala-mulitple-entries-form select[name=sent_hawala_type] option:selected').val();
	sent_hawala_date = $('#sent-hawala-mulitple-entries-form input[name=sent_hawala_date]').val();
	hawala_num = $('#sent-hawala-mulitple-entries-form input[name=hawala_num]').val();
	send_currency = $('#sent-hawala-mulitple-entries-form select[name=send_currency] option:selected').val();
	send_currency_name = $('#sent-hawala-mulitple-entries-form select[name=send_currency] option:selected').text();
	send_amount = $('#sent-hawala-mulitple-entries-form input[name=send_amount]').val();
	from_account = $('#sent-hawala-mulitple-entries-form select[name=from_account] option:selected').val();
	from_account_name = $('#sent-hawala-mulitple-entries-form select[name=from_account] option:selected').text();
	credit_commission_currency = $('#sent-hawala-mulitple-entries-form select[name=credit_commission_currency] option:selected').val();
	credit_commission_currency_name = $('#sent-hawala-mulitple-entries-form select[name=credit_commission_currency] option:selected').text();
	credit_commission = $('#sent-hawala-mulitple-entries-form input[name=credit_commission]').val();
	province = $('#sent-hawala-mulitple-entries-form input[name=province]').val();
	description = $('#sent-hawala-mulitple-entries-form input[name=description]').val();
	sender_name = $('#sent-hawala-mulitple-entries-form input[name=sender_name]').val();
	reciever_name = $('#sent-hawala-mulitple-entries-form input[name=reciever_name]').val();
	recieved_currency = $('#sent-hawala-mulitple-entries-form select[name=recieved_currency] option:selected').val();
	recieved_currency_name = $('#sent-hawala-mulitple-entries-form select[name=recieved_currency] option:selected').text();
	recieved_amount = $('#sent-hawala-mulitple-entries-form input[name=recieved_amount]').val();
	rate = $('#sent-hawala-mulitple-entries-form input[name=rate]').val();
	sent_hawala_calculation_type = $('#sent-hawala-mulitple-entries-form select[name=sent_hawala_calculation_type] option:selected').val();
	sent_hawala_calculation_type_name = $('#sent-hawala-mulitple-entries-form select[name=sent_hawala_calculation_type] option:selected').text();
	to_account = $('#sent-hawala-mulitple-entries-form select[name=to_account] option:selected').val();
	to_account_name = $('#sent-hawala-mulitple-entries-form select[name=to_account] option:selected').text();
	debit_commission_currency = $('#sent-hawala-mulitple-entries-form select[name=debit_commission_currency] option:selected').val();
	debit_commission_currency_name = $('#sent-hawala-mulitple-entries-form select[name=debit_commission_currency] option:selected').text();
	debit_commission = $('#sent-hawala-mulitple-entries-form input[name=debit_commission]').val();

	if(hawala_is_rate == 'simple'){rate = 1;}

	if(debit_commission_currency == ''){debit_commission_currency_name = '';}
	if(credit_commission_currency == ''){credit_commission_currency_name = '';}

	system_hawala_type = $('#data-system-hawala-type').text();
	if(system_hawala_type == 'account')
	{
		row_class = to_account;
	}
	else
	{
		row_class = to_account+send_currency;
	}

	html_snippet = '<tr class="sent-hawala-appended-row data-row-account-'+row_class+'">';
		
		html_snippet += '<td>';
			html_snippet += '<span>'+sent_hawala_date+'</span>';
			html_snippet += '<input type="hidden" name="sent_hawala_date[]" value="'+sent_hawala_date+'">';
			html_snippet += '<input type="hidden" name="hawala_is_rate[]" value="'+hawala_is_rate+'">';
			html_snippet += '<input type="hidden" name="sent_hawala_type[]" value="'+sent_hawala_type+'">';
			html_snippet += '<input type="hidden" name="province[]" value="'+province+'">';
			html_snippet += '<input type="hidden" name="description[]" value="'+description+'">';
		html_snippet += '</td>';

		html_snippet += '<td class="sent-hawala-appended-hawala-number-td">';
			html_snippet += '<input type="text" class="sent-hawala-appended-hawala-number-input" style="width: 60px;" name="hawala_num[]" value="'+hawala_num+'">';
		html_snippet += '</td>';

		html_snippet += '<td>';
			html_snippet += '<input type="text" style="width: 100px;" name="sender_name[]" value="'+sender_name+'">';
		html_snippet += '</td>';

		html_snippet += '<td>';
			html_snippet += '<input type="text" style="width: 100px;" name="reciever_name[]" value="'+reciever_name+'">';
		html_snippet += '</td>';

		html_snippet += '<td>';
			html_snippet += '<span>'+send_currency_name+' '+send_amount+'</span>';
			html_snippet += '<input type="hidden" name="send_currency[]" value="'+send_currency+'">';
			html_snippet += '<input type="hidden" name="send_amount[]" value="'+send_amount+'">';
		html_snippet += '</td>';

		html_snippet += '<td>';
			html_snippet += '<span>'+rate+'</span>';
			html_snippet += '<input type="hidden" name="rate[]" value="'+rate+'">';
			html_snippet += '<input type="hidden" name="sent_hawala_calculation_type[]" value="'+sent_hawala_calculation_type+'">';
		html_snippet += '</td>';

		html_snippet += '<td>';
			html_snippet += '<span>'+recieved_currency_name+' '+recieved_amount+'</span>';
			html_snippet += '<input type="hidden" name="recieved_currency[]" value="'+recieved_currency+'">';
			html_snippet += '<input type="hidden" name="recieved_amount[]" value="'+recieved_amount+'">';
		html_snippet += '</td>';

		html_snippet += '<td>';
			html_snippet += '<span>'+from_account_name+'</span>';
			html_snippet += '<input type="hidden" name="from_account[]" value="'+from_account+'">';
		html_snippet += '</td>';

		html_snippet += '<td>';
			html_snippet += '<span>'+to_account_name+'</span>';
			html_snippet += '<input type="hidden" name="to_account[]" value="'+to_account+'">';
		html_snippet += '</td>';

		html_snippet += '<td>';
			html_snippet += '<span>'+debit_commission_currency_name+' '+debit_commission+'</span>';
			html_snippet += '<input type="hidden" name="debit_commission_currency[]" value="'+debit_commission_currency+'">';
			html_snippet += '<input type="hidden" name="debit_commission[]" value="'+debit_commission+'">';
		html_snippet += '</td>';

		html_snippet += '<td>';
			html_snippet += '<span>'+credit_commission_currency_name+' '+credit_commission+'</span>';
			html_snippet += '<input type="hidden" name="credit_commission_currency[]" value="'+credit_commission_currency+'">';
			html_snippet += '<input type="hidden" name="credit_commission[]" value="'+credit_commission+'">';
		html_snippet += '</td>';

		html_snippet += '<td>';
			html_snippet += '<input type="file" style="width: 100px;" name="hawala_doc[]">';
		html_snippet += '</td>';

		html_snippet += '<td style="width: 40px;" class="table-action-td"><a class="btn btn-outline bg-danger border-danger text-danger-800 btn-icon sent-hawala-appended-row-del-trigger" href="javascript:void(0);"><i style="color: #fff !important;" class="fa fa-trash"></i></a></td>';

	html_snippet += '</tr>';

	$('#sent-hawala-append-tbody').append(html_snippet);
	$('#sent-hawala-mulitple-entries-form').trigger("reset");

	company_account = $('#data-company-account').text();
	$('.custom-from-sent').addClass('pointer-none');
	$('#sent-hawala-mulitple-entries-form select[name=from_account]').val(company_account).trigger('change.select2');
	$('#sent-hawala-mulitple-entries-form select[name=sent_hawala_type]').val('sent_hawala_cash').trigger('change.select2');
	$('#sent-hawala-mulitple-entries-form select[name=hawala_is_rate]').val('simple').trigger('change.select2');
	$('#sent-hawala-mulitple-entries-form select[name=sent_hawala_calculation_type]').val('multiply_sent_hawala').trigger('change.select2');
	$('.sent-hawala-exchange-columns').addClass('display-none');
	$('#sent-hawala-mulitple-entries-form select[name=hawala_is_rate]').val('simple').trigger('change.select2');
	$('#sent-hawala-mulitple-entries-form select[name=sent_hawala_type]').val('sent_hawala_cash').trigger('change.select2');
	$('#sent-hawala-mulitple-entries-form select[name=send_currency]').val('').trigger('change.select2');
	$('#sent-hawala-mulitple-entries-form select[name=recieved_currency]').val('').trigger('change.select2');
	$('#sent-hawala-mulitple-entries-form select[name=to_account]').val('').trigger('change.select2');
	$('#sent-hawala-mulitple-entries-form select[name=debit_commission_currency]').val('').trigger('change.select2');
	$('#sent-hawala-mulitple-entries-form select[name=credit_commission_currency]').val('').trigger('change.select2');

});

$(document).on('click','.sent-hawala-appended-row-del-trigger',function()
{
	$(this).closest('tr').remove();
});


// sent hawala mulitple script

$(document).on("change","#sent-hawala-form select[name=from_account], #sent-hawala-form select[name=to_account]",  function()
{
	set_sent_hawala_number();
	sent_hawala_customer_balance();
});

$(document).on("change","#sent-hawala-mulitple-entries-form select[name=from_account], #sent-hawala-mulitple-entries-form select[name=to_account]",  function()
{
	set_sent_hawala_number_multiple();
	sent_hawala_customer_balance();
});

$(document).on("change","#sent-hawala-mulitple-entries-form select[name=send_currency], #sent-hawala-mulitple-entries-form select[name=recieved_currency]",  function()
{
	set_sent_hawala_number_multiple();
	sent_hawala_customer_balance();
});

$(document).on("change","#sent-hawala-form select[name=send_currency], #sent-hawala-form select[name=recieved_currency]",  function()
{
	sent_hawala_customer_balance();
});

$(document).on("change","#sent_hwala_from_account",  function()
{
	set_sent_hawala_from_account_verify_url();
});

$(document).on("change","#sent_hawala_to_account",  function()
{
	set_sent_hawala_to_account_verify_url();
});

function set_sent_hawala_from_account_verify_url()
{
	uid = $("#sent_hwala_from_account option:selected").val();
	if(uid != '')
	{
		url = app_url()+'/fingerscript/verification.php?user_id='+uid;
		base_url = btoa(url);
		base_url = 'finspot:FingerspotVer;'+base_url;
		$(".sent-hawala-from-finger-scan-btn").attr('href',base_url);
	}
	else
	{
		$(".sent-hawala-from-finger-scan-btn").attr('href','javascript:void(0)');
	}
}

function set_sent_hawala_to_account_verify_url()
{
	uid = $("#sent_hawala_to_account option:selected").val();
	if(uid != '')
	{
		url = app_url()+'/fingerscript/verification.php?user_id='+uid;
		base_url = btoa(url);
		base_url = 'finspot:FingerspotVer;'+base_url;
		$(".sent-hawala-to-finger-scan-btn").attr('href',base_url);
	}
	else
	{
		$(".sent-hawala-to-finger-scan-btn").attr('href','javascript:void(0)');
	}
}


function sent_hawala_customer_balance()
{
	purchase_currency = $("#sent-hawala-form select[name=send_currency] option:selected").val();
	sale_currency = $("#sent-hawala-form select[name=recieved_currency] option:selected").val();
	purchase_account = $("#sent-hawala-form select[name=from_account] option:selected").val();
	sale_account = $("#sent-hawala-form select[name=to] option:selected").val();
	
	$.ajax(
	{
		url: app_url()+'/settings/custome_balance?purchase_account='+purchase_account+'&purchase_currency='+purchase_currency+'&sale_account='+sale_account+'&sale_currency='+sale_currency,
		success: function(data)
		{
			response = JSON.parse(data);
			$("#sent_hawala_purchase_account_span").val(response.purchase_balance_text);
			$("#sent_hawala_sale_account_span").val(response.sale_balance_text);
			if(parseFloat(response.purchase_balance_text) < 0)
			{
				$('#sent_hawala_purchase_account_span').css('color','red');
			}
			else
			{
				$('#sent_hawala_purchase_account_span').css('color','black');
			}
			
			if(parseFloat(response.sale_balance_text) < 0)
			{
				$('#sent_hawala_sale_account_span').css('color','red');
			}
			else
			{
				$('#sent_hawala_sale_account_span').css('color','black');
			}
		}
	});
}

function sent_hawala_currency_amounts()
{
	purchase_currency = $("#sent_hawala_send_currency option:selected").val();
	sale_currency = $("#sent_hawala_recieved_currency option:selected").val();
	// hawala_is_rate = $("input[name=hawala_is_rate]:checked").val();
	hawala_is_rate = $("select[name=hawala_is_rate] option:selected").val();
	if(purchase_currency == sale_currency)
	{
		sale_amount = $("#sent-hawala-form input[name=send_amount]").val();
		$("#sent-hawala-form input[name=recieved_amount]").val(round_decimels_no_format(sale_amount));
	}
	else
	{
		if(hawala_is_rate == 'exchange')
		{
			calculate_sent_hawala_amount();
		}
		else
		{
			sale_amount = $("#sent-hawala-form input[name=send_amount]").val();
			$("#sent-hawala-form input[name=recieved_amount]").val(round_decimels_no_format(sale_amount));
		}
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

	text_show = $('#accounts-popup-confirm-title').text();
	cancelButtonText = $('#accounts-popup-confirm-button-cancel').text();
	confirmButtonText = $('#accounts-popup-confirm-button-confirm').text();
	
	if(type == 'account_exchange')
	{
		if(purchase_account == sale_account)
		{
			Swal.fire({
			    title: "Error",
			    text: text_show,
			    icon: "warning",
			    showCancelButton: true,
			    confirmButtonText: confirmButtonText,
			    cancelButtonText: cancelButtonText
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

	text_show = $('#accounts-popup-confirm-title').text();
	cancelButtonText = $('#accounts-popup-confirm-button-cancel').text();
	confirmButtonText = $('#accounts-popup-confirm-button-confirm').text();

	if(transaction_to_account == transaction_from_account)
	{
		Swal.fire({
		    title: "Error",
		    text: text_show,
		    icon: "warning",
		    confirmButtonText: confirmButtonText,
			cancelButtonText: cancelButtonText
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
	text_show = $('#accounts-popup-confirm-title').text();
	cancelButtonText = $('#accounts-popup-confirm-button-cancel').text();
	confirmButtonText = $('#accounts-popup-confirm-button-confirm').text();

	if(sent_hwala_from_account == sent_hawala_to_account)
	{
		Swal.fire({
		    title: "Error",
		    text: text_show,
		    icon: "warning",
		    showCancelButton: true,
		    confirmButtonText: confirmButtonText,
		    cancelButtonText: cancelButtonText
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
	text_show = $('#accounts-popup-confirm-title').text();
	cancelButtonText = $('#accounts-popup-confirm-button-cancel').text();
	confirmButtonText = $('#accounts-popup-confirm-button-confirm').text();

	if(recieved_hawala_from_account == recieved_hawala_to_account)
	{
		Swal.fire({
		    title: "Error",
		    text: text_show,
		    icon: "warning",
		    showCancelButton: true,
		    confirmButtonText: confirmButtonText,
		    cancelButtonText: cancelButtonText
		});
		$(pointer).val('').trigger('change.select2');
	}
}

$(document).on('change','.sent-hwala-currency-received, .sent-hwala-currency-send', function()
{
	check_sent_hawala_currencies($(this));
});

function check_sent_hawala_currencies(pointer)
{
	parent = pointer.closest('.sent-hwala-exchange-rate-row');
	received_currency = $(".sent-hwala-currency-received option:selected").val();
	// send_currency = $(".sent-hwala-currency-send option:selected").val();
	send_currency = parent.find('.sent-hwala-currency-send').find(":selected").val();
	
	
	text_show = $('#currencies-popup-confirm-title').text();
	cancelButtonText = $('#currencies-popup-confirm-button-cancel').text();
	confirmButtonText = $('#currencies-popup-confirm-button-confirm').text();

	if(received_currency != '' && send_currency != '')
	{
		if(received_currency == send_currency)
		{
			Swal.fire({
			    title: "Error",
			    text: text_show,
			    icon: "warning",
			    showCancelButton: true,
			    confirmButtonText: confirmButtonText,
			    cancelButtonText: cancelButtonText
			});

			// $(".sent-hwala-currency-send").val('').trigger('change.select2');
			parent.find('.sent-hwala-currency-send').val('').trigger('change.select2');
		}
	}
}

function set_sent_hawala_number_multiple()
{
	hawala_number = 0;
	account = $("#sent-hawala-mulitple-entries-form select[name=to_account] option:selected").val();
	currency = $("#sent-hawala-mulitple-entries-form select[name=send_currency] option:selected").val();

	system_hawala_type = $('#data-system-hawala-type').text();
	if(system_hawala_type == 'account')
	{
		row_class = account;
	}
	else
	{
		row_class = account+currency;
	}	

	account_row = $("#sent-hawala-append-tbody .data-row-account-"+row_class+"").last();
	if(account_row.length > 0)
	{
		hawala_number = refine_number(account_row.find('.sent-hawala-appended-hawala-number-td').find('input').val()) + 1;
		$(".sent_hawala_elm_input").val(hawala_number);
	}
	else
	{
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
}

function set_sent_hawala_number()
{
	type = $("#sent-hawala-form select[name=hawala_is_rate] option:selected").val();
	account = $("#sent-hawala-form select[name=to_account] option:selected").val();
	edit_account = $("#sent-hawala-form input[name=edit_to_account]").val();
	edit_send_currency = $("#sent-hawala-form input[name=edit_send_currency]").val();
	edit_hawala = $("#sent-hawala-form input[name=edit_hawala_number]").val();
	currency = $("#sent-hawala-form select[name=send_currency] option:selected").val();	
	system_hawala_type = $('#data-system-hawala-type').text();

	if(system_hawala_type == 'account')
	{
		if(edit_account == account)
		{
			$(".sent_hawala_elm_input").val(edit_hawala);
		}
		else
		{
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
	}
	else
	{
		if(edit_account == account && edit_send_currency == currency)
		{
			$(".sent_hawala_elm_input").val(edit_hawala);
		}
		else
		{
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
	}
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
	type = $("select[name=rec_hawala_is_rate] option:selected").val();
	if(type == 'exchange')
	{
		calculate_rec_hawala_amount();
	}
	else
	{
		if(purchase_currency == sale_currency)
		{
			// $("#recieved-hawala-status-form input[name=send_amount]").val(round_decimels_no_format(amount));
		}
		else
		{
			// $("#recieved-hawala-status-form input[name=send_amount]").val('');
		}
	}
	
}

function rec_hawala_status_currency_check()
{
	purchase_currency = $("#recieved-hawala-status-form input[name=status_rec_currency]").val();
	sale_currency = $(".rec_hawala_status_currency option:selected").val();
	type = $("select[name=rec_hawala_is_rate] option:selected").val();

	text_show = $('#currencies-popup-confirm-title').text();
	cancelButtonText = $('#currencies-popup-confirm-button-cancel').text();
	confirmButtonText = $('#currencies-popup-confirm-button-confirm').text();

	if(type == 'exchange')
	{
		if(purchase_currency == sale_currency)
		{
			if(purchase_currency == sale_currency)
			{
				Swal.fire({
				    title: "Error",
				    text: text_show,
				    icon: "warning",
				    showCancelButton: true,
				    confirmButtonText: confirmButtonText,
				    cancelButtonText: cancelButtonText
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
	// purchase_currency = $("#recieved_hawala_currency").val();
	// sale_currency = $("#recieved_hawala_currency").val();
	// purchase_account = $("#recieved_hawala_from_account").val();
	// sale_account = $("#recieved_hawala_to_account").val();

	// $.ajax(
	// {
	// 	url: app_url()+'/settings/custome_balance?purchase_account='+purchase_account+'&purchase_currency='+purchase_currency+'&sale_account='+sale_account+'&sale_currency='+sale_currency,
	// 	success: function(data)
	// 	{
	// 		response = JSON.parse(data);
	// 		$("#recieved_hawala_purchase_account_span").html(response.purchase_balance);
	// 		$("#recieved_hawala_sale_account_span").html(response.sale_balance);
	// 	}
	// });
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

$(document).on("change","#journal_currency, #journal_paid_currency, #journal_recieved_currency, .journal_account",  function()
{
	journal_customer_balance();
});

$(document).on("change","#journal_paid_currency,#journal_recieved_currency", function(e)
{
	// type = $("input[name=journal_type]:checked").val();
	type = $('select[name=journal_type] option:selected').val();

	text_show = $('#currencies-popup-confirm-title').text();
	cancelButtonText = $('#currencies-popup-confirm-button-cancel').text();
	confirmButtonText = $('#currencies-popup-confirm-button-confirm').text();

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
				    text: text_show,
				    icon: "warning",
				    showCancelButton: true,
				    confirmButtonText: confirmButtonText,
				    cancelButtonText: cancelButtonText
				});
				$(this).val('').trigger('change.select2');
			}
		}
	}
});

$(document).on("change","#journal_paid_currency_edit,#journal_recieved_currency_edit", function(e)
{
	// type = $("input[name=journal_type]:checked").val();
	type = $('select[name=journal_type] option:selected').val();
	text_show = $('#currencies-popup-confirm-title').text();
	cancelButtonText = $('#currencies-popup-confirm-button-cancel').text();
	confirmButtonText = $('#currencies-popup-confirm-button-confirm').text();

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
				    text: text_show,
				    icon: "warning",
				    showCancelButton: true,
				    confirmButtonText: confirmButtonText,
				    cancelButtonText: cancelButtonText
				});
				$(this).val('').trigger('change.select2');
			}
		}
	}
});

$(document).on("change","#journal_recieved_currency_credit,#journal_paid_currency_credit", function(e)
{
	// type = $("input[name=journal_type]:checked").val();
	type = $('select[name=journal_type] option:selected').val();

	text_show = $('#currencies-popup-confirm-title').text();
	cancelButtonText = $('#currencies-popup-confirm-button-cancel').text();
	confirmButtonText = $('#currencies-popup-confirm-button-confirm').text();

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
				    text: text_show,
				    icon: "warning",
				    showCancelButton: true,
				    confirmButtonText: confirmButtonText,
				    cancelButtonText: cancelButtonText
				});
				$(this).val('').trigger('change.select2');
			}
		}
	}
});

$(document).on("change","#journal_recieved_currency_credit_edit,#journal_paid_currency_credit_edit", function(e)
{
	// type = $("input[name=journal_type]:checked").val();
	type = $('select[name=journal_type] option:selected').val();

	text_show = $('#currencies-popup-confirm-title').text();
	cancelButtonText = $('#currencies-popup-confirm-button-cancel').text();
	confirmButtonText = $('#currencies-popup-confirm-button-confirm').text();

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
				    text: text_show,
				    icon: "warning",
				    showCancelButton: true,
				    confirmButtonText: confirmButtonText,
				    cancelButtonText: cancelButtonText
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

	text_show = $('#currencies-popup-confirm-title').text();
	cancelButtonText = $('#currencies-popup-confirm-button-cancel').text();
	confirmButtonText = $('#currencies-popup-confirm-button-confirm').text();

	console.log(text_show);
	console.log(cancelButtonText);
	console.log(confirmButtonText);

	if(paid_currency != '' || rec_currency != '')
	{
		if(paid_currency == rec_currency)
		{
			Swal.fire({
			    title: "Error",
			    text: text_show,
			    icon: "warning",
			    showCancelButton: true,
			    confirmButtonText: confirmButtonText,
			    cancelButtonText: cancelButtonText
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

	text_show = $('#currencies-popup-confirm-title').text();
	cancelButtonText = $('#currencies-popup-confirm-button-cancel').text();
	confirmButtonText = $('#currencies-popup-confirm-button-confirm').text();


	if(paid_currency != '' || rec_currency != '')
	{
		if(paid_currency == rec_currency)
		{
			Swal.fire({
			    title: "Error",
			    text: text_show,
			    icon: "warning",
			    showCancelButton: true,
			    confirmButtonText: confirmButtonText,
			    cancelButtonText: cancelButtonText
			});
			$(this).val('').trigger('change.select2');
		}
	}
});

$(document).on("change","#exchange_purchase_account,#exchange_sale_account", function(e)
{
	purchase_account = $("#exchange_purchase_account").val();
	sale_account = $("#exchange_sale_account").val();
	text_show = $('#accounts-popup-confirm-title').text();
	cancelButtonText = $('#accounts-popup-confirm-button-cancel').text();
	confirmButtonText = $('#accounts-popup-confirm-button-confirm').text();
	console.log(text_show);
	console.log(text_show);
	console.log(cancelButtonText);
	console.log(confirmButtonText);
	if(purchase_account != '' || sale_account != '')
	{
		if(purchase_account == sale_account)
		{
			Swal.fire({
			    title: "Error",
			    text: text_show,
			    icon: "warning",
			    showCancelButton: true,
			    confirmButtonText: confirmButtonText,
			    cancelButtonText: cancelButtonText
			});
			$(this).val('').trigger('change.select2');
		}
	}
});

$(document).on("change","#exchange_purchase_account_edit,#exchange_sale_account_edit", function(e)
{
	purchase_account = $("#exchange_purchase_account_edit").val();
	sale_account = $("#exchange_sale_account_edit").val();

	text_show = $('#accounts-popup-confirm-title').text();
	cancelButtonText = $('#accounts-popup-confirm-button-cancel').text();
	confirmButtonText = $('#accounts-popup-confirm-button-confirm').text();
	if(purchase_account != '' || sale_account != '')
	{
		if(purchase_account == sale_account)
		{
			Swal.fire({
			    title: "Error",
			    text: text_show,
			    icon: "warning",
			    showCancelButton: true,
			    confirmButtonText: confirmButtonText,
			    cancelButtonText: cancelButtonText
			});
			$(this).val('').trigger('change.select2');
		}
	}
});

$(document).on("keyup","#journal_currency, #journal_paid_currency, #journal_recieved_currency, .journal_account",  function()
{
	journal_customer_balance();
});
function journal_customer_balance()
{
	// type = $("input[name=journal_type]:checked").val();
	// type = $('select[name=journal_type] option:selected').val();
	type = $('input[name=journal_type]').val();
	if(type == 'simple')
	{
		purchase_currency = $("#journal_currency").val();
	}
	else
	{
		purchase_currency = $("#journal_paid_currency").val();
	}
	sale_currency = $("#journal_recieved_currency").val();
	purchase_account = $(".journal_account").val();
	sale_account = $(".journal_account").val();

	console.log(purchase_account);
	console.log(sale_account);
	console.log(sale_currency);
	console.log(purchase_currency);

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

$(document).on("change","select[name=rec_hawala_calculation_type], select[name=rec_hawala_is_rate]",function()
{
	calculate_rec_hawala_amount();
});
$(document).on("keyup",".rec_hawala_rate, .rec_hawala_rec_amount", function()
{
	calculate_rec_hawala_amount();
});

function calculate_rec_hawala_amount()
{
	formula = $("select[name=rec_hawala_calculation_type] option:selected").val();
	type = $("select[name=rec_hawala_is_rate] option:selected").val();
	rate = refine_number($(".rec_hawala_rate").val());
	amount = refine_number($(".rec_hawala_rec_amount").val());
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
		console.log(amount);
		console.log(type);
		console.log(total);
		$(".rec_hawala_send_amount").val(round_decimels_no_format(total));
	}
	else
	{
		rec_hawala_currency_amounts();
	}
}

$(document).on("change", "select[name=sent_hawala_type]",function()
{
	// value = $(this).val();
	value = $("[name=sent_hawala_type] option:selected").val();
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
				$('#sent-hawala-form select[name=from_account]').html(response.html);
				$('#sent-hawala-form select[name=from_account]').trigger('change.select2');
				remove_loader();
			}
		}
	});

});

$(document).on("change","#sent-hawala-form select[name=hawala_is_rate]",function()
{
	// value = $(this).val();
	value = $('#sent-hawala-form select[name=hawala_is_rate] option:selected').val();
	if(value == 'exchange')
	{
		$('.sent-hawala-exchange-columns').removeClass('display-none');
		// $('.simple-sent-hawala-row').addClass('display-none');
	}
	else
	{
		$('.sent-hawala-exchange-columns').addClass('display-none');
		// $('.simple-sent-hawala-row').removeClass('display-none');
	}

	// $("#sent-hawala-form").find('label.error').remove();
});

$(document).on("change","select[name=hawala_is_rate]",function()
{
	// value = $(this).val();
	value = $('select[name=hawala_is_rate] option:selected').val();
	if(value == 'exchange')
	{
		$(".hawala_simple_type_row").css("display","none");
		$(".hawala_exchange_type_row").css("display","flex");
		// $(".sent_hawala_rec_amount").prop("readonly", true);
		// $(".sent_hawala_rec_amount").val("");
	}
	else
	{
		$(".hawala_exchange_type_row").css("display","none");
		$(".hawala_simple_type_row").css("display","flex");
		// $(".sent_hawala_rec_amount").prop("readonly", true);
		// $(".sent_hawala_rec_amount").val("");
	}
});

$(document).on('keyup','#sent-hawala-form input[name=rate]',function()
{
	calculate_sent_hawala_received_amount();
});

$(document).on('keyup','#sent-hawala-form input[name=send_amount]',function()
{
	calculate_sent_hawala_received_amount();
});

$(document).on('change','#sent-hawala-form select[name=sent_hawala_calculation_type]',function()
{
	calculate_sent_hawala_received_amount();
});


function calculate_sent_hawala_received_amount()
{
	amount = refine_number($('#sent-hawala-form input[name=send_amount]').val());
	rate = refine_number($('#sent-hawala-form input[name=rate]').val());
	formula = $('#sent-hawala-form select[name=sent_hawala_calculation_type] option:selected').val();
	type = $('#sent-hawala-form select[name=hawala_is_rate] option:selected').val();
	if(type == 'simple')
	{
		received_amount = amount;
	}
	else
	{
		if(formula == 'multiply')
		{
			received_amount = amount * rate;
		}
		else
		{
			if(rate == 0){rate = 1;}
			received_amount = amount / rate;
		}
	}
	

	$('#sent-hawala-form input[name=recieved_amount]').val(received_amount);
}

$(document).on('change','#sent-hawala-form select[name=send_currency], #sent-hawala-form select[name=recieved_currency]',function()
{
	sent_hawala_currencies_checker($(this));
});

function sent_hawala_currencies_checker(pointer_obj)
{
	send_currency = $("#sent-hawala-form select[name=send_currency] option:selected").val();
	recieved_currency = $("#sent-hawala-form select[name=recieved_currency] option:selected").val();
	type = $("#sent-hawala-form select[name=hawala_is_rate] option:selected").val();

	text_show = $('#currencies-popup-confirm-title').text();
	cancelButtonText = $('#currencies-popup-confirm-button-cancel').text();
	confirmButtonText = $('#currencies-popup-confirm-button-confirm').text();

	if(type == 'exchange')
	{
		if(recieved_currency != '' && send_currency != '')
		{
			if(recieved_currency == send_currency)
			{
				Swal.fire({
				    title: "Error",
				    text: text_show,
				    icon: "warning",
				    showCancelButton: true,
				    confirmButtonText: confirmButtonText,
				    cancelButtonText: cancelButtonText
				});

				// $(".sent-hwala-currency-send").val('').trigger('change.select2');
				pointer_obj.val('').trigger('change.select2');
			}
		}
	}
	else
	{
		$("#sent-hawala-form select[name=recieved_currency]").val(send_currency).trigger('change.select2');
	}
}

$(document).on("change","select[name=rec_hawala_is_rate]",function()
{
	value = $(this).val();
	if(value == 'exchange')
	{
		$(".rec_hawala_rate_row").css("display","flex");
		$(".rec_hawala_send_amount").prop("readonly", true);
		// $(".rec_hawala_send_amount").val("");
		rec_hawala_status_currency_check();
	}
	else
	{
		$(".rec_hawala_rate_row").css("display","none");
		$(".rec_hawala_send_amount").prop("readonly", false);
		// $(".rec_hawala_send_amount").val("");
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
	
	title = $('#balancesheet-hide-popup-confirm-title').text();
	text = $('#balancesheet-hide-popup-confirm-title-note').text();
	cancelButtonText = $('#balancesheet-hide-popup-confirm-button-cancel').text();
	confirmButtonText = $('#balancesheet-hide-popup-confirm-button-confirm').text();

	Swal.fire({
	    title: title,
	    text: text,
	    icon: "warning",
	    showCancelButton: true,
	    confirmButtonText: confirmButtonText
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
	
	title = $('#balancesheet-show-popup-confirm-title').text();
	text = $('#balancesheet-show-popup-confirm-title-note').text();
	cancelButtonText = $('#balancesheet-show-popup-confirm-button-cancel').text();
	confirmButtonText = $('#balancesheet-show-popup-confirm-button-confirm').text();

	Swal.fire({
	    title: title,
	    text: text,
	    icon: "warning",
	    showCancelButton: true,
	    confirmButtonText: confirmButtonText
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

	title = $('#balancesheet-show-all-popup-confirm-title').text();
	text = $('#balancesheet-show-all-popup-confirm-title-note').text();
	cancelButtonText = $('#balancesheet-show-all-popup-confirm-button-cancel').text();
	confirmButtonText = $('#balancesheet-show-all-popup-confirm-button-confirm').text();

	Swal.fire({
	    title: title,
	    text: text,
	    icon: "warning",
	    showCancelButton: true,
	    confirmButtonText: confirmButtonText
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
			remove_loader();
			response = $.trim(response);
			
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
	// journal_type = $("[name=journal_type]:checked").val();
	journal_type = $('[name=journal_type] option:selected').val();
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
	journal_type = $("#journal-form-multiple-entries [name=journal_type]").val();
	journal_date = $('#journal-form-multiple-entries [name=journal_date]').val();
	transaction_type = $('#journal-form-multiple-entries [name=transaction_type]').val();
	transaction_type_name = $("#journal-form-multiple-entries [name=transaction_type] option:selected").text();
	account = $('#journal-form-multiple-entries [name=account]').val();
	account_name = $('#journal-form-multiple-entries [name=account] option:selected').text();
	description = $('#journal-form-multiple-entries textarea[name="description"]').val();
	
	if($('#journal-form-multiple-entries [name=mashkok]').is(":checked"))
	{
		mashkok = 'yes';
	}
	else
	{
		mashkok = 'no';
	}

	if($('#journal-form-multiple-entries [name=comm]').is(":checked"))
	{
		comm = 'yes';
	}
	else
	{
		comm = 'no';
	}
	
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
		        html_snippet += '<input type="hidden" class="journal-multiple-journal-mashkok-input" name="mashkok[]" value="'+mashkok+'">';
		        html_snippet += '<input type="hidden" class="journal-multiple-journal-comm-input" name="comm[]" value="'+comm+'">';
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
		// calculation_type = $("#journal-form-multiple-entries [name=calculation_type]:checked").val();
		calculation_type = $("#journal-form-multiple-entries [name=calculation_type] option:selected").val();
		calculation_type_name = $("#journal-form-multiple-entries [name=calculation_type] option:selected").text();
		// calculation_type_name = $("#journal-form-multiple-entries [name=calculation_type]:checked").next('label').html();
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
			        html_snippet += '<input type="hidden" class="journal-multiple-journal-mashkok-input" name="mashkok[]" value="'+mashkok+'">';
			        html_snippet += '<input type="hidden" class="journal-multiple-journal-comm-input" name="comm[]" value="'+comm+'">';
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
			        html_snippet += '<input type="hidden" class="journal-multiple-journal-mashkok-input" name="mashkok[]" value="'+mashkok+'">';
			        html_snippet += '<input type="hidden" class="journal-multiple-journal-comm-input" name="comm[]" value="'+comm+'">';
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
	// $('#journal-form-multiple-entries').trigger("reset");
	// $(".customSelect").val('').trigger('change.select2');

	// $('.journal-pointer-none').addClass('pointer-none');
	$('#journal_from_span').text('');
	$('#journal_to_span').text('');
	$('input[name=amount]').val('');
	$('[name=description]').val('');
});

// delete journal item
$(document).on('click','.journal-multiple-item-del-trigger',function(e)
{
	e.preventDefault();
	$(this).closest('.journal-multiple-entry-row').remove();
	// rowCount = $('#journal-multiple-entries-tbody tr').length;
	// if(rowCount == 0)
	// {
	// 	$('.journal-pointer-none').removeClass('pointer-none');
	// }
	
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
	journal_mashkok = pointer_obj_parent.find(".journal-multiple-journal-mashkok-input").val();
	journal_comm = pointer_obj_parent.find(".journal-multiple-journal-comm-input").val();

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
			// $("#journal-modal-form input[name=journal_type_convert][value=exchange]").prop('checked', true);
			$("#journal-modal-form [name=journal_date_convert]").val(journal_date);
			$('#journal-modal-form select[name=journal_type_convert]').val('exchange').trigger('change.select2');
			$('#journal-modal-form select[name=transaction_type_convert]').val(transaction_type).trigger('change.select2');
			$('#journal-modal-form select[name=account_convert]').val(account).trigger('change.select2');
			$('#journal-modal-form select[name=paid_currency_debit_convert]').val(currency).trigger('change.select2');
			$("#journal-modal-form [name=paid_amount_debit_convert]").val(amount);
			$("#description_convert_journal").val(journal_description);

			if(journal_mashkok == 'yes')
			{
				$('.mashkok_checkbox_button').prop('checked', true);
			}
			else
			{
				$('.mashkok_checkbox_button').prop('checked', false);
			}

			if(journal_comm == 'yes')
			{
				$('.comm_checkbox_button').prop('checked', true);
			}
			else
			{
				$('.comm_checkbox_button').prop('checked', false);
			}
			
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
			// $("#journal-modal-form input[name=journal_type_convert][value=exchange]").prop('checked', true);
			$("#journal-modal-form [name=journal_date_convert]").val(journal_date);
			$('#journal-modal-form select[name=journal_type_convert]').val('exchange').trigger('change.select2');
			$('#journal-modal-form select[name=transaction_type_convert]').val(transaction_type).trigger('change.select2');
			$('#journal-modal-form select[name=account_convert]').val(account).trigger('change.select2');
			$('#journal-modal-form select[name=recieved_currency_credit_convert]').val(currency).trigger('change.select2');
			$("#journal-modal-form [name=recieved_amount_credit_convert]").val(amount);
			$("#description_convert_journal").val(journal_description);
			if(journal_mashkok == 'yes')
			{
				$('.mashkok_checkbox_button').prop('checked', true);
			}
			else
			{
				$('.mashkok_checkbox_button').prop('checked', false);
			}

			if(journal_comm == 'yes')
			{
				$('.comm_checkbox_button').prop('checked', true);
			}
			else
			{
				$('.comm_checkbox_button').prop('checked', false);
			}
			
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
		// $("#journal-modal-form input[name=journal_type_convert][value=simple]").prop('checked', true);
		$("#journal-modal-form [name=journal_date_convert]").val(journal_date);
		$('#journal-modal-form select[name=journal_type_convert]').val('simple').trigger('change.select2');
		$('#journal-modal-form select[name=transaction_type_convert]').val(transaction_type).trigger('change.select2');
		$('#journal-modal-form select[name=account_convert]').val(account).trigger('change.select2');
		$('#journal-modal-form select[name=currency_convert]').val(currency).trigger('change.select2');
		$('#journal-modal-form [name=amount_convert]').val(amount);
		$("#description_convert_journal").val(journal_description);
		if(journal_mashkok == 'yes')
		{
			$('.mashkok_checkbox_button').prop('checked', true);
		}
		else
		{
			$('.mashkok_checkbox_button').prop('checked', false);
		}

		if(journal_comm == 'yes')
		{
			$('.comm_checkbox_button').prop('checked', true);
		}
		else
		{
			$('.comm_checkbox_button').prop('checked', false);
		}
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
	journal_mashkok = pointer_obj_parent.find(".journal-multiple-journal-mashkok-input").val();
	journal_comm = pointer_obj_parent.find(".journal-multiple-journal-comm-input").val();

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
		// $("#journal-modal-form input[name=journal_type_convert][value=simple]").prop('checked', true);
		$("#journal-modal-form [name=journal_date_convert]").val(journal_date);
		$('#journal-modal-form select[name=journal_type_convert]').val('simple').trigger('change.select2');
		$('#journal-modal-form select[name=transaction_type_convert]').val(transaction_type).trigger('change.select2');
		$('#journal-modal-form select[name=account_convert]').val(account).trigger('change.select2');
		$('#journal-modal-form select[name=currency_convert]').val(currency).trigger('change.select2');
		$("#journal-modal-form [name=amount_convert]").val(amount);
		$("#description_convert_journal").val(journal_description);
		if(journal_mashkok == 'yes')
		{
			$('.mashkok_checkbox_button').prop('checked', true);
		}
		else
		{
			$('.mashkok_checkbox_button').prop('checked', false);
		}

		if(journal_comm == 'yes')
		{
			$('.comm_checkbox_button').prop('checked', true);
		}
		else
		{
			$('.comm_checkbox_button').prop('checked', false);
		}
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
		// $("#journal-modal-form input[name=journal_type_convert][value=exchange]").prop('checked', true);
		$("#journal-modal-form [name=journal_date_convert]").val(journal_date);
		$('#journal-modal-form select[name=journal_type_convert]').val('exchange').trigger('change.select2');
		$('#journal-modal-form select[name=transaction_type_convert]').val(transaction_type).trigger('change.select2');
		$("#description_convert_journal").val(journal_description);
		if(journal_mashkok == 'yes')
		{
			$('.mashkok_checkbox_button').prop('checked', true);
		}
		else
		{
			$('.mashkok_checkbox_button').prop('checked', false);
		}

		if(journal_comm == 'yes')
		{
			$('.comm_checkbox_button').prop('checked', true);
		}
		else
		{
			$('.comm_checkbox_button').prop('checked', false);
		}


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
$(document).on("change","#convertModal [name=journal_type_convert]",function()
{	
	// value = $(this).val();
	value = $('#convertModal [name=journal_type_convert] option:selected').val();
	console.log(value);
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

$(document).on("change","select[name=calculation_type_convert]",function()
{
	// alert();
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
	formula = $("select[name=calculation_type_convert] option:selected").val();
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
	type = $("select[name=journal_type_convert] option:selected").val();

	text_show = $('#currencies-popup-confirm-title').text();
	cancelButtonText = $('#currencies-popup-confirm-button-cancel').text();
	confirmButtonText = $('#currencies-popup-confirm-button-confirm').text();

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
				    text: text_show,
				    icon: "warning",
				    showCancelButton: true,
				    confirmButtonText: confirmButtonText,
				    cancelButtonText: cancelButtonText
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
	// journal_type_convert = $("#journal-modal-form [name=journal_type_convert]:checked").val();
	journal_type_convert = $("#journal-modal-form [name=journal_type_convert] option:selected").val();
	journal_date = $('#journal-modal-form [name=journal_date_convert]').val();
	transaction_type = $('#journal-modal-form [name=transaction_type_convert]').val();
	transaction_type_name = $("#journal-modal-form [name=transaction_type_convert] option:selected").text();
	account = $('#journal-modal-form [name=account_convert]').val();
	account_name = $('#journal-modal-form [name=account_convert] option:selected').text();
	description = $('#journal-modal-form textarea[name="description_convert"]').val();
	if($('#journal-modal-form [name=mashkok]').is(":checked"))
	{
		mashkok = 'yes';
	}
	else
	{
		mashkok = 'no';
	}

	if($('#journal-modal-form [name=comm]').is(":checked"))
	{
		comm = 'yes';
	}
	else
	{
		comm = 'no';
	}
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
	        html_snippet_convert += '<input type="hidden" class="journal-multiple-journal-mashkok-input" name="mashkok[]" value="'+mashkok+'">';
	        html_snippet_convert += '<input type="hidden" class="journal-multiple-journal-comm-input" name="comm[]" value="'+comm+'">';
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
		// calculation_type = $("#journal-modal-form [name=calculation_type_convert]:checked").val();
		calculation_type = $("#journal-modal-form [name=calculation_type_convert] option:selected").val();
		calculation_type_name = $("#journal-modal-form [name=calculation_type_convert] option:selected").text();
		// calculation_type_name = $("#journal-modal-form [name=calculation_type_convert]:checked").attr("data-name");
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
		        html_snippet_convert += '<input type="hidden" class="journal-multiple-journal-mashkok-input" name="mashkok[]" value="'+mashkok+'">';
		        html_snippet_convert += '<input type="hidden" class="journal-multiple-journal-comm-input" name="comm[]" value="'+comm+'">';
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
		        html_snippet_convert += '<input type="hidden" class="journal-multiple-journal-mashkok-input" name="mashkok[]" value="'+mashkok+'">';
		        html_snippet_convert += '<input type="hidden" class="journal-multiple-journal-comm-input" name="comm[]" value="'+comm+'">';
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
	if($('#transaction-form-multiple-entries [name=mashkok]').is(":checked"))
	{
		mashkok = 'yes';
	}
	else
	{
		mashkok = 'no';
	}

	if($('#transaction-form-multiple-entries [name=comm]').is(":checked"))
	{
		comm = 'yes';
	}
	else
	{
		comm = 'no';
	}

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
					html_snippet += '<input type="hidden" name=mashkok[] value="'+mashkok+'">';
					html_snippet += '<input type="hidden" name=comm[] value="'+comm+'">';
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
				html_snippet += '<input type="hidden" name=mashkok[] value="'+mashkok+'">';
				html_snippet += '<input type="hidden" name=comm[] value="'+comm+'">';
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
	$("#transaction_currency").val('').trigger('change.select2');
	$("#transaction_from_account").val('').trigger('change.select2');
	$("#transaction_to_account").val('').trigger('change.select2');
	$('#transaction_from_account_span').text('');
	$('#transaction_to_account_span').text('');
	$('#transaction-form-multiple-entries [name=transaction_from_commission]').val('');
	$('#transaction-form-multiple-entries [name=transaction_to_commission]').val('');
	$('#transaction-form-multiple-entries [name=transaction_amount]').val('');
	$('[name=description]').val('');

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
	$(".total-usd-td").text(amount_number_format(currency_total));
}




function apply_loader()
{
	KTApp.blockPage({
	 overlayColor: '#000000',
	 state: 'danger',
	 message: 'Please wait...'
	});
}

function apply_loader_finger()
{
	KTApp.blockPage({
	 overlayColor: '#000000',
	 state: 'danger',
	 message: 'Please wait checking registration...'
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
	
	title = $('#dashboad-net-profit-popup-confirm-title').text();
	text = $('#dashboad-net-profit-popup-confirm-title-note').text();
	cancelButtonText = $('#dashboad-net-profit-popup-confirm-button-cancel').text();
	confirmButtonText = $('#dashboad-net-profit-popup-confirm-button-confirm').text();

	Swal.fire({
	    title: title,
	    text: text,
	    icon: "info",
	    showCancelButton: true,
	    confirmButtonText: confirmButtonText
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
				$(".journal-footer-form select[name=account]").html(response.customers_branches_opt);
				$(".journal-footer-convert-form select[name=account_convert]").html(response.customers_branches_opt);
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
				$(".exchange-footer-form select[name=purchase_account]").html(response.customers_branches_opt);
				$(".exchange-footer-form select[name=sale_account]").html(response.customers_branches_opt);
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
				$(".transaction-footer-from select[name=transaction_from_account]").html(response.customer_branch_opt);
				$(".transaction-footer-from select[name=transaction_to_account]").html(response.customer_branch_opt);
				$(".transaction-footer-from select[name=transaction_debit_account]").html(response.customer_branch_opt);
				$(".transaction-footer-from select[name=transaction_credit_account]").html(response.customer_branch_opt);
				$("#transactionModalForm").modal("show");
				remove_loader();
			}
		});
});


function undo_number_format(amount)
{
	return amount.replaceAll(',','');
}

function amount_number_format(amount)
{
	const formatter = new Intl.NumberFormat('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2, });
	return formatter.format(amount);
}

$(document).on("input",".cs-avg-rate input",function(e)
{
	currency_balance = refine_number(undo_number_format($(this).closest('tr').find('.cs-cr-balance').html()));
	avg_rate = refine_number(undo_number_format($(this).val()));
	if(avg_rate == 0){ avg_rate = 1; }
	usd_balance = currency_balance / avg_rate;
	$(this).closest('tr').find('.cs-usd-balance').html(amount_number_format(usd_balance));
	purchase = refine_number(undo_number_format($(this).closest('tr').find('.cs-purchase').find('a').html()));
	sale = refine_number(undo_number_format($(this).closest('tr').find('.cs-sale').find('a').html()));
	tawan = (purchase - sale) + usd_balance;
	$(this).closest('tr').find('.cs-tawan').html(amount_number_format(tawan));

	handle_currency_totals($(this));
});

function handle_currency_totals(pointer_obj)
{
	usd_total = 0;
	tawan_total = 0;

	pointer_obj.closest('table').find('.cs-usd-balance').each(function(e)
	{
		usd_total += refine_number(undo_number_format($(this).html()));
	});
	pointer_obj.closest('table').find('.cs-cr-usd-total').find('strong').html(amount_number_format(usd_total));

	pointer_obj.closest('table').find('.cs-tawan').each(function(e)
	{
		tawan_total += refine_number(undo_number_format($(this).html()));
	});
	pointer_obj.closest('table').find('.cs-cr-tawan-total').find('strong').html(amount_number_format(tawan_total));
	handle_all_total();
}

function handle_all_total()
{
	tawan_total = 0;
	$('.cs-cr-tawan-total').each(function(e)
	{
		tawan_total += refine_number(undo_number_format($(this).find('strong').html()));
	});
	$('#all_balance').html(amount_number_format(tawan_total));
}





// channel script
$(document).on("change","input[name=hawala_channel_type]",function()
{
	channel_hawala_to_account_options();
});

function channel_hawala_to_account_options()
{
	hawala_type = $("input[name=hawala_channel_type]:checked").val();

	url = app_url()+'/channel-sent-hawala/options/'+hawala_type;
	apply_loader();

	$.ajax(
	{
		url: url,
		success: function(data)
		{
			response = JSON.parse(data);
			if(response.status == 'success')
			{
				$('#channel_sent_hawala_to_account').html(response.html);
				$('#channel_sent_hawala_to_account').trigger('change.select2');
				remove_loader();
			}
		}
	});
}


$(document).on("change","input[name=channel_sent_hawala_calculation_type], #channel-sent-hawala-form input[name=channel_hawala_is_rate]",function()
{
	calculate_channel_sent_hawala_amount();
	check_channel_sent_hawala_currencies();
});

$(document).on("change","#channel_sent_hawala_recieved_currency, #channel_sent_hawala_send_currency",function()
{
	check_channel_sent_hawala_currencies();
});

$(document).on("keyup",".channel_sent_hawala_rate, .channel_sent_hawala_rec_amount", function()
{
	calculate_channel_sent_hawala_amount();
});

function calculate_channel_sent_hawala_amount()
{
	formula = $("input[name=channel_sent_hawala_calculation_type]:checked").val();
	type = $("input[name=channel_hawala_is_rate]:checked").val();
	rate = refine_number($(".channel_sent_hawala_rate").val());
	amount = refine_number($(".channel_sent_hawala_rec_amount").val());
	total = 0;
	if(type == 'exchange')
	{
		if(formula == 'divide_rec_hawala')
		{
			if(rate == '' || rate == 0){rate = 1;}
			total = amount / rate;
		}
		else
		{
			total = amount * rate;
		}
		$("#channel-sent-hawala-form input[name=send_amount]").prop('readonly',true);
		$(".channel_sent_hawala_send_amount").val(round_decimels_no_format(total));
	}
	else
	{
		channel_sent_hawala_currency_amounts();
		$("#channel-sent-hawala-form input[name=send_amount]").prop('readonly',false);
	}
}

function channel_sent_hawala_currency_amounts()
{
	purchase_currency = $("#channel_sent_hawala_send_currency option:selected").val();
	sale_currency = $("#channel_sent_hawala_recieved_currency option:selected").val();
	hawala_is_rate = $("input[name=channel_hawala_is_rate]:checked").val();
	if(purchase_currency == sale_currency)
	{
		$("#channel-sent-hawala-form input[name=send_amount]").prop('readonly',true);
		sale_amount = $("#channel-sent-hawala-form input[name=recieved_amount]").val();
		$("#channel-sent-hawala-form input[name=send_amount]").val('');
	}
	else
	{
		if(hawala_is_rate == 'exchange')
		{
			calculate_channel_sent_hawala_amount();
		}
		else
		{
			sale_amount = $("#channel-sent-hawala-form input[name=recieved_amount]").val();
			$("#channel-sent-hawala-form input[name=send_amount]").val('');	
		}
	}
}



function check_channel_sent_hawala_currencies()
{
	purchase_currency = $("#channel_sent_hawala_send_currency option:selected").val();
	sale_currency = $("#channel_sent_hawala_recieved_currency option:selected").val();
	if(purchase_currency != ''){ value = purchase_currency;}else{ value = sale_currency; }
	type = $("input[name=channel_hawala_is_rate]:checked").val();

	text_show = $('#currencies-popup-confirm-title').text();
	cancelButtonText = $('#currencies-popup-confirm-button-cancel').text();
	confirmButtonText = $('#currencies-popup-confirm-button-confirm').text();
	
	if(type == 'exchange')
	{
		console.log('exchange');
		if(purchase_currency == sale_currency)
		{
			Swal.fire({
			    title: "Error",
			    text: text_show,
			    icon: "warning",
			    showCancelButton: true,
			    confirmButtonText: confirmButtonText,
			    cancelButtonText: cancelButtonText
			});
			$('#channel_sent_hawala_recieved_currency').val('').trigger('change.select2');
		}
	}
	else
	{
		console.log('simple');
		$('#channel_sent_hawala_send_currency').val(value).trigger('change.select2');
		$('#channel_sent_hawala_recieved_currency').val(value).trigger('change.select2');
	}
	channel_sent_hawala_customer_balance();

}

function channel_sent_hawala_customer_balance()
{
	purchase_currency = $("#channel_sent_hawala_send_currency option:selected").val();
	sale_currency = $("#channel_sent_hawala_recieved_currency option:selected").val();
	purchase_account = $("#channel_sent_hwala_from_account option:selected").val();
	sale_account = $("#channel_sent_hawala_to_account option:selected").val();

	$.ajax(
	{
		url: app_url()+'/settings/custome_balance?purchase_account='+purchase_account+'&purchase_currency='+purchase_currency+'&sale_account='+sale_account+'&sale_currency='+sale_currency,
		success: function(data)
		{
			response = JSON.parse(data);
			// $("#channel_sent_hawala_purchase_account_span").html(response.purchase_balance);
			// $("#channel_sent_hawala_sale_account_span").html(response.sale_balance);
		}
	});
}

$(document).on('change','input[name=channel_hawala_is_rate]',function()
{
	value = $(this).val();
	if(value == 'exchange')
	{
		$(".channel_hawala_exchange_type_row").css("display","flex");
		$(".channle-rate-input").css("width","100%");
	}
	else
	{
		$(".channel_hawala_exchange_type_row").css("display","none");
	}
});




$(document).on('change','input[name=listing_filter_data]',function()
{
	apply_loader();
	// value = $("input[name=listing_filter_data]:checked").val();
	url = $("input[name=listing_filter_data]:checked").attr('data-url');
	window.location.href = url;
});


$(document).on('click','.transit-hwala-transfer-btn',function(e)
{
	e.preventDefault();
	uid = $(this).attr('data-uid');
	url = app_url()+'/recieved_hawala/transit_to_account_hawala_number/'+uid;
	apply_loader();

	$.ajax(
	{
		url: url,
		success: function(data)
		{
			response = JSON.parse(data);
			if(response.status == 'success')
			{
				$('input[name=hawala_uid]').val(uid);
				$('input[name=channel_hawala_number]').val(response.hawala_number);
				$('#channel_hawala_info_div').html(response.info_html);
				remove_loader();
				$('#transit-transfer-popup').modal('show');
			}
		}
	});
});


$(document).on('click','.received-hawala-transfer-popup-save-btn',function(e)
{
	e.preventDefault();
	uid = $('input[name=hawala_uid]').val();
	hawala_number = $('input[name=channel_hawala_number]').val();
	commission = $('input[name=commission]').val();
	url = app_url()+'/recieved_hawala/transit_status';
	transffered_text = $('#rec-hawala-transffered-span').text();
	account_com = $('#transfer-popup-com-account option:selected').val();
	
	if(commission != '')
	{
		if($.trim(account_com).length < 0 || account_com == '')
		{
			toastr.options = { closeButton: true, progressBar: true, showMethod: 'slideDown', timeOut: 5000 };
			toastr.error('Please select account to proceed', 'Error');
			return false;
		}
	}
	apply_loader();

	$.ajax(
	{
		url: url,
		type: 'POST',
		data: {uid:uid, hawala_number:hawala_number,commission:commission,account_com:account_com},
		success: function(data)
		{
			response = JSON.parse(data);
			if(response.status == 'success')
			{
				$('.td_'+uid).html('<span class="btn btn-primary btn-shadow font-weight-bold btn-sm" style="width: 100% !important; height: 100% !important;" title="transferred"><i class="flaticon-paper-plane"></i> '+transffered_text+'</span>');
				remove_loader();
				$('#transit-transfer-popup').modal('hide');
				toastr.options = { closeButton: true, progressBar: true, showMethod: 'slideDown', timeOut: 5000 };
				toastr.success('Status Updated', 'Success');
			}
		},
		error: function(data)
		{
			remove_loader();
			$('#transit-transfer-popup').modal('hide');
			toastr.options = { closeButton: true, progressBar: true, showMethod: 'slideDown', timeOut: 5000 };
			toastr.error('Something went wrong... Try Again', 'Error');
		}
	});
});


$(document).on('click','.received-hawala-transfer-popup-edit-elm-btn',function()
{
	$(".rec-popup-edit-row").toggleClass("display-none");
});

$(document).on('change','[name=channel_account]',function()
{
	account = $("[name=channel_account] option:selected").val();
	hawala_uid = $("[name=hawala_uid]").val();
	url = app_url()+'/recieved_hawala/transit_to_account_hawala_number_change/'+account+'?hawala_uid='+hawala_uid;
	apply_loader();

	$.ajax(
	{
		url: url,
		success: function(data)
		{
			response = JSON.parse(data);
			if(response.status == 'success')
			{
				$('input[name=hawala_uid]').val(uid);
				$('input[name=channel_hawala_number]').val(response.hawala_number);
				remove_loader();
			}
		}
	});
});

$(document).on('click','.received-hawala-transfer-popup-edit-transfer-elm-btn',function(e)
{
	e.preventDefault();
	account = $("[name=channel_account] option:selected").val();
	account_type = $("[name=channel_account] option:selected").attr("data-type");
	if(account == '')
	{
		error_text = $("[name=error_text]").val();
		toastr.options = { closeButton: true, progressBar: true, showMethod: 'slideDown', timeOut: 5000 };
		toastr.error(error_text, 'Error');
		return false;
	}

	uid = $('input[name=hawala_uid]').val();
	hawala_number = $('input[name=channel_hawala_number]').val();
	commission = $('input[name=commission]').val();
	transffered_text = $('#rec-hawala-transffered-span').text();
	account_com = $('#transfer-popup-com-account option:selected').val();
	url = app_url()+'/recieved_hawala/transit_status_change';

	if(commission != '')
	{
		if($.trim(account_com).length < 0 || account_com == '')
		{
			toastr.options = { closeButton: true, progressBar: true, showMethod: 'slideDown', timeOut: 5000 };
			toastr.error('Please select account to proceed', 'Error');
			return false;
		}
	}

	apply_loader();

	$.ajax(
	{
		url: url,
		type: 'POST',
		data: {uid:uid, hawala_number:hawala_number,commission:commission,account:account,account_type:account_type,account_com:account_com},
		success: function(data)
		{
			response = JSON.parse(data);
			if(response.status == 'success')
			{
				if(response.type == 'channel')
				{
					$('.td_'+uid).html('<span class="btn btn-primary btn-shadow font-weight-bold btn-sm" style="width: 100% !important; height: 100% !important;" title="transferred"><i class="flaticon-paper-plane"></i> '+transffered_text+'</span>');
				}
				else
				{
					$('.td_'+uid).closest('tr').remove();
				}
				$('#transit-transfer-popup').modal('hide');
				remove_loader();				
				toastr.options = { closeButton: true, progressBar: true, showMethod: 'slideDown', timeOut: 5000 };
				toastr.success('Status Updated', 'Success');
			}
		},
		error: function(data)
		{
			remove_loader();
			$('#transit-transfer-popup').modal('hide');
			toastr.options = { closeButton: true, progressBar: true, showMethod: 'slideDown', timeOut: 5000 };
			toastr.error('Something went wrong... Try Again', 'Error');
		}
	});
});

$(document).on('click','.channel-received-hawala-status-btn',function(e)
{
	e.preventDefault();
	pointer = $(this);
	td_class = pointer.attr('data-class-td');
	s_uid = pointer.attr('data-uid-sent');
	r_uid = pointer.attr('data-uid-received');
	$('input[name=data_class]').val(td_class);
	$('input[name=sent_uid]').val(s_uid);
	$('input[name=rec_uid]').val(r_uid);
	$('#channel-status-modal').modal('show');
});

$(document).on('click','.channel-hawala-status-pass-btn',function(e)
{
	e.preventDefault();
	td_class = $('input[name=data_class]').val();
	s_uid = $('input[name=sent_uid]').val();
	r_uid = $('input[name=rec_uid]').val();
	nic = $('input[name=nic]').val();
	mobile = $('input[name=mobile]').val();
	details = $('input[name=details]').val();

	$('#channel-status-modal').modal('hide');
	passed_text = $('#rec-hawala-passed-span').text();

	apply_loader();
	$.ajax(
	{
		url:app_url()+'/channel-received-hawala-status',
		type: 'POST',
		data: {s_uid:s_uid, r_uid:r_uid, nic:nic, mobile:mobile, details:details},
		success:function(data)
		{
			response = JSON.parse(data);
			if(response.status == 'success')
			{
				$('.'+td_class).closest('tr').find('.nic-td').html(nic);
				$('.'+td_class).closest('tr').find('.mobile-td').html(mobile);
				$('.'+td_class).html('<span style="width: 100% !important; height: 100% !important;" class="btn btn-success btn-shadow font-weight-bold btn-sm" title="passed">'+passed_text+'</span>');
				remove_loader();
				toastr.options = { closeButton: true, progressBar: true, showMethod: 'slideDown', timeOut: 5000 };
				toastr.success('Status Updated', 'Success');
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

$(document).on('click','.no_action',function(e)
{
	e.preventDefault();
	text_show = $(this).attr('data-msg');
	Swal.fire({
	    title: "Ooops!!!",
	    text: text_show,
	    icon: "warning",
	    confirmButtonText: 'Ok',
	});
});


$(document).on('change','input[name=records_switch_roznamcha]',function()
{
	if($('body').hasClass('inprocess')){ return false; }
	switchStatus = $(this).is(':checked');
	console.log(switchStatus);
	if(switchStatus == true)
	{
		status = 'all';
	}
	else
	{
		status = 'cash';
	}
	console.log(status);

	$('body').addClass('inprocess');
	apply_loader();
	$.ajax(
	{
		url:app_url()+'/settings/records_switch_roznamcha',
		type: 'POST',
		data: {status:status},
		success:function(data)
		{
			response = JSON.parse(data);
			if(response.status == 'success')
			{
				remove_loader();
				$('body').removeClass('inprocess');
				location.reload();
				toastr.options = { closeButton: true, progressBar: true, showMethod: 'slideDown', timeOut: 5000 };
				toastr.success('Status Updated', 'Success');
			}

		},
		error: function(data)
		{
			remove_loader();
			$('body').removeClass('inprocess');
			toastr.options = { closeButton: true, progressBar: true, showMethod: 'slideDown', timeOut: 5000 };
			toastr.error('Something went wrong... Try Again', 'Error');
		}
	});
});


$(document).on('change','.quick-search-elm',function()
{
	account = $('.quick-search-elm option:selected').val();
	name = $('.quick-search-elm option:selected').text();

	if(account != '')
	{
		$('body').addClass('inprocess');
		apply_loader();

		$.ajax(
		{
			url:app_url()+'/settings/get-search-result',
			type: 'POST',
			data: {account:account,name:name},
			success:function(data)
			{
				response = JSON.parse(data);
				if(response.status == 'success')
				{
					remove_loader();
					$('body').removeClass('inprocess');
					
					$('.search-result-popup-print-elm').attr('href',response.print_url);
					$('.search-result-name').text(response.account_name);
					$('.search-result-div').html(response.html);

					$('#search-result-popup').modal('show');
					$(".quick-search-elm").val('').trigger('change.select2');
				}

			},
			error: function(data)
			{
				remove_loader();
				$('body').removeClass('inprocess');
				toastr.options = { closeButton: true, progressBar: true, showMethod: 'slideDown', timeOut: 5000 };
				toastr.error('Something went wrong... Try Again', 'Error');
			}
		});
	}
});


$(document).on('change','#channel-sent-hawala-form [name=from_account]',function()
{
	get_channel_sent_hawala_number()
});
$(document).on('input','#channel-sent-hawala-form [name=from_account]',function()
{
	get_channel_sent_hawala_number()
});
$(document).on('keyup','#channel-sent-hawala-form [name=from_account]',function()
{
	get_channel_sent_hawala_number()
});

function get_channel_sent_hawala_number()
{
	currency = $('#channel-sent-hawala-form [name=send_currency] option:selected').val();
	customer = $('#channel-sent-hawala-form [name=from_account] option:selected').val();

	if(customer != '')
	{
		$('body').addClass('inprocess');
		apply_loader();

		$.ajax(
		{
			url:app_url()+'/channel-sent-hawala/get-sent-hawala-number-channel',
			type: 'POST',
			data: {currency:currency,customer:customer},
			success:function(data)
			{
				response = JSON.parse(data);
				if(response.status == 'success')
				{
					remove_loader();
					$('body').removeClass('inprocess');
					$('#channel-sent-hawala-form [name=hawala_num]').val(response.hawala_number);
				}

			},
			error: function(data)
			{
				remove_loader();
				$('body').removeClass('inprocess');
				toastr.options = { closeButton: true, progressBar: true, showMethod: 'slideDown', timeOut: 5000 };
				toastr.error('Something went wrong... Try Again', 'Error');
			}
		});
	}
}








// device functions

function check_user_registration_status(uid)
{
	apply_loader_finger();

	pointer = $(this);
	regStats = 0;
	var limit = 4;
	var ct = 1;
	var timeout = 5000;

	timer_register = $.timer(timeout, function() {					
	console.log("registration checking...");
	user_checkregister(uid);
	
	if (ct>=limit || regStats==1) 
	{
		timer_register.stop();
		console.log("registration checking end");
		remove_loader();
		if (ct>=limit && regStats==0)
		{
			remove_loader();
			toastr.options = { closeButton: true, progressBar: true, showMethod: 'slideDown', timeOut: 5000 };
			toastr.error('Something went wrong... Try Again', 'Error');
		}						
		if (regStats==1)
		{
			remove_loader();
			toastr.options = { closeButton: true, progressBar: true, showMethod: 'slideDown', timeOut: 5000 };
			toastr.success('Registration Success', 'Success');
			$('.finger_td_'+uid).html('<a href="Javascript:void(0);" class="btn btn-icon btn-sm btn-bg-light btn-icon-success btn-hover-success mr-2"><i class="flaticon2-checkmark"></i></a>');
		}
	}
	ct++;
	});
}

function user_checkregister(uid)
{
	$('body').addClass('inprocess');
	$.ajax(
	{
		url:app_url()+'/customers/check-finger',
		type: 'POST',
		data: {uid:uid},
		success:function(data)
		{
			response = JSON.parse(data);
			if(response.status == 'success')
			{
				$('body').removeClass('inprocess');
				regStats = 1;
			}

		},
		error: function(data)
		{
			$('body').removeClass('inprocess');
			toastr.options = { closeButton: true, progressBar: true, showMethod: 'slideDown', timeOut: 5000 };
			toastr.error('Something went wrong... Try Again', 'Error');
		}
	});
}

$(document).on('change','.journal_account',function()
{
	uid = $(".journal_account option:selected").val();
	if(uid != '')
	{
		url = app_url()+'/fingerscript/verification.php?user_id='+uid;
		base_url = btoa(url);
		base_url = 'finspot:FingerspotVer;'+base_url;
		$(".journal-finger-scan-btn").attr('href',base_url);
	}
	else
	{
		$(".journal-finger-scan-btn").attr('href','javascript:void(0)');
	}
});

$(document).on('click','.-st-columns-checkbox-all',function()
{
	value = $(this).prop('checked');
	if(value == true)
	{
		$('.-st-columns-checkbox').prop("checked",true);
	}
	else
	{
		$('.-st-columns-checkbox').prop("checked",false);
	}
});


$(document).on('click','.accounts_row_formula',function()
{
	calculate_micro_balance_sheet_amounts();
});

$(document).on('keyup','input[name=accounts_row_input]',function()
{
	calculate_micro_balance_sheet_amounts();
});

function calculate_micro_balance_sheet_amounts()
{
	total_debits = 0;
	total_credits = 0;
	$('.micro-balance-self-tr').each(function()
	{
		formula = $(this).find('input:radio.accounts_row_formula:checked').val();
		rate = $(this).find('input[name=accounts_row_input]').val();
		debits = $(this).find('input[name=accounts_row_input]').attr('data-debits');
		credits = $(this).find('input[name=accounts_row_input]').attr('data-credits');

		formula_type = $(this).find('input:radio.accounts_row_formula:checked').attr('data-type');
		rate_type = $(this).find('input[name=accounts_row_input]').attr('data-type-name');
		currency = $(this).find('input[name=accounts_row_input]').attr('data-currency');
		

		rate = refine_number(rate);
		debits = refine_number(debits);
		credits = refine_number(credits);
		// saving rate in database
		url = app_url()+'/currencies/update-balance-micro-formula/'+currency+'?type='+rate_type+'&rate='+rate+'&formula_type='+formula_type+'&formula='+formula;
		$.ajax
		({
		    url:url,
		});
		// saving rate in database


		if(formula == 'multiply')
		{
			exchange_debits = debits * rate;
			exchange_credits = credits * rate;
		}
		else
		{
			if(rate == 0)
			{
				exchange_debits = 0;
				exchange_credits = 0;
			}
			else
			{
				exchange_debits = debits / rate;
				exchange_credits = credits / rate;
			}
		}

		$(this).find('input[name=accounts_row_input]').attr('data-exchange-debits',exchange_debits);
		$(this).find('input[name=accounts_row_input]').attr('data-exchange-credits',exchange_credits);

		$(this).find('.exchange_debits').html(amount_number_format(exchange_debits));
		$(this).find('.exchange_credits').html(amount_number_format(exchange_credits));

		total_debits += refine_number($(this).find('input[name=accounts_row_input]').attr('data-exchange-debits'));
		total_credits += refine_number($(this).find('input[name=accounts_row_input]').attr('data-exchange-credits'));
	});

	balance = total_debits - total_credits;
	if(balance >= 0)
	{
		text = $('.balance-profit-text').val();
		color = 'green';
	}
	else
	{
		text = $('.balance-loss-text').val();
		color = 'red';
	}

	$('.total_debits_td').html(amount_number_format(total_debits));
	$('.total_credits_td').html(amount_number_format(total_credits));
	$('.profit-loss-text').text(text);
	$('.balance').text(amount_number_format(balance));
	$('.balance-col').css('background',color);
}



$(document).on('focusout','.roznamcha-textarea',function(e)
{
	update_accounts_cross_check($(this).closest('tr'));
});

$(document).on('change','.roznamcha-color-iput',function(e)
{
	color = $(this).val();
	$(this).closest('tr').css('background',color);
	update_accounts_cross_check($(this).closest('tr'));
});

$(document).on('change','.roznamcha-cross-check-checkbox',function(e)
{
	update_accounts_cross_check($(this).closest('tr'));
});


function update_accounts_cross_check(row_obj)
{
	is_checked = 'no';
	if(row_obj.find('.roznamcha-cross-check-checkbox').is(':checked')){ is_checked = 'yes'; }
	row_id = row_obj.find('.roznamcha-cross-check-checkbox').attr('value');
	color = row_obj.find('.roznamcha-color-iput').val();
	remarks = row_obj.find('.roznamcha-textarea').val();

	$.ajax(
	{
		type: 'POST',
		url: app_url()+'/settings/roznamcha-cross-check',
		data: {uid:row_id, is_checked:is_checked, color:color, remarks:remarks},
		success: function(response)
		{
			console.log(response);
			// response = JSON.parse(response);
			// if(response.status == 'success')
			// {
			// 	toastr.options = { closeButton: true, progressBar: true, showMethod: 'slideDown', timeOut: 3000 };
			// 	toastr.error(response.body, response.head);
			// }
		}
	});
}

$(document).on('change','.statement-color-iput',function(e)
{
	color = $(this).val();
	$(this).closest('tr').css('background',color);
	update_statement_row_color($(this).closest('tr'));
});

function update_statement_row_color(row_obj)
{
	row_id = row_obj.find('.statement-color-iput').attr('data-uid');
	color = row_obj.find('.statement-color-iput').val();

	$.ajax(
	{
		type: 'POST',
		url: app_url()+'/settings/statement-row-color',
		data: {uid:row_id,color:color},
		success: function(response)
		{
			console.log(response);
		}
	});
}


$(document).on('change','#customer-form [name=type_h_k]',function()
{
	type = $("#customer-form [name=type_h_k] option:selected").val();

	if(type == 'hokmy')
	{
		$(".hokmy-type-row-fields").removeClass('display-none');
	}
	else
	{
		$(".hokmy-type-row-fields").addClass('display-none');
	}
});

$(document).on('change','#customer-form [name=statement_access]',function()
{
	type = $("#customer-form [name=statement_access] option:selected").val();

	if(type == 'yes')
	{
		$(".access_row").removeClass('pointer-none');
	}
	else
	{
		$('#customer-form [name=username]').val('');
		$('#customer-form [name=password]').val('');
		$(".access_row").addClass('pointer-none');
	}
});


$(document).ready(function()
{
	// approvals carousal
	$('#dash-banks-carousel').carousel({
	    interval: 3000
	});

	$('#dash-branches-carousel').carousel({
	    interval: 3000
	});
});

$(document).on('change','#assets-form [name=type]',function()
{
	type = $('#assets-form [name=type] option:selected').val();

	category_option = $('#assets-category').text();
	option_html = '<option value="">'+category_option+'</option>';
	if(type == '')
	{
		$('#assets-form [name=category]').html(option_html);
	}
	else
	{
		if(type == 'current_assets')
		{
			cash_in_safe = $('#assets-category-cash-in-safe').text();
			claim_on_dab = $('#assets-category-claim-on-dab').text();
			pre_payments = $('#assets-category-pre-payments').text();
			pre_paid_purchases = $('#assets-category-pre-paid-purchases').text();
			other_payments = $('#assets-category-other-payments').text();

			option_html += '<option value="cash_in_safe">'+cash_in_safe+'</option>';
			option_html += '<option value="claim_on_dab">'+claim_on_dab+'</option>';
			option_html += '<option value="pre_payments">'+pre_payments+'</option>';
			option_html += '<option value="pre_paid_purchases">'+pre_paid_purchases+'</option>';
			option_html += '<option value="other_payments">'+other_payments+'</option>';

			$('#assets-form [name=category]').html(option_html);
		}
		
		if(type == 'fixed_assets')
		{
			malmos = $('#assets-category-malmos').text();
			ghair_malmos = $('#assets-category-ghair-malmos').text();

			option_html += '<option value="malmos">'+malmos+'</option>';
			option_html += '<option value="ghair_malmos">'+ghair_malmos+'</option>';
			$('#assets-form [name=category]').html(option_html);
		}
	}
});

$(document).on('click','.income-statement-rates-btn',function()
{
	$('.income-statment-currency-rates-row').toggleClass('display-none');
	$('.income-statment-date-filter-row').addClass('display-none');
});

$(document).on('click','.income-statement-filter-btn',function()
{
	$('.income-statment-date-filter-row').toggleClass('display-none');
	$('.income-statment-currency-rates-row').addClass('display-none');
});

$(document).on('click','.sender-more-info-btn',function()
{
	$('.send-hawala-sender-info-col').toggleClass('display-none');
});

$(document).on('click','.reciever-more-info-btn',function()
{
	$('.send-hawala-reciever-info-col').toggleClass('display-none');
});

// $(document).on('click','.sender-more-info-btn-rec-hawala',function()
// {
// 	$('.received-hawala-sender-info-col').toggleClass('display-none');
// });

// $(document).on('click','.reciever-more-info-btn-rec-hawala',function()
// {
// 	$('.received-hawala-reciever-info-col').toggleClass('display-none');
// });

$(document).on('click','.exchange-form-info-btn',function()
{
	$('.exchange-form-info-col').toggleClass('display-none');
});


$(document).on('click','[name=role_check_all]',function()
{
	if($(this).is(':checked'))
	{
		$('.user-roles-rights-checkbox').prop('checked', true);
	}
	else
	{
		$('.user-roles-rights-checkbox').prop('checked', false);
	}

});



// received hawala nic copy search functions

$(document).on('click','.nic-search-elm',function()
{
	$('#nicSearchPopup').modal('show');
});



$(document).on("submit","#nic-serach-form",function(e)
{
	e.preventDefault();

	search_type = $('#nic-serach-form [name=search_type] option:selected').val();
	search_number = $('#nic-serach-form [name=search_number]').val();

	apply_loader();
	
	$.ajax(
	{
		url: app_url()+'/recieved_hawala/search_nic?search_type='+search_type+'&search_number='+search_number,
		success: function(data)
		{
			remove_loader();
			response = JSON.parse(data);
			$('.search-popup-result-div').html(response.html);
			$('#recieved-hawala-status-form input[name=mobile]').val(response.mobile_number);
			$('#recieved-hawala-status-form input[name=nic]').val(response.nic_number);
		}
	});
});

// on search popup hide reset all form
$('#nicSearchPopup').on('hidden.bs.modal',function()
{
	$('#nic-serach-form').trigger("reset");
	$("#nic-serach-form [name=search_type]").val('nic').trigger('change.select2');
	$('.search-popup-result-div').html('');
});
// on search popup hide reset all form


// received hawala nic copy search functions

$(document).on('click','.daily-transactions-journal-form-elm',function()
{
	$('.daily-transactions-exchange-form-row').addClass('display-none');
	$('.daily-transactions-journal-form-row').toggleClass('display-none');
});

$(document).on('click','.daily-transactions-exchange-form-elm',function()
{
	$('.daily-transactions-journal-form-row').addClass('display-none');
	$('.daily-transactions-exchange-form-row').toggleClass('display-none');
});



// daily transactions exchange form script

$(document).on("change","#daily-transactions-exchange-form select[name=exchange_calculation_type]",function()
{
	exchange_sale_amount_calculate_daily_transactions();
});

$(document).on("change","#daily-transactions-exchange-form select[name=purchase_currency], #daily-transactions-exchange-form select[name=sale_currency]",  function()
{

	purchase_currency = $("#daily-transactions-exchange-form select[name=purchase_currency] option:selected").val();
	sale_currency = $("#daily-transactions-exchange-form select[name=sale_currency] option:selected").val();

	text_show = $('#currencies-popup-confirm-title').text();
	cancelButtonText = $('#currencies-popup-confirm-button-cancel').text();
	confirmButtonText = $('#currencies-popup-confirm-button-confirm').text();

	if(purchase_currency != '' || sale_currency != '')
	{
		if(purchase_currency == sale_currency)
		{
			Swal.fire({
			    title: "Error",
			    text: text_show,
			    icon: "warning",
			    showCancelButton: true,
			    confirmButtonText: confirmButtonText,
			    cancelButtonText: cancelButtonText
			});
			// $(this)[0].selectedIndex = 0;
			$(this).val('').trigger('change.select2');
		}
	}

	exchange_profit_loss_currency_rate_daily_transactions();
});

function exchange_profit_loss_currency_rate_daily_transactions()
{
	purchase_currency_rate = refine_number($("#daily-transactions-exchange-form select[name=purchase_currency] option:selected").attr('data-rate'));
	sale_currency_rate = refine_number($("#daily-transactions-exchange-form select[name=sale_currency] option:selected").attr('data-rate'));

	if(purchase_currency_rate == '' || purchase_currency_rate == 0){purchase_currency_rate = 1;}
	if(sale_currency_rate == '' || sale_currency_rate == 0){sale_currency_rate = 1;}
	exchange_rate_divide = sale_currency_rate / purchase_currency_rate;
	exchange_rate_divide = exchange_rate_divide;

	exchange_rate_multiply = purchase_currency_rate  / sale_currency_rate;
	exchange_rate_multiply = exchange_rate_multiply;

	if(exchange_rate_multiply > exchange_rate_divide)
	{
		exchange_rate = exchange_rate_multiply;
	}
	else
	{
		exchange_rate = exchange_rate_divide;
	}

	$('.exchange_rate_field_transactions').val(exchange_rate);
	$('.exchange_rate_field_default_transactions').val(exchange_rate);
	exchange_sale_amount_calculate_daily_transactions();
}

$(document).on('keyup','#daily-transactions-exchange-form [name=rate]', function()
{
	exchange_sale_amount_calculate_daily_transactions();
});

$(document).on('click','#daily-transactions-exchange-form [name=exchange_calculation_type]', function()
{
	exchange_sale_amount_calculate_daily_transactions();
});

$(document).on('keyup','#daily-transactions-exchange-form [name=purchase_amount]', function()
{
	$('#daily-transactions-exchange-form [name=purchase_amount]').addClass('amount_from_calculate');
	$('#daily-transactions-exchange-form [name=purchase_amount]').removeClass('amount_to_calculate');
	$('#daily-transactions-exchange-form [name=sale_amount]').removeClass('amount_from_calculate');
	$('#daily-transactions-exchange-form [name=sale_amount]').addClass('amount_to_calculate');
	$('#daily-transactions-exchange-form [name=calculation_input]').val('sale_amount');
	exchange_sale_amount_calculate_daily_transactions();
});

$(document).on('keyup','#daily-transactions-exchange-form [name=sale_amount]', function()
{
	$('#daily-transactions-exchange-form [name=sale_amount]').addClass('amount_from_calculate');
	$('#daily-transactions-exchange-form [name=sale_amount]').removeClass('amount_to_calculate');
	$('#daily-transactions-exchange-form [name=purchase_amount]').removeClass('amount_from_calculate');
	$('#daily-transactions-exchange-form [name=purchase_amount]').addClass('amount_to_calculate');
	$('#daily-transactions-exchange-form [name=calculation_input]').val('purchase_amount');
	exchange_sale_amount_calculate_daily_transactions();
});


function exchange_sale_amount_calculate_daily_transactions()
{
	purchase_amount = refine_number($('#daily-transactions-exchange-form [name=purchase_amount]').val());


	symbol = $("#daily-transactions-exchange-form select[name=sale_currency] option:selected").text();
	rate = refine_number($('#daily-transactions-exchange-form [name=rate]').val());
	rate_default = refine_number($('#daily-transactions-exchange-form [name=rate_field_default]').val());
	formula_value = $('#daily-transactions-exchange-form [name=exchange_calculation_type] option:selected').val();

	amount_from_calculate = refine_number($('.amount_from_calculate').val());
	amount_to_calculate = refine_number($('.amount_to_calculate').val());
	calculation_input = $('#daily-transactions-exchange-form input[name=calculation_input]').val();

	if(formula_value == 'multiply_exchange')
	{
		calculated_amount = amount_from_calculate * rate;
		if(calculation_input == 'sale_amount')
		{
			calculated_amount_default = purchase_amount * rate_default;
		}
		else
		{
			calculated_amount_default = calculated_amount / rate_default;
		}
	}
	else
	{
		calculated_amount = amount_from_calculate / rate;
		if(calculation_input == 'sale_amount')
		{
			calculated_amount_default = purchase_amount / rate_default;
		}
		else
		{
			calculated_amount_default = calculated_amount * rate_default;
		}
	}

	$('.amount_to_calculate').val(round_decimels_no_format2(calculated_amount));
	$('#daily-transactions-exchange-form [name=sale_amount_default]').val(round_decimels_no_format2(calculated_amount_default));

	sale_amount_for_profit = refine_number($('#daily-transactions-exchange-form [name=sale_amount]').val());

	profit_loss = 0;
	profit_status = 'neutral';
	color_text = '#0000b4';

	if(sale_amount_for_profit == calculated_amount_default)
	{
		profit_loss = 0;
		color_text = '#0000b4';
		profit_status = 'neutral';
	}

	if(calculation_input == 'sale_amount')
	{
		if(sale_amount_for_profit < calculated_amount_default)
		{
			profit_loss = calculated_amount_default - sale_amount_for_profit;
			color_text = 'green';
			profit_status = 'profit';
		}

		if(sale_amount_for_profit > calculated_amount_default)
		{
			profit_loss = sale_amount_for_profit - calculated_amount_default;
			color_text = 'red';
			profit_status = 'loss';
		}
	}
	else
	{
		if(sale_amount_for_profit < calculated_amount_default)
		{
			profit_loss = calculated_amount_default - sale_amount_for_profit;
			color_text = 'red';
			profit_status = 'loss';
		}

		if(sale_amount_for_profit > calculated_amount_default)
		{
			profit_loss = sale_amount_for_profit - calculated_amount_default;
			color_text = 'green';
			profit_status = 'profit';
		}
	}
	
	if(rate == rate_default)
	{
		profit_loss = 0;
		profit_status = 'neutral';
		color_text = '#0000b4';
	}

	$('.exchange_profit_loss_amount').val(profit_loss);
	$('.exchange_profit_status').val(profit_status);
}
// daily transactions exchange form script