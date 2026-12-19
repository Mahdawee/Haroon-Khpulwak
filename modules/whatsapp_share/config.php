<?php
// Optional manual-sharing module. Create a file named DISABLED beside this file
// (or set SARAFI_WHATSAPP_SHARE=0) to disable UI AND API. No core settings/DB changes.
return [
  'enabled' => getenv('SARAFI_WHATSAPP_SHARE') !== '0' && !is_file(__DIR__.'/DISABLED'),
  'max_batch' => 50,
];
