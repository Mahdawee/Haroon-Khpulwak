//! صرافی سلطانی — لایهٔ بومی Tauri
//! SQLite از طریق plugin-sql، انتخاب فایل از طریق plugin-dialog و ذخیره‌سازی بکاپ از طریق plugin-fs.

#[cfg_attr(mobile, tauri::mobile_entry_point)]
pub fn run() {
    tauri::Builder::default()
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
