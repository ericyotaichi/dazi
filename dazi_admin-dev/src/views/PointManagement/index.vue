<template src="./template.html"></template>

<script>
import { GetMemberPointData } from "@/api/member";
import CreateDialog from "@/components/PointsManagement/CreateDialog";
import DeleteDialog from "@/components/PointsManagement/DeleteDialog";
import MemberDialog from "@/components/MessageHistory/MemberDialog";
export default {
  name: "PointManagement",
  components: {
    MemberDialog,
    CreateDialog,
    DeleteDialog,
  },
  data() {
    return {
      point_record: [],
      point_balance: "",
      loading: false,
      key_word: "",
      headers: [
        { text: "說明", value: "Remark" },
        { text: "時間", value: "NewTime" },
        { text: "點數", value: "Point" },
        { text: "類型", value: "Type", width: 200 },
      ],
      footer_props: {
        "items-per-page-text": "每頁顯示",
      },
      member_data: null,
      active_group: -1,
    };
  },
  methods: {
    // 開啟選擇會員視窗
    OpenMemberDialog() {
      this.$refs.MemberDialog.Open();
    },
    // 開啟新增點數視窗
    OpenCreateDialog() {
      this.$refs.CreateDialog.Open();
    },
    // 開啟刪除點是視窗
    OpenDeleteDialog(item) {
      this.$refs.DeleteDialog.Open(item);
    },
    // 變更選擇會員
    ChangeMember(item) {
      this.member_data = item;
      this.LoadData();
    },
    // 讀取點數資料
    LoadData() {
      this.point_record = [];
      this.loading = true;
      GetMemberPointData(this.member_data.MemberID).then((res) => {
        this.loading = false;
        if (res.code == 200) {
          this.point_record = res.Data;
          this.point_balance = res.MemberPoint;
        } else {
          this.$store.commit("SetDialog", {
            content: res.Msg,
            status: true,
          });
        }
      });
    },
  },
  filters: {
    status(val) {
      if (val == "O") {
        return "消費點數";
      } else if (val == "I") {
        return "儲值點數";
      } else if (val == "All") {
        return "全部紀錄";
      }
    },
    payment(val) {
      let result = {
        ATM: "ATM",
        Credit: "信用卡 / 銀聯卡",
        CVS: "超商代碼繳費",
      };
      return result[val];
    },
  },
};
</script>