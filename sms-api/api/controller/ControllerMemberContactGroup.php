<?php


class ControllerMemberContactGroup
{
    public function __construct(){
        Middleware::ValMemberBearerToken();//Admin Token驗證
        Middleware::getReqJsonData();//取得JSON參數
    }

    public function getList(){
        //撈DB
        $oContactGroup = new ContactGroup();
        $Data = $oContactGroup->getList("MemberID='".Middleware::$MemberID."' ORDER BY ContactGroupID DESC");
        //Res
        $ResData["Data"] = $Data;
        ResData::success($ResData);
    }
    public function create(){
        //Middle Var
        $ReqData = Middleware::$ReqData;
        //
        Validator::checkNotEmpty($ReqData["Data"]["Title"],"標題");
        //檢查會員限制數量
        $oContactGroup = new ContactGroup();
        $MemberInfo = Middleware::getMemberInfo();
        $Count = $oContactGroup->getMemberCount(Middleware::$MemberID);
        if($MemberInfo["ContactGroupMax"] <= $Count){
            $ResData["Msg"] = "您的使用量已達上限:".$MemberInfo["ContactGroupMax"];
            ResData::fail($ResData);
        }
        //寫入DB
        $oContactGroup = new ContactGroup();
        $Data = array(
            "Title"=>$ReqData["Data"]["Title"],
            "MemberID"=>Middleware::$MemberID,
        );
        if($oContactGroup->create($Data)){
            $Data["ContactGroupID"]=$oContactGroup->getInsertID();
            //操作紀錄
            $oRecordOperation = new RecordOperation();
            $oRecordOperation->recordMember(Middleware::$MemberID,"ContactGroupCreate",implode(",",$Data),$oContactGroup->_SQL);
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
        //根據ID先抓出舊的
        $oContactGroup = new ContactGroup();
        $ContactGroup = $oContactGroup->getData("ContactGroupID='".$ReqData["Data"]["ContactGroupID"]."' AND MemberID='".Middleware::$MemberID."' ");
        if (!($ContactGroup["ContactGroupID"] > 0)) {
            //Res
            $ResData["Msg"] = "ContactGroupID error";
            ResData::fail($ResData);
        }
        //
        $Data = array(
            "Title"=>$ReqData["Data"]["Title"],
        );
        //
        if($oContactGroup->update($Data,"ContactGroupID='".$ReqData["Data"]["ContactGroupID"]."' AND MemberID='".Middleware::$MemberID."' ")){
            //
            $Data = $oContactGroup->find($ReqData["Data"]["ContactGroupID"]);
            //操作紀錄
            $oRecordOperation = new RecordOperation();
            $oRecordOperation->recordMember(Middleware::$MemberID,"ContactGroupUpdate",implode(",",$Data),$oContactGroup->_SQL);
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
        $ContactGroupID = $arg["id"];
        //根據ID抓出
        $oContactGroup = new ContactGroup();
        $ContactGroup = $oContactGroup->getData("ContactGroupID='".$ContactGroupID."' AND MemberID='".Middleware::$MemberID."' ");
        if (!($ContactGroup["ContactGroupID"] > 0)) {
            //Res
            $ResData["Msg"] = "ContactGroupID error";
            ResData::fail($ResData);
        }
        //刪除ContactGroup
        $oContactGroup->delData("ContactGroupID='".$ContactGroupID."' AND MemberID='".Middleware::$MemberID."' ");
        //刪除Contact
        $oContact = new Contact();
        if($oContact->delData("ContactGroupID='".$ContactGroupID."' ")){
            //操作紀錄
            $oRecordOperation = new RecordOperation();
            $oRecordOperation->recordMember(Middleware::$MemberID,"ContactGroupDelete",$ContactGroupID,$oContactGroup->_SQL);
        }
        //Res
        $ResData["ContactGroupID"] = $ContactGroupID;
        ResData::success($ResData);
    }
	public function delMultiple(){
		//Middle Var
		$ReqData = Middleware::$ReqData;
		//
		Validator::checkArray($ReqData["ID"],"刪除ID為陣列");
		//
		$ResArray = [];
		foreach ($ReqData["ID"] as $ContactGroupID ){
			//根據ID抓出
			$oContactGroup = new ContactGroup();
			$ContactGroup = $oContactGroup->getData("ContactGroupID='".$ContactGroupID."' AND MemberID='".Middleware::$MemberID."' ");
			if (!($ContactGroup["ContactGroupID"] > 0)) {
				//Res
				$ResData["Msg"] = "ContactGroupID error";
				ResData::fail($ResData);
			}
			//刪除ContactGroup
			$oContactGroup->delData("ContactGroupID='".$ContactGroupID."' AND MemberID='".Middleware::$MemberID."' ");
			//刪除Contact
			$oContact = new Contact();
			if($oContact->delData("ContactGroupID='".$ContactGroupID."' ")){
				//操作紀錄
				$oRecordOperation = new RecordOperation();
				$oRecordOperation->recordMember(Middleware::$MemberID,"ContactGroupDelete",$ContactGroupID,$oContactGroup->_SQL);
			}
			//
			$ResArray[] = $ContactGroupID;
		}
		//Res
		$ResData["ContactGroupID"] = $ResArray;
		ResData::success($ResData);
	}
	public function getPhoneListByContactGroupID(){
		//Middle Var
		$ReqData = Middleware::$ReqData;
		//
		Validator::checkArray($ReqData["ID"],"刪除ID為陣列");
		//
		$oContact = new Contact();
		$ContactList = $oContact->getListbyID($ReqData["ID"],"ContactGroupID");
		$PhoneList = array_column((array)$ContactList,"Phone");
		//Res
		$ResData["Phone"] = $PhoneList;
		ResData::success($ResData);
	}

}