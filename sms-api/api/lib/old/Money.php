<?php

class Money extends DBModel
{
    static public $Type = ["I","O"];//入賬(儲值)、出帳
    static public $TypeTxt = [
        "I"=>"入帳",
        "O"=>"出帳",
    ];

    //取餘額
    public function getBalance($CustomerID,$DateBefore){
        $sql = "SELECT SUM(Amount) as Balance FROM ".$this->TableName." WHERE AccountDate <= '".$DateBefore."' AND CustomerID='".$CustomerID."' ";
        $this->_SQL = $sql;
        $this->_DB['S']->query($sql,true);
        return $this->_DB['S']->record["Balance"];
    }
}