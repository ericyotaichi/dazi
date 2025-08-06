<?php

class ControllerMemberMessage
{
    public $CTL=false;
    public function __construct($CTL = false){
        $this->CTL = $CTL;
        if(!$this->CTL){
            Middleware::getReqJsonData();//取得JSON參數
            Middleware::ValMemberBearerToken();//驗證身分(Member)
        }
    }

    public function send(){
        //Middle Var
        $ReqData = Middleware::$ReqData;
        $oDatetime = new DateTime();
        //
        Validator::checkNotEmpty($ReqData["Data"]["Content"],"簡訊內文");
        Validator::checkArray($ReqData["Data"]["Phone"],"電話");
        Validator::checkDate($ReqData["Data"]["SendTime"],"發送時間");
        //檢查客戶是否被停用
        $MemberInfo = Middleware::getMemberInfo();
        if($MemberInfo["Status"]!="Y") {
            $ResData["Msg"] = "帳號已被停用";
            if(!$this->CTL) ResData::fail($ResData);
            else return $ResData;
        }
        //檢查MID和大力檢核
        if($MemberInfo["MIDCheck"]!="Y" || $MemberInfo["DzCheck"]!="Y") {
            $ResData["Msg"] = "請先通過身份檢核";
            if(!$this->CTL) ResData::fail($ResData);
            else return $ResData;
        }
        //
        $oMessageRule = new MessageRule();
        $MessageRuleList = $oMessageRule->all();
        //判斷內文算幾封
        list($OnlyEnglish,$MessageCount,$MessageLong,$MessageUnit,$ReqData["Data"]["Content"]) = SendMsg::getContentInfo($ReqData["Data"]["Content"]);
        //整理要寫入的資料
        $MessageSendDetailData = [];
        $PointSum = 0;
        $SendSuccess = 0;
        foreach ( $ReqData["Data"]["Phone"] as $Phone){
            $TEMP = [];
            //MessageRule
            $MessageRuleID = 0;
            $UnitPoint=0;//每單位扣幾點
            foreach ($MessageRuleList as $MessageRule){
                //是否符合"能否有英文"
                if ( $MessageRule["OnlyEnglish"]=="N" || ($MessageRule["OnlyEnglish"]=="Y" && $OnlyEnglish)  ) {
                    //判斷字串開頭和字數 拿掉&& strlen($Phone)==$MessageRule["NumberCount"]
                    if( strpos($Phone,$MessageRule["PreCode"])===0 && strlen($Phone)<=15 ){
                        $UnitPoint = $MessageRule["Point"];
                        $MessageRuleID = $MessageRule["MessageRuleID"];
                        break;
                    }
                }
            }

//            $TEMP["Phone"] = $Phone;
            //如果長度超過１５，自動截斷
            $TEMP["Phone"] = substr($Phone,0,15);
            $TEMP["MessageRuleID"] = $MessageRuleID;
            $TEMP["Status"] = $MessageRuleID?"W":"C";
            $TEMP["SendTime"] = $ReqData["Data"]["SendTime"];
            $TEMP["Point"] = $UnitPoint * $MessageUnit;//總扣點
            //
            if($MessageRuleID){
                $PointSum += $UnitPoint * $MessageUnit;
                $SendSuccess++;
            }
            //
            $MessageSendDetailData[] = $TEMP;
        }
        //扣點
        $oMemberPoint = new MemberPoint();
        //檢查點數是否足夠
        $MemberPoint = $oMemberPoint->getSum(Middleware::$MemberID);
        if($MemberPoint<$PointSum){
            //Res
            $ResData["Msg"] = "點數不足，剩餘點數:".$MemberPoint;
            if(!$this->CTL) ResData::fail($ResData);
            else return $ResData;
        }
        //開始新增
        $MemberPointData = [
            "MemberID"=>Middleware::$MemberID,
            "Type"=>"O",
            "Point"=>$PointSum * -1,//負數
            "Remark"=>"發出簡訊，號碼數量共".count($ReqData["Data"]["Phone"])."組，號碼格式不符合有".(count($ReqData["Data"]["Phone"])-$SendSuccess)."組。",
            "CreateTime"=> $oDatetime->format("Y-m-d H:i:s"),
        ];

        $rsMemberPoint = $oMemberPoint->create($MemberPointData);
        if($rsMemberPoint){
            $MemberPointData["MemberPointID"] = $oMemberPoint->getInsertID();
            //發送訊息寫入
            $oMessageSend = new MessageSend();
            $MessageSendData = [
                "MemberID"=>Middleware::$MemberID,
                "Content"=>$ReqData["Data"]["Content"],
                "MemberPointID"=>$MemberPointData["MemberPointID"],
            ];
            //如果是參數簡訊，會有MessageSendGroupID
            if(isset($ReqData["Data"]["MessageSendGroupID"]) && $ReqData["Data"]["MessageSendGroupID"]>0 ){
                $MessageSendData["MessageSendGroupID"] = $ReqData["Data"]["MessageSendGroupID"];
            }
            if( $oMessageSend->create($MessageSendData) ){
                $MessageSendData["MessageSendID"] = $oMessageSend->getInsertID();
                //寫入Detail
                $oMessageSendDetail = new MessageSendDetail();
                foreach ($MessageSendDetailData as $key=>$value){
                    //
                    $MessageSendDetailData[$key]["MessageSendID"] = $MessageSendData["MessageSendID"];
                    //
                    $rsMessageSendDetail = $oMessageSendDetail->create($MessageSendDetailData[$key]);
                    if($rsMessageSendDetail){
                        $MessageSendDetailData[$key]["MessageSendDetailID"] = $oMessageSendDetail->getInsertID();
                    }
                }
            }
            //點數不足通知
            $MemberInfo = Middleware::getMemberInfo();
            if($MemberInfo["PointAlert"] && $MemberInfo["Email"]){
                $MemberPoint = $oMemberPoint->getSum(Middleware::$MemberID);
                if($MemberPoint < $MemberInfo["PointAlert"]){
                    //通知
                    $oSendMail = new SendMail();
                    $oSendMail->sendMail($MemberInfo["Email"],"簡訊點數額度不足通知","您的點數額度剩餘:".$MemberPoint);
                }
            }
            if(!$this->CTL){
                //操作紀錄
                $oRecordOperation = new RecordOperation();
                $oRecordOperation->recordMember(Middleware::$MemberID,"sendMessage",implode(",",$MessageSendData),$oMessageSend->_SQL);
            }

        }

        $MessageSendData["Detail"] = $MessageSendDetailData;
        $MessageSendData["Point"] = $PointSum;
        //Res
        $ResData["Data"] = $MessageSendData;
        $ResData["Point"] = $MemberPointData;
        if(!$this->CTL) ResData::success($ResData);
        else return $ResData;
    }

