<?php

class RecordOperation extends DBModel
{
    static public $Role = ["M","A"];
    static public $Type = [
        "MemberCreate"=>"新增使用者",
        "MemberUpdate" => "更新使用者資料",
        "MemberDelete"=> "刪除使用者",
        "MemberUpdatePassword" => "更新會員更新密碼",
        "MemberUpdateAlert"=>"點數不足通知設定",
        "ContactCreate"=>"新增聯絡人",
        "ContactUpdate"=>"更新聯絡人",
        "ContactDelete"=>"刪除聯絡人",
        "ContactGroupCreate"=>"新增聯絡人群組",
        "ContactGroupUpdate"=>"更新聯絡人群組",
        "ContactGroupDelete"=>"刪除聯絡人群組",
        "sendMessage"=>"發送簡訊",
        "cancelMessageReserved"=>"取消預約簡訊",
        "updateSchedule"=>"更新週期性簡訊",
        "createSchedule"=>"新增週期性簡訊",
        "deleteSchedule"=>"刪除週期性簡訊",
        "updateTemplate"=>"更新罐頭簡訊",
        "createTemplate"=>"新增罐頭簡訊",
        "deleteTemplate"=>"刪除罐頭簡訊",
        "createOrder"=>"購買方案",
        "MessageRuleCreate"=>"新增簡訊號碼規則",
        "MessageRuleUpdate"=>"更新簡訊號碼規則",
        "MessageRuleDelete"=>"刪除簡訊號碼規則",
        "MemberPointCreate"=>"手動新增會員點數",
        "ProductCreate"=>"新增點數方案",
        "ProductUpdate"=>"更新點數方案",
        "ProductDelete"=>"刪除點數方案",
        "ProductAudio"=>"手動審核購買點數方案",
        "InvoiceSend"=>"發票寄出",
    ];

    public function recordMember($MemberID,$Type,$Content,$SQLCommand){
        //紀錄拿掉單引號、雙引號
        $Content = str_replace("'","",$Content);
        $SQLCommand = str_replace("'","",$SQLCommand);
        $Content = str_replace("\"","",$Content);
        $SQLCommand = str_replace("\"","",$SQLCommand);
        $Data = [
            "Role"=>"M",
            "RoleID"=>$MemberID,
            "Type"=>$Type,
            "Content"=>$Content,
            "SQLCommand"=>$SQLCommand,
        ];
        return $this->create($Data);
    }
    public function recordAdmin($AdminID,$Type,$Content,$SQLCommand){
        //紀錄拿掉單引號、雙引號
        $Content = str_replace("'","",$Content);
        $SQLCommand = str_replace("'","",$SQLCommand);
        $Content = str_replace("\"","",$Content);
        $SQLCommand = str_replace("\"","",$SQLCommand);
        $Data = [
            "Role"=>"A",
            "RoleID"=>$AdminID,
            "Type"=>$Type,
            "Content"=>$Content,
            "SQLCommand"=>$SQLCommand,
        ];
        return $this->create($Data);
    }

}