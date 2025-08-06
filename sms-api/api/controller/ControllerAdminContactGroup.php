<?php


class ControllerAdminContactGroup
{
    public function __construct(){
        Middleware::ValAdminBearerToken();//Admin Token驗證
        Middleware::getReqJsonData();//取得JSON參數
    }

    public function getList($arg){
        //Middle Var
        $MemberID = $arg["id"];
        //撈DB
        $oContactGroup = new ContactGroup();
        $Data = $oContactGroup->getList("MemberID='".$MemberID."' ORDER BY ContactGroupID DESC");
        //Res
        $ResData["Data"] = $Data;
        ResData::success($ResData);
    }
    public function create(){
        //Middle Var
        $ReqData = Middleware::$ReqData;
        //
        Validator::checkNotEmpty($ReqData["Data"]["Title"],"標題");
        Validator::checkInt($ReqData["Data"]["MemberID"],"會員ID");
        //檢查會員限制數量
        $oContactGroup = new ContactGroup();
        $oMember = new Member();
        $MemberInfo = $oMember->find($ReqData["Data"]["MemberID"]);
        $Count = $oContactGroup->getMemberCount($ReqData["Data"]["MemberID"]);
        if($MemberInfo["ContactGroupMax"] <= $Count){
            $ResData["Msg"] = "會員使用量已達上限:".$MemberInfo["ContactGroupMax"];
            ResData::fail($ResData);
        }
        //寫入DB
        $oContactGroup = new ContactGroup();
        $Data = array(
            "Title"=>$ReqData["Data"]["Title"],
            "MemberID"=>$ReqData["Data"]["MemberID"],
        );
        if($oContactGroup->create($Data)){
            $Data["ContactGroupID"]=$oContactGroup->getInsertID();
            //操作紀錄
            $oRecordOperation = new RecordOperation();
            $oRecordOperation->recordAdmin(Middleware::$AdminID,"ContactGroupCreate",implode(",",$Data),$oContactGroup->_SQL);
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
        $ContactGroup = $oContactGroup->getData("ContactGroupID='".$ReqData["Data"]["ContactGroupID"]."' ");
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
        if($oContactGroup->update($Data,"ContactGroupID='".$ReqData["Data"]["ContactGroupID"]."' ")){
            //
            $Data = $oContactGroup->find($ReqData["Data"]["ContactGroupID"]);
            //操作紀錄
            $oRecordOperation = new RecordOperation();
            $oRecordOperation->recordAdmin(Middleware::$AdminID,"ContactGroupUpdate",implode(",",$Data),$oContactGroup->_SQL);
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
        $ContactGroup = $oContactGroup->getData("ContactGroupID='".$ContactGroupID."' ");
        if (!($ContactGroup["ContactGroupID"] > 0)) {
            //Res
            $ResData["Msg"] = "ContactGroupID error";
            ResData::fail($ResData);
        }
        //刪除ContactGroup
        $oContactGroup->delData("ContactGroupID='".$ContactGroupID."' ");
        //刪除Contact
        $oContact = new Contact();
        if($oContact->delData("ContactGroupID='".$ContactGroupID."' ")){
            //操作紀錄
            $oRecordOperation = new RecordOperation();
            $oRecordOperation->recordAdmin(Middleware::$AdminID,"ContactGroupDelete",$ContactGroupID,$oContactGroup->_SQL);
        }
        //Res
        $ResData["ContactGroupID"] = $ContactGroupID;
        ResData::success($ResData);
    }

}