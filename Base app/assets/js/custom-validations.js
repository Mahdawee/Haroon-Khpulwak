// Class definition

var EXCHANGE_form = function () {

    var _EXCHANGE_form = function () {

        FormValidation.formValidation(
            document.getElementById('exchange-form'),
            {
                fields: {
                    exchange_date: { validators: { notEmpty: { message: 'Input is required' } } },
                    purchase_currency: { validators: { notEmpty: { message: 'Input is required' } } },
                    sale_currency: { validators: { notEmpty: { message: 'Input is required' } } },
                    rate: { validators: { notEmpty: { message: 'Input is required' }, digits: { message: 'Digits only' } } },
                    purchase_amount: { validators: { notEmpty: { message: 'Input is required' }, digits: { message: 'Digits only' } } },
                },
                plugins: {
                    trigger: new FormValidation.plugins.Trigger(), // Validate fields when clicking the Submit button
                    submitButton: new FormValidation.plugins.SubmitButton(), // Submit the form when all fields are valid
                    // defaultSubmit: new FormValidation.plugins.DefaultSubmit(),
                    bootstrap: new FormValidation.plugins.Bootstrap({eleInvalidClass: '',eleValidClass: '',}) // Bootstrap Framework Integration
                }
            }
        )
        .on('core.form.valid', function()
        {
            // form is valid
            $('#exchange-form').submit();
        })
        .on('core.form.invalid', function()
        {
            // form is valid
            console.log('Form invalid state');
        });
    }

    return {
        // public functions
        init: function() {
            _EXCHANGE_form();
        }
    };
}();

var CHEQUE_form = function () {

    var _CHEQUE_form = function () {

        FormValidation.formValidation(
            document.getElementById('cheque-form'),
            {
                fields: {
                    cheque_date: { validators: { notEmpty: { message: 'Input is required' } } },
                    cheque_num: { validators: { notEmpty: { message: 'Input is required' } } },
                    cheque_account: { validators: { notEmpty: { message: 'Input is required' } } },
                    cheque_currency: { validators: { notEmpty: { message: 'Input is required' } } },
                    cheque_amount: { validators: { notEmpty: { message: 'Input is required' }, digits: { message: 'Digits only' } } },
                },
                plugins: {
                    trigger: new FormValidation.plugins.Trigger(), // Validate fields when clicking the Submit button
                    submitButton: new FormValidation.plugins.SubmitButton(), // Submit the form when all fields are valid
                    // defaultSubmit: new FormValidation.plugins.DefaultSubmit(),
                    bootstrap: new FormValidation.plugins.Bootstrap({eleInvalidClass: '',eleValidClass: '',}) // Bootstrap Framework Integration
                }
            }
        )
        .on('core.form.valid', function()
        {
            // form is valid
            $('#cheque-form').submit();
        })
        .on('core.form.invalid', function()
        {
            // form is valid
            console.log('Form invalid state');
        });
    }

    return {
        // public functions
        init: function() {
            _CHEQUE_form();
        }
    };
}();

var CUSTOMERS_form = function () {

    var _CUSTOMERS_form = function () {

        FormValidation.formValidation(
            document.getElementById('customer-form'),
            {
                fields: {
                    firstname: { validators: { notEmpty: { message: 'Input is required' } } },
                    lastname: { validators: { notEmpty: { message: 'Input is required' } } },
                    account: { validators: { notEmpty: { message: 'Input is required' } } },
                },
                plugins: {
                    trigger: new FormValidation.plugins.Trigger(), // Validate fields when clicking the Submit button
                    submitButton: new FormValidation.plugins.SubmitButton(), // Submit the form when all fields are valid
                    // defaultSubmit: new FormValidation.plugins.DefaultSubmit(),
                    bootstrap: new FormValidation.plugins.Bootstrap({eleInvalidClass: '',eleValidClass: '',}) // Bootstrap Framework Integration
                }
            }
        )
        .on('core.form.valid', function()
        {
            // form is valid
            $('#customer-form').submit();
        })
        .on('core.form.invalid', function()
        {
            // form is valid
            console.log('Form invalid state');
        });
    }

    return {
        // public functions
        init: function() {
            _CUSTOMERS_form();
        }
    };
}();

