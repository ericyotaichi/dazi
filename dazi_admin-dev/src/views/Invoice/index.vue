<template src="./template.html"></template>

<script>
import { GetMemberData, GetInvoiceData, UpdateInvoiceData } from "@/api/member";
import ViewDialog from "@/components/Invoice/ViewDialog/index";
export default {
  name: "Invoice",
  components: {
    ViewDialog,
  },
  data() {
    return {
      loading: false,
      status_filter: "All",
      key_word: "",
      headers: [
        { text: "檢視", value: "View", width: 150, align: "center" },
        { text: "訂單編號", value: "ProductOrderID" },
        { text: "姓名", value: "Nickname" },
        { text: "帳號", value: "Account" },
        { text: "購買方案", value: "ProductTitle" },
        { text: "建立日期", value: "NewTime" },
        { text: "狀態", value: "InvoiceSend", width: 300 },
      ],
      footer_props: {
        "items-per-page-text": "每頁顯示",
      },
      status_array: [
        {
          label: "尚未處理",
          value: "N",
        },
        {
          label: "已寄出",
          value: "Y",
        },
      ],
      points_record: [],
      member_data: [],
    };
  },
  methods: {
    // 讀取會員資料
    LoadAccount() {
      this.member_data = [];
      this.loading = true;
      GetMemberData().then((res) => {
        this.loading = false;
        if (res.code == 200) {
          this.member_data = res.Data;
          this.LoadData();
        } else {
          this.$store.commit("SetDialog", {
            content: res.Msg,
            status: true,
          });
        }
      });
    },
    // 讀取發票資料
    LoadData() {
      this.points_record = [];
      this.loading = true;
      GetInvoiceData().then((res) => {
        this.loading = false;
        if (res.code == 200) {
          this.points_record = res.Data;
        } else {
          this.$store.commit("SetDialog", {
            content: res.Msg,
            status: true,
          });
        }
      });
    },
    // 更新發票狀態
    UpdateStatus(item, val) {
      this.loading = true;
      UpdateInvoiceData(item.ProductOrderID, val).then((res) => {
        this.loading = false;
        if (res.code == 200) {
          this.LoadData();
        } else {
          this.$store.commit("SetDialog", {
            content: res.Msg,
            status: true,
          });
        }
      });
    },
    // 開啟詳細資料視窗
    OpenView(item) {
      this.$refs.ViewDialog.Open(item);
    },
    // 取得會員姓名
    GetAccountName(item) {
      const account = this.member_data.filter(
        (member) => member.MemberID == item.MemberID
      );
      return account.length > 0 ? account[0].Nickname : "";
    },
    // 取得會員電話
    GetAccountPhone(item) {
      const account = this.member_data.filter(
        (member) => member.MemberID == item.MemberID
      );
      return account.length > 0 ? account[0].Account : "";
    },
  },
  computed: {
    table_data() {
      let data = JSON.parse(JSON.stringify(this.points_record));

      if (this.status_filter != "All") {
        data = data.filter((item) => item.InvoiceSend == this.status_filter);
      }

      if (this.key_word != "") {
        data = data.filter((item) => {
          let account = this.member_data.filter(
            (member) => member.MemberID == item.MemberID
          )[0];
          return (
            account.Nickname.indexOf(this.key_word) != -1 ||
            account.Account.indexOf(this.key_word) != -1
          );
        });
      }

      return data;
    },
  },
  filters: {
    status(val) {
      if (val == "Y") {
        return "已寄出";
      } else if (val == "N") {
        return "尚未處理";
      } else if (val == "All") {
        return "全部";
      }
    },
  },
  created() {
    this.LoadAccount();
  },
};
</script>
