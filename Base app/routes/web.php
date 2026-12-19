<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

// default route
Route::get('/', 'Authentication@index');

// refresh csrf route
Route::get('/refresh-token', 'Authentication@refresh_token');

// session control routes
Route::get('/login', 'Authentication@index');
Route::post('/do_login', 'Authentication@login');
Route::get('/logout', 'Authentication@logout');

// dashboard route
Route::get('/dashboard', 'Admin@dashboard');
Route::get('/dashboard-print', 'Admin@dashboard_print');
Route::get('/dashboard-roznamcha', 'Admin@roznamcha');
Route::get('/dashboard-roznamcha-print', 'Admin@roznamcha_voucher');

Route::get('/dashboard-roznamcha-single', 'Admin@roznamcha_single');
Route::get('/dashboard-roznamcha-single-print', 'Admin@roznamcha_voucher_single');
Route::get('/daily-transactions', 'Admin@daily_transactions');
Route::get('/update-database', 'Admin@update_database');
Route::get('/restore-database', 'Admin@restore_database');

Route::get('/save-profit-loss', 'Admin@save_profit_loss');
Route::get('/save-db-note', 'Admin@save_db_note');
Route::get('/save-db-exchange-data', 'Admin@update_db_exchange_data');

// Branches routes
Route::get('/branches', 'Branch@view');
Route::get('/branches/add', 'Branch@add');
Route::post('/branches/save', 'Branch@save');
Route::get('/branches/edit/{id}', 'Branch@edit');
Route::post('/branches/update/{id}', 'Branch@update');
Route::get('/branches/delete/{id}', 'Branch@delete');

// users routes
Route::get('/users', 'Users@view');
Route::get('/users/add', 'Users@add');
Route::post('/users/save', 'Users@save');
Route::get('/users/edit/{id}', 'Users@edit');
Route::post('/users/update/{id}', 'Users@update');
Route::get('/users/delete/{id}', 'Users@delete');

// Currencies Routes
Route::get('/currencies', 'Currencies@view');
Route::get('/currencies/add', 'Currencies@add');
Route::post('/currencies/save', 'Currencies@save');
Route::get('/currencies/edit/{id}', 'Currencies@edit');
Route::post('/currencies/update/{id}', 'Currencies@update');
Route::get('/currencies/delete/{id}', 'Currencies@delete');

Route::get('/currencies/update-db-rate/{id}', 'Currencies@update_db_rate');
Route::get('/currencies/update-balance-db-rate/{id}', 'Currencies@update__balance_db_rate');
Route::get('/currencies/update-balance-db-formula/{id}', 'Currencies@update__balance_db_formula');
Route::get('/currencies/update-balance-micro-formula/{id}', 'Currencies@update__balance_micro_formula');

// Customers Routes
Route::get('/customers', 'Customers@view');
Route::get('/customers/hakiki', 'Customers@hakiki');
Route::get('/customers/hokmy', 'Customers@hokmy');
Route::get('/customers/mawqat', 'Customers@mawqat');
Route::get('/customers/bank', 'Customers@bank');
Route::get('/customers/sarafy', 'Customers@sarafy');

Route::get('/customers/add', 'Customers@add');
Route::post('/customers/save', 'Customers@save');
Route::get('/customers/edit/{id}', 'Customers@edit');
Route::post('/customers/update/{id}', 'Customers@update');
Route::get('/customers/delete/{id}', 'Customers@delete');
Route::get('/customers/delete-balance/{id}', 'Customers@delete_balance');
Route::get('/customers/profile/{id}', 'Customers@profile');
Route::get('/customers/statement/{id}', 'Customers@statement');
Route::get('/customers/statement-all/{id}', 'Customers@statement_all');
Route::get('/customers/voucher-all/{id}', 'Customers@voucher_all');
Route::get('/customers/voucher/{id}', 'Customers@voucher');
Route::get('/customers/statement-all-customers', 'Customers@statement_all_customers');
Route::get('/customers/statement-all-commissions', 'Customers@statement_all_commissions');

Route::post('/customers/check-finger', 'Customers@check_finger');

