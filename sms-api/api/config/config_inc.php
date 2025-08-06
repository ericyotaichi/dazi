<?php
//根目錄路徑位置
define("SITE_PATH", __DIR__ . "/.."); //正式站選這個

//載入Composer套件
include SITE_PATH . "/vendor/autoload.php";
//動態載入class
function autoload($classname)
{
    //Controller
    $classpath = SITE_PATH . "/controller/" . $classname . ".php";
    if (file_exists($classpath)) {
        require $classpath;
    }
    //Model 【DB的部分】
    $classpath = SITE_PATH . "/lib/model/" . $classname . ".php";
    if (file_exists($classpath)) {
        require $classpath;
    }
    //Lib 【工具Class】
    $classpath = SITE_PATH . "/lib/class/" . $classname . ".php";
    if (file_exists($classpath)) {
        require $classpath;
    }
}
spl_autoload_register('autoload'); //PHP7.2开始必须这样写
//
date_default_timezone_set('Asia/Taipei');

/***【系統設定】***/
define("SQL_SHOW", "N"); //Y代表輸出SQL_ERROR
define("DEBUG_SHOW", 0);
define("URL_PATH", "/image/"); //上傳照片儲存位置
define('HOME_URL', 'https://gcp.sms-dz1952888.com'); //綠界使用回傳
define('SERVER_URL', 'https://gcp.sms-dz1952888.com'); //綠界使用回傳

/***【SMTP GMAIL設定】***/
define("GMAIL_USERNAME", "dz0922665588@gmail.com");
define("GMAIL_PASSWD", "zzcswjbmolneeqtr");
define("GMAIL_MAILFromName", "dz0922665588@gmail.com"); //寄件人名稱
define("CONTACT_RECIEVE_MAIL", "dz0922665588@gmail.com"); //網站留言表單 收件人信箱

/***【正式站】***/
//smsdzcom_official DOo8YA)eRWU8
//root bill@6666
$DB_IP = 'localhost:3306';
define("DB_NAME", "smsdzcom_official");
define("DB_HOST_M", $DB_IP);
define("DB_HOST_S", $DB_IP);
define("DB_USER_M", "root");
define("DB_USER_S", "root");
define("DB_PASSWD_M", "Bill@0921");
define("DB_PASSWD_S", "Bill@0921");
define("DB_PORT", "3306");

define("PreCode", "GCP");

//43.254.18.11 這個是別人來連線我們主機的位置
//43.254.18.81 這個是我們去連線別人主機 別人主機取的我們IP的位置
