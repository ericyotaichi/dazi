<?php

class Project extends DBModel
{
    //案件狀態(未審核/尚未開始/進行中/結束/未通過)
    static public $Status = ["W","P","D","E","C"];
    static public $StatusTxt = [
        "W"=>"未審核",
        "P"=>"尚未開始",
        "D"=>"進行中",
        "E"=>"結束",
        "C"=>"未通過",
    ];


    //投放項目、投放方式
    static public $Type = [

    ];
    static public $TypeTxt = [

    ];


    public function newProjectNo(){
        //案件編號(自動生成 A+yy(西元年後兩碼)+mm+dd+**(流水號兩碼) )
        $NoTxtPre = "A".date("ymd");
        //
        $sql = "SELECT COUNT(*) AS C FROM ".$this->TableName." WHERE  ProjectNo LIKE '".$NoTxtPre."%' ";
        $this->_SQL = $sql;
        $this->_DB['S']->query($sql,true);
        $Data = $this->_DB['S']->record;
        $Count = $Data["C"];
        //左邊補0 變成文字
        $CountTxt = str_pad(($Count+1),2,"0",STR_PAD_LEFT);
        //
        return $NoTxtPre.$CountTxt;
    }
}