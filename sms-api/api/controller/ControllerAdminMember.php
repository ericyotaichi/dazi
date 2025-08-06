<?php


class ControllerAdminMember
{
    public function __construct(){
        Middleware::ValAdminBearerToken();//Admin Token驗證
        Middleware::getReqJsonData();//取得JSON參數
    }

    public function getList(){
        //撈DB
        $oMember = new Member();
        $Data = $oMember->getList("1=1 ORDER BY MemberID DESC");
        //Res
        $ResData["Data"] = $Data;
        ResData::success($ResData);
    }
    public function create(){
        //Middle Var
        $ReqData = Middleware::$ReqData;
        //
        Validator::checkArrayValue($ReqData["Data"]["Status"],Member::$Status,"狀態");
        Validator::checkNotEmpty($ReqData["Data"]["Nickname"],"暱稱");
        Validator::checkNotEmpty($ReqData["Data"]["Account"],"帳號");
        Validator::checkNotEmpty($ReqData["Data"]["Password"],"密碼");
        //寫入DB
        $oMember = new Member();
        $Data = array(
            "Status"=>$ReqData["Data"]["Status"],
            "Nickname"=>$ReqData["Data"]["Nickname"],
            "Account"=>$ReqData["Data"]["Account"],
            "Password"=>$ReqData["Data"]["Password"],
        );
        //檢查Account是否重複
        $checkMember = $oMember->getData("Account='".$ReqData["Data"]["Account"]."'");
        if ($checkMember && $checkMember["MemberID"] > 0) {
            //Res
            $ResData["Msg"] = "帳號重複";
            ResData::fail($ResData);
        }
        //
        if($oMember->create($Data)){
            $Data["MemberID"]=$oMember->getInsertID();
            //操作紀錄
            $oRecordOperation = new RecordOperation();
            $oRecordOperation->recordAdmin(Middleware::$AdminID,"MemberCreate",implode(",",$Data),$oMember->_SQL);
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
        Validator::checkArrayValue($ReqData["Data"]["Status"],Member::$Status,"狀態");
	    Validator::checkArrayValue($ReqData["Data"]["MessageAttrStatus"],Member::$MessageAttrStatus,"參數簡訊開關");
//	    Validator::checkArrayValue($ReqData["Data"]["MIDCheck"],Member::$MIDCheck,"MID檢核狀態");
	    Validator::checkArrayValue($ReqData["Data"]["DzCheck"],Member::$DzCheck,"大力檢核狀態");
        Validator::checkNotEmpty($ReqData["Data"]["Nickname"],"暱稱");
        Validator::checkNotEmpty($ReqData["Data"]["Account"],"帳號");
        Validator::checkNotEmpty($ReqData["Data"]["Password"],"密碼");
        Validator::checkInt($ReqData["Data"]["MemberID"],"MemberID");
        //根據ID先抓出舊的
        $oMember = new Member();
        $Member = $oMember->find($ReqData["Data"]["MemberID"]);
        if (!($Member["MemberID"] > 0)) {
            //Res
            $ResData["Msg"] = "MemberID error";
            ResData::fail($ResData);
        }
        //檢查Account是否重複
        $checkMember = $oMember->getData("Account='".$ReqData["Data"]["Account"]."' AND MemberID<>'".$ReqData["Data"]["MemberID"]."'  ");
        if ($checkMember && $checkMember["MemberID"] > 0) {
            //Res
            $ResData["Msg"] = "帳號重複";
            ResData::fail($ResData);
        }
        //
        $Data = array(
            "Status"=>$ReqData["Data"]["Status"],
            "Nickname"=>$ReqData["Data"]["Nickname"],
            "Account"=>$ReqData["Data"]["Account"],
            "Password"=>$ReqData["Data"]["Password"],
            "CompanyName"=>$ReqData["Data"]["CompanyName"],
            "TaxID"=>$ReqData["Data"]["TaxID"],
            "Email"=>$ReqData["Data"]["Email"],
            "Phone"=>$ReqData["Data"]["Phone"],
            "Country"=>$ReqData["Data"]["Country"],
            "City"=>$ReqData["Data"]["City"],
            "Address"=>$ReqData["Data"]["Address"],
            "SendAddress"=>$ReqData["Data"]["SendAddress"],
            "Receiver"=>$ReqData["Data"]["Receiver"],
            "PointAlert"=>$ReqData["Data"]["PointAlert"],
            "ContactGroupMax"=>$ReqData["Data"]["ContactGroupMax"],
            "ContactMax"=>$ReqData["Data"]["ContactMax"],
            "MessageTemplateMax"=>$ReqData["Data"]["MessageTemplateMax"],
	        "MessageAttrStatus"=>$ReqData["Data"]["MessageAttrStatus"],
//	        "MIDCheck"=>$ReqData["Data"]["MIDCheck"],
	        "DzCheck"=>$ReqData["Data"]["DzCheck"],
        );
        //
        if($oMember->update($Data,"MemberID=".$ReqData["Data"]["MemberID"])){
            //
            $Data = $oMember->find($ReqData["Data"]["MemberID"]);
            //操作紀錄
            $oRecordOperation = new RecordOperation();
            $oRecordOperation->recordAdmin(Middleware::$AdminID,"MemberUpdate",implode(",",$Data),$oMember->_SQL);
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
        $MemberID = $arg["id"];
        //根據ID抓出
        $oMember = new Member();
        $Member = $oMember->find($MemberID);
        if (!($Member["MemberID"] > 0)) {
            //Res
            $ResData["Msg"] = "MemberID error";
            ResData::fail($ResData);
        }
        //刪除Member
        if($oMember->delData("MemberID=".$MemberID)){
            //操作紀錄
            $oRecordOperation = new RecordOperation();
            $oRecordOperation->recordAdmin(Middleware::$AdminID,"MemberDelete",$MemberID,$oMember->_SQL);
        }
        //Res
        $ResData["MemberID"] = $MemberID;
        ResData::success($ResData);
    }

}