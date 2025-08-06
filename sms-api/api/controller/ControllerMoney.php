<?php
/**
 * Created by PhpStorm.
 * User: user
 * Date: 2020/4/20
 * Time: 下午 04:55
 */

class ControllerMoney
{
	public function aaa(){
		//
		$MerchantOrderNo = "TestAA_".time();
		$Amt = "800";
		$ItemDesc = "商品資訊";
		$Email = "bill80362@gmail.com";
		$oNewEBPay = new NewEBPay();
		$encodeTradeInfo = $oNewEBPay->encodeTradeInfo($MerchantOrderNo,$Amt,$ItemDesc,$Email);
		$encodeTradeSha = $oNewEBPay->encodeTradeSha($encodeTradeInfo);
		$FormTxt = '
		<form name="newebpay" id="newebpay-form" method="post" action="https://ccore.newebpay.com/MPG/mpg_gateway" style="display:none;">
            <input type="text" name="MerchantID" value="'.$oNewEBPay->MerchantID.'" type="hidden"/>
            <input type="text" name="TradeInfo" value="'.$encodeTradeInfo.'" type="hidden"/>
            <input type="text" name="TradeSha" value="'.$encodeTradeSha.'" type="hidden"/>
            <input type="text" name="Version" value="1.6" type="hidden"/>
        </form>
        <script>document.getElementById("newebpay-form").submit();</script>
        ';
		echo $FormTxt;

		//解碼
//		$oNewEBPay = new NewEBPay();
//		$t= "a1c429e78bfec65f61c7e3d85e7ec2bbc2fac7c78622e3a6350b9ecc131f3a72ddad8329f6fb731a6e6ec4253eeae2321d9150e9648528bc5c3003f6edd04161cdf9ac745fde7a5440b711c004211dd92f530e4b5946d499437af7388276098adb85563d8846fa3a6f546499f6ccb170fc96eac2734a3376db06780dce83e7809f260fb70c248e9443368f44f1bf904f67e626298e1cbd0435cbaf8d1cdddd737cdcbd5af2152432baaca8fa9a1b6bf070fae5103af0de52f99072492e4754990c6f2fdfdbe5709a295d7de2f6f5c60157012d82625810aaff79920c63447d14d7426531fe0d2b271f363044f1800e3c01c4dbbbd5a6154809faac57169e30a9e709867ac518a8b9de1aed1cb42ebdcc4b677375ab327a47605925b8fb6384f34b57b596e680c94ab29b0f7cb2fae13683521b6e608528b262be0e9cb4b984d21e06a1e4ec635f09cefcb889c20d78b1bc750e06381fbd882dda9d8bf4e0e9566c89b92e0a69a59ddb9bac652e17299d0465ebe62fa5b53883312ca06351225b";
//		$TradeInfoJSON = $oNewEBPay->decodeTradeInfo($t);
//		$TradeInfoArray = json_decode($TradeInfoJSON,true);

//		array(3) {
//			["Status"]=>string(7) "SUCCESS"
//			["Message"]=>string(30) "模擬付款資料更新成功"
//			["Result"]=>array(11) {
//				["MerchantID"]=>string(11) "MS122495398"
//				["Amt"]=>int(800)
//              ["TradeNo"]=>string(17) "21082819013376814"
//				["MerchantOrderNo"]=>string(17) "TestAA_1630148483"
//				["RespondType"]=>string(4) "JSON"
//				["IP"]=>string(14) "223.141.195.21"
//				["EscrowBank"]=>string(4) "HNCB"
//				["PaymentType"]=>string(4) "VACC"
//				["PayTime"]=>string(19) "2021-08-28 19:03:06"
//				["PayBankCode"]=>string(3) "812"
//				["PayerAccount5Code"]=>string(5) "12345"
//           }
//      }

	}
}