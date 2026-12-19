/* ------------------------------------------------------------------------------
 *
 *  # Custom JS code
 *
 *  Place here all your custom js. Make sure it's loaded after app.js
 *
 * ---------------------------------------------------------------------------- */



 // embed csrf token in every ajax request as header
 $.ajaxSetup({ headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') } });

 // function to check every ajax response
 $(document).ajaxComplete(function( event, xhr, settings )
 {
 	response = JSON.parse(xhr.responseText);
 	if(response.log_status == 'expired')
 	{
 		window.location.href = app_url()+'/dashboard';
 	}
 });
 // -----------------------------------------------------------------------------------------------


 // -------------------------------------------------------------------------------------------------------------------------------------
 // function to delete table reords
 $(document).on('click','.delete-btn-trigger, .confirm-btn-trigger',function(e)
 {
 	e.preventDefault();
 	if($('body').hasClass('inprocess')){ return false; }
 	pointer_obj = $(this);
 	url = $(this).attr('href');
 	
 	if(pointer_obj.hasClass('confirm-btn-trigger'))
 	{
 		main_title = $('#langs-span').attr('data-confirm-main-title');
 		sub_title = $('#langs-span').attr('data-confirm-sub-title');
 		confirm_btn_text = $('#langs-span').attr('data-confirm-confirm-btn-text');
 		cancel_btn_text = $('#langs-span').attr('data-confirm-cancel-btn-text');
 	}
 	else
 	{
 		sub_title = $('#langs-span').attr('data-delete-sub-title');
 		if(pointer_obj.hasClass('show-lot-note'))
 		{
 			sub_title = $('#langs-span').attr('data-delete-popup-lot-note');
 		}
 		main_title = $('#langs-span').attr('data-delete-main-title');
 		confirm_btn_text = $('#langs-span').attr('data-delete-confirm-btn-text');
 		cancel_btn_text = $('#langs-span').attr('data-delete-cancel-btn-text');
 	}

 	swal(
 	{
 	    title: main_title,
 	    text: sub_title,
 	    html: true,
 	    type: false,
 	    showCancelButton: true,
 	    cancelButtonText: cancel_btn_text,
 	    confirmButtonColor: "#1ab394",
 	    confirmButtonText: confirm_btn_text,
 	    closeOnConfirm: true
 	},
 	function()
 	{
 		$('body').addClass('inprocess');
 		$.ajax(
 		{
 			url:url,
 			success:function(response)
 			{
 				$('body').removeClass('inprocess');
 				response = JSON.parse(response);

 				if(pointer_obj.hasClass('emp-doc'))
 				{
 					pointer_obj.closest('.emp-doc-col').remove();
 				}
 				else
 				{
 					pointer_obj.closest('tr').remove();
 				}

 				if(response.mode == 'reload')
 				{
 					location.reload();
 				}
 			},
 			error: function(data)
 			{
 				$('body').removeClass('inprocess');
 			}
 		});
 	    // swal("Disabled!", "Record has been disabled.", "success"); // uncomment this line if you wana show success popu after delete
 	});
 });
 // -------------------------------------------------------------------------------------------------------------------------------------



 // -------------------------------------------------------------------------------------------------------------------------------------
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
 // -------------------------------------------------------------------------------------------------------------------------------------



 // -------------------------------------------------------------------------------------------------------------------------------------
 // set validate.js to not ignore hidden chosen selects
 $.validator.setDefaults({ ignore: ":hidden:not(.chosen-select)" });

 // add user form validations
 $("#user-form").validate({
 	debug: true,
 	rules: {
 	    name: { required: true },
 	    email: { required: true, email: true },
 	    phone: { required: true, digits: true },
 	    branch: { required: function(element) { return is_branch_required(); } },
 	    username: { required: true, minlength: 3 },
 	    password: { required: true, minlength: 3 },
 	    address: { required: true },
 	}
 });

 function is_branch_required()
 {
 	user_role = $('[name=role]').val();
 	if(user_role == 'USER')
 	{
 		return true;
 	}
 	else
 	{
 		return false;
 	}
 }

 // edit user form validations
 $("#user-form").validate({
 	debug: true,
 	rules: {
 	    name: { required: true },
 	    email: { email: true },
 	    phone: { required: true, digits: true },
 	    branch: { required: function(element) { return is_branch_required(); } },
 	    username: { minlength: 3 },
 	    password: { minlength: 3 },
 	    address: { required: true },
 	}
 });

 // edit user form validations
 $("#user-edit-form").validate({
 	debug: true,
 	rules: {
 	    name: { required: true },
 	    email: { email: true },
 	    phone: { required: true, digits: true },
 	    branch: { required: function(element) { return is_branch_required(); } },
 	    username: { minlength: 3 },
 	    password: { minlength: 3 },
 	    address: { required: true },
 	}
 });

 $("#branches-form").validate({
 	debug: true,
 	rules: {
 	    branch_number: { required: true },
 	    branch_name: { required: true },
 	    branch_mobile: { required: true },
 	    branch_address: { required: true },
 	    branch_direction: { required: true },
 	    branch_language: { required: true },
 	}
 });

 $("#edu-years-form").validate({
 	debug: true,
 	rules: {
 	    name: { required: true },
 	}
 });


 function is_not_root()
 {
 	account_type = $('[name=type]').val();
 	if(account_type == 'root')
 	{
 		return false;
 	}
 	else
 	{
 		return true;
 	}
 }

 
 $("#calander-form").validate({
 	debug: true,
 	rules: {
 	    name: { required: true },
 	}
 });

 $("#subjects-form").validate({
 	debug: true,
 	rules: {
 	    name: { required: true },
 	}
 });

 $("#classes-form").validate({
 	debug: true,
 	rules: {
 	    name: { required: true },
 	    teacher: { required: true },
 	}
 });

 
 $("#language-form").validate({
 	debug: true,
 	rules: {
 	    name: { required: true },
 	    direction: { required: true },
 	}
 });

 $("#students-form").validate({
  	debug: true,
  	rules: {
  	    name: { required: true },
  	    father_name: { required: true },
  	    grand_father_name: { required: true },
  	    father_occupation: { required: true },
  	    date_of_birth: { required: true },
  	    gender: { required: true },
  	    current_address: { required: true },
  	    permanent_address: { required: true },
  	}
  });

$("#employees-form").validate({
	debug: true,
	rules: {
	    name: { required: true },
	    father_name: { required: true },
	    grand_father_name: { required: true },
	    father_occupation: { required: true },
	    date_of_birth: { required: true },
	    gender: { required: true },
	    current_address: { required: true },
	    permanent_address: { required: true },
	}
});

$("#student-fee-form").validate({
	debug: true,
	rules: {
	    class: { required: true },
	    student: { required: true },
	    year: { required: true },
	    month: { required: true },
	    paid: { required: true },
	}
});

$("#student-attendence-form").validate({
	debug: true,
	rules: {
	    class: { required: true },
	    student: { required: true },
	    year: { required: true },
	    month: { required: true },
	    month_days: { required: true },
	    presents: { required: true },
	}
});

$("#teacher-attendence-form").validate({
	debug: true,
	rules: {
	    teacher: { required: true },
	    year: { required: true },
	    month: { required: true },
	    month_days: { required: true },
	    presents: { required: true },
	}
});

$("#employee-salaries-form").validate({
	debug: true,
	rules: {
	    employee: { required: true },
	    year: { required: true },
	    month: { required: true },
	    month_days: { required: true },
	    presents: { required: true },
	    basic_salary: { required: true },
	    net_paid_salary: { required: true },
	}
});

$("#mark-sheet-list-form").validate({
	debug: true,
	rules: {
	    class: { required: true },
	    teacher: { required: true },
	    mamaiz: { required: true },
	    subject: { required: true },
	    exam_type: { required: true },
	    student: { required: true },
	    written_marks: { required: true },
	}
});

$("#expense-categories-form").validate({
	debug: true,
	rules: {
	    name: { required: true },
	}
});

$("#expenses-form").validate({
	debug: true,
	rules: {
	    exp_date: { required: true },
	    name: { required: true },
	    type: { required: true },
	    amount: { required: true },
	}
});

$("#turnover-form").validate({
	debug: true,
	rules: {
	    turnover_amount: { required: true },
	}
});

$("#school-settings-form").validate({
	debug: true,
	rules: {
	    name: { required: true },
	    currency: { required: true },
	}
});

$("#student-daily-attendence-search-form").validate({
	debug: true,
	rules: {
	    class: { required: true },
	    search_date: { required: true },
	}
});

$("#grades-form").validate({
	debug: true,
	rules: {
	    name: { required: true },
	    value: { required: true },
	    calculation: { required: true },
	}
});

$("#holidays-form").validate({
	debug: true,
	rules: {
	    name: { required: true },
	    holiday_date: { required: true },
	}
});

$("#messages-form").validate({
	debug: true,
	rules: {
	    message: { required: true },
	}
});


 // -------------------------------------------------------------------------------------------------------------------------------------




 // -------------------------------------------------------------------------------------------------------------------------------------
 // function to submit forms data
 $(document).on('submit','#messages-form, #holidays-form, #grades-form, #school-settings-form, #turnover-form, #expenses-form, #expense-categories-form, #mark-sheet-from, #employee-salaries-form, #teacher-attendence-form, #student-attendence-form, #student-fee-form, #employees-form, #students-form, #classes-form, #subjects-form, #edu-years-form, #language-phrase-form, #language-form, #calander-form, #branches-form, #user-form, #user-edit-form',function(e)
 {
 	e.preventDefault();
 	if($('body').hasClass('inprocess')){ return false; }

 	formDomObject = $(this);
 	formUnderProcess = $(this).attr('id');

 	url = $(this).attr('action');
 	$('body').addClass('inprocess');
 	formDomObject.closest('.ibox-content').addClass('sk-loading');

 	if(formUnderProcess == 'mark-sheet-from')
 	{
 		if ($('#mark-sheet-form-list-table tbody tr').length == 0)
 		{
 			msg_head = $("#langs-span").attr("data-empty-marks-error-title");
 			msg_text = $("#langs-span").attr("data-empty-marks-error-text");
 			toastr.options = { closeButton: true, progressBar: true, showMethod: 'slideDown', timeOut: 5000 };
 			toastr.error(msg_text, msg_head);
 			formDomObject.closest('.ibox-content').removeClass('sk-loading');
 			$('body').removeClass('inprocess');
 			return false;
 		}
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
 			formDomObject.closest('.ibox-content').removeClass('sk-loading');
 			$('body').removeClass('inprocess');
 			response = JSON.parse(data);

 			if(response.status == "success")
 			{
 				if(response.mood == "new")
 				{
 					// reset form inputs
 					$('#'+formUnderProcess).trigger("reset");

 					// re-initialise chosen selects
 					$(".chosen-select").trigger('chosen:updated');
 					$(".chosen-select").val('').trigger('chosen:updated');

 					if(formUnderProcess == 'user-form')
 					{
 						$('#rights-markups-area').removeClass('display-none');
 						$('.branch-select-area').removeClass('pointer-none');
 					}

 					if(formUnderProcess == 'school-settings-form')
 					{
 						$('#school-settings-form input[name=name]').val(response.name);
 						$('#school-settings-form input[name=currency]').val(response.currency);
 					}

 					if(formUnderProcess == 'branches-form')
 					{
 						if(response.in_setup == 'yes')
 						{
 							window.location.href = response.redirect_url;
 						}
 					}

 					if(formUnderProcess == 'students-form')
 					{
 						$("#students-form input[name=serial_num]").val(response.student_serial_num);
 					}

 					// if(formUnderProcess == 'employees-form')
 					// {
 					// 	$("#employees-form input[name=serial_num]").val(response.student_serial_num);
 					// }

 					if(formUnderProcess == 'mark-sheet-from')
 					{
 						$("#mark-sheet-list-form select[name=class]").val('').trigger('chosen:updated');
 						$("#mark-sheet-list-form select[name=teacher]").val('').trigger('chosen:updated');
 						$("#mark-sheet-list-form select[name=mamaiz]").val('').trigger('chosen:updated');
 						$("#mark-sheet-list-form select[name=year]").trigger('chosen:updated');
 						$("#mark-sheet-list-form select[name=exam_type]").trigger('chosen:updated');
 						$("#mark-sheet-list-form select[name=subject]").empty();
 						$("#mark-sheet-list-form select[name=student]").empty();
 						$("#mark-sheet-list-form input[name=written_marks]").val('');
 						$("#mark-sheet-list-form input[name=spoken_marks]").val('');
 						$("#mark-sheet-list-form input[name=home_work]").val('');
 						$("#mark-sheet-list-form input[name=activities]").val('');
 						$("#mark-sheet-list-form input[name=total_marks]").val('');
 						$("#mark-sheet-list-form input[name=total_marks]").val('');
 						$("#mark-sheet-form-list-table tbody").html('');
 						$("#mark-sheet-static-row").removeClass('pointer-none');
 					}
 				}

 				if(response.mood == "update")
 				{
 					if(formUnderProcess == 'language-form' || formUnderProcess == 'branches-form')
 					{
 						location.reload(true);
 					}
 				}

 				toastr.options = { closeButton: true, progressBar: true, showMethod: 'slideDown', timeOut: 5000 };
 				toastr.success(response.message_body, response.message_head);
 			}

 			if(response.status == "error")
 			{
 				toastr.options = { closeButton: true, progressBar: true, showMethod: 'slideDown', timeOut: 5000 };
 				toastr.error(response.message_body, response.message_head);
 			}
 		},
 		error: function(data)
 		{
 			// $('.ibox-content').removeClass('sk-loading');
 			formDomObject.closest('.ibox-content').removeClass('sk-loading');
 			$('body').removeClass('inprocess');
 			displayLaravelResponseErrors(data.responseJSON.errors);
 			toastr.options = { closeButton: true, progressBar: true, showMethod: 'slideDown', timeOut: 5000 };
 			toastr.error('System found unprocessable data.', 'Error');
 		}
 	});
 });
 // -------------------------------------------------------------------------------------------------------------------------------------



 // -------------------------------------------------------------------------------------------------------------------------------------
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
 // -------------------------------------------------------------------------------------------------------------------------------------

