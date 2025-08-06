<template src="./template.html"></template>

<script>
import { GetMemberPoint } from "@/api/member";
import DatePicker from "@/components/SMS/DatePicker/index";
export default {
  name: "PointHistory",
  components: {
    DatePicker,
  },
  data() {
    return {
      history_data: [],
      page: 1,
      data_per_page: 10,
      start_date: new Date(
        new Date().getTime() - 1000 * 60 * 60 * 24 * 5
      ).Format("yyyy-MM-dd"),
    };
  },
  methods: {
    // 上一頁
    PrevPage() {
      this.page == 1 ? "" : (this.page -= 1);
    },
    // 下一頁
    NextPage() {
      this.page == this.total_page ? "" : (this.page += 1);
    },
    // 讀取會員點數使用紀錄
    LoadData() {
      this.history_data = [];

      const start_date = new Date(this.start_date).Format("yyyy-MM-dd");
      const end_date = new Date(
        new Date(this.start_date).getTime() + 1000 * 60 * 60 * 24 * 5
      ).Format("yyyy-MM-dd");

      GetMemberPoint(start_date, end_date).then((res) => {
        if (res.code == 200) {
          let tmp_history_data = res.Data;
          //
          tmp_history_data = tmp_history_data.sort(function (a, b) {
            return parseInt(b.MemberPointID) - parseInt(a.MemberPointID);
          });
          this.SetPointHistoryData(tmp_history_data);
        }
      });
    },
    // 設定點數紀錄陣列
    SetPointHistoryData(tmp_history_data) {
      new Promise((resolve) => {
        this.$store.commit("SetLoading", 1);
        tmp_history_data.forEach((item) => {
          this.history_data.push({
            id: item.MemberPointID,
            new_time: item.NewTime,
            date: item.CreateTime,
            type: item.Type,
            title: item.Remark,
            points: item.Point,
          });
        });
        resolve();
      }).then(() => {
        this.$store.commit("SetLoading", -1);
      });
    },
  },
  created() {
    this.LoadData();
    this.$PageInit(this, "點數使用紀錄 | 大力簡訊 | 商務簡訊平台");
  },
  watch: {
    start_date() {
      this.LoadData();
    },
  },
  computed: {
    page_history() {
      return this.history_data.slice(
        this.page * this.data_per_page - this.data_per_page,
        this.page * this.data_per_page
      );
    },
    total_page() {
      return Math.ceil(this.history_data.length / this.data_per_page);
    },
  },
  filters: {
    type(val) {
      return val == "I" ? "儲值入帳" : "花費點數";
    },
  },
};
</script>