var JOURNAL_MULTIPLE_ENTRIES_form = function () {

    var _JOURNAL_MULTIPLE_ENTRIES_form = function () {

        FormValidation.formValidation(
            document.getElementById('journal-form-multiple-entries'),
            {
                fields: {
                    account: { validators: { notEmpty: { message: 'Input is required' } } },
                    currency: { validators: { notEmpty: { message: 'Input is required' } } },
                    amount: { validators: { notEmpty: { message: 'Input is required' }, digits: { message: 'Digits only' } } },
                },
                plugins: {
                    trigger: new FormValidation.plugins.Trigger(), // Validate fields when clicking the Submit button
                    submitButton: new FormValidation.plugins.SubmitButton(), // Submit the form when all fields are valid
                    // defaultSubmit: new FormValidation.plugins.DefaultSubmit(),
                    bootstrap: new FormValidation.plugins.Bootstrap({eleInvalidClass: '',eleValidClass: '',}) // Bootstrap Framework Integration
                }
            }
        )
        .on('core.form.valid', function()
        {
            // form is valid
            $('#journal-form-multiple-entries').submit();
        })
        .on('core.form.invalid', function()
        {
            // form is valid
            console.log('Form invalid state');
        });
    }

    return {
        // public functions
        init: function() {
            _JOURNAL_MULTIPLE_ENTRIES_form();
        }
    };
}();

var EXPCAT_form = function () {

    var _EXPCAT_form = function () {

        FormValidation.formValidation(
            document.getElementById('expense-categories-form'),
            {
                fields: {
                    name: { validators: { notEmpty: { message: 'Input is required' } } },
                },
                plugins: {
                    trigger: new FormValidation.plugins.Trigger(), // Validate fields when clicking the Submit button
                    submitButton: new FormValidation.plugins.SubmitButton(), // Submit the form when all fields are valid
                    // defaultSubmit: new FormValidation.plugins.DefaultSubmit(),
                    bootstrap: new FormValidation.plugins.Bootstrap({eleInvalidClass: '',eleValidClass: '',}) // Bootstrap Framework Integration
                }
            }
        )
        .on('core.form.valid', function()
        {
            // form is valid
            $('#expense-categories-form').submit();
        })
        .on('core.form.invalid', function()
        {
            // form is valid
            console.log('Form invalid state');
        });
    }

    return {
        // public functions
        init: function() {
            _EXPCAT_form();
        }
    };
}();

var EXPENSES_form = function () {

    var _EXPENSES_form = function () {

        FormValidation.formValidation(
            document.getElementById('expense-form'),
            {
                fields: {
                    expense_date: { validators: { notEmpty: { message: 'Input is required' } } },
                    expense_title: { validators: { notEmpty: { message: 'Input is required' } } },
                    expense_category: { validators: { notEmpty: { message: 'Input is required' } } },
                    expense_currency_1: { validators: { notEmpty: { message: 'Input is required' } } },
                    expense_amount_1: { validators: { notEmpty: { message: 'Input is required' }, digits: { message: 'Digits only' } } },
                },
                plugins: {
                    trigger: new FormValidation.plugins.Trigger(), // Validate fields when clicking the Submit button
                    submitButton: new FormValidation.plugins.SubmitButton(), // Submit the form when all fields are valid
                    // defaultSubmit: new FormValidation.plugins.DefaultSubmit(),
                    bootstrap: new FormValidation.plugins.Bootstrap({eleInvalidClass: '',eleValidClass: '',}) // Bootstrap Framework Integration
                }
            }
        )
        .on('core.form.valid', function()
        {
            // form is valid
            $('#expense-form').submit();
        })
        .on('core.form.invalid', function()
        {
            // form is valid
            console.log('Form invalid state');
        });
    }

    return {
        // public functions
        init: function() {
            _EXPENSES_form();
        }
    };
}();

