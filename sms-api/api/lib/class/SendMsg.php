<?php


class SendMsg
{
    protected $URL = "https://smsapi.mitake.com.tw";
    protected $Username = "83304628";
    protected $Password = "billtest";
//	protected $URL = "https://stgsmsapi.mitake.com.tw:8102";
//	protected $Username = "83304628TEST";
//	protected $Password = "12345";


    protected $ch;

    public $StatusCode = [
        "*"=>"系統發⽣錯誤，請聯絡三⽵資訊窗⼝⼈員",
        "a"=>"簡訊發送功能暫時停⽌服務，請稍候再試",
        "b"=>"簡訊發送功能暫時停⽌服務，請稍候再試",
        "c"=>"請輸入帳號",
        "d"=>"請輸入密碼",
        "e"=>"帳號、密碼錯誤",
        "f"=>"帳號已過期",
        "h"=>"帳號已被停⽤",
        "k"=>"無效的連線位址",
        "l"=>"帳號已達到同時連線數上限",
        "m"=>"必須變更密碼，在變更密碼前，無法使⽤簡訊發送服務",
        "n"=>"密碼已逾期，在變更密碼前，將無法使⽤簡訊發送服務",
        "p"=>"沒有權限使⽤外部Http程式",
        "r"=>"系統暫停服務，請稍後再試",
        "s"=>"帳務處理失敗，無法發送簡訊",
        "t"=>"簡訊已過期",
        "u"=>"簡訊內容不得為空⽩",
        "v"=>"無效的⼿機號碼",
        "w"=>"查詢筆數超過上限",
        "x"=>"發送檔案過⼤，無法發送簡訊",
        "y"=>"參數錯誤",
        "z"=>"查無資料",
        "0"=>"預約傳送中",
        "1"=>"已送達業者",
        "2"=>"已送達業者",
        "4"=>"已送達⼿機",
        "5"=>"內容有錯誤",
        "6"=>"⾨號有錯誤",
        "7"=>"簡訊已停⽤",
        "8"=>"逾時無送達",
        "9"=>"預約已取消",
    ];

