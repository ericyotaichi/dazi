<?php


class ControllerAdminMessageRule
{
    public function __construct(){
        Middleware::ValAdminBearerToken();//Admin Token驗證
        Middleware::getReqJsonData();//取得JSON參數
    }

    public function getList(){
        //撈DB
        $oMessageRule = new MessageRule();
        $Data = $oMessageRule->getList("1=1 ORDER BY MessageRuleID DESC");
        //Res
        $ResData["Data"] = $Data;
        ResData::success($ResData);
    }
    public function create(){
        //Middle Var
        $ReqData = Middleware::$ReqData;
        //
        Validator::checkArrayValue($ReqData["Data"]["OnlyEnglish"],MessageRule::$OnlyEnglish,"是否含稅");
        Validator::checkNotEmpty($ReqData["Data"]["PreCode"],"前置號碼");
        Validator::checkNotEmpty($ReqData["Data"]["Title"],"標題");
        Validator::checkInt($ReqData["Data"]["Point"],"花費點數");
//        Validator::checkInt($ReqData["Data"]["NumberCount"],"號碼數量");
        //寫入DB
        $oMessageRule = new MessageRule();
        $Data = array(
            "Title"=>$ReqData["Data"]["Title"],
            "Point"=>$ReqData["Data"]["Point"],
            "PreCode"=>$ReqData["Data"]["PreCode"],
//            "NumberCount"=>$ReqData["Data"]["NumberCount"],
	        "NumberCount"=>0,
            "OnlyEnglish"=>$ReqData["Data"]["OnlyEnglish"],
        );
        if($oMessageRule->create($Data)){
            $Data["MessageRuleID"]=$oMessageRule->getInsertID();
            //操作紀錄
            $oRecordOperation = new RecordOperation();
            $oRecordOperation->recordAdmin(Middleware::$AdminID,"MessageRuleCreate",implode(",",$Data),$oMessageRule->_SQL);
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
        Validator::checkArrayValue($ReqData["Data"]["OnlyEnglish"],MessageRule::$OnlyEnglish,"是否含稅");
        Validator::checkNotEmpty($ReqData["Data"]["PreCode"],"前置號碼");
        Validator::checkNotEmpty($ReqData["Data"]["Title"],"標題");
        Validator::checkInt($ReqData["Data"]["Point"],"花費點數");
//        Validator::checkInt($ReqData["Data"]["NumberCount"],"號碼數量");
        Validator::checkInt($ReqData["Data"]["MessageRuleID"],"MessageRuleID");
        //根據ID先抓出舊的
        $oMessageRule = new MessageRule();
        $MessageRule = $oMessageRule->find($ReqData["Data"]["MessageRuleID"]);
        if (!($MessageRule["MessageRuleID"] > 0)) {
            //Res
            $ResData["Msg"] = "MessageRuleID error";
            ResData::fail($ResData);
        }
        //
        $Data = array(
            "Title"=>$ReqData["Data"]["Title"],
            "Point"=>$ReqData["Data"]["Point"],
            "PreCode"=>$ReqData["Data"]["PreCode"],
//            "NumberCount"=>$ReqData["Data"]["NumberCount"],
            "OnlyEnglish"=>$ReqData["Data"]["OnlyEnglish"],
        );
        //
        if($oMessageRule->update($Data,"MessageRuleID=".$ReqData["Data"]["MessageRuleID"])){
            //
            $Data = $oMessageRule->find($ReqData["Data"]["MessageRuleID"]);
            //操作紀錄
            $oRecordOperation = new RecordOperation();
            $oRecordOperation->recordAdmin(Middleware::$AdminID,"MessageRuleUpdate",implode(",",$Data),$oMessageRule->_SQL);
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
        $MessageRuleID = $arg["id"];
        //根據ID抓出
        $oMessageRule = new MessageRule();
        $MessageRule = $oMessageRule->find($MessageRuleID);
        if (!($MessageRule["MessageRuleID"] > 0)) {
            //Res
            $ResData["Msg"] = "MessageRuleID error";
            ResData::fail($ResData);
        }
        //刪除MessageRule
        if($oMessageRule->delData("MessageRuleID=".$MessageRuleID)){
            //操作紀錄
            $oRecordOperation = new RecordOperation();
            $oRecordOperation->recordAdmin(Middleware::$AdminID,"MessageRuleDelete",$MessageRuleID,$oMessageRule->_SQL);
        }
        //Res
        $ResData["MessageRuleID"] = $MessageRuleID;
        ResData::success($ResData);
    }

}