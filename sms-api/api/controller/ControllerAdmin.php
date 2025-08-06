<?php
/**
 * Created by PhpStorm.
 * User: user
 * Date: 2020/4/20
 * Time: 下午 04:55
 */

class ControllerAdmin
{
    public function __construct(){
        Middleware::ValAdminBearerToken();//Admin Token驗證
        Middleware::getReqJsonData();//取得JSON參數
    }
    public function getList(){
        //撈DB
        $oAdmin = new Admin();
        $Data = $oAdmin->all();
        //
        foreach ($Data as $key=>$value){
            unset($Data[$key]["Password"]);
        }
        //Res
        $ResData["Data"] = $Data;
        ResData::success($ResData);
    }
    public function create(){
        //Middle Var
        $ReqData = Middleware::$ReqData;
        //
        Validator::checkArrayValue($ReqData["Data"]["Status"],Admin::$Status,"狀態");
        Validator::checkNickname($ReqData["Data"]["Nickname"]);
        Validator::checkUsername($ReqData["Data"]["Account"]);
        Validator::checkPassword($ReqData["Data"]["Password"]);
        //寫入DB
        $oAdmin = new Admin();
        $Data = array(
            "Status"=>$ReqData["Data"]["Status"],
            "Nickname"=>$ReqData["Data"]["Nickname"],
            "Account"=>$ReqData["Data"]["Account"],
            "Password"=>$ReqData["Data"]["Password"],
        );
        if($oAdmin->create($Data)){
            $Data["AdminID"]=$oAdmin->getInsertID();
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
        Validator::checkInt($ReqData["Data"]["AdminID"],"管理員ID");
        Validator::checkArrayValue($ReqData["Data"]["Status"],Admin::$Status,"狀態");
        Validator::checkNickname($ReqData["Data"]["Nickname"]);
        Validator::checkUsername($ReqData["Data"]["Account"]);
        Validator::checkPassword($ReqData["Data"]["Password"]);
        //根據ID先抓出舊的
        $oAdmin = new Admin();
        $Admin = $oAdmin->find($ReqData["Data"]["AdminID"]);
        if (!$Admin) {
            //Res
            $ResData["Msg"] = "AdminID error";
            ResData::fail($ResData);
        }
        //
        $Data = array(
            "Status"=>$ReqData["Data"]["Status"],
            "Nickname"=>$ReqData["Data"]["Nickname"],
            "Account"=>$ReqData["Data"]["Account"],
            "Password"=>$ReqData["Data"]["Password"],
        );
        //
        if($oAdmin->update($Data,"AdminID='".$ReqData["Data"]["AdminID"]."' ")){
            //
            $Data = $oAdmin->find($ReqData["Data"]["AdminID"]);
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
        $AdminID = $arg["id"];
        //不能刪除自己
        if(Middleware::$AdminID==$AdminID){
            //Res
            $ResData["Msg"] = "不能刪除自己";
            ResData::fail($ResData);
        }
        //根據ID抓出
        $oAdmin = new Admin();
        $Admin = $oAdmin->getData("AdminID='".$AdminID."' ");
        if (!$Admin) {
            //Res
            $ResData["Msg"] = "AdminID error";
            ResData::fail($ResData);
            //檢查群組ID
            $oAdmin = new Admin();
            $Admin = $oAdmin->getData("AdminID='".$Admin["AdminID"]."' ");
            if (!$Admin) {
                //Res
                $ResData["Msg"] = "AdminID error";
                ResData::fail($ResData);
            }
        }
        //刪除Admin
        $oAdmin->delData("AdminID='".$AdminID."' ");
        //Res
        $ResData["AdminID"] = $AdminID;
        ResData::success($ResData);
    }
	/***編輯器上傳圖片***/
	public function editor(){
		try {
			$response = FroalaEditor_Image::upload('/editor/');
//            $cmp_image = (new imgcompress(SITE_PATH.'/portal/editor/' . explode("/", $response->link)[3], 1))->compressImg(SITE_PATH.'/portal/editor/' . explode("/", $response->link)[3]);
			$response->link = SERVER_URL . $response->link;
			echo stripslashes(json_encode($response));
		} catch (Exception $e) {
			http_response_code(404);
		}
	}




}