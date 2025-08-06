<template src="./template.html"></template>

<script>
export default {
  name: "ProgramViewDialog",
  data() {
    return {
      program: {
        Title: "",
        Content: "",
        Point: "",
        Price: "",
        includeTax: "N",
        Seq: 0,
        allowPayment: [],
      },
      defaultItem: {
        Title: "",
        Content: "",
        Point: "",
        Price: "",
        includeTax: "N",
        Seq: 0,
        allowPayment: [],
      },
      tax_array: [
        {
          label: "含稅",
          value: "Y",
        },
        {
          label: "未稅",
          value: "N",
        },
      ],
      payment_array: [
        {
          label: "ATM",
          value: "ATM",
        },
        {
          label: "信用卡",
          value: "Credit",
        },
        {
          label: "超商繳費",
          value: "CVS",
        },
      ],
      dialog: false,
    };
  },
  methods: {
    // 開啟視窗，設定資料
    Open(item) {
      this.program = Object.assign({}, item);
      this.program.allowPayment = this.program.allowPayment.split(",");
      this.dialog = true;
    },
    // 關閉視窗，初始化資料
    Close() {
      this.program = Object.assign({}, this.default_data);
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