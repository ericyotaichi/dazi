<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

class ControllerFront
{
    public function __construct(){
        Middleware::getReqJsonData();//取得JSON參數
    }
    /***網站基本資料***/
    public function readColumn(){
        //Middle Var
        $ReqData = Middleware::$ReqData;
        //參數檢查
        Validator::checkArray($ReqData["Data"],"Data");

        //取得要抓的欄位名稱
        $getDataColumn = [];
        if(is_array($ReqData["Data"]) && count($ReqData["Data"])>0 ){
            foreach ($ReqData["Data"] as $key=>$value){
                $getDataColumn[] = $value;
            }
        }
        //進入DB撈資料
        $oDataColumn = new DataColumn();
        $DataColumn = $oDataColumn->getList(" Title IN  ('".join("','",$getDataColumn)."') ");
        if(is_array($DataColumn) && count($DataColumn)>0 ){
            $Data = [];
            foreach ($DataColumn as $key=>$value){
                $Data[$value["Title"]]["Content"] = html_entity_decode($value["Content"]);
                $Data[$value["Title"]]["Image"] = $value["Image"];
                $Data[$value["Title"]]["Link"] = $value["Link"];
            }
            //Res
            $ResData["Data"] = $Data;
            ResData::success($ResData);
        }else{
            //Res
            $ResData["Msg"] = "Error";
            ResData::fail($ResData);
        }
    }
    public function readCarousel(){
        //撈DB
        $oCarousel = new Carousel();
        $Data = $oCarousel->getList("1=1 ORDER BY Seq ASC,CarouselID DESC");
        //Res
        $ResData["Data"] = $Data;
        ResData::success($ResData);
    }
    public function readNews(){
        //撈DB
        $oNews = new News();
        $Data = $oNews->getList("1=1 ORDER BY Seq ASC,NewsID DESC ");
        //
        foreach ($Data as $key=>$value) {
            //編輯器HTML解譯
            $Data[$key]["Content"] = html_entity_decode($Data[$key]["Content"]);
        }
        //Res
        $ResData["Data"] = $Data;
        ResData::success($ResData);
    }
    public function readVideo(){
        //撈DB
        $oVideo = new Video();
        $Data = $oVideo->getList("1=1 ORDER BY Seq ASC,VideoID DESC ");
        //
        foreach ($Data as $key=>$value) {
            //編輯器HTML解譯
            $Data[$key]["Link"] = html_entity_decode($Data[$key]["Link"]);
            $Data[$key]["Content"] = html_entity_decode($Data[$key]["Content"]);
        }
        //Res
        $ResData["Data"] = $Data;
        ResData::success($ResData);
    }
    public function readCustom(){
        //撈DB
        $oCustom = new Custom();
        $Data = $oCustom->getList("1=1 ORDER BY Seq ASC,CustomID DESC");
        //Res
        $ResData["Data"] = $Data;
        ResData::success($ResData);
    }
    /***商品***/
    public function listProductDir2(){
        //撈DB
        $oProductDir2 = new ProductDir2();
        $Data = $oProductDir2->getList("1=1 ORDER BY Seq ASC,ProductDir2ID DESC");
        //Res
        $ResData["Data"] = $Data;
        ResData::success($ResData);
    }
    public function listProductDir(){
        //撈DB
        $oProductDir = new ProductDir();
        $Data = $oProductDir->getList("1=1 ORDER BY Seq ASC,ProductDirID DESC");
        //Res
        $ResData["Data"] = $Data;
        ResData::success($ResData);
    }
    public function listProduct(){
        //撈圖片
        $oProductImage = new ProductImage();
        $ProductImagelist = $oProductImage->getList(" 1=1 ORDER BY Seq ASC,ProductImageID DESC  ");
        $ProductImage = [];
        if( is_array($ProductImagelist) && count($ProductImagelist)>0 ){
            foreach ($ProductImagelist as $key=>$value){
                    $ProductImage[$value["ProductID"]][] = $value["Image"];
            }
        }
        //撈DB
        $oProduct = new Product();
        $Data = $oProduct->getList("1=1 ORDER BY Seq ASC,ProductID ASC");
        if( is_array($Data) && count($Data)>0 ){
            foreach ($Data as $key=>$value){
                //編輯器HTML解譯
                $Data[$key]["Content"] = html_entity_decode($Data[$key]["Content"]);
                $Data[$key]["Info"] = explode("\n",$Data[$key]["Info"]);
                $Data[$key]["Image"] = $ProductImage[$value["ProductID"]];
            }
        }
        //Res
        $ResData["Data"] = $Data;
        ResData::success($ResData);
    }
    public function readProduct($arg){
        //參數
        $ProductID = $arg["id"];
        //撈圖片
        $oProductImage = new ProductImage();
        $ProductImagelist = $oProductImage->getList("ProductID='".$ProductID."' ORDER BY Seq ASC,ProductImageID DESC  ");
        $ProductImage = [];
        if( is_array($ProductImagelist) && count($ProductImagelist)>0 ){
            foreach ($ProductImagelist as $key=>$value){
                $ProductImage[$value["ProductID"]][] = $value["Image"];
            }
        }
        //撈DB
        $oProduct = new Product();
        $Data = $oProduct->getList("ProductID='".$ProductID."' ORDER BY Seq ASC,ProductID ASC");
        if( is_array($Data) && count($Data)>0 ){
            foreach ($Data as $key=>$value){
                //編輯器HTML解譯
                $Data[$key]["Content"] = html_entity_decode($Data[$key]["Content"]);
                $Data[$key]["Info"] = explode("\n",$Data[$key]["Info"]);
                $Data[$key]["Image"] = $ProductImage[$value["ProductID"]];
            }
        }
        //Res
        $ResData["Data"] = $Data;
        ResData::success($ResData);
    }
    public function readProductMultiple(){
        //Middle Var
        $ReqData = Middleware::$ReqData;
        $ProductIDArray = $ReqData["ProductID"];
        //撈DB Product
        $oProduct = new Product();
        $ProductList = $oProduct->getListbyID($ProductIDArray,"ProductID");
        if(!is_array($ProductIDArray) || count($ProductIDArray) == 0){
            //Res
            $ResData["Msg"] = "ProductID陣列錯誤";
            ResData::fail($ResData);
        }
        //撈DB ProductImage
        $oProductImage = new ProductImage();
        $ProductImageList = $oProductImage->getListbyID($ProductIDArray,"ProductID");
        if( is_array($ProductImageList) && count($ProductImageList)>0 ){
            $TEMP=[];
            foreach ($ProductImageList as $key=>$value){
                $TEMP[$value["ProductDetailID"]][] = $value["Image"];
            }
            $ProductImageList = $TEMP;
        }
        //撈DB ProductDetail
        $oProductDetail = new ProductDetail();
        $ProductDetailList = $oProductDetail->getListbyID($ProductIDArray,"Status='Y'");
        if( is_array($ProductDetailList) && count($ProductDetailList)>0 ){
            foreach ($ProductDetailList as $key=>$value){
                if( isset($ProductImageList[$value["ProductDetailID"]]))
                    $ProductDetailList[$key]["Image"] = $ProductImageList[$value["ProductDetailID"]];
            }
        }
        $ProductDetailListKV = [];
        foreach ($ProductDetailList as $key=>$value){
            $ProductDetailListKV[$value["ProductID"]][] = $value;
        }
        //將資料$ProductDetailList放進$Product
        foreach ($ProductList as $key=>$value){
            //編輯器HTML解譯
            $ProductList[$key]["Intro1"] = html_entity_decode($ProductList[$key]["Intro1"]);
            $ProductList[$key]["Intro2"] = html_entity_decode($ProductList[$key]["Intro2"]);
            $ProductList[$key]["Intro3"] = html_entity_decode($ProductList[$key]["Intro3"]);
            //
            $ProductList[$key]["ProductDetail"] = $ProductDetailListKV[$ProductList[$key]["ProductID"]];
        }
        $ProductDirIDArray = array_column($ProductList,"ProductDirID");
        //撈DB Discount
        $oProductDir2Discount = new ProductDir2Discount();
        $ProductDir2Discount = $oProductDir2Discount->getListbyID($ProductDirIDArray,"ProductDirID");
        $ProductDir2DiscountKV = [];
        foreach ( $ProductDir2Discount as $key=>$value ){
            $ProductDir2DiscountKV[$value["ProductDirID"]][] = $value["DiscountID"];
        }
        if(is_array($ProductDir2Discount) && count($ProductDir2Discount)>0){
            $DiscountIDArray = array_column($ProductDir2Discount,"DiscountID");
            $oDiscount = new Discount();
            $DiscountList = $oDiscount->getListbyID($DiscountIDArray);
            $DiscountListKV = [];
            foreach ($DiscountList as $key=>$value){
                $DiscountListKV[$value["DiscountID"]] = $value;
            }
            foreach ($ProductDir2DiscountKV as $key=>$value){
                foreach ($value as $key2=>$value2){
                    $ProductDir2DiscountKV[$key][$key2] = $DiscountListKV[$value2];
                }
            }
            //將資料$DiscountList放進$Product
//            $Product["Discount"] = $DiscountList;
//            print_r($ProductDir2DiscountKV);
            foreach ($ProductList as $key=>$value){
                $ProductList[$key]["Discount"] = $ProductDir2DiscountKV[$ProductList[$key]["ProductDirID"]];
            }
        }


        //Res
        $ResData["Data"] = $ProductList;
        ResData::success($ResData);
    }
    public function listProductHot(){
        //撈圖片
        $oProductImage = new ProductImage();
        $ProductImagelist = $oProductImage->all();
        $ProductImage = [];
        if( is_array($ProductImagelist) && count($ProductImagelist)>0 ){
            foreach ($ProductImagelist as $key=>$value){
                if( !isset($ProductImage[$value["ProductID"]]) )
                    $ProductImage[$value["ProductID"]] = $value["Image"];
            }
        }
        //撈DB
        $oProduct = new Product();
        $Data = $oProduct->getList("TagHot='Y'");
        if( is_array($Data) && count($Data)>0 ){
            foreach ($Data as $key=>$value){
                //編輯器HTML解譯
                $Data[$key]["Intro1"] = html_entity_decode($Data[$key]["Intro1"]);
                $Data[$key]["Intro2"] = html_entity_decode($Data[$key]["Intro2"]);
                $Data[$key]["Intro3"] = html_entity_decode($Data[$key]["Intro3"]);
                //
                if( isset($ProductImage[$value["ProductID"]]) )
                    $Data[$key]["Image"] = $ProductImage[$value["ProductID"]];
            }
        }
        //Res
        $ResData["Data"] = $Data;
        ResData::success($ResData);

    }
    /***結帳***/
    public function checkout(){
        //Middle Var
        $ReqData = Middleware::$ReqData;
        //參數檢查
        Validator::checkArray($ReqData["Data"],"Data");
        foreach ($ReqData["Data"] as $key=>$value){
            Validator::checkInt($value["ProductID"],"ProductID");
            Validator::checkInt($value["Count"],"ProductID");
        }

        $oDiscount = new Discount();
        $checkout = $oDiscount->checkDiscount($ReqData["Data"]);
        $checkout["ShoppingCart"] = $ReqData["Data"];

        //Res
        $ResData["Data"] = $checkout;
        ResData::success($ResData);
    }
    /***產生訂單***/
    public function createShop(){
        //Middle Var
        $ReqData = Middleware::$ReqData;
        //參數檢查-基本資料
        Validator::checkStringLength($ReqData["Data"]["Name"],2,10,"Name");
        Validator::checkEmail($ReqData["Data"]["Email"],"Email");
        Validator::checkStringLength($ReqData["Data"]["Phone"],10,10,"Phone");
        if(!substr($ReqData["Data"]["Phone"], 0, 2) === "09"){
            $ResData["Msg"] = "Phone Error";
            ResData::fail($ResData,400);
        }
        Validator::checkStringLength($ReqData["Data"]["Address"],8,50,"Address");
        //參數檢查-結帳資訊
        Validator::checkArrayValue($ReqData["Data"]["Payment"],array_keys(Shop::$Payment),"Payment");
        if($ReqData["Data"]["Payment"]=="CVS"){
            Validator::checkInt($ReqData["Data"]["ECReceiverStoreID"],"ECReceiverStoreID");
            Validator::checkNotEmpty($ReqData["Data"]["ECReceiverStoreName"],"ECReceiverStoreName");
            Validator::checkNotEmpty($ReqData["Data"]["ECReceiverStoreAddress"],"ECReceiverStoreAddress");
//            Validator::checkNotEmpty($ReqData["Data"]["ECReceiverStoreTelephone"],"ECReceiverStoreTelephone");
            Validator::checkArrayValue($ReqData["Data"]["ECReceiverStoreOutSide"],[0,1],"ECReceiverStoreOutSide");
        }
        Validator::checkArray($ReqData["Data"]["Product"],"Product");
        foreach ($ReqData["Data"]["Product"] as $key=>$value){
            Validator::checkInt($value["ProductID"],"ProductID");
            Validator::checkInt($value["Count"],"Count");
            Validator::checkInt($value["ProductDetailID"],"ProductDetailID");
        }

        //計算結帳金額
        $oDiscount = new Discount();
        $checkout = $oDiscount->checkDiscount($ReqData["Data"]["Product"]);
        if(!$checkout){
            //false 代表購物車有問題
            $ResData["Msg"] = "Shopping Cart error";
            ResData::fail($ResData);
        }

        //create shop
        $Data = array(
            "ShopID"=> PubFunction::sql_id_create(),
            //基本資料
            "Name" => $ReqData["Data"]["Name"],
            "Email" => $ReqData["Data"]["Email"],
            "Phone" => $ReqData["Data"]["Phone"],
            "Address" => $ReqData["Data"]["Address"],
            "Payment" => $ReqData["Data"]["Payment"],
            "CustomerRemark" => $ReqData["Data"]["CustomerRemark"],
            //訂單資料計算
            "Total" => $checkout["TotalPrice"],
            "DiscountTotal" => $checkout["DiscountTotalPrice"],
            "ShippingFeeFree"=>$checkout["ShippingFeeFree"],//是否免運
        );
        //7-11超商取貨 要給超商代號、超商資料
        if($ReqData["Data"]["Payment"]=="CVS" && isset($ReqData["Data"]["ECReceiverStoreID"])){
            $Data["ECReceiverStoreID"] = $ReqData["Data"]["ECReceiverStoreID"];

            $Data["ECData"] = isset($ReqData["Data"]["ECReceiverStoreName"])?$ReqData["Data"]["ECReceiverStoreName"]:"";
            $Data["ECData"] .= isset($ReqData["Data"]["ECReceiverStoreTelephone"])?"_".$ReqData["Data"]["ECReceiverStoreTelephone"]:"";
            $Data["ECData"] .= isset($ReqData["Data"]["ECReceiverStoreAddress"])?"_".$ReqData["Data"]["ECReceiverStoreAddress"]:"";
            if(isset($ReqData["Data"]["ECReceiverStoreOutSide"]) && $ReqData["Data"]["ECReceiverStoreOutSide"]==0)
                $Data["ECData"] .= "(本島)";
            elseif(isset($ReqData["Data"]["ECReceiverStoreOutSide"]) && $ReqData["Data"]["ECReceiverStoreOutSide"]==1)
                $Data["ECData"] .= "(離島)";
        }

        //加上運費
        if( $checkout["ShippingFeeFree"]!="Y" ){
            $Data["ShippingFee"] = Shop::$ShippingFee[$ReqData["Data"]["Payment"]];
            $Data["DiscountTotal"] += $Data["ShippingFee"];
        }else{
            $Data["ShippingFee"] = 0;//免運
        }

        $oShop = new Shop();
        if($oShop->create($Data)){
            //shop id
//            $Data["ShopID"] = $oShop->getInsertID();
            /***create shop products***/
            $ProductIDList = array_column($ReqData["Data"]["Product"],"ProductID");
            $ProductDetailIDList = array_column($ReqData["Data"]["Product"],"ProductDetailID");
            //get product data
            $oProduct = new Product();
            $ProductData = $oProduct->getListbyID($ProductIDList);
            foreach ($ProductData as $key=>$value){
                $TEMP[$value["ProductID"]] = $value;
            }
            $ProductData = $TEMP;
            //get product detail data
            $oProductDetail = new ProductDetail();
            $ProductDetailData = $oProductDetail->getListbyID($ProductDetailIDList);
            foreach ($ProductDetailData as $key=>$value){
                $TEMP[$value["ProductDetailID"]] = $value;
            }
            $ProductDetailData = $TEMP;
            //SQL insert
            foreach ( $ReqData["Data"]["Product"] as $key => $value ){
                //原本資料ProductID、Count、ProductDetailID 其他再補上
                $ReqData["Data"]["Product"][$key]["ShopID"] = $Data["ShopID"];
                $ReqData["Data"]["Product"][$key]["ProductDirID"] = $ProductData[$value["ProductID"]]["ProductDirID"];
                $ReqData["Data"]["Product"][$key]["Status"] = $ProductData[$value["ProductID"]]["Status"];
                $ReqData["Data"]["Product"][$key]["Title"] = $ProductData[$value["ProductID"]]["Title"];
                $ReqData["Data"]["Product"][$key]["Price"] = $ProductData[$value["ProductID"]]["Price"];
                $ReqData["Data"]["Product"][$key]["Total"] = $ReqData["Data"]["Product"][$key]["Price"]*$ReqData["Data"]["Product"][$key]["Count"];
                $ReqData["Data"]["Product"][$key]["Subtitle"] = $ProductData[$value["ProductID"]]["Subtitle"];
                $ReqData["Data"]["Product"][$key]["ProductDetailTitle"] = $ProductDetailData[$value["ProductDetailID"]]["Title"];
                $DataShopProduct = $ReqData["Data"]["Product"][$key];
                $oShopProduct = new ShopProduct();
                $oShopProduct->create($DataShopProduct);
            }

            /***create shop discount***/
            foreach (["A","B","C","D"] as $key=>$value){

                if( is_array($checkout[$value]) && $checkout[$value]["DiscountID"] > 0 ){
                    $DataShopDiscount = array(
                        "ShopID" =>  $Data["ShopID"],
                        "DiscountID" => $checkout[$value]["DiscountID"],
                        "Title" => $checkout[$value]["Title"],
                        "Type" => $checkout[$value]["Type"],
                        "Status" => $checkout[$value]["Status"],
                        "Amount" => $checkout[$value]["Amount"],
                        "Discount" => $checkout[$value]["Discount"],
                        "Image" => $checkout[$value]["Image"],
                    );
                    $oShopDiscount = new ShopDiscount();
                    $oShopDiscount->create($DataShopDiscount);
                    $Data["Discount"][] = $DataShopDiscount;//一併儲存在$Data
                }
            }
            /***導過去EC結帳***/
            $Data["Product"] = $ReqData["Data"]["Product"];//放入產品資料
            if ($Data["Payment"] == "ATM") {
                //金流
                $oCheckoutPayment = new CheckoutPayment();
                $oCheckoutPayment->atm($Data);
                $oCheckoutPayment->go();
            } elseif ($Data["Payment"] == "CREDIT") {
                //金流
                $oCheckoutPayment = new CheckoutPayment();
                $oCheckoutPayment->credit($Data);
//                print_r($Data);
//                exit();
                $oCheckoutPayment->go();
            } elseif ($Data["Payment"] == "CVS") {
                //物流
                try{
                    $oCheckoutPayment = new CheckoutPayment($Data["Payment"]);
                    $oCheckoutPayment->goCvs($Data);
                }catch (Exception $e){
                    ResData::failException($e,400);
                }

            } elseif ($Data["Payment"] == "COD") {
                //抓出訂單資料
                $oShop = new Shop();
                $ShopData = $oShop->getData("ShopID='".$Data["ShopID"]."'");
                //寄信給公司
                $oSendMail = new SendMail();
                $MailBody = MailTemp::toCompany($ShopData,"已下單","未付款");
                $oSendMail->sendMail($oSendMail->SendFromMail,"TIGHTPACTW網路商城-感謝您的訂購",$MailBody);
                //寄信給客戶
                $MailBody = MailTemp::toCustomer($ShopData,"已下單","未付款","備貨中");
                $oSendMail->sendMail($ShopData["Email"],"TIGHTPACTW網路商城-感謝您的訂購",$MailBody);


                //貨到付款，沒有動作
                $ResData["Data"] = $Data;
                ResData::success($ResData);
            }
        }
        //Res
        $ResData["Msg"] = "createShop error";
        $ResData["Data"] = $Data;
        ResData::fail($ResData);
    }
    /***列印訂單資料 (綠界導回後) ***/
    public function readShop(){
        //Middle Var
        $ReqData = Middleware::$ReqData;
        //check
        Validator::checkStringLength($ReqData["Data"]["ShopID"],8,8,"ShopID");
        Validator::checkStringLength($ReqData["Data"]["Name"],2,10,"Name");
        Validator::checkEmail($ReqData["Data"]["Email"],"Email");
        Validator::checkStringLength($ReqData["Data"]["Phone"],10,10,"Phone");
//        Validator::checkStringLength($ReqData["Data"]["Address"],8,50,"Address");

        //資料過濾
        $ShopID = $ReqData["Data"]["ShopID"];
        $Name = $ReqData["Data"]["Name"];
        $Email = $ReqData["Data"]["Email"];
        $Phone = $ReqData["Data"]["Phone"];
//        $Address = $ReqData["Data"]["Address"];

        //撈DB Shop
        $oShop = new Shop();
        $Shop = $oShop->getData("ShopID='".$ShopID."' AND Name='".$Name."' AND Email='".$Email."' AND Phone='".$Phone."' ");
        $ShopID = $Shop["ShopID"];
        //關聯DB
        $oShopProduct = new ShopProduct();
        $ShopProductList = $oShopProduct->getList("ShopID='".$ShopID."'");
        $ShopProductIDList = array_column($ShopProductList,"ProductID");


        //撈圖片
        $oProductImage = new ProductImage();
        $ProductImagelist = $oProductImage->getListbyID($ShopProductIDList,"ProductID"," 1=1 ORDER BY ProductID ASC,ProductDetailID ASC,ProductImageID ASC  ");
        $ProductImage = [];
        if( is_array($ProductImagelist) && count($ProductImagelist)>0 ){
            foreach ($ProductImagelist as $key=>$value){
                if( !isset($ProductImage[$value["ProductID"]]) )
                    $ProductImage[$value["ProductDetailID"]] = $value["Image"];
            }
        }
        foreach ($ShopProductList as $key=>$value){
            $ShopProductList[$key]["Image"] = $ProductImage[$value["ProductDetailID"]];
        }
        $Shop["Product"] = $ShopProductList ;

        $oShopDiscount = new ShopDiscount();
        $ShopDiscountList = $oShopDiscount->getList("ShopID='".$ShopID."'");
        $Shop["Discount"] = $ShopDiscountList ;
        //Res
        $ResData["Data"] = $Shop;
        ResData::success($ResData);
    }

