<template src="./template.html"></template>
<script>
import CancelReservationDialog from "@/components/ManageSMS/CancelReservationDialog";
export default {
  name: "InfoReservationDialog",
  props: {
    active_data: {
      require: true,
      type: Object,
    },
  },
  components: {
    CancelReservationDialog,
  },
  data() {
    return {
      dialog: false,
      open_content: false,
      page: 1,
      data_per_page: 10,
    };
  },
  methods: {
    // 開啟視窗
    Open() {
      this.dialog = true;
    },
    // 開啟取消視窗
    OpenCancelDialog(item) {
      this.$refs.CancelReservationDialog.Open([item]);
    },
    // 重新讀取資料
    LoadData() {
      this.$emit("load-data");
    },
    // 上一頁
    PrevPage() {
      this.page == 1 ? "" : (this.page -= 1);
    },
    // 下一頁
    NextPage() {
      this.page == this.total_page ? "" : (this.page += 1);
    },
  },
  watch: {
    // 訊息取消後若群組沒有任何訊息則關閉視窗
    active_data() {
      if (!this.active_data || this.active_data.length <= 0) {
        this.dialog = false;
      }
    },
  },
  computed: {
    open_content_status() {
      return this.open_content ? "收起" : "展開";
    },
    table_data() {
      return this.active_data.list.slice(
        this.page * this.data_per_page - this.data_per_page,
        this.page * this.data_per_page
      );
    },
    total_page() {
      return Math.ceil(this.active_data.list.length / this.data_per_page);
    },
  },
};
</script>