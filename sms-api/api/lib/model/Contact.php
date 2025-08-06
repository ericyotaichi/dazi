<?php

class Contact extends DBModel
{
    public function getMemberCount($MemberID){
        $sql = "SELECT COUNT(*) AS C FROM ".$this->TableName." LEFT JOIN ContactGroup ON ContactGroup.ContactGroupID=Contact.ContactGroupID  WHERE ContactGroup.MemberID='".$MemberID."' ";
        $this->_SQL = $sql;
        $this->_DB['S']->query($sql,true);
        $Data = $this->_DB['S']->record;
        return $Data?$Data["C"]:0;
    }
}