// user statemetn
Route::get('/customers/user/statement/{id}', 'Customers@statement_user');
Route::get('/customers/user/statement-all/{id}', 'Customers@statement_all_user');
Route::get('/customers/user/voucher-all/{id}', 'Customers@voucher_all_user');
Route::get('/customers/user/voucher/{id}', 'Customers@voucher_user');

// journal routes
Route::get('/journal', 'Journal@view');
Route::get('/journal/add', 'Journal@add');
Route::get('/journal/credit', 'Journal@credit');
Route::get('/journal/debit', 'Journal@debit');
Route::post('/journal/save', 'Journal@save');
Route::post('/journal/save-multiple', 'Journal@save_multiple');
Route::post('/journal/save-multiple-form', 'Journal@save_multiple_form');
Route::get('/journal/edit/{id}', 'Journal@edit');
Route::post('/journal/update/{id}', 'Journal@update');
Route::get('/journal/voucher/{id}', 'Journal@voucher');
Route::get('/journal/delete/{id}', 'Journal@delete');
Route::post('/journal/save-daily-transaction', 'Journal@save_daily_transaction');
Route::post('/journal/save-columns', 'Journal@save_columns');

// exchange routes
Route::get('/exchange', 'Exchange@view');
Route::get('/exchange/add', 'Exchange@add');
Route::post('/exchange/save', 'Exchange@save');
Route::get('/exchange/edit/{id}', 'Exchange@edit');
Route::post('/exchange/update/{id}', 'Exchange@update');
Route::get('/exchange/delete/{id}', 'Exchange@delete');
Route::get('/exchange/voucher/{id}', 'Exchange@voucher');
Route::get('/exchange/transaction-exchange', 'Exchange@transaction_exchange');
Route::post('/exchange/save-daily-transaction', 'Exchange@save_daily_transaction');

// Transaction routes
Route::get('/transactions', 'Transactions@view');
Route::get('/transactions/add', 'Transactions@add');
Route::post('/transactions/save', 'Transactions@save');
Route::get('/transactions/edit/{id}', 'Transactions@edit');
Route::post('/transactions/update/{id}', 'Transactions@update');
Route::get('/transactions/status/{id}', 'Transactions@status');
Route::get('/transactions/delete/{id}', 'Transactions@delete');
Route::get('/transactions/voucher/{id}', 'Transactions@voucher');
Route::post('/transactions/save-muliplte-form', 'Transactions@save_multiple');


// Transaction routes
Route::get('/channel-transactions', 'ChannelTransactions@view');
Route::get('/channel-transactions/add', 'ChannelTransactions@add');
Route::post('/channel-transactions/save', 'ChannelTransactions@save');
Route::get('/channel-transactions/edit/{id}', 'ChannelTransactions@edit');
Route::post('/channel-transactions/update/{id}', 'ChannelTransactions@update');
Route::get('/channel-transactions/status/{id}', 'ChannelTransactions@status');
Route::get('/channel-transactions/delete/{id}', 'ChannelTransactions@delete');
Route::get('/channel-transactions/voucher/{id}', 'ChannelTransactions@voucher');
Route::post('/channel-transactions/save-muliplte-form', 'ChannelTransactions@save_multiple');

// Cheques routes
Route::get('/cheques', 'Cheques@view');
Route::get('/cheques/add', 'Cheques@add');
Route::post('/cheques/save', 'Cheques@save');
Route::get('/cheques/edit/{id}', 'Cheques@edit');
Route::post('/cheques/update/{id}', 'Cheques@update');
Route::get('/cheques/status/{id}', 'Cheques@status');
Route::get('/cheques/delete/{id}', 'Cheques@delete');
Route::get('/cheques/voucher/{id}', 'Cheques@voucher');

// Expenses routes
Route::get('/expenses', 'Expenses@view');
Route::get('/expenses/add', 'Expenses@add');
Route::post('/expenses/save', 'Expenses@save');
Route::get('/expenses/edit/{id}', 'Expenses@edit');
Route::post('/expenses/update/{id}', 'Expenses@update');
Route::get('/expenses/delete/{id}', 'Expenses@delete');
Route::get('/expenses/voucher/{id}', 'Expenses@voucher');

