<?php
/**
 * Created by PhpStorm.
 * User: user
 * Date: 2020/4/20
 * Time: 下午 04:55
 */

class ControllerAdminNews
{
    public function __construct(){
        Middleware::ValAdminBearerToken();//Admin Token驗證
        Middleware::getReqJsonData();//取得JSON參數
    }

    /***新聞***/
    public function getList(){
        //撈DB
        $oNews = new News();
        $Data = $oNews->getList("1=1 ORDER BY Seq Asc");
        //
        foreach ($Data as $key=>$value) {
            //編輯器HTML解譯
            $Data[$key]["Content"] = html_entity_decode($Data[$key]["Content"]);
        }
        //Res
        $ResData["Data"] = $Data;
        ResData::success($ResData);
    }
    public function create(){
        //Middle Var
        $ReqData = Middleware::$ReqData;

        //儲存圖片(存在會覆蓋)
	    $FilePath = "";
        if($ReqData["Data"]["Image"]!=""){
            $FilePath = PubFunction::Base64_UploadFile($ReqData["Data"]["Image"],"nc_");
        }
        //寫入DB，只要有一個有值就可以寫入
        if (!($ReqData["Data"]["Title"] == "" && $ReqData["Data"]["Content"] == "" && $ReqData["Data"]["Image"] == "")) {
            $oNews = new News();
            $Data = array(
                "Title" =>$ReqData["Data"]["Title"],
                "Content" =>$ReqData["Data"]["Content"],
            );
            if($FilePath)
	            $Data["Image"] = $FilePath;
            if(isset($ReqData["Data"]["Seq"]))
                $Data["Seq"] = $ReqData["Data"]["Seq"];
            if($oNews->create($Data)){
                //Res
                $ResData["Data"] = $Data;
                ResData::success($ResData);
            }
        }
        //Res
        $ResData["Msg"] = "createNews error";
        ResData::fail($ResData);
    }
    public function update(){
        //Middle Var
        $ReqData = Middleware::$ReqData;

        //根據ID先抓出舊的
        $oNews = new News();
        $News = $oNews->find($ReqData["Data"]["NewsID"]);
        if (!($News["NewsID"] > 0)) {
            //Res
            $ResData["Msg"] = "NewsID error";
            ResData::fail($ResData);
        }
        //刪除圖片
        $FilePath = "";
        if(isset($ReqData["Data"]["Image"]) && $News["Image"]!=""){
            $FilePath= $News["Image"];
            $HostImagePath = SITE_PATH."/portal".$FilePath;//本機儲存位置
            if(file_exists($HostImagePath)){
                unlink($HostImagePath);//將檔案刪除
            }
        }
        //上傳圖片
        if(isset($ReqData["Data"]["Image"]) && $ReqData["Data"]["Image"]!=""){
            $FilePath = PubFunction::Base64_UploadFile($ReqData["Data"]["Image"],"cu_");
        }
        //更新DB檔案路徑
        if ($ReqData["Data"]["NewsID"] > 0 && is_int($ReqData["Data"]["NewsID"])) {
            $Data = array(
                "Title" =>$ReqData["Data"]["Title"],
                "Content" =>htmlEntities($ReqData["Data"]["Content"],ENT_QUOTES),
            );
            if(isset($ReqData["Data"]["Seq"]))
                $Data["Seq"] = $ReqData["Data"]["Seq"];
            //如果沒有Image，照片就不更新
            if(isset($ReqData["Data"]["Image"])){
                $Data["Image"] = $FilePath;
            }
            if($oNews->update($Data,"NewsID=".$ReqData["Data"]["NewsID"])){
                //Res
                $ResData["Data"] = $Data;
                ResData::success($ResData);
            }
        }
        //Res
        $ResData["Msg"] = "Error";
        ResData::fail($ResData);
    }
	public function del($arg){
		//Middle Var
		$NewsID = $arg["id"];
		//根據ID抓出
		$oNews = new News();
		$News = $oNews->find($NewsID);
		if (!($News["NewsID"] > 0)) {
			//Res
			$ResData["Msg"] = "NewsID error";
			ResData::fail($ResData);
		}
		//刪除News
		if($oNews->delData("NewsID=".$NewsID)){
			//操作紀錄
			$oRecordOperation = new RecordOperation();
			$oRecordOperation->recordAdmin(Middleware::$AdminID,"NewsDelete",$NewsID,$oNews->_SQL);
		}
		//Res
		$ResData["NewsID"] = $NewsID;
		ResData::success($ResData);
	}
    public function seq(){
        //Middle Var
        $ReqData = Middleware::$ReqData;
        //
        $oNews = new News();
        foreach ((array)$ReqData as $key=>$value){
            $Data = [
                "Seq" => (int)$value["Seq"],
            ];
            $oNews->update($Data,"NewsID=".(int)$value["ID"]);
        }
        ResData::success([]);
    }


}