// get class students
$(document).on("change","#student-fee-form select[name=class]", function()
{
	class_id = $(this).val();
	url = app_url()+'/student-fee/get-class-student'
	$.ajax(
	{
		url: url,
		type: 'POST',
		data: {class_id:class_id},
		success: function(response)
		{
			response = JSON.parse(response);
			$('#student-fee-form select[name=student]').html(response.options);
			$(".chosen-select").trigger('chosen:updated');
			$('#student-fee-form input[name=fee]').val('');
			$('#student-fee-form input[name=transport]').val('');
			$('#student-fee-form input[name=uniform]').val('');
			$('#student-fee-form input[name=books]').val('');
			$('#student-fee-form input[name=discount]').val('');
			$('#student-fee-form input[name=paid]').val('');
			$('#student-fee-form input[name=pending]').val('');
		}
	});
});

// get class students
$(document).on("change","#student-attendence-form select[name=class]", function()
{
	class_id = $(this).val();
	url = app_url()+'/student-fee/get-class-student';
	$.ajax(
	{
		url: url,
		type: 'POST',
		data: {class_id:class_id},
		success: function(response)
		{
			response = JSON.parse(response);
			$('#student-attendence-form select[name=student]').html(response.options);
			$(".chosen-select").trigger('chosen:updated');
		}
	});
});

