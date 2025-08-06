<?php

class AdminToken extends DBModel
{
    public $_Expire = "+12 hour";//Token到期時間長度
    public $_Token ;
    public $oDateTime_Expire;

    public function newToken($_AdminID){
        //讓之前的Token ExpireTime都到期
        $Data = array();
        $oDateTime_Now = new Datetime();
        $Data["ExpireTime"] = $oDateTime_Now->format("Y-m-d H:i:s");
        $this->update($Data," AdminID=".$_AdminID." AND ExpireTime>'".$oDateTime_Now->format("Y-m-d H:i:s")."'");
        //新建一筆Token
        $this->_Token = PubFunction::create_uuid();
        $this->oDateTime_Expire = new Datetime();
        $this->oDateTime_Expire->modify($this->_Expire);
        $Data = array();
        $Data["AdminID"] = $_AdminID;
        $Data["Token"] = $this->_Token;
        $Data["ExpireTime"] = $this->oDateTime_Expire->format("Y-m-d H:i:s");
        $this->create($Data);
    }
    public function getAdminIDbyToken($_Token){
        $oDateTime_Now = new Datetime();
        $Data = $this->getData(" Token='".$_Token."' AND ExpireTime>'".$oDateTime_Now->format('Y-m-d H:i:s')."' ");
        return isset($Data["AdminID"])?$Data["AdminID"]:"";
    }
    public function getNewestTime($_IDArray){
        $sql = "SELECT AdminID,MAX(NewTime) as NewestTime FROM ".$this->TableName." WHERE AdminID IN (".join(',',$_IDArray).") GROUP BY AdminID ";
        $this->_SQL = $sql;
        $this->_DB['S']->query($sql);
        $List = $this->_DB['S'] -> get_total_data();
        return $List;
    }

}