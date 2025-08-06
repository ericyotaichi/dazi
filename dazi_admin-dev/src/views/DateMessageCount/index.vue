<template src="./template.html"></template>

<script>
import { GetMemberData, GetMemberDailyReportData } from "@/api/member";
export default {
  name: "DateMessageCount",
  data() {
    return {
      table_data: [],
      loading: false,
      headers: [
        { text: "會員帳號", value: "MemberAccount", width: 50 },
        { text: "會員名稱", value: "MemberName" },
        { text: "發送則數", value: "Count" },
      ],
      footer_props: {
        "items-per-page-text": "每頁顯示",
      },
      date_menu: false,
      SearchDate: new Date().Format("yyyy-MM-dd"),
      member_data: null,
    };
  },
  methods: {
    // 讀取會員資料
    LoadMemberData() {
      this.loading = true;
      GetMemberData().then((res) => {
        this.loading = false;
        if (res.code == 200) {
          this.member_data = res.Data;
          this.LoadDailyReportData();
        } else {
          this.$store.commit("SetDialog", {
            content: res.Msg,
            status: true,
          });
        }
      });
    },
    // 讀取每日發送統計資料
    LoadDailyReportData() {
      this.loading = true;
      GetMemberDailyReportData().then((res) => {
        this.loading = false;
        if (res.code == 200) {
          this.table_data = res.Data;
        } else {
          this.$store.commit("SetDialog", {
            content: res.Msg,
            status: true,
          });
        }
      });
    },
    // 取得會員資料
    GetMember(data) {
      return this.member_data.filter(
        (item) => item.MemberID == data.MemberID
      )[0];
    },
    // 比較兩個日期是否為同一天
    CheckDatesEqual(date1, date2) {
      return (
        date1.getFullYear() === date2.getFullYear() &&
        date1.getMonth() === date2.getMonth() &&
        date1.getDate() === date2.getDate()
      );
    },
  },
  computed: {
    date_record_data() {
      if (this.table_data.length <= 0) {
        return [];
      }

      return this.table_data.filter((item) => {
        return this.CheckDatesEqual(
          new Date(item.Date),
          new Date(this.SearchDate)
        );
      });
    },
  },
  created() {
    this.LoadMemberData();
  },
};
</script>
