<?php
/**
 * Created by PhpStorm.
 * User: user
 * Date: 2020/4/20
 * Time: 下午 04:55
 */

class ControllerAdminMessage
{
    public function __construct(){
        Middleware::ValAdminBearerToken();//Admin Token驗證
        Middleware::getAdminInfo();
        Middleware::getReqJsonData();//取得JSON參數
    }
    public function getList(){
        //Middle Var
        $ReqData = Middleware::$ReqData;
        //
        Validator::checkDate($ReqData["Data"]["DateStart"],"搜尋日期開始");
        Validator::checkDate($ReqData["Data"]["DateEnd"],"搜尋日期結束");
        Validator::checkInt($ReqData["Data"]["MemberID"],"會員ID");
        //
        $oMessageSendDetail = new MessageSendDetail();
        $SendMessageList = $oMessageSendDetail->getSendDataJoinGroup($ReqData["Data"]["MemberID"],$ReqData["Data"]["DateStart"]." 00:00:00",$ReqData["Data"]["DateEnd"]." 23:59:59");
        //Res
        $ResData["Data"] = $SendMessageList;
        ResData::success($ResData);
    }
    public function del(){
        //Middle Var
        $ReqData = Middleware::$ReqData;
        //
        Validator::checkDate($ReqData["Data"]["BeforeDate"],"搜尋日期開始");
        //刪除日期之前的紀錄
        $oMessageSendDetail = new MessageSendDetail();
        $oMessageSendDetail->delData(" NewTime<='".date("Y-m-d 23:59:59",strtotime("-2 day"))."' AND NewTime<='".$ReqData["Data"]["BeforeDate"]." 23:59:59' ");
        //Res
        $ResData["Data"] = $ReqData["Data"];
        ResData::success($ResData);
    }


}