// get class students
// $(document).on("change","#student-daily-attendence-search-form select[name=class]", function()
// {
// 	class_id = $(this).val();
// 	url = app_url()+'/student-fee/get-class-student'
// 	$.ajax(
// 	{
// 		url: url,
// 		type: 'POST',
// 		data: {class_id:class_id},
// 		success: function(response)
// 		{
// 			response = JSON.parse(response);
// 			$('#student-daily-attendence-search-form select[name=student]').html(response.options);
// 			$(".chosen-select").trigger('chosen:updated');
// 		}
// 	});
// });

// get student fee
$(document).on("change","#student-fee-form select[name=student]",function()
{
	fee = $('#student-fee-form select[name=student] option:selected').attr('data-fee');
	// transport = $('#student-fee-form select[name=student] option:selected').attr('data-transport');
	// uniform = $('#student-fee-form select[name=student] option:selected').attr('data-uniform');
	// books = $('#student-fee-form select[name=student] option:selected').attr('data-books');

	fee = refine_number(fee);
	// transport = refine_number(transport);
	// uniform = refine_number(uniform);
	// books = refine_number(books);

	$('#student-fee-form input[name=fee]').val(fee);
	// $('#student-fee-form input[name=transport]').val(transport);
	// $('#student-fee-form input[name=uniform]').val(uniform);
	// $('#student-fee-form input[name=books]').val(books);
	calculate_student_fee_pending();
});

$(document).on("keyup","#student-fee-form input[name=discount], #student-fee-form input[name=transport], #student-fee-form input[name=uniform], #student-fee-form input[name=books], #student-fee-form input[name=paid]",function()
{
	calculate_student_fee_pending();
});

function calculate_student_fee_pending()
{
	fee = $('#student-fee-form input[name=fee]').val();
	transport = $('#student-fee-form input[name=transport]').val();
	uniform = $('#student-fee-form input[name=uniform]').val();
	books = $('#student-fee-form input[name=books]').val();
	discount = $('#student-fee-form input[name=discount]').val();
	paid = $('#student-fee-form input[name=paid]').val();

	fee = refine_number(fee);
	transport = refine_number(transport);
	uniform = refine_number(uniform);
	books = refine_number(books);
	discount = refine_number(discount);
	paid = refine_number(paid);

	pending = (parseFloat(fee) + parseFloat(transport) + parseFloat(uniform) + parseFloat(books)) - (parseFloat(discount) + parseFloat(paid));
	$('#student-fee-form input[name=pending]').val(pending);
}