    public function getMessageReservedList(){
        //Page Setting
//        $Page = $arg["id"];//第幾頁
//        if(!$Page) $Page = 1;
//        $Limit = 100;//每頁機筆
//        $Start = ($Page-1)*$Limit;//DB從第幾筆開始抓
        //
        $oMessageSendDetail = new MessageSendDetail();
        $ReservedMessageList = $oMessageSendDetail->getReservedDataJoinGroup(Middleware::$MemberID);
//        var_dump($ReservedMessageList);
//        $ReservedMessageList = $oMessageSendDetail->getList("Status='S' AND MitakeID<>'' AND MitakeReturnCode='0' AND SendTime>'".date("Y-m-d H:i:s")."' LIMIT ".$Start.",".$Limit);
        $Data = [];
        if($ReservedMessageList){
            foreach ($ReservedMessageList as $value) {
                $Data[$value["MessageSendGroupID"]][$value["MessageSendID"]][] = $value;
            }


//            $MessageSendIDArray = array_column($ReservedMessageList,"MessageSendID");
//            $oMessageSend = new MessageSend();
//            $MessageSendList = $oMessageSend->getListbyID($MessageSendIDArray);
//            $MessageSendKV = [];
//            foreach ($MessageSendList as $value){
//                $MessageSendKV[$value["MessageSendID"]] = $value;
//            }
//            //
//            foreach ($ReservedMessageList as $key=>$value){
//                $ReservedMessageList[$key]["MessageSend"] = $MessageSendKV[$value["MessageSendID"]];
//            }
//            //
//            $MessageSendGroupIDArray = array_column($ReservedMessageList,"MessageSendGroupID");
//            $oMessageSendGroup = new MessageSendGroup();
//            $MessageSendGroupList = $oMessageSendGroup->getListbyID($MessageSendGroupIDArray);
//            $MessageSendGroupKV = ["0"=>[]];
//            if($MessageSendGroupList){
//                foreach ($MessageSendGroupList as $key=>$value){
//                    $MessageSendGroupList[$value["MessageSendGroupID"]] = [];
//                }
//            }
            //


        }



        //Res
        $ResData["Data"] = $Data;
//        $ResData["Data"] = $ReservedMessageList;
        ResData::success($ResData);
    }
    public function cancelMessageReserved(){
        //Middle Var
        $ReqData = Middleware::$ReqData;
        //
        Validator::checkArray($ReqData["MessageSendDetailID"],"請給陣列");
        if(count($ReqData["MessageSendDetailID"])>1000){
            //Res
            $ResData["Msg"] = "取消數量單次最多1000";
            ResData::fail($ResData);
        }
        //
        $oMessageSendDetail = new MessageSendDetail();
        $cancelReservedMessageList = $oMessageSendDetail->getListbyID($ReqData["MessageSendDetailID"],"MessageSendDetailID","Status='S' AND MitakeID<>'' AND MitakeReturnCode='0' AND SendTime > '".date("Y-m-d H:i:s",strtotime("+10 minute"))."' ");
        if($cancelReservedMessageList){
            $MitakeIDArray = array_column($cancelReservedMessageList,"MitakeID");
            $MitakeIDString = implode(",",$MitakeIDArray);
            //出去前記錄
            $oLogError = new LogError();
            $oLogError->create(array("Content"=> print_r($MitakeIDString,true)));
            //
            $oSendMsg = new SendMsg();
            $MitakeResData = $oSendMsg->SmCancel($MitakeIDString);
            //出去後記錄
            $oLogError = new LogError();
            $oLogError->create(array("Content"=> print_r($MitakeResData,true)));
            //
            $MitakeResData = $oSendMsg->decodeDataSmCancel($MitakeResData);
            $cancelSuccessfulMitakeIDArray = [];
            $cancelFailedData = [];
            foreach ($MitakeResData as $value){
                //狀態9是取消預約成功
                if($value["statuscode"]==9){
                    $cancelSuccessfulMitakeIDArray[] = $value["MsgID"];
                }else{
//                    $cancelFailedData[] = $MitakeResData;
                    $cancelFailedData[] = $value;
                }
            }
            //
            $cancelSuccessfulReservedMessageList =[];
            if(count($cancelSuccessfulMitakeIDArray)>0){
                $cancelSuccessfulReservedMessageList = $oMessageSendDetail->getListbyID($cancelSuccessfulMitakeIDArray,"MitakeID","Status='S' AND MitakeID<>'' AND MitakeReturnCode='0' ");
                //修改MessageDeatail和退款MemberPoint
                $SQLArray =[];
                if($cancelSuccessfulReservedMessageList){
                    $oMemberPoint = new MemberPoint();
                    foreach ($cancelSuccessfulReservedMessageList as $MessageDetailData){
                        //回補點數
                        $MemberPointData=[
                            "MemberID"=>Middleware::$MemberID,
                            "Type"=>"I",
                            "Point"=> $MessageDetailData["Point"],
                            "Remark"=>"預約簡訊取消[".$MessageDetailData["Phone"]."]，退回點數",
                            "CreateTime"=>date("Y-m-d H:i:s"),
                        ];
                        $oMemberPoint->create($MemberPointData);
                        $RefundMessagePointID = $oMemberPoint->getInsertID();
                        //訊息傳送失敗
                        $oMessageSendDetailData = [
                            "Status"=>"C",
                            "RefundMessagePointID"=>$RefundMessagePointID,
                        ];
                        $SQLArray[] = $oMessageSendDetail->update($oMessageSendDetailData,"MessageSendDetailID='".$MessageDetailData["MessageSendDetailID"]."'");
                    }
                }
                //操作紀錄
                $oRecordOperation = new RecordOperation();
                $oRecordOperation->recordMember(Middleware::$MemberID,"cancelMessageReserved",implode(",",array_column((array)$cancelSuccessfulReservedMessageList,"MessageSendDetailID")),implode(",",$SQLArray));
            }
            //Res
            $ResData["Data"] = $cancelSuccessfulReservedMessageList;
            $ResData["Fail"] = $cancelFailedData;
            ResData::success($ResData);

        }
        //Res
        $ResData["Msg"] = "找不到可以刪除的訊息";
        ResData::fail($ResData);
    }
    public function test(){
        //三竹接口查看
//        $oSendMsg = new SendMsg();
//        $ResData = $oSendMsg->SmQuery("0290913941");
//        $ResData = $oSendMsg->decodeDataSmQuery($ResData);
//        var_dump($ResData);
    }

