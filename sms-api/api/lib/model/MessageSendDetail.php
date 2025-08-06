<?php

class MessageSendDetail extends DBModel
{
    public function getWaitToSend(){
        $sql = "SELECT * FROM ".$this->TableName." 
        JOIN MessageSend ON MessageSend.MessageSendID = MessageSendDetail.MessageSendID
        WHERE MessageSendDetail.Status='W' ORDER BY MessageSendDetail.MessageSendDetailID ASC LIMIT 300 ";
        $this->_SQL = $sql;
        $this->_DB['S']->query($sql);
        $List = $this->_DB['S'] -> get_total_data();
        return $List;
    }
    public function getReservedDataJoinGroup($MemberID){
        $sql = "SELECT * FROM ".$this->TableName." 
        JOIN MessageSend ON MessageSend.MessageSendID = MessageSendDetail.MessageSendID
        WHERE MessageSendDetail.Status='S' 
        AND MessageSendDetail.MitakeID<>'' 
        AND MessageSendDetail.MitakeReturnCode='0' 
        AND MessageSendDetail.SendTime>'".date("Y-m-d H:i:s",strtotime("+10 minute"))."' 
        AND MessageSend.MemberID = '".$MemberID."'
        ";
        $this->_SQL = $sql;
        $this->_DB['S']->query($sql);
        $List = $this->_DB['S'] -> get_total_data();
        return $List;
    }
    public function getSendDataJoinGroup($MemberID,$FilterStartTime,$FilterEndTime){
        $sql = "SELECT * FROM ".$this->TableName." 
        JOIN MessageSend ON MessageSend.MessageSendID = MessageSendDetail.MessageSendID
        WHERE MessageSendDetail.MitakeID<>'' AND MessageSendDetail.MitakeReturnCode IN (0,1) 
        AND MessageSendDetail.SendTime >='".date("Y-m-d H:i:s",strtotime($FilterStartTime))."' 
        AND MessageSendDetail.SendTime <='".date("Y-m-d H:i:s",strtotime($FilterEndTime))."' 
        AND MessageSend.MemberID = '".$MemberID."'
        ORDER BY MessageSendDetail.MessageSendDetailID DESC
        ";
        $this->_SQL = $sql;
        $this->_DB['S']->query($sql);
        $List = $this->_DB['S'] -> get_total_data();
        return $List;
    }
    public function getDailyCount($MemberID=0){
        //
        $SQL_WHERE = "";
        if($MemberID){
            $SQL_WHERE .= " AND MessageSend.MemberID='{$MemberID}' ";
        }
        //
        $sql = "SELECT DATE(MessageSendDetail.NewTime) as Date,COUNT(*) AS Count FROM ".$this->TableName." 
        JOIN MessageSend ON MessageSend.MessageSendID = MessageSendDetail.MessageSendID
        WHERE 1 {$SQL_WHERE}
        GROUP BY DATE(MessageSendDetail.NewTime)
        ";
        $this->_SQL = $sql;
        $this->_DB['S']->query($sql);
        $List = $this->_DB['S'] -> get_total_data();
        return $List;
    }
    public function getDailyCountGroupByMember(){
        //
        $sql = "SELECT MemberID,DATE(MessageSendDetail.SendTime) as Date,COUNT(*) AS Count FROM ".$this->TableName." 
        JOIN MessageSend ON MessageSend.MessageSendID = MessageSendDetail.MessageSendID
        GROUP BY DATE(MessageSendDetail.SendTime),MessageSend.MemberID
        ";
        $this->_SQL = $sql;
        $this->_DB['S']->query($sql);
        $List = $this->_DB['S'] -> get_total_data();
        return $List;
    }

}