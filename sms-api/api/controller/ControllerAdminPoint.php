<?php


class ControllerAdminPoint
{
    public function __construct(){
        Middleware::ValAdminBearerToken();//Admin Token驗證
        Middleware::getReqJsonData();//取得JSON參數
    }

    public function getList($arg){
        $MemberID = $arg["id"];
        //撈DB
        $oMemberPoint = new MemberPoint();
        $Data = $oMemberPoint->getList("MemberID='".$MemberID."' ORDER BY MemberPointID DESC");
        //Res
        $ResData["Data"] = $Data;
        $ResData["MemberPoint"] = $oMemberPoint->getSum($MemberID);
        ResData::success($ResData);
    }
    public function create($arg){
        //款項編輯類型
        $Type = $arg["id"];
        if($Type=="in") $Type = "I";
        elseif($Type=="out") $Type = "O";
        //Middle Var
        $ReqData = Middleware::$ReqData;
        //
        Validator::checkArrayValue($Type,MemberPoint::$Type,"款項類型");
        Validator::checkInt($ReqData["Data"]["MemberID"],"會員ID");
        Validator::checkInt($ReqData["Data"]["Point"],"點數");
        //根據ID先抓出舊的
        $oMember = new Member();
        $Member = $oMember->find($ReqData["Data"]["MemberID"]);
        if (!$Member) {
            //Res
            $ResData["Msg"] = "MemberID error";
            ResData::fail($ResData);
        }
        //
        if($ReqData["Data"]["Point"]<=0){
            //Res
            $ResData["Msg"] = "點數數字都是正數";
            ResData::fail($ResData);
        }
        //
        if($Type=="O") $ReqData["Data"]["Point"] = $ReqData["Data"]["Point"] * -1;
        //寫入DB
        $oMemberPoint = new MemberPoint();
        $Data = array(
            "Type"=>$Type,
            "MemberID"=>$ReqData["Data"]["MemberID"],
            "Point"=>$ReqData["Data"]["Point"],
            "Remark"=>$ReqData["Data"]["Remark"],
            "CreateTime"=>date("Y-m-d H:i:s"),
        );
        if($oMemberPoint->create($Data)){
            $Data["MemberPointID"]=$oMemberPoint->getInsertID();
            //操作紀錄
            $oRecordOperation = new RecordOperation();
            $oRecordOperation->recordAdmin(Middleware::$AdminID,"MemberPointCreate",implode(",",$Data),$oMemberPoint->_SQL);
            //Res
            $ResData["Data"] = $Data;
            $ResData["MemberPoint"] = $oMemberPoint->getSum($ReqData["Data"]["MemberID"]);
            ResData::success($ResData);
        }
        //Res
        $ResData["Msg"] = "Error";
        ResData::fail($ResData);
    }


}