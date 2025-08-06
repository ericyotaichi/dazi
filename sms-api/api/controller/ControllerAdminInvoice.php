<?php


class ControllerAdminInvoice
{
    public function __construct(){
        Middleware::ValAdminBearerToken();//Admin Token驗證
        Middleware::getReqJsonData();//取得JSON參數
    }

    public function getList(){
        //撈DB
        $oProductOrder = new ProductOrder();
        $Data = $oProductOrder->getList("includeTax='Y' AND Status='Y' ORDER BY ProductOrderID DESC");
        //Res
        $ResData["Data"] = $Data;
        ResData::success($ResData);
    }
    public function update(){
        //Middle Var
        $ReqData = Middleware::$ReqData;
        //
        Validator::checkInt($ReqData["Data"]["ProductOrderID"],"ProductOrderID");
        Validator::checkArrayValue($ReqData["Data"]["InvoiceSend"],ProductOrder::$InvoiceSend,"發票是否寄出");
        //根據ID先抓出舊的
        $oProductOrder = new ProductOrder();
        $ProductOrder = $oProductOrder->getData(" ProductOrderID = '".$ReqData["Data"]["ProductOrderID"]."' AND includeTax='Y' AND Status='Y' ");
        if (!$ProductOrder) {
            //Res
            $ResData["Msg"] = "ProductOrderID error";
            ResData::fail($ResData);
        }
        //
        $Data = [
            "InvoiceSend"=>$ReqData["Data"]["InvoiceSend"],
        ];
        //
        if($oProductOrder->update($Data,"ProductOrderID=".$ReqData["Data"]["ProductOrderID"])){
            //
            $Data = $oProductOrder->find($ReqData["Data"]["ProductOrderID"]);
            //操作紀錄
            $oRecordOperation = new RecordOperation();
            $oRecordOperation->recordAdmin(Middleware::$AdminID,"InvoiceSend",implode(",",$Data),$oProductOrder->_SQL);
            //Res
            $ResData["Data"] = $Data;
            ResData::success($ResData);
        }
        //Res
        $ResData["Msg"] = "Error";
        ResData::fail($ResData);
    }
}