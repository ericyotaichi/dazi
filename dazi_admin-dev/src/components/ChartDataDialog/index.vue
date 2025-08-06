<template src="./template.html"></template>

<script>
import { GetDailyReportData } from "@/api/member";
export default {
  name: "ChartDataDialog",
  data() {
    return {
      traffic: [],
      dialog: false,
    };
  },
  methods: {
    // 開啟視窗，讀取資料
    Open() {
      GetDailyReportData().then((res) => {
        if (res.code == 200) {
          this.traffic = res.Data;
          this.dialog = true;
        } else {
          this.$store.commit("SetDialog", {
            content: res.Msg,
            status: true,
          });
        }
      });
    },
    // 關閉視窗
    Cancel() {
      this.dialog = false;
      this.traffic = [];
    },
  },
  computed: {
    total_count() {
      let count = 0;
      this.traffic.forEach((item) => {
        count += parseInt(item.Count);
      });
      return count;
    },
  },
};
</script>