$(document).on("change","#employee-salaries-form select[name=employee], #employee-salaries-form select[name=year], #employee-salaries-form select[name=month]",function()
{
	uid = $('#employee-salaries-form select[name=employee] option:selected').val();
	salary = $('#employee-salaries-form select[name=employee] option:selected').attr('data-salary');
	salary = refine_number(salary);
	tazkira = $('#employee-salaries-form select[name=employee] option:selected').attr('data-tazkira');
	year = $('#employee-salaries-form select[name=year] option:selected').val();
	month = $('#employee-salaries-form select[name=month] option:selected').val();
	if(uid != '' && year != '' && month != '')
	{
		url = app_url()+'/employee-salaries/get-employee-attendence';
		$.ajax(
		{
			url: url,
			type: 'POST',
			data: {uid:uid,year:year,month:month},
			success: function(response)
			{
				response = JSON.parse(response);
				if(response.status == 'success')
				{
					$("#employee-salaries-form input[name=tazkira]").val(tazkira);
					$("#employee-salaries-form input[name=basic_salary]").val(salary);
					$("#employee-salaries-form input[name=month_days]").val(response.month_days);
					$("#employee-salaries-form input[name=presents]").val(response.presents);
					$("#employee-salaries-form input[name=absents]").val(response.absents);
					$("#employee-salaries-form input[name=sick]").val(response.sick);
					$("#employee-salaries-form input[name=leave]").val(response.leave);
					calculate_employee_salary_total();
				}

				if(response.status == "error")
				{
					$("#employee-salaries-form").trigger("reset");
					$(".chosen-select").val('').trigger('chosen:updated');
					toastr.options = { closeButton: true, progressBar: true, showMethod: 'slideDown', timeOut: 5000 };
					toastr.error(response.message_body, response.message_head);
				}
			}
		});
	}

	
});

$(document).on("keyup","#employee-salaries-form input[name=overtime], #employee-salaries-form input[name=net_paid_salary]",function(){calculate_employee_salary_total();});

function calculate_employee_salary_total()
{
	basic_salary = $("#employee-salaries-form input[name=basic_salary]").val();
	month_days = $("#employee-salaries-form input[name=month_days]").val();
	presents = $("#employee-salaries-form input[name=presents]").val();
	absents = $("#employee-salaries-form input[name=absents]").val();
	sick = $("#employee-salaries-form input[name=sick]").val();
	leave = $("#employee-salaries-form input[name=leave]").val();
	overtime = $("#employee-salaries-form input[name=overtime]").val();
	net_paid_salary = $("#employee-salaries-form input[name=net_paid_salary]").val();

	basic_salary = refine_number(basic_salary);
	month_days = refine_number(month_days);
	presents = refine_number(presents);
	absents = refine_number(absents);
	sick = refine_number(sick);
	leave = refine_number(leave);
	overtime = refine_number(overtime);
	net_paid_salary = refine_number(net_paid_salary);

	// one day salary of employee
	one_day_salary = basic_salary / month_days;

	// calculate deduction amount
	deduction_days = absents + sick + leave;
	deduction_amount = deduction_days * one_day_salary;

	// calculate total net salary
	gross_salary = overtime + basic_salary;
	net_salary = gross_salary - deduction_amount;

	pending = net_salary - net_paid_salary;

	$("#employee-salaries-form input[name=deduction]").val(deduction_amount);
	$("#employee-salaries-form input[name=net_salary]").val(net_salary);
	$("#employee-salaries-form input[name=pending]").val(pending);
}

function refine_number(amount)
{
	if($.trim(amount).length == 0){ amount = 0; }
	return parseFloat(amount);
}


// Function to student age
$(document).on("change",".student-age-date",function()
{
	console.log('trigger');
	age = '';
	date_of_birth = $(this).val();
	console.log(date_of_birth);

	if($.trim(date_of_birth).length > 0)
	{
		age = calculate_age(date_of_birth);
		$("#students-form input[name=age]").val(age);
	}
});

$(".student-age").persianDatepicker({
    onSelect: function () {
    	date_of_birth = $(".student-age").attr("data-gdate");
    	if($.trim(date_of_birth).length > 0)
    	{
    		age = calculate_age(date_of_birth);
    		$("#students-form input[name=age]").val(age);
    	}
    }
});


// Function to teacher age
$(document).on("change",".employee-age",function()
{
	console.log('trigger');
	age = '';
	date_of_birth = $(this).val();
	console.log(date_of_birth);

	if($.trim(date_of_birth).length > 0)
	{
		age = calculate_age(date_of_birth);
		$("#employees-form input[name=age]").val(age);
	}
});

$(document).on("change",".employee-age-date",function()
{
	console.log('trigger');
	age = '';
	date_of_birth = $(this).val();
	console.log(date_of_birth);

	if($.trim(date_of_birth).length > 0)
	{
		age = calculate_age(date_of_birth);
		$("#employees-form input[name=age]").val(age);
	}
});

$(".employee-age").persianDatepicker({
    onSelect: function () {
    	date_of_birth = $(".employee-age").attr("data-gdate");
    	if($.trim(date_of_birth).length > 0)
    	{
    		age = calculate_age(date_of_birth);
    		$("#employees-form input[name=age]").val(age);
    	}
    }
});


// mark sheet handling
$(document).on("change","#mark-sheet-list-form select[name=class]",function()
{
	$("#mark-sheet-list-form").closest('.ibox-content').addClass('sk-loading');
	class_id = $(this).val();
	url = app_url()+'/mark-sheet/get-class-data';
	$.ajax(
	{
		url: url,
		type: 'POST',
		data: {class_id:class_id},
		success: function(response)
		{
			$("#mark-sheet-list-form").closest('.ibox-content').removeClass('sk-loading');
			response = JSON.parse(response);
			$('#mark-sheet-list-form select[name=student]').html(response.student_options);
			$('#mark-sheet-list-form select[name=subject]').html(response.subject_options);
			$(".chosen-select").trigger('chosen:updated');
		}
	});
});

$(document).on("keyup","#mark-sheet-list-form [name=written_marks], #mark-sheet-list-form [name=spoken_marks], #mark-sheet-list-form [name=home_work], #mark-sheet-list-form [name=activities]",function(){calculate_total_marks($(this));});

