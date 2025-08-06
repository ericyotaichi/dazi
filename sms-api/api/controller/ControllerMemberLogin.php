<?php
/**
 * Created by PhpStorm.
 * User: user
 * Date: 2020/4/20
 * Time: 下午 04:55
 */

class ControllerMemberLogin
{
    public function __construct()
    {
        Middleware::getReqJsonData(); //取得JSON參數
    }

    public function login()
    {
        //Middle Var
        $ReqData = Middleware::$ReqData;
        //檢查參數
        Validator::checkUsername($ReqData["Account"]);
        Validator::checkPassword($ReqData["Passwd"]);
        //UserLogin
        $oMember = new Member();
        $Member  = $oMember->getData("Account='" . $ReqData["Account"] . "' AND Password='" . $ReqData["Passwd"] . "' AND Status='Y' ");
        if (!isset($Member["MemberID"])) {
            $ResData['msg'] = "Login Error";
            ResData::fail($ResData, 500);
        }
        //Token
        $oMemberToken = new MemberToken();
        $oMemberToken->newToken($Member["MemberID"]);

        if (isset($Member["MemberID"]) && $Member["MemberID"] > 0) {
            //登入紀錄log
            //            ChatLog::LoginRecord($ReqData["Account"],"Member登入成功",array("ReqData"=>$ReqData));
            //Res
            $ResData["Data"]["Member"] = $Member;
            $ResData["Data"]["Token"]  = $oMemberToken->_Token;
            ResData::success($ResData);
        } else {
            $ResData['msg'] = "Login Error";
            ResData::fail($ResData, 500);
        }

    }
    public function register()
    {
        //Middle Var
        $ReqData = Middleware::$ReqData;
        //檢查參數
        Validator::checkUsername($ReqData["Account"]);
        Validator::checkPassword($ReqData["Passwd"]);
        Validator::checkNotEmpty($ReqData["Nickname"], "暱稱");
        //帳號是否重複
        $oMember = new Member();
        $Member  = $oMember->getData("Account='" . $ReqData["Account"] . "' ");
        if ($Member) {
            $ResData['msg'] = "此號碼已存在，請勿重複註冊";
            ResData::fail($ResData, 500);
        }
        //
        $oMemberValidate    = new MemberValidate();
        $MemberValidateData = $oMemberValidate->getData(" Account='" . $ReqData["Account"] . "' AND ExpireTime>='" . date("Y-m-d H:i:s") . "' ");
        if (!$MemberValidateData) {
            //新增註冊資料
            $MemberValidateData = [
                "Account"    => $ReqData["Account"],
                "Password"   => $ReqData["Passwd"],
                "Nickname"   => $ReqData["Nickname"],
                "Verity"     => rand(1, 9) . rand(1, 9) . rand(1, 9) . rand(1, 9) . rand(1, 9) . rand(1, 9),
                "ExpireTime" => date("Y-m-d H:i:s", time() + 600),
            ];
            $oMemberValidate->create($MemberValidateData);
            $MemberValidateID = $oMemberValidate->getInsertID();
            //寄出驗證簡訊
            $SendData   = [];
            $SendData[] = [
                "ClientID" => "Register_" . $MemberValidateID,
                "dstaddr"  => $MemberValidateData["Account"],
                "dlvtime"  => date("YmdHis"),
                "vldtime"  => "",
                "destname" => "",
                "response" => "",
                "smbody"   => "大力簡訊平台的會員您好：您的註冊驗證碼為" . $MemberValidateData["Verity"] . "請回傳驗證碼登錄，完成平台簡訊註冊。【請勿分享驗證碼給他人，以免影響您的權益。】",
            ];
            $oSendMsg = new SendMsg();
            $oSendMsg->SmBulkSend("Register_" . $MemberValidateID, $SendData);
        }
        //拿掉驗證碼
        if (isset($MemberValidateData["Verity"])) {
            unset($MemberValidateData["Verity"]);
        }

        //
        $ResData["Data"] = $MemberValidateData;
        ResData::success($ResData);
    }
    public function verity()
    {
        //Middle Var
        $ReqData = Middleware::$ReqData;
        //檢查參數
        Validator::checkUsername($ReqData["Account"]);
        Validator::checkNotEmpty($ReqData["Verity"], "驗證碼");
        //
        $oMemberValidate    = new MemberValidate();
        $MemberValidateData = $oMemberValidate->getData(" Account='" . $ReqData["Account"] . "' AND Verity='" . $ReqData["Verity"] . "'  AND ExpireTime>='" . date("Y-m-d H:i:s") . "' ");
        if (!$MemberValidateData) {
            $ResData['msg'] = "驗證失敗";
            ResData::fail($ResData, 500);
        }
        //驗證過關，失效這筆驗證資料
        $oMemberValidate->update(["ExpireTime" => date("Y-m-d H:i:s")], "MemberValidateID='" . $MemberValidateData["MemberValidateID"] . "'");
        //
        $oMember    = new Member();
        $MemberData = [
            "Account"  => $MemberValidateData["Account"],
            "Password" => $MemberValidateData["Password"],
            "Nickname" => $MemberValidateData["Nickname"],
            "Status"   => "Y",
        ];
        $rs = $oMember->create($MemberData);
        if ($rs) {
            $MemberID = $oMember->getInsertID();
            //註冊驗證成功，贈送3點
            $oMemberPoint    = new MemberPoint();
            $givePoint       = 3; //贈送點數
            $MemberPointData = [
                "MemberID"   => $MemberID,
                "Type"       => "I",
                "Point"      => $givePoint,
                "Remark"     => "新註冊會員，贈送" . $givePoint . "點",
                "CreateTime" => date("Y-m-d H:i:s"),
            ];
            $oMemberPoint->create($MemberPointData);
            //
            $ResData["Data"] = $MemberData;
            ResData::success($ResData);
        } else {
            $ResData['msg'] = "註冊驗證失敗";
            ResData::fail($ResData, 500);
        }
    }
    //忘記密碼 第一步
    public function forgetPasswordStep1()
    {
        //Middle Var
        $ReqData = Middleware::$ReqData;
        //檢查參數
        Validator::checkNotEmpty($ReqData["Account"], "手機號碼");
        //帳號是否重複
        $oMember = new Member();
        $Member  = $oMember->getData("Account='" . $ReqData["Account"] . "' ");
        if (!$Member) {
            $ResData['msg'] = "此號碼無註冊資料";
            ResData::fail($ResData, 500);
        }
        //
        $ForgetPassword     = new ForgetPassword();
        $ForgetPasswordData = $ForgetPassword->getData(" Account='" . $ReqData["Account"] . "' AND ExpireTime>='" . date("Y-m-d H:i:s") . "' ");
        if (!$ForgetPasswordData) {
            //新增註冊資料
            $ForgetPasswordData = [
                "Account"    => $ReqData["Account"],
                "Verity"     => rand(1, 9) . rand(1, 9) . rand(1, 9) . rand(1, 9) . rand(1, 9) . rand(1, 9),
                "ExpireTime" => date("Y-m-d H:i:s", time() + 600),
            ];
            $ForgetPassword->create($ForgetPasswordData);
            $ForgetPasswordID = $ForgetPassword->getInsertID();
            //寄出驗證簡訊
            $SendData   = [];
            $SendData[] = [
                "ClientID" => "ForgetPassword_" . $ForgetPasswordID,
                "dstaddr"  => $ForgetPasswordData["Account"],
                "dlvtime"  => date("YmdHis"),
                "vldtime"  => "",
                "destname" => "",
                "response" => "",
                "smbody"   => "您的註冊驗證碼為:" . $ForgetPasswordData["Verity"],
            ];
            $oSendMsg = new SendMsg();
            $oSendMsg->SmBulkSend("ForgetPassword_" . $ForgetPasswordID, $SendData);
        }
        //拿掉驗證碼
        if (isset($MemberValidateData["Verity"])) {
            unset($ForgetPasswordData["Verity"]);
        }

        //
        $ResData["Data"] = $ForgetPasswordData;
        ResData::success($ResData);
    }
    public function forgetPasswordStep2()
    {
        //Middle Var
        $ReqData = Middleware::$ReqData;
        //檢查參數
        Validator::checkUsername($ReqData["Account"]);
        Validator::checkNotEmpty($ReqData["Verity"], "驗證碼");
        //
        $oForgetPassword    = new ForgetPassword();
        $ForgetPasswordData = $oForgetPassword->getData(" Account='" . $ReqData["Account"] . "' AND Verity='" . $ReqData["Verity"] . "'  AND ExpireTime>='" . date("Y-m-d H:i:s") . "' ");
        if (!$ForgetPasswordData) {
            $ResData['msg'] = "驗證失敗";
            ResData::fail($ResData, 500);
        }
        //驗證過關，失效這筆驗證資料
        $oForgetPassword->update(["ExpireTime" => date("Y-m-d H:i:s")], "ForgetPasswordID='" . $ForgetPasswordData["ForgetPasswordID"] . "'");
        //
        $newPassword = rand(1, 9) . rand(1, 9) . rand(1, 9) . rand(1, 9) . "@" . rand(1, 9) . rand(1, 9) . rand(1, 9) . rand(1, 9);
        $oMember     = new Member();
        $MemberData  = [
            "Password" => $newPassword,
        ];
        $rs = $oMember->update($MemberData, " Account='" . $ReqData["Account"] . "' ");
        if ($rs) {
            $MemberID = $oMember->getInsertID();
            //
            //寄出驗證簡訊
            $SendData   = [];
            $SendData[] = [
                "ClientID" => "ForgetPassword_" . time(),
                "dstaddr"  => $ForgetPasswordData["Account"],
                "dlvtime"  => date("YmdHis"),
                "vldtime"  => "",
                "destname" => "",
                "response" => "",
                "smbody"   => "您的新密碼為:" . $newPassword,
            ];
            $oSendMsg = new SendMsg();
            $oSendMsg->SmBulkSend("ForgetPassword_" . time(), $SendData);
            //
            $ResData["Data"] = "驗證成功，新密碼已寄到手機";
            ResData::success($ResData);
        } else {
            $ResData['msg'] = "註冊驗證失敗";
            ResData::fail($ResData, 500);
        }
    }
    public function logout()
    {

    }

}