<?php
ini_set('display_errors',true);
// Ignore user aborts and allow the script to run forever
ignore_user_abort(true);
// disable php time limit
set_time_limit(0);
//載入Composer套件
include __DIR__."/../config/config_inc.php";

ChatLog::logCTL("背景執行開始","背景執行開始",[]);
$oControllerCTL = new ControllerCTL();
//$StartTimeStamp = time();
//for ($i=0;$i<15;$i++){
//    $oControllerCTL->sendMessage();
//    sleep(3);
//    //超過一分鐘就停下
//    if( time() > ($StartTimeStamp+60) ){
//        break;
//    }
//    ChatLog::logCTL("背景執行中","背景執行中",[]);
//}

while (true){
    $oControllerCTL->sendMessage();
    ChatLog::logCTL("背景執行中","背景執行中",[]);
    sleep(3);
}


//ChatLog::logCTL("背景執行結束","背景執行結束",[]);





