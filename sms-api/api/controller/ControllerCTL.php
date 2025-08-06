<?php
/**
 * Created by PhpStorm.
 * User: user
 * Date: 2020/4/20
 * Time: 下午 04:55
 */

class ControllerCTL
{
    public function sendMessage(){
        //等待被發送的訊息
        $oMessageSendDetail = new MessageSendDetail();
        $MessageWait = $oMessageSendDetail->getWaitToSend();

        //處理等待發送
        if($MessageWait){
            //
            $MessageSendIDArray = array_column($MessageWait,"MessageSendID");
            $oMessageSend = new MessageSend();
            $MessageSendList = $oMessageSend->getListbyID($MessageSendIDArray);
            $MessageSendKV = [];
            foreach ($MessageSendList as $value){
                $MessageSendKV[$value["MessageSendID"]] = $value;
            }
            //
            $MessageWaitKV = [];
            foreach ($MessageWait as $value){
                $MessageWaitKV[$value["MessageSendDetailID"]] = $value;
            }
            //發送訊息整理
            $SendData =[];
            foreach ($MessageWait as $key=>$Message){
                $SendData[] = [
                    "ClientID" => $Message["MessageSendDetailID"],
                    "dstaddr" => $Message["Phone"],
                    "dlvtime" => date("YmdHis",strtotime($Message["SendTime"])),
                    "vldtime" => "",
                    "destname" => "",
                    "response" => SERVER_URL.'/mitake/callback',
                    "smbody" => $Message["Content"],
                ];
            }
            //發送訊息
            $oSendMsg = new SendMsg();
            $objectID = time();
            $APIResData = $oSendMsg->SmBulkSend($objectID,$SendData);
            //發送後的回覆訊息
            list($ReturnData,$AccountPoint) = $oSendMsg->decodeResData($APIResData);
            if($ReturnData){
                foreach ($ReturnData as $Data){
                    if(in_array($Data["statuscode"],["0","1","2","4"])){
                        //訊息傳送成功
                        $oMessageSendDetailData = [
                            "Status"=>"S",
                            "MitakeID"=>$Data["msgid"],
                        ];
                        //三竹回傳備註
                        if( isset($Data["statuscode"] ))
                            $oMessageSendDetailData["MitakeReturnCode"] = $Data["statuscode"];
                        if( isset($Data["statusTxt"] ))
                            $oMessageSendDetailData["MitakeRemark"] = $Data["statusTxt"];
                        $oMessageSendDetail->update($oMessageSendDetailData,"MessageSendDetailID='".$Data["id"]."'");
                        //紀錄
                        $oCtlRecord = new CtlRecord();
                        $CtlRecordData = [
                            "Path" => "ControllerCTL::sendMessage",
//                            "Content" => "",
                            "Content" => print_r($Data, true).print_r($SendData,true),
                        ];
//                        $oCtlRecord->create($CtlRecordData);
//                    }elseif(in_array($Data["statuscode"],["4","5","6","7","8","9"])){
//                        //回補點數
//                        $oMemberPoint = new MemberPoint();
//                        $MemberPointData=[
//                            "MemberID"=>Middleware::$MemberID,
//                            "Type"=>"I",
//                            "Point"=> $MessageWaitKV[$Data["id"]]["Point"],
//                            "Remark"=>"訊息發送失敗[".$MessageWaitKV[$Data["id"]]["Phone"]."]，退回點數",
//                            "CreateTime"=>date("Y-m-d H:i:s"),
//                        ];
//                        $oMemberPoint->create($MemberPointData);
//                        $RefundMessagePointID = $oMemberPoint->getInsertID();
//                        //訊息傳送失敗
//                        $oMessageSendDetailData = [
//                            "Status"=>"F",
//                            "MitakeID"=>$Data["msgid"],
//                            "RefundMessagePointID"=>$RefundMessagePointID,
//                        ];
//                        $oMessageSendDetail->update($oMessageSendDetailData,"MessageSendDetailID='".$Data["id"]."'");
                    }else{
                        //回補點數
                        $oMemberPoint = new MemberPoint();
                        $MemberPointData=[
                            "MemberID"=>$MessageSendKV[$MessageWaitKV[$Data["id"]]["MessageSendID"]]["MemberID"],
                            "Type"=>"I",
                            "Point"=> $MessageWaitKV[$Data["id"]]["Point"],
                            "Remark"=>"訊息發送失敗[".$MessageWaitKV[$Data["id"]]["Phone"]."]，退回點數",
                            "CreateTime"=>date("Y-m-d H:i:s"),
                        ];
                        $oMemberPoint->create($MemberPointData);
                        $RefundMessagePointID = $oMemberPoint->getInsertID();
                        //訊息傳送失敗
                        $oMessageSendDetailData = [
                            "Status"=>"F",
                            "MitakeID"=>isset($Data["msgid"])?$Data["msgid"]:"",
                            "RefundMessagePointID"=>$RefundMessagePointID,
                        ];
                        //三竹回傳備註
                        if( isset($Data["statuscode"] ))
                            $oMessageSendDetailData["MitakeReturnCode"] .= $Data["statuscode"]."_";
                        if( isset($Data["statusTxt"] ))
                            $oMessageSendDetailData["MitakeRemark"] .= $Data["statusTxt"];
                        $oMessageSendDetail->update($oMessageSendDetailData,"MessageSendDetailID='".$Data["id"]."'");
                        //不知道的狀態，紀錄ID、紀錄回覆狀態
//                        $oMessageSendDetailData = [
//                            "MitakeID"=>$Data["msgid"],
//                        ];
//                        $oMessageSendDetail->update($oMessageSendDetailData,"MessageSendDetailID='".$Data["id"]."'");
//                        $oCtlRecord = new CtlRecord();
//                        $CtlRecordData = [
//                            "Path"=>"ControllerCTL",
//                            "Content"=>print_r($Data,true),
//                        ];
//                        $oCtlRecord->create($CtlRecordData);
                    }
                }
            }
        }

    }

