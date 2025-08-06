<?php


class ControllerMemberMessageSchedule
{
    public function __construct(){
        Middleware::ValMemberBearerToken();//Admin Token驗證
        Middleware::getReqJsonData();//取得JSON參數
    }

    public function getList(){
        //撈DB
        $oMessageSchedule = new MessageSchedule();
        $Data = $oMessageSchedule->getList("MemberID='".Middleware::$MemberID."' ORDER BY MessageScheduleID DESC");
        //參數簡訊 補上資料
        if($Data){
            $MessageScheduleIDArray = array_column($Data,"MessageScheduleID");
            $oMessageScheduleDetail = new MessageScheduleDetail();
            $Temp = $oMessageScheduleDetail->getListbyID($MessageScheduleIDArray,"MessageScheduleID");
            $MessageScheduleDetailKV = [];
            foreach ($Temp as $key=>$value){
                $MessageScheduleDetailKV[$value["MessageScheduleID"]][] = $value;
            }
            //
            foreach ($Data as $key=>$value){
                if(isset($MessageScheduleDetailKV[$value["MessageScheduleID"]]))
                    $Data[$key]["MessageScheduleDetail"] = $MessageScheduleDetailKV[$value["MessageScheduleID"]];
            }
        }
        //Res
        $ResData["Data"] = $Data;
        ResData::success($ResData);
    }
    public function createAttr(){
//        Validator::checkNotEmpty($_POST["Title"],"標題");
//        Validator::checkArrayValue($_POST["Type"],MessageSchedule::$Type,"類型");
        Validator::checkNotEmpty($_POST["Attr"],"參數需要是逗號隔開字串參數");
//        Validator::checkTime($_POST["Time"],"發送時間[23:59:59]");
//        Validator::checkArray($_POST["Phone"],"參數需要是陣列");
//        Validator::checkNotEmpty($_POST["Content"],"簡訊內文");
//        Validator::checkDate($_POST["EndDate"],"過期時間");
        //字串改成
        $_POST["Attr"] = explode(",",$_POST["Attr"]);
        //
        Middleware::$ReqData["Data"] = $_POST;
        //轉method
        $this->create();

    }
    public function create(){
        //Middle Var
        $ReqData = Middleware::$ReqData;
        //
        Validator::checkArrayValue($ReqData["Data"]["MessageType"],MessageSchedule::$MessageType,"MessageType");
        Validator::checkNotEmpty($ReqData["Data"]["Title"],"標題");
        Validator::checkArrayValue($ReqData["Data"]["Type"],MessageSchedule::$Type,"類型");
        Validator::checkArray($ReqData["Data"]["Attr"],"參數需要是陣列");
        Validator::checkTime($ReqData["Data"]["Time"],"發送時間[23:59:59]");
        Validator::checkNotEmpty($ReqData["Data"]["Content"],"簡訊內文");
        Validator::checkDate($ReqData["Data"]["EndDate"],"過期時間");
        $ReqData["Data"]["MessageType"]=="N" && Validator::checkArray($ReqData["Data"]["Phone"],"參數需要是陣列");
        //檢查週期簡訊排程類型
        $MonthAttr =[];
        for($i=1;$i<=31;$i++) $MonthAttr[] = $i;
        //
        foreach ($ReqData["Data"]["Attr"] as $Attr){
            if($ReqData["Data"]["Type"]=="Y"){
                if( preg_match("/(\d+)-(\d+)/", $Attr ,$match)){
                    Validator::checkArrayValue($match[1],["01","02","03","04","05","06","07","08","09","10","11","12"],"年參數01-01~12-31");
                    Validator::checkArrayValue($match[2],$MonthAttr,"年參數01-01~12-31");
                }else{
                    $ResData["Msg"] = "年參數格式01-01~12-31";
                    ResData::fail($ResData);
                }
            }elseif($ReqData["Data"]["Type"]=="M"){
                Validator::checkArrayValue($Attr,$MonthAttr,"月參數1~31");
            }elseif($ReqData["Data"]["Type"]=="W"){
                Validator::checkArrayValue($Attr,[1,2,3,4,5,6,7],"週參數1~7");
            }
        }
        $AttrString = implode(",",$ReqData["Data"]["Attr"]);
        $FileAttrData = [];
        if($ReqData["Data"]["MessageType"]=="A"){
            //參數簡訊:檢查號碼是否有符合MessageRule
            $KickPhone = [];
            $row = 0;
            if (($handle = fopen($_FILES["csv"]["tmp_name"], "r")) !== FALSE) {
                //抓取號碼規則
                $oMessageRule = new MessageRule();
                $MessageRuleList = $oMessageRule->all();
                //
                while (($data = fgetcsv($handle, 1000, ",")) !== FALSE) {
                    $row++;//第幾行
                    $num = count($data);
                    //各行資料整理
                    if($row==1) continue;//(第一行標題不處理)
                    //
                    $Phone = "";
                    $Temp = [];
                    for ($c=0; $c < $num; $c++) {//第1行($c=0)是標題，不放入參數
                        if($c==0) $Phone = mb_convert_encoding($data[$c],"utf-8","big5");
                        else $Temp[($c-1)] = mb_convert_encoding($data[$c],"utf-8","big5");
                    }
                    //檢查號碼是否符合規則 拿掉&& strlen($Phone)==$MessageRule["NumberCount"]
                    $PhoneRuleOK = false;
                    foreach ($MessageRuleList as $MessageRule){
                        if( strpos($Phone,$MessageRule["PreCode"])===0 ){
                            $PhoneRuleOK = true;
                            break;
                        }
                    }
                    if(!$PhoneRuleOK){
                        $KickPhone[] = $Phone;
                        continue;//號碼沒有符合的規則，不儲存
                    }
                    //儲存
                    $FileAttrData[$Phone] = $Temp;
                }
                fclose($handle);
            }
            if(count($FileAttrData)<=0){
                //Res
                $ResData["Msg"] = "CSV檔案沒有符合的內文";
                $ResData["kickPhone"] = $KickPhone;
                ResData::fail($ResData);
            }
        }elseif($ReqData["Data"]["MessageType"]=="N"){
            //一般簡訊:檢查號碼是否有符合MessageRule
            $KickPhone = [];
            foreach ($ReqData["Data"]["Phone"] as $key=>$Phone){
                //
                $oMessageRule = new MessageRule();
                $MessageRuleList = $oMessageRule->all();
                //
                $PhoneRuleOK = false;
                foreach ($MessageRuleList as $MessageRule){
                	//拿掉 && strlen($Phone)==$MessageRule["NumberCount"]
                    if( strpos($Phone,$MessageRule["PreCode"])===0 ){
                        $PhoneRuleOK = true;
                        break;
                    }
                }
                if(!$PhoneRuleOK){
                    //號碼沒有符合的規則，移除
                    $KickPhone[] = $Phone;
                    unset($ReqData["Data"]["Phone"][$key]);
                }
            }
            if( count($ReqData["Data"]["Phone"])<=0){
                //kick號碼後，沒有符合的
                $ResData["Msg"] = "沒有符合的電話號碼";
                $ResData["kickPhone"] = $KickPhone;
                ResData::fail($ResData);
            }
            $PhoneString = implode(",",$ReqData["Data"]["Phone"]);
        }

        //檢查會員限制數量



        //寫入DB
        $oMessageSchedule = new MessageSchedule();
        $Data = array(
            "Title"=>$ReqData["Data"]["Title"],
            "MemberID"=>Middleware::$MemberID,
            "Type"=>$ReqData["Data"]["Type"],
            "Attr"=>$AttrString,
            "Time"=>$ReqData["Data"]["Time"],
            "Phone"=>isset($PhoneString)?$PhoneString:"",
            "Content"=>$ReqData["Data"]["Content"],
            "EndDate"=>$ReqData["Data"]["EndDate"],
            "MessageType"=>$ReqData["Data"]["MessageType"],
        );
        if($oMessageSchedule->create($Data)){
            $Data["MessageScheduleID"]=$oMessageSchedule->getInsertID();
            //參數簡訊:儲存CSV資料進入MessageScheduleDetail
            $oMessageScheduleDetail = new MessageScheduleDetail();
            foreach ((array)$FileAttrData as $Phone=>$value){
                //取代字串[field0]~[field9]
                $Content = $ReqData["Data"]["Content"];
                for($i=0;$i<=9;$i++)
                    if(isset($FileAttrData[$Phone][$i])) $Content = str_replace("[field".$i."]",$FileAttrData[$Phone][$i],$Content) ;
                //新增
                $oMessageScheduleDetailData = [
                    "MessageScheduleID"=>$Data["MessageScheduleID"],
                    "Phone"=>$Phone,
                    "Content"=>$Content,
                ];
                $oMessageScheduleDetail->create($oMessageScheduleDetailData);
            }
            //操作紀錄
            $oRecordOperation = new RecordOperation();
            $oRecordOperation->recordMember(Middleware::$MemberID,"createSchedule",implode(",",$Data),$oMessageSchedule->_SQL);
            //Res
            $ResData["Data"] = $Data;
            $ResData["kickPhone"] = $KickPhone;
            ResData::success($ResData);
        }
        //Res
        $ResData["Msg"] = "Error";
        $ResData["kickPhone"] = $KickPhone;
        ResData::fail($ResData);
    }
    public function update(){
        //Middle Var
        $ReqData = Middleware::$ReqData;
        //
        Validator::checkNotEmpty($ReqData["Data"]["Title"],"標題");
        Validator::checkArrayValue($ReqData["Data"]["Type"],MessageSchedule::$Type,"類型");
        Validator::checkArray($ReqData["Data"]["Attr"],"參數需要是陣列");
        Validator::checkTime($ReqData["Data"]["Time"],"發送時間[23:59:59]");
        Validator::checkArray($ReqData["Data"]["Phone"],"參數需要是陣列");
        Validator::checkNotEmpty($ReqData["Data"]["Content"],"簡訊內文");
        Validator::checkDate($ReqData["Data"]["EndDate"],"過期時間");
        //檢查週期性參數
        $MonthAttr =[];
        for($i=1;$i<=31;$i++) $MonthAttr[] = $i;
        foreach ($ReqData["Data"]["Attr"] as $Attr){
            if($ReqData["Data"]["Type"]=="Y"){
                if( preg_match("/(\d+)-(\d+)/", $Attr ,$match)){
                    Validator::checkArrayValue($match[1],["01","02","03","04","05","06","07","08","09","10","11","12"],"年參數01-01~12-31");
                    Validator::checkArrayValue($match[2],$MonthAttr,"年參數01-01~12-31");
                }else{
                    $ResData["Msg"] = "年參數格式01-01~12-31";
                    ResData::fail($ResData);
                }
            }elseif($ReqData["Data"]["Type"]=="M"){
                Validator::checkArrayValue($Attr,$MonthAttr,"月參數1~31");
            }elseif($ReqData["Data"]["Type"]=="W"){
                Validator::checkArrayValue($Attr,[1,2,3,4,5,6,7],"週參數1~7");
            }
        }
        $AttrString = implode(",",$ReqData["Data"]["Attr"]);
        //檢查號碼是否有符合MessageRule
        $KickPhone = [];
        foreach ($ReqData["Data"]["Phone"] as $key=>$Phone){
            //
            $oMessageRule = new MessageRule();
            $MessageRuleList = $oMessageRule->all();
            //
            $PhoneRuleOK = false;
            foreach ($MessageRuleList as $MessageRule){
            	//&& strlen($Phone)==$MessageRule["NumberCount"]
                if( strpos($Phone,$MessageRule["PreCode"])===0 ){
                    $PhoneRuleOK = true;
                    break;
                }
            }
            if(!$PhoneRuleOK){
                //號碼沒有符合的規則，移除
                $KickPhone[] = $Phone;
                unset($ReqData["Data"]["Phone"][$key]);
            }
        }
        if( count($ReqData["Data"]["Phone"])<=0){
            //kick號碼後，沒有符合的
            $ResData["Msg"] = "沒有符合的電話號碼";
            $ResData["kickPhone"] = $KickPhone;
            ResData::fail($ResData);
        }
        $PhoneString = implode(",",$ReqData["Data"]["Phone"]);
        //檢查會員限制數量


        //根據ID先抓出舊的
        $oMessageSchedule = new MessageSchedule();
        $MessageSchedule = $oMessageSchedule->getData("MessageScheduleID='".$ReqData["Data"]["MessageScheduleID"]."' AND MemberID='".Middleware::$MemberID."' ");
        if (!$MessageSchedule) {
            //Res
            $ResData["Msg"] = "MessageScheduleID error";
            ResData::fail($ResData);
        }
        if ($MessageSchedule["MessageType"]!="N") {
            //Res
            $ResData["Msg"] = "參數型週期性簡訊，請直接使用新增與刪除";
            ResData::fail($ResData);
        }
        //
        $Data = array(
            "Title"=>$ReqData["Data"]["Title"],
            "MemberID"=>Middleware::$MemberID,
            "Type"=>$ReqData["Data"]["Type"],
            "Attr"=>$AttrString,
            "Time"=>$ReqData["Data"]["Time"],
            "Phone"=>$PhoneString,
            "Content"=>$ReqData["Data"]["Content"],
            "EndDate"=>$ReqData["Data"]["EndDate"],
        );
        //
        if($oMessageSchedule->update($Data,"MessageScheduleID='".$ReqData["Data"]["MessageScheduleID"]."' AND MemberID='".Middleware::$MemberID."' ")){
            //
            $Data = $oMessageSchedule->find($ReqData["Data"]["MessageScheduleID"]);
            //操作紀錄
            $oRecordOperation = new RecordOperation();
            $oRecordOperation->recordMember(Middleware::$MemberID,"updateSchedule",implode(",",$Data),$oMessageSchedule->_SQL);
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
        $MessageScheduleID = $arg["id"];
        //根據ID抓出
        $oMessageSchedule = new MessageSchedule();
        $MessageSchedule = $oMessageSchedule->getData("MessageScheduleID='".$MessageScheduleID."' AND MemberID='".Middleware::$MemberID."' ");
        if (!$MessageSchedule) {
            //Res
            $ResData["Msg"] = "MessageScheduleID error";
            ResData::fail($ResData);
        }
        //刪除MessageSchedule
        if($oMessageSchedule->delData("MessageScheduleID='".$MessageScheduleID."' AND MemberID='".Middleware::$MemberID."' ")){
            //刪除MessageScheduleDetail
            $oMessageScheduleDetail = new MessageScheduleDetail();
            $oMessageScheduleDetail->delData("MessageScheduleID='".$MessageScheduleID."' ");
            //操作紀錄
            $oRecordOperation = new RecordOperation();
            $oRecordOperation->recordMember(Middleware::$MemberID,"deleteSchedule",$MessageScheduleID,$oMessageSchedule->_SQL);
        }
        //Res
        $ResData["MessageScheduleID"] = $MessageScheduleID;
        ResData::success($ResData);
    }

}