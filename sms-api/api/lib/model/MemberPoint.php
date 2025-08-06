<?php

class MemberPoint extends DBModel
{
    static public $Type = ["I","O"];
    public function getSum($MemberID){
        $_WHERE = " MemberID='".$MemberID."' ";
        $sql = "SELECT SUM(Point) AS SumPoint FROM ".$this->TableName." WHERE ".$_WHERE;
        $this->_SQL = $sql;
        $this->_DB['M']->query($sql,true);
        $temp = $this->_DB['M']->record;
        if($temp)
            return $temp["SumPoint"];
        else
            return 0;
    }
}