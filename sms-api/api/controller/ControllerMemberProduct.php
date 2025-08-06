<?php


class ControllerMemberProduct
{
    public function __construct(){
        Middleware::ValMemberBearerToken();//Admin Token驗證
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
    public function getOrderList(){
        //撈DB
        $oProductOrder = new ProductOrder();
        $Data = $oProductOrder->getList("MemberID='".Middleware::$MemberID."' ORDER BY ProductID DESC");
        if($Data){
            foreach ($Data as $key => $value){
                unset($Data[$key]["ECPaymentType"]);
                unset($Data[$key]["ECAmount"]);
                unset($Data[$key]["ECTradeNo"]);
                unset($Data[$key]["ECRtnCode"]);
                unset($Data[$key]["ECRtnMsg"]);
                unset($Data[$key]["ECData"]);
                unset($Data[$key]["ECChargeFee"]);
                unset($Data[$key]["ECPaymentDate"]);
            }
        }
        //Res
        $ResData["Data"] = $Data;
        ResData::success($ResData);
    }
    public function createOrder(){
        //Middle Var
        $ReqData = Middleware::$ReqData;
        $oDatetime = new DateTime();//統一時間
        //
        Validator::checkArrayValue($ReqData["Data"]["Payment"],CheckoutPayment::$PaymentType,"付款金流方式");
        Validator::checkInt($ReqData["Data"]["ProductID"],"購買方案ID");
        //檢查ProductID
        $oProduct = new Product();
        $Product = $oProduct->getData("ProductID='".$ReqData["Data"]["ProductID"]."' AND FIND_IN_SET('".$ReqData["Data"]["Payment"]."',allowPayment) ");
        if (!$Product) {
            //Res
            $ResData["Msg"] = "ProductID error";
            ResData::fail($ResData);
        }
	    //$TotalPrice Charge
	    $Charge = 0;
	    if($ReqData["Data"]["Payment"]=="ATM") $Charge = $Product["ATMCharge"];
	    if($ReqData["Data"]["Payment"]=="CVS") $Charge = $Product["CVSCharge"];
	    if($ReqData["Data"]["Payment"]=="Credit") $Charge = $Product["CreditCharge"];
	    $TotalPrice = $Product["Price"]+$Charge;
        //寫入DB
        $oProductOrder = new ProductOrder();
        $Data = array(
            //金流方式
            "Payment"=>$ReqData["Data"]["Payment"],
            "ProductID"=>$ReqData["Data"]["ProductID"],
            //購買方案資料
            "ProductTitle"=>$Product["Title"],
            "Point"=>$Product["Point"],
            "Price"=>$TotalPrice,
            "includeTax"=>$Product["includeTax"],
            //
            "Status"=>"W",//等待付款
            "MemberID"=>Middleware::$MemberID,
            "CreateTime"=>$oDatetime->format("Y-m-d H:i:s"),
        );
        if($oProductOrder->create($Data)){
            //
            $Data["ProductOrderID"]=$oProductOrder->getInsertID();
            //
	        $MemberInfo = Middleware::getMemberInfo();
            //Pay
            $oCheckoutPayment = new CheckoutPayment();
            $oCheckoutPayment->{$ReqData["Data"]["Payment"]}(CheckoutPayment::$PreCode.$Data["ProductOrderID"],$TotalPrice,$MemberInfo["Email"]);
            //
            //操作紀錄
            $oRecordOperation = new RecordOperation();
            $oRecordOperation->recordMember(Middleware::$MemberID,"createOrder",implode(",",$Data),$oProductOrder->_SQL);
            //Res
            $ResData["Data"] = $Data;
            $ResData["Pay"] = $oCheckoutPayment->CheckOutString;
            ResData::success($ResData);
        }
        //Res
        $ResData["Msg"] = "Error";
        ResData::fail($ResData);
    }

}