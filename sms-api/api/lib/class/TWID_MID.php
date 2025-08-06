<?php

use Respect\Validation\Exceptions\ValidationException;

class TWID_MID
{
    public $ApiVersion = "1.0";//固定值"1.0"
    //正式
    public $BusinessNo = "83304628";//請依據本公司提供之資料進行設定
    public $HashKey = "WKPURW57FYZ3136Q";//請依據本公司提供之資料進行設定
    public $HashKeyNo = "34";//請依據本公司提供之資料進行設定
    //測試
//    public $BusinessNo = "83304628";//請依據本公司提供之資料進行設定
//    public $HashKey = "2QHXZ877QTW8B6QZ";//請依據本公司提供之資料進行設定
//    public $HashKeyNo = "38";//請依據本公司提供之資料進行設定

    public $VerifyNo = "";//交易代碼，需唯一，請應用平台自編

    public $loginToken = "";

    public $ReturnURL = SERVER_URL."/mid/callback";//完成指定服務作業後會將網頁拋轉 回到此網址
    public $ReturnParams = "";//此參數將於交易結束回傳應用平台 時一併帶入，提供應用平台自行運 用，建議先作 URL Encoding。 例如:應用平台自訂流水編號。

    public $MasterSite = "https://midonline.twca.com.tw";//正式
//    public $MasterSite = "https://midonlinetest.twca.com.tw";//測試

    //
    protected $ch;
    public function __construct()
    {
        $this->ch = curl_init();
        //
        $this->VerifyNo = PubFunction::random_string(40);
    }
    //登入並取得前端串接表單
    public function getLoginForm($MemberNo,$MemberID){
        $ResponseData = $this->login($MemberNo,$MemberID);
        $this->loginToken = $ResponseData["Token"];
        $FormHTML = $this->getFormHTML($ResponseData["Token"],true);
        return [
            $ResponseData["Token"],
            $FormHTML,
        ];
    }

