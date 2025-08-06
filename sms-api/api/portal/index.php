<?php
ini_set('display_errors',true);
//載入Composer套件
include __DIR__."/../config/config_inc.php";


//路由套件:https://github.com/nikic/FastRoute
$dispatcher = FastRoute\simpleDispatcher(function(FastRoute\RouteCollector $r) {

    //第三方廠商Callback
    $r->addRoute('GET', '/mitake/callback', 'ControllerCallback@mitake');//
    $r->addRoute('POST', '/ecpay/callback', 'ControllerCallback@ecpay');//
	$r->addRoute('POST', '/ebpay/callback', 'ControllerCallback@bapay');//
	$r->addRoute('POST', '/mid/callback', 'ControllerCallback@mid');//

	//
	$r->addRoute('POST', '/column', 'ControllerFront@readColumn');//通用
	$r->addRoute('GET', '/carousel', 'ControllerFront@readCarousel');//首頁輪播圖
	$r->addRoute('GET', '/news', 'ControllerFront@readNews');//新聞

	$r->addRoute('GET', '/aaa', 'ControllerMoney@aaa');//

	$r->addRoute('GET', '/test', 'ControllerTest@test');
	$r->addRoute('GET', '/test2', 'ControllerTest@test2');


	//背景觸發
    $r->addGroup('/ctl', function (FastRoute\RouteCollector $r) {
        $r->addRoute('GET', '/message', 'ControllerCTL@sendMessage');//
        $r->addRoute('GET', '/message/query', 'ControllerCTL@queryMessage');//
        $r->addRoute('GET', '/schedule', 'ControllerCTL@schedule');//
    });

    //會員
    $r->addGroup('/member', function (FastRoute\RouteCollector $r) {


        //不需驗證Token
        $r->addRoute('POST', '/login', 'ControllerMemberLogin@login');//登入
        $r->addRoute('POST', '/register', 'ControllerMemberLogin@register');//註冊
        $r->addRoute('POST', '/verity', 'ControllerMemberLogin@verity');//註冊
        $r->addRoute('POST', '/forget/1', 'ControllerMemberLogin@forgetPasswordStep1');//註冊
        $r->addRoute('POST', '/forget/2', 'ControllerMemberLogin@forgetPasswordStep2');//註冊
        //
        $r->addRoute('GET', '/my', 'ControllerMember@getMy');//登入
        $r->addRoute('POST', '/my', 'ControllerMember@updateMy');
        $r->addRoute('POST', '/password', 'ControllerMember@updatePassword');
        $r->addRoute('POST', '/alert', 'ControllerMember@updateAlert');
        $r->addRoute('GET', '/point', 'ControllerMember@getPoint');//餘額
        //MID
        $r->addRoute('POST', '/mid', 'ControllerMember@updateMID');
	    //申請服務
	    $r->addRoute('GET', '/mms', 'ControllerMember@sendMMS');
	    $r->addRoute('GET', '/attr', 'ControllerMember@sendAttr');
        //會員自己的操作紀錄 要有日期條件
//        $r->addRoute('POST', '/operate', 'ControllerMember@getOperateList');
        //會員點數紀錄 要有日期條件
        $r->addRoute('POST', '/point', 'ControllerMember@getPointList');
        //會員歷史發信紀錄
        $r->addRoute('POST', '/message/record', 'ControllerMember@getMessageRecordList');

        //會員購買點數
        $r->addRoute('GET', '/product/get', 'ControllerMemberProduct@getList');//方案列表
        $r->addRoute('POST', '/product/order/create', 'ControllerMemberProduct@createOrder');//購買點數、建立訂單
        $r->addRoute('GET', '/product/order/get', 'ControllerMemberProduct@getOrderList');//購買紀錄+發票是否寄送
        //罐頭訊息
        $r->addRoute('GET', '/message/template/get', 'ControllerMemberMessageTemplate@getList');
        $r->addRoute('POST', '/message/template/create', 'ControllerMemberMessageTemplate@create');
        $r->addRoute('POST', '/message/template/update', 'ControllerMemberMessageTemplate@update');
        $r->addRoute('GET', '/message/template/del/{id:\d+}', 'ControllerMemberMessageTemplate@del');
        //通訊錄-群組
        $r->addRoute('GET', '/contact/group/get', 'ControllerMemberContactGroup@getList');
        $r->addRoute('POST', '/contact/group/create', 'ControllerMemberContactGroup@create');
        $r->addRoute('POST', '/contact/group/update', 'ControllerMemberContactGroup@update');
        $r->addRoute('GET', '/contact/group/del/{id:\d+}', 'ControllerMemberContactGroup@del');
	    $r->addRoute('POST', '/contact/group/del', 'ControllerMemberContactGroup@delMultiple');
	    $r->addRoute('POST', '/contact/group/phone', 'ControllerMemberContactGroup@getPhoneListByContactGroupID');
        //通訊錄
        $r->addRoute('GET', '/contact/get/{id:\d+}', 'ControllerMemberContact@getList');
        $r->addRoute('POST', '/contact/create', 'ControllerMemberContact@create');
        $r->addRoute('POST', '/contact/update', 'ControllerMemberContact@update');
        $r->addRoute('GET', '/contact/del/{id:\d+}', 'ControllerMemberContact@del');
	    $r->addRoute('POST', '/contact/create/csv', 'ControllerMemberContact@createCSV');
	    //發送訊息
        $r->addRoute('POST', '/message/send', 'ControllerMemberMessage@send');//立即、預約
        $r->addRoute('POST', '/message/send/attr', 'ControllerMemberMessage@sendAttr');
        //訊系內文資訊
        $r->addRoute('POST', '/message/content/info', 'ControllerMemberMessage@getContentInfo');
        //預約訊息管理
        $r->addRoute('GET', '/message/reserved', 'ControllerMemberMessage@getMessageReservedList');//列表
        $r->addRoute('POST', '/message/reserved/cancel', 'ControllerMemberMessage@cancelMessageReserved');//取消預約
        //週期性訊息設定
        $r->addRoute('GET', '/message/schedule/get', 'ControllerMemberMessageSchedule@getList');
        $r->addRoute('POST', '/message/schedule/create', 'ControllerMemberMessageSchedule@create');
        $r->addRoute('POST', '/message/schedule/create/attr', 'ControllerMemberMessageSchedule@createAttr');
        $r->addRoute('POST', '/message/schedule/update', 'ControllerMemberMessageSchedule@update');
        $r->addRoute('GET', '/message/schedule/del/{id:\d+}', 'ControllerMemberMessageSchedule@del');
    });

    //管理員
    $r->addGroup('/admin', function (FastRoute\RouteCollector $r) {
        //不需驗證Token
        $r->addRoute('POST', '/login', 'ControllerAdminLogin@login');//登入
        //購買點數方案
        $r->addRoute('GET', '/product/get', 'ControllerAdminProduct@getList');
        $r->addRoute('POST', '/product/create', 'ControllerAdminProduct@create');
        $r->addRoute('POST', '/product/update', 'ControllerAdminProduct@update');
        $r->addRoute('GET', '/product/del/{id:\d+}', 'ControllerAdminProduct@del');
        $r->addRoute('POST', '/product/seq', 'ControllerAdminProduct@seq');//更新排序
        //會員點數管理
        $r->addRoute('GET', '/point/get/{id:\d+}', 'ControllerAdminPoint@getList');
        $r->addRoute('POST', '/point/{id:[in|out]+}', 'ControllerAdminPoint@create');
        //MessageRule 電話PreCode設定 國家 單位扣點費用
        $r->addRoute('GET', '/message/rule/get', 'ControllerAdminMessageRule@getList');
        $r->addRoute('POST', '/message/rule/create', 'ControllerAdminMessageRule@create');
        $r->addRoute('POST', '/message/rule/update', 'ControllerAdminMessageRule@update');
        $r->addRoute('GET', '/message/rule/del/{id:\d+}', 'ControllerAdminMessageRule@del');
        //會員管理
        $r->addRoute('GET', '/member/get', 'ControllerAdminMember@getList');
        $r->addRoute('POST', '/member/create', 'ControllerAdminMember@create');
        $r->addRoute('POST', '/member/update', 'ControllerAdminMember@update');
        $r->addRoute('GET', '/member/del/{id:\d+}', 'ControllerAdminMember@del');
        //發票管理
        $r->addRoute('GET', '/invoice/get', 'ControllerAdminInvoice@getList');
        $r->addRoute('POST', '/invoice/update', 'ControllerAdminInvoice@update');
        //操作紀錄
        $r->addRoute('POST', '/operate', 'ControllerAdminOperate@getList');
        //發送量查訊
        $r->addRoute('GET', '/reportDaily', 'ControllerAdminReport@getMessageDailyCount');
        $r->addRoute('GET', '/reportDaily/GroupByMember', 'ControllerAdminReport@getMessageDailyCountGroupByMemberID');
        //會員點數方案購買管理
        $r->addRoute('GET', '/product/order/get', 'ControllerAdminProductOrder@getList');
        $r->addRoute('POST', '/product/order/audit', 'ControllerAdminProductOrder@audit');
        //會員點數管理
        $r->addRoute('GET', '/point/get', 'ControllerAdminPoint@getList');
        //會員歷史發信紀錄
        $r->addRoute('POST', '/message/record', 'ControllerAdminMessage@getList');
        $r->addRoute('POST', '/message/record/delete', 'ControllerAdminMessage@del');//根據日期刪除舊的歷史紀錄
        //通訊錄-群組
        $r->addRoute('GET', '/contact/group/get/{id:\d+}', 'ControllerAdminContactGroup@getList');
        $r->addRoute('POST', '/contact/group/create', 'ControllerAdminContactGroup@create');
        $r->addRoute('POST', '/contact/group/update', 'ControllerAdminContactGroup@update');
        $r->addRoute('GET', '/contact/group/del/{id:\d+}', 'ControllerAdminContactGroup@del');
        //通訊錄
        $r->addRoute('GET', '/contact/get/{id:\d+}', 'ControllerAdminContact@getList');
        $r->addRoute('POST', '/contact/create', 'ControllerAdminContact@create');
        $r->addRoute('POST', '/contact/update', 'ControllerAdminContact@update');
        $r->addRoute('GET', '/contact/del/{id:\d+}', 'ControllerAdminContact@del');
        //管理員管理
        $r->addRoute('GET', '/admin/get', 'ControllerAdmin@getList');
        $r->addRoute('POST', '/admin/create', 'ControllerAdmin@create');
        $r->addRoute('POST', '/admin/update', 'ControllerAdmin@update');
        $r->addRoute('GET', '/admin/del/{id:\d+}', 'ControllerAdmin@del');
        //週期性訊息設定
        $r->addRoute('GET', '/message/schedule/get/{id:\d+}', 'ControllerAdminMessageSchedule@getList');
//        $r->addRoute('POST', '/message/schedule/create', 'ControllerAdminMessageSchedule@create');
//        $r->addRoute('POST', '/message/schedule/update', 'ControllerAdminMessageSchedule@update');
        $r->addRoute('GET', '/message/schedule/del/{id:\d+}', 'ControllerAdminMessageSchedule@del');
        /***網站內容管理***/
	    //最新消息
	    $r->addRoute('GET', '/news/get', 'ControllerAdminNews@getList');
	    $r->addRoute('POST', '/news/create', 'ControllerAdminNews@create');
	    $r->addRoute('POST', '/news/update', 'ControllerAdminNews@update');
	    $r->addRoute('GET', '/news/del/{id:\d+}', 'ControllerAdminNews@del');
	    $r->addRoute('POST', '/news/seq', 'ControllerAdminNews@seq');//更新排序
	    //大圖輪播(需要排序接口)
	    $r->addRoute('GET', '/carousel/get', 'ControllerAdminCarousel@getList');
	    $r->addRoute('POST', '/carousel/create', 'ControllerAdminCarousel@create');
	    $r->addRoute('POST', '/carousel/update', 'ControllerAdminCarousel@update');
	    $r->addRoute('GET', '/carousel/del/{id:\d+}', 'ControllerAdminCarousel@del');
	    $r->addRoute('POST', '/carousel/seq', 'ControllerAdminCarousel@seq');//更新排序
	    //需要Token-通用欄位
	    $r->addRoute('POST', '/column', 'ControllerAdminColumn@readColumn');
	    $r->addRoute('PATCH', '/column', 'ControllerAdminColumn@updateColumn');
	    $r->addRoute('POST', '/column/home_product_type/change', 'ControllerAdminColumn@changeColumn');

	    //文字編輯器使用
	    $r->addRoute('POST', '/editor', 'ControllerAdmin@editor');


    });

});