var BRANCHES_form = function () {

    var _BRANCHES_form = function () {

        FormValidation.formValidation(
            document.getElementById('branch-form'),
            {
                fields: {
                    name: { validators: { notEmpty: { message: 'Input is required' } } },
                },
                plugins: {
                    trigger: new FormValidation.plugins.Trigger(), // Validate fields when clicking the Submit button
                    submitButton: new FormValidation.plugins.SubmitButton(), // Submit the form when all fields are valid
                    // defaultSubmit: new FormValidation.plugins.DefaultSubmit(),
                    bootstrap: new FormValidation.plugins.Bootstrap({eleInvalidClass: '',eleValidClass: '',}) // Bootstrap Framework Integration
                }
            }
        )
        .on('core.form.valid', function()
        {
            // form is valid
            $('#branch-form').submit();
        })
        .on('core.form.invalid', function()
        {
            // form is valid
            console.log('Form invalid state');
        });
    }

    return {
        // public functions
        init: function() {
            _BRANCHES_form();
        }
    };
}();


var CURRENCIES_form = function () {

    var _CURRENCIES_form = function () {

        FormValidation.formValidation(
            document.getElementById('currency-form'),
            {
                fields: {
                    name: { validators: { notEmpty: { message: 'Input is required' } } },
                    symbol: { validators: { notEmpty: { message: 'Input is required' } } },
                },
                plugins: {
                    trigger: new FormValidation.plugins.Trigger(), // Validate fields when clicking the Submit button
                    submitButton: new FormValidation.plugins.SubmitButton(), // Submit the form when all fields are valid
                    // defaultSubmit: new FormValidation.plugins.DefaultSubmit(),
                    bootstrap: new FormValidation.plugins.Bootstrap({eleInvalidClass: '',eleValidClass: '',}) // Bootstrap Framework Integration
                }
            }
        )
        .on('core.form.valid', function()
        {
            // form is valid
            $('#currency-form').submit();
        })
        .on('core.form.invalid', function()
        {
            // form is valid
            console.log('Form invalid state');
        });
    }

    return {
        // public functions
        init: function() {
            _CURRENCIES_form();
        }
    };
}();

var USERS_form = function () {

    var _USERS_form = function () {

        FormValidation.formValidation(
            document.getElementById('user-form'),
            {
                fields: {
                    name: { validators: { notEmpty: { message: 'Input is required' } } },
                    username: { validators: { notEmpty: { message: 'Input is required' } } },
                },
                plugins: {
                    trigger: new FormValidation.plugins.Trigger(), // Validate fields when clicking the Submit button
                    submitButton: new FormValidation.plugins.SubmitButton(), // Submit the form when all fields are valid
                    // defaultSubmit: new FormValidation.plugins.DefaultSubmit(),
                    bootstrap: new FormValidation.plugins.Bootstrap({eleInvalidClass: '',eleValidClass: '',}) // Bootstrap Framework Integration
                }
            }
        )
        .on('core.form.valid', function()
        {
            // form is valid
            $('#user-form').submit();
        })
        .on('core.form.invalid', function()
        {
            // form is valid
            console.log('Form invalid state');
        });
    }

    return {
        // public functions
        init: function() {
            _USERS_form();
        }
    };
}();

var PARTNER_form = function () {

    var _PARTNER_form = function () {

        FormValidation.formValidation(
            document.getElementById('partners-form'),
            {
                fields: {
                    name: { validators: { notEmpty: { message: 'Input is required' } } },
                },
                plugins: {
                    trigger: new FormValidation.plugins.Trigger(), // Validate fields when clicking the Submit button
                    submitButton: new FormValidation.plugins.SubmitButton(), // Submit the form when all fields are valid
                    // defaultSubmit: new FormValidation.plugins.DefaultSubmit(),
                    bootstrap: new FormValidation.plugins.Bootstrap({eleInvalidClass: '',eleValidClass: '',}) // Bootstrap Framework Integration
                }
            }
        )
        .on('core.form.valid', function()
        {
            // form is valid
            $('#partners-form').submit();
        })
        .on('core.form.invalid', function()
        {
            // form is valid
            console.log('Form invalid state');
        });
    }

    return {
        // public functions
        init: function() {
            _PARTNER_form();
        }
    };
}();