    //
    public function mail(){
        //Middle Var
        $ReqData = Middleware::$ReqData;
        //
        if( $ReqData["Data"]["ProductID"] && is_array($ReqData["Data"]["ProductID"]) && count($ReqData["Data"]["ProductID"])>0   ){
            $oProduct = new Product();
            $ProductList = $oProduct->getListbyID($ReqData["Data"]["ProductID"]);
            //
            $ProductDirIDArray = array_column($ProductList,"ProductDirID");
            $oProductDir = new ProductDir();
            $ProductDirData = $oProductDir->getListbyID($ProductDirIDArray);
            $ProductDirKV = [];
            foreach ($ProductDirData as $key=>$value){
                $ProductDirKV[$value["ProductDirID"]] = $value;
            }
            //
            $ProductDir2IDArray = array_column($ProductList,"ProductDir2ID");
            $oProductDir2 = new ProductDir2();
            $ProductDir2Data = $oProductDir2->getListbyID($ProductDir2IDArray);
            $ProductDir2KV = [];
            foreach ($ProductDir2Data as $key=>$value){
                $ProductDir2KV[$value["ProductDir2ID"]] = $value;
            }
            //
            $ReqData["Data"]["Attach"] = "<BR>";
            foreach ($ProductList as $key=>$value){
                $ReqData["Data"]["Attach"] .= $ProductDir2KV[$value["ProductDir2ID"]]["Title"];
                $ReqData["Data"]["Attach"] .= " > ".$ProductDirKV[$value["ProductDirID"]]["Title"];
                $ReqData["Data"]["Attach"] .= " > ".$value["Title"];
                $ReqData["Data"]["Attach"] .= " > ".$value["Title"]."<BR>";
            }
        }
        //Mail
        $oSendMail = new SendMail();
        $oSendMail->ContactUs($ReqData["Data"]);
        //Res
        $ResData["Data"] = $ReqData["Data"];
        ResData::success($ResData);
    }

    public function testMail($mail="bill80362@gmail.com"){

        $mail = new PHPMailer();
        $mail->SMTPDebug = SMTP::DEBUG_SERVER;
        $mail->IsSMTP(); //設定使用SMTP方式寄信
        $mail->SMTPAuth = true; //設定SMTP需要驗證
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS; // Gmail的SMTP主機需要使用SSL連線
        $mail->Port       = 587;

        $mail->Host = 'smtp.gmail.com'; //Gamil的SMTP主機
        $mail->CharSet = 'utf-8'; //郵件編碼
        $mail->Username = 'blackknightcvt.website@gmail.com'; //Gamil帳號
        $mail->Password = 'T?kJwq@68QpG@8n'; //Gmail密碼
        $mail->From = 'blackknightcvt.website@gmail.com'; //寄件者信箱
        $mail->FromName = '黑武士傳動 BlackKnightCVT'; //寄件者姓名
        $mail->IsHTML(true); //郵件內容為html ( true || false)
        try {
            $mail->addAddress($mail, "Test123");
            $mail->Subject = "測試";
            $mail->Body    = "內文";
            $mail->send();
        } catch (Exception $e) {
            ResData::failException($e);
        }
    }


}