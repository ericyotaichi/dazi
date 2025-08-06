<template src="./template.html"></template>

<script>
import { GetMemberData } from "@/api/member";
import { GetOrderData } from "@/api/product";
import EditDialog from "@/components/PointsAudit/EditDialog/index";
import ViewDialog from "@/components/PointsAudit/ViewDialog/index";
export default {
  name: "PointsAudit",
  components: {
    EditDialog,
    ViewDialog,
  },
  data() {
    return {
      loading: false,
      status_filter: "All",
      key_word: "",
      headers: [
        { text: "檢視", value: "View" },
        { text: "訂單編號", value: "ProductOrderID" },
        { text: "姓名", value: "Nickname" },
        { text: "帳號", value: "Account" },
        { text: "購買方案", value: "ProductTitle" },
        { text: "建立日期", value: "NewTime" },
        { text: "狀態", value: "Status", width: 200 },
        { text: "動作", value: "actions", sortable: false },
      ],
      footer_props: {
        "items-per-page-text": "每頁顯示",
      },
      status_array: [
        {
          label: "已審核通過",
          value: "Y",
        },
        {
          label: "已婉拒",
          value: "N",
        },
        {
          label: "尚未確認",
          value: "W",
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
        }
      });
    },
    // 讀取訂單資料
    LoadData() {
      this.points_record = [];
      this.loading = true;
      GetOrderData().then((res) => {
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
    // 打開編輯視窗
    OpenEdit(item) {
      this.$refs.EditDialog.Open(item);
    },
    // 打開訂單詳細視窗
    OpenView(item) {
      this.$refs.ViewDialog.Open(item);
    },
    // 取得狀態樣式
    StatusColorFilter(status) {
      let colors = {
        W: "blue-grey--text text--lighten-2",
        P: "blue-grey--text text--darken-4",
        Y: "green--text text--darken-3 ",
        E: "deep-orange--text text--darken-4",
        N: "amber--text text--accent-4",
      };
      return colors[status];
    },
    // 取得會員姓名
    GetAccountName(item) {
      let account = this.member_data.filter(
        (member) => member.MemberID == item.MemberID
      );
      return account.length > 0 ? account[0].Nickname : "";
    },
    // 取得會員電話
    GetAccountPhone(item) {
      let account = this.member_data.filter(
        (member) => member.MemberID == item.MemberID
      );
      return account.length > 0 ? account[0].Account : "";
    },
  },
  computed: {
    table_data() {
      let data = JSON.parse(JSON.stringify(this.points_record));
      if (this.status_filter != "All") {
        data = data.filter((item) => item.Status == this.status_filter);
      }

      if (this.key_word != "") {
        data = data.filter((item) => {
          let account = this.member_data.filter(
            (member) => member.MemberID == item.MemberID
          );
          if (account.length > 0) {
            account = account[0];
            return (
              account.Nickname.indexOf(this.key_word) != -1 ||
              account.Account.indexOf(this.key_word) != -1
            );
          }
        });
      }

      return data;
    },
  },
  filters: {
    status(val) {
      if (val == "Y") {
        return "已審核通過";
      } else if (val == "N") {
        return "已婉拒";
      } else if (val == "W") {
        return "尚未確認";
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
