<template src="./template.html"></template>

<script>
import { UpdateMemberMessageTemplate } from "@/api/member";
export default {
  name: "EditCanMessageDialog",
  data() {
    return {
      dialog: false,
      id: -1,
      title: "",
      content: "",
    };
  },
  methods: {
    // 開啟視窗
    Open(item) {
      this.id = item.id;
      this.title = item.title;
      this.content = item.content;
      this.dialog = true;
    },
    // 重置資料
    Reset() {
      this.dialog = false;
      this.id = -1;
      this.title = "";
      this.content = "";
    },
    // 更新資料
    UpdateCanMessage() {
      UpdateMemberMessageTemplate(this.id, this.title, this.content).then(
        (res) => {
          if (res.code == 200) {
            this.Reset();
            this.$store.commit("SetDialog", {
              title: "更新成功",
              content: "已成功更新罐頭訊息",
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
        }
      );
    },
  },
};
</script>