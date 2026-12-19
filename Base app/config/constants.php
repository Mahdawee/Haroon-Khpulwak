<?php

return [
    
    /*
    |--------------------------------------------------------------------------
    | Website Title
    |--------------------------------------------------------------------------
    |
    | Do not ever delete this code
    | Set what suits you
    |
    | eg: 'title' => 'My Title',
    |
    */

    'title' => 'Sarafy',

    /*
    |--------------------------------------------------------------------------
    | Website Timezone
    |--------------------------------------------------------------------------
    |
    | Do not ever delete this code
    | Set what suits you
    |
    | For Pakistan: "Asia/Karachi"
    |
    */

    'timezone' => 'Asia/Kabul',

    /*
    |--------------------------------------------------------------------------
    | Alpeta Information
    |--------------------------------------------------------------------------
    |
    | Do not ever delete this code
    | Set what suits you
    |
    */

    'alpeta_api_url' => 'http://64.44.51.23:9004/v1/',

    /*
    |--------------------------------------------------------------------------
    | VPS Server Information
    |--------------------------------------------------------------------------
    |
    | Main IP: 64.44.51.23
    | Root pwd: hicts@123
    |
    | IP address allocation:
    | ServerName: hr-zmc.com
    |
    | WHM Access
    | =============================
    | http://xxxxx:2086
    | Username: root
    | Password: hicts@123
    |
    | sudo adduser hrm_ftp_user_aa
    | ali@112233
    sudo mkdir /home/hrm_ftp_user_aa/ftp
    sudo chown nobody:nogroup /home/hrm_ftp_user_aa/ftp
    sudo chmod a-w /home/hrm_ftp_user_aa/ftp
    sudo ls -la /home/hrm_ftp_user_aa/ftp
    sudo mkdir /home/hrm_ftp_user_aa/ftp/files
    sudo chown hrm_ftp_user_aa:hrm_ftp_user_aa /home/hrm_ftp_user_aa/ftp/files
    echo "vsftpd sample file" | sudo tee /home/hrm_ftp_user_aa/ftp/files/sample.txt
    sudo nano /etc/vsftpd.conf

    user_sub_token=$USER local_root=/home/$USER/ftp
    pasv_min_port=40000 pasv_max_port=50000
    userlist_enable=YES userlist_file=/etc/vsftpd.userlist userlist_deny=NO
    echo "hrm_ftp_user_aa" | sudo tee -a /etc/vsftpd.userlist
    cat /etc/vsftpd.userlist
    sudo systemctl restart vsftpd
    sudo openssl req -x509 -nodes -days 365 -newkey rsa:2048 -keyout /etc/ssl/private/vsftpd.pem -out /etc/ssl/private/vsftpd.pem
    sudo nano /etc/vsftpd.conf
    ssl_enable=YES
    allow_anon_ssl=NO
    force_local_data_ssl=YES
    force_local_logins_ssl=YES
    ssl_tlsv1=YES
    ssl_sslv2=NO
    ssl_sslv3=NO
    require_ssl_reuse=NO
    ssl_ciphers=HIGH
    sudo systemctl restart vsftpd
    |
    */

    'vps_ip' => '64.44.51.23',
    'vps_cmd_login' => 'ssh root@64.44.51.23',
    'vps_cmd_username' => 'root',
    'vps_cmd_password' => 'hicts@123',

    /*
    |--------------------------------------------------------------------------
    | HR Policy backup
    |--------------------------------------------------------------------------
    |
    | Do not ever delete this code
    | Change name may cause lost of previous months data
    |
    */

    'hrp_backup_table_prefix' => 'hr_policy_backup_',

    /*
    |--------------------------------------------------------------------------
    | Mail Settings
    |--------------------------------------------------------------------------
    |
    | Do not ever delete this code
    | Set what suits you
    |
    | eg: 'title' => 'My Title',
    |
    */

    /*
    |--------------------------------------------------------------------------
    | Synchronization settings
    |--------------------------------------------------------------------------
    |
    | Do not ever delete this code
    | Set what suits you
    | Change according to your domain
    |
    */

    'live_server_access_key' => 'asdnloveasdjkmkjkcshdnl',
    // 'live_server_url' => '#/synchronization/live',
    'live_server_url' => 'https://jowinimsp.fastbooks.info/synchronization/live',
    'sync_host'=>'local',
    
    'mail' => array(
        'email' => 'ali.abbas3355ab@gmail.com',
    ),
];