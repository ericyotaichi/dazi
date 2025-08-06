<?php
/**
 * Created by PhpStorm.
 * User: user
 * Date: 2020/5/5
 * Time: 下午 12:09
 */

//use PHPMailer\PHPMailer\PHPMailer;
//use PHPMailer\PHPMailer\SMTP;
//use PHPMailer\PHPMailer\Exception;

class SendMail
{
    protected $GmailUsername;
    protected $GmailPassword;

    public $SendFromMail;
    protected $SendFromName;

    public function __construct()
    {
        //SMTP
        $this->GmailUsername = GMAIL_USERNAME; //SMTP伺服器 Gmail帳號
        $this->GmailPassword = GMAIL_PASSWD; //SMTP伺服器 Gmail密碼
        //寄件人
        $this->SendFromMail = $this->GmailUsername; //寄件人郵件
        $this->SendFromName = GMAIL_MAILFromName; //寄件人名稱

    }
    //使用GMAIL需要開啟該帳戶權限:https://myaccount.google.com/ > 安全性 > 低安全性應用程式存取權 > 開啟
    public function sendMail($SendToMail, $Title, $Body)
    {

//        $mail = new PHPMailer(true);
//        try {
//            $mail->SMTPDebug = SMTP::DEBUG_SERVER;                      //Enable verbose debug output
//            $mail->isSMTP();                                            //Send using SMTP
//            $mail->Host       = 'smtp.gmail.com';                     //Set the SMTP server to send through
//            $mail->SMTPAuth   = true;                                   //Enable SMTP authentication
//            $mail->Username   = GMAIL_USERNAME;                     //SMTP username
//            $mail->Password   = GMAIL_PASSWD;                               //SMTP password
//            $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;         //Enable TLS encryption; `PHPMailer::ENCRYPTION_SMTPS` encouraged
//            $mail->Port       = 465;                                    //TCP port to connect to, use 465 for `PHPMailer::ENCRYPTION_SMTPS` above
//            $mail->CharSet = 'utf-8'; //郵件編碼
//
//            //Recipients
//            $mail->setFrom(GMAIL_USERNAME, GMAIL_MAILFromName);
//            $mail->addAddress($SendToMail, $SendToMail);
//
//            //Content
//            $mail->isHTML(true);                                  //Set email format to HTML
//            $mail->Subject = $Title;
//            $mail->Body    = $Body;
//
//            $mail->send();
//        } catch (Exception $e) {
//            echo "<PRE>";
//            ResData::failException($e);
//        }

        try {
            // Create the Transport
//            $transport = (new Swift_SmtpTransport('smtp.gmail.com', 465, 'ssl'))
            $transport = (new Swift_SmtpTransport('smtp.gmail.com', 587, 'tls'))
                ->setUsername($this->GmailUsername)
                ->setPassword($this->GmailPassword);
            // Create the Mailer using your created Transport
            $mailer = new Swift_Mailer($transport);
            // Create a message
            $message = (new Swift_Message($Title))
                ->setFrom([$this->SendFromMail => $this->SendFromName])
                ->setTo([$SendToMail, 'yxhost.facebook@gmail.com'])
                ->setBody($Body)
                ->setContentType('text/html');
            // Send the message
            $mailer->send($message);
        } catch (Exception $e) {
            ResData::failException($e);
        }
    }

    public function sendMailTpl1($Data)
    {

        $MailBody = "";
        $MailBody .= $Data["Name"] . "先生您好，感謝您此次的訂購，單號為:" . $Data["ShopID"] . "<BR>";
        $MailBody .= "【基本資料】<BR>";
        $MailBody .= "收件人: " . $Data["Name"] . "<BR>";
        $MailBody .= "Email: " . $Data["Email"] . "<BR>";
        $MailBody .= "手機: " . $Data["Phone"] . "<BR>";
        $MailBody .= "地址: " . $Data["Address"] . "<BR>";
        $MailBody .= "備註: " . $Data["CustomerRemark"] . "<BR>";
        $MailBody .= "【訂單內容】<BR>";
        $MailBody .= "交易金額: " . $Data["DiscountTotal"] . "<BR>";
        $MailBody .= "交易方式: " . Shop::$Payment[$Data["Payment"]] . "<BR>";
        if ($Data["Payment"] == "ATM") {
            $MailBody .= "匯款帳號: " . $Data["ECData"] . "<BR>";
        } elseif ($Data["Payment"] == "CREDIT") {

        } elseif ($Data["Payment"] == "CVS") {
            $MailBody .= "超商資訊: " . $Data["ECData"] . "<BR>";
        } elseif ($Data["Payment"] == "COD") {

        }
        //是否免運
        if ($Data["ShippingFeeFree"] != "Y") {
            $MailBody .= "運費: " . $Data["ShippingFee"] . "<BR>";
        }
        $MailBody .= "【商品明細】<BR>";
        $oShopProduct    = new ShopProduct();
        $ShopProductList = $oShopProduct->getList("ShopID='" . $Data["ShopID"] . "' ");
        foreach ((array) $ShopProductList as $key => $value) {
            $MailBody .= "商品名稱:" . $value["Title"] . "_數量:" . $value["Count"] . "_單價:" . $value["Price"] . "<BR>";
        }

        if (isset($Data["ECRtnCode"])) {
            $MailBody .= "【訂單狀態回報】<BR>";
            $MailBody .= $Data["ECRtnCode"] . "_" . $Data["ECRtnMsg"] . "<BR>";
        } else {
            $MailBody .= "【訂單建立成功】<BR>";
        }

        $this->sendMail(CONTACT_RECIEVE_MAIL, "網站留言訊息", $MailBody);
    }

    //連絡我們
    public function ContactUs($Data)
    {
        $MailBody = "";
        $MailBody .= "姓名: " . $Data["Name"] . "<BR>";
        $MailBody .= "Email: " . $Data["Email"] . "<BR>";
        $MailBody .= "電話: " . $Data["Phone"] . "<BR>";
        $MailBody .= "標題: " . $Data["Title"] . "<BR>";
        $MailBody .= "內容: " . $Data["Content"] . "<BR>";
        if ($Data["Attach"] != "") {
            $MailBody .= "詢問產品: " . $Data["Attach"] . "<BR>";
        }

        $this->sendMail(CONTACT_RECIEVE_MAIL, "網站留言", $MailBody);
    }

    //測試送信
    public function testMail($Data)
    {
        $oShop = new Shop();
//        $ShopData = $oShop->getData("ShopID='1589252788a3a87eb260' ");
        //ATM  1589442659195b21158e
        $ShopData = $oShop->getData("ShopID='1589442659195b21158e' ");
//        $MailBody = MailTemp::toCustomer($ShopData);
        $MailBody = MailTemp::toCompany($ShopData);
//        $MailBody = MailTemp::toCustomerATM($ShopData);
//        echo $MailBody;

        $this->sendMail("bill80362@gmail.com", "tightpac測試用", $MailBody);
    }
}
