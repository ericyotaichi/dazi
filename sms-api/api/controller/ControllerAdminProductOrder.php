<?php


class ControllerAdminProductOrder
{
    public function __construct(){
        Middleware::ValAdminBearerToken();//Admin Token驗證
        Middleware::getReqJsonData();//取得JSON參數
    }

    public function getList(){
        //撈DB
        $oProductOrder = new ProductOrder();
        $Data = $oProductOrder->getList("1=1 ORDER BY ProductOrderID DESC");
        //Res
        $ResData["Data"] = $Data;
        ResData::success($ResData);
    }

    public function audit(){
        //Middle Var
        $ReqData = Middleware::$ReqData;
        $oDatetime = new DateTime();
        //
        Validator::checkArrayValue($ReqData["Data"]["Status"],["Y","N"],"狀態");
        Validator::checkInt($ReqData["Data"]["ProductOrderID"],"ProductOrderID");
        //根據ID先抓出舊的
        $oProductOrder = new ProductOrder();
        $ProductOrder = $oProductOrder->getData("Status='W' AND ProductOrderID='".$ReqData["Data"]["ProductOrderID"]."'");
        if (!$ProductOrder) {
            //Res
            $ResData["Msg"] = "ProductOrderID error";
            ResData::fail($ResData);
        }
        //
        $Data = array(
            "ProductOrderID"=>$ReqData["Data"]["ProductOrderID"],
            "Status"=>$ReqData["Data"]["Status"],
        );
        //
        if($oProductOrder->update($Data,"ProductOrderID=".$ReqData["Data"]["ProductOrderID"])){
            //交易成功，存入點數
            $PointData =[];
            if($ReqData["Data"]["Status"]=="Y"){
                $oMemberPoint = new MemberPoint();
                $PointData = [
                    "MemberID"=> $ProductOrder["MemberID"],
                    "Point"=> $ProductOrder["Point"],
                    "Type"=> "I",
                    "CreateTime" => $oDatetime->format("Y-m-d H:i:s"),
                    "Remark"=> $ReqData["Data"]["Remark"],
                ];
                if($oMemberPoint->create($PointData)){
                    $PointData["MemberPointID"]=$oMemberPoint->getInsertID();
                    //更新入款ID
                    $oProductOrder->update(["MemberPointID"=>$PointData["MemberPointID"]],"ProductOrderID=".$ReqData["Data"]["ProductOrderID"]);
                }
            }
            //操作紀錄
            $oRecordOperation = new RecordOperation();
            $oRecordOperation->recordAdmin(Middleware::$AdminID,"ProductAudio",implode(",",$Data),$oProductOrder->_SQL);
            //
            $Data = $oProductOrder->find($ReqData["Data"]["ProductOrderID"]);
            //Res
            $ResData["Data"] = $Data;
            $ResData["PointData"] = $PointData;
            ResData::success($ResData);
        }
        //Res
        $ResData["Msg"] = "Error";
        ResData::fail($ResData);



    }
   

}