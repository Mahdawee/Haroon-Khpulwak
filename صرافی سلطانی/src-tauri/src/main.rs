// جلوگیری از باز شدن پنجرهٔ کنسول در ویندوز
#![cfg_attr(not(debug_assertions), windows_subsystem = "windows")]

fn main() {
    sarafi_soltani_lib::run()
}
