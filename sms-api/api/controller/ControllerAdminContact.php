<?php


class ControllerAdminContact
{
    public function __construct(){
        Middleware::ValAdminBearerToken();//Admin Token驗證
        Middleware::getReqJsonData();//取得JSON參數
    }

    public function getList($arg){
        //Middle Var
        $ContactGroupID = $arg["id"];
        //撈DB
        $oContact = new Contact();
        $Data = $oContact->getList("ContactGroupID='".$ContactGroupID."' ORDER BY ContactID DESC");
        //Res
        $ResData["Data"] = $Data;
        ResData::success($ResData);
    }
    public function create(){
        //Middle Var
        $ReqData = Middleware::$ReqData;
        //
        Validator::checkInt($ReqData["Data"]["MemberID"],"會員ID");
        Validator::checkInt($ReqData["Data"]["ContactGroupID"],"群組ID");
        Validator::checkNotEmpty($ReqData["Data"]["Name"],"聯絡人姓名");
        Validator::checkNotEmpty($ReqData["Data"]["Phone"],"電話");
        //檢查會員限制數量
        $oContact = new Contact();
        $oMember = new Member();
        $MemberInfo = $oMember->find($ReqData["Data"]["MemberID"]);
        $Count = $oContact->getMemberCount($ReqData["Data"]["MemberID"]);
        if($MemberInfo["ContactMax"] <= $Count){
            $ResData["Msg"] = "會員使用量已達上限:".$MemberInfo["ContactMax"];
            ResData::fail($ResData);
        }
        //寫入DB
        $oContact = new Contact();
        $Data = array(
            "ContactGroupID"=>$ReqData["Data"]["ContactGroupID"],
            "Name"=>$ReqData["Data"]["Name"],
            "Phone"=>$ReqData["Data"]["Phone"],
            "Birthday"=>$ReqData["Data"]["Birthday"],
            "Mark"=>$ReqData["Data"]["Mark"],
        );
        if($oContact->create($Data)){
            $Data["ContactID"]=$oContact->getInsertID();
            //操作紀錄
            $oRecordOperation = new RecordOperation();
            $oRecordOperation->recordAdmin(Middleware::$AdminID,"ContactCreate",implode(",",$Data),$oContact->_SQL);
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
        Validator::checkInt($ReqData["Data"]["MemberID"],"會員ID");
        Validator::checkInt($ReqData["Data"]["ContactGroupID"],"群組ID");
        Validator::checkInt($ReqData["Data"]["ContactID"],"ContactID");
        Validator::checkNotEmpty($ReqData["Data"]["Name"],"電話");
        Validator::checkNotEmpty($ReqData["Data"]["Phone"],"聯絡人姓名");
        //根據ID先抓出舊的
        $oContact = new Contact();
        $Contact = $oContact->find($ReqData["Data"]["ContactID"]);
        if (!$Contact) {
            //Res
            $ResData["Msg"] = "ContactID error";
            ResData::fail($ResData);
            //檢查群組ID
            $oContactGroup = new ContactGroup();
            $ContactGroup = $oContactGroup->getData("ContactGroupID='".$Contact["ContactGroupID"]."' AND MemberID='".$ReqData["Data"]["MemberID"]."' ");
            if (!($ContactGroup)) {
                //Res
                $ResData["Msg"] = "ContactGroupID error";
                ResData::fail($ResData);
            }
            //檢查要更新的GroupID是不是會員的
            $ContactGroup = $oContactGroup->getData("ContactGroupID='".$ReqData["Data"]["ContactGroupID"]."' AND MemberID='".$ReqData["Data"]["MemberID"]."' ");
            if (!($ContactGroup)) {
                //Res
                $ResData["Msg"] = "ContactGroupID error";
                ResData::fail($ResData);
            }
        }
        //
        $Data = array(
            "ContactGroupID"=>$ReqData["Data"]["ContactGroupID"],
            "Name"=>$ReqData["Data"]["Name"],
            "Phone"=>$ReqData["Data"]["Phone"],
            "Birthday"=>$ReqData["Data"]["Birthday"],
            "Mark"=>$ReqData["Data"]["Mark"],
        );
        //
        if($oContact->update($Data,"ContactID='".$ReqData["Data"]["ContactID"]."' ")){
            //
            $Data = $oContact->find($ReqData["Data"]["ContactID"]);
            //操作紀錄
            $oRecordOperation = new RecordOperation();
            $oRecordOperation->recordAdmin(Middleware::$AdminID,"ContactUpdate",implode(",",$Data),$oContact->_SQL);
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
        $ContactID = $arg["id"];
        //根據ID抓出
        $oContact = new Contact();
        $Contact = $oContact->getData("ContactID='".$ContactID."' ");
        if (!$Contact) {
            //Res
            $ResData["Msg"] = "ContactID error";
            ResData::fail($ResData);
            //檢查群組ID
            $oContactGroup = new ContactGroup();
            $ContactGroup = $oContactGroup->getData("ContactGroupID='".$Contact["ContactGroupID"]."' ");
            if (!$ContactGroup) {
                //Res
                $ResData["Msg"] = "ContactGroupID error";
                ResData::fail($ResData);
            }
        }
        //刪除Contact
        if($oContact->delData("ContactID='".$ContactID."' ")){
            //操作紀錄
            $oRecordOperation = new RecordOperation();
            $oRecordOperation->recordAdmin(Middleware::$AdminID,"ContactDelete",$ContactID,$oContact->_SQL);
        }
        //Res
        $ResData["ContactID"] = $ContactID;
        ResData::success($ResData);
    }

}