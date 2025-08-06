<template src="./template.html"></template>

<script>
export default {
  name: "MemberMenu",
  data() {
    return {
      sms_menu_data: [
        {
          title: "會員專區",
          list: [
            {
              name: "EditMemberInfo",
              title: "修改會員資料",
              link: "/member/edit_member_info",
            },
            {
              name: "EditPassword",
              title: "修改密碼",
              link: "/member/edit_password",
            },
            {
              name: "SetNotify",
              title: "點數不足通知",
              link: "/member/set_notify",
            },
          ],
        },
        {
          title: "點數專區",
          list: [
            {
              name: "BuyPoints",
              title: "購買點數",
              link: "/member/buy_points",
            },
            {
              name: "BillSendStatus",
              title: "發票寄送作業查詢",
              link: "/member/bill_send_status",
            },
          ],
        },
        {
          title: "紀錄查詢",
          list: [
            {
              name: "BuyHistory",
              title: "點數購買紀錄",
              link: "/member/buy_history",
            },
            {
              name: "PointHistory",
              title: "點數使用紀錄",
              link: "/member/point_history",
            },
            {
              name: "MessageHistoryList",
              title: "訊息發送紀錄",
              link: "/member/message_history_list",
            },
          ],
        },
      ],
    };
  },
};
</script>