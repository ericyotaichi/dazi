<template src="./template.html"></template>

<script>
import { DeleteMemberData } from "@/api/member";
export default {
  name: "MemberDeleteDialog",
  data() {
    return {
      id: -1,
      dialog: false,
    };
  },
  methods: {
    // 打開視窗，設定資料
    Open(item) {
      this.id = item.MemberID;
      this.dialog = true;
    },
    // 關閉視窗，初始化資料
    Close() {
      this.id = -1;
      this.dialog = false;
    },
    // 刪除會員資料
    SendDelete() {
      DeleteMemberData(this.id).then((res) => {
        if (res.code == 200) {
          this.$store.commit("SetSnackBar", {
            status: true,
            content: "已成功刪除會員",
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