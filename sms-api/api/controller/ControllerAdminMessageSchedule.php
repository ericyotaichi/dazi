<?php


class ControllerAdminMessageSchedule
{
    public function __construct(){
        Middleware::ValAdminBearerToken();//Admin Token驗證
        Middleware::getReqJsonData();//取得JSON參數
    }

    public function getList($arg){
        //Middle Var
        $MemberID = $arg["id"];
        //撈DB
        $oMessageSchedule = new MessageSchedule();
        $Data = $oMessageSchedule->getList("MemberID='".$MemberID."' ORDER BY MessageScheduleID DESC");
        //Res
        $ResData["Data"] = $Data;
        ResData::success($ResData);
    }

    public function del($arg){
        //Middle Var
        $MessageScheduleID = $arg["id"];
        //刪除MessageSchedule
        $oMessageSchedule = new MessageSchedule();
        //刪除MessageSchedule
        if( $oMessageSchedule->delData("MessageScheduleID='".$MessageScheduleID."' ") ){
            //刪除MessageScheduleDetail
            $oMessageScheduleDetail = new MessageScheduleDetail();
            $oMessageScheduleDetail->delData("MessageScheduleID='".$MessageScheduleID."' ");
            //操作紀錄
            $oRecordOperation = new RecordOperation();
            $oRecordOperation->recordAdmin(Middleware::$AdminID,"deleteSchedule",$MessageScheduleID,$oMessageSchedule->_SQL);
        }
        //Res
        $ResData["MessageScheduleID"] = $MessageScheduleID;
        ResData::success($ResData);
    }

}