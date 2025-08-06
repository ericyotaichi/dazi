<?php
/**
 * Created by PhpStorm.
 * User: user
 * Date: 2019/12/4
 * Time: 下午 05:27
 */

class Middleware
{
    //
    static public $_DB = [
        "M"=>false,
        "S"=>false,
    ];
    //
    static public $Token;
    static public $ReqData;
    static public $MemberID;
    static public $MemberInfo;
    static public $AdminID;
    static public $AdminInfo;

    //驗證User Token
    static public function ValMemberBearerToken(){
        $BearerToken = PubFunction::getBearerToken();//取的該次Request的Token
        Middleware::$Token = $BearerToken;
        $oMemberToken = new MemberToken();
        $MemberID = $oMemberToken->getMemberIDbyToken($BearerToken);
        if($MemberID<=0){
            //回應
            $ResData['msg']="Token Error";
            ResData::fail($ResData,401);
        }else{
            Middleware::$MemberID = $MemberID;
            return $MemberID;
        }
    }
    //驗證Admin Token
    static public function ValAdminBearerToken(){
        $BearerToken = PubFunction::getBearerToken();//取的該次Request的Token
        Middleware::$Token = $BearerToken;
        $oAdminToken = new AdminToken();
        $AdminID = $oAdminToken->getAdminIDbyToken($BearerToken);
        if($AdminID<=0){
            //回應
            $ResData['msg']="Token Error";
            ResData::fail($ResData,401);
        }else{
            Middleware::$AdminID = $AdminID;
            return $AdminID;
        }
    }
    //根據UserID取的UserInfo
    static public function getAdminInfo(){
        $oAdmin = new Admin();
        Middleware::$AdminInfo =  $oAdmin->find(Middleware::$AdminID);
        return Middleware::$AdminInfo;
    }
    //根據UserID取的UserInfo
    static public function getMemberInfo(){
        $oMember = new Member();
        $Temp = $oMember->find(Middleware::$MemberID);
        unset($Temp["Password"]);
        Middleware::$MemberInfo =  $Temp;
        return Middleware::$MemberInfo;
    }
    //使用者IP檢查
    static public function checkClientIP(){
        //確認設定檔 是否檢查IP
        if(!IP_CHECK_STATUS)
            return true;//不檢查直接跳過
        //取得IP
        $_IP = PubFunction::getIPAddr();
        //檢查IP
        try{
            $oCheckIP = new CheckIP();
            $rs = $oCheckIP->getStatus($_IP);
        }catch (Exception $e){
            ResData::failException($e);
        }

        if (!$rs && $oCheckIP->_ErrorMsg=="IP Access Deny") {
            //回應
            $ResData['msg'] = $_IP . ", IP Access Deny";
            ResData::fail($ResData, 403);
        }elseif(!$rs){
            $ResData['msg'] = $_IP . ", IP Access Deny";
            ResData::fail($ResData, 403);
        }else{
            //PASS
        }
        return true;
    }
    //抓取JSON參數
    static public function getReqJsonData(){
        Middleware::$ReqData = json_decode(file_get_contents("php://input"),true);
        return Middleware::$ReqData;
    }
    //限制哪些Role可以操作
    static public function restrictedToRole($RoleArray){
        !in_array(Middleware::$AdminInfo["Role"],$RoleArray) && ResData::fail(array("msg"=>"It is restricted to ".implode(",",$RoleArray)." only "));
    }


}