function calculate_total_marks(pointer_obj)
{
	exam_type = $('#mark-sheet-list-form [name=exam_type] option:selected').val();

	written_marks = $('#mark-sheet-list-form [name=written_marks]').val();
	spoken_marks = $('#mark-sheet-list-form [name=spoken_marks]').val();
	home_work = $('#mark-sheet-list-form [name=home_work]').val();
	activities = $('#mark-sheet-list-form [name=activities]').val();

	written_marks = refine_number(written_marks);
	spoken_marks = refine_number(spoken_marks);
	home_work = refine_number(home_work);
	activities = refine_number(activities);

	total_marks = written_marks + spoken_marks + home_work + activities;

	if(exam_type == 'mid_term')
	{
		msg_head = $("#langs-span").attr("data-mid-term-marks-error-title");
		msg_text = $("#langs-span").attr("data-mid-term-marks-error-text");
		if(total_marks > 40)
		{
			pointer_obj.val('');
			calculate_total_marks($('#mark-sheet-list-form [name=total_marks]'));
			toastr.options = { closeButton: true, progressBar: true, showMethod: 'slideDown', timeOut: 5000 };
			toastr.error(msg_text, msg_head);
		}
		else
		{
			$('#mark-sheet-list-form [name=total_marks]').val(total_marks);
		}
	}
	else
	{
		msg_head = $("#langs-span").attr("data-annual-marks-error-title");
		msg_text = $("#langs-span").attr("data-annual-marks-error-text");
		if(total_marks > 60)
		{
			pointer_obj.val('');
			calculate_total_marks($('#mark-sheet-list-form [name=total_marks]'));
			toastr.options = { closeButton: true, progressBar: true, showMethod: 'slideDown', timeOut: 5000 };
			toastr.error(msg_text, msg_head);
		}
		else
		{
			$('#mark-sheet-list-form [name=total_marks]').val(total_marks);
		}
	}
}

$(document).on("submit","#mark-sheet-list-form",function(e)
{
	e.preventDefault();
	$(".static-row").addClass("pointer-none");
	class_id = $('#mark-sheet-list-form [name=class] option:selected').val();
	teacher = $('#mark-sheet-list-form [name=teacher] option:selected').val();
	mamaiz = $('#mark-sheet-list-form [name=mamaiz] option:selected').val();
	subject = $('#mark-sheet-list-form [name=subject] option:selected').val();
	year = $('#mark-sheet-list-form [name=year] option:selected').val();
	exam_type = $('#mark-sheet-list-form [name=exam_type] option:selected').val();
	student_id = $('#mark-sheet-list-form [name=student] option:selected').val();
	student_name = $('#mark-sheet-list-form [name=student] option:selected').text();
	written_marks = $('#mark-sheet-list-form [name=written_marks]').val();
	spoken_marks = $('#mark-sheet-list-form [name=spoken_marks]').val();
	home_work = $('#mark-sheet-list-form [name=home_work]').val();
	activities = $('#mark-sheet-list-form [name=activities]').val();
	total_marks = $('#mark-sheet-list-form [name=total_marks]').val();

	written_marks = refine_number(written_marks);
	spoken_marks = refine_number(spoken_marks);
	home_work = refine_number(home_work);
	activities = refine_number(activities);
	total_marks = refine_number(total_marks);


	html_snippet = '<tr style="text-align: center;" class="mark-sheet-tbody-row" id="'+subject+'_'+year+'_'+exam_type+'_'+student_id+'">';
		html_snippet += '<td>';
		html_snippet += '<input type="hidden" name="class[]" value="'+class_id+'">';
		html_snippet += '<input type="hidden" name="teacher[]" value="'+teacher+'">';
		html_snippet += '<input type="hidden" name="mamaiz[]" value="'+mamaiz+'">';
		html_snippet += '<input type="hidden" name="subject[]" value="'+subject+'">';
		html_snippet += '<input type="hidden" name="year[]" value="'+year+'">';
		html_snippet += '<input type="hidden" class="exam_type_calculate" name="exam_type[]" value="'+exam_type+'">';
		html_snippet += '<input type="hidden" name="student[]" value="'+student_id+'">';
			html_snippet += '<span>'+student_name+'</span>';
		html_snippet += '</td>'; 
		html_snippet += '<td>';
			html_snippet += '<input type="text" style="width: 100px; text-align: center;" class="written_marks_calculate" name="written_marks[]" value="'+written_marks+'">';
		html_snippet += '</td>';
		html_snippet += '<td>';
			html_snippet += '<input type="text" style="width: 100px; text-align: center;" class="spoken_marks_calculate" name="spoken_marks[]" value="'+spoken_marks+'">';
		html_snippet += '</td>';
		html_snippet += '<td>';
			html_snippet += '<input type="text" style="width: 100px; text-align: center;" class="home_work_calculate" name="home_work[]" value="'+home_work+'">';
		html_snippet += '</td>';
		html_snippet += '<td>';
			html_snippet += '<input type="text" style="width: 100px; text-align: center;" class="activities_calculate" name="activities[]" value="'+activities+'">';
		html_snippet += '</td>';
		html_snippet += '<td>';
			html_snippet += '<span class="total_marks_span" style="width: 100px; text-align: center;">'+total_marks+'</span>';
			html_snippet += '<input type="hidden" class="total_marks_input" name="total_marks[]" value="'+total_marks+'">';
		html_snippet += '</td>';
		html_snippet += '<td>';
			html_snippet += '<a href="javascript:void(0);" class="btn btn-outline btn-danger  dim mark_sheet_del_btn_trigger" style="padding: 3px 8px 3px 8px !important;"><i class="fa fa-trash"></i></a>';
		html_snippet += '</td>';
	html_snippet += '</tr>';

	if ($('#mark-sheet-form-list-table tbody tr').length == 0)
	{
	    // check if this year class and subject marks already exist in database
	    url = app_url()+'/mark-sheet/get-mark-sheet-data';
	    $.ajax(
	    {
	    	url: url,
	    	type: 'POST',
	    	data: {class_id:class_id, subject:subject, teacher:teacher, year:year, exam_type:exam_type, student_id:student_id},
	    	success: function(response)
	    	{
	    		$("#mark-sheet-list-form").closest('.ibox-content').removeClass('sk-loading');
	    		response = JSON.parse(response);

	    		// if found entry than show message
	    		if(response.status == 'error')
	    		{
	    			toastr.options = { closeButton: true, progressBar: true, showMethod: 'slideDown', timeOut: 5000 };
	    			toastr.error(response.message_body, response.message_head);
	    			$(".static-row").removeClass("pointer-none");
	    		}

	    		// if not found entry than append data
	    		if(response.status == 'success')
	    		{
	    			$('#mark-sheet-form-tbody').append(html_snippet);
	    			$("#mark-sheet-list-form select[name=student]").trigger('chosen:updated');
	    			$("#mark-sheet-list-form select[name=student]").val('').trigger('chosen:updated');
	    			$("#mark-sheet-list-form input[name=written_marks]").val('');
	    			$("#mark-sheet-list-form input[name=spoken_marks]").val('');
	    			$("#mark-sheet-list-form input[name=home_work]").val('');
	    			$("#mark-sheet-list-form input[name=activities]").val('');
	    			$("#mark-sheet-list-form input[name=total_marks]").val('');
	    		}
	    	}
	    });
	}
	else
	{
		// if tboday already has this student tr
		if ($("#mark-sheet-form-list-table tbody tr#"+subject+"_"+year+"_"+exam_type+"_"+student_id+"").length > 0)
		{
			msg_head = $("#langs-span").attr("data-student-exist-marks-error-title");
			msg_text = $("#langs-span").attr("data-student-exist-marks-error-text");
		    toastr.options = { closeButton: true, progressBar: true, showMethod: 'slideDown', timeOut: 5000 };
		    toastr.error(msg_text, msg_head);
		}
		else
		{
			// if new entry than append
		    $('#mark-sheet-form-tbody').append(html_snippet);
		    $("#mark-sheet-list-form select[name=student]").trigger('chosen:updated');
		    $("#mark-sheet-list-form select[name=student]").val('').trigger('chosen:updated');
		    $("#mark-sheet-list-form input[name=written_marks]").val('');
		    $("#mark-sheet-list-form input[name=spoken_marks]").val('');
		    $("#mark-sheet-list-form input[name=home_work]").val('');
		    $("#mark-sheet-list-form input[name=activities]").val('');
		    $("#mark-sheet-list-form input[name=total_marks]").val('');
		}
	}
});

