<template src="./template.html"></template>

<script>
export default {
  name: "MemberViewDialog",
  data() {
    return {
      member: {
        MemberID: "",
        Account: "",
        Address: "",
        City: "",
        CompanyName: "",
        Country: "",
        Email: "",
        Nickname: "",
        Phone: "",
        PointAlert: "",
        Receiver: "",
        SendAddress: "",
        Status: "",
        TaxID: "",
        NewTime: "",
        UpTime: "",
      },
      default_data: {
        MemberID: "",
        Account: "",
        Address: "",
        City: "",
        CompanyName: "",
        Country: "",
        Email: "",
        Nickname: "",
        Phone: "",
        PointAlert: "",
        Receiver: "",
        SendAddress: "",
        Status: "",
        TaxID: "",
        NewTime: "",
        UpTime: "",
      },
      dialog: false,
    };
  },
  methods: {
    // 打開視窗，設定資料
    Open(item) {
      this.member = Object.assign({}, item);
      this.dialog = true;
    },
    // 關閉視窗，初始化資料
    Close() {
      this.member = Object.assign({}, this.default_data);
      this.dialog = false;
    },
    // 取得狀態樣式
    StatusColorFilter(status) {
      let colors = {
        W: "blue-grey lighten-2 white--text",
        P: "blue-grey darken-4 white--text",
        Y: "green darken-3 white--text",
        E: "deep-orange darken-4 white--text",
        N: "amber accent-4 white--text",
      };
      return colors[status];
    },
  },
  filters: {
    PointAlert(val) {
      return val == 0 ? "已關閉通知" : "低於" + val + "點時通知";
    },
    status(val) {
      if (val == "Y") {
        return "已啟用";
      } else if (val == "N") {
        return "已停用";
      } else if (val == "All") {
        return "全部";
      }
    },
  },
};
</script>