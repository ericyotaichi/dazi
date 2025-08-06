<?php

class Customer extends DBModel
{
    static public $Status = ["Y","N"];
    static public $Type=["A","B"];
    static public $TypeTxt = [
        "A"=>"儲值用戶",
        "B"=>"非儲值用戶",
    ];
}