$(document).on("keyup",".written_marks_calculate, .spoken_marks_calculate, .home_work_calculate, .activities_calculate",function(){calculate_mark_sheet_editable_row_totals($(this));});

function calculate_mark_sheet_editable_row_totals(pointer_obj)
{
	pointer_parent = pointer_obj.closest('.mark-sheet-tbody-row');

	written_marks = pointer_parent.find('.written_marks_calculate').val();
	spoken_marks = pointer_parent.find('.spoken_marks_calculate').val();
	home_work = pointer_parent.find('.home_work_calculate').val();
	activities = pointer_parent.find('.activities_calculate').val();
	exam_type = pointer_parent.find('.exam_type_calculate').val();
	console.log(exam_type);

	written_marks = refine_number(written_marks);
	spoken_marks = refine_number(spoken_marks);
	home_work = refine_number(home_work);
	activities = refine_number(activities);

	total_marks = written_marks + spoken_marks + home_work + activities;

	if(exam_type == 'mid_term')
	{
		if(total_marks > 40)
		{
			pointer_obj.val('');
			calculate_mark_sheet_editable_row_totals(pointer_parent.find('.exam_type_calculate'));
			toastr.options = { closeButton: true, progressBar: true, showMethod: 'slideDown', timeOut: 5000 };
			toastr.error("Mid Term Marks must be equal or less than 40", 'Marks Exceeded');
		}
		else
		{
			pointer_parent.find('.total_marks_input').val(total_marks);
			pointer_parent.find('.total_marks_span').text(total_marks);
		}
	}
	else
	{
		if(total_marks > 60)
		{
			pointer_obj.val('');
			calculate_mark_sheet_editable_row_totals(pointer_parent.find('.exam_type_calculate'));
			toastr.options = { closeButton: true, progressBar: true, showMethod: 'slideDown', timeOut: 5000 };
			toastr.error("Mid Term Marks must be equal or less than 60", 'Marks Exceeded');
		}
		else
		{
			pointer_parent.find('.total_marks_input').val(total_marks);
			pointer_parent.find('.total_marks_span').text(total_marks);
		}
	}
}

// del marksheet row
$(document).on("click",".mark_sheet_del_btn_trigger",function(e)
{
	e.preventDefault();
	$(this).closest('tr').remove();
});



// Function to handle age
function calculate_age(date_of_birth)
{
	var now = new Date();
    var past = new Date(date_of_birth);
    var nowYear = now.getFullYear();
    var pastYear = past.getFullYear();
    var age = nowYear - pastYear;

    return age;
}
$(".persian-calender").persianDatepicker();

$(document).on("change","#subject-summary-form select[name=class]",function()
{
	$("#subject-summary-form").closest('.ibox-content').addClass('sk-loading');
	class_id = $(this).val();
	url = app_url()+'/mark-sheet/get-class-data';
	$.ajax(
	{
		url: url,
		type: 'POST',
		data: {class_id:class_id},
		success: function(response)
		{
			$("#subject-summary-form").closest('.ibox-content').removeClass('sk-loading');
			response = JSON.parse(response);
			$('#subject-summary-form select[name=subject]').html(response.subject_options);
			$(".chosen-select").trigger('chosen:updated');
		}
	});
});


$(document).on('keyup','[name=turnover_amount]',function(e)
{
	calculate_fee_remaining_cash();
});

$(document).on('input','[name=turnover_amount]',function(e)
{
	calculate_fee_remaining_cash();
});
function calculate_fee_remaining_cash()
{
	fee_amount = $('[name=fee_amount]').val();
	if($.trim(fee_amount).length == 0){ fee_amount = 0;	}else{ fee_amount = parseFloat(fee_amount);	}
	turnover_amount = $('[name=turnover_amount]').val();
	if($.trim(turnover_amount).length == 0){ turnover_amount = 0; }else{ turnover_amount = parseFloat(turnover_amount); }
	reception_remaining = fee_amount - turnover_amount;
	$('[name=accountant_cash]').val(reception_remaining);
}