    public function __construct()
    {
        $this->ch = curl_init();
    }
    public function __destruct()
    {
        curl_close($this->ch);
    }
    //取消簡訊 回覆轉陣列
    public function decodeDataSmCancel($ResDataString){
        $str_sec = explode("\r\n",$ResDataString);
        $ReturnData = [];
        foreach ($str_sec as $key=>$value){
            if(!$value)
                continue;
            $Temp = explode("=",$value);
            $TempData = [
                "MsgID"=>$Temp[0],
                "statuscode"=>$Temp[1],
            ];
            $ReturnData[] = $TempData;
        }

        return $ReturnData;
    }
    //取消簡訊
    public function SmCancel($MsgID){
        //
        $GetData = [
            "username" => $this->Username,
            "password" => $this->Password,
            "msgid" => $MsgID,
        ];
        $GetString = "";
        foreach ($GetData as $key=>$value){
            $GetString .= $key."=".$value."&";
        }
        return $this->goCURL("/api/mtk/SmCancel?".$GetString,"POST");
    }
    //查詢簡訊 回覆轉陣列
    public function decodeDataSmQuery($ResDataString){
        $str_sec = explode("\r\n",$ResDataString);
        $ReturnData = [];
        foreach ($str_sec as $key=>$value){
            if(!$value)
                continue;
            $Temp = explode("	",$value);
            $TempData = [
                "MsgID"=>$Temp[0],
                "statuscode"=>$Temp[1],
                "statustime"=>$Temp[2],
            ];
            $ReturnData[] = $TempData;
        }

        return $ReturnData;
    }
    //查詢簡訊
    public function SmQuery($MsgID){
        //
        $GetData = [
            "username" => $this->Username,
            "password" => $this->Password,
            "msgid" => $MsgID,
        ];
        $GetString = "";
        foreach ($GetData as $key=>$value){
            $GetString .= $key."=".$value."&";
        }
        return $this->goCURL("/api/mtk/SmQuery?".$GetString,"POST");
    }
    //多筆簡訊發送 $objectID 批次名稱
    public function SmBulkSend($objectID,$PostArray){
        //
        $GetData = [
            "username" => $this->Username,
            "password" => $this->Password,
            "Encoding" => "UTF8",
            "objectID" => $objectID
        ];
        $GetString = "";
        foreach ($GetData as $key=>$value){
            $GetString .= $key."=".$value."&";
        }
        //內容格式: ClientID $$ dstaddr $$ dlvtime $$ vldtime $$ destname $$ response $$ smbody \r\n
        //ClientID 必要，簡訊ID
        //dstaddr 必要 ,收訊人之手機號碼,格式為:0912345678。
        //dlvtime 簡訊預約時間,格式為 YYYYMMDDHHMMSS 或整數值代表幾秒後傳送。
        //vldtime 簡訊有效期限, 格式為 YYYYMMDDHHMMSS 或整數值代表傳送後幾秒後內有效。
        //destname 收訊人名稱。
        //response 狀態主動回報網址
        //smbody 必要 ,簡訊內容。若有 換行 的需求,請填入 ASCII Code 6 代表換行。
        $PostDataTxt = "";
        foreach ($PostArray as $key=>$value){
            //換行符號改成 ASCII Code 6
            $value["smbody"] = str_replace('\n',chr(6),$value["smbody"]);
            $value["smbody"] = str_replace('\r\n',chr(6),$value["smbody"]);
            $PostDataTxt .= $value["ClientID"]."$$";
            $PostDataTxt .= $value["dstaddr"]."$$";
            $PostDataTxt .= $value["dlvtime"]."$$";
            $PostDataTxt .= $value["vldtime"]."$$";
            $PostDataTxt .= $value["destname"]."$$";
            $PostDataTxt .= $value["response"]."$$";
            $PostDataTxt .= mb_convert_encoding($value["smbody"],"BIG5","UTF-8")."\r\n";
        }
        //
        return $this->goCURL("/api/mtk/SmBulkSend?".$GetString,"POST",$PostDataTxt);
    }
    //多筆簡訊發送的回覆字串整理
    public function decodeResData($ResDataString){
        $str_sec = explode("\r\n",$ResDataString);
        $AccountPoint = 0 ;
        $ReturnData = [];
        $TempData = [];
        foreach ($str_sec as $key=>$value){
            if(  explode("=",$value)[0]=="AccountPoint" ){
                $AccountPoint = explode("=",$value)[1];
            }elseif(explode("=",$value)[0]=="msgid"){
                $TempData["msgid"] = explode("=",$value)[1];//三竹自己的ID
            }elseif(explode("=",$value)[0]=="statuscode"){
                $TempData["statuscode"] = explode("=",$value)[1];
                $TempData["statusTxt"] = isset($this->StatusCode[$TempData["statuscode"]])?$this->StatusCode[$TempData["statuscode"]]:$TempData["statuscode"];
            }elseif(explode("=",$value)[0]=="Duplicate"){
                $TempData["Duplicate"] = explode("=",$value)[1];
            }elseif(preg_match("/\[(\d+)\]/", $value,$match)){
                //跳下一筆，將上一筆資料儲存
                if(isset($TempData["id"])){
                    $ReturnData[] = $TempData;
                    $TempData = [];
                }
                //
                $TempData["id"] = $match[1];//我們給的ID
            }
        }
        $ReturnData[] = $TempData;//儲存最後一筆
        return [$ReturnData,$AccountPoint];
    }
    /***
     * 計算簡訊內文的資訊
     * 【短簡訊】
     * 純半形英數字，160個以內，1單位
     * 中文字，70個以內，1單位
     * 【長簡訊】
     * 純半形英數字，每153個字，1單位
     * 中文字，每67個字，1單位
     * 【要回傳的參數】
     * $MessageUnit = 1;//算幾個單位(幾封)
     * $OnlyEnglish = true;
     * $MessageLong = false;//是否為長簡訊
     * $MessageCount = 5;//字數多少
     ***/
    static public function getContentInfo($Content){
        //換行符號轉碼
        $Content = preg_replace("/\\r\\n/",chr(6),$Content);
        $Content = preg_replace("/\\n/",chr(6),$Content);
        //
        if (preg_match("/[\x7f-\xff]/", $Content))
            $OnlyEnglish = false;
        else
            $OnlyEnglish = true;
        $MessageCount = mb_strlen( $Content, "utf-8");
        if($OnlyEnglish && $MessageCount<=160){
            $MessageLong = false;
            $MessageUnit = 1;
        }elseif( !$OnlyEnglish && $MessageCount<=70){
            $MessageLong = false;
            $MessageUnit = 1;
        }elseif( $OnlyEnglish ){
            $MessageLong = true;
            $MessageUnit = ceil($MessageCount/153);
        }elseif( !$OnlyEnglish ){
            $MessageLong = true;
            $MessageUnit = ceil($MessageCount/67);
        }else{
            return false;
        }
        return [$OnlyEnglish,$MessageCount,$MessageLong,$MessageUnit,$Content];
    }

    //通用Curl
    public function goCURL($Path,$Method,$PostDataTxt = []){
        //
        $Header = [
            'Content-type: application/x-www-form-urlencoded',
        ];
//        var_dump($this->URL.$Path);
        curl_setopt( $this->ch , CURLOPT_URL , $this->URL.$Path);
        curl_setopt( $this->ch , CURLOPT_HTTPHEADER, $Header);
        curl_setopt( $this->ch , CURLOPT_RETURNTRANSFER, true);
        curl_setopt( $this->ch , CURLOPT_HEADER, false);
        if($Method=="POST"){
//            $PostDataTxt = "";
//            foreach ($PostData as $key => $value){
//                $PostDataTxt .= $key."=".$value."&";
//            }
            curl_setopt( $this->ch , CURLOPT_POST, true);
            curl_setopt( $this->ch , CURLOPT_POSTFIELDS, $PostDataTxt );
        }else{
            curl_setopt( $this->ch , CURLOPT_POST, false);
        }
        $rs = curl_exec( $this->ch );
        return $rs;
    }

}