Route::get('/expenses/categories', 'Expenses@categories_view');
Route::get('/expenses/categories/add', 'Expenses@categories_add');
Route::post('/expenses/categories/save', 'Expenses@categories_save');
Route::get('/expenses/categories/edit/{id}', 'Expenses@categories_edit');
Route::post('/expenses/categories/update/{id}', 'Expenses@categories_update');
Route::get('/expenses/categories/delete/{id}', 'Expenses@categories_delete');

Route::get('/taxes', 'Taxes@view');
Route::get('/taxes/add', 'Taxes@add');
Route::post('/taxes/save', 'Taxes@save');
Route::get('/taxes/edit/{id}', 'Taxes@edit');
Route::post('/taxes/update/{id}', 'Taxes@update');
Route::get('/taxes/delete/{id}', 'Taxes@delete');
Route::get('/taxes/voucher/{id}', 'Taxes@voucher');

Route::get('/taxes/categories', 'Taxes@categories_view');
Route::get('/taxes/categories/add', 'Taxes@categories_add');
Route::post('/taxes/categories/save', 'Taxes@categories_save');
Route::get('/taxes/categories/edit/{id}', 'Taxes@categories_edit');
Route::post('/taxes/categories/update/{id}', 'Taxes@categories_update');
Route::get('/taxes/categories/delete/{id}', 'Taxes@categories_delete');

Route::get('/liabilities', 'Liabilities@view');
Route::get('/liabilities/add', 'Liabilities@add');
Route::post('/liabilities/save', 'Liabilities@save');
Route::get('/liabilities/edit/{id}', 'Liabilities@edit');
Route::post('/liabilities/update/{id}', 'Liabilities@update');
Route::get('/liabilities/delete/{id}', 'Liabilities@delete');
Route::get('/liabilities/voucher/{id}', 'Liabilities@voucher');

Route::get('/liabilities/categories', 'Liabilities@categories_view');
Route::get('/liabilities/categories/add', 'Liabilities@categories_add');
Route::post('/liabilities/categories/save', 'Liabilities@categories_save');
Route::get('/liabilities/categories/edit/{id}', 'Liabilities@categories_edit');
Route::post('/liabilities/categories/update/{id}', 'Liabilities@categories_update');
Route::get('/liabilities/categories/delete/{id}', 'Liabilities@categories_delete');

Route::get('/capital', 'Capital@view');
Route::get('/capital/add', 'Capital@add');
Route::post('/capital/save', 'Capital@save');
Route::get('/capital/edit/{id}', 'Capital@edit');
Route::post('/capital/update/{id}', 'Capital@update');
Route::get('/capital/delete/{id}', 'Capital@delete');
Route::get('/capital/voucher/{id}', 'Capital@voucher');

Route::get('/capital/categories', 'Capital@categories_view');
Route::get('/capital/categories/add', 'Capital@categories_add');
Route::post('/capital/categories/save', 'Capital@categories_save');
Route::get('/capital/categories/edit/{id}', 'Capital@categories_edit');
Route::post('/capital/categories/update/{id}', 'Capital@categories_update');
Route::get('/capital/categories/delete/{id}', 'Capital@categories_delete');

Route::get('/asset', 'Assets@view');
Route::get('/asset/add', 'Assets@add');
Route::post('/asset/save', 'Assets@save');
Route::get('/asset/edit/{id}', 'Assets@edit');
Route::post('/asset/update/{id}', 'Assets@update');
Route::get('/asset/delete/{id}', 'Assets@delete');
Route::get('/asset/voucher/{id}', 'Assets@voucher');


// languages
Route::get('/languages', 'Languages@view');
Route::get('/languages/add', 'Languages@add');
Route::post('/languages/save', 'Languages@save');
Route::get('/languages/edit/{id}', 'Languages@edit');
Route::post('/languages/update/{id}', 'Languages@update');
Route::get('/languages/delete/{id}', 'Languages@delete');
Route::get('/languages/edit-phrase/{id}', 'Languages@edit_phrase');
Route::post('/languages/update-phrase/{id}', 'Languages@update_phrase');


