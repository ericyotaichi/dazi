<?php

class NewEBPay
{
    //測試
//    public $Url = "https://ccore.newebpay.com/MPG/mpg_gateway";
//    public $MerchantID = "MS122495398";
//    public $HashKey = "2peOvSQKt42ijaPL4OIKgmQSab7s6RkL";
//    public $HashIV = "CHeFc4m10lffgEjP";
    //正式
	public $Url = "https://core.newebpay.com/MPG/mpg_gateway";
	public $MerchantID = "MS3518935654";
	public $HashKey = "RedePiRioIAHVOw4KlXLY16XVnNGf6Nk";
	public $HashIV = "PWIkAJeZLuUsPRyC";

    //Config
    public $RespondType = "JSON";
    public $Version = 1.5;
    public $LoginType = 0; //0 = 不須登入藍新金流會員 1 = 須要登入藍新金流會員

    //建立Form
    public function buildForm($MerchantOrderNo, $Amt, $ItemDesc, $Email, $PayType)
    {
        $encodeTradeInfo = $this->encodeTradeInfo($MerchantOrderNo, $Amt, $ItemDesc, $Email, $PayType);
        $encodeTradeSha = $this->encodeTradeSha($encodeTradeInfo);
        $FormTxt = '
		<form name="newebpay" id="newebpay-form" method="post" action="https://core.newebpay.com/MPG/mpg_gateway" style="display:none;">
            <input type="text" name="MerchantID" value="' . $this->MerchantID . '" type="hidden"/>
            <input type="text" name="TradeInfo" value="' . $encodeTradeInfo . '" type="hidden"/>
            <input type="text" name="TradeSha" value="' . $encodeTradeSha . '" type="hidden"/>
            <input type="text" name="Version" value="' . $this->Version . '" type="hidden"/>
        </form>
        <script>document.getElementById("newebpay-form").submit();</script>
        ';
        return $FormTxt;
    }

    //編碼
    public function encodeTradeSha($encodeTradeInfo)
    {
        $Text = "HashKey=" . $this->HashKey . "&" . $encodeTradeInfo . "&HashIV=" . $this->HashIV;
        $encodeText = strtoupper(hash("sha256", $Text));
        return $encodeText;
    }
    public function encodeTradeInfo($MerchantOrderNo, $Amt, $ItemDesc, $Email, $PayType = "VACC")
    {
        $TradeInfoArray = [
            "MerchantID" => $this->MerchantID,
            "RespondType" => $this->RespondType,
            "TimeStamp" => time(),
            "Version" => $this->Version,
            "MerchantOrderNo" => $MerchantOrderNo,
            "Amt" => $Amt,
            "ItemDesc" => $ItemDesc,
            "Email" => $Email, //付款人電子信箱
            "LoginType" => $this->LoginType,
            "NotifyURL" => SERVER_URL . '/ebpay/callback',
        ];
        if ($PayType == "VACC") {
            $TradeInfoArray["VACC"] = 1;
        } elseif ($PayType == "CVS") {
            $TradeInfoArray["CVS"] = 1;
        } elseif ($PayType == "CREDIT") {
            $TradeInfoArray["CREDIT"] = 1;
        }
        return $this->create_mpg_aes_encrypt($TradeInfoArray, $this->HashKey, $this->HashIV);
    }
    //解碼
    public function decodeTradeInfo($text)
    {
        return $this->create_aes_decrypt($text, $this->HashKey, $this->HashIV);
    }

    public function create_mpg_aes_encrypt($parameter = "", $key = "", $iv = "")
    {
        $return_str = "";
        if (!empty($parameter)) {
            $return_str = http_build_query($parameter);
        }
        return trim(bin2hex(openssl_encrypt($this->addpadding($return_str), "aes-256-cbc", $key, OPENSSL_RAW_DATA | OPENSSL_ZERO_PADDING, $iv)));
    }
    public function addpadding($string, $blocksize = 32)
    {
        $len = strlen($string);
        $pad = $blocksize - ($len % $blocksize);
        $string .= str_repeat(chr($pad), $pad);
        return $string;
    }
    public function create_aes_decrypt($parameter = "", $key = "", $iv = "")
    {
        return $this->strippadding(openssl_decrypt(hex2bin($parameter), 'AES-256-CBC', $key, OPENSSL_RAW_DATA | OPENSSL_ZERO_PADDING, $iv));
    }
    public function strippadding($string)
    {
        $slast = ord(substr($string, -1));
        $slastc = chr($slast);
        $pcheck = substr($string, -$slast);
        if (preg_match("/$slastc{" . $slast . "}/", $string)) {
            $string = substr($string, 0, strlen($string) - $slast);
            return $string;
        } else {
            return false;
        }
    }

}