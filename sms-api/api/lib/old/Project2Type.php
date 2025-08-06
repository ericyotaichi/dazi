<?php

class Project2Type extends DBModel
{
    public function getListKV($ProjectIDArray){
        $Temp = $this->getListbyID((array)$ProjectIDArray,"ProjectID");
        $ProjectID2TypeKV = [];
        foreach ((array)$Temp as $value){
            $ProjectID2TypeKV[$value["ProjectID"]][] = $value["ProjectTypeID"];
        }
        return $ProjectID2TypeKV;
    }
}