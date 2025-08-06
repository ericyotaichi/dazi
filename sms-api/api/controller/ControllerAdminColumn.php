<?php
/**
 * Created by PhpStorm.
 * User: user
 * Date: 2020/4/20
 * Time: 下午 04:55
 */

class ControllerAdminColumn
{
	public function __construct(){
		Middleware::ValAdminBearerToken();//Admin Token驗證
		Middleware::getReqJsonData();//取得JSON參數
	}
	/***通用欄位***/
	public function readColumn(){
		//導到ControllerFront
		$oControllerFront = new ControllerFront();
		$oControllerFront->readColumn();
	}
	public function updateColumn(){
		//Middle Var
		$ReqData = Middleware::$ReqData;
		//更新SQL
		$oDataColumn = new DataColumn();
		$updateDataColumn = [];
		if(is_array($ReqData["Data"]) && count($ReqData["Data"])>0 ){
			foreach ($ReqData["Data"] as $key=>$value){
				$Data = [];
				$Data["Content"] = htmlEntities($value["Content"],ENT_QUOTES);
				$Data["Link"] = $value["Link"];
				//只要有Image，就要刪除圖片
				$FilePath = "";
				if( isset($value["Image"]) ){
					//先抓出舊的路徑
					$DataColumn = $oDataColumn->getData("Title='".$key."'");
					if($DataColumn["Image"]!=""){
						$FilePath= $DataColumn["Image"];
						$HostImagePath = SITE_PATH."/portal".$FilePath;//本機儲存位置
						if(file_exists($HostImagePath)){
							unlink($HostImagePath);//將檔案刪除
						}
						$Data["Image"] = "";
					}
				}
				//只要有Image，且有值，就要上傳更新圖片
				if( isset($value["Image"]) && $value["Image"]!="" ){
//                    $ImageType = PubFunction::What_Is_Base64Image_Type($value["Image"]);
//                    $FilePath = URL_PATH."co_".time().rand(0,100000000).".".$ImageType;//檔案路徑
//                    $HostImagePath = SITE_PATH."/portal".$FilePath;//本機儲存位置
//                    $rs = PubFunction::Base64_to_Image($value["Image"],$HostImagePath);
					$FilePath = PubFunction::Base64_UploadFile($value["Image"],"co_");
					$Data["Image"] = $FilePath;
				}
				//更新DB
				if($oDataColumn->update($Data," Title='".$key."' ")){
					$updateDataColumn[] = $Data;
				}
			}
		}
		//Res
		$ResData["Data"] = $updateDataColumn;
		ResData::success($ResData);
	}
	//Image欄位用字串處理
	public function changeColumn(){
		//Middle Var
		$ReqData = Middleware::$ReqData;
		$ChangeID1 = (int)$ReqData["Data"][0];
		$ChangeID2 = (int)$ReqData["Data"][1];
		if( (!$ChangeID1) || (!$ChangeID2) || $ChangeID1>5 || $ChangeID2>5 )
			ResData::fail(["Msg"=>"ID限制1~5"]);
		//抓出各自DATA
		$oDataColumn = new DataColumn();
		$DataColumn1 = $oDataColumn->getData("Title='home_product_type_".$ChangeID1."'");
		$DataColumn2 = $oDataColumn->getData("Title='home_product_type_".$ChangeID2."'");
		//修改 2到1
		$Msg = "";
		$Data = [
			"Content" => $DataColumn2["Content"],
			"Image" => $DataColumn2["Image"],
			"Link" => $DataColumn2["Link"],
		];
		if($oDataColumn->update($Data," Title='home_product_type_".$ChangeID1."' ")){
			$Msg .= "2到1成功,";
		}

		//修改 1到2
		$Data = [
			"Content" => $DataColumn1["Content"],
			"Image" => $DataColumn1["Image"],
			"Link" => $DataColumn1["Link"],
		];
		if($oDataColumn->update($Data," Title='home_product_type_".$ChangeID2."' ")){
			$Msg .= "1到2成功,";
		}
		//Res
		$ResData["Data"] = $Msg?$Msg:"交換失敗";
		ResData::success($ResData);

	}

	/***編輯器上傳圖片***/
	public function editor(){
		try {
			$response = FroalaEditor_Image::upload('/api/portal/editor/');
//            $cmp_image = (new imgcompress(SITE_PATH.'/portal/editor/' . explode("/", $response->link)[3], 1))->compressImg(SITE_PATH.'/portal/editor/' . explode("/", $response->link)[3]);
			$response->link = SERVER_URL . $response->link;
			echo stripslashes(json_encode($response));
		} catch (Exception $e) {
			http_response_code(404);
		}
	}



}