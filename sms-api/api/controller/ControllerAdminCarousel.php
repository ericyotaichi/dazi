<?php
/***首頁輪播圖***/

class ControllerAdminCarousel
{
    public function __construct(){
        Middleware::ValAdminBearerToken();//Admin Token驗證
        Middleware::getReqJsonData();//取得JSON參數
    }

    public function getList(){
        //撈DB
        $oCarousel = new Carousel();
        $Data = $oCarousel->getList("1=1 ORDER BY Seq ASC,CarouselID DESC");
        //Res
        $ResData["Data"] = $Data;
        ResData::success($ResData);
    }
    public function create(){
        //Middle Var
        $ReqData = Middleware::$ReqData;
        //儲存圖片(存在會覆蓋)


	    $FilePath = "";
	    if(isset($ReqData["Data"]["Image"]) && $ReqData["Data"]["Image"]){
		    $FilePath = PubFunction::Base64_UploadFile($ReqData["Data"]["Image"],"cc_");
	    }
	    $FilePath2 = "";
	    if(isset($ReqData["Data"]["Image2"]) && $ReqData["Data"]["Image2"]){
		    $FilePath2 = PubFunction::Base64_UploadFile($ReqData["Data"]["Image2"],"cc2_");
	    }

        if($FilePath || $FilePath2){
            //寫入DB
	        $oCarousel = new Carousel();
            $Data = array(
                "Title"=>$ReqData["Data"]["Title"],
            );
	        $Data["Image"] = $FilePath;
	        $Data["Image2"] = $FilePath2;
            if($oCarousel->create($Data)){
                //Res
                $ResData["Data"] = $Data;
//                $ResData["Base64"] = $ReqData["Data"];
                ResData::success($ResData);
            }
        }
        //Res
        $ResData["Msg"] = "Error";
        ResData::fail($ResData);

    }
    public function update(){
        //Middle Var
        $ReqData = Middleware::$ReqData;

        //根據ID先抓出舊的
        $oCarousel = new Carousel();
        $Carousel = $oCarousel->find($ReqData["CarouselID"]);
        if (!($Carousel["CarouselID"] > 0)) {
            //Res
            $ResData["Msg"] = "CarouselID error";
            ResData::fail($ResData);
        }
        //
        $Data = array(
            "Title"=>$ReqData["Data"]["Title"],
            "Seq"=>$ReqData["Data"]["Seq"],
        );
        //更新圖片1
        if(isset($ReqData["Data"]["Image"]) && $ReqData["Data"]["Image"]){
            //刪除圖片
            $FilePath= $Carousel["Image"];
            $HostImagePath = SITE_PATH."/portal".$FilePath;//本機儲存位置
            if(file_exists($HostImagePath)){
                unlink($HostImagePath);//將檔案刪除
            }
            //上傳圖片
            $FilePath = PubFunction::Base64_UploadFile($ReqData["Data"]["Image"],"cu_");
            $Data["Image"] = $FilePath;
        }
        //更新圖片2
        if(isset($ReqData["Data"]["Image2"]) && $ReqData["Data"]["Image2"]){
            //刪除圖片2
            $FilePath2= $Carousel["Image2"];
            $HostImagePath = SITE_PATH."/portal".$FilePath2;//本機儲存位置
            if(file_exists($HostImagePath)){
                @unlink($HostImagePath);//將檔案刪除
            }
            //上傳圖片
            $FilePath2 = PubFunction::Base64_UploadFile($ReqData["Data"]["Image2"],"cu_");
            $Data["Image2"] = $FilePath2;
        }
        //
        if($oCarousel->update($Data,"CarouselID=".$ReqData["CarouselID"])){
            //Res
            $ResData["Data"] = $oCarousel->find($ReqData["CarouselID"]);
            ResData::success($ResData);
        }
        //Res
        $ResData["Msg"] = "Error";
        ResData::fail($ResData);
    }
    public function seq(){
        //Middle Var
        $ReqData = Middleware::$ReqData;

        //
        $oCarousel = new Carousel();
        foreach ((array)$ReqData as $key=>$value){
            $Data = [
                "Seq" => (int)$value["Seq"],
            ];
            $oCarousel->update($Data,"CarouselID=".(int)$value["ID"]);
        }
        ResData::success([]);
    }
	public function del($arg){
		//Middle Var
		$CarouselID = $arg["id"];
		//根據ID抓出
		$oCarousel = new Carousel();
		$Carousel = $oCarousel->find($CarouselID);
		if (!($Carousel["CarouselID"] > 0)) {
			//Res
			$ResData["Msg"] = "CarouselID error";
			ResData::fail($ResData);
		}
		//刪除Carousel
		if($oCarousel->delData("CarouselID=".$CarouselID)){
			//操作紀錄
			$oRecordOperation = new RecordOperation();
			$oRecordOperation->recordAdmin(Middleware::$AdminID,"CarouselDelete",$CarouselID,$oCarousel->_SQL);
		}
		//Res
		$ResData["CarouselID"] = $CarouselID;
		ResData::success($ResData);
	}

}