// student daily attendence
$(document).on("click",".attendence-trigger-btn",function(e)
{
	e.preventDefault();
	pointer_obj = $(this);
	status = pointer_obj.attr("data-value");
	student_id = pointer_obj.attr("data-student");
	class_id = $("input[name=selected_class]").val();
	day = $("input[name=selected_day]").val();
	year = $("input[name=selected_year]").val();
	month = $("input[name=selected_month]").val();

	if($(this).hasClass("active"))
	{ 
		url = app_url()+'/student-daily-attendence/delete-attendence';
		
		title = $("input[name=mod_st_daily_attendence_del_confirm_heading]").val();
		text = $("input[name=mod_st_daily_attendence_del_confirm_message]").val();
		cancelButtonText = $("input[name=mod_st_daily_attendence_confirm_del_cancel]").val();
		confirmButtonText = $("input[name=mod_st_daily_attendence_confirm_del_btn]").val();
		swal(
		{
		    title: title,
		    text: text,
		    html: true,
		    type: false,
		    showCancelButton: true,
		    cancelButtonText: cancelButtonText,
		    confirmButtonColor: "#1ab394",
		    confirmButtonText: confirmButtonText,
		    closeOnConfirm: true
		},
		function()
		{
			$(".student-daily-attendence-ibox").addClass('sk-loading');
			$.ajax(
			{
				url: url,
				type: 'POST',
				data: {class_id:class_id,student_id:student_id,year:year,month:month,status:status,day:day},
				success: function(response)
				{
					response = JSON.parse(response);

					if(response.status == 'success')
					{
						pointer_obj.removeClass('btn-primary');
						pointer_obj.addClass('btn-danger');
						pointer_obj.find('i').removeClass('fa fa-check');
						pointer_obj.find('i').addClass('fa fa-times');
						pointer_obj.removeClass('active');

						toastr.options = { closeButton: true, progressBar: true, showMethod: 'slideDown', timeOut: 5000 };
						toastr.error(response.message_body,response.message_head);
						$(".student-daily-attendence-ibox").removeClass('sk-loading');
					}
				}
			});
		});
	}
	else
	{
		url = app_url()+'/student-daily-attendence/save-attendence';
		
		title = $("input[name=mod_st_daily_attendence_confirm_heading]").val();
		text = $("input[name=mod_st_daily_attendence_confirm_message]").val();
		cancelButtonText = $("input[name=mod_st_daily_attendence_cancel_btn_text]").val();
		confirmButtonText = $("input[name=mod_st_daily_attendence_confirm_btn_text]").val();
		swal(
		{
		    title: title,
		    text: text,
		    html: true,
		    type: false,
		    showCancelButton: true,
		    cancelButtonText: cancelButtonText,
		    confirmButtonColor: "#1ab394",
		    confirmButtonText: confirmButtonText,
		    closeOnConfirm: true
		},
		function()
		{
			$(".student-daily-attendence-ibox").addClass('sk-loading');
			$.ajax(
			{
				url: url,
				type: 'POST',
				data: {class_id:class_id,student_id:student_id,year:year,month:month,status:status,day:day},
				success: function(response)
				{
					response = JSON.parse(response);

					if(response.status == 'success')
					{
						pointer_parent = pointer_obj.closest('.student-attendence-tr-row');

						pointer_parent.find('.active').removeClass('btn-primary');
						pointer_parent.find('.active').find('i').removeClass('fa fa-check');
						pointer_parent.find('.active').addClass('btn-danger');
						pointer_parent.find('.active').find('i').addClass('fa fa-times');
						pointer_parent.find('.active').removeClass('active');

						pointer_obj.removeClass('btn-danger');
						pointer_obj.addClass('btn-primary');
						pointer_obj.find('i').removeClass('fa fa-times');
						pointer_obj.find('i').addClass('fa fa-check');
						pointer_obj.addClass('active');

						toastr.options = { closeButton: true, progressBar: true, showMethod: 'slideDown', timeOut: 5000 };
						toastr.success(response.message_body,response.message_head);
						$(".student-daily-attendence-ibox").removeClass('sk-loading');
					}
				}
			});
		});
	}
});

// employee daily attendence
$(document).on("click",".employee-attendence-trigger-btn",function(e)
{
	e.preventDefault();
	pointer_obj = $(this);
	status = pointer_obj.attr("data-value");
	employee_id = pointer_obj.attr("data-employee");
	year = $("input[name=selected_year]").val();
	month = $("input[name=selected_month]").val();
	day = $("input[name=selected_day]").val();

	if($(this).hasClass("active"))
	{ 
		url = app_url()+'/employee-daily-attendence/delete-attendence';
		
		title = $("input[name=mod_em_daily_attendence_del_confirm_heading]").val();
		text = $("input[name=mod_em_daily_attendence_del_confirm_message]").val();
		cancelButtonText = $("input[name=mod_em_daily_attendence_confirm_del_cancel]").val();
		confirmButtonText = $("input[name=mod_em_daily_attendence_confirm_del_btn]").val();
		swal(
		{
		    title: title,
		    text: text,
		    html: true,
		    type: false,
		    showCancelButton: true,
		    cancelButtonText: cancelButtonText,
		    confirmButtonColor: "#1ab394",
		    confirmButtonText: confirmButtonText,
		    closeOnConfirm: true
		},
		function()
		{
			$(".employee-daily-attendence-ibox").addClass('sk-loading');
			$.ajax(
			{
				url: url,
				type: 'POST',
				data: {employee_id:employee_id,year:year,month:month,status:status,day:day},
				success: function(response)
				{
					response = JSON.parse(response);

					if(response.status == 'success')
					{
						pointer_obj.removeClass('btn-primary');
						pointer_obj.addClass('btn-danger');
						pointer_obj.find('i').removeClass('fa fa-check');
						pointer_obj.find('i').addClass('fa fa-times');
						pointer_obj.removeClass('active');

						toastr.options = { closeButton: true, progressBar: true, showMethod: 'slideDown', timeOut: 5000 };
						toastr.error(response.message_body,response.message_head);
						$(".employee-daily-attendence-ibox").removeClass('sk-loading');
					}
				}
			});
		});
	}
	else
	{
		url = app_url()+'/employee-daily-attendence/save-attendence';
		
		title = $("input[name=mod_em_daily_attendence_confirm_heading]").val();
		text = $("input[name=mod_em_daily_attendence_confirm_message]").val();
		cancelButtonText = $("input[name=mod_em_daily_attendence_cancel_btn_text]").val();
		confirmButtonText = $("input[name=mod_em_daily_attendence_confirm_btn_text]").val();
		swal(
		{
		    title: title,
		    text: text,
		    html: true,
		    type: false,
		    showCancelButton: true,
		    cancelButtonText: cancelButtonText,
		    confirmButtonColor: "#1ab394",
		    confirmButtonText: confirmButtonText,
		    closeOnConfirm: true
		},
		function()
		{
			$(".employee-daily-attendence-ibox").addClass('sk-loading');
			$.ajax(
			{
				url: url,
				type: 'POST',
				data: {employee_id:employee_id,year:year,month:month,status:status,day:day},
				success: function(response)
				{
					response = JSON.parse(response);

					if(response.status == 'success')
					{
						pointer_parent = pointer_obj.closest('.employee-attendence-tr-row');

						pointer_parent.find('.active').removeClass('btn-primary');
						pointer_parent.find('.active').find('i').removeClass('fa fa-check');
						pointer_parent.find('.active').addClass('btn-danger');
						pointer_parent.find('.active').find('i').addClass('fa fa-times');
						pointer_parent.find('.active').removeClass('active');

						pointer_obj.removeClass('btn-danger');
						pointer_obj.addClass('btn-primary');
						pointer_obj.find('i').removeClass('fa fa-times');
						pointer_obj.find('i').addClass('fa fa-check');
						pointer_obj.addClass('active');

						toastr.options = { closeButton: true, progressBar: true, showMethod: 'slideDown', timeOut: 5000 };
						toastr.success(response.message_body,response.message_head);
						$(".employee-daily-attendence-ibox").removeClass('sk-loading');
					}
				}
			});
		});
	}
});

