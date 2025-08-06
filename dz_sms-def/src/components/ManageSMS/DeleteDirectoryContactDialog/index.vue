<template src="./template.html"></template>

<script>
import { DelDirectoryContact } from "@/api/member";
export default {
  name: "DeleteDirectoryContactDialog",
  data() {
    return {
      dialog: false,
      name: "",
      id: 0,
    };
  },
  methods: {
    // 打開視窗
    Open(item) {
      this.name = item.name;
      this.id = item.id;
      this.dialog = true;
    },
    // 重置資料
    Reset() {
      this.name = "";
      this.id = -1;
      this.dialog = false;
    },
    // 刪除通訊錄聯絡人資料
    DeleteDirectoryContact() {
      DelDirectoryContact(this.id).then((res) => {
        if (res.code == 200) {
          this.Reset();
          this.$store.commit("SetDialog", {
            title: "刪除成功",
            content: "已成功刪除通訊錄聯絡人",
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