// channel-sent-hawala routes
Route::get('/channel-sent-hawala', 'ChannelSentHawala@view');
Route::get('/channel-sent-hawala/add', 'ChannelSentHawala@add');
Route::post('/channel-sent-hawala/save', 'ChannelSentHawala@save');
Route::get('/channel-sent-hawala/edit/{id}', 'ChannelSentHawala@edit');
Route::post('/channel-sent-hawala/update/{id}', 'ChannelSentHawala@update');
Route::get('/channel-sent-hawala/delete/{id}', 'ChannelSentHawala@delete');
Route::get('/channel-sent-hawala/voucher/{id}', 'ChannelSentHawala@voucher');
Route::get('/channel-sent-hawala/options/{id}', 'ChannelSentHawala@options');
Route::post('/channel-sent-hawala/get-sent-hawala-number-channel', 'ChannelSentHawala@channel_hawala_number');

Route::get('/channel-received-hawala', 'ChannelSentHawala@recieved_hawala');
Route::post('/channel-received-hawala-status', 'ChannelSentHawala@update_status_channel');
Route::get('/channel-received-hawala/voucher/{id}', 'ChannelSentHawala@voucher_sent');
Route::get('/channel-statement', 'ChannelSentHawala@channel_statement');
Route::get('/channel-statement-voucher', 'ChannelSentHawala@voucher_s');
Route::get('/channel-statement-all', 'ChannelSentHawala@channel_statement_all');
Route::get('/channel-statement-all-voucher', 'ChannelSentHawala@voucher_all');

Route::get('/channel-hawala-statement', 'ChannelSentHawala@branch_debit_credit');
Route::get('/channel-hawala-statement-all', 'ChannelSentHawala@branch_debit_credit_all');
Route::get('/channel-hawala-statement-voucher', 'ChannelSentHawala@branch_debit_credit_voucher');
Route::get('/channel-hawala-statement-voucher-all', 'ChannelSentHawala@branch_debit_credit_voucher_all');
Route::get('/channel-profile', 'ChannelSentHawala@profile');


// users routes
Route::get('/channel-users', 'ChannelUsers@view');
Route::get('/channel-users/add', 'ChannelUsers@add');
Route::post('/channel-users/save', 'ChannelUsers@save');
Route::get('/channel-users/edit/{id}', 'ChannelUsers@edit');
Route::post('/channel-users/update/{id}', 'ChannelUsers@update');
Route::get('/channel-users/delete/{id}', 'ChannelUsers@delete');


// Sent Hawala routes
Route::get('/sent_hawala', 'SentHawala@view');
Route::get('/sent_hawala/add', 'SentHawala@add');
Route::post('/sent_hawala/save', 'SentHawala@save');
Route::get('/sent_hawala/edit/{id}', 'SentHawala@edit');
Route::post('/sent_hawala/update/{id}', 'SentHawala@update');
Route::get('/sent_hawala/delete/{id}', 'SentHawala@delete');
Route::get('/sent_hawala/voucher/{id}', 'SentHawala@voucher');
Route::get('/sent_hawala/options/{id}', 'SentHawala@options');

Route::post('/sent_hawala_channel/update/{id}', 'SentHawala@update_channel');

Route::get('/sent_hawala/channel_hawala_info/{id}', 'SentHawala@channel_hawala_info');
Route::get('/sent_hawala/branch-transfer-hawala-number/{id}', 'SentHawala@branch_transfer_hawala_number');
Route::post('/sent_hawala/save-multiple', 'SentHawala@save_multiple');
Route::post('/sent_hawala/save-columns', 'SentHawala@save_columns');


// Recieved Hawala routes
Route::get('/recieved_hawala', 'RecievedHawala@view');
Route::get('/recieved_hawala/cancelled', 'RecievedHawala@cancelled');
Route::get('/recieved_hawala/add', 'RecievedHawala@add');
Route::post('/recieved_hawala/save', 'RecievedHawala@save');
Route::get('/recieved_hawala/edit/{id}', 'RecievedHawala@edit');
Route::post('/recieved_hawala/update/{id}', 'RecievedHawala@update');
Route::get('/recieved_hawala/status/{id}', 'RecievedHawala@status');
Route::post('/recieved_hawala/status_update/{id}', 'RecievedHawala@status_update');
Route::get('/recieved_hawala/delete/{id}', 'RecievedHawala@delete');
Route::get('/recieved_hawala/cancel/{id}', 'RecievedHawala@cancel');
Route::get('/recieved_hawala/voucher/{id}', 'RecievedHawala@voucher');
Route::get('/recieved_hawala/status_is_checked/{id}', 'RecievedHawala@status_is_checked');
Route::get('/recieved_hawala/transit_to_account_hawala_number/{id}', 'RecievedHawala@transit_to_account_hawala_number');
Route::get('/recieved_hawala/transit_to_account_hawala_number_change/{id}', 'RecievedHawala@transit_to_account_hawala_number_change');
// Route::get('/recieved_hawala/transit_status/{id}', 'RecievedHawala@transit_status');
Route::get('/recieved_hawala/search_nic', 'RecievedHawala@search_nic');

