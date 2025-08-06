<template src="./template.html"></template>

<script>
import { DelMemberMessageTemplate } from "@/api/member";
export default {
  name: "DeleteCanMessageDialog",
  data() {
    return {
      dialog: false,
      title: "",
      id: 0,
    };
  },
  methods: {
    // 開啟視窗
    Open(item) {
      this.title = item.title;
      this.id = item.id;
      this.dialog = true;
    },
    // 將資料重置
    Reset() {
      this.dialog = false;
      this.id = -1;
      this.title = "";
    },
    // 刪除資料
    DeleteCanMessage() {
      DelMemberMessageTemplate(this.id).then((res) => {
        if (res.code == 200) {
          this.Reset();
          this.$store.commit("SetDialog", {
            title: "刪除成功",
            content: "已成功刪除罐頭訊息",
            status: true,
          });
          this.$emit("load-data");
        } else {
          this.$store.commit("SetDialog", {
            title: "發生錯誤",
            content: res.Msg,
            status: true,
          });
        }
      });
    },
  },
};
</script>