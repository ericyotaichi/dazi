<?php

class CheckoutPayment
{
	static public $PreCode = "T_";
	static public $PaymentType = ["Credit","CVS","ATM"];

	public $CheckOutString = "";
    public function __construct(){

    }
    //信用卡
    public function Credit($OrderID,$Amount,$Email){
		$oNewEBPay = new NewEBPay();
	    $this->CheckOutString = $oNewEBPay->buildForm($OrderID,$Amount,"訂單:".$OrderID,$Email,"CREDIT");
	    $this->cleanCheckOutString();
        return true;
    }
    //ATM
    public function ATM($OrderID,$Amount,$Email){
	    $oNewEBPay = new NewEBPay();
	    $this->CheckOutString = $oNewEBPay->buildForm($OrderID,$Amount,"訂單:".$OrderID,$Email,"VACC");
	    $this->cleanCheckOutString();
	    return true;
    }
    //超商代碼繳費
    public function CVS($OrderID,$Amount,$Email){
	    $oNewEBPay = new NewEBPay();
	    $this->CheckOutString = $oNewEBPay->buildForm($OrderID,$Amount,"訂單:".$OrderID,$Email,"CVS");
	    $this->cleanCheckOutString();
	    return true;
    }
    //
	public function cleanCheckOutString(){
		$this->CheckOutString = str_replace("\r","",$this->CheckOutString);
		$this->CheckOutString = str_replace("\n","",$this->CheckOutString);
		$this->CheckOutString = str_replace("\t","",$this->CheckOutString);
	}
    //
    public function ECReply(){
	    return true;
    }


}