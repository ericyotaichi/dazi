<?php
/**
 * Created by PhpStorm.
 * User: user
 * Date: 2020/4/20
 * Time: 下午 04:55
 */

class ControllerAdminLogin
{
    public function __construct(){
        Middleware::getReqJsonData();//取得JSON參數
    }

    public function login(){
        //Middle Var
        $ReqData = Middleware::$ReqData;
        //檢查參數
        Validator::checkUsername($ReqData["Account"]);
        Validator::checkPassword($ReqData["Passwd"]);
        //UserLogin
        $oAdmin = new Admin();
        $Admin = $oAdmin->getData("Account='".$ReqData["Account"]."' AND Password='".$ReqData["Passwd"]."' AND Status='Y' ");
        if( !isset($Admin["AdminID"]) ){
            $ResData['msg']="Login Error";
            ResData::fail($ResData,500);
        }
        //Token
        $oAdminToken = new AdminToken();
        $oAdminToken->newToken($Admin["AdminID"]);

        if( isset($Admin["AdminID"]) && $Admin["AdminID"]>0){
            //登入紀錄log
//            ChatLog::LoginRecord($ReqData["Account"],"Admin登入成功",array("ReqData"=>$ReqData));
            //Res
            $ResData["Data"]["Admin"] = $Admin;
            $ResData["Data"]["Token"] = $oAdminToken->_Token;
            ResData::success($ResData);
        }else{
            $ResData['msg']="Login Error";
            ResData::fail($ResData,500);
        }

    }
    public function register(){

    }
    public function logout(){

    }


}