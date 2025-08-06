<?php

class MessageScheduleDetail extends DBModel
{
    /**
     * Week:1~7
     * Month:1~31
     * Year:01-01~12-31
     **/
    static public $Type = ["W","M","Y"];//Week,Month,Year

    static public $MessageType = ["N","A"];
}