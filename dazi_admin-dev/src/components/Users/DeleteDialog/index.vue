<template src="./template.html"></template>

<script>
import { DeleteAdminUserData } from "@/api/account";
export default {
  name: "UserDeleteDialog",
  data() {
    return {
      id: -1,
      dialog: false,
    };
  },
  methods: {
    // 開啟視窗
    Open(item) {
      this.id = item.AdminID;
      this.dialog = true;
    },
    // 關閉視窗
    Close() {
      this.id = -1;
      this.dialog = false;
    },
    // 刪除資料
    SendDelete() {
      DeleteAdminUserData(this.id).then((res) => {
        if (res.code == 200) {
          this.$store.commit("SetSnackBar", {
            status: true,
            content: "已成功刪除帳號",
          });
          this.Close();
          this.$emit("load-data");
        } else {
          this.$store.commit("SetDialog", {
            status: true,
            content: res.Msg,
          });
        }
      });
    },
  },
};
</script>
