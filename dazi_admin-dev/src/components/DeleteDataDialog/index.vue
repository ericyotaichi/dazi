<template src="./template.html"></template>

<script>
import { DeleteMessageRecordData } from "@/api/member";
export default {
  name: "DeleteDataDialog",
  data() {
    return {
      delete_date: "",
      menu: false,
    };
  },
  computed: {
    dialog() {
      return this.$store.state.delete_data_dialog;
    },
  },
  methods: {
    // 關閉視窗
    Cancel() {
      this.$store.commit("SetDeleteData", false);
    },
    // 刪除資料
    DeleteData() {
      DeleteMessageRecordData(this.delete_date).then((res) => {
        if (res.code == 200) {
          this.$emit("load-data");
          this.$store.commit("SetSnackbar", {
            content: "數據已刪除",
            status: true,
          });
          this.Cancel();
        } else {
          this.$store.commit("SetDialog", {
            content: res.Msg,
            status: true,
          });
        }
      });
    },
  },
};
</script>