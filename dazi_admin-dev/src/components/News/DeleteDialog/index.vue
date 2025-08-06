<template src="./template.html"></template>

<script>
import { DeleteNewsData } from "@/api/page";
export default {
  name: "DeleteNewsDialog",
  data() {
    return {
      id: -1,
      dialog: false,
    };
  },
  methods: {
    // 開啟視窗，設定刪除ID
    Open(id) {
      this.id = id;
      this.dialog = true;
    },
    // 關閉視窗，重置資料
    Cancel() {
      this.id = -1;
      this.dialog = false;
    },
    // 刪除文章
    DeleteProduct() {
      DeleteNewsData(this.id).then((res) => {
        if (res.code == 200) {
          this.$emit("load-data");
          this.$store.commit("SetSnackbar", {
            content: "文章已刪除",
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