    //身分證字號 => Token
    public function login($MemberNo,$MemberID){
        //順序不可變
        //CAType 8 MID 行動身分識別: 門號+身分證號+(option 生日) 比對
        //CAType 9 MID 裝置確認: 門號 比對
        $InputData = [
            "MemberNo"=>$MemberNo,//顧客身分證號或統一編號
            "Action"=>"SIGN",
            "Plaintext"=>$MemberNo,//顧客身分證號或統一編號
            "CAType"=>"8",
            "AssignCertPassword"=>"",
            'MIDInputParams'=>[
                "Platform"=>"2",
                "MIDwInputParams"=>[
                    "Operator" => "",//也可帶空值，由 TWID 頁面選擇
                    "Msisdn" => "",//可空 門號 格式為 0912345678
                    "Birthday" => "",//可空 格式為 使用者生日 yyyyMMdd
                    "HideMidBirthday" => "Y",//可空  Y代表隱藏生日欄位 其他值代表不隱藏
                ],
            ],
        ];
        $InputParamsJSON = json_encode($InputData);
        //設定回傳附帶參數
        $this->ReturnParams = urlencode($MemberID);
        //
        //製作驗證碼 BusinessNo + APIVersion + HashKeyNo + VerifyNo + ReturnParams + InputParam + HashKey
        $CheckString = $this->BusinessNo;
        $CheckString .= $this->ApiVersion;
        $CheckString .= $this->HashKeyNo;
        $CheckString .= $this->VerifyNo;
        $CheckString .= $this->ReturnParams;
        $CheckString .= $InputParamsJSON;
        $CheckString .= $this->HashKey;
        $IdentifyNo = $this->getIdentifyNo($CheckString);
        //
        $PostData = [
            "BusinessNo" => $this->BusinessNo,
            "ApiVersion" => $this->ApiVersion,
            "HashKeyNo" => $this->HashKeyNo,
            "VerifyNo" => $this->VerifyNo,
            "ReturnURL" => $this->ReturnURL,
            "ReturnParams" => $this->ReturnParams,
            "IdentifyNo" => $IdentifyNo,
            "InputParams" => $InputParamsJSON,
        ];
        //前往
        $URL = $this->MasterSite."/IDPortal/Login";
        $ResponseData = $this->goCURL($URL,"POST",$PostData);
        /**
         * 成功
         * array(9) {
        ["BusinessNo"]=>
        string(8) "83304628"
        ["ApiVersion"]=>
        string(3) "1.0"
        ["HashKeyNo"]=>
        string(2) "38"
        ["VerifyNo"]=>
        string(7) "AA45678"
        ["ResultCode"]=>
        string(1) "S"
        ["ReturnCode"]=>
        string(1) "0"
        ["ReturnCodeDesc"]=>
        string(6) "成功"
        ["IdentifyNo"]=>
        string(64) "ba4fda8f731ad3f8d581b4baf40ba2d48856046ffceaedd58e36058cbe93c303"
        ["OutputParams"]=>
        string(154)
        "{"MemberNo":"R123725434","Token":"c042038095b7466cb1b4f17944fddd3f7a5bc4f0","TimeStamp":"2022-12-10T06:51:47.6350000Z","MIDOutputParams":{"Platform":"2"}}"
        }
        */
        //回傳有誤
        if($ResponseData["ReturnCode"]!="0"){
            return [
                "Code" => "500",
                "Message" => $ResponseData["ResultCode"]."_".$ResponseData["ReturnCodeDesc"],
                "ResponseData" => $ResponseData,
                "Token" => "",
            ];
        }
        //檢查驗證碼 BusinessNo + APIVersion + HashKeyNo + VerifyNo + ResultCode + ReturnCode + OutputParams + HashKey
        $CheckString = $ResponseData["BusinessNo"];
        $CheckString .= $ResponseData["ApiVersion"];
        $CheckString .= $ResponseData["HashKeyNo"];
        $CheckString .= $ResponseData["VerifyNo"];
        $CheckString .= $ResponseData["ResultCode"]??"";
        $CheckString .= $ResponseData["ReturnCode"]??"";
        $CheckString .= $ResponseData["OutputParams"]??"";
        $CheckString .= $this->HashKey;
        $IdentifyNo = $this->getIdentifyNo($CheckString);
        if($IdentifyNo!=$ResponseData["IdentifyNo"]){
            return [
                "Code" => "500",
                "Message" => "IdentifyNo驗證碼錯誤",
                "ResponseData" => $ResponseData,
                "Token" => "",
            ];
        }
        //驗證過關
//        var_dump($ResponseData);

        $OutputParams = json_decode($ResponseData["OutputParams"],true);
        //
        return [
            "Code" => "200",
            "Message" => $ResponseData["ResultCode"]."_".$ResponseData["ReturnCodeDesc"],
            "ResponseData" => $ResponseData,
            "Token" => $OutputParams["Token"],//須為唯一值(有效期為 60 分鐘)
        ];
    }
    //2. Token => Form表單 給前端
    public function getFormHTML($loginToken,$autoSubmitJS=false){
        //製作驗證碼 BusinessNo + ApiVersion + HashKeyNo + VerifyNo + Token + HashKey
        $CheckString = $this->BusinessNo;
        $CheckString .= $this->ApiVersion;
        $CheckString .= $this->HashKeyNo;
        $CheckString .= $this->VerifyNo;
        $CheckString .= $loginToken;
        $CheckString .= $this->HashKey;
        $IdentifyNo = $this->getIdentifyNo($CheckString);
        //
        $PostData = [
            "BusinessNo" => $this->BusinessNo,
            "ApiVersion" => $this->ApiVersion,
            "HashKeyNo" => $this->HashKeyNo,
            "VerifyNo" => $this->VerifyNo,
            "Token" => $loginToken,
            "IdentifyNo" => $IdentifyNo,
        ];
        //前往
        $URL = $this->MasterSite."/IDPortal/DO";
        return $this->makeFormHTML($URL,$PostData,$autoSubmitJS);
    }