$(document).on("click",".db-list-redirect-trigger",function()
{
	url = $(this).attr("data-url");
	window.location.href = url;
});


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

$(document).on('submit','#student-attendence-filter-form',function(e)
{
	e.preventDefault();
	url = $(this).attr('action');
	url = get_query_string(url,['class','student','year','month']);
	window.location.href = url;
});

$(document).on('submit','#student-fee-filter-form',function(e)
{
	e.preventDefault();
	url = $(this).attr('action');
	url = get_query_string(url,['class','student','year','month']);
	window.location.href = url;
});

$(document).on('submit','#teacher-attendence-filter-form',function(e)
{
	e.preventDefault();
	url = $(this).attr('action');
	url = get_query_string(url,['teacher','year','month']);
	window.location.href = url;
});

$(document).on('submit','#employee-filter-form',function(e)
{
	e.preventDefault();
	url = $(this).attr('action');
	url = get_query_string(url,['type']);
	window.location.href = url;
});
$(document).on('submit','#employee-salaries-filter-form',function(e)
{
	e.preventDefault();
	url = $(this).attr('action');
	url = get_query_string(url,['employee','year','month']);
	window.location.href = url;
});
$(document).on('submit','#mark-sheet-filter-form',function(e)
{
	e.preventDefault();
	url = $(this).attr('action');
	url = get_query_string(url,['class','year','exam_type']);
	window.location.href = url;
});
$(document).on('submit','#expenses-filter-form',function(e)
{
	e.preventDefault();
	url = $(this).attr('action');
	url = get_query_string(url,['type','wallet','from','to']);
	window.location.href = url;
});

$(document).on('submit','#books-report-filter-form',function(e)
{
	e.preventDefault();
	url = $(this).attr('action');
	url = get_query_string(url,['from','to','class']);
	window.location.href = url;
});

$(document).on('submit','#uniform-report-filter-form',function(e)
{
	e.preventDefault();
	url = $(this).attr('action');
	url = get_query_string(url,['from','to','class']);
	window.location.href = url;
});

$(document).on('submit','#transport-report-filter-form',function(e)
{
	e.preventDefault();
	url = $(this).attr('action');
	url = get_query_string(url,['from','to','class']);
	window.location.href = url;
});

$(document).on('submit','#accountant-wallet-filter-form',function(e)
{
	e.preventDefault();
	url = $(this).attr('action');
	url = get_query_string(url,['from','to']);
	window.location.href = url;
});

$(document).on('submit','#manager-wallet-filter-form',function(e)
{
	e.preventDefault();
	url = $(this).attr('action');
	url = get_query_string(url,['from','to']);
	window.location.href = url;
});

$(document).on('submit','#turnover-filter-form',function(e)
{
	e.preventDefault();
	url = $(this).attr('action');
	url = get_query_string(url,['from','to']);
	window.location.href = url;
});

$(document).on('submit','#student-daily-attendence-search-form',function(e)
{
	e.preventDefault();
	url = $(this).attr('action');
	url = get_query_string(url,['class','search_date']);
	window.location.href = url;
});

$(document).on('submit','#employee-daily-attendence-search-form',function(e)
{
	e.preventDefault();
	url = $(this).attr('action');
	url = get_query_string(url,['search_date']);
	window.location.href = url;
});

// CHECK ALL RIGHTS
$(document).on('change','#check-all-rights',function(e)
{
	if($(this).is(':checked'))
	{
		$('.rights-row').find('td').find('[type=checkbox]').prop('checked',true);
	}
	else
	{
		$('.rights-row').find('td').find('[type=checkbox]').prop('checked',false);
	}
});

// check all module rights
$(document).on('change','.all-module-checker',function(e)
{
	if($(this).is(':checked'))
	{
		$(this).closest('tr').siblings('tr').find('[type=checkbox]').prop('checked',true);
	}
	else
	{
		$(this).closest('tr').siblings('tr').find('[type=checkbox]').prop('checked',false);
	}
});

// get class students
$(document).on("click",".device-attendence-btn", function()
{
	url = app_url()+'/student-daily-attendence/get-device-attendence'
	$.ajax(
	{
		url: url,
		type: 'POST',
		success: function(response)
		{
			response = JSON.parse(response);
			if(response.status == 'success')
			{
				toastr.options = { closeButton: true, progressBar: true, showMethod: 'slideDown', timeOut: 5000 };
				toastr.success(response.message_body, response.message_head);
				location.reload();
			}

			if(response.status == 'error')
			{
				toastr.options = { closeButton: true, progressBar: true, showMethod: 'slideDown', timeOut: 5000 };
				toastr.error(response.message_body, response.message_head);
			}
		}
	});
});