<?php


class ControllerAdminReport
{
    public function __construct(){
        Middleware::ValAdminBearerToken();//Admin Token驗證
        Middleware::getReqJsonData();//取得JSON參數
    }

    public function getMessageDailyCount(){
        //
        $MemberID = 0;
        if(isset($_GET["MemberID"])){
            $MemberID = (int)$_GET["MemberID"];
        }
        //撈DB
        $oMessageSendDetail = new MessageSendDetail();
        $Data = $oMessageSendDetail->getDailyCount($MemberID);
        //Res
        $ResData["Data"] = $Data;
        ResData::success($ResData);
    }

    public function getMessageDailyCountGroupByMemberID(){
        //撈DB
        $oMessageSendDetail = new MessageSendDetail();
        $Data = $oMessageSendDetail->getDailyCountGroupByMember();
        //Res
        $ResData["Data"] = $Data;
        ResData::success($ResData);
    }
}