    public function returnDo($ResponseData){
        if($ResponseData["ReturnCode"]!="0"){
            return [
                "Code" => "500",
                "Message" => $ResponseData["ResultCode"]."_".$ResponseData["ReturnCodeDesc"],
                "ResponseData" => $ResponseData,
            ];
        }
        //檢查驗證碼 BusinessNo + ApiVersion + HashKeyNo + VerifyNo + ReturnParams + Token + CAType + MemberNoMapping + ResultCode + ReturnCode + HashKey
        $CheckString = $ResponseData["BusinessNo"];
        $CheckString .= $ResponseData["ApiVersion"];
        $CheckString .= $ResponseData["HashKeyNo"];
        $CheckString .= $ResponseData["VerifyNo"];
        $CheckString .= $ResponseData["ReturnParams"]??"";
        $CheckString .= $ResponseData["Token"]??"";
        $CheckString .= $ResponseData["CAType"]??"";
        $CheckString .= $ResponseData["MemberNoMapping"]??"";
        $CheckString .= $ResponseData["ResultCode"]??"";
        $CheckString .= $ResponseData["ReturnCode"]??"";
        $CheckString .= $this->HashKey;
        $IdentifyNo = $this->getIdentifyNo($CheckString);
        if($IdentifyNo!=$ResponseData["IdentifyNo"]){
            return [
                "Code" => "500",
                "Message" => "IdentifyNo驗證碼錯誤",
                "ResponseData" => $ResponseData,
                "Token" => "",
            ];
        }
        //認證失敗 or 取消認證 or 逾時
        if($ResponseData["ResultCode"]!="S"){
            return [
                "Code" => "500",
                "Message" => "認證失敗_".$ResponseData["ResultCode"]."_".$ResponseData["ReturnCodeDesc"],
                "ResponseData" => $ResponseData,
            ];
        }
        //顧客身分證號是否一致
        if($ResponseData["MemberNoMapping"]!="1"){
            return [
                "Code" => "500",
                "Message" => "身分證號不一致_".$ResponseData["ResultCode"]."_".$ResponseData["ReturnCodeDesc"],
                "ResponseData" => $ResponseData,
            ];
        }
        //驗證過關
        return [
            "Code" => "200",
            "Message" => $ResponseData["ResultCode"]."_".$ResponseData["ReturnCodeDesc"],
            "ResponseData" => $ResponseData,
            "ReturnParams" => $ResponseData["ReturnParams"],
            "Token" => $ResponseData["Token"],
        ];
    }

    public function getIdentifyNo($CheckString){
        //UTF16-LE 編碼
        $CheckString = iconv('UTF-8','UTF-16LE',$CheckString);
        //SHA256 產生 Hex 小寫字串
        return hash('sha256',$CheckString);
    }

    //通用Curl
    public function goCURL($URL,$Method,$PostData = []){
        //
        $Header = [
            'Content-type: application/x-www-form-urlencoded; charset=utf-8',
        ];
        curl_setopt( $this->ch , CURLOPT_URL , $URL);
        curl_setopt( $this->ch , CURLOPT_HTTPHEADER, $Header);
        curl_setopt( $this->ch , CURLOPT_RETURNTRANSFER, true);
//        curl_setopt( $this->ch , CURLOPT_HEADER, true);
        if($Method=="POST"){
            curl_setopt( $this->ch , CURLOPT_POST, true);
            curl_setopt( $this->ch , CURLOPT_POSTFIELDS, http_build_query($PostData) );
        }else{
            curl_setopt( $this->ch , CURLOPT_POST, false);
        }
        $rs = curl_exec( $this->ch );
        $rs = json_decode($rs,true);
        return $rs;
    }
    //
    public function makeFormHTML($URL,$PostArray,$autoSubmitJS=false){
        $InputHiddenHTML = "";
        foreach ($PostArray as $key => $value){
            $InputHiddenHTML.= "<input type='hidden' name='".$key."' value='".$value."' />";
        }
        $HTML = "<form id='MID_Form' method='post' action='".$URL."'>".$InputHiddenHTML."</form>";
        if($autoSubmitJS){
            $HTML = "<html><body>".$HTML."<script>document.getElementById('MID_Form').submit();</script></body></html>";
        }
        return $HTML;
    }

}