Route::post('/recieved_hawala_channel/update/{id}', 'RecievedHawala@update_channel');

Route::post('/recieved_hawala/transit_status', 'RecievedHawala@transit_status');
Route::post('/recieved_hawala/transit_status_change', 'RecievedHawala@transit_status_change');

Route::get('/channel-received-hawala-report', 'RecievedHawala@channel_received_report');

Route::post('/recieved_hawala/save-columns', 'RecievedHawala@save_columns');
Route::post('/recieved_hawala/branch-transfer', 'RecievedHawala@branch_transfer');

Route::post('/recieved_hawala/save-multiple', 'RecievedHawala@save_multiple');
Route::get('/recieved_hawala/status-multiple', 'RecievedHawala@status_multiple');



// Sale Purchase routes
Route::get('/sale_purchase', 'SalePurchase@view');
Route::get('/sale_purchase/add/{id}', 'SalePurchase@add');
Route::post('/sale_purchase/save', 'SalePurchase@save');
Route::get('/sale_purchase/edit/{id}', 'SalePurchase@edit');
Route::post('/sale_purchase/update/{id}', 'SalePurchase@update');
Route::get('/sale_purchase/status/{id}', 'SalePurchase@status');
Route::post('/sale_purchase/status_update/{id}', 'SalePurchase@status_update');
Route::get('/sale_purchase/delete/{id}', 'SalePurchase@delete');

// Channels routes
Route::get('/channels', 'Channels@view');
Route::get('/channels/add', 'Channels@add');
Route::post('/channels/save', 'Channels@save');
Route::get('/channels/edit/{id}', 'Channels@edit');
Route::post('/channels/update/{id}', 'Channels@update');
Route::get('/channels/delete/{id}', 'Channels@delete');


// Partners routes
Route::get('/partners', 'Partners@view');
Route::get('/partners/add', 'Partners@add');
Route::post('/partners/save', 'Partners@save');
Route::get('/partners/edit/{id}', 'Partners@edit');
Route::post('/partners/update/{id}', 'Partners@update');
Route::get('/partners/delete/{id}', 'Partners@delete');

// Agents routes
Route::get('/agents', 'Agents@view');
Route::get('/agents/add', 'Agents@add');
Route::post('/agents/save', 'Agents@save');
Route::get('/agents/edit/{id}', 'Agents@edit');
Route::post('/agents/update/{id}', 'Agents@update');
Route::get('/agents/delete/{id}', 'Agents@delete');

// Sales routes
Route::get('/sales', 'Sales@view');
Route::get('/sales/add', 'Sales@add');
Route::post('/sales/save', 'Sales@save');
Route::get('/sales/edit/{id}', 'Sales@edit');
Route::post('/sales/update/{id}', 'Sales@update');
Route::get('/sales/status/{id}', 'Sales@status');
Route::post('/sales/usd-status', 'Sales@usd_status');
Route::post('/sales/safe-status', 'Sales@safe_status');
Route::post('/sales/safe-status-pending', 'Sales@safe_status_pending');
Route::post('/sales/tmn-status-all', 'Sales@tmn_status_all');
Route::post('/sales/usd-status-all', 'Sales@usd_status_all');
Route::get('/sales/delete/{id}', 'Sales@delete');

// Purchases routes
Route::get('/purchases', 'Purchases@view');
Route::get('/purchases/add', 'Purchases@add');
Route::post('/purchases/save', 'Purchases@save');
Route::get('/purchases/edit/{id}', 'Purchases@edit');
Route::post('/purchases/update/{id}', 'Purchases@update');
Route::get('/purchases/status/{id}', 'Purchases@status');
Route::post('/purchases/usd-status', 'Purchases@usd_status');
Route::post('/purchases/safe-status', 'Purchases@safe_status');
Route::post('/purchases/safe-status-pending', 'Purchases@safe_status_pending');
Route::post('/purchases/tmn-status-all', 'Purchases@tmn_status_all');
Route::post('/purchases/usd-status-all', 'Purchases@usd_status_all');
Route::get('/purchases/delete/{id}', 'Purchases@delete');
Route::get('/purchases/sale-purchase', 'Purchases@sale_purchase');