var AGENTS_form = function () {

    var _AGENTS_form = function () {

        FormValidation.formValidation(
            document.getElementById('agents-form'),
            {
                fields: {
                    name: { validators: { notEmpty: { message: 'Input is required' } } },
                },
                plugins: {
                    trigger: new FormValidation.plugins.Trigger(), // Validate fields when clicking the Submit button
                    submitButton: new FormValidation.plugins.SubmitButton(), // Submit the form when all fields are valid
                    // defaultSubmit: new FormValidation.plugins.DefaultSubmit(),
                    bootstrap: new FormValidation.plugins.Bootstrap({eleInvalidClass: '',eleValidClass: '',}) // Bootstrap Framework Integration
                }
            }
        )
        .on('core.form.valid', function()
        {
            // form is valid
            $('#agents-form').submit();
        })
        .on('core.form.invalid', function()
        {
            // form is valid
            console.log('Form invalid state');
        });
    }

    return {
        // public functions
        init: function() {
            _AGENTS_form();
        }
    };
}();


var SENTHAWALA_form = function () {

    var _SENTHAWALA_form = function () {

        FormValidation.formValidation(
            document.getElementById('sent-hawala-form'),
            {
                fields: {
                    hawala_num: { validators: { notEmpty: { message: 'Input is required' } } },
                    sender_name: { validators: { notEmpty: { message: 'Input is required' } } },
                    reciever_name: { validators: { notEmpty: { message: 'Input is required' } } },
                    send_currency: { validators: { notEmpty: { message: 'Input is required' } } },
                    recieved_currency: { validators: { notEmpty: { message: 'Input is required' } } },
                    from_account: { validators: { notEmpty: { message: 'Input is required' } } },
                    to_account: { validators: { notEmpty: { message: 'Input is required' } } },
                    send_amount: { validators: { notEmpty: { message: 'Input is required' }, digits: { message: 'Digits only' } } },
                    recieved_amount: { validators: { notEmpty: { message: 'Input is required' } } },
                },
                plugins: {
                    trigger: new FormValidation.plugins.Trigger(), // Validate fields when clicking the Submit button
                    submitButton: new FormValidation.plugins.SubmitButton(), // Submit the form when all fields are valid
                    // defaultSubmit: new FormValidation.plugins.DefaultSubmit(),
                    bootstrap: new FormValidation.plugins.Bootstrap({eleInvalidClass: '',eleValidClass: '',}) // Bootstrap Framework Integration
                }
            }
        )
        .on('core.form.valid', function()
        {
            // form is valid
            $('#sent-hawala-form').submit();
        })
        .on('core.form.invalid', function()
        {
            // form is valid
            console.log('Form invalid state');
        });
    }

    return {
        // public functions
        init: function() {
            _SENTHAWALA_form();
        }
    };
}();



jQuery(document).ready(function() { EXCHANGE_form.init(); });

jQuery(document).ready(function() { CHEQUE_form.init(); });

jQuery(document).ready(function() { CUSTOMERS_form.init(); });

jQuery(document).ready(function() { JOURNAL_MULTIPLE_ENTRIES_form.init(); });

jQuery(document).ready(function() { EXPCAT_form.init(); });

jQuery(document).ready(function() { EXPENSES_form.init(); });

jQuery(document).ready(function() { BRANCHES_form.init(); });

jQuery(document).ready(function() { CURRENCIES_form.init(); });

jQuery(document).ready(function() { USERS_form.init(); });

jQuery(document).ready(function() { PARTNER_form.init(); });

jQuery(document).ready(function() { AGENTS_form.init(); });

jQuery(document).ready(function() { SENTHAWALA_form.init(); });