//路由套件設定區 START
if(true){
    // 從$_SERVER取路徑(URI)和方法
    $httpMethod = $_SERVER['REQUEST_METHOD'];
    $uri = $_SERVER['REQUEST_URI'];
    // 去除query string(?foo=bar) and decode URI
    if (false !== $pos = strpos($uri, '?')) {
        $uri = substr($uri, 0, $pos);
    }
    $uri = rawurldecode($uri);
    $routeInfo = $dispatcher->dispatch($httpMethod, $uri);
    //讓OPTIONS通過
    if($httpMethod=="OPTIONS"){
        header('Content-Type: application/json; charset=utf-8');
        header("Access-Control-Allow-Origin:*");
        header("Access-Control-Allow-Headers: Origin, X-Requested-With, Content-Type, Accept, Authorization");
        header('Access-Control-Allow-Methods: PUT, PATCH, POST, GET, DELETE, OPTIONS');
        $_JSON['code']=200;
        $_JSON['msg']="OK";
        echo json_encode($_JSON);
        exit();
    }
    //CORS
    header("Access-Control-Allow-Origin:*");
    header("Access-Control-Allow-Headers: Origin, X-Requested-With, Content-Type, Accept, Authorization");
    header('Access-Control-Allow-Methods: PUT, PATCH, POST, GET, DELETE, OPTIONS');
    //HTTP Cache
    header('Cache-Control: max-age=5');
    //分配路由狀態
    switch ($routeInfo[0]) {
        case FastRoute\Dispatcher::NOT_FOUND:
            //當uri路徑找不到
            header('Content-Type: application/json; charset=utf-8');
            header('HTTP/1.1 404 Not Found');
            $_JSON['code']=404;
            $_JSON['msg']="404 Not Found";
            echo json_encode($_JSON);
            break;
        case FastRoute\Dispatcher::METHOD_NOT_ALLOWED:
            $allowedMethods = $routeInfo[1];
            // 當uri路徑找到，方法不對(GET POST PUT.....)
            header('Content-Type: application/json; charset=utf-8');
            header('HTTP/1.0 405 Method Not Allowed');
            $_JSON['code']=405;
            $_JSON['msg']="405 Method Not Allowed";
            echo json_encode($_JSON);
            break;
        case FastRoute\Dispatcher::FOUND:
            //路徑、方法都對了，執行Controller
            $handler = $routeInfo[1];
            $vars = $routeInfo[2];
            //
            Middleware::$_DB["M"] = new DBconn(DB_HOST_M, DB_USER_M, DB_PASSWD_M, DB_NAME);
            Middleware::$_DB["S"] = new DBconn(DB_HOST_S, DB_USER_S, DB_PASSWD_S, DB_NAME);
            //自定義$handler 第一個參數是 string class@method 第二個之後是$vars
            list($class, $method) = explode('@',$handler,2);
            $obj = new $class();//類別進行物件化
            $obj->{$method}($vars);//傳入參數
            break;
    }
}
//路由套件設定區 END





