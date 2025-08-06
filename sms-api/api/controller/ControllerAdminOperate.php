<?php


class ControllerAdminOperate
{
    public function __construct(){
        Middleware::ValAdminBearerToken();//Admin Token驗證
        Middleware::getReqJsonData();//取得JSON參數
    }

    public function getList(){
        //Middle Var
        $ReqData = Middleware::$ReqData;
        //
        Validator::checkArrayValue($ReqData["Data"]["Role"],RecordOperation::$Role,"角色");
//        Validator::checkInt($ReqData["Data"]["RoleID"],"ID");
        Validator::checkDate($ReqData["Data"]["DateStart"],"搜尋日期開始");
        Validator::checkDate($ReqData["Data"]["DateEnd"],"搜尋日期結束");
        //撈DB
        $oRecordOperation = new RecordOperation();
        $WHERE_SQL = "";
        if(isset($ReqData["Data"]["RoleID"])) $WHERE_SQL.=" AND RoleID='".$ReqData["Data"]["RoleID"]."' ";
        $Data = $oRecordOperation->getList("Role='".$ReqData["Data"]["Role"]."' AND NewTime BETWEEN '".$ReqData["Data"]["DateStart"]." 00:00:00' AND '".$ReqData["Data"]["DateEnd"]." 23:59:59' ".$WHERE_SQL." ORDER BY RecordOperationID DESC");
        //Res
        $ResData["Data"] = $Data;
        ResData::success($ResData);
    }
}