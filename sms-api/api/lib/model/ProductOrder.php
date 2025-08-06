<?php

class ProductOrder extends DBModel
{
	static public $PreCode = "TT_";//外連API，訂單前置碼
    static public $Status = ["W","Y","N"];//等待付款、付款成功、取消付款
    static public $InvoiceSend = ["Y","N"];
}