    //參數發送簡訊
    public function sendAttr(){
        //
        Validator::checkNotEmpty($_POST["Content"],"簡訊內文");
//        Validator::checkNotEmpty($_POST["Phone"],"電話");
        Validator::checkDate($_POST["SendTime"],"發送時間");
        //Phone文字轉陣列
//        $_POST["Phone"] = explode(",",$_POST["Phone"]);
        //
	    //檢查會員開關
	    $MemberInfo = Middleware::getMemberInfo();
	    if($MemberInfo["MessageAttrStatus"] != "Y"){
		    $ResData["Msg"] = "此功能狀態:".$MemberInfo["MessageAttrStatus"];
		    ResData::fail($ResData);
	    }
	    //
        $FileAttrData = [];
        $row = 0;
        if (($handle = fopen($_FILES["csv"]["tmp_name"], "r")) !== FALSE) {
            while (($data = fgetcsv($handle, 1000, ",")) !== FALSE) {
                $row++;//第幾行
                $num = count($data);
                //各行資料整理
                if($row==1) continue;//(第一行標題不處理)
                $Phone = "";
                $Temp = [];
                for ($c=0; $c < $num; $c++) {//第1行($c=0)是標題，不放入參數
                    if($c==0) $Phone = mb_convert_encoding($data[$c],"utf-8","big5");
                    else $Temp[($c-1)] = mb_convert_encoding($data[$c],"utf-8","big5");
                }
                //判定開頭是+886的都把+886取代成886
	            //然後開頭是9且號碼為9碼 就補0在開頭
	            //然後號碼包含- 就把-都移除掉
	            $Phone = str_replace("+","",$Phone);
	            $Phone = str_replace("-","",$Phone);
	            if(isset($Phone[0]) && $Phone[0]=="9") $Phone = "0".$Phone;
	            //
                $FileAttrData[$Phone] = $Temp;

            }
            fclose($handle);
        }
        if(count($FileAttrData)<=0){
            //Res
            $ResData["Msg"] = "CSV檔案沒有符合的內文";
            ResData::fail($ResData);
        }
        //
        $oMessageSendGroup = new MessageSendGroup();
        $oMessageSendGroup->create(["MemberID"=>Middleware::$MemberID]);
        $MessageSendGroupID = $oMessageSendGroup->getInsertID();
        //
        $ResDataArray = [];
        foreach ($FileAttrData as $Phone => $Field){
            //取代字串[field0]~[field9]
            $Content = $_POST["Content"];
            for($i=0;$i<=9;$i++)
                if(isset($FileAttrData[$Phone][$i])) $Content = str_replace("[field".$i."]",$FileAttrData[$Phone][$i],$Content) ;
            //
            $oControllerMemberMessageCTL = new ControllerMemberMessage(true);
            Middleware::$ReqData = [
                "Data" => [
                    "Content" =>$Content,
                    "SendTime" =>$_POST["SendTime"],
                    "Phone" => [$Phone],
                    "MessageSendGroupID" => $MessageSendGroupID,
                ]
            ];
            $ResDataArray[] = $oControllerMemberMessageCTL->send();
        }
        $ResData = $ResDataArray;
        ResData::success($ResData);
    }

    public function getContentInfo(){
        //Middle Var
        $ReqData = Middleware::$ReqData;
        //
        Validator::checkNotEmpty($ReqData["Data"]["Content"],"簡訊內文");
        //
        list($OnlyEnglish,$MessageCount,$MessageLong,$MessageUnit,$Content) = SendMsg::getContentInfo($ReqData["Data"]["Content"]);
        //
        $ResData = [
            "OnlyEnglish"=>$OnlyEnglish,
            "MessageCount"=>$MessageCount,
            "MessageLong"=>$MessageLong,
            "MessageUnit"=>$MessageUnit,
            "Content"=>$Content,
        ];
        ResData::success($ResData);

    }


}