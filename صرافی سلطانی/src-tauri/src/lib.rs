//! صرافی سلطانی — لایهٔ بومی Tauri
//! SQLite از طریق plugin-sql، انتخاب فایل از طریق plugin-dialog و ذخیره‌سازی بکاپ از طریق plugin-fs.

#[cfg_attr(mobile, tauri::mobile_entry_point)]
pub fn run() {
    let builder = tauri::Builder::default();

    // فقط یک نمونه از برنامه اجازهٔ اجرا دارد؛ چند نمونهٔ هم‌زمان باعث
    // قفل‌شدن فایل SQLite و خطای «database is locked» می‌شدند.
    #[cfg(desktop)]
    let builder = builder.plugin(tauri_plugin_single_instance::init(|app, _args, _cwd| {
        use tauri::Manager;
        if let Some(window) = app.get_webview_window("main") {
            let _ = window.show();
            let _ = window.unminimize();
            let _ = window.set_focus();
        }
    }));

    builder
        .plugin(tauri_plugin_sql::Builder::default().build())
        .plugin(tauri_plugin_dialog::init())
        .plugin(tauri_plugin_fs::init())
        .setup(|_app| {
            #[cfg(debug_assertions)]
            println!("صرافی سلطانی — حالت توسعه");
            Ok(())
        })
        .run(tauri::generate_context!())
        .expect("خطا در اجرای برنامهٔ صرافی سلطانی");
}
