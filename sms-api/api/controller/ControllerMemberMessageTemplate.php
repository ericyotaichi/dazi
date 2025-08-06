<?php


class ControllerMemberMessageTemplate
{
    public function __construct(){
        Middleware::ValMemberBearerToken();//Admin Token驗證
        Middleware::getReqJsonData();//取得JSON參數
    }

    public function getList(){
        //撈DB
        $oMessageTemplate = new MessageTemplate();
        $Data = $oMessageTemplate->getList("MemberID='".Middleware::$MemberID."' ORDER BY MessageTemplateID DESC");
        //Res
        $ResData["Data"] = $Data;
        ResData::success($ResData);
    }
    public function create(){
        //Middle Var
        $ReqData = Middleware::$ReqData;
        //
        Validator::checkNotEmpty($ReqData["Data"]["Title"],"標題");
        Validator::checkNotEmpty($ReqData["Data"]["Content"],"內文");
        $oMessageTemplate = new MessageTemplate();
        //檢查會員限制數量
        $MemberInfo = Middleware::getMemberInfo();
        $Count = $oMessageTemplate->getMemberCount(Middleware::$MemberID);
        if($MemberInfo["MessageTemplateMax"] <= $Count){
            $ResData["Msg"] = "您的使用量已達上限:".$MemberInfo["MessageTemplateMax"];
            ResData::fail($ResData);
        }
        //寫入DB
        $oMessageTemplate = new MessageTemplate();
        $Data = array(
            "Title"=>$ReqData["Data"]["Title"],
            "Content"=>$ReqData["Data"]["Content"],
            "MemberID"=>Middleware::$MemberID,
        );
        if($oMessageTemplate->create($Data)){
            $Data["MessageTemplateID"]=$oMessageTemplate->getInsertID();
            //操作紀錄
            $oRecordOperation = new RecordOperation();
            $oRecordOperation->recordMember(Middleware::$MemberID,"createTemplate",implode(",",$Data),$oMessageTemplate->_SQL);
            //Res
            $ResData["Data"] = $Data;
            ResData::success($ResData);
        }
        //Res
        $ResData["Msg"] = "Error";
        ResData::fail($ResData);
    }
    public function update(){
        //Middle Var
        $ReqData = Middleware::$ReqData;
        //
        Validator::checkNotEmpty($ReqData["Data"]["Title"],"標題");
        Validator::checkNotEmpty($ReqData["Data"]["Content"],"內文");
        //根據ID先抓出舊的
        $oMessageTemplate = new MessageTemplate();
        $MessageTemplate = $oMessageTemplate->find($ReqData["Data"]["MessageTemplateID"]);
        if (!($MessageTemplate["MessageTemplateID"] > 0)) {
            //Res
            $ResData["Msg"] = "MessageTemplateID error";
            ResData::fail($ResData);
        }
        //
        $Data = array(
            "Title"=>$ReqData["Data"]["Title"],
            "Content"=>$ReqData["Data"]["Content"],
        );
        //
        if($oMessageTemplate->update($Data,"MessageTemplateID='".$ReqData["Data"]["MessageTemplateID"]."' AND MemberID='".Middleware::$MemberID."' ")){
            //
            $Data = $oMessageTemplate->find($ReqData["Data"]["MessageTemplateID"]);
            //操作紀錄
            $oRecordOperation = new RecordOperation();
            $oRecordOperation->recordMember(Middleware::$MemberID,"updateTemplate",implode(",",$Data),$oMessageTemplate->_SQL);
            //Res
            $ResData["Data"] = $Data;
            ResData::success($ResData);
        }
        //Res
        $ResData["Msg"] = "Error";
        ResData::fail($ResData);
    }
    public function del($arg){
        //Middle Var
        $MessageTemplateID = $arg["id"];
        //根據ID抓出
        $oMessageTemplate = new MessageTemplate();
        $MessageTemplate = $oMessageTemplate->getData("MessageTemplateID='".$MessageTemplateID."' AND MemberID='".Middleware::$MemberID."' ");
        if (!($MessageTemplate["MessageTemplateID"] > 0)) {
            //Res
            $ResData["Msg"] = "MessageTemplateID error";
            ResData::fail($ResData);
        }
        //刪除MessageTemplate
        if($oMessageTemplate->delData("MessageTemplateID='".$MessageTemplateID."' AND MemberID='".Middleware::$MemberID."' ")){
            //操作紀錄
            $oRecordOperation = new RecordOperation();
            $oRecordOperation->recordMember(Middleware::$MemberID,"deleteTemplate",$MessageTemplateID,$oMessageTemplate->_SQL);
        }

        //Res
        $ResData["MessageTemplateID"] = $MessageTemplateID;
        ResData::success($ResData);
    }

}