<?php


class ControllerMemberContact
{
    public function __construct(){
        Middleware::ValMemberBearerToken();//Admin Token驗證
        Middleware::getReqJsonData();//取得JSON參數
    }

    public function getList($arg){
        //Middle Var
        $ContactGroupID = $arg["id"];
        //檢查群組ID
        $oContactGroup = new ContactGroup();
        $ContactGroup = $oContactGroup->getData("ContactGroupID='".$ContactGroupID."' AND MemberID='".Middleware::$MemberID."' ");
        if (!$ContactGroup) {
            //Res
            $ResData["Msg"] = "ContactGroupID error";
            ResData::fail($ResData);
        }
        //撈DB
        $oContact = new Contact();
        $Data = $oContact->getList("ContactGroupID='".$ContactGroupID."' ORDER BY ContactID DESC");
        //Res
        $ResData["Data"] = $Data;
        ResData::success($ResData);
    }
    public function create(){
        //Middle Var
        $ReqData = Middleware::$ReqData;
        //
        Validator::checkInt($ReqData["Data"]["ContactGroupID"],"群組ID");
        Validator::checkNotEmpty($ReqData["Data"]["Name"],"聯絡人姓名");
        Validator::checkNotEmpty($ReqData["Data"]["Phone"],"電話");
        //檢查會員限制數量
        $oContact = new Contact();
        $MemberInfo = Middleware::getMemberInfo();
        $Count = $oContact->getMemberCount(Middleware::$MemberID);
        if($MemberInfo["ContactMax"] <= $Count){
            $ResData["Msg"] = "您的使用量已達上限:".$MemberInfo["ContactMax"];
            ResData::fail($ResData);
        }
        //檢查群組ID
        $oContactGroup = new ContactGroup();
        $ContactGroup = $oContactGroup->getData("ContactGroupID='".$ReqData["Data"]["ContactGroupID"]."' AND MemberID='".Middleware::$MemberID."' ");
        if (!$ContactGroup) {
            //Res
            $ResData["Msg"] = "ContactGroupID error";
            ResData::fail($ResData);
        }
        //寫入DB
        $oContact = new Contact();
        $Data = array(
            "ContactGroupID"=>$ReqData["Data"]["ContactGroupID"],
            "Name"=>$ReqData["Data"]["Name"],
            "Phone"=>$ReqData["Data"]["Phone"],
            "Birthday"=>$ReqData["Data"]["Birthday"],
            "Mark"=>$ReqData["Data"]["Mark"],
        );
        if($oContact->create($Data)){
            $Data["ContactID"]=$oContact->getInsertID();
            //操作紀錄
            $oRecordOperation = new RecordOperation();
            $oRecordOperation->recordMember(Middleware::$MemberID,"ContactCreate",implode(",",$Data),$oContact->_SQL);
            //Res
            $ResData["Data"] = $Data;
            ResData::success($ResData);
        }
        //Res
        $ResData["Msg"] = "Error";
        ResData::fail($ResData);
    }
    public function update(){
        //Middle Var
        $ReqData = Middleware::$ReqData;
        //
        Validator::checkInt($ReqData["Data"]["ContactGroupID"],"群組ID");
        Validator::checkInt($ReqData["Data"]["ContactID"],"ContactID");
        Validator::checkNotEmpty($ReqData["Data"]["Name"],"電話");
        Validator::checkNotEmpty($ReqData["Data"]["Phone"],"聯絡人姓名");
        //根據ID先抓出舊的
        $oContact = new Contact();
        $Contact = $oContact->find($ReqData["Data"]["ContactID"]);
        if (!$Contact) {
            //Res
            $ResData["Msg"] = "ContactID error";
            ResData::fail($ResData);
            //檢查群組ID
            $oContactGroup = new ContactGroup();
            $ContactGroup = $oContactGroup->getData("ContactGroupID='".$Contact["ContactGroupID"]."' AND MemberID='".Middleware::$MemberID."' ");
            if (!($ContactGroup)) {
                //Res
                $ResData["Msg"] = "ContactGroupID error";
                ResData::fail($ResData);
            }
            //檢查要更新的GroupID是不是會員的
            $ContactGroup = $oContactGroup->getData("ContactGroupID='".$ReqData["Data"]["ContactGroupID"]."' AND MemberID='".Middleware::$MemberID."' ");
            if (!($ContactGroup)) {
                //Res
                $ResData["Msg"] = "ContactGroupID error";
                ResData::fail($ResData);
            }
        }
        //
        $Data = array(
            "ContactGroupID"=>$ReqData["Data"]["ContactGroupID"],
            "Name"=>$ReqData["Data"]["Name"],
            "Phone"=>$ReqData["Data"]["Phone"],
            "Birthday"=>$ReqData["Data"]["Birthday"],
            "Mark"=>$ReqData["Data"]["Mark"],
        );
        //
        if($oContact->update($Data,"ContactID='".$ReqData["Data"]["ContactID"]."' ")){
            //
            $Data = $oContact->find($ReqData["Data"]["ContactID"]);
            //操作紀錄
            $oRecordOperation = new RecordOperation();
            $oRecordOperation->recordMember(Middleware::$MemberID,"ContactUpdate",implode(",",$Data),$oContact->_SQL);
            //Res
            $ResData["Data"] = $Data;
            ResData::success($ResData);
        }
        //Res
        $ResData["Msg"] = "Error";
        ResData::fail($ResData);
    }
    public function del($arg){
        //Middle Var
        $ContactID = $arg["id"];
        //根據ID抓出
        $oContact = new Contact();
        $Contact = $oContact->getData("ContactID='".$ContactID."' ");
        if (!$Contact) {
            //Res
            $ResData["Msg"] = "ContactID error";
            ResData::fail($ResData);
            //檢查群組ID
            $oContactGroup = new ContactGroup();
            $ContactGroup = $oContactGroup->getData("ContactGroupID='".$Contact["ContactGroupID"]."' AND MemberID='".Middleware::$MemberID."' ");
            if (!$ContactGroup) {
                //Res
                $ResData["Msg"] = "ContactGroupID error";
                ResData::fail($ResData);
            }
        }
        //刪除Contact
        if($oContact->delData("ContactID='".$ContactID."' ")){
            //操作紀錄
            $oRecordOperation = new RecordOperation();
            $oRecordOperation->recordMember(Middleware::$MemberID,"ContactDelete",$ContactID,$oContact->_SQL);
        }
        //Res
        $ResData["ContactID"] = $ContactID;
        ResData::success($ResData);
    }
	public function createCSV(){
    	//
//		Validator::checkNotEmpty($_POST["ContactGroupTitle"],"群組名稱");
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
//					if($c==0) $Phone = mb_convert_encoding($data[$c],"utf-8","big5");
//					else $Temp[($c-1)] = mb_convert_encoding($data[$c],"utf-8","big5");
					$Temp[$c] = mb_convert_encoding($data[$c],"utf-8","big5");
				}
				$FileAttrData[] = $Temp;
			}
			fclose($handle);
		}
		if(count($FileAttrData)<=0){
			//Res
			$ResData["Msg"] = "CSV檔案沒有符合的內文";
			ResData::fail($ResData);
		}

		//寫入DB
		$oContact = new Contact();
		foreach ($FileAttrData as $key=>$FileData){
			if($FileData[0]){
				//檢查群組ID
				$oContactGroup = new ContactGroup();
				$ContactGroupData = $oContactGroup->getData("Title='".$FileData[0]."' AND MemberID='".Middleware::$MemberID."' ");
				if (!$ContactGroupData) {
					//新增一筆
					$Data = array(
						"Title"=>$FileData[0],
						"MemberID"=>Middleware::$MemberID,
					);
					$oContactGroup->create($Data);
					$oContactGroup->getInsertID();
					//重抓
					$ContactGroupData = $oContactGroup->getData("Title='".$FileData[0]."' AND MemberID='".Middleware::$MemberID."' ");
				}
				$Data = array(
					"ContactGroupID"=>$ContactGroupData["ContactGroupID"],
					"Name"=>$FileData[1],
					"Phone"=>$FileData[2],
					"Birthday"=>$FileData[3],
					"Mark"=>$FileData[4],
				);
				if($oContact->create($Data)){
					$FileAttrData[$key]["ContactID"]=$oContact->getInsertID();
					$FileAttrData[$key]["Result"]="匯入成功";
				}else{
					$FileAttrData[$key]["Result"]="匯入失敗";
				}
			}
		}
		//Res
		$ResData["Data"] = $FileAttrData;
		ResData::success($ResData);

	}

}