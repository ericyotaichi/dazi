<?php
//載入SDK(路徑可依系統規劃自行調整)
require(SITE_PATH.'/lib/class/ECPay.Payment.Integration.php');
require(SITE_PATH.'/lib/class/Ecpay.Logistic.Integration.php');

class CheckoutPaymentEC
{
    public $PreCode = "SMSTEST";
    static public $PaymentType = ["Credit","CVS","ATM"];
    public $CheckOutString = "";//產生的HTML code
    public $oECPay;//EC物件
    //EC Test
    public $MerchantID = "2000132";
    public $HashKey= "5294y06JbISpM5x9";
    public $HashIV= "v77hoKGq4kWxNNIS";
    public $ECURL = "https://payment-stage.ecpay.com.tw";
    //客戶正式用
//    public $MerchantID = "3112983";
//    public $HashKey= "VcUq8LBlIOZ1dCtO";
//    public $HashIV= "LxIdd1XklmpVTkZV";
//    public $ECURL = "https://payment.ecpay.com.tw";

    public function __construct($Data=""){
        //參數修改
        if($Data=="CVS"){
            $this->oECPay = new EcpayLogistics();
            $this->oECPay->HashKey     = $this->HashKey ;                                     //測試用Hashkey，請自行帶入ECPay提供的HashKey
            $this->oECPay->HashIV      = $this->HashIV ;
        }else{
            $this->oECPay = new ECPay_AllInOne();
            $this->oECPay->ServiceURL  = $this->ECURL; //服務位置
            $this->oECPay->HashKey     = $this->HashKey ;                                            //測試用Hashkey，請自行帶入ECPay提供的HashKey
            $this->oECPay->HashIV      = $this->HashIV ;                                            //測試用HashIV，請自行帶入ECPay提供的HashIV
            $this->oECPay->MerchantID  = $this->MerchantID;                                                      //測試用MerchantID，請自行帶入ECPay提供的MerchantID
            $this->oECPay->EncryptType = '1';
        }
    }
    //基本參數(請依系統規劃自行調整)
    public function basic($OrderID,$Amount){
        $this->oECPay->ServiceURL = $this->oECPay->ServiceURL."/Cashier/AioCheckOut/V5";
        $this->oECPay->Send['ReturnURL']         = SERVER_URL . '/ecpay/callback' ;//付款完成通知回傳的網址
        $this->oECPay->Send['MerchantTradeNo']   = $OrderID;                          //訂單編號
        $this->oECPay->Send['MerchantTradeDate'] = date('Y/m/d H:i:s');                       //交易時間
        $this->oECPay->Send['TotalAmount']       = $Amount;                                      //交易金額
        $this->oECPay->Send['TradeDesc']         = "這是交易描述" ;                          //交易描述
        //訂單的商品資料
        array_push($this->oECPay->Send['Items'],
            array(
                'Name' => "訂購單號:".$OrderID,
                'Price' => (int)$Amount,
                'Currency' => "元",
                'Quantity' => 1,
                'URL' => "url"
            )
        );
    }
    //信用卡
    public function Credit($OrderID,$Amount){
        //
        $this->basic($OrderID,$Amount);
        //付款方式:Credit
        $this->oECPay->Send['ChoosePayment']     = ECPay_PaymentMethod::Credit ;
        //導回前端的網址
//        $this->oECPay->Send['ClientBackURL']         = HOME_URL . '/' ;

        //Credit信用卡分期付款延伸參數(可依系統需求選擇是否代入)
        //以下參數不可以跟信用卡定期定額參數一起設定
        $this->oECPay->SendExtend['CreditInstallment'] = '' ;    //分期期數，預設0(不分期)，信用卡分期可用參數為:3,6,12,18,24
        $this->oECPay->SendExtend['InstallmentAmount'] = 0 ;    //使用刷卡分期的付款金額，預設0(不分期)
        $this->oECPay->SendExtend['Redeem'] = false ;           //是否使用紅利折抵，預設false
        $this->oECPay->SendExtend['UnionPay'] = false;          //是否為聯營卡，預設false;
        //產生訂單(auto submit至ECPay)
        $this->CheckOutString =  $this->oECPay->CheckOutString();
        return true;
    }
    //ATM
    public function ATM($OrderID,$Amount){
        //
        $this->basic($OrderID,$Amount);
        //付款方式:ATM
        $this->oECPay->Send['ChoosePayment']     = ECPay_PaymentMethod::ATM ;

        //導回前端的網址
//        $this->oECPay->Send['ClientBackURL']         = HOME_URL . '/' ;
        $this->oECPay->Send['OrderResultURL']         = SERVER_URL . '/ecpay/callback' ;

        //ATM 延伸參數(可依系統需求選擇是否代入)
        $this->oECPay->SendExtend['ExpireDate'] = 3 ;     //繳費期限 (預設3天，最長60天，最短1天)
        $this->oECPay->SendExtend['PaymentInfoURL'] = SERVER_URL . '/api/ServerReply' ; //伺服器端回傳付款相關資訊

        //產生訂單(auto submit至ECPay)
        $this->CheckOutString =  $this->oECPay->CheckOutString();
        return true;
    }
    //超商代碼繳費
    public function CVS($OrderID,$Amount){
        //
        $this->basic($OrderID,$Amount);
        //付款方式:CVS
        $this->oECPay->Send['ChoosePayment']     = ECPay_PaymentMethod::CVS ;

        //CVS超商代碼延伸參數(可依系統需求選擇是否代入)
        $this->oECPay->SendExtend['Desc_1']            = '';      //交易描述1 會顯示在超商繳費平台的螢幕上。預設空值
        $this->oECPay->SendExtend['Desc_2']            = '';      //交易描述2 會顯示在超商繳費平台的螢幕上。預設空值
        $this->oECPay->SendExtend['Desc_3']            = '';      //交易描述3 會顯示在超商繳費平台的螢幕上。預設空值
        $this->oECPay->SendExtend['Desc_4']            = '';      //交易描述4 會顯示在超商繳費平台的螢幕上。預設空值
        $this->oECPay->SendExtend['PaymentInfoURL']    = '';      //預設空值
        $this->oECPay->SendExtend['ClientRedirectURL'] = '';      //預設空值
        $this->oECPay->SendExtend['StoreExpireDate']   = '';      //預設空值


        # 電子發票參數
        /*
        $obj->Send['InvoiceMark'] = ECPay_InvoiceState::Yes;
        $obj->SendExtend['RelateNumber'] = "Test".time();
        $obj->SendExtend['CustomerEmail'] = 'test@ecpay.com.tw';
        $obj->SendExtend['CustomerPhone'] = '0911222333';
        $obj->SendExtend['TaxType'] = ECPay_TaxType::Dutiable;
        $obj->SendExtend['CustomerAddr'] = '台北市南港區三重路19-2號5樓D棟';
        $obj->SendExtend['InvoiceItems'] = array();
        // 將商品加入電子發票商品列表陣列
        foreach ($obj->Send['Items'] as $info)
        {
            array_push($obj->SendExtend['InvoiceItems'],array('Name' => $info['Name'],'Count' =>
                $info['Quantity'],'Word' => '個','Price' => $info['Price'],'TaxType' => ECPay_TaxType::Dutiable));
        }
        $obj->SendExtend['InvoiceRemark'] = '測試發票備註';
        $obj->SendExtend['DelayDay'] = '0';
        $obj->SendExtend['InvType'] = ECPay_InvType::General;
        */

        //產生訂單(auto submit至ECPay)
        $this->CheckOutString =  $this->oECPay->CheckOutString();
        return true;
        //產生訂單(auto submit至ECPay)
//        $obj->CheckOut();
    }
    //
    public function ECReply(){
        //檢查回傳
        $this->oECPay->CheckOutFeedback($_POST);
        /**
        回傳的綠界科技的付款結果訊息如下:
        Array
        (
        [MerchantID] =>
        [MerchantTradeNo] => 我司 shopID
        [StoreID] =>
        [RtnCode] => 1代表交易成功，其餘都是失敗
        [RtnMsg] => 交易訊息
        [TradeNo] => 綠界交易編號
        [TradeAmt] => 交易金額
        [PaymentDate] => 付款時間
        [PaymentType] => ATM_LAND、ATM_TAISHIN....ATM_銀行代號
        [PaymentTypeChargeFee] => 通路費
        [TradeDate] => 訂單成立時間
        [SimulatePaid] => 1代表為模擬付款 0代表為正常交易付款
        [CustomField1] =>
        [CustomField2] =>
        [CustomField3] =>
        [CustomField4] =>
        [CheckMacValue] => 檢查碼
        )
         */
        return true;
    }


}