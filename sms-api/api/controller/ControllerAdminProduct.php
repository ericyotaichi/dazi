<?php


class ControllerAdminProduct
{
    public function __construct(){
        Middleware::ValAdminBearerToken();//Admin Token驗證
        Middleware::getReqJsonData();//取得JSON參數
    }

    public function getList(){
        //撈DB
        $oProduct = new Product();
        $Data = $oProduct->getList("1=1 ORDER BY ProductID DESC");
        //Res
        $ResData["Data"] = $Data;
        ResData::success($ResData);
    }
    public function create(){
        //Middle Var
        $ReqData = Middleware::$ReqData;
        //
        Validator::checkArrayValue($ReqData["Data"]["includeTax"],Product::$includeTax,"是否含稅");
        Validator::checkInt($ReqData["Data"]["Point"],"儲值點數");
        Validator::checkInt($ReqData["Data"]["Price"],"價格");
	    Validator::checkInt($ReqData["Data"]["ATMCharge"],"ATM手續費");
	    Validator::checkInt($ReqData["Data"]["CVSCharge"],"CVS手續費");
	    Validator::checkInt($ReqData["Data"]["CreditCharge"],"Credit手續費");
        Validator::checkInt($ReqData["Data"]["Seq"],"排序權重");
        //去除不允許的字串，檢查付款方式至少需要選擇一種(交集一種)
        $allowPaymentArray = explode(',',$ReqData["Data"]["allowPayment"]);
        $ReqData["Data"]["allowPayment"] = implode(',',array_intersect ($allowPaymentArray, CheckoutPayment::$PaymentType));
        Validator::checkNotEmpty($ReqData["Data"]["allowPayment"],"允許付款方式");
        //寫入DB
        $oProduct = new Product();
        $Data = array(
            "Title"=>$ReqData["Data"]["Title"],
            "Seq"=>$ReqData["Data"]["Seq"],
            "Content"=>$ReqData["Data"]["Content"],
            "Point"=>$ReqData["Data"]["Point"],
            "Price"=>$ReqData["Data"]["Price"],
	        "ATMCharge"=>$ReqData["Data"]["ATMCharge"],
	        "CVSCharge"=>$ReqData["Data"]["CVSCharge"],
	        "CreditCharge"=>$ReqData["Data"]["CreditCharge"],
            "includeTax"=>$ReqData["Data"]["includeTax"],
            "allowPayment"=>$ReqData["Data"]["allowPayment"],
        );
        if($oProduct->create($Data)){
            $Data["ProductID"]=$oProduct->getInsertID();
            //操作紀錄
            $oRecordOperation = new RecordOperation();
            $oRecordOperation->recordAdmin(Middleware::$AdminID,"ProductCreate",implode(",",$Data),$oProduct->_SQL);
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
        Validator::checkArrayValue($ReqData["Data"]["includeTax"],Product::$includeTax,"是否含稅");
        Validator::checkInt($ReqData["Data"]["Point"],"儲值點數");
        Validator::checkInt($ReqData["Data"]["Price"],"價格");
	    Validator::checkInt($ReqData["Data"]["ATMCharge"],"ATM手續費");
	    Validator::checkInt($ReqData["Data"]["CVSCharge"],"CVS手續費");
	    Validator::checkInt($ReqData["Data"]["CreditCharge"],"Credit手續費");	    Validator::checkInt($ReqData["Data"]["Seq"],"排序權重");
        Validator::checkInt($ReqData["Data"]["ProductID"],"ProductID");
        //去除不允許的字串，檢查付款方式至少需要選擇一種(交集一種)
        $allowPaymentArray = explode(',',$ReqData["Data"]["allowPayment"]);
        $ReqData["Data"]["allowPayment"] = implode(',',array_intersect ($allowPaymentArray, CheckoutPayment::$PaymentType));
        Validator::checkNotEmpty($ReqData["Data"]["allowPayment"],"允許付款方式");
        //根據ID先抓出舊的
        $oProduct = new Product();
        $Product = $oProduct->find($ReqData["Data"]["ProductID"]);
        if (!($Product["ProductID"] > 0)) {
            //Res
            $ResData["Msg"] = "ProductID error";
            ResData::fail($ResData);
        }
        //
        $Data = array(
            "Title"=>$ReqData["Data"]["Title"],
            "Seq"=>$ReqData["Data"]["Seq"],
            "Content"=>$ReqData["Data"]["Content"],
            "Point"=>$ReqData["Data"]["Point"],
            "Price"=>$ReqData["Data"]["Price"],
	        "ATMCharge"=>$ReqData["Data"]["ATMCharge"],
	        "CVSCharge"=>$ReqData["Data"]["CVSCharge"],
	        "CreditCharge"=>$ReqData["Data"]["CreditCharge"],
	        "includeTax"=>$ReqData["Data"]["includeTax"],
            "allowPayment"=>$ReqData["Data"]["allowPayment"],
        );
        //
        if($oProduct->update($Data,"ProductID=".$ReqData["Data"]["ProductID"])){
            //
            $Data = $oProduct->find($ReqData["Data"]["ProductID"]);
            //操作紀錄
            $oRecordOperation = new RecordOperation();
            $oRecordOperation->recordAdmin(Middleware::$AdminID,"ProductUpdate",implode(",",$Data),$oProduct->_SQL);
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
        $ProductID = $arg["id"];
        //根據ID抓出
        $oProduct = new Product();
        $Product = $oProduct->find($ProductID);
        if (!($Product["ProductID"] > 0)) {
            //Res
            $ResData["Msg"] = "ProductID error";
            ResData::fail($ResData);
        }
        //刪除Product
        if($oProduct->delData("ProductID=".$ProductID)){
            //操作紀錄
            $oRecordOperation = new RecordOperation();
            $oRecordOperation->recordAdmin(Middleware::$AdminID,"ProductDelete",$ProductID,$oProduct->_SQL);
        }
        //Res
        $ResData["ProductID"] = $ProductID;
        ResData::success($ResData);
    }
    public function seq(){
        //Middle Var
        $ReqData = Middleware::$ReqData;
        //
        $oProduct = new Product();
        foreach ((array)$ReqData as $key=>$value){
            $Data = [
                "Seq" => (int)$value["Seq"],
            ];
            $oProduct->update($Data,"ProductID=".(int)$value["ID"]);
        }
        //操作紀錄
        $oRecordOperation = new RecordOperation();
        $oRecordOperation->recordAdmin(Middleware::$AdminID,"ProductSeq",print_r($ReqData,true),"");
        ResData::success([]);
    }

}