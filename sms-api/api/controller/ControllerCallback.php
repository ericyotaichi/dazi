<?php
/**
 * Created by PhpStorm.
 * User: user
 * Date: 2020/4/20
 * Time: 下午 04:55
 */

class ControllerCallback
{
    //三竹簡訊傳送後通報
    public function mitake(){
        //
        $PostTxt = print_r($_GET,true);
        $PostTxt = str_replace("'","",$PostTxt);
        $PostTxt = str_replace("\"","",$PostTxt);
        $oCallback = new Callback();
        $Data = [
            "Content" => $PostTxt,
        ];
        $oCallback->create($Data);
        /**
        [msgid] => 0298348489
        [dstaddr] => 0921515408
        [dlvtime] => 20210711110702
        [donetime] => 20210711110706
        [statusstr] => DELIVRD
        [statuscode] => 0
        [StatusFlag] => 4
        **/
        $msgid = $_GET["msgid"];
        $dstaddr = $_GET["dstaddr"];
        $dlvtime = $_GET["dlvtime"];
        $donetime = $_GET["donetime"];
        $statusstr = $_GET["statusstr"];
        $statuscode = $_GET["statuscode"];
        $StatusFlag = $_GET["StatusFlag"];
        //更新回傳最新資訊
        $oSendMsg = new SendMsg();
        $oMessageSendDetail = new MessageSendDetail();
        $MessageSendDetailData = $oMessageSendDetail->getData("MitakeID='".$msgid."' AND Status='S' ");
        $UpdateData = [
            "MitakeRemark"=>$MessageSendDetailData["MitakeRemark"].",".$oSendMsg->StatusCode[$StatusFlag],
        ];
        $rs = $oMessageSendDetail->update($UpdateData,"MessageSendDetailID='".$MessageSendDetailData["MessageSendDetailID"]."'");
	    //回補點數 $StatusFlag=5,6,7,8 代表被 mitake 告知後才知道 簡訊寄送失敗 要回補點數 ，避免重複扣點，S已送出，才能回補。
        if( in_array($StatusFlag,[5,6,7,8]) && $rs && $MessageSendDetailData["Status"]=="S"){
            //抓MemberID
            $oMessageSend = new MessageSend();
            $MessageSendData = $oMessageSend->find($MessageSendDetailData["MessageSendID"]);
        	//回補
	        $oMemberPoint = new MemberPoint();
	        $MemberPointData=[
		        "MemberID"=>$MessageSendData["MemberID"],
		        "Type"=>"I",
		        "Point"=> $MessageSendDetailData["Point"],
		        "Remark"=>"訊息傳送失敗，[".$MessageSendDetailData["Phone"]."]，退回點數",
		        "CreateTime"=>date("Y-m-d H:i:s"),
	        ];
	        if($oMemberPoint->create($MemberPointData)){
				//回補成功，修改狀態
		        $UpdateData = ["Status" => "F"];
		        $oMessageSendDetail->update($UpdateData,"MessageSendDetailID='".$MessageSendDetailData["MessageSendDetailID"]."'");
	        }
        }
        //
        header("Content-Type: text/plain");
        echo "magicid=sms_gateway_rpack[LF]msgid=".$msgid."[LF]";
    }
    //綠界
    public function ecpay(){
        //DB紀錄
        $oCallbackEC = new CallbackEC();
        $oCallbackEC->create(array("Content"=> print_r($_POST,true)));
        //EC金流
        try {
            $oCheckoutPayment = new CheckoutPayment();
            $rs = $oCheckoutPayment->ECReply();
            if($rs){
                //更新DB
                $_POST["MerchantTradeNo"] = str_replace(CheckoutPayment::$PreCode,"",$_POST["MerchantTradeNo"]);
                $ProductOrderID = $_POST["MerchantTradeNo"];
                $Data = array(
                    "ECPaymentType"=>$_POST["PaymentType"],
                    "ECAmount"=>$_POST["TradeAmt"],
                    "ECTradeNo"=>$_POST["TradeNo"],
                    "ECRtnCode"=>$_POST["RtnCode"],
                    "ECRtnMsg"=>$_POST["RtnMsg"],
                );
                //更新訂單狀態
                if($_POST["RtnCode"]==1){
                    $Data["Status"] = "Y";
                }
                if(isset($_POST["BankCode"])){
                    $Data["ECData"] = "(".$_POST["BankCode"].")".$_POST["vAccount"]."_Ex:".$_POST["ExpireDate"];
                }
                if(isset($_POST["PaymentTypeChargeFee"])){
                    $Data["ECChargeFee"] = $_POST["PaymentTypeChargeFee"];
                }
                if(isset($_POST["PaymentDate"])){
                    $Data["ECPaymentDate"] = $_POST["PaymentDate"];
                }
                //SQL
                $oProductOrder = new ProductOrder();
                //訂單已經成功/失敗的不能改
                if($oProductOrder->update($Data,"ProductOrderID='".$ProductOrderID."' AND Status='W' ")){
                    //抓出訂單資料
                    $ProductOrderData = $oProductOrder->getData("ProductOrderID='".$ProductOrderID."' ");
                    //寄出ATM虛擬帳號資造
                    if($ProductOrderData["Payment"]=="ATM" && $ProductOrderData["ECRtnCode"]==2 && $ProductOrderData["ECData"]!=""){
                        //虛擬ATM信件
//                $oSendMail = new SendMail();
//                $oMember = new Member();
//                $MemberInfo = $oMember->find($ProductOrderData["MemberID"]);
//                $oSendMail->sendMail($MemberInfo["Email"],"ATM匯款帳號","我是內容物");
                    }elseif( in_array($ProductOrderData["Payment"],["ATM","Credit","CVS"]) && $ProductOrderData["ECRtnCode"]==1 && $ProductOrderData["Status"]=="Y" ){
                        //付款成功，存入點數
                        $oMemberPoint = new MemberPoint();
                        $MemberPointData=[
                            "MemberID"=>$ProductOrderData["MemberID"],
                            "Type"=>"I",
                            "Point"=> $ProductOrderData["Point"],
                            "Remark"=>"ECPay付款成功，自動存入點數",
                            "CreateTime"=>date("Y-m-d H:i:s"),
                        ];
                        $oMemberPoint->create($MemberPointData);
                    }
                    // 在網頁端回應 1|OK
                    echo '1|OK';
                    exit();
                }
                //Error
                echo '0|Error';
                exit();
            }

        } catch (Exception $e) {
            echo '0|' . $e->getMessage();
        }
    }
    public function bapay(){
	    //DB紀錄
	    $oCallbackEC = new CallbackEC();
	    $oCallbackEC->create(array("Content"=> print_r($_POST,true)));
	    $CallbackECID = $oCallbackEC->getInsertID();
	    //解碼
	    $oNewEBPay = new NewEBPay();
	    $TradeInfoJSON = $oNewEBPay->decodeTradeInfo($_POST["TradeInfo"]);
	    $TradeInfoArray = json_decode($TradeInfoJSON,true);
	    $oCallbackEC->update(["Content2"=>print_r($TradeInfoArray,true)],"CallbackECID=".$CallbackECID);
	    //
	    if( isset($TradeInfoArray["Status"]) && $TradeInfoArray["Status"]=="SUCCESS" ){
			$RespnoseData = $TradeInfoArray["Result"];
			$OrderID = $RespnoseData["MerchantOrderNo"];
		    $PaymentType = $RespnoseData["PaymentType"];
//			$PayData = $PaymentType."_".$RespnoseData["PayBankCode"]."_".$RespnoseData["PayerAccount5Code"];
			if( in_array($PaymentType,["VACC","CREDIT","CVS"])){//目前只使用這三種
                //去除前綴
                $OrderID = str_replace(CheckoutPayment::$PreCode,"",$OrderID);
				//抓出訂單資料
				$oProductOrder = new ProductOrder();
                $Data = array(
                    "ECPaymentType"=>$RespnoseData["PaymentType"]??"",
                    "ECAmount"=>$RespnoseData["Amt"]??"",
                    "ECTradeNo"=>$RespnoseData["TradeNo"]??"",
                    "ECRtnCode"=>$RespnoseData["RespondCode"]??"",
                    "ECRtnMsg"=>$RespnoseData["RtnMsg"]??"",
                );
                //更新訂單狀態
                if( in_array($TradeInfoArray["Message"],["付款成功","授權成功"]) ){
                    $Data["Status"] = "Y";
                }
                if(isset($RespnoseData["Card6No"])){
                    $Data["ECPaymentDate"] = $RespnoseData["EscrowBank"]."_".$RespnoseData["Auth"]."_".$RespnoseData["Card6No"]."_".$RespnoseData["Card4No"]."_".$RespnoseData["Exp"];
                }
                if(isset($RespnoseData["PayBankCode"])){
                    $Data["ECPaymentDate"] = $RespnoseData["EscrowBank"]."_".$RespnoseData["PayBankCode"]."_".$RespnoseData["PayerAccount5Code"];
                }
                if($oProductOrder->update($Data,"ProductOrderID='".$OrderID."' AND Status='W' ")){
                    $ProductOrderData = $oProductOrder->getData("ProductOrderID='".$OrderID."' ");
                    //付款成功，存入點數
                    $oMemberPoint = new MemberPoint();
                    $MemberPointData=[
                        "MemberID"=>$ProductOrderData["MemberID"],
                        "Type"=>"I",
                        "Point"=> $ProductOrderData["Point"],
                        "Remark"=>"EBPay付款成功，自動存入點數",
                        "CreateTime"=>date("Y-m-d H:i:s"),
                    ];
                    $oMemberPoint->create($MemberPointData);
                }
			}
	    }
    }
    public function mid(){
        //DB紀錄
        $oCallbackEC = new CallbackEC();
        $oCallbackEC->create(array("Content"=> print_r($_POST,true)));
        //
        $oTWID_MID = new TWID_MID;
        $ResponseDataDecode = $oTWID_MID->returnDo($_POST);
        //驗證失敗
        if($ResponseDataDecode["Code"]!="200"){
            $oCallbackEC->create(array("Content"=> print_r($ResponseDataDecode,true)));
            PubFunction::js_location("https://www.sms-dz1952888.com/mid/?code=500&msg=認證失敗");
            exit();
        }
        //確認驗證的MemberID
        $MemberID = urldecode($ResponseDataDecode["ReturnParams"]);

        //確認會員MID認證過關
        $oMember = new Member();
        $MemberInfo = $oMember->find($MemberID);
        if(!$MemberInfo){
            PubFunction::js_location("https://www.sms-dz1952888.com/mid/?code=500&msg=認證身份異常");
            exit();
        }
        if($MemberInfo["MIDToken"]!=$ResponseDataDecode["Token"]){
            PubFunction::js_location("https://www.sms-dz1952888.com/mid/?code=500&msg=認證權限異常");
            exit();
        }
        //Token相同，檢查過關
        $MemberData  = [
            "MIDCheck" => "Y",
        ];
        if($oMember->update($MemberData," MemberID='".$MemberInfo["MemberID"]."' AND MIDToken='".$MemberInfo["MIDToken"]."' ")){
            //操作紀錄
            $oRecordOperation = new RecordOperation();
            $oRecordOperation->recordMember($MemberInfo["MemberID"],"Member_MID","",$oMember->_SQL);
        }
        //寄信通知
        $oSendMail = new SendMail();
        $oSendMail->sendMail(CONTACT_RECIEVE_MAIL,"會員申請MID檢核通過，請儘速為會員雙重檢核","會員編號:".$MemberInfo["MemberID"]."會員姓名:".$MemberInfo["Nickname"]."會員手機:".$MemberInfo["Account"]);
        //
        PubFunction::js_location("https://www.sms-dz1952888.com/mid/?code=200&msg=認證成功");
        return true;

    }
}