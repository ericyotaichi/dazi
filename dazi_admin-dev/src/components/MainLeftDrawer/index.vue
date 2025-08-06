<template src="./template.html"></template>

<script>
export default {
  name: "left_menu",
  data() {
    return {
      drawer: null,
      PageMenu: [
        {
          id: "0",
          icon: "mdi-home-outline",
          text: "首頁",
          link: "/",
        },
        {
          id: "1",
          icon: "mdi-account-group",
          text: "會員管理",
          link: "/member_manage",
        },
        {
          id: "10",
          icon: "mdi-history",
          text: "會員訊息紀錄",
          link: "/message_history",
        },
        {
          id: "16",
          icon: "mdi-clipboard-text-clock",
          text: "每日發送量查詢",
          link: "/date_message_count",
        },
        {
          id: "11",
          icon: "mdi-book-account",
          text: "會員通訊錄群組管理",
          link: "/directory_group",
        },
        {
          id: "7",
          icon: "mdi-account-box",
          text: "會員通訊錄管理",
          link: "/directory_manage",
        },
        {
          id: "9",
          icon: "mdi-cached",
          text: "週期性預約管理",
          link: "/cycle_manage",
        },
        {
          id: "12",
          icon: "mdi-cash-plus",
          text: "會員點數管理",
          link: "/points_management",
        },
        {
          id: "3",
          icon: "mdi-plus-circle-multiple-outline",
          text: "會員儲值審核",
          link: "/points_aduit",
        },
        {
          id: "4",
          icon: "mdi-format-list-checkbox",
          text: "點數方案管理",
          link: "/program_manage",
        },
        {
          id: "5",
          icon: "mdi-cash-minus",
          text: "扣點規則管理",
          link: "/rule_manage",
        },
        {
          id: "6",
          icon: "mdi-receipt",
          text: "發票管理",
          link: "/invoice_manage",
        },
        {
          id: "8",
          icon: "mdi-shield-account-variant-outline",
          text: "後台帳號管理",
          link: "/user_manage",
        },
        {
          id: "13",
          icon: "mdi-view-carousel-outline",
          text: "大圖輪播管理",
          link: "/carousel",
        },
        {
          id: "14",
          icon: "mdi-newspaper-variant-multiple-outline",
          text: "最新消息管理",
          link: "/news",
        },
        {
          id: "15",
          icon: "mdi-information",
          text: "公司資訊管理",
          link: "/company_info",
        },
      ],
    };
  },
  methods: {},
  mounted() {},
};
</script>