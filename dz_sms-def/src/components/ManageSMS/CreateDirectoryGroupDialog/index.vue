<template src="./template.html"></template>

<script>
import { CreateDirectoryGroup } from "@/api/member";
export default {
  name: "CreateDirectoryGroupDialog",
  data() {
    return {
      dialog: false,
      title: "",
    };
  },
  methods: {
    // 打開視窗
    Open() {
      this.title = "";
      this.dialog = true;
    },
    // 新增通訊錄群組
    CreateDirectoryGroup() {
      CreateDirectoryGroup(this.title).then((res) => {
        if (res.code == 200) {
          this.title = "";
          this.dialog = false;
          this.$store.commit("SetDialog", {
            title: "新增成功",
            content: "已成功新增通訊錄群組",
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