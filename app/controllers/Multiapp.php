<?php

namespace Altum\Controllers;
use Altum\Date;

class Multiapp extends Controller {

    public function index() {


        $multiAppCode = isset($this->params[0]) ? query_clean($this->params[0]) : null;    
        $qrObj = db()->where('multiapp_qr_code', $multiAppCode)->where('type', 'app')->getOne('qr_codes');
        if( empty($qrObj) || !isset($qrObj->settings) || $qrObj->settings == ""){
            ?><script>window.location.replace("https://qrcodeye.com.au");</script><?php
        }

        $settings = json_decode($qrObj->settings);
        $userAgent = $_SERVER['HTTP_USER_AGENT'];
       
        if ( strpos($userAgent, 'iPhone') )
        {     
            $osType = 'apple';
            $redirectURL = $settings->app_store_url ?? $settings->app_store_url ?? "https://qrcodeye.com.au";
        } else {
            $osType = 'android';            
            $redirectURL = $settings->play_store_url ?? $settings->play_store_url ?? "https://qrcodeye.com.au";
        }

        /* Database query */
        $qr_code_id = db()->insert('redirect_stats', [
            'qr_id'         => $qrObj->qr_code_id,
            'ip_address'    => $_SERVER["REMOTE_ADDR"],
            'os_type'       => $osType,
            'user_agent'    => $userAgent,
            'redirect_url'  => $redirectURL,
            'created_at'    => \Altum\Date::$date,
        ]);
        
        ?><script>window.location.replace("<?php echo $redirectURL; ?>");</script><?php
    }
}