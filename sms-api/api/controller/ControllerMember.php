<?php
/**
 * Created by PhpStorm.
 * User: user
 * Date: 2020/4/20
 * Time: 下午 04:55
 */

class ControllerMember
{
    public function __construct(){
        Middleware::getReqJsonData();//取得JSON參數
        Middleware::ValMemberBearerToken();//驗證身分(Member)
    }

    public function getMy(){
        //會員詳細資料
        $MemberInfo = Middleware::getMemberInfo();
        //Res
        $ResData["Data"] = $MemberInfo;
        ResData::success($ResData);
    }
    public function updateMID(){
        //Middle Var
        $ReqData = Middleware::$ReqData;
        $MemberInfo = Middleware::getMemberInfo();
        if($MemberInfo["MIDCheck"]!="N"){
            $ResData['msg'] = "請勿重複認證";
            ResData::fail($ResData, 500);
        }
        //
        Validator::checkNotEmpty($ReqData["Data"]["TWID"],"身分證字號不能為空");
        //
        $oTWID_MID = new TWID_MID();
        list($Token,$FormHTML) = $oTWID_MID->getLoginForm($ReqData["Data"]["TWID"],Middleware::$MemberID);
        //
        $MemberData = [
            "TWID"=>$ReqData["Data"]["TWID"],
            "MIDToken"=>$Token,
        ];
        $oMember = new Member();
        if($oMember->update($MemberData," MemberID='".Middleware::$MemberID."' ")) {
            //操作紀錄
            $oRecordOperation = new RecordOperation();
            $oRecordOperation->recordMember(Middleware::$MemberID,"MemberMIDUpdate",implode(",",$MemberData),$oMember->_SQL);
        }
        //Res
        $ResData["Data"] = $FormHTML;
        ResData::success($ResData);
    }
    public function updateMy(){
        //Middle Var
        $ReqData = Middleware::$ReqData;
        //
        Validator::checkNotEmpty($ReqData["Data"]["Nickname"],"暱稱");
        //
        $MemberData = [
            "Nickname"=>$ReqData["Data"]["Nickname"],
            "CompanyName"=>$ReqData["Data"]["CompanyName"],
            "TaxID"=>$ReqData["Data"]["TaxID"],
            "Email"=>$ReqData["Data"]["Email"],
            "Phone"=>$ReqData["Data"]["Phone"],
            "Country"=>$ReqData["Data"]["Country"],
            "City"=>$ReqData["Data"]["City"],
            "Address"=>$ReqData["Data"]["Address"],
            "SendAddress"=>$ReqData["Data"]["SendAddress"],
            "Receiver"=>$ReqData["Data"]["Receiver"],
        ];
        $oMember = new Member();
        if($oMember->update($MemberData," MemberID='".Middleware::$MemberID."' ")) {
            //操作紀錄
            $oRecordOperation = new RecordOperation();
            $oRecordOperation->recordMember(Middleware::$MemberID,"MemberUpdate",implode(",",$MemberData),$oMember->_SQL);
        }
        //
        $MemberInfo = $oMember->find(Middleware::$MemberID);
        unset($MemberInfo["Password"]);
        //Res
        $ResData["Data"] = $MemberInfo;
        ResData::success($ResData);
    }
    public function updatePassword(){
        //Middle Var
        $ReqData = Middleware::$ReqData;
        //
        Validator::checkPassword($ReqData["Data"]["Password"]);
        //
        $MemberData = [
            "Password"=>$ReqData["Data"]["Password"],
        ];
        $oMember = new Member();
        if($oMember->update($MemberData," MemberID='".Middleware::$MemberID."' ")){
            //操作紀錄
            $oRecordOperation = new RecordOperation();
            $oRecordOperation->recordMember(Middleware::$MemberID,"MemberUpdatePassword","",$oMember->_SQL);
        }
        //Res
        ResData::success([]);
    }
    public function updateAlert(){
        //Middle Var
        $ReqData = Middleware::$ReqData;
        //
        Validator::checkInt($ReqData["Data"]["PointAlert"],"點數不足通知設定");
        //
        $MemberData = [
            "PointAlert"=>$ReqData["Data"]["PointAlert"],
        ];
        $oMember = new Member();
        if($oMember->update($MemberData," MemberID='".Middleware::$MemberID."' ")){
            //操作紀錄
            $oRecordOperation = new RecordOperation();
            $oRecordOperation->recordMember(Middleware::$MemberID,"MemberUpdateAlert",implode(",",$MemberData),$oMember->_SQL);
        }
        //Res
        ResData::success([]);
    }
    public function getPoint(){
        //
        $oMemberPoint = new MemberPoint();
        $MemberPoint = $oMemberPoint->getSum(Middleware::$MemberID);
        //Res
        $ResData["Data"] = $MemberPoint;
        ResData::success($ResData);
    }
    public function getPointList(){
        //Middle Var
        $ReqData = Middleware::$ReqData;
        //
        Validator::checkDate($ReqData["Data"]["DateStart"],"搜尋日期開始");
        Validator::checkDate($ReqData["Data"]["DateEnd"],"搜尋日期結束");
        //
        $oMemberPoint = new MemberPoint();
        $MemberPointList = $oMemberPoint->getList(" MemberID='".Middleware::$MemberID."' AND CreateTime BETWEEN '".$ReqData["Data"]["DateStart"]." 00:00:00' AND '".$ReqData["Data"]["DateEnd"]." 23:59:59' ");
        //Res
        $ResData["Data"] = $MemberPointList;
        ResData::success($ResData);
    }
    public function getOperateList(){
        //Middle Var
        $ReqData = Middleware::$ReqData;
        //
        Validator::checkDate($ReqData["Data"]["DateStart"],"搜尋日期開始");
        Validator::checkDate($ReqData["Data"]["DateEnd"],"搜尋日期結束");
        //
        $oRecordOperation = new RecordOperation();
        $List = $oRecordOperation->getList(" Role='M' AND RoleID='".Middleware::$MemberID."' AND NewTime BETWEEN '".$ReqData["Data"]["DateStart"]." 00:00:00' AND '".$ReqData["Data"]["DateEnd"]." 23:59:59' ");
        //
        foreach ($List as $key=>$value){
            if( isset(RecordOperation::$Type[$value["Type"]]) )
                $List[$key]["TypeTxt"] = RecordOperation::$Type[$value["Type"]];
        }
        //Res
        $ResData["Data"] = $List;
        ResData::success($ResData);
    }
    public function getMessageRecordList(){
        //Middle Var
        $ReqData = Middleware::$ReqData;
        //
        Validator::checkDate($ReqData["Data"]["DateStart"],"搜尋日期開始");
        Validator::checkDate($ReqData["Data"]["DateEnd"],"搜尋日期結束");
        //
        $oMessageSendDetail = new MessageSendDetail();
        $SendMessageList = $oMessageSendDetail->getSendDataJoinGroup(Middleware::$MemberID,$ReqData["Data"]["DateStart"]." 00:00:00",$ReqData["Data"]["DateEnd"]." 23:59:59");
        //Res
        $ResData["Data"] = $SendMessageList;
        ResData::success($ResData);
    }
    public function sendMMS(){
	    //會員詳細資料
	    $MemberInfo = Middleware::getMemberInfo();
	    $MailBody = "【申請MMS服務】";
	    $MailBody .= "暱稱: ".$MemberInfo["Nickname"]."<BR>";
	    $MailBody .= "帳號: ".$MemberInfo["Account"]."<BR>";
	    $MailBody .= "Email: ".$MemberInfo["Email"]."<BR>";
	    $MailBody .= "電話: ".$MemberInfo["Phone"]."<BR>";
	    $oSendMail = new SendMail();
	    $oSendMail->sendMail(CONTACT_RECIEVE_MAIL,$MemberInfo["Account"]."申請MMS服務",$MailBody);
    }
	public function sendAttr(){
		//會員詳細資料
		$MemberInfo = Middleware::getMemberInfo();
		$MailBody = "【申請進階參數簡訊服務】";
		$MailBody .= "暱稱: ".$MemberInfo["Nickname"]."<BR>";
		$MailBody .= "帳號: ".$MemberInfo["Account"]."<BR>";
		$MailBody .= "Email: ".$MemberInfo["Email"]."<BR>";
		$MailBody .= "電話: ".$MemberInfo["Phone"]."<BR>";
		$oSendMail = new SendMail();
		$oSendMail->sendMail(CONTACT_RECIEVE_MAIL,$MemberInfo["Account"]."申請進階參數簡訊服務",$MailBody);
	}



}