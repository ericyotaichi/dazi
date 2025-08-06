<template src="./template.html"></template>

<script>
import { DelDirectoryGroup } from "@/api/member";
export default {
  name: "DeleteDirectoryGroupDialog",
  data() {
    return {
      dialog: false,
      id: [],
    };
  },
  methods: {
    // 打開視窗
    Open(item) {
      this.id = [];
      this.id = item;
      this.dialog = true;
    },
    // 刪除通訊錄群組
    DeleteDirectoryGroup() {
      DelDirectoryGroup(this.id).then((res) => {
        if (res.code == 200) {
          this.id = [];
          this.dialog = false;
          this.$store.commit("SetDialog", {
            title: "刪除成功",
            content: "已成功刪除通訊錄群組",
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