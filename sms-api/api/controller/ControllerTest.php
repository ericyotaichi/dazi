<?php

class ControllerTest
{
	public function __construct(){
		Middleware::getReqJsonData();//取得JSON參數
	}

    public function test(){
        //寄信通知
        $oSendMail = new SendMail();
        $oSendMail->sendMail("bill80362@gmail.com","測試發信","測試發信");
        //
//        $oTWID_MID = new TWID_MID;
//        $R = $oTWID_MID->login("R123725434","TEST_".rand("11111","99999"));
//        $R = $oTWID_MID->getLoginForm("R123725434","10");
//        var_dump($R);
//        echo $R;
//        $LogDir = "/home/bill80362/sms-api/log/ctl/";
//        $log = new \Monolog\Logger('CTLSendMessage');
//        $log->pushHandler(new \Monolog\Handler\StreamHandler($LogDir.'CTLSendMessage'.date("Ymd").'.log', \Monolog\Logger::WARNING));
//        $log->warning('Foo');

//        ChatLog::logCTL("Test","我是內文",[]);

    }

	public function test2(){
        //Middle Var
//		$ReqData = Middleware::$ReqData;
//
//		$SendData =[];
//		$SendData[] = [
//			"ClientID" => time(),
//			"dstaddr" => $ReqData["Phone"],
//			"dlvtime" => date("YmdHis"),
//			"vldtime" => "",
//			"destname" => "",
//			"response" => SERVER_URL.'/mitake/callback',
//			"smbody" => $ReqData["Content"],
//		];
//
//		//發送訊息
//		$oSendMsg = new SendMsg();
//		$objectID = time();
//		$APIResData = $oSendMsg->SmBulkSend($objectID,$SendData);
//		var_dump($APIResData);
//
//		$Phone = "921-515-408";
//		$Phone = str_replace("+","",$Phone);
//		$Phone = str_replace("-","",$Phone);
//		if(isset($Phone[0]) && $Phone[0]=="9") $Phone = "0".$Phone;
//		var_dump($Phone);


//		$ch = curl_init();
//		curl_setopt($ch, CURLOPT_PORT , 8102);
//		curl_setopt($ch, CURLOPT_URL , "https://stgsmsapi.mitake.com.tw:8102/api/mtk/SmCancel");
//		$result = curl_exec($ch);
//		var_dump($result);
//		curl_close($ch);


//		$data = [];
//		$ch = curl_init();
//		curl_setopt($ch, CURLOPT_PORT, 8102);
//		curl_setopt($ch, CURLOPT_URL, 'https://stgsmsapi.mitake.com.tw:8102/api/mtk/SmBulkSend?username=83304628TEST&password=12345&Encoding=UTF8&objectID=1231231');
//		curl_setopt($ch, CURLOPT_POST, count($data));
//		curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
//		curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
//		$target_response = curl_exec($ch);
//		curl_close($ch);
//		var_dump($target_response);



    }



}