    public function schedule(){
        $oMessageSchedule = new MessageSchedule();
        $MessageScheduleList = $oMessageSchedule->getList(" EndDate >= '".date("Y-m-d")."' ");
        //判斷今日是否有要寄出的簡訊
        $MessageScheduleTodaySend = [];
        if($MessageScheduleList){
        	//抓出可以要發送的會員資料
	        $MemberIDArray = array_column($MessageScheduleList,"MemberID");
	        $oMember = new Member();
	        $MemberList = $oMember->getListbyID($MemberIDArray,"MemberID","Status='Y'  ");
	        $MemberKV = [];
	        foreach ($MemberList as $key=>$value){
		        $MemberKV[$value["MemberID"]] = $value;
	        }

	        //
            foreach ($MessageScheduleList as $MessageSchedule){
            	//檢查此會員是否能夠寄送
	            if( !isset($MemberKV[$MessageSchedule["MemberID"]]["MemberID"]) ){
	            	continue;//跳過不寄送
	            }
	            //
                if($MessageSchedule["Type"]=="W"){//週
                    $TodayWeekNumber = date("w");//0~6
                    if($TodayWeekNumber==0) $TodayWeekNumber = 7;//0改7
                    foreach (explode(",",$MessageSchedule["Attr"]) as $Attr){
                        if($TodayWeekNumber==$Attr){
                            $MessageScheduleTodaySend[] = $MessageSchedule;
                            break;
                        }
                    }
                }elseif($MessageSchedule["Type"]=="M"){//月
                    foreach (explode(",",$MessageSchedule["Attr"]) as $Attr){
                        if(date("Y-m-d")==date("Y-m-d",strtotime(date("Y-m-").$Attr)) ){
                            $MessageScheduleTodaySend[] = $MessageSchedule;
                            break;
                        }
                    }
                }elseif($MessageSchedule["Type"]=="Y"){//年
                    foreach (explode(",",$MessageSchedule["Attr"]) as $Attr){
                        if(date("Y-m-d")==date("Y-m-d",strtotime(date("Y-").$Attr)) ){
                            $MessageScheduleTodaySend[] = $MessageSchedule;
                            break;
                        }
                    }
                }
            }
        }
//        var_dump($MessageScheduleTodaySend[0]);
//        exit();
        //將要寄出的簡訊 透過 ControllerMemberMessage 放入發送排程
        $oControllerMemberMessage = new ControllerMemberMessage(true);
        $oMessageScheduleDetail = new MessageScheduleDetail();
        $ResDataArray = [];
        foreach ($MessageScheduleTodaySend as $MessageSchedule){
            if($MessageSchedule["MessageType"]=="N"){
                //一般簡訊
                Middleware::$ReqData = [
                    "Data" => [
                        "Content" =>$MessageSchedule["Content"],
                        "SendTime" =>date("Y-m-d ").$MessageSchedule["Time"],
                        "Phone" => explode(",",$MessageSchedule["Phone"]),
                    ]
                ];
                Middleware::$MemberID = $MessageSchedule["MemberID"];
                $ResData = $oControllerMemberMessage->send();
            }else{
                //參數簡訊
                //MessageSendGroup
                $oMessageSendGroup = new MessageSendGroup();
                $oMessageSendGroup->create(["MemberID"=>$MessageSchedule["MemberID"]]);
                $MessageSendGroupID = $oMessageSendGroup->getInsertID();
                //
                $MessageScheduleDetailList = $oMessageScheduleDetail->getList("MessageScheduleID='".$MessageSchedule["MessageScheduleID"]."'");
                foreach ($MessageScheduleDetailList as $key=>$MessageScheduleDetail){
                    Middleware::$ReqData = [
                        "Data" => [
                            "MessageSendGroupID" => $MessageSendGroupID,
                            "SendTime" =>date("Y-m-d ").$MessageSchedule["Time"],
                            "Content" =>$MessageScheduleDetail["Content"],
                            "Phone" => explode(",",$MessageScheduleDetail["Phone"]),
                        ]
                    ];
                    Middleware::$MemberID = $MessageSchedule["MemberID"];
                    $ResData = $oControllerMemberMessage->send();
                }


            }
            //
            $ResDataArray[] = $ResData;
        }
        $RecordData = [
            "MessageScheduleList"=>$MessageScheduleList,
            "MessageScheduleTodaySend"=>$MessageScheduleTodaySend,
            "ResDataArray"=>$ResDataArray,
        ];
        //紀錄
//        $oCtlRecord = new CtlRecord();
//        $CtlRecordData = [
//            "Path" => "ControllerCTL::schedule",
//            "Content" => print_r($RecordData, true),
//        ];
//        $oCtlRecord->create($CtlRecordData);
    }


    public function queryMessage(){
        $oSendMsg = new SendMsg();
        $ResData = $oSendMsg->SmQuery("0284072130");
//        var_dump($ResData);
//        var_dump(urlencode($ResData));
//        exit();
//        $ResData = $oSendMsg->decoudeDataSmQuery($ResData);
//        var_dump($ResData);
    }
}