// Roznamcha routes
Route::get('/roznamcha', 'Roznamcha@view');

// Balancesheet routes
Route::get('/balance/currency_column_balance', 'Balance@currency_column_balance');
Route::get('/balance/currency_column_balance_hidden', 'Balance@currency_column_balance_hidden');
Route::get('/balance/balance_in_dollars', 'Balance@balance_in_dollars');
Route::get('/balance/balance_in_dollars_print', 'Balance@balance_in_dollars_print');
Route::get('/balance/currency_balance', 'Balance@currency_balance');
Route::get('/balance/currency_balance_voucher', 'Balance@currency_balance_voucher');
Route::get('/balance/grand_balance', 'Balance@grand_balance');
Route::get('/balance/branch_debit_credit', 'Balance@branch_debit_credit');
Route::get('/balance/branch_debit_credit_all', 'Balance@branch_debit_credit_all');
Route::get('/balance/branch_debit_credit_voucher', 'Balance@branch_debit_credit_voucher');
Route::get('/balance/branch_debit_credit_voucher_all', 'Balance@branch_debit_credit_voucher_all');
Route::get('/balance/voucher', 'Balance@voucher');
Route::get('/balance/profit_loss', 'Balance@profit_loss');
Route::get('/balance/micro_balance_sheet', 'Balance@micro_balance_sheet');
Route::get('/settings/save_daily_profit_loss', 'Settings@save_daily_profit_loss');
Route::get('/currency-rates', 'Settings@currency_rates');
Route::post('/currency-rates/save', 'Settings@currency_rates_save');
Route::post('/balance/save-columns', 'Balance@save_columns');

// Settings routes
Route::get('/settings', 'Settings@view');
Route::get('/settings/update_theme_settings', 'Settings@update_theme_settings');
Route::get('/settings/custome_balance', 'Settings@custome_balance');
Route::get('/settings/set_sent_hawala_number', 'Settings@set_sent_hawala_number');
Route::get('/settings/set_rec_hawala_number', 'Settings@set_rec_hawala_number');
Route::post('/settings/update/{id}', 'Settings@update');
Route::get('/settings/cross_check', 'Settings@cross_check');
Route::get('/settings/dashboard_cross_check', 'Settings@dashboard_cross_check');
Route::get('/settings/currency_column_row_hide', 'Settings@currency_column_row_hide');
Route::get('/settings/currency_column_row_show_all', 'Settings@currency_column_row_show_all');
Route::get('/settings/database_backup', 'Authentication@database_backup');
Route::post('/settings/main_search', 'Settings@main_search');
Route::get('/settings/direction', 'Settings@direction');
Route::post('/settings/direction-update/{id}', 'Settings@direction_update');
Route::post('/settings/records_switch_roznamcha', 'Settings@records_switch_roznamcha');
Route::post('/settings/get-search-result', 'Settings@get_search_result');
Route::get('/settings/print-search-result', 'Settings@get_search_result_print');

Route::post('/settings/roznamcha-cross-check', 'Settings@roznamcha_cross_check');
Route::post('/settings/statement-row-color', 'Settings@statement_row_color');

Route::get('/settings/expense-account', 'Settings@expense_account');
Route::post('/settings/expense-account-save', 'Settings@expense_account_save');

Route::get('/settings/customer-options', 'Settings@customer_options');
Route::get('/settings/sent-hawala-customer-options', 'Settings@sent_hawala_options');
Route::get('/settings/rec-hawala-customer-options', 'Settings@rec_hawala_options');
Route::get('/settings/transaction-customer-options', 'Settings@transaction_options');
Route::get('/settings/exchange-options-accounts', 'Settings@exchange_options_accounts');
Route::get('/settings/exchange-options-client-to-client', 'Settings@exchange_options_client_to_client');

