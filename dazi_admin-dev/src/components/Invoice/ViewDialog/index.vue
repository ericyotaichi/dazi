<template src="./template.html"></template>

<script>
export default {
  name: "InvoiceViewDialog",
  props: {
    member_data: {
      require: true,
      type: Array,
    },
  },
  data() {
    return {
      order: {
        CreateTime: "",
        ECAmount: "",
        ECChargeFee: "",
        ECData: "",
        ECPaymentDate: "",
        ECPaymentType: "",
        ECRtnCode: "",
        ECRtnMsg: "",
        ECTradeNo: "",
        InvoiceSend: "",
        MemberID: "",
        MemberPointID: "",
        NewTime: "",
        Payment: "",
        Point: "",
        Price: "",
        ProductID: "",
        ProductOrderID: "",
        ProductTitle: "",
        Status: "",
        UpTime: "",
        includeTax: "",
      },
      default_data: {
        CreateTime: "",
        ECAmount: "",
        ECChargeFee: "",
        ECData: "",
        ECPaymentDate: "",
        ECPaymentType: "",
        ECRtnCode: "",
        ECRtnMsg: "",
        ECTradeNo: "",
        InvoiceSend: "",
        MemberID: "",
        MemberPointID: "",
        NewTime: "",
        Payment: "",
        Point: "",
        Price: "",
        ProductID: "",
        ProductOrderID: "",
        ProductTitle: "",
        Status: "",
        UpTime: "",
        includeTax: "",
      },
      dialog: false,
    };
  },
  methods: {
    // 開啟視窗，設定資料
    Open(item) {
      this.order = Object.assign({}, item);
      this.dialog = true;
    },
    // 關閉視窗，初始化資料
    Close() {
      this.order = Object.assign({}, this.default_data);
      this.dialog = false;
    },
    // 取得狀態樣式顏色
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
  computed: {
    account() {
      return this.member_data.filter(
        (item) => item.MemberID == this.order.MemberID
      )[0];
    },
  },
  filters: {
    status(val) {
      let result = {
        Y: "已寄出",
        N: "尚未處理",
      };
      return result[val];
    },
    payment(val) {
      let result = {
        ATM: "ATM",
        Credit: "信用卡 / 銀聯卡",
        CVS: "超商代碼繳費",
      };
      return result[val];
    },
    currency(price) {
      return price.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
    },
  },
};
</script>
