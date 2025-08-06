<template src="./template.html"></template>

<script>
import { CreateMemberMessageTemplate } from "@/api/member";
export default {
  name: "CreateCanMessageDialog",
  data() {
    return {
      dialog: false,
      title: "",
      content: "",
    };
  },
  methods: {
    // 開啟視窗
    Open(action = true) {
      this.ResetData();
      this.dialog = action;
    },
    // 重置資料
    ResetData() {
      this.title = "";
      this.content = "";
    },
    // 新增資料
    CreateCanMessage() {
      CreateMemberMessageTemplate(this.title, this.content).then((res) => {
        if (res.code == 200) {
          this.Open(false);
          this.$store.commit("SetDialog", {
            title: "新增成功",
            content: "已成功新增罐頭訊息",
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