Route::get('/synchronization', 'Settings@synchronization');
Route::get('/synchronization/sync', 'Settings@sync_data');
Route::post('/synchronization/live', 'Synchronization@sync_live');

// Company routes
Route::get('/company', 'Company@view');
Route::get('/company/company_balance', 'Company@view');
Route::get('/company/cash_book', 'Company@cash_book');

// Commission routes
Route::get('/commission', 'Commission@view');

Route::get('/employees', 'Employees@view');
Route::get('/employees/add', 'Employees@add');
Route::post('/employees/save', 'Employees@save');
Route::get('/employees/edit/{id}', 'Employees@edit');
Route::post('/employees/update/{id}', 'Employees@update');
Route::get('/employees/delete/{id}', 'Employees@delete');


Route::get('/share-holders', 'Share_holders@view');
Route::get('/share-holders/add', 'Share_holders@add');
Route::post('/share-holders/save', 'Share_holders@save');
Route::get('/share-holders/edit/{id}', 'Share_holders@edit');
Route::post('/share-holders/update/{id}', 'Share_holders@update');
Route::get('/share-holders/delete/{id}', 'Share_holders@delete');

Route::get('/purchase-dollars-bank', 'Purchases_dollars_bank@view');
Route::get('/purchase-dollars-bank/add', 'Purchases_dollars_bank@add');
Route::post('/purchase-dollars-bank/save', 'Purchases_dollars_bank@save');
Route::get('/purchase-dollars-bank/edit/{id}', 'Purchases_dollars_bank@edit');
Route::post('/purchase-dollars-bank/update/{id}', 'Purchases_dollars_bank@update');
Route::get('/purchase-dollars-bank/delete/{id}', 'Purchases_dollars_bank@delete');

Route::get('/reports/debit-alert', 'Reports@debit_alert');
Route::get('/reports/neymar', 'Reports@neymar');
Route::get('/reports/teht-neymar', 'Reports@teht_neymar');
Route::get('/reports/limit-cross', 'Reports@limit_cross');
Route::get('/reports/income-statement', 'Reports@income_statement');
Route::post('/reports/income-statement-rates', 'Reports@income_statement_rates');
Route::get('/reports/balance-sheet-dab', 'Reports@balance_sheet_dab');
Route::get('/reports/customers', 'Reports@customers');
Route::get('/reports/temporary-customers', 'Reports@temporary_customers');
Route::get('/reports/regular-customers', 'Reports@regular_customers');
Route::get('/reports/exchange', 'Reports@exchange');
Route::get('/reports/sent-hawala', 'Reports@sent_hawala');
Route::get('/reports/received-hawala', 'Reports@received_hawala');
Route::get('/reports/commissions', 'Reports@commissions');
Route::get('/reports/customers-kyc', 'Reports@customers_kyc');
Route::get('/reports/hokmy-customers-kyc', 'Reports@hokmy_customers_kyc');
Route::get('/reports/regular-customers-statement', 'Reports@regular_customers_statement');
Route::get('/reports/temporary-customers-statement', 'Reports@temporary_customers_statement');
Route::get('/reports/hakiki-customers-statement', 'Reports@hakiki_customers_statement');
Route::get('/reports/hokmy-customers-statement', 'Reports@hokmy_customers_statement');
Route::get('/reports/employees-diagram', 'Reports@employees_diagram');
Route::get('/reports/activities', 'Reports@activities');
Route::get('/reports/mashkok', 'Reports@mashkok');
Route::get('/reports/daily-profit-loss', 'Reports@daily_profit_loss');

Route::get('/dab/sanctions-list', 'Dab@sanctions_list');
Route::get('/dab/lilam', 'Dab@lilam');
Route::get('/dab/fintraca-report', 'Dab@fintraca_report');

Route::get('/font-styling', 'Font_styling@view');
Route::post('/font-styling/save', 'Font_styling@save');


Route::get('/data-import-export', 'DataImportExport@view');
Route::post('/data-import-export/save', 'DataImportExport@save');
Route::get('/data-import-export/download-file', 'DataImportExport@db_query_download_file');
Route::post('/data-import-export/save', 'DataImportExport@save');

Route::get('/database-import-export', 'DatabaseImportExport@view');
Route::post('/database-import-export/save', 'DatabaseImportExport@save');