<template src="./template.html"></template>

<script>
import { GetTradeData } from "@/api/member";
export default {
  name: "BuyHistory",
  data() {
    return {
      history_data: [],
      page: 1,
      data_per_page: 10,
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
    // 取得會員購買紀錄
    LoadData() {
      this.history_data = [];
      GetTradeData().then((res) => {
        if (res.code == 200) {
          let tmp_history_data = res.Data;
          // 依照訂單建立時間排序
          tmp_history_data = tmp_history_data.sort((a, b) => {
            return new Date(b.NewTime) - new Date(a.NewTime);
          });
          // 篩選出購買含稅方案的訂單
          tmp_history_data = tmp_history_data.filter(
            (item) => item.includeTax == "Y"
          );

          tmp_history_data.forEach((item) => {
            this.history_data.push({
              id: item.ProductOrderID, //訂單編號
              date: item.NewTime.slice(0, 10), //訂單建立日期
              title: item.ProductTitle, //購買方案標題
              status: item.InvoiceSend, //訂單發票狀態
            });
          });
        }
      });
    },
  },
  created() {
    this.LoadData();
    this.$PageInit(this, "發票寄送作業 | 大力簡訊 | 商務簡訊平台");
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
    status(val) {
      return val == "Y" ? "已寄出" : val == "N" ? "尚未寄出